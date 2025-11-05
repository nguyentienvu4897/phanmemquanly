<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use App\Model\Product\TmpAttributeProduct;
use App\Model\Product\TmpProductCategory;
use App\Model\Product\TmpProductPrice;
use App\Model\Product\TmpProductVideo;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use App\Model\Product\TmpProduct;
use Validator;
use Auth;
use DB;
use App\Model\Product\TmpProductGallery;
use App\Model\Product\TmpProductVersion;
use App\TmpAttributeGroup;
use \stdClass;
use Response;
use App\Model\Product\Origin;
use App\Model\Product\Unit;
use App\Model\Product\Unittech;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Category;
use App\Product;
use App\Model\Product\ProductCategory;
use App\Model\Product\ProductPrice;
use App\Model\Product\ProductVideo;
use App\Model\Product\ProductGallery;
use App\Model\Product\AttributeGroup;
use App\Employee;
use \Carbon\Carbon;
use App\Http\Controllers\Controller;

class MyTmpProductsController extends Controller
{
    public function index()
    {
        return view('sale.my_tmp_products.list');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
        $select = ['id', 'avatar', 'name', 'model_id', 'product_type', 'group_id', 'brand_id', 'updated_by', 'origin_id', 'manufacture_id', 'status', 'code', 'norm', 'created_by', 'comment'];
        $relation = ['group', 'brand', 'origin', 'manufacture', 'attributes', 'employee_update', 'employee_create', 'model', 'approver'];

        $products = TmpProduct::select($select)->with($relation)->where('created_by', Auth::user()->id);

        if (empty($request->get('order'))) {
            $products = $products->orderBy('created_at', 'DESC');
        }

        return Datatables::of($products)
            ->editColumn('avatar', function ($product) {
                if ($product->avatar) {
                    $avatar = pathinfo($product->avatar, PATHINFO_DIRNAME)."/".pathinfo($product->avatar, PATHINFO_FILENAME)."-thumbnail.".pathinfo($product->avatar, PATHINFO_EXTENSION);
                } else {
                    $avatar = '/images/noimage.png';
                }
                return '<img src="'.$avatar.'" style="max-width: 50px">';
            })
            ->editColumn('model_id', function ($product) {
                if($product->model_id){
                    return $product->model->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('group_id', function ($product) {
                if($product->group_id){
                    return $product->group->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('brand_id', function ($product) {
                if($product->brand_id){
                    return $product->brand->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('manufacture_id', function ($product) {
                if($product->manufacture_id){
                    return $product->manufacture->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('origin_id', function ($product) {
                if($product->origin_id){
                    return $product->origin->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('approver', function ($product) {
                if ($product->approver){
                    return $product->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('product_type', function ($product) {
                return TmpProduct::PRODUCT_TYPES[$product->product_type];
            })
            ->editColumn('attributes', function ($product) {
                $result = '';
                foreach($product->attributes as $attribute) {
                    $result = $result."- ".$attribute->attribute->name.": ".$attribute->value." ".$attribute->unittech->name."</br>";
                }
                return $result;
            })
            ->editColumn('status', function ($product) {
                if ($product->status == 0) {
                    return '<span class="bg-danger status-span">Đã từ chối</span>';
                } else if ($product->status == 2) {
                    return '<span class="bg-info status-span">Đang chờ duyệt</span>';
                } else if ($product->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                }
            })
            ->addColumn('action', function ($product) {
                return '<a href="'. route('myTmpProductShow', $product->id) . '"title="Chi tiết hàng hóa tạm" class="btn btn-mini btn-primary"><i class="fa fa-info"></i></a> ';
            })
            ->rawColumns(['avatar', 'group_id', 'brand_id', 'manufacture_id', 'origin_id', 'attributes', 'status', 'action'])
            ->make(true);
	}

    public function show($id)
    {
        // $product = TmpProduct::where('id', $id)->where('created_by', Auth::user()->id)->firstOrFail();
        // $units = Unit::all();
        // $brands = Brand::all();
        // $manufactures = Manufacture::all();
        // $origins = Origin::all();
        // $groups = Group::all();
        // $categories = Category::all();

        // $productPrice = TmpProductPrice::where('product_id', $id)->get();
        // $productAttribute = TmpAttributeProduct::where('product_id', $id)->get();
        // $productCategory = TmpProductCategory::where('product_id', $id)->pluck('category_id')->toArray();
        // $productVideos = TmpProductVideo::where('product_id', $id)->get();
        // $productGalleries = TmpProductGallery::where('product_id', $id)->get();
        // return view('sale.my_tmp_products.show',  compact(['product', 'units', 'brands', 'manufactures', 'origins', 'groups',
        //     'categories', 'productCategory', 'productPrice', 'productAttribute', 'productVideos', 'productGalleries']));
        return "Đang phát triển";
    }
}
