<?php

namespace App\Model\Common;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Sale\Supplier;

class Vehicle extends BaseModel
{
    public CONST TAI_XE_NGOAI = 1;
    public CONST TAI_XE_CONG_TY = 2;

    public function category ()
    {
        return $this->belongsTo('App\Model\Common\VehicleCategory','vehicle_category_id','id');
    }

    public function payload ()
    {
        return $this->belongsTo('App\Model\Common\VehiclePayload','vehicle_payload_id','id');
    }

    public function manufact ()
    {
        return $this->belongsTo('App\Model\Common\VehicleManufact','vehicle_manufact_id','id');
    }

    public function brand ()
    {
        return $this->belongsTo('App\Model\Common\VehicleBrand','vehicle_brand_id','id');
    }

    public function model ()
    {
        return $this->belongsTo('App\Model\Common\VehicleModel','vehicle_model_id','id');
    }

    public function fuel ()
    {
        return $this->belongsTo('App\Model\Common\Fuel','fuel_id','id');
    }

    public function license_plate ()
    {
        return $this->belongsTo('App\Model\Common\LicensePlate','license_plate_id','id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier','owner','id');
    }

    public function company() {
        return $this->belongsTo('App\Model\Common\Company','company_id','id');
    }

    public function drivers () {
        return $this->belongsToMany('App\Model\Common\Drive', 'App\Model\Common\VehicleDriver', 'vehicle_id', 'driver_id');
    }

    public function company_drivers () {
        return $this->belongsToMany('App\Model\Common\EmployeeInfo', 'App\Model\Common\VehicleCompanyDriver', 'vehicle_id', 'info_id');
    }

    public function vehicle_company_drivers() {
        return $this->hasMany('App\Model\Common\VehicleCompanyDriver', 'vehicle_id', 'id');
    }

    public function vehicle_drivers() {
        return $this->hasMany('App\Model\Common\VehicleDriver', 'vehicle_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'vehicle_drivers',
                'vehicle_company_drivers',
            ])->firstOrFail();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'drivers' => function($q) {
                $q->select(['drives.id', 'drives.name']);
            },
            'company_drivers' => function($q) {
                $q->select(['employee_infos.id', 'employee_infos.fullname']);
            },
        ])->where('status', 1);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->license_plate)) {
            $plates = LicensePlate::where('name', 'like', '%'.$request->license_plate.'%')->pluck('id')->toArray();
            $result = $result->whereIn('license_plate_id', $plates);
        }

        if (!empty($request->owner)) {
            $result = $result->where(function($q) use ($request) {
               $companies = Company::where('name', 'like', '%'.$request->owner.'%')->pluck('id')->toArray();
               $suppliers = Supplier::where('fullname', 'like', '%'.$request->owner.'%')->pluck('id')->toArray();
               $q->whereIn('owner', $suppliers)->orWhereIn('company_id', $companies);
            });
        }

        if (!empty($request->payload)) {
            $result = $result->where('vehicle_payload_id', $request->payload);
        }

        if (!empty($request->manufact)) {
            $result = $result->where('vehicle_manufact_id', $request->manufact);
        }

        if (!empty($request->brand)) {
            $result = $result->where('vehicle_brand_id', $request->brand);
        }

        if (!empty($request->model)) {
            $result = $result->where('vehicle_model_id', $request->model);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getDriverNamesAttribute() {
        $names = [];
        if ($this->driver_type == self::TAI_XE_NGOAI) {
            foreach($this->drivers as $d) {
                array_push($names, $d->name);
            }
        } else {
            foreach($this->company_drivers as $d) {
                array_push($names, $d->fullname);
            }
        }
        return implode(", ", $names);
    }

    public static function getWithDrivers() {

        return self::select(['id', 'driver_type', 'license_plate_id', 'is_tanphat', 'owner', 'vehicle_category_id', 'vehicle_payload_id', 'fuel_id'])
            ->with([
                'drivers' => function($q) {
                    $q->select(['drives.id', 'drives.name', 'drives.phone']);
                },
                'company_drivers' => function($q) {
                    $q->select(['employee_infos.id', 'employee_infos.fullname as name', 'employee_infos.telephone as phone']);
                },
                'license_plate',
                'payload',
                'supplier' => function($q) {
                    $q->select(['id', 'code']);
                },
                'fuel'
            ])
            ->where('status', 1)
            ->get();
    }

    public static function getForSelect() {
        // lấy các xe có trong bảng giá hiệu lực
//        $vehiclePayloads = PriceListValidDelivery::getVehiclePayload();
//        $vehicle_ids = [];
//
//        foreach ($vehiclePayloads as $vehiclePayload) {
//            foreach ($vehiclePayload['payloads'] as $payload) {
//                $vehicle = Vehicle::query()->where('status', 1)
//                    ->where([
//                        'vehicle_category_id' => $vehiclePayload['vehicle_category_id'],
//                        'vehicle_payload_id' => $payload['vehicle_payload_id'],
//                    ])->first();
//                if($vehicle) $vehicle_ids[] = $vehicle;
//            }
//        }

        $now = Carbon::now()->format('Y-m-d');
        $priceList = PriceListValidDelivery::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        $deliveryContract = null;

        if($priceList) {
            $deliveryContract = DeliveryContract::query()
                ->where('status', 1)
                ->where('price_list_valid_id', $priceList->id)->get();
        }
        //
        return self::select(['id', 'license_plate_id', 'is_tanphat', 'owner', 'company_id', 'vehicle_payload_id', 'vehicle_category_id', 'driver_type', 'fuel_id'])
            ->with([
                'license_plate',
                'payload',
                'supplier',
                'drivers' => function($q) {
                    $q->select(['drives.id', 'drives.name', 'drives.phone']);
                },
                'company_drivers' => function($q) {
                    $q->select(['employee_infos.id', 'employee_infos.fullname as name', 'employee_infos.telephone as phone']);
                },
                'fuel'
            ])
            ->where('status', 1)
            ->where(function ($q) use ($deliveryContract) {
                $q->where('is_tanphat', 1);
                if($deliveryContract) {
                    $q->orWhereIn('owner', $deliveryContract->pluck('supplier_id')->toArray());
                }
            })
            ->get();
    }

    public static function getRoads($id, $warehouse_id) {
        $vehicle = self::findOrFail($id);
        if ($vehicle->is_tanphat) {
            $delivery_ids = TanPhatDeliveryHasWarehouse::where('warehouse_id', $warehouse_id)->pluck('tan_phat_delivery_id')->toArray();
            $delivery = TanPhatDelivery::where('company_id', $vehicle->company_id)->whereIn('id', $delivery_ids)->first();

            if (!$delivery) return [];
            $road_ids = TanPhatDeliveryVehiclePayloadRoad::where('tan_phat_delivery_id', $delivery->id)
                ->where('vehicle_category_id', $vehicle->vehicle_category_id)
                ->where('vehicle_payload_id', $vehicle->vehicle_payload_id)
                ->pluck('road_id')->toArray();
        } else {
            $contract_ids = DeliveryContractHasWarehouse::where('warehouse_id', $warehouse_id)->pluck('delivery_contract_id')->toArray();
            $delivery_contract = DeliveryContract::active()->where('supplier_id', $vehicle->owner)->whereIn('id', $contract_ids)->pluck('id')->toArray();

            if (!$delivery_contract) return [];
            $road_ids = FinalDeliveryContractVehiclePayloadRoad::whereIn('delivery_contract_id', $delivery_contract)
                ->where('vehicle_category_id', $vehicle->vehicle_category_id)
                ->where('vehicle_payload_id', $vehicle->vehicle_payload_id)
                ->pluck('road_id')->toArray();

        }
        return Road::whereIn('id', $road_ids)->get();
    }

    public static function getRoadInfo($vehicle_id, $warehouse_id, $road_id) {
        $vehicle = self::findOrFail($vehicle_id);
        if ($vehicle->is_tanphat) {
//            $delivery_ids = TanPhatDeliveryHasWarehouse::where('warehouse_id', $warehouse_id)->pluck('tan_phat_delivery_id')->toArray();
            $delivery = TanPhatDelivery::where('company_id', $vehicle->company_id)->first();
            if (!$delivery) return false;
            $road_info = TanPhatDeliveryVehiclePayloadRoad::where('tan_phat_delivery_id', $delivery->id)
                ->where('vehicle_category_id', $vehicle->vehicle_category_id)
                ->where('vehicle_payload_id', $vehicle->vehicle_payload_id)
                ->where('road_id', $road_id)
                ->first();
            if (!$road_info) return false;
            $data = [
                'is_tanphat' => true,
                'km' => $road_info->km,
                'road_cost' => $road_info->road_cost,
                'bribery_cost' => $road_info->parent->bribery_cost,
                'driver_salary' => $road_info->parent->driver_salary,
                'fuel' => $road_info->parent->fuel,
                'fuel_price' => $vehicle->fuel->price,
                'depreciation' => $road_info->parent->depreciation,
            ];
            return $data;
        } else {
            $contract_ids = DeliveryContractHasWarehouse::where('warehouse_id', $warehouse_id)->pluck('delivery_contract_id')->toArray();
            $delivery_contract_ids = DeliveryContract::active()->where('supplier_id', $vehicle->owner)->whereIn('id', $contract_ids)->pluck('id')->toArray();
            if (!$delivery_contract_ids) return false;
            $road_info = FinalDeliveryContractVehiclePayloadRoad::whereIn('delivery_contract_id', $delivery_contract_ids)
                ->where('vehicle_category_id', $vehicle->vehicle_category_id)
                ->where('vehicle_payload_id', $vehicle->vehicle_payload_id)
                ->where('road_id', $road_id)
                ->first();
            if (!$road_info) return false;
            $delivery_contract = DeliveryContract::query()->find($road_info->delivery_contract_id);
            $data = [
                'is_tanphat' => false,
                'km' => $road_info->km,
                'cost' => $road_info->cost,
                'min_extra_km' => $delivery_contract->final_min_extra_km,
                'extra_price' => $road_info->extra_price
            ];
            return $data;
        }
    }
}
