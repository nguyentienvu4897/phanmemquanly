<?php

namespace App\Model\Sale;

use App\Model\Common\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ImplementDepartment extends Model
{
    /**
     * @return HasMany
     */
    public function employees() {
        return $this->hasMany(ImplementEmployee::class);
    }

    /**
     * @return BelongsTo
     */
    public function department() {
        return $this->belongsTo(Department::class);
    }
}
