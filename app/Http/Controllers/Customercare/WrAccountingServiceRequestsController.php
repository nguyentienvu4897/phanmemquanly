<?php

namespace App\Http\Controllers\Customercare;


use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Customers\WrAccountingServiceRequest;
use App\Model\Customers\WrServiceContract;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class WrAccountingServiceRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.wr_accounting_service_requests';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type']));
    }


    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrAccountingServiceRequest::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('WrAccountingServiceRequest.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })

            ->editColumn('wr_service_contract_code', function ($object) {
                if ($object->wr_service_contract) {
                    return '<a href="' . route('WarrantyRepairContracts.show', $object->wr_service_contract_id) . '" title="Xem">' . $object->wr_service_contract->code . '</a>';
                }
                return '';
            })

            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrAccountingServiceRequest::STATUSES);
            })

            ->editColumn('requester', function ($object) {
                return $object->wr_service_contract->employee_create->fullname;
            })

            ->editColumn('customer', function ($object) {
                return $object->customer->code . '-' . $object->customer_name;
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canAccountingService()) {
                    $result = $result . ' <a href="' . route('WrAccountingService.create') .'?wr_accounting_service_request_id='. $object->id.'" title="Hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Hạch toán chí phí</a>';
                }

                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('WrAccountingServiceRequest.edit', $object->id) .'" title="Xóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>  Sửa</a>';
                    $result = $result . ' <a href="' . route('WrAccountingServiceRequest.delete', $object->id) .'" title="Sửa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>  Xóa</a>';
                }

                $result = $result . '</div></div>';
                return $result;
            })

            ->rawColumns(['code', 'status', 'wr_service_contract_code','action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $wr_service_contract_annex = WrServiceContract::where('type', WrServiceContract::PL_GIAM)->where('parent_id', $request->wr_service_contract_id)->where('status', WrServiceContract::PLG_CHO_DUYET)->first();
        if ($wr_service_contract_annex) {
            $message = array(
                "message" => "Đang có phụ lục giảm chưa hoàn thành!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        $data = WrServiceContract::getForAccountingServiceRequest($request->wr_service_contract_id);

        return view($this->view . '.create', compact(['data']));
    }

    /**
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $object = WrServiceContract::query()->find($request->wr_service_contract_id);
        if (!$object->canAccountingCost()) {
            return $this->responseErrors('Hợp đồng không có quyền tạo!');
        }
        $storeData = $request->only([
            'wr_service_contract_id',
            'customer_id',
            'customer_name',
            'status',
            'total_service',
            'total_cost'
        ]);

        DB::beginTransaction();
        try {
            $object = new WrAccountingServiceRequest();
            $object->fill($storeData);
            $object->save();
            $object->generateCode('YCHTDV');
            $costs = $request->costs;

            if ($costs) $object->syncCosts($costs);

            // send notify
            if ($object->status == WrAccountingServiceRequest::CHO_DUYET) {
                $url = route('WrAccountingServiceRequest.show', $object->id, false);
                $content = "Bạn có một yêu cầu hạch toán chi phí cần duyệt từ " . Auth::user()->fullname;
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($object);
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
        $object = WrAccountingServiceRequest::getForShow($id);
        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit ($id)
    {
        $object = WrAccountingServiceRequest::getForShow($id);
        return view($this->view .'.edit', compact('object'));
    }

    /**
     * @return JsonResponse
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = WrAccountingServiceRequest::find($id);
            $object->status = $request->status;
            $object->save();


            // send notify
            if ($object->status == WrAccountingServiceRequest::CHO_DUYET) {
                $url = route('WrAccountingServiceRequest.show', $object->id, false);
                $content = "Bạn có một yêu cầu hạch toán chi phí cần duyệt từ " . Auth::user()->fullname;
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }


    public function reject(Request $request, $id) {
        DB::beginTransaction();
        try {
            $rule = [
                'comment' => 'required'
            ];

            $validate = Validator::make(
                $request->all(),
                $rule
            );

            if ($validate->fails()) {
                return $this->responseErrors('Thao tác thất bại!', $validate->errors());
            }
            $object = WrAccountingServiceRequest::find($id);
            if (!$object->canAccountingService()) {
                return $this->responseErrors('Không có quyền');
            }
            $object->status = WrAccountingServiceRequest::DANG_TAO;
            $object->save();

            $url = route('WrAccountingServiceRequest.show', $object->id, false);
            $content = Auth::user()->fullname.' vừa không duyệt yêu cầu hạch toán cảu bạn';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }


    public function delete ($id) {
        DB::beginTransaction();
        try {
            $object = WrAccountingServiceRequest::find($id);
            $object->costs()->delete();
            $object->delete();
            DB::commit();
            return redirect()->route('WrAccountingServiceRequest.index');
        } catch (Exception $e) {
            dd($e);
            DB::rollBack();
            return $this->responseErrors('Có lỗi xảy ra!');
        }

    }
}
