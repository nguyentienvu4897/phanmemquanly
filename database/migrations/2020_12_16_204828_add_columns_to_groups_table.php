<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->integer('barcode_template_type')->default(1);
            $table->string('warning')->nullable();
            $table->string('user_manual')->nullable();
            $table->string('ingredient')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('groups', function (Blueprint $table) {
            $table->dropColumn('barcode_template_type');
            $table->dropColumn('warning');
            $table->dropColumn('user_manual');
            $table->dropColumn('ingredient');
        });
    }
}
