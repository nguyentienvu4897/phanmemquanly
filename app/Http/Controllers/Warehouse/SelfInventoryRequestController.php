<?php

namespace App\Http\Controllers\Warehouse;

use App\Helpers\CmcS3Helper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\ExcelExports\PositionInventoryReportList;
use App\ExcelExports\SelfInventoryRequestReport;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Warehouse\Inventory\SelfInventoryRequest as ThisModel;
use App\Model\Warehouse\SelfInventoryProductPositionDetail;
use App\Model\Warehouse\Warehouse;

use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Notification;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\Inventory\SelfInventoryRequest;
use App\Model\Warehouse\SelfInventoryHasWarehouse;
use App\Model\Warehouse\SelfInventoryProductPositionDetailResult;
use App\Model\Warehouse\WarehouseImportLot;
use App\Product;

;
use Illuminate\Support\Facades\Redis;
use Yajra\DataTables\DataTables;

class SelfInventoryRequestController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.self_inventory_requests';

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
                return '<a href="'.route('selfInventoryRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse_names;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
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
                    $result = $result.' <a href="'.route('selfInventoryRequest.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route('selfInventoryRequest.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('self_inventory.create').'?self_inventory_request_id='. $object->id .'" class="dropdown-item" title="Lập phiếu kiểm kê theo hàng hóa"><i class="fa fa-angle-right"></i> Lập phiếu kiểm kê theo hàng hóa</a>';
                }

                $result = $result.'<a href="'.route('selfInventoryRequest.print', $object->id).'" title="In" class="dropdown-item show-barcode" target="_blank"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result.'<a href="'.route('selfInventoryRequest.export', $object->id).'" title="Xuất excel" class="dropdown-item show-barcode" target="_blank"><i class="fa fa-angle-right"></i>Xuất excel</a>';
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
        $template = ReportTemplate::where('id', ReportTemplate::KE_HOACH_KIEM_KE_THEO_MAT_HANG)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KE_HOACH_KIEM_KE_THEO_HANG_HOA)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $result = $object->print_data;

        return (new SelfInventoryRequestReport())
            ->forData($result)
            ->download('ke_hoach_kiem_ke_theo_mat_hang_'.$object->code.'.xlsx');
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch kiểm kê theo hàng hóa';

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('danh_sach_ke_hoach_kiem_ke_theo_hang_hoa.xlsx');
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
        $data = ThisModel::getDataForEdit($id);

        return view($this->view.'.edit', compact(['data', 'object']));
    }


    public function store(Request $request) {
        $rule = [
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.qty' => 'required|numeric',
            'products.*.acc_warehouses' => 'required|array|min:1',
            'products.*.acc_warehouses.*.accounting_warehouse_id' => 'required|exists:positions,id',
            'products.*.acc_warehouses.*.qty' => 'required',
            'status' => 'required|in:1,3',
            'members' => 'required|array',
            'members.*.employee_id' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );


        if ($validate->fails()) {
            return $this->responseErrors('Tạo thất bại!', $validate->errors());
        }
        list ($status, $message) = ThisModel::checkPending($request->products, $request->warehouses);
        if ($request->status == ThisModel::DANG_KIEM && $status) {
            return $this->responseErrors($message);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->note = $request->note;
            $object->status = $request->status;
            $object->inventory_date = Carbon::now();

            $object->save();

            $object->generateCode();
            $object->warehouses()->sync($request->warehouses);
            $object->syncProducts($request->products);
            $object->syncMembers($request->members);

            if ($object->status == ThisModel::DANG_KIEM) {
                $url = route('self_inventory.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Lập phiếu kiểm kê kho theo hàng hóa', $url, 'Bạn có 1 phiếu kế hoạch kiểm kê kho cần duyệt');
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
            'warehouses' => 'required|array|min:1',
            'warehouses.*' => 'required|exists:warehouses,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id|distinct',
            'products.*.qty' => 'required|numeric',
            'products.*.acc_warehouses' => 'required|array|min:1',
            'products.*.acc_warehouses.*.accounting_warehouse_id' => 'required|exists:positions,id',
            'products.*.acc_warehouses.*.qty' => 'required',
            'status' => 'required|in:1,3',
            'members' => 'required|array',
            'members.*.employee_id' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Sửa thất bại!', $validate->errors());
        }

        list ($status, $message) = ThisModel::checkPending($request->products, $request->warehouses);
        if ($request->status == ThisModel::DANG_KIEM && $status) {
            return $this->responseErrors($message);
        }

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->status = $request->status;
            $object->inventory_date = Carbon::now();
            $object->save();

            $object->warehouses()->sync($request->warehouses);
            $object->syncProducts($request->products);
            $object->syncMembers($request->members);

            if ($object->status == ThisModel::DANG_KIEM) {
                $url = route('self_inventory.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Lập phiếu kiểm kê kho theo hàng hóa', $url, 'Bạn có 1 phiếu kế hoạch kiểm kê kho cần duyệt');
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
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền');
        }

        $data = ThisModel::getDataForEdit($id);
        return $this->responseSuccess($data);
    }
}
