<?php

use App\Model\Sale\ServiceAccounting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPayedCostToServiceAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_accounting', function (Blueprint $table) {
            $table->decimal('payed_cost', 16)->default(0);
        });

        $rows = ServiceAccounting::query()->with(['contractable', 'items', 'costs'])->get();
        foreach ($rows as $row) {
            $payed_cost = 0;
            foreach ($row->items as $item) {
                $payed_cost += ($item->price - $item->value_discount) * $item->qty;
            }

            foreach ($row->costs as $cost) {
                $payed_cost += $cost->total_price;
            }

            $row->payed_cost = round($payed_cost + $payed_cost * $row->contractable->vat_percent / 100);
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
        Schema::table('service_accounting', function (Blueprint $table) {
            $table->dropColumn('payed_cost');
        });
    }
}
