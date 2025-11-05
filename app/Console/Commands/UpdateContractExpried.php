<?php

namespace App\Console\Commands;

use App\Contract;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateContractExpried extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:contract-expried';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update contract expried date';

    protected $firmContractService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct( FirmContractService $firmContractService)
    {
        parent::__construct();
        $this->firmContractService = $firmContractService;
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
            // Get danh sách hết hạn
            $dataContracts = FirmContract::query()
                ->whereDate('until_date', '<', date('Y-m-d'))
                ->where('status', FirmContract::CO_HIEU_LUC)
                ->where('type', FirmContract::HOP_DONG_NGUYEN_TAC)
                ->orderByDesc('created_at')
                ->get();
            // Cập nhật trạng thái của từng hợp đồng
            foreach ($dataContracts as $c) {
                // Kiểm tra đơn hàng hiệu lực và có phiếu xuất hàng hàng là không
                $dataForms = FirmContract::query()
                    ->where('parent_contract_id', $c->id)
                    ->where('status', FirmContract::CO_HIEU_LUC)
                    ->where('type', FirmContract::DON_HANG_NGUYEN_TAC)
                    ->get();
                foreach ($dataForms as $f) {
                    // Kiểm tra xuất bán
                    $exports = ProductExportRequest::where('firm_contract_id', $f->id)
                        ->where('status', '!=', ProductExportRequest::DANG_TAO)
                        ->first();
                    $flag = false;
                    if ($exports) {
                        $flag = true;
                    }
                    // Kiểm tra xuất bán hàng mượn
                    $exportBuy = BorrowSellRequest::where('contractable_type', FirmContract::class)
                        ->where('contractable_id', $f->id)
                        ->where('status', '!=', 3)
                        ->first();
                    if ($exportBuy) {
                            $flag = true;
                    }
                    if ($flag === false) {
                        $f->status = FirmContract::HET_HIEU_LUC;
                        $f->save();
                    }
                }

                // Kiểm tra PLBS
                $dataAnnexes = FirmContract::query()
                    ->where('parent_contract_id', $c->id)
                    ->where('status', FirmContract::CO_HIEU_LUC)
                    ->where('type', FirmContract::HDNT_PLBS)
                    ->get();
                foreach ($dataAnnexes as $an) {
                    $an->status = FirmContract::HET_HIEU_LUC;
                    $an->save();
                }
                $c->status = FirmContract::HET_HIEU_LUC;
                $c->save();
            }
            DB::commit();
            $this->info('Expired contracts updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }
}
