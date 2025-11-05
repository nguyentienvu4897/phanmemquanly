<?php

namespace App\Traits;

use App\Model\Customers\BillAssign;
use App\Model\Sale\ContractApproveHistory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Trait CheckDeadlineBillAssignEmployeeTrait
 * @package App\Traits\CheckDeadlineBillAssignEmployeeTrait
 * @mixin Model
 */
trait CheckDeadlineBillAssignEmployeeTrait
{
    public function billAssigns()
    {
        return $this->hasMany(BillAssign::class, 'employee_id');
    }

    public function checkOverdueDeadline() {
        // check nếu tồn tại phiếu quá hạn mà chưa đóng => không cho phép lập báo giá, xuất hàng
        $billAssigns = $this->billAssigns;
        $check = false;

        foreach ($billAssigns as $billAssign) {
            $deadline = Carbon::createFromFormat('d/m/Y', $billAssign->deadline)->format('Y-m-d');
            if(Carbon::parse($deadline)->isPast() && $billAssign->status != BillAssign::STATUS_CLOSED) {
                $check = true;
                break;
            }
        }

        return $check;
    }

}
