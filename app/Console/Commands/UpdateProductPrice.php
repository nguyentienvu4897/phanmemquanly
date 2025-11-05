<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Product;
use App\Model\Product\ProductExpectedPrice;
use App\Model\Product\ProductHistory;
use App\Model\Product\ProductVersion;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\PriceLog;
use DB;
use \Carbon\Carbon;

class UpdateProductPrice extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product:update_price';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cập nhật giá hiệu lực';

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
        $this->info("<html><head>
            <meta charset='utf-8'>
        </head><body>");
        DB::beginTransaction();
        try {
            $prices = ProductExpectedPrice::where('effect_date', date('Y-m-d'))->where('status', 2)->get();
            foreach($prices as $index => $p) {
                $product_id = $p->unit_price->product_unit->product_id;
                $product = Product::find($product_id);
                $version_data = Product::getDataForVersion($product_id);
                $version = ProductVersion::create([
                    'time' => Carbon::now(),
                    'product_id' => $product->id,
                    'product_data'=> json_encode($version_data),
                    'created_by' => $p->created_by
                ]);
                $unit_old = $product->units_for_history;

                $price = ProductUnitPrice::find($p->unit_price_id);
                $price->coefficient = $p->coefficient;
                $price->price = $p->price;
                $price->sale_max_percent = $p->sale_max_percent;
                $price->save();

                $message = ($index + 1).". Chỉnh sửa giá ".$price->price_type->name." hàng '$product->name' ($product->code), đơn vị ".$p->unit_price->product_unit->unit->name.": Hệ số ".$p->unit_price->coefficient." -> $p->coefficient, Giá ".formatCurrency($p->unit_price->price)." -> ".formatCurrency($p->price).", Định mức ".$p->unit_price->sale_max_percent." -> $p->sale_max_percent.<br>";
                $this->info($message);
                $unit_new = $product->units_for_history;

                if (json_encode($unit_old) != json_encode($unit_new)){
                    $product->createHistoryRecord($version->id, 'units', json_encode($unit_old), json_encode($unit_new));
                }

                $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
                if (count($saveHistory) == 0) {
                    $version->delete();
                }

                $p->status = 1;
                $p->save();
            }
            if (count($prices) > 0) {
                $log = new PriceLog();
                $log->date = date('Y-m-d');
                $log->file = date('d-m-Y').'-log.html';
                $log->save();
            } else {
                $this->info("Đã chạy cron và không có thay đổi giá!");
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }

        $this->info("</body></html>");
    }
}
