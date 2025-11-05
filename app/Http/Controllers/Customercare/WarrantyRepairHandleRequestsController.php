<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\ExcelExports\WarrantyRepairHandleRequestExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairHandleStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Sale\Customer;
use App\Model\Sale\DeviceError;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class WarrantyRepairHandleRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_repair_handle_requests';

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
        $objects = WarrantyRepairHandleRequest::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('warrantyRepairHandleRequest.show',
                        $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('request_code', function ($object) {
                return '<a href="' . route('warrantyRepairRequest.show',
                        $object->warranty_repair_request->id) . '" title="Xem">' . $object->warranty_repair_request->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, WarrantyRepairHandleRequest::STATUSES);
            })

            ->editColumn('customer_name', function ($object) {
                $customer = $object->customer ?? null;
                return $customer->code.'-'.$customer->fullname;
            })
            ->editColumn('requester', function ($object) {
                $warranty_repair_request = $object->warranty_repair_request ?? null;
                return $warranty_repair_request->employee_create->info->fullname ?? '';
            })
            ->editColumn('handler', function ($object) {
                return $object->employee_create->info->fullname ?? '';
            })
            ->editColumn('request_received_time', function ($object) {
                $warranty_repair_request = $object->warranty_repair_request ?? null;
                return $warranty_repair_request->approved_time ? Carbon::parse($warranty_repair_request->approved_time)->format("d/m/Y - H:i") : '';
            })
            ->addColumn('products', function ($object) {
                $data = $object->products()->pluck('product_name')->toArray();
                $unique_data = array_unique($data);
                $string = '';
                foreach($unique_data as $p) {
                    $string .= '- ' . $p .'<br>';
                }
                return $string;
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('warrantyRepairHandleRequest.edit',
                            $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('warrantyRepairHandleRequest.delete',
                            $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canCreateRepairInformation()) {
                    $result = $result . ' <a href="'. route('warrantyRepairInformationRequest.create') .'?warranty_repair_handle_request_id='.$object->id.'" title="Tạo phiếu cung cấp thông tin"
                        class="dropdown-item"><i class ="fa fa-angle-right"></i> Tạo phiếu cung cấp thông tin</a>';
                }

                $result = $result. ' <a href="'. route('warrantyRepairHandleRequest.print', $object->id) . '" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In</a>';
                $result = $result . '</div></div>';
                return $result;
            })->editColumn('created_by', function ($warrantyRepairRequest) {
                return $warrantyRepairRequest->employee_create->fullname;
            })->rawColumns(['code', 'status', 'action', 'request_code', 'products'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $wr_request_id = $request->get('warranty_repair_request_id');
        $wr_request = WarrantyRepairRequest::getForDataHandleRequest($wr_request_id);
        $wr_request->wr_request_code = $wr_request->code;
        $wr_request->wr_request_id = $wr_request->id;
        $wr_request->requester = $wr_request->employee_create->fullname;
        $wr_request->request_department_name = $wr_request->employee_create->info->department->name ?? '';
        $wr_request->request_received_time = $wr_request->send_request_time;
        $wr_request->customer_code = $wr_request->customer->code ?? '';
        if (!$wr_request->canHandelRequest()) {
            return view('not_found');
        }
        $company = \Auth::user()->info->company;

        // $productType2 = DeviceError::getProductType2();

        return view($this->view . '.create', compact('wr_request', 'company'));
    }

    /**
     * @param array
     * @return boolean
     */
    public function checkActions($arr) {
        $const_action = 1;
        foreach ($arr as $value) {
            if ($value != $const_action) {
                return false;
            }
        }
        return true;
    }

    // Check cách 2
    // public function checkActions($arr) {
    //     return array_reduce($arr, function ($carry, $item) {
    //         return $carry && ($item == 1);
    //     }, true);
    // }


    /**
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyRepairHandleStoreRequest $request)
    {
        // check xem có quyền tạo
        $warranty_repair_request = WarrantyRepairRequest::query()->find($request->warranty_repair_request_id);
        if (!$warranty_repair_request->canHandelRequest()) {
            return $this->responseErrors('Không có quyền');
        }
        $storeData = $request->only([
            'warranty_repair_request_id',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'customer_address',
            'delivery_place',
            'delivery_place_id',
            'status',
        ]);


        DB::beginTransaction();
        try {
            $products = $request->products;
            $object = new WarrantyRepairHandleRequest();
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $object->fill($storeData);
            $object->customer_type = $customer_type->customer_type;
            $arr_product_actions = array_column($products, 'action_id');

            if ($this->checkActions($arr_product_actions)) {
                $object->status = WarrantyRepairHandleRequest::STATUS_PHONE_CONSULTATION;
            } else {
                $object->status = $storeData['status'];
            }

            $object->save();
            $object->generateCode();

            // sync products
            $object->syncProduct($products, $object->customer_id);


            if ($object->status == WarrantyRepairHandleRequest::STATUS_AWAIT_INFORMATION) {
                $object->send_request_time = Carbon::now();
                $object->save();

                $url = route('warrantyRepairHandleRequest.show', $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Tạo phiếu cung cấp thông tin', $url, 'Bạn có 1 phiếu xử lý sửa chữa - bảo hành chờ cung cấp thông tin');

                // cập nhật trạng thái phiêu yc --> đang xử lý
                $warranty_repair_request = $object->warranty_repair_request;
                $warranty_repair_request->approved_time = Carbon::now();
                $warranty_repair_request->approver_id = auth()->user()->id;
                $warranty_repair_request->status = WarrantyRepairRequest::STATUS_HANDLED;

                $warranty_repair_request->save();
            }
            if ($object->status == WarrantyRepairHandleRequest::STATUS_PHONE_CONSULTATION) {
                $warranty_repair_request = $object->warranty_repair_request;
                $warranty_repair_request->approved_time = Carbon::now();
                $warranty_repair_request->approver_id = auth()->user()->id;
                $warranty_repair_request->status = WarrantyRepairRequest::STATUS_PHONE_CONSULTATION;

                $warranty_repair_request->save();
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
        $object = WarrantyRepairHandleRequest::getForShow($id);
        $object->wr_request_code = $object->warranty_repair_request->code;
        $object->wr_request_id = $object->warranty_repair_request->id;
        $object->requester = $object->warranty_repair_request->employee_create->fullname;
        $object->request_department_name = $object->warranty_repair_request->employee_create->info->department->name;
        $object->request_received_time = $object->warranty_repair_request->send_request_time;
        $object->customer_code = $object->customer->code ?? '';
        $products  = $object->products;
        foreach ($products ?? [] as $key => $product) {
            $deviceErrorIds = [];
            $deviceErrors = $product->device_error_manage ? $product->device_error_manage->toArray() : [];
            if ($deviceErrors) {
                $deviceErrorIds = collect($deviceErrors)->pluck('device_error_id')->toArray();
            }
            $object->products[$key]['device_error_id'] = $deviceErrorIds;
        }

        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = WarrantyRepairHandleRequest::getForShow($id);
        $object->wr_request_code = $object->warranty_repair_request->code;
        $object->wr_request_id = $object->warranty_repair_request->id;
        $object->requester = $object->warranty_repair_request->employee_create->fullname;
        $object->request_department_name = $object->warranty_repair_request->employee_create->info->department->name;
        $object->request_received_time = $object->warranty_repair_request->send_request_time;
        $object->customer_code = $object->customer->code ?? '';
        $products  = $object->products;
        foreach ($products ?? [] as $key => $product) {
            $deviceErrorIds = [];
            $deviceErrors = $product->device_error_manage ? $product->device_error_manage->toArray() : [];
            if ($deviceErrors) {
                $deviceErrorIds = collect($deviceErrors)->pluck('device_error_id')->toArray();
            }
            $object->products[$key]['device_error_id'] = $deviceErrorIds;
        }
        $company = \Auth::user()->info->company;
        // $productType2 = DeviceError::getProductType2();

        return view($this->view . '.edit', compact('object', 'company'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyRepairHandleStoreRequest $request, $id)
    {
        $warranty_repair_handle_request = WarrantyRepairHandleRequest::findOrFail($id);

        $storeData = $request->only([
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'delivery_place',
            'delivery_place_id',
            'status',
        ]);

        DB::beginTransaction();
        try {
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $products = $request->products;
            $warranty_repair_handle_request->fill($storeData);
            $warranty_repair_handle_request->customer_type = $customer_type->customer_type;

            $arr_product_actions = array_column($products, 'action_id');

            if ($this->checkActions($arr_product_actions)) {
                $warranty_repair_handle_request->status = WarrantyRepairHandleRequest::STATUS_PHONE_CONSULTATION;
            } else {
                $warranty_repair_handle_request->status = $storeData['status'];
            }

            $warranty_repair_handle_request->save();

            // sync products
            $productsSync = [];
            foreach ($products as $product) {
                $productsSync[$product['product_id']] = $product;
            }

            $warranty_repair_handle_request->syncProduct($products, $warranty_repair_handle_request->customer_id);

            if ($warranty_repair_handle_request->status == WarrantyRepairHandleRequest::STATUS_AWAIT_INFORMATION) {
                $warranty_repair_handle_request->send_request_time = Carbon::now();
                $warranty_repair_handle_request->save();

                // cập nhật trạng thái phiêu yc --> đang xử lý
                $warranty_repair_request = $warranty_repair_handle_request->warranty_repair_request;
                $warranty_repair_request->approved_time = Carbon::now();
                $warranty_repair_request->approver_id = auth()->user()->id;
                $warranty_repair_request->status = WarrantyRepairRequest::STATUS_HANDLED;
                $warranty_repair_request->save();
            }

            if ($warranty_repair_handle_request->status == WarrantyRepairHandleRequest::STATUS_PHONE_CONSULTATION) {
                $warranty_repair_request = $warranty_repair_handle_request->warranty_repair_request;
                $warranty_repair_request->approved_time = Carbon::now();
                $warranty_repair_request->approver_id = auth()->user()->id;
                $warranty_repair_request->status = WarrantyRepairRequest::STATUS_PHONE_CONSULTATION;

                $warranty_repair_request->save();
            }

            DB::commit();
            return $this->responseSuccess($warranty_repair_handle_request);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $warranty_repair_handel_request = WarrantyRepairHandleRequest::findOrFail($id);
        if($warranty_repair_handel_request->status == WarrantyRepairHandleRequest::STATUS_CREATING) {
            //Cập nhật lại trạng thái cho phiếu yêu cầu
            $wr_request = $warranty_repair_handel_request->warranty_repair_request;
            $wr_request->status = WarrantyRepairRequest::STATUS_WAITING_HANDLE;
            $wr_request->approved_time = null;
            $wr_request->approver_id = null;
            $wr_request->save();

            $warranty_repair_handel_request->products()->delete();
            $warranty_repair_handel_request->delete();
        }

        return redirect()->route('warrantyRepairHandleRequest.index');
    }


    public function reject(Request $request, $id)
    {
        $rule = [
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $object = WarrantyRepairHandleRequest::findOrFail($id);
        $object->comment = $request->comment;
        $object->status = WarrantyRepairHandleRequest::STATUS_CREATING;
        $object->save();

        return $this->responseSuccess($object, 'Thao tác thành công!');
    }

    public function print(Request $request, $id) {

        $object = WarrantyRepairHandleRequest::getForShow($id);
        $object->wr_request_code = $object->warranty_repair_request->code;
        $object->wr_request_id = $object->warranty_repair_request->id;
        $object->requester = $object->warranty_repair_request->employee_create->fullname;
        $object->request_department_name = $object->warranty_repair_request->employee_create->info->department->name;
        $object->request_received_time = $object->warranty_repair_request->send_request_time;
        $object->customer_code = $object->customer->code ?? '';
        $report = ReportTemplate::findOrFail(ReportTemplate::PHIEU_XU_LY_YEU_CAU_KIEM_TRA_BH_SC);
        $template = fillReport($report->template, $object->print_data);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function printList(Request $request)
    {
        $objects = WarrantyRepairHandleRequest::searchByFilter($request)->get();

        $result['THOI_GIAN'] = ($request->startDate ? Carbon::parse($request->startDate)->format('d/m/Y') : '') .' - ' . ($request->endDate ? Carbon::parse($request->endDate)->format('d/m/Y') : '');
        $result['PHONG_YEU_CAU'] = '';
        $result['CHI_TIET'] = WarrantyRepairHandleRequest::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_XU_LY_YEU_CAU_KIEM_TRA_BH_SC)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = WarrantyRepairHandleRequest::searchByFilter($request)->get();
        $result['THOI_GIAN'] = ($request->startDate ? Carbon::parse($request->startDate)->format('d/m/Y') : '') .' - ' . ($request->endDate ? Carbon::parse($request->endDate)->format('d/m/Y') : '');
        $result['PHONG_YEU_CAU'] = '';
        $result['CHI_TIET'] = WarrantyRepairHandleRequest::getListTableAttribute($objects);

        return (new WarrantyRepairHandleRequestExcel())
            ->forData($result)
            ->download('danh_sach_phieu_xu_ly_yc_kt_bh_sc.xlsx');

    }
}
