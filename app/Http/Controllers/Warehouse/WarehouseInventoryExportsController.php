<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\PositionInventoryReportList;
use App\Helpers\CmcS3Helper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\InventoryProductPositionDetail;
use App\Model\Warehouse\PositionInventoryItemProductDetail;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Warehouse\Inventory\WarehouseInventoryExport as ThisModel;
use App\Model\Warehouse\Inventory\WarehouseInventoryExport;
use App\Model\Warehouse\SelfInventory;
use Illuminate\Support\Facades\Redis;
use Yajra\DataTables\DataTables;

class WarehouseInventoryExportsController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.warehouse_inventory_exports';

    public function create(Request $request) {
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
                return '<a href="'.route('warehouseInventoryExport.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('self_inventory', function ($object) {
                if ($object->self_inventory) return '<a href="'.route('self_inventory.show', $object->self_inventory->id).'">'.$object->self_inventory->code.'</a>';
            })
            ->addColumn('warehouse', function ($object) {
                return $object->warehouse ? $object->warehouse->name : '';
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
                    $result = $result.' <a href="'.route('warehouseInventoryExport.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    // $result = $result.' <a href="'.route('inventory.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('inventoryExport.create').'?warehouse_inventory_export_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu xuất hàng"><i class="fa fa-angle-right"></i> Tạo phiếu xuất hàng</a>';
                }
                $result = $result.'<a href="'.route('warehouseInventoryExport.print', $object->id).'" title="In" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'inventory', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_XUAT_KHO_DIEU_CHINH_KIEM_KE)->firstOrFail();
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
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_XUAT_KHO_DIEU_CHINH_KIEM_KE)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu xuất kho điều chỉnh kiểm kê';

        return (new PositionInventoryReportList())
            ->forData($result)
            ->download('danh_sach_phieu_xuat_kho_dieu_chinh_kiem_ke.xlsx');
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'self_inventory_id' => 'required|exists:self_inventories,id',
            'note' => 'required',
            'warehouse_id' => 'required|exists:warehouses,id',
            'details' => 'required|array|min:1',
            'details.*.qty' => 'required|numeric|min:0|not_in:0|max:999999',
            'details.*.position_id' => 'required|exists:positions,id',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'details.*.price' => 'required|numeric',
            'details.*.unit_id' => 'required|exists:units,id',
            'details.*.unit_coefficient' => 'required',
            'attachments' => 'required|array|min:1',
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
            $object = new WarehouseInventoryExport();
            $object->note = $request->note;
            $object->code = randomString(20);
            $object->self_inventory_id = $request->self_inventory_id;
            $object->status = $request->status;
            $object->warehouse_id = $request->warehouse_id;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'warehouse_inventory_exports');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();
            $object->generateCode();

            $object->syncDetails($request->details);

            if ($object->status == ThisModel::CHO_DUYET) {
                $object->updateWarehouse();
                $url = route('warehouseInventoryExport.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, 'Bạn có 1 phiếu xuất kho điều chỉnh cần duyệt');
            }

            $self_inventory = SelfInventory::find($object->self_inventory_id);
            $self_inventory->status = SelfInventory::DANG_XU_LY;
            $self_inventory->save();

            DB::commit();
            return $this->responseSuccess('Phiếu đã được gửi');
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
            'self_inventory_id' => 'required|exists:self_inventories,id',
            'note' => 'required',
            'warehouse_id' => 'required|exists:warehouses,id',
            'details' => 'required|array|min:1',
            'details.*.qty' => 'required|numeric|min:0|not_in:0|max:999999',
            'details.*.position_id' => 'required|exists:positions,id',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.import_lot_id' => 'required|exists:warehouse_import_lots,id',
            'details.*.price' => 'required|numeric',
            'details.*.unit_id' => 'required|exists:units,id',
            'details.*.unit_coefficient' => 'required',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,jpeg',
        ];

        if (!$object->attachments) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Sửa thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            /** @var WarehouseInventoryExport $object */
            $object->note = $request->note;
            $object->status = $request->status;
            $object->warehouse_id = $request->warehouse_id;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'warehouse_inventory_exports');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->syncDetails($request->details);

            if ($object->status == ThisModel::CHO_DUYET) {
                $url = route('warehouseInventoryExport.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, 'Bạn có 1 phiếu xuất kho điều chỉnh cần duyệt');
            }

            DB::commit();
            return $this->responseSuccess('Phiếu đã được gửi');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền duyệt phiếu này";
            return Response::json($json);
        };

        $rule = [
            'approver_comment' => 'required_if:status,3',
            'status' => 'required|in:3,1'
        ];

        $translate =
            [
                'approver_comment.required_if' => 'Bắt buộc phải nhập',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->approved_time = Carbon::now();
            $object->approver_comment = $request->approver_comment;
            $object->status = $request->status;

            $object->save();

            if ($object->status == 1) $object->updateWarehouse();

            $notification = new Notification();
            $notification->url = route("inventoryImport.show", $object->id, false);
            if ($object->status == 3) $notification->content = Auth::user()->fullname." không duyệt phiếu nhập điều chỉnh sau kiểm kho <b>".$object->code."</b>";
            else if ($object->status == 1) $notification->content = Auth::user()->fullname." đã duyệt phiếu nhập điều chỉnh sau kiểm kho <b>".$object->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            $json->success = true;
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getForInventoryExport ($id) {
        $object = ThisModel::find($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $data = ThisModel::getDataForShow($id);

        return $this->responseSuccess($data);
    }
}
