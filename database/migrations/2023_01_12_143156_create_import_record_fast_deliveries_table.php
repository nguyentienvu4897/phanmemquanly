<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordFastDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_record_fast_deliveries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('import_record_id');
            $table->integer('employee_id');
            $table->string('employee_name')->nullable();
            $table->string('employee_code')->nullable();
            $table->double('amount',16,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('import_record_fast_deliveries');
    }
}
