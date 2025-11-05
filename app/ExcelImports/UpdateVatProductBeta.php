<?php

namespace App\ExcelImports;

use App\Model\Common\DeliveryContractVehicle;
use App\Model\Common\DeliveryContractVehiclePayload;
use App\Model\Common\DeliveryContractVehiclePayloadRoad;
use App\Model\Common\Road;
use App\Model\Common\VehicleBrand;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehicleModel;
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

class UpdateVatProductBeta implements ToCollection, WithStartRow
{
    protected $start_row = 2;

    protected $object;
    protected $invalidRows;

    function __construct()
    {
    }

    public function collection(Collection $rows)
    {
        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                $product_code = trim($row[2]);
                $product = Product::query()->where('code', $product_code)->first();
                if(! $product) continue;

                $product->hs_code = trim($row[3]);
                $product->import_tax = ($row[4]);
                $product->vat_percent = ($row[6]);
                $product->save();
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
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
