<?php

use Illuminate\Database\Seeder;
use App\Employee;
use App\Model\Common\EmployeeInfo;
use Illuminate\Support\Facades\DB;

class EmployeesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $employee = Employee::where('email', 'thuydt.qttt@tanphat.com')->first();
        // $employee->password = bcrypt("Dnsmedia@2023");
        // $employee->save();
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('employee_infos')->truncate();
        DB::table('employees')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        DB::statement("INSERT INTO `employee_infos` (`id`, `code`, `fullname`, `image`, `telephone`, `department_id`, `part_id`, `team_id`, `academic_level`, `major_id`, `permanent_residence`, `birthday`, `id_card`, `grant_date`, `grant_location`, `tax_code`, `gender`, `marital_status`, `enter_date`, `phone_payment_by_company`, `account_number`, `bank_name`, `bank_province`, `bank_branch`, `insurance_start_date`, `vacation_start_date`, `deposit`, `deposit_per_month`, `keep_degree`, `address`, `description`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `email`, `account_name`, `company_id`, `is_contract`, `is_trial`, `trial_end_date`, `school`, `type_of_education`, `national`, `religion`, `social_insurance_code`, `working_process`, `employee_position_id`, `leave_date`, `return_date`, `graduation_year`, `province_id_residence`, `district_id_residence`, `ward_id_residence`, `hamlet_residence`, `province_id_address`, `district_id_address`, `ward_id_address`, `hamlet_address`, `job_application_file`, `curriculum_vitae_file`, `birth_certificate_file`, `health_certification_file`, `diplomas_file`, `identity_card_file`, `registration_book_file`, `certificate_of_no_criminal_record_file`, `employee_role_id`, `employee_work_position_id`, `employee_concurrently_position_id`, `date_issuance_tax`, `vacation_start_date_type`, `insurance_start_date_type`, `trial_start_date`, `sign_official_contract_date`, `month_punish_discipline`, `ssn`, `seniority_start_date_type`, `seniority_start_date`)
        VALUES
            (1, 'DNS01', 'Nguyễn Đăng Nam', NULL, '0962241836', 1, NULL, NULL, 'dai_hoc', NULL, 'HN', '1986-11-01', '1818181818', '2022-08-30', 'HN', NULL, 1, 'doc_than', '2019-09-11', 1, '010999888765', 'Vietcombank', 1, 'Thành Công', '2020-04-16', '2019-09-11', NULL, NULL, NULL, 'HN', NULL, 1, NULL, NULL, '2020-04-16 04:12:28', '2022-10-12 08:56:19', 'namdangit@gmail.com', NULL, 1, 0, 0, NULL, NULL, NULL, 'Kinh', 'Kinh', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '/uploads/1665539749screen-shot-2022-09-07-at-00438.png', NULL, NULL, NULL, NULL, 2, 2, NULL, '2022-04-12', 1, 1, NULL, NULL, NULL, '1', 2, NULL)");

        $employee = Employee::create([
            'id' => 1,
            'email' => "namdangit@gmail.com",
            'password' => bcrypt("123456"),
            'status' => 1,
            'employee_info_id' => 1
        ]);

        $employee->assignRole('Super Admin');


        DB::statement("INSERT INTO `employee_infos` (`id`, `code`, `fullname`, `image`, `telephone`, `department_id`, `part_id`, `team_id`, `academic_level`, `major_id`, `permanent_residence`, `birthday`, `id_card`, `grant_date`, `grant_location`, `tax_code`, `gender`, `marital_status`, `enter_date`, `phone_payment_by_company`, `account_number`, `bank_name`, `bank_province`, `bank_branch`, `insurance_start_date`, `vacation_start_date`, `deposit`, `deposit_per_month`, `keep_degree`, `address`, `description`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`, `email`, `account_name`, `company_id`, `is_contract`, `is_trial`, `trial_end_date`, `school`, `type_of_education`, `national`, `religion`, `social_insurance_code`, `working_process`, `employee_position_id`, `leave_date`, `return_date`, `graduation_year`, `province_id_residence`, `district_id_residence`, `ward_id_residence`, `hamlet_residence`, `province_id_address`, `district_id_address`, `ward_id_address`, `hamlet_address`, `job_application_file`, `curriculum_vitae_file`, `birth_certificate_file`, `health_certification_file`, `diplomas_file`, `identity_card_file`, `registration_book_file`, `certificate_of_no_criminal_record_file`, `employee_role_id`, `employee_work_position_id`, `employee_concurrently_position_id`, `date_issuance_tax`, `vacation_start_date_type`, `insurance_start_date_type`, `trial_start_date`, `sign_official_contract_date`, `month_punish_discipline`, `ssn`, `seniority_start_date_type`, `seniority_start_date`)
        VALUES
            (2, 'DNS02', 'Nguyễn Đăng Quang', NULL, '0962241837', 1, NULL, NULL, 'dai_hoc', NULL, 'HN', '1986-11-01', '1818181818', '2022-08-30', 'HN', NULL, 1, 'doc_than', '2019-09-11', 1, '010999888765', 'Vietcombank', 1, 'Thành Công', '2020-04-16', '2019-09-11', NULL, NULL, NULL, 'HN', NULL, 1, NULL, NULL, '2020-04-16 04:12:28', '2022-10-12 08:56:19', 'quangdangit@gmail.com', NULL, 1, 0, 0, NULL, NULL, NULL, 'Kinh', 'Kinh', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '/uploads/1665539749screen-shot-2022-09-07-at-00438.png', NULL, NULL, NULL, NULL, 2, 2, NULL, '2022-04-12', 1, 1, NULL, NULL, NULL, '1', 2, NULL)");


        $employee = Employee::create([
            'id' => 2,
            'email' => "quangdangit@gmail.com",
            'password' => bcrypt("123456"),
            'status' => 1,
            'employee_info_id' => 2
        ]);
}
}
