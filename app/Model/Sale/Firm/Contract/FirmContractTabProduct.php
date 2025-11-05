<?php

namespace App\Model\Sale\Firm\Contract;

use App\Model\Product\Brand;
use App\Model\Product\ProductUnit;
use App\Model\Sale\BaseQuotationProduct;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\BeginningAccountingStock;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductExportRequestTabProduct;
use App\Model\Warehouse\ProductImportDetailAccounting;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseExportRequestTabProduct;
use App\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class FirmContractTabProduct extends BaseQuotationProduct
{
    protected $fillable = [
        'parent_id',
        'firm_contract_id',
        'root_firm_contract_id',
        'root_firm_contract_tab_id',
        'firm_quotation_tab_product_id',
        'product_id',
        'product_name',
        'code',
        'model_id',
        'model_name',
        'brand_id',
        'brand_name',
        'origin_id',
        'origin_name',
        'product_attributes',
        'extend_attributes',
        'standard_accessories',
        'unit_id',
        'unit_name',
        'unit_coefficient',
        'avatar',
        'note',
        'guarantee',
        'guarantee_type',
        'quantity',
        'contract_quantity',
        'price',
        'price_extra',
        'price_with_extra',
        'net_price',
        'standard_price',
        'sale_max_percent',
        'vat_percent',
        'group_name',
        'total_cost',
        'allocated_price',
        'price_type_coefficient',
        'product_type_coefficient',

    ];

    /**
     * @return BelongsTo
     */
    public function real_product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent() {
        return $this->belongsTo(FirmContractTab::class, 'parent_id' );
    }

    /**
     * @return BelongsTo
     */
    public function root_parent() {
        return $this->belongsTo(FirmContractTab::class, 'root_firm_contract_tab_id' );
    }

    /**
     * @return BelongsTo
     */
    public function firm_contract() {
        return $this->belongsTo(FirmContract::class );
    }

    /**
     * @return BelongsTo
     */
    public function brand() {
        return $this->belongsTo( Brand::class, 'brand_id', 'id' );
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
            ->where('per.type', ExportModel::XUAT_BAN_HD_HANG)
            ->where('per.is_completed', false)
            ->whereIn('per.status', [7, 2])
            ->where(function ($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.need_export', true)
            ->where('perd.firm_contract_tab_id', $this->parent_id)
            ->where('perd.product_id', $this->product_id)
            ->sum('qty');

        $warehouse_request_qty = WarehouseExportRequestTabProduct::from('warehouse_export_request_tab_products as werd')
            ->join('warehouse_export_requests as wer', 'werd.warehouse_export_request_id', '=', 'wer.id')
            ->where('wer.firm_contract_id', $this->firm_contract_id)
            ->where('wer.type', ExportModel::XUAT_BAN_HD_HANG)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.firm_contract_tab_id', $this->parent_id)
            ->where('werd.product_id', $this->product_id)
            ->where('werd.need_export', true)
            ->sum('qty');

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
            ->where('per.type', ExportModel::XUAT_BAN_HD_HANG)
            ->where('per.is_completed', false)
            ->where('per.id', '!=', $except)
            ->whereIn('per.status', [7, 2])
            ->where(function($q) {
                $q->where('wer.id', null)->orWhere('wer.status', 3);
            })
            ->where('perd.firm_contract_tab_id', $this->parent_id)
            ->where('perd.product_id', $this->product_id)
            ->where('perd.need_export', true)
            ->sum('qty');

        $warehouse_request_qty = WarehouseExportRequestTabProduct::from('warehouse_export_request_tab_products as werd')
            ->join('warehouse_export_requests as wer', 'werd.warehouse_export_request_id', '=', 'wer.id')
            ->where('wer.firm_contract_id', $this->firm_contract_id)
            ->where('wer.type', ExportModel::XUAT_BAN_HD_HANG)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.firm_contract_tab_id', $this->parent_id)
            ->where('werd.product_id', $this->product_id)
            ->where('werd.need_export', true)
            ->sum('qty');

        return $product_request_qty + $warehouse_request_qty;
    }

    /**
     * @return float|int
     */
    public function getLastestExportPriceAttribute() {
        $product_unit = ProductUnit::query()
            ->where('product_id', $this->product_id)
            ->where('unit_id', $this->unit_id)
            ->firstOrFail();
        return $this->real_product->lastest_export_price * $product_unit->unit_coefficient;
    }

    /**
     * @param $value
     * @return mixed|void
     */
    public function getProductAttribute($value) {
        if ($this->real_product) return $this->real_product;
    }

    /**
     * @return void
     */
    public function getCostPriceAttribute() {
        $row = AccountingStockLog::from('accounting_stock_logs as asl')
            ->select([
                'asl.*',
                DB::raw("
                CASE
                    WHEN pids.import_price <> 0 THEN pids.import_price
                    WHEN bas.import_price <> 0 THEN bas.import_price
                    ELSE 0
                END
                as price")
            ])
            ->leftJoin('accounting_stocks as ast', 'ast.id', '=', 'asl.accounting_stock_id')
            ->leftJoin('product_import_detail_accountings as pida', function ($join) {
                $join->on('asl.objectable_id', '=', 'pida.id')->where('asl.objectable_type', '=', ProductImportDetailAccounting::class);
            })
            ->leftJoin('product_import_details as pids', 'pids.id', '=', 'pida.product_import_detail_id')
            ->leftJoin('beginning_accounting_stocks as bas', function ($join) {
                $join->on('asl.objectable_id', '=', 'bas.id')->where('asl.objectable_type', '=', BeginningAccountingStock::class);
            })
            ->where('ast.product_id', $this->product_id)
            ->whereIn('objectable_type', [BeginningAccountingStock::class, ProductImportDetailAccounting::class])
            ->orderBy('asl.created_at', 'DESC')
            ->first();
            if ($row && $row->price > 0) {
                return $row->price;
            }
            return $this->real_product->units_info[0]->cost_price;
    }
}
