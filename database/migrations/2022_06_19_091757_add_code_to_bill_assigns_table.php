<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCodeToBillAssignsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_assigns', function (Blueprint $table) {
            $table->string('code')->after('id');
            $table->text('attachments')->nullable()->after('job');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_assigns', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->dropColumn('attachments');
        });
    }
}
