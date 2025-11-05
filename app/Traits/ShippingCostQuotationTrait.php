<?php

namespace App\Traits;

use App\Model\Common\Road;
use App\Model\Common\TanPhatDeliveryVehiclePayloadRoad;
use App\Model\Sale\ContractApproveHistory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Trait ShippingCostQuotationTrait
 * @package App\Traits\ShippingCostQuotationTrait
 * @mixin Model
 */
trait ShippingCostQuotationTrait
{
    public function getRoad($request)
    {
        // tuyến đường trong bảng roads
        $roads = Road::searchByFilter($request)->get();



    }
}
