<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Employee;
use App\Model\Common\File;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Class HandoverRecord
 * @package App\Model\Warehouse
 *
 * Relations
 * @property-read WarehouseExport $warehouseExports
 * @property HandoverRecordProduct $rows
 * @property Product $products
 * @property-read Employee $approver
 */
class HandoverRecord extends BaseModel
{

    protected $fillable = [
        'code',
        'approver_id',
        'approved_time',
        'status',
        'start_warranty_date',
        'attachment',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    protected $dates = ['created_at', 'updated_at', 'approved_time', 'start_warranty_date'];

    /**
     * @return BelongsToMany
     */
    public function warehouseExports()
    {
        return $this->belongsToMany(WarehouseExport::class, 'handover_record_warehouse_exports', 'handover_record_id',
            'warehouse_export_id');
    }

    /**
     * @return HasMany
     */
    public function rows()
    {
        return $this->hasMany(HandoverRecordProduct::class);
    }

    /**
     * @return BelongsToMany
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'handover_record_products', 'handover_record_id', 'product_id');
    }

    /**
     * @return BelongsTo
     */
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = HandoverRecord::query()
            ->select([
                'id',
                'code',
                'approver_id',
                'approved_time',
                'status',
                'start_warranty_date',
                'attachment',
                'created_at'
            ])->with([
                'approver' => withInfo()
            ]);

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    /**
     * @param $count
     * @param string $prefix
     * @return string
     */
    public static function generateHandoverRecordCode($count, $prefix = "BBBGSB") {
        return $prefix . '-' .generateCode(4, $count);
    }

}
