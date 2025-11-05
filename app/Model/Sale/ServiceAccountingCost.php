<?php

namespace App\Model\Sale;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceAccountingCost extends Model
{

    /**
     * @return BelongsTo
     */
    public function cost()
    {
        return $this->belongsTo(Cost::class);
    }

}
