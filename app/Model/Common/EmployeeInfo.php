<?php

namespace App\Model\Common;

use App\BaseModel;

use App\Helpers\CmcS3Helper;
use App\Employee;
use App\Model\Common\EmployeeIncome;
use App\Model\Common\FamilyMember;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeInfo extends BaseModel
{
    public function newQuery()
    {
        $query = parent::newQuery()->with(['ward_address', 'district_address', 'province_address', 'ward_residence', 'district_residence', 'province_residence']);
        return $query;
    }

    public function employee_incomes()
    {
        return $this->hasMany('App\Model\Common\EmployeeIncome','employee_info_id','id');
    }

    public function family_members()
    {
        return $this->hasMany('App\Model\Common\FamilyMember','employee_info_id','id');
    }

    public function department() {
        return $this->belongsTo('App\Model\Common\Department','department_id','id');
    }

    public function part() {
        return $this->belongsTo('App\Model\Common\Part','part_id','id');
    }

    public function team() {
        return $this->belongsTo('App\Model\Common\Team','team_id','id');
    }

    public function account() {
        return $this->hasOne('App\Employee','employee_info_id','id');
    }

    public function company() {
        return $this->belongsTo('App\Model\Common\Company','company_id', 'id');
    }

    public function bankProvince () {
        return $this->belongsTo(Province::class, 'bank_province', 'id');
    }

    public function workProgress() {
        return $this->hasMany(EmployeeWorkProgressDecision::class, 'employee_info_id');
    }

    public function province_residence()
    {
        return $this->belongsTo(Province::class, 'province_id_residence', 'id');
    }

    public function district_residence()
    {
        return $this->belongsTo(District::class, 'district_id_residence', 'id');
    }

    public function ward_residence()
    {
        return $this->belongsTo(Ward::class, 'ward_id_residence', 'id');
    }

    public function province_address()
    {
        return $this->belongsTo(Province::class, 'province_id_address', 'id');
    }

    public function district_address()
    {
        return $this->belongsTo(District::class, 'district_id_address', 'id');
    }

    public function ward_address()
    {
        return $this->belongsTo(Ward::class, 'ward_id_address', 'id');
    }

    public function getAddressAttribute($value)
    {
        if ($this->province_id_address) {
            $str = $this->hamlet_address . ', Xã ' . ($this->ward_address->name ?? '') . ', Quận/Huyện ' . ($this->district_address->name ?? '') . ', Tỉnh/TP ' . ($this->province_address->name ?? '') . ', Việt Nam';
            return $str;
        }
        return $value;
    }

    public function getPermanentResidenceAttribute($value)
    {
        if ($this->province_id_residence) {
            $str = $this->hamlet_residence . ', Xã ' . ($this->ward_residence->name ?? '') . ', Quận/Huyện ' . ($this->district_residence->name ?? '') . ', Tỉnh/TP ' . ($this->province_residence->name ?? '') . ', Việt Nam';
            return $str;
        }
        return $value;
    }

    public function employee_system ()
    {
        return $this->hasOne(Employee::class, 'employee_info_id', 'id');
    }

    public function getCompanyIdAttribute($value) {
        $current_user = \Auth::user();
        if ($current_user && $current_user->employee_info_id == $this->id) {
            $companies = $current_user->companies;
            if (count($companies) > 1) {
                $current_company = session('current_company');
                if (!$current_company) {
                    $current_company = $companies[0];
                }
                return $current_company->id;
            }
        }
        return $value;
    }

    public function syncIncomes($incomes) {
        if ($incomes != null) {
            $exists = array_filter(array_map("getId", $incomes));
            EmployeeIncome::where('employee_info_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($incomes as $item) {
                $income = null;
                if (isset($item['id'])) {
                    $income = EmployeeIncome::find($item['id']);
                }
                if (!$income) $income = new EmployeeIncome();

                $income->start_date = $item['start_date'];
                $income->end_date = $item['end_date'];
                $income->contract_type = $item['contract_type'];
                $income->salary_coefficient = isset($item['salary_coefficient']) ? $item['salary_coefficient'] : 0;
                $income->regional_minimum = isset($item['regional_minimum']) ? $item['regional_minimum'] : 0;
                $income->base_salary = isset($item['base_salary']) ? $item['base_salary'] : 0;
                $income->advance_bonus = isset($item['advance_bonus']) ? $item['advance_bonus'] : 0;
                $income->fuel_allowance = isset($item['fuel_allowance']) ? $item['fuel_allowance'] : 0;
                $income->phone_allowance = isset($item['phone_allowance']) ? $item['phone_allowance'] : 0;
                $income->toxic_allowance = isset($item['toxic_allowance']) ? $item['toxic_allowance'] : 0;
                $income->house_allowance = isset($item['house_allowance']) ? $item['house_allowance'] : 0;
                $income->foreign_language_allowance = isset($item['foreign_language_allowance']) ? $item['foreign_language_allowance'] : 0;
                $income->other_allowance = isset($item['other_allowance']) ? $item['other_allowance'] : 0;
                $income->employee_info_id = $this->id;

                $income->save();
            }
        }
    }

    public function syncFamilyMembers($members) {
        if ($members != null) {
            $exists = array_filter(array_map("getId", $members));
            FamilyMember::where('employee_info_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($members as $item) {
                $member = null;
                if (isset($item['id'])) {
                    $member = FamilyMember::find($item['id']);
                }
                if (!$member) $member = new FamilyMember();

                $member->name = $item['name'];
                $member->birthday = $item['birthday'];
                $member->relation = $item['relation'];
                $member->identification_number = $item['identification_number'] ?? null;
                $member->job = $item['job'] ?? null;
                $member->phone_number = $item['phone_number'] ?? null;
                $member->address = $item['address'] ?? null;
                $member->employee_info_id = $this->id;

                $member->save();
            }
        }
    }

    public function saveSeniorityStartDate($seniority_start_date_type, $seniority_start_date) {
        if($seniority_start_date_type !== null) {
            // hợp đồng chính thức
            $incomeContractType2 = $this->employee_incomes()->where('contract_type',2)->latest()->first();

            // hợp đồng thử việc
            $incomeContractType1 = $this->employee_incomes()->where('contract_type',1)->latest()->first();

            $seniority_start_date_array = [
                '1' => $seniority_start_date ? Carbon::parse($seniority_start_date) : null,
                '2' => $this->enter_date,
                '3' => $incomeContractType2 ? Carbon::parse($incomeContractType2->start_date) : null,
                '4' => $incomeContractType1 ? Carbon::parse($incomeContractType1->start_date) : null,
            ];

            $this->seniority_start_date = $seniority_start_date_array[$seniority_start_date_type];
            $this->seniority_start_date_type = $seniority_start_date_type;

            $this->save();
        }
    }

    public function saveVacationStartDate($vacation_start_date_type, $vacation_start_date) {
        if($vacation_start_date_type !== null) {
            // hợp đồng chính thức
            $incomeContractType2 = $this->employee_incomes()->where('contract_type',2)->latest()->first();

            // hợp đồng thử việc
            $incomeContractType1 = $this->employee_incomes()->where('contract_type',1)->latest()->first();

//            dd([$vacation_start_date_type, $vacation_start_date]);
            $vacation_start_date_array = [
                '1' => $vacation_start_date ? Carbon::parse($vacation_start_date) : null,
                '2' => $this->enter_date,
                '3' => $incomeContractType2 ? Carbon::parse($incomeContractType2->start_date) : null,
                '4' => $incomeContractType1 ? Carbon::parse($incomeContractType1->start_date) : null,
            ];

            $this->vacation_start_date = $vacation_start_date_array[$vacation_start_date_type];
            $this->vacation_start_date_type = $vacation_start_date_type;

            $this->save();
        }
    }

    public function saveInsuranceStartDateType($insurance_start_date_type, $insurance_start_date) {
        if($insurance_start_date_type !== null) {
            // hợp đồng chính thức
            $incomeContractType2 = $this->employee_incomes()->where('contract_type',2)->latest()->first();

            $insurance_start_date_array = [
                '1' => $insurance_start_date ? Carbon::parse($insurance_start_date) : null,
                '2' => $incomeContractType2 ? Carbon::parse($incomeContractType2->start_date) : null,
            ];

            $this->insurance_start_date = $insurance_start_date_array[$insurance_start_date_type];
            $this->insurance_start_date_type = $insurance_start_date_type;

            $this->save();
        }
    }

    public static function getForSelect() {
        return self::select([
                'id', 'fullname as name'
            ])
            ->orderBy('fullname', 'ASC')
            ->get();
    }

	public static function searchByFilter($request) {
		$employeeActive = self::select([
            'id',
			'fullname',
			'email',
			'department_id',
			'company_id',
            'telephone',
            'address',
            'status',
            'created_by',
            'updated_by',
            'created_at',
            'enter_date',
            'province_id_address',
            'ward_id_address',
            'district_id_address',
            'hamlet_address'
		])->with(['employee_create', 'employee_update', 'department'])->where('status', 1);

        $employeeBlock = self::select([
            'id',
            'fullname',
            'email',
            'department_id',
            'company_id',
            'telephone',
            'address',
            'status',
            'created_by',
            'updated_by',
            'created_at',
            'enter_date',
            'province_id_address',
            'ward_id_address',
            'district_id_address',
            'hamlet_address'
        ])->with(['employee_create', 'employee_update', 'department'])->where('status', 0);
		$user = \Auth::user();
        if ($user->isRole('Tổng giám đốc')) {

        } else {
            $employeeActive = $employeeActive->where('company_id', $user->info->company_id);
            $employeeBlock = $employeeBlock->where('company_id', $user->info->company_id);
        }

        if (!empty($request->company)) {
            $employeeActive = $employeeActive->where('company_id', $request->company);
            $employeeBlock = $employeeBlock->where('company_id', $request->company);
        }

		if (!empty($request->fullname)) {
            $employeeActive = $employeeActive->where('fullname', 'like', '%'.$request->fullname.'%');
            $employeeBlock = $employeeBlock->where('fullname', 'like', '%'.$request->fullname.'%');
        }

		if (!empty($request->email)) {
            $employeeActive = $employeeActive->where('email', 'like', '%'.$request->email.'%');
            $employeeBlock = $employeeBlock->where('email', 'like', '%'.$request->email.'%');
        }

		if (!empty($request->telephone)) {
            $employeeActive = $employeeActive->where('telephone', 'like', '%'.$request->telephone.'%');
            $employeeBlock = $employeeBlock->where('telephone', 'like', '%'.$request->telephone.'%');
        }

		if (!empty($request->address)) {
            $employeeActive = $employeeActive->where('address', 'like', '%'.$request->address.'%');
            $employeeBlock = $employeeBlock->where('address', 'like', '%'.$request->address.'%');
        }

        if (!empty($request->department)) {
            $employeeActive = $employeeActive->where('department_id', $request->department);
            $employeeBlock = $employeeBlock->where('department_id', $request->department);
        }

		if ($request->status === '0' || !empty($request->status)) {
            $employeeActive = $employeeActive->where('status', $request->status);
            $employeeBlock = $employeeBlock->where('status', $request->status);
        }

//        if (empty($request->get('order'))) {
//            $result = $result->orderBy('created_at', 'DESC');
//        }

        $result = $employeeActive->unionAll($employeeBlock)->orderBy('status', 'DESC')->orderBy('enter_date', 'DESC');
		return $result;
	}

    public function addBrief($request) {
        if ($request->job_application_file) {
            $s3Client = new CmcS3Helper();
            $job_application_file = $s3Client->putFile($request->job_application_file, 'employee_infos');
            $this->job_application_file = $job_application_file;
        }

        if ($request->curriculum_vitae_file) {
            $s3Client = new CmcS3Helper();
            $curriculum_vitae_file = $s3Client->putFile($request->curriculum_vitae_file, 'employee_infos');
            $this->curriculum_vitae_file = $curriculum_vitae_file;
        }

        if ($request->birth_certificate_file) {
            $s3Client = new CmcS3Helper();
            $birth_certificate_file= $s3Client->putFile($request->birth_certificate_file, 'employee_infos');
            $this->birth_certificate_file = $birth_certificate_file;
        }


        if ($request->health_certification_file) {
            $s3Client = new CmcS3Helper();
            $health_certification_file = $s3Client->putFile($request->health_certification_file, 'employee_infos');
            $this->health_certification_file = $health_certification_file;
        }

        if ($request->diplomas_file) {
            $s3Client = new CmcS3Helper();
            $diplomas_file = $s3Client->putFile($request->diplomas_file, 'employee_infos');
            $this->diplomas_file = $diplomas_file;
        }

        if ($request->identity_card_file) {
            $s3Client = new CmcS3Helper();
            $identity_card_file = $s3Client->putFile($request->identity_card_file, 'employee_infos');
            $this->identity_card_file = $identity_card_file;
        }

        if ($request->registration_book_file) {
            $s3Client = new CmcS3Helper();
            $registration_book_file = $s3Client->putFile($request->registration_book_file, 'employee_infos');
            $this->registration_book_file = $registration_book_file;
        }

        if ($request->certificate_of_no_criminal_record_file) {
            $s3Client = new CmcS3Helper();
            $certificate_of_no_criminal_record_file = $s3Client->putFile($request->certificate_of_no_criminal_record_file, 'employee_infos');
            $this->certificate_of_no_criminal_record_file = $certificate_of_no_criminal_record_file;
        }
    }

    public function syncWorkProgress($workProgress) {
        EmployeeWorkProgressDecision::query()->where('employee_info_id', $this->id)->delete();
        if($workProgress) {
            foreach ($workProgress as $progress) {
                if(count($progress)) {
                    $employee_w_p = new EmployeeWorkProgressDecision();
                    $employee_w_p->employee_info_id = $this->id;
                    $employee_w_p->tv_position = $progress['tv_position'] ?? null;
                    $employee_w_p->tv_sign_day = $progress['tv_sign_day'] ?? null;
                    $employee_w_p->receive_position = $progress['receive_position'] ?? null;
                    $employee_w_p->receive_sign_day = $progress['receive_sign_day'] ?? null;
                    $employee_w_p->transfer_position = $progress['transfer_position'] ?? null;
                    $employee_w_p->transfer_sign_day = $progress['transfer_sign_day'] ?? null;
                    $employee_w_p->appoint_position = $progress['appoint_position'] ?? null;
                    $employee_w_p->appoint_sign_day = $progress['appoint_sign_day'] ?? null;
                    $employee_w_p->dismissed_position = $progress['dismissed_position'] ?? null;
                    $employee_w_p->dismissed_sign_day = $progress['dismissed_sign_day'] ?? null;
                    $employee_w_p->remunerative = $progress['remunerative'] ?? null;
                    $employee_w_p->discipline = $progress['discipline'] ?? null;
                    $employee_w_p->salary_adjustments = $progress['salary_adjustments'] ?? null;

                    $employee_w_p->save();
                }

            }
        }

    }
}
