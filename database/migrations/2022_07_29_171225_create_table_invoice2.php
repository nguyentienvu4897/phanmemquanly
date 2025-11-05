<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableInvoice2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->bigInteger('supplier_id');
            $table->string('supplier_name')->nullable();
            $table->bigInteger('buy_contract2_id');
            $table->string('buy_contract2_code');
            $table->dateTime('invoice_date');
            $table->bigInteger('nation_id');
            $table->bigInteger('currency_id');
            $table->float('payment_invoice', 16, 2)->default(0);
            $table->float('deposit_money', 16, 2)->default(0);
            $table->float('total_product_cost', 16, 2)->default(0);
            $table->tinyInteger('status')->default(3);
            $table->text('note')->nullable();
            $table->text('attachments')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('invoice2');
    }
}
