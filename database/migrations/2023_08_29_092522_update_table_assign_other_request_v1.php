<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableAssignOtherRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_other_requests', function (Blueprint $table) {
            $table->string('customer_contact_name')->nullable()->change();
            $table->string('customer_contact_phones')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_other_requests', function (Blueprint $table) {
            //
        });
    }
}
