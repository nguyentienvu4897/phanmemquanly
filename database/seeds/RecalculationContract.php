<?php

use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Seeder;

class RecalculationContract extends Seeder
{
    /**
     * Chạy lại các hợp đồng cũ theo quy chế mới theo điều kiện:
     * - Các hợp đồng/đơn hàng/HĐNT có hiệu lực được lập từ ngày 1/1/2022 đến thời điểm cập nhật quy chế mới: có chạy lại
     * - Các hợp đồng/đơn hàng/HĐNT có hiệu lực được lập trước ngày 1/1/2022 thì kiểm tra đến thời điểm 31/12/2021: nếu đã xuất hết hàng => bỏ qua; nếu chưa xuất hết hàng thì chạy lại.
     *
     * lấy tất cả các hợp đồng xuất hàng từ thời điểm 1/1/2022 mà chưa có htht mới (check ở 2 bảng ProductExport và BorrowSell)
     * => update thông tin người tham gia hợp đồng
     * => chạy lại htht theo quy chế mới
     * => chạy hạch toán theo xuất hàng
     * @return void
     */
    public function run()
    {
        $product_exports = ProductExport::query()
            ->select('id', 'contract_id', 'service_contract_id', 'created_at')
            ->with('products')
            ->whereDate('created_at', '>=', '2022-01-01')
            ->where(function ($q) {
                $q->orWhereNotNull('contract_id')->orWhereNotNull('service_contract_id');
            })
            ->get();

        $borrow_sells = BorrowSell::query()
            ->with('products')
            ->select('id', 'contractable_id', 'contractable_type', 'created_at')
            ->whereDate('created_at', '>=', '2022-01-01')
            ->get();

        $contract_ids = [];
        $service_contract_ids = [];
        foreach ($product_exports as $product_export) {
            if ($product_export->contract_id) {
                $contract_ids[] = $product_export->contract_id;
            } else {
                $service_contract_ids[] = $product_export->service_contract_id;
            }
        }

        foreach ($borrow_sells as $borrow_sell) {
            if ($borrow_sell->contractable_type === ServiceContract::class) {
                $service_contract_ids[] = $borrow_sell->contractable_id;
            } else {
                $contract_ids[] = $borrow_sell->contractable_id;
            }
        }
        dd($contract_ids, $service_contract_ids);
    }
}
