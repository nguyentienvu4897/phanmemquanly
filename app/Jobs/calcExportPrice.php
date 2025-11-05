<?php

namespace App\Jobs;

use App\Model\Warehouse\ProductExportDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class calcExportPrice implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $timeout = 3000;
    protected $offset;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($offset = 0)
    {
        $this->offset = $offset;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $products = ProductExportDetail::query()->with(['parent.product_export_request', 'acc_warehouses'])->skip($this->offset)->take(1000)->get();

        foreach ($products as $p) {
             /** @var ProductExportDetail $p */
             $p->calculateExportPrice();
        }

        // Nếu vẫn còn dữ liệu, dispatch job tiếp theo
        if ($products->count() == 1000) {
            dispatch(new calcExportPrice($this->offset + 1000));
        }
    }
}
