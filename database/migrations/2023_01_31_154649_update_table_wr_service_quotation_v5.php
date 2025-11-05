<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceQuotationV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_quotations', function (Blueprint $table) {
            $table->string('customer_contact_phones')->nullable();
            $table->string('delivery_place')->nullable();
            $table->string('requester')->nullable();
            $table->string('department_requester')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_quotations', function (Blueprint $table) {
            $table->dropColumn('customer_contact_phones');
            $table->dropColumn('delivery_place');
            $table->dropColumn('requester');
            $table->dropColumn('department_requester');
        });
    }
}
