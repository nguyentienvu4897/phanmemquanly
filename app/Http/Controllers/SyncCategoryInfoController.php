<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResponseTrait;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Product\Origin;
use App\Model\ProductInfo\PIBarcode;
use App\Model\ProductInfo\PIBrand;
use App\Model\ProductInfo\PIGroup;
use App\Model\ProductInfo\PIManufacture;
use App\Model\ProductInfo\PIModel;
use App\Model\ProductInfo\PIOrigin;
use App\Model\ProductInfo\PIUnit;
use App\Product;
use App\Services\ProductInfo\SyncCategoryInfoService;
use \Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class SyncCategoryInfoController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {

        return view('sync_product_infos.sync_category');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $data = $this->getCategory($request->type)->get();

        $data = $data->map(function ($val){
           $val->exist = $val->check_exists;
           $val->value = $val->name;
           return $val;
        });

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        return $this->responseSuccess([
            'data' => $paginate,
        ]);
    }

    public function getCategory($type)
    {
        if ($type == 'origin') {
            $data = PIOrigin::select(['id', 'name', 'created_by'])->where('status', 1)->orderBy('name', 'asc');
        }

        if ($type == 'brand') {
            $data = PIBrand::select(['id', 'name', 'code'])->where('status', 1)->orderBy('name', 'asc');
        }

        if ($type == 'manufacture') {
            $data = PIManufacture::select(['id', 'name', 'code'])->where('status', 1)->orderBy('name', 'asc');
        }

        if ($type == 'model') {
            $data = PIModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc');
        }

        if ($type == 'group') {
            $data = PIGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc');
        }

        if ($type == 'barcode') {
            $data = PIBarcode::where('status', 1)->select(['id', 'name', 'manufacture_id']);
        }

        if ($type == 'unit') {
            $data = PIUnit::where('status', 1)->select(['id', 'name']);
        }

        else {
//            $data = PIOrigin::select(['id', 'name', 'created_by'])->where('status', 1)->orderBy('name', 'asc');
        }

        return $data;

    }

    public function sync(Request $request)
    {
        $type = $request->type;
        $rows = $request->rows;
        DB::beginTransaction();
        try {
            $syncService = new SyncCategoryInfoService($type, $rows);

            list($row_exists, $row_sync_qty, $row_sync) = $syncService->sync();

            $data = [
                'row_exists' => $row_exists,
                'row_sync_qty' => $row_sync_qty,
                'row_sync' => $row_sync,
            ];

            DB::commit();
            return $this->responseSuccess($data, 'Đồng bộ thành công');
        } catch (\Exception $exception) {
            DB::rollBack();
            dd($exception->getMessage());
        }

    }
}
