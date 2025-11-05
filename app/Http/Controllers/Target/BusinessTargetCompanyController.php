<?php

namespace App\Http\Controllers\Target;

use App\Employee;
use App\ExcelExports\BusinessTargetCompanyExportExcel;
use App\ExcelExports\MarketEmployeePlanExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Area;
use App\Model\Common\Company;
use App\Model\Common\DepartmentGroup;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use \stdClass;
use \Carbon\Carbon;
use Response;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\SalesEmployeePlan;
use App\Model\Target\BusinessTargetCompany;
use App\Model\Target\BusinessTargetDepartment;
use App\Model\Target\BusinessTargetDepartmentDetail;
use App\Model\Target\BusinessTargetDepartmentGroup;
use App\Model\Target\BusinessTargetProvince;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;

class BusinessTargetCompanyController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        $years = Company::getYears();
        return view('target.company.index', compact(['_type', 'years']));
    }

    public function forApprover(Request $request)
    {
        $years = Company::getYears();
        $_type = 'for-approved';
        return view('target.company.approver_index', compact('_type', 'years'));
    }

    public function searchData(Request $request)
    {
        $objects = BusinessTargetCompany::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('target_business_company.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('company_id', function ($object) {
                if (!$object->company->name) return '';
                return  $object->company->name;
            })
            ->editColumn('created_by', function ($object) {
                if (!$object->created_by) {
                    return "<div class='product-name text-info'>" . $object->fullname . "</div>";
                }
                return "<div class='product-name text-info'>" . $object->employee_create->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($object->employee_create->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($object->employee_create->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y") : '';
            })
            ->editColumn('approved_by', function ($object) {
                if (!$object->approved_by) {
                    return '';
                }
                return "<div class='product-name text-info'>" . $object->approve_created->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($object->approve_created->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($object->approve_created->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, BusinessTargetCompany::STATUSES);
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
                    $result = $result . ' <a href="' . route('target_business_company.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('target_business_company.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('target_business_company.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'created_by', 'approved_by', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        $info = auth()->user()->info;
        $years = Company::getNowYears();
        $months = Company::getNowMonths(Carbon::now()->format('Y'));
        // Khối kinh doanh
        $departmentGroup = DepartmentGroup::getListData();
        // Get Khu vực
        $areas = Area::getListData();
        // Get tỉnh thành
        $provinces = Province::query()->where('status', 1)->get();
        $objects = [];
        $objects['year'] = Carbon::now()->format('Y');
        $objects['employee_id'] = auth()->user()->id;
        $provinces = Province::query()->where('status', 1)->get();
        return view('target.company.create', compact(['objects', 'years', 'provinces', 'departmentGroup', 'areas']));
    }

    public function getDataYears(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $year = $request->year;
        $months = Company::getNowMonths($year);
        $json->data = $months;
        $json->year = $year;
        return Response::json($json);
    }

    public function store(Request $request)
    {
        if ($request->status == BusinessTargetCompany::DANG_TAO) {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'year' => 'required',
                'group_id' => 'required',
                'department_group' => 'required|array|min:1',
                'department_group.*.area_id' => 'required',
            ];
        } else {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'year' => 'required',
                'group_id' => 'required',
                'department_group' => 'required|array|min:1',
                'department_group.*.area_id' => 'required',
                'department_group.*.province' => 'required|array|min:1',
                'department_group.*.province.*.department' => 'nullable|array',
                'department_group.*.province.*.department.*.department_id' => 'required',
                //'department_group.*.province.*.department.*.department_detail' => 'required|array|min:1',
                'department_group.*.province.*.department.*.department_detail' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('department_detail', 'corporate_product_customer_number', $attribute));
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('department_detail', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('department_detail', 'corporate_service_customer_number', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('department_detail', 'corporate_service_quantity_value', $attribute));
                    if (!$value) {
                        if (!empty($corporate_product_customer_number) || !empty($corporate_product_quantity_value) || !empty($corporate_service_customer_number) || !empty($corporate_service_quantity_value)) {
                            $fail('Bắt buộc nhập');
                        }
                    }
                },
                'department_group.*.province.*.department.*.corporate_product_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'external_product_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $corporate_product_quantity_value = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'corporate_product_quantity_value', $attribute));
                        if ($corporate_product_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_service_customer_number) && empty($external_product_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.corporate_product_quantity_value' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'external_product_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $corporate_product_customer_number = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'corporate_product_customer_number', $attribute));
                        if ($corporate_product_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_service_quantity_value) && empty($external_product_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.corporate_service_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'corporate_product_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'external_product_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $corporate_service_quantity_value = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'corporate_service_quantity_value', $attribute));
                        if ($corporate_service_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($external_product_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.corporate_service_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'external_product_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $corporate_service_customer_number = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'corporate_service_customer_number', $attribute));
                        if ($corporate_service_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($external_product_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.external_product_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'corporate_product_customer_number', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $external_product_quantity_value = Arr::get($request->all(), str_replace('external_product_customer_number', 'external_product_quantity_value', $attribute));
                        if ($external_product_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($corporate_service_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.external_product_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $external_product_customer_number = Arr::get($request->all(), str_replace('external_product_quantity_value', 'external_product_customer_number', $attribute));
                        if ($external_product_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($corporate_service_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.external_service_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'corporate_product_customer_number', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'external_product_customer_number', $attribute));

                    if (!$value) {
                        $external_service_quantity_value = Arr::get($request->all(), str_replace('external_service_customer_number', 'external_service_quantity_value', $attribute));
                        if ($external_service_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($corporate_service_customer_number) && empty($external_product_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.external_service_quantity_value'=> function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'external_product_quantity_value', $attribute));

                    if (!$value) {
                        $external_service_customer_number = Arr::get($request->all(), str_replace('external_service_quantity_value', 'external_service_customer_number', $attribute));
                        if ($external_service_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($corporate_service_quantity_value) && empty($external_product_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
            ];
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu giao chỉ tiêu thất bại!', $validate->errors());
        }

        // check lập chỉ tiêu
        $plan = BusinessTargetCompany::where('year', $request->year)
            ->where('company_id', auth()->user()->info->company_id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Lập phiếu giao chỉ tiêu năm ' . $request->year . ' đã được lập bởi bạn!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object = new BusinessTargetCompany();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->status = $request->status;
            $object->save();
            $object->generateCode();
            $object->syncDepartmentGroup($input['department_group'], $request->year);
            if ($object->status == BusinessTargetCompany::CHO_DUYET) {
                if (!Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo phòng ban', auth()->user()->info->company_id)) {
                    return $this->responseErrors('Chưa phân quyền người duyệt chỉ tiêu kinh doanh theo phòng ban!');
                }
                foreach(Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo phòng ban', auth()->user()->info->company_id) as $user) {
                    $content = "Bạn có một yêu cầu lập chỉ tiêu kinh doanh cần duyệt từ " . auth()->user()->fullname;
                    $url = route("target_business_company.show", $object->id, false);
                    $message = "Yêu cầu lập chỉ tiêu kinh doanh đã được gữi!";
                    //$object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            }
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập phiếu giao chỉ tiêu thất bại');
        }
    }

    public function generalTarget(Request $request) {
        $json = (new BusinessTargetCompany())->getGeneralTarget($request);
        return FacadesResponse::json($json);
    }

    public function edit(Request $request, $id)
    {
        $object = BusinessTargetCompany::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $objects = BusinessTargetCompany::getDataForEdit($id);
        $years = Company::getNowYears();
        $objects['fullname'] = $objects->employee_create->fullname;
        $objects['year'] = $object->year;
        $provinces = Province::query()->where('status', 1)->get();
        // Khối kinh doanh
        $departmentGroup = DepartmentGroup::getListData();
        // Get Khu vực
        $areas = Area::getListData();

        return view('target.company.edit', compact(['objects', 'years', 'provinces', 'departmentGroup', 'areas']));
    }

    public function update(Request $request, $id)
    {
        $object = BusinessTargetCompany::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        if ($request->status == BusinessTargetCompany::DANG_TAO) {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'year' => 'required',
                'group_id' => 'required',
                'department_group' => 'required|array|min:1',
                'department_group.*.area_id' => 'required',
            ];
        } else {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'year' => 'required',
                'group_id' => 'required',
                'department_group' => 'required|array|min:1',
                'department_group.*.area_id' => 'required',
                'department_group.*.province' => 'required|array|min:1',
                'department_group.*.province.*.department' => 'nullable|array',
                'department_group.*.province.*.department.*.department_id' => 'required',
                // 'department_group.*.province.*.department.*.department_detail' => 'required|array|min:1',
                'department_group.*.province.*.department.*.department_detail' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('department_detail', 'corporate_product_customer_number', $attribute));
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('department_detail', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('department_detail', 'corporate_service_customer_number', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('department_detail', 'corporate_service_quantity_value', $attribute));
                    if (!$value) {
                        if (!empty($corporate_product_customer_number) || !empty($corporate_product_quantity_value) || !empty($corporate_service_customer_number) || !empty($corporate_service_quantity_value)) {
                            $fail('Bắt buộc nhập');
                        }
                    }
                },
                'department_group.*.province.*.department.*.corporate_product_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'external_product_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $corporate_product_quantity_value = Arr::get($request->all(), str_replace('corporate_product_customer_number', 'corporate_product_quantity_value', $attribute));
                        if ($corporate_product_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_service_customer_number) && empty($external_product_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.corporate_product_quantity_value' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'external_product_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $corporate_product_customer_number = Arr::get($request->all(), str_replace('corporate_product_quantity_value', 'corporate_product_customer_number', $attribute));
                        if ($corporate_product_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_service_quantity_value) && empty($external_product_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.corporate_service_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'corporate_product_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'external_product_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $corporate_service_quantity_value = Arr::get($request->all(), str_replace('corporate_service_customer_number', 'corporate_service_quantity_value', $attribute));
                        if ($corporate_service_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($external_product_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.corporate_service_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'external_product_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $corporate_service_customer_number = Arr::get($request->all(), str_replace('corporate_service_quantity_value', 'corporate_service_customer_number', $attribute));
                        if ($corporate_service_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($external_product_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.external_product_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'corporate_product_customer_number', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_service_customer_number = Arr::get($request->all(), str_replace('external_product_customer_number', 'external_service_customer_number', $attribute));

                    if (!$value) {
                        $external_product_quantity_value = Arr::get($request->all(), str_replace('external_product_customer_number', 'external_product_quantity_value', $attribute));
                        if ($external_product_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($corporate_service_customer_number) && empty($external_service_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.external_product_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_service_quantity_value = Arr::get($request->all(), str_replace('external_product_quantity_value', 'external_service_quantity_value', $attribute));

                    if (!$value) {
                        $external_product_customer_number = Arr::get($request->all(), str_replace('external_product_quantity_value', 'external_product_customer_number', $attribute));
                        if ($external_product_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($corporate_service_quantity_value) && empty($external_service_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.external_service_customer_number' =>  function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'corporate_product_customer_number', $attribute));
                    $corporate_service_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'corporate_service_customer_number', $attribute));
                    $external_product_customer_number = Arr::get($request->all(), str_replace('external_service_customer_number', 'external_product_customer_number', $attribute));

                    if (!$value) {
                        $external_service_quantity_value = Arr::get($request->all(), str_replace('external_service_customer_number', 'external_service_quantity_value', $attribute));
                        if ($external_service_quantity_value) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_customer_number) && empty($corporate_service_customer_number) && empty($external_product_customer_number)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'department_group.*.province.*.department.*.external_service_quantity_value'=> function ($attribute, $value, $fail) use ($request) {
                    $corporate_product_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'corporate_product_quantity_value', $attribute));
                    $corporate_service_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'corporate_service_quantity_value', $attribute));
                    $external_product_quantity_value = Arr::get($request->all(), str_replace('external_service_quantity_value', 'external_product_quantity_value', $attribute));

                    if (!$value) {
                        $external_service_customer_number = Arr::get($request->all(), str_replace('external_service_quantity_value', 'external_service_customer_number', $attribute));
                        if ($external_service_customer_number) {
                            $fail('Bắt buộc nhập SL Khách vì đã có doanh số');
                        } else if (empty($corporate_product_quantity_value) && empty($corporate_service_quantity_value) && empty($external_product_quantity_value)) {
                            $fail('Bắt buộc nhập hàng hoặc dịch vụ ở khách hãng hoặc khách khác');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
            ];
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu giao chỉ tiêu thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object->status = $request->status;
            $object->save();
            $object->syncDepartmentGroup($input['department_group'], $request->year);
            if ($object->status == BusinessTargetCompany::CHO_DUYET) {
                if (!Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo phòng ban', auth()->user()->info->company_id)) {
                    return $this->responseErrors('Chưa phân quyền người duyệt chỉ tiêu kinh doanh theo phòng ban!');
                }
                foreach(Employee::withPermissionRole('Duyệt chỉ tiêu kinh doanh theo phòng ban', auth()->user()->info->company_id) as $user) {
                    $content = "Bạn có một yêu cầu lập chỉ tiêu kinh doanh cần duyệt từ " . auth()->user()->fullname;
                    $url = route("target_business_company.show", $object->id, false);
                    $message = "Yêu cầu lập chỉ tiêu kinh doanh đã được gữi!";
                    //$object->approved_by = $user;
                    $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                    $object->save();
                    NotificationHelper::sendNotify($user, $url, $content, $object->employee_id);
                }
            }
            FacadesDB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e->getMessage());
            FacadesDB::rollBack();
            return $this->responseErrors('Lập phiếu giao chỉ tiêu thất bại');
        }
    }

    public function cancelApprove($id)
    {
        FacadesDB::beginTransaction();
        try {
            $object = BusinessTargetCompany::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = BusinessTargetCompany::DANG_TAO;
            $object->save();

            $url = route('target_business_company.show', $object->id, false);
            $content = 'Kế hoạch của bạn đã bị hủy duyệt';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            FacadesDB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollback();
            return $this->responseErrors($e, 'Có lỗi xảy ra');
        }

    }

    public function approve(Request $request, $id)
    {
        $object = BusinessTargetCompany::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric|in:1,3',
        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'note' => 'required'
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
            $object->note = $request->note;
            $object->status = $status;
            if ($request->status == 3) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
            }
            $object->save();

            $url = route("target_business_company.show", $object->id, false);

            if ($object->status == BusinessTargetCompany::DANG_TAO) {
                $content = "BGĐ " . Auth::user()->fullname . " không duyệt lập chỉ tiêu phòng ban <b>" . $object->code . "</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }
            FacadesDB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        $object = BusinessTargetCompany::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $objects = BusinessTargetCompany::getDataForEdit($id);
        $years = Company::getNowYears();
        $objects['fullname'] = $objects->employee_create->fullname;
        $objects['year'] = $object->year;
        $provinces = Province::query()->where('status', 1)->get();
        // Khối kinh doanh
        $departmentGroup = DepartmentGroup::getListData();
        // Get Khu vực
        $areas = Area::getListData();

        return view('target.company.show', compact(['objects', 'years', 'provinces', 'departmentGroup', 'areas']));
    }

    public function delete($id)
    {
        $object = BusinessTargetCompany::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập chỉ tiêu phòng ban!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        BusinessTargetDepartmentDetail::where('business_target_company_id', $object->id)->delete();
        BusinessTargetDepartment::where('business_target_company_id', $object->id)->delete();
        BusinessTargetProvince::where('business_target_company_id', $object->id)->delete();
        BusinessTargetDepartmentGroup::where('business_target_company_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('target_business_company.index')->with($message);
    }

    public function printList(Request $request)
    {
        $objects = BusinessTargetCompany::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = BusinessTargetCompany::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_GIAO_CHI_TIEU_KINH_DOANH_THEO_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = BusinessTargetCompany::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu giao chỉ tiêu kinh doanh theo phòng ban';
        $result['CHI_TIET'] = BusinessTargetCompany::getListTableAttribute($objects);

        return (new BusinessTargetCompanyExportExcel())
            ->forData($result)
            ->download('danh_sach_phieu_giao_chi_tieu_kinh_doanh_theo_phong_ban.xlsx');

    }

    public function print($id, Request $request)
    {
        $object = BusinessTargetCompany::findOrFail($id);
        $objects = BusinessTargetCompany::getDataForEdit($id);
        $years = Company::getNowYears();
        $objects['fullname'] = $objects->employee_create->fullname;
        $objects['year'] = $object->year;
        if ($request->print_type == 'total') {
            $json = (new BusinessTargetCompany())->getGeneralTarget($objects);
            $json->fullname = $objects['fullname'];
            $json->year = $objects['year'];
            $json->created_at = $object->created_at;
            $json->code = $object->code;
        } else {
            $json = $objects;
        }

        $data = BusinessTargetCompany::getPrintDataAttribute($json, $request->print_type);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_GIAO_CHI_TIEU_KINH_DOANH_THEO_PHONG_BAN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function beforeYearData(Request $request) {
        $yearBefore = (int) $request->year - 1;
        $department_group_id = $request->department_group_id;
        // $province_id = $request->province_id;
        // $province_ids = [];
        // foreach($province_id as $val) {
        //     $province_ids[] = $val['province_id'];
        // }
        $data = BusinessTargetCompany::beforeYearData($yearBefore, $department_group_id);
        $json = [
            'data' => $data,
        ];

        return $this->responseSuccess($json);
    }

}
