<?php

namespace App\Services\PriceListValidDelivery;

use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Company;
use App\Model\Common\DeliveryCostSummaryQuotationVehicle;
use App\Model\Common\DeliveryCostSummaryQuotationVehiclePayload;
use App\Model\Common\DeliveryCostSummaryQuotationVehiclePayloadRoad;
use App\Model\Common\DeliveryQuotation;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\PriceListValidDeliveryVehicle;
use App\Model\Common\PriceListValidDeliveryVehiclePayload;
use App\Model\Common\PriceListValidDeliveryVehiclePayloadRoad;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PriceListValidDeliveryService
{
    public function create($object, $data) {
        $vehicle_ids = array_unique(DeliveryCostSummaryQuotationVehicle::query()
            ->where('delivery_cost_summary_id', $object->id)
            ->pluck('vehicle_category_id')->toArray());

        $deliveryQuotation = DeliveryQuotation::query()->find($object->base_quotation->id);

        $priceListValidDelivery = new PriceListValidDelivery();
        $priceListValidDelivery->code = randomString(5);
        $priceListValidDelivery->company_id = auth()->user()->info->company_id;
        $priceListValidDelivery->date_valid_to = $deliveryQuotation->date_valid_to;
        $priceListValidDelivery->date_valid_from = $deliveryQuotation->date_valid_from;
        $priceListValidDelivery->km_actual = $deliveryQuotation->km_actual;

        $priceListValidDelivery->save();

        $priceListValidDelivery->generateCode();

        // insert bang PriceListValidDeliveryVehicle
        foreach ($vehicle_ids as $vehicle_id) {
            $priceListValidDeliveryVehicle = new PriceListValidDeliveryVehicle();
            $priceListValidDeliveryVehicle->price_list_valid_delivery_id = $priceListValidDelivery->id;
            $priceListValidDeliveryVehicle->vehicle_category_id = $vehicle_id;

            $priceListValidDeliveryVehicle->save();
        }


        foreach ($data['vehicles'] as $item) {
            foreach ($item['payloads'] as $payload) {
                $deliveryCostSummaryVehiclePayload = DeliveryCostSummaryQuotationVehiclePayload::query()->find($payload['id']);
                $deliveryCostSummaryVehicle = DeliveryCostSummaryQuotationVehicle::query()->find($deliveryCostSummaryVehiclePayload->parent_id);

                $priceListValidDeliveryVehicle = PriceListValidDeliveryVehicle::query()
                    ->where(['price_list_valid_delivery_id' => $priceListValidDelivery->id,
                            'vehicle_category_id' => $deliveryCostSummaryVehicle->vehicle_category_id])->first();

                $priceListValidDeliveryVehiclePayload = new PriceListValidDeliveryVehiclePayload();
                $priceListValidDeliveryVehiclePayload->price_list_valid_delivery_vehicle_id = $priceListValidDeliveryVehicle->id;
                $priceListValidDeliveryVehiclePayload->vehicle_payload_id = $deliveryCostSummaryVehiclePayload->vehicle_payload_id;
                $priceListValidDeliveryVehiclePayload->extra_price = $payload['approve_extra_price'];

                $priceListValidDeliveryVehiclePayload->save();

                foreach ($payload['roads'] as $road) {
                    $deliveryCostSummaryVehiclePayloadRoad = DeliveryCostSummaryQuotationVehiclePayloadRoad::query()->find($road['id']);
                    $priceListValidDeliveryVehiclePayloadRoad = new PriceListValidDeliveryVehiclePayloadRoad();
                    $priceListValidDeliveryVehiclePayloadRoad->price_list_valid_delivery_vehicle_payload_id = $priceListValidDeliveryVehiclePayload->id;
                    $priceListValidDeliveryVehiclePayloadRoad->road_id = $deliveryCostSummaryVehiclePayloadRoad->road_id;
                    $priceListValidDeliveryVehiclePayloadRoad->km = $deliveryCostSummaryVehiclePayloadRoad->km;
                    $priceListValidDeliveryVehiclePayloadRoad->cost = $road['approve_cost'];

                    $priceListValidDeliveryVehiclePayloadRoad->save();
                }


            }
        }

        return $priceListValidDelivery;
    }

    public function update($priceListValid, $object, $data)
    {
        ini_set('max_execution_time', 900);

        $base_roads_price_lists = $priceListValid->vehicles[0]['payloads'][0]['roads'];

        // thêm mới các tuyến xe bên tổng hợp vào bảng giá
        foreach ($data['vehicles'] as $item) {

            foreach ($item['payloads'] as $payload) {
                $deliveryCostSummaryVehiclePayload = DeliveryCostSummaryQuotationVehiclePayload::query()->find($payload['id']);
                $deliveryCostSummaryVehicle = DeliveryCostSummaryQuotationVehicle::query()->find($deliveryCostSummaryVehiclePayload->parent_id);

                $priceListValidDeliveryVehicle = PriceListValidDeliveryVehicle::query()
                    ->where(['price_list_valid_delivery_id' => $priceListValid->id,
                        'vehicle_category_id' => $deliveryCostSummaryVehicle->vehicle_category_id])->first();

                // trường hợp bảng giá không có xe
                if(! $priceListValidDeliveryVehicle) {
                    $priceListValidDeliveryVehicle = new PriceListValidDeliveryVehicle();
                    $priceListValidDeliveryVehicle->price_list_valid_delivery_id = $priceListValid->id;
                    $priceListValidDeliveryVehicle->vehicle_category_id = $deliveryCostSummaryVehicle->vehicle_category_id;

                    $priceListValidDeliveryVehicle->save();
                }

                $priceListValidDeliveryVehiclePayload = PriceListValidDeliveryVehiclePayload::query()
                    ->where(['price_list_valid_delivery_vehicle_id' => $priceListValidDeliveryVehicle->id,
                        'vehicle_payload_id' => $deliveryCostSummaryVehiclePayload->vehicle_payload_id
                    ])->first();

                // trường hợp bảng giá có xe không có trọng tải
                $dataRoadDelete = [];
                if(! $priceListValidDeliveryVehiclePayload) {
                    $priceListValidDeliveryVehiclePayload = new PriceListValidDeliveryVehiclePayload();
                    $priceListValidDeliveryVehiclePayload->price_list_valid_delivery_vehicle_id = $priceListValidDeliveryVehicle->id;
                    $priceListValidDeliveryVehiclePayload->vehicle_payload_id = $deliveryCostSummaryVehiclePayload->vehicle_payload_id;
                    $priceListValidDeliveryVehiclePayload->extra_price = $payload['approve_extra_price'];

                    $priceListValidDeliveryVehiclePayload->save();

                   $base_roads_price_lists = $priceListValid->vehicles[0]['payloads'][0]['roads'];

                    foreach ($payload['roads'] as $road) {
                        if(in_array($road['road_id'],$base_roads_price_lists->pluck('road_id')->toArray())) {
                            $dataRoadDelete[] = $road['road_id'];
                        }
                    }

                    $base_roads_price_lists = $priceListValid->vehicles[0]['payloads'][0]['roads']->filter(function ($item) use ($dataRoadDelete) {
                        return !in_array($item->road_id, $dataRoadDelete);
                    });

                } else {
                    // th đã có xe đã có trọng tải, lấy ra road_id của trọng tải này
                    $priceListValidDeliveryVehiclePayload->extra_price = $payload['approve_extra_price'];
                    $priceListValidDeliveryVehiclePayload->save();

                    $road_ids = PriceListValidDeliveryVehiclePayloadRoad::query()
                        ->where('price_list_valid_delivery_vehicle_payload_id', $priceListValidDeliveryVehiclePayload->id)
                        ->pluck('road_id')->toArray();

                    $base_roads_price_lists = $priceListValid->vehicles[0]['payloads'][0]['roads']->filter(function ($item) use ($road_ids) {
                        return !in_array($item->road_id, $road_ids);
                    });

                    foreach ($payload['roads'] as $road) {
                        // đã có xe, trọng tải này. check xem có tuyến này không.nếu có thì xóa
                       if(in_array($road['road_id'],$road_ids )) {
                           $dataRoadDelete[] = $road['road_id'];
                       }
                    }
                }

                // xóa trong bảng price_valid_road những tuyến có trọng tải này và tuyến đường này
                DB::table('price_list_valid_delivery_vehicle_payload_roads')
                    ->where('price_list_valid_delivery_vehicle_payload_id', $priceListValidDeliveryVehiclePayload->id)
                    ->whereIn('road_id', $dataRoadDelete)->delete();

                $dataRoadInsert = [];

                foreach ($payload['roads'] as $road) {
                    $dataRoadInsert[] = [
                        'price_list_valid_delivery_vehicle_payload_id' => $priceListValidDeliveryVehiclePayload->id,
                        'road_id' => $road['road_id'],
                        'km' => $road['km'],
                        'cost' => $road['approve_cost'],
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }

                $base_roads_price_list_arrays = [];
                // những trọng tải mới thì nó mới cần, còn ví dụ thằng 1.4 tấn nó đã có 5 tuyến sẵn
                foreach ($base_roads_price_lists as $base_roads_price_list) {
                    $base_roads_price_list_arrays[] = [
                        'price_list_valid_delivery_vehicle_payload_id' => $priceListValidDeliveryVehiclePayload->id,
                        'road_id' => $base_roads_price_list->road_id,
                        'km' => $base_roads_price_list->km,
                        'cost' => 0,
                        'created_by' => auth()->id(),
                        'updated_by' => auth()->id(),
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }

                $dataRoadInsert = array_merge($dataRoadInsert, $base_roads_price_list_arrays);

                // insert tuyến đường cho trọng tải
                DB::table('price_list_valid_delivery_vehicle_payload_roads')->insert($dataRoadInsert);
            }

        }

        // cập nhật các tuyến xe, trọng tải trong bảng giá để nó có thêm tuyến đường mới
        $base_roads = $data['vehicles'][0]['payloads'][0]['roads'];
        foreach ($base_roads as $base_road) {
            // 1 bảng giá có nhiều xe, 1 xe có nhiều trọng tải
            foreach ($priceListValid->vehicles as $priceListVehicle) {
                $dataRoadInsert1 = [];
                foreach ($priceListVehicle->payloads as $priceListPayload) {
                    $check = PriceListValidDeliveryVehiclePayloadRoad::query()->where([
                        'price_list_valid_delivery_vehicle_payload_id' => $priceListPayload->id,
                        'road_id' => $base_road['road_id'],
                    ])->exists();
                    if(! $check) {
                        $dataRoadInsert1[] = [
                            'price_list_valid_delivery_vehicle_payload_id'=> $priceListPayload->id,
                            'road_id'=> $base_road['road_id'],
                            'km'=> $base_road['km'],
                            'cost'=> 0,
                            'created_by' => auth()->id(),
                            'updated_by' => auth()->id(),
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ];
                    }
                }

                if(count($dataRoadInsert1)) {
                    // insert tuyến đường cho trọng tải
                    DB::table('price_list_valid_delivery_vehicle_payload_roads')->insert($dataRoadInsert1);
                }

            }
        }

        // update tuyen duong

    }

    public function getDataPrint($request, $data) {
        $result['CHI_TIET'] = $this->getTable($data);

        $result['NGAY_HIEU_LUC_TU'] = Carbon::parse($data->date_valid_from)->format('d/m/Y');
        $result['NGAY_HIEU_LUC_DEN'] = Carbon::parse($data->date_valid_to)->format('d/m/Y');
        $result['CONG_TY_AP_DUNG'] = Company::query()->find($data->company_id)->name;
        $result['KM_VUOT_TROI'] = $data->km_actual;

        return $result;
    }

    public function getTable($data)
    {
        $data = $data->toArray();

        $table = '';
        $roads = PriceListValidDelivery::getRoads($data['id']);

        $table = $roads->map(function ($road) {
            return '<tr>' .
                '<td style="text-align: left; border: 1px solid black">' . $road['name'] . '</td>' .
                '<td style="text-align: center; border: 1px solid black">' . number_format($road['km']) . '</td>' .
                $this->processPayloads($road['payloads']) .
                '</tr>';
        })->implode('');

        $theadVehicle = '';
        $theadPayload = '';
        $theadGiacuocvuottroi = '';

        $payloads = array_map(function ($item) {
            return $item['payloads'];
        }, $data['vehicles']);

        $payloads = array_merge(...$payloads);

        foreach ($data['vehicles'] as $vehicle) {
            $theadVehicle .= '<td style="text-align: center; width: 60px; border: 1px solid black" colspan="'.count($vehicle['payloads']).'"><b>'.$vehicle['vehicle']['name'].'</b></td>';
        }

        foreach ($payloads as $payload) {
            $theadPayload .= '<td style="text-align: center; width: 60px; border: 1px solid black"><b>'.$payload['payload']['name'].'</b></td>';
            $theadGiacuocvuottroi .= '<td style="text-align: center; width: 60px; border: 1px solid black"><b>'.formatCurrency($payload['extra_price']).'</b></td>';
        }


        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black" rowspan="2"><b>Tuyến đường</b></td>
                <td style="text-align: center; width: 60px; border: 1px solid black" rowspan="2"><b>Số km</b></td>
                '.$theadVehicle.'
            </tr>

            <tr>
                '.$theadPayload.'
            </tr>

            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>Giá cược vượt trội</b></td>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>-</b></td>
                '.$theadGiacuocvuottroi.'
            </tr>
            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    function processPayloads($payloads) {
        return collect($payloads)->map(function ($payloadRoad) {
            return '<td style="text-align: center; border: 1px solid black">' . formatCurrency($payloadRoad['cost']) . '</td>';
        })->implode('');
    }
}
