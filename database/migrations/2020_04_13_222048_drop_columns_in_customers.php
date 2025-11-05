<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnsInCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            // $table->dropColumn('invoice_export_address');
            $table->dropColumn('deputy_name');
            $table->dropColumn('deputy_role');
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
            $table->string('deputy_name')->default('');
            $table->string('deputy_role')->default('');
            // $table->text('invoice_export_address')->default('');
        });
    }
}
