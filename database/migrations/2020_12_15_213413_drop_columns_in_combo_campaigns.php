<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnsInComboCampaigns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('combo_campaigns', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->dropColumn('note');
            $table->dropColumn('from_date');
            $table->dropColumn('to_date');

            $table->dropColumn('scope');
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');

            $table->dropColumn('sellers');
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');

            $table->dropColumn('customers');
            $table->dropForeign(['customer_group_id']);
            $table->dropColumn('customer_group_id');

            $table->dropColumn('status');

            $table->dropColumn('approved');
            $table->dropColumn('attachments');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('combo_campaigns', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->text('note')->nullable();
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();

            $table->integer('scope')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');

            $table->integer('sellers')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')->references('id')->on('departments');

            $table->integer('customers')->nullable();
            $table->unsignedBigInteger('customer_group_id')->nullable();
            $table->foreign('customer_group_id')->references('id')->on('customer_groups');

            $table->integer('status')->default(1);

            $table->boolean('approved')->default(0);
            $table->text('attachments')->nullable();
        });
    }
}
