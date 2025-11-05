<?php

namespace App\Model\Common;

use App\BaseModel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class PaymentMethodTerm
 * @property int $id
 * @property string $title
 * @property string $content
 */
class PaymentMethodTerm extends BaseModel
{
    protected $fillable = ['title', 'content', 'payment_method_id'];

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::with([
            'employee_create' => withInfo(),
        ]);

        if (!empty($request->name)) {
            $query->where('title', 'like', '%' . $request->name . '%');
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->updated_by)) {
            $query->where('updated_by', $request->updated_by);
        }

        if (!empty($request->payment_method_id)) {
            $query->where('payment_method_id', $request->payment_method_id);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    /**
     * @return Builder[]|Collection
     */
    public static function getForSelect($type = null)
    {
        $q = self::query()->select(['id', 'title', 'content', 'payment_method_id']);
        if ($type) {
            $q->where('type', $type);
        }
        return $q
            ->orderBy('title', 'ASC')
            ->get();
    }
}
