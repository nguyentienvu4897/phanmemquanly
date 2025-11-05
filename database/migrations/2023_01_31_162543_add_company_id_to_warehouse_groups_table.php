<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyIdToWarehouseGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_groups', function (Blueprint $table) {
            $table->integer('company_id')->default(null)->after('name');
            $table->tinyInteger('is_default')->nullable()->after('company_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_groups', function (Blueprint $table) {
            $table->dropColumn('company_id');
            $table->dropColumn('is_default');
        });
    }
}
