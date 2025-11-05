<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeclarationToOrderImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->string('declaration_number')->nullable();
            $table->date('declaration_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->dropColumn('declaration_number');
            $table->dropColumn('declaration_date');
        });
    }
}
