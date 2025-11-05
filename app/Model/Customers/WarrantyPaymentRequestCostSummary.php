<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;
use App\Helpers\FileHelper;
use App\Model\Common\File;

class WarrantyPaymentRequestCostSummary extends Model
{
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    public $timestamps = false;
    protected $fillable = [
        'warranty_payment_request_id',
        'cost_id',
        'note',
        'quantity',
        'price',
        'vat_percent',
        'total_amount',
        'status'
    ];

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    public function syncAttachments($attachments, $delete_attachments) {
        if ($delete_attachments) {
          FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
          FileHelper::uploadFiles($attachments, 'warranty_payment_request_cost_summaries', $this->id, self::class);
        }
    }

    public function warranty_payment_request() {
        return $this->belongsTo(WarrantyPaymentRequest::class, 'warranty_payment_request');
    }

    public function cost() {
        return $this->belongsTo('App\Model\Accounting\Cost', 'cost_id', 'id');
    }
}
