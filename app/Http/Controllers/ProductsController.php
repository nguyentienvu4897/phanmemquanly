<?php

namespace App\Http\Controllers;

use App\Contract;
use App\ExcelExports\ProductReportExport;
use App\ExcelImports\ImportProduct060123;
use App\ExcelImports\ImportProduct160223;
use App\ExcelImports\UpdateVat10PercentProduct;
use App\ExcelImports\UpdateVatProductBeta;
use App\Helpers\FileHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Common\File;

use App\Model\Common\OtherDeliveryTrip;
use App\Model\Common\PriceListValidDeliveryVehiclePayloadRoad;
use App\Model\Customers\WarrantyRepairHandleRequest;

use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\Vehicle;

use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Customers\WrServiceQuotationProduct;
use App\Model\Customers\WrServiceQuotationProductDeviceError;
use App\Model\Order\InlandBuyContract;
use App\Model\Product\AttributeProduct;
use App\Model\Product\ProductCategory;
use App\Model\Product\ProductPrice;
use App\Model\Product\ProductVideo;
use App\Employee;
use App\ExcelExports\ProductReportExportNorm;
use App\ExcelExports\ProductReportSettingExport;
use App\ExcelImports\InstallWorkImport;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\ActivityHasDeliveryTripAccounting;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImport as ThisModel;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\ProductImportDetailAccounting;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use League\Flysystem\Exception;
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
use App\Model\Product\AttributeGroup;
use App\Model\Product\Attribute;
use App\Model\Product\ProductCompanyCoefficient;
use App\Model\Sale\Supplier;
use App\Model\Sale\PromoCampaignProduct;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\ExcelImports\ProductsImport;
use App\ExcelImports\ProductsImportZitec;
use App\Jobs\InstallWorkImportJob;
use Maatwebsite\Excel\Facades\Excel;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\Barcode;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\ProductExpectedPrice;
use App\Model\Product\ProductGroupClassify;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\WarehouseImportLot;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Jobs\ProductMailJob;
use App\Jobs\ProductSettingMailJob;
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorProduct;
use App\Model\Sale\Service;
use App\Model\Sale\EquipmentOld;
use App\Model\Sale\ExternalEquipment;
use App\Model\Sale\ServiceHasProduct;
use App\Model\Warehouse\AccountingStock;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\BeginningAccountingStock;
use App\Model\Warehouse\BeginningStock;

class ProductsController extends Controller {
    use ResponseTrait;

    public function index()
    {
        return view('products.list');
    }

    public function deleted()
    {
        return view('products.deleted');
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
        $products = Product::searchByFilter($request);

        return Datatables::of($products)
            ->editColumn('name', function ($product) {
                return "<a href='".route('productShow', $product->id)."' class='product-name'>$product->name</a>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Đặc điểm:</b></u></div>".
                        (empty($product->product_attributes) ? 'Chưa có đặc điểm' : $product->product_attributes).
                        (
                            $product->standard_accessories ?
                            "<div class='mt-2 mb-2'><u><b>Phụ kiện tiêu chuẩn:</b></u></div>".$product->standard_accessories
                            : ''
                        )
                ."</div></div>";
            })
            ->editColumn('avatar', function ($product) {
                return $product->fancy_gallery;
            })
            ->editColumn('group_id', function ($product) {
                if($product->group_id){
                    return $product->group->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('model', function ($product) {
                if($product->model_id){
                    return $product->model->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('brand', function ($product) {
                if($product->brand_id){
                    return $product->brand->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('barcodes', function ($product) {
                return $product->all_barcodes;
            })
            ->editColumn('unit_sale_max_percent', function ($product) {
                return formatCurrency($product->unit_sale_max_percent);
            })
            ->editColumn('order_code', function ($product) {
                return $product->order_code ? $product->order_code->name : '';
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
            ->editColumn('price', function ($product) {
                return formatCurrency($product->price).' / '.$product->unit_name;
            })
            ->editColumn('giabuon', function ($product) {
                $gia = Product::getPriceByUnitAndType($product->id, $product->unit_id, 2)->price;
                return formatCurrency($gia).' / '.$product->unit_name;
            })
            ->editColumn('daily', function ($product) {
                $gia = Product::getPriceByUnitAndType($product->id, $product->unit_id, 3)->price;
                return formatCurrency($gia).' / '.$product->unit_name;
            })
            ->editColumn('giakhac', function ($product) {
                $gia = Product::getPriceByUnitAndType($product->id, $product->unit_id, 4)->price;
                return formatCurrency($gia).' / '.$product->unit_name;
            })
            ->editColumn('product_type', function ($product) {
                return isset(Product::PRODUCT_TYPES[$product->product_type]) ? Product::PRODUCT_TYPES[$product->product_type] : "Chưa xác định";
            })
            ->editColumn('product_cate', function ($product) {
                $product_cate = json_decode($product->product_cate, true) ?? [];
                $product_cate = array_map(function ($val) {
                    return isset(Product::PRODUCT_CATES[$val]) ? Product::PRODUCT_CATES[$val] : "Chưa xác định";
                }, $product_cate);
                $html = '<div>';
                foreach ($product_cate as $val) {
                    $html .= '<div>'.$val.'</div>';
                }
                $html .= '</div>';
                return $html;
            })
            ->editColumn('created_at', function ($product) {
                return $product->created_at->format("d/m/Y - H:i:s");
            })
            ->editColumn('updated_at', function ($product) {
                return $product->updated_at->format("d/m/Y - H:i:s");
            })
            ->editColumn('created_by', function ($product) {
                return $product->employee_create->fullname;
            })
            ->editColumn('updated_by', function ($product) {
                if ($product->employee){
                    return $product->employee->fullname;
                }
            })
            ->editColumn('product_recipe_products', function ($product) {
                $result = '';
                foreach($product->product_recipe_products as $p) {
                    $result = $result."- ".$p->code."</br>";
                }
                return $result;
            })
            ->editColumn('product_accessories', function ($product) {
                $result = '';
                foreach($product->product_accessories as $p) {
                    $result = $result."- ".$p->code."</br>";
                }
                return $result;
            })
            ->editColumn('product_install_accessories', function ($product) {
                $result = '';
                foreach($product->product_install_accessories as $p) {
                    $result = $result."- ".$p->code."</br>";
                }
                return $result;
            })
            ->editColumn('attributes', function ($product) {
                $result = '';
                foreach($product->attributes as $attribute) {
                    $result = $result."- ".$attribute->attribute->name.": ".$attribute->value." ".$attribute->unittech->name."</br>";
                }
                return $result;
            })
            ->addColumn('action', function ($product) {
                $data = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($product->status == 1) {
                    $data = $data. '<a href="'. route('productEdit', $product->id) . '"title="Sửa hàng hóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa hàng hóa</a> ' .
                        '<a href="'. route('productDelete', $product->id) .'" title="Xóa hàng hóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa hàng hóa</a> ' .
                        '<a href="'. route('productHistory', $product->id) . '"title="Lịch sử chỉnh sửa hàng hóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem lịch sử chỉnh sửa</a>' .
                        '<a href="'. route('product.copy', $product->id) .'" title="Sao chép" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép</a> ';
                } else {
                    $data = $data. '<a href="'. route('products.restore', $product->id) . '"title="Khôi phục" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Khôi phục</a> ';
                }
                if ($product->tmp_product_id != null) {
                    $data = $data.'<a href="'.route('tmpProductShow', $product->tmp_product_id) .'" title="Xem sản phẩm gốc" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem sản phẩm tạm</a>';
                    if (!empty($product->comment)) {
                        $data = $data.'<a href="javascript:void(0)" title="Xem ghi chú" class="dropdown-item show-comment"><i class="fa fa-angle-right"></i>   Xem ghi chú duyệt</a>';
                    }
                }
                $data = $data.'<a href="javascript:void(0)" title="In barcode" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>In barcode</a>';
                $data = $data. '</div></div>';
                return $data;
            })
            ->addIndexColumn()
            ->rawColumns(['name', 'avatar', 'group_id', 'brand_id', 'manufacture_id', 'origin_id', 'attributes', 'action', 'product_recipe_products', 'product_accessories', 'product_install_accessories', 'product_cate'])
            ->make(true);
	}

    // Hàm phân trang, search cho datatable những hàng hóa đang chờ nhập thông tin mua hàng
    public function searchDataProductApprover(Request $request)
    {
        $products = Product::searchByFilter($request);

        return Datatables::of($products)
            ->editColumn('name', function ($product) {
                return "<a href='".route('productShow', $product->id)."' class='product-name'>$product->name</a>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Đặc điểm:</b></u></div>".
                    (empty($product->product_attributes) ? 'Chưa có đặc điểm' : $product->product_attributes).
                    (
                    $product->standard_accessories ?
                        "<div class='mt-2 mb-2'><u><b>Phụ kiện tiêu chuẩn:</b></u></div>".$product->standard_accessories
                        : ''
                    )
                    ."</div></div>";
            })
            ->editColumn('avatar', function ($product) {
                return $product->fancy_gallery;
            })
            ->editColumn('group_id', function ($product) {
                if($product->group_id){
                    return $product->group->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('model', function ($product) {
                if($product->model_id){
                    return $product->model->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('brand', function ($product) {
                if($product->brand_id){
                    return $product->brand->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('barcodes', function ($product) {
                return $product->all_barcodes;
            })
            ->editColumn('order_code', function ($product) {
                return $product->order_code ? $product->order_code->name : '';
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
            ->editColumn('price', function ($product) {
                return formatCurrency($product->price).' / '.$product->unit_name;
            })
            ->editColumn('giabuon', function ($product) {
                $gia = Product::getPriceByUnitAndType($product->id, $product->unit_id, 2)->price;
                return formatCurrency($gia).' / '.$product->unit_name;
            })
            ->editColumn('daily', function ($product) {
                $gia = Product::getPriceByUnitAndType($product->id, $product->unit_id, 3)->price;
                return formatCurrency($gia).' / '.$product->unit_name;
            })
            ->editColumn('giakhac', function ($product) {
                $gia = Product::getPriceByUnitAndType($product->id, $product->unit_id, 4)->price;
                return formatCurrency($gia).' / '.$product->unit_name;
            })
            ->editColumn('product_type', function ($product) {
                return isset(Product::PRODUCT_TYPES[$product->product_type]) ? Product::PRODUCT_TYPES[$product->product_type] : "Chưa xác định";
            })
            ->editColumn('product_cate', function ($product) {
                return isset(Product::PRODUCT_CATES[$product->product_cate]) ? Product::PRODUCT_CATES[$product->product_cate] : "Chưa xác định";
            })
            ->editColumn('created_by', function ($product) {
                return $product->employee_create->fullname;
            })
            ->editColumn('updated_by', function ($product) {
                if ($product->employee){
                    return $product->employee->fullname;
                }
            })
            ->editColumn('product_recipe_products', function ($product) {
                $result = '';
                foreach($product->product_recipe_products as $p) {
                    $result = $result."- ".$p->code."</br>";
                }
                return $result;
            })
            ->editColumn('product_accessories', function ($product) {
                $result = '';
                foreach($product->product_accessories as $p) {
                    $result = $result."- ".$p->code."</br>";
                }
                return $result;
            })
            ->editColumn('product_install_accessories', function ($product) {
                $result = '';
                foreach($product->product_install_accessories as $p) {
                    $result = $result."- ".$p->code."</br>";
                }
                return $result;
            })
            ->editColumn('attributes', function ($product) {
                $result = '';
                foreach($product->attributes as $attribute) {
                    $result = $result."- ".$attribute->attribute->name.": ".$attribute->value." ".$attribute->unittech->name."</br>";
                }
                return $result;
            })
            ->addColumn('action', function ($product) {
                $data = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($product->status == 1) {
                    $data = $data. '<a href="'. route('productEdit', $product->id) . '"title="Sửa hàng hóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa hàng hóa</a> ' .
                        '<a href="'. route('productDelete', $product->id) .'" title="Xóa hàng hóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa hàng hóa</a> ' .
                        '<a href="'. route('productHistory', $product->id) . '"title="Lịch sử chỉnh sửa hàng hóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem lịch sử chỉnh sửa</a>' .
                        '<a href="'. route('product.copy', $product->id) .'" title="Sao chép" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép</a> ';
                } else {
                    $data = $data. '<a href="'. route('products.restore', $product->id) . '"title="Khôi phục" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Khôi phục</a> ';
                }
                if ($product->tmp_product_id != null) {
                    $data = $data.'<a href="'.route('tmpProductShow', $product->tmp_product_id) .'" title="Xem sản phẩm gốc" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xem sản phẩm tạm</a>';
                    if (!empty($product->comment)) {
                        $data = $data.'<a href="javascript:void(0)" title="Xem ghi chú" class="dropdown-item show-comment"><i class="fa fa-angle-right"></i>   Xem ghi chú duyệt</a>';
                    }
                }
                $data = $data.'<a href="javascript:void(0)" title="In barcode" class="dropdown-item show-barcode"><i class="fa fa-angle-right"></i>In barcode</a>';
                $data = $data. '</div></div>';
                return $data;
            })
            ->rawColumns(['name', 'avatar', 'group_id', 'brand_id', 'manufacture_id', 'origin_id', 'attributes', 'action', 'product_recipe_products', 'product_accessories', 'product_install_accessories'])
            ->make(true);
    }


	// Xuất Excel
    // public function exportExcel(Request $request) {
    //     return (new FastExcel(Product::searchByFilter($request)->get()))->download('products.xlsx', function ($product) {
    //         return [
    //             'Mã vật tư' => $product->code,
    //             'Model' => $product->model->name,
    //             'Tên thiết bị' => $product->name,
    //             'Giá niêm yết' => formatCurrency($product->base_price)."/".$product->base_unit->name
    //         ];
    //     });
    // }

    public function exportExcel(Request $request) {
//        $slice = $request->slice;
//        $end = $request->end;
        $count = Product::searchByFilter($request)->count();
        if ($count < 400) {
            $result['CHI_TIET'] = Product::searchByFilter($request)->get();
            return (new ProductReportExport())
                ->forData($result)
                ->download('products.xlsx');
//            return (new FastExcel(Product::searchByFilter($request)->get()))->download('products.xlsx', function ($product) {
//                return [
//					'Mã vật tư' => $product->code,
//					'Model' => $product->model->name,
//					'Tên thiết bị' => $product->name,
//					'Giá niêm yết' => formatCurrency($product->base_price)."/".$product->base_unit->name,
//					'Xuất xứ' => $product->origin->name,
//					'Thông số cơ bản' => $product->attributes_for_excel,
//					'Đặc điểm' => excelSafe($product->product_attributes, "", false),
//					'Code đặt hàng' => $product->order_code->name ?? '',
//					'Loại hàng hóa' => Product::PRODUCT_CATES[$product->product_cate],
//					'Nhóm' => $product->group->name,
//                ];
//            });
        } else {
            $user = auth()->user();
            ProductMailJob::dispatch($user, $request);
            $message = array(
                "message" => "Danh sách hàng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function barcode(Request $request) {
        $query = $request->query();
        $result = [];
        $totalPage = 0;
        $supplier = '';
        $address = '';
        $year = $query['year'];
        if(isset($query['show_full'])) {
            $showFull = 'all';
        } else {
            $showFull = 'barcode';
        }
        if(isset($query['supplier_id'])) {
            $supplierObj = Supplier::find($query['supplier_id']);
            $supplier = $supplierObj ? $supplierObj->fullname : '';
            $address = $supplierObj ? $supplierObj->address : '';
        }
        if(isset($query['product_id'])) {
            $product = Product::findOrFail($query['product_id']);
            $barcode = $product->barcode;
            if($barcode) {
                $fullBarcode = $barcode;
            } else {
                $fullBarcode = null;
            }
            $number = $query['barcode_number'];
            $unit = Unit::findOrFail($query['unit_id']);
            $info = [
                'product_name' => $product->name,
                'code' => $product->code,
                'brand' => $product->brand ? $product->brand->name : '',
                'barcode_template_type' => $product->group->barcode_template_type,
                'ingredient' => $product->group->ingredient,
                'warning' => $product->group->warning,
                'user_manual' => $product->group->user_manual,
                'number' => $number,
                'unit' => $unit,
                'manufacture' => $product->manufacture->name,
                'importer' => 'Công ty cổ phần công nghệ thiết bị Tân Phát',
                'address_2' => '189 Phan Trọng Tuệ, Thanh Liệt, Thanh Trì, Hà Nội',
                'tel' => '+84-43-3916161',
                'fax' => '+84-43-3910546',
                'production' => date('Y'),
                'model' => $product->model->name,
                'origin' => $product->origin->name,
                'attribute' => $product->attributes_for_print,
                'fullBarcode' => $fullBarcode,
                'barcode' => $barcode,
                'showFull' => $showFull,
                'supplier' => $supplier,
                'address' => $address,
                'year' => $year,
                'unit_name' => $unit->name,
                'nsx' => isset($query['nsx']) ? $query['nsx'] : '',
                'hsd' => isset($query['hsd']) ? $query['hsd'] : ''
            ];
            $totalPage += $number;

            array_push($result, $info);
        } else {
            foreach($query['warehouse_import_lot_id'] as $key=>$item) {
                $warehouse_import_lot = WarehouseImportLot::findOrFail($item);
                $product = $warehouse_import_lot->product;
                if($query['type'] == 'barcode') {
                    $showFull = 'fullBarcode';
                    $fullBarcode = $warehouse_import_lot->barcode;
                     if(!$fullBarcode) {
                        $fullBarcode = Product::generateRandomBarcode();
                        $checkExist = WarehouseImportLot::where('barcode', $fullBarcode)->exists();
                        while($checkExist) {
                            $fullBarcode = Product::generateRandomBarcode();
                            $checkExist = WarehouseImportLot::where('barcode', $fullBarcode)->exists();
                        }
                    }
                    $warehouse_import_lot->barcode = $fullBarcode;
                    $warehouse_import_lot->save();
                } else {
                    $fullBarcode = $product->barcode;
                }

                if(isset($query['show_full'])) {
                    $showFull = 'all';
                }

                $barcode = $product->barcode;
                $unit_id = $query['unit_id'][$key];
                $unit = Unit::findOrFail($unit_id);

                if($fullBarcode) {
                    $unitStr = (string)$unit_id;
                    $unitStrLength = strlen($unit_id);
                    if($query['type'] == 'barcode') {
                        $fullBarcode = $fullBarcode.str_repeat("0", 4 - $unitStrLength).$unitStr;
                    } else {
                        $fullBarcode = $fullBarcode;
                    }
                } else {
                    $fullBarcode = null;
                }

                $number = $query['barcode_number'][$key];

                $info = [
                    'product_name'=> $product->name,
                    'code' => $product->code,
                    'brand' => $product->brand ? $product->brand->name : '',
                    'number'=> $number,
                    'barcode_template_type' => $product->group->barcode_template_type,
                    'ingredient' => $product->group->ingredient,
                    'warning' => $product->group->warning,
                    'user_manual' => $product->group->user_manual,
                    'manufacture'=> $product->manufacture->name,
                    'importer' => 'Công ty cổ phần công nghệ thiết bị Tân Phát',
                    'address_2' => '189 Phan Trọng Tuệ, Thanh Liệt, Thanh Trì, Hà Nội',
                    'tel' => '+84-43-3916161',
                    'fax' => '+84-43-3910546',
                    'production'=> date('Y'),
                    'model'=> $product->model->name,
                    'origin'=> $product->origin->name,
                    'attribute'=> $product->attributes_for_print,
                    'fullBarcode'=> $fullBarcode,
                    'barcode'=> $barcode,
                    'showFull'=> $showFull,
                    'supplier' => $supplier,
                    'address' => $address,
                    'year' => $year,
                    'unit_name' => $unit->name,
                    'nsx' => isset($query['nsx']) ? $query['nsx'][$key] : '',
                    'hsd' => isset($query['hsd']) ? $query['hsd'][$key] : ''
                ];
                $totalPage += $number;

                if(isset($query['twoCode']) && $query['twoCode'] == 'true') {
                    if($product->group->barcode_template_type == 2) {
                        array_push($result, $info);
                    }
                } else if(isset($query['twoCode']) && $query['twoCode'] == 'false') {
                    if($product->group->barcode_template_type !== 2) {
                        array_push($result, $info);
                    }
                } else {
                    array_push($result, $info);
                }
            }
        }
        return view('barcode', compact(["result", "totalPage"]));
    }

    // Xuất CSV
    public function exportCSV(Request $request) {
		return (new FastExcel(Product::searchByFilter($request)->get()))->download('products.csv', function ($product) {
            return [
                'Mã vật tư' => $product->code,
                'Model' => $product->model->name,
                'Tên thiết bị' => $product->name,
                'Giá niêm yết' => formatCurrency($product->base_price)."/".$product->base_unit->name
            ];
        });
    }

    // Xuất PDF
    public function exportPDF(Request $request) {
        $products = Product::searchByFilter($request)->get();
        $host = 'http://localhost:8000';
        $pdf = PDF::loadView('products.pdf', compact(['products', 'host']));
        return $pdf->download('products.pdf');
    }

    public function create()
    {
        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $units = Unit::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        return view('products.create',  compact(['units', 'groups', 'brands', 'manufactures', 'origins', 'groupClassify',
            'models', 'scopes', 'chapters', 'job_groups', 'clusters', 'barcodes', 'suppliers']));
    }

    public function storeService(Request $request) {
        $validate = Validator::make(
            $request->all(),
            Product::getRules($request, true),
            Product::getTranslate()
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo hàng hóa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $group = Group::where('name', 'Hàng hoá làm dịch vụ')->first();
            if(!$group) {
                $group = new Group();
                $group->name = 'Hàng hoá làm dịch vụ';
                $group->position = 0;
                $group->status = 1;
                $group->save();
            }
            $request->request->add(['group_id' => $group->id]);
            $customer_id = $request->customer_id;
            $request->request->add(['company_id' => Auth::user()->info->company_id]);
            $product = Product::createRecord($request);

            DB::commit();

            $json->success = true;
            $json->data = [
                'product' => $product
            ];
			$json->message = "Tạo hàng hóa thành công!";
			return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";
        return Response::json($json);
    }

    public function addEquipment(Request $request) {
        $service_product_type = $request->service_product_type;

        if($service_product_type == 'old_product') {
            $validate = Validator::make(
                $request->all(),
                [
                    'product_id' => 'required|exists:products,id',
                    'qty' => 'required|integer|min:1',
                    'used_place' => 'required|string',
                ],
                [
                    'product_id.required' => 'Bắt buộc phải nhập',
                    'product_id.exists' => 'Không tồn tại',
                    'used_place.required' => 'Bắt buộc phải nhập',
                    'qty.required' => 'Bắt buộc phải nhập',
                    'qty.min' => 'Giá trị nhỏ nhất là 1',
                ]
            );
        } else {
            $validate = Validator::make(
                $request->all(),
                [
                    'product_id' => 'required|exists:products,id',
                    'supplier_id' => 'required|exists:customers,id',
                    'qty' => 'required|integer|min:1',
                    'used_place' => 'required|string',
                    'status' => 'required|integer|in:1,2,3',
                    'used_time' => 'required|integer|min:1',
                ],
                [
                    'product_id.required' => 'Bắt buộc phải nhập',
                    'product_id.exists' => 'Không tồn tại',
                    'supplier_id.required' => 'Bắt buộc phải nhập',
                    'supplier_id.exists' => 'Không tồn tại',
                    'used_place.required' => 'Bắt buộc phải nhập',
                    'qty.required' => 'Bắt buộc phải nhập',
                    'qty.min' => 'Giá trị nhỏ nhất là 1',

                    'status.required' => 'Bắt buộc phải nhập',
                    'status.in' => 'Không đúng giá trị',

                    'used_time.required' => 'Bắt buộc phải nhập',
                    'used_time.min' => 'Giá trị nhỏ nhất là 1',
                ]
            );
        }

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Lưu thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            // save hang hoa
            $product = Product::find($request->product_id);
            if($service_product_type == 'old_product') {
                $oldEquipment = EquipmentOld::query()->firstOrNew([
                    'product_id' => $request->product_id,
                    'customer_id' => $request->customer_id
                ]);
                $oldEquipment->qty = $request->qty;
                $oldEquipment->product_export_date = $request->product_export_date;
                $oldEquipment->used_place = $request->used_place;
                $oldEquipment->save();
            } else {
                $externalEquipment = ExternalEquipment::query()->firstOrNew([
                    'product_id' => $request->product_id,
                    'customer_id' => $request->customer_id
                ]);
                $supplier_id = Supplier::query()->first()->id;
                $externalEquipment->supplier_id = $request->supplier_id;
                $externalEquipment->qty = $request->qty;
                $externalEquipment->status = $request->status;
                $externalEquipment->used_time = $request->used_time;
                $externalEquipment->used_place = $request->used_place;
                $externalEquipment->save();
            }

            $check = ServiceHasProduct::where('service_id', $request->service_id)
                                        ->where('product_id', $product->id)
                                        ->first();
            if(!$check) {
                $serviceHasProduct = new ServiceHasProduct();
                $serviceHasProduct->service_id = $request->service_id;
                $serviceHasProduct->group_id = $product->group_id;
                $serviceHasProduct->product_id = $product->id;
                $serviceHasProduct->save();
            }

            DB::commit();

            $object = Service::query()
                ->select(['*', 'id as service_id'])
                ->with('related_products', 'related_products.group', 'service_levels', 'service_levels.level', 'companies')
                ->findOrFail($request->service_id);
            $object = $object->getDataForEditServiceQuotation($request->customer_id);
            $json->success = true;
            $json->data = [
                'service' => $object
            ];
			$json->message = "Lưu thành công!";
			return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";
        return Response::json($json);
    }

    public function store(Request $request) {
        $validate = Validator::make(
            $request->all(),
            Product::getRules($request),
            Product::getTranslate()
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo hàng hóa thất bại!";
            return Response::json($json);
        }

        $base_exist = false;
        $duplicate_base = false;
        foreach($request->units as $u) {
            if ($u['is_base'] == 'true') {
                if ($base_exist) $duplicate_base = true;
                $base_exist = true;
            }
        }

        if (!$base_exist) {
            $json->success = false;
            $json->message = "Chưa có đơn vị cơ bản!";
            return Response::json($json);
        }
        if ($duplicate_base) {
            $json->success = false;
            $json->message = "Không thể chọn nhiều đơn vị cơ bản!";
            return Response::json($json);
        }

        if (!$this->validateRecipe($request->recipe_products)) {
            $json->success = false;
            $json->message = "Công thức chứa hàng hóa không hợp lệ!";
            return Response::json($json);
        }

        if (!$this->validateAccessory($request->accessories)) {
            $json->success = false;
            $json->message = "Phụ kiện chứa hàng hóa không hợp lệ!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            Product::createRecord($request);

            DB::commit();

            $json->success = true;
			$json->message = "Tạo hàng hóa thành công!";
			return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";
        return Response::json($json);
    }

    public function history($id)
    {
        $product = Product::findOrFail($id);
        $units = Unit::all();

        $versions = ProductVersion::where('product_versions.product_id', $id)
            ->select(['id', 'created_at as time', 'product_id', 'created_by'])
            ->with([
                'histories' => function ($q) use ($id) {
                    $q->where('product_id', $id);
                },
                'user' => function($q) {
                    $q->with([
                        'info' => function($q1) {
                            $q1->select(['id', 'fullname', 'image']);
                        }
                    ])->select(['id', 'employee_info_id', 'image']);
                }
            ])
            ->orderBy('id', 'DESC')
            ->get();

        $versions = $versions->map(function ($item, $key) {
           $item->idx = $key;
           return $item;
        });

        return view('products.history',  compact(['versions', 'product', 'units']));
    }

    public function edit($id)
    {
        try {
            $product = Product::getDataForEdit($id);
            $product->group_ids_use = $product->groupsUse()->pluck('productable_id')->toArray();
            $product->vehicle_manufact_ids = $product->vehicleManufacts()->pluck('productable_id')->toArray();
            $product->vehicle_brand_ids = $product->vehicleBrands()->pluck('productable_id')->toArray();
            $product->vehicle_model_ids = $product->vehicleModels()->pluck('productable_id')->toArray();
            $product->vehicle_life_ids = $product->vehicleLifes()->pluck('productable_id')->toArray();

            // trả về vehicle_models (gắn thêm vehicle_life_ids vào từng model)
            $product->vehicle_models = $product->getModelLifes();

            if (!$product->canEdit()) {
                $message = array(
                    "message" => "Không có quyền sửa hàng này!",
                    "alert-type" => "warning"
                );
                return redirect()->route('proList')->with($message);
            }

            $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
            $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
            $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
            $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
            $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
            $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
            $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
            $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $units = Unit::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();


            return view('products.edit',  compact(['product', 'units', 'brands', 'manufactures',
                'origins', 'groups', 'models', 'barcodes', 'suppliers', 'groupClassify',
                'scopes', 'chapters', 'job_groups', 'clusters']));
        }catch (Exception $exception) {
            dd($exception->getMessage());
        }

    }

    public function show($id)
    {
        $product = Product::getDataForEdit($id);
        $product->group_ids_use = $product->groupsUse()->pluck('productable_id')->toArray();
        $product->vehicle_manufact_ids = $product->vehicleManufacts()->pluck('productable_id')->toArray();
        $product->vehicle_brand_ids = $product->vehicleBrands()->pluck('productable_id')->toArray();
        $product->vehicle_model_ids = $product->vehicleModels()->pluck('productable_id')->toArray();
        $product->vehicle_life_ids = $product->vehicleLifes()->pluck('productable_id')->toArray();

        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $units = Unit::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

        return view('products.show',  compact(['product', 'units', 'brands', 'manufactures',
            'origins', 'groups', 'models', 'barcodes', 'suppliers', 'groupClassify',
            'scopes', 'chapters', 'job_groups', 'clusters']));
    }

    public function copy($id) {
        $product = Product::getDataForEdit($id);
        $product->group_ids_use = $product->groupsUse()->pluck('productable_id')->toArray();
        $product->vehicle_manufact_ids = $product->vehicleManufacts()->pluck('productable_id')->toArray();
        $product->vehicle_brand_ids = $product->vehicleBrands()->pluck('productable_id')->toArray();
        $product->vehicle_model_ids = $product->vehicleModels()->pluck('productable_id')->toArray();
        $product->vehicle_life_ids = $product->vehicleLifes()->pluck('productable_id')->toArray();

        foreach ($product->units as $unit) {
            foreach ($unit->prices as $price) {
                $price->price = 1;
            }
        }
        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $units = Unit::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

        return view('products.copy',  compact(['product', 'units', 'brands', 'manufactures',
            'origins', 'groups', 'models', 'barcodes', 'suppliers', 'groupClassify',
            'scopes', 'chapters', 'job_groups', 'clusters']));
    }

    public function update(Request $request, $id) {
        $rule = [
            'name' => [
                'required', 'max:180',
                Rule::unique('products')->where(function ($query) use ($request) {
                    return $query->where('model_id', $request->model_id);
                })->ignore($id),
            ],
            'english_name' => 'nullable|max:180',
            'barcode' => 'nullable|max:15',
            'product_type' => 'required',
            'model_id' => 'required|exists:product_models,id',
            // 'barcodes' => 'nullable|array',
            // 'barcodes.*' => 'nullable|exists:barcodes,id',
            'barcode_id' => 'nullable|exists:barcodes,id',
            'group_id' => 'required|exists:groups,id',
            'product_cate' => 'nullable',
            'manufacture_id' => 'required|exists:manufactures,id',
            'brand_id' => 'required|exists:brands,id',
            'origin_id' => 'required|exists:origins,id',
            'company_id' => 'required|exists:companies,id',
            'guarantee' => 'nullable|numeric|min:0|max:99',
            'norm' => 'nullable|numeric|min:0|max:1000|not_in:1000',
            'tech_coefficient' => 'nullable|numeric|min:1|max:1000',
            'avatar' => 'required',
            'units' => 'required|array|min:1',
            'units.*.unit_id' => 'required|exists:units,id|distinct',
//            'units.*.unit_coefficient' => 'required|numeric|min:0|max:999999999|not_in:0',

            'units.*.sale_max_percent_coefficient' => 'required|numeric|min:0|max:999999999999|not_in:0',

            'units.*.cost_price' => 'required|numeric|min:0|max:999999999999',
            'units.*.buy_price' => 'nullable|numeric|min:0|max:999999999999',
            'units.*.is_base' => 'required',
            'units.*.prices' => 'required|array|min:1',
            'units.*.prices.*.price_type_id' => 'required|exists:price_types,id',
            'units.*.prices.*.price' => 'required|numeric|min:0|max:999999999999',
            'units.*.prices.*.coefficient' => 'required|numeric|min:0|max:99',
            'units.*.prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',

            'units.*.prices.*.expected_prices' => 'nullable|array|min:1|max:1',
            'units.*.prices.*.expected_prices.*.price' => 'required|numeric|min:0|max:999999999999',
            'units.*.prices.*.expected_prices.*.coefficient' => 'required|numeric|min:0|max:99',
            'units.*.prices.*.expected_prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
            'units.*.prices.*.expected_prices.*.effect_date' => 'required|date|after:today',

            'attribute' => 'sometimes|required',
            'attribute.*.attribute_id' => 'required|exists:attributes,id',
            'attribute.*.value' => 'required_if:attribute.*.require,true|max:255',
            'attribute.*.unittech_id' => 'required_if:attribute.*.require,true|nullable|exists:unitteches,id',
            'videos' => 'nullable|array',
            'videos.*.name' => 'nullable|max:255',
            'videos.*.url' => 'nullable|max:255|regex:/^http(s*):\/\/.*?$/',
            'galleries' => 'nullable|array',
            'suppliers' => 'nullable|array',
            'suppliers.*' => 'nullable|exists:customers,id',
            'customs_name' => 'nullable|max:255',
            'hs_code' => 'nullable|regex:/^\d{3,12}$/',
            'import_tax' => 'nullable|numeric|between:0,100',
            'import_tax_has_co' => 'nullable|numeric|between:0,100',
            'min_buy_qty' => 'nullable|min:0|max:999999',
            'min_stock_qty' => 'nullable|min:0|max:999999',

            'recipe_products' => 'nullable|array',
            'recipe_products.*.product_id' => 'required|exists:products,id',
            'recipe_products.*.qty' => 'required|numeric|min:1|max:999999',
            'accessories' => 'nullable|array',
            'accessories.*.product_id' => 'required|exists:products,id',
            'accessories.*.unit_id' => 'required|exists:units,id',
            'accessories.*.qty' => 'required|numeric|min:1|max:999999',
            'install_accessories' => 'nullable|array',
            'install_accessories.*.product_id' => 'required|exists:products,id',
            'install_accessories.*.unit_id' => 'required|exists:units,id',
            'install_accessories.*.qty' => 'required|numeric|min:1|max:999999',

			'company_coefficients' => 'nullable|array',
            'company_coefficients.*.company_id' => 'required|distinct|exists:companies,id',
            'company_coefficients.*.coefficient' => 'required|numeric|min:0|not_in:0|max:999999',

			'repair_accessories' => 'nullable|array',
            'repair_accessories.*.product_id' => 'required|exists:products,id',

            'rate_liquidation' => 'nullable|min:0|max:99|regex:/^[0-9]+(\.[0-9][0-9]?)?$/',
            'environment_tax_coefficient' => 'required_if:need_environment_tax,true|nullable|numeric|min:1|max:999999',
            'tech_attachments' => 'nullable|array|min:0',
            'tech_attachments.*.attachment_type_id' => 'required|exists:attachment_types,id',
            'tech_attachments.*.attachments' => 'nullable|array',
            'tech_attachments.*.attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png,docx|max:10240',

			'weight' => 'nullable|numeric|min:0|not_in:0',
			'size' => 'nullable|numeric|min:0|not_in:0',

//            'group_ids_use' => 'required_if:product_type,accessories|nullable|array|min:1',
            'group_ids_use' => 'nullable|array|min:1',
            'group_ids_use.*' => 'required|exists:groups,id',
            'product_ids_use' => 'nullable|array|min:1',
            'product_ids_use.*' => 'required|exists:products,id',

            'vehicle_manufact_ids' => 'required_if:product_type,automotive_parts|nullable|array|min:1',
            'vehicle_manufact_ids.*' => 'required|exists:vehicle_manufacts,id',
//            'vehicle_brand_ids' => 'required_if:product_type,automotive_parts|nullable|array|min:1',
//            'vehicle_brand_ids.*' => 'required|exists:vehicle_brands,id',
//            'vehicle_model_ids' => 'required_if:product_type,automotive_parts|nullable|array|min:1',
//            'vehicle_model_ids.*' => 'required|exists:vehicle_models,id',
//            'vehicle_life_ids' => 'required_if:product_type,automotive_parts|nullable|array|min:1',
//            'vehicle_life_ids.*' => 'required|exists:vehicle_life,id',
            'vat_percent' => 'nullable|numeric|between:0,100',
            'antidump_duty' => 'nullable|numeric|between:0,100'
        ];

        $unitsRequest = $request->get('units');
        foreach ($unitsRequest as $k => $unit_req) {
            if($unit_req['is_base'] == 'false') {
                $rule['units.'.$k.'.'.'unit_coefficient'] = 'required|not_in:1,0';
            } else {
                $rule['units.'.$k.'.'.'unit_coefficient'] = 'required|numeric|min:0|max:999999999|not_in:0';
            }
        }

        $translate = [
            'name.required' => 'Tên hàng hóa bắt buộc phải nhập',
            'name.max' => 'Không được vượt quá 180 ký tự',
            'name.unique' => 'Tên hàng hóa đã tồn tại trên hệ thống',
            'english_name.max' => 'Không được vượt quá 180 ký tự',
            'barcode.max' => 'Không được vượt quá 15 ký tự',
            'model_id.required' => 'Model bắt buộc phải nhập',
            'model_id.exists' => 'Không tồn tại trên hệ thống',
            'product_type.required' => 'Bắt buộc phải chọn',
            'group_id.required' => 'Nhóm bắt buộc phải nhập',
            'group_id.exists' => 'Nhóm không tồn tại trên hệ thống',
            'product_cate.required' => 'Bắt buộc phải chọn',
            'manufacture_id.required' => 'Hãng sản xuất bắt buộc phải nhập',
            'manufacture_id.exists' => 'Hãng sản xuất không tồn tại trên hệ thống',
            'brand_id.required' => 'Thương hiệu bắt buộc phải nhập',
            'brand_id.exists' => 'Thương hiệu không tồn tại trên hệ thống',
            'origin_id.required' => 'Xuất xứ bắt buộc phải nhập',
            'origin_id.exists' => 'Xuất xứ không tồn tại trên hệ thống',
            'guarantee.numeric' => 'Thời gian bảo hành không hợp lệ',
            'guarantee.min' => 'Thời gian bảo hành phải lớn hơn hoặc bằng 0',
            'guarantee.max' => 'Thời gian bảo hành phải nhỏ hơn hoặc bằng 99',
            'norm.numeric' => 'Định mức công lắp đặt không hợp lệ',
            'norm.min' => 'Định mức công lắp đặt phải lớn hơn hoặc bằng 0',
            'norm.max' => 'Định mức công lắp đặt phải nhỏ hơn 1000',
            'norm.not_in' => 'Định mức công lắp đặt phải nhỏ hơn 1000',
            'avatar.required' => 'Bắt buộc phải chọn',
            'rate_liquidation.regex' => '% giảm giá chưa đúng định dạng',
            'units.required' => 'Bắt buộc phải nhập',
            'units.array' => 'Không hợp lệ',
            'units.min' => 'Bắt buộc phải nhập',
            'units.*.unit_id.required' => 'Bắt buộc phải nhập',
            'units.*.unit_id.distinct' => 'Không được chọn trùng',

            'units.*.unit_coefficient.required' => 'Bắt buộc phải nhập',
            'units.*.unit_coefficient.numeric' => 'Không hợp lệ',
            'units.*.unit_coefficient.min' => 'Không hợp lệ',
            'units.*.unit_coefficient.max' => 'Không hợp lệ',

            'units.*.sale_max_percent_coefficient.required' => 'Bắt buộc phải nhập',
            'units.*.sale_max_percent_coefficient.numeric' => 'Không hợp lệ',
            'units.*.sale_max_percent_coefficient.min' => 'Không hợp lệ',
            'units.*.sale_max_percent_coefficient.max' => 'Không hợp lệ',
            'units.*.sale_max_percent_coefficient.not_in' => 'Không hợp lệ',

            'units.*.cost_price.required' => 'Bắt buộc phải nhập',
            'units.*.cost_price.numeric' => 'Không hợp lệ',
            'units.*.cost_price.min' => 'Không hợp lệ',
            'units.*.cost_price.max' => 'Không hợp lệ',

            'units.*.prices.*.price.required' => 'Bắt buộc phải nhập',
            'units.*.prices.*.price.numeric' => 'Không hợp lệ',
            'units.*.prices.*.price.min' => 'Không hợp lệ',
            'units.*.prices.*.price.max' => 'Không hợp lệ',
            'units.*.prices.*.coefficient.required' => 'Bắt buộc phải nhập',
            'units.*.prices.*.coefficient.numeric' => 'Không hợp lệ',
            'units.*.prices.*.coefficient.min' => 'Không hợp lệ',
            'units.*.prices.*.coefficient.max' => 'Không hợp lệ',
            'units.*.prices.*.sale_max_percent.numeric' => 'Không hợp lệ',
            'units.*.prices.*.sale_max_percent.min' => 'Không hợp lệ',
            'units.*.prices.*.sale_max_percent.max' => 'Không hợp lệ',

            'units.*.prices.*.expected_prices.*.price.required' => 'Bắt buộc phải nhập',
            'units.*.prices.*.expected_prices.*.price.numeric' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.price.min' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.price.max' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.coefficient.required' => 'Bắt buộc phải nhập',
            'units.*.prices.*.expected_prices.*.coefficient.numeric' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.coefficient.min' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.coefficient.max' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.sale_max_percent.numeric' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.sale_max_percent.min' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.sale_max_percent.max' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.effect_date.required' => 'Bắt buộc phải nhập',
            'units.*.prices.*.expected_prices.*.effect_date.date' => 'Không hợp lệ',
            'units.*.prices.*.expected_prices.*.effect_date.after' => 'Phải chọn ngày tương lai',

            'attribute.*.value.required_if' => 'Giá trị bắt buộc phải nhập',
            'attribute.*.value.max' => 'Giá trị không được vượt quá 255 ký tự',
            'attribute.*.unittech_id.required_if' => 'Đơn vị bắt buộc phải nhập',
            'attribute.*.unittech_id.exists' => 'Đơn vị không tồn tại trên hệ thống',
            'videos.array' => 'Video không hợp lệ',
            'videos.*.name.max' => 'Tên video không được quá 255 ký tự',
            'videos.*.url.max' => 'URL video không được quá 255 ký tự',
            'videos.*.url.regex' => 'URL video không đúng định dạng',
            'galleries.array' => 'Ảnh mô tả không hợp lệ',
            'note.max' => 'Không được vượt quá 500 ký tự',
            'suppliers.required' => 'Bắt buộc phải nhập',
            'suppliers.min' => 'Bắt buộc phải nhập',
            'hs_code.regex' => 'Không hợp lệ',

            'recipe_produtcs.*.qty.required' => 'Bắt buộc phải nhập',
            'recipe_produtcs.*.qty.numeric' => 'Không hợp lệ',
            'recipe_produtcs.*.qty.min' => 'Không hợp lệ',
            'recipe_produtcs.*.qty.max' => 'Không hợp lệ',

            'accessories.*.qty.required' => 'Bắt buộc phải nhập',
            'accessories.*.qty.numeric' => 'Không hợp lệ',
            'accessories.*.qty.min' => 'Không hợp lệ',
            'accessories.*.qty.max' => 'Không hợp lệ',

            'environment_tax_coefficient.required_if' => 'Bắt buộc phải nhập',
            'company_id.required' => 'Bắt buộc phải chọn',

//            'group_ids_use.required_if' => 'Bắt buộc phải chọn',
//            'product_ids_use.required_if' => 'Bắt buộc phải chọn',

            'vehicle_manufact_ids.required_if' => 'Bắt buộc phải chọn',
            'vehicle_brand_ids.required_if' => 'Bắt buộc phải chọn',
            'vehicle_model_ids.required_if' => 'Bắt buộc phải chọn',
            'vehicle_life_ids.required_if' => 'Bắt buộc phải chọn',
            'vat_percent.between' => 'Vui lòng nhập giá trị trong khoảng từ 0 đến 100'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();
        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa hàng hóa thất bại!";
            return Response::json($json);
        }
        /** @var Product $product */
        $product = Product::findOrFail($id);

        if (!$product->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền sửa hàng này!";
            return Response::json($json);
        }

        if (!$product->validUnits($request->units)) {
            $json->success = false;
            $json->message = "Dữ liệu đơn vị không khớp!";
            return Response::json($json);
        }

        if (!$this->validateRecipe($request->recipe_products, $product)) {
            $json->success = false;
            $json->message = "Công thức chứa hàng hóa không hợp lệ!";
            return Response::json($json);
        }

        if (!$this->validateAccessory($request->accessories)) {
            $json->success = false;
            $json->message = "Phụ kiện chứa hàng hóa không hợp lệ!";
            return Response::json($json);
        }

        $version_data = Product::getDataForVersion($id);
        DB::beginTransaction();
        try {
            $version = ProductVersion::create([
                'time' => Carbon::now(),
                'product_id' => $product->id,
                'product_data'=> json_encode($version_data),
                'created_by' => Auth::user()->id
            ]);

            $product_video_old = $product->videos_for_history;

            $product->syncVideos($request->videos);

            $product_videos = $product->videos_for_history;

            if($product_video_old != $product_videos){
                $product->createHistoryRecord($version->id, 'videos', $product_video_old, $product_videos);
            }

            $product_attribute_old = $product->attributes_for_history;

            AttributeProduct::where('product_id', $id)->delete();

            if ($request->attribute) {
                foreach ($request->attribute as $item) {
                    if (isset($item['require']) && $item['require'] === 'true') {
                        $product_attribute = [
                            'product_id' => $product->id,
                            'attribute_id' => $item['attribute_id'],
                            'unittech_id' => $item['unittech_id'],
                            'value' => $item['value'],
                            'need_print' => isset($item['need_print']) && $item['need_print'] === 'true',
                            'created_by' => Auth::user()->id
                        ];
                        AttributeProduct::create($product_attribute);
                    }
                }
            }

            $product_attributes = $product->attributes_for_history;

            if($product_attribute_old != $product_attributes){
                $product->createHistoryRecord($version->id, 'attributes', $product_attribute_old, $product_attributes);
            }

            $supplier_old = $product->suppliers_for_history;
            $product->suppliers()->sync($request->suppliers);
            $supplier_new = $product->suppliers_for_history;
            if($supplier_old != $supplier_new){
                $product->createHistoryRecord($version->id, 'suppliers', $supplier_old, $supplier_new);
            }

            $barcode_old = $product->barcodes_for_history;
            $product->barcodes()->sync($request->barcodes);
            $barcode_new = $product->barcodes_for_history;
            if ($barcode_old != $barcode_new){
                $product->createHistoryRecord($version->id, 'barcodes', $barcode_old, $barcode_new);
            }

            // image

            $galleries = [];
            ProductGallery::where('product_id', $id)->delete();

            // upload s3
//            if($request->image) {
//                $product->image()->delete();
//                FileHelper::uploadImageProduct($request->image, 'product_images', $product->id, Product::class, 1);
//            }

            // xóa thumbnail
//            $ids_thumbnail = $product->thumbnails()->pluck('id')->toArray();


//            if($request->thumbnails) {
//                $ids_request_thumbnail = array_column($request->thumbnails, 'id');
//                $diff_ids_thumbnail = array_diff($ids_thumbnail, $ids_request_thumbnail);
//
//                if(count($diff_ids_thumbnail)) {
//                    File::query()->whereIn('id', $diff_ids_thumbnail)->delete();
//                }
//            } else {
//                File::query()->where(['fileable_id' => $product->id, 'fileable_type' => Product::class, 'type' => 2])->delete();
//            }

            if ($request->galleries) {
//                FileHelper::uploadFiles($request->galleries, 'product_images', $product->id, Product::class, 2);

                foreach ($request->galleries as $item) {

                    $gallery = [
                        'product_id' => $product->id,
                        'name' => '',
                        'status' => 1,
                        'url' => $item,
                        'created_by' => Auth::user()->id
                    ];
                    array_push($galleries, $gallery);
                }
                ProductGallery::insert($galleries);
            }

            // end image
            $accessories_old = $product->accessories_for_history;
            $product->syncAccessories($request->accessories);
            $accessories_new = $product->accessories_for_history;
            if (json_encode($accessories_old) != json_encode($accessories_new)){
                $product->createHistoryRecord($version->id, 'accessories', json_encode($accessories_old), json_encode($accessories_new));
            }

            $install_accessories_old = $product->install_accessories_for_history;
            $product->syncInstallAccessories($request->install_accessories);
            $install_accessories_new = $product->install_accessories_for_history;
            if (json_encode($install_accessories_old) != json_encode($install_accessories_new)){
                $product->createHistoryRecord($version->id, 'install_accessories', json_encode($install_accessories_old), json_encode($install_accessories_new));
            }

			$repair_accessories_old = $product->repair_accessories_for_history;
            $product->syncRepairAccessories($request->repair_accessories);
            $repair_accessories_new = $product->repair_accessories_for_history;
            if (json_encode($repair_accessories_old) != json_encode($repair_accessories_new)){
                $product->createHistoryRecord($version->id, 'repair_accessories', json_encode($repair_accessories_old), json_encode($repair_accessories_new));
            }

            $recipe_old = $product->recipe_for_history;
            $product->syncRecipeProducts($request->recipe_products);
            $recipe_new = $product->recipe_for_history;
            if (json_encode($recipe_old) != json_encode($recipe_new)){
                $product->createHistoryRecord($version->id, 'recipe', json_encode($recipe_old), json_encode($recipe_new));
            }

            $tech_attachments_old = $product->tech_attachments_for_history;
            $product->syncTechAttachments($request->tech_attachments);
            $tech_attachments_new = $product->tech_attachments_for_history;
            if (json_encode($tech_attachments_old) != json_encode($tech_attachments_new)){
                $product->createHistoryRecord($version->id, 'tech_attachments', json_encode($tech_attachments_old), json_encode($tech_attachments_new));
            }

			$company_coefficients_old = $product->company_coefficients_for_history;
            $product->syncCompanyCoefficients($request->company_coefficients);
            $company_coefficients_new = $product->company_coefficients_for_history;
            if (json_encode($company_coefficients_old) != json_encode($company_coefficients_new)){
                $product->createHistoryRecord($version->id, 'company_coefficients', json_encode($company_coefficients_old), json_encode($company_coefficients_new));
            }

            if (Auth::user()->can('Quản lý giá')) {
                $unit_old = $product->units_for_history;
                foreach($request->units as $u) {
                    if (isset($u['id'])) {
                        $unit = ProductUnit::findOrFail($u['id']);
                    } else {
                        $unit = new ProductUnit();
                        $unit->product_id = $product->id;
                        $unit->unit_id = $u['unit_id'];
                        $unit->unit_coefficient = $u['unit_coefficient'];
                        $unit->is_base = false;
                    }
                    // if (isset($u['id'])) {
                    //     $unit = ProductUnit::findOrFail($u['id']);
                    // } else {
                    //     $unit = new ProductUnit();
                    //     $unit->product_id = $product->id;
                    //     $unit->is_base = false;
                    // }
                    // $unit->unit_id = $u['unit_id'];
                    // $unit->unit_coefficient = $u['unit_coefficient'];
                    $unit->cost_price = $u['cost_price'];
                    $unit->buy_price = setDefault($u, 'buy_price');
                    $unit->sale_max_percent_coefficient = $u['sale_max_percent_coefficient'];
                    $unit->liquidation_sale_max_percent = $u['liquidation_sale_max_percent'] ?? 0;
                    $unit->according_base_price = isset($u['according_base_price']) && $u['according_base_price'] == 'true' ? 1 : 0;
                    $unit->save();
                    foreach($u['prices'] as $p) {
                        $price = ProductUnitPrice::where('price_type_id', $p['price_type_id'])
                            ->where('product_unit_id', $unit->id)
                            ->first();
                        if (!$price) $price = new ProductUnitPrice();
                        $price->price_type_id = $p['price_type_id'];
                        $price->product_unit_id = $unit->id;
                        $price->price = $p['price'];
                        $price->coefficient = $p['coefficient'];
                        $price->sale_max_percent = $p['sale_max_percent'] ?? 0;
                        $price->save();

                        if (isset($p['expected_prices'])) {
                            $exists = array_filter(array_map("getId", $p['expected_prices']));
                            ProductExpectedPrice::where('unit_price_id', $price->id)
                                ->whereNotIn('id', $exists)
                                ->where('effect_date', '>', date('Y-m-d'))
                                ->delete();
                            foreach($p['expected_prices'] as $e) {
                                $expected_price = new ProductExpectedPrice();
                                if (isset($e['id'])) {
                                    $expected_price = ProductExpectedPrice::find($e['id']);
                                }
                                if (!$expected_price) $expected_price = new ProductExpectedPrice();;
                                $expected_price->unit_price_id = $price->id;
                                $expected_price->price = $e['price'];
                                $expected_price->coefficient = $e['coefficient'];
                                $expected_price->sale_max_percent = $e['sale_max_percent'] ?? 0;
                                $expected_price->effect_date = $e['effect_date'];
                                $expected_price->status = 2;
                                $expected_price->save();
                            }
                        } else {
                            ProductExpectedPrice::where('unit_price_id', $price->id)
                                ->where('effect_date', '>', date('Y-m-d'))
                                ->delete();
                        }
                    }
                }
                $unit_new = $product->units_for_history;

                if(json_encode($unit_old) != json_encode($unit_new)){
                    $product->createHistoryRecord($version->id, 'units', json_encode($unit_old), json_encode($unit_new));
                }
            }

            $product->name = $request->name;
            $product->common_name = $request->common_name;
            $product->english_name = $request->english_name;
            $product->barcode = $request->barcode;
            $product->status = 1;
            $product->product_type = $request->product_type;
            $product->model_id = $request->model_id;
            $product->guarantee = $request->guarantee;
            $product->guarantee_type = $request->guarantee_type;
            $product->brand_id = $request->brand_id;
            $product->barcode_id = $request->barcode_id;
            $product->manufacture_id = $request->manufacture_id;
            $product->origin_id = $request->origin_id;
            $product->company_id = $request->company_id;
            $product->group_id = $request->group_id;
            $product->product_attributes = $request->product_attributes;
            $product->norm = $request->norm;
            $product->tech_coefficient = $request->tech_coefficient;
            $product->avatar = $request->avatar;
            $product->note = $request->note;
            $product->product_cate = json_encode($request->product_cate ?? []);
            $product->customs_name = $request->customs_name;
            $product->hs_code = $request->hs_code;
            $product->import_tax = $request->import_tax;
            $product->import_tax_has_co = $request->import_tax_has_co;
            $product->antidump_duty = $request->antidump_duty;
            $product->min_buy_qty = $request->min_buy_qty;
            $product->min_stock_qty = $request->min_stock_qty ? $request->min_stock_qty : 0;
            $product->promotion = $request->promotion == 'true' ? 1 : 0;
            $product->need_environment_tax = $request->need_environment_tax == 'true' ? 1 : 0;
            $product->environment_tax_coefficient = $request->environment_tax_coefficient ? $request->environment_tax_coefficient : 1;
            $product->standard_accessories = $request->standard_accessories;
            $product->rate_liquidation =  $request->rate_liquidation;
			$product->weight = $request->weight;
			$product->size = $request->size;
            $product->vat_percent = $request->vat_percent;
            $product->saveHistory($version->id);

            $product->save();

            $product->groupsUse()->sync($request->group_ids_use);
            $product->productsUse()->sync($request->product_ids_use);
            $product->vehicleManufacts()->sync($request->vehicle_manufact_ids);
            $product->vehicleBrands()->sync($request->vehicle_brand_ids);
            $product->vehicleModels()->sync($request->vehicle_model_ids);

//            $product->vehicleLifes()->sync($request->vehicle_life_ids);

            if(@$request->vehicle_models) {
                $product->syncVehicleModelLife($request->vehicle_models);
            }

            $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
            if (count($saveHistory) == 0) {
                $version->delete();
            }

            DB::commit();

            $json->success = true;
			$json->message = "Sửa hàng hóa thành công!";
			return Response::json($json);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";
        return Response::json($json);
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);
		$can_delete = $product->canDelete();
        if (!$can_delete->success) {
            $message = array(
                "message" => $can_delete->message,
                "alert-type" => "warning"
            );
            return redirect()->route('proList')->with($message);
        }
        $product->status = 0;
        $product->save();
        $message = array(
            "message" => "Xóa hàng hóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('proList')->with($message);
    }

    public function restore($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 1;
        $product->save();
        $message = array(
            "message" => "Khôi phục hàng hóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('products.deleted')->with($message);
    }

    // Import Excel
	public function importExcel(Request $request) {
		$validate = Validator::make(
			$request->all(),
			[
                'file' => 'required|file|mimes:xlsx,xls',
			],
			[
				'file.required' => 'Không được để trống',
				'file.file' => 'Không hợp lệ',
				'file.mimes' => 'Không hợp lệ',
			]
		);

		$json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
			$import = new ProductsImport($request->file('file'));
			Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
                'invalid' => $import->getInvalidCount(),
                'invalid_rows' => $import->getInvalidRows(),
            ];
            $json->message = "Import thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    // Import Excel Hàng hóa Zitec
	public function importExcelZitecProduct(Request $request) {
        // $filePath = public_path('excel_product_zitec/zitec_products_16_10_24.xlsx');
        // $filePath = public_path('excel_product_zitec/zitec_vat_tu_products_21_10_2024.xlsx');
        // $filePath = public_path('excel_product_zitec/zitec_hanghoa_bosung_doi_model_31_10_2024.xlsx');
        $filePath = public_path('excel_product_zitec/zitec_rang_bosung_doi_model_31_10_2024.xlsx');

		$json = new stdClass();

        if (!file_exists($filePath)) {
            $json->success = false;
            $json->message = "File không tồn tại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
			$import = new ProductsImportZitec($filePath);
			Excel::import($import, $filePath);

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
                'invalid' => $import->getInvalidCount(),
                'invalid_rows' => $import->getInvalidRows(),
            ];
            $json->message = "Import thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    // Import Excel
	public function importExcelInstallWork(Request $request) {
		$validate = Validator::make(
			$request->all(),
			[
                'file' => 'required|file|mimes:xlsx,xls',
			],
			[
				'file.required' => 'Không được để trống',
				'file.file' => 'Không hợp lệ',
				'file.mimes' => 'Không hợp lệ',
			]
		);

        // $json = new stdClass();
        if ($validate->fails()) {
            return $this->responseErrors('Import thất bại!', $validate->errors());
        }
        DB::beginTransaction();
        try {
            // Kiểm tra xem request có chứa file không
            if ($request->hasFile('file')) {
                // Lưu trữ tệp trên ổ đĩa
                $filePath = $request->file('file')->store('uploads');

                InstallWorkImportJob::dispatch($filePath, auth()->user());
            }


            DB::commit();

            return $this->responseSuccess([], 'File đã được tải lên và đang được xử lý');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Đã có lỗi xảy ra!');
        }
    }

    public function expectedPrices()
    {
        $prices = ProductExpectedPrice::where('effect_date', date('Y-m-d'))->get();
        return view('products.expectedPrices', compact(['prices']));
    }

    public function manualUpdatePrices() {
        DB::beginTransaction();
        try {
            $prices = ProductExpectedPrice::where('effect_date', date('Y-m-d'))->where('status', 2)->get();
            foreach($prices as $index => $p) {
                $product_id = $p->unit_price->product_unit->product_id;
                $product = Product::find($product_id);
                $version_data = Product::getDataForVersion($product_id);
                $version = ProductVersion::create([
                    'time' => Carbon::now(),
                    'product_id' => $product->id,
                    'product_data'=> json_encode($version_data),
                    'created_by' => $p->created_by
                ]);
                $unit_old = $product->units_for_history;

                $price = ProductUnitPrice::find($p->unit_price_id);
                $price->coefficient = $p->coefficient;
                $price->price = $p->price;
                $price->sale_max_percent = $p->sale_max_percent;
                $price->save();

                $unit_new = $product->units_for_history;

                if (json_encode($unit_old) != json_encode($unit_new)){
                    $product->createHistoryRecord($version->id, 'units', json_encode($unit_old), json_encode($unit_new));
                }

                $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
                if (count($saveHistory) == 0) {
                    $version->delete();
                }

                $p->status = 1;
                $p->save();
            }

            DB::commit();

            $message = array(
                "message" => "Cập nhật thành công!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "danger"
            );
            return redirect()->back()->with($message);
        }
    }

    // Màn cập nhật nhanh giá hàng hóa
    public function editPrices()
    {
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'ASC')->get();
        return view('products.editPrices', compact(['manufactures', 'models']));
    }

    public function priceUpdating()
    {
        return view('products.price_updating', compact([]));
    }

    // Lấy danh sách hàng hóa và giá để sửa
    public function getProductsAndPrices(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $products = Product::from('products as p')
			->join('product_models as pm', 'p.model_id', '=', 'pm.id')
			->select(['p.id', 'p.name', 'p.model_id', 'p.code', 'p.product_cate', 'p.manufacture_id', 'p.status', 'p.norm', 'pm.name as model_name'])
            ->with([
                'units' => function($q) use ($request) {
                    $select = [
                        'product_units.id', 'product_units.unit_id', 'product_units.product_id',
                        'product_units.is_base', 'product_units.unit_coefficient', 'units.name'];
                    if (Auth::user()->can('Cập nhật nhanh giá hàng hóa')) array_push($select, 'product_units.cost_price', 'product_units.liquidation_sale_max_percent');
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.is_base', 'DESC')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select($select)
                        ->with([
                            'prices'=> function($q1) {
                                $q1->with([
                                    'expected_prices' => function($q2) {
                                        $q2->where('effect_date', '>', date('Y-m-d'));
                                    }
                                ]);
                            }
                        ]);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                },
                'model' => function($q) {
                    $q->select(['id', 'name']);
                },
                'recipe_products' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->select(['id', 'code', 'barcode_id'])
                                ->with([
                                    'order_code' => function($q2) {
                                        $q2->select(['id', 'name']);
                                    }
                                ]);
                        }
                    ]);
                }
            ]);

        if (!empty($request->name)) {
            $products = $products->where('p.name', 'LIKE', '%'.$request->name.'%');
        }

        if (!empty($request->model)) {
            $products = $products->where('p.model_id', '=', $request->model);
        }

        if (!empty($request->code)) {
            $products = $products->where('p.code', 'LIKE', '%'.$request->code.'%');
        }

        if (!empty($request->manufacture)) {
            $products = $products->where('p.manufacture_id', $request->manufacture);
        }

        if (!empty($request->product_cate)) {
            $products = $products->where('p.product_cate', $request->product_cate);
        }

        if ($request->type == 'updating') {
            $updating_prices = ProductExpectedPrice::where('effect_date', '>', date('Y-m-d'))->pluck('unit_price_id')->toArray();
            $updating_units = ProductUnitPrice::whereIn('id', array_unique($updating_prices))->pluck('product_unit_id')->toArray();
            $updating_products = ProductUnit::whereIn('id', array_unique($updating_units))->pluck('product_id')->toArray();

            $products = $products->whereIn('p.id', array_unique($updating_products));
        } else {
            if (!Auth::user()->can('Cập nhật nhanh giá hàng hóa')) {
                $json->success = true;
                $json->message = "Không có quyền!";
                $json->data = [];
                return Response::json($json);
            }
        }

		if (!empty($request->order) && !empty($request->order['name'])) {
			$col = $request->order['name'];
			$order = empty($request->order['value']) ? 'asc' : $request->order['value'];
			$products = $products->orderBy($col, $order);
		} else {
			$products = $products->orderBy('p.name', 'DESC');
		}

        $products = $products->where('p.status', 1)->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $products;
        return Response::json($json);
    }

    // Cập nhật giá hàng hóa
    public function updatePrice($id, Request $request) {
        $validate = Validator::make(
			$request->all(),
			[
                'cost_price' => 'required|numeric|min:0|max:999999999999',
                'norm' => 'nullable|numeric|min:0|max:1000|not_in:1000',
                'liquidation_sale_max_percent' => 'nullable|numeric|min:0|max:1000|not_in:1000',
                'unit_id' => 'required|exists:units,id',
                'prices' => 'required|array|min:1',
                'prices.*.price_type_id' => 'required|exists:price_types,id',
                'prices.*.coefficient' => 'required|numeric|min:0|max:100|not_in:100',
                'prices.*.price' => 'required|numeric|min:0|max:999999999999',
                'prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
                'prices.*.expected_prices' => 'nullable|array|min:1|max:1',
                'prices.*.expected_prices.*.price' => 'required|numeric|min:0|max:999999999999',
                'prices.*.expected_prices.*.coefficient' => 'required|numeric|min:0|max:99',
                'prices.*.expected_prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
                'prices.*.expected_prices.*.effect_date' => 'required|date|after:today',
			],
			[
				'prices.required' => 'Bắt buộc phải nhập',
				'prices.array' => 'Không hợp lệ',
                'prices.min' => 'Không hợp lệ',
                'unit_id.required' => 'Bắt buộc phải chọn',
                'cost_price.required' => 'Bắt buộc phải nhập',
				'cost_price.numeric' => 'Không hợp lệ',
                'cost_price.min' => 'Bắt buộc phải nhập',
                'cost_price.max' => 'Không được vượt quá 12 chữ số',
				'norm.numeric' => 'Không hợp lệ',
                'norm.min' => 'Không hợp lệ',
                'norm.max' => 'Không hợp lệ',
                'prices.*.coefficient.required' => 'Bắt buộc phải nhập',
				'prices.*.coefficient.numeric' => 'Không hợp lệ',
                'prices.*.coefficient.min' => 'Bắt buộc phải nhập',
                'prices.*.coefficient.max' => 'Không được vượt quá 2 chữ số trước dấu phẩy',
                'prices.*.coefficient.not_in' => 'Không hợp lệ',
                'prices.*.price.required' => 'Bắt buộc phải nhập',
				'prices.*.price.numeric' => 'Không hợp lệ',
                'prices.*.price.min' => 'Bắt buộc phải nhập',
                'prices.*.price.max' => 'Không được vượt quá 12 chữ số',
                'prices.*sale_max_percent.numeric' => 'Không hợp lệ',
                'prices.*sale_max_percent.min' => 'Không hợp lệ',
                'prices.*sale_max_percent.max' => 'Không hợp lệ',
                'prices.*.expected_prices.*.price.required' => 'Bắt buộc phải nhập',
                'prices.*.expected_prices.*.price.numeric' => 'Không hợp lệ',
                'prices.*.expected_prices.*.price.min' => 'Không hợp lệ',
                'prices.*.expected_prices.*.price.max' => 'Không hợp lệ',
                'prices.*.expected_prices.*.coefficient.required' => 'Bắt buộc phải nhập',
                'prices.*.expected_prices.*.coefficient.numeric' => 'Không hợp lệ',
                'prices.*.expected_prices.*.coefficient.min' => 'Không hợp lệ',
                'prices.*.expected_prices.*.coefficient.max' => 'Không hợp lệ',
                'prices.*.expected_prices.*.sale_max_percent.numeric' => 'Không hợp lệ',
                'prices.*.expected_prices.*.sale_max_percent.min' => 'Không hợp lệ',
                'prices.*.expected_prices.*.sale_max_percent.max' => 'Không hợp lệ',
                'prices.*.expected_prices.*.effect_date.required' => 'Bắt buộc phải nhập',
                'prices.*.expected_prices.*.effect_date.date' => 'Không hợp lệ',
                'prices.*.expected_prices.*.effect_date.after' => 'Phải chọn ngày tương lai',
			]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Cập nhật thất bại!";
            return Response::json($json);
        }

        $product = Product::findOrFail($id);

        if (!$product->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền sửa hàng này!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $version_data = Product::getDataForVersion($id);

            $version = ProductVersion::create([
                'time' => Carbon::now(),
                'product_id' => $product->id,
                'product_data'=> json_encode($version_data),
                'created_by' => Auth::user()->id
            ]);

            $unit_old = $product->units_for_history;

            $unit = ProductUnit::where('product_id', $product->id)
                ->where('unit_id', $request->unit_id)
                ->firstOrFail();
            foreach($request->prices as $p) {
                $price = ProductUnitPrice::where('price_type_id', $p['price_type_id'])
                    ->where('product_unit_id', $unit->id)
                    ->first();
                if (!$price) $price = new ProductUnitPrice();
                $price->price_type_id = $p['price_type_id'];
                $price->product_unit_id = $unit->id;
                $price->price = $p['price'];
                $price->coefficient = $p['coefficient'];
                $price->sale_max_percent = $p['sale_max_percent'] ?? 0;
                $price->save();

                if (isset($p['expected_prices'])) {
                    $exists = array_filter(array_map("getId", $p['expected_prices']));
                    ProductExpectedPrice::where('unit_price_id', $price->id)
                        ->whereNotIn('id', $exists)
                        ->where('effect_date', '>', date('Y-m-d'))
                        ->delete();
                    foreach($p['expected_prices'] as $e) {
                        $expected_price = new ProductExpectedPrice();
                        if (isset($e['id'])) {
                            $expected_price = ProductExpectedPrice::find($e['id']);
                        }
                        if (!$expected_price) $expected_price = new ProductExpectedPrice();;
                        $expected_price->unit_price_id = $price->id;
                        $expected_price->price = $e['price'];
                        $expected_price->coefficient = $e['coefficient'];
                        $expected_price->sale_max_percent = $e['sale_max_percent'] ?? 0;
                        $expected_price->effect_date = $e['effect_date'];
                        $expected_price->status = 2;
                        $expected_price->save();
                    }
                } else {
                    ProductExpectedPrice::where('unit_price_id', $price->id)
                        ->where('effect_date', '>', date('Y-m-d'))
                        ->delete();
                }
            }

            $unit->cost_price = $request->cost_price;
            $unit->liquidation_sale_max_percent = $request->liquidation_sale_max_percent;
            $unit->save();

            $unit_new = $product->units_for_history;

            if(json_encode($unit_old) != json_encode($unit_new)){
                $product->createHistoryRecord($version->id, 'units', json_encode($unit_old), json_encode($unit_new));
            }

            $product->norm = $request->norm;

            $product->saveHistory($version->id);
            $product->save();

            $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
            if(count($saveHistory) == 0) {
                $version->delete();
            }

            $json->data = $product->data_with_prices;

            DB::commit();

            $json->success = true;
            $json->message = "Cập nhật thành công";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function getData(Request $request, $id) {
        $product = Product::find($id);

        if (! $product) return $this->responseErrors('Không tìm thấy hàng hóa');
        $json = new stdclass();
        $json->success = true;
        $json->data = $product->data;
        // lấy lỗi của thiết bị
        $error_ids = DeviceErrorProduct::query()->where('product_id', $id)->where('type', 1)->pluck('device_error_id');
        $device_errors = DeviceError::query()->whereIn('id', $error_ids)->get();
        $json->data['device_errors'] = $device_errors;
        if ($request->query_stock == 1) {
            if ($request->warehouse_group_id) {
                $warehouse_ids = Warehouse::where('warehouse_group_id', $request->warehouse_group_id)->pluck('id')->toArray();
            } else if ($request->warehouse_id) {
                $warehouse_ids = $request->warehouse_id ? [$request->warehouse_id] : [];
            } else {
                $warehouse_ids = [];
            }
            $employee_id = $request->employee_id ? $request->employee_id : Auth::user()->id;
            $infoEmployee = auth()->user()->info;
            $ignore_pending = false;
            if($request->is_export_direct == 'true') {
                $ignore_pending = true;
                $accounting_warehouse_ids = AccountingWarehouse::query()
                    ->where('company_id', $infoEmployee->company_id);
                $accounting_warehouse_ids = $accounting_warehouse_ids->where('is_import_export_direct', 1);
            } else {
                $accounting_warehouse_ids = AccountingWarehouse::query()
                    ->whereIn('warehouse_id', $warehouse_ids)
                    ->where('company_id', $infoEmployee->company_id);
            }

            $accounting_warehouse_ids = $accounting_warehouse_ids->pluck('id')->toArray();
            $params = [
                'unit_id' => $request->unit_id,
                'employee_id' => $employee_id,
                'customer_id' => $request->customer_id,
                'ignore_pending' => $ignore_pending,
                'get_by_company' => !!$request->get_by_company
            ];
            $stock = Product::getAccountingStockDetail($id, $accounting_warehouse_ids, $params);
            $json->data['in_stock'] = $stock->in_stock ?? 0;
            if ($request->is_export_direct == 'true') {
                $json->data['in_stock'] = min($stock->in_warehouse ?? 0, $stock->import_direct ?? 0);
            }
            $json->data['in_promotion_stock'] = $stock->in_promotion_stock ?? 0;
            $json->data['in_warehouse'] = $stock->in_warehouse ?? 0;
            $json->data['prepick_qty'] = $stock->prepick_qty ?? 0;
            $json->data['hold_qty'] = $stock->hold_qty ?? 0;
            $json->data['unit_coefficient'] = $stock->unit_coefficient ?? 1;

            // lấy khách hàng
            $customers = Customer::query()->select('customers.id', 'customers.code', 'customers.fullname')
                ->leftJoin('prepick_details', 'prepick_details.customer_id', 'customers.id')
                ->where('prepick_details.qty', '>', 0)
                ->where('prepick_details.product_id', $product->id)
                ->where('prepick_details.employee_id', $request->employee_id)
                ->get();

            $json->data['listCustomers'] = $customers;
        }
        if ($request->check_promo == 1) {
            $exist = PromoCampaignProduct::from('promo_campaign_products as pcp')
                ->join('promo_campaigns as pc', 'pcp.parent_id', '=', 'pc.id')
                ->where('pcp.product_id', $id)
                ->where('pc.status', 1)
                ->where('pc.from_date', '<=', date('Y-m-d'))
                ->where('pc.to_date', '>=', date('Y-m-d'))
                ->first();
            $json->data['has_promo_campaign'] = !!$exist;
        }

        if ($request->request_type == 'begin_accounting_stock') {
            $begining_accounting_stock = BeginningAccountingStock::query()
            ->from('beginning_accounting_stocks as bas')
            ->leftJoin('accounting_warehouses as aw', 'aw.id', '=', 'bas.accounting_warehouse_id')
            ->where('bas.product_id', $id)
            ->where('aw.company_id', auth()->user()->info->company_id)
            ->first();
            if ($begining_accounting_stock) {
                return $this->responseErrors('Hàng hóa đã được khai báo tồn đầu kì');
            }
        }
        if ($request->request_type == 'begin_stock' && $request->warehouse_id && $request->company_id) {
            // check khai tồn đâu kì hay chưa
            $warehouse = Warehouse::query()->find($request->warehouse_id);
            $begining_stock = BeginningStock::query()->where('product_id', $id)->where('warehouse_id', $request->warehouse_id)
            ->where('company_id', $request->company_id)
            ->first();
            if ($begining_stock) {
                return $this->responseErrors('Hàng hóa đã được khai báo tồn đầu kì. Kho :'. $warehouse->code);
            }

            $log = AccountingStockLog::query()->from('accounting_stock_logs as asl')
            ->select([
                DB::raw('SUM(asl.qty_after) as qty_after'),
                'bas.unit_id',
                'bas.unit_coefficient'
            ])
            ->leftJoin('accounting_stocks as ast', 'ast.id', '=', 'asl.accounting_stock_id')
            ->leftJoin('accounting_warehouses as aw', 'aw.id', '=', 'ast.accounting_warehouse_id')
            ->leftJoin('beginning_accounting_stocks as bas', 'bas.id', '=', 'asl.objectable_id')

            ->where('aw.company_id', $request->company_id)
            ->where('ast.product_id', $id)
            ->where('aw.warehouse_id', $request->warehouse_id)
            ->where('asl.type', AccountingStockLog::NHAP_TON_DAU)
            ->groupBy('ast.product_id')
            ->first();

            $json->data['accounting_stock_qty'] = $log ? ($log->qty_after / $log->unit_coefficient) : 0;
            $json->data['accounting_stock_unit_id'] = $log->unit_id ?? '';
        }

        return Response::json($json);
    }

	public function getDataForPriceAsking(Request $request, $id) {
        $product = Product::findOrFail($id);
		$message = "Thêm thành công";
		if ($product->checkPriceAsked()) $message = "Hàng này đã có người hỏi giá";
		return successResponse($message, $product->data);
    }

    public function getDataForInventory(Request $request, $id) {
        $json = new stdclass();
        if (empty($request->warehouses)) {
            $json->success = false;
            $json->message = "Chưa chọn kho";
            return Response::json($json);
        }
        $data = Product::getDataForInventory($id, $request->warehouses, $request->company_rentals ?? []);
        if (!$data) {
            $json->success = false;
            $json->message = "Kho chưa có hàng này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }


    public function getDataForAccountingInventory(Request $request, $id) {
        if ($request->warehouse_id) {
            $warehouses = [$request->warehouse_id];
        } else {
            $warehouses = $request->warehouses;
        }
        if (empty($warehouses)) {
            return $this->responseErrors('Chưa chọn kho');
        }
        $data = Product::getDataForAccountingInventory($id, $warehouses);
        if (!$data) {
            return  $this->responseErrors('Kho chưa có hàng này');
        }
        return $this->responseSuccess($data);
    }

    public function getListDataForAccountingInventory(Request $request) {
        if (!$request->warehouse_id) {
            return $this->responseErrors('Chưa chọn kho');
        }
        $results = [];
        if ($request->products) {
            foreach ($request->products as $product) {
                $data = Product::getDataForAccountingInventory($product['product_id'], $request->warehouse_id);
                $results[] = $data;
            }
        }
        return $this->responseSuccess($results);
    }

    public function getDataForJoin(Request $request, $id) {
        $json = new stdclass();
        $product = Product::findOrFail($id);
        if (!count($product->recipe_products)) {
            $json->success = false;
            $json->message = "Hàng không có công thức";
            return Response::json($json);
        }
        $data = Product::getDataForJoin($id);
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    public function getRecipe(Request $request, $id) {
        $json = new stdclass();
        $product = Product::findOrFail($id);
        if (!count($product->recipe_products)) {
            $json->success = false;
            $json->message = "Hàng không có công thức";
            return Response::json($json);
        }
        $data = [];
        foreach($product->recipe_products as $r) {
            $obj = Product::find($r->product_id)->data;
            $obj['qty'] = $r->qty;
            array_push($data, $obj);
        }
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    public function getAccessories(Request $request, $id) {
        $json = new stdclass();
        $product = Product::findOrFail($id);
        $data = [];
        foreach($product->accessories as $a) {
            $obj = Product::find($a->product_id)->data;
            $obj['qty'] = $a->qty;
            $obj['accessory_unit'] = $a->unit->name;
            array_push($data, $obj);
        }
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    public function updateEnglishName(Request $request, $id) {
        $validate = Validator::make(
			$request->all(),
			[
				'english_name' => 'required|max:255',
			],
			[
				'english_name.required' => 'Bắt buộc phải nhập',
			]
		);

		$json = new stdClass();

		if ($validate->fails()) {
			$json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $product = Product::findOrFail($id);
            $version_data = Product::getDataForVersion($id);
            $version = ProductVersion::create([
                'time' => Carbon::now(),
                'product_id' => $product->id,
                'product_data'=> json_encode($version_data),
                'created_by' => Auth::user()->id
            ]);

            $product->english_name = $request->english_name;

            $product->saveHistory($version->id);

            $product->save();

            $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
            if (count($saveHistory) == 0) {
                $version->delete();
            }

            DB::commit();
            $json->success = true;
            $json->message = "Sửa thành công";
            $json->data = $product;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function updateHSCode(Request $request, $id) {
        $validate = Validator::make(
			$request->all(),
			[
				'hs_code' => 'nullable|regex:/^\d{3,12}$/',
			],
			[
                'hs_code.required' => 'Bắt buộc phải nhập',
                'hs_code.regex' => 'Không hợp lệ'
			]
		);

		$json = new stdClass();

		if ($validate->fails()) {
			$json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $product = Product::findOrFail($id);
            $version_data = Product::getDataForVersion($id);
            $version = ProductVersion::create([
                'time' => Carbon::now(),
                'product_id' => $product->id,
                'product_data'=> json_encode($version_data),
                'created_by' => Auth::user()->id
            ]);

            $product->hs_code = $request->hs_code;

            $product->saveHistory($version->id);

            $product->save();

            $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
            if (count($saveHistory) == 0) {
                $version->delete();
            }

            DB::commit();
            $json->success = true;
            $json->message = "Sửa thành công";
            $json->data = $product;
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function longStock(Request $request) {
        $warehouses = Warehouse::select(['id', 'name', 'code'])->get();
        $houses = House::select(['id', 'name', 'code', 'warehouse_id'])->get();
        $rows = Row::select(['id', 'name', 'code', 'house_id'])->get();
        $spaces = Space::select(['id', 'name', 'code', 'row_id'])->get();
        $positions = Position::select(['id', 'name', 'code', 'warehouse_id', 'space_id'])->get();
        return view('products.long_stock', compact(['warehouses', 'houses', 'rows', 'spaces', 'positions']));
    }

    public function getPriceOfProducts(Request $request) {
        $json = new stdClass();
        if (!$request->products) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $data = [];
        foreach($request->products as $p) {
            if (isset($p['product_id'])) {
                $unit_id = isset($p['unit_id']) ? $p['unit_id'] : null;
                $price = Product::getPriceByUnitAndType($p['product_id'], $unit_id, $request->price_type);
				$company_coefficient = ProductCompanyCoefficient::where('product_id', $p['product_id'])
					->where('company_id', Auth::user()->info->company_id)
					->first();
                array_push($data, [
                    'product_id' => $p['product_id'],
                    'unit_id' => $unit_id,
                    'price' => round($price->price * ($company_coefficient ? $company_coefficient->coefficient : 1) / 1000) * 1000
                ]);
            } else {
                array_push($data, null);
            }
        }
        $json->success = true;
        $json->data = $data;

        return Response::json($json);
    }

    public function validateLanguage(Request $request, $id) {
        $product = Product::findOrFail($id);
        $json = new stdClass();

        $result = true;
        if (!$product->english_name) $result = false;
        foreach($product->list_units as $u) {
            if (!$u->english_name) {
                $result = false;
                break;
            }
        }
        $json->success = $result;
        return Response::json($json);
    }

    public function validateRecipe($recipe_products, $product = null) {
        if (!$recipe_products || ($product && !$product->can_update_recipe)) return true;
        foreach ($recipe_products as $rp) {
            $p = Product::findOrFail($rp['product_id']);
            if ($product && $product->id == $p->id) return false;
        }
        return true;
    }

    public function validateAccessory($accessories, $product = null) {
        if (!$accessories) return true;
        foreach ($accessories as $a) {
            $p = Product::findOrFail($a['product_id']);
            if ($product && $product->id == $p->id) return false;
        }
        return true;
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $product = Product::findOrFail($id);
        $attachments = explode(", ", $product->tech_attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);

        $version_data = Product::getDataForVersion($id);
        $version = ProductVersion::create([
            'time' => Carbon::now(),
            'product_id' => $product->id,
            'product_data'=> json_encode($version_data),
            'created_by' => Auth::user()->id
        ]);

        $product->tech_attachments = join(", ", $attachments);

        $product->saveHistory($version->id);

        $product->save();

        $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
        if (count($saveHistory) == 0) {
            $version->delete();
        }

        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $product;
        return Response::json($json);
    }

	public function getListForReport(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $data = Product::getListForReport($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        $json->data = $data;

        return Response::json($json);
    }

	public function checkNeedVat(Request $request)
    {
        $products = $request->products ?: [];
		$manufacture_ids = Product::whereIn('id', $products)->pluck('manufacture_id')->toArray();
		$need_vat = Manufacture::whereIn('id', $manufacture_ids)->where('has_vat', true)->first();
		if ($need_vat) {
			return errorResponse("Hàng hóa thuộc hãng ".$need_vat->name." cần VAT khi bán");
		} else {
			return successResponse();
		}
    }

    public function searchProductsByKeyword(Request $request)
    {
        $keywords = $request->keywords;
        $q = Product::query()
        ->select(['id', 'name as text']);
        if ($keywords) {
            $q->where('name', 'like', '%'.$keywords.'%');
        }
        $products = $q->orderBy('created_at', 'DESC')
            ->limit(20)
            ->get();
        return $this->responseSuccess($products);
    }

    /**
     * @return \Illuminate\Http\JsonResponse|void
     * hàm task1851
     */
    public function change() {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try{
            $productTypeNosale = Product::query()->where('product_type', 'no_sale')->get();

            foreach ($productTypeNosale as $item) {
                $item->product_type = 'product';
                $item->product_cate = 'hang_khong_ban_duoc';

                $item->save();
            }
            \Illuminate\Support\Facades\DB::commit();
            return response()->json(['success' => true]);

        }catch (Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
        }

    }


    /**
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * view import 23/12/22
     */
    public function viewImport() {
        return view('products.view_import');
    }

    /**
     * @param Request $request
     * @return mixed
     * update vat 10%
     */
    public function updateVatProduct(Request $request) {

        $json = new stdClass();

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $import = new UpdateVat10PercentProduct();

            Excel::import($import, $request->file('import_file'));

            \Illuminate\Support\Facades\DB::commit();

            $json->success = true;
            $json->message = 'Import thành công';
            return Response::json($json);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $json->success = false;
            $json->message = $e->getMessage();
            return Response::json($json);
        }
    }

    /**
     * @param Request $request
     * @return mixed
     * update vat hàng hóa hãng beta
     */
    public function updateVatBetaProduct(Request $request) {

        $json = new stdClass();

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $import = new UpdateVatProductBeta();

            Excel::import($import, $request->file('import_file_2'));

            \Illuminate\Support\Facades\DB::commit();

            $json->success = true;
            $json->message = 'Import thành công';
            return Response::json($json);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $json->success = false;
            $json->message = $e->getMessage();
            return Response::json($json);
        }
    }

    public function viewImportProductExtend() {
        return view('products.view_import_product_extend');
    }


    public function importProductExtend(Request $request) {

        $json = new stdClass();

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
//            $import = new ImportProduct060123();
            $import = new ImportProduct160223();

            Excel::import($import, $request->file('import_file'));

            \Illuminate\Support\Facades\DB::commit();

            $json->success = true;
            $json->message = 'Import thành công';
            $json->invalid_rows = ($import->getInvalidRows());

            return Response::json($json);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            $json->success = false;
            $json->message = $e->getMessage();
            return Response::json($json);
        }
    }

    public function updateListProducts() {
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

        return view('products.update_list_products', compact('origins'));
    }

    public function startUpdateListProducts(Request $request) {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $products = $request->productChecked;

            $validates = [];
            foreach ($products as $product) {
                if(! $product['name']) {
                    $validates[$product['id']]['name'] = 'Bắt buộc nhập';
                }

                if($product['name'] && Product::query()->where([
                        'name' => $product['name'],
                        'model_id' => $product['model_id']
                    ])->whereNotIn('id', [$product['id']])->exists()) {
                    $validates[$product['id']]['name'] = 'Đã tồn tại';
                }

                if(! $product['product_type']) {
                    $validates[$product['id']]['product_type'] = 'Bắt buộc nhập';
                }

                if(! $product['origin_id']) {
                    $validates[$product['id']]['origin_id'] = 'Bắt buộc nhập';
                }

            }

            if(count($validates)) {
                return $this->responseErrors("Cập nhật thất bại", $validates);
            }

            foreach ($products as $product) {
                $productUpdate = Product::query()->where('id', $product['id'])->first();
                $version_data = Product::getDataForVersion($product['id']);
                $version = ProductVersion::create([
                    'time' => Carbon::now(),
                    'product_id' => $productUpdate->id,
                    'product_data'=> json_encode($version_data),
                    'created_by' => auth()->user()->id
                ]);
                $productUpdate->name = $product['name'];
                $productUpdate->english_name = $product['english_name'];
                $productUpdate->product_type = $product['product_type'];
                $productUpdate->product_cate = $product['product_cate'];
                $productUpdate->min_stock_qty = $product['min_stock_qty'];
                $productUpdate->max_stock_qty = $product['max_stock_qty'];
                $productUpdate->origin_id = $product['origin_id'];
                $productUpdate->customs_name = $product['customs_name'];
                $productUpdate->vat_percent = $product['vat_percent'];
                $productUpdate->import_tax = $product['import_tax'];
                $productUpdate->import_tax_has_co = $product['import_tax_has_co'];
                $productUpdate->antidump_duty = $product['antidump_duty'];
                $productUpdate->min_buy_qty = $product['min_buy_qty'];
                $productUpdate->hs_code = $product['hs_code'];
                $productUpdate->barcode_id = $product['barcode_id'];
                $productUpdate->note = $product['note'];
                $productUpdate->updated_by = auth()->user()->id;
                $productUpdate->updated_at = Carbon::now();
                $productUpdate->saveHistory($version->id);
                $productUpdate->save();
                $saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
                if (count($saveHistory) == 0) {
                    $version->delete();
                }
            }

            \Illuminate\Support\Facades\DB::commit();
            return $this->responseSuccess();

        } catch (\Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($exception->getMessage());
        }

    }

    public function getCustomerPrepickByEmployee(Request $request) {
        $customers = Customer::query()
            ->leftJoin('prepick_details', 'prepick_details.customer_id', 'customers.id')
            ->where('prepick_details.qty', '>', 0)
            ->where('prepick_details.product_id', $request->product_id)
            ->where('prepick_details.employee_id', $request->employee_id)
            ->get();

        return $this->responseSuccess($customers);
    }

    public function importLogLink (Request $request) {
        $file_name = $request->file_name;
        return response()->download(public_path('product_logs/'.$file_name.'.log'), 'Log_import_cong_lap_dat.txt');
    }

    public function exportExcelNorm(Request $request) {
        $result = Product::with(['model', 'brand'])->whereNull('norm')->get();
        return (new ProductReportExportNorm())
            ->forData($result)
            ->download('danh_sach_hang_hoa_chua_co_cong_lap_dat.xlsx');
    }


    public function exportProduct(Request $request) {
        $column = [
            'product_type' => 'Tính chất hàng hoá',
            'product_cate' => 'Loại hàng hoá',
            'brand' => 'Thương hiệu',
            'origin_id' => 'Xuất xứ',
            'manufacture_id' => 'Hãng sản xuất',
            'code' => 'Mã hàng hoá',
            'model_name' => 'Model',
            'name' => 'Tên hàng hoá',
            'common_name' => 'Tên thường gọi',
            'english_name' => 'Tên tiếng anh',
            'barcode' => 'Barcode',
            'norm' => 'Định mức công lắp đặt',
            'tech_coefficient' => 'Hệ số công nghệ',
            'guarantee' => 'Bảo hành',
            'note' => 'Ghi chú',
            'order_code' => 'Code đặt hàng',
            'suppliers' => 'Nhà cung cấp',
            'company_id' => 'Công ty',
            'customs_name' => 'Tên hải quan',
            'hs_code' => 'HS code',
            'vat_percent' => '% VAT',
            'import_tax' => 'Thuế nhập khẩu (Không có CO)',
            'import_tax_has_co' => 'Thuế nhập khẩu (Có CO)',
            'antidump_duty' => 'Thuế chống bán phá giá (%)',
            'min_buy_qty' => 'Số lượng tối thiểu nhập mua',
            'environment_tax_coefficient' => 'Hệ số tính thuế bảo vệ môi trường',
            'min_stock_qty' => 'SL tồn kho tối thiểu',
            'weight' => 'Trọng lượng (kg)',
            'size' => 'Kích thước (cm)',
            'group_id' => 'Nhóm hàng hoá',
            'price' => 'Giá vốn',
            'giabanle' => 'Giá bán lẻ',
            'giabanlo' => 'Giá bán lô',
            'giabuon' => 'Giá đaị lý 1',
            'daily' => 'Giá đaị lý 2',
            'giakhac' => 'Giá đaị lý 3',
            'attributes' => 'Thông số cơ bản',
            'accessories' => 'Phụ kiện tuỳ chọn mua thêm',
            'repair_accessories' => 'Vật tư phục vụ sửa chữa - bảo dưỡng',
            'install_accessories' => 'Vật tư phục vụ lắp đặt',
            'recipe_products' => 'Công thức lắp ráp',
            'standard_accessories' => 'Phụ kiện tiêu chuẩn',
            'product_attributes' => 'Đặc điểm',
            'company_coefficients' => 'Hệ số giá theo công ty',
            'avatar' => 'Hình ảnh',
            'videos' => 'Video',
        ];
        // Lấy ra column cần hiển thị
        $columnsArray = explode(',', $request->columns);
        $columnsTitlePrices = [];

        $count = Product::searchByFilter($request)->count();
        if ($count < 500) {
            $products = Product::searchByFilter($request)->get();
            $datas = [];
            $column_prices = [];
            foreach ($products as $index => $p) {
                if (in_array('product_type', $columnsArray)) {
                    $datas[$index]['product_type'] = isset(Product::PRODUCT_TYPES[$p->product_type]) ? Product::PRODUCT_TYPES[$p->product_type] : "Chưa xác định";
                }
    
                if (in_array('product_cate', $columnsArray)) {
                    $cateArr = json_decode($p->product_cate, true);
                    $datas[$index]['product_cate'] = isset(Product::PRODUCT_CATES[$cateArr[0] ?? '']) ? Product::PRODUCT_CATES[$cateArr[0]] : "Chưa xác định";
                }
    
                if (in_array('brand', $columnsArray)) {
                    $datas[$index]['brand'] = $p->brand_id ? $p->brand->name : 'Chưa xác định';
                }
    
                if (in_array('origin_id', $columnsArray)) {
                    $datas[$index]['origin_id'] = $p->origin_id ? $p->origin->name : 'Chưa xác định';
                }
    
                if (in_array('manufacture_id', $columnsArray)) {
                    $datas[$index]['manufacture_id'] = $p->manufacture_id ? $p->manufacture->name : 'Chưa xác định';
                }
    
                if (in_array('code', $columnsArray)) {
                    $datas[$index]['code'] = $p->code ? $p->code : 'Chưa xác định';
                }
    
                if (in_array('model_name', $columnsArray)) {
                    $datas[$index]['model_name'] = $p->model_name ? $p->model_name : 'Chưa xác định';
                }
    
                if (in_array('name', $columnsArray)) {
                    $datas[$index]['name'] = $p->name ? $p->name : 'Chưa xác định';
                }
    
                if (in_array('common_name', $columnsArray)) {
                    $datas[$index]['common_name'] = $p->common_name ? $p->common_name : '';
                }
    
                if (in_array('english_name', $columnsArray)) {
                    $datas[$index]['english_name'] = $p->english_name ? $p->english_name : '';
                }
    
                if (in_array('barcode', $columnsArray)) {
                    $datas[$index]['barcode'] = $p->barcode ? $p->barcode : '';
                }
    
                if (in_array('norm', $columnsArray)) {
                    $datas[$index]['norm'] = $p->norm ? $p->norm : '';
                }
    
                if (in_array('tech_coefficient', $columnsArray)) {
                    $datas[$index]['tech_coefficient'] = $p->tech_coefficient ? $p->tech_coefficient : '';
                }
    
                if (in_array('guarantee', $columnsArray)) {
                    if ($p->guarantee_type == 'ngay') {
                        $datas[$index]['guarantee'] = $p->guarantee ? $p->guarantee . ' Ngày' : '';
                    } else if ($p->guarantee_type == 'thang') {
                        $datas[$index]['guarantee'] = $p->guarantee ? $p->guarantee . ' Tháng' : '';
                    } else {
                        $datas[$index]['guarantee'] = $p->guarantee ? $p->guarantee . ' Năm'  : '';
                    }  
                }
    
                if (in_array('note', $columnsArray)) {
                    $datas[$index]['note'] = $p->note ? $p->note : '';
                }
    
                if (in_array('order_code', $columnsArray)) {
                    $datas[$index]['order_code'] = $p->order_code ? $p->order_code->name : '';
                }
    
                if (in_array('suppliers', $columnsArray)) {
                    $datas[$index]['suppliers'] = '';
                    if ($p->suppliers) {
                        foreach ($p->suppliers as $s) {
                            $datas[$index]['suppliers'] .= $s->name . ', ';
                        }
                        $datas[$index]['suppliers'] = rtrim($datas[$index]['suppliers'], ', ');
                    }
                }
    
                if (in_array('company_id', $columnsArray)) {
                    $datas[$index]['company_id'] = $p->company_id ? $p->company->name : '';
                }
    
                if (in_array('customs_name', $columnsArray)) {
                    $datas[$index]['customs_name'] = $p->customs_name ? $p->customs_name : '';
                }
    
                if (in_array('hs_code', $columnsArray)) {
                    $datas[$index]['hs_code'] = $p->hs_code ? $p->hs_code : '';
                }
    
                if (in_array('vat_percent', $columnsArray)) {
                    $datas[$index]['vat_percent'] = $p->vat_percent ? $p->vat_percent . '%' : '';
                }
    
                if (in_array('import_tax', $columnsArray)) {
                    $datas[$index]['import_tax'] = $p->import_tax ? $p->import_tax  : '';
                }
    
                if (in_array('import_tax_has_co', $columnsArray)) {
                    $datas[$index]['import_tax_has_co'] = $p->import_tax_has_co ? $p->import_tax_has_co  : '';
                }
    
                if (in_array('antidump_duty', $columnsArray)) {
                    $datas[$index]['antidump_duty'] = $p->antidump_duty ? $p->antidump_duty  : '';
                }
    
                if (in_array('min_buy_qty', $columnsArray)) {
                    $datas[$index]['min_buy_qty'] = $p->min_buy_qty ? $p->min_buy_qty  : '';
                }
    
                if (in_array('environment_tax_coefficient', $columnsArray)) {
                    $datas[$index]['environment_tax_coefficient'] = $p->environment_tax_coefficient ? $p->environment_tax_coefficient  : '';
                }
    
                if (in_array('min_stock_qty', $columnsArray)) {
                    $datas[$index]['min_stock_qty'] = $p->min_stock_qty ? $p->min_stock_qty  : '';
                }
    
                if (in_array('weight', $columnsArray)) {
                    $datas[$index]['weight'] = $p->weight ? $p->weight  : '';
                }
    
                if (in_array('size', $columnsArray)) {
                    $datas[$index]['size'] = $p->size ? $p->size  : '';
                }
    
                if (in_array('group_id', $columnsArray)) {
                    $datas[$index]['group_id'] = $p->group_id ? $p->group->name : '';
                }
    
                if (in_array('attributes', $columnsArray)) {
                    foreach ($p->attributes as $atrr) {
                        $datas[$index]['attributes'][] = $atrr->attribute ? ($atrr->attribute->name . ' - ' . $atrr->value . ' - ' . $atrr->unittech->name) : '';
                    }
                }
        
                if (in_array('accessories', $columnsArray)) {
                    foreach ($p->product_has_accessories as $access) {
                        $datas[$index]['accessories'][] = $access->product ? ($access->product->code . ' - ' . $access->product->name . ' - ' . $access->unit->name . ' - ' . $access->qty) : '';
                    }
                }
        
                if (in_array('repair_accessories', $columnsArray)) {
                    foreach ($p->repair_accessories as $repair) {
                        $datas[$index]['repair_accessories'][] = $repair->product ? ($repair->product->code . ' - ' . $repair->product->name) : '';
                    }
                }
        
                if (in_array('install_accessories', $columnsArray)) {
                    foreach ($p->install_accessories as $install) {
                        $datas[$index]['install_accessories'][] = $install->product ? ($install->product->code . ' - ' . $install->product->name . ' - ' . $install->unit->name . ' - ' . $install->qty) : '';
                    }
                }
        
                if (in_array('recipe_products', $columnsArray)) {

                    foreach ($p->recipe_products as $recipe) {
                        $datas[$index]['recipe_products'][] = $recipe->product ? ($recipe->product->code . ' - ' . $recipe->product->name . ' - ' . $recipe->unit->name . ' - ' . $recipe->qty) : '';
                    }
                }
    
                if (in_array('standard_accessories', $columnsArray)) {
                    $datas[$index]['standard_accessories'] = $p->standard_accessories ? $p->standard_accessories  : '';
                }
    
                if (in_array('product_attributes', $columnsArray)) {
                    $datas[$index]['product_attributes'] = $p->product_attributes ? $p->product_attributes  : '';
                }
                
    
                if (in_array('avatar', $columnsArray)) {
                    if (($p->avatar && !file_exists(public_path($p->avatar)))) {
                        $datas[$index]['avatar'] = '<img width="50" height="50" src="' . safeImage($p->avatar) . '" style="width: 50px; height: 50px">';
                    } else {
                        $datas[$index]['avatar'] = '';
                    }
                }
    
                if (in_array('videos', $columnsArray)) {
                    $datas[$index]['videos'] = '';
                    if ($p->videos) {
                        foreach ($p->videos as $v) {
                            $datas[$index]['videos'] .= $v->name . ' - '. $v->url . ', ';
                        }
                        $datas[$index]['suppliers'] = rtrim($datas[$index]['videos'], ', ');
                    }
                }
    
                if (in_array('company_coefficients', $columnsArray)) {
                    foreach ($p->company_coefficients as $com) {
                        $datas[$index]['company_coefficients'][] = $com->company ? ($com->company->name . ' - ' . $com->coefficient) : '';
                    }
                }
                if (in_array('price', $columnsArray) || in_array('giabanle', $columnsArray) || in_array('giabanlo', $columnsArray) || in_array('giabuon', $columnsArray) || in_array('daily', $columnsArray) || in_array('giakhac', $columnsArray)) {
                    foreach ($p->units as $unit) {
                        $column_prices[] = $unit->unit->id;
                        if (in_array('price', $columnsArray)) {
                            $datas[$index]['price_' . $unit->unit->id] = formatCurrency($unit->cost_price);
                            $columnsTitlePrices['price_' .  $unit->unit->id] = 'Giá vốn (' . $unit->unit->name . ')';
                        } 
    
                        foreach ($unit->prices as $price) {
                            if (in_array('giabanle', $columnsArray)) {
                                if ($price->price_type_id == 1) {
                                    $datas[$index]['price_giabanle_' .  $unit->unit->id] = formatCurrency($price->price);
                                    $datas[$index]['price_giabanle_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                    $columnsTitlePrices['price_giabanle_' .  $unit->unit->id] = 'Giá bán lẻ (' . $unit->unit->name . ')';
                                }
                            }
    
                            if (in_array('giabanlo', $columnsArray)) {
                                if ($price->price_type_id == 5) {
                                    $datas[$index]['price_giabanlo_' .  $unit->unit->id] = formatCurrency($price->price);
                                    $datas[$index]['price_giabanlo_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                    $columnsTitlePrices['price_giabanlo_' .  $unit->unit->id] = 'Giá bán lô (' . $unit->unit->name . ')';
                                }
                            }
    
                            if (in_array('giabuon', $columnsArray)) {
                                if ($price->price_type_id == 2) {
                                    $datas[$index]['price_giabuon_' .  $unit->unit->id] = formatCurrency($price->price);
                                    $datas[$index]['price_giabuon_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                    $columnsTitlePrices['price_giabuon_' .  $unit->unit->id] = 'Giá đại lý cấp 1 (' . $unit->unit->name . ')';
                                }
                            }
    
    
                            if (in_array('daily', $columnsArray)) {
                                if ($price->price_type_id == 3) {
                                    $datas[$index]['price_daily_' .  $unit->unit->id] = formatCurrency($price->price);
                                    $datas[$index]['price_daily_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                    $columnsTitlePrices['price_daily_' .  $unit->unit->id] = 'Giá đại lý cấp 2 (' . $unit->unit->name . ')';
                                }
                            }
    
    
                            if (in_array('giakhac', $columnsArray)) {
                                if ($price->price_type_id == 4) {
                                    $datas[$index]['price_giakhac_' .  $unit->unit->id] = formatCurrency($price->price);
                                    $datas[$index]['price_giakhac_dm_' .  $unit->unit->id] = $price->sale_max_percent . '%';
                                    $columnsTitlePrices['price_giakhac_' .  $unit->unit->id] = 'Giá đại lý cấp 3 (' . $unit->unit->name . ')';
                                }
                            }
                        
                        }
                    }
                }
            }
    
            $column_prices = array_unique($column_prices);
            // Lấy cột để xuất
            $columnTitles = array_map(function ($col) use ($column) {
                return $column[$col] ?? $col;
            }, $columnsArray);
    
            return (new ProductReportSettingExport())
                    ->forData($columnTitles, $columnsArray, $column_prices, $columnsTitlePrices, $datas)
                    ->download('danh_sach_hang_hoa.xlsx');
        } else {
            $user = auth()->user();
            ProductSettingMailJob::dispatch($user, $columnsArray, $column, $request);
            $message = array(
                "message" => "Danh sách hàng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }
}
