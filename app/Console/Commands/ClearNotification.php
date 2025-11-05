<?php

namespace App\Console\Commands;

use App\Model\Common\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ClearNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:clear';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Xóa thông báo';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $threeDaysAgo = Carbon::now()->subDays(3);

        // Xóa các bản ghi trừ 3 ngày gần nhất
        DB::table('notifications')->where('created_at', '<', $threeDaysAgo)
            ->delete();
    }
}
