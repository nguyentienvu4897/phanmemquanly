<?php

namespace App\Model\Warehouse;

use App\Model\Product\Unit;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Model\Sale\CustomerHasGroup;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class ProductExportDetail extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExportLot', 'lot_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\ProductExport', 'parent_id','id');
    }

    public function order_detail () {
        return $this->belongsTo('App\Model\Warehouse\OrderImportRequestProductDetail', 'order_import_detail_id','id');
    }

    public function inland_notify_detail () {
        return $this->belongsTo('App\Model\Order\InlandProductArrivedNotifyProductDetail', 'inland_notify_detail_id','id');
    }

    public function rule_inland_notify_detail () {
        return $this->belongsTo('App\Model\Order\RuleInlandProductArrivedNotifyProductDetail', 'rule_inland_notify_detail_id','id');
    }

    public function acc_warehouses () {
        return $this->hasMany(ProductExportDetailAccounting::class, 'product_export_detail_id', 'id');
    }

    public function product_export_request_detail () {
        return $this->belongsTo(ProductExportRequestDetail::class, 'product_export_request_detail_id', 'id');
    }

    public function unit () {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function calculateExportPrice() {
        $value_before = 0;
        $value_after = 0;
        foreach ($this->acc_warehouses as $warehouse) {
            $acc_stock = AccountingStock::where('accounting_warehouse_id', $warehouse->accounting_warehouse_id)
            ->where('product_id', $warehouse->product_id)->first();
            $log = AccountingStockLog::where('accounting_stock_id', $acc_stock->id)
            ->where('objectable_id', $warehouse->id)->where('objectable_type', get_class($warehouse))
            ->first();
            if ($log) {
                if ($warehouse->qty > 0) $acc_export_price = ($log->value_before - $log->value_after) / ($warehouse->qty * $this->unit_coefficient);
                $warehouse->export_price = $acc_export_price ?? 0;
                $warehouse->save();
                $value_before += $log->value_before;
                $value_after += $log->value_after;
            } else {
                Log::info($this->id);
            }
        }
        $export_price = 0;
        if ($this->qty > 0)  $export_price = ($value_before - $value_after) / ($this->qty * $this->unit_coefficient);
        $this->export_price = $export_price;
        $this->save();

        $product_export_request = $this->parent->product_export_request ?? null;
        if ($product_export_request) {
            ProductExportRequestDetail::query()->where('product_id', $this->product_id)
                ->where('parent_id', $product_export_request->id)
                ->where('unit_id', $this->unit_id)
                ->where('detail_type', $this->detail_type)
                ->where('service_contract_item_product_id', $this->service_contract_item_product_id)
                ->where('wr_service_contract_item_id', $this->wr_service_contract_item_id)
                ->where('project_contract_tab_product_id', $this->project_contract_tab_product_id)
                ->where('firm_contract_tab_product_id', $this->firm_contract_tab_product_id)
                ->where('order_import_detail_id', $this->order_import_detail_id)
                ->where('inland_notify_detail_id', $this->inland_notify_detail_id)
                ->where('rule_inland_notify_detail_id', $this->rule_inland_notify_detail_id)
                ->update(['export_price' => $export_price]);
        }
    }

	public static function marketAnalysisLocationQuery() {
		$export = self::from('product_export_details as ped')
			->join('product_exports as pe', 'ped.parent_id', '=', 'pe.id')
			->where('pe.status', 1)
			->whereIn('pe.type', [
				ProductExport::XUAT_HANG_THUONG,
				ProductExport::XUAT_HANG_KM,
				ProductExport::XUAT_KM_HOP_DONG_NGUYEN_TAC,
				ProductExport::XUAT_BAN_DICH_VU
			])
			->select([
				'ped.id', 'ped.product_id', DB::raw("'export' as type"), 'pe.created_at as time', 'pe.customer_id',
				DB::raw('(ped.export_from_prepick + ped.export_from_stock) as qty'),
				DB::raw('((ped.export_from_prepick + ped.export_from_stock) / ped.unit_coefficient * ped.price) as total_price')
			]);

		$borrow_sell = BorrowSellProduct::from('borrow_sell_products as bsp')
			->join('borrow_sells as bs', 'bsp.parent_id', '=', 'bs.id')
			->join('contracts as c', 'bs.contract_id', '=', 'c.id')
			->where('bs.status', 1)
			->select([
				'bsp.id', 'bsp.product_id', DB::raw("'borrow_sell' as type"), 'bs.created_at as time',
				DB::raw('(bsp.qty * bsp.unit_coefficient) as qty'), 'c.customer_id',
				DB::raw('(bsp.qty * bsp.price) as total_price')
			]);

		$return = ProductImportDetail::from('product_import_details as pid')
			->join('product_imports as pi', 'pid.parent_id', '=', 'pi.id')
			->where('pi.status', 1)
			->whereIn('pi.type', [
				ProductImport::BAN_TRA_LAI,
				ProductImport::NHAP_BAN_MUON_TRA_LAI
			])
			->select([
				'pid.id', 'pid.product_id', DB::raw("'return' as type"), 'pi.created_at as time',
				DB::raw('(pid.qty * pid.unit_coefficient) as qty'), 'pi.customer_id',
				DB::raw('(pid.qty * pid.supplier_price) as total_price')
			]);

		$result = DB::table( DB::raw("({$export->union($borrow_sell)->union($return)->toRawSql()}) as sub") )
			->join('products as p', 'sub.product_id', '=', 'p.id')
			->join('customers as cus', 'sub.customer_id', '=', 'cus.id')
			->join('provinces as prv', 'cus.province_id', '=', 'prv.id');

		return $result;
	}

	public static function marketAnalysisLocationSearchData($request) {
		$query = self::marketAnalysisLocationQuery();

		self::marketAnalysisLocationFilter($request, $query);

		$query->select([
			'prv.id as province_id', 'prv.name as name',
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.qty END) as exported_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.total_price END) as exported_value"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.qty ELSE 0 END) as returned_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.total_price ELSE 0 END) as returned_value")
		])
		->groupBy(['prv.id', 'prv.name'])
		->orderBy('prv.name', 'ASC');

		return $query;
	}

	public static function marketAnalysisLocationSummary($request) {
		$query = self::marketAnalysisLocationQuery();

		self::marketAnalysisLocationFilter($request, $query);

		$query->select([
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.qty END) as exported_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.total_price END) as exported_value"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.qty ELSE 0 END) as returned_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.total_price ELSE 0 END) as returned_value")
		]);

		return $query;
	}

	public static function marketAnalysisLocationDetail($request) {
		$query = self::marketAnalysisLocationQuery();

		self::marketAnalysisLocationFilter($request, $query);

		$query->select([
			'p.id as product_id', 'p.name as product_name',
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.qty END) as exported_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.total_price END) as exported_value"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.qty ELSE 0 END) as returned_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.total_price ELSE 0 END) as returned_value")
		])
		->where('prv.id', $request->province_id)
		->groupBy(['p.id', 'p.name'])
		->orderBy('p.name', 'ASC');

		return $query;
	}

	public static function marketAnalysisLocationFilter($request, $query) {
		if (!empty($request->startDate)) {
			$query->where('sub.time', '>=', $request->startDate);
		}

		if (!empty($request->endDate)) {
			$query->where('sub.time', '<', addDay($request->endDate));
		}

		if (!empty($request->product)) {
			$query->where(function($q) use ($request) {
				$q->where('p.name', 'like', '%'.$request->product.'%')->orWhere('p.code', 'like', '%'.$request->product.'%');
			});
		}

		if (!empty($request->groups)) {
			$query->whereIn('p.group_id', $request->groups);
		}

		if (!empty($request->manufactures)) {
			$query->whereIn('p.manufacture_id', $request->manufactures);
		}

		if (!empty($request->brands)) {
			$query->whereIn('p.brand_id', $request->brands);
		}

		if (!empty($request->provinces)) {
			$query->whereIn('prv.id', $request->provinces);
		}

		return $query;
	}

	public static function marketAnalysisProductGroupQuery() {
		$export = self::from('product_export_details as ped')
			->join('product_exports as pe', 'ped.parent_id', '=', 'pe.id')
			->where('pe.status', 1)
			->whereIn('pe.type', [
				ProductExport::XUAT_HANG_THUONG,
				ProductExport::XUAT_HANG_KM,
				ProductExport::XUAT_KM_HOP_DONG_NGUYEN_TAC,
				ProductExport::XUAT_BAN_DICH_VU
			])
			->select([
				'ped.id', 'ped.product_id', DB::raw("'export' as type"), 'pe.created_at as time', 'pe.customer_id',
				DB::raw('(ped.export_from_prepick + ped.export_from_stock) as qty'),
				DB::raw('((ped.export_from_prepick + ped.export_from_stock) / ped.unit_coefficient * ped.price) as total_price')
			]);

		$borrow_sell = BorrowSellProduct::from('borrow_sell_products as bsp')
			->join('borrow_sells as bs', 'bsp.parent_id', '=', 'bs.id')
			->join('contracts as c', 'bs.contract_id', '=', 'c.id')
			->where('bs.status', 1)
			->select([
				'bsp.id', 'bsp.product_id', DB::raw("'borrow_sell' as type"), 'bs.created_at as time',
				DB::raw('(bsp.qty * bsp.unit_coefficient) as qty'), 'c.customer_id',
				DB::raw('(bsp.qty * bsp.price) as total_price')
			]);

		$return = ProductImportDetail::from('product_import_details as pid')
			->join('product_imports as pi', 'pid.parent_id', '=', 'pi.id')
			->where('pi.status', 1)
			->whereIn('pi.type', [
				ProductImport::BAN_TRA_LAI,
				ProductImport::NHAP_BAN_MUON_TRA_LAI
			])
			->select([
				'pid.id', 'pid.product_id', DB::raw("'return' as type"), 'pi.created_at as time',
				DB::raw('(pid.qty * pid.unit_coefficient) as qty'), 'pi.customer_id',
				DB::raw('(pid.qty * pid.supplier_price) as total_price')
			]);

		$result = DB::table( DB::raw("({$export->union($borrow_sell)->union($return)->toRawSql()}) as sub") )
			->join('products as p', 'sub.product_id', '=', 'p.id')
			->join('customers as cus', 'sub.customer_id', '=', 'cus.id')
			->join('groups as g', 'p.group_id', '=', 'g.id');

		return $result;
	}

	public static function marketAnalysisProductGroupSearchData($request) {
		$query = self::marketAnalysisProductGroupQuery();

		self::marketAnalysisProductGroupFilter($request, $query);

		$query->select([
			'g.id as group_id', 'g.name',
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.qty END) as exported_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.total_price END) as exported_value"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.qty ELSE 0 END) as returned_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.total_price ELSE 0 END) as returned_value")
		])
		->groupBy(['g.id', 'g.name'])
		->orderBy('g.name', 'ASC');

		return $query;
	}

	public static function marketAnalysisProductGroupSummary($request) {
		$query = self::marketAnalysisProductGroupQuery();

		self::marketAnalysisProductGroupFilter($request, $query);

		$query->select([
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.qty END) as exported_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.total_price END) as exported_value"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.qty ELSE 0 END) as returned_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.total_price ELSE 0 END) as returned_value")
		]);

		return $query;
	}

	public static function marketAnalysisProductGroupDetail($request) {
		$query = self::marketAnalysisProductGroupQuery();

		self::marketAnalysisProductGroupFilter($request, $query);

		$query->select([
			'p.id as product_id', 'p.name as product_name',
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.qty END) as exported_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN 0 ELSE sub.total_price END) as exported_value"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.qty ELSE 0 END) as returned_qty"),
			DB::raw("SUM(CASE WHEN sub.type = 'return' THEN sub.total_price ELSE 0 END) as returned_value")
		])
		->where('g.id', $request->group_id)
		->groupBy(['p.id', 'p.name'])
		->orderBy('p.name', 'ASC');

		return $query;
	}

	public static function marketAnalysisProductGroupFilter($request, $query) {
		if (!empty($request->startDate)) {
			$query->where('sub.time', '>=', $request->startDate);
		}

		if (!empty($request->endDate)) {
			$query->where('sub.time', '<', addDay($request->endDate));
		}

		if (!empty($request->product)) {
			$query->where(function($q) use ($request) {
				$q->where('p.name', 'like', '%'.$request->product.'%')->orWhere('p.code', 'like', '%'.$request->product.'%');
			});
		}

		if (!empty($request->groups)) {
			$query->whereIn('p.group_id', $request->groups);
		}

		if (!empty($request->manufactures)) {
			$query->whereIn('p.manufacture_id', $request->manufactures);
		}

		if (!empty($request->brands)) {
			$query->whereIn('p.brand_id', $request->brands);
		}

		if (!empty($request->customer_groups)) {
			$customer_ids = CustomerHasGroup::whereIn('customer_group_id', $request->customer_groups)->pluck('customer_id')->toArray();
			$query->whereIn('c.id', array_unique($customer_ids));
		}

		return $query;
	}

    /**
     * @param $contract_id
     * @return array
     */
    public static function getApprovedTimeOfProducts($contract_id)
    {
        $rows = self::query()
            ->select('product_id', 'approved_time')
            ->join('product_exports', 'product_exports.id', '=', 'product_export_details.parent_id')
            ->where('contract_id', $contract_id)
            ->whereNotNull('approved_time')
            ->orderBy('approved_time')
            ->get();
        $products = [];
        foreach ($rows as $row) {
            if (!isset($products[$row->product_id])) {
                $products[$row->product_id] = [];
            }
            $products[$row->product_id][] = Carbon::make($row->approved_time)->format('d/m/Y');
        }
        return $products;
    }
}
