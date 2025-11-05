<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInProductAllocationDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_allocation_details', function (Blueprint $table) {
            $table->decimal('allocate_qty', 12, 2)->change();
            $table->decimal('prepick_qty', 12, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_allocation_details', function (Blueprint $table) {
            $table->integer('allocate_qty')->change();
            $table->integer('prepick_qty')->nullable()->change();
        });
    }
}
