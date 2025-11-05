<?php

namespace App\Traits;


/**
 * ImplementDepartmentTrait
 */
trait SettlementContractTrait
{
    /**
     * @return void
     */
    public function markSettlementingContract() {
        $this->status = self::DANG_QUYET_TOAN;
        $this->save();
    }

    /**
     * @return void
     */
    public function unMarkSettlementContract() {
        $this->status = self::CO_HIEU_LUC;
        $this->save();
    }

    /**
     * @return void
     */
    public function markSettlementContract() {
        $this->status = self::DA_QUYET_TOAN;
        $this->save();
    }
}
