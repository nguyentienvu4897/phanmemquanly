<?php

use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillAdjustDeptRequest;
use Illuminate\Database\Seeder;

class ReTrueCode extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        echo "Phiếu kế toán \n" ;
        $bill_adjust_depts = BillAdjustDept::query()->get();
        $same_codes = [];
        $same_adjust_codes = [];
        foreach ($bill_adjust_depts as $bill_adjust_dept) {
            $key_adjust_code = $bill_adjust_dept->code.'-'.$bill_adjust_dept->bill_adjust_dept_request_id;
            if (!isset($same_adjust_codes[$key_adjust_code])) {
                $same_adjust_codes[$key_adjust_code] = [$bill_adjust_dept->id];
            } else {
                $same_adjust_codes[$key_adjust_code][] = $bill_adjust_dept->id;
            }
        }
        echo "Trung ban ghi \n";
        foreach ($same_adjust_codes as $ids) {
            if (count($ids) > 1) {
                print_r($ids);
                foreach ($ids as $key => $id) {
                    if ($key == 0) continue;
                    $bill = BillAdjustDept::query()->find($id);
                    $bill->delete();

                    AccountDetail::query()->where('invoiceable_id', $id)
                    ->where('invoiceable_type', BillAdjustDept::class)
                    ->delete();
                }
            }
        }
        echo "Xong! \n";

        $bill_adjust_depts = BillAdjustDept::query()->get();
        foreach ($bill_adjust_depts as $bill_adjust_dept) {
            if (!isset($same_codes[$bill_adjust_dept->code])) {
                $same_codes[$bill_adjust_dept->code] = [$bill_adjust_dept->id];
            } else {
                $same_codes[$bill_adjust_dept->code][] = $bill_adjust_dept->id;
            }
        }

        echo "Trung ma \n" ;
        foreach ($same_codes as $ids) {
            if (count($ids) > 1) {
                print_r($ids);
                foreach ($ids as $key => $id) {
                    if ($key == 0) continue;
                    $bill = BillAdjustDept::query()->find($id);
                    $bill->code = $bill->code.'.'.$key;
                    $bill->save();
                }
            }
        }
        echo "Xong! \n";

        echo "Phiếu yc điều chỉnh \n" ;
        $same_codes = [];
        $bill_adjust_dept_requests = BillAdjustDeptRequest::query()->get();

        foreach ($bill_adjust_dept_requests as $bill_adjust_dept_request) {
            if (!isset($same_codes[$bill_adjust_dept_request->code])) {
                $same_codes[$bill_adjust_dept_request->code] = [$bill_adjust_dept_request->id];
            } else {
                $same_codes[$bill_adjust_dept_request->code][] = $bill_adjust_dept_request->id;
            }
        }

        echo "Trung ma \n" ;
        foreach ($same_codes as $ids) {
            if (count($ids) > 1) {
                print_r($ids);
                foreach ($ids as $key => $id) {
                    if ($key == 0) continue;
                    $bill = BillAdjustDeptRequest::query()->find($id);
                    $bill->code = $bill->code.'.'.$key;
                    $bill->save();
                }
            }
        }
        echo "Xong! \n";

        $bill_adjust_depts = BillAdjustDept::query()->get();
        foreach ($bill_adjust_depts as $bill_adjust_dept) {
            if ($bill_adjust_dept->bill_adjust_dept_request) {
                $bill_adjust_dept->bill_adjust_dept_request_code = $bill_adjust_dept->bill_adjust_dept_request->code;
                $bill_adjust_dept->save();
            }
        }

    }
}
