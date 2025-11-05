<?php

namespace App\Model\Sale;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ServiceAccountingRequestCost extends Model
{

    /**
     * @return BelongsTo
     */
    public function cost()
    {
        return $this->belongsTo(Cost::class);
    }

    /**
     * @return MorphTo
     */
    public function contract_costable() {
        return $this->morphTo();
    }

}
