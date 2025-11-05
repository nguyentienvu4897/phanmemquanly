<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableDeclareLimitDebt extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('declare_limit_debts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('customer_id');
            $table->integer('company_id');
            $table->integer('type_calculate_interest')->nullable()->comment('cách tính lãi');
            $table->integer('limit_debt_interest')->nullable()->comment('Hạn mức công nợ tính lãi');
            $table->integer('limit_debt_export')->nullable()->comment('Hạn mức công nợ xuất hàng');
            $table->integer('created_by');
            $table->integer('updated_by');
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
        Schema::dropIfExists('declare_limit_debts');
    }
}
