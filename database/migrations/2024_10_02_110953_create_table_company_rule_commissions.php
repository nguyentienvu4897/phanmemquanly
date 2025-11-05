<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCompanyRuleCommissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_rule_commissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('company_id');
            $table->tinyInteger('room_qty');
            $table->string('delivery_address')->comment('dia chi giao hang');
            $table->string('customer_address')->comment('dia chi khach hang');
            $table->float('department_main_percent', 8, 2)->default(0);
            $table->float('department_support_percent_1', 8, 2)->default(0);
            $table->float('department_support_percent_2', 8, 2)->default(0);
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
        Schema::dropIfExists('company_rule_commissions');
    }
}
