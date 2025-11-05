<?php

namespace App\Jobs;

use App\ExcelExports\FirmContractExportExcel;
use App\Mail\WarrantyRepairContractExportMail;
use App\Model\Customers\WrServiceContract;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;

class WarrantyRepairContractExportMailJob implements ShouldQueue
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
        $result = (new WrServiceContract())->getDataForExport($this->objects, $this->request, $this->user);
        $title = 'danh_sach_hop_dong_sua_chua_bao_duong.xlsx';
        $file = (new FirmContractExportExcel())
            ->forData($result)
            ->download($title)->getFile();
        Mail::to($this->user->email)->send(new WarrantyRepairContractExportMail($file));
    }
}
