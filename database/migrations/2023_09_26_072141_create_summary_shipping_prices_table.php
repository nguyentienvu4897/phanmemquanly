<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSummaryShippingPricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('summary_shipping_prices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('shipping_quote_id');
            $table->bigInteger('currency_id');
            $table->bigInteger('supplier_sugges_id');
            $table->string('attachments');
            $table->text('note');
            $table->string('code');
            $table->tinyInteger('status');
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->bigInteger('part_id');
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->timestamp('received_time')->nullable();
            $table->timestamp('approved_time')->nullable();
            $table->timestamp('department_approved_time')->nullable();
            $table->bigInteger('approved_by')->nullable();
            $table->bigInteger('department_approver_id')->nullable();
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
        Schema::dropIfExists('summary_shipping_prices');
    }
}
