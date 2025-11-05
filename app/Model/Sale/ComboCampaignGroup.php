<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;

class ComboCampaignGroup extends Model
{
    public function parent () {
        return $this->belongsTo(ComboCampaign::class, 'parent_id', 'id');
    }

    public function combo_campaign() {
        return $this->hasMany(ComboCampaign::class, 'combo_campaign_id', 'id');
    }
}
