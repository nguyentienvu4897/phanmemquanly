<?php

namespace App\Model\Common;

use App\BaseModel;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Class ProjectContract
 * @property int $id
 * @property string $title
 * @property string $content
 */
class QuotationTerm extends BaseModel
{
    protected $fillable = ['title', 'content', 'type'];

    public const TYPES = [
        [
            'value' => 1,
            'title' => 'Báo giá bán hàng'
        ],
        [
            'value' => 2,
            'title' => 'Báo giá thúc đẩy bán'
        ],
        [
            'value' => 3,
            'title' => 'Báo giá gói dịch vụ'
        ],
        [
            'value' => 4,
            'title' => 'Báo giá dự án'
        ],
//        [
//            'value' => 5,
//            'title' => 'Báo giá vật tư - công lắp đặt'
//        ],
//        [
//            'value' => 6,
//            'title' => 'Báo giá vật tư - công thay thế'
//        ],
        [
            'value' => 7,
            'title' => 'Báo giá sửa chữa và vật tư thay thế'
        ],
    ];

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
        $q = self::query()->select(['id', 'title', 'content']);
        if ($type) {
            $q->where('type', $type);
        }
        return $q
            ->orderBy('title', 'ASC')
            ->get();
    }
}
