<?php

namespace App\Model\ProductInfo;

use App\Model\Product\Manufacture;
use App\ProductInfo;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Product\Barcode;
use App\Employee;

class PIManufacture extends BaseModel
{
    protected $table = 'pi_manufactures';

    public function buyer() {
        return $this->belongsTo(Employee::class, 'buyer_id', 'id');
    }

    public function deputy() {
        return $this->belongsTo(Employee::class, 'deputy_id', 'id');
    }

    public function represent() {
        return $this->belongsTo(Employee::class, 'represent_id', 'id');
    }

    public function costs() {
        return $this->hasMany(PIManufactureCost::class, 'manufacture_id', 'id');
    }

    public function kpi_orders() {
        return $this->hasMany(ManufactureKpiOrder::class, 'manufacture_id', 'id');
    }

    public function kpi_sales() {
        return $this->hasMany(ManufactureKpiSale::class, 'manufacture_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::with([
            'costs' => function($q) {
                $q->with([
                    'cost'
                ]);
            }
        ])
            ->where('id', $id)
            ->firstOrFail();
    }

    public function syncCosts($costs) {
        PIManufactureCost::where('manufacture_id', $this->id)->delete();
        if ($costs) {
            foreach ($costs as $c) {
                $item = new PIManufactureCost();
                $item->manufacture_id = $this->id;
                $item->cost_id = $c['cost_id'];
                $item->value = $c['value'];
                $item->save();
            }
        }
    }

    public function syncKpiOrders($kpi_orders) {
        ManufactureKpiOrder::where('manufacture_id', $this->id)->delete();
        if ($kpi_orders) {
            foreach ($kpi_orders as $c) {
                $item = new ManufactureKpiOrder();
                $item->manufacture_id = $this->id;
                $item->method = $c['method'];
                $item->date_contract = $c['date_contract'] ?? null;
                $item->date_delivery_inland = $c['date_delivery_inland'] ?? null;
                $item->date_delivery_foreign = $c['date_delivery_foreign'] ?? null;
                $item->date_expected_port = $c['date_expected_port'] ?? null;
                $item->date_expected_time = $c['date_expected_time'] ?? null;
                $item->save();
            }
        }
    }

    public function canDelete() {
        $count = ProductInfo::where('manufacture_id', $this->id)->count();
        if ($count > 0) return false;
        $barcode = Barcode::where('manufacture_id', $this->id)->count();
        if ($barcode > 0) return false;

        return true;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'buyer' => withInfo(),
            'deputy' => withInfo(),
            'employee_update' => withInfo()
        ]);

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->buyer_id)) {
            $manufacture_ids = ManufactureConfigEmployee::query()->where([
                'company_id' => auth()->user()->info->company_id,
                'buyer_id' => $request->buyer_id,
            ])->pluck('manufacture_id');

            $result = $result->whereIn('id', $manufacture_ids);
        }

        if (!empty($request->deputy_id)) {
            $manufacture_ids = ManufactureConfigEmployee::query()->where([
                'company_id' => auth()->user()->info->company_id,
                'deputy_id' => $request->deputy_id,
            ])->pluck('manufacture_id');

            $result = $result->whereIn('id', $manufacture_ids);
        }

        if (!empty($request->represent_id)) {
            $manufacture_ids = ManufactureConfigEmployee::query()->where([
                'company_id' => auth()->user()->info->company_id,
                'represent_id' => $request->represent_id,
            ])->pluck('manufacture_id');

            $result = $result->whereIn('id', $manufacture_ids);
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if ($request->status === 0 || $request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function checkVat($products) {
        $ids = [];
        foreach ($products as $p) {
            if (isset($p['product_id'])) array_push($ids, $p['product_id']);
        }
        $manufacture_ids = Product::whereIn('id', $ids)->pluck('manufacture_id')->toArray();
        $need_vat = Manufacture::whereIn('id', $manufacture_ids)->where('has_vat', true)->first();
        return $need_vat;
    }

    public function getConfigEmployee($type_employee) {
        $company_auth_id = auth()->user()->info->company_id;
        $employeeConfig = ManufactureConfigEmployee::query()->where([
            'company_id' => $company_auth_id,
            'manufacture_id' => $this->id,
        ])->first();

        if($type_employee == 'buyer') {
            return $employeeConfig->buyer ?? null;
        }

        if($type_employee == 'deputy') {
            return $employeeConfig->deputy ?? null;
        }

        if($type_employee == 'represent') {
            return $employeeConfig->represent ?? null;
        }

        return null;
    }

    public function getcheckExistsAttribute() {
        if(Manufacture::query()->where('name', $this->name)
            ->where('code', $this->code)
            ->exists()) return true;

        return false;
    }
}
