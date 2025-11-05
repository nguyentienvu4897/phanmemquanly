<?php

namespace App\Model\Sale;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;

class ProjectQuotationCost extends Model
{
    public function cost() {
        return $this->belongsTo(Cost::class, 'cost_id', 'id' );
    }
}
