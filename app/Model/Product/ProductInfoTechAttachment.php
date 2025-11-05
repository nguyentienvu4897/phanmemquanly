<?php

namespace App\Model\Product;
use Illuminate\Database\Eloquent\Model;

class ProductInfoTechAttachment extends Model
{
    protected $table = 'product_info_tech_attachments';

    public function files()
    {
        return $this->morphMany('App\Model\Common\File', 'fileable');
    }

    public function attachment_type() {
        return $this->belongsTo('App\Model\Common\AttachmentType', 'attachment_type_id', 'id' );
    }
}
