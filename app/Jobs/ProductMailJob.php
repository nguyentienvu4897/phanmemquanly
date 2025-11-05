<?php

namespace App\Jobs;

use App\ExcelExports\ProductReportExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Mail\ProductMail;
use App\Product;
use Mail;

class ProductMailJob implements ShouldQueue
{
    public $timeout = 60000;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $filter;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $filter)
    {
        $this->user = $user;
        $this->filter = (object) $filter->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
//        $file = Product::exportExcel(Product::searchByFilter($this->filter, $this->user->id));
//        unlink($file);
//        $data = Product::searchByFilter($this->filter, $this->user->id)->get();


        $result['CHI_TIET'] = Product::searchByFilter($this->filter, $this->user->id)->get();
        $file = (new ProductReportExport())
            ->forData($result)
            ->download('products.xlsx')->getFile();

        Mail::to($this->user->email)->send(new ProductMail($file));

//        Mail::to("thangnguyennvt1410@gmail.com")->send(new ProductMail($file));

    }
}
