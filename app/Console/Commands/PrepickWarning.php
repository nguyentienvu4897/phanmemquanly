<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\Warehouse;
use App\Model\Common\Config;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Employee;
use DB;
use \Carbon\Carbon;

class PrepickWarning extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'prepick:warn';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cảnh báo hàng giữ';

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

            $date = addDays(Carbon::now(), $config->warning_day)->format('Y-m-d');

            $employees = PrepickStockDetail::where('qty', '>', 0)->where('expire_date', $date)->pluck('employee_id')->toArray();

            foreach (array_unique($employees) as $e) {
                $notification = new Notification();
                $notification->url = route("warehouseInfo.expiringPrepick", false);
                $notification->content = 'Bạn có hàng sắp hết hạn giữ';
                $notification->status = 0;
                $notification->receiver_id = $e;
                $notification->created_by = config('admin');

                $notification->save();

                Redis::publish("user_notification_".$e, messageFromNotification($notification));
            }

            $warehouses = PrepickStockDetail::from('prepick_stock_details as psd')
                ->join('stocks as s', 'psd.stock_id', '=', 's.id')
                ->where('psd.qty', '>', 0)
                ->where('psd.expire_date', $date)
                ->pluck('s.warehouse_id')->toArray();

            $admin = Employee::find(config('admin'));
            foreach (array_unique($warehouses) as $w) {
                $warehouse = Warehouse::find($w);
                $notifications = [];
                foreach(Warehouse::getAccountantIds($w) as $user) {
                    $notification = [
                        'url' => route("warehouseInfo.accountingExpiringPrepick", false),
                        'content' => "Kho <b>".$warehouse->code.' - '.$warehouse->name."</b> có hàng sắp hết hạn giữ",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => config('admin'),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("warehouseInfo.accountingExpiringPrepick", false),
                    'content' => "Kho <b>".$warehouse->code.' - '.$warehouse->name."</b> có hàng sắp hết hạn giữ",
                    'sender_name' => $admin->fullname,
                    'sender_avatar' => $admin->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("ke_toan_kho".$w, json_encode($message));
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }
}
