<?php

namespace App\Http\Controllers;

use App\BaseProduct;
use App\Helpers\CmcS3Helper;
use App\Model\Common\Department;
use App\Model\Common\District;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Hamlet;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\Serial;
use App\Model\Common\Ward;
use App\Model\Sale\CustomerGroup;
use App\Product;
use Illuminate\Http\Request;
use App\Contract;
use App\Http\Requests\AddExternalEquipmentCustomerRequest;
use App\Http\Requests\AddExternalEquipmentRequest;
use App\Http\Requests\AddOldEquipmentRequests;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\BankBranch;
use App\Model\Common\VehicleManufact;
use App\Model\Customers\WarrantyRepairHandleRequestProduct;
use App\Model\Customers\WarrantyRepairRequestProduct;
use App\Model\Customers\WrAssignTaskExtendProduct;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrImportResultProduct;
use App\Model\Customers\WrServiceContractExtendProduct;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceQuotationExtendProduct;
use App\Model\Customers\WrServiceQuotationProduct;
use App\Model\Product\Brand;
use App\Model\Product\ProductModel;
use App\Model\Product\ProductUnit;
use App\Model\Sale\Customer;
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorProduct;
use App\Model\Sale\EquipmentOld;
use App\Model\Sale\ExternalEquipment;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceQuotation;
use App\Model\Sale\Supplier;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Illuminate\View\View;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;
use Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

use function Aws\map;

class CustomerManagerController extends Controller
{
    use ResponseTrait;
    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        try{
            $customer = Customer::where('id', $id)
                ->with(['deputies', 'group', 'nation', 'province', 'district', 'customer_vehicle_manufacts', 'customer_accounts'])
                ->firstOrFail();

            $deputy = $customer->deputies->count() ? $customer->deputies[0] : null;

            $suppliers = Supplier::all();
            $vehicleManufacts = VehicleManufact::getForSelect();

            $departments = Department::where([
                'status' => 1,
                'company_id' => auth()->user()->info->company_id
            ])->select(['id', 'name', 'company_id'])->get();

            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->pluck('department_id')
                ->toArray();

            $customer = Customer::where('id', $id)
                ->with([
                    'contacts' => function($q) use ($department_employee_ids){
                        if(auth()->user()->isRole('Giám đốc')) {
                        } elseif (auth()->user()->isRole('Trưởng phòng')) {
                            $q->whereHas('firm_quotations', function ($q1) use ($department_employee_ids) {
                                $q1->whereHas('employee_create.info', function ($q2) use ($department_employee_ids) {
                                    $q2->whereIn('department_id', $department_employee_ids);
                                });
                            })->orWhereHas('wr_service_quotations', function ($q1) use ($department_employee_ids) {
                                $q1->whereHas('employee_create.info', function ($q2) use ($department_employee_ids) {
                                    $q2->whereIn('department_id', $department_employee_ids);
                                });
                            })
                            ;
                        } else {
                            $q->whereHas('firm_quotations', function ($q1) {
                                $q1->where('created_by', auth()->user()->id);
                            })->orWhereHas('wr_service_quotations', function ($q1) {
                                $q1->where('created_by', auth()->user()->id);
                            });
                        }
                        $q->with(['customer_contact_accounts']);
                    },
                    'contacts.employee_create' => withInfo(true),
                    'contacts.firm_quotations.employee_create' => withInfo(true),
                    'contacts.wr_service_quotations.employee_create' => withInfo(true),
                    'deputies', 'customer_groups', 'customer_vehicle_manufacts',
                    'customer_accounts',
                    'delivery_places' => function ($q) {
                        $q->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                    },
                    'customer_galleries' => function($q) {
                        $q->select(['id', 'url', 'customer_id']);
                    },
                    'videos',
                ])
                ->firstOrFail();

            foreach ($customer->contacts as $contact) {
                $nvkd_array = [];
                $phongban_nvkd = [];

                foreach ($contact->firm_quotations as $firm_quotation) {
                    $nvkd_array[] = $firm_quotation->employee_create->info->fullname;
                    $phongban_nvkd[] = $firm_quotation->employee_create->info->department->name;
                }

                foreach ($contact->wr_service_quotations as $wr_service_quotation) {
                    $nvkd_array[] = $wr_service_quotation->employee_create->info->fullname;
                    $phongban_nvkd[] = $wr_service_quotation->employee_create->info->department->name;
                }

                $nvkd_array = array_unique($nvkd_array);
                $phongban_nvkd = array_unique($phongban_nvkd);

                $contact->nvkd = implode(', ', $nvkd_array);
                $contact->phongban_nvkd = implode(', ', $phongban_nvkd);
            }

            $customer->customer_accounts = $customer->customer_accounts->map(function ($account) {
                $account->bank_branches = BankBranch::where('bank_id', $account->bank_id)->where('province_id', $account->bank_province_id)->get();
                return $account;
            });

            $provinces = DB::table('provinces')->where('nation_id', '=', $customer->nation_id)->select(['id', 'name'])->get();
            $districts = DB::table('districts')->where('province_id', '=', $customer->province_id)->select(['id', 'name'])->get();
            $wards = DB::table('wards')->where('district_id', '=', $customer->district_id)->select(['id', 'name'])->get();
            $hamlets = DB::table('hamlets')->where('ward_id', '=', $customer->ward_id)->select(['id', 'name'])->get();
            $groups = DB::table('customer_groups')->where('status', '=', '1')->select(['id', 'name'])->get();
// dd($customer);
            return view('customercare.customermanager.show_', compact('customer', 'deputy', 'suppliers', 'departments', 'customer', 'provinces', 'districts', 'wards', 'hamlets', 'groups', 'vehicleManufacts'));
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function getListExtendProductsOfCustomer(Request $request)
    {
        $result_products = [];
        $customer_id = $request->customer_id;
        $products = Customer::getListProduct($customer_id);

        for ($i = 0; $i < count($products); $i++) {
            $products[$i]['services'] = Product::getListService($products[$i]['product_id']);
            if (count($products[$i]['services']) > 0) array_push($result_products, $products[$i]);
        }

        $result_products = array_map(function ($result_product) use ($customer_id) {
            $result_product['serials'] = Serial::getSerialForProductOfCustomer($result_product['product_id'], $result_product['product_name'], $result_product['type'], @$result_product['product_no_sale_name'] ?? null, $customer_id, $result_product['supplier_id'], true, null, true);
            $result_product['add_serial'] = false;
            return $result_product;
        }, $result_products);
        $extend_products = collect($result_products);
        if ($request->type == 'datatable') {
            return DataTables::of($extend_products)
                ->editColumn('brand', function ($product) {
                    if ($product['brand_id']) {
                        $brand = Brand::findOrFail($product['brand_id']);
                    }
                    return $brand ? $brand->name : '';
                })
                ->editColumn('name', function ($product) {
                    return '<a href="javascript:void(0)" data-original-title="" title="">'.$product['product_name'].'</a>';
                })
                ->editColumn('serial_names', function ($product) {
                    if (isset($product['serials']) && count($product['serials']) > 0) {
                        $serials = [];
                        foreach ($product['serials'] as $obj) {
                            if (isset($obj->serial) && is_string($obj->serial)) {
                                array_push($serials, $obj->serial);
                            }
                        }
                        return implode(', ', $serials);
                    } else {
                        return '';
                    }
                })
                ->editColumn('quantity', function ($product) {
                    if ($product['type'] != 'tp') {
                        return '<div class="text-right">'.formatCurrency($product['qty']).'</div><a href="javascipt:void(0);" style="display: block;font-style: italic; white-space: nowrap;" class="add-quantity">Thêm số lượng</a>';
                    } else {
                        return '<div class="text-right">'.formatCurrency($product['qty']).'</div>';
                    }
                })
                ->addIndexColumn()
                ->rawColumns(['name', 'quantity'])
                ->make(true);
        } elseif ($request->type == 'response') {
            foreach ($extend_products as $key => $product) {
                if ($product['product_id'] == $request->product_id){
                    return $this->responseSuccess(['data' => $product]);
                }
            }
        }

    }

    public function getListProductOfCustomer(Request $request) {
        $customer_id = $request->get('customer_id');
        $product_types = ['tool_and_device', 'product', 'tool', 'accessories'];
        $customer = Customer::with(['deputies', 'group', 'nation', 'province', 'district'])
            ->findOrFail($customer_id);

        $list_product_of_customer = Cache::get('list_product_of_customer');
        if ($request->reload == 'true' || !$list_product_of_customer) {
            $product_type_ids = Product::whereIn('product_type', $product_types)->pluck('id');

            $externalEquipments = ExternalEquipment::with(['product', 'product.model', 'supplier', 'product.brand', 'product.units'])
                ->whereIn('product_id', $product_type_ids)
                ->where('customer_id', $customer_id)
                ->get();

            $oldEquipments = EquipmentOld::with(['product', 'product.model', 'product.brand', 'product.units'])
                ->whereIn('product_id', $product_type_ids)
                ->where('customer_id', $customer_id)
                ->groupBy('product_id')
                ->orderByDesc('product_export_date')
                ->get();

            if ($request->filled('product_name')) {
                $product_models = ProductModel::where('name', 'like', '%' . $request->product_name . '%')
                    ->pluck('id')->toArray();
                $product_ids = Product::where('name', 'like', '%' . $request->product_name . '%')
                    ->orWhere('code', 'like', '%' . $request->product_name . '%')
                    ->orWhereIn('model_id', $product_models)
                    ->pluck('id');

                $externalEquipments = $externalEquipments->filter(function($equipment) use ($product_ids, $request) {
                    return in_array($equipment->product_id, $product_ids->toArray()) || strpos($equipment->product_no_sale_name, $request->product_name) !== false;
                });
                $oldEquipments = $oldEquipments->filter(function($equipment) use ($product_ids) {
                    return in_array($equipment->product_id, $product_ids->toArray());
                });
            }

            $oldEquipments = $oldEquipments->map(function ($item) {
                $item->product_export_date = $item->product_export_date ? Carbon::parse($item->product_export_date)->format('d/m/Y') : null;
                return $item;
            });
            $data = ProductExportRequest::getReportDetailData($request, $product_types)->get()->toArray();

            $result = [];

            $companyName = auth()->user()->info->company->name ?? '';

            $device_error_products = DeviceErrorProduct::all()->toArray();
            $device_error_product_collect = collect($device_error_products);
            $device_errors = DeviceError::with([
                'device_error_costs' => function($q4) {
                    $q4->with('cost');
                },
                'device_error_products' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->with(['baseUnitCondition' => function ($q2) {
                                $q2->with(['unit', 'unit_price']);
                            }
                        ]);
                    }]);
                }])
                ->get();
            $device_error_collect = $device_errors;

            $allData = array_merge($data, $oldEquipments->map(function ($d) {
                $product = $d->product;
                $product->qty = $d->qty;
                return $product;
            })->toArray());

            $mergedItems = [];

            foreach ($allData as $obj) {
                $key = ($obj->product_id ?? $obj['id']) . '-' . ($obj->product_code ?? $obj['code']) . '-' . ($obj->product_name ?? $obj['name']);

                if (!isset($mergedItems[$key])) {
                    $mergedItems[$key] = [
                        'code' => $obj->product_code ?? $obj['code'],
                        'product_name' => $obj->product_name ?? $obj['name'],
                        'product_id' => $obj->product_id ?? $obj['id'],
                        'brand_id' => $obj->brand_id ?? $obj['brand_id'],
                        'brand_name' => $obj->brand_name ?? $obj['brand']['name'],
                        'model_id' => $obj->model_id ?? $obj['model_id'],
                        'model_name' => $obj->model_name ?? $obj['model']['name'],
                        'serial' => null,
                        'qty' => $obj->exported_qty ?? $obj['qty'],
                        'handover_acceptance_record_code' => $obj->handover_acceptance_record_code ?? null,
                        'supplier_id' => null,
                        'supplier_name' => $companyName,
                        'product_type' => $obj->product_type ?? $obj['product_type'],
                        'product_type_name' => 'Tân Phát',
                        'type' => 'tp',
                        'type_text' => 'Tân Phát',
                    ];
                    $mergedItems[$key] += $this->getUnitAndErrors($obj, $obj->product_id ?? $obj['id'], $device_error_product_collect, $device_error_collect);
                } else {
                    $mergedItems[$key]['qty'] += $obj->exported_qty ?? $obj['qty'];
                }
            }

            // foreach ($data as $obj) {
            //     $key = $obj->product_id . '-' . $obj->product_code . '-' . $obj->product_name;

            //     if (!isset($mergedItems[$key])) {
            //         $mergedItems[$key] = [
            //             'code' => $obj->product_code,
            //             'product_name' => $obj->product_name,
            //             'product_id' => $obj->product_id,
            //             'brand_id' => $obj->brand_id,
            //             'brand_name' => $obj->brand_name,
            //             'model_id' => $obj->model_id,
            //             'model_name' => $obj->model_name,
            //             'serial' => null,
            //             'qty' => $obj->exported_qty,
            //             'handover_acceptance_record_code' => null,
            //             'supplier_id' => null,
            //             'supplier_name' => $companyName,
            //             'product_type' => $obj->product_type,
            //             'product_type_name' => 'Tân Phát',
            //             'type' => 'tp',
            //             'type_text' => 'Tân Phát',
            //         ];
            //         $mergedItems[$key] += self::getUnitAndErrors($obj, $obj->product_id, $device_error_product_collect, $device_error_collect);
            //     } else {
            //         $mergedItems[$key]['qty'] += $obj->exported_qty;
            //     }
            // }

            // foreach ($oldEquipments as $data) {
            //     $obj = $data->product;
            //     $key = $obj->id . '-' . $obj->code . '-' . $obj->name;

            //     if (!isset($mergedItems[$key])) {
            //         $mergedItems[$key] = [
            //             'code' => $obj->code,
            //             'product_name' => $obj->name,
            //             'product_id' => $obj->id,
            //             'brand_id' => $obj->brand_id,
            //             'brand_name' => $obj->brand->name,
            //             'model_id' => $obj->model_id,
            //             'model_name' => $obj->model->name,
            //             'serial' => null,
            //             'qty' => $data->qty,
            //             'handover_acceptance_record_code' => null,
            //             'supplier_id' => null,
            //             'supplier_name' => $companyName,
            //             'product_type' => $obj->product_type,
            //             'product_type_name' => 'Tân Phát', // Tân Phát (xuất ngoài phần mềm)
            //             'type' => 'tp', // tpc
            //             'type_text' => 'Tân Phát', // Tân Phát (xuất ngoài phần mềm)
            //         ];
            //         $mergedItems[$key] += self::getUnitAndErrors($obj, $obj->id, $device_error_product_collect, $device_error_collect);
            //     } else {
            //         $mergedItems[$key]['qty'] += $data->qty;
            //     }
            // }

            $result = array_values($mergedItems);

            foreach ($externalEquipments as $data) {
                $obj = $data->product;

                $item = [
                    'code' => $obj->code,
                    'product_name' => $obj->name,
                    'product_no_sale_name' => $data->product_no_sale_name,
                    'product_id'=> $obj->id,
                    'brand_id' => $obj->brand_id,
                    'brand_name' => $obj->brand->name ?? null,
                    'model_id' => $obj->model_id,
                    'model_name' => $obj->model->name,
                    'serial' => null,
                    'qty' => $data->qty,
                    'handover_acceptance_record_code' => null,
                    'supplier_id' => $data->supplier_id,
                    'supplier_name' => @$data->supplier->fullname ? $data->supplier->fullname : '',
                    'product_type' => $obj->product_type,
                    'product_type_name' => 'NCC khác',
                    'type' => 'ncck',
                    'type_text' => 'Nhà cung cấp khác',
                ];

                $unitAndErrors = $this->getUnitAndErrors($obj, $obj->id, $device_error_product_collect, $device_error_collect);
                $item += $unitAndErrors;

                array_push($result, $item);
            }

            // lấy danh sách serial của thiết bị và của kh này
            $result = array_map(function ($item) use ($customer_id) {
                $item['serials'] = Serial::getSerialForProductOfCustomer($item['product_id'], $item['product_name'], $item['type'], @$item['product_no_sale_name'] ?? null, $customer_id, $item['supplier_id'], true, null, true);
                $item['add_serial'] = false;
                return $item;
            }, $result);

            $list_product_of_customer = $result;
            Cache::put('list_product_of_customer', $list_product_of_customer, now()->addMinutes(60));
        }

        $result_products = [];

        if ($request->current_page && $request->per_page) {
            $result = new LengthAwarePaginator(collect($list_product_of_customer)->forPage($request->current_page, $request->per_page)->values()->all(), collect($list_product_of_customer)->count(), $request->per_page, $request->current_page);
            return $this->responseSuccess(['data' => $result, 'extend_products' => $result_products]);
        }

        return $this->responseSuccess(['data' => $result]);
    }

    // Hàm chung để lấy thông tin về đơn vị và lỗi thiết bị
    private function getUnitAndErrors($obj, $product_id, $device_error_product_collect, $device_error_collect) {
        $deviceErrorIds = $device_error_product_collect->where('product_id', $product_id)->pluck('device_error_id')->toArray();

        $device_errors = $device_error_collect->whereIn('id', $deviceErrorIds)
            ->map(function ($error) {
                return (object) $error;
            })
            ->values(); // Trả về collection của device_errors dưới dạng object

        // Lấy danh sách các units
        $units = collect($obj->units ?? [])->map(function ($u) {
            return [
                'unit_id' => $u->unit_id,
                'name' => optional($u->unit)->name,
            ];
        });

        return ['units' => $units, 'device_errors' => $device_errors];
    }

    public function getDeviceErrorDetailCustomer($deviceError) {
        $company = \Auth::user()->info->company;
        $result = [
            'device_id' => $deviceError['id'],
            'device_error_name' => $deviceError['name'],
            'engineering_work' => $company->work_price * $deviceError['recipe_work_norm'],
            'sell_engineering_work' => $deviceError['price'],
            'services' => [],
            'product_items' => []
        ];

        foreach ($deviceError['device_error_costs'] as $device_error_cost) {
            $item = [
                'cost_id' => $device_error_cost->cost_id,
                'price' => $device_error_cost->price,
                'sell_price' => $device_error_cost->price_service,
                'cost_name' => $device_error_cost->cost->name,
                'type' => 1
            ];
            array_push($result['services'], $item);
        }
        $product_items = $deviceError->device_error_products;

        foreach ($product_items ?? [] as $product_item) {
            $item = [
                'product_id' => $product_item->product_id,
                'price' => 0,
                'sell_price' => $product_item->product->baseUnitCondition->unit_price->price,
                'unit_id' => $product_item->product->baseUnitCondition->unit->id,
                'unit_name' => $product_item->product->baseUnitCondition->unit->name,
                'product_name' => $product_item->product->name,
                'units' => $product_item->product->units_info ?? []
            ];
            array_push($result['product_items'], $item);
        }
        $result['choose_services'] = $result['services'];
        $result['choose_product_items'] = $result['product_items'];
        return $result;
    }

    public function getDeviceErrorDetail($deviceError) {
        $company = \Auth::user()->info->company;
        $result = [
            'device_id' => $deviceError['id'],
            'device_error_name' => $deviceError['name'],
            'engineering_work' => $company->work_price * $deviceError['recipe_work_norm'],
            'sell_engineering_work' => $deviceError['price'],
            'services' => [],
            'product_items' => []
        ];

        foreach ($deviceError['device_error_costs'] as $device_error_cost) {
            $item = [
                'cost_id' => $device_error_cost->cost_id,
                'price' => $device_error_cost->price,
                'sell_price' => $device_error_cost->price_service,
                'cost_name' => $device_error_cost->cost->name,
                'type' => 1
            ];
            array_push($result['services'], $item);
        }
        $product_items = ($deviceError->product_items ?? []) ? $deviceError->product_items : $deviceError['device_error_products'];
        foreach ($product_items ?? [] as $product_item) {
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
            array_push($result['product_items'], $item);
        }
        $result['choose_services'] = $result['services'];
        $result['choose_product_items'] = $result['product_items'];
        return $result;
    }

    /**
     * @param AddExternalEquipmentRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function updateProductCustomer(Request $request, $id)
    {
        $rule = [
            'add_quantity' => 'required|numeric||not_in:0',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        if ($request->type == 'ncck') {
            if (isset($request->product_id)) {
                $object = ExternalEquipment::where(['customer_id'=>$id, 'product_id'=>$request->product_id])->where(function($q) use ($request) {
                    $q->orWhere('product_no_sale_name', $request->product_no_sale_name)->orWhere('product_name', $request->product_name)->orWhere('product_no_sale_name', $request->product_name);
                })->first();
            } else {
                $object = ExternalEquipment::where(['customer_id'=>$id, 'supplier_id'=>$request->supplier_id])->where(function($q) use ($request) {
                    $q->orWhere('product_no_sale_name', $request->product_no_sale_name)->orWhere('product_name', $request->product_name)->orWhere('product_no_sale_name', $request->product_name);
                })->first();
            }
            $object->qty = $object->qty + $request->add_quantity;
            $object->save();
        } else if ($request->type == 'tpc' || $request->type == 'tp') {
            // dd($id, $request->product_id, $request->type);
            $exist_product = EquipmentOld::where(['customer_id'=>$id, 'product_id'=>$request->product_id])->exists();
            if ($exist_product) {
                $object = EquipmentOld::where(['customer_id'=>$id, 'product_id'=>$request->product_id])->first();
                $object->qty = $object->qty + $request->add_quantity;
                $object->save();
            }else {
                $json = new \stdClass();
                $product = Product::findOrFail($request->product_id);
                $json->success = false;
                $json->message = 'Cần cập nhật thông tin thiết bị!';
                $json->data = $product;
                $json->add_quantity = $request->add_quantity;
                $json->product_type = $request->type;
                return Response::json($json);
            }
        }

        return $this->responseSuccess($object);
    }

    /**
     * @param AddExternalEquipmentRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function addExternalEquipment(AddExternalEquipmentRequest $request, $id)
    {
        DB::beginTransaction();
        try{
            $customer = Customer::findOrFail($id);
            $exist_product = ExternalEquipment::where(['customer_id'=>$customer->id, 'product_id'=>$request->product_id]);

            if ($request->product_no_sale == 'true') {
                $exist_product = $exist_product->where('product_no_sale_name', $request->product_no_sale_name);
            }

            if ($exist_product->exists()) {
                return $this->responseErrors('Đã tồn tại thiết bị của khách hàng!');
            }
            // tick hàng không bán

            if($request->addSerials) {
                if($request->qty < count($request->addSerials)) {
                    return $this->responseErrors('Số lượng serial không được vượt quá số lượng của thiết bị');
                }
            }

            $storeData = $request->only([
                'product_id',
                'supplier_id',
                'qty',
                'used_place',
                'status',
                'used_time',
                'product_no_sale_name',
            ]);

            $product = Product::query()->find($storeData['product_id']);
            $storeData['product_name'] = $product->name;
            $storeData['customer_id'] = $customer->id;
            $externalEquipment = new ExternalEquipment();
            $externalEquipment->fill($storeData);

            // nếu ko tick hàng công ty không bán
            if($request->product_no_sale == 'false') {
                $externalEquipment->product_no_sale_name = null;
            }

            $externalEquipment->save();
            $externalEquipment->supplier;

            if($externalEquipment->product) {
                $externalEquipment->product;
                $externalEquipment->product->model;
            }

            if(@$request->addSerials) {
                foreach ($request->addSerials as $serialRequest) {
                    $externalEquipment['serial'] = $serialRequest['serial'];
                    $externalEquipment['type'] = 'ncck';

                    $serial = Serial::insertSerial($externalEquipment, $customer->id);
                    $serial->space = $serialRequest['space'];

                    if($serial->product_id == $externalEquipment->product_id
                        && $serial->product_no_sale_name == $externalEquipment->product_no_sale_name &&
                        $serial->customer_id == $externalEquipment->customer_id
                    ) {
                        if (isset($serialRequest['attachment'])) {
                            $file = $serialRequest['attachment'];
                            $s3Client = new CmcS3Helper();
                            $attach = $s3Client->putFile($file, 'serials');
                            if ($attach) $serial->attachment = $attach;
                        }
                    }

                    $serial->save();
                }
            }

            DB::commit();
            return $this->responseSuccess($externalEquipment);
        }catch (\Exception $exception) {
            DB::rollBack();
            dd($exception);
        }

    }

    public function addOldEquipment(AddOldEquipmentRequests $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $exist_product = EquipmentOld::where(['customer_id'=>$customer->id, 'product_id'=>$request->product_id])->exists();
        if ($exist_product) {
            return $this->responseErrors('Đã tồn tại thiết bị của khách hàng!');
        }

        if($request->addSerials) {
            if($request->qty < count($request->addSerials)) {
                return $this->responseErrors('Số lượng serial không được vượt quá số lượng của thiết bị');
            }
        }

        $storeData = $request->only([
            'product_id',
            'qty',
            'used_place',
            'product_export_date'
        ]);
        $storeData['customer_id'] = $customer->id;
        $storeData['product_export_date'] = $request->product_export_date ? Carbon::createFromFormat('d/m/Y', $request->product_export_date)->format('Y-m-d') : null;
        $oldEquipment = new EquipmentOld();
        $oldEquipment->fill($storeData);
        $oldEquipment->save();
        $oldEquipment->product;
        $oldEquipment->product_export_date = $oldEquipment->product_export_date ? Carbon::parse($oldEquipment->product_export_date)->format('d/m/Y') : '';
        $oldEquipment->product_name = $oldEquipment->product->name;

        if(@$request->addSerials) {
            foreach ($request->addSerials as $serialRequest) {
                $oldEquipment['serial'] = $serialRequest['serial'];
                $oldEquipment['type'] = 'tpc';

                $serial = Serial::insertSerial($oldEquipment, $customer->id);
                $serial->space = $serialRequest['space'];

                if($serial->product_id == $oldEquipment->product_id && $serial->customer_id == $oldEquipment->customer_id) {
                    if (isset($serialRequest['attachment'])) {
                        $file = $serialRequest['attachment'];
                        $s3Client = new CmcS3Helper();
                        $attach = $s3Client->putFile($file, 'serials');
                        if ($attach) $serial->attachment = $attach;
                    }
                }

                $serial->save();
            }
        }

        return $this->responseSuccess($oldEquipment);
    }

    public function addOldEquipmentService(AddOldEquipmentRequests $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer_id = $customer->id;
        $storeData = $request->only([
            'product_id',
            'qty',
            'used_place',
            'product_export_date'
        ]);
        $storeData['customer_id'] = $customer->id;
        $storeData['product_export_date'] = $request->product_export_date ? Carbon::createFromFormat('d/m/Y', $request->product_export_date)->format('Y-m-d') : null;
        $oldEquipment = new EquipmentOld();
        $oldEquipment->fill($storeData);
        $oldEquipment->save();
        $oldEquipment->product_export_date = $oldEquipment->product_export_date ? Carbon::parse($oldEquipment->product_export_date)->format('d/m/Y') : '';

        $obj = $oldEquipment->product;
        $units = $obj->units;
        $unitArr = [];
        $deviceErrorProduct = [];
        foreach ($units as $u) {
            $unitArr[] = [
                'unit_id' => $u->unit_id,
                'name' => $u->unit->name
            ];
        }
        // Get deviver error
        $deviceErrorIds = DeviceErrorProduct::where('product_id', $obj['id'])->pluck('device_error_id')->toArray();
        $deviceError = DeviceError::whereIn('id', $deviceErrorIds)->get();
        foreach ($deviceError as $device) {
            $device_error_detail = $this->getDeviceErrorDetail($device);
            $deviceErrorProduct[] = [
                'device_error_name' => $device_error_detail['device_error_name'],
                'device_error_id' => $device_error_detail['device_id'],
                'engineering_work' => $device_error_detail['engineering_work'],
                'sell_engineering_work' => $device_error_detail['sell_engineering_work'],
                'choose_services' => $device_error_detail['choose_services'],
                'product_items' => $device_error_detail['product_items'],
                'services' => $device_error_detail['services'],
                'type_do' => 'repair'
            ];
        }
        $companyName = auth()->user()->info->company->name ?? '';
        $result = [
            'product_name' => $obj->name,
            'product_id'=> $obj->id,
            'brand_id' => $obj->brand_id,
            'brand_name' => $obj->brand->name,
            'model_id' => $obj->model_id,
            'model_name' => $obj->model->name,
            'serial' => null,
            'qty' => $oldEquipment->qty,
            'handover_acceptance_record_code' => null,
            'supplier_id' => null,
            'supplier_name' => $companyName,
            'product_type' => $obj->product_type,
            'product_type_name' => 'Tân Phát CC',
            'type' => 'tpc',
            'type_text' => 'Tân Phát CC',
            'device_errors' => $deviceError,
            'units' => collect($unitArr),
            'device_error_product' => collect($deviceErrorProduct),
        ];

        // lấy danh sách serial của thiết bị và của kh này
        $result['serials'] = Serial::getSerialForProductOfCustomer($result['product_id'], $result['product_name'], $result['type'], @$result['product_no_sale_name'] ?? null, $customer_id, $result['supplier_id']);
        $result['add_serial'] = false;
        return $this->responseSuccess($result);
    }

    public function addExternalEquipmentService(AddExternalEquipmentCustomerRequest $request, $id)
    {
        $customer = Customer::findOrFail($id);
        $customer_id = $customer->id;
        // tick hàng không bán
        if($request->product_no_sale == 'true') {
            $storeData = $request->only([
                'supplier_id',
                'qty',
                'used_place',
                'status',
                'used_time',
                'product_no_sale_name',
                'product_id'
            ]);
        } else {
            $storeData = $request->only([
                'product_id',
                'supplier_id',
                'qty',
                'used_place',
                'status',
                'used_time',
            ]);
        }
        $storeData['customer_id'] = $customer->id;
        $externalEquipment = new ExternalEquipment();
        $externalEquipment->fill($storeData);
        $externalEquipment->save();
        $externalEquipment->supplier;

        if($externalEquipment->product) {
            $externalEquipment->product;
            $externalEquipment->product->model;
        }

        $obj = $externalEquipment->product;
        $units = $obj->units;
        $unitArr = [];
        $deviceErrorProduct = [];
        foreach ($units as $u) {
            $unitArr[] = [
                'unit_id' => $u->unit_id,
                'name' => $u->unit->name
            ];
        }
        // Get deviver error
        $deviceErrorIds = DeviceErrorProduct::where('product_id', $obj['id'])->pluck('device_error_id')->toArray();
        $deviceError = DeviceError::whereIn('id', $deviceErrorIds)->get();
        foreach ($deviceError as $device) {
            $device_error_detail = $this->getDeviceErrorDetail($device);
            $deviceErrorProduct[] = [
                'device_error_name' => $device_error_detail['device_error_name'],
                'device_error_id' => $device_error_detail['device_id'],
                'engineering_work' => $device_error_detail['engineering_work'],
                'sell_engineering_work' => $device_error_detail['sell_engineering_work'],
                'choose_services' => $device_error_detail['choose_services'],
                'product_items' => $device_error_detail['product_items'],
                'services' => $device_error_detail['services'],
                'type_do' => 'repair'
            ];
        }
        $companyName = auth()->user()->info->company->name ?? '';
        $result = [
            'code' => $obj['code'],
            'product_name' => $obj['name'],
            'product_no_sale_name' => $externalEquipment['product_no_sale_name'],
            'product_id'=> $obj['id'],
            'brand_id' => $obj['brand_id'],
            'brand_name' => $obj['brand']['name'] ?? null,
            'model_id' => $obj['model_id'],
            'model_name' => $obj['model']['name'],
            'serial' => null,
            'qty' => $externalEquipment->qty,
            'handover_acceptance_record_code' => $obj['handover_acceptance_record_code'],
            'product_type' => $obj['product_type'],
//                'product_type_name' => $product_types[$obj['product_type']],
            'product_type_name' => 'NCC khác',
            'supplier_name' => object_get($externalEquipment, 'supplier.fullname'),
            'supplier_id' => $externalEquipment->supplier_id,
            'type' => 'ncck',
            'type_text' => 'Nhà cung cấp khác',
            'device_errors' => $deviceError,
            'units' => collect($unitArr),
            'device_error_product' => collect($deviceErrorProduct)
        ];

        // lấy danh sách serial của thiết bị và của kh này
        $result['serials'] = Serial::getSerialForProductOfCustomer($result['product_id'], $result['product_name'], $result['type'], @$result['product_no_sale_name'] ?? null, $customer_id, $result['supplier_id']);
        $result['add_serial'] = false;
        return $this->responseSuccess($result);
    }

    /**
     * @param AddExternalEquipmentRequest $request
     * @param $id
     * @param $externalEquipmentId
     * @return JsonResponse
     */
    public function updateExternalEquipment(AddExternalEquipmentRequest $request, $id, $externalEquipmentId)
    {
        $externalEquipment = ExternalEquipment::findOrFail($externalEquipmentId);
        $exist_product = ExternalEquipment::where(['customer_id'=>$externalEquipment->customer_id, 'product_id'=>$request->product_id])
        ->whereNotIn('product_id', [$externalEquipment->product_id]);
        if ($request->product_no_sale) {
            $exist_product = $exist_product->where('product_no_sale_name', $request->product_no_sale_name);
        }
        if ($exist_product->exists()) {
            return $this->responseErrors('Đã tồn tại thiết bị của khách hàng!');
        }
        if ($externalEquipment->customer_id != $id) {
            return $this->responseErrors();
        }

        $storeData = $request->only([
            'product_id',
            'supplier_id',
            'qty',
            'used_place',
            'status',
            'used_time',
            'product_no_sale_name'
        ]);

        $product = Product::query()->find($storeData['product_id']);
        $storeData['product_name'] = $product->name;

        if($request->product_no_sale == 'false') {
            $storeData['product_no_sale_name'] = null;
        }

        $externalEquipment->fill($storeData);
        $externalEquipment->save();
        $externalEquipment->supplier;
        $externalEquipment->product;
        $externalEquipment->product->model;

        if(isset($request->serials)) {
            foreach ($request->serials as $key => $item) {
                $serial = Serial::where('customer_id', $externalEquipment->customer_id)->where('product_id', $externalEquipment->product_id)->where('serial', $item['serial'])->first();
                $serial->product_no_sale_name = $externalEquipment->product_no_sale_name;
                $serial->save();
            }
        }

        if(@$request->addSerials) {
            foreach ($request->addSerials as $serialRequest) {
                $externalEquipment['serial'] = $serialRequest['serial'];
                $externalEquipment['type'] = 'ncck';

                $serial = Serial::insertSerial($externalEquipment, $externalEquipment->customer_id);
                $serial->space = $serialRequest['space'];

                if($serial->product_id == $externalEquipment->product_id
                    && $serial->product_no_sale_name == $externalEquipment->product_no_sale_name &&
                    $serial->customer_id == $externalEquipment->customer_id
                ) {
                    if (isset($serialRequest['attachment'])) {
                        $file = $serialRequest['attachment'];
                        $s3Client = new CmcS3Helper();
                        $attach = $s3Client->putFile($file, 'serials');
                        if ($attach) $serial->attachment = $attach;
                    }
                }

                $serial->save();
            }
        }

        return $this->responseSuccess($externalEquipment);
    }

    public function updateOldEquipment(Request $request, $id, $oldEquipmentId)
    {
        $rule =  [
            'qty' => 'required|numeric',
            'used_place' => 'required',
        ];

        $validate = FacadesValidator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại', $validate->errors());
        }

        $oldEquipment = EquipmentOld::findOrFail($oldEquipmentId);
        $exist_product = EquipmentOld::where(['customer_id'=>$oldEquipment->customer_id, 'product_id'=>$request->product_id])
        ->whereNotIn('product_id', [$oldEquipment->product_id])
        ->exists();
        dd($request->addSerials);
        if($request->addSerials) {
            if($request->qty < count($request->addSerials)) {
                return $this->responseErrors('Số lượng serial không được vượt quá số lượng của thiết bị111');
            }
        }

        if ($exist_product) {
            return $this->responseErrors('Đã tồn tại thiết bị của khách hàng!');
        }
        if ($oldEquipment->customer_id != $id) {
            return $this->responseErrors();
        }
        $storeData = $request->only([
            'product_id',
            'qty',
            'used_place',
        ]);

        $storeData['product_export_date'] = ($request->product_export_date) ? Carbon::createFromFormat('d/m/Y', $request->product_export_date)->format('Y-m-d') : null;

        $oldEquipment->fill($storeData);
        $oldEquipment->save();
        $oldEquipment->product;
        $oldEquipment->product_export_date = $oldEquipment->product_export_date ? Carbon::parse($oldEquipment->product_export_date)->format('d/m/Y') : '';

        return $this->responseSuccess($oldEquipment);
    }

    public function deleteOldEquipment(Request $request, $oldEquipmentId) {
        DB::beginTransaction();
        try {
            $json = new \stdClass();
            $serials = $request->serials;
            $can_delete = true;

            // dd($serials);
            if (isset($serials)) {
                foreach ($serials as $key => $serial) {
                    $exist_wr_request_products = WarrantyRepairRequestProduct::where('serial_id', $serial['id'])->exists();
                    $exist_wr_handle_request_products = WarrantyRepairHandleRequestProduct::where('serial_id', $serial['id'])->exists();
                    $exist_wr_service_quotation_products = WrServiceQuotationProduct::where('serial_id', $serial['id'])->exists();
                    $exist_wr_service_quotation_extend_products = WrServiceQuotationExtendProduct::where('serial_id', $serial['id'])->exists();
                    $exist_wr_service_contract_extend_products = WrServiceContractExtendProduct::where('serial_id', $serial['id'])->exists();
                    $exist_wr_service_contract_products = WrServiceContractProduct::where('serial_id', $serial['id'])->exists();
                    $exist_wr_assign_task_products = WrAssignTaskProduct::where('serial_id', $serial['id'])->exists();
                    $exist_wr_assign_task_extend_products = WrAssignTaskExtendProduct::where('serial_id', $serial['id'])->exists();
                    $exist_wr_import_result_products = WrImportResultProduct::where('serial_id', $serial['id'])->exists();

                    if ($exist_wr_request_products || $exist_wr_handle_request_products || $exist_wr_service_quotation_products || $exist_wr_service_quotation_extend_products || $exist_wr_service_contract_extend_products || $exist_wr_service_contract_products || $exist_wr_assign_task_products || $exist_wr_assign_task_extend_products || $exist_wr_import_result_products) {
                        $can_delete = false;
                        break;
                    }
                }
            }

            if ($can_delete) {
                $oldEquipment = EquipmentOld::findOrFail($oldEquipmentId);
                Serial::where(['customer_id'=>$oldEquipment->customer_id, 'product_id'=>$oldEquipment->product_id, 'supplier_id'=>$oldEquipment->supplier_id])->delete();
                EquipmentOld::destroy($oldEquipmentId);
                $json->success = true;
                $json->message = "Thao tác thành công";
            } else {
                $json->success = false;
                $json->message = "Hàng hóa này đã tồn tại trong luồng, không thể tiếp tục thao tác";
            }

            DB::commit();
            return Response::json($json);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    public function deleteExternalEquipment(Request $request, $exEquipmentId) {
       DB::beginTransaction();
       try{
           $json = new \stdClass();
           $serials = $request->serials;
           $can_delete = true;

           if (isset($serials)) {
               foreach ($serials as $key => $serial) {
                   $exist_wr_request_products = WarrantyRepairRequestProduct::where('serial_id', $serial['id'])->exists();
                   $exist_wr_handle_request_products = WarrantyRepairHandleRequestProduct::where('serial_id', $serial['id'])->exists();
                   $exist_wr_service_quotation_products = WrServiceQuotationProduct::where('serial_id', $serial['id'])->exists();
                   $exist_wr_service_quotation_extend_products = WrServiceQuotationExtendProduct::where('serial_id', $serial['id'])->exists();
                   $exist_wr_service_contract_extend_products = WrServiceContractExtendProduct::where('serial_id', $serial['id'])->exists();
                   $exist_wr_service_contract_products = WrServiceContractProduct::where('serial_id', $serial['id'])->exists();
                   $exist_wr_assign_task_products = WrAssignTaskProduct::where('serial_id', $serial['id'])->exists();
                   $exist_wr_assign_task_extend_products = WrAssignTaskExtendProduct::where('serial_id', $serial['id'])->exists();
                   $exist_wr_import_result_products = WrImportResultProduct::where('serial_id', $serial['id'])->exists();

                   if ($exist_wr_request_products || $exist_wr_handle_request_products || $exist_wr_service_quotation_products || $exist_wr_service_quotation_extend_products || $exist_wr_service_contract_extend_products || $exist_wr_service_contract_products || $exist_wr_assign_task_products || $exist_wr_assign_task_extend_products || $exist_wr_import_result_products) {
                       $can_delete = false;
                       break;
                   }
               }
           }

           if ($can_delete) {
               $externalEquipment = ExternalEquipment::findOrFail($exEquipmentId);
               Serial::where(['customer_id'=>$externalEquipment->customer_id, 'product_id'=>$externalEquipment->product_id, 'supplier_id'=>$externalEquipment->supplier_id, 'product_no_sale_name'=>$externalEquipment->product_no_sale_name])->delete();
               ExternalEquipment::destroy($exEquipmentId);
               $json->success = true;
               $json->message = "Thao tác thành công";
           } else {
               $json->success = false;
               $json->message = "Hàng hóa này đã tồn tại trong luồng, không thể tiếp tục thao tác";
           }

           DB::commit();
           return Response::json($json);
       } catch (\Exception $exception) {
           DB::rollBack();
           $this->responseErrors($exception->getMessage());
       }
    }

}
