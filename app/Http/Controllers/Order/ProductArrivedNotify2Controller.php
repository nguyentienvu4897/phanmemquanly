<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\ProductArrivedNotify2Export;
use App\Http\Controllers\Controller;
use App\Model\Common\ReportTemplate;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Warehouse\Warehouse;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\ProductArrivedNotify2 as ThisModel;
use App\Model\Order\ProductArrivedNotifyProduct2;
use App\Model\Order\ProductArrivedNotifyProductDetail2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\Invoice2;
use App\Model\Order\MistakeProcessLog;
use App\Model\Sale\Customer;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class ProductArrivedNotify2Controller extends Controller
{
    protected $view = 'orders.product_arrived_notify2';

    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['type']));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('productArrivedNotify2.show', $object->id) . '">' . $object->code . '</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('warehouse', function ($object) {
                if (!$object->warehouse) return '';
                return $object->warehouse->code . " - " . $object->warehouse->name;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã yêu cầu nhập hàng</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Đã gửi</span>';
                }
            })
            ->editColumn('invoice', function ($object) {
                if (!$object->invoice2) return '';
                return '<a href="' . route('invoice2.show', $object->invoice2_id) . '" title="Invoice"> '.$object->invoice2->code.'</a>';
            })
            ->editColumn('contract', function ($object) {
                if (!$object->invoice2) return '';
                return ' <a href="' . route('buyContract2.show', $object->invoice2->buy_contract2_id) . '" title="Invoice"> '.$object->invoice2->buy_contract2_code.'</a>';
            })
            ->editColumn('supplier', function ($object) {
                if (!$object->invoice2) return '';
                return $object->invoice2->supplier->code .' - '. $object->invoice2->supplier->fullname;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result .= ' <a href="' . route('productArrivedNotify2.print',
                        $object->id) . '" class="dropdown-item" title="In" target="_blank">  In</a>';
                $result .= '<a href="' . route('productArrivedNotify2.export', $object->id) . '" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $object->id . '"> Xuất Excel</a> ';
                // if ($object->canImport()) {
                //     $result = $result . ' <a href="' . route('orderImportRequest.create') . '?notify_id=' . $object->id . '" class="dropdown-item" title="Tạo phân bổ chi phí"><i class="fa fa-angle-right"></i> Tạo phân bổ chi phí</a>';
                // }
                if ($object->canDelete()) {
                    $result = $result. ' <a href="' . route('productArrivedNotify2.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa </a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'contract', 'invoice'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        return view($this->view . '.create', compact([]));
    }

    public function store(Request $request)
    {
        $rule = [
            'note' => 'nullable|max:255',
            'invoice2_id' => 'required|exists:invoice2,id',
            'warehouse_id' => 'required_if:is_import_direct,0|exists:warehouses,id',
            'expected_time' => 'required|date|after_or_equal:today',
            'products' => 'nullable|array|min:1',
            'products.*.pi_number' => 'required',
            'products.*.pi_date' => 'required',
            'products.*.model_id' => 'required',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.qty' => 'required|min:1',
            'products.*.invoice_product2_id' => 'required',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.invoice_detail2_id' => 'required|exists:invoice_product_detail2,id',
            'products.*.details.*.qty' => 'required|numeric|min:1',
            'products.*.details.*.type' => 'required|in:1,2',
            'products.*.details.*.date_needed' => 'nullable',
        ];
        if (isset($request->products)) {
            foreach($request->products as $key_p => $product) {
                if (isset($product['details'])) {
                    foreach ($product['details'] as $key_d => $detail) {
                        if ($detail['type'] == 1) {
                            $rule['products.'.$key_p.'.details.'.$key_d.'.order_request2_id'] = 'required|exists:order_request2,id';
                            $rule['products.'.$key_p.'.details.'.$key_d.'.customer_id'] = 'required|exists:customers,id';
                        }
                    }
                }
            }
        }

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
            $object->invoice2_id = $request->invoice2_id;
            $object->expected_time = $request->expected_time;
            $object->note = $request->note;
            $object->code = randomString(16);
            $object->status = 2;
            $object->warehouse_id = !$request->is_import_direct ? $request->warehouse_id : null;
            $object->is_import_direct = $request->is_import_direct;
            $object->save();

            $invoice2 = $object->invoice2;
            // $invoice2->status = Invoice2::DA_BAO_HANG_VE;
            $invoice2->is_notified = 1;
            $invoice2->save();

            $object->generateCode();

            $object->syncProducts($request->products);
            $object->syncPromotions($request->promotions);
            $object->syncProductGuarantees($request->product_guarantees);
            $object->syncProductDiscrepancies($request->product_discrepancies);

            $json->success = true;
            $json->message = "Phiếu đã được gửi";
            $object->send();

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id)
    {
        $object = ThisModel::getDataForShow($id);
        return view($this->view . '.show', compact(['object']));
    }

    public function getDataForImport(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $json->data = ThisModel::getDataForImport($id);
        return Response::json($json);
    }

    public function print($id)
    {
        $object = ThisModel::getDataForShow($id);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_BAO_HANG_VE)->firstOrFail();
        $template = fillReport($template->template, $object->getPrintData($object));

        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function export($id, Request $request)
    {
        $object = ThisModel::getDataForShow($id);
        $data = $object->getPrintData($object, 'excel');
        return (new ProductArrivedNotify2Export())
            ->forData($data)
            ->download('phieu_bao_hang_ve.xlsx');
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $object = ThisModel::query()->findOrFail($id);
            // cập nhật Invoice
            $invoice2 = $object->invoice2;
            $invoice2->is_notified = 0;
            $invoice2->save();

            // ghi log
            $mistake = new MistakeProcessLog();
            $mistake->employee_id = $object->created_by;
            $mistake->action_name = 'Xóa';
            $mistake->objectable_id = $object->id;
            $mistake->objectable_type = get_class($object);
            $mistake->save();

            $object->product_details()->delete();
            $object->products()->delete();
            $object->promotions()->delete();
            $object->product_guarantees()->delete();
            $object->delete();


            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

    }
}
