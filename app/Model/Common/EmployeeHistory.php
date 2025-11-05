<?php

namespace App\Model\Common;

use App\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeHistory extends BaseModel
{
    /**
     * @return BelongsTo
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
