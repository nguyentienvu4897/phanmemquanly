<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyCustomerContacts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_contacts', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->string('identity_card_number')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_contacts', function (Blueprint $table) {
            $table->date('date_of_birth')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
            $table->string('identity_card_number')->nullable(false)->change();
        });
    }
}
