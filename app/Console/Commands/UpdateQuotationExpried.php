<?php

namespace App\Console\Commands;

use App\Contract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateQuotationExpried extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:quotations-expried';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update quotations expried date';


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
        DB::beginTransaction();
        try {
            $currentDate = Carbon::now()->toDateString();
            // Get danh sách hết hạn báo giá dịch vụ
            WrServiceQuotation::query()
                ->where('type', WrServiceQuotation::QUOTATION)
                ->where('status', WrServiceQuotation::STATUS_QUOTATION_APPROVED)
                ->whereRaw('DATE(DATE_ADD(created_at, INTERVAL date_of_entering DAY)) < ?', [$currentDate])
                ->update(['status' => WrServiceQuotation::STATUS_QUOTATION_INVALID]);

            FirmQuotation::query()
                ->where('status', FirmQuotation::DA_DUYET)
                ->whereRaw('DATE(DATE_ADD(created_at, INTERVAL date_of_entering DAY)) < ?', [$currentDate])
                ->update(['status' => FirmQuotation::KHONG_HIEU_LUC]);

            DB::commit();
            $this->info('Expired quotations updated successfully.');
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }
    }
}
