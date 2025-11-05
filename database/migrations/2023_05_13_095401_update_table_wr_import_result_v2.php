<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrImportResultV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_import_results', function (Blueprint $table) {
            $table->text('approve_comment')->nullable();
            $table->text('bks_approve_comment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_import_results', function (Blueprint $table) {
            $table->dropColumn('approve_comment');
            $table->dropColumn('bks_approve_comment');
        });
    }
}
