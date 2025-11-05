<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Models\Permission as _Permission;

class Permission extends _Permission
{
//    use BusinessUnitTrait;
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    /**
     * A permission can be applied to roles.
     */
    public function roles(): BelongsToMany
    {
        $current_company = session('current_company');
        if ($current_company) {
            return $this->belongsToMany(
                config('permission.models.role'),
                config('permission.table_names.role_has_permissions'),
                'permission_id',
                'role_id'
            )->where('company_id', $current_company->id);
        } else {
            return $this->belongsToMany(
                config('permission.models.role'),
                config('permission.table_names.role_has_permissions'),
                'permission_id',
                'role_id'
            );
        }
    }
}
