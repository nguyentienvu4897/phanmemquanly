<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdditionAccountingRequestDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addition_accounting_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('objectable_id')->nullable();
            $table->string('objectable_type')->nullable();
            $table->string('objectable_code')->nullable();
            $table->string('objectable_name')->nullable();
            $table->string('contractable_id')->nullable();
            $table->string('contractable_type')->nullable();
            $table->string('contractable_code')->nullable();
            $table->text('note')->nullable();
            $table->decimal('money', 16, 2)->nullable();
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
        Schema::dropIfExists('addition_accounting_request_details');
    }
}
