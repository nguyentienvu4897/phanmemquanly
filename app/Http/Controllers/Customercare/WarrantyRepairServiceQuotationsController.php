<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairServiceQuotaionStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Customers\WrServiceQuotationProduct;
use App\Model\Product\Unit;
use App\Services\PrintTemplate\WarrantyRepairServiceQuotationPrint;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use App\Model\Sale\DeviceError;
use App\Model\Sale\Service;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\ProductImportDirectDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Product;
use App\Helpers\CmcS3Helper;
use App\Model\Common\Config;
use App\Services\Sale\Firm\Quotation\FirmQuotationService;
use stdClass;
use Validator;
use Response;

class WarrantyRepairServiceQuotationsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.service_quotations';

    public function index(Request $request)
    {
        $permission = $request->permission ?? 'index';
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type', 'permission']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrServiceQuotation::searchByFilter($request, 'quotation');
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('code', function ($object) {
                return '<a href="' . route('WarrantyRepairServiceQuotations.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) use ($request) {
                if ($request->type == 'warranty') {
                    return getStatus($object->status_warranty, WrServiceQuotation::STATUSES_WARRANTY);
                }
                return getStatus($object->status, WrServiceQuotation::STATUSES_QUOTATIONS);
            })

            ->editColumn('warranty_status', function ($object) use ($request) {
                return getStatus($object->status_warranty, WrServiceQuotation::STATUSES_WARRANTY);
            })
            ->editColumn('customer', function ($object) {
                if ($object->customer) {
                    return $object->customer->code . ' - ' .$object->customer_name;
                }
                return '';
            })
            ->editColumn('customer_code', function ($object) {
                if ($object->customer) {
                    return $object->customer->code;
                }
                return '';
            })
            ->editColumn('code_raw', function ($object) {
                return $object->code;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approved_by', function ($object) {
                return $object->approver ? $object->approver->info->fullname : null;
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y  H:i") : '';
            })
            ->editColumn('total_after_vat', function ($object) {
                return number_format($object->total_after_vat);
            })
            ->addColumn('action', function ($object) use ($request) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEditQuotation()) {
                    $result = $result . ' <a href="' . route('WarrantyRepairServiceQuotations.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('WarrantyRepairServiceQuotations.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canCopy()) {
                    $result = $result . ' <a href="' . route('WarrantyRepairServiceQuotations.create') . '?copy=' . $object->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i> Sao chép</a>';
                }
                if ($object->canCreateContract() && $request->type != 'warranty') {
                    $result = $result . ' <a href="' . route('WarrantyRepairContracts.create') . '?wr_service_quotation_id=' . $object->id . '" title="Tạo hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập hợp đồng dịch vụ SC - BH</a>';
                }

                // if ($object->canCreateWarranty() && $request->type == 'warranty') {
                //     $result = $result . ' <a href="' . route('WrWarrantys.create') . '?wr_service_quotation_id=' . $object->id . '" title="Tạo phiếu bảo hành" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phiếu bảo hành</a>';
                // }

                $result = $result . ' <a href="' . route('WarrantyRepairServiceQuotations.print', $object->id) . '" title="In" class="dropdown-item print-quotation" data-id="'.$object->id.'"><i class ="fa fa-angle-right"></i> In</a>';

                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'warranty_status'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $isCreate = false;
        $object = [];
        $suppliers = Supplier::all();
        $company = \Auth::user()->info->company;
        $productType2 = DeviceError::getProductType2();
        $object['canUpdateFile'] = false;
        if ($request->copy) return view($this->view . '.create', compact('object', 'isCreate', 'suppliers', 'company', 'productType2'));
        if ($request->wr_information_request_id) {
            $wr_information_request_id = $request->wr_information_request_id;
            $object = WrServiceQuotation::getForShow($wr_information_request_id);
            if ($object->product_warrantys) {
                $object->has_wr_warranty = true;
            }
            $object->customer_code = $object->customer->code ?? '';
            $object['wr_information_id'] = $wr_information_request_id;
            $object['wr_information_code'] = $object->code;
            $object['flg_create'] = true;
            $isCreate = true;
        }

        return view($this->view . '.create', compact('object', 'isCreate', 'suppliers', 'company', 'productType2'));
    }

    /**
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyRepairServiceQuotaionStoreRequest $request)
    {
        // check product_repair trùng nhau
        if (isset($request->product_repairs)) {
            $product_repairs = $request->product_repairs;

            // Tạo một mảng mới với serial_id bị loại bỏ
            $modified_products = array_map(function ($product) {
                return [
                    'product_id'=>$product['product_id'],
                    'product_name' => $product['product_name'],
                    'serial' => $product['serial'],
                    'device_error_id' => $product['device_error_id'],
                    'device_error_name' => $product['device_error_name'],
                    'product_no_sale_name' => $product['product_no_sale_name'],
                    'type' => $product['type'],
                ];
            }, $product_repairs);

            $counts = array_count_values(array_map('json_encode', $modified_products));
            $product_duplicates = array_filter($modified_products, function ($product) use ($counts) {
                return $counts[json_encode($product)] > 1;
            });

            if (count($product_duplicates) > 0) {
                return $this->responseErrors('Thiết bị đã trùng lặp!');
            }
        }

        // check extend_products trùng nhau
        if (isset($request->extend_products)) {
            $extend_products = $request->extend_products;

            $modified_extend_products = array_map(function ($product) {
                return [
                    'product_id'=>$product['product_id'],
                    'product_name'=>$product['product_name'],
                    'serial' => $product['serial'],
                    'type' => $product['type'],
                ];
            }, $extend_products);

            $counts = array_count_values(array_map('json_encode', $modified_extend_products));
            $product_duplicates = array_filter($modified_extend_products, function ($product) use ($counts) {
                return $counts[json_encode($product)] > 1;
            });
            if (count($product_duplicates) > 0) {
                return $this->responseErrors('Thiết bị đã trùng lặp!');
            }
        }

        $storeData = $request->only([
            'wr_information_id',
            'warranty_repair_handle_request_id',
            'warranty_repair_request_id',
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
            'delivery_place_id',
            'delivery_place',
            'vat_percent',
            'vat_cost',
            'total_after_vat',
            'total_before_vat',
            'date_of_entering'
        ]);
        DB::beginTransaction();
        try {
            $object = new WrServiceQuotation();
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $object->fill($storeData);
            $object->customer_type = $customer_type->customer_type;
            $object->save();
            $object->parent_id = $storeData['wr_information_id'];
            $object->type = WrServiceQuotation::QUOTATION;
            $object->generateCode();
            $object->has_warranty = 0;
            $object->status_warranty = 0;

            if (isset($request->attachments)) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'wr_service_quotations');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $extend_products = $request->extend_products;
            $costs = $request->costs;
            $product_repairs = $request->product_repairs;
            $product_warrantys = $request->product_warrantys;
            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrServiceQuotationProduct::WARRANTY);
                $object->has_warranty = 1;
                $object->status_warranty = 1;
            }
            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrServiceQuotationProduct::REPAIR);
            }
            if ($extend_products) $object->syncExtendProducts($extend_products);
            if ($costs) $object->syncCosts($costs);

            // sync merchandises
            $merchandises = $request->merchandises;

            if ($merchandises) $object->syncMerchandise($merchandises);

            $object->save();

            if ($object->status == WrServiceQuotation::STATUS_QUOTATION_APPROVED) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
                // cập nhật về phiếu cung cấp thông tin trạng thái đã báo giá
                $wr_information = $object->warranty_repair_information_request;
                if($wr_information) {
                    $wr_information->status = WrServiceQuotation::STATUS_HAS_QUOTATION;
                    $wr_information->save();
                }

                // cập nhật về phiếu yêu cầu trạng thái có báo giá
                $wr_request = $object->warranty_repair_request;
                if($wr_request) {
                    $wr_request->status = WarrantyRepairRequest::STATUS_HAS_QUOTATION;
                    $wr_request->save();
                }
            }

            if ($object->status == WrServiceQuotation::STATUS_QUOTATION_CREATING) {
                // cập nhật về phiếu cung cấp thông tin trạng thái đang báo giá
                $wr_information = $object->warranty_repair_information_request;
                if($wr_information) {
                    $wr_information->status = WrServiceQuotation::STATUS_QUOTATION_HANDLE;
                    $wr_information->save();
                }
            }

            // $object->syncSerial();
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
        $object = WrServiceQuotation::getForShow($id);
        $object->customer_code = $object->customer->code ?? '';
        $object->canUpdateFile = $object->canUpdateFile();
        $object = $object->toArray();
        foreach ($object['extend_products'] as $key => $extend) {
            $services = collect($extend['services'])->filter(function ($service) {
                return $service['quantity'] != 0;
            })->values();
            $object['extend_products'][$key]['services'] = $services;
        }

        $object['extend_products'] = collect($object['extend_products'])->filter(function ($extend) {
            return count($extend['services']) > 0;
        })->values();

        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $isShow = false;
        $object = WrServiceQuotation::getForEdit($id);
        $object->customer_code = $object->customer->code ?? '';
        if (!$object->canEditQuotation()) {
            return view('not_found');
        }
        $isCreate = false;
        $suppliers = Supplier::all();
        if ($object->wr_information_code) {
            $isShow = true;
        }
        $company = \Auth::user()->info->company;
        $productType2 = DeviceError::getProductType2();
        return view($this->view . '.edit', compact('object', 'isCreate', 'suppliers', 'isShow', 'company', 'productType2'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyRepairServiceQuotaionStoreRequest $request, $id)
    {
        // check product_repair trng nhau
        if (isset($request->product_repairs)) {
            $product_repairs = $request->product_repairs;

            // Tạo một mảng mới với serial_id bị loại bỏ
            $modified_products = array_map(function ($product) {
                return [
                    'product_id'=>$product['product_id'],
                    'product_name' => $product['product_name'],
                    'serial' => $product['serial'],
                    'serial_old' => $product['serial_old'],
                    'device_error_id' => $product['device_error_id'],
                    'device_error_name' => $product['device_error_name'],
                    'product_no_sale_name' => $product['product_no_sale_name'],
                    'type' => $product['type'],
                ];
            }, $product_repairs);

            $counts = array_count_values(array_map('json_encode', $modified_products));
            $product_duplicates = array_filter($modified_products, function ($product) use ($counts) {
                return $counts[json_encode($product)] > 1;
            });

            if (count($product_duplicates) > 0) {
                return $this->responseErrors('Thiết bị đã trùng lặp!');
            }
        }

        // check extend_products trùng nhau
        if (isset($request->extend_products)) {
            $extend_products = $request->extend_products;

            $modified_extend_products = array_map(function ($product) {
                return [
                    'product_id'=>$product['product_id'],
                    'product_name'=>$product['product_name'],
                    'serial' => $product['serial'],
                    'type' => $product['type'],
                ];
            }, $extend_products);

            $counts = array_count_values(array_map('json_encode', $modified_extend_products));
            $product_duplicates = array_filter($modified_extend_products, function ($product) use ($counts) {
                return $counts[json_encode($product)] > 1;
            });
            if (count($product_duplicates) > 0) {
                return $this->responseErrors('Thiết bị đã trùng lặp!');
            }
        }

        $object = WrServiceQuotation::query()->findOrFail($id);

        $product_repair = $object->product_repairs;

        foreach ($product_repair as $p) {
            if($p->product_device_errors()->count() > 1) {
                return $this->responseErrors('Thao tác thất bại. Tồn tại thiết bị có nhiều lỗi !');
            }
        }

        DB::beginTransaction();
        try {
            $storeData = $request->only([
                'wr_information_id',
                'warranty_repair_handle_request_id',
                'warranty_repair_request_id',
                'customer_address',
                'customer_contact_id',
                'customer_contact_name',
                'customer_contact_phones',
                'customer_id',
                'customer_mobile',
                'customer_name',
                'delivery_place_id',
                'footer',
                'note',
                'quotation_term',
                'status',
                'delivery_place',
                'delivery_place_id',
                'vat_percent',
                'vat_cost',
                'total_after_vat',
                'total_before_vat',
                'date_of_entering'
            ]);
            if ($request->wr_information_code) {
                $storeData['parent_id'] = $storeData['wr_information_id'];
            }
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $object->fill($storeData);
            $object->customer_type = $customer_type->customer_type;
            $object->save();
            $object->has_warranty = 0;
            $object->status_warranty = 0;

            if (isset($request->attachments)) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'wr_service_quotations');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $extend_products = $request->extend_products;
            $costs = $request->costs;
            $product_repairs = $request->product_repairs;
            $product_warrantys = $request->product_warrantys;
            if ($product_warrantys) {
                $object->syncProduct($product_warrantys, WrServiceQuotationProduct::WARRANTY);
                $object->has_warranty = 1;
                $object->status_warranty = 1;
            } else {
                $object->syncProductDelete(WrServiceQuotationProduct::WARRANTY);
            }
            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrServiceQuotationProduct::REPAIR);
            } else {
                $object->syncProductDelete(WrServiceQuotationProduct::REPAIR);
            }
            if ($extend_products) {
                $object->syncExtendProducts($extend_products);
            } else {
                $object->syncExtendProductDelete($extend_products);
            }
            if ($costs) $object->syncCosts($costs);

            // sync merchandises
            $merchandises = $request->merchandises;

            if ($merchandises) {
                $object->syncMerchandise($merchandises);
            } else {
                $object->syncMerchandiseDelete($merchandises);
            }

            $object->save();

            if ($object->status == WrServiceQuotation::STATUS_QUOTATION_APPROVED) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
                // cập nhật về phiếu cung cấp thông tin trạng thái đã báo giá
                $wr_information = $object->warranty_repair_information_request;
                if($wr_information) {
                    $wr_information->status = WrServiceQuotation::STATUS_HAS_QUOTATION;
                    $wr_information->save();
                }


                // cập nhật về phiếu yêu cầu trạng thái có báo giá
                $wr_request = $object->warranty_repair_request;
                if($wr_request) {
                    $wr_request->status = WarrantyRepairRequest::STATUS_HAS_QUOTATION;
                    $wr_request->save();
                }
            }

            if ($object->status == WrServiceQuotation::STATUS_QUOTATION_CREATING) {
                // cập nhật về phiếu cung cấp thông tin trạng thái đang báo giá
                $wr_information = $object->warranty_repair_information_request;
                if($wr_information) {
                    $wr_information->status = WrServiceQuotation::STATUS_QUOTATION_HANDLE;
                    $wr_information->save();
                }
            }

            // $object->syncSerial();

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::info($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $object = WrServiceQuotation::query()->findOrFail($id);
        if ($object->canEditQuotation()) {
            if ($object->status == WrServiceQuotation::STATUS_QUOTATION_CREATING) {
                // cập nhật về phiếu cung cấp thông tin trạng thái đang báo giá
                $wr_information = $object->warranty_repair_information_request;
                if($wr_information) {
                    $wr_information->status = WrServiceQuotation::STATUS_WAITING_QUOTATION;
                    $wr_information->save();
                }
            }
            $object->delete();
        }

        return redirect()->route('WarrantyRepairServiceQuotations.index');
    }

    public function print($id, Request $request)
    {
        try {
            $object = WrServiceQuotation::getForShow($id);
            if (isset($request->print_type) && $request->print_type == 'contract_1') {
                $printService = new WarrantyRepairServiceQuotationPrint();

                $data = $printService->getDataPrint($object, $request->print_type);

                $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_DICH_VU_BH_SC)->firstOrFail();

                $template = fillReport($template->template, $data);
                $template = clearNull($template);

            }
            if (isset($request->print_type) && $request->print_type == 'contract_2') {
                $printService = new WarrantyRepairServiceQuotationPrint();

                $data = $printService->getDataPrint($object, $request->print_type);

                $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_DICH_VU_BH_SC_MAU_2)->firstOrFail();

                $template = fillReport($template->template, $data);
                $template = clearNull($template);

            }
            if (isset($request->check_list) && $request->check_list) {
                $extend_products = $object->extend_products;

                foreach ($extend_products as $key => $extend) {
                    $services = collect($extend['services'])->filter(function ($service) {
                        return $service['quantity'] != 0;
                    })->values();
                    $extend_products[$key]['services'] = $services;
                }

                $extend_products = collect($extend_products)->filter(function ($extend) {
                    return count($extend['services']) > 0;
                })->values();
                if ($extend_products->count()) {
                    foreach ($extend_products as $key => $product) {
                        foreach ($product->services as $key => $service) {
                            $printService = new WarrantyRepairServiceQuotationPrint();
                            $data = [];
                            $data['HEADER'] = \Auth::user()->info->company->header;
                            $data['NOI_DUNG_BAO_DUONG'] = $printService->getPrintDataCheckListServiceQuotation($service);
                            $data['TEN_DICH_VU'] = @$service ? mb_strtoupper($service->service_name, "UTF-8") : '';
                            $template_ = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_MUC_KIEM_TRA_BAO_DUONG);
                            $template_ = fillReport($template_->template, $data);
                            $template .= '<br><div class="page-break active"></div>'. $template_;
                        }
                    }
                }
            }

            return view('print', compact('template'));
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function getDataCopy(Request $request)
    {
        $object = WrServiceQuotation::getForCopy($request->copy_id);
        $object->customer_code = $object->customer->code ?? '';
        $object->wr_information_code = $object->code;
        $object->warranty_repair_request_id = '';
        $object->warranty_repair_handle_request_id = '';
        $object->wr_information_id = '';
        $object->code = '';
        $object->wr_information_code = '';
        $object->wr_service_quotation_code = '';
        return $this->responseSuccess($object);
    }

    public function getForServiceContract (Request $request, $id) {
        $data = WrServiceQuotation::getForShow($id);
        if (!$data->canCreateContract()) {
            return $this->responseErrors('Không có quyền!');
        }
        $config = Config::getConfig();
        $is_market = 0;
        if ($config->is_repair && !($request->annex ?? '')) {
            $firmQuotationService = new FirmQuotationService();
            $isMarketDivisionContract  = $firmQuotationService->marketDivisionContract($data);
            if (!$isMarketDivisionContract) {
                $isMarketDivisionCustomerContract = $firmQuotationService->marketDivisionCustomerContract($config, $data);
                if (!$isMarketDivisionCustomerContract) {
                    return $this->responseErrors('Báo giá đã chọn không thuộc phân công của phân chia thị trường của nhân viên');
                }
                $is_market = 1;
            }
        }
        $data->code = '';
        $data->parent_id = '';
        $data->customer_fax = $data->customer->fax;
        $data->customer_code = $data->customer->code;
        $data->customer_identity_card_number = $data->customer->identity_card_number;
        $data->customer_grant_date = $data->customer->grant_date;
        $data->customer_grant_location = $data->customer->grant_location;
        $data->customer_tax_code = $data->customer->tax_code;
        $data->customer_account_number = $data->customer->account_number;
        $data->customer_account_name = $data->customer->account_name;
        $data->customer_bank_name = $data->customer->bank_name;
        $data->customer_bank_province = $data->customer->bank_province->name ?? "";
        $data->customer_bank_branch = $data->customer->bank_branch;
        $data->department_reception_id = $data->warranty_repair_request ? $data->warranty_repair_request->department_reception_id : '';
        $result = $data->toArray();
        $result['product_warrantys'] = [];
        foreach ($result['costs'] as $key => $cost) {
            $result['costs'][$key]['warranty_price'] = 0;
            $result['costs'][$key]['free_price'] = 0;
            $result['costs'][$key]['not_free_price'] = 0;
        }

        foreach ($result['extend_products'] as $key => $extend) {
            $services = collect($extend['services'])->filter(function ($service) {
                return $service['quantity'] != 0;
            })->values();
            $result['extend_products'][$key]['services'] = $services;
        }

        $result['extend_products'] = collect($result['extend_products'])->filter(function ($extend) {
            return count($extend['services']) > 0;
        })->values();

        $result['is_market'] = $is_market;

        return $this->responseSuccess($result);
    }

    /**
     * @param $id
     * @param Request $request
     * @return Response
     */
    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $quotation = WrServiceQuotation::findOrFail($id);
        if (!$quotation->canUpdateFile()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $quotation->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $quotation->attachments = join(", ", $attachments);
        $quotation->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $quotation;
        return Response::json($json);
    }

    public function updateFile(Request $request, $id)
    {
        $json = new stdClass();
        $object = WrServiceQuotation::findOrFail($id);
        if (!$object->canUpdateFile()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $rule = [
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];
        $messages = [
            'attachments.*.max' => 'File đính kèm không được quá 13 MB.',
            'attachments.*.mimes' => 'File đính kèm phải là file PDF, PNG, JPG, DOCX, DOC, XLS, XLSX, JPEG.',
            'attachments.*.required' => 'Bắt buộc phải đính kèm.',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $messages
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật file thất bại!', $validate->errors());
        }
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'wr_service_quotations');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            DB::commit();
            return $this->responseSuccess($object, 'Cập nhật file thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
