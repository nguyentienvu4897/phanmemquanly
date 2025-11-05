<?php

namespace App\Model\Common;

use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrintTemplate extends BaseModel
{
    public const TYPES = [
        [
            'id' => 1,
            'name' => 'Hợp đồng bán hàng',
        ],
        // [
        //     'id' => 2,
        //     'name' => 'Hợp đồng hãng',
        // ],
        [
            'id' => 3,
            'name' => 'Hợp đồng nhập khẩu'
        ],
        [
            'id' => 4,
            'name' => 'Hợp đồng trong nước theo hãng'
        ],
        [
            'id' => 5,
            'name' => 'Hợp đồng trong nước tự do'
        ],
        [
            'id' => 6,
            'name' => 'Hợp đồng dịch vụ'
        ],
        [
            'id' => 7,
            'name' => 'HĐNT mua hàng'
        ],
        [
            'id' => 12,
            'name' => 'Biên bản giao nhận hàng'
        ],
    ];

    public const TYPES2 = [
        1 => [
            'id' => 1,
            'name' => 'Hợp đồng bán hàng',
        ],
        // 2 => [
        //     'id' => 2,
        //     'name' => 'Hợp đồng hãng',
        // ],
        3 => [
            'id' => 3,
            'name' => 'Hợp đồng nhập khẩu'
        ],
        4 => [
            'id' => 4,
            'name' => 'Hợp đồng trong nước theo hãng'
        ],
        5 => [
            'id' => 5,
            'name' => 'Hợp đồng trong nước tự do'
        ],
        6 => [
            'id' => 6,
            'name' => 'Hợp đồng dịch vụ'
        ],
        7 => [
            'id' => 7,
            'name' => 'HĐNT mua hàng'
        ],
        12 => [
            'id' => 12,
            'name' => 'Biên bản giao nhận hàng'
        ]
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public static function getTemplate($type)
    {
        $template = PrintTemplate::query()->where('type', $type)->pluck('id')->toArray();

        return $template;
    }

    public function canEdit() {
        return $this->created_by == auth()->id();
    }

    public static function printAcceptanceDeliveryTemplates()
    {
        return self::query()
            ->select(['id', 'template', 'name'])
            ->whereIn('type', [
                PrintTemplateVariable::BIEN_BAN_GIAO_NHAN_HANG,
            ])->get();
    }
}
