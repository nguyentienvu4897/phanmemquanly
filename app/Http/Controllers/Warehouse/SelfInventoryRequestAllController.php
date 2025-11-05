<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\PositionInventoryReportList;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Warehouse\Inventory\SelfInventoryRequestAll as ThisModel;
use Validator;
use DB;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\Model\Warehouse\Inventory\SelfInventoryRequestAll;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class SelfInventoryRequestAllController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.self_inventory_request_alls';

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
    }


    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('selfInventoryRequestAll.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('code_raw', function ($object) {
                return $object->code;
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse_names;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('inventory_date', function ($object) {
                return Carbon::parse($object->inventory_date_from)->format('d/m/Y').' - '.Carbon::parse($object->inventory_date_to)->format('d/m/Y');
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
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
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('selfInventoryRequestAll.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('selfInventoryRequestAll.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                if ($object->canSelfInventory()) {
                    $result = $result.' <a href="'.route('self_inventory.create').'?self_inventory_request_all_id='.$object->id.'" class="dropdown-item" title="Lập phiếu kiểm kê hàng hóa"><i class="fa fa-angle-right"></i> Lập phiếu kiểm kê hàng hóa</a>';
                }

                $result = $result.'<a href="'.route('selfInventoryRequestAll.print', $object->id).'" title="In" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::KE_HOACH_TONG_KIEM_KE_HANG_HOA)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KE_HOACH_TONG_KIEM_KE_HANG_HOA)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch tổng kiểm kê hàng hóa';

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('danh_sach_ke_hoach_tong_kiem_ke_hang_hoa.xlsx');
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.edit', compact(['data', 'object']));
    }


    public function store(Request $request) {
        $rule = [
            'inventory_date_from' => 'required|date_format:Y-m-d',
            'inventory_date_to' => 'required|date_format:Y-m-d|after_or_equal:inventory_date_from',
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'departments.*' => 'required|array|min:1',
            'departments.*' => 'required|exists:departments,id',
            'company_rentals' => 'required|array|min:1',
            'company_rentals.*' => 'required|exists:companies,id',
            'status' => 'required|in:1,3',

        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }


        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->note = $request->note;
            $object->status = $request->status;
            $object->inventory_date_from = $request->inventory_date_from;
            $object->inventory_date_to = $request->inventory_date_to;

            $object->save();

            $object->generateCode();
            $object->warehouses()->sync($request->warehouses);
            $object->departments()->sync($request->departments);
            $object->company_rentals()->sync($request->company_rentals);

            if ($object->status == ThisModel::DA_DUYET) {
                $url = route('selfInventoryRequestAll.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Lập phiếu kiểm kê kho theo hàng hóa', $url, 'Bạn có 1 phiếu kế hoạch tổng kiểm kê kho cần xử lý');
            }


            DB::commit();
            return $this->responseSuccess('Tạo thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền sửa phiếu này');
        };
        $rule = [
            'inventory_date_from' => 'required|date_format:Y-m-d',
            'inventory_date_to' => 'required|date_format:Y-m-d|after_or_equal:inventory_date_from',
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'company_rentals' => 'required|array|min:1',
            'company_rentals.*' => 'required|exists:companies,id',
            'departments.*' => 'required|array|min:1',
            'departments.*' => 'required|exists:departments,id',
            'status' => 'required|in:1,3',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Sửa thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->status = $request->status;
            $object->inventory_date_from = $request->inventory_date_from;
            $object->inventory_date_to = $request->inventory_date_to;

            $object->save();

            $object->generateCode();
            $object->warehouses()->sync($request->warehouses);
            $object->departments()->sync($request->departments);
            $object->company_rentals()->sync($request->company_rentals);

            if ($object->status == ThisModel::DA_DUYET) {
                $url = route('selfInventoryRequestAll.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Lập phiếu kiểm kê kho theo hàng hóa', $url, 'Bạn có 1 phiếu kế hoạch tổng kiểm kê kho cần xử lý');
            }

            DB::commit();
            return $this->responseSuccess('Sửa thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function delete($id) {
        $object = ThisModel::findOrFail($id);
        if(!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('selfInventoryRequest.index')->with($message);
        }

        DB::beginTransaction();
        try {
            $object->removeFromDB();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

            DB::commit();
            return redirect()->route('selfInventoryRequest.index')->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForSelfInventory ($id) {
        $object = ThisModel::find($id);
        /** @var SelfInventoryRequestAll  $object */
        if (!$object->canSelfInventory()) {
            return $this->responseErrors('Không có quyền');
        }

        $data = ThisModel::getDataForShow($id);
        return $this->responseSuccess($data);
    }
}
