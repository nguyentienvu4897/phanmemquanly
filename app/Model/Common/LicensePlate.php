<?php
namespace App\Model\Common;
use App\BaseModel;

class LicensePlate extends BaseModel
{
    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function getForSelectTanPhat() {
        $licensePlateVehicleTanPhat = Vehicle::query()->where('is_tanphat', 1)->pluck('license_plate_id')->toArray();
        $licensePlates = LicensePlate::query()->whereIn('id', $licensePlateVehicleTanPhat)->get();

        return $licensePlates;
    }
}
