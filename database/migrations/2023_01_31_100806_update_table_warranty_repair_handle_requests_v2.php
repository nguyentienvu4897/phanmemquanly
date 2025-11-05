<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarrantyRepairHandleRequestsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_repair_handle_requests', function (Blueprint $table) {
            $table->string('customer_contact_phones')->nullable();
            $table->string('delivery_place')->nullable();
            $table->text('comment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_repair_handle_requests', function (Blueprint $table) {
            $table->dropColumn('customer_contact_phones');
            $table->dropColumn('delivery_place');
            $table->dropColumn('comment');
        });
    }
}
