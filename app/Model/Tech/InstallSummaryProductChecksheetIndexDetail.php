<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;

class InstallSummaryProductChecksheetIndexDetail extends Model
{
    public function items() {
        return $this->hasMany(InstallSummaryProductChecksheetIndexDetailItem::class, 'parent_id', 'id');
    }

    public function syncItems($items) {
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryProductChecksheetIndexDetailItem();
                $item->parent_id = $this->id;
                $item->install_summary_id = $this->install_summary_id;
                $item->content = $i['content'];
                $item->type = $i['type'];
                $item->value = setDefault($i, 'value');
                $item->save();
            }
        }
    }
}
