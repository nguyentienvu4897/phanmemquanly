<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Schema;

/**
 * @property-read Employee $employee_create
 * @property-read Employee $employee_update
 */
class BaseModel extends Model
{
    public static function boot()
    {
        parent::boot();
        self::creating(function($model){
            if (Auth::user() && !$model->created_by && Schema::hasColumn($model->getTable(), 'created_by')) $model->created_by = Auth::id();
            if (Auth::user() && Schema::hasColumn($model->getTable(), 'updated_by')) $model->updated_by = Auth::id();
        });

        self::saving(function($model){
            if (Auth::user() && Schema::hasColumn($model->getTable(), 'updated_by')) $model->updated_by = Auth::id();
        });
    }

    /**
     * @return BelongsTo
     */
    public function employee_create()
    {
        return $this->belongsTo('App\Employee', 'created_by', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function employee_update()
    {
        return $this->belongsTo('App\Employee', 'updated_by', 'id');
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getEmployeeAttribute($value)
    {
        if ($this->employee_update) {
            return $this->employee_update;
        }
        return $this->employee_create;
    }

    /**
     * @param $value
     * @return string
     */
    public function getLastUpdatedAttribute($value)
    {
        return $this->updated_at ? $this->updated_at->format("d/m/Y") : $this->created_at->format("d/m/Y");
    }
}
