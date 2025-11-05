<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use \Carbon\Carbon;

class ModifyTableCustomers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('contact_name');
            $table->dropColumn('contact_mobile');
            $table->dropColumn('contact_address');
            $table->integer('customer_type');
            $table->string('gara_name')->default('');
            $table->unsignedBigInteger('nation_id');
            $table->foreign('nation_id')->references('id')->on('nations');
            $table->string('tax_code')->default('');
            $table->string('deputy_name')->default('');
            $table->string('deputy_role')->default('');
            $table->text('invoice_export_address')->default('');
            $table->string('mobile')->default('')->change();
            $table->date('date_of_birth')->default(Carbon::now())->change();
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
            $table->string('contact_name')->nullable();
            $table->string('contact_mobile')->nullable();
            $table->string('contact_address')->nullable();
            $table->dropColumn('customer_type');
            $table->dropColumn('gara_name');
            $table->dropForeign(['nation_id']);
            $table->dropColumn('nation_id');
            $table->dropColumn('tax_code');
            $table->dropColumn('deputy_name');
            $table->dropColumn('deputy_role');
            $table->dropColumn('invoice_export_address');
            $table->string('mobile')->default(NULL)->change();
            $table->date('date_of_birth')->default(NULL)->change();
        });
    }
}
