<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInWarehousePrepickRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_prepick_request_details', function (Blueprint $table) {
            $table->decimal('prepick_qty', 12, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_prepick_request_details', function (Blueprint $table) {
            $table->integer('prepick_qty')->nullable()->change();
        });
    }
}
