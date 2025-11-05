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

class VehicleModelImport implements ToCollection, WithStartRow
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
                $vehicleModelName = trim($row[1]);
                $vehicleBrandName = trim($row[5]);

                $brand = VehicleBrand::query()->where('name', $vehicleBrandName)->first();
                // check nếu ko tồn tại loại xe -> bỏ qua
                if(! $brand) continue;

                // check neu tồn tại model xe -> bỏ qua (nếu tên model là a, hãng b, loại c, )
                $model = VehicleModel::query()->where('name', $vehicleModelName)->first();

                if($model && ($model->vehicle_brand_id == $brand->id) && ($model->vehicle_manufact_id == $row[2])) {
                    continue;
                }

                $vehicleMode = new VehicleModel();
                $vehicleMode->name = $vehicleModelName;
                $vehicleMode->vehicle_manufact_id = $row[2];
                $vehicleMode->vehicle_brand_id = $brand->id;
                $vehicleMode->status = 1;
                $vehicleMode->created_by = auth()->id();
                $vehicleMode->updated_by = auth()->id();

                $vehicleMode->save();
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
