<?php

namespace App\Model\Sale;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class ServiceLevel extends Model
{

    protected $fillable = ['service_id', 'level_id', 'quota_work', 'key_word', 'order', 'cost_price', 'prime_cost', 'recipe_cost'];


    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function level()
    {
        return $this->belongsTo(Level::class, 'level_id', 'id');
    }




}
