<?php

use Illuminate\Database\Seeder;

class UpdateHasAssignBusinessToWrAssignTaskTable extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       \App\Model\Customers\WrAssignTask::query()->whereNull('parent_id')->has('executors')->update(['has_assign_business' => 1]);
    }
}
