<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;
use Auth;

class EmployeeManagePart extends Model {

    public function employee() {
        return $this->belongsTo('App\Employee');
    }

}
