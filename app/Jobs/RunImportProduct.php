<?php

namespace App\Jobs;

use App\Contract;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ImportModel;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RunImportProduct implements ShouldQueue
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
        $this->logData = 'Chạy lại nhập hàng ' . Carbon::now()->format('Y-m-d H:i:s') . "\n";
        $this->user = $user;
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

        // $this->runImportProduct($contract_ids, Contract::class);


        Auth::login($this->user);
        NotificationHelper::sendNotify($this->user, "", "Đã chạy lại dữ liệu nhập hàng thành công.");

    }

    /**
     * @param $contract_ids
     * @param $contract_type
     * @return void
     */
    public function runImportProduct($contract_ids, $contract_type)
    {
        $product_imports = [];
        foreach ($product_imports as $product_import) {

            $this->logData = 'Phiếu nhập hàng Mã ' . $product_import->code . ' loại ' . $product_import->type;
            $this->writelog("Cập nhật lại các thông tin trên PYCNH và PNH.");
            // $this->updateProductImport($product_import, $contract);
            $this->saveAccountDetail($product_import);

            $this->writelog($this->logData);
            Log::channel('runImportProduct')->info($this->logData);
        }
    }


    public function deleteAccountDetailOld($exportable)
    {
        // delete bản ghi account_detail cũ
        $account_detail_olds = AccountDetail::query()->where('invoiceable_id', $exportable->id)
            ->where('invoiceable_type', get_class($exportable))->pluck('id')->toArray();

        AccountDetailRef::query()->whereIn('account_detail_id', $account_detail_olds)->delete();

        AccountDetail::query()->where('invoiceable_id', $exportable->id)
            ->where('invoiceable_type', get_class($exportable))->delete();
    }

    public function writelog($log_msg)
    {
        $log_filename = public_path('run_support_accounting');
        if (!file_exists($log_filename)) {
            mkdir($log_filename, 0777, true);
        }
        $log_file_data = $log_filename . '/log_' . Carbon::now()->format('Y-m-d') . '.log';
        // if you don't add `FILE_APPEND`, the file will be erased each time you add a log
        file_put_contents($log_file_data, $log_msg . "\n", FILE_APPEND);
    }

    public function saveAccountDetail($product_import)
    {
        list($status, $data) = $product_import->getDataCreateDept();
        if ($status && in_array($product_import->type, [ImportModel::NHAP_BAN_MUON_TRA_LAI, ImportModel::BAN_TRA_LAI])) {
            $this->deleteAccountDetailOld($product_import);
            $contractable_id = $product_import->contract_id;
            $contractable_type = Contract::class;
            if ($product_import->service_contract_id) {
                $contractable_id = $product_import->service_contract_id;
                $contractable_type = ServiceContract::class;
            }
            $billable_id = '';
            $billable_type = '';
            if ($product_import->type == ImportModel::BAN_TRA_LAI) {
                $product_export_request = $product_import->warehouse_import->warehouse_import_request->product_import_request->product_export_request ?? null;
                if ($product_export_request) {
                    $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id',
                        $product_export_request->id)->first();
                    $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id',
                        $warehouseExportRequest->id)->latest()->first();
                    $product_export = ProductExport::query()->where('warehouse_export_id',
                        $warehouseExport->id)->first();
                    $billable_id = $product_export->id;
                    $billable_type = ProductExport::class;
                }
            } else {
                $borrow_sell_request = $product_import->warehouse_import->warehouse_import_request->product_import_request->borrow_sell_request ?? null;
                if ($borrow_sell_request) {
                    $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id',
                        $borrow_sell_request->id)->first();
                    $billable_id = $borrow_sell->id;
                    $billable_type = BorrowSell::class;
                }
            }

            AccountDetail::saveAccountDetail($data, $product_import->id, ProductImport::class, $contractable_id,
                $contractable_type, $billable_id, $billable_type, $product_import->created_at);
            $this->logData .= ' Chạy thành công ' . "\n";
        } else {
            $this->logData .= ' Chạy thất bại: ' . $data . "\n";
        }
    }

    public function updateProductImport($product_import, $contract)
    {
        $product_import_request = $product_import->warehouse_import->warehouse_import_request->product_import_request;
        $product_extra_price = [];
        $product_allocated_price = [];
        $vat_percent = $contract->vat_percent;
        if ($product_import_request->type == 4) {
            $product_export_request = $product_import_request->product_export_request;
            foreach ($product_export_request->products as $product) {
                $product_price[$product->product_id] = $product->price;
                $product_extra_price[$product->product_id] = $product->extra_price;
                $product_allocated_price[$product->product_id] = $product->allocated_price;
            }
        } else if ($product_import_request->type == 9) {
            $borrow_sell_request = $product_import_request->borrow_sell_request;
            foreach ($borrow_sell_request->products as $product) {
                $product_price[$product->product_id] = $product->price;
                $product_extra_price[$product->product_id] = $product->extra_price;
                $product_allocated_price[$product->product_id] = $product->allocated_price;
            }
        } else {
            foreach ($contract->final_products as $product) {
                $product_price[$product->product_id] = $product->price;
                $product_extra_price[$product->product_id] = get_class($contract) == Contract::class ? $product->extra_price : $product->value_extra;
                $product_allocated_price[$product->product_id] = $product->allocated_price;
            }
        }


        /**
         * Cập nhật lại các thông tin ở PYCXH
         */
        $sum_amount_after_extra = 0;
        foreach ($product_import_request->products as $detail) {
            $price = $product_price[$detail->product_id] ?? 0;
            $extra_price = $product_extra_price[$detail->product_id] ?? 0;
            $allocated_price = $product_allocated_price[$detail->product_id] ?? 0;
            if ($contract->type == 3 && get_class($contract) == Contract::class) {
                $sum_amount_after_extra += $detail->qty * $allocated_price;
            } else {
                $sum_amount_after_extra += $detail->qty * ($price + $extra_price);
            }
        }
        $sum_amount_after_extra_vat = $sum_amount_after_extra * $vat_percent / 100;
        $sum_amount_after_extra_after_vat = $sum_amount_after_extra_vat + $sum_amount_after_extra;

        $product_import_request->vat_percent = $vat_percent;
        $product_import_request->sum_amount_after_extra = $sum_amount_after_extra;
        $product_import_request->sum_amount_after_extra_vat = $sum_amount_after_extra_vat;
        $product_import_request->sum_amount_after_extra_after_vat = $sum_amount_after_extra_after_vat;
        $product_import_request->save();

        /**
         * Cập nhật lại các thông tin ở PXH
         */
        $sum_amount_allocated = 0;
        $sum_amount_after_extra = 0;
        foreach ($product_import->products as $detail) {
            $price = $product_price[$detail->product_id] ?? 0;
            $extra_price = $product_extra_price[$detail->product_id] ?? 0;
            $allocated_price = $product_allocated_price[$detail->product_id] ?? 0;
            $sum_amount_allocated += $detail->allocated_price;
            $qty = $detail->lot->qty;
            if ($contract->type == 3 && get_class($contract) == Contract::class) {
                $sum_amount_after_extra += $qty * $allocated_price;
            } else {
                $sum_amount_after_extra += $qty * ($price + $extra_price);
            }
        }
        $vat_cost_allocated = $sum_amount_allocated * $vat_percent / 100;
        $sum_amount_allocated_after_vat = $sum_amount_allocated + $vat_cost_allocated;
        $sum_amount_after_extra_vat = $sum_amount_after_extra * $vat_percent / 100;
        $sum_amount_after_extra_after_vat = $sum_amount_after_extra_vat + $sum_amount_after_extra;

        $product_import->vat_percent = $vat_percent;
        $product_import->sum_amount_allocated = $sum_amount_allocated;
        $product_import->sum_amount_allocated_after_vat = $sum_amount_allocated_after_vat;
        $product_import->sum_amount_after_extra = $sum_amount_after_extra;
        $product_import->sum_amount_after_extra_vat = $sum_amount_after_extra_vat;
        $product_import->sum_amount_after_extra_after_vat = $sum_amount_after_extra_after_vat;
        $product_import->save();
    }
}
