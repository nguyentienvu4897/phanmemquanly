<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResponseTrait;
use App\Model\Product\ProductClassify;
use App\ProductInfo;
use App\Services\Product\CreateProductService;
use App\Services\ProductInfo\SyncCategoryInfoService;
use App\Services\ProductInfo\SyncProductInfoService;
use \Illuminate\Http\Request;
use \Illuminate\Support\Facades\DB;

class SyncProductController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        return view('sync_product_infos.sync_products');
    }

    // hàm đồng bộ hàng hóa
    public function syncProductInfo(Request $request) {
        DB::beginTransaction();
        try {
            $productInfos = $request->productChecked;

            // check các danh mục nếu chưa có trong data cũ, trả về mảng các danh mục
            $category_not_exists = [];
            foreach ($productInfos as $productInfo) {
                $product_info = ProductInfo::query()->find($productInfo['id']);

                list($check, $arr) = $product_info->checkInfoExists($product_info);

                $array_check = array_filter($arr, function ($a) {
                    return ! $a['check'];
                });

                if($check) {
                    $category_not_exists[] = $array_check;
                }
            }

            $category_not_exists = array_merge(...$category_not_exists);

            $category_not_exists = array_unique($category_not_exists, SORT_REGULAR);

            $category_not_exists_group = [];

            // nhóm các key trùng nhau (model, brand ...)
            foreach ($category_not_exists as $val) {
                $category_not_exists_group[$val['key']][] = $val;
            }

            $category_not_exists_group = array_map(function ($arr) {
                $values = array_column($arr, 'value');
                $ids = array_column($arr, 'id');

                $arr = array_map(function ($a) use ($values, $ids) {
                    $a['values'] = implode(', ', $values);
                    $a['ids'] = $a['key'] == 'unit' ? array_merge(...$ids) : $ids;
                    return $a;
                },$arr);

                return array_merge(...$arr);
            }, $category_not_exists_group);

            // neu có danh mục cần đồng bộ, trả về list danh mục
            if(count($category_not_exists_group)) {
                $data = [
                    'check' => false,
                    'data' => $category_not_exists_group,
                ];
                return $this->responseSuccess($data);
            } else {
                // chưa thì tiến hành đồng bộ product_info sang product
                $data = [
                    'check' => true,
                    'data' => 1,
                ];

                foreach ($productInfos as $productInfo) {
                    $product_info = ProductInfo::query()->find($productInfo['id']);
                    $syncProductInfoService = new SyncProductInfoService();
                    $product = $syncProductInfoService->sync($product_info, $productInfo);

                    $product->max_stock_qty = @$productInfo['max_stock_qty'] ?? null;
                    $product->min_stock_qty = @$productInfo['min_stock_qty'] ?? null;
                    $product->save();

                    // add lĩnh vực, chương, nhóm công việc ....
                    ProductClassify::query()->where('product_id', $product->id)->delete();


                    if(count($request->classify)) {
                        foreach ($request->classify as $obj) {
                            $classify = new ProductClassify();
                            $classify->scope_id = $obj['scope_id'];
                            $classify->chapter_id = $obj['chapter_id'];
                            $classify->job_group_id = isset($obj['job_group_id']) ? $obj['job_group_id'] : null;
                            $classify->cluster_id = isset($obj['job_cluster_id']) ? $obj['job_cluster_id'] : null;
                            $classify->product_id = $product->id;
                            $classify->save();
                        }
                    }
                }

                DB::commit();
                return $this->responseSuccess($data);
            }

        }catch (\Exception $exception) {
            DB::rollBack();

            dd($exception->getMessage());
        }
    }

    // hàm đồng bộ danh mục hàng hóa
    public function syncProductCategoryInfo(Request $request) {
        DB::beginTransaction();
        try {
            $productInfos = $request->productInfos;

            foreach ($productInfos as $productInfo) {
                $product_info = ProductInfo::query()->find($productInfo['id']);
                list($check, $arr) = $product_info->checkInfoExists($product_info);

                $array_check = array_filter($arr, function ($a) {
                    return ! $a['check'];
                });

                if($check) {
                    $category_not_exists[] = $array_check;
                }
            }

            $category_not_exists = array_merge(...$category_not_exists);

            $category_not_exists = array_unique($category_not_exists, SORT_REGULAR);

            foreach ($category_not_exists as $row) {
                $syncCategoryService = new SyncCategoryInfoService($row['key'], [$row]);
                if($row['key'] == 'unit') {
                    $row['value'] = explode(', ', $row['value']);

                    foreach ( $row['value'] as $key => $val) {
                        $t = [];
                        $t['value'] = $val;
                        $t['key'] = 'unit';
                        $t['id'] = $row['id'][$key];
                        $syncCategoryService->syncUnit2([$t]);
                    }
                } else {
                    $syncCategoryService->sync();
                }
            }

            DB::commit();

            return $this->responseSuccess();
        } catch (\Exception $exception) {
            DB::rollBack();

            dd($exception->getMessage());
        }
    }
}
