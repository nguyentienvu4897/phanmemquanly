<?php

namespace App\Jobs;

use App\ExcelExports\FirmContractExportExcel;
use App\Mail\FirmContractExportMail;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Pagination\LengthAwarePaginator;

class FirmContractExportMailJob implements ShouldQueue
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
        $result = (new FirmContractService())->getDataForExport($this->objects, $this->request, $this->user);
        $title = '';
        if($this->request->contract_type == FirmContract::HOP_DONG) {
            $title = 'danh_sach_hop_dong_ban_vat_tu_hang_hoa_thiet_bi.xlsx';
        } else if($this->request->contract_type == FirmContract::HOP_DONG_DU_AN) {
            $title = 'danh_sach_hop_dong_du_an.xlsx';
        } else if($this->request->contract_type == FirmContract::HOP_DONG_NGUYEN_TAC) {
            $title = 'danh_sach_hop_dong_nguyen_tac.xlsx';
        } else if($this->request->contract_type == FirmContract::DON_HANG_NGUYEN_TAC) {
            $title = 'danh_sach_don_hang_nguyen_tac.xlsx';
        } else if($this->request->contract_type == FirmContract::PL_BO_SUNG) {
            $title = 'danh_sach_phu_luc_bo_sung_hop_dong_ban_vat_tu_hang_hoa_thiet_bi.xlsx';
        } else if($this->request->contract_type == FirmContract::HDDA_PLBS) {
            $title = 'danh_sach_phu_luc_bo_sung_hop_dong_du_an.xlsx';
        } else if($this->request->contract_type == FirmContract::HDNT_PLBS) {
            $title = 'danh_sach_phu_luc_bo_sung_hop_dong_nguyen_tac.xlsx';
        } else if($this->request->contract_type == FirmContract::PL_GIAM) {
            $title = 'danh_sach_phu_luc_giam_hop_dong_ban_vat_tu_hang_hoa_thiet_bi.xlsx';
        } else if($this->request->contract_type == FirmContract::HDDA_PLG) {
            $title = 'danh_sach_phu_luc_giam_hop_dong_du_an.xlsx';
        } else if($this->request->contract_type == FirmContract::DHNT_PLG) {
            $title = 'danh_sach_phu_luc_giam_don_hang_nguyen_tac.xlsx';
        }
        $file = (new FirmContractExportExcel())
            ->forData($result)
            ->download($title)->getFile();
        Mail::to($this->user->email)->send(new FirmContractExportMail($file));
    }
}
