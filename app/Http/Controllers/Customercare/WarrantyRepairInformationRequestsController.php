<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\ExcelExports\WarrantyRepairInfomationRequestExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairInformationStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Serial;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceQuotationProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Customers\WrServiceQuotationCost;
use App\Model\Customers\WrServiceQuotationExtendProduct;
use App\Model\Customers\WrServiceQuotationExtendProductService;
use App\Model\Customers\WrServiceQuotationExtendProductServiceItem;
use App\Model\Customers\WrServiceQuotationProductItem;
use App\Model\Customers\WrServiceQuotationProductService;
use App\Services\PrintTemplate\WarrantyRepairServiceQuotationPrint;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use App\Model\Sale\DeviceError;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Product;
use Illuminate\Support\Facades\Log;
use Response;
use Validator;
use \stdClass;

class WarrantyRepairInformationRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_repair_information_requests';

    public function index(Request $request)
    {
        $permission = $request->permission ?? 'index';
        return view($this->view . '.index', compact(['permission']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrServiceQuotation::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('customer', function ($object) {
                return $object->customer->code. ' - ' . $object->customer->fullname;
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('warrantyRepairInformationRequest.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('wr_handle_request_code', function ($object) {
                return '<a href="' . route('warrantyRepairHandleRequest.show', $object->warranty_repair_handle_request->id) . '" title="Xem">' . $object->warranty_repair_handle_request->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrServiceQuotation::STATUSES);
            })
            ->editColumn('status_warranty', function ($object) {
                return getStatus($object->status_warranty, WrServiceQuotation::STATUSES_WARRANTY);
            })
            ->editColumn('requester', function ($object) {
                $wr_request = $object->warranty_repair_request;
                $info = $wr_request->employee_create->info ?? null;
                return $info ? ($info->fullname . ' - ' . $info->telephone)  : '';
            })
            ->editColumn('request_received_time', function ($object) {
                $wr_handle_request = $object->warranty_repair_handle_request;
                if ($wr_handle_request) {
                    return $wr_handle_request->send_request_time ? Carbon::parse($wr_handle_request->send_request_time)->format('d/m/Y - H:i') : '';
                }
                return '';
            })
            ->editColumn('created_by', function ($warrantyRepairRequest) {
                return $warrantyRepairRequest->employee_create->fullname;
            })
            ->addColumn('action', function ($object) use ($request) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route(
                        'warrantyRepairInformationRequest.edit', $object->id ) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('warrantyRepairInformationRequest.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i> Xóa</a>';
                    }
                if ($object->canCreateQuotation()) {
                    $result = $result . ' <a href="' . route(
                        'WarrantyRepairServiceQuotations.create') . '?wr_information_request_id='.$object->id.'" title="Tạo báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i> Tạo báo giá dịch vụ</a>';
                    $result = $result . ' <a href="' . route('warrantyRepairInformationRequest.show', $object->id).'" title="Từ chối tiếp nhận" class="dropdown-item"><i class ="fa fa-angle-right"></i> Từ chối tiếp nhận</a>';
                }

                $result = $result . ' <a href="' . route('warrantyRepairInformationRequest.print', $object->id) . '" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i> In</a>';

                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'wr_handle_request_code', 'status_warranty'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = WrServiceQuotation::getForShow($id);
        $object->customer_code = $object->customer->code;
        $object['warranty_repair_handle_request_code'] = $object->warranty_repair_handle_request->code;
        $object['warranty_repair_handle_request_id'] = $object->warranty_repair_handle_request_id;
        $object['handle_received_time'] = $object->warranty_repair_handle_request->send_request_time;

        $warranty_repair_request = $object->warranty_repair_request;
        $object['requester'] = $warranty_repair_request->employee_create->info->fullname;
        $object['department_requester'] = $warranty_repair_request->employee_create->info->department->name;

        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $object = WarrantyRepairHandleRequest::query()
            ->with([
                'warranty_repair_request.employee_create.info.department',
                'products' => function ($q) {
                    $q->with(['product'])->where('action_id', 2);
                }
            ])
            ->where('id', $request->get('warranty_repair_handle_request_id'))
            ->firstOrFail();
        $object->customer_code = $object->customer->code;
        $object['customer'] = [
            'contact' => [
                'phones' => $object->customer_contact_phones,
                'fullname' => $object->customer_contact_name,
                'id' => $object->customer_contact_id,
            ]
        ];
        $object['warranty_repair_handle_request_id'] = $object->id;
        $object['warranty_repair_handle_request_code'] = $object->code;
        $warranty_repair_request = $object->warranty_repair_request;
        $object['requester'] = $warranty_repair_request->employee_create->info->fullname;
        $object['department_requester'] = $warranty_repair_request->employee_create->info->department->name;
        $object['handle_received_time'] = $object->send_request_time;

        $products = $object->products;
        $productsArr = [];

        foreach ($products as $key => $product) {
            $device_error_detail = $product->device_error_detail;
            if (!$device_error_detail) continue;
            $product->device_error_name = $device_error_detail['device_error_name'];
            $product->device_error_id = $device_error_detail['device_error_id'];
            $product->engineering_work = $device_error_detail['engineering_work'];
            $product->sell_engineering_work = $device_error_detail['sell_engineering_work'];
            // $product->choose_product_items = $device_error_detail['choose_product_items'];
            $product->choose_services = $device_error_detail['choose_services'];
            $product->product_items = $device_error_detail['product_items'];
            $product->services = $device_error_detail['services'];
            $product->device_error_old = $device_error_detail['device_error_old'];
            $product->type_do = 'repair';

            if( count($product->device_error_old) > 1) {
                foreach ($product->device_error_old as $item) {
                    $product_ = clone $product;
                    $product_->device_error_name = $item['device_error_name'];
                    $product_->device_error_id = $item['device_error_id'];
                    $product_->engineering_work = $item['engineering_work'];
                    $product_->sell_engineering_work = $item['sell_engineering_work'];
                    $product_->choose_services = @$item['services'] ?? [];
                    $product_->product_items = @$item['product_items'] ?? [];
                    $product_->services = @$item['services'] ?? [];
                    $product_->type_do = 'repair';

                    $products->push($product_);
                }

                $products->forget($key);
            }
        }

        $object['product_repairs'] = $products->values();

        $object['product_warrantys'] = [];
        $object['extend_products'] = [];
        $costs = [
            [
                'cost_id' => 1
            ],
            [
                'cost_id' => 2
            ],
            [
                'cost_id' => 3
            ],
            [
                'cost_id' => 4
            ],
            [
                'cost_id' => 5
            ],
        ];
        $object['costs'] = $costs;

        return view($this->view . '.create', compact(['object']));
    }

    public function getRepairProduct(Request $request)
    {
        $device_error_ids = $request->device_error_id;
        if (!$device_error_ids) {
            return $this->responseErrors();
        }
        $product = $request->all();
        $company = \Auth::user()->info->company;
        $engineering_work = 0;
        $sell_engineering_work = 0;
        $services = [];
        $product_items = [];
        $productsArr = [];
        foreach ($device_error_ids as $error_id) {
            $deviceObj = DeviceError::where('id', $error_id)->first();
            $device_error_name = $deviceObj->name;
            $engineering_work = $company->work_price * $deviceObj->recipe_work_norm;
            $sell_engineering_work = $deviceObj->price;
            $device_error_id = $deviceObj->id;
            $device_error_old = [
                'device_error_name' => $deviceObj->name,
                'engineering_work' => $company->work_price * $deviceObj->recipe_work_norm,
                'sell_engineering_work' => $deviceObj->price
            ];
            foreach ($deviceObj->device_error_costs as $device_error_cost) {
                $item = [
                    'cost_id' => $device_error_cost->cost_id,
                    'price' => $device_error_cost->price,
                    'sell_price' => $device_error_cost->price_service,
                    'cost_name' => $device_error_cost->cost->name,
                    'type' => 1
                ];
                $services[] = $item;
                $device_error_old['service'][] = $item;
            }

            foreach ($deviceObj->product_items as $product_item) {
                $productData = $product_item->product->data ?? null;
                $item = [
                    'product_id' => $product_item->product_id,
                    'price' => 0,
                    'sell_price' => $product_item->product->base_price,
                    'unit_id' => $product_item->product->base_unit->id,
                    'unit_name' => $product_item->product->base_unit->name,
                    'product_name' => $product_item->product->name,
                    'units' => $productData['units'] ?? []
                ];
                $product_items[] = $item;
                $device_error_old['product_items'][] = $item;
            }
            $unique = array_unique(array_map(function($element) {
                return [
                  'cost_id' => $element['cost_id'],
                  'sell_price' => $element['sell_price'],
                ];
            }, $services), SORT_REGULAR);
            $service_arr = array_intersect_key($services, $unique);

            $unique = array_unique(array_map(function($element) {
                return [
                  'product_id' => $element['product_id'],
                  'sell_price' => $element['sell_price'],
                ];
            }, $product_items), SORT_REGULAR);
            $product_item_arr = array_intersect_key($product_items, $unique);
            $productsArr[] = [
                'product_no_sale_name' => $product['product_no_sale_name'] ?? '',
                'choose_services' => $service_arr,
                // 'choose_product_items' => $product_item_arr,
                'brand_name' => $product['brand_name'],
                'brand_id' => $product['brand_id'],
                'device_error_id' => $device_error_id,
                'device_error_name' => $device_error_name,
                'engineering_work' => $engineering_work,
                'sell_engineering_work' => $sell_engineering_work,
                'handover_acceptance_record_code' => null,
                'model_name' => $product['model_name'],
                'model_id' => $product['model_id'],
                'product_id' => $product['product_id'],
                'product' => $product,
                'serials' => $product['serials'] ?? [],
                'add_serial' => false,
                'qty' => $product['qty'],
                'product_name' => $product['product_name'],
                'product_items' => $product_item_arr,
                'type' => $product['type'],
                'type_do' => 'repair',
                'services' => $service_arr,
                'device_error' => $product['device_errors'] ?? '',
                'device_error_old' => $device_error_old
            ];
        }

        return $this->responseSuccess($productsArr);
    }

    /**
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyRepairInformationStoreRequest $request)
    {
        $storeData = $request->only([
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'footer',
            'note',
            'quotation_term',
            'status',
            'warranty_repair_handle_request_id',
            'warranty_repair_request_id',
            'delivery_place',
            'delivery_place_id',
            'requester',
            'department_requester'
        ]);
        DB::beginTransaction();
        try {

            $warranty_repair_handle_request = WarrantyRepairHandleRequest::query()->find($request->warranty_repair_handle_request_id);
            if (!$warranty_repair_handle_request->canCreateRepairInformation()) {
                return $this->responseErrors('Không có quyền!');
            }

            $object = new WrServiceQuotation();
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $storeData['type'] = WrServiceQuotation::INFORMATION;
            $object->fill($storeData);
            $object->customer_type = $customer_type->customer_type;
            $object->save();
            $object->generateCode();

            // sync products
            $extend_products = $request->extend_products;
            $costs = $request->costs;
            $product_repairs = $request->product_repairs;
            $product_warrantys = $request->product_warrantys;
            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrServiceQuotationProduct::WARRANTY);
            }
            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrServiceQuotationProduct::REPAIR);
            }
            if ($extend_products) $object->syncExtendProducts($extend_products);
            if ($costs) $object->syncCosts($costs);

            // cập nhật trạng thái vè phiếu yc --> đã có phiếu cctt
            if ($object->status == WrServiceQuotation::STATUS_CREATING) {
                $wr_handle_request = $object->warranty_repair_handle_request;
                $wr_handle_request->status = WarrantyRepairHandleRequest::STATUS_CREATING_INFORMATION;
                $wr_handle_request->save();

                $wr_request = $object->warranty_repair_request;
                $wr_request->status = WarrantyRepairRequest::STATUS_CREATING_INFORMATION;
                $wr_request->save();
            }
            if  ($object->status == WrServiceQuotation::STATUS_WAITING_QUOTATION) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();

                if ($product_warrantys) {
                    $object->createWrWarranty($product_warrantys, $request->warranty);
                    $object->status_warranty = WrServiceQuotation::DA_TAO_PHIEU_BAO_HANH;
                    $object->has_warranty = 1;
                    $object->save();
                }

                $wr_request = $object->warranty_repair_request;
                $wr_request->status = WarrantyRepairRequest::STATUS_HAS_INFORMATION;
                $wr_request->save();

                // cập nhật trạng thái về phiêu xử lý
                $wr_handle_request = $object->warranty_repair_handle_request;
                $wr_handle_request->status = WarrantyRepairHandleRequest::STATUS_HAS_INFORMATION;
                $wr_handle_request->approved_time = Carbon::now();
                $wr_handle_request->approver_id = auth()->user()->id;
                $wr_handle_request->save();

                // gửi notify
                if (count($product_repairs) > 0 || count($extend_products) > 0) {
                    $content = "Bạn có phiếu cung cấp thông tin cần làm báo giá từ" . auth()->user()->fullname;
                    $url = route('warrantyRepairInformationRequest.index') . '?permission=waiting_create_quotation';
                    NotificationHelper::sendNotify($wr_request->created_by, $url, $content);
                }
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            \Log::error($e);
            return $this->responseErrors($e->getMessage());
        }
    }



    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = WrServiceQuotation::getForShow($id);
        $object->customer_code = $object->customer->code;
        $object['warranty_repair_handle_request_code'] = $object->warranty_repair_handle_request->code;
        $object['warranty_repair_handle_request_id'] = $object->warranty_repair_handle_request_id;
        $object['handle_received_time'] = $object->warranty_repair_handle_request->send_request_time;

        $warranty_repair_request = $object->warranty_repair_request;
        $object['requester'] = $warranty_repair_request->employee_create->info->fullname;
        $object['department_requester'] = $warranty_repair_request->employee_create->info->department->name;

        return view($this->view . '.edit', compact('object'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyRepairInformationStoreRequest $request, $id)
    {
        $object = WrServiceQuotation::findOrFail($id);
        $storeData = $request->only([
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'footer',
            'note',
            'quotation_term',
            'status',
            'warranty_repair_handle_request_id',
            'warranty_repair_request_id',
            'delivery_place',
            'delivery_place_id',
            'requester',
            'department_requester'
        ]);
        DB::beginTransaction();
        try {
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $object->fill($storeData);
            $object->customer_type = $customer_type->customer_type;
            $object->save();
            $object->generateCode();

            // sync products
            $extend_products = $request->extend_products;
            $costs = $request->costs;
            $product_repairs = $request->product_repairs;
            $product_warrantys = $request->product_warrantys;
            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrServiceQuotationProduct::WARRANTY);
            }
            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrServiceQuotationProduct::REPAIR);
            }
            if ($extend_products) $object->syncExtendProducts($extend_products);
            if ($costs) $object->syncCosts($costs);

            // cập nhật trạng thái vè phiếu yc --> đã có phiếu cctt
            if ($object->status == WrServiceQuotation::STATUS_CREATING) {
                $wr_handle_request = $object->warranty_repair_handle_request;
                $wr_handle_request->status = WarrantyRepairHandleRequest::STATUS_CREATING_INFORMATION;
                $wr_handle_request->save();

                $wr_request = $object->warranty_repair_request;
                $wr_request->status = WarrantyRepairRequest::STATUS_CREATING_INFORMATION;
                $wr_request->save();
            }

            if  ($object->status == WrServiceQuotation::STATUS_WAITING_QUOTATION) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();

                if ($product_warrantys) {
                    $object->createWrWarranty($product_warrantys, $request->warranty);
                    $object->status_warranty = WrServiceQuotation::DA_TAO_PHIEU_BAO_HANH;
                    $object->has_warranty = 1;
                    $object->save();
                }

                $wr_request = $object->warranty_repair_request;
                $wr_request->status = WarrantyRepairRequest::STATUS_HAS_INFORMATION;
                $wr_request->save();

                // cập nhật trạng thái về phiêu xử lý
                $wr_handle_request = $object->warranty_repair_handle_request;
                $wr_handle_request->status = WarrantyRepairHandleRequest::STATUS_HAS_INFORMATION;
                $wr_handle_request->approved_time = Carbon::now();
                $wr_handle_request->approver_id = auth()->user()->id;
                $wr_handle_request->save();

                // gửi notify
                if (count($product_repairs) > 0 || count($extend_products) > 0) {
                    $content = "Bạn có phiếu cung cấp thông tin cần làm báo giá từ" . auth()->user()->fullname;
                    $url = route('warrantyRepairInformationRequest.index') . '?permission=waiting_create_quotation';
                    NotificationHelper::sendNotify($wr_request->created_by, $url, $content);
                }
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
        $object = WrServiceQuotation::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        }
        if ($object->status == WrServiceQuotation::STATUS_CREATING || $object->status == WrServiceQuotation::STATUS_UN_APPROVE) {
            $wr_handle_request = $object->warranty_repair_handle_request;
            $wr_handle_request->status = WarrantyRepairHandleRequest::STATUS_AWAIT_INFORMATION;
            $wr_handle_request->save();

            $wr_request = $object->warranty_repair_request;
            $wr_request->status = WarrantyRepairRequest::STATUS_HANDLED;
            $wr_request->save();
            WrServiceQuotationExtendProductServiceItem::query()->where('wr_service_quotation_id', $object->id)->delete();
            WrServiceQuotationExtendProductService::query()->where('wr_service_quotation_id', $object->id)->delete();
            WrServiceQuotationExtendProduct::query()->where('wr_service_quotation_id', $object->id)->delete();
            WrServiceQuotationProductItem::query()->where('wr_service_quotation_id', $object->id)->delete();
            WrServiceQuotationProductService::query()->where('wr_service_quotation_id', $object->id)->delete();
            WrServiceQuotationProduct::query()->where('wr_service_quotation_id', $object->id)->delete();
            WrServiceQuotationCost::query()->where('wr_service_quotation_id', $object->id)->delete();
            $object->delete();
        }

        return redirect()->route('warrantyRepairInformationRequest.index');
    }

    public function printList(Request $request)
    {
        $objects = WrServiceQuotation::searchByFilter($request)->get();
        $printService = new WarrantyRepairServiceQuotationPrint();
        $data = $printService->getTableListWrInfomationRequest($objects);
        $result['THOI_GIAN'] = ($request->startDate ? Carbon::parse($request->startDate)->format('d/m/Y') : '') .' - ' . ($request->endDate ? Carbon::parse($request->endDate)->format('d/m/Y') : '');
        $result['PHONG_YEU_CAU'] = '';
        $result['CHI_TIET'] = $data;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_CUNG_CAP_THONG_TIN_LAM_BAO_GIA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = WrServiceQuotation::searchByFilter($request)->get();
        $printService = new WarrantyRepairServiceQuotationPrint();
        $data = $printService->getTableListWrInfomationRequest($objects);
        $result['THOI_GIAN'] = ($request->startDate ? Carbon::parse($request->startDate)->format('d/m/Y') : '') .' - ' . ($request->endDate ? Carbon::parse($request->endDate)->format('d/m/Y') : '');
        $result['PHONG_YEU_CAU'] = '';
        $result['CHI_TIET'] = $data;

        return (new WarrantyRepairInfomationRequestExcel())
            ->forData($result)
            ->download('danh_sach_cung_cap_thong_tin_lam_bao_gia.xlsx');

    }

    public function print($id, Request $request)
    {
        $printService = new WarrantyRepairServiceQuotationPrint();

        $object = WrServiceQuotation::getForShow($id);
        $data = $printService->getDataPrint($object, 2);

        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_CUNG_CAP_THONG_TIN_LAM_BAO_GIA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function unApprove(Request $request, $id) {
        $object = WrServiceQuotation::findOrFail($id);

        if (!$object->canCreateQuotation()) {
            return $this->responseErrors('Không có quyền!');
        }

        $rule = [
            'approve_comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }
        $object->status = $request->status;
        $object->approve_comment = $request->approve_comment;

        $object->save();
        if ($object->status == WrServiceQuotation::STATUS_UN_APPROVE) {
            $wr_handle_request = $object->warranty_repair_handle_request;
            $wr_handle_request->status = WarrantyRepairHandleRequest::STATUS_CREATING_INFORMATION;
            $wr_handle_request->save();

            $wr_request = $object->warranty_repair_request;
            $wr_request->status = WarrantyRepairRequest::STATUS_CREATING_INFORMATION;
            $wr_request->save();
        }

        $current_user = auth()->user();
        if ($object->canEdit()) {
            $url = route("warrantyRepairInformationRequest.edit", $object->id, false);
        } else {
            $url = route("warrantyRepairInformationRequest.show", $object->id, false);
        }
        $content = $current_user->fullname . " không tiếp nhận phiếu cung cấp thông tin của bạn.";
        NotificationHelper::sendNotify($object->created_by, $url, $content);
        return $this->responseSuccess('Thao tác thành công!');
    }
}
