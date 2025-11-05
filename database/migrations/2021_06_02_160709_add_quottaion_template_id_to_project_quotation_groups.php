<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuottaionTemplateIdToProjectQuotationGroups extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotation_tabs', function (Blueprint $table) {
            $table->unsignedBigInteger('quotation_template_id')->nullable();
            $table->foreign('quotation_template_id')->references('id')->on('quotation_templates');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotation_tabs', function (Blueprint $table) {
            $table->dropForeign(['quotation_template_id']);
			$table->dropColumn('quotation_template_id');
        });
    }
}
