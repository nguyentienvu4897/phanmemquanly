<?php

namespace App\ExcelImports;

use App\Model\Common\DeliveryContractVehicle;
use App\Model\Common\DeliveryContractVehiclePayload;
use App\Model\Common\DeliveryContractVehiclePayloadRoad;
use App\Model\Common\Road;
use App\Model\Common\VehicleBrand;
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

class VehicleBrandImport implements ToCollection, WithStartRow
{
    protected $start_row = 2;

    protected $object;
    protected $invalidRows;

    function __construct()
    {
    }

    // import loại xe
    public function collection(Collection $rows)
    {
        try {
            foreach ($rows as $row) {
                $vehicleBrandName = trim($row[1]);
                // check neu tồn tại loại xe -> bỏ qua
                $exist = VehicleBrand::query()->where('name', $vehicleBrandName)->exists();
                if($exist) continue;

                $vehicleBrand = new VehicleBrand();
                $vehicleBrand->name = $vehicleBrandName;
                $vehicleBrand->vehicle_manufact_id = $row[2];
                $vehicleBrand->status = 1;
                $vehicleBrand->created_by = auth()->id();
                $vehicleBrand->updated_by = auth()->id();

                $vehicleBrand->save();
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
