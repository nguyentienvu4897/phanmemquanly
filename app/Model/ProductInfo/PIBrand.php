<?php

namespace App\Model\ProductInfo;

use App\Model\Product\Brand;
use App\ProductInfo;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Employee;
use App\Model\Product\TmpProduct;
use App\Model\Sale\QuotationProduct;
use App\Model\Warehouse\ProductExportRequestDetail;
use \Carbon\Carbon;
use Auth;

class PIBrand extends BaseModel
{
    protected $table = 'pi_brands';

    public function canDelete() {
        if(ProductInfo::query()->where('brand_id', $this->id)->exists()) return false;

        return true;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function updateProducts() {
        if (!$this->company_id) return;
        ProductInfo::where('status', 1)->where('brand_id', $this->id)->update([
            'company_id' => $this->company_id
        ]);
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo()
        ]);

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if ($request->status === 0 || $request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getcheckExistsAttribute() {
        if(Brand::query()->where('name', $this->name)->exists()) return true;

        return false;
    }
}
