<?php
namespace App\Services\ProductInfo;

use App\Model\Product\Attribute;
use App\Model\Product\AttributeGroup;
use App\Model\Product\AttributeProductInfo;
use App\Model\Product\Barcode;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\ProductModel;
use App\Model\Product\Unit;
use App\Model\Product\Unittech;
use App\Model\ProductInfo\PIAttributeGroup;
use App\Model\ProductInfo\PIBarcode;
use App\Model\ProductInfo\PIBrand;
use App\Model\ProductInfo\PIGroup;
use App\Model\ProductInfo\PIManufacture;
use App\Model\ProductInfo\PIModel;
use App\Model\ProductInfo\PIOrigin;
use App\Model\ProductInfo\PIProductGroupClassify;
use App\Model\ProductInfo\PIUnit;
use App\Model\ProductInfo\PIUnittech;

class SyncCategoryInfoService {
    protected $typeCategory;
    protected $rows;

    public function __construct($typeCategory, $rows) {
        $this->typeCategory = $typeCategory;
        $this->rows = $rows;
    }

    public function sync() {
        $typeCategory = $this->typeCategory;
        $rows = $this->rows;
        $row_exists = [];
        $row_sync = [];
        $row_sync_qty = 0;

        if($typeCategory == 'origin') return $this->syncOrigins($rows, $row_exists, $row_sync_qty, $row_sync);
        if($typeCategory == 'brand') return $this->syncBrands($rows, $row_exists, $row_sync_qty, $row_sync);
        if($typeCategory == 'manufacture') return $this->syncManufactures($rows, $row_exists, $row_sync_qty, $row_sync);
        if($typeCategory == 'model') return $this->syncModels($rows, $row_exists, $row_sync_qty, $row_sync);
        if($typeCategory == 'group') return $this->syncGroups($rows, $row_exists, $row_sync_qty, $row_sync);
        if($typeCategory == 'barcode') return $this->syncBarcode($rows, $row_exists, $row_sync_qty, $row_sync);
        if($typeCategory == 'unit') return $this->syncUnit($rows, $row_exists, $row_sync_qty, $row_sync);

    }

    public function syncOrigins($rows, $row_exists, $row_sync_qty, $row_sync = null) {
        foreach ($rows as $row) {
            $origin = Origin::query()->where('name', $row['value'])->first();
            if($origin) {
                $row_exists[] = $origin->name;
            } else {
                $piOrigin = PIOrigin::query()->find($row['id']);

                $origin = new Origin();
                $origin->name = $piOrigin->name;
                $origin->position = $piOrigin->position;
                $origin->status = $piOrigin->status;
                $origin->save();
                $row_sync_qty += 1;

                $row_sync[] = $origin;
            }
        }

        return [$row_exists, $row_sync_qty, $row_sync];
    }

    public function syncBrands($rows, $row_exists, $row_sync_qty, $row_sync = null) {
        foreach ($rows as $row) {
            $brand = Brand::query()->where('name', $row['value'])
                ->where('code', $row['code'])
                ->first();
            if($brand) {
                $row_exists[] = $brand->name;
            } else {
                $piBrand = PIBrand::query()->find($row['id']);

                $brand = new Brand();

                $brand->name = $piBrand->name;
                $brand->code = $piBrand->code;
                $brand->position = $piBrand->position;
                $brand->company_id = $piBrand->company_id;
                $brand->status = $piBrand->status;
                $brand->created_by = $piBrand->created_by;

                $brand->save();
                $row_sync_qty += 1;

                $row_sync[] = $brand;
            }
        }

        return [$row_exists, $row_sync_qty, $row_sync];
    }

    public function syncManufactures($rows, $row_exists, $row_sync_qty, $row_sync = null) {
        foreach ($rows as $row) {
            $manufacture = Manufacture::query()->where('name', $row['value'])
                ->where('code', $row['code'])
                ->first();

            if($manufacture) {
                $row_exists[] = $manufacture->name;
            } else {
                $piManu = PIManufacture::query()->find($row['id']);

                $manufac = new Manufacture();
                $manufac->name = $piManu->name;
                $manufac->code = $piManu->code;
                $manufac->position = $piManu->position;
                $manufac->status = $piManu->status;
                $manufac->has_vat = $piManu->has_vat == 'true';
                $manufac->save();

                $manufac->syncCosts($piManu->costs);

                $row_sync_qty += 1;
                $row_sync[] = $manufac;
            }
        }

        return [$row_exists, $row_sync_qty, $row_sync];
    }

    public function syncModels($rows, $row_exists, $row_sync_qty, $row_sync = null) {
        foreach ($rows as $row) {
            $model = ProductModel::query()->where('name', $row['value'])
                ->first();

            if($model) {
                $row_exists[] = $model->name;
            } else {
                $piModel = PIModel::query()->find($row['id']);

                $model = new ProductModel();
                $model->name = $piModel->name;
                $model->status = 1;
                $model->save();

                $row_sync_qty += 1;

                $row_sync[] = $model;
            }
        }


        return [$row_exists, $row_sync_qty, $row_sync];
    }

    public function syncGroups($rows, $row_exists, $row_sync_qty, $row_sync = null) {
        foreach ($rows as $row) {
            $group = Group::query()->where('name', $row['value'])
                ->first();

            if($group) {
                $row_exists[] = $group->name;
            } else {
                $piGroup = PIGroup::query()->find($row['id']);
                $group = new Group();
                $group->name = $piGroup->name;
                $group->position = $piGroup->position;
                $group->status = $piGroup->status;
                $group->barcode_template_type = $piGroup->barcode_template_type ? $piGroup->barcode_template_type : 1;
                $group->ingredient = $piGroup->ingredient;
                $group->warning = $piGroup->warning;
                $group->user_manual = $piGroup->user_manual;
                $group->can_retail = $piGroup->can_retail == "true";
                $group->must_serial = $piGroup->must_serial == "true";
                $group->long_stock_days = $piGroup->long_stock_days;
                $group->rate_liquidation = $piGroup->rate_liquidation;
                $group->vat_percent = $piGroup->vat_percent ?: 10;

                $group->save();

                $row_sync_qty += 1;

                $row_sync[] = $group;

                foreach ($piGroup->classifies as $class) {
                    $classify = new ProductGroupClassify();
                    $classify->scope_id = $class->scope_id;
                    $classify->chapter_id = $class->chapter_id;
                    $classify->job_group_id = $class->job_group_id;
                    $classify->job_cluster_id = $class->job_cluster_id;
                    $classify->group_id = $group->id;

                    $classify->save();
                }

                $unittech_ids = [];
                foreach ($piGroup->group_attributes as $pi_group_attribute) {
                    $attribute = Attribute::query()->where('name', $pi_group_attribute->name)->first();
                    // chưa có attr => đồng bộ
                    if(!$attribute) {
                        $attribute = new Attribute();
                        $attribute->name = $pi_group_attribute->name;
                        $attribute->status = $pi_group_attribute->status;
                        $attribute->is_filter = 0;

                        $attribute->save();
                    }

                    $pi_attribute_groups = new AttributeGroup();
                    $pi_attribute_groups->group_id = $group->id;
                    $pi_attribute_groups->attribute_id = $attribute->id;
                    $pi_attribute_groups->created_by = auth()->id();

                    $pi_attribute_groups->save();

                    $unittech_ids[] = AttributeProductInfo::query()->where('attribute_id', $pi_group_attribute->id)->pluck('unittech_id')->toArray();
                }

                foreach (array_unique(array_merge(...$unittech_ids)) as $unittech_id) {
                    $unittech_info = PIUnittech::query()->find($unittech_id);
                    $unittech = Unittech::query()->where('name', $unittech_info->name)->first();

                    if(! $unittech) {
                        $unittech = new Unittech();
                        $unittech->name = $unittech_info->name;
                        $unittech->note = $unittech_info->note;
                        $unittech->created_by = $unittech_info->created_by;

                        $unittech->save();
                    }
                }
            }
        }

        return [$row_exists, $row_sync_qty, $row_sync];
    }

    public function syncBarcode($rows, $row_exists, $row_sync_qty, $row_sync = null) {
        foreach ($rows as $row) {
            $barcode = Barcode::query()->where('name', $row['value'])->first();
            if($barcode) {
                $row_exists[] = $barcode->name;
            } else {
                $piBarcode = PIBarcode::query()->find($row['id']);

                $manu = Manufacture::query()->where('name', $piBarcode->manufacture->name)
                    ->where('code', $piBarcode->manufacture->code)
                    ->first();

                if(! $manu) {
                    $manu = new Manufacture();
                    $manu->name = $piBarcode->manufacture->name;
                    $manu->code = $piBarcode->manufacture->code;
                    $manu->position = $piBarcode->manufacture->position;
                    $manu->status = $piBarcode->manufacture->status;
                    $manu->has_vat = $piBarcode->manufacture->has_vat == 'true';

                    $manu->save();

                    $manu->syncCosts($piBarcode->manufacture->costs);
                }


                $barcode = new Barcode();
                $barcode->name = $piBarcode->name;
                $barcode->manufacture_id = $manu->id;
                $barcode->status = 1;
                $barcode->save();

                $barcode->save();

                $row_sync[] = $barcode;
                $row_sync_qty += 1;
            }
        }

        return [$row_exists, $row_sync_qty, $row_sync];
    }

    public function syncUnit($rows, $row_exists, $row_sync_qty, $row_sync = null) {
        foreach ($rows as $row) {
            $unit = Unit::query()->where('name', $row['value'])->first();
            if($unit) {
                $row_exists[] = $unit->name;
            } else {
                $unitInfo = PIUnit::query()->where('id', $row['id'])->first();
                $unit = new Unit();
                $unit->name = $unitInfo->name;
                $unit->english_name = $unitInfo->english_name;
                $unit->position = $unitInfo->position;
                $unit->status = $unitInfo->status;
                $unit->can_be_base = $unitInfo->can_be_base;
                $unit->created_by = auth()->user()->id;
                $unit->save();

                $row_sync_qty += 1;

                $row_sync[] = $unit;
            }
        }

        return [$row_exists, $row_sync_qty, $row_sync];
    }

    public function syncUnit2($rows) {
        foreach ($rows as $row) {
            $unit = Unit::query()->where('name', $row['value'])->first();
            if($unit) {
            } else {
                $unitInfo = PIUnit::query()->where('id', $row['id'])->first();
                $unit = new Unit();
                $unit->name = $unitInfo->name;
                $unit->english_name = $unitInfo->english_name;
                $unit->position = $unitInfo->position;
                $unit->status = $unitInfo->status;
                $unit->can_be_base = $unitInfo->can_be_base;
                $unit->created_by = auth()->id();

                $unit->save();
            }
        }
    }
}
