<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;

class CustomerGallery extends Model
{
    protected $fillable = [
        'customer_id', 'name', 'status', 'url', 'created_by'
    ];
}
