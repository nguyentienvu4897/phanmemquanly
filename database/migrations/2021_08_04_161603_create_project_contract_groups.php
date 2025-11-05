<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectContractGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_contract_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('project_contracts');
            $table->decimal('total_cost', 16, 2)->default(0);
            $table->decimal('total_extra_cost', 16, 2)->default(0);
            $table->decimal('cost_after_extra', 16, 2)->default(0);
            $table->decimal('sale_invoice', 16, 2)->default(0);
            $table->decimal('cost_after_sale', 16, 2)->default(0);
            $table->decimal('cost_before_vat', 16, 2)->default(0);
            $table->decimal('vat_percent', 5, 2)->default(0);
            $table->decimal('vat_cost', 16, 2)->default(0);
            $table->decimal('cost_after_vat', 16, 2)->default(0);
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
        Schema::dropIfExists('project_contract_groups');
    }
}
