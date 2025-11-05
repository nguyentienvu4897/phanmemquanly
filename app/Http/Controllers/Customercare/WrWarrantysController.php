<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairContractStoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrWarrantyStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Product\Unit;
use App\Services\Sale\WarrantyRepairSupportAccountingService;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Product;
use Illuminate\Support\Facades\Validator;

class WrWarrantysController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.wr_warrantys';

    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrServiceContract::searchByFilter($request, 'warranty');
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('WrWarrantys.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                if ($object->type == WrServiceContract::HOP_DONG) {
                    return getStatus($object->status, WrServiceContract::STATUSES);
                }
                return getStatus($object->status, WrServiceContract::STATUSES_WARRANTY);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('WrWarrantys.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('WrWarrantys.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                if ($object->canAssignTask()) {
                    $result = $result . ' <a href="' . route('WrAssignTasks.create') . '?wr_service_contract_id='.$object->id.'" title="Tạo phiếu giao việc" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo phiếu giao việc</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('total_after_vat', function ($object) {
                return number_format($object->total_after_vat);
            })
            ->editColumn('customer', function ($object) {
                return $object->customer->code . ' - ' . $object->customer_name;
            })
            ->editColumn('contact_user', function ($object) {
                return $object->customer_contact_name.' - '.$object->customer_contact_phones;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $data = WrServiceQuotation::getForShow($request->wr_service_quotation_id, 'warranty');
        $data->code = '';
        $data->customer_fax = $data->customer->fax;
        $data->customer_identity_card_number = $data->customer->identity_card_number;
        $data->customer_grant_date = $data->customer->grant_date;
        $data->customer_grant_location = $data->customer->grant_date;

        $data->customer_account_number = $data->customer->account_number;
        $data->customer_account_name = $data->customer->account_name;
        $data->customer_bank_name = $data->customer->bank_name;
        $data->customer_bank_province = $data->customer->bank_province->name ?? "";
        $data->customer_bank_branch = $data->customer->bank_branch;

        $result = $data->toArray();

        $result['product_repairs'] = [];
        $result['merchandises'] = [];
        $result['extend_products'] = [];
        foreach ($result['costs'] as $key => $cost) {
            $result['costs'][$key]['price'] = 0;
            $result['costs'][$key]['repair_price'] = 0;
        }

        return view($this->view . '.create', compact(['result']));
    }

    /**
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function store(WrWarrantyStoreRequest $request)
    {
        $storeData = $request->only([
            'code',
            'warranty_repair_request_id',
            'warranty_repair_handle_request_id',
            'wr_information_id',
            'wr_service_quotation_id',
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'customer_type',
            'delivery_place',

            'customer_tax',
            'customer_identity_card_number',
            'customer_grant_date',
            'customer_grant_location',
            'customer_deputy_id',
            'customer_deputy_name',
            'customer_deputy_role',

            'customer_account_number',
            'customer_account_name',
            'customer_bank_name',
            'customer_bank_province',
            'customer_bank_branch',
            'note',
            'template',
            'footer',
            'status',
            'vat_percent',
            'vat_cost',
            'total_after_vat',
            'total_before_vat',

        ]);
        DB::beginTransaction();
        try {
            $object = new WrServiceContract();
            $object->fill($storeData);
            $object->type = WrServiceContract::BAO_HANH;
            $object->save();

            $costs = $request->costs;
            $product_warrantys = $request->product_warrantys;

            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrServiceContractProduct::WARRANTY);
            }

            if ($costs) $object->syncCosts($costs);

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = WrServiceContract::getForShow($id);
        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = WrServiceContract::getForShow($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        return view($this->view . '.edit', compact('object'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function update(WrWarrantyStoreRequest $request, $id)
    {
        $object = WrServiceContract::findOrFail($id);

        $storeData = $request->only([
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'customer_type',

            'customer_tax',
            'customer_identity_card_number',
            'customer_grant_date',
            'customer_grant_location',
            'customer_deputy_id',
            'customer_deputy_name',
            'customer_deputy_role',

            'customer_account_number',
            'customer_account_name',
            'customer_bank_name',
            'customer_bank_province',
            'customer_bank_branch',
            'note',
            'template',
            'footer',

            'status',
            'warranty',
            'vat_percent',
            'vat_cost',
            'total_after_vat',
            'total_before_vat',
        ]);

        DB::beginTransaction();
        try {
            $object->fill($storeData);
            $object->save();

            $costs = $request->costs;
            $product_warrantys = $request->product_warrantys;
            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrServiceContractProduct::WARRANTY);
            }

            if ($costs) $object->syncCosts($costs);

            if ($object->status == WrServiceContract::BH_DA_DUYET) {
                $url = route('WrWarrantys.show', $object->id, false);
                $content = "Phiếu bảo hành ". $object->code ." đã được duyệt bởi " . Auth::user()->fullname;
                NotificationHelper::sendNotify($object->created_by, $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($object);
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
        $object = WrServiceContract::findOrFail($id);
        if ($object->canEdit()) {
            $object->delete();
        }
        return redirect()->route('WrWarrantys.index');
    }


    public function reject (Request $request, $id) {
        $object = WrServiceContract::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền');
        }

        $validate = Validator::make(
            $request->all(),
            [
                'comment' => 'required',

            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại', $validate->errors());
        }

        $object->comment = $request->comment;
        $object->status = WrServiceContract::STATUS_CREATING;
        $object->save();

        return $this->responseSuccess('Thao tác thành công!');
    }

}
