<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequest;

class FirmContractBridgeTooth extends Model
{
    protected $table = 'firm_contract_bridge_tooths';
    protected $fillable = [
      'id', 'firm_contract_id', 'id_number'
    ];


}