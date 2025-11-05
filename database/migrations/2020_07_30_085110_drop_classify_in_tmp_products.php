<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropClassifyInTmpProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_products', function (Blueprint $table) {
            $table->dropForeign(['scope_id']);
            $table->dropColumn('scope_id');
            $table->dropForeign(['chapter_id']);
            $table->dropColumn('chapter_id');
            $table->dropForeign(['job_group_id']);
            $table->dropColumn('job_group_id');
            $table->dropForeign(['job_cluster_id']);
            $table->dropColumn('job_cluster_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tmp_products', function (Blueprint $table) {
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->foreign('scope_id')->references('id')->on('scopes');
            $table->unsignedBigInteger('chapter_id')->nullable();
            $table->foreign('chapter_id')->references('id')->on('chapters');
            $table->unsignedBigInteger('job_group_id')->nullable();
            $table->foreign('job_group_id')->references('id')->on('job_groups');
            $table->unsignedBigInteger('job_cluster_id')->nullable();
            $table->foreign('job_cluster_id')->references('id')->on('job_clusters');
        });
    }
}
