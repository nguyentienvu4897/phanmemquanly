<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_record_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('import_record_id');
            $table->integer('index');
            $table->decimal('percent',5,2);
            $table->decimal('amount',16,2);
            $table->string('payment_method');
            $table->string('note')->nullable();
            $table->string('payment_time')->nullable();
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
        Schema::dropIfExists('import_record_payments');
    }
}
