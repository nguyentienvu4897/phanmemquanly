<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

/**
 * Class File
 * @package App\Model\Common
 */
class File extends Model
{
    protected $fillable = [
        'name',
        'path',
        'fileable_id',
        'fileable_type',
        'type'
    ];

    /**
     * Get the owning imageable model.
     */
    public function fileable()
    {
        return $this->morphTo();
    }
}
