<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class ProductCompanyCoefficient extends Model
{
    protected $table = 'product_company_coefficients';

	public function company() {
        return $this->belongsTo( 'App\Model\Common\Company', 'company_id', 'id' );
    }
}
