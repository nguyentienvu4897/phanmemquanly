<?php

namespace App\Http\Controllers;

use App\ExcelExports\ProductReportExport;
use App\ExcelImports\ImportProduct060123;
use App\ExcelImports\ImportProduct160223;
use App\ExcelImports\UpdateVat10PercentProduct;
use App\ExcelImports\UpdateVatProductBeta;
use App\Http\Traits\ResponseTrait;
use App\Model\Product\AttributeProduct;
use App\Model\Product\AttributeProductInfo;
use App\Model\Product\ProductCategory;
use App\Model\Product\ProductInfoGallery;
use App\Model\Product\ProductInfoUnit;
use App\Model\Product\ProductPrice;
use App\Model\Product\ProductVideo;
use App\Employee;
use App\Model\ProductInfo\PIBarcode;
use App\Model\ProductInfo\PIBrand;
use App\Model\ProductInfo\PIGroup;
use App\Model\ProductInfo\PIManufacture;
use App\Model\ProductInfo\PIModel;
use App\Model\ProductInfo\PIOrigin;
use App\Model\ProductInfo\PIProductGroupClassify;
use App\Model\ProductInfo\PIUnit;
use App\ProductInfo;
use App\Services\ProductInfo\SyncProductInfoService;
use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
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
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorProduct;
use App\Model\Sale\Service;
use App\Model\Sale\EquipmentOld;
use App\Model\Sale\ExternalEquipment;
use App\Model\Sale\ServiceHasProduct;

class ProductInfoController extends Controller {
    use ResponseTrait;

    public function index()
    {
        return view('product_infos.list');
    }

    public function deleted()
    {
        return view('products.deleted');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $products = ProductInfo::searchByFilter($request);

        return Datatables::of($products)
            ->editColumn('name', function ($product) {
                return "<a href='".route('product-info.show', $product->id)."' class='product-name'>$product->name</a>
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
                    return $product->group->name ?? '';
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('model', function ($product) {
                if($product->model_id){
                    return $product->model->name ?? '';
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('brand', function ($product) {
                if($product->brand_id){
                    return $product->brand->name ?? '';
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
                    return $product->manufacture->name ?? '';
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('origin_id', function ($product) {
                if($product->origin_id){
                    return $product->origin->name ?? '';
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('is_sync', function ($product) {
               if($product->is_sync) return '<span class="bg-success status-span">Đã đồng bộ</span>';

                return '<span class="bg-warning status-span">Chưa đồng bộ</span>';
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
                    $result = $result."- ".($attribute->attribute->name ?? '').": ".$attribute->value." ".($attribute->unittech->name ?? '')."</br>";
                }
                return $result;
            })
            ->addColumn('action', function ($product) {
                $data = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $data = $data. '<a href="'. route('product-info.edit', $product->id) . '"title="Sửa hàng hóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a> ' .
                    '<a href="'. route('product-info.delete', $product->id) .'" title="Xóa hàng hóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a> ' ;

                return $data;
            })
            ->rawColumns(['name', 'avatar', 'group_id', 'brand_id', 'manufacture_id', 'origin_id', 'attributes', 'action', 'product_recipe_products', 'product_accessories', 'product_install_accessories', 'is_sync'])
            ->addIndexColumn()
            ->make(true);
    }

    // trả về dạng phân trang
    public function searchData2(Request $request)
    {
        $products = ProductInfo::searchByFilter($request)->get();

        $paginate = new LengthAwarePaginator($products->forPage($request->current_page, $request->per_page)->values()->all(), $products->count(), $request->per_page, $request->current_page);

        return $this->responseSuccess([
            'data' => $paginate,
        ]);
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
        $count = Product::searchByFilter($request)->count();
        if ($count < 500) {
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
        $groupClassify = PIProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $barcodes = PIBarcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $units = PIUnit::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = PIModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $brands = PIBrand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = PIManufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = PIOrigin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = PIGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        return view('product_infos.create',  compact(['units', 'groups', 'brands', 'manufactures', 'origins', 'groupClassify',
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
            ProductInfo::getRules($request),
            ProductInfo::getTranslate()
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
            ProductInfo::createRecord($request);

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
                'histories',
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
            $product = ProductInfo::getDataForEdit($id);
            $product->group_ids_use = $product->groupsUse()->pluck('productinfoable_id')->toArray();

            $product->vehicle_manufact_ids = $product->vehicleManufacts()->pluck('productinfoable_id')->toArray();
            $product->vehicle_brand_ids = $product->vehicleBrands()->pluck('productinfoable_id')->toArray();
            $product->vehicle_model_ids = $product->vehicleModels()->pluck('productinfoable_id')->toArray();
            $product->vehicle_life_ids = $product->vehicleLifes()->pluck('productinfoable_id')->toArray();

            // trả về vehicle_models (gắn thêm vehicle_life_ids vào từng model)
            $product->vehicle_models = $product->getModelLifes();

            if (!$product->canEdit()) {
                $message = array(
                    "message" => "Không có quyền sửa hàng này!",
                    "alert-type" => "warning"
                );
                return redirect()->route('proList')->with($message);
            }

            $groupClassify = PIProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
            $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
            $barcodes = PIBarcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
            $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
            $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
            $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
            $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
            $models = PIModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $units = PIUnit::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $brands = PIBrand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $manufactures = PIManufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $origins = PIOrigin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            $groups = PIGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

            return view('product_infos.edit',  compact(['product', 'units', 'brands', 'manufactures',
                'origins', 'groups', 'models', 'barcodes', 'suppliers', 'groupClassify',
                'scopes', 'chapters', 'job_groups', 'clusters']));
        }catch (Exception $exception) {
            dd($exception->getMessage());
        }

    }

    public function show($id)
    {
        $product = ProductInfo::getDataForEdit($id);
        $product->group_ids_use = $product->groupsUse()->pluck('productinfoable_id')->toArray();

        $product->vehicle_manufact_ids = $product->vehicleManufacts()->pluck('productinfoable_id')->toArray();
        $product->vehicle_brand_ids = $product->vehicleBrands()->pluck('productinfoable_id')->toArray();
        $product->vehicle_model_ids = $product->vehicleModels()->pluck('productinfoable_id')->toArray();
        $product->vehicle_life_ids = $product->vehicleLifes()->pluck('productinfoable_id')->toArray();

        // trả về vehicle_models (gắn thêm vehicle_life_ids vào từng model)
        $product->vehicle_models = $product->getModelLifes();

        $groupClassify = PIProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $barcodes = PIBarcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = PIModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $units = PIUnit::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $brands = PIBrand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = PIManufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = PIOrigin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = PIGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

        return view('product_infos.show',  compact(['product', 'units', 'brands', 'manufactures',
            'origins', 'groups', 'models', 'barcodes', 'suppliers', 'groupClassify',
            'scopes', 'chapters', 'job_groups', 'clusters']));
    }

    public function copy($id) {
        $product = Product::getDataForEdit($id);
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
            'model_id' => 'required|exists:pi_models,id',
            // 'barcodes' => 'nullable|array',
            // 'barcodes.*' => 'nullable|exists:barcodes,id',
            'barcode_id' => 'nullable|exists:pi_barcodes,id',
            'group_id' => 'required|exists:pi_groups,id',
            'product_cate' => 'nullable',
            'manufacture_id' => 'required|exists:pi_manufactures,id',
            'brand_id' => 'required|exists:pi_brands,id',
            'origin_id' => 'required|exists:pi_origins,id',
            'company_id' => 'required|exists:companies,id',
            'guarantee' => 'nullable|numeric|min:0|max:99',
            'norm' => 'nullable|numeric|min:0|max:1000|not_in:1000',
            'avatar' => 'required',
            'units' => 'required|array|min:1',
            'units.*.unit_id' => 'required|exists:pi_units,id|distinct',
//            'units.*.unit_coefficient' => 'required|numeric|min:0|max:999999999|not_in:0',

//            'units.*.sale_max_percent_coefficient' => 'required|numeric|min:0|max:999999999999|not_in:0',
//
//            'units.*.cost_price' => 'required|numeric|min:0|max:999999999999',
//            'units.*.buy_price' => 'nullable|numeric|min:0|max:999999999999',
//            'units.*.is_base' => 'required',
//            'units.*.prices' => 'required|array|min:1',
//            'units.*.prices.*.price_type_id' => 'required|exists:price_types,id',
//            'units.*.prices.*.price' => 'required|numeric|min:0|max:999999999999',
//            'units.*.prices.*.coefficient' => 'required|numeric|min:0|max:99',
//            'units.*.prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
//
//            'units.*.prices.*.expected_prices' => 'nullable|array|min:1|max:1',
//            'units.*.prices.*.expected_prices.*.price' => 'required|numeric|min:0|max:999999999999',
//            'units.*.prices.*.expected_prices.*.coefficient' => 'required|numeric|min:0|max:99',
//            'units.*.prices.*.expected_prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
//            'units.*.prices.*.expected_prices.*.effect_date' => 'required|date|after:today',

            'attribute' => 'sometimes|required',
            'attribute.*.attribute_id' => 'required|exists:pi_attributes,id',
            'attribute.*.value' => 'required_if:attribute.*.require,true|max:255',
            'attribute.*.unittech_id' => 'required_if:attribute.*.require,true|nullable|exists:pi_unittech,id',
            'videos' => 'nullable|array',
            'videos.*.name' => 'nullable|max:255',
            'videos.*.url' => 'nullable|max:255|regex:/^http(s*):\/\/.*?$/',
            'galleries' => 'nullable|array',
            'suppliers' => 'nullable|array',
            'suppliers.*' => 'nullable|exists:customers,id',
            'customs_name' => 'nullable|max:255',
            'hs_code' => 'nullable|regex:/^\d{3,12}$/',
            'import_tax' => 'nullable|min:0|max:9999',
            'min_buy_qty' => 'nullable|min:0|max:999999',
            'min_stock_qty' => 'nullable|min:0|max:999999',

            'recipe_produtcs' => 'nullable|array',
            'recipe_produtcs.*.product_id' => 'required|exists:products,id',
            'recipe_produtcs.*.qty' => 'required|numeric|min:1|max:999999',
            'accessories' => 'nullable|array',
            'accessories.*.product_id' => 'required|exists:products,id',
            'accessories.*.unit_id' => 'required|exists:units,id',
            'accessories.*.qty' => 'required|numeric|min:1|max:999999',
            'install_accessories' => 'nullable|array',
            'install_accessories.*.product_id' => 'required|exists:products,id',
            'install_accessories.*.unit_id' => 'required|exists:units,id',
            'install_accessories.*.qty' => 'required|numeric|min:1|max:999999',

//            'company_coefficients' => 'nullable|array',
//            'company_coefficients.*.company_id' => 'required|distinct|exists:companies,id',
//            'company_coefficients.*.coefficient' => 'required|numeric|min:0|not_in:0|max:999999',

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
            'group_ids_use.*' => 'required|exists:pi_groups,id',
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
            'vat_percent' => 'nullable|numeric|between:0,100'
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
        /** @var ProductInfo $product */
        $product = ProductInfo::findOrFail($id);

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

        DB::beginTransaction();
        try {

            $product->syncVideos($request->videos);

            AttributeProductInfo::where('product_info_id', $id)->delete();
            if ($request->attribute) {
                foreach ($request->attribute as $item) {
                    if (isset($item['require']) && $item['require'] === 'true') {
                        $product_attribute = [
                            'product_info_id' => $product->id,
                            'attribute_id' => $item['attribute_id'],
                            'unittech_id' => $item['unittech_id'],
                            'value' => $item['value'],
                            'need_print' => isset($item['need_print']) && $item['need_print'] === 'true',
                            'created_by' => Auth::user()->id
                        ];
                        AttributeProductInfo::create($product_attribute);
                    }
                }
            }

            $product->suppliers()->sync($request->suppliers);

            $galleries = [];
            ProductInfoGallery::where('product_info_id', $id)->delete();
            if ($request->galleries != null) {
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
                ProductInfoGallery::insert($galleries);
            }

            $product->syncAccessories($request->accessories);
            $product->syncInstallAccessories($request->install_accessories);
            $product->syncRepairAccessories($request->repair_accessories);
            $product->syncRecipeProducts($request->recipe_products);
            $product->syncTechAttachments($request->tech_attachments);

            if (Auth::user()->can('Quản lý giá')) {
                foreach($request->units as $u) {
                    if (isset($u['id'])) {
                        $unit = ProductInfoUnit::findOrFail($u['id']);
                    } else {
                        $unit = new ProductInfoUnit();
                        $unit->product_info_id = $product->id;
                        $unit->unit_id = $u['unit_id'];
                        $unit->unit_coefficient = $u['unit_coefficient'];
                        $unit->is_base = false;
                    }
                    $unit->save();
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
            $product->avatar = $request->avatar;
            $product->note = $request->note;
            $product->product_cate = $request->product_cate;
            $product->customs_name = $request->customs_name;
            $product->hs_code = $request->hs_code;
            $product->import_tax = $request->import_tax;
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

            DB::commit();

            $json->success = true;
            $json->message = "Sửa hàng hóa thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";
        return Response::json($json);
    }

    public function delete($id)
    {
        $product = ProductInfo::findOrFail($id);
        $product->status = 0;
        $product->save();
        $message = array(
            "message" => "Xóa hàng hóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('product-info.index')->with($message);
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
            ->select(['p.id', 'p.name', 'p.model_id', 'p.code', 'p.manufacture_id', 'p.status', 'p.norm', 'pm.name as model_name'])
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

            // $new_prices = $product->prices_for_history;

            // if (!array_equal_assoc($old_prices, $new_prices)){
            //     usort($old_prices, function($a, $b) {
            //         return strcmp($a['price_type'], $b['price_type']);
            //     });
            //     usort($new_prices, function($a, $b) {
            //         return strcmp($a['price_type'], $b['price_type']);
            //     });
            //     Controller::saveProductHistory(
            //         "product_prices", $version->id, $now, $product->name, "product_price",
            //         json_encode($old_prices), json_encode($new_prices), 1, $product->id
            //     );
            // }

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


    public function getData($id)
    {
        try {
            $productInfo = ProductInfo::getDataForEdit($id);
            $productInfo->group_ids_use = $productInfo->groupsUse()->pluck('productinfoable_id')->toArray();

            $productInfo->vehicle_manufact_ids = $productInfo->vehicleManufacts()->pluck('productinfoable_id')->toArray();
            $productInfo->vehicle_brand_ids = $productInfo->vehicleBrands()->pluck('productinfoable_id')->toArray();
            $productInfo->vehicle_model_ids = $productInfo->vehicleModels()->pluck('productinfoable_id')->toArray();
            $productInfo->vehicle_life_ids = $productInfo->vehicleLifes()->pluck('productinfoable_id')->toArray();

            // trả về vehicle_models (gắn thêm vehicle_life_ids vào từng model)
            $productInfo->vehicle_models = $productInfo->getModelLifes();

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

            // check các thông tin xem đã tồn tại ở bảng cũ chưa
            list($not_exists, $arr) = $productInfo->checkInfoExists($productInfo);


            $array_check = array_filter($arr, function ($a) {
                            return ! $a['check'];
            });

            // nếu có danh mục cần đồng bộ
            if($not_exists) {
                $data = ['exists' => false, 'data' => $array_check];
                return $this->responseSuccess($data);
            }

            $syncProductInfoService = new SyncProductInfoService();
            $productInfo = $syncProductInfoService->checkInfoExists($productInfo);

            return $this->responseSuccess(['exists' => true, 'data' => $productInfo]);
        }catch (Exception $exception) {
            dd($exception->getMessage());
        }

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
        $data = Product::getDataForInventory($id, $request->warehouses);
        if (!$data) {
            $json->success = false;
            $json->message = "Kho chưa có hàng này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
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


    // hàm đồng bộ danh mục hàng hoa màn product2 (chọn 1 hàng hóa,
    // nếu có danh mục chưa đồng bộ => đồng bộ, trả về product_info vừa chọn)
    public function syncInfo(Request $request, $id) {

        $product = ProductInfo::getDataForEdit($id);

        $model = ProductModel::query()->where('name', $product->model->name)->first();
        if(! $model) {
            $model = new ProductModel();
            $model->name = $product->model->name;
            $model->status = 1;
            $model->save();
        }

        // thương hiệu
        $brand = Brand::query()->where('name', $product->brand->name)
            ->where('code', $product->brand->code)
            ->first();

        if(! $brand) {
            $brand = new Brand();

            $brandInfo = $product->brand;

            $brand->name = $brandInfo->name;
            $brand->code = $brandInfo->code;
            $brand->position = $brandInfo->position;
            $brand->company_id = $brandInfo->company_id;
            $brand->status = $brandInfo->status;
            $brand->created_by = $brandInfo->created_by;

            $brand->save();
        }

        $origin = Origin::query()->where('name', $product->origin->name)->first();

        if(! $origin) {
            $originInfo = $product->origin;

            $origin = new Origin();
            $origin->name = $originInfo->name;
            $origin->position = $originInfo->position;
            $origin->status = $originInfo->status;

            $origin->save();
        }

        $manu = Manufacture::query()->where('name', $product->manufacture->name)
            ->where('code', $product->manufacture->code)
            ->first();

        if(! $manu) {
            $manuInfo =  $product->manufacture;
            $manufac = new Manufacture();
            $manufac->name = $manuInfo->name;
            $manufac->code = $manuInfo->code;
            $manufac->position = $manuInfo->position;
            $manufac->status = $manuInfo->status;
            $manufac->has_vat = $manuInfo->has_vat == 'true';
            $manufac->save();

            $manufac->syncCosts($manuInfo->costs);
        }

        $units = $product->units;

        foreach ($units as $u) {
            $unit = Unit::query()->where('name', $u->unit->name)
                ->first();
            if(! $unit) {
                $unit = new Unit();
                $unit->name = $u->unit->name;
                $unit->english_name = $u->unit->english_name;
                $unit->position = $u->unit->position;
                $unit->status = $u->unit->status;
                $unit->can_be_base = $u->unit->can_be_base == 'on' ? true : false;

                $unit->save();
            }
        }

        ////////
        $product->group_ids_use = $product->groupsUse()->pluck('productinfoable_id')->toArray();

        $product->vehicle_manufact_ids = $product->vehicleManufacts()->pluck('productinfoable_id')->toArray();
        $product->vehicle_brand_ids = $product->vehicleBrands()->pluck('productinfoable_id')->toArray();
        $product->vehicle_model_ids = $product->vehicleModels()->pluck('productinfoable_id')->toArray();
        $product->vehicle_life_ids = $product->vehicleLifes()->pluck('productinfoable_id')->toArray();

        // trả về vehicle_models (gắn thêm vehicle_life_ids vào từng model)
        $product->vehicle_models = $product->getModelLifes();

        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $units = Unit::select(['id', 'name', 'can_be_base'])->orderBy('name', 'asc')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

        $product = ProductInfo::getDataForEdit($id);
        $product->brand = $brand;
        $product->brand_id = $brand->id;
        $product->origin = $origin;
        $product->origin_id = $origin->id;
        $product->manufacture_id = $manu->id;
        $product->units = $units;

        $data = [
            'product' => $product,
            'models' => $models,
            'brands' => $brands,
            'manufactures' => $manufactures,
            'origins' => $origins,
            'groups' => $groups,
            'units' => $units,
        ];

        return $this->responseSuccess($data);
    }
}
