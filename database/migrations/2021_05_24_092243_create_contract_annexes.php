<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractAnnexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_annexes', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->string('code')->unique();

			$table->unsignedBigInteger('contract_id');
            $table->foreign('contract_id')->references('id')->on('contracts');

			$table->integer('template_id');
			$table->longText('template');
			$table->decimal('total_decrease', 16, 2);
			$table->integer('status');

			$table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');
			$table->dateTime('approved_time')->nullable();
			$table->text('comment')->nullable();

			$table->unsignedBigInteger('approver_role_id');
            $table->foreign('approver_role_id')->references('id')->on('roles');
			$table->string('approver_role');

			$table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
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
        Schema::dropIfExists('contract_annexes');
    }
}
