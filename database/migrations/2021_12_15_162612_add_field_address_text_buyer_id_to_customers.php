<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldAddressTextBuyerIdToCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('address_text')->nullable();
            $table->unsignedBigInteger('buyer_id')->nullable();

            $table->unsignedBigInteger('province_id')->nullable()->change();
            $table->unsignedBigInteger('district_id')->nullable()->change();
            $table->unsignedBigInteger('ward_id')->nullable()->change();
            $table->unsignedBigInteger('nation_id')->nullable()->change();

            $table->string('tax_code')->nullable()->change();
            $table->text('invoice_export_address')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('address_text');
            $table->dropColumn('buyer_id');
        });
    }
}
