<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldTotalExtraCostToServiceContractItemProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_item_products', function (Blueprint $table) {
            $table->decimal('total_extra', 16)->after('value_extra')->default(0);
            $table->decimal('total_discount', 16)->after('value_discount')->default(0);
        });

        $rows = \App\Model\Sale\ServiceContractItemProduct::query()
            ->where('value_extra', '>', 0)
            ->orWhere('value_discount', '>', 0)
            ->get();
        foreach ($rows as $row) {
            $row->total_extra =  $row->value_extra * $row->qty;
            $row->total_discount =  $row->value_discount * $row->qty;
            $row->save();
        }

        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->decimal('total_discount', 16)->after('value_discount')->default(0);
        });
        $rows = \App\Model\Sale\ServiceContractItem::query()->where('value_discount', '>', 0)->get();
        foreach ($rows as $row) {
            $row->total_discount =  $row->value_discount * $row->qty;
            $row->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contract_item_products', function (Blueprint $table) {
            $table->dropColumn('total_extra');
            $table->dropColumn('total_discount');
        });

        Schema::table('service_contract_items', function (Blueprint $table) {
            $table->dropColumn('total_extra');
        });
    }
}
