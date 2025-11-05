<?php

namespace App\Jobs;

use App\Contract;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RunExportProduct implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $employees;
    protected $logData;
    protected $user;
    protected $contract_code;
    protected $product_export_code;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $employees, $contract_code = null, $product_export_code = null)
    {
        $this->employees = $employees;
        $this->user = $user;
        $this->logData = 'Chạy lại xuất hàng ' . Carbon::now()->format('Y-m-d H:i:s') . "\n";
        $this->contract_code = $contract_code;
        $this->product_export_code = $product_export_code;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->writelog($this->logData);
        $employee_ids = array_column($this->employees ?? [], "id");

        // chạy lại theo hợp đồng hàng
        $query = ProductExport::query()
            ->where('status', '<>', 3);

        if (count($employee_ids) > 0) {
            $query->whereHas('wr_service_contract', function ($sql) use ($employee_ids) {
                $sql->whereIn('created_by', $employee_ids);
            });
        }

        if ($this->contract_code) {
            $query->whereHas('wr_service_contract', function ($sql) {
                $sql->where('code', $this->contract_code);
            });
        }

        if ($this->product_export_code) {
            $query->where('code', $this->product_export_code);
        }

        $contract_ids = $query->groupBy('wr_service_contract_id')->pluck('wr_service_contract_id')->toArray();
        $this->runExportProduct($contract_ids);


        // chạy lại theo phiếu xuất bán hàng mượn
        $query = BorrowSell::query()
            ->select(['contractable_id', 'contractable_type'])
            ->where('status',  1);

        if (count($employee_ids) > 0) {
            $query->whereHasMorph('contractable', [WrServiceContract::class], function ($sql) use ($employee_ids) {
                $sql->whereIn('created_by', $employee_ids);
            });
        }

        if ($this->contract_code) {
            $query->whereHasMorph('contractable', [WrServiceContract::class], function ($sql) {
                $sql->where('code', $this->contract_code);
            });
        }

        if ($this->product_export_code) {
            $query->where('code', $this->product_export_code);
        }

        $contracts = $query->groupBy('contractable_id', 'contractable_type')->get();
        $this->runBorrowSell($contracts);

        Auth::login($this->user);
        NotificationHelper::sendNotify($this->user, "", "Đã chạy lại dữ liệu xuất hàng thành công.");

    }

    /**
     * @param $contract_ids
     * @param $contract_type
     * @return void
     */
    public function runExportProduct($contract_ids)
    {
        foreach ($contract_ids as $contract_id) {
            $contract = WrServiceContract::query()->where('id', $contract_id)->firstOrFail();

            $this->logData = ' Hợp đồng ' . $contract->code . ' - ' . get_class($contract) . "\n";
            $this->writelog($this->logData);

            $product_exports = ProductExport::query()->where('wr_service_contract_id', $contract_id);

            if ($this->product_export_code) {
                $product_exports = $product_exports->where('code', $this->product_export_code);
            }
            $product_exports = $product_exports->get();
            foreach ($product_exports as $product_export) {
                $this->logData = 'Phiếu xuất hàng Mã ' . $product_export->code . ' loại ' . $product_export->type;
                $this->writelog("Cập nhật lại các thông tin trên PYCXH và PXH.");
                $this->updateProductExport($contract, $product_export);
                $this->saveAccountingDetailExportProduct($product_export, $contract);
                $this->writelog($this->logData);
                Log::channel('runExportProduct')->info($this->logData);
            }

        }

    }

    public function runBorrowSell($contractables)
    {
        foreach ($contractables as $contractable) {
            $contract = WrServiceContract::query()->where('id', $contractable->contractable_id)->firstOrFail();

            $this->logData = ' Hợp đồng ' . $contract->code . ' - ' . get_class($contract) . "\n";
            $this->writelog($this->logData);

            $borrow_sells = BorrowSell::query()->where('status', 1);

            if ($this->product_export_code) {
                $borrow_sells = $borrow_sells->where('code', $this->product_export_code);
            }
            $borrow_sells = $borrow_sells->get();
            foreach ($borrow_sells as $borrow_sell) {
                $this->logData = 'Xuất bán hàng mượn Mã ' . $borrow_sell->code;
                $this->writelog("Cập nhật lại các thông tin trên PYCXH và PXH.");
                $this->updateBorrowSell($contract, $borrow_sell);
                $this->saveAccountingDetailExportProduct($borrow_sell, $contract);
                $this->writelog($this->logData);
                Log::channel('runExportProduct')->info($this->logData);
            }
        }
    }


    /**
     * @param $exportable
     * @param $contract
     */
    public function saveAccountingDetailExportProduct($exportable, $contract)
    {
        list($status, $data) = $exportable->getDataCreateDept();
        if ($status) {
            $this->deleteAccountDetailOld($exportable);
            // lưu chi tiết tài khoản
            AccountDetail::saveAccountDetail($data, $exportable->id, get_class($exportable),
                $contract->id, get_class($contract), null, null, $exportable->created_at);
            $this->logData .= ' Chạy thành công ' . "\n";
        } else {
            $this->logData .= ' Chạy thất bại: ' . $data . "\n";
        }

    }

    /**
     * @param $exportable
     * @return void
     */
    public function deleteAccountDetailOld($exportable)
    {
        // delete bản ghi account_detail cũ
        $account_detail_olds = AccountDetail::query()->where('invoiceable_id', $exportable->id)
            ->where('invoiceable_type', get_class($exportable))->pluck('id')->toArray();

        AccountDetailRef::query()->whereIn('account_detail_id', $account_detail_olds)->delete();

        AccountDetail::query()->where('invoiceable_id', $exportable->id)
            ->where('invoiceable_type', get_class($exportable))->delete();
    }

    /**
     * @param $log_msg
     * @return void
     */
    public function writelog($log_msg)
    {
        $log_filename = public_path('run_support_accounting');
        if (!file_exists($log_filename)) {
            // create directory/folder uploads.
            mkdir($log_filename, 0777, true);
        }
        $log_file_data = $log_filename . '/log_' . Carbon::now()->format('Y-m-d') . '.log';
        // if you don't add `FILE_APPEND`, the file will be erased each time you add a log
        file_put_contents($log_file_data, $log_msg . "\n", FILE_APPEND);
    }

    public function updateProductExport($contract, $product_export)
    {
        $product_export_request = $product_export->product_export_request;
        $product_extra_price = [];
        $product_allocated_price = [];
        $product_rebate = [];
        $vat_percent = $contract->vat_percent;
        foreach ($contract->items as $product) {
            $product_extra_price[$product->product_id] = $product->price_extra / $product->root_qty;
            $product_allocated_price[$product->product_id] = $product->allocated_price;
            $product_rebate[$product->product_id] = $product->price_after_extra * $product->sale_percent / 100;
        }

        /**
         * Cập nhật lại các thông tin ở PYCXH
         */
        $sum_amount_allocated = 0;
        $sum_amount_after_extra = 0;
        $sum_amount = 0;
        foreach ($product_export_request->products as $detail) {
            if ($detail->need_export) {
                $detail->extra_price = $product_extra_price[$detail->product_id] ?? 0;
                $detail->allocated_price = $product_allocated_price[$detail->product_id] ?? 0;
                $detail->rebate_price = $product_rebate[$detail->product_id] ?? 0;
                $detail->save();
                $sum_amount_allocated += $detail->allocated_price;
                $sum_amount_after_extra += $detail->qty * ($detail->price + $detail->extra_price);
                $sum_amount += $detail->qty * $detail->price;
            }
        }
        $vat_cost_allocated = $sum_amount_allocated * $vat_percent / 100;
        $sum_amount_allocated_after_vat = $sum_amount_allocated + $vat_cost_allocated;
        $sum_amount_after_extra_vat = $sum_amount_after_extra * $vat_percent / 100;
        $sum_amount_after_extra_after_vat = $sum_amount_after_extra_vat + $sum_amount_after_extra;

        $product_export_request->vat_percent = $vat_percent;
        $product_export_request->vat_cost_allocated = $vat_cost_allocated;
        $product_export_request->sum_amount_allocated = $sum_amount_allocated;
        $product_export_request->sum_amount_allocated_after_vat = $sum_amount_allocated_after_vat;
        $product_export_request->sum_amount_after_extra = $sum_amount_after_extra;
        $product_export_request->sum_amount_after_extra_vat = $sum_amount_after_extra_vat;
        $product_export_request->sum_amount_after_extra_after_vat = $sum_amount_after_extra_after_vat;
        $product_export_request->sum_amount = $sum_amount;
        $product_export_request->save();

        /**
         * Cập nhật lại các thông tin ở PXH
         */
        $sum_amount_allocated = 0;
        $sum_amount_after_extra = 0;
        $sum_amount = 0;
        foreach ($product_export->products as $detail) {
            $detail->extra_price = $product_extra_price[$detail->product_id] ?? 0;
            $detail->allocated_price = $product_allocated_price[$detail->product_id] ?? 0;
            $detail->rebate_price = $product_rebate[$detail->product_id] ?? 0;
            $detail->save();
            $sum_amount_allocated += $detail->allocated_price;
            $qty = $detail->qty;

            $sum_amount_after_extra += $qty * ($detail->price + $detail->extra_price);
            $sum_amount += $qty * $detail->price;
        }
        $vat_cost_allocated = $sum_amount_allocated * $vat_percent / 100;
        $sum_amount_allocated_after_vat = $sum_amount_allocated + $vat_cost_allocated;
        $sum_amount_after_extra_vat = $sum_amount_after_extra * $vat_percent / 100;
        $sum_amount_after_extra_after_vat = $sum_amount_after_extra_vat + $sum_amount_after_extra;

        $product_export->vat_percent = $vat_percent;
        $product_export->vat_cost_allocated = $vat_cost_allocated;
        $product_export->sum_amount_allocated = $sum_amount_allocated;
        $product_export->sum_amount_allocated_after_vat = $sum_amount_allocated_after_vat;
        $product_export->sum_amount_after_extra = $sum_amount_after_extra;
        $product_export->sum_amount_after_extra_vat = $sum_amount_after_extra_vat;
        $product_export->sum_amount_after_extra_after_vat = $sum_amount_after_extra_after_vat;
        $product_export->sum_amount = $sum_amount;
        $product_export->save();
    }

    public function updateBorrowSell($contract, $borrow_sell)
    {
        $borrow_sell_request = $borrow_sell->parent;
        $product_extra_price = [];
        $product_allocated_price = [];
        $product_rebate = [];
        $vat_percent = $contract->vat_percent;
        foreach ($contract->items as $product) {
            $product_extra_price[$product->product_id] = $product->price_extra / $product->root_qty;
            $product_allocated_price[$product->product_id] = $product->allocated_price;
            $product_rebate[$product->product_id] = $product->price_after_extra * $product->sale_percent / 100;
        }

        /**
         * Cập nhật lại các thông tin ở PYCXH
         */
        $sum_amount_allocated = 0;
        $sum_amount_after_extra = 0;
        foreach ($borrow_sell_request->products as $detail) {
            $detail->extra_price = $product_extra_price[$detail->product_id] ?? 0;
            $detail->allocated_price = $product_allocated_price[$detail->product_id] ?? 0;
            $detail->rebate_price = $product_rebate[$detail->product_id] ?? 0;
            $detail->save();
            $sum_amount_allocated += $detail->allocated_price;
            $sum_amount_after_extra += $detail->qty * ($detail->price + $detail->extra_price);

        }
        $vat_cost_allocated = $sum_amount_allocated * $vat_percent / 100;
        $sum_amount_allocated_after_vat = $sum_amount_allocated + $vat_cost_allocated;
        $sum_amount_after_extra_vat = $sum_amount_after_extra * $vat_percent / 100;
        $sum_amount_after_extra_after_vat = $sum_amount_after_extra_vat + $sum_amount_after_extra;

        $borrow_sell_request->vat_percent = $vat_percent;
        $borrow_sell_request->vat_cost_allocated = $vat_cost_allocated;
        $borrow_sell_request->sum_amount_allocated = $sum_amount_allocated;
        $borrow_sell_request->sum_amount_allocated_after_vat = $sum_amount_allocated_after_vat;
        $borrow_sell_request->sum_amount_after_extra = $sum_amount_after_extra;
        $borrow_sell_request->sum_amount_after_extra_vat = $sum_amount_after_extra_vat;
        $borrow_sell_request->sum_amount_after_extra_after_vat = $sum_amount_after_extra_after_vat;
        $borrow_sell_request->save();

        /**
         * Cập nhật lại các thông tin ở PXH
         */
        $sum_amount_allocated = 0;
        $sum_amount_after_extra = 0;
        foreach ($borrow_sell->products as $detail) {
            $detail->extra_price = $product_extra_price[$detail->product_id] ?? 0;
            $detail->allocated_price = $product_allocated_price[$detail->product_id] ?? 0;
            $detail->rebate_price = $product_rebate[$detail->product_id] ?? 0;
            $detail->save();
            $sum_amount_allocated += $detail->allocated_price;
            $qty = $detail->qty;
            $sum_amount_after_extra += $qty * ($detail->price + $detail->extra_price);
        }
        $vat_cost_allocated = $sum_amount_allocated * $vat_percent / 100;
        $sum_amount_allocated_after_vat = $sum_amount_allocated + $vat_cost_allocated;
        $sum_amount_after_extra_vat = $sum_amount_after_extra * $vat_percent / 100;
        $sum_amount_after_extra_after_vat = $sum_amount_after_extra_vat + $sum_amount_after_extra;

        $borrow_sell->vat_percent = $vat_percent;
        $borrow_sell->vat_cost_allocated = $vat_cost_allocated;
        $borrow_sell->sum_amount_allocated = $sum_amount_allocated;
        $borrow_sell->sum_amount_allocated_after_vat = $sum_amount_allocated_after_vat;
        $borrow_sell->sum_amount_after_extra = $sum_amount_after_extra;
        $borrow_sell->sum_amount_after_extra_vat = $sum_amount_after_extra_vat;
        $borrow_sell->sum_amount_after_extra_after_vat = $sum_amount_after_extra_after_vat;
        $borrow_sell->save();
    }
}
