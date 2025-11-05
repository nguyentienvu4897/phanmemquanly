<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;

class PromoCampaignProductCheckpoint extends Model
{
    public function groups() {
        return $this->hasMany('App\Model\Sale\PromoCampaignProductCheckpointGroup', 'parent_id', 'id');
    }

    public function syncGroups($groups) {
        foreach($groups as $group) {
            $g = new PromoCampaignProductCheckpointGroup();
            $g->parent_id = $this->id;
            $g->save();
            $g->syncOptions($group['options']);
        }
    }

    public function selfRemove() {
        foreach($this->groups as $g) {
            $g->selfRemove();
        }
        $this->delete();
    }
}
