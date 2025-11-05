<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsShippingToOtherDeliveryTripsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->bigInteger('sender_id')->nullable(); // người gữi
            $table->boolean('is_sent')->default(false); // 0: không gửi, 1: gửi
            $table->text('sent_note')->nullable();
            $table->float('total_km_rated', 12, 2)->nullable(); // Km định mức
            $table->float('total_km_real', 12, 2)->nullable(); //km thực chạy
            $table->float('total_km_suggest', 12, 2)->nullable(); //km đề xuất duyệt
            $table->float('km_approved', 12, 2)->nullable(); //km duyệt
            $table->bigInteger('vehicle_category_id')->nullable()->change();
            $table->bigInteger('vehicle_payload_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->dropColumn('sender_id');
            $table->dropColumn('is_sent');
            $table->dropColumn('content');
        });
    }
}
