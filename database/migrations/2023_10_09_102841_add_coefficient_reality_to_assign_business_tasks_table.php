<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCoefficientRealityToAssignBusinessTasksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_business_tasks', function (Blueprint $table) {
            $table->decimal('coefficient_reality')->after('word_stand')->nullable();
            $table->decimal('coefficient_satisfy')->after('coefficient_reality')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_business_tasks', function (Blueprint $table) {
            //
        });
    }
}
