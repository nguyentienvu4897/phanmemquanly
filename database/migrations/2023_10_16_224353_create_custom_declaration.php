<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomDeclaration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('custom_declarations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->bigInteger('parent_id')->nullable();
            $table->tinyInteger('type')->default(1);
            $table->bigInteger('invoice2_id')->nullable();
            $table->dateTime('invoice2_date')->nullable();
            $table->string('invoice2_code')->nullable();
            $table->bigInteger('buy_contract2_id')->nullable();
            $table->string('buy_contract2_code')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->string('supplier_code')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('numbers')->nullable()->comment('to khai');
            $table->dateTime('date')->nullable()->comment('ngày to khai');
            $table->string('number_first')->nullable()->comment('to khai dau tien');
            $table->string('tmp_number')->nullable()->comment('to khai tạm');
            $table->bigInteger('revenue_unit_id')->nullable()->comment('chi cục hải quan - don vị thu ngan');
            $table->string('revenue_unit_code')->nullable()->comment('chi cục hải quan - don vị thu ngan');
            $table->string('revenue_unit_name')->nullable()->comment('chi cục hải quan - don vị thu ngan');
            $table->bigInteger('treasury_id')->nullable()->comment('kho bạc');
            $table->string('treasury_code')->nullable()->comment('kho bạc');
            $table->string('treasury_name')->nullable()->comment('kho bạc');
            $table->bigInteger('import_export_type_id')->nullable()->comment('loại hình xnk');
            $table->string('import_export_type_code')->nullable()->comment('loại hình xnk');
            $table->string('import_export_type_name')->nullable()->comment('loại hình xnk');
            $table->tinyInteger('CO')->nullable()->comment('1:có CO, 2: nợ CO, 3: không CO');
            $table->string('note')->nullable();
            $table->text('attachments')->nullable();
            $table->text('comment')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->bigInteger('approver_id')->nullable();
            $table->dateTime('approved_time')->nullable();

            $table->bigInteger('currency_id');
            $table->string('currency_name')->nullable();
            $table->float('exchange_rate', 16, 2)->nullable();
            $table->float('sum_supplier_cost', 16, 2)->nullable();
            $table->float('sum_foreign_cost_with_tax', 16, 2)->nullable();
            $table->text('total')->nullable();
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();

            $table->timestamps();
        });

        Schema::create('custom_declaration_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('custom_declaration_id');
            $table->bigInteger('invoice_promotion2_id')->nullable();
            $table->bigInteger('invoice_product_guarantee_id')->nullable();
            $table->bigInteger('invoice_product2_id')->nullable();
            $table->bigInteger('contract_product2_id')->nullable();
            $table->string('pi_number')->nullable();
            $table->dateTime('pi_date')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->string('model_name')->nullable();
            $table->bigInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->string('unit_name')->nullable();
            $table->string('all_barcodes')->nullable();
            $table->bigInteger('unit_coefficient')->nullable();
            $table->float('qty', 12, 2)->default(0);
            $table->float('price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);

            $table->float('price_exchange', 16, 2)->default(0);
            $table->float('amount_exchange', 16, 2)->default(0);

            $table->float('cost_supplier', 16, 2)->default(0);
            $table->float('cost_foreign', 16, 2)->default(0);

            $table->float('amount_for_tax_tmp', 16, 2)->default(0)->comment('gia tri tinh thue');
            $table->float('amount_for_tax', 16, 2)->default(0)->comment('gia tri tinh thue thuc te');
            $table->float('import_tax', 16, 2)->default(0)->comment('% thue nhap khau');
            $table->float('amount_import_tax', 16, 2)->default(0)->comment('gia tri thue nhap khau');

            $table->float('environment_tax_coefficient', 8, 2)->default(0)->comment('he so thue BVMT');
            $table->tinyInteger('need_environment_tax')->default(0);
            $table->float('amount_environment_tax', 16, 2)->default(0)->comment('gia tri thue BVMT');

            $table->float('anti_dumping_duty', 8, 2)->default(0)->comment('% thue chong ban pha gia');
            $table->float('amount_anti_dumping_duty', 16, 2)->default(0)->comment('thue chong ban pha gia');

            $table->float('amount_after_vat', 16, 2)->default(0)->comment('giá trị sau thuế nhập khẩu');
            $table->float('vat_percent', 8, 2)->default(0)->comment('VAT hang NK');
            $table->float('vat_cost', 16, 2)->default(0)->comment('giá trị VAT hang NK');
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->timestamps();
        });

        Schema::create('custom_declaration_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('custom_declaration_id');
            $table->bigInteger('custom_declaration_product_id');
            $table->bigInteger('invoice_detail2_id')->nullable();
            $table->bigInteger('contract_detail2_id')->nullable();
            $table->bigInteger('order_request2_id')->nullable();
            $table->bigInteger('order_request_detail2_id')->nullable();
            $table->bigInteger('buy_contract2_id')->nullable();
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->float('qty', 8, 2)->default(0);
            $table->dateTime('date_needed')->nullable();
            $table->string('request_note')->nullable();
            $table->bigInteger('product_id')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->float('unit_coefficient', 8, 2)->default(0);
            $table->text('attachment')->nullable();
            $table->timestamps();
        });

        Schema::create('custom_declaration_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('custom_declaration_id');
            $table->bigInteger('cost_id')->nullable();
            $table->string('name')->nullable();
            $table->float('amount', 16, 2)->nullable();
            $table->bigInteger('currency_id')->nullable();
            $table->string('currency_name')->nullable();
            $table->float('exchange_rate', 16, 2)->default(0);
            $table->float('amount_exchange', 16, 2)->default(0);
            $table->bigInteger('supplier_id')->nullable();
            $table->string('supplier_code')->nullable();
            $table->string('supplier_name')->nullable();
            $table->text('attachment')->nullable();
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
        Schema::dropIfExists('custom_declarations');
        Schema::dropIfExists('custom_declaration_products');
        Schema::dropIfExists('custom_declaration_product_details');
        Schema::dropIfExists('custom_declaration_costs');
    }
}
