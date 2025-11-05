<?php
namespace App\Model\Common;
use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DepartmentConditionBonusHistory extends BaseModel
{
    protected $table = 'department_condition_quarter_bonus_histories';
}
