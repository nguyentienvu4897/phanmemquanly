<?php

namespace App\Model\Accounting;


use Illuminate\Database\Eloquent\Model;

/**
 *
 */
class ClosingEntryDetail extends Model
{
    protected $fillable = [
        'parent_id',
        'work_id',
        'debt_money',
    ];



}
