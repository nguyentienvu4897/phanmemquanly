<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\InventoryAuditReport as AppInventoryAuditReport;
use App\ExcelExports\PositionInventoryReportList;
use App\ExcelExports\SelfInventoryRequestReport;
use App\Helpers\CmcS3Helper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\Inventory\InventoryAuditReport as ThisModel;
use App\Model\Warehouse\Inventory\InventoryAuditReport;
use Validator;
use DB;

use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Warehouse\Inventory\InventoryAuditReportDetail;
use App\Model\Warehouse\Inventory\WarehouseInventoryImport;
use App\Model\Warehouse\SelfInventory;
use Exception;

;
use Illuminate\Support\Facades\Redis;
use Yajra\DataTables\DataTables;

class InventoryAuditReportsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.inventory_audit_reports';

    public function create(Request $request) {
        if (!auth()->user()->can('Kế toán kho')) {
            return view('not_found');
        }
        return view($this->view.'.create');
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.edit', compact(['data', 'object']));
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
                return '<a href="'.route('inventoryAuditReport.show', $object->id).'">'.$object->code.'</a>';
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse->name;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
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
                    $result = $result.' <a href="'.route('inventoryAuditReport.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    // $result = $result.' <a href="'.route('inventoryAuditReport.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('inventoryAuditReport.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                $result = $result.'<a href="'.route('inventoryAuditReport.print', $object->id).'" title="In" class="dropdown-item show-barcode" target="_blank"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result.'<a href="'.route('inventoryAuditReport.export', $object->id).'" title="Xuất Excel" class="dropdown-item show-barcode" target="_blank"><i class="fa fa-angle-right"></i>Xuất Excel</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'warehouse_inventory_import', 'status', 'self_inventory'])
            ->addIndexColumn()
            ->make(true);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::BIEN_BAN_XU_LY_HANG_THUA_THIEU_SAU_KIEM_KE)->firstOrFail();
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
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_BIEN_BAN_XU_LY_HANG_THUA_THIEU_SAU_KIEM_KE)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['COLSPAN'] = 10;
        $result['TITLE'] = 'Danh sách biên bản xử lý hàng thừa thiếu sau kiểm kê';

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('danh_sach_bien_ban_xu_ly_hang_thua_thieu_sau_kiem_ke.xlsx');
    }

    public function export(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $result = $object->print_data;

        return (new AppInventoryAuditReport())
            ->forData($result)
            ->download('bien_ban_xu_ly_hang_thua_thieu'.$object->code.'.xlsx');
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'date_from' => 'required|date_format:Y-m-d',
            'date_to' => 'required|date_format:Y-m-d|after_or_equal:date_from',
            'warehouse_id' => 'required|exists:warehouses,id',
            'inventory' => 'required',
            'details' => 'required|array|min:1',
            'surplus' => 'nullable|array|min:1',
            'surplus.*.self_inventory_id' => 'required',
            'surplus.*.product_id' => 'required',
            'surplus.*.acc_warehouses' => 'required',
            'surplus.*.qty' => 'required',
            'surplus.*.sell_price' => 'required',
            'surplus.*.cost_price' => 'required',
            'surplus.*.handleable_id' => 'required',
            'surplus.*.handleable_type' => 'required',
            'surplus.*.handleable_code' => 'required',
            'surplus.*.reason' => 'required',
            'surplus.*.type_handle_price' => 'required',
            'surplus.*.employee_cost_percent' => 'required|numeric',
            'surplus.*.company_cost_percent' => 'required|numeric',
            'surplus.*.fee_bearer_id' => 'required|exists:employees,id',
            'surplus.*.employee_cost' => 'required',
            'surplus.*.company_cost' => 'required',

            'deficients' => 'nullable|array|min:1',
            'deficients.*.self_inventory_id' => 'required',
            'deficients.*.product_id' => 'required',
            'deficients.*.acc_warehouses' => 'required',
            'deficients.*.qty' => 'required',
            'deficients.*.sell_price' => 'required',
            'deficients.*.cost_price' => 'required',
            'deficients.*.handleable_id' => 'required',
            'deficients.*.handleable_type' => 'required',
            'deficients.*.handleable_code' => 'required',
            'deficients.*.reason' => 'required',
            'deficients.*.type_handle_price' => 'required',
            'deficients.*.employee_cost_percent' => 'required|numeric',
            'deficients.*.company_cost_percent' => 'required|numeric',
            'deficients.*.fee_bearer_id' => 'required|exists:employees,id',
            'deficients.*.employee_cost' => 'required',
            'deficients.*.company_cost' => 'required',

            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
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
            $object->date_from = $request->date_from;
            $object->date_to = $request->date_to;
            $object->warehouse_id = $request->warehouse_id;
            $object->inventory = $request->inventory;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->code = randomString(20);
            $object->save();

            $object->generateCode();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inventory_audit_reports');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->syncDetails($request->details);

            if ($object->status == ThisModel::CHO_DUYET) {
                // send notify
                $url = route('inventoryAuditReport.show', $object->id, false);
                Notification::sendNotifyWithPermission('Duyệt biên bản xử lý hàng thừa, thiếu sau kiểm kê', $url, 'Bạn có 1 biên bản xử lý hàng thừa thiếu, sau kiểm kê cần duyệt');
            }
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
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
            'date_from' => 'required|date_format:Y-m-d',
            'date_to' => 'required|date_format:Y-m-d|after_or_equal:date_from',
            'warehouse_id' => 'required|exists:warehouses,id',
            'inventory' => 'required',
            'details' => 'required|array|min:1',
            'surplus' => 'nullable|array|min:1',
            'surplus.*.self_inventory_id' => 'required',
            'surplus.*.product_id' => 'required',
            'surplus.*.acc_warehouses' => 'required',
            'surplus.*.qty' => 'required',
            'surplus.*.sell_price' => 'required',
            'surplus.*.cost_price' => 'required',
            'surplus.*.handleable_id' => 'required',
            'surplus.*.handleable_type' => 'required',
            'surplus.*.handleable_code' => 'required',
            'surplus.*.reason' => 'required',
            'surplus.*.type_handle_price' => 'required',
            'surplus.*.employee_cost_percent' => 'required|numeric',
            'surplus.*.company_cost_percent' => 'required|numeric',
            'surplus.*.fee_bearer_id' => 'required|exists:employees,id',
            'surplus.*.employee_cost' => 'required',
            'surplus.*.company_cost' => 'required',

            'deficients' => 'nullable|array|min:1',
            'deficients.*.self_inventory_id' => 'required',
            'deficients.*.product_id' => 'required',
            'deficients.*.acc_warehouses' => 'required',
            'deficients.*.qty' => 'required',
            'deficients.*.sell_price' => 'required',
            'deficients.*.cost_price' => 'required',
            'deficients.*.handleable_id' => 'required',
            'deficients.*.handleable_type' => 'required',
            'deficients.*.handleable_code' => 'required',
            'deficients.*.reason' => 'required',
            'deficients.*.type_handle_price' => 'required',
            'deficients.*.employee_cost_percent' => 'required|numeric',
            'deficients.*.company_cost_percent' => 'required|numeric',
            'deficients.*.fee_bearer_id' => 'required|exists:employees,id',
            'deficients.*.employee_cost' => 'required',
            'deficients.*.company_cost' => 'required',

            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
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
            $object->date_from = $request->date_from;
            $object->date_to = $request->date_to;
            $object->warehouse_id = $request->warehouse_id;
            $object->inventory = $request->inventory;
            $object->note = $request->note;
            $object->status = $request->status;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inventory_audit_reports');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->syncDetails($request->details);

            if ($object->status == ThisModel::CHO_DUYET) {
                // send notify
                $url = route('inventoryAuditReport.show', $object->id, false);
                Notification::sendNotifyWithPermission('Duyệt biên bản xử lý hàng thừa, thiếu sau kiểm kê', $url, 'Bạn có 1 biên bản xử lý hàng thừa thiếu, sau kiểm kê cần duyệt');
            }

            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền');
        };
        $rule = [
            'details' => 'required|array|min:1',
            'surplus' => 'nullable|array|min:1',
            'surplus.*.self_inventory_id' => 'required',
            'surplus.*.product_id' => 'required',
            'surplus.*.acc_warehouses' => 'required',
            'surplus.*.qty' => 'required',
            'surplus.*.sell_price' => 'required',
            'surplus.*.cost_price' => 'required',
            'surplus.*.handleable_id' => 'required',
            'surplus.*.handleable_type' => 'required',
            'surplus.*.handleable_code' => 'required',
            'surplus.*.reason' => 'required',
            'surplus.*.type_handle_price' => 'required',
            'surplus.*.employee_cost_percent' => 'required|numeric',
            'surplus.*.company_cost_percent' => 'required|numeric',
            'surplus.*.fee_bearer_id' => 'required|exists:employees,id',
            'surplus.*.employee_cost' => 'required',
            'surplus.*.company_cost' => 'required',

            'deficients' => 'nullable|array|min:1',
            'deficients.*.self_inventory_id' => 'required',
            'deficients.*.product_id' => 'required',
            'deficients.*.acc_warehouses' => 'required',
            'deficients.*.qty' => 'required',
            'deficients.*.sell_price' => 'required',
            'deficients.*.cost_price' => 'required',
            'deficients.*.handleable_id' => 'required',
            'deficients.*.handleable_type' => 'required',
            'deficients.*.handleable_code' => 'required',
            'deficients.*.reason' => 'required',
            'deficients.*.type_handle_price' => 'required',
            'deficients.*.employee_cost_percent' => 'required|numeric',
            'deficients.*.company_cost_percent' => 'required|numeric',
            'deficients.*.fee_bearer_id' => 'required|exists:employees,id',
            'deficients.*.employee_cost' => 'required',
            'deficients.*.company_cost' => 'required',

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
            /** @var InventoryAuditReport $object */
            $object->status = ThisModel::DA_DUYET;
            $object->save();
            $object->approver_id = auth()->user()->id;
            $object->approved_time = Carbon::now();
            $object->syncDetails($request->details);

            list($status, $message) = $object->saveAccounting();
            if (!$status) {
                return $this->responseErrors($message);
            }
            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function delete ($id) {
        DB::beginTransaction();
        try {
            $object = ThisModel::find($id);
            if (!$object->canEdit()) {
                return $this->responseErrors('Không có quyền');
            }
            InventoryAuditReportDetail::query()->where('parent_id', $id)->delete();
            InventoryAuditReport::query()->where('id', $id)->delete();
            DB::commit();
            return $this->responseSuccess('Thao tác thành công');
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors('Thao tác thất bại');
        }

    }

    public function getData (Request $request) {
        $rule = [
            'date_from' => 'required|date_format:Y-m-d',
            'date_to' => 'required|date_format:Y-m-d|after_or_equal:date_from',
            'warehouse_id' => 'required|exists:warehouses,id',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thiếu thông tin!', $validate->errors());
        }

        $data = InventoryAuditReport::getData($request);

        return $this->responseSuccess($data);
    }
}
