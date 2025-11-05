<?php

use App\Model\Common\Notification;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ClearNotification extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $last_week = Carbon::now()->subDays(7)->format('Y-m-d');
        Notification::query()->whereDate('created_at','<=', $last_week)->delete();
    }
}
