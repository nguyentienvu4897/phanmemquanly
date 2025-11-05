<?php

namespace App\Model\ProductInfo;
use App\BaseModel;
use App\Model\Product\Barcode;
use App\Product;
use App\Model\Product\TmpProduct;
use App\ProductInfo;

class PIBarcode extends BaseModel
{
    protected $table = 'pi_barcodes';

    public static function boot() {
        parent::boot();

        self::saving(function($model){
            $model->name = mb_strtoupper($model->name, "UTF-8");
        });
    }

    public function canDelete() {
        $count = ProductInfo::where('barcode_id', $this->id)->count();
        if ($count > 0) return false;

        return true;
    }

    public function manufacture() {
        return $this->belongsTo( PIManufacture::class, 'manufacture_id', 'id' );
    }

    public static function searchByFilter($request) {
        $barcodes = self::select([
            'id',
            'created_at',
            'name',
            'created_by',
            'updated_by',
            'updated_at',
            'status',
            'manufacture_id'
        ])->with([
            'employee_create'=> withInfo(),
            'employee_update'=> withInfo(),
            'manufacture'
        ])->where('status', '!=', 0);

        if (!empty($request->name)) {
            $barcodes = $barcodes->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->manufacture)) {
            $barcodes = $barcodes->where('manufacture_id', '=', $request->manufacture);
        }

        // Order
        if (empty($request->get('order'))) {
            $barcodes = $barcodes->orderBy('created_at', 'DESC');
        }

        return $barcodes;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'manufacture_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function getcheckExistsAttribute() {
        if(Barcode::query()->where('name', $this->name)
            ->exists()) return true;

        return false;
    }
}
