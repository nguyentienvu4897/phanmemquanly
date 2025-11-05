<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldIsTemplateToProjectQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->string('template_quotation_name')->nullable();
            $table->boolean('is_template')->default(false)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->dropColumn('template_quotation_name');
            $table->dropColumn('is_template');
        });
    }
}
