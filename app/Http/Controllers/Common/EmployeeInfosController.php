<?php

namespace App\Http\Controllers\Common;

use App\ExcelExports\EmployeeInfoExport;
use App\Helpers\CmcS3Helper;
use App\Model\Common\District;
use App\Model\Common\EmployeeHistoryStatus;
use App\Model\Common\Role2;
use App\Model\Common\Ward;
use App\Model\Common\WorkingPosition;
use App\Services\Employee\ExportEmployeeInfoService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;
use App\Employee;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeIncome;
use App\Model\Common\FamilyMember;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\Common\Team;
use App\Model\Common\Major;
use App\Model\Common\Province;
use App\Model\Common\Company;
use Validator;
use \Carbon\Carbon;
use \stdClass;
use Response;
use Auth;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\EmployeeInfosImport;
use App\Model\Common\EmployeeHistory;
use App\Model\Common\EmployeePosition;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;

class EmployeeInfosController extends Controller
{
	protected $view = 'common.employee_infos';
	// Trang danh sách hồ sơ nhân viên
    public function index()
	{
		$departments = Department::select(['id', 'name'])->get();
		$companies = Company::where('status', '!=', 0)->select(['id', 'name'])->get();
		return view($this->view.'.index', compact(['departments', 'companies']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $employee_infos = EmployeeInfo::searchByFilter($request);

		return Datatables::of($employee_infos)
			->editColumn('department_id', function ($employee_info) {
				if($employee_info->department_id){
					return $employee_info->department->name;
				} else {
					return 'Chưa rõ';
				}
			})
            ->editColumn('updated_by', function ($employee_info) {
                if($employee_info->employee){
                    return $employee_info->employee->fullname;
                } else {
                    return 'ADMIN';
                }
            })
            ->editColumn('status', function ($employee_info) {
                if ($employee_info->status == 0) {
                    return '<span class="bg-danger status-span">Khóa</span>';
                } else if ($employee_info->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                }
            })
            ->editColumn('address', function ($employee_info) {
                return $employee_info->getAddressAttribute($employee_info->address);
            })
            ->addColumn('action', function ($employee_info) {
                return
                    '<a href="'. route('employeeInfoShow', $employee_info->id) .'" title="Xem nhân viên" class="btn btn-mini btn-primary"><i class="fa fa-eye"></i></a> ' .
//					'<a href="'. route('employeeInfoDelete', $employee_info->id) .'" title="Xóa nhân viên" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a> '.
					'<a href="'. route('employeeInfo.showHistories', $employee_info->id) .'" title="Lịch sử chức vụ" class="btn btn-mini btn-danger"><i class="fa fa-history"></i></a>'.
					'&nbsp;<a href="'. route('employeeInfo.showHistoryStatus', $employee_info->id) .'" title="Lịch sử trạng thái" class="btn btn-mini btn-danger"><i class="fa fa-user"></i></a>';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

	// Trang tạo hồ sơ
	public function create()
	{
        return view('not_found');

		$companies = Company::where('status', '!=', 0)->select(['id', 'name'])->get();
		$provinces = Province::where('nation_id', 1)->select(['id', 'name'])->get();
		$departments = Department::where('status', '=', '1')->select(['id', 'name', 'company_id'])->get();
		$parts = Part::where('status', '=', '1')->select(['id', 'name', 'department_id'])->get();
		$teams = Team::where('status', '=', '1')->select(['id', 'name', 'part_id'])->get();
		$majors = Major::where('status', 1)->select(['id', 'name'])->get();
		$employee_positions = Role2::query()->get();
        $work_positions = WorkingPosition::query()->select(['id', 'name'])->get();

		return view($this->view.'.create', compact(['departments', 'parts', 'teams', 'provinces', 'majors', 'companies', 'employee_positions', 'work_positions']));
	}

    // Trang sửa hồ sơ
    public function show($id)
    {
        $companies = Company::where('status', '!=', 0)->select(['id', 'name'])->get();
        $provinces = Province::where('nation_id', 1)->select(['id', 'name'])->get();
        $employee_info = EmployeeInfo::findOrFail($id);
        // Phần này cần bàn lại xem xử lý những record status = 0 thế nào
        $departments = Department::where('status', '=', '1')->select(['id', 'name', 'company_id'])->get();
        $parts = Part::where('status', '=', '1')->select(['id', 'name', 'department_id'])->get();
        $teams = Team::where('status', '=', '1')->select(['id', 'name', 'part_id'])->get();
        $majors = Major::where('status', 1)->select(['id', 'name'])->get();
        $employee_positions = Role2::query()->select(['id', 'name'])->get();
        $work_positions = WorkingPosition::query()->select(['id', 'name'])->get();

        $provinces_residence = Province::where('nation_id', '=', 1)->select(['id', 'name'])->get();
        $districts_residence = District::where('province_id', '=', $employee_info->province_id_residence)->select(['id', 'name'])->get();
        $wards_residence = Ward::where('district_id', '=', $employee_info->district_id_residence)->select(['id', 'name'])->get();
        $provinces_address = Province::where('nation_id', '=', 1)->select(['id', 'name'])->get();
        $districts_address  = District::where('province_id', '=', $employee_info->province_id_address )->select(['id', 'name'])->get();
        $wards_address  = Ward::where('district_id', '=', $employee_info->district_id_address )->select(['id', 'name'])->get();

        return view($this->view.'.show', compact(['employee_info', 'departments', 'parts',
            'teams', 'provinces', 'majors', 'companies', 'employee_positions', 'provinces_residence', 'districts_residence',
            'wards_residence','provinces_address','districts_address', 'wards_address', 'work_positions']));
    }

	// Trang sửa hồ sơ
	public function edit($id)
	{
        return view('not_found');

		$companies = Company::where('status', '!=', 0)->select(['id', 'name'])->get();
		$provinces = Province::where('nation_id', 1)->select(['id', 'name'])->get();
		$employee_info = EmployeeInfo::findOrFail($id);
		// Phần này cần bàn lại xem xử lý những record status = 0 thế nào
		$departments = Department::where('status', '=', '1')->select(['id', 'name', 'company_id'])->get();
		$parts = Part::where('status', '=', '1')->select(['id', 'name', 'department_id'])->get();
		$teams = Team::where('status', '=', '1')->select(['id', 'name', 'part_id'])->get();
		$majors = Major::where('status', 1)->select(['id', 'name'])->get();
		$employee_positions = Role2::query()->select(['id', 'name'])->get();
		$work_positions = WorkingPosition::query()->select(['id', 'name'])->get();

        $provinces_residence = Province::where('nation_id', '=', 1)->select(['id', 'name'])->get();
        $districts_residence = District::where('province_id', '=', $employee_info->province_id_residence)->select(['id', 'name'])->get();
        $wards_residence = Ward::where('district_id', '=', $employee_info->district_id_residence)->select(['id', 'name'])->get();
        $provinces_address = Province::where('nation_id', '=', 1)->select(['id', 'name'])->get();
        $districts_address  = District::where('province_id', '=', $employee_info->province_id_address )->select(['id', 'name'])->get();
        $wards_address  = Ward::where('district_id', '=', $employee_info->district_id_address )->select(['id', 'name'])->get();

		return view($this->view.'.edit', compact(['employee_info', 'departments', 'parts',
            'teams', 'provinces', 'majors', 'companies', 'employee_positions', 'provinces_residence', 'districts_residence',
            'wards_residence','provinces_address','districts_address', 'wards_address', 'work_positions']));
	}

	// Hàm tạo hồ sơ
	public function store(Request $request)
	{
		/**
		 * Chuyên ngành bổ sung chức năng thêm mới nhanh
		 * Thành viên gia đình - mối quan hệ (relation)
		 * Dân tộc : national - bắt buộc
		 * Tôn giáo:
		 * Mã bảo hiểm xã hội
		 * Quá trình công tác nhập text
		 * Chức vụ : position
		 * Trường học : school
		 * Loại hình đạo tạo
		 */
		$validate = Validator::make(
			$request->all(),
			[
				'fullname' => 'required|max:255',
				'email' => 'required|email|max:255|unique:employee_infos',
				'image' => 'required',
				'type_of_education' => 'nullable|max:255',
				'school' => 'nullable|max:255',
				'department_id' => 'required|exists:departments,id',
				'part_id' => 'nullable|exists:parts,id',
				'team_id' => 'nullable|exists:teams,id',
				'employee_role_id' => 'nullable|exists:roles2,id',
				'employee_work_position_id' => 'nullable|exists:working_positions,id',
				'employee_concurrently_position_id' => 'nullable|exists:working_positions,id',
				'academic_level' => 'required',
				'telephone' => 'required|regex:/^(0)[0-9]{9,11}$/',
//				'permanent_residence' => 'required|max:255',
//				'address' => 'required|max:255',
//				'national' => 'required|max:255',
				'tax_code' => 'nullable|max:255|unique:employee_infos',
				'birthday' => 'required|date',
				'id_card' => 'required|max:255|unique:employee_infos',
				'grant_date' => 'required|date',
				'grant_location' => 'required|max:255',
				'gender' => 'required',
				'marital_status' => 'required',
				'enter_date' => 'required|date',
				'phone_payment_by_company' => 'required',
				'account_number' => 'nullable|max:255',
				'religion' => 'nullable|max:255',
				'working_process' => 'nullable',
				'social_insurance_code' => 'nullable|max:255',
				'bank_name' => 'nullable|max:255',
				'bank_branch' => 'nullable|max:255',
				'bank_province' => 'nullable|exists:provinces,id',
				'status' => 'required',
				'incomes' => 'nullable|array',
				'incomes.*.start_date' => 'required|date',
				'incomes.*.end_date' => 'required|date|after_or_equal:incomes.*.start_date',
				'incomes.*.contract_type' => 'required',
				'incomes.*.salary_coefficient' => 'nullable|numeric|min:0|max:999',
				'incomes.*.regional_minimum' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.base_salary' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.advance_bonus' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.fuel_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.phone_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.toxic_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.house_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.foreign_language_allowance' => 'nullable|min:0|numeric|max:999999999999',
				'incomes.*.other_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'family_members' => 'nullable|array',
				'family_members.*.name' => 'required|max:255',
				'family_members.*.relation' => 'required|max:255',
				'family_members.*.birthday' => 'required|date',
				'deposit' => 'nullable|numeric|max:999999999999',
				'deposit_per_month' => 'nullable|numeric|max:999999999999',
				'seniority_start_date' => 'required_if:seniority_start_date_type,1|nullable|date',
				'vacation_start_date' => 'required_if:vacation_start_date_type,1|nullable|date',
				'insurance_start_date' => 'required_if:insurance_start_date_type,1|nullable|date',
				'date_issuance_tax' => 'nullable|date',
				'company_id' => 'required|exists:companies,id',
				'trial_end_date' => 'required_if:is_trial,true|nullable|date|after:trial_start_date',
				'trial_start_date' => 'required_if:is_trial,true|nullable|date',
				'sign_official_contract_date' => 'nullable|date',
				'month_punish_discipline' => 'nullable|numeric',
					'graduation_year' => 'nullable|numeric|min:0',

					'province_id_residence' => 'required',
					'district_id_residence' => 'required',
					'ward_id_residence' => 'required',
					'hamlet_residence' => 'required',
					'province_id_address' => 'required',
					'district_id_address' => 'required',
					'ward_id_address' => 'required',
					'hamlet_address' => 'required',

					'job_application_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
					'curriculum_vitae_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
					'birth_certificate_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
					'health_certification_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
					'diplomas_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
					'identity_card_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
					'registration_book_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
					'certificate_of_no_criminal_record_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
			],
			[
				// 'code.required' => 'Mã nhân viên bắt buộc phải nhập',
                // 'code.max' => 'Mã nhân viên chỉ nhập tối đa 50 ký tự',
				// 'code.unique' => 'Đã tồn tại trên hệ thống',
				// 'code.regex' => 'Không hợp lệ',
				'fullname.required' => 'Tên đầy đủ bắt buộc phải nhập',
				'fullname.max' => 'Tên đầy đủ chỉ nhập tối đa 255 ký tự',
				'school.max' => 'Tên đầy đủ chỉ nhập tối đa 255 ký tự',
				'type_of_education.max' => 'Tên đầy đủ chỉ nhập tối đa 255 ký tự',
				'email.required' => 'Email bắt buộc phải nhập',
				'email.email' => 'Địa chỉ email không đúng',
				'email.max' => 'Địa chỉ email chỉ nhập tối đa 255 ký tự',
				'email.unique' => 'Địa chỉ email đã tồn tại trên hệ thống',
				'image.required' => 'Ảnh đại diện bắt buộc phải nhập',
				'telephone.required' => 'Số điện thoại bắt buộc phải nhập',
				'telephone.regex' => 'Số điện thoại không hợp lệ',
				'permanent_residence.required' => 'Hộ khẩu thường trú bắt buộc phải nhập',
				'permanent_residence.max' => 'Hộ khẩu thường trú nhập tối đa 255 ký tự',
				'national.required' => 'Tôn giáo bắt buộc phải nhập',
				'address.required' => 'Địa chỉ bắt buộc phải nhập',
				'address.max' => 'Địa chỉ nhập tối đa 255 ký tự',
				'tax_code.max' => 'Nhập tối đa 255 ký tự',
                'tax_code.unique' => 'Đã tồn tại trên hệ thống',
				'department_id.required' => 'Phòng ban bắt buộc phải nhập',
				'department_id.exists' => 'Phòng ban không tồn tại trên hệ thống',
				'part_id.exists' => 'Bộ phận không tồn tại trên hệ thống',
				'team_id.exists' => 'Tổ không tồn tại trên hệ thống',
				'employee_role_id.exists' => 'Chức vụ không tồn tại trên hệ thống',
				'employee_work_position_id.exists' => 'Vị trí công việc không tồn tại trên hệ thống',
				'employee_concurrently_position_id.exists' => 'Vị trí kiêm nhiệm không tồn tại trên hệ thống',
				'academic_level.required' => 'Trình độ học vấn bắt buộc phải nhập',
				'birthday.required' => 'Ngày sinh bắt buộc phải nhập',
				'birthday.date' => 'Ngày sinh không hợp lệ',
				'id_card.required' => 'CMND bắt buộc phải nhập',
				'id_card.max' => 'Nhập tối đa 255 ký tự',
                'id_card.unique' => 'Đã tồn tại trên hệ thống',
				'grant_date.required' => 'Ngày cấp bắt buộc phải nhập',
				'grant_date.date' => 'Ngày cấp không hợp lệ',
				'grant_location.required' => 'Nơi cấp bắt buộc phải nhập',
				'grant_location.max' => 'Nhập tối đa 255 ký tự',
				'gender.required' => 'Giới tính bắt buộc phải nhập',
				'marital_status.required' => 'Tình trạng hôn nhân bắt buộc phải nhập',
				'enter_date.required' => 'Ngày vào công ty bắt buộc phải nhập',
				'enter_date.date' => 'Ngày vào công ty không hợp lệ',
				'phone_payment_by_company.required' => 'Thanh toán điện thoại theo công ty bắt buộc phải nhập',
				'account_number.max' => 'Nhập tối đa 255 ký tự',
				'bank_name.max' => 'Nhập tối đa 255 ký tự',
				'bank_branch.max' => 'Nhập tối đa 255 ký tự',
				'religion.max' => 'Nhập tối đa 255 ký tự',
				'social_insurance_code.max' => 'Nhập tối đa 255 ký tự',
				'bank_province.exists' => 'Không tồn tại trên hệ thống',
				'status.required' => 'Trạng thái bắt buộc phải nhập',
				'incomes.*.start_date.required' => 'Ngày bắt đầu bắt buộc phải nhập',
				'incomes.*.start_date.date' => 'Ngày bắt đầu không hợp lệ',
				'incomes.*.end_date.required' => 'Ngày kết thúc bắt buộc phải nhập',
				'incomes.*.end_date.date' => 'Ngày kết thúc không hợp lệ',
				'incomes.*.end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu',
				'incomes.*.contract_type.required' => 'Loại hợp đồng bắt buộc phải nhập',
				'incomes.*.salary_coefficient.numeric' => 'Hệ số lương không hợp lệ',
				'incomes.*.salary_coefficient.min' => 'Không được nhập số âm',
				'incomes.*.salary_coefficient.max' => 'Hệ số lương không được vượt quá 999',
				'incomes.*.regional_minimum.numeric' => 'Mức tối thiểu vùng không hợp lệ',
				'incomes.*.base_salary.numeric' => 'Lương cơ bản không hợp lệ',
				'incomes.*.advance_bonus.numeric' => 'Tạm ứng tiền thưởng không hợp lệ',
				'incomes.*.fuel_allowance.numeric' => 'PC xăng xe không hợp lệ',
				'incomes.*.phone_allowance.numeric' => 'PC điện thoại không hợp lệ',
				'incomes.*.toxic_allowance.numeric' => 'PC độc hại không hợp lệ',
				'incomes.*.house_allowance.numeric' => 'PC nhà ở không hợp lệ',
				'incomes.*.foreign_language_allowance.numeric' => 'PC ngoại ngữ không hợp lệ',
				'incomes.*.other_allowance.numeric' => 'PC khác không hợp lệ',
				'incomes.*.regional_minimum.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.base_salary.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.advance_bonus.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.fuel_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.phone_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.toxic_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.house_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.foreign_language_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.other_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.regional_minimum.min' => 'Không được nhập số âm',
				'incomes.*.base_salary.min' => 'Không được nhập số âm',
				'incomes.*.advance_bonus.min' => 'Không được nhập số âm',
				'incomes.*.fuel_allowance.min' => 'Không được nhập số âm',
				'incomes.*.phone_allowance.min' => 'Không được nhập số âm',
				'incomes.*.toxic_allowance.min' => 'Không được nhập số âm',
				'incomes.*.house_allowance.min' => 'Không được nhập số âm',
				'incomes.*.foreign_language_allowance.min' => 'Không được nhập số âm',
				'incomes.*.other_allowance.min' => 'Không được nhập số âm',
				'family_members.*.relation.required' => 'Mối quan hệ bắt buộc phải nhập',
				'family_members.*.relation.max' => 'Nhập tối đa 255 ký tự',
				'family_members.*.name.required' => 'Tên thành viên bắt buộc phải nhập',
				'family_members.*.name.max' => 'Nhập tối đa 255 ký tự',
				'family_members.*.birthday.required' => 'Ngày sinh bắt buộc phải nhập',
				'family_members.*.birthday.date' => 'Ngày sinh không hợp lệ',
				'deposit.numeric' => 'Tiền ký quỹ không hợp lệ',
				'deposit.max' => 'Không được vượt quá 12 chữ số',
				'deposit_per_month.numeric' => 'Tiền ký quỹ hàng tháng không hợp lệ',
				'deposit_per_month.max' => 'Không được vượt quá 12 chữ số',
				'insurance_start_date.date' => 'Ngày bắt đầu đóng bảo hiểm không hợp lệ',
				'vacation_start_date.date' => 'Ngày bắt đầu tính nghỉ phép không hợp lệ',
				'seniority_start_date.date' => 'Ngày bắt đầu tính thâm niên không hợp lệ',
				'date_issuance_tax.date' => 'Ngày cấp mã số thuế không hợp lệ',
				'company_id.required' => 'Bắt buộc phải chọn',
				'company_id.exists' => 'Không tồn tại trên hệ thống',
                'graduation_year.min' => 'Không hợp lệ',

//                'province_id_residence.required' => 'Bắt buộc phải chọn',
//                'district_id_residence.required' => 'Bắt buộc phải chọn',
//                'ward_id_residence.required' => 'Bắt buộc phải chọn',
//                'hamlet_residence.required' => 'Bắt buộc phải chọn',
//                'province_id_address.required' => 'Bắt buộc phải chọn',
//                'district_id_address.required' => 'Bắt buộc phải chọn',
//                'ward_id_address.required' => 'Bắt buộc phải chọn',
//                'hamlet_address.required' => 'Bắt buộc phải chọn',

                'job_application_file.max' => 'File quá lớn',
                'job_application_file.mimes' => 'File không hợp lệ',
                'curriculum_vitae_file.max' => 'File quá lớn',
                'curriculum_vitae_file.mimes' => 'File không hợp lệ',
                'birth_certificate_file.max' => 'File quá lớn',
                'birth_certificate_file.mimes' => 'File không hợp lệ',
                'health_certification_file.max' => 'File quá lớn',
                'health_certification_file.mimes' => 'File không hợp lệ',
                'diplomas_file.max' => 'File quá lớn',
                'diplomas_file.mimes' => 'File không hợp lệ',
                'identity_card_file.max' => 'File quá lớn',
                'identity_card_file.mimes' => 'File không hợp lệ',
                'registration_book_file.max' => 'File quá lớn',
                'registration_book_file.mimes' => 'File không hợp lệ',
                'certificate_of_no_criminal_record_file.max' => 'File quá lớn',
                'certificate_of_no_criminal_record_file.mimes' => 'File không hợp lệ',
			]
		);

		$json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo nhân viên thất bại!";
            return Response::json($json);
		}

		DB::beginTransaction();
		try {
			$employee_info = new EmployeeInfo();

			$employee_info->code = randomString(16);
			$employee_info->fullname = $request->fullname;
			$employee_info->email = $request->email;
			$employee_info->telephone = $request->telephone;
			$employee_info->school = $request->school;
			$employee_info->type_of_education = $request->type_of_education;
			$employee_info->national = $request->national;
			$employee_info->religion = $request->religion;
			$employee_info->social_insurance_code = $request->social_insurance_code;
			$employee_info->working_process = $request->working_process;
			$employee_info->employee_role_id = $request->employee_role_id;
            $employee_info->employee_work_position_id = $request->employee_work_position_id;
            $employee_info->employee_concurrently_position_id = $request->employee_concurrently_position_id;
            $employee_info->address = $request->address;
			$employee_info->department_id = $request->department_id;
			$employee_info->image = $request->image;
			$employee_info->description = $request->description;
			$employee_info->part_id = $request->part_id;
			$employee_info->team_id = $request->team_id;
			$employee_info->academic_level = $request->academic_level;
			$employee_info->major_id = $request->major_id;
			$employee_info->permanent_residence = $request->permanent_residence;
			$employee_info->birthday = Carbon::parse($request->birthday);
			$employee_info->id_card = $request->id_card;
			$employee_info->grant_date = Carbon::parse($request->grant_date);
			$employee_info->grant_location = $request->grant_location;
			$employee_info->tax_code = $request->tax_code;
			$employee_info->gender = $request->gender;
			$employee_info->marital_status = $request->marital_status;
			$employee_info->enter_date = Carbon::parse($request->enter_date);
			$employee_info->date_issuance_tax = Carbon::parse($request->date_issuance_tax);
			$employee_info->phone_payment_by_company = $request->phone_payment_by_company;
			$employee_info->account_number = $request->account_number;
			$employee_info->bank_name = $request->bank_name;
			$employee_info->bank_province = $request->bank_province;
			$employee_info->bank_branch = $request->bank_branch;
			$employee_info->insurance_start_date = Carbon::parse($request->insurance_start_date);
			$employee_info->deposit = $request->deposit;
			$employee_info->deposit_per_month = $request->deposit_per_month;
            $employee_info->keep_degree = $request->keep_degree;
			$employee_info->status = $request->status;
			$employee_info->is_contract = $request->is_contract == 'true';
			$employee_info->is_trial = $request->is_trial == 'true';
			$employee_info->trial_end_date = $request->trial_end_date;
			$employee_info->trial_start_date = $request->trial_start_date;

			$employee_info->sign_official_contract_date = $request->sign_official_contract_date;
			$employee_info->month_punish_discipline = $request->month_punish_discipline;

			$employee_info->company_id = $request->company_id;
            $employee_info->created_by = Auth::user()->id;
            $employee_info->updated_by = Auth::user()->id;

            $employee_info->graduation_year = $request->graduation_year;
            $employee_info->province_id_residence = $request->province_id_residence;
            $employee_info->district_id_residence = $request->district_id_residence;
            $employee_info->ward_id_residence = $request->ward_id_residence;
            $employee_info->hamlet_residence = $request->hamlet_residence;
            $employee_info->province_id_address = $request->province_id_address;
            $employee_info->district_id_address = $request->district_id_address;
            $employee_info->ward_id_address = $request->ward_id_address;
            $employee_info->hamlet_address = $request->hamlet_address;

            $employee_info->addBrief($request);
			$employee_info->ssn = $request->ssn;

            $employee_info->save();

			$employee_info->code = "NV.".generateCode(5, $employee_info->id);
            $employee_info->save();

			$employee_info->syncIncomes($request->incomes);

			$employee_info->syncWorkProgress($request->workProgress);

			$employee_info->syncFamilyMembers($request->family_members);

			$employee_info->saveVacationStartDate($request->vacation_start_date_type, $request->vacation_start_date);

			$employee_info->saveSeniorityStartDate($request->seniority_start_date_type, $request->seniority_start_date);

			$employee_info->saveInsuranceStartDateType($request->insurance_start_date_type, $request->insurance_start_date);

			DB::commit();

			$json->success = true;
			$json->message = "Tạo nhân viên thành công!";
			return Response::json($json);
		} catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
			$json->message = "Đã có lỗi xảy ra!";
			return Response::json($json);
		}
	}

	// Hàm sửa hồ sơ
	public function update(Request $request, $id)
	{
		$validate = Validator::make(
			$request->all(),
			[
				'fullname' => 'required|max:255',
				'email' => 'required|email|max:255|unique:employee_infos,email,'.$id,
				'image' => 'required',
				'type_of_education' => 'nullable|max:255',
				'school' => 'nullable|max:255',
				'department_id' => 'required|exists:departments,id',
				'part_id' => 'nullable|exists:parts,id',
				'team_id' => 'nullable|exists:teams,id',
				'employee_role_id' => 'nullable|exists:roles2,id',
                'employee_work_position_id' => 'nullable|exists:working_positions,id',
                'employee_concurrently_position_id' => 'nullable|exists:working_positions,id',
                'academic_level' => 'required',
				'telephone' => 'required|regex:/^(0)[0-9]{9,11}$/',
//				'permanent_residence' => 'required|max:255',
//				'address' => 'required|max:255',
//				'national' => 'required|max:255',
				'tax_code' => 'nullable|max:255|unique:employee_infos,tax_code,'.$id,
				'birthday' => 'required|date',
				'id_card' => 'required|max:255|unique:employee_infos,code,'.$id,
				'grant_date' => 'required|date',
				'grant_location' => 'required|max:255',
				'gender' => 'required',
				'marital_status' => 'required',
				'enter_date' => 'required|date',
				'phone_payment_by_company' => 'required',
				'account_number' => 'nullable|max:255',
				'religion' => 'nullable|max:255',
				'working_process' => 'nullable',
				'social_insurance_code' => 'nullable|max:255',
				'bank_name' => 'nullable|max:255',
				'bank_branch' => 'nullable|max:255',
				'bank_province' => 'nullable|exists:provinces,id',
				'status' => 'required',
				'incomes' => 'nullable|array',
				'incomes.*.start_date' => 'required|date',
				'incomes.*.end_date' => 'required|date|after_or_equal:incomes.*.start_date',
				'incomes.*.contract_type' => 'required',
				'incomes.*.salary_coefficient' => 'nullable|numeric|min:0|max:999',
				'incomes.*.regional_minimum' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.base_salary' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.advance_bonus' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.fuel_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.phone_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.toxic_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.house_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.foreign_language_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'incomes.*.other_allowance' => 'nullable|numeric|min:0|max:999999999999',
				'family_members' => 'nullable|array',
				'family_members.*.name' => 'required|max:255',
				'family_members.*.relation' => 'required|max:255',
				'family_members.*.birthday' => 'required|date',
				'deposit' => 'nullable|numeric|max:999999999999',
				'deposit_per_month' => 'nullable|numeric|max:999999999999',
				'seniority_start_date' => 'required_if:seniority_start_date_type,1|nullable|date',
				'vacation_start_date' => 'required_if:vacation_start_date_type,1|nullable|date',
				'insurance_start_date' => 'required_if:insurance_start_date_type,1|nullable|date',
				'date_issuance_tax' => 'nullable|date',
				'company_id' => 'required|exists:companies,id',
				'trial_end_date' => 'required_if:is_trial,true|nullable|date|after:trial_start_date',
				'trial_start_date' => 'required_if:is_trial,true|nullable|date',
                'sign_official_contract_date' => 'nullable|date',
                'month_punish_discipline' => 'nullable|numeric',

                'graduation_year' => 'nullable|numeric|min:0',

//				'province_id_residence' => 'required',
//				'district_id_residence' => 'required',
//				'ward_id_residence' => 'required',
//				'hamlet_residence' => 'required',
//				'province_id_address' => 'required',
//				'district_id_address' => 'required',
//				'ward_id_address' => 'required',
//				'hamlet_address' => 'required',

                // file hồ sơ ban đầu
                'job_application_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
                'curriculum_vitae_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
                'birth_certificate_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
                'health_certification_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
                'diplomas_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
                'identity_card_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
                'registration_book_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
                'certificate_of_no_criminal_record_file' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',

            ],
			[
				// 'code.required' => 'Mã nhân viên bắt buộc phải nhập',
                // 'code.max' => 'Mã nhân viên chỉ nhập tối đa 50 ký tự',
				// 'code.unique' => 'Đã tồn tại trên hệ thống',
				// 'code.regex' => 'Không hợp lệ',
				'fullname.required' => 'Tên đầy đủ bắt buộc phải nhập',
				'fullname.max' => 'Tên đầy đủ chỉ nhập tối đa 255 ký tự',
				'school.max' => 'Tên đầy đủ chỉ nhập tối đa 255 ký tự',
				'type_of_education.max' => 'Tên đầy đủ chỉ nhập tối đa 255 ký tự',
				'email.required' => 'Email bắt buộc phải nhập',
				'email.email' => 'Địa chỉ email không đúng',
				'email.max' => 'Địa chỉ email chỉ nhập tối đa 255 ký tự',
				'email.unique' => 'Địa chỉ email đã tồn tại trên hệ thống',
				'image.required' => 'Ảnh đại diện bắt buộc phải nhập',
				'telephone.required' => 'Số điện thoại bắt buộc phải nhập',
				'telephone.regex' => 'Số điện thoại không hợp lệ',
				'permanent_residence.required' => 'Hộ khẩu thường trú bắt buộc phải nhập',
				'permanent_residence.max' => 'Hộ khẩu thường trú nhập tối đa 255 ký tự',
				'national.required' => 'Tôn giáo bắt buộc phải nhập',
				'address.required' => 'Địa chỉ bắt buộc phải nhập',
				'address.max' => 'Địa chỉ nhập tối đa 255 ký tự',
				'tax_code.max' => 'Nhập tối đa 255 ký tự',
                'tax_code.unique' => 'Đã tồn tại trên hệ thống',
				'department_id.required' => 'Phòng ban bắt buộc phải nhập',
				'department_id.exists' => 'Phòng ban không tồn tại trên hệ thống',
				'part_id.exists' => 'Bộ phận không tồn tại trên hệ thống',
				'team_id.exists' => 'Tổ không tồn tại trên hệ thống',
				'academic_level.required' => 'Trình độ học vấn bắt buộc phải nhập',
				'birthday.required' => 'Ngày sinh bắt buộc phải nhập',
				'birthday.date' => 'Ngày sinh không hợp lệ',
                'id_card.required' => 'CMND bắt buộc phải nhập',
				'id_card.max' => 'Nhập tối đa 255 ký tự',
                'id_card.unique' => 'Đã tồn tại trên hệ thống',
				'grant_date.required' => 'Ngày cấp bắt buộc phải nhập',
				'grant_date.date' => 'Ngày cấp không hợp lệ',
				'grant_location.required' => 'Nơi cấp bắt buộc phải nhập',
				'grant_location.max' => 'Nhập tối đa 255 ký tự',
				'gender.required' => 'Giới tính bắt buộc phải nhập',
				'marital_status.required' => 'Tình trạng hôn nhân bắt buộc phải nhập',
				'enter_date.required' => 'Ngày vào công ty bắt buộc phải nhập',
				'enter_date.date' => 'Ngày vào công ty không hợp lệ',
				'date_issuance_tax.date' => 'Ngày cấp mã số thuế không hợp lệ',
				'phone_payment_by_company.required' => 'Thanh toán điện thoại theo công ty bắt buộc phải nhập',
				'account_number.max' => 'Nhập tối đa 255 ký tự',
				'bank_name.max' => 'Nhập tối đa 255 ký tự',
				'bank_branch.max' => 'Nhập tối đa 255 ký tự',
				'religion.max' => 'Nhập tối đa 255 ký tự',
				'social_insurance_code.max' => 'Nhập tối đa 255 ký tự',
				'bank_province.exists' => 'Không tồn tại trên hệ thống',
				'status.required' => 'Trạng thái bắt buộc phải nhập',
				'incomes.*.start_date.required' => 'Ngày bắt đầu bắt buộc phải nhập',
				'incomes.*.start_date.date' => 'Ngày bắt đầu không hợp lệ',
				'incomes.*.end_date.required' => 'Ngày kết thúc bắt buộc phải nhập',
				'incomes.*.end_date.date' => 'Ngày kết thúc không hợp lệ',
				'incomes.*.end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu',
				'incomes.*.contract_type.required' => 'Loại hợp đồng bắt buộc phải nhập',
				'incomes.*.salary_coefficient.numeric' => 'Hệ số lương không hợp lệ',
				'incomes.*.salary_coefficient.min' => 'Không được nhập số âm',
				'incomes.*.salary_coefficient.max' => 'Hệ số lương không được vượt quá 999',
				'incomes.*.regional_minimum.numeric' => 'Mức tối thiểu vùng không hợp lệ',
				'incomes.*.base_salary.numeric' => 'Lương cơ bản không hợp lệ',
				'incomes.*.advance_bonus.numeric' => 'Tạm ứng tiền thưởng không hợp lệ',
				'incomes.*.fuel_allowance.numeric' => 'PC xăng xe không hợp lệ',
				'incomes.*.phone_allowance.numeric' => 'PC điện thoại không hợp lệ',
				'incomes.*.toxic_allowance.numeric' => 'PC độc hại không hợp lệ',
				'incomes.*.house_allowance.numeric' => 'PC nhà ở không hợp lệ',
				'incomes.*.foreign_language_allowance.numeric' => 'PC ngoại ngữ không hợp lệ',
				'incomes.*.other_allowance.numeric' => 'PC khác không hợp lệ',
				'incomes.*.regional_minimum.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.base_salary.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.advance_bonus.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.fuel_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.phone_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.toxic_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.house_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.foreign_language_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.other_allowance.max' => 'Không được vượt quá 12 chữ số',
				'incomes.*.regional_minimum.min' => 'Không được nhập số âm',
				'incomes.*.base_salary.min' => 'Không được nhập số âm',
				'incomes.*.advance_bonus.min' => 'Không được nhập số âm',
				'incomes.*.fuel_allowance.min' => 'Không được nhập số âm',
				'incomes.*.phone_allowance.min' => 'Không được nhập số âm',
				'incomes.*.toxic_allowance.min' => 'Không được nhập số âm',
				'incomes.*.house_allowance.min' => 'Không được nhập số âm',
				'incomes.*.foreign_language_allowance.min' => 'Không được nhập số âm',
				'incomes.*.other_allowance.min' => 'Không được nhập số âm',
				'family_members.*.name.required' => 'Tên thành viên bắt buộc phải nhập',
				'family_members.*.name.max' => 'Nhập tối đa 255 ký tự',
				'family_members.*.relation.required' => 'Mối quan hệ bắt buộc phải nhập',
				'family_members.*.relation.max' => 'Nhập tối đa 255 ký tự',
				'family_members.*.birthday.required' => 'Ngày sinh bắt buộc phải nhập',
				'family_members.*.birthday.date' => 'Ngày sinh không hợp lệ',
				'deposit.numeric' => 'Tiền ký quỹ không hợp lệ',
				'deposit.max' => 'Không được vượt quá 12 chữ số',
				'deposit_per_month.numeric' => 'Tiền ký quỹ hàng tháng không hợp lệ',
				'deposit_per_month.max' => 'Không được vượt quá 12 chữ số',
				'insurance_start_date.date' => 'Ngày bắt đầu đóng bảo hiểm không hợp lệ',
				'seniority_start_date.date' => 'Ngày bắt đầu tính thâm niên không hợp lệ',
				'vacation_start_date.date' => 'Ngày bắt đầu tính nghỉ phép không hợp lệ',
				'company_id.required' => 'Bắt buộc phải chọn',
				'company_id.exists' => 'Không tồn tại trên hệ thống',
                'graduation_year.min' => 'Không hợp lệ',

                'province_id_residence.required' => 'Bắt buộc phải chọn',
                'district_id_residence.required' => 'Bắt buộc phải chọn',
                'ward_id_residence.required' => 'Bắt buộc phải chọn',
                'hamlet_residence.required' => 'Bắt buộc phải chọn',
                'province_id_address.required' => 'Bắt buộc phải chọn',
                'district_id_address.required' => 'Bắt buộc phải chọn',
                'ward_id_address.required' => 'Bắt buộc phải chọn',
                'hamlet_address.required' => 'Bắt buộc phải chọn',

                'job_application_file.max' => 'File quá lớn',
                'job_application_file.mimes' => 'File không hợp lệ',
                'curriculum_vitae_file.max' => 'File quá lớn',
                'curriculum_vitae_file.mimes' => 'File không hợp lệ',
                'birth_certificate_file.max' => 'File quá lớn',
                'birth_certificate_file.mimes' => 'File không hợp lệ',
                'health_certification_file.max' => 'File quá lớn',
                'health_certification_file.mimes' => 'File không hợp lệ',
                'diplomas_file.max' => 'File quá lớn',
                'diplomas_file.mimes' => 'File không hợp lệ',
                'identity_card_file.max' => 'File quá lớn',
                'identity_card_file.mimes' => 'File không hợp lệ',
                'registration_book_file.max' => 'File quá lớn',
                'registration_book_file.mimes' => 'File không hợp lệ',
                'certificate_of_no_criminal_record_file.max' => 'File quá lớn',
                'certificate_of_no_criminal_record_file.mimes' => 'File không hợp lệ',

                'employee_role_id.exists' => 'Chức vụ không tồn tại trên hệ thống',
                'employee_work_position_id.exists' => 'Vị trí công việc không tồn tại trên hệ thống',
                'employee_concurrently_position_id.exists' => 'Vị trí kiêm nhiệm không tồn tại trên hệ thống',
			]
		);


		$json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa nhân viên thất bại!";
            return Response::json($json);
		}

		DB::beginTransaction();
		try {
			$employee_info = EmployeeInfo::findOrFail($id);

			$employee_info->fullname = $request->fullname;
			$employee_info->email = $request->email;
			$employee_info->telephone = $request->telephone;
			$employee_info->school = $request->school;
			$employee_info->type_of_education = $request->type_of_education;
			$employee_info->national = $request->national;
			$employee_info->religion = $request->religion;
			$employee_info->social_insurance_code = $request->social_insurance_code;
			$employee_info->working_process = $request->working_process;
			$employee_info->employee_role_id = $request->employee_role_id;
            $employee_info->employee_work_position_id = $request->employee_work_position_id;
            $employee_info->employee_concurrently_position_id = $request->employee_concurrently_position_id;
            $employee_info->department_id = $request->department_id;
			$employee_info->image = $request->image;
			$employee_info->description = $request->description;
			$employee_info->part_id = $request->part_id;
			$employee_info->team_id = $request->team_id;
			$employee_info->academic_level = $request->academic_level;
			$employee_info->major_id = $request->major_id;
			$employee_info->permanent_residence = $request->permanent_residence;
			$employee_info->birthday = Carbon::parse($request->birthday);
			$employee_info->id_card = $request->id_card;
			$employee_info->grant_date = Carbon::parse($request->grant_date);
			$employee_info->grant_location = $request->grant_location;
			$employee_info->tax_code = $request->tax_code;
			$employee_info->gender = $request->gender;
			$employee_info->marital_status = $request->marital_status;
			$employee_info->enter_date = Carbon::parse($request->enter_date);
			$employee_info->date_issuance_tax = Carbon::parse($request->date_issuance_tax);
			$employee_info->phone_payment_by_company = $request->phone_payment_by_company;
			$employee_info->account_number = $request->account_number;
			$employee_info->bank_name = $request->bank_name;
			$employee_info->bank_province = $request->bank_province;
			$employee_info->bank_branch = $request->bank_branch;
			$employee_info->deposit = $request->deposit;
			$employee_info->deposit_per_month = $request->deposit_per_month;
            $employee_info->keep_degree = $request->keep_degree;
			$employee_info->status = $request->status;
			$employee_info->is_contract = $request->is_contract == 'true';
			$employee_info->is_trial = $request->is_trial == 'true';
			$employee_info->trial_end_date = $request->trial_end_date;
			$employee_info->trial_start_date = $request->trial_start_date;
			$employee_info->sign_official_contract_date = $request->sign_official_contract_date;
			$employee_info->month_punish_discipline = $request->month_punish_discipline;
			$employee_info->company_id = $request->company_id;
            $employee_info->created_by = Auth::user()->id;
            $employee_info->updated_by = Auth::user()->id;

            $employee_info->leave_date = $request->leave_date ? Carbon::parse($request->leave_date)->format('Y-m-d') : null;
            $employee_info->return_date = ($request->return_date && $request->status == 1) ?
                Carbon::parse($request->return_date)->format('Y-m-d') : null;

            $employee_info->graduation_year = $request->graduation_year;
            $employee_info->province_id_residence = $request->province_id_residence;
            $employee_info->district_id_residence = $request->district_id_residence;
            $employee_info->ward_id_residence = $request->ward_id_residence;
            $employee_info->hamlet_residence = $request->hamlet_residence;
            $employee_info->province_id_address = $request->province_id_address;
            $employee_info->district_id_address = $request->district_id_address;
            $employee_info->ward_id_address = $request->ward_id_address;
            $employee_info->hamlet_address = $request->hamlet_address;
            $employee_info->address = $request->address;
			$employee_info->ssn = $request->ssn;

            $employee_info->addBrief($request);

            $fieldOriginal = $employee_info->getOriginal();
			$employee_info->save();
            $fieldChange = $employee_info->getChanges();

			$employee_info->syncIncomes($request->incomes);

			$employee_info->syncWorkProgress($request->workProgress);

			$employee_info->syncFamilyMembers($request->family_members);

			// lưu ngày bắt đầu tính nghỉ phép
			$employee_info->saveVacationStartDate($request->vacation_start_date_type, $request->vacation_start_date);

			// lưu ngày bắt đầu tính thâm niên

			$employee_info->saveSeniorityStartDate($request->seniority_start_date_type, $request->seniority_start_date);

			// lưu ngày bắt đầu đóng bảo hiểm
			$employee_info->saveInsuranceStartDateType($request->insurance_start_date_type, $request->insurance_start_date);

			EmployeeHistoryStatus::saveHistoryStatusEmployee($fieldOriginal, $fieldChange, $employee_info);

//            Employee::saveHistoryPosition($fieldOriginal, $fieldChange, $employee_info);

			DB::commit();

			$json->success = true;
			$json->message = "Sửa nhân viên thành công!";
			return Response::json($json);
		} catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
			$json->message = "Đã có lỗi xảy ra!";
			return Response::json($json);
		}
	}

	// Hàm khóa hồ sơ
	public function delete($id)
    {
        $employee_info = EmployeeInfo::findOrFail($id);
		$employee_info->status = 0;
        $employee_info->save();
        $employee = Employee::where('employee_info_id', $employee_info->id)->first();
        if ($employee) {
            $employee->status = 0;
            $employee->save();
        }
        $message = array(
            "message" => "Xóa nhân viên thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('employeeInfoIndex')->with($message);
    }

    // Lấy thông tin cơ bản của hồ sơ
    public function basic($id, Request $request) {
        if ($request->ajax()) {
            $info = EmployeeInfo::where('id', $id)->select(['image', 'fullname', 'code', 'id_card', 'email'])->firstOrFail();
            return Response::json(array(
                'success' => true,
                'data' => $info
            ));
        }
	}

	// Import Excel
	public function importExcel(Request $request) {
		$validate = Validator::make(
			$request->all(),
			[
                'file' => 'required|file|mimes:xlsx,xls',
			],
			[
				'file.required' => 'Không được để trống',
				'file.file' => 'Không hợp lệ',
				'file.mimes' => 'Không hợp lệ',
			]
		);

		$json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
			$import = new EmployeeInfosImport($request->file('file'));
			Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
                'invalid' => $import->getInvalidCount(),
                'invalid_rows' => $import->getInvalidRows(),
            ];
            $json->message = "Import thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
	}

	public function showHistories($id) {
		$employee_info = EmployeeInfo::findOrFail($id);
		$histories = EmployeeHistory::where('employee_info_id', $id)
			->with([
				'employee_create' => function($q) {
					$q->with([
						'info' => function($query) {
							$query->select(['id', 'fullname', 'image']);
						}
					])->select(['id', 'employee_info_id', 'image']);
				},
                'company'
			])->orderBy('created_at', 'DESC')->get();

		return view($this->view.'.history', compact(['histories', 'employee_info']));
	}

	// Xuất Excel
    public function exportExcel(Request $request) {

        $data = (new ExportEmployeeInfoService($request))->getDataForPrint();
        $result['CHI_TIET'] = $data;

        return (new EmployeeInfoExport())
            ->forData($result)
            ->download('danh_sach_nhan_vien.xlsx');

        return (new FastExcel(EmployeeInfo::with(['department'])->get()))->download('employees.xlsx', function ($employee) {
            return [
							'Tên' => $employee->fullname,
							'Email' => $employee->email,
							'Phòng ban' => $employee->department ? $employee->department->name : '',
							'Số điện thoại' => $employee->telephone,
							'Địa chỉ' => $employee->address,
                'Trạng thái' => $employee->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(EmployeeInfo::with(['department'])->get()))->download('employees.csv', function ($employee) {
            return [
				'Tên' => $employee->fullname,
				'Email' => $employee->email,
				'Phòng ban' => $employee->department ? $employee->department->name : '',
				'Số điện thoại' => $employee->telephone,
				'Địa chỉ' => $employee->address,
                'Trạng thái' => $employee->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $employees = EmployeeInfo::with(['department'])->get();
        $pdf = PDF::loadView($this->view.'.pdf', compact('employees'));
        return $pdf->download('employees.pdf');
    }

    /**
     * @param $department_id
     * @return \Illuminate\Http\JsonResponse
     */
    public function statisticsEmployeeByDepartment($department_id) {
        $department = Department::query()->findOrFail($department_id);
        $employees = EmployeeInfo::query()->where('department_id', $department_id)->get();

        $total_male = $employees->filter(function ($e){
            return $e->gender;
        })->count();

        $total_female = $employees->filter(function ($e){
            return ! $e->gender;
        })->count();

        $total_active = $employees->filter(function ($e){
            return  $e->status;
        })->count();

        $total_deactivate = $employees->filter(function ($e){
            return ! $e->status;
        })->count();

        $result = [
            'department_name' => $department->name,
            'total' => $employees->count(),
            'total_male' => $total_male,
            'total_female' => $total_female,
            'total_active' => $total_active,
            'total_deactivate' => $total_deactivate,
        ];

        return Response::json($result);
    }

    /**
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function showHistoryStatus($id) {
        $employee_info = EmployeeInfo::findOrFail($id);
        $historyStatues = EmployeeHistoryStatus::with([
            'employee_create' => function($q) {
                $q->with([
                    'info' => function($query) {
                        $query->select(['id', 'fullname', 'image']);
                    }
                ])->select(['id', 'employee_info_id', 'image']);
            }
        ])->where('employee_info_id', $id)->orderBy('created_at', 'DESC')->get();

        $historyStatues = $historyStatues->map(function ($item) use ($employee_info) {
           $item->company = $employee_info->company;
           return $item;
        });

        return view($this->view.'.history_status', compact(['historyStatues', 'employee_info']));
    }
}
