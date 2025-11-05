<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelfInventoryRequestAlls extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('self_inventory_request_alls', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->date('inventory_date_from');
            $table->date('inventory_date_to');
            $table->string('note')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by')->nullable();
            $table->text('attachments')->nullable();
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->timestamps();
        });

        Schema::create('self_inventory_request_all_has_warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_request_all_id');
            $table->bigInteger('warehouse_id');
            $table->timestamps();
        });

        Schema::create('self_inventory_request_all_company_rentals', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_request_all_id');
            $table->bigInteger('company_id');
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
        Schema::dropIfExists('self_inventory_request_alls');
        Schema::dropIfExists('self_inventory_request_all_has_warehouses');
        Schema::dropIfExists('self_inventory_request_all_company_rentals');
    }
}
