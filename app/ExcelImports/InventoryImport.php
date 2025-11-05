<?php

namespace App\ExcelImports;

use App\Model\Common\DeliveryContractVehicle;
use App\Model\Common\DeliveryContractVehiclePayload;
use App\Model\Common\DeliveryContractVehiclePayloadRoad;
use App\Model\Common\Road;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehiclePayload;
use App\Model\Warehouse\InventoryProduct;
use App\Model\Warehouse\InventoryProductPosition;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PositionInventoryItem;
use App\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use League\Flysystem\Exception;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;

class InventoryImport implements ToCollection, WithStartRow
{
    protected $start_row = 6;

    protected $object;
    protected $invalidRows;

    function __construct($object)
    {
        $this->object = $object;
    }

    public function collection(Collection $rows)
    {
        if($rows[0][0] != 'STT' || $rows[0][1] != 'Tên hàng hóa' || $rows[0][2] != 'Mã hàng hóa' || $rows[0][3] != 'ĐVT'
            || $rows[0][4] != 'Kho' || $rows[0][5] != 'Vị trí' || $rows[0][6] != 'Lô' || $rows[0][7] != 'Số lượng'
            || $rows[0][8] != 'SL thực tế' || $rows[0][9] != 'Ghi chú'
        ) {
            $this->invalidRows[] = [
                'type_error' => 'Cột không đúng thứ tự',
                'row' => null,
                'details' => 'Thứ tự đúng: STT - Tên hàng hóa - Mã hàng hóa - ĐVT - Kho - Vị trí - Lô - Số lượng - SL thực tế - Ghi chú ',
            ];

            return;
        }

        $rows->shift();

        $productsArray = $rows->pluck(2)->filter(function ($val){
            return $val;
        });

        $data = [];
        foreach ($rows as $key => $row) {
            if($row[2]) {
                foreach ($productsArray as $item) {
                    if($row[2] == $item) {
                        $data[$item] = [
                            'product_code' => $row[2],
                        ];

                        $data[$item]['positions'] = [];

                        $position = [
                            'position' => $row[5],
                            'lots' => [
                                [
                                    'lot' => $row[6],
                                    'qty' => $row[7],
                                    'rel_qty' => $row[8],
                                ]
                            ]
                        ];

                        $data[$item]['positions'][$row[5]] = $position;

                    }
                }
            } else {
                $last = end($data);

                if($row[5]) {
                    $position = [
                        'position' => $row[5],
                        'lots' => [
                            [
                                'lot' => $row[6],
                                'qty' => $row[7],
                                'rel_qty' => $row[8],
                            ]
                        ]
                    ];

                    $data[$last['product_code']]['positions'][$row[5]] = $position;
                }

                if(! $row[5]) {
                    $last_position = end($data[$last['product_code']]['positions']);
                    foreach ($data[$last['product_code']]['positions'] as $position) {
                        if($position['position'] == $last_position['position']) {
                            $data[$last['product_code']]['positions'][$last_position['position']]['lots'][] =   [
                                'lot' => $row[6],
                                'qty' => $row[7],
                                'rel_qty' => $row[8],
                            ];
                        }
                    }
                }

            }

        }

        $data = array_values($data);

        try {
            foreach ($data as $k => $item) {
                $product = Product::query()->where('code', $item['product_code'])->first();
                if(! $product) {
                    $this->invalidRows[] = [
                        'type_error' => 'Hàng hóa không tồn tại',
                        'row' => $k + 1,
                        'details' => 'Không tìm thấy hàng hóa '.$item['product_code'],
                    ];

                    continue;
                }

                $inventory_product = InventoryProduct::query()->where([
                    'parent_id' => $this->object->id,
                    'product_id' => $product->id,
                ])->first();

                foreach ($inventory_product->positions as $inventory_product_positions) {
                    foreach ($item['positions'] as $position) {
                        $object_product = Product::query()->where('code', $item['product_code'])->first();
                        $is_base = $object_product->units[0]->is_base ?? 1;

                        if($inventory_product_positions->position_code == $position['position']) {
                            foreach ($inventory_product_positions->details as $detail) {

                                foreach ($position['lots'] as $lot_detail) {
                                    if($lot_detail['rel_qty'] && ! is_numeric($lot_detail['rel_qty'])) {
                                        $this->invalidRows[] = [
                                            'type_error' => 'Sai kiểu dữ liệu',
                                            'row' => $k + 1,
                                            'details' => 'SL thực kiểm '.$lot_detail['rel_qty'].' không phải dạng số',
                                        ];

                                        continue;
                                    }

                                    if($lot_detail['rel_qty'] && ($lot_detail['rel_qty'] % $is_base != 0)) {
                                        $this->invalidRows[] = [
                                            'type_error' => 'SL thực kiểm không đúng',
                                            'row' => $k + 1,
                                            'details' => 'SL thực kiểm phải là bội số của hệ số quy đổi, hàng hóa: ' .$object_product->name,
                                        ];

                                        continue;
                                    }

                                    if($detail['lot_number'] == $lot_detail['lot']) {
                                        $detail->real_qty = $lot_detail['rel_qty'];
                                        $detail->save();

                                    }
                                }
                            }
                        }
                    }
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

    public function getInvalidRows()
    {
        return $this->invalidRows;
    }
}
