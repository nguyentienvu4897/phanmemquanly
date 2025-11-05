<?php

namespace App\Model\Accounting;

use App\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 *
 */
class AccountVersion extends BaseModel
{
    protected $fillable = [
        'account_id', 'time', 'data', 'updated_by ', 'created_by'
    ];

    public function histories () {
        return $this->hasMany(AccountHistory::class,'version_id','id');
    }

    public function user() {
        return $this->belongsTo( 'App\Employee', 'created_by', 'id' );
    }
}
