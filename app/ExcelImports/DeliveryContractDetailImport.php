<?php
namespace App\ExcelImports;

use App\Model\Common\DeliveryContractVehicle;
use App\Model\Common\DeliveryContractVehiclePayload;
use App\Model\Common\DeliveryContractVehiclePayloadRoad;
use App\Model\Common\Road;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehiclePayload;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use League\Flysystem\Exception;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;

class DeliveryContractDetailImport implements ToCollection, WithStartRow
{
    protected $start_row = 3;

    protected $excel;
    protected $deliveryContract;
    protected $vehicles;
    protected $invalidRows;

    function __construct($deliveryContract, $vehicles) {
        $this->deliveryContract = $deliveryContract;
        $this->vehicles = $vehicles;
    }

    public function collection(Collection $rows)
    {
        if($rows[0][0] != 'Giá cước vượt trội') {
            $this->invalidRows[] = [
                'type_error' => 'Cột không đúng thứ tự',
                'row' => 3,
                'details' => 'Thiếu cột "Giá cước vượt trội"',
            ];

            return;
        }

        if(count($rows) > 151) {
            $this->invalidRows[] = [
                'type_error' => 'Giới hạn dữ liệu',
                'row' => null,
                'details' => 'Tuyến đường nhập tối đa 150 bản ghi',
            ];

            return;
        }

        $data = [];
        foreach ($rows as $row) {
            $data[$row[0]] = [
                'road' => $row[0],
                'km' => $row[1],
                'vehicles' => []
            ];
            $key = 2;
            foreach ($this->vehicles as $vehicle => $tonnage) {
                $v = [
                    'vehicle' => $vehicle,
                    'tonnage' => []
                ];
                foreach ($tonnage as $t) {
                    $item = [
                        'tonnage' => $t,
                        'price' => $row[$key]
                    ];
                    $key += 1;
                    $v['tonnage'][] = $item;
                }
                $data[$row[0]]['vehicles'][$vehicle] = $v;
            }
        }


        $deliveryContract = $this->deliveryContract;

        // mảng xe và trọng tải
        $vehicles = $this->vehicles;

        $data = array_values($data);

        $dataRoads = array_filter($data, function ($i) {
            return $i != 0;
        }, ARRAY_FILTER_USE_KEY);


        foreach ($dataRoads as $keyRoad => $dataRoad) {
            $roadName = trim($dataRoad['road']);
            $road = Road::query()->where('name', 'like', '%' .$roadName . '%')->first();
            if(! $road) {
                $this->invalidRows[] = [
                    'type_error' => 'Tuyến đường không tồn tại',
                    'row' => $keyRoad + 3,
                    'details' =>'Tuyến đường '.'"'. $roadName .'"'. ' không tồn tại trong cơ sở dữ liệu',
                ];
            }
        }

        try{
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');

            // xóa trong bảng delivery_contract_vehicle_payloads
            foreach ($deliveryContract->vehicles as $vehicle) {
                foreach ($vehicle->payloads as $vehicleR) {
                    // xóa trong bảng delivery_contract_vehicle_payload_roads
                    $vehicleR->roads()->delete();
                }
                $vehicle->payloads()->delete();
            }

            // xóa trong bảng delivery_contract_vehicles
            $deliveryContract->vehicles()->delete();

            DB::statement('SET FOREIGN_KEY_CHECKS = 1');

            $vehicles_name = array_keys($vehicles);

            foreach ($vehicles_name as $vehicle) {
                $vehicleCategory = VehicleCategory::query()->where('name', trim($vehicle) )->first();

                if($vehicleCategory) {
                    $deliveryContractVehicle = new DeliveryContractVehicle();
                    $deliveryContractVehicle->parent_id =  $deliveryContract->id;
                    $deliveryContractVehicle->vehicle_category_id =  $vehicleCategory->id;
                    $deliveryContractVehicle->save();

                    // mảng data 0 giá cước vượt trội
                    foreach ($data[0]['vehicles'] as $keyEx => $deliveryPayloadExtraPrice) {
                        if($keyEx == $vehicle) {
                            foreach ($deliveryPayloadExtraPrice['tonnage'] as $keyTonnage => $tonnage) {
                                if($tonnage['tonnage']) {
                                    $tonnageName = trim($tonnage['tonnage']);
                                    $vehiclePayload = VehiclePayload::query()->where('name', 'like', $tonnageName . '%')->first();

                                    if(! $vehiclePayload) {
                                        $this->invalidRows[] = [
                                            'type_error' => 'Trọng tải không tồn tại',
                                            'row' => 2,
                                            'details' => 'Trọng tải '."$tonnageName". ' không tồn tại trong cơ sở dữ liệu',
                                        ];
                                        continue;
                                    }
                                    $tonnagePrice = $tonnage['price'] ? str_replace(',', '', $tonnage['price']) : 0;

                                    if(! is_numeric($tonnagePrice)) {
                                        $this->invalidRows[] = [
                                            'type_error' => 'Số tiền không đúng định dạng',
                                            'row' => 3,
                                            'details' => 'Số tiền '."$tonnagePrice". ' không đúng định dạng',
                                        ];
                                    }

                                    $deliveryContractVehiclePayload = new DeliveryContractVehiclePayload();
                                    $deliveryContractVehiclePayload->parent_id = $deliveryContractVehicle->id;
                                    $deliveryContractVehiclePayload->delivery_contract_id = $deliveryContract->id;
                                    $deliveryContractVehiclePayload->vehicle_payload_id = $vehiclePayload->id;
                                    $deliveryContractVehiclePayload->extra_price = $tonnagePrice;
                                    $deliveryContractVehiclePayload->save();
                                }


                            }
                        }
                    }

                    foreach ($deliveryContractVehicle->payloads as $payload) {
                        foreach ($dataRoads as $keyRoad => $dataRoad) {

                            $roadName = trim($dataRoad['road']);

                            $road = Road::query()->where('name', 'like', '%' .$roadName . '%')->first();

                            if(! $road) {
                                continue;
                            }

                            foreach ($dataRoad['vehicles'] as $keyRoadVehicle => $dataRoadVehicle) {
                                if($keyRoadVehicle == $vehicle) {
                                    foreach ($dataRoadVehicle['tonnage'] as $tonnageDataRoad) {
                                        if($payload->vehicle_payload->name == trim($tonnageDataRoad['tonnage'])) {
                                            $tonnagePayloadRoadName = trim($tonnageDataRoad['tonnage']);
                                            $vehiclePayload = VehiclePayload::query()->where('name', 'like', '%' .$tonnagePayloadRoadName . '%')->first();
                                            $tonnagePayloadRoadPrice = $tonnageDataRoad['price'] ? str_replace(',', '', $tonnageDataRoad['price']) : 0;

                                            $deliveryContractVehiclePayloadRoad = new DeliveryContractVehiclePayloadRoad();
                                            $deliveryContractVehiclePayloadRoad->parent_id = $payload->id;
                                            $deliveryContractVehiclePayloadRoad->delivery_contract_id = $deliveryContract->id;
                                            $deliveryContractVehiclePayloadRoad->road_id = $road->id;
                                            $deliveryContractVehiclePayloadRoad->km = trim($dataRoad['km']);
                                            $deliveryContractVehiclePayloadRoad->cost = $tonnagePayloadRoadPrice;
                                            $deliveryContractVehiclePayloadRoad->vehicle_category_id = $vehicleCategory->id;
                                            $deliveryContractVehiclePayloadRoad->vehicle_payload_id = $vehiclePayload->id;
                                            $deliveryContractVehiclePayloadRoad->save();
                                        }


                                    }
                                }
                            }

                        }
                    }
                } else {
                    $this->invalidRows[] = [
                        'type_error' => 'Xe không tồn tại',
                        'row' => 1,
                        'details' => $vehicle. ' không tồn tại trong cơ sở dữ liệu',
                    ];
                }

            }

        } catch (Exception $exception) {
            dd($exception->getMessage());
        }
    }

    public function startRow(): int
    {
        return $this->start_row;
    }

    public function getInvalidRows() {
        return $this->invalidRows;
    }
}
