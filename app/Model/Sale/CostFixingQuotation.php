<?php

namespace App\Model\Sale;

use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CostFixingQuotation extends Quotation
{
    protected $table = 'quotations';

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->where('quotation_type', '=', self::SUA_CHUA);
        return $query;
    }

    public static function getDataForEdit($id) {
        $quotation = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'real_product' => function($query) {
                            $query->with(['unit', 'brand', 'origin', 'group', 'product_galleries', 'model']);
                        },
                    ]);
                },
                'customer' => function($q) {
                    $q->with([
                        'delivery_places' => function($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                },
                'contact',
                'parent' => function($q) {
                    $q->select(['id', 'code']);
                },
				'costs'
            ])
            ->first();
        $products = [];
        foreach($quotation->products as $product) {

            $real_product = $product->real_product;
            $product->rate_liquidation = $real_product->group && $real_product->group->rate_liquidation ? $real_product->group->rate_liquidation : null;

            array_push($products, $product->getDataForQuotationEdit());
        }
        if ($quotation->approver && $quotation->approver->info) $quotation->approver->fullname = $quotation->approver->info->fullname;
        $result = $quotation->toArray();
        $result['products'] = $products;
        return $result;
    }
}
