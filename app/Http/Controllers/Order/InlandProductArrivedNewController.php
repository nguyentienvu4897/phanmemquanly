<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\ProductArrivedNewExport;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use Illuminate\Http\Request;
use Auth;

use App\Model\Sale\Supplier;
use App\Model\Common\Province;
use App\Model\Common\CompanyAccount;
use App\Model\Order\InlandBuyContractNew;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use App\Model\Order\InlandProductArrivedNew as ThisModel;
use App\Model\Order\InlandPurchaseInvoice;
use Yajra\DataTables\DataTables;

use Illuminate\Support\Facades\DB;

class InlandProductArrivedNewController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.inland_product_arrived_new';

	public function index(Request $request)
    {
		$type = $request->type ?: 'firm';
		$_type = $request->_type ?: 'index';
        return view($this->view.'.index', compact(['type', '_type']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'.route('inlandProductArrivedNew.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('inland_buy_contract_new_code', function ($object) {
                $result = '<a href="'.route('inlandBuyContractNew.show', $object->inland_buy_contract_new_id).'" target="_blank">'.$object->inland_buy_contract_new_code.'</a>';
                return $result;
            })
            ->editColumn('supplier_name', function ($object) {
                return $object->inland_buy_contract_new->supplier_name ?? '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('expected_time', function ($object) {
                return Carbon::parse($object->expected_time)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
               return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canImport()) {
                    $result = $result. ' <a href="'.route('productImportRequest.create').'?type=15&inland_product_arrived_new_id='.$object->id.'" class="dropdown-item" title="Yêu cầu nhập hàng"><i class="fa fa-angle-right"></i> Yêu cầu nhập hàng</a>';
                }

                $result .= ' <a href="' . route('inlandProductArrivedNew.print',
                        $object->id) . '" class="dropdown-item" title="In" target="_blank">  In</a>';
                $result .= '<a href="' . route('inlandProductArrivedNew.export', $object->id) . '" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $object->id . '"> Xuất Excel</a> ';

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'inland_buy_contract_new_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        return view($this->view.'.create');
    }

    public function store(Request $request) {
        $rule = [
            'inland_buy_contract_new_id' => 'required|exists:inland_buy_contract_news,id',
            'inland_buy_contract_new_code' => 'required',
            'expected_time' => 'required|date',
            'warehouse_id' => 'required_if:is_import_direct,0',
            'status' => 'required|in:1,2',
            'products' => 'nullable|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.details' => 'required|array|min:0',
            'products.*.details.*.qty' => 'required|numeric|min:0|max:999999999',
            'promotions.*.product_id' => 'required',
            'promotions.*.unit_id' => 'required',
            'promotions.*.qty' => 'required|numeric|min:0|max:999999999',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->is_import_direct = $request->is_import_direct;
            $object->inland_buy_contract_new_id = $request->inland_buy_contract_new_id;
            $inland_buy_contract = InlandBuyContractNew::query()->find($object->inland_buy_contract_new_id);
            $object->inland_buy_contract_new_code = $request->inland_buy_contract_new_code;
            $object->expected_time = $request->expected_time;
            if (!$request->is_import_direct) {
                $object->warehouse_id = $request->warehouse_id;
            }
            $object->status = $request->status;
            $object->note = $request->note;
            $object->code = randomString(16);
            $object->type = $inland_buy_contract->type;
            $object->save();

            $object->generateCode();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_product_arrived_new');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                return Response::json($result);
            }

			$object->syncPromotions($request->promotions);

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object) return view('not_found');
        $object = ThisModel::getDataForShow($id);

        return view($this->view.'.show', compact(['object']));
    }


    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }

    public function getDataForImport($id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canImport()) return $this->responseErrors('Không có quyền');
        $result = ThisModel::getDataForProductImport($id);

        return $this->responseSuccess($result);
    }

    public function print($id)
    {
        $object = ThisModel::getDataForShow($id);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_BAO_HANG_VE_TRONG_NUOC)->firstOrFail();
        $template = fillReport($template->template, $object->getPrintData($object));

        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function export($id, Request $request)
    {
        $object = ThisModel::getDataForShow($id);
        $data = $object->getPrintData($object, 'excel');
        return (new ProductArrivedNewExport())
            ->forData($data)
            ->download('phieu_bao_hang_ve.xlsx');
    }
}
