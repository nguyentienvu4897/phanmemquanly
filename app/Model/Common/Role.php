<?php

namespace App\Model\Common;

use App\BusinessUnit\BusinessUnitTrait;
use Spatie\Permission\Models\Role as BaseRole;
use Auth;

class Role extends BaseRole
{
//    use BusinessUnitTrait;
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    public static function boot()
    {
        parent::boot();

        self::creating(function($model){
            if (Auth::user()) $model->created_by = Auth::user()->id;
        });

        self::updating(function($model){
            if (Auth::user()) $model->updated_by = Auth::user()->id;
        });
    }

    public function employee_create ()
    {
        return $this->belongsTo('App\Employee','created_by','id');
    }

    public function employee_update ()
    {
        return $this->belongsTo('App\Employee','updated_by','id');
    }

    public function companies() {
        return $this->belongsToMany(Company::class, 'company_roles');
    }

    public function getEmployeeAttribute($value)
    {
        if ($this->employee_update) return $this->employee_update;
        return $this->employee_create;
    }

    // public function newQuery()
    // {
    //     $query = parent::newQuery();
    //     $query->where('name', '!=', 'Super Admin');
    //     return $query;
    // }

    public function canDelete() {
        $employee_count = EmployeeHasRole::where('role_id', $this->id)->count();
        if ($employee_count > 0) return false;
        return true;
    }

    public static function searchByFilter($filter) {
        $roles = Role::select([
            'id',
			'display_name',
			'name',
			'status',
			'created_by',
            'created_at',
            'updated_at',
            'updated_by'
        ]);

        if (!empty($filter->name)) {
            $roles = $roles->where('display_name', 'like', '%'.$filter->name.'%');
        }

        if ($filter->status === 0 || $filter->status === '0' || !empty($filter->status)) {
            $roles = $roles->where('status', $filter->status);
        }

        if (empty($filter->get('order'))) {
            $roles = $roles->orderBy('created_at', 'DESC');
        }

        return $roles;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'display_name as name'])
            ->orderBy('display_name', 'ASC')
            ->get();
    }

    public function syncPermissionsByCompany($company_id, $permissions)
    {
        $old_permissions = $this->permissions()
            ->where([
                'role_id' => $this->id,
                'company_id' => $company_id
            ])
            ->pluck('id')->toArray();
        $delete_permissions = array_diff($old_permissions, $permissions);
        if ($delete_permissions) {
            \DB::table('role_has_permissions')
                ->where([
                    'role_id' => $this->id,
                    'company_id' => $company_id
                ])
                ->whereIn('permission_id', $delete_permissions)
                ->delete();
        }
        $new_permissions = array_diff($permissions, $old_permissions);
        if ($new_permissions) {
            $rows = [];
            foreach ($new_permissions as $permission) {
                $rows[] = [
                    'company_id' => $company_id,
                    'permission_id' => $permission,
                    'role_id' => $this->id
                ];
            }
            \DB::table('role_has_permissions')->insert($rows);
        }
    }
}
