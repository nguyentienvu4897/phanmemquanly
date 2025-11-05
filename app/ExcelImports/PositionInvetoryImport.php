<?php

namespace App\ExcelImports;

use App\Model\Common\DeliveryContractVehicle;
use App\Model\Common\DeliveryContractVehiclePayload;
use App\Model\Common\DeliveryContractVehiclePayloadRoad;
use App\Model\Common\Road;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehiclePayload;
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

class PositionInvetoryImport implements ToCollection, WithStartRow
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
        if($rows[0][0] != 'STT' || $rows[0][1] != 'Kho' || $rows[0][2] != 'Vị trí' || $rows[0][3] != 'Tên hàng'
            || $rows[0][4] != 'Mã hàng' || $rows[0][5] != 'ĐVT' || $rows[0][6] != 'Lô' || $rows[0][7] != 'Số lượng'
            || $rows[0][8] != 'SL thực kiểm' || $rows[0][9] != 'Ghi chú'
        ) {
            $this->invalidRows[] = [
                'type_error' => 'Cột không đúng thứ tự',
                'row' => null,
                'details' => 'Thứ tự đúng: STT - Kho - Vị trí - Tên hàng - Mã hàng - ĐVT - Lô - Số lượng - SL thực kiểm - Ghi chú ',
            ];

            return;
        }

        $rows->shift();

        $positionsArray = $rows->pluck(2)->filter(function ($val){
           return $val;
        });

        $data = [];
        foreach ($rows as $key => $row) {
            if($row[2]) {
                foreach ($positionsArray as $item) {
                    if($row[2] == $item) {
                        $data[$item] = [
                            'warehouse' => $row[1],
                            'position' => $row[2],
                        ];

                        $data[$item]['products'] = [];

                        $product = [
                            'product_name' => $row[3],
                            'product_code' => $row[4],
                            'product_unit' => $row[5],
                            'positions' => [
                                [
                                    'lot' => $row[6],
                                    'qty' => $row[7],
                                    'rel_qty' => $row[8],
                                ]
                            ]
                        ];
                        $data[$item]['products'][$row[4]] =  $product;

                    }
                }
            } else {
                $last = end($data);

                if($row[3]) {
                    $product = [
                        'product_name' => $row[3],
                        'product_code' => $row[4],
                        'product_unit' => $row[5],
                        'positions' => [
                            [
                                'lot' => $row[6],
                                'qty' => $row[7],
                                'rel_qty' => $row[8],
                            ]
                        ]
                    ];
                    $data[$last['position']]['products'][$row[4]] = $product;
                }

                if(! $row[3]) {
                    $last_product = end($data[$last['position']]['products']);
                    foreach ($data[$last['position']]['products'] as $product) {
                        if($product['product_code'] == $last_product['product_code']) {
                            $data[$last['position']]['products'][$last_product['product_code']]['positions'][] =   [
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
                $position = Position::query()->where('code', $item['position'])->first();
                if(! $position) {
                    $this->invalidRows[] = [
                        'type_error' => 'Vị trí không tồn tại',
                        'row' => $k + 1,
                        'details' => 'Không tìm thấy mã vị trí '.$item['position'],
                    ];

                    continue;
                }

                $position_inventory_item = PositionInventoryItem::query()->where([
                    'parent_id' => $this->object->id,
                    'position_id' => $position->id,
                ])->first();

                if(! $position_inventory_item) {
                    $this->invalidRows[] = [
                        'type_error' => 'Sai dữ liệu',
                        'row' => $k + 1,
                        'details' => 'Sai dữ liệu',
                    ];

                    continue;
                };

                foreach ($position_inventory_item->products as $position_inventory_item_product) {
                    foreach ($item['products'] as $product) {
                        $object_product = Product::query()->where('code', $product['product_code'])->first();
                        $is_base = $object_product->units[0]->is_base ?? 1;

                        if($position_inventory_item_product->code == $product['product_code']) {
                            foreach ($position_inventory_item_product->details as $detail) {
                                foreach ($product['positions'] as $position_detail) {
                                    if($position_detail['rel_qty'] && ! is_numeric($position_detail['rel_qty'])) {
                                        $this->invalidRows[] = [
                                            'type_error' => 'Sai kiểu dữ liệu',
                                            'row' => $k + 1,
                                            'details' => 'SL thực kiểm '.$position_detail['rel_qty'].' không phải dạng số',
                                        ];

                                        continue;
                                    }

                                    if($position_detail['rel_qty'] && ($position_detail['rel_qty'] % $is_base != 0)) {
                                        $this->invalidRows[] = [
                                            'type_error' => 'SL thực kiểm không đúng',
                                            'row' => $k + 1,
                                            'details' => 'SL thực kiểm phải là bội số của hệ số quy đổi, hàng hóa: ' .$object_product->name,
                                        ];

                                        continue;
                                    }

                                    if($detail['lot_number'] == $position_detail['lot']) {
                                        $detail->real_qty = $position_detail['rel_qty'];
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
