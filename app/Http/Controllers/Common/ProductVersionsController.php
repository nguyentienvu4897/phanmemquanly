<?php

namespace App\Http\Controllers\Common;

 use App\Model\Product\AttributeProduct;
 use App\Model\Product\ProductCategory;
 use App\Model\Product\ProductPrice;
 use App\Model\Product\ProductVideo;
 use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Rap2hpoutre\FastExcel\FastExcel;
use App\Product;
use Validator;
use Auth;
use PDF;
use DB;
use App\Model\Product\Origin;
use App\Model\Product\Unit;
use App\Model\Product\Unittech;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Category;
use App\Model\Product\ProductHistory;
use App\Model\Product\ProductPriceHistory;
use App\Model\Product\ProductGallery;
use App\Model\Product\ProductVersion;
use App\Http\Controllers\Controller;

class ProductVersionsController extends Controller {
    public function show($id)
    {
        // $product_version = ProductVersion::findOrFail($id);

        // $units = Unit::all();
        // $brands = Brand::all();
        // $manufactures = Manufacture::all();
        // $origins = Origin::all();
        // $groups = Group::all();
        // $categories = Category::all();

        // $data = json_decode($product_version->product_data);
        // return view('sale.product_versions.show', compact(['data', 'units', 'brands', 'manufactures',
        //     'origins', 'groups', 'categories']));
        return "Đang phát triển";
    }
}
