<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnWeightToProductImportExportArrangeDeliveries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Sử dụng DB::statement để thực thi câu lệnh SQL ALTER TABLE
        DB::statement("ALTER TABLE product_import_export_arrange_deliveries MODIFY COLUMN weight DOUBLE(16, 2) DEFAULT 0");
        DB::statement("ALTER TABLE warehouse_import_export_arrange_deliveries MODIFY COLUMN weight DOUBLE(16, 2) DEFAULT 0");
        DB::statement("ALTER TABLE arrange_goods MODIFY COLUMN weight DOUBLE(16, 2) DEFAULT 0");

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_export_arrange_deliveries', function (Blueprint $table) {
            //
        });
    }
}
