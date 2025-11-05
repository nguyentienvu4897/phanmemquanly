<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCustomerDepts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_depts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('customer_id')->unique();
            $table->float('dept', 12, 2)->comment('nợ hiện tại');
            $table->float('due_dept', 12, 2)->comment('nợ đến hạn')->nullable();
            $table->float('overdue_dept', 12, 2)->comment('nợ quá hạn')->nullable();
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
        Schema::dropIfExists('customer_depts');
    }
}
