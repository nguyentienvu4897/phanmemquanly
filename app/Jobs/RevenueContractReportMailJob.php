<?php

namespace App\Jobs;

use App\ExcelExports\RevenueContractExcel;
use App\Mail\RevenueContractMail;
use App\Services\PrintTemplate\RevenueContractPrint;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class RevenueContractReportMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $filter;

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
        list($result, $count) = (new RevenueContractPrint())->getTable4Excel($this->request, $this->user);
        $data['CHI_TIET'] = $result;

        $file =  (new RevenueContractExcel())
            ->forData($data, $this->request, $count)
            ->download('bao_cao_theo_doi_chi_tieu_KD.xlsx')->getFile();;

        Mail::to($this->user->email)->send(new RevenueContractMail($file));
//        Mail::to("thangnguyennvt1410@gmail.com")->send(new RevenueContractMail($file));
    }
}
