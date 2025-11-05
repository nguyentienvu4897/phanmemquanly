<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnDeliveryTripTableV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            if (! Schema::hasColumn('delivery_trips', 'sender_id')) {
                $table->bigInteger('sender_id')->nullable(); // người gữi
            }

            if (! Schema::hasColumn('delivery_trips', 'is_sent')) {
                $table->boolean('is_sent')->default(false); // 0: không gửi, 1: gửi
            }

            if (! Schema::hasColumn('delivery_trips', 'sent_note')) {
                $table->text('sent_note')->nullable();
            }

            if (! Schema::hasColumn('delivery_trips', 'total_km_rated')) {
                $table->float('total_km_rated', 12, 2)->nullable(); // Km định mức
            }

            if (! Schema::hasColumn('delivery_trips', 'total_km_real')) {
                $table->float('total_km_real', 12, 2)->nullable(); //km thực chạy
            }

            if (! Schema::hasColumn('delivery_trips', 'total_km_suggest')) {
                $table->float('total_km_suggest', 12, 2)->nullable(); //km đề xuất duyệt
            }

            if (! Schema::hasColumn('delivery_trips', 'km_approved')) {
                $table->float('km_approved', 12, 2)->nullable(); //km duyệt
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
