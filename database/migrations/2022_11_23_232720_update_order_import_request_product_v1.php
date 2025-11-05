<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateOrderImportRequestProductV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('alter table order_import_request_products modify exchanged_price DOUBLE(16,4) DEFAULT 0');
        DB::statement('alter table order_import_request_products modify cost_supplier DOUBLE(16,4) DEFAULT 0');
        DB::statement('alter table order_import_request_products modify cost_foreign DOUBLE(16,4) DEFAULT 0');
        DB::statement('alter table order_import_request_products modify amount_for_tax DOUBLE(16,4) DEFAULT 0');
        DB::statement('alter table order_import_request_products modify price DOUBLE(16,4) DEFAULT 0');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_request_products', function (Blueprint $table) {
            //
        });
    }
}
