<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderNotificationNews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_notification_news', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->date('expired_date');
            $table->string('details')->nullable();
            $table->bigInteger('brand_id');
            $table->tinyInteger('status');
            $table->tinyInteger('need_notification')->default(1);
            $table->tinyInteger('type')->default(1);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->bigInteger('manufacture_id')->nullable();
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
        Schema::dropIfExists('inland_order_notification_news');
    }
}
