<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectContractCustomerInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_contract_customer_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->string('deputy_name')->comment('người đại diện');
            $table->string('deputy_role')->comment('chức vụ');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
        
            $table->integer('customer_type')->nullable();
            $table->string('customer_name')->nullable();
            $table->unsignedBigInteger('customer_deputy_id')->nullable();
            $table->foreign('customer_deputy_id')->references('id')->on('customer_deputies');
            
            $table->string('contact_name')->nullable();
            $table->string('identity_card_number')->nullable();
            $table->date('identity_card_date')->nullable();
            $table->unsignedBigInteger('identity_card_place')->nullable();
            $table->foreign('identity_card_place')->references('id')->on('provinces');
            
            $table->string('contact_address')->nullable();
            $table->string('customer_contact_phone')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('customer_short_name')->nullable();
            $table->string('customer_fax')->nullable();
            $table->string('customer_address')->nullable();

            $table->timestamps();
        });

        Schema::create('project_contract_quotations', function (Blueprint $table) { 
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->unsignedBigInteger('quotation_id');
            $table->foreign('quotation_id')->references('id')->on('quotations');
        });

        Schema::create('project_contract_products', function (Blueprint $table) {  
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->string('model_name')->nullable();
            $table->text('product_attributes')->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->foreign('unit_id')->references('id')->on('units');
            $table->string('unit_name')->nullable();

            $table->decimal('quantity', 16,2)->default(0);
            $table->decimal('price', 16,2)->default(0);
            $table->decimal('total_amount', 16,2)->default(0);
            $table->decimal('extra_cost', 16,2)->default(0);
            $table->decimal('warning_price', 16,2)->default(0);
            $table->text('note')->nullable();
          
            $table->unsignedBigInteger('model_id')->nullable();
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('brand_name')->nullable();
            $table->string('manufacture_name')->nullable();
            $table->string('origin_name')->nullable();
            $table->string('product_type')->nullable();
            $table->string('barcode')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('code')->nullable();
            $table->string('avatar')->nullable();
            $table->text('product_videos')->nullable();
            $table->text('product_galleries')->nullable();
            $table->text('product_categories')->nullable();
            $table->text('extend_attributes')->nullable();

               
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('manufacture_id')->nullable();
            $table->foreign('brand_id')->references('id')->on('brands');
            $table->foreign('manufacture_id')->references('id')->on('manufactures');

            $table->unsignedBigInteger('origin_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();
            $table->foreign('origin_id')->references('id')->on('origins');
                       $table->foreign('group_id')->references('id')->on('groups');
                       
            $table->unsignedBigInteger('promo_campaign_id')->nullable();            
            $table->foreign('promo_campaign_id')->references('id')->on('promo_campaigns');

            $table->decimal('norm', 16,2)->comment('định mức')->default(0);
           
            $table->integer('guarantee')->default(0);
            $table->string('guarantee_type')->nullable();
            $table->decimal('sale_max_percent', 5,2)->comment('định mức')->default(0);
            $table->decimal('exported_qty', 16,2)->comment('định mức')->default(0);
            $table->decimal('adjusted_price', 16,2)->comment('định mức')->default(0);
            $table->decimal('unit_coefficient', 16,2)->comment('định mức')->default(0);
            $table->text('standard_accessories')->nullable();
            $table->timestamps();

        });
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
        Schema::create('project_contract_process_payments', function (Blueprint $table) { 
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->decimal('amount', 16, 2)->default(0)->nullable();
            $table->decimal('percent', 5, 2)->default(0)->nullable();
            $table->string('note')->nullable();
            $table->text('addition_content')->nullable();

            $table->timestamps();
        });
        Schema::create('project_contract_costs', function (Blueprint $table) { 
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id')->references('id')->on('costs');
            $table->string('name')->nullable();
            $table->decimal('value', 16, 2)->default(0)->nullable();
            $table->decimal('value_before_discount', 16, 2)->default(0)->nullable();
            $table->decimal('value_discount', 16, 2)->default(0)->nullable();
            $table->decimal('value_after_discount', 16, 2)->default(0)->nullable();
            $table->decimal('value_extra', 16, 2)->default(0)->nullable();
            $table->decimal('company_discount_percent', 5, 2)->default(0)->nullable();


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
        Schema::dropIfExists('project_contract_customer_infos');
        Schema::dropIfExists('project_contract_quotations');
        Schema::dropIfExists('project_contract_products');
        Schema::dropIfExists('project_contract_combos');
        Schema::dropIfExists('project_contract_combo_groups');
        Schema::dropIfExists('project_contract_combo_group_options');
        Schema::dropIfExists('project_contract_combo_group_option_products');
        Schema::dropIfExists('project_contract_combo_products');
        Schema::dropIfExists('project_contract_process_payments');
        Schema::dropIfExists('project_contract_costs');
    }
}
