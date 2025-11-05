<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropProjectContractCombosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Schema::dropIfExists('project_contract_combos');
        Schema::dropIfExists('project_contract_combo_groups');
        Schema::dropIfExists('project_contract_combo_group_options');
        Schema::dropIfExists('project_contract_combo_group_option_products');
        Schema::dropIfExists('project_contract_combo_products');
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('project_contract_combos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->unsignedBigInteger('combo_campaign_id');
            $table->foreign('combo_campaign_id')->references('id')->on('combo_campaigns');

            $table->timestamps();
        });

        Schema::create('project_contract_combo_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->unsignedBigInteger('combo_campaign_id');
            $table->foreign('combo_campaign_id')->references('id')->on('combo_campaigns');
            $table->unsignedBigInteger('project_contract_combo_id');
            $table->foreign('project_contract_combo_id')->references('id')->on('project_contract_combos');
            $table->unsignedBigInteger('combo_group_id')->nullable();
            $table->foreign('combo_group_id')->references('id')->on('combo_campaign_checkpoint_groups');

            $table->timestamps();
        });
        Schema::create('project_contract_combo_group_options', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->unsignedBigInteger('combo_group_id')->comment('project_contract_combo_group_id');
            $table->foreign('combo_group_id')->references('id')->on('project_contract_combo_groups');
            $table->unsignedBigInteger('combo_option_id')->nullable();
            $table->integer('is_selected')->nullable();
            $table->timestamps();
        });
        Schema::create('project_contract_combo_group_option_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id')->comment('project_contract_combo_group_option_id');
            $table->foreign('parent_id')->references('id')->on('project_contract_combo_group_options');
            $table->unsignedBigInteger('campaign_id')->comment('combo_campaign_id');
            $table->foreign('campaign_id')->references('id')->on('combo_campaigns');
            $table->integer('is_selected')->nullable();
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');
            $table->string('product_name')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('model_name')->nullable();
            $table->string('code')->nullable();
            $table->decimal('qty', 16, 2)->default(0)->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->foreign('unit_id')->references('id')->on('units');
            $table->string('unit_name')->nullable();
            $table->decimal('unit_coefficient', 16, 2)->default(0)->nullable();
            $table->decimal('base_unit_qty', 16, 2)->default(0)->nullable();
            $table->unsignedBigInteger('combo_option_product_id')->nullable();

            $table->timestamps();
        });

        Schema::create('project_contract_combo_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id')->comment('project_contract_combo_id');
            $table->foreign('parent_id')->references('id')->on('project_contract_combos');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');
            $table->string('product_name')->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('model_name')->nullable();
            $table->string('code')->nullable();
            $table->decimal('qty', 16, 2)->default(0)->nullable();
            $table->timestamps();
        });
    }
}
