<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Seeder;

class RunProductExport extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $product_exports = ProductExport::query()->where('created_at', '>=', '2022-01-01 00:00:00')
            ->where('status', 1)->get();
        foreach ($product_exports as $product_export) {
            if (count($product_export->accounting) == 0 && ($product_export->type == ExportModel::XUAT_HANG_THUONG || $product_export->type == ExportModel::XUAT_BAN_DICH_VU)) {
                if ($product_export->type == ExportModel::XUAT_HANG_THUONG) {
                    $contract = $product_export->contract;
                } else {
                    $contract = $product_export->service_contract;
                }
                list($status, $data) = $product_export->getDataCreateDept();
                if ($status) {
                    // lưu chi tiết tài khoản
                    AccountDetail::saveAccountDetail($data, $product_export->id, get_class($product_export),
                        $contract->id, get_class($contract), null, null, $product_export->created_at);
                }
            }
        }
    }
}
