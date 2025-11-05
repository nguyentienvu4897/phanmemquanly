<?php

namespace App\Model\Product;

use App\BaseProduct;

class TmpProduct extends BaseProduct
{
    protected $fillable = [
        'status', 'product_type', 'code', 'name', 'guarantee', 'guarantee_type', 'brand_id', 'date_delete', 'product_cate',
        'manufacture_id', 'origin_id', 'unit_id', 'group_id', 'cost_price', 'avatar', 'product_attributes', 'norm', 'created_by', 'updated_by'
    ];

    public function attributes ()
    {
        return $this->hasMany('App\Model\Product\TmpAttributeProduct','product_id','id');
    }

    public function product_galleries() {
        return $this->hasMany('App\Model\Product\TmpProductGallery','product_id','id');
    }

    public function product() {
        return $this->hasOne('App\Product', 'tmp_product_id', 'id');
    }

    public function categories() {
        return $this->belongsToMany('App\Model\Product\Category', 'tmp_product_categories', 'product_id', 'category_id' );
    }

    public function suppliers() {
        return $this->belongsToMany('App\Model\Sale\Supplier', 'App\Model\Product\TmpProductSupplier', 'product_id', 'supplier_id' );
    }

    public function barcodes() {
        return $this->belongsToMany('App\Model\Product\Barcode', 'App\Model\Product\TmpProductBarcode', 'product_id', 'barcode_id' );
    }

    public function units() {
        return $this->hasMany('App\Model\Product\TmpProductUnit', 'product_id', 'id');
    }

    public function videos ()
    {
        return $this->hasMany('App\Model\Product\TmpProductVideo','product_id','id');
    }

    public function approver() {
        return $this->belongsTo( 'App\Employee', 'approver_id', 'id' );
    }

    public function getImageAttribute($value) {
        if ($this->avatar) {
            return pathinfo($this->avatar, PATHINFO_DIRNAME)."/".pathinfo($this->avatar, PATHINFO_FILENAME)."-thumbnail.".pathinfo($this->avatar, PATHINFO_EXTENSION);
        } else {
            return '/images/noimage.png';
        }
    }

    public function getAttributeProductAttribute($value)
    {
        return TmpAttributeProduct::select('attributes.name as attribute_name', 'unitteches.name as unittech_name', 'tmp_attribute_products.value')
            ->join('attributes', 'tmp_attribute_products.attribute_id', '=', 'attributes.id')
            ->join('unitteches', 'tmp_attribute_products.unittech_id', '=', 'unitteches.id')
            ->where('tmp_attribute_products.product_id', $this->id)
            ->get();
    }

    public function getBaseProductUnitAttribute() {
        $product_unit = TmpProductUnit::where('product_id', $this->id)->where('is_base', true)->firstOrFail();
        return $product_unit;
    }

    public function getBaseUnitAttribute() {
        return $this->base_product_unit->unit;
    }

    public function getDataAttribute($value)
    {
        $object = [
            'id' => $this->id,
            'tmp_product_id' => $this->id,
            'attribute_products' => $this->attribute_product,
            'extend_attributes' => $this->product_attributes,
            'avatar' => $this->image,
            'product_name' => $this->name,
            'model' => $this->model,
            'units' => $this->units_info,
            'brand' => $this->brand,
            'origin' => $this->origin,
            'group' => $this->group->name,
            'product_galleries' => $this->product_galleries,
            'full_avatar' => $this->avatar
        ];
        return $object;
    }

    public function getUnitsInfoAttribute() {
        return TmpProductUnit::leftJoin('units', 'tmp_product_units.unit_id', '=', 'units.id')
            ->where('product_id', $this->id)
            ->orderBy('tmp_product_units.is_base', 'DESC')
            ->orderBy('tmp_product_units.unit_coefficient', 'ASC')
            ->select(['tmp_product_units.*', 'units.name'])
            ->with(['prices'])
            ->get();
    }

    public function getFancyGalleryAttribute($value) {
        $result = '';
        if ($this->avatar) $avatar = getThumbnail($this->avatar);
        else $avatar = '/images/noimage.png';
        $result = $result.'<a class="fancybox" data-fancybox="gallery" href="'.($this->avatar ? $this->avatar : $avatar).'">
                            <img src="'.$avatar.'" class="fancybox" data-fancybox="gallery" style="width: 50px"/>
                            </a>';
        foreach($this->product_galleries as $gallery) {
            $result = $result.'<a class="fancybox" data-fancybox="gallery" href="'.$gallery->url.'"></a>';
        }
        return $result;
    }

    public function validUnits($units) {

        $ids = array_filter(array_map(function($val) {
            return isset($val['unit_id']) ? $val['unit_id'] : null;
        }, $units));
        $exists = TmpProductUnit::whereIn('unit_id', $ids)->where('product_id', $this->id)->get();
        return count($exists) == count($this->units);
    }

    public function syncVideos($videos) {
        if ($videos != null) {
            $exists = array_filter(array_map("getId", $videos));
            TmpProductVideo::where('product_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($videos as $item) {
                $video = null;
                if (isset($item['id'])) {
                    $video = TmpProductVideo::find($item['id']);
                }
                if (!$video) $video = new TmpProductVideo();

                $video->name = isset($item['name']) ? $item['name'] : "";
                $video->url = isset($item['url']) ? $item['url'] : "";
                $video->position = 1;
                $video->status = 1;
                $video->product_id = $this->id;

                $video->save();
            }
        }
    }

    public static function searchByFilter($filter) {
        $select = ['id', 'avatar', 'name', 'model_id', 'product_type', 'group_id', 'brand_id', 'updated_by', 'origin_id', 'manufacture_id', 'status', 'code', 'norm', 'created_by', 'approver_id', 'created_at', 'comment'];
        $relation = ['group', 'brand', 'origin', 'manufacture', 'attributes', 'employee_create', 'model', 'approver'];
        $products = TmpProduct::where('status', '!=', -1)->select($select)->with($relation);

        if (!empty($filter->name)) {
            $products = $products->where('name', 'like', '%'.$filter->name.'%');
        }

        if (!empty($filter->model_id)) {
            $products = $products->whereHas('model', function ($q) use ($filter) {
                $q->where('product_models.name', 'like', '%'.$filter->model_id.'%');
            });
        }

        if (!empty($filter->brand_id)) {
            $products = $products->where('brand_id', '=', $filter->brand_id);
        }

        if (!empty($filter->product_type)) {
            $products = $products->where('product_type', '=', $filter->product_type);
        }

        if (!empty($filter->group_id)) {
            $products = $products->where('group_id', '=', $filter->group_id);
        }

        if (!empty($filter->origin_id)) {
            $products = $products->where('origin_id', '=', $filter->origin_id);
        }

        if (!empty($filter->manufacture_id)) {
            $products = $products->where('manufacture_id', '=', $filter->manufacture_id);
        }

        if (!empty($filter->code)) {
            $products = $products->where('code', 'like', '%'.$filter->code.'%');
        }

        if (!empty($filter->created_by)) {
            $products = $products->where('created_by', $filter->created_by);
        }

        if (!empty($filter->approver)) {
            $products = $products->where('approver_id', $filter->approver);
        }

        if ($filter->status === 0 || $filter->status === '0' || !empty($filter->status)) {
            $products = $products->where('status', $filter->status);
        }

        if (empty($filter->get('order'))) {
            $products = $products->orderBy('created_at', 'DESC');
        }

        return $products;
    }

	public static function getUnitCoefficient($product_id, $unit_id) {
        $product_unit = TmpProductUnit::where('product_id', $product_id)
            ->where('unit_id', $unit_id)
            ->select(['unit_coefficient'])
            ->firstOrFail();
        return $product_unit->unit_coefficient;
    }

	public static function getPriceByUnitAndType($product_id, $unit_id, $type) {
        $unit = TmpProductUnit::where('product_id', $product_id);
        if ($unit_id) $unit = $unit->where('unit_id', $unit_id);
        else $unit = $unit->where('is_base', true);
        $unit = $unit->firstOrFail();
        $type = $type ? $type : 1;
        $price = TmpProductUnitPrice::where('tmp_product_unit_id', $unit->id)
            ->where('price_type_id', $type)
            ->firstOrFail();
        return $price;
    }
}
