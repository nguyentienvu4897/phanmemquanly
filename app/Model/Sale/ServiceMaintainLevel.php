<?php

namespace App\Model\Sale;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class ServiceMaintainLevel extends Model
{

    protected $fillable = ['service_maintain_id', 'level_id', 'note_maintenance_id', 'order'];

    public function level()
    {
        return $this->belongsTo(Level::class, 'level_id', 'id');
    }

    public function note() {
        return $this->belongsTo(NoteMaintenance::class, 'note_maintenance_id');
    }
}
