<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Common\Config;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use DB;
use \Carbon\Carbon;

class PrepickCancel extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prepick:cancel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Hủy hàng giữ';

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
        DB::beginTransaction();
        try {
            $config = Config::getConfig();

            $date = addDays(Carbon::now(), -1)->format('Y-m-d');

            $details = PrepickStockDetail::where('qty', '>', 0)->where('expire_date', $date)->get();

            foreach ($details as $d) {
                $stock = $d->stock;

                $prepick_log = new PrepickLog();
                $prepick_log->prepick_stock_detail_id = $d->id;
                $prepick_log->qty_before = $d->qty;
                $prepick_log->change = -$d->qty;
                $prepick_log->qty_after = 0;
                $prepick_log->save();

                $d->qty = 0;
                $d->save();

                $stock->prepick_qty -= $d->qty;
                $stock->save();
            }

            $employees = PrepickStockDetail::where('qty', '>', 0)->where('expire_date', $date)->pluck('employee_id')->toArray();

            foreach (array_unique($employees) as $e) {
                $notification = new Notification();
                $notification->url = route("warehouseInfo.expiringPrepick", false);
                $notification->content = 'Hàng giữ hết hạn đã tự động hủy';
                $notification->status = 0;
                $notification->receiver_id = $e;
                $notification->created_by = config('admin');

                $notification->save();

                Redis::publish("user_notification_".$e, messageFromNotification($notification));
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }
}
