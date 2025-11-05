<?php

namespace App\Model\Sale\Firm\Contract;

use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductExportRequestTabProduct;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequestTabProduct;
use Illuminate\Database\Eloquent\Model;
use DB;

class FirmContractComboGroupOptionProduct extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    /**
     * @return mixed
     */
    public function getExportingQtyAttribute()
    {
        $product_request_qty = ProductExportRequestTabProduct::from('product_export_request_tab_products as perd')
            ->join('product_export_requests as per', 'perd.product_export_request_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.firm_contract_id', $this->firm_contract_id)
            ->where('per.type', ExportModel::XUAT_KM_HD_HANG)
            ->where('per.is_completed', false)
            ->whereIn('per.status', [7, 2])
            ->where(function ($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.need_export', true)
            ->where('perd.firm_contract_tab_combo_product_id', $this->id)
            ->sum('perd.qty');

        $warehouse_request_qty = WarehouseExportRequestTabProduct::from('warehouse_export_request_tab_products as werd')
            ->join('warehouse_export_requests as wer', 'werd.warehouse_export_request_id', '=', 'wer.id')
            ->where('wer.firm_contract_id', $this->firm_contract_id)
            ->where('wer.type', ExportModel::XUAT_KM_HD_HANG)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.firm_contract_tab_combo_product_id', $this->id)
            ->where('werd.need_export', true)
            ->sum('werd.qty');

        return $product_request_qty + $warehouse_request_qty;
    }

    /**
     * @param $except
     * @return mixed
     */
    public function getExportingQty($except) {
        $product_request_qty = ProductExportRequestTabProduct::from('product_export_request_tab_products as perd')
            ->join('product_export_requests as per', 'perd.product_export_request_id', '=', 'per.id')
            ->leftJoin('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->where('per.firm_contract_id', $this->firm_contract_id)
            ->where('per.type', ExportModel::XUAT_KM_HD_HANG)
            ->where('per.is_completed', false)
            ->where('per.id', '!=', $except)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.firm_contract_tab_combo_product_id', $this->id)
            ->where('perd.need_export', true)
            ->sum('qty');

        $warehouse_request_qty = WarehouseExportRequestTabProduct::from('warehouse_export_request_tab_products as werd')
            ->join('warehouse_export_requests as wer', 'werd.warehouse_export_request_id', '=', 'wer.id')
            ->where('wer.firm_contract_id', $this->firm_contract_id)
            ->where('wer.type', ExportModel::XUAT_KM_HD_HANG)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.firm_contract_tab_combo_product_id', $this->id)
            ->where('werd.need_export', true)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }
}
