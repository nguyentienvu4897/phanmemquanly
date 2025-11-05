<?php

namespace App\Model\Order;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportRecordCost extends Model
{
    public function cost(): BelongsTo
    {
        return $this->belongsTo(Cost::class, 'cost_id');
    }
}
