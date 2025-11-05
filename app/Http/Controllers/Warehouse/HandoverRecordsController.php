<?php

namespace App\Http\Controllers\Warehouse;

use App\Employee;
use App\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\HandoverRecordStoreRequest;
use App\Http\Requests\HandoverRecordUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Warehouse\HandoverRecord;
use App\Model\Warehouse\WarehouseExport;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use stdClass;
use Yajra\DataTables\DataTables;

class HandoverRecordsController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.handover_records';

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        return view($this->view . '.index');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $handoverRecords = HandoverRecord::searchByFilter($request);
        return Datatables::of($handoverRecords)
            ->editColumn('created_at', function ($handoverRecord) {
                return $handoverRecord->created_at ? $handoverRecord->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($handoverRecord) {
                return '<a href="' . route('handoverRecords.show',
                        $handoverRecord->id) . '" title="Xem">' . $handoverRecord->code . '</a>';
            })
            ->editColumn('approved_time', function ($handoverRecord) {
                return $handoverRecord->approved_time ? $handoverRecord->approved_time->format("d/m/Y") : '';
            })->editColumn('approver', function ($handoverRecord) {
                return $handoverRecord->approver->fullname;
            })->editColumn('status', function ($handoverRecord) {
                if ($handoverRecord->status == 1) {
                    return '<span class="bg-info status-span">Đang tạo</span>';
                } elseif ($handoverRecord->status == 2) {
                    return '<span class="bg-warning status-span">Chờ duyệt</span>';
                } elseif ($handoverRecord->status == 3) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } elseif ($handoverRecord->status == 4) {
                    return '<span class="bg-danger status-span">Từ chối</span>';
                }
            })->addColumn('action', function ($handoverRecord) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($handoverRecord->status == 1 || $handoverRecord->status == 4)
                {
                    $result = $result . ' <a href="' . route('handoverRecords.edit',
                            $handoverRecord->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('handoverRecords.delete',
                            $handoverRecord->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                    $result = $result . '</div></div>';
                }
                return $result;
            })->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        $employees = Employee::getAll();
        return view($this->view . '.create', compact('employees'));
    }

    /**
     * @param HandoverRecordStoreRequest $request
     * @return JsonResponse
     */
    public function store(HandoverRecordStoreRequest $request)
    {
        $warehouse_exports_ids = $request->warehouse_exports_ids;
        if (!$this->validateWarehouseExports($warehouse_exports_ids)) {
            return $this->responseErrors('Phiếu xuất kho không hợp lệ.');
        }

        $storeData = $request->only(['status', 'approver_id', 'start_warranty_date']);
        $warehouse_exports_ids = $request->warehouse_exports_ids;

        if (isset($storeData['start_warranty_date'])) {
            $storeData['start_warranty_date'] = Carbon::createFromFormat('d/m/Y', $storeData['start_warranty_date']);
        }

        DB::beginTransaction();
        try {
            // save record
            $count = HandoverRecord::whereYear('created_at', date("Y"))->count() + 1;
            $storeData['code'] = HandoverRecord::generateHandoverRecordCode($count);
            $handoverRecord = new HandoverRecord();
            $storeData['created_at'] = Carbon::now();
            $handoverRecord->fill($storeData);
            $handoverRecord->save();

            if ($request->attachments) {
                FileHelper::uploadFiles($request->attachments, 'handover_record', $handoverRecord->id, HandoverRecord::class);
            }

            // sync warehouse_exports
            $handoverRecord->warehouseExports()->sync($warehouse_exports_ids);

            // sync products
            $products = $request->products;
            $productsSync = [];
            foreach ($products as $product) {
                $productsSync[$product['product_id']] = [
                    'product_name' => $product['product_name'],
                    'code' => $product['code'],
                    'brand_id' => $product['brand_id'],
                    'brand_name' => $product['brand_name'],
                    'model_id' => $product['model_id'],
                    'model_name' => $product['model_name'],
                    'unit_id' => $product['unit_id'],
                    'unit_name' => $product['unit_name'],
                    'qty' => $product['quantity']
                ];
            }
            $handoverRecord->products()->sync($productsSync);

            if ($handoverRecord->status == 2) {
                $notification = new Notification();
                $notification->url = route("handoverRecords.show", $handoverRecord->id, false);
                $notification->content = "Bạn có một biên bản bàn giao, lắp đặt mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $handoverRecord->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $handoverRecord->approver_id,
                    messageFromNotification($notification));
            }
            DB::commit();
            return $this->responseSuccess($handoverRecord);

        } catch (\Exception $e) {
            Log::info($e);
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function approve($id, Request $request) {
        $status = $request->get('status');
        if (!in_array($status, [3, 4]))
        {
            abort(400);
        }
        $handoverRecord = HandoverRecord::findOrFail($id);
        $handoverRecord->status = $status;
        $handoverRecord->approved_time = Carbon::now();
        $handoverRecord->save();

        // gửi thông báo
        $notification = new Notification();
        $notification->url = route("handoverRecords.show", $handoverRecord->id, false);
        $notification->content = "Biên bản bàn giao, lắp đặt của bạn đã " . ($status == 3 ? 'được duyệt' : 'bị từ chối');
        $notification->status = 0;
        $notification->receiver_id = $handoverRecord->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $handoverRecord->created_by,
            messageFromNotification($notification));

        return $this->responseSuccess($handoverRecord);
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $handoverRecord = HandoverRecord::query()
            ->with(['rows', 'warehouseExports', 'attachments'])
            ->where('id', $id)
            ->firstOrFail();
        return view($this->view . '.show', compact( 'handoverRecord'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        HandoverRecord::findOrFail($id);
        $employees = Employee::getAll();
        $data = HandoverRecord::query()
            ->where('id', $id)
            ->with([
                'rows', 'warehouseExports', 'warehouseExports.products', 'approver', 'attachments'
            ])
            ->first();
        if ($data->approver && $data->approver->info) {
            $data->approver->fullname = $data->approver->info->fullname;
        }
        $data->products = $data->rows;
        return view($this->view . '.edit', compact( 'data', 'employees'));
    }

    /**
     * @param $id
     * @param HandoverRecordUpdateRequest $request
     * @return JsonResponse
     */
    public function update(HandoverRecordUpdateRequest $request, $id)
    {
        $handoverRecord = HandoverRecord::findOrFail($id);
        $warehouse_exports_ids = $request->warehouse_exports_ids;

        $json = new stdClass();
        if (!$this->validateWarehouseExports($warehouse_exports_ids)) {
            $json->success = false;
            $json->mesage = "Phiếu xuất kho không hợp lệ.";
            return response()->json($json);
        }

        $storeData = $request->only(['status', 'approver_id', 'start_warranty_date']);
        $warehouse_exports_ids = $request->warehouse_exports_ids;

        if (isset($storeData['start_warranty_date'])) {
            $storeData['start_warranty_date'] = Carbon::createFromFormat('d/m/Y', $storeData['start_warranty_date']);
        }

        DB::beginTransaction();
        try {
            // save record
            $handoverRecord->fill($storeData);
            $handoverRecord->save();

            if ($request->attachments_delete) {
                FileHelper::deleteFiles($request->attachments_delete, $handoverRecord->id, HandoverRecord::class);
            }

            if ($request->attachments) {
                FileHelper::uploadFiles($request->attachments, 'handover_record', $handoverRecord->id, HandoverRecord::class);
            }

            if ($handoverRecord->status == 2 && !$handoverRecord->attachments->count()) {
                DB::rollBack();
                return $this->responseErrors('Vui lòng upload tài liệu đính kèm', ['attachments' => ['Vui lòng upload tài liệu đính kèm']]);
            }

            // sync warehouse_exports
            $handoverRecord->warehouseExports()->sync($warehouse_exports_ids);

            // sync products
            $products = $request->products;
            $productsSync = [];
            foreach ($products as $product) {
                $productsSync[$product['product_id']] = [
                    'product_name' => $product['product_name'],
                    'code' => $product['code'],
                    'brand_id' => $product['brand_id'],
                    'brand_name' => $product['brand_name'],
                    'model_id' => $product['model_id'],
                    'model_name' => $product['model_name'],
                    'unit_id' => $product['unit_id'],
                    'unit_name' => $product['unit_name'],
                    'qty' => $product['quantity']
                ];
            }
            $handoverRecord->products()->sync($productsSync);

            if ($handoverRecord->status == 2) {
                $notification = new Notification();
                $notification->url = route("handoverRecords.show", $handoverRecord->id, false);
                $notification->content = "Bạn có một biên bản bàn giao, lắp đặt mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $handoverRecord->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $handoverRecord->approver_id,
                    messageFromNotification($notification));
            }
            DB::commit();

            return $this->responseSuccess($handoverRecord);
        } catch (\Exception $e) {
            Log::info($e);
            DB::rollBack();

            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $warehouse_exports_ids
     * @return bool
     */
    function validateWarehouseExports($warehouse_exports_ids)
    {
        $warehouse_exports = WarehouseExport::query()
            ->whereIn('id', $warehouse_exports_ids)
            ->whereIn('status', [1, 7])
            ->get();
        if (count($warehouse_exports) != count($warehouse_exports_ids)) {
            return false;
        }

        $customer_ids = $warehouse_exports->pluck('customer_id')->toArray();

        if (count(array_unique($customer_ids)) !== 1) {
            return false;
        }

        return true;
    }
}
