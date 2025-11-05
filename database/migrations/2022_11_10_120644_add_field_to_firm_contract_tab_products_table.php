<?php

use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToFirmContractTabProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_id')->nullable()->change();
            $table->decimal('vat_percent', 5)->default(0)->after('sale_max_percent');
            $table->string('contract_codes', 255)->nullable()->after('vat_percent');
        });
        $products = FirmContractTabProduct::query()->with('parent')->get();
        foreach ($products as $product) {
            $product->vat_percent = $product->parent->vat_percent;
            $product->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->dropColumn('vat_percent');
            $table->dropColumn('contract_codes');
        });
    }
}
