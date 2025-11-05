<?php

namespace App\Http\Controllers\Plan;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\ExcelExports\MarketEmployeePlanExcel;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\InlandOrderRequest;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Plan\SalesEmployeePlanCustomer;
use App\Model\Plan\SalesEmployeePlanMonth;
use App\Model\Plan\SalesEmployeePlanProvince;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;

class SaleEmployeePlanController extends Controller
{
    use ResponseTrait;

    public function index(Request $request) {
        $_type = $request->type ?: 'index';
        $years = Company::getYears();
        return view('plan.index', compact(['_type', 'years']));
    }

    public function forApprover(Request $request) {
        $years = Company::getYears();
        $_type = 'for-approved';
        return view('plan.approver_index', compact('_type', 'years'));
    }

    public function searchData(Request $request) {
        $objects = SalesEmployeePlan::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('plan_sale_employee.show', $object->id).'"  target="_blank">'.$object->code.'</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('created_by', function ($object) {
                if (!$object->employee_id) {
                    return "<div class='product-name text-info'>".$object->fullname."</div>";
                }
                return "<div class='product-name text-info'>".$object->employee_create->fullname."</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>".($object->employee_create->email ?? '').
                        "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>".($object->employee_create->info->telephone ?? '')
                    ."</div></div>";
            })
            ->editColumn('total_quantity', function ($object) {
                return formatCurrency($object->total_quantity);
            })
            ->editColumn('total_standard_sale', function ($object) {
                return formatCurrency($object->total_standard_sale);
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y") : '';
            })
            ->editColumn('approved_by', function ($object) {
                if (!$object->department_approver_id) {
                    return '';
                }
                return "<div class='product-name text-info'>".$object->department_approve_created->fullname."</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>".($object->department_approve_created->email ?? '').
                        "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>".($object->department_approve_created->info->telephone ?? '')
                    ."</div></div>";
            })
            ->editColumn('approved_time', function ($object) {
                return $object->department_approved_time ? Carbon::parse($object->department_approved_time)->format("d/m/Y") : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, SalesEmployeePlan::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="#" title="In" class="dropdown-item print-plan" data-id="'.$object->id.'"><i class="fa fa-angle-right"></i> In</a>';
                // $result = $result. ' <a href="#" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('plan_sale_employee.edit', $object->id).'"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result. ' <a href="' . route('plan_sale_employee.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canDepartmentApprove()) {
                    $result = $result. ' <a href="'.route('plan_sale_employee.show', $object->id).'"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canCancelApprove()) {
                    $result = $result . ' <a href="' . route('plan_sale_employee.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Hủy duyệt</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'created_by', 'status', 'action', 'approved_by'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $info = auth()->user()->info;
        $now_year = Carbon::now()->format('Y');
        $years = Company::getNowYears();
        $months = Company::getNowMonths(Carbon::now()->format('Y'));
        $objects = [];
        $objects['months'] = $months;
        $objects['fullname'] = $info->fullname;
        $objects['year'] = $now_year;
        $objects['employee_id'] = auth()->user()->id;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.create', compact(['objects', 'years', 'provinces']));
    }

    public function getDataYears(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $year = $request->year;
        $months = Company::getNowMonths($year);
        $json->data = $months;
        $json->year = $year;
        return Response::json($json);
    }

    public function store(Request $request) {
        if ($request->status != 1) {
            //  Lấy chỉ tiêu phòng ban
            $target_emp = [];
            if ($request->year && $request->employee_id) {
                // Get chỉ tiêu
                $target_emp = SalesEmployeePlan::getDataTargetEmployee($request->year, $request->employee_id);
            }
            // Thông kê doanh số
            $sales_emp = SalesEmployeePlan::getDataProvince($request);
            $target_emp_col = collect($target_emp);
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'months' => 'required|array|min:1',
                'months.*.provinces' => 'required|array|min:1',
                'months.*.provinces.*.province_id' => [
                    'bail',
                    'required',
                    'exists:provinces,id',
                    function ($attribute, $value, $fail) use ($sales_emp, $target_emp_col) {
                        // Get data province
                        $province_value_data = $sales_emp[$value] ?? [];
                        // Get target follow province
                        $provice_name_target = $target_emp_col->where('province_id', $value)->first();
                        if ($provice_name_target && $province_value_data) {
                            // $target_product_customer_number = $provice_name_target['corporate_product_customer_number'] + $provice_name_target['external_product_customer_number'];
                            // $target_service_customer_number = $provice_name_target['corporate_service_customer_number'] + $provice_name_target['external_service_customer_number'];
                            // // DS tiêu chuẩn hàng hóa
                            // $target_product_quantity_value = $provice_name_target['corporate_product_quantity_value'] + $provice_name_target['external_product_quantity_value'];
                            // // DS tiêu chuẩn dịch vụ
                            // $target_service_quantity_value = $provice_name_target['corporate_service_quantity_value'] + $provice_name_target['external_service_quantity_value'];


                            if ((count($province_value_data['manufacturer']['manufacturer_product_customer_names']) < (int) $provice_name_target['corporate_product_customer_number']) || (count($province_value_data['manufacturer']['manufacturer_service_customer_names']) < (int) $provice_name_target['corporate_service_customer_number']) || (count($province_value_data['diffrent']['diffrent_product_customer_names']) < (int) $provice_name_target['external_product_customer_number']) || (count($province_value_data['diffrent']['diffrent_service_customer_names']) < (int) $provice_name_target['external_service_customer_number'])) {
                                $fail('Kế hoạch tỉnh thành chưa đạt chỉ tiêu giao cho sl khách hàng');
                            } else if (($province_value_data['manufacturer']['manufacturer_standard_sale'] < (int) $provice_name_target['corporate_product_quantity_value']) ||  ($province_value_data['manufacturer']['manufacturer_service_standard_sale'] < (int) $provice_name_target['corporate_service_quantity_value']) ||  ($province_value_data['diffrent']['diffrent_standard_sale'] < (int) $provice_name_target['external_product_quantity_value']) || ($province_value_data['diffrent']['diffrent_service_standard_sale'] < (int) $provice_name_target['external_service_quantity_value'])) {
                                $fail('Kế hoạch tỉnh thành chưa đạt chỉ tiêu giao cho ds tiêu chuẩn');
                            }
                            // if ((count($province_value_data['totals']['product_customer_names']) < $target_product_customer_number) ||  (count($province_value_data['totals']['service_customer_names']) < $target_service_customer_number)) {
                            //     $fail('Kế hoạch tỉnh thành chưa đạt chỉ tiêu giao cho sl khách hàng');
                            // } else if (($province_value_data['totals']['standard_sale'] < $target_product_quantity_value) ||  ($province_value_data['totals']['service_standard_sale'] < $target_service_quantity_value)) {
                            //     $fail('Kế hoạch tỉnh thành chưa đạt chỉ tiêu giao cho ds tiêu chuẩn');
                            // }
                        }
                    }
                ],
                'months.*.provinces.*.customers' => 'required|array|min:1',
                'months.*.provinces.*.customers.*.settlement_standard_value' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('settlement_standard_value', 'order_quantity', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('settlement_standard_value', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('settlement_standard_value', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('settlement_standard_value', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($order_quantity) && empty($standard_sale)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $settlement_standard_value = Arr::get($request->all(), str_replace('order_quantity', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('order_quantity', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('order_quantity', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('order_quantity', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($service_quantity) && empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($standard_sale) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.standard_sale' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('standard_sale', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('standard_sale', 'settlement_standard_value', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('standard_sale', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('standard_sale', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($order_quantity) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.service_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('service_quantity', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('service_quantity', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('service_quantity', 'standard_sale', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('service_quantity', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($order_quantity) &&  empty($standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($service_standard_sale) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                // 'months.*.provinces.*.customers.*.service_standard_sale' => 'required_without_all:months.*.provinces.*.customers.*.settlement_standard_value,months.*.provinces.*.customers.*.order_quantity,months.*.provinces.*.customers.*.order_quantity_value,months.*.provinces.*.customers.*.standard_sale,months.*.provinces.*.customers.*.service_quantity,months.*.provinces.*.customers.*.service_quantity_value|max:999999999999',
                'months.*.provinces.*.customers.*.service_standard_sale' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('service_standard_sale', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('service_standard_sale', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('service_standard_sale', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('service_standard_sale', 'service_quantity', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($order_quantity) &&  empty($standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($service_quantity) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.customer_id' => 'required|not_in:0'
            ];
            $validate = FacadesValidator::make(
                $request->all(),
                $rule
            );

            if ($validate->fails()) {
                return $this->responseErrors('Tạo yêu cầu lập kế hoạch bán hàng nhân viên thất bại!', $validate->errors());
            }
        }
        // check lập kế hoạch
        $plan = SalesEmployeePlan::where('year', $request->year)
            ->where('employee_id', auth()->user()->id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Kế hoạch bán hàng nhân viên của năm ' . $request->year . ' đã được lập bởi bạn!');
        }
        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object = new SalesEmployeePlan();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->status = $request->status;
            $object->settlement_standard_value = $request->settlement_standard_value ?? '';
            $object->order_quantity = $request->order_quantity;
            $object->standard_sale = $request->standard_sale;
            $object->service_quantity = $request->service_quantity;
            $object->service_standard_sale = $request->service_standard_sale;
            $object->total_quantity = $request->total_quantity;
            $object->total_quantity_value = $request->total_quantity_value;
            $object->total_standard_sale = $request->total_standard_sale;
            $object->employee_id = auth()->user()->id;
            $object->save();
            $object->generateCode();
            $object->syncMonths($input['months'], $request->year);
            if ($object->status == SalesEmployeePlan::CHO_TP_DUYET) {
                $content = "Bạn có kế hoạch bán hàng cần duyệt từ " . auth()->user()->fullname;
                $url = route("plan_sale_employee.show", $object->id, false);
                $message = "Yêu cầu lập kế hoạch bán hàng đã được gửi đến trưởng phòng!";
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt kế hoạch bán hàng nhân viên', $url, $content, true);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập kế hoạch thất bại');
        }
    }

    public function edit(Request $request, $id) {
        $object = SalesEmployeePlan::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $objects = SalesEmployeePlan::getDataForEdit($id);
        $now_year = $object->year;
        $years = Company::getNowYears($now_year);
        $objects['fullname'] = $objects->employee_create->fullname;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.edit', compact(['objects', 'years', 'provinces']));
    }

    public function update(Request $request, $id) {
        $object = SalesEmployeePlan::findOrFail($id);
        if ($request->status != 1) {
            //  Lấy chỉ tiêu phòng ban
            $target_emp = [];
            if ($request->year && $request->employee_id) {
                // Get chỉ tiêu
                $target_emp = SalesEmployeePlan::getDataTargetEmployee($request->year, $request->employee_id);
            }
            // Thông kê doanh số
            $sales_emp = SalesEmployeePlan::getDataProvince($request);
            $target_emp_col = collect($target_emp);
            $rule = [
                'months' => 'required|array|min:1',
                'months.*.provinces' => 'required|array|min:1',
                'months.*.provinces.*.province_id' => [
                    'bail',
                    'required',
                    'exists:provinces,id',
                    function ($attribute, $value, $fail) use ($sales_emp, $target_emp_col) {
                        // Get data province
                        $province_value_data = $sales_emp[$value] ?? [];
                        // Get target follow province
                        $provice_name_target = $target_emp_col->where('province_id', $value)->first();
                        if ($provice_name_target && $province_value_data) {
                            // $target_product_customer_number = $provice_name_target['corporate_product_customer_number'] + $provice_name_target['external_product_customer_number'];
                            // $target_service_customer_number = $provice_name_target['corporate_service_customer_number'] + $provice_name_target['external_service_customer_number'];
                            // // DS tiêu chuẩn hàng hóa
                            // $target_product_quantity_value = $provice_name_target['corporate_product_quantity_value'] + $provice_name_target['external_product_quantity_value'];
                            // // DS tiêu chuẩn dịch vụ
                            // $target_service_quantity_value = $provice_name_target['corporate_service_quantity_value'] + $provice_name_target['external_service_quantity_value'];


                            if ((count($province_value_data['manufacturer']['manufacturer_product_customer_names']) < (int) $provice_name_target['corporate_product_customer_number']) || (count($province_value_data['manufacturer']['manufacturer_service_customer_names']) < (int) $provice_name_target['corporate_service_customer_number']) || (count($province_value_data['diffrent']['diffrent_product_customer_names']) < (int) $provice_name_target['external_product_customer_number']) || (count($province_value_data['diffrent']['diffrent_service_customer_names']) < (int) $provice_name_target['external_service_customer_number'])) {
                                $fail('Kế hoạch tỉnh thành chưa đạt chỉ tiêu giao cho sl khách hàng');
                            } else if (($province_value_data['manufacturer']['manufacturer_standard_sale'] < (int) $provice_name_target['corporate_product_quantity_value']) ||  ($province_value_data['manufacturer']['manufacturer_service_standard_sale'] < (int) $provice_name_target['corporate_service_quantity_value']) ||  ($province_value_data['diffrent']['diffrent_standard_sale'] < (int) $provice_name_target['external_product_quantity_value']) || ($province_value_data['diffrent']['diffrent_service_standard_sale'] < (int) $provice_name_target['external_service_quantity_value'])) {
                                $fail('Kế hoạch tỉnh thành chưa đạt chỉ tiêu giao cho ds tiêu chuẩn');
                            }
                            // if ((count($province_value_data['totals']['product_customer_names']) < $target_product_customer_number) ||  (count($province_value_data['totals']['service_customer_names']) < $target_service_customer_number)) {
                            //     $fail('Kế hoạch tỉnh thành chưa đạt chỉ tiêu giao cho sl khách hàng');
                            // } else if (($province_value_data['totals']['standard_sale'] < $target_product_quantity_value) ||  ($province_value_data['totals']['service_standard_sale'] < $target_service_quantity_value)) {
                            //     $fail('Kế hoạch tỉnh thành chưa đạt chỉ tiêu giao cho ds tiêu chuẩn');
                            // }
                        }
                    }
                ],
                'months.*.provinces.*.customers' => 'required|array|min:1',
                'months.*.provinces.*.customers.*.settlement_standard_value' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('settlement_standard_value', 'order_quantity', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('settlement_standard_value', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('settlement_standard_value', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('settlement_standard_value', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($order_quantity) && empty($standard_sale)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $settlement_standard_value = Arr::get($request->all(), str_replace('order_quantity', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('order_quantity', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('order_quantity', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('order_quantity', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($service_quantity) && empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($standard_sale) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.standard_sale' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('standard_sale', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('standard_sale', 'settlement_standard_value', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('standard_sale', 'service_quantity', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('standard_sale', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($service_quantity) &&  empty($service_standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($order_quantity) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.service_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('service_quantity', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('service_quantity', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('service_quantity', 'standard_sale', $attribute));
                    $service_standard_sale = Arr::get($request->all(), str_replace('service_quantity', 'service_standard_sale', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($order_quantity) &&  empty($standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($service_standard_sale) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                // 'months.*.provinces.*.customers.*.service_standard_sale' => 'required_without_all:months.*.provinces.*.customers.*.settlement_standard_value,months.*.provinces.*.customers.*.order_quantity,months.*.provinces.*.customers.*.order_quantity_value,months.*.provinces.*.customers.*.standard_sale,months.*.provinces.*.customers.*.service_quantity,months.*.provinces.*.customers.*.service_quantity_value|max:999999999999',
                'months.*.provinces.*.customers.*.service_standard_sale' => function ($attribute, $value, $fail) use ($request) {
                    $order_quantity = Arr::get($request->all(), str_replace('service_standard_sale', 'order_quantity', $attribute));
                    $settlement_standard_value = Arr::get($request->all(), str_replace('service_standard_sale', 'settlement_standard_value', $attribute));
                    $standard_sale = Arr::get($request->all(), str_replace('service_standard_sale', 'standard_sale', $attribute));
                    $service_quantity = Arr::get($request->all(), str_replace('service_standard_sale', 'service_quantity', $attribute));
                    if (!$value) {
                        if ((empty($settlement_standard_value)) &&  (empty($order_quantity) &&  empty($standard_sale))) {
                            $fail('Bắt buộc nhập doanh số TCQT hoặc HĐ hàng hóa hoặc HĐ dịch vụ');
                        }
                        if ($service_quantity) {
                            $fail('Bắt buộc nhập');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.customer_id' => 'required|not_in:0'
            ];
            $validate = FacadesValidator::make(
                $request->all(),
                $rule
            );

            if ($validate->fails()) {
                return $this->responseErrors('Tạo yêu cầu lập kế hoạch bán hàng nhân viên thất bại!', $validate->errors());
            }
        }

        FacadesDB::beginTransaction();
        $message = "Cập nhật lập kế hoạch năm thành công!";
        try {
            $input = $request->all();
            $object->year = $request->year;
            $object->status = $request->status;
            $object->settlement_standard_value = $request->settlement_standard_value ?? '';
            $object->order_quantity = $request->order_quantity;
            $object->standard_sale = $request->standard_sale;
            $object->service_quantity = $request->service_quantity;
            $object->service_standard_sale = $request->service_standard_sale;
            $object->total_quantity = $request->total_quantity;
            $object->total_standard_sale = $request->total_standard_sale;
            $object->save();
            $object->syncMonths($input['months'], $request->year);
            if ($object->status == SalesEmployeePlan::CHO_TP_DUYET) {
                $content = "Bạn có một yêu cầu lập kế hoạch cần duyệt từ " . $object->employee_create->info->fullname;
                $url = route("plan_sale_employee.show", $object->id, false);
                $message = "Yêu cầu lập kế hoạch đã được gửi đến trưởng phòng!";
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt kế hoạch bán hàng nhân viên', $url, $content, true);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập kế hoạch thất bại');
        }
    }

    public function cancelApprove($id)
    {
        FacadesDB::beginTransaction();
        try {
            $object = SalesEmployeePlan::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = SalesEmployeePlan::DANG_TAO;
            $object->save();

            $url = route('plan_sale_employee.show', $object->id, false);
            $content = 'Kế hoạch của bạn đã bị hủy duyệt';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            FacadesDB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollback();
            return $this->responseErrors($e, 'Có lỗi xảy ra');
        }

    }

    public function departmentApprove(Request $request, $id) {
        $object = SalesEmployeePlan::findOrFail($id);
        if (!$object->canDepartmentApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric|in:1,3',
        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'department_approver_comment' => 'required'
            ]);
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        try {
            $status = $request->status;
            $object->department_approver_comment = $request->department_approver_comment;
            $object->department_approver_id = auth()->user()->id;
            $object->status = $status;
            if ($request->status == 3) {
                $object->department_approved_time = Carbon::now();
            }
            $object->save();

            $url = route("plan_sale_employee.show", $object->id, false);

            if ($object->status == SalesEmployeePlan::DANG_TAO) {
                $content = "Trưởng phòng ". Auth::user()->fullname . " không duyệt sổ kế hoạch <b>" . $object->code . "</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }
            FacadesDB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show($id) {
        $object = SalesEmployeePlan::with(['employee_create' => withInfo(true)])->findOrFail($id);
//        if (!$object->canView()) return view('not_found');
        $objects = SalesEmployeePlan::getDataForEdit($id);
        $now_year = $object->year;
        $years = [$now_year];
        $created_by = $object->employee_create->info->fullname;
        $created_time = $object->created_at->format('d/m/Y');
        $objects['fullname'] = ($objects->employee_id) ? $objects->employee_create->fullname : $objects->fullname;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.show', compact(['objects', 'years', 'provinces', 'created_by','created_time']));
    }

    public function delete($id) {
        $object = SalesEmployeePlan::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập kế hoạch!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        SalesEmployeePlanMonth::where('sale_employee_plan_id', $object->id)->delete();
        SalesEmployeePlanProvince::where('sale_employee_plan_id', $object->id)->delete();
        SalesEmployeePlanCustomer::where('sale_employee_plan_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('plan_sale_employee.index')->with($message);
    }

    public function marketTab(Request $request)
    {
        $json = (new SalesEmployeePlan())->getDetailMarketTabProvince($request);
        return Response::json($json);
    }

    public function marketTabMonth(Request $request)
    {
        $json = (new SalesEmployeePlan())->getDetailMarketTabMonth($request);
        return Response::json($json);
    }

    public function printList(Request $request)
    {
        $objects = SalesEmployeePlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = SalesEmployeePlan::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KE_HOACH_BAN_HANG_CUA_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = SalesEmployeePlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch bán hàng của nhân viên';
        $result['CHI_TIET'] = SalesEmployeePlan::getListTableAttribute($objects);

        return (new MarketEmployeePlanExcel())
            ->forData($result)
            ->download('danh_sach_ke_hoach_ban_hang_cua_nhan_vien.xlsx');

    }

    public function print($id, Request $request)
    {
        if ($request->print_type == 'detail') {
            $object = SalesEmployeePlan::getDataForEdit($id);
            $object['fullname'] = ($object->employee_id) ? $object->employee_create->fullname : $object->fullname;
        } else if ($request->print_type == 'province') {
            $result = SalesEmployeePlan::getDataForEdit($id);
            $object = (new SalesEmployeePlan())->getDetailMarketTabProvince($result);
            $object->result = $result;
        } else {
            $result = SalesEmployeePlan::getDataForEdit($id);
            $object = (new SalesEmployeePlan())->getDetailMarketTabMonth($result);
            $object->result = $result;
        }
        $data = SalesEmployeePlan::getPrintDataAttribute($object, $request->print_type);
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_KE_HOACH_BAN_HANG_CUA_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }
}
