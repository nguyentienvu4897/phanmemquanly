<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Customers\WarrantyRequest;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Model\Customers\HandoverAcceptanceRecord;

class WarrantyRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_requests';

    public function index()
    {
        return view($this->view . '.index');
    }

    public function all()
    {
        return view($this->view . '.all');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $warrantyRequests = WarrantyRequest::searchByFilter($request);
        return Datatables::of($warrantyRequests)
            ->editColumn('created_at', function ($warrantyRequest) {
                return $warrantyRequest->created_at ? $warrantyRequest->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($warrantyRequest) {
                return '<a href="' . route('warrantyRequest.show',
                        $warrantyRequest->id) . '" title="Xem">' . $warrantyRequest->code . '</a>';
            })
            ->editColumn('status', function ($warrantyRequest) {
                return getStatus($warrantyRequest->status, WarrantyRequest::STATUSES);
            })->addColumn('action', function ($warrantyRequest) use ($request) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($warrantyRequest->status == WarrantyRequest::STATUS_CREATING || $warrantyRequest->status == WarrantyRequest::STATUS_REJECTED) {
                    $result = $result . ' <a href="' . route('warrantyRequest.edit',
                            $warrantyRequest->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('warrantyRequest.delete',
                            $warrantyRequest->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                    $result = $result . '</div></div>';
                } elseif ($warrantyRequest->status == WarrantyRequest::STATUS_APPROVED && $request->type == 'all') {
                    $result = $result . ' <a href="#" title="Hỗ trợ qua điện thoại" data-id="' . $warrantyRequest->id . '" data-code="' . $warrantyRequest->code . '" data-toggle="modal" data-target="#supportViaMobileModal"
                                        class="dropdown-item support-via-mobile"><i class ="fa fa-angle-right"></i>   Hỗ trợ qua điện thoại</a>';
                    $result = $result . ' <a href="' . route('warrantyWork.create',
                            ['warranty_request_id' => $warrantyRequest->id]) . '" title="Xóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Giao việc</a>';
                    $result = $result . '</div></div>';
                }
                return $result;
            })->editColumn('created_by', function ($warrantyRequest) {
                return $warrantyRequest->employee_create->fullname;
            })->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        return view($this->view . '.create');
    }

    /**
     * @param WarrantyStoreRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyStoreRequest $request)
    {
        $storeData = $request->only([
            'customer_id',
            'customer_name',
            'customer_mobile',
            'customer_address',
            'description',
            'note',
            'status'
        ]);

        DB::beginTransaction();
        try {
            $warranty_request = new WarrantyRequest();
            $warranty_request->fill($storeData);
            $warranty_request->save();
            $warranty_request->generateCode();

            // sync products
            $products = $request->products;
            $productsSync = [];
            foreach ($products as $product) {
                $productsSync[$product['product_id']] = $product;
            }
            $warranty_request->products()->sync($productsSync);

            if ($warranty_request->status == WarrantyRequest::STATUS_WAITING_APPROVE) {
                $this->sendNotifyToCustomerCare($warranty_request);
            }

            DB::commit();
            return $this->responseSuccess($warranty_request);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $warranty_request = WarrantyRequest::query()
            ->with(['rows', 'rows.product'])
            ->where('id', $id)
            ->firstOrFail();
        $products = HandoverAcceptanceRecord::getWarrantyData($warranty_request);
        return view($this->view . '.show', compact('warranty_request', 'products'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function approve($id, Request $request)
    {
        $status = $request->get('status');
        if (!in_array($status, [WarrantyRequest::STATUS_APPROVED, WarrantyRequest::STATUS_REJECTED])) {
            abort(400);
        }
        $warranty_request = WarrantyRequest::findOrFail($id);
        $warranty_request->status = $status;
        $warranty_request->approved_time = Carbon::now();
        $warranty_request->save();

        // gửi thông báo
        $notification = new Notification();
        $notification->url = route("warrantyRequest.show", $warranty_request->id, false);
        $notification->content = "Yêu cầu bảo hành của bạn đã " . ($status == 3 ? 'được duyệt' : 'bị từ chối');
        $notification->status = 0;
        $notification->receiver_id = $warranty_request->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $warranty_request->created_by,
            messageFromNotification($notification));

        return $this->responseSuccess($warranty_request);
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $warranty_request = WarrantyRequest::query()
            ->with(['rows', 'rows.product', 'customer'])
            ->where('id', $id)
            ->firstOrFail();


        $products = HandoverAcceptanceRecord::getWarrantyData($warranty_request);

        $customer = $warranty_request->customer;
        $phones = explode(', ', $customer->mobile);
        $contactInfos = $customer->contacts()->select('phones')->addSelect(DB::raw("CONCAT(fullname, ' - ' , phones) AS phone"))->get();;

        return view($this->view . '.edit', compact('warranty_request', 'products', 'phones', 'contactInfos'));
    }

    /**
     * @param $id
     * @param WarrantyStoreRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyStoreRequest $request, $id)
    {
        $warranty_request = WarrantyRequest::findOrFail($id);

        $storeData = $request->only([
            'customer_id',
            'customer_name',
            'customer_mobile',
            'customer_address',
            'description',
            'note',
            'status'
        ]);

        DB::beginTransaction();
        try {
            $warranty_request->fill($storeData);
            $warranty_request->save();

            // sync products
            $products = $request->products;
            $productsSync = [];
            foreach ($products as $product) {
                $productsSync[$product['product_id']] = $product;
            }
            $warranty_request->products()->sync($productsSync);

            if ($warranty_request->status == WarrantyRequest::STATUS_WAITING_APPROVE) {
                $this->sendNotifyToCustomerCare($warranty_request);
            }

            DB::commit();
            return $this->responseSuccess($warranty_request);
        } catch (\Exception $e) {
            DB::rollBack();
            $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $warranty_request = WarrantyRequest::findOrFail($id);
        $warranty_request->rows()->delete();
        $warranty_request->delete();

        return redirect()->route('warrantyRequest.index');
    }

    public function sendNotifyToCustomerCare($warranty_request)
    {
        $users = Employee::whereHas('roles', function ($q) {
            $q->where('name', 'Chăm sóc khách hàng');
        })->get();

        foreach ($users as $user) {
            $notification = new Notification();
            $notification->url = route("warrantyRequest.show", $warranty_request->id, false);
            $notification->content = "Bạn có một yêu cầu bảo hành cần duyệt từ " . Auth::user()->fullname;
            $notification->status = 0;
            $notification->receiver_id = $user->id;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $user->id,
                messageFromNotification($notification));
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markSupportViaMobile(Request $request)
    {
        $warranty_request = WarrantyRequest::findOrFail($request->get('warranty_request_id'));
        $storeData = $request->only([
            'description_problem',
            'reason',
            'how_to_fix'
        ]);
        $warranty_request->fill($storeData);
        $warranty_request->status = WarrantyRequest::STATUS_SUPPORTED_VIA_MOBILE;
        $warranty_request->save();

        return back();
    }
}
