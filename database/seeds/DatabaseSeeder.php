<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            // $this->call(ProvinceSeeder::class);
            // $this->call(CompanySeeder::class);
            // $this->call(RolesTableSeeder::class);

            // $this->call(EmployeesTableSeeder::class);
            // $this->call(PermissionsTableSeeder::class);

            // $this->call(ConfigSeeder::class);
            // // $this->call(ReportTemplateSeeder::class);
            // $this->call(PriceTypeSeeder::class);
            // $this->call(BankSeeder::class);
            // $this->call(CompanyRoleSeeder::class);
            // $this->call(CompanyEmployeeSeeder::class);
            // $this->call(CreateDataWork::class);
            // $this->call(CreateDataCostDebt::class);
            // $this->call(SyncAccount::class);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            dd($e);
        }


    }
}
