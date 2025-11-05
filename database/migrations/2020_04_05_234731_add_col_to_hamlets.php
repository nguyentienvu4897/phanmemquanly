<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColToHamlets extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('hamlets', function (Blueprint $table) {
            $table->boolean('status')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('employees');
            $table->dropColumn('typee');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('hamlets', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropForeign('created_by');
            $table->dropColumn('created_by');
            $table->dropForeign('updated_by');
            $table->dropColumn('updated_by');
            $table->varchar('typee');
        });
    }
}
