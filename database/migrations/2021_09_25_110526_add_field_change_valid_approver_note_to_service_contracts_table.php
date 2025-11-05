<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldChangeValidApproverNoteToServiceContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contracts', function (Blueprint $table) {
            $table->text('change_approver_note')->nullable()->comment('Ghi chú khi chuyển duyệt');
            $table->text('change_valid_approver_note')->nullable()->comment('Ghi chú khi chuyển duyệt hiệu lực');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contracts', function (Blueprint $table) {
            $table->dropColumn('change_approver_note');
            $table->dropColumn('change_valid_approver_note');
        });
    }
}
