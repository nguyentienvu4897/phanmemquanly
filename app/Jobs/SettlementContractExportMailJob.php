<?php

namespace App\Jobs;

use App\ExcelExports\FirmContractExportExcel;
use App\Mail\FirmContractExportMail;
use App\Mail\SettlementContractExportMail;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\SettlementContract;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;

class SettlementContractExportMailJob implements ShouldQueue
{
    public $timeout = 60000;
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $objects;
    protected $request;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $objects, $request)
    {
        $this->user = $user;
        $this->objects = $objects;
        $this->request = (object)$request->all();
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $result = (new SettlementContract())->getDataForExport($this->objects, $this->request, $this->user);
        $title = 'danh_sach_quyet_toan_hop_dong.xlsx';
        $file = (new FirmContractExportExcel())
            ->forData($result)
            ->download($title)->getFile();
        Mail::to($this->user->email)->send(new SettlementContractExportMail($file));
    }
}
