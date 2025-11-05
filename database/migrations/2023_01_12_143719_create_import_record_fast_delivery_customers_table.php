<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordFastDeliveryCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_record_fast_delivery_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('customer_id');
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->double('amount',16,2);
            $table->text('attachment')->nullable();
            $table->integer('import_record_id');
            $table->integer('import_record_fast_delivery_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('import_record_fast_delivery_customers');
    }
}
