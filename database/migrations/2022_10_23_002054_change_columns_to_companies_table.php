<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnsToCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('tax_code')->nullable()->change();
            $table->string('deputy_name')->nullable()->change();
            $table->unsignedBigInteger('deputy_role')->nullable()->change();
            $table->text('job_descriptions')->nullable()->change();
            $table->string('logo')->nullable()->change();
            $table->string('header')->nullable()->change();
            $table->decimal('department_main_commissions_percent', 5)->nullable()->change();
            $table->decimal('departments_support_commissions_percent', 5)->nullable()->change();
            $table->text('promo_warehouse_ids')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('tax_code')->change();
            $table->string('deputy_name')->change();
            $table->unsignedBigInteger('deputy_role')->change();
            $table->text('job_descriptions')->change();
            $table->string('logo')->change();
            $table->string('header')->change();
            $table->decimal('department_main_commissions_percent', 5)->change();
            $table->decimal('departments_support_commissions_percent', 5)->change();
            $table->text('promo_warehouse_ids')->change();
        });
    }
}
