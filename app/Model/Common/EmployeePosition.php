<?php

namespace App\Model\Common;

use App\BaseModel;
use phpDocumentor\Reflection\Types\Collection;

/**
 * Class EmployeePosition
 * @package App\Model\Common
 *
 * Relations
 * @property-read EmployeeInfo[]|Collection $employee_infos
 */
class EmployeePosition extends BaseModel
{

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function employee_infos()
    {
        return $this->hasMany(EmployeeInfo::class, 'employee_position_id');
    }

    /**
     * @param $employee_position_id
     * @return false
     */
    public function canDelete()
    {
        return !$this->employee_infos->count();
    }
}
