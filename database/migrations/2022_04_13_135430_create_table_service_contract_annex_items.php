<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableServiceContractAnnexItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_contract_annex_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('service_contract_item_id');
            $table->bigInteger('service_id');
            $table->string('service_name')->nullable();
            $table->string('service_code')->nullable();
            $table->float('price', 16, 2)->default(0);
            $table->float('contract_qty', 12,2)->default(0);
            $table->float('qty', 12, 2)->default(0);
            $table->float('total_decrease', 16,2)->default(0);
            $table->text('note')->nullable();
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
        Schema::dropIfExists('service_contract_annex_items');
    }
}
