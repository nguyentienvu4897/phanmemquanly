<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateFieldStructureTableSupplierHistories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('supplier_histories', function (Blueprint $table) {
            $table->text('old_value')->change();
            $table->text('new_value')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('supplier_histories', function (Blueprint $table) {
            $table->string('old_value')->change();
            $table->string('new_value')->change();
        });
    }
}
