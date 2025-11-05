<?php

namespace App\Http\Controllers\Common;

use App\ExcelExports\DepartmentExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Common\RegulationRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Department;
use App\Model\Common\DepartmentConditionBonusHistory;
use App\Model\Common\Regulation;
use App\Model\Common\RegulationHistory;
use App\Product;
use App\Services\Department\ExportDepartmentService;
use Auth;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use League\Flysystem\Exception;
use PDF;
use Rap2hpoutre\FastExcel\FastExcel;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class DepartmentsController extends Controller
{

    use ResponseTrait;

    //Lấy danh sách phòng ban
    public function index()
    {
        $is_big_boss = Auth::user()->isRole('Tổng giám đốc');
        return view('common.departments.index', compact(['is_big_boss']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $departments = Department::searchByfilter($request);

        return Datatables::of($departments)
            ->addColumn('action', function ($department) {
                return '<a href="javascript:void(0)" title="Sửa phòng ban" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('departmentDelete',
                        $department->id) . '" title="Xóa phòng ban" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('regulations', function ($department) {
                return '<a class="bg-primary status-span" href="' . route('departmentRegulations', $department->id) . '">Quy chế tính hoa hồng (' . $department->regulations_count . ')</a>';
            })
            ->editColumn('risk_fund', function ($department) {
                return (float)$department->risk_fund;
            })
            ->addIndexColumn()
            ->rawColumns(['name', 'action', 'regulations'])
            ->make(true);
    }

    // Hàm tạo mới 1 phòng ban
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'code' => [
                    'required',
                    'max:30',
                    'uniqueDepartment:code,' . $request->company_id
                ],
                'risk_fund' => 'nullable|numeric|min:0|max:100',
                'exceed_quota_percent' => 'nullable|numeric|min:0|max:100',
                'coefficient_effective_percent' => 'nullable|numeric|min:0|max:100',
                'diff_department_lead_percent' => 'required|numeric|min:0|max:100',
                'commission_department_lead_percent' => 'required|numeric|min:0|max:100',
                'project_department_percent' => 'nullable|numeric|min:0|max:100',
                'commission_get_percent' => 'nullable|numeric|min:0|max:100',
                'over_limit_approval' => 'required|numeric|min:0|max:100',
                'over_limit_approval_employee' => 'required|numeric|min:0|max:100',
                'max_extra_price_percent' => 'nullable|numeric|min:0|max:100',
                'method_calculate_accounting_commission' => 'required',
                'department_lead_id' => 'required',
                'name' => [
                    'required',
                    'max:180',
                    'uniqueDepartment:name,' . $request->company_id
                ],
                'telephone' => [
                    'nullable',
                    'string',
                    'max:20'
                ],
                'email' => [
                    'nullable',
                    'max:255',
                    'email',
                    'unique:departments,email'
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 180 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.max' => 'Nhập tối đa 30 ký tự',
                'telephone.max' => 'Nhập tối đa 20 ký tự',
                'email.email' => 'Không hợp lệ',
                'email.unique' => 'Đã tồn tại trên hệ thống',
                'email.max' => 'Nhập tối đa 255 ký tự',
                'risk_fund.required' => 'Bắt buộc phải nhập',
                'risk_fund.min' => 'Không hợp lệ',
                'risk_fund.max' => 'Không hợp lệ',
                'risk_fund.numeric' => 'Không hợp lệ',

                'month_department_percent.required' => 'Bắt buộc phải nhập',
                'month_department_percent.min' => 'Không hợp lệ',
                'month_department_percent.max' => 'Không hợp lệ',
                'month_department_percent.numeric' => 'Không hợp lệ',

                'month_department_lead_percent.required' => 'Bắt buộc phải nhập',
                'month_department_lead_percent.min' => 'Không hợp lệ',
                'month_department_lead_percent.max' => 'Không hợp lệ',
                'month_department_lead_percent.numeric' => 'Không hợp lệ',

                'month_part_lead_percent.required' => 'Bắt buộc phải nhập',
                'month_part_lead_percent.min' => 'Không hợp lệ',
                'month_part_lead_percent.max' => 'Không hợp lệ',
                'month_part_lead_percent.numeric' => 'Không hợp lệ',

                'department_year_reward_percent.required' => 'Bắt buộc phải nhập',
                'department_year_reward_percent.min' => 'Không hợp lệ',
                'department_year_reward_percent.max' => 'Không hợp lệ',
                'department_year_reward_percent.numeric' => 'Không hợp lệ',

                'part_year_reward_percent.required' => 'Bắt buộc phải nhập',
                'part_year_reward_percent.min' => 'Không hợp lệ',
                'part_year_reward_percent.max' => 'Không hợp lệ',
                'part_year_reward_percent.numeric' => 'Không hợp lệ',

                'exceed_quota_percent.required' => 'Bắt buộc phải nhập',
                'exceed_quota_percent.min' => 'Không hợp lệ',
                'exceed_quota_percent.max' => 'Không hợp lệ',
                'exceed_quota_percent.numeric' => 'Không hợp lệ',
                'method_calculate_accounting_commission.required' => 'Bắt buộc phải nhập',
                'department_lead_id.required' => 'Bắt buộc phải nhập',

                'coefficient_effective_percent.min' => 'Không hợp lệ',
                'coefficient_effective_percent.max' => 'Không hợp lệ',
                'coefficient_effective_percent.numeric' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo phòng ban thất bại!";
            return Response::json($json);
        }

        $department = new Department();
        $department->company_id = Auth::user()->info->company_id;
        $department->name = $request->name;
        $department->code = $request->code;
        $department->telephone = $request->telephone;
        $department->email = $request->email;
        $department->description = $request->description;
        $department->risk_fund = $request->risk_fund ?? 0;
        $department->diff_department_lead_percent = $request->diff_department_lead_percent ?? 0;
        $department->commission_department_lead_percent = $request->commission_department_lead_percent ?? 0;
        $department->exceed_quota_percent = $request->exceed_quota_percent ?? 0;
        $department->commission_get_percent = $request->commission_get_percent ?? 0;
        $department->project_department_percent = $request->project_department_percent ?? 0;
        $department->over_limit_approval = $request->over_limit_approval ?? 0;
        $department->over_limit_approval_employee = $request->over_limit_approval_employee ?? 0;
        $department->department_lead_id = $request->department_lead_id ?? 0;
        $department->coefficient_effective_percent = $request->coefficient_effective_percent ?? 0;
        $department->max_extra_price_percent = $request->max_extra_price_percent ?? 0;
        $department->department_lead_approve_principle_order = isset($request['department_lead_approve_principle_order']) && ($request['department_lead_approve_principle_order'] == "on" || $request['department_lead_approve_principle_order'] == 1);
        $department->allow_create_project_quotation = isset($request['allow_create_project_quotation']) && ($request['allow_create_project_quotation'] == "on" || $request['allow_create_project_quotation'] == 1);
        $department->department_lead_disapprove_contract = isset($request['department_lead_disapprove_contract']) && ($request['department_lead_disapprove_contract'] == "on" || $request['department_lead_disapprove_contract'] == 1);

        $department->status = 1;
        $department->save();

        $json->success = true;
        $json->message = "Tạo phòng ban thành công!";

        return Response::json($json);
    }

    //    Hàm Update sửa phòng ban
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'code' => [
                    'required',
                    'max:30',
                    'uniqueDepartment:code,' . $request->company_id . ',' . $id
                ],
                'risk_fund' => 'nullable|numeric|min:0|max:100',
                'exceed_quota_percent' => 'nullable|numeric|min:0|max:100',
                'coefficient_effective_percent' => 'nullable|numeric|min:0|max:100',
                'diff_department_lead_percent' => 'required|numeric|min:0|max:100',
                'commission_department_lead_percent' => 'required|numeric|min:0|max:100',
                'project_department_percent' => 'nullable|numeric|min:0|max:100',
                'commission_get_percent' => 'nullable|numeric|min:0|max:100',
                'over_limit_approval' => 'required|numeric|min:0|max:100',
                'over_limit_approval_employee' => 'required|numeric|min:0|max:100',
                'method_calculate_accounting_commission' => 'required',
                'department_lead_id' => 'required',
                'max_extra_price_percent' => 'nullable|numeric|min:0|max:100',
                'name' => [
                    'required',
                    'max:180',
                    'uniqueDepartment:name,' . $request->company_id . ',' . $id
                ],
                'telephone' => [
                    'nullable',
                    'string',
                    'max:20'
                ],
                'email' => [
                    'nullable',
                    'max:255',
                    'email',
                    'unique:departments,email,' . $id
                ],
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 180 ký tự',
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'code.max' => 'Nhập tối đa 30 ký tự',
                'telephone.max' => 'Nhập tối đa 20 ký tự',
                'email.email' => 'Không hợp lệ',
                'email.unique' => 'Đã tồn tại trên hệ thống',
                'email.max' => 'Nhập tối đa 255 ký tự',
                'risk_fund.required' => 'Bắt buộc phải nhập',
                'risk_fund.min' => 'Không hợp lệ',
                'risk_fund.max' => 'Không hợp lệ',
                'risk_fund.numeric' => 'Không hợp lệ',

                'month_department_percent.required' => 'Bắt buộc phải nhập',
                'month_department_percent.min' => 'Không hợp lệ',
                'month_department_percent.max' => 'Không hợp lệ',
                'month_department_percent.numeric' => 'Không hợp lệ',

                'month_department_lead_percent.required' => 'Bắt buộc phải nhập',
                'month_department_lead_percent.min' => 'Không hợp lệ',
                'month_department_lead_percent.max' => 'Không hợp lệ',
                'month_department_lead_percent.numeric' => 'Không hợp lệ',

                'month_part_lead_percent.required' => 'Bắt buộc phải nhập',
                'month_part_lead_percent.min' => 'Không hợp lệ',
                'month_part_lead_percent.max' => 'Không hợp lệ',
                'month_part_lead_percent.numeric' => 'Không hợp lệ',

                'department_year_reward_percent.required' => 'Bắt buộc phải nhập',
                'department_year_reward_percent.min' => 'Không hợp lệ',
                'department_year_reward_percent.max' => 'Không hợp lệ',
                'department_year_reward_percent.numeric' => 'Không hợp lệ',

                'part_year_reward_percent.required' => 'Bắt buộc phải nhập',
                'part_year_reward_percent.min' => 'Không hợp lệ',
                'part_year_reward_percent.max' => 'Không hợp lệ',
                'part_year_reward_percent.numeric' => 'Không hợp lệ',

                'exceed_quota_percent.required' => 'Bắt buộc phải nhập',
                'exceed_quota_percent.min' => 'Không hợp lệ',
                'exceed_quota_percent.max' => 'Không hợp lệ',
                'exceed_quota_percent.numeric' => 'Không hợp lệ',
                'method_calculate_accounting_commission.required' => 'Bắt buộc phải nhập',
                'department_lead_id.required' => 'Bắt buộc phải nhập',

                'coefficient_effective_percent.min' => 'Không hợp lệ',
                'coefficient_effective_percent.max' => 'Không hợp lệ',
                'coefficient_effective_percent.numeric' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa phòng ban thất bại!";
            return Response::json($json);
        }
        $department = Department::findOrFail($id);
        $department->name = $request->name;
        $department->code = $request->code;
        $department->telephone = $request->telephone;
        $department->email = $request->email;
        $department->description = $request->description;
        $department->risk_fund = $request->risk_fund ?? 0;
        $department->diff_department_lead_percent = $request->diff_department_lead_percent ?? 0;
        $department->commission_department_lead_percent = $request->commission_department_lead_percent ?? 0;
        $department->exceed_quota_percent = $request->exceed_quota_percent ?? 0;
        $department->commission_get_percent = $request->commission_get_percent ?? 0;
        $department->project_department_percent = $request->project_department_percent ?? 0;
        $department->over_limit_approval = $request->over_limit_approval ?? 0;
        $department->over_limit_approval_employee = $request->over_limit_approval_employee ?? 0;
        $department->department_lead_id = $request->department_lead_id ?? 0;
        $department->coefficient_effective_percent = $request->coefficient_effective_percent ?? 0;
        $department->max_extra_price_percent = $request->max_extra_price_percent ?? 0;
        $department->department_lead_approve_principle_order = isset($request['department_lead_approve_principle_order']) && ($request['department_lead_approve_principle_order'] == "on" || $request['department_lead_approve_principle_order'] == 1);
        $department->allow_create_project_quotation = isset($request['allow_create_project_quotation']) && ($request['allow_create_project_quotation'] == "on" || $request['allow_create_project_quotation'] == 1);
        $department->department_lead_disapprove_contract = isset($request['department_lead_disapprove_contract']) && ($request['department_lead_disapprove_contract'] == "on" || $request['department_lead_disapprove_contract'] == 1);
        $department->save();

        $json->success = true;
        $json->message = "Cập nhật phòng ban thành công!";

        return Response::json($json);
    }

    //    Hàm xóa phòng ban
    public function delete($id)
    {
        $department = Department::findOrFail($id);

        if ($department->canDelete()) {
            $department->status = 0;
            $department->save();
            $message = array(
                "message" => "Xóa phòng ban thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Phòng ban này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route('departmentIndex')->with($message);
    }

    // Xuất Excel
    public function exportExcel(Request $request)
    {
        $data = (new ExportDepartmentService($request))->getDataForPrint();
        $result['CHI_TIET'] = $data;

        return (new DepartmentExport())
            ->forData($result)
            ->download('danh_sach_phong_ban.xlsx');
    }

    // Xuất CSV
    public function exportCSV(Request $request)
    {
        $data = (new ExportDepartmentService($request))->getDataForPrint();
        $result['CHI_TIET'] = $data;

        return (new DepartmentExport())
            ->forData($result)
            ->download('danh_sach_phong_ban.csv');
    }

    // Xuất PDF
    public function exportPDF()
    {
        $departments = Department::all();
        $pdf = PDF::loadView('common.departments.pdf', compact('departments'));
        return $pdf->download('departments.pdf');
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function regulations($id)
    {
        $department = Department::query()->findOrFail($id);
        $regulations = $department->getRegulations();
        $company = Auth::user()->info->company;
        return view('common.departments.regulations', compact(['department', 'regulations', 'company']));
    }

    /**
     * @param $id
     * @param RegulationRequest $request
     * @return JsonResponse
     */
    public function storeRegulation($id, RegulationRequest $request)
    {
        $department = Department::query()->findOrFail($id);
        $data = $request->only([
            'condition_type',
            'condition_sale_type',
            'condition_compare_operator',
            'condition_compare_type',
            'condition_compare_value_start',
            'condition_compare_value_end_operator',
            'condition_compare_value_end',
            'change_approver',
            'month_percent',
            'month_type',
            'after_commission_percent',
            'risk_fund_percent',
            'after_commission_type',
            'conditions_commissions',
            'department_percent',
            'part_percent',
            'employee_percent',
            'department_support_percent',
            'department_bonus_contract_percent',
            'part_bonus_contract_percent',
            'employee_bonus_contract_percent',
        ]);
        $data['change_approver'] = isset($data['change_approver']) && ($data['change_approver'] == "true" || $data['change_approver'] == 1);
        $data['conditions_commissions'] = isset($data['conditions_commissions']) ? json_encode($data['conditions_commissions']) : null;
        $regulation = new Regulation();
        $regulation->fill($data);
        $regulation->objectable_id = $department->id;
        $regulation->objectable_type = Department::class;
        $regulation->save();
        $regulation->syncProductTypes($request->get('product_types', []));

        return $this->responseSuccess($department->getRegulations());
    }

    /**
     * @param $id
     * @param $regulationId
     * @param RegulationRequest $request
     * @return JsonResponse
     */
    public function updateRegulation($id, $regulationId, RegulationRequest $request)
    {

        DB::beginTransaction();
        try {
            $department = Department::query()->findOrFail($id);
            $data = $request->only([
                'condition_type',
                'condition_sale_type',
                'condition_compare_operator',
                'condition_compare_type',
                'condition_compare_value_start',
                'condition_compare_value_end_operator',
                'condition_compare_value_end',
                'change_approver',
                'month_percent',
                'month_type',
                'after_commission_percent',
                'risk_fund_percent',
                'after_commission_type',
                'conditions_commissions',
                'department_percent',
                'part_percent',
                'employee_percent',
                'department_support_percent',
                'department_bonus_contract_percent',
                'part_bonus_contract_percent',
                'employee_bonus_contract_percent',
            ]);

            $data['change_approver'] = isset($data['change_approver']) && ($data['change_approver'] == "true" || $data['change_approver'] == 1);
            $data['conditions_commissions'] = isset($data['conditions_commissions']) ? json_encode($data['conditions_commissions']) : null;

            $regulation = Regulation::query()->findOrFail($regulationId);

            $original = $regulation->getOriginal();
            $originalProductTypes = $regulation->productTypes->pluck('product_type')->toArray();

            $regulation->fill($data);
            $regulation->save();
            $regulation->syncProductTypes($request->get('product_types', []));

            $department->saveHistoryChangeRegulation($regulation->id, $original, $regulation->attributesToArray(), $originalProductTypes, $request->get('product_types', []));

            DB::commit();

            return $this->responseSuccess($department->getRegulations());
        } catch (Exception $exception) {
            DB::rollBack();
            $this->responseErrors('Có lỗi xảy ra!');
        }

    }

    public function historyChangeRegulation(Request $request, $departmentId, $regulationId)
    {
        $regulation = Regulation::query()->findOrFail($regulationId);

        $histories = RegulationHistory::query()->with(['employee_create' => function ($query) {
            $query->with(['info' => function ($q) {
                $q->select(['id', 'fullname', 'image']);
            }]);
        }])->where('regulation_id', $regulation->id)->latest()->get();

        // 4 cột gộp lại thành 1 dòng
        $keyConditions = ['condition_compare_operator', 'condition_compare_value_end_operator', 'condition_compare_value_end', 'condition_compare_value_start'];

        $type2String = [1 => 'trên', 2 => 'trên', 3 => 'bằng', 4 => 'dưới', 5 => 'dưới'];
        $type2OperatorEnd = [1 => '<=', 2 => '<'];

        $type2OperatorStart = [1 => '>', 2 => '>=', 3 => ''];
        $type2OperatorStartReverse = [4 => '>=', 5 => '>'];

        $condition_sale_types = [1=>'Bán lẻ', 2 =>'Đại lý cấp 1', 3=>'Đại lý cấp 2', 4 =>'Đại lý cấp 3'];


        $month_type = [1 => 'Doanh số xuất hàng đã đặt cọc', 2 => 'Thực thu đủ tiền'];

        $histories = $histories->map(function ($item) use (
            $keyConditions, $type2String, $type2OperatorEnd, $type2OperatorStart,
            $type2OperatorStartReverse, $regulation, $month_type, $condition_sale_types
        ) {
            $item->logs = collect(json_decode($item->logs, true));
            $condition = [];
            foreach ($item->logs as $k => $log) {
                if (in_array($k, $keyConditions)) {
                    $condition[$k] = $log;
                }
                if ($k == 'month_type') {
                    $item->logs = $item->logs->map(function ($log, $k) use ($month_type) {
                        if ($k == 'month_type') {
                            $log['value_before'] = $month_type[$log['value_before']];
                            $log['value_after'] = $month_type[$log['value_after']];
                        }
                        return $log;
                    });
                }

                if ($k == 'condition_sale_type') {
                    $item->logs = $item->logs->map(function ($log, $k) use ($month_type, $condition_sale_types) {
                        if ($k == 'condition_sale_type') {
                            $log['value_before'] = $condition_sale_types[$log['value_before']];
                            $log['value_after'] = $condition_sale_types[$log['value_after']];
                        }
                        return $log;
                    });
                }

                if ($k == 'product_types') {
                    $item->logs = $item->logs->map(function ($log, $k) use ($month_type) {
                        if ($k == 'product_types') {
                            $stringProductTypeB = '';
                            $stringProductTypeA = '';
                            foreach ($log['value_before'] as $arrBefore) {
                                $stringProductTypeB .= '- ' .Product::PRODUCT_TYPES[$arrBefore] .'<br>';
                            }

                            foreach ($log['value_after'] as $arrAfter) {
                                $stringProductTypeA .= '- ' .Product::PRODUCT_TYPES[$arrAfter] .'<br>';
                            }

                            $log['value_before'] = $stringProductTypeB;
                            $log['value_after'] = $stringProductTypeA;
                        }
                        return $log;
                    });
                }

                if ($k == 'conditions_commissions') {
                    $item->logs = $item->logs->map(function ($log, $k) use ($month_type) {
                        if ($k == 'conditions_commissions') {
                            $arrBefores = json_decode($log['value_before'], true);
                            $arrAfters = json_decode($log['value_after'], true);

                            $stringBefore = '';
                            $stringAfter = '';
                            foreach ($arrBefores ?? [] as $arrBefore) {
                                if (($arrBefore['from_day'] ?? '') && ($arrBefore['to_day'] ?? '')) {
                                    $stringBefore .= 'Thanh toán từ ' . $arrBefore['from_day'] . ' đến ' . $arrBefore['to_day'] . ' ngày: ' . ($arrBefore['receive_percent'] ?? 0) . '%' . '</br>';
                                } else if ($arrBefore['from_day'] ?? '') {
                                    $stringBefore .= 'Thanh toán quá ' . $arrBefore['from_day'] . ' ngày: ' . ($arrBefore['receive_percent'] ?? 0) . '%' . '</br>';
                                } else if ($arrBefore['to_day'] ?? '') {
                                    $stringBefore .= 'Thanh toán quá ' . $arrBefore['to_day'] . ' ngày: ' . ($arrBefore['receive_percent'] ?? 0) . '%' . '</br>';
                                }
                            }

                            foreach ($arrAfters ?? [] as $arrAfter) {
                                if (($arrAfter['from_day'] ?? '') && ($arrAfter['to_day'] ?? '')) {
                                    $stringAfter .= 'Thanh toán từ ' . $arrAfter['from_day'] . ' đến ' . $arrAfter['to_day'] . ' ngày: ' . ($arrAfter['receive_percent'] ?? 0) . '%' . '</br>';
                                } else if ($arrAfter['from_day'] ?? '') {
                                    $stringAfter .= 'Thanh toán quá ' . $arrAfter['from_day'] . ' ngày: ' . ($arrAfter['receive_percent'] ?? 0) . '%' . '</br>';
                                } else if ($arrAfter['to_day'] ?? '') {
                                    $stringAfter .= 'Thanh toán quá ' . $arrAfter['to_day'] . ' ngày: ' . ($arrAfter['receive_percent'] ?? 0) . '%' . '</br>';
                                }
                            }
                            $log['value_before'] = $stringBefore;
                            $log['value_after'] = $stringAfter;
                        }
                        return $log;
                    });
                }

                if ($k == 'condition_type') {
                    $item->logs = $item->logs->map(function ($log, $k) use ($month_type) {
                        if ($k == 'condition_type') {
                            $log['value_before'] = $log['value_before'] == 1 ? 'Hàng hóa' : 'Dịch vụ';
                            $log['value_after'] = $log['value_after'] == 1 ? 'Hàng hóa' : 'Dịch vụ';
                        }
                        return $log;
                    });
                }

                if ($k == 'change_approver') {
                    $item->logs = $item->logs->map(function ($log, $k) use ($month_type) {
                        if ($k == 'change_approver') {
                            $log['value_before'] = $log['value_before'] ? 'Có' : 'Không';
                            $log['value_after'] = $log['value_after'] ? 'Có' : 'Không';
                        }
                        return $log;
                    });
                }

            }

            $condition = collect($condition);
            $rowBefore = '';
            $rowAfter = '';
            $checkExistsKeyConditions = [
                'condition_compare_operator' => @$condition['condition_compare_operator'] ? true : false,
                'condition_compare_value_start' => @$condition['condition_compare_value_start'] ? true : false,
                'condition_compare_value_end' => @$condition['condition_compare_value_end'] ? true : false,
                'condition_compare_value_end_operator' => @$condition['condition_compare_value_end_operator'] ? true : false,
            ];

            foreach ($condition as $keyCon => $c) {
                $check1 = $check2 = $check3 = false;
                if ($keyCon == 'condition_compare_operator' && $checkExistsKeyConditions['condition_compare_operator']) {
                    if ($c['value_before'] <= 3) {
                        $operatorStartBefore = $type2OperatorStart[$c['value_before']];
                    } else {
                        $operatorStartBefore = $type2OperatorStartReverse[$c['value_before']];
                    }

                    if ($c['value_after'] <= 3) {
                        $operatorStartAfter = $type2OperatorStart[$c['value_after']];
                    } else {
                        $operatorStartAfter = $type2OperatorStartReverse[$c['value_after']];
                    }


                    $rowBefore .= $type2String[($c['value_before'])] . ' giá nét từ ' . $operatorStartBefore . ' ';
                    $rowAfter .= $type2String[($c['value_after'])] . ' giá nét từ ' . $operatorStartAfter . ' ';
                    $check1 = true;
                } elseif (!$checkExistsKeyConditions['condition_compare_operator']) {
                    if ($regulation->condition_compare_operator <= 3) {
                        $operatorStartBefore = $type2OperatorStart[$regulation->condition_compare_operator];
                    } else {
                        $operatorStartBefore = $type2OperatorStartReverse[$regulation->condition_compare_operator];
                    }

                    $rowBefore .= $type2String[$regulation->condition_compare_operator] . ' giá nét từ ' . $operatorStartBefore . ' ';
                    $rowAfter .= $type2String[$regulation->condition_compare_operator] . ' giá nét từ ' . $operatorStartBefore . ' ';
                    $check1 = true;
                }

                if ($keyCon == 'condition_compare_value_start' && $checkExistsKeyConditions['condition_compare_value_start']) {
                    $rowBefore .= number_format($c['value_before']);
                    $rowAfter .= number_format($c['value_after']);
                    $check2 = true;
                } elseif ($check1 && !$checkExistsKeyConditions['condition_compare_value_start']) {
                    $rowBefore .= number_format($regulation->condition_compare_value_start);
                    $rowAfter .= number_format($regulation->condition_compare_value_start);
                    $check2 = true;
                }

                if ($keyCon == 'condition_compare_value_end_operator' && $checkExistsKeyConditions['condition_compare_value_end_operator']) {
                    $rowBefore .= ' đến ' . $type2OperatorEnd[$c['value_before']];
                    $rowAfter .= ' đến ' . $type2OperatorEnd[$c['value_after']];
                    $check3 = true;
                } elseif ($check2 && !$checkExistsKeyConditions['condition_compare_value_end_operator']) {
                    $rowBefore .= ' đến ' . $type2OperatorEnd[$regulation->condition_compare_value_end_operator];
                    $rowAfter .= ' đến ' . $type2OperatorEnd[$regulation->condition_compare_value_end_operator];
                    $check3 = true;
                }

                if ($keyCon == 'condition_compare_value_end' && $checkExistsKeyConditions['condition_compare_value_end']) {
                    $rowBefore .= ' ' . number_format($c['value_before']) . '%';
                    $rowAfter .= ' ' . number_format($c['value_after']) . '%';
                } elseif (($check3) && !$checkExistsKeyConditions['condition_compare_value_end']) {
                    $rowBefore .= ' ' . number_format($regulation->condition_compare_value_end) . '%';
                    $rowAfter .= ' ' . number_format($regulation->condition_compare_value_end) . '%';
                }

            }
            $conditions = ['value_before' => $rowBefore, 'value_after' => $rowAfter];

            if($rowBefore && $rowAfter) {
                $item->logs['conditions'] = $conditions;
            }

            if ($checkExistsKeyConditions['condition_compare_operator']) {
                unset($item->logs['condition_compare_operator']);
            }
            if ($checkExistsKeyConditions['condition_compare_value_start']) {
                unset($item->logs['condition_compare_value_start']);
            }
            if ($checkExistsKeyConditions['condition_compare_value_end']) {
                unset($item->logs['condition_compare_value_end']);
            }
            if ($checkExistsKeyConditions['condition_compare_value_end_operator']) {
                unset($item->logs['condition_compare_value_end_operator']);
            }

            return $item;
        });

//        dd($histories);
        return view('common.departments.regulation_history', compact('histories'));
    }

    /**
     * @param $id
     * @param $regulationId
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function deleteRegulation($id, $regulationId)
    {
        $department = Department::query()->findOrFail($id);
        $regulation = Regulation::query()->findOrFail($regulationId);
        $regulation->productTypes()->delete();
        $regulation->delete();
        $message = array(
            "message" => "Xóa quy chế thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('departmentRegulations', $department->id)->with($message);
    }

    public function conditionQuarterBonus(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $department = Department::query()->findOrFail($id);

            $oldValues = json_decode($department->conditions_quarter_bonus, true);
            $department->conditions_quarter_bonus = $request->conditions_quarter_bonus;
            $department->save();

            // $newValues = json_decode($department->conditions_quarter_bonus, true);

            // $department->saveHistoryChangeConditionsQuarterBonus($oldValues, $newValues);

            DB::commit();
            return $this->responseSuccess();
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors();
        }

    }

    public function saveRiskFund(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'risk_fund' => 'required|numeric|min:0|max:100',
                'profit_percent' => 'required|numeric|min:0|max:100'
            ]
        );

        $json = new stdClass();
        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Lưu thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $department = Department::query()->findOrFail($id);
            $department->risk_fund = $request->risk_fund;
            $department->profit_percent = $request->profit_percent;

            $department->save();
            DB::commit();
            return $this->responseSuccess();
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors();
        }

    }

    public function conditionQuarterBonusHistory($deparment_id, $tmp_id) {
        $histories = DepartmentConditionBonusHistory::query()->with(['employee_create' => function ($query) {
            $query->with(['info' => function ($q) {
                $q->select(['id', 'fullname', 'image']);
            }]);
        }])->where([
            'department_id' => $deparment_id,
            'tmp_id' => $tmp_id,
        ])->latest()->get();

        $type_conditions_from = [1=>'Lớn hơn', 2=>'Lớn hơn bằng'];
        $type_conditions_to = [1=>'Nhỏ hơn', 2=>'Nhỏ hơn bằng'];

        $histories = $histories->map(function ($item) use ($type_conditions_from, $type_conditions_to) {
           $item->logs = collect(json_decode($item->logs, true));
           foreach ($item->logs as $key => $log) {
               if($key == 'type_condition_from') {
                  $item->logs = $item->logs->map(function ($l, $k) use ($type_conditions_from) {
                     if($k == 'type_condition_from') {
                         $l['value_before'] = $type_conditions_from[$l['value_before']];
                         $l['value_after'] = $type_conditions_from[$l['value_after']];
                     }

                     return $l;
                  });
               }

               if($key == 'type_condition_to') {
                   $item->logs = $item->logs->map(function ($l, $k) use ($type_conditions_to) {
                       if($k == 'type_condition_to') {
                           $l['value_before'] = $type_conditions_to[$l['value_before']];
                           $l['value_after'] = $type_conditions_to[$l['value_after']];
                       }

                       return $l;
                   });
               }
           }

           return $item;
        });
//        dd($histories);
        return view('common.departments.condition_quater_bonus_history', compact('histories'));
    }

    public function addGroupToDepartment(Request $request) {
        $dep = Department::query()->find($request->department_id);

        if($dep) {
            $dep->group_id = $request->group_id;
            $dep->save();

            return $this->responseSuccess($dep);

        }

        return $this->responseSuccess([], 'Không tồn tai phòng ban');
    }
}
