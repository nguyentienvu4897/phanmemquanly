<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\Model\Common\File;
use App\Model\Accounting\Cost;
use App\Helpers\FileHelper;

class InstallSummaryOtherCost extends Model
{
    public function employee() {
        return $this->belongsTo('App\Employee', 'employee_id', 'id');
    }

    public function cost() {
        return $this->belongsTo(Cost::class, 'cost_id', 'id');
    }

    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function syncAttachments($attachments, $delete_attachments) {
        if ($delete_attachments) {
            FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
            FileHelper::uploadFiles($attachments, 'install_summaries', $this->id, self::class);
        }
    }
}
