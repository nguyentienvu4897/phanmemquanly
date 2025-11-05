<?php

namespace App\Http\Controllers\Plan;

use App\ExcelExports\MarketEmployeePlanExcel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyRepairRequest;
use \stdClass;
use \Carbon\Carbon;
use Response;
use App\Model\Plan\Market\MarketEmployeePlan;
use App\Model\Plan\Market\MarketEmployeePlanCustomer;
use App\Model\Plan\Market\MarketEmployeePlanMonth;
use App\Model\Plan\Market\MarketEmployeePlanProvince;
use App\Model\Plan\SalesEmployeePlan;
use App\Services\PrintTemplate\WarrantyRepairRequestPrint;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;

class MarketEmployeePlanController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        $years = Company::getYears();
        return view('plan.market.index', compact(['_type', 'years']));
    }

    public function forApprover(Request $request)
    {
        $years = Company::getYears();
        $_type = 'for-approved';
        return view('plan.market.approver_index', compact('_type', 'years'));
    }

    public function searchData(Request $request)
    {
        $objects = MarketEmployeePlan::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('plan_market_employee.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('created_by', function ($object) {
                if (!$object->employee_id) {
                    return "<div class='product-name text-info'>" . $object->fullname . "</div>";
                }
                return "<div class='product-name text-info'>" . $object->employee_create->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($object->employee_create->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($object->employee_create->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('total_order_quantity', function ($object) {
                return formatCurrency($object->total_order_quantity);
            })
            ->editColumn('total_order_quantity_value', function ($object) {
                return formatCurrency($object->total_order_quantity_value);
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y") : '';
            })
            ->editColumn('approved_by', function ($object) {
                if (!$object->department_approver_id) {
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
                    $result = $result . ' <a href="' . route('plan_market_employee.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('plan_market_employee.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canDepartmentApprove()) {
                    $result = $result . ' <a href="' . route('plan_market_employee.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }

                if ($object->canCancelApprove()) {
                    $result = $result . ' <a href="' . route('plan_market_employee.show', $object->id) . '"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Hủy duyệt</a>';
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
        $objects['months'] = $months;
        $objects['fullname'] = $info->fullname;
        $objects['year'] = Carbon::now()->format('Y');
        $objects['employee_id'] = auth()->user()->id;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.create', compact(['objects', 'years', 'provinces']));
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
        if ($request->status == MarketEmployeePlan::DANG_TAO) {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'months' => 'nullable|array|min:1',
                'months.*.provinces' => 'nullable|array|min:1',
                'months.*.provinces.*.province_id' => 'nullable|exists:provinces,id',
                'months.*.provinces.*.customers' => 'nullable|array|min:1',
                'months.*.provinces.*.customers.*.product_order_quantity' => 'nullable|gte:0',
                'months.*.provinces.*.customers.*.product_order_quantity_value' => 'nullable|gte:0',
                'months.*.provinces.*.customers.*.service_order_quantity' => 'nullable|gte:0',
                'months.*.provinces.*.customers.*.service_order_quantity_value' => 'nullable|gte:0',
                'months.*.provinces.*.customers.*.customer_id' => 'nullable'
            ];
        } else {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'months' => 'required|array|min:1',
                'months.*.provinces' => 'required|array|min:1',
                'months.*.provinces.*.province_id' => 'required|exists:provinces,id',
                'months.*.provinces.*.customers' => 'required|array|min:1',
                'months.*.provinces.*.customers.*.customer_id' => 'required',
                'months.*.provinces.*.customers.*.product_order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $service_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity', 'service_order_quantity', $attribute));
                    $service_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity', 'service_order_quantity_value', $attribute));
                    if (!$value) {
                        $product_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity', 'product_order_quantity_value', $attribute));
                        if ($product_order_quantity_value) {
                            $fail('Bắt buộc nhập SL vì đã có giá trị');
                        }
                        if (empty($service_order_quantity) && empty($service_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.product_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $service_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity_value', 'service_order_quantity', $attribute));
                    $service_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity_value', 'service_order_quantity_value', $attribute));
                    if (!$value) {
                        $product_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity_value', 'product_order_quantity', $attribute));
                        if ($product_order_quantity) {
                            $fail('Bắt buộc nhập GT vì đã có số lượng');
                        }
                        if (empty($service_order_quantity) && empty($service_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.service_order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $product_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity', 'product_order_quantity', $attribute));
                    $product_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity', 'product_order_quantity_value', $attribute));
                    if (!$value) {
                        $service_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity', 'service_order_quantity_value', $attribute));
                        if ($service_order_quantity_value) {
                            $fail('Bắt buộc nhập SL vì đã có giá trị');
                        }
                        if (empty($product_order_quantity) && empty($product_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.service_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $product_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity_value', 'product_order_quantity', $attribute));
                    $product_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity_value', 'product_order_quantity_value', $attribute));
                    if (!$value) {
                        $service_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity_value', 'service_order_quantity', $attribute));
                        if ($service_order_quantity) {
                            $fail('Bắt buộc nhập GT vì đã có SL');
                        }
                        if (empty($product_order_quantity) && empty($product_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
            ];
        }

        $translate = [
            'months.*.provinces.*.province_id.required' => 'Chọn tỉnh thành',
            'months.*.provinces.*.province_id.exists' => 'Tỉnh thành không tồn tại',
            'months.*.provinces.*.customers.*.order_quantity.numeric' => 'Không hợp lệ',
            'months.*.provinces.*.customers.*.customer_fullname.required' => 'Bắt buộc nhập',
            'months.*.provinces.*.customers.*.customer_id.required' => 'Bắt buộc nhập',

            'months.*.provinces.*.customers.*.product_order_quantity.gte' => 'Nhập số lớn hơn 0',
            'months.*.provinces.*.customers.*.product_order_quantity_value.gte' => 'Nhập số lớn hơn 0',
            'months.*.provinces.*.customers.*.service_order_quantity.gte' => 'Nhập số lớn hơn 0',
            'months.*.provinces.*.customers.*.service_order_quantity_value.gte' => 'Nhập số lớn hơn 0',
        ];
        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu lập kế hoạch thất bại!', $validate->errors());
        }

        // check lập kế hoạch
        $plan = MarketEmployeePlan::where('year', $request->year)
            ->where('employee_id', auth()->user()->id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Kế hoạch phát triện thị trường năm ' . $request->year . ' đã được lập bởi bạn!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object = new MarketEmployeePlan();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->status = $request->status;
            $object->product_order_quantity = $request->product_order_quantity;
            $object->product_order_quantity_value = $request->product_order_quantity_value;
            $object->service_order_quantity = $request->service_order_quantity;
            $object->service_order_quantity_value = $request->service_order_quantity_value;
            $object->total_order_quantity = $request->total_order_quantity;
            $object->total_order_quantity_value = $request->total_order_quantity_value;
            $object->employee_id = auth()->user()->id;
            $object->save();
            $object->generateCode();
            $object->syncMonths($input['months'], $request->year);
            if ($object->status == MarketEmployeePlan::CHO_TP_DUYET) {
                $content = "Bạn có một yêu cầu lập kế hoạch phát triển thị trường cần duyệt từ " . auth()->user()->fullname;
                $url = route("plan_market_employee.show", $object->id, false);
                $message = "Yêu cầu lập kế hoạch đã được gửi đến trưởng phòng!";
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt kế hoạch thị trường nhân viên', $url, $content, true);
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

    public function marketTab(Request $request) {
        $json = (new MarketEmployeePlan())->getDetailMarket($request);
        return FacadesResponse::json($json);
    }

    public function marketTabMonth(Request $request)
    {
        $json = (new MarketEmployeePlan())->getDetailMarketTabMonth($request);
        return FacadesResponse::json($json);
    }

    public function edit(Request $request, $id)
    {
        $object = MarketEmployeePlan::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $objects = MarketEmployeePlan::getDataForEdit($id);
        $years = Company::getNowYears($object->year);
        $objects['fullname'] = $objects->employee_create->fullname;
        $objects['year'] = $object->year;
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.edit', compact(['objects', 'years', 'provinces']));
    }

    public function update(Request $request, $id)
    {
        $object = MarketEmployeePlan::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        if ($request->status == MarketEmployeePlan::DANG_TAO) {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'months' => 'nullable|array|min:1',
                //'months.*.provinces' => 'nullable|array|min:1',
                'months.*.provinces' => 'nullable',
                'months.*.provinces.*.province_id' => 'nullable|exists:provinces,id',
                'months.*.provinces.*.customers' => 'nullable|array|min:1',
                'months.*.provinces.*.customers.*.product_order_quantity' => 'nullable|gte:0',
                'months.*.provinces.*.customers.*.product_order_quantity_value' => 'nullable|gte:0',
                'months.*.provinces.*.customers.*.service_order_quantity' => 'nullable|gte:0',
                'months.*.provinces.*.customers.*.service_order_quantity_value' => 'nullable|gte:0',
                'months.*.provinces.*.customers.*.customer_id' => 'nullable'
            ];
        } else {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'months' => 'required|array|min:1',
                'months.*.provinces' => 'nullable',
                //'months.*.provinces' => 'required|array|min:1',
                'months.*.provinces.*.province_id' => 'required|exists:provinces,id',
                'months.*.provinces.*.customers' => 'required|array|min:1',
                'months.*.provinces.*.customers.*.product_order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $service_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity', 'service_order_quantity', $attribute));
                    $service_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity', 'service_order_quantity_value', $attribute));
                    if (!$value) {
                        $product_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity', 'product_order_quantity_value', $attribute));
                        if ($product_order_quantity_value) {
                            $fail('Bắt buộc nhập SL vì đã có giá trị');
                        }
                        if (empty($service_order_quantity) && empty($service_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.product_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $service_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity_value', 'service_order_quantity', $attribute));
                    $service_order_quantity_value = Arr::get($request->all(), str_replace('product_order_quantity_value', 'service_order_quantity_value', $attribute));
                    if (!$value) {
                        $product_order_quantity = Arr::get($request->all(), str_replace('product_order_quantity_value', 'product_order_quantity', $attribute));
                        if ($product_order_quantity) {
                            $fail('Bắt buộc nhập GT vì đã có số lượng');
                        }
                        if (empty($service_order_quantity) && empty($service_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.service_order_quantity' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $product_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity', 'product_order_quantity', $attribute));
                    $product_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity', 'product_order_quantity_value', $attribute));
                    if (!$value) {
                        $service_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity', 'service_order_quantity_value', $attribute));
                        if ($service_order_quantity_value) {
                            $fail('Bắt buộc nhập SL vì đã có giá trị');
                        }
                        if (empty($product_order_quantity) && empty($product_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.service_order_quantity_value' => function ($attribute, $value, $fail) use ($request) {
                    $attributes = explode('.', $attribute);
                    $product_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity_value', 'product_order_quantity', $attribute));
                    $product_order_quantity_value = Arr::get($request->all(), str_replace('service_order_quantity_value', 'product_order_quantity_value', $attribute));
                    if (!$value) {
                        $service_order_quantity = Arr::get($request->all(), str_replace('service_order_quantity_value', 'service_order_quantity', $attribute));
                        if ($service_order_quantity) {
                            $fail('Bắt buộc nhập GT vì đã có SL');
                        }
                        if (empty($product_order_quantity) && empty($product_order_quantity_value)) {
                            $fail('Bắt buộc nhập báo giá hàng hóa hoặc báo giá dịch vụ');
                        }
                    } else {
                        if ((int) ($value ?? 0) < 0) {
                            $fail('Nhập SL lớn hơn 0');
                        }
                    }
                },
                'months.*.provinces.*.customers.*.customer_id' => 'required'
            ];
        }

        $translate = [
            'months.*.provinces.*.province_id.required' => 'Chọn tỉnh thành',
            'months.*.provinces.*.province_id.exists' => 'Tỉnh thành không tồn tại',
            'months.*.provinces.*.customers.*.order_quantity.numeric' => 'Không hợp lệ',
            'months.*.provinces.*.customers.*.customer_fullname.required' => 'Bắt buộc nhập',
            'months.*.provinces.*.customers.*.customer_id.required' => 'Bắt buộc nhập',

            'months.*.provinces.*.customers.*.product_order_quantity.gte' => 'Nhập số lớn hơn 0',
            'months.*.provinces.*.customers.*.product_order_quantity_value.gte' => 'Nhập số lớn hơn 0',
            'months.*.provinces.*.customers.*.service_order_quantity.gte' => 'Nhập số lớn hơn 0',
            'months.*.provinces.*.customers.*.service_order_quantity_value.gte' => 'Nhập số lớn hơn 0',
        ];
        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu lập kế hoạch phát triển thị trường thất bại!', $validate->errors());
        }

        FacadesDB::beginTransaction();
        $message = "Cập nhật lập kế hoạch phát triển thị trường năm thành công!";
        try {
            $input = $request->all();
            $object->year = $request->year;
            $object->status = $request->status;
            $object->product_order_quantity = $request->product_order_quantity;
            $object->product_order_quantity_value = $request->product_order_quantity_value;
            $object->service_order_quantity = $request->service_order_quantity;
            $object->service_order_quantity_value = $request->service_order_quantity_value;
            $object->total_order_quantity = $request->total_order_quantity;
            $object->total_order_quantity_value = $request->total_order_quantity_value;
            $object->save();
            $object->syncMonths($input['months'], $request->year);
            if ($object->status == MarketEmployeePlan::CHO_TP_DUYET) {
                $content = "Bạn có một yêu cầu lập kế hoạch phát triển thị trường cần duyệt từ " . $object->employee_create->info->fullname;
                $url = route("plan_market_employee.show", $object->id, false);
                $message = "Yêu cầu lập kế hoạch phát triển thị trường đã được gửi đến trưởng phòng!";
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt kế hoạch thị trường nhân viên', $url, $content, true);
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

    public function cancelApprove($id)
    {
        FacadesDB::beginTransaction();
        try {
            $object = MarketEmployeePlan::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = MarketEmployeePlan::DANG_TAO;
            $object->save();

            $url = route('plan_market_employee.show', $object->id, false);
            $content = 'Kế hoạch của bạn đã bị hủy duyệt';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            FacadesDB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            FacadesDB::rollback();
            return $this->responseErrors($e, 'Có lỗi xảy ra');
        }

    }

    public function departmentApprove(Request $request, $id)
    {
        $object = MarketEmployeePlan::findOrFail($id);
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
                $object->received_time = Carbon::now();
            }
            $object->save();

            $url = route("plan_market_employee.show", $object->id, false);

            if ($object->status == SalesEmployeePlan::DANG_TAO) {
                $content = "Trưởng phòng " . Auth::user()->fullname . " không duyệt sổ kế hoạch phát triển thị trường <b>" . $object->code . "</b>";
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
        $object = MarketEmployeePlan::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $objects = MarketEmployeePlan::getDataForEdit($id);
        $years = Company::getNowYears($object->year);
        $objects['fullname'] = $objects->employee_create->fullname;
        $objects['year'] = $object->year;
        $objects['fullname'] = ($objects->employee_id) ? $objects->employee_create->fullname : $objects->fullname;
        $created_by = $object->employee_create->info->fullname;
        $created_time = $object->created_at->format('d/m/Y');
        $provinces = Province::query()->where('status', 1)->get();
        return view('plan.market.show', compact(['objects', 'years', 'provinces', 'created_by','created_time']));
    }

    public function delete($id)
    {
        $object = MarketEmployeePlan::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập kế hoạch phát triển thị trường!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        MarketEmployeePlanMonth::where('market_employee_plan_id', $object->id)->delete();
        MarketEmployeePlanProvince::where('market_employee_plan_id', $object->id)->delete();
        MarketEmployeePlanCustomer::where('market_employee_plan_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('plan_market_employee.index')->with($message);
    }

    public function printList(Request $request)
    {
        $objects = MarketEmployeePlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = MarketEmployeePlan::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_KE_HOACH_PTTT_CUA_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = MarketEmployeePlan::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách kế hoạch phát triển thị trường của nhân viên';
        $result['CHI_TIET'] = MarketEmployeePlan::getListTableAttribute($objects);

        return (new MarketEmployeePlanExcel())
            ->forData($result)
            ->download('danh_sach_ke_hoach_phat_trien_thi_truong_cua_nhan_vien.xlsx');

    }

    public function print($id, Request $request)
    {
        if ($request->print_type == 'detail') {
            $object = MarketEmployeePlan::getDataForEdit($id);
            $object['fullname'] = ($object->employee_id) ? $object->employee_create->fullname : $object->fullname;
        } else if ($request->print_type == 'province' || $request->print_type == 'month') {
            $result = MarketEmployeePlan::getDataForEdit($id);
            foreach ($result->months as $month) {
                foreach ($month->provinces as $province) {
                    foreach ($province->customers as $customer) {
                        if ($customer->customer_id == null) {
                            $customer->customer_id = $customer->customer_name;
                        }
                    }
                }
            }
            if ($request->print_type == 'province') {
                $object = (new MarketEmployeePlan())->getDetailMarket($result);
            } else {
                $object = (new MarketEmployeePlan())->getDetailMarketTabMonth($result);
            }
            $object->result = $result;
        }
        
        $data = MarketEmployeePlan::getPrintDataAttribute($object, $request->print_type);
        $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_KE_HOACH_PTTT_CUA_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

}
