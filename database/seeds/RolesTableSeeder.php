<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('roles')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        Role::create(['name' => 'Super Admin', 'display_name' => 'Quản trị hệ thống']);
        // Role::create(['name' => 'Trưởng phòng', 'display_name' => 'Trưởng phòng']);
        // Role::create(['name' => 'Giám đốc', 'display_name' => 'Giám đốc']);
        // Role::create(['name' => 'Tổng giám đốc', 'display_name' => 'Tổng giám đốc']);
    }
}
