<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseImportExportArrangeDelivery extends Model
{
    protected $fillable = ['type', 'type_name', 'parent_id', 'request_id', 'rent_type', 'rent_type_name', 'arrange_type', 'arrange_type_name', 'supplier_id', 'weight', 'price', 'total_money', 'vat'];

    public const TYPES = [
        1 => [
            'type' => 1,
            'type_name' => 'import'
        ],
        2 => [
            'type' => 2,
            'type_name' => 'export'
        ],
    ];

    public function excutors() {
        return $this->hasMany(WarehouseImportExportArrangeDeliveryExecutor::class, 'warehouse_import_export_arrange_delivery_id');
    }
}
