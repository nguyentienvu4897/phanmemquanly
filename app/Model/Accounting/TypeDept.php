<?php

namespace App\Model\Accounting;

use App\Model\Sale\Customer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $name
 * @property int $status
 *
 */

class TypeDept extends Model
{
    protected $fillable = ['name', 'status'];


    public static function searchByFilter($request)
    {
        $query = TypeDept::query();

        if ($request->name) {
            $query->where('name', 'like', "%$request->name%");
        }

        if (!$request->order) {
            $query->orderBy('id', 'desc');
        }

        return $query;
    }

    public function saveDB($request)
    {
        $data = $request->only(['name', 'status']);
        $this->fill($data);
        $this->save();
    }

    public static function getForSelect()
    {
        return TypeDept::query()->where('status', 1)->select('id', 'name')->get();
    }
}
