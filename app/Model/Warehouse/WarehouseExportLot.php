<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\RootContractProduct;

class WarehouseExportLot extends Model
{
    public CONST HANG_HOA = 1;
    public CONST PHU_KIEN = 2;

    protected $fillable = ['*'];

    public static function boot () {
        parent::boot();
        self::created(function ($model) {
            if (!$model->company_id) {
                $model->company_id = $model->parent->company_id;
                $model->save();
            }

        });
    }

    public function details () {
        return $this->hasMany('App\Model\Warehouse\WarehouseExportLotDetail', 'parent_id','id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExport', 'parent_id', 'id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function packages ()
    {
        return $this->belongsToMany('App\Model\Warehouse\Package', 'App\Model\Warehouse\WarehouseExportLotPackage', 'warehouse_export_lot_id', 'package_id');
    }

    public function lot_packages ()
    {
        return $this->hasMany('App\Model\Warehouse\WarehouseExportLotPackage', 'warehouse_export_lot_id', 'id');
    }

    public function export_unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'export_unit_id','id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function getAllPackagesAttribute() {
        $result = [];
        foreach($this->lot_packages as $p) {
            array_push($result, $p->name);
        }
        return implode(', ', $result);
    }

    public function syncPackages($packages) {
        WarehouseExportLotPackage::where('warehouse_export_lot_id', $this->id)->delete();
        foreach($packages as $p) {
            $package = Package::findOrFail($p);
            $lot_package = new WarehouseExportLotPackage();
            $lot_package->warehouse_export_lot_id = $this->id;
            $lot_package->package_id = $p;
            $lot_package->name = $package->name;
            $lot_package->save();
        }
    }

	public function getContractPriceAttribute() {
		if ($this->detail_type != self::HANG_HOA) return 0;
		if ($this->parent->contract) {
			$contract_product = RootContractProduct::where('contract_id', $this->parent->contract_id)
				->where('product_id', $this->product_id)
				->where('unit_id', $this->unit_id)
				->first();

			return $contract_product ? $contract_product->price : 0;
		}
		return 0;
	}

	public function getTotalContractPriceAttribute() {
		return $this->contract_price * $this->qty;
	}

	public function getAllocatedContractPriceAttribute() {
		if ($this->detail_type != self::HANG_HOA) return 0;
		if ($this->parent->contract) {
			$contract_product = RootContractProduct::where('contract_id', $this->parent->contract_id)
				->where('product_id', $this->product_id)
				->where('unit_id', $this->unit_id)
				->first();

			return $contract_product ? $contract_product->allocated_price : 0;
		}
		return 0;
	}

	public function getTotalAllocatedContractPriceAttribute() {
		return $this->allocated_contract_price * $this->qty;
	}
}
