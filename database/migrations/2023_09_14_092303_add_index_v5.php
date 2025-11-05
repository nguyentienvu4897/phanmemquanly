<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->index(['contractable_type']);
            $table->index(['contractable_id', 'contractable_type'], 'idx_contractable');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrow_sells', function (Blueprint $table) {
            //
        });
    }
}
