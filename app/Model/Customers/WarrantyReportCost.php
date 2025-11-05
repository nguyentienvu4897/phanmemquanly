<?php

namespace App\Model\Customers;

use App\Helpers\FileHelper;
use App\Model\Accounting\Cost;
use App\Model\Common\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class WarrantyReportCost extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'parent_id',
        'cost_id',
        'quantity',
        'price',
        'note',
        'total_amount',
        'vat_percent'
    ];

    /**
     * @return BelongsTo
     */
    public function cost()
    {
        return $this->belongsTo(Cost::class, 'cost_id');
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @param $attachments
     * @param $delete_attachments
     */
    public function syncAttachments($attachments, $delete_attachments) {
        if ($delete_attachments) {
            FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
            FileHelper::uploadFiles($attachments, 'install_summaries', $this->id, self::class);
        }
    }
}
