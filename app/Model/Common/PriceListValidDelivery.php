<?php

namespace App\Model\Common;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pagination\LengthAwarePaginator;

class PriceListValidDelivery extends BaseModel
{
    protected $fillable = ['id', 'code', 'company_id', 'date_valid_to', 'date_valid_from', 'km_actual', 'created_by','updated_by'];

    public function vehicles() {
        return $this->hasMany(PriceListValidDeliveryVehicle::class,'price_list_valid_delivery_id');
    }

    public function quotations() {
        return $this->hasMany(PriceListValidDeliveryQuotation::class,'price_list_valid_delivery_id');
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "BGHLVC-".generateCode(5, $this->id);
        $this->save();
    }

    public static function getRoads1($id)
    {
        // 1 xe có nhiều payload, 1 payload nhiều road
        // 6 payload, 1 payload lại có 3 roads
        $object = self::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('id', $id)->first();
        $roads = collect();
        foreach ($object->vehicles as $vehicle) {
            foreach ($vehicle->payloads as $payload) {
                $roads->push($payload->roads);
            }
        }

        $roads_ids = $roads->flatten()->pluck('road_id')->unique()->toArray();

        $roads = Road::query()->whereIn('id', $roads_ids)->get();

        $roads = $roads->map(function ($road) use ($object) {
            // mảng các payloads
            $payloads = collect();
            foreach ($object->vehicles as $vehicle) {
                foreach ($vehicle->payloads as $payload) {
                    foreach ($payload->roads as $r) {
                        if($r->road_id == $road->id) {
                            $payloads->push($r);
                        }
                    }

                }
            }

            $road->payloads = $payloads;

            return $road;
        });

        return $roads;
    }

    public static function getRoads($id)
    {
        // 1 xe có nhiều payload, 1 payload nhiều road
        // 6 payload, 1 payload lại có 3 roads
        $object = self::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('id', $id)->first();

        $base_roads = $object->vehicles[0]['payloads'][0]['roads'];
        $base_payloads = collect();

        foreach ($object->vehicles as $vehicle) {
           foreach ($vehicle->payloads as $payload) {
               $base_payloads->push($payload);
           }
        }

        $roads_ids = $base_roads->flatten()->pluck('road_id')->unique()->toArray();

        $roads1 = PriceListValidDelivery::query()
            ->from('price_list_valid_deliveries as p')
            ->select('v.id as v_id','v.vehicle_category_id', 'vp.id as vp_id', 'vp.vehicle_payload_id as vehicle_payload_id',
                'vpr.cost','vpr.km','vpr.road_id'
            )
            ->join('price_list_valid_delivery_vehicles as v', 'v.price_list_valid_delivery_id',
                'p.id')
            ->join('price_list_valid_delivery_vehicle_payloads as vp', 'vp.price_list_valid_delivery_vehicle_id',
                'v.id')
            ->join('price_list_valid_delivery_vehicle_payload_roads as vpr', 'vpr.price_list_valid_delivery_vehicle_payload_id', 'vp.id')
            ->where('p.id', $id)->get();


        $roads = Road::query()->whereIn('id', $roads_ids)->get();
        $roads1 = $roads1->groupBy('vehicle_category_id')->flatten();


        $roadMap = $base_payloads->flatMap(function ($base_payload) use ($roads1) {
            return $roads1->filter(function ($item) use ($base_payload) {
                return $item->vehicle_payload_id == $base_payload->vehicle_payload_id
                    && $base_payload->price_list_valid_delivery_vehicle_id == $item->v_id;
            });
        });

        $roadMap = $roadMap->groupBy('road_id');

        $roads->each(function ($road) use ($roadMap) {
            $matchingRoad = $roadMap->get($road->id);

            if ($matchingRoad) {
                $road['payloads'] = $matchingRoad;
            }
        });

        return $roads;

    }

    // lấy dòng xe có trong bảng giá đang có hiệu lực
    public static function getVehicleCategory() {
        $now = Carbon::now()->format('Y-m-d');
        $priceList = self::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        if(! $priceList) return [];

        $vehicleCategoryIds = $priceList->vehicles->pluck('vehicle_category_id')->toArray();

        return VehicleCategory::query()->whereIn('id', $vehicleCategoryIds)->get();
    }

    // lấy tải trọng xe của dòng xe có trong bảng giá đang có hiệu lực
    public static function getVehiclePayloads($vehicleCategoryId) {
        $now = Carbon::now()->format('Y-m-d');
        $priceList = self::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        if(! $priceList) {
            $priceList = PriceListValidDelivery::query()->where('company_id', auth()->user()->info->company_id)->latest()->first();
        }

        $priceListVehicleIds = $priceList->vehicles()->where('vehicle_category_id', $vehicleCategoryId)
            ->pluck('id')->toArray();
        $priceListVehiclePayloadsIds = PriceListValidDeliveryVehiclePayload::query()->whereIn('price_list_valid_delivery_vehicle_id', $priceListVehicleIds)
            ->pluck('vehicle_payload_id')->toArray();

        return VehiclePayload::query()->whereIn('id', $priceListVehiclePayloadsIds)->get();
    }

    // lấy tuyến đường có trong bảng giá đang có hiệu lực
    public static function getRoadsValid() {
        $now = Carbon::now()->format('Y-m-d');
        $object = self::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();
        $roads = collect();

        if($object) {
            foreach ($object->vehicles as $vehicle) {
                foreach ($vehicle->payloads as $payload) {
                    $roads->push($payload->roads);
                }
            }

            $roads_ids = $roads->flatten()->pluck('road_id')->unique()->toArray();

            return Road::query()->whereIn('id', $roads_ids)->get();
        }

        return collect();
    }

    // lấy tải trọng xe có trong bảng giá đang có hiệu lực
    public static function getAllVehiclePayloads() {
        $now = Carbon::now()->format('Y-m-d');
        $priceList = self::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        $payloads = collect();
        foreach ($priceList->vehicles as $vehicle) {
            foreach ($vehicle->payloads as $payload) {
                $payloads->push($payload);
            }
        }

        $payload_ids = $payloads->flatten()->pluck('vehicle_payload_id')->unique()->toArray();

        return VehiclePayload::query()->whereIn('id', $payload_ids)->get();
    }

    // lấy loại xe và trọng tải tương ứng trong bảng giá hiêu lực
    public static function getVehiclePayload() {
        $now = Carbon::now()->format('Y-m-d');
        $priceList = self::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();

        $payloads = collect();
        foreach ($priceList->vehicles as $vehicle) {
            foreach ($vehicle->payloads as $payload) {
                $v = $vehicle->vehicle_category_id;
                $payloads->push(['vehicle_category_id' => $v, 'vehicle_payload_id' => $payload->vehicle_payload_id]);
            }
        }

        return $payloads->groupBy('vehicle_category_id')->map(function ($ve) {
            $a = [];
            foreach ($ve as $v) {
                array_push($a, $v);
            }
            return [
                'vehicle_category_id' => $ve[0]['vehicle_category_id'],
                'payloads' => $a
            ];
        });
    }
}
