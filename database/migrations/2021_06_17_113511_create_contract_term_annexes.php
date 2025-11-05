<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractTermAnnexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_term_annexes', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->string('code')->unique();
			$table->unsignedBigInteger('contract_id');
			$table->foreign('contract_id')->references('id')->on('contracts');

			$table->unsignedBigInteger('approver_id')->nullable();
			$table->foreign('approver_id')->references('id')->on('employees');
			$table->dateTime('approved_time')->nullable();

			$table->unsignedBigInteger('approver_role_id')->nullable();
			$table->foreign('approver_role_id')->references('id')->on('roles');
			$table->string('approver_role')->nullable();

			$table->longText('template')->nullable();
			$table->integer('status');
			$table->text('comment')->nullable();

			$table->unsignedBigInteger('created_by');
			$table->foreign('created_by')->references('id')->on('employees');
			$table->unsignedBigInteger('updated_by')->nullable();
			$table->foreign('updated_by')->references('id')->on('employees');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contract_term_annexes');
    }
}
