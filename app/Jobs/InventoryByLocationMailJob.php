<?php

namespace App\Jobs;

use App\ExcelExports\InventoryByLocationReport;
use App\Mail\InventoryByLocationMail;
use App\Model\Warehouse\StockPosition;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class InventoryByLocationMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $data = StockPosition::inventoryByLocation($this->request, $this->request->filter['warehouses'], $this->user)->get();
        $file = (new InventoryByLocationReport())
            ->forData($data)
            ->download('bao_cao_hang_ton_theo_vi_tri.xlsx')->getFile();

        Mail::to($this->user->email)->send(new InventoryByLocationMail($file));
    }
}
