<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use Auth;
use DB;
use \Carbon\Carbon;
use File;

class ChecksheetDetail extends Model
{
    public function items() {
        return $this->hasMany('App\Model\Tech\ChecksheetDetailItem', 'parent_id', 'id');
    }

    public function syncItems($items) {
        foreach($items as $item) {
            $i = new ChecksheetDetailItem();
            $i->parent_id = $this->id;
            $i->checksheet_id = $this->parent_id;
            $i->content = $item['content'];
            $i->type = $item['type'];
            $i->save();
        }
    }
}
