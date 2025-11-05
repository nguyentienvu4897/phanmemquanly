<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateOrderImportRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('warehouse_id')->nullable()->change();
            $table->tinyInteger('is_import_direct')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->dropColumn('is_import_direct');
        });
    }
}
