<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class IndexTableV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('CREATE INDEX idx_bill_adjust_dept_request_id ON bill_adjust_dept_request_details (bill_adjust_dept_request_id)');
        DB::statement('CREATE INDEX idx_bill_adjust_dept_request_detail_id ON bill_adjust_dept_request_detail_items (bill_adjust_dept_request_detail_id)');

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP INDEX idx_bill_adjust_dept_request_id ON bill_adjust_dept_request_details');
        DB::statement('DROP INDEX idx_bill_adjust_dept_request_detail_id ON bill_adjust_dept_request_detail_items');
    }
}
