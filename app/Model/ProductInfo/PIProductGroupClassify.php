<?php

namespace App\Model\ProductInfo;
use Illuminate\Database\Eloquent\Model;

class PIProductGroupClassify extends Model
{
    protected $table = 'pi_product_group_classifies';

    public static function boot() {
        parent::boot();

        self::saved(function($model){

        });
    }

    public static function getForSelect() {
        return self::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
    }
}
