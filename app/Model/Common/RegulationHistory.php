<?php
namespace App\Model\Common;
use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegulationHistory extends Model
{
    /**
     * @return BelongsTo
     */
    public function employee_create()
    {
        return $this->belongsTo('App\Employee', 'created_by', 'id');
    }
}
