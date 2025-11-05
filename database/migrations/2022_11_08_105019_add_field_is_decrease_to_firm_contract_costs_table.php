<?php

use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractTab;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldIsDecreaseToFirmContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->boolean('is_decrease')->default(false)->after('exported');
            $table->unsignedBigInteger('root_firm_contract_id')->nullable()->after('firm_contract_id');
        });
        $costs = FirmContractCost::all();
        foreach ($costs as $cost) {
            if ($cost->firm_contract->type === FirmContract::PL_BO_SUNG) {
                $cost->root_firm_contract_id = $cost->firm_contract->parent_contract_id;
            } else {
                $cost->root_firm_contract_id = $cost->firm_contract_id;
            }
            $cost->save();
        }

        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->decimal('delivery_decrease_annex', 10)->default(0)->after('delivery_after_vat');
            $table->decimal('delivery_after_decrease_annex', 10)->default(0)->after('delivery_decrease_annex');
        });

        Schema::table('firm_contract_tabs', function (Blueprint $table) {
            $table->unsignedBigInteger('root_firm_contract_id')->nullable()->after('firm_contract_id');
        });
        $tabs = FirmContractTab::all();
        foreach ($tabs as $tab) {
            if ($tab->parent->type === FirmContract::PL_BO_SUNG) {
                $tab->root_firm_contract_id = $tab->parent->parent_contract_id;
            } else {
                $tab->root_firm_contract_id = $tab->firm_contract_id;

            }
            $tab->save();
        }

        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->unsignedBigInteger('root_firm_contract_id')->nullable()->after('firm_contract_id');
        });
        $products = FirmContractTabProduct::all();
        foreach ($products as $product) {
            if ($product->firm_contract->type === FirmContract::PL_BO_SUNG) {
                $product->root_firm_contract_id = $product->firm_contract->parent_contract_id;
            } else {
                $product->root_firm_contract_id = $product->firm_contract_id;
            }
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
        Schema::table('firm_contract_costs', function (Blueprint $table) {
            $table->dropColumn('is_decrease');
            $table->dropColumn('root_firm_contract_id');
        });

        Schema::table('firm_contracts', function (Blueprint $table) {
            $table->dropColumn('delivery_decrease_annex');
            $table->dropColumn('delivery_after_decrease_annex');
        });

        Schema::table('firm_contract_tabs', function (Blueprint $table) {
            $table->dropColumn('root_firm_contract_id');
        });

        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->dropColumn('root_firm_contract_id');
        });
    }
}
