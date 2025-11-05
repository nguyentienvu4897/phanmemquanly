<?php

namespace App\Model\Product;
use Illuminate\Database\Eloquent\Model;

class ProductGroupClassify extends Model
{
    public static function boot() {
        parent::boot();

        self::saved(function($model){

        });
    }

    public static function getForSelect() {
        return self::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
    }
}
