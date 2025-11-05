<?php

namespace App;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Auth;

class BasePivot extends Pivot
{
    public static function boot()
    {
        parent::boot();

        static::creating(function ($item)  {
            if (Auth::user()) {
                $item->created_by = Auth::user()->id;
                $item->updated_by = Auth::user()->id;
            }
        });

        // static::saving(function ($item)  {
        //     if (Auth::user()) $item->updated_by = Auth::user()->id;
        // });
    }

    public function employee_create ()
    {
        return $this->belongsTo('App\Employee','created_by','id');
    }

    public function employee_update ()
    {
        return $this->belongsTo('App\Employee','updated_by','id');
    }

    public function getEmployeeAttribute($value)
    {
        if ($this->employee_update) return $this->employee_update;
        return $this->employee_create;
    }
}
