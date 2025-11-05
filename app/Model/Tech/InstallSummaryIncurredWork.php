<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\Model\Common\File;
use App\Model\Accounting\Cost;
use App\Helpers\FileHelper;

class InstallSummaryIncurredWork extends Model
{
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
