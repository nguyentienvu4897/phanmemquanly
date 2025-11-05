<?php

namespace App\Jobs;

use App\ExcelExports\ChangeImportPriceServiceExcel;
use App\Mail\ChangeImportPriceServiceMail;
use App\Mail\OrderProductSaleServiceMail;
use App\Model\Sale\Supplier;
use App\Services\OrderReports\ChangeImportPriceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class ChangeImportPriceServiceMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $result;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $result)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->result = $result;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $request = $this->request;
        $result = $this->result;
        $results['CHI_TIET'] = (new ChangeImportPriceService())->getTablePrint($result);
        $results['HEADER'] = $this->user->info->company->header;
        $results['NHA_CUNG_CAP'] = Supplier::findOrFail($request->supplier_id)->fullname;
        $results['TU_NGAY'] = $request->date_from;
        $results['DEN_NGAY'] = $request->date_to;
        $results['COLSPAN'] = 5;
        $results['WIDTH'] = 920;

        $file = (new ChangeImportPriceServiceExcel())
            ->forData($results)
            ->download('bao_cao_bien_dong_gia_nhap_mua.xlsx')->getFile();

        Mail::to($this->user->email)->send(new ChangeImportPriceServiceMail($file));
    }
}
