<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInSummaryAnnexProductCustomerDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('summary_annex_product_customer_details', function (Blueprint $table) {
            $table->decimal('qty', 12, 2)->change();
            $table->decimal('reduction', 12, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('summary_annex_product_customer_details', function (Blueprint $table) {
            $table->integer('qty')->change();
            $table->integer('reduction')->change();
        });
    }
}
