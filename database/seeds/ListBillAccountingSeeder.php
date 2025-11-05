<?php

use App\Model\Accounting\ListBillAccounting ;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ListBillAccountingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('list_bill_accountings')->truncate();
        $lists = [
            ['id' => 1, 'name' => 'Đề nghị xuất kho', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 2, 'name' => 'Đề nghị - Xuất bán hàng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 3, 'name' => 'Đề nghị - Xuất bán hàng  - Xuất thẳng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 4, 'name' => 'Đề nghị - Xuất khuyến mại', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 5, 'name' => 'Đề nghị - Xuất mượn', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 6, 'name' => 'Đề nghị - Xuất trả lại nhà cung cấp', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 7, 'name' => 'Đề nghị - Xuất trả lại nhà cung cấp - Xuất thẳng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 8, 'name' => 'Đề nghị - Xuất điều chuyển kho nội bộ', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 9, 'name' => 'Đề nghị - Xuất điều chuyển kho nội bộ - Xuất thẳng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 10, 'name' => 'Đề nghị - Xuất điều chuyển kho chi nhánh', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 11, 'name' => 'Đề nghị - Xuất điều chuyển kho chi nhánh  - Xuất thẳng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 12, 'name' => 'Đề nghị - Xuất hàng gửi', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 13, 'name' => 'Đề nghị - Xuất ghép', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 14, 'name' => 'Đề nghị - Xuất ghép - Xuất thẳng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 15, 'name' => 'Đề nghị - Xuất tách', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 16, 'name' => 'Đề nghị - Xuất tách - Xuất thẳng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 17, 'name' => 'Đề nghị - Xuất thực hiện hợp đồng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 18, 'name' => 'Đề nghị - Xuất thực hiện hợp đồng - Xuất thẳng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 19, 'name' => 'Đề nghị - Xuất khác', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 20, 'name' => 'Đề nghị - Xuất khác - Xuât thẳng', 'type' => 'Đề nghị xuất', 'accounting' => 1 ],
            ['id' => 21, 'name' => 'Đề nghị nhập kho', 'type' => 'Đề nghị nhập', 'accounting' => 0 ],
            ['id' => 22, 'name' => 'Đề nghị - Nhập mua ngoài', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 23, 'name' => 'Đề nghị - Nhập mua ngoài - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 24, 'name' => 'Đề nghị - Nhập mua trong nước', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 25, 'name' => 'Đề nghị - Nhập mua trong nước - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 26, 'name' => 'Đề nghị - Nhập mua nước ngoài', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 27, 'name' => 'Đề nghị - Nhập mua nước ngoài - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 28, 'name' => 'Đề nghị - Nhập hàng mượn trả lại', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 29, 'name' => 'Đề nghị - Nhập hàng mượn trả lại - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 30, 'name' => 'Đề nghị - Nhập hàng bán trả lại', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 31, 'name' => 'Đề nghị - Nhập hàng bán trả lại - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 32, 'name' => 'Đề nghị - Nhập hàng bán khi mượn trả lại', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 33, 'name' => 'Đề nghị - Nhập hàng bán khi mượn trả lại - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 34, 'name' => 'Đề nghị - Nhập hàng gửi', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 35, 'name' => 'Đề nghị - Nhập hàng khác', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 36, 'name' => 'Đề nghị - Nhập hàng khác - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 37, 'name' => 'Đề nghị - Nhập tách', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 38, 'name' => 'Đề nghị - Nhập tách - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 39, 'name' => 'Đề nghị - Nhập ghép', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 40, 'name' => 'Đề nghị - Nhập ghép - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 41, 'name' => 'Đề nghị - Nhập điều chuyển kho nội bộ', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 42, 'name' => 'Đề nghị - Nhập điều chuyển kho chi nhánh', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 43, 'name' => 'Đề nghị - Nhập điều chuyển kho chi nhánh - Nhập thẳng', 'type' => 'Đề nghị nhập', 'accounting' => 1 ],
            ['id' => 44, 'name' => 'Phiếu xuất hàng', 'type' => 'Xuất hàng', 'accounting' => 0 ],
            ['id' => 45, 'name' => 'PXH -  Xuất bán hàng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 46, 'name' => 'PXH -  Xuất bán hàng - Xuất thẳng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 47, 'name' => 'PXH - Xuất khuyến mại', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 48, 'name' => 'PXH - Xuất mượn', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 49, 'name' => 'PXH - Xuất trả lại nhà cung cấp', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 50, 'name' => 'PXH - Xuất trả lại nhà cung cấp - Xuất thẳng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 51, 'name' => 'PXH- Xuất điều chuyển kho nội bộ', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 52, 'name' => 'PXH- Xuất điều chuyển kho nội bộ - Xuất thẳng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 53, 'name' => 'PXH - Xuất điều chuyển kho chi nhánh', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 54, 'name' => 'PXH - Xuất điều chuyển kho chi nhánh - Xuất thẳng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 55, 'name' => 'PXH - Xuất hàng gửi', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 56, 'name' => 'PXH - Xuất ghép', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 57, 'name' => 'PXH - Xuất ghép - Xuất thẳng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 58, 'name' => 'PXH - Xuất tách', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 59, 'name' => 'PXH - Xuất tách - Xuất thẳng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 60, 'name' => 'PXH - Xuất thực hiện hợp đồng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 61, 'name' => 'PXH - Xuất thực hiện hợp đồng - Xuất thẳng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 62, 'name' => 'PXH - Xuất khác', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 63, 'name' => 'PXH - Xuất khác - Xuất thẳng', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 64, 'name' => 'PXH - Xuất điều chỉnh kiểm kê', 'type' => 'Xuất hàng', 'accounting' => 1 ],
            ['id' => 65, 'name' => 'Phiếu nhập hàng', 'type' => 'Nhập hàng', 'accounting' => 0 ],
            ['id' => 66, 'name' => 'PNH - Nhập mua ngoài', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 67, 'name' => 'PNH - Nhập mua ngoài - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 68, 'name' => 'PNH - Nhập mua trong nước', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 69, 'name' => 'PNH - Nhập mua trong nước - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 70, 'name' => 'PNH - Nhập mua nước ngoài', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 71, 'name' => 'PNH - Nhập mua nước ngoài - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 72, 'name' => 'PNH - Nhập hàng mượn trả lại', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 73, 'name' => 'PNH - Nhập hàng mượn trả lại - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 74, 'name' => 'PNH - Nhập hàng bán trả lại', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 75, 'name' => 'PNH - Nhập hàng bán trả lại - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 76, 'name' => 'PNH - Nhập hàng bán khi mượn trả lại', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 77, 'name' => 'PNH - Nhập hàng bán khi mượn trả lại - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 78, 'name' => 'PNH - Nhập hàng gửi', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 79, 'name' => 'PNH - Nhập hàng khác', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 80, 'name' => 'PNH - Nhập hàng khác - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 81, 'name' => 'PNH - Nhập tách', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 82, 'name' => 'PNH - Nhập tách  - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 83, 'name' => 'PNH - Nhập ghép', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 84, 'name' => 'PNH - Nhập ghép - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 85, 'name' => 'PNH - Nhập điều chuyển kho nội bộ', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 86, 'name' => 'PNH - Nhập điều chuyển kho chi nhánh', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 87, 'name' => 'PNH - Nhập điều chuyển kho chi nhánh - Nhập thẳng', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 88, 'name' => 'PNH - Nhập điều chỉnh kiểm kê', 'type' => 'Nhập hàng', 'accounting' => 1 ],
            ['id' => 89, 'name' => 'Phiếu thu', 'type' => 'Thu', 'accounting' => 0 ],
            ['id' => 90, 'name' => 'PT - Thu bán hàng', 'type' => 'Thu', 'accounting' => 1 ],
            ['id' => 91, 'name' => 'PT - Thu nhà cung cấp', 'type' => 'Thu', 'accounting' => 1 ],
            ['id' => 92, 'name' => 'PT - Thu khác', 'type' => 'Thu', 'accounting' => 1 ],
            ['id' => 93, 'name' => 'Phiếu chi', 'type' => 'Chi', 'accounting' => 0 ],
            ['id' => 94, 'name' => 'PC - Chi trả lại khách hàng', 'type' => 'Chi', 'accounting' => 1 ],
            ['id' => 95, 'name' => 'PC - Chi trả nhà cung cấp', 'type' => 'Chi', 'accounting' => 1 ],
            ['id' => 96, 'name' => 'PC - Chi thưởng NVKD', 'type' => 'Chi', 'accounting' => 1 ],
            ['id' => 97, 'name' => 'PC - Chi thu nhập nhân viên', 'type' => 'Chi', 'accounting' => 1 ],
            ['id' => 98, 'name' => 'PC - Chi thưởng thực hiện hợp đồng', 'type' => 'Chi', 'accounting' => 1 ],
            ['id' => 99, 'name' => 'PC - Chi khác', 'type' => 'Chi', 'accounting' => 1 ],
            ['id' => 100, 'name' => 'Phiếu báo có', 'type' => 'Thu', 'accounting' => 0 ],
            ['id' => 101, 'name' => 'Phiếu báo nợ', 'type' => 'Chi', 'accounting' => 0 ],
            ['id' => 102, 'name' => 'Phiếu kế toán', 'type' => 'Phiếu kế toán', 'accounting' => 0 ],
            ['id' => 103, 'name' => 'Bán dịch vụ', 'type' => 'Dịch vụ', 'accounting' => 0 ],
            ['id' => 104, 'name' => 'Mua dịch vụ', 'type' => 'Dịch vụ', 'accounting' => 0 ],
            ['id' => 105, 'name' => 'Khác thu, chi, nhập, xuất', 'type' => 'Khác', 'accounting' => 0 ],
        ];
        $lists = array_map(function ($list) {
            $obj = array_find_el(ListBillAccounting::TYPES, function($el) use ($list) {
                return $el['name'] == $list['type'];
            });
            if (!$obj) return '';
            $list['type'] = $obj['id'];
            return $list;
        }, $lists);

        DB::table('list_bill_accountings')->insert($lists);
    }
}
