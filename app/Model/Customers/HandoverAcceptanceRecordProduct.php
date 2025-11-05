<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\FileHelper;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Common\File;
use App\Model\Sale\ServiceContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;

class HandoverAcceptanceRecordProduct extends BaseModel
{
    public function serials()
    {
        return $this->hasMany(HandoverAcceptanceRecordProductSerial::class);
    }

    public function handover_acceptance_record()
    {
        return $this->belongsTo(HandoverAcceptanceRecord::class);
    }
}