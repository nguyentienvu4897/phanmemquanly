<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_record_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->decimal('value',16,2);
            $table->string('attachment')->nullable();
            $table->integer('import_record_id');
            $table->integer('cost_id');
            $table->decimal('allocated_value',16,2);
            $table->decimal('discount_value',16,2);
            $table->decimal('value_after_discount',16,2);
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
        Schema::dropIfExists('import_record_costs');
    }
}
