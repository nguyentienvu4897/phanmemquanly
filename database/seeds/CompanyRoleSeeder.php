<?php

use Illuminate\Database\Seeder;
use App\Product;

class CompanyRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            $roles = \App\Model\Common\Role::all();
            foreach($roles as $role) {
                $role->companies()->sync([1]);
            }


            
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
