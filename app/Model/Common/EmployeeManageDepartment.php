<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;
use Auth;

class EmployeeManageDepartment extends Model {

    public function employee() {
        return $this->belongsTo('App\Employee');
    }
}
