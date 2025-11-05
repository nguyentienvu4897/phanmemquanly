<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;

class AssemblyRequestExportables extends Model
{
    protected $table = 'assembly_request_exportables';

    protected $fillable = [
        'id',
        'assembly_request_id',
        'exportable_id',
        'exportable_code',
        'exportable_type',
    ];
}
