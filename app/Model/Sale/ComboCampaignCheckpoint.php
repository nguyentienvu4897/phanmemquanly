<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;

class ComboCampaignCheckpoint extends Model
{

    public static function boot() {
        parent::boot();

        static::deleting(function($object) { // before delete() method call this
            $object->groups->map(function ($object) {
                $object->delete();
            });
        });
    }

    public function groups() {
        return $this->hasMany(ComboCampaignCheckpointGroup::class, 'parent_id', 'id');
    }

    public function syncGroups($groups) {
        foreach($groups as $group) {
            $g = new ComboCampaignCheckpointGroup();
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
