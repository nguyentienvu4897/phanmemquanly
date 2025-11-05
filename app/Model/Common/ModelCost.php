<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ModelCost
 * @package App\Model\Common
 */
class ModelCost extends Model
{

    public function model()
    {
        return $this->morphTo();
    }
}
