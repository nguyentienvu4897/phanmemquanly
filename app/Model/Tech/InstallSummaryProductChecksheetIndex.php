<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;

class InstallSummaryProductChecksheetIndex extends Model
{
    protected $table = 'install_summary_product_checksheet_indexes';

    public function details() {
        return $this->hasMany(InstallSummaryProductChecksheetIndexDetail::class, 'parent_id', 'id');
    }

    public function syncDetails($items) {
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryProductChecksheetIndexDetail();
                $item->parent_id = $this->id;
                $item->install_summary_id = $this->install_summary_id;
                $item->content = $i['content'];
                $item->save();
                $item->syncItems(setDefault($i, 'items'));
            }
        }
    }
}
