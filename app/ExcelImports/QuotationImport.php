<?php
namespace App\ExcelImports;

use App\Exceptions\QuotationImportException;
use App\Model\Common\DeliveryCostSummaryQuotationVehiclePayload;
use App\Model\Common\DeliveryCostSummaryQuotationVehiclePayloadRoad;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class QuotationImport implements ToCollection
{
    protected $delivery_cost_summary_id;
    protected $quotation;
    protected $base_roads;
    protected $vehicles_name = [];
    protected $vehicles_payloads = [];
    protected $rows_insert = [];
    protected $rows_vehicle_payload = [];
    public $rows_error = [];

    function __construct($delivery_cost_summary_id, $quotation, $base_roads) {
        $this->delivery_cost_summary_id = $delivery_cost_summary_id;
        $this->quotation = $quotation;
        $this->base_roads = $base_roads;
        $vehicles = $quotation->vehicles;
        foreach ($vehicles as $vehicle) {
            $this->vehicles_name[$vehicle->id] = $vehicle->vehicle_category->name;
            foreach ($vehicle->payloads as $payload) {
                $this->vehicles_payloads[$payload->id] = $payload->vehicle_payload->name;
                $this->rows_insert[] = [
                    'parent_id' => $payload->id,
                    'delivery_cost_summary_id' => $this->delivery_cost_summary_id,
                    'vehicle_category_id' => $vehicle->vehicle_category_id,
                    'vehicle_payload_id' => $payload->vehicle_payload_id,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];

                $this->rows_vehicle_payload[] = [
                    'parent_id' => $vehicle->id,
                    'delivery_cost_summary_id' => $this->delivery_cost_summary_id,
                    'vehicle_payload_id' => $payload->vehicle_payload_id
                ];
            }
        }
    }

    public function collection(Collection $rows)
    {
        $vehicles_name = $rows[7]->filter(function ($value, $key) {
            return $key >= 2 && $value;
        });


        if (array_values($this->vehicles_name) !== array_values($vehicles_name->toArray())) {
            $errors = [
                'type' => 'vehicles_name',
                'data' => [
                    [
                        'line' => 8,
                        'message' => 'Thứ tự sai, thứ tự đúng là: ' . implode(array_values($this->vehicles_name), ', '),
                        'data' => implode(array_values($vehicles_name->toArray()), ', ')
                    ]
                ]
            ];
            throw new QuotationImportException('Thứ tự các phương tiện không đúng.', $errors);
        }

        $vehicles_payloads = $rows[8]->filter(function ($value, $key) {
            return $key >= 2 && $value;
        });


        if (array_values($this->vehicles_payloads) !== array_values($vehicles_payloads->toArray())) {
            $errors = [
                'type' => 'vehicles_name',
                'data' => [
                    [
                        'line' => 8,
                        'message' => 'Thứ tự sai, thứ tự đúng là: ' . implode(array_values($this->vehicles_payloads), ','),
                        'data' => implode(array_values($vehicles_payloads->toArray()), ', ')
                    ]
                ]
            ];
            throw new QuotationImportException('Thứ tự trọng tải của các phương tiện không đúng.', $errors);
        }

        $total = count($rows);

        $records = [];

        // cập nhật extra_price
        $row_extra_price = $rows[9];
        foreach ($this->rows_vehicle_payload as $key => $row_update) {
            DeliveryCostSummaryQuotationVehiclePayload::query()
                ->where($row_update)
                ->update([
                    'extra_price' =>  $row_extra_price[$key+2] ?: 0
                ]);
        }

        // số tuyến đường
        $countRoad = 0;
        $roadsImport = [];
        for ($i = 10; $i < $total; $i ++) {
            $row = $rows[$i];
            if($row[0]) {
                $countRoad += 1;
                $roadsImport[] = $row[0];
            }
        }

        $roadError = [];
        // số base road
        if(count($this->base_roads) != $countRoad) {
            foreach ($this->base_roads as $key => $base_road) {
                if(!in_array($key, $roadsImport)) {
                    $roadError[] = $key;
                }
            }

            if(count($roadError)) {
                $roadError = implode(' ,', $roadError);

                $this->rows_error[] = [
                    'message' => 'Tuyến đường không khớp với báo giá cơ bản',
                    'data' => $roadError
                ];

                $errors = [
                    'type' => 'vehicles_payload_roads',
                    'data' =>   $this->rows_error
                ];

                throw new QuotationImportException('Định dạng dữ liệu không đúng, vui lòng kiểm tra lại.', $errors);
            }

        }


        // lưu bảng ghi vào bảng playload_roads
        for ($i = 10; $i < $total; $i ++) {
            $row = $rows[$i];
            if ($this->containsOnlyNull($row->toArray())) continue;
            $row[0] = trim($row[0]);
            if (isset($this->base_roads[$row[0]])) {
                if (!preg_match('/^[0-9]+$/', $row[1])) {
                    $this->rows_error[] = [
                        'line' => $i + 1,
                        'message' => 'Số km không đúng định dạng số.',
                        'data' => $row[1]
                    ];
                }
                $road_id = $this->base_roads[$row[0]];
                foreach ($this->rows_insert as $key => $row_insert) {
                    if (!preg_match('/^[0-9]+$/', $row[$key+2])) {
                        $this->rows_error[] = [
                            'line' => $i + 1,
                            'message' => 'Số tiền không đúng định dạng.',
                            'data' => $row[$key+2]
                        ];
                    } else {
                        $row_insert['road_id'] = $road_id;
                        $row_insert['km'] = $row[1];
                        $row_insert['cost'] = $row[$key+2] ?: 0;
                        $records[] = $row_insert;
                    }
                }

            } else {
                $this->rows_error[] = [
                    'line' => $i + 1,
                    'message' => $row[0] ? 'Tuyến đường không đúng.' : 'Không có tên tuyên đường.',
                    'data' => $row[0]
                ];
            }
        }

        if ($this->rows_error) {
            $errors = [
                'type' => 'vehicles_payload_roads',
                'data' => $this->rows_error
            ];
            throw new QuotationImportException('Định dạng dữ liệu không đúng, vui lòng kiểm tra lại.', $errors);
        }

        $chunks = array_chunk($records, 300);
        foreach ($chunks as $chunk) {
            DeliveryCostSummaryQuotationVehiclePayloadRoad::insert($chunk);
        }
    }

    /**
     * @param $input
     * @return bool
     */
    function containsOnlyNull($input)
    {
        return empty(array_filter($input, function ($a) { return $a !== null;}));
    }
}
