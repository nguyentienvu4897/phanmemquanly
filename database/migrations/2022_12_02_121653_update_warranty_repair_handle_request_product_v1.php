<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWarrantyRepairHandleRequestProductV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_repair_handle_request_products', function (Blueprint $table) {
            $table->renameColumn('attachments', 'attachment');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_repair_handle_request_products', function (Blueprint $table) {
            $table->renameColumn('attachment', 'attachments');
        });
    }
}
