<?php

namespace App;

use App\Helpers\FileHelper;
use App\Model\Common\Company;
use App\Model\Common\EmployeeInfo;
use App\Model\Product\ProductInfoVehicleModelHasLife;
use App\Model\Common\VehicleBrand;
use App\Model\Common\VehicleLife;
use App\Model\Common\VehicleManufact;
use App\Model\Common\VehicleModel;
use App\Model\Common\VehicleModelHasLife;
use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandOrderRequest2;
use App\Model\Order\InlandOrderRequestProductDetail;
use App\Model\Order\InlandOrderRequestProductDetail2;
use App\Model\Order\InlandOrderSummary2;
use App\Model\Order\InlandOrderSummaryProduct2;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderSummary2;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\PriceAskingRequest;
use App\Model\Order\PriceAskingRequestProduct;
use App\Model\Product\Attribute;
use App\Model\Product\AttributeProduct;
use App\Model\Product\AttributeProductInfo;
use App\Model\Product\Barcode;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductBarcode;
use App\Model\Product\ProductCompanyCoefficient;
use App\Model\Product\ProductExpectedPrice;
use App\Model\Product\ProductGallery;
use App\Model\Product\ProductHasAccessory;
use App\Model\Product\ProductHasInstallAccessory;
use App\Model\Product\ProductHasRepairAccessory;
use App\Model\Product\ProductHistory;
use App\Model\Product\ProductInfoGallery;
use App\Model\Product\ProductInfoHasAccessory;
use App\Model\Product\ProductInfoHasInstallAccessory;
use App\Model\Product\ProductInfoHasRepairAccessory;
use App\Model\Product\ProductInfoSupplier;
use App\Model\Product\ProductInfoTechAttachment;
use App\Model\Product\ProductInfoUnit;
use App\Model\Product\ProductInfoVideo;
use App\Model\Product\ProductModel;
use App\Model\Product\ProductSupplier;
use App\Model\Product\ProductTechAttachment;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\ProductVideo;
use App\Model\Product\RecipeProduct;
use App\Model\Product\RecipeProductInfo;
use App\Model\Product\Unit;
use App\Model\ProductInfo\PIBarcode;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\House;
use App\Model\Warehouse\InventoryProduct;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use Auth;
use Carbon\Carbon;
use DB;
use File;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use stdClass;
use App\Model\Sale\Service;
use App\Model\Sale\ServiceHasProduct;
use App\Model\Sale\ServiceLevel;
use App\Model\ProductInfo\BaseProduct;

class ProductInfo extends BaseProduct
{
    protected $fillable = [
        'status', 'product_type', 'model_id', 'code', 'name', 'guarantee', 'guarantee_type', 'brand_id', 'note', 'product_cate',
        'manufacture_id', 'origin_id', 'unit_id', 'group_id', 'cost_price', 'avatar', 'product_attributes', 'norm',
        'created_by', 'updated_by', 'tmp_product_id', 'comment', 'promotion', 'max_stock_qty'
    ];

    protected $appends = ['is_sync'];

    protected $product_cates = [
        'hang_nhap_thuong_xuyen' => 'Hàng nhập thường xuyên',
        'hang_nhap_theo_yeu_cau' => 'Hàng nhập theo yêu cầu',
        'hang_nhap_mau' => 'Hàng nhập mẫu',
        'hang_mua_ngoai' => 'Hàng mua ngoài',
        'hang_bao_hanh' => 'Hàng bảo hành, sửa chữa',
        'hang_thanh_ly' => 'Hàng thanh lý',
        'hang_khong_ban_duoc' => 'Hàng không bán được',
        'hang_cho_thue' => 'Hàng cho thuê',
    ];

    protected $guarantee_map = [
        'ngay' => 'Ngày',
        'thang' => 'Tháng',
        'nam' => 'Năm',
    ];

    public function getGuaranteeDataAttribute($value) {
        if (!empty($this->guarantee) && !empty($this->guarantee_type)) return $this->guarantee." ".$this->guarantee_map[$this->guarantee_type];
        return '';
    }

    public static function getRules($request, $isService=false) {
        $result = [
            'name' => [
                'required', 'max:180',
                Rule::unique('products')->where(function ($query) use ($request) {
                    return $query->where('model_id', $request->model_id);
                }),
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
//            'units.*.cost_price' => 'required|numeric|min:0|max:999999999999',
//            'units.*.buy_price' => 'nullable|numeric|min:0|max:999999999999',
            'units.*.is_base' => 'required',

//            'units.*.sale_max_percent_coefficient' => 'required|numeric|min:0|max:999999999999|not_in:0',
//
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
            'vat_percent' => 'nullable|numeric|between:0,100',
        ];

        $unitsRequest = $request->get('units');
        foreach ($unitsRequest as $k => $unit_req) {
            if($unit_req['is_base'] == 'false') {
                $result['units.'.$k.'.'.'unit_coefficient'] = 'required|not_in:1,0';
            } else {
                $result['units.'.$k.'.'.'unit_coefficient'] = 'required|numeric|min:0|max:999999999|not_in:0';
            }
        }

        if($isService) {
            unset($result['avatar']);
            unset($result['company_id']);
            unset($result['group_id']);
            // $result['service_product_type'] ='required';
            // $result['customer_id'] ='required';
        }
        return $result;
    }

    public static function getTranslate() {
        return [
            'name.required' => 'Tên hàng hóa bắt buộc phải nhập',
            'name.max' => 'Không được vượt quá 180 ký tự',
            'name.unique' => 'Tên hàng hóa đã tồn tại trên hệ thống',
            'rate_liquidation.regex' => '% giảm giá chưa đúng định dạng',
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
            'units.required' => 'Bắt buộc phải nhập',
            'units.array' => 'Không hợp lệ',
            'units.min' => 'Bắt buộc phải nhập',
            'units.*.unit_id.required' => 'Bắt buộc phải nhập',
            'units.*.unit_id.distinct' => 'Không được chọn trùng',
            'units.*.unit_coefficient.required' => 'Bắt buộc phải nhập',
            'units.*.unit_coefficient.numeric' => 'Không hợp lệ',
            'units.*.unit_coefficient.min' => 'Không hợp lệ',
            'units.*.unit_coefficient.max' => 'Không hợp lệ',
            'units.*.unit_coefficient.not_in' => 'Không hợp lệ',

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
    }

    protected $ignoreProperties = ['id', 'created_by', 'updated_by', 'created_at', 'updated_at', 'avatar'];

//    public function product_prices ()
//    {
//        return $this->hasMany('App\Model\Product\ProductPrice','product_id','id');
//    }

    public function norms ()
    {
        return $this->hasMany('App\Model\Tech\JobNorm','product_id','id');
    }

    public function attributes ()
    {
        return $this->hasMany(AttributeProductInfo::class,'product_info_id','id');
    }

    public function videos ()
    {
        return $this->hasMany(ProductInfoVideo::class, 'product_info_id','id');
    }

    public function recipe_products ()
    {
        return $this->hasMany(RecipeProductInfo::class, 'base_product_id', 'id');
    }

    public function product_recipe_products ()
    {
        return $this->belongsToMany(ProductInfo::class, RecipeProductInfo::class, 'base_product_id', 'product_id');
    }

    public function product_accessories ()
    {
        return $this->belongsToMany(ProductInfo::class, ProductInfoHasAccessory::class, 'base_product_id', 'product_id');
    }

    public function product_install_accessories ()
    {
        return $this->belongsToMany(ProductInfo::class, ProductInfoHasInstallAccessory::class, 'base_product_id', 'product_id');
    }

    public function accessories ()
    {
        return $this->hasMany(ProductInfoHasAccessory::class, 'base_product_id', 'id');
    }

    public function install_accessories ()
    {
        return $this->hasMany(ProductInfoHasInstallAccessory::class, 'base_product_id', 'id');
    }

    public function repair_accessories ()
    {
        return $this->hasMany(ProductInfoHasRepairAccessory::class, 'base_product_id', 'id');
    }

    public function product_repair_accessories ()
    {
        return $this->belongsToMany(ProductInfo::class, ProductInfoHasRepairAccessory::class, 'base_product_id', 'product_id');
    }

    public function product_galleries() {
        return $this->hasMany(ProductInfoGallery::class,'product_info_id','id');
    }

    public function units() {
        return $this->hasMany(ProductInfoUnit::class, 'product_info_id', 'id');
    }

    public function tech_attachments() {
        return $this->hasMany(ProductInfoTechAttachment::class, 'product_info_id', 'id');
    }

    public function company_coefficients() {
        return $this->hasMany('App\Model\Product\ProductCompanyCoefficient', 'product_id', 'id');
    }

    public function categories() {
        return $this->belongsToMany('App\Model\Product\Category', 'App\Model\Product\ProductCategory', 'product_id', 'category_id' );
    }

    public function suppliers() {
        return $this->belongsToMany('App\Model\Sale\Supplier', ProductInfoSupplier::class, 'product_info_id', 'supplier_id' );
    }

    public function order_code() {
        return $this->belongsTo( 'App\Model\Product\Barcode', 'barcode_id', 'id' );
    }

    public function barcodes() {
        return $this->belongsToMany('App\Model\Product\Barcode', 'App\Model\Product\ProductBarcode', 'product_id', 'barcode_id' );
    }

    public function list_units() {
        return $this->belongsToMany('App\Model\Product\Unit', 'App\Model\Product\ProductUnit', 'product_id', 'unit_id');
    }

    public function groupsUse() {
        return $this->morphedByMany(Group::class, 'productinfoable');
    }

    public function productsUse() {
        return $this->morphedByMany(Product::class, 'productinfoable');
    }

    public function vehicleManufacts()
    {
        return $this->morphedByMany(VehicleManufact::class, 'productinfoable');
    }

    public function vehicleLifes()
    {
        return $this->morphedByMany(VehicleLife::class, 'productinfoable');
    }

    public function vehicleBrands()
    {
        return $this->morphedByMany(VehicleBrand::class, 'productinfoable');
    }

    public function vehicleModels()
    {
        return $this->morphedByMany(VehicleModel::class, 'productinfoable');
    }

    public function stocks ()
    {
        return $this->hasMany(Stock::class, 'product_id', 'id');
    }

    public function getGuaranteeDayAttribute() {
        $guarantee_type = $this->guarantee_type;
        $guarantee = $this->guarantee ? $this->guarantee : 0;
        switch($guarantee_type) {
            case 'thang':
                return $guarantee * 30;
                break;
            case 'nam':
                return $guarantee * 365;
                break;
            case 'ngay':
                return $guarantee;
                break;
            default:
                return 0;
        }
    }

    public function getAllBarcodesAttribute() {
        // $result = [];
        // foreach($this->barcodes as $barcode) {
        //     array_push($result, $barcode->name);
        // }
        // return join(", ", $result);
        return $this->order_code ? $this->order_code->name : '';
    }

    public function syncVideos($videos) {
        if ($videos != null) {
            $exists = array_filter(array_map("getId", $videos));
            ProductInfoVideo::where('product_info_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($videos as $item) {
                $video = null;
                if (isset($item['id'])) {
                    $video = ProductInfoVideo::find($item['id']);
                }
                if (!$video) $video = new ProductInfoVideo();

                $video->name = isset($item['name']) ? $item['name'] : "";
                $video->url = isset($item['url']) ? $item['url'] : "";
                $video->position = 1;
                $video->status = 1;
                $video->product_id = $this->id;

                $video->save();
            }
        }
    }

    // public function syncAttributes($attributes) {
    //     if ($attributes != null) {
    //         $exists = array_filter(array_map("getId", $attributes));
    //         AttributeProduct::where('product_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
    //         foreach ($attributes as $item) {
    //             $attribute = null;
    //             if (isset($item['id'])) {
    //                 $attribute = AttributeProduct::find($item['id']);
    //             }
    //             if (!$attribute) $attribute = new AttributeProduct();

    //             $attribute->attribute_id = $item['id'];
    //             $attribute->unittech_id = $item['unittech_id'];
    //             $attribute->value = $item['value'];
    //             $attribute->product_id = $this->id;

    //             $attribute->save();
    //         }
    //     }
    // }

    public function validUnits($units) {
        $ids = array_filter(array_map("getId", $units));
        $exists = ProductInfoUnit::whereIn('id', $ids)->where('product_info_id', $this->id)->get();
        return count($exists) == count($this->units);
    }

    public function getImageAttribute($value) {
        if ($this->avatar) {
            return pathinfo($this->avatar, PATHINFO_DIRNAME)."/".pathinfo($this->avatar, PATHINFO_FILENAME)."-thumbnail.".pathinfo($this->avatar, PATHINFO_EXTENSION);
        } else {
            return '/images/noimage.png';
        }
    }

    public function getAttributeProductAttribute($value)
    {
        return AttributeProduct::select('attributes.name as attribute_name', 'unitteches.name as unittech_name', 'attribute_products.value', 'attribute_products.need_print')
            ->join('attributes', 'attribute_products.attribute_id', '=', 'attributes.id')
            ->join('unitteches', 'attribute_products.unittech_id', '=', 'unitteches.id')
            ->where('attribute_products.product_id', $this->id)
            ->get()->toArray();
    }

    public static function getDataForEdit($id) {
        $data = self::where('id', $id)->with([
            'suppliers' => function($q) {
                $q->select(['customers.id']);
            },
            'barcodes' => function($q) {
                $q->select(['barcodes.id']);
            },
            'product_galleries' => function($q) {
                $q->select(['id', 'url', 'product_info_id']);
            },
            'model' => function($q) {
                $q->select(['id', 'name']);
            },
            'videos',
            'recipe_products' => function($q) {
                $q->with([
                    'product' => function($q1) {
                        $q1->select(['id', 'name', 'code', 'barcode_id', 'guarantee', 'guarantee_type'])
                            ->with([
                                'order_code' => function($q1) {
                                    $q1->select(['id', 'name']);
                                }
                            ]);
                    },
                    'unit'
                ]);
            },
            'accessories' => function($q) {
                $q->with([
                    'product' => function($q1) {
                        $q1->select(['id', 'name', 'code', 'barcode_id'])
                            ->with([
                                'order_code' => function($q1) {
                                    $q1->select(['id', 'name']);
                                }
                            ]);
                    },
                    'unit' => function($q1) {
                        $q1->select(['id', 'name']);
                    },
                ]);
            },
            'install_accessories' => function($q) {
                $q->with([
                    'product' => function($q1) {
                        $q1->select(['id', 'name', 'code'])
                            ->with([
                                'order_code' => function($q1) {
                                    $q1->select(['id', 'name']);
                                }
                            ]);
                    },
                    'unit' => function($q1) {
                        $q1->select(['id', 'name']);
                    },
                ]);
            },
            'repair_accessories' => function($q) {
                $q->with([
                    'product' => function($q1) {
                        $q1->select(['id', 'name', 'code']);
                    },
                ]);
            },
            'company_coefficients',
            'units' => function($q) {
                $q->with([
                    'prices' => function($q1) {
                        $q1->with([
                            'expected_prices' => function($q2) {
                                $q2->where('effect_date', '>', date('Y-m-d'));
                            }
                        ]);
                    }
                ]);
            },
            'attributes',
            'tech_attachments' => function($q) {
                $q->with([
                    'files'
                ]);
            },
            'productsUse'
        ])->firstOrFail();

        foreach ($data->recipe_products as $r) {
            $r['guarantee_data'] = $r->product->guarantee_data;
        }
        return $data;
    }

    public function getAccessoriesWithInfoAttribute() {
        return ProductHasAccessory::where('base_product_id', $this->id)
            ->select(['product_id', 'unit_id', 'qty as base_qty'])
            ->with([
                'product' => function($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'unit' => function($q) {
                    $q->select(['id', 'name']);
                },
            ])
            ->get();
    }

    public function getDataAttribute()
    {
        $company_coefficient_obj = ProductCompanyCoefficient::where('product_id', $this->id)
            ->where('company_id', Auth::user()->info->company_id)
            ->first();
        $company_coefficient = $company_coefficient_obj ? $company_coefficient_obj->coefficient : 1;
        $units_info = $this->units_info;
        if ($company_coefficient != 1) {
            foreach($units_info as $ui) {
                foreach($ui->prices as $p) {
                    $p->price = round($p->price * $company_coefficient / 1000) * 1000;
                    foreach($p->expected_prices as $ep) {
                        $ep->price = round($ep->price * $company_coefficient / 1000) * 1000;
                    }
                }
            }
        }
        $object = [
            'id' => $this->id,
            'product_id' => $this->id,
            'weight' => $this->weight,
            'size' => $this->size,
            'attribute_products' => $this->attribute_product,
            'extend_attributes' => $this->product_attributes,
            'avatar' => $this->image,
            'product_name' => $this->name,
            'product_code' => $this->code,
            'name' => $this->name,
            'english_name' => $this->english_name,
            'model' => $this->model,
            'model_name' => $this->model->name,
            'units' => $units_info,
            'brand' => $this->brand,
            'bannd_name' => $this->brand->name,
            'origin' => $this->origin,
            'origin_name' => $this->origin ? $this->origin->name : '',
            'manufacture' => $this->manufacture,
            'group' => $this->group->name,
            'group_name' => $this->group->name,
            'product_galleries' => $this->product_galleries,
            'code' => $this->code,
            'all_barcodes' => $this->all_barcodes,
            'order_code' => $this->order_code,
            'full_avatar' => $this->avatar,
            'recipe_products' => $this->recipe_products,
            'has_accessories' => !!count($this->accessories),
            'min_buy_qty' => $this->min_buy_qty,
            'product_note' => $this->note,
            'guarantee_data' => $this->guarantee_data,
            'product_type' => $this->product_type,
            'product_type_name' => BaseProduct::PRODUCT_TYPES[$this->product_type],
            'rate_liquidation' => $this->rate_liquidation !== null ? $this->rate_liquidation : ($this->group->rate_liquidation ?: 0),
            'fancy_gallery' => $this->fancy_gallery,
            'gallery' => $this->product_galleries,
            'base_price' => $this->base_price,
            'norm' => $this->norm,
            'vat_percent' => $this->vat_percent ?? 0,
        ];
        return $object;
    }

    public static function getDataForJoin($id)
    {
        $product = self::findOrFail($id);
        $object = [
            'id' => $product->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'model_name' => $product->model->name,
            'units' => $product->units_info,
            'brand_name' => $product->brand->name,
            'code' => $product->code,
            'recipe_products' => RecipeProduct::from('recipe_products as rp')
                ->join('products as p', 'rp.product_id', '=', 'p.id')
                ->join('units as u', 'rp.unit_id', '=', 'u.id')
                ->join('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->where('rp.base_product_id', $id)
                ->select([
                    'rp.product_id', 'rp.unit_id', 'rp.qty as base_qty', 'p.name as product_name',
                    'p.code as code', 'pm.name as model_name', 'u.name as unit_name'
                ])
                ->get()
        ];
        return $object;
    }

    public function getUnitsInfoAttribute() {
        return ProductUnit::leftJoin('units', 'product_units.unit_id', '=', 'units.id')
            ->where('product_id', $this->id)
            ->orderBy('product_units.is_base', 'DESC')
            ->orderBy('product_units.unit_coefficient', 'ASC')
            ->select(['product_units.*', 'units.name', 'units.english_name'])
            ->with([
                'prices' => function($q) {
                    $q->with([
                        'expected_prices' => function($q1) {
                            $q1->where('effect_date', '>', date('Y-m-d'))->orderBy('effect_date', 'ASC');
                        }
                    ]);
                }
            ])
            ->get();
    }

    public function getBaseUnitAttribute() {
        $product_unit = ProductUnit::where('product_id', $this->id)->where('is_base', true)->firstOrFail();
        return $product_unit->unit;
    }

    public function getBasePriceAttribute() {
        $unit = ProductUnit::where('product_id', $this->id)
            ->where('is_base', true)
            ->firstOrFail();
        $price =  ProductUnitPrice::where('product_unit_id', $unit->id)
            ->where('price_type_id', 1)
            ->firstOrFail();
        return $price->price;
    }

    public static function getPriceByUnitAndType($product_id, $unit_id, $type) {
        $unit = ProductUnit::where('product_id', $product_id);
        if ($unit_id) $unit = $unit->where('unit_id', $unit_id);
        else $unit = $unit->where('is_base', true);
        $unit = $unit->firstOrFail();
        $type = $type ?: 1;
        $price = ProductUnitPrice::where('product_unit_id', $unit->id)
            ->where('price_type_id', $type)
            ->firstOrFail();
        return $price;
    }

    // Lấy danh sách hàng hóa để làm báo cáo doanh thu
    public static function revenueReport($startDate, $endDate, $group) {
        $products = Product::with(['group', 'categories'])
            ->leftJoin('quotation_products', function($join) {
                $join->on('products.id', '=', 'quotation_products.product_id')
                    ->orOn('products.tmp_product_id', '=', 'quotation_products.tmp_product_id');
            })
            ->leftJoin('quotations', 'quotation_products.quotation_id', '=', 'quotations.id')
            ->select([
                "products.id", "products.name as name", "products.code", "products.group_id",
                DB::raw("SUM(quantity) as sl_bao_gia"),
                DB::raw("SUM(quotation_products.total_amount) as tong_gt_bao_gia"),
            ])
            ->where('quotations.status', 1)
            ->where('quotations.created_by', '!=', config('admin'));

        if (!empty($group)) {
            $products = $products->where('products.group_id', $group);
        }

        if (!empty($startDate)) {
            $products = $products->where('quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $products = $products->where('quotations.created_at', '<=', $endDate);
        }

        $products = $products->groupBy(["products.id", "products.name", "products.code", "products.group_id"]);
        return $products;
    }

    public static function summaryRevenueReport($startDate, $endDate, $group) {
        $products = Product::leftJoin('quotation_products', function($join) {
            $join->on('products.id', '=', 'quotation_products.product_id')
                ->orOn('products.tmp_product_id', '=', 'quotation_products.tmp_product_id');
        })
            ->leftJoin('quotations', 'quotation_products.quotation_id', '=', 'quotations.id')
            ->select([
                DB::raw("SUM(quantity) as sl_bao_gia"),
                DB::raw("SUM(quotation_products.total_amount) as tong_gt_bao_gia")
            ])
            ->where('quotations.status', 1)
            ->where('quotations.created_by', '!=', config('admin'));

        if (!empty($group)) {
            $products = $products->where('products.group_id', $group);
        }

        if (!empty($startDate)) {
            $products = $products->where('quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $products = $products->where('quotations.created_at', '<=', $endDate);
        }

        $products = $products->get();
        return $products;
    }

    // Lấy danh sách hàng hóa để thống kê trên dashboard
    public static function topSaleReport($startDate, $endDate, $sort) {
        // sort = 1: sắp xếp theo sl đã bán
        // sort = 2: sắp xếp theo sl báo giá
        // sort = 3: sắp xếp theo doanh số
        // sort = 4: sắp xếp theo sl hợp đồng
        if ($sort != 4) {
            $select = ["products.avatar", "products.name", "product_models.name as model"];
            if ($sort == 1) {
                array_push($select, DB::raw("SUM(quotation_products.quantity) as amount"));
            } else if ($sort == 2) {
                array_push($select, DB::raw("COUNT(*) as amount"));
            } else if ($sort == 3) {
                array_push($select, DB::raw("SUM(quotation_products.amount_after_sale) as amount"));
            }

            $products = Product::leftJoin('quotation_products', function($join) {
                $join->on('products.id', '=', 'quotation_products.product_id')
                    ->orOn('products.tmp_product_id', '=', 'quotation_products.tmp_product_id');
            })
                ->leftJoin('quotations', 'quotation_products.quotation_id', '=', 'quotations.id')
                ->leftJoin('product_models', 'product_models.id', '=', 'products.model_id')
                ->select($select)
                ->where('quotations.status', '!=', 0)
                ->where('quotations.created_by', '!=', config('admin'));

            if (!empty($startDate)) {
                $products = $products->where('quotations.created_at', '>=', $startDate);
            }

            if (!empty($endDate)) {
                $products = $products->where('quotations.created_at', '<=', $endDate);
            }

            $products = $products->groupBy(["products.avatar", "products.name", "product_models.name"])
                ->orderBy('amount', 'DESC')
                ->take(10)->get();

        } else {
            $contract_conditions = ' AND c.created_by != '.config('admin');
            if (!empty($startDate)) {
                $startDate = Carbon::parse($startDate);
                $contract_conditions .= " AND c.created_at >= '$startDate'";
            }

            if (!empty($endDate)) {
                $endDate = Carbon::parse($endDate);
                $contract_conditions .= " AND c.created_at <= '$endDate'";
            }

            $products = DB::select(
                DB::raw(
                    "SELECT avatar, model, name, COUNT(*) as amount FROM (
                        SELECT DISTINCT p.avatar, pm.name as model, p.name, sub.contract_id FROM products p INNER JOIN (
                            SELECT c.id as contract_id, qp.product_id as product_id, qp.tmp_product_id as tmp_product_id FROM quotation_products qp
                            JOIN quotations q ON qp.quotation_id = q.id
                            JOIN contract_has_quotations chq ON q.id = chq.quotation_id
                            JOIN contracts c ON chq.contract_id = c.id $contract_conditions
                            UNION ALL
                            SELECT c.id as contract_id, cp.product_id as product_id, 0 as tmp_product_id FROM contract_promotions cp
                            JOIN contracts c ON cp.contract_id = c.id $contract_conditions
                        ) sub ON p.id = sub.product_id OR p.tmp_product_id = sub.tmp_product_id
                        JOIN product_categories pc ON p.id = pc.product_id
                        JOIN product_models pm ON pm.id = p.model_id
                    ) sub1 GROUP BY avatar, name, model ORDER BY amount DESC LIMIT 10"
                )
            );

        }

        return $products;
    }

    public function getFancyGalleryAttribute($value) {
        $result = '';
        if ($this->avatar) $avatar = getThumbnail($this->avatar);
        else $avatar = '/images/noimage.png';
        $result = $result.'<a class="fancybox" data-fancybox="gallery" href="'.($this->avatar ? $this->avatar : $avatar).'" target="_blank" >
                            <img src="'.$avatar.'" class="fancybox" style="width: 50px"/>
                            </a>';
        foreach($this->product_galleries as $gallery) {
            $result = $result.'<a class="fancybox" data-fancybox="gallery" href="'.$gallery->url.'" target="_blank"></a>';
        }
        return $result;
    }

    public function getDataWithPricesAttribute($value) {
        return Product::select(['id', 'name', 'model_id', 'code', 'manufacture_id', 'status', 'norm'])
            ->with([
                'units' => function($q) {
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.is_base', 'DESC')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.*', 'units.name'])
                        ->with([
                            'prices' => function($q1) {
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
                }
            ])
            ->where('id', $this->id)
            ->first()
            ->toArray();
    }

    public static function searchByFilter($filter, $user_id = null) {
        $select = [
            'product_infos.*', 'u.name as unit_name',
            'pu.unit_id as unit_id', 'pm.name as model_name',
            ];
        $relation = [
            'group' => function($q) {
                $q->select(['id', 'name']);
            },
            'brand' => function($q) {
                $q->select(['id', 'name']);
            },
            'origin' => function($q) {
                $q->select(['id', 'name']);
            },
            'manufacture' => function($q) {
                $q->select(['id', 'name', 'code']);
            },
            'order_code' => function($q) {
                $q->select(['id', 'name']);
            },
            'attributes' => function($q) {
                $q->with(['attribute', 'unittech']);
            },
            'employee_update' => withInfo(),
            'employee_create' => withInfo(),
            'product_galleries',
            'units' => function($q) {
                $q->with('unit');
            },
            'model' => function($q) {
                $q->select(['id', 'name']);
            },
            'product_recipe_products' => function($q) {
                $q->select(['product_infos.id', 'product_infos.code', 'product_infos.name']);
            },
            'product_accessories' => function($q) {
                $q->select(['product_infos.id', 'product_infos.code', 'product_infos.name']);
            },
            'product_install_accessories' => function($q) {
                $q->select(['product_infos.id', 'product_infos.code', 'product_infos.name']);
            }
            // 'barcodes' => function($q) {
            //     $q->select(['barcodes.id', 'barcodes.name']);
            // },
        ];
        if ($user_id) {
            $user = Employee::query()->find($user_id);
        } else {
            $user = Auth::user();
        }
        $products = ProductInfo::leftJoin('product_info_units as pu', function($join) {
            $join->on('product_infos.id', '=', 'pu.product_info_id');
        })
//            ->leftJoin('product_company_coefficients as pcc', function($join) use ($user) {
//                $join->on('pcc.product_id', '=', 'products.id')->on('pcc.company_id', '=', DB::raw($user->info->company_id));
//            })
//            ->leftJoin('product_unit_prices as pp', function($join) {
//                $join->on('pp.product_unit_id', '=', 'pu.id');
//            })
            ->leftJoin('pi_units as u', function($join) {
                $join->on('pu.unit_id', '=', 'u.id');
            })
            ->leftJoin('pi_models as pm', function($join) {
                $join->on('pm.id', '=', 'product_infos.model_id');
            })
            ->where('pu.is_base', '=', true)
//            ->where('pp.price_type_id', 1)
            ->select($select)->with($relation);

//        if (!empty($filter->type) && $filter->type == 'deleted') {
//            $products = $products->where('products.status', '=', 0);
//        } else {
//            $products = $products->where('products.status', '=', 1);
//        }
        $products = $products->where('product_infos.status', '!=',0);

        if (!empty($filter->product_info_ids)) {
            $products = $products->whereIn('product_infos.id', $filter->product_info_ids);
        }

        if (!empty($filter->name)) {
            $products = $products->where('product_infos.name', 'like', '%'.$filter->name.'%');
        }

//        if (!empty($filter->barcodes)) {
//            $barcodes = PIBarcode::where('name', 'like', '%'.$filter->barcodes.'%')->pluck('id')->toArray();
//            $product_ids = ProductBarcode::whereIn('barcode_id', $barcodes)->pluck('product_id')->toArray();
//            $products = $products->whereIn('products.id', $product_ids);
//        }

        if (!empty($filter->order_code)) {
            $barcodes = PIBarcode::where('name', 'like', '%'.$filter->order_code.'%')->pluck('id')->toArray();
            $products = $products->whereIn('product_infos.barcode_id', $barcodes);
        }

        if (!empty($filter->product_recipe_products)) {
            $target = self::where('code', $filter->product_recipe_products)->first();
            if ($target) {
                $ids = RecipeProduct::where('product_id', $target->id)->pluck('base_product_id')->toArray();
            } else $ids = [];
            $products = $products->whereIn('products.id', $ids);
        }

        if (!empty($filter->product_accessories)) {
            $target = self::where('code', $filter->product_accessories)->first();
            if ($target) {
                $ids = ProductHasAccessory::where('product_id', $target->id)->pluck('base_product_id')->toArray();
            } else $ids = [];
            $products = $products->whereIn('products.id', $ids);
        }

        if (!empty($filter->product_install_accessories)) {
            $target = self::where('code', $filter->product_install_accessories)->first();
            if ($target) {
                $ids = ProductHasInstallAccessory::where('product_id', $target->id)->pluck('base_product_id')->toArray();
            } else $ids = [];
            $products = $products->whereIn('products.id', $ids);
        }

        if (!empty($filter->note)) {
            $products = $products->where('product_infos.note', 'like', '%'.$filter->note.'%');
        }

        if (!empty($filter->english_name)) {
            $products = $products->where('product_infos.english_name', 'like', '%'.$filter->english_name.'%');
        }

        if (!empty($filter->model)) {
            $products = $products->where('product_infos.model_id', '=', $filter->model);
        }

        if (!empty($filter->brand_id)) {
            $products = $products->where('product_infos.brand_id', '=', $filter->brand_id);
        }

        if (!empty($filter->product_type)) {
            $products = $products->where('product_infos.product_type', '=', $filter->product_type);
        }

        if (!empty($filter->product_cates)) {
            $products = $products->whereIn('product_infos.product_cate', $filter->product_cates);
        }

        if (!empty($filter->group_id)) {
            $products = $products->where('product_infos.group_id', '=', $filter->group_id);
        }

        if (!empty($filter->origin_id)) {
            $products = $products->where('product_infos.origin_id', '=', $filter->origin_id);
        }

        if (!empty($filter->manufacture_id)) {
            $products = $products->where('product_infos.manufacture_id', '=', $filter->manufacture_id);
        }

        if (!empty($filter->created_by)) {
            $products = $products->where('product_infos.created_by', '=', $filter->created_by);
        }

        if (!empty($filter->updated_by)) {
            $products = $products->where('product_infos.updated_by', '=', $filter->updated_by);
        }

        if (!empty($filter->code)) {
            $products = $products->where('product_infos.code', 'like', '%'.$filter->code.'%');
        }

        if (!empty($filter->model_name)) {
            $products = $products->where('pm.name', 'like', '%'.$filter->model_name.'%');
        }

        if (empty($filter->order)) {
            $products = $products->orderBy('product_infos.created_at', 'DESC');
        }

        return $products;
    }

    public static function getDataForVersion($id) {
        return self::getDataForEdit($id);
    }

    public function getUnitsForHistoryAttribute($value) {
        return ProductUnit::where('product_id', $this->id)
            ->select(['id', 'unit_id', 'product_id', 'unit_coefficient', 'cost_price', 'buy_price'])
            ->with([
                'prices' => function($q) {
                    $q->select(['id', 'price_type_id', 'product_unit_id', 'price', 'coefficient', 'sale_max_percent'])
                        ->with([
                            'expected_prices' => function($q1) {
                                $q1->where('effect_date', '>', date('Y-m-d'))->orderBy('effect_date', 'ASC')
                                    ->select(['unit_price_id', 'price', 'coefficient', 'sale_max_percent', 'effect_date']);
                            }
                        ]);
                },
                'unit' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->orderBy('is_base', 'DESC')
            ->orderBy('unit_coefficient', 'ASC')
            ->get();
    }

    public function getAccessoriesForHistoryAttribute() {
        $result = [];
        $accessories = ProductHasAccessory::where('base_product_id', $this->id)->get();
        foreach($accessories as $a) {
            array_push($result, [
                'product_name' => $a->product->name,
                'product_code' => $a->product->code,
                'order_code' => $a->order_code ? $a->order_code->name : '',
                'unit_name' => $a->unit->name,
                'qty' => $a->qty
            ]);
        }
        return $result;
    }

    public function getInstallAccessoriesForHistoryAttribute() {
        $result = [];
        $accessories = ProductHasInstallAccessory::where('base_product_id', $this->id)->get();
        foreach($accessories as $a) {
            array_push($result, [
                'product_name' => $a->product->name,
                'product_code' => $a->product->code,
                'order_code' => $a->order_code ? $a->order_code->name : '',
                'unit_name' => $a->unit->name,
                'qty' => $a->qty
            ]);
        }
        return $result;
    }

    public function getCompanyCoefficientsForHistoryAttribute() {
        $result = [];
        $list = ProductCompanyCoefficient::where('product_id', $this->id)->get();
        foreach($list as $l) {
            array_push($result, [
                'company' => $l->company->name,
                'coefficient' => $l->coefficient
            ]);
        }
        return $result;
    }

    public function getRepairAccessoriesForHistoryAttribute() {
        $result = [];
        $accessories = ProductHasRepairAccessory::where('base_product_id', $this->id)->get();
        foreach($accessories as $a) {
            array_push($result, [
                'product_name' => $a->product->name,
                'product_code' => $a->product->code,
            ]);
        }
        return $result;
    }

    public function getTechAttachmentsForHistoryAttribute() {
        $result = [];
        $attachments = ProductTechAttachment::where('product_id', $this->id)->get();
        foreach($attachments as $a) {
            $files = [];
            foreach($a->files as $f) {
                array_push($files, [
                    'name' => $f->name,
                    'path' => $f->path
                ]);
            }
            array_push($result, [
                'type' => $a->attachment_type->name,
                'files' => $files,
            ]);
        }
        return $result;
    }

    public function getRecipeForHistoryAttribute() {
        $result = [];
        $recipe_products = RecipeProduct::where('base_product_id', $this->id)->get();
        foreach($recipe_products as $a) {
            array_push($result, [
                'product_name' => $a->product->name,
                'product_code' => $a->product->code,
                'order_code' => $a->order_code ? $a->order_code->name : '',
                'unit_name' => $a->unit->name,
                'qty' => $a->qty
            ]);
        }
        return $result;
    }

    public function getVideosForHistoryAttribute($value) {
        $result = '';
        foreach($this->videos as $video) {
            $result = $result."- ".$video->name.": ".$video->url."<br>";
        }
        return $result;
    }

    public function getAttributesForHistoryAttribute($value) {
        $result = '';
        foreach($this->attribute_product as $attr) {
            $result = $result."- ".$attr['attribute_name'].": ".$attr['value']." ".$attr['unittech_name']."<br>";
        }
        return $result;
    }

    public function getAttributesForExcelAttribute($value) {
        $result = '';
        foreach($this->attribute_product as $attr) {
            $result = $result."- ".$attr['attribute_name'].": ".$attr['value']." ".$attr['unittech_name']."\n";
        }
        return $result;
    }

    public function getAttributesForPrintAttribute($value) {
        $result = '';
        foreach($this->attribute_product as $attr) {
            if (!$attr['need_print']) continue;
            $result = $result."- ".$attr['attribute_name'].": ".$attr['value']." ".$attr['unittech_name']."<br>";
        }
        return $result;
    }

    public function getSuppliersForHistoryAttribute($value) {
        $result = [];
        foreach($this->suppliers as $supplier) {
            array_push($result, $supplier->fullname);
        }
        return join(', ', $result);
    }

    public function getBarcodesForHistoryAttribute($value) {
        $result = [];
        foreach($this->barcodes as $barcode) {
            array_push($result, $barcode->name);
        }
        return join(', ', $result);
    }

    // Lưu lịch sử thay đổi
    public function saveHistory($version) {
        $origin = $this->getOriginal();
        $changes = $this->getAttributes();

        foreach($origin as $key => $value) {
            if (!in_array($key, $this->ignoreProperties, true) && checkDiff($origin[$key], $changes[$key])) {
                $old_value = $origin[$key];
                $new_value = $changes[$key];

                $this->createHistoryRecord($version, $key, $old_value, $new_value);
            }
        }
    }

    public function createHistoryRecord($version_id, $column_name, $old_value, $new_value) {
        $history = new ProductHistory();
        $history->product_version_id = $version_id;
        $history->table_name = 'products';
        $history->column_name = $column_name;
        switch ($column_name) {
            case "promotion":
                $old_value = $old_value ? 'Có' : 'Không';
                $new_value = $new_value ? 'Có' : 'Không';
                break;
            case "need_environment_tax":
                $old_value = $old_value ? 'Có' : 'Không';
                $new_value = $new_value ? 'Có' : 'Không';
                break;
            case "guarantee_type":
                if ($old_value) $old_value = $this->guarantee_map[$old_value];
                if ($new_value) $new_value = $this->guarantee_map[$new_value];
                break;
            case "product_type":
                if ($old_value) $old_value = self::PRODUCT_TYPES[$old_value];
                if ($new_value) $new_value = self::PRODUCT_TYPES[$new_value];
                break;
            case "product_cate":
                if ($old_value) $old_value = $this->product_cates[$old_value];
                if ($new_value) $new_value = $this->product_cates[$new_value];
                break;
            case "brand_id":
                if ($old_value) $old_value = Brand::findOrFail($old_value)->name;
                if ($new_value) $new_value = Brand::findOrFail($new_value)->name;
                break;
            case "origin_id":
                if ($old_value) $old_value = Origin::findOrFail($old_value)->name;
                if ($new_value) $new_value = Origin::findOrFail($new_value)->name;
                break;
            case "manufacture_id":
                if ($old_value) $old_value = Manufacture::findOrFail($old_value)->name;
                if ($new_value) $new_value = Manufacture::findOrFail($new_value)->name;
                break;
            case "group_id":
                if ($old_value) $old_value = Group::findOrFail($old_value)->name;
                if ($new_value) $new_value = Group::findOrFail($new_value)->name;
                break;
            case "model_id":
                if ($old_value) $old_value = ProductModel::findOrFail($old_value)->name;
                if ($new_value) $new_value = ProductModel::findOrFail($new_value)->name;
                break;
            case "barcode_id":
                if ($old_value) $old_value = Barcode::findOrFail($old_value)->name;
                if ($new_value) $new_value = Barcode::findOrFail($new_value)->name;
                break;
            case "company_id":
                if ($old_value) $old_value = Company::findOrFail($old_value)->name;
                if ($new_value) $new_value = Company::findOrFail($new_value)->name;
                break;
        }
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->product_name = '';
        $history->status = 1;
        $history->action = 1;
        $history->product_id = $this->id;
        if (!Auth::user()) $history->created_by = config('admin');
        $history->save();
    }

    public function generateCode() {
        $prefix = $this->brand->code;
        if ($this->brand->code != $this->manufacture->code) $prefix = $prefix.$this->manufacture->code;
        $prefix = $prefix."-".$this->model->name;
        $code = $prefix;
        $count = 0;
        $exist = Product::where('code', $code)->where('id', '!=', $this->id)->count();
        while ($exist) {
            $count += 1;
            $code = $prefix.":".generateCode(2, $count);
            $exist = Product::where('code', $code)->where('id', '!=', $this->id)->first();
        }
        $this->code = $code;
        $this->save();
    }

    /**
     * Trả về số lượng tồn của hàng hóa
     *
     * in_stock - Số lượng tồn dự kiến (không bao gồm số lượng giữ)
     * prepick_qty - Số lượng giữ dự kiến
     * in_warehouse - Số lượng tồn dự kiến (bao gồm số lượng giữ)
     *
     * @param $id ID hàng
     * @param $warehouse_ids ID các kho cần check tồn
     * @param $unit_id ID đơn vị
     * @param $employee_id ID nhân viên (nếu cần check giữ hàng)
     * @param $customer_id ID khách hàng (nếu cần check giữ hàng)
     * @param $except ID phiếu đề nghị xuất kho cần bỏ qua khi tính tồn dự kiến
     * @return object
     */
    public static function getStockDetail($id, $warehouse_ids, $unit_id, $employee_id, $customer_id = null, $except = null) {
        if (!is_array($warehouse_ids)) $warehouse_ids = [$warehouse_ids];
        if (!$employee_id) $employee_id = Auth::user()->id;

        $stocks = Stock::whereIn('warehouse_id', $warehouse_ids)->where('stocks.product_id', $id)->pluck('id')->toArray();
        $result = Stock::whereIn('warehouse_id', $warehouse_ids)
            ->leftJoin('product_units as pu', 'pu.product_id', '=', 'stocks.product_id')
            ->where('stocks.product_id', $id);
        if ($unit_id) {
            $result = $result->where('pu.unit_id', $unit_id);
        } else {
            $result = $result->where('pu.is_base', true);
        }

        $result = $result->select(['stocks.product_id', 'pu.unit_id',
            DB::raw('SUM(stocks.accounting_qty - stocks.prepick_qty) as in_stock'),
            DB::raw('SUM(stocks.accounting_qty) as in_warehouse'), 'pu.unit_coefficient'
        ])
            ->groupBy(['stocks.product_id', 'pu.unit_coefficient', 'pu.unit_id'])
            ->first();

        if (!$result) return [];

        $prepick = PrepickStockDetail::whereIn('stock_id', $stocks)
            ->where('employee_id', $employee_id);
        if (!empty($customer_id)) {
            $prepick = $prepick->where('customer_id', $customer_id);
        }
        $prepick = $prepick->sum('qty');

        $result->prepick_qty = $prepick;

        $pending_products = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('d.product_id', $id)
            ->whereIn('r.warehouse_id', $warehouse_ids);

        if ($except) {
            $pending_products = $pending_products->where('r.id', '!=', $except);
        }
        $pending_products = $pending_products->get();

        foreach($pending_products as $p) {
            $result->in_stock -= ($p->export_total_qty - $p->export_prepick_qty);
            $result->in_warehouse -= $p->export_total_qty;
        }

        $pending_prepicks = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->join('product_export_requests as pr', 'r.product_export_request_id', '=', 'pr.id')
            ->where('pr.created_by', $employee_id)
            ->whereIn('pr.type', [ProductExportRequest::XUAT_HANG_THUONG, ProductExportRequest::XUAT_HANG_KM])
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('d.product_id', $id)
            ->whereIn('r.warehouse_id', $warehouse_ids);

        if (!empty($customer_id)) {
            $pending_prepicks = $pending_prepicks->where('pr.customer_id', '=', $customer_id);
        }

        if ($except) {
            $pending_prepicks = $pending_prepicks->where('r.id', '!=', $except);
        }
        $pending_prepicks = $pending_prepicks->get();

        foreach($pending_prepicks as $p) {
            $result->prepick_qty -= $p->export_prepick_qty;
        }

        $result->prepick_qty = floor($result->prepick_qty / $result->unit_coefficient);
        $result->in_stock = floor($result->in_stock / $result->unit_coefficient);
        $result->in_warehouse = floor($result->in_warehouse / $result->unit_coefficient);
        return $result;
    }

    public static function getJoinStockDetail($id, $warehouse_ids, $unit_id, $employee_id, $customer_id = null, $except = null) {
        $product = self::find($id);
        $unit_coefficient = $unit_id ? self::getUnitCoefficient($id, $unit_id) : 1;
        $result = [
            'product_id' => $id,
            'join_qty' => 0
        ];
        if (!count($product->recipe_products)) return $result;
        $min = INF;
        foreach ($product->recipe_products as $p) {
            $p_stock = self::getStockDetail($p->product_id, $warehouse_ids, null, $employee_id, $customer_id);
            $in_stock = floor(setDefault($p_stock, 'in_stock', 0) / $p->qty);
            if ($in_stock < $min) $min = $in_stock;
        }

        $result['join_qty'] = floor($min / $unit_coefficient);

        return $result;
    }

    public static function saleReportSearchData($request, $getTotal = false) {
        $result = Product::fromSub(function ($query) use ($request) {
            $query->from('stocks as s')
                ->join('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
                ->join('product_export_details as ped', 'asl.product_export_detail_id', '=', 'ped.id')
                ->join('product_exports as pe', 'ped.parent_id', '=', 'pe.id')
                ->join('contracts as c', 'pe.contract_id', '=', 'c.id')
                // ->join('customers as cus', 'c.customer_id', '=', 'cus.id')
                ->where('asl.product_export_detail_id', '!=', null)
                ->whereIn('pe.type', [ProductExport::XUAT_HANG_KM, ProductExport::XUAT_HANG_THUONG]);

            if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
            } else {
                $warehouses = Warehouse::getWarehousesByCurrentUser();
            }
            $warehouse_ids = $warehouses->pluck('id')->toArray();
            $query->whereIn('s.warehouse_id', $warehouse_ids);

            if (!empty($request->from_date)) {
                $query->where('asl.created_at', '>=', $request->from_date);
            }

            if (!empty($request->to_date)) {
                $query->where('asl.created_at', '<', addDay($request->to_date));
            }

            if (!empty($request->customer_id)) {
                $query->where('c.customer_id', $request->customer_id);
            }

            if (!empty($request->company_id)) {
                $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->where('company_id', $request->company_id)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $query->whereIn('c.created_by', $employees);
            }

            if (!empty($request->department_id)) {
                $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->where('department_id', $request->department_id)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $query->whereIn('c.created_by', $employees);
            }

            if (!empty($request->employee_id)) {
                $query->where('c.created_by', $request->employee_id);
            }

            $query->select([
                's.product_id as product_id',
                DB::raw('SUM(-asl.change) as export_qty'),
                DB::raw('SUM(-asl.change * ped.export_price) as total_export_price'),
                DB::raw('SUM(-asl.change * ped.price) as total_price'),
                DB::raw('SUM(-asl.change * ped.price * c.vat_percent / 100) as total_tax'),
            ])
                ->groupBy(['s.product_id']);
        }, 'sub')
            ->join('products as p', 'p.id', '=', 'sub.product_id')
            ->with([
                'units' => withUnits(),
            ]);

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->product_group)) {
            $result = $result->where('p.group_id', $request->product_group);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if($getTotal) {
            $result = $result->select([
                DB::raw('SUM(sub.export_qty) AS export_qtys'),
                DB::raw('SUM(sub.total_price + sub.total_tax) AS total'),
                DB::raw('SUM(sub.total_price - sub.total_export_price) AS total_interest'),
                DB::raw('SUM(sub.total_tax) AS total_taxs'),
                DB::raw('SUM(sub.total_export_price) AS total_export_prices'),
                DB::raw('SUM(sub.total_price) AS total_prices'),
            ]);
        } else {
            $result = $result->select([
                'p.id', 'p.name as product_name', 'p.code as product_code',
                'sub.export_qty',
                'sub.total_export_price',
                'sub.total_price',
                'sub.total_tax',
                DB::raw('sub.total_export_price / sub.export_qty as export_price'),
                DB::raw('sub.total_price / sub.export_qty as price'),
                DB::raw('sub.total_price + sub.total_tax as total'),
                DB::raw('sub.total_price - sub.total_export_price as interest')
            ])
                ->orderBy('p.name', 'ASC');
        }
        return $result;
    }

    public static function orderImportReportSearchData($request) {
        $result = Product::fromSub(function ($query) use ($request) {
            $query->from('stocks as s')
                ->join('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
                ->join('product_import_details as pid', 'asl.product_import_detail_id', '=', 'pid.id')
                ->join('product_imports as pi', 'pid.parent_id', '=', 'pi.id')
                ->join('warehouse_imports as wi', 'pi.warehouse_import_id', '=', 'wi.id')
                ->where('asl.type', '=', 1)
                ->where('asl.product_import_detail_id', '!=', null)
                ->whereIn('pi.type', [ProductImport::MUA_HANG_NUOC_NGOAI, ProductImport::MUA_HANG_TRONG_NUOC]);

            if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
            } else {
                $warehouses = Warehouse::getWarehousesByCurrentUser();
            }
            $warehouse_ids = $warehouses->pluck('id')->toArray();
            $query->whereIn('s.warehouse_id', $warehouse_ids);

            if (!empty($request->from_date)) {
                $query->where('asl.created_at', '>=', $request->from_date);
            }

            if (!empty($request->to_date)) {
                $query->where('asl.created_at', '<', addDay($request->to_date));
            }

            if (!empty($request->supplier_id)) {
                $query->where('wi.supplier_id', $request->supplier_id);
            }

            $query->select([
                's.product_id as product_id',
                DB::raw('SUM(asl.change) as import_qty'),
                DB::raw('SUM(asl.change * pid.import_price) as total_import_price'),
            ])
                ->groupBy(['s.product_id']);
        }, 'sub')
            ->join('products as p', 'p.id', '=', 'sub.product_id')
            ->with([
                'units' => function($q) {
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.*', 'units.name']);
                },
            ]);

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->product_group)) {
            $result = $result->where('p.group_id', $request->product_group);
        }

        $result = $result->select([
            'p.id', 'p.name as product_name', 'p.code as product_code',
            'sub.import_qty',
            'sub.total_import_price',
            DB::raw('sub.total_import_price / sub.import_qty as import_price'),
        ])
            ->orderBy('p.name', 'ASC');

        return $result;
    }

    public static function accountingWarehouseReportFilter($result, $request) {
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
        } else {
            $warehouses = Warehouse::getWarehousesByCurrentUser();
        }
        $warehouse_ids = $warehouses->pluck('id')->toArray();
        $result = $result->whereIn('s.warehouse_id', $warehouse_ids);

        if (!empty($request->to_date)) {
            $result = $result->where('asl.id', '=', DB::raw("(select max(id) from accounting_stock_logs where stock_id = s.id and created_at < '".addDay($request->to_date)."')"));
        } else {
            $result = $result->where('asl.id', '=', DB::raw("(select max(id) from accounting_stock_logs where stock_id = s.id)"));
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }

        if (!empty($request->brand_ids)) {
            $result = $result->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->manufacture_ids)) {
            $result = $result->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        if (!empty($request->group_ids)) {
            $result = $result->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_types)) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }
    }

    public static function accountingWarehouseReportSearchData($request) {
        $result = Product::from('products as p')
            ->join('stocks as s', 'p.id', '=', 's.product_id')
            ->join('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->where('asl.value_after', '>', 0)
            ->with([
                'units' => withUnits(),
            ])
            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code',
                'b.name as brand', 'pm.name as model',
                DB::raw('SUM(asl.qty_after) as total_qty'), DB::raw('SUM(asl.value_after) as value_after')
            ]);

        self::accountingWarehouseReportFilter($result, $request);

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])
            ->orderBy('p.name', 'ASC');

        return $result;
    }

    public static function accountingWarehouseReportSummary($request) {
        $result = Product::from('products as p')
            ->join('stocks as s', 'p.id', '=', 's.product_id')
            ->join('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->select([
                DB::raw('SUM(asl.qty_after) as total_qty'), DB::raw('SUM(asl.value_after) as value_after')
            ]);

        self::accountingWarehouseReportFilter($result, $request);

        $result = $result->first();

        return $result;
    }

    public function getCanRetailAttribute() {
        return in_array($this->product_type, ['accessories', 'supplies', 'tool','lubricant','cleaning_chemicals','tire_making_materials']);
    }

    public static function accountingStockCardSearchData($request) {
        $data = [];
        $product = Product::from('products as p')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->with([
                'units' => withUnits(),
            ])
            ->where('p.id', $request->product_id)
            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'])
            ->first();

        $result = Product::from('products as p')
            ->join('stocks as s', 's.product_id', '=', 'p.id')
            ->join('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
            ->select(['p.id as id',
                DB::raw('SUM(CASE WHEN asl.change > 0 THEN asl.change ELSE 0 END) as import_qty'),
                DB::raw('SUM(CASE WHEN asl.change < 0 THEN asl.change ELSE 0 END) as export_qty'),
            ])
            ->where('p.id', $request->product_id)
            ->where('asl.change', '!=', 0)
            ->where('s.warehouse_id', $request->warehouse_id);

        if (!empty($request->from_date)) {
            $result = $result->where('asl.created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $result = $result->where('asl.created_at', '<', addDay($request->to_date));
        }

        $result = $result->groupBy(['p.id'])->first();

        if ($result) {
            $product->import_qty = $result->import_qty;
            $product->export_qty = $result->export_qty;

            $details = AccountingStockLog::from('accounting_stock_logs as asl')
                ->leftJoin('stocks as s', 'asl.stock_id', '=', 's.id')
                ->leftJoin('warehouses as w', 's.warehouse_id', '=', 'w.id')
                ->with([
                    'product_import_detail' => function($q) {
                        $q->with([
                            'parent' => function($q1) {
                                $q1->select(['id', 'code', 'note', 'warehouse_import_id'])
                                    ->with([
                                        'warehouse_import' => function($q2) {
                                            $q2->select(['id', 'warehouse_import_request_id', 'supplier_id'])
                                                ->with([
                                                    'warehouse_import_request' => function($q3) {
                                                        $q3->select(['id', 'product_import_request_id'])
                                                            ->with([
                                                                'product_import_request' => function($q4) {
                                                                    $q4->select(['id', 'created_by'])
                                                                        ->with([
                                                                            'employee_create' => withInfo(true)
                                                                        ]);
                                                                }
                                                            ]);
                                                    },
                                                    'supplier' => function($q3) {
                                                        $q3->select(['id', 'fullname', 'code']);
                                                    }
                                                ]);
                                        }
                                    ]);
                            }
                        ])->select(['id', 'parent_id', 'import_price', 'product_id']);
                    },
                    'beginning_stock' => function($q) {
                        $q->select(['id', 'import_price', 'product_id']);
                    },
                    'product_export_detail' => function($q) {
                        $q->with([
                            'parent' => function($q1) {
                                $q1->select(['id', 'code', 'note', 'customer_name', 'customer_id', 'warehouse_export_id'])
                                    ->with([
                                        'customer' => function($q) {
                                            $q->select(['id', 'code']);
                                        },
                                        'warehouse_export' => function($q2) {
                                            $q2->select(['id', 'warehouse_export_request_id'])
                                                ->with([
                                                    'warehouse_export_request' => function($q3) {
                                                        $q3->select(['id', 'product_export_request_id'])
                                                            ->with([
                                                                'product_export_request' => function($q4) {
                                                                    $q4->select(['id', 'created_by'])
                                                                        ->with([
                                                                            'employee_create' => withInfo(true)
                                                                        ]);
                                                                }
                                                            ]);
                                                    }
                                                ]);
                                        }
                                    ]);
                            }
                        ])->select(['id', 'parent_id', 'export_price', 'product_id']);
                    },
                    'inventory_export_detail' => function($q) {
                        $q->with([
                            'parent' => function($q1) {
                                $q1->select(['id', 'code', 'note']);
                            }
                        ])->select(['id', 'parent_id', 'export_price', 'product_id']);
                    },
                    'inventory_import_detail' => function($q) {
                        $q->with([
                            'parent' => function($q1) {
                                $q1->select(['id', 'code', 'note']);
                            }
                        ])->select(['id', 'parent_id', 'import_price', 'product_id']);
                    },
                ])
                ->where('s.product_id', $request->product_id)
                ->where('s.warehouse_id', $request->warehouse_id);

            if (!empty($request->from_date)) {
                $details = $details->where('asl.created_at', '>=', $request->from_date);
            }

            if (!empty($request->to_date)) {
                $details = $details->where('asl.created_at', '<', addDay($request->to_date));
            }

            $details = $details->select(['asl.*', 'w.code as warehouse_code'])
                ->orderBy('asl.created_at', 'ASC')
                ->orderBy('asl.id', 'ASC')
                ->get();

            $data['details'] = $details;
        } else $data['details'] = [];

        // Tính tồn dầu kỳ
        $start = AccountingStockLog::from('accounting_stock_logs as asl')
            ->join('stocks as s', 'asl.stock_id', '=', 's.id')
            ->where('s.product_id', $request->product_id)
            ->where('s.warehouse_id', $request->warehouse_id);

        if (!empty($request->from_date)) $start = $start->where('asl.created_at', '>=', $request->from_date);

        $start = $start->orderBy('asl.created_at', 'ASC')
            ->orderBy('asl.id', 'ASC')
            ->select(['asl.*'])
            ->first();

        if ($start) {
            $product->qty_before = $start->qty_before;
            $product->value_before = $start->value_before;
        }

        // Tính tồn cuối kỳ
        $end = AccountingStockLog::from('accounting_stock_logs as asl')
            ->join('stocks as s', 'asl.stock_id', '=', 's.id')
            ->where('s.product_id', $request->product_id)
            ->where('s.warehouse_id', $request->warehouse_id);

        if (!empty($request->to_date)) $end = $end->where('asl.created_at', '<', addDay($request->to_date));

        $end = $end->orderBy('asl.created_at', 'DESC')
            ->orderBy('asl.id', 'DESC')
            ->select(['asl.*'])
            ->first();
        if ($end) {
            $product->qty_after = $end->qty_after;
            $product->value_after = $end->value_after;
            if (!$start) {
                $product->qty_before = $product->qty_after;
                $product->value_before = $product->value_after;
            }
        }

        $data['product'] = $product;

        return $data;
    }

    public static function accountingMultiWarehouseReportFilter($result, $request, $user = null) {
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $warehouses = self::getWarehousesInvalid($request->filter['warehouses'], $user);
        } else {
            $warehouses = Warehouse::getWarehousesByCurrentUser();
        }
        $warehouse_ids = $warehouses->pluck('id')->toArray();
        $result = $result->whereIn('s.warehouse_id', $warehouse_ids);

        if (!empty($request->to_date)) {
            $result = $result->where('asl.id', '=', DB::raw("(select max(id) from accounting_stock_logs where stock_id = s.id and created_at < '".addDay($request->to_date)."')"));
        } else {
            $result = $result->where('asl.id', '=', DB::raw("(select max(id) from accounting_stock_logs where stock_id = s.id)"));
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }
        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->group_ids)) {
            $result = $result->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->brand_ids)) {
            $result = $result->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->manufacture_ids)) {
            $result = $result->whereIn('p.manufacture_id', $request->manufacture_ids);
        }
    }

    public static function accountingMultiWarehouseReportSearchData($request, $user = null) {
        $result = Product::fromSub(function($query) use ($request, $user) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model', DB::raw('SUM(asl.qty_after) as total_qty')];
            $query->from('products as p')
                ->join('stocks as s', 'p.id', '=', 's.product_id')
                ->join('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');

            if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                $warehouses = Warehouse::whereIn('id', $request->filter['warehouses'])->get();
            } else {
                $warehouses = Warehouse::getWarehousesByCurrentUser($user);
            }

            foreach($warehouses as $warehouse) {
                array_push($select, DB::raw('SUM(CASE WHEN s.warehouse_id = '.$warehouse->id.' THEN asl.qty_after ELSE 0 END) as warehouse_'.$warehouse->id));
                array_push($select, DB::raw('SUM(CASE WHEN s.warehouse_id = '.$warehouse->id.' THEN asl.value_after ELSE 0 END) as warehouse_value_'.$warehouse->id));
            }

            self::accountingMultiWarehouseReportFilter($query, $request, $user);

            $query->groupBy([
                'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
            ])
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
            ->with([
                'units' => withUnits(),
            ])
            ->select(['*'])
            ->where('total_qty', '>', 0);

        return $result;
    }

    public static function accountingMultiWarehouseReportSummary($request) {
        $select = [];
        $result = Product::from('products as p')
            ->join('stocks as s', 'p.id', '=', 's.product_id')
            ->join('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');

        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
        } else {
            $warehouses = Warehouse::getWarehousesByCurrentUser();
        }

        foreach($warehouses as $warehouse) {
            array_push($select, DB::raw('SUM(CASE WHEN s.warehouse_id = '.$warehouse->id.' THEN asl.qty_after ELSE 0 END) as warehouse_'.$warehouse->id));
            array_push($select, DB::raw('SUM(CASE WHEN s.warehouse_id = '.$warehouse->id.' THEN asl.value_after ELSE 0 END) as warehouse_value_'.$warehouse->id));
        }

        self::accountingMultiWarehouseReportFilter($result, $request);

        $result = $result->select($select)->first();

        return $result;
    }

    public static function changeSummaryReportSearchData($request, $user = null) {
        $result = Product::fromSub(function ($query) use ($request, $user) {
            $query->from('stock_positions as sp')
                ->join('stock_position_logs as spl', 'spl.stock_position_id', '=', 'sp.id')
                ->select(['sp.id as id', 'sp.product_id as product_id',
                    DB::raw("SUM(CASE WHEN spl.change > 0 ".($request->from_date ? "AND date(spl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(spl.created_at) <= '$request->to_date'" : "")." THEN spl.change ELSE 0 END) as import_qty"),
                    DB::raw("SUM(CASE WHEN spl.change < 0 ".($request->from_date ? "AND date(spl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(spl.created_at) <= '$request->to_date'" : "")." THEN spl.change ELSE 0 END) as export_qty"),
                ]);

            if (isset($request->filter['positions'])) {
                $position_ids = $request->filter['positions'];
            } else {
                if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                    $warehouses = self::getWarehousesInvalid($request->filter['warehouses'], $user);
                } else {
                    $warehouses = Warehouse::getWarehousesByCurrentUser($user);
                }
                $warehouse_ids = $warehouses->pluck('id')->toArray();
                $position_ids = Position::query()
                    ->whereHas('space.row.house.warehouse', function ($q) use ($warehouse_ids) {
                        $q->whereIn('id', $warehouse_ids);
                    })
                    ->pluck('id')
                    ->toArray();
                $free_position_ids = Position::query()
                    ->whereIn('warehouse_id', $warehouse_ids)
                    ->whereNull('space_id')
                    ->pluck('id')
                    ->toArray();
                $position_ids = array_merge($position_ids, $free_position_ids);
            }

            if (!empty($request->filter)) {
                if (isset($request->filter['houses'])) {
                    $houses = House::whereIn('id', $request->filter['houses'])->get();
                    foreach($houses as $house) {
                        $position_ids = array_merge($position_ids, $house->position_ids);
                    }
                }
                if (isset($request->filter['rows'])) {
                    $rows = Row::whereIn('id', $request->filter['rows'])->get();
                    foreach($rows as $row) {
                        $position_ids = array_merge($position_ids, $row->position_ids);
                    }
                }
                if (isset($request->filter['spaces'])) {
                    $spaces = Space::whereIn('id', $request->filter['spaces'])->get();
                    foreach($spaces as $space) {
                        $position_ids = array_merge($position_ids, $space->position_ids);
                    }
                }
            }
            $query->whereIn('sp.position_id', $position_ids);

            if (!empty($request->from_date)) {
                $query = $query->addSelect([
                    DB::raw("MAX(CASE WHEN date(spl.created_at) <= '".subDay($request->from_date)."' THEN spl.id ELSE -1 END) as min_id")
                ]);
            } else {
                $query = $query->addSelect([
                    DB::raw('MIN(spl.id) as min_id')
                ]);

            }

            $query->groupBy([
                'sp.id', 'sp.product_id'
            ]);
        }, 'sub')
            ->leftJoin('stock_position_logs as spl1', function($join) {
                $join->on(DB::raw('spl1.stock_position_id'), '=', 'sub.id')
                    ->on('spl1.id', '=' ,'sub.min_id');
            })
//        ->join('stock_position_logs as spl2', function($join) {
//            $join->on(DB::raw('spl2.stock_position_id'), '=', 'sub.id')
//                ->on('spl2.id', '=' ,'sub.max_id');
//        })
            ->join('products as p', 'p.id', '=', 'sub.product_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->with([
                'units' => function($q) {
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.*', 'units.name']);
                },
            ])
            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model',
                DB::raw('SUM(sub.import_qty) as import_qty'), DB::raw('SUM(sub.export_qty) as export_qty'),
            ]);

        if (!empty($request->from_date)) {
            $result = $result->addSelect([
                DB::raw('SUM(CASE WHEN spl1.qty_after THEN spl1.qty_after ELSE 0 END) as qty_before'),
            ]);
        } else {
            $result = $result->addSelect([
                DB::raw('SUM(spl1.qty_before) as qty_before'),
            ]);
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->brand_ids)) {
            $result = $result->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->group_ids)) {
            $result = $result->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->manufacture_ids)) {
            $result = $result->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])
            ->orderBy('p.name', 'ASC');
        return $result;
    }

    public static function accountingChangeSummaryReportSearchData($request, $user = null) {
        $result = Product::fromSub(function ($query) use ($request, $user) {
            $query->from('stocks as s')
                ->leftJoin('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
                ->select(['s.id as id', 's.product_id as product_id',
                    DB::raw("SUM(CASE WHEN asl.change > 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.change ELSE 0 END) as import_qty"),
                    DB::raw("SUM(CASE WHEN asl.change > 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.value_after - asl.value_before ELSE 0 END) as import_value"),
                    DB::raw("SUM(CASE WHEN asl.change < 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.change ELSE 0 END) as export_qty"),
                    DB::raw("SUM(CASE WHEN asl.change < 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.value_before - asl.value_after ELSE 0 END) as export_value"),
                ]);

            if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                $warehouses = self::getWarehousesInvalid($request->filter['warehouses'], $user);
            } else {
                $warehouses = Warehouse::getWarehousesByCurrentUser($user);
            }
            $warehouse_ids = $warehouses->pluck('id')->toArray();
            $query->whereIn('s.warehouse_id', $warehouse_ids);

            if (!empty($request->from_date)) {
                $query = $query->addSelect([
                    DB::raw("MAX(CASE WHEN date(asl.created_at) <= '".subDay($request->from_date)."' THEN asl.id ELSE -1 END) as min_id")
                ]);
            } else {
                $query = $query->addSelect([
                    DB::raw('MIN(asl.id) as min_id')
                ]);

            }

            $query->groupBy([
                's.id', 's.product_id'
            ]);
        }, 'sub');
        $result->leftJoin('accounting_stock_logs as asl1', function($join) {
            $join->on(DB::raw('asl1.stock_id'), '=', 'sub.id')
                ->on('asl1.id', '=' ,'sub.min_id');
        })
//        ->join('accounting_stock_logs as asl2', function($join) {
//            $join->on(DB::raw('asl2.stock_id'), '=', 'sub.id')
//                ->on('asl2.id', '=' ,'sub.max_id');
//        })
            ->join('products as p', 'p.id', '=', 'sub.product_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->with([
                'units' => function($q) {
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.*', 'units.name']);
                },
            ])
            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model',
                DB::raw('SUM(sub.import_qty) as import_qty'), DB::raw('SUM(sub.export_qty) as export_qty'),
                DB::raw('SUM(sub.import_value) as import_value'), DB::raw('SUM(sub.export_value) as export_value'),
            ]);

        if (!empty($request->from_date)) {
            $result = $result->addSelect([
                DB::raw('SUM(CASE WHEN asl1.qty_after THEN asl1.qty_after ELSE 0 END) as qty_before'),
                DB::raw('SUM(CASE WHEN asl1.value_after THEN asl1.value_after ELSE 0 END) as value_before')
            ]);
        } else {
            $result = $result->addSelect([
                DB::raw('SUM(asl1.qty_before) as qty_before'),
                DB::raw('SUM(asl1.value_before) as value_before')
            ]);
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->product_types)) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->group_ids)) {
            $result = $result->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->brand_ids)) {
            $result = $result->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->manufacture_ids)) {
            $result = $result->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])
            ->orderBy('p.name', 'ASC');

        return $result;
    }

    public static function accountingChangeSummaryReportSummary($request) {
        $result = Product::fromSub(function ($query) use ($request) {
            $query->from('stocks as s')
                ->join('accounting_stock_logs as asl', 'asl.stock_id', '=', 's.id')
                ->select(['s.id as id', 's.product_id as product_id',
                    DB::raw("SUM(CASE WHEN asl.change > 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.change ELSE 0 END) as import_qty"),
                    DB::raw("SUM(CASE WHEN asl.change > 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.value_after - asl.value_before ELSE 0 END) as import_value"),
                    DB::raw("SUM(CASE WHEN asl.change < 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.change ELSE 0 END) as export_qty"),
                    DB::raw("SUM(CASE WHEN asl.change < 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.value_before - asl.value_after ELSE 0 END) as export_value"),
                ]);
            if (!empty($request->filter)) {
                if (isset($request->filter['warehouses'])) {
                    $query->whereIn('s.warehouse_id', $request->filter['warehouses']);
                }
            }

            if (!empty($request->from_date)) {
                $query = $query->addSelect([
                    DB::raw("MAX(CASE WHEN date(asl.created_at) <= '$request->from_date' THEN asl.id ELSE -1 END) as min_id")
                ]);
            } else {
                $query = $query->addSelect([
                    DB::raw('MIN(asl.id) as min_id')
                ]);

            }

            $query->groupBy([
                's.id', 's.product_id'
            ]);
        }, 'sub')
            ->leftJoin('accounting_stock_logs as asl1', function($join) {
                $join->on(DB::raw('asl1.stock_id'), '=', 'sub.id')
                    ->on('asl1.id', '=' ,'sub.min_id');
            })
//        ->join('accounting_stock_logs as asl2', function($join) {
//            $join->on(DB::raw('asl2.stock_id'), '=', 'sub.id')
//                ->on('asl2.id', '=' ,'sub.max_id');
//        })
            ->join('products as p', 'p.id', '=', 'sub.product_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->select([
                DB::raw('SUM(sub.import_qty) as import_qty'), DB::raw('SUM(sub.export_qty) as export_qty'),
                DB::raw('SUM(sub.import_value) as import_value'), DB::raw('SUM(sub.export_value) as export_value'),
            ]);

        if (!empty($request->from_date)) {
            $result = $result->addSelect([
                DB::raw('SUM(CASE WHEN asl1.qty_after THEN asl1.qty_after ELSE 0 END) as qty_before'),
                DB::raw('SUM(CASE WHEN asl1.value_after THEN asl1.value_after ELSE 0 END) as value_before')
            ]);
        } else {
            $result = $result->addSelect([
                DB::raw('SUM(asl1.qty_before) as qty_before'),
                DB::raw('SUM(asl1.value_before) as value_before')
            ]);
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }

        if (!empty($request->brand_ids)) {
            $result = $result->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->group_ids)) {
            $result = $result->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_types)) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }

        $result = $result->first();
        return $result;
    }

    public static function warehouseReportSearchData($request) {
        $result = Product::from('products as p')
            ->join('stock_positions as sp', 'p.id', '=', 'sp.product_id')
            ->join('stock_position_logs as spl', 'spl.stock_position_id', '=', 'sp.id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->with([
                'units' => withUnits(),
            ])
            ->where('spl.qty_after', '>', 0)
            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model', DB::raw('SUM(spl.qty_after) as total_qty')]);

        if (isset($request->filter['positions'])) {
            $position_ids = $request->filter['positions'];
        } else {
            if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
            } else {
                $warehouses = Warehouse::getWarehousesByCurrentUser();
            }
            $warehouse_ids = $warehouses->pluck('id')->toArray();
            $position_ids = Position::query()
                ->whereHas('space.row.house.warehouse', function ($q) use ($warehouse_ids) {
                    $q->whereIn('id', $warehouse_ids);
                })
                ->pluck('id')
                ->toArray();
            $free_position_ids = Position::query()
                ->whereIn('warehouse_id', $warehouse_ids)
                ->whereNull('space_id')
                ->pluck('id')
                ->toArray();
            $position_ids = array_merge($position_ids, $free_position_ids);
        }

        if (!empty($request->filter)) {
            if (isset($request->filter['houses'])) {
                $houses = House::whereIn('id', $request->filter['houses'])->get();
                foreach($houses as $house) {
                    $position_ids = array_merge($position_ids, $house->position_ids);
                }
            }
            if (isset($request->filter['rows'])) {
                $rows = Row::whereIn('id', $request->filter['rows'])->get();
                foreach($rows as $row) {
                    $position_ids = array_merge($position_ids, $row->position_ids);
                }
            }
            if (isset($request->filter['spaces'])) {
                $spaces = Space::whereIn('id', $request->filter['spaces'])->get();
                foreach($spaces as $space) {
                    $position_ids = array_merge($position_ids, $space->position_ids);
                }
            }
        }
        $result = $result->whereIn('sp.position_id', $position_ids);

        if (!empty($request->to_date)) {
            $result = $result->where('spl.id', '=', DB::raw("(select max(id) from stock_position_logs where stock_position_id = sp.id and created_at < '".addDay($request->to_date)."')"));
        } else {
            $result = $result->where('spl.id', '=', DB::raw("(select max(id) from stock_position_logs where stock_position_id = sp.id)"));
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }

        if (!empty($request->group_ids)) {
            $result = $result->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->brand_ids)) {
            $result = $result->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->manufacture_ids)) {
            $result = $result->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        $result = $result->groupBy([
            'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
        ])
            ->orderBy('p.name', 'ASC');

        return $result;
    }

    public static function stockCardSearchData($request) {
        $data = [];
        if (isset($request->filter['positions'])) {
            $position_ids = $request->filter['positions'];
        } else {
            if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
            } else {
//                $warehouses = Warehouse::getWarehousesByCurrentUser();
                $warehouses = Warehouse::getByCompany();
            }
            $warehouse_ids = $warehouses->pluck('id')->toArray();
            $position_ids = Position::query()
                ->whereHas('space.row.house.warehouse', function ($q) use ($warehouse_ids) {
                    $q->whereIn('id', $warehouse_ids);
                })
                ->pluck('id')
                ->toArray();
            $free_position_ids = Position::query()
                ->whereIn('warehouse_id', $warehouse_ids)
                ->whereNull('space_id')
                ->pluck('id')
                ->toArray();
            $position_ids = array_merge($position_ids, $free_position_ids);
        }

        if (!empty($request->filter)) {
            if (isset($request->filter['houses'])) {
                $houses = House::whereIn('id', $request->filter['houses'])->get();
                foreach($houses as $house) {
                    $position_ids = array_merge($position_ids, $house->position_ids);
                }
            }
            if (isset($request->filter['rows'])) {
                $rows = Row::whereIn('id', $request->filter['rows'])->get();
                foreach($rows as $row) {
                    $position_ids = array_merge($position_ids, $row->position_ids);
                }
            }
            if (isset($request->filter['spaces'])) {
                $spaces = Space::whereIn('id', $request->filter['spaces'])->get();
                foreach($spaces as $space) {
                    $position_ids = array_merge($position_ids, $space->position_ids);
                }
            }
        }

        $result = Product::fromSub(function ($query) use ($request, $position_ids) {
            $query->from('stock_positions as sp')
                ->join('stock_position_logs as spl', 'spl.stock_position_id', '=', 'sp.id')
                ->select(['sp.id as id', 'sp.product_id as product_id',
                    DB::raw('SUM(CASE WHEN spl.change > 0 AND spl.position_transfer_detail_id IS NULL THEN spl.change ELSE 0 END) as import_qty'),
                    DB::raw('SUM(CASE WHEN spl.change < 0 AND spl.position_transfer_detail_id IS NULL THEN spl.change ELSE 0 END) as export_qty'),
                    DB::raw('SUM(CASE WHEN spl.change > 0 AND spl.position_transfer_detail_id IS NOT NULL THEN spl.change ELSE 0 END) as transfer_import_qty'),
                    DB::raw('SUM(CASE WHEN spl.change < 0 AND spl.position_transfer_detail_id IS NOT NULL THEN spl.change ELSE 0 END) as transfer_export_qty'),
                ])
                ->where('sp.product_id', $request->product_id)
                ->where('spl.change', '!=', 0);

//                if (!empty($request->filter)) {
//                    $query->whereIn('sp.position_id', $position_ids);
//                }
            $query->whereIn('sp.position_id', $position_ids);

            if (!empty($request->from_date)) {
                $query->where('spl.created_at', '>=', $request->from_date);
            }

            if (!empty($request->to_date)) {
                $query->where('spl.created_at', '<', addDay($request->to_date));
            }

            $query->groupBy([
                'sp.id', 'sp.product_id'
            ]);
        }, 'sub')
            ->join('products as p', 'p.id', '=', 'sub.product_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->with([
                'units' => function($q) {
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.*', 'units.name']);
                },
            ])
            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model',
                DB::raw('SUM(sub.import_qty) as import_qty'), DB::raw('SUM(sub.export_qty) as export_qty'),
                DB::raw('SUM(sub.transfer_import_qty) as transfer_import_qty'), DB::raw('SUM(sub.transfer_export_qty) as transfer_export_qty'),
            ]);

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])->first();


        if ($result) {
            if (!empty($request->from_date)) {
                $before_log = StockPositionLog::fromSub(function ($query) use ($request, $position_ids) {
                    $query->from('stock_positions as sp')
                        ->join('stock_position_logs as spl', 'spl.stock_position_id', '=', 'sp.id')
                        ->select(['sp.id as id', 'sp.product_id as product_id',
                            DB::raw('MAX(spl.id) as max_id')])
                        ->where('sp.product_id', $request->product_id)
                        ->where('spl.created_at', '<', $request->from_date);

//                        if (!empty($request->filter)) {
//                            $query->whereIn('sp.position_id', $position_ids);
//                        }

                    $query->whereIn('sp.position_id', $position_ids);
                    $query->groupBy([
                        'sp.id', 'sp.product_id'
                    ]);
                }, 'sub')
                    ->join('stock_position_logs as spl2', function($join) {
                        $join->on(DB::raw('spl2.stock_position_id'), '=', 'sub.id')
                            ->on('spl2.id', '=' ,'sub.max_id');
                    })
                    ->select([
                        DB::raw('SUM(spl2.qty_after) as qty'),
                    ])
                    ->first();

                if ($before_log) $result->qty_before = $before_log->qty;
                else $result->qty_before = 0;
            } else {
                $result->qty_before = 0;
            }

            $after_log = StockPositionLog::fromSub(function ($query) use ($request, $position_ids) {
                $query->from('stock_positions as sp')
                    ->join('stock_position_logs as spl', 'spl.stock_position_id', '=', 'sp.id')
                    ->select(['sp.id as id', 'sp.product_id as product_id',
                        DB::raw('MAX(spl.id) as max_id')])
                    ->where('sp.product_id', $request->product_id);

//                    if (!empty($request->filter)) {
//                        $query->whereIn('sp.position_id', $position_ids);
//                    }
                $query->whereIn('sp.position_id', $position_ids);
                if (!empty($request->to_date)) {
                    $query->where('spl.created_at', '<', addDay($request->to_date));
                }

                $query->groupBy([
                    'sp.id', 'sp.product_id'
                ]);
            }, 'sub')
                ->join('stock_position_logs as spl2', function($join) {
                    $join->on(DB::raw('spl2.stock_position_id'), '=', 'sub.id')
                        ->on('spl2.id', '=' ,'sub.max_id');
                })
                ->select([
                    DB::raw('SUM(spl2.qty_after) as qty'),
                ])
                ->first();

            if ($after_log) $result->qty_after = $after_log->qty;
            else $result->qty_after = 0;
        }


        $warehouses = Warehouse::getByCompany();
        $warehouse_ids = $warehouses->pluck('id')->toArray();

        $details = StockPositionLog::from('stock_position_logs as spl')
            ->leftJoin('stock_positions as sp', 'spl.stock_position_id', '=', 'sp.id')
            ->leftJoin('positions as p', 'sp.position_id', '=', 'p.id')
            ->leftJoin('warehouses as w', 'p.warehouse_id', '=', 'w.id')
            ->with([
                'import_lot_detail' => function($q) {
                    $q->with([
                        'lot' => function($q1) {
                            $q1->with([
                                'parent' => function($q2) {
                                    $q2->select(['id', 'code', 'note', 'warehouse_import_request_id', 'supplier_id'])
                                        ->with([
                                            'warehouse_import_request' => function($q3) {
                                                $q3->select(['id', 'product_import_request_id'])
                                                    ->with([
                                                        'product_import_request' => function($q4) {
                                                            $q4->select(['id', 'created_by'])
                                                                ->with([
                                                                    'employee_create' => withInfo(true)
                                                                ]);
                                                        }
                                                    ]);
                                            },
                                            'supplier' => function($q3) {
                                                $q3->select(['id', 'fullname', 'code']);
                                            }
                                        ]);
                                }
                            ])->select(['id', 'parent_id']);
                        }
                    ])->select(['id', 'parent_id']);
                },
                'export_lot_detail' => function($q) {
                    $q->with([
                        'lot' => function($q1) {
                            $q1->with([
                                'parent' => function($q2) {
                                    $q2->select(['id', 'code', 'note', 'customer_name', 'warehouse_export_request_id'])
                                        ->with([
                                            'warehouse_export_request' => function($q3) {
                                                $q3->select(['id', 'product_export_request_id'])
                                                    ->with([
                                                        'product_export_request' => function($q4) {
                                                            $q4->select(['id', 'created_by'])
                                                                ->with([
                                                                    'employee_create' => withInfo(true)
                                                                ]);
                                                        }
                                                    ]);
                                            }
                                        ]);
                                }
                            ])->select(['id', 'parent_id']);
                        }
                    ])->select(['id', 'parent_id']);
                },
                'warehouse_reimport_lot_detail' => function($q) {
                    $q->with([
                        'lot' => function($q1) {
                            $q1->with([
                                'parent' => function($q2) {
                                    $q2->select(['id', 'code', 'note']);
                                }
                            ])->select(['id', 'parent_id']);
                        }
                    ])->select(['id', 'parent_id']);
                },
                'warehouse_reexport_lot_detail' => function($q) {
                    $q->with([
                        'lot' => function($q1) {
                            $q1->with([
                                'parent' => function($q2) {
                                    $q2->select(['id', 'code', 'note']);
                                }
                            ])->select(['id', 'parent_id']);
                        }
                    ])->select(['id', 'parent_id']);
                },
                'position_transfer_detail' => function($q) {
                    $q->with([
                        'parent' => function($q1) {
                            $q1->select(['id', 'code', 'note']);
                        }
                    ])->select(['id', 'parent_id']);
                },
                'inventory_export_detail' => function($q) {
                    $q->with([
                        'parent' => function($q1) {
                            $q1->select(['id', 'code', 'note']);
                        }
                    ])->select(['id', 'parent_id', 'export_price', 'product_id']);
                },
                'inventory_import_detail' => function($q) {
                    $q->with([
                        'parent' => function($q1) {
                            $q1->select(['id', 'code', 'note']);
                        }
                    ])->select(['id', 'parent_id', 'import_price', 'product_id']);
                },
            ])
            ->where('sp.product_id', $request->product_id)
            ->whereIn('w.id', $warehouse_ids);

        if (!empty($request->filter)) {
            $details = $details->whereIn('sp.position_id', $position_ids);
        }

        if (!empty($request->from_date)) {
            $details = $details->where('spl.created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $details = $details->where('spl.created_at', '<', addDay($request->to_date));
        }

        $details = $details->select(['spl.*', 'p.code as position_code', 'w.code as warehouse_code'])
            ->orderBy('spl.created_at', 'ASC')
            ->orderBy('spl.id', 'ASC')
            ->get();

        $data['data'] = $result;
        $data['details'] = $details;

        return $data;
    }

    public static function multiWarehouseReportSearchData($request) {
        $result = Product::fromSub(function($query) use ($request) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model', DB::raw('SUM(sl.qty_after) as total_qty')];
            $query->from('products as p')
                ->join('stocks as s', 'p.id', '=', 's.product_id')
                ->join('stock_logs as sl', 'sl.stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');

            if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                if (!empty($request->type) && $request->type == 'sale') {
                    $warehouses = Warehouse::whereIn('id', $request->filter['warehouses'])->get();
                } else {
                    $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
                }
            } else {
                $warehouses = Warehouse::getWarehousesByCurrentUser();
            }

            foreach($warehouses as $warehouse) {
                array_push($select, DB::raw('SUM(CASE WHEN s.warehouse_id = '.$warehouse->id.' THEN sl.qty_after ELSE 0 END) as warehouse_'.$warehouse->id));
            }

            self::multiWarehouseReportFilter($query, $request);

            $query->groupBy([
                'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
            ])
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
            ->with([
                'units' => withUnits(),
            ])
            ->select(['*'])
            ->where('total_qty', '>', 0);

        return $result;
    }

    public static function multiWarehouseReportFilter($result, $request) {

        if (!empty($request->filter)) {
            if (isset($request->filter['warehouses'])) {
                $result = $result->whereIn('s.warehouse_id', $request->filter['warehouses']);
            }
        }

        if (!empty($request->to_date)) {
            $result = $result->where('sl.id', '=', DB::raw("(select max(id) from stock_logs where stock_id = s.id and created_at < '".addDay($request->to_date)."')"));
        } else {
            $result = $result->where('sl.id', '=', DB::raw("(select max(id) from stock_logs where stock_id = s.id)"));
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->brand_ids)) {
            $result = $result->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->group_ids)) {
            $result = $result->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }


        if (!empty($request->product_cates)) {
            $result = $result->whereIn('p.product_cate', $request->product_cates);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->manufacture_ids)) {
            $result = $result->whereIn('p.manufacture_id', $request->manufacture_ids);
        }
    }

    public static function stockOfProductReportSearchData($request) {
        $result = [];
        $product = Product::from('products as p')
            ->join('stocks as s', 'p.id', '=', 's.product_id')
            ->select(['p.id', 's.total_qty', 's.id as stock_id'])
            ->with([
                'units' => withUnits(),
            ])
            ->where('p.id', $request->product_id)
            ->where('s.warehouse_id', $request->warehouse_id)
            ->where('s.total_qty', '>', 0)
            ->first();
        $result['product'] = $product;
        if ($product) {
            $details = StockPosition::from('stock_positions as sp')
                ->join('positions as p', 'sp.position_id', '=', 'p.id')
                ->leftJoin('spaces as s', 'p.space_id', '=', 's.id')
                ->leftJoin('rows as r', 's.row_id', '=', 'r.id')
                ->leftJoin('houses as h', 'r.house_id', '=', 'h.id')
                ->select(['sp.qty', 'p.code as position_code', 'p.id as position_id', 's.name as space_name', 's.id as space_id',
                    'r.name as row_name', 'r.id as row_id', 'h.name as house_name', 'h.id as house_id'
                ])
                ->where('sp.stock_id', $product->stock_id)
                ->where('sp.qty', '>', 0)
                ->get();
            $result['details'] = $details;
        } else $result['details'] = [];
        return $result;
    }

    public function getCanUpdateRecipeAttribute() {
        return true;
        // return !count($this->recipe_products);
    }

    public function syncRecipeProducts($recipe_products) {
        if (!$this->can_update_recipe) return;
        RecipeProductInfo::where('base_product_id', $this->id)->delete();
        if ($recipe_products) {
            foreach($recipe_products as $rp) {
                $recipe = new RecipeProductInfo();
                $recipe->base_product_id = $this->id;
                $recipe->product_id = $rp['product_id'];
                $product = self::findOrFail($rp['product_id']);
                $recipe->unit_id = $product->base_unit->id;
                $recipe->qty = $rp['qty'];
                $recipe->save();
            }
        }
    }

    public function getCanUpdateAccessoryAttribute() {
        return !count($this->accessories);
    }

    public function syncAccessories($accessories) {
        // if (!$this->can_update_accessory) return;
        ProductInfoHasAccessory::where('base_product_id', $this->id)->delete();
        if ($accessories) {
            foreach($accessories as $a) {
                $accessory = new ProductInfoHasAccessory();
                $accessory->base_product_id = $this->id;
                $product_unit = ProductUnit::where('product_id', $a['product_id'])
                    ->where('unit_id', $a['unit_id'])
                    ->firstOrFail();
                $accessory->product_id = $a['product_id'];
                $accessory->unit_id = $a['unit_id'];
                $accessory->qty = $a['qty'];
                $accessory->save();
            }
        }
    }

    public function syncCompanyCoefficients($list) {
        // if (!$this->can_update_accessory) return;
        if (is_array($list)) {
            ProductCompanyCoefficient::where('product_id', $this->id)->delete();
            foreach($list as $l) {
                $item = new ProductCompanyCoefficient();
                $item->product_id = $this->id;
                $item->company_id = $l['company_id'];
                $item->coefficient = $l['coefficient'];
                $item->save();
            }
        }
    }

    public function syncInstallAccessories($accessories) {
        // if (!$this->can_update_accessory) return;
        ProductInfoHasInstallAccessory::where('base_product_id', $this->id)->delete();
        if ($accessories) {
            foreach($accessories as $a) {
                $accessory = new ProductInfoHasInstallAccessory();
                $accessory->base_product_id = $this->id;
                $product_unit = ProductUnit::where('product_id', $a['product_id'])
                    ->where('unit_id', $a['unit_id'])
                    ->firstOrFail();
                $accessory->product_id = $a['product_id'];
                $accessory->unit_id = $a['unit_id'];
                $accessory->qty = $a['qty'];
                $accessory->save();
            }
        }
    }

    public function syncRepairAccessories($accessories) {
        ProductInfoHasRepairAccessory::where('base_product_id', $this->id)->delete();
        if ($accessories) {
            foreach($accessories as $a) {
                $accessory = new ProductInfoHasRepairAccessory();
                $accessory->base_product_id = $this->id;
                $accessory->product_id = $a['product_id'];
                $accessory->save();
            }
        }
    }

    public function syncTechAttachments($attachments) {
        ProductInfoTechAttachment::where('product_info_id', $this->id)->delete();
        if ($attachments) {
            foreach($attachments as $a) {
                $attachment = new ProductInfoTechAttachment();
                if (isset($a['id'])) $attachment->id = $a['id'];
                $attachment->product_info_id = $this->id;
                $attachment->attachment_type_id = $a['attachment_type_id'];
                $attachment->save();

                if (isset($a['delete_attachments'])) {
                    FileHelper::deleteFiles($a['delete_attachments'], $attachment->id, ProductInfoTechAttachment::class);
                }

                if (isset($a['attachments'])) {
                    FileHelper::uploadFiles($a['attachments'], 'products', $attachment->id, ProductInfoTechAttachment::class);
                }
            }
        }
    }

    public static function generateRandomBarcode($length = 8) {
        $characters = '0123456789';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return $randomString;
    }

    public static function getDataForInventory($id, $warehouse_ids) {
        $product = self::findOrFail($id);
        $stock_ids = Stock::where('product_id', $id)
            ->whereIn('warehouse_id', $warehouse_ids)
            ->where('total_qty', '>', 0)->pluck('id')->toArray();
        if (!count($stock_ids)) return false;
        $positions = StockPosition::whereIn('stock_id', $stock_ids)
            ->with([
                'details' => function($q) {
                    $q->with([
                        'lot' => function($q1) {
                            $q1->select(['id', 'lot_number']);
                        }
                    ])->where('qty', '>', 0);
                },
                'position' => function($q) {
                    $q->select(['id', 'code', 'name', 'warehouse_id'])
                        ->with([
                            'warehouse' => function($q1) {
                                $q1->select(['id', 'code', 'name']);
                            }
                        ]);
                }
            ])
            ->where('qty', '>', 0)
            ->orderBy('stock_id', 'ASC')
            ->get();
        $result = [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'code' => $product->code,
            'unit_name' => $product->base_unit->name,
            'unit_id' => $product->base_unit->id,
            'model_name' => $product->model->name,
            'positions' => $positions
        ];
        return $result;
    }

    public static function exportExcel($query) {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Mã vật tư');
        $sheet->setCellValue('B1', 'Model');
        $sheet->setCellValue('C1', 'Tên thiết bị');
        $sheet->setCellValue('D1', 'Giá niêm yết');
        $sheet->setCellValue('E1', 'Xuất xứ');
        $sheet->setCellValue('F1', 'Thông số cơ bản');
        $sheet->setCellValue('G1', 'Đặc điểm');
        $sheet->setCellValue('H1', 'Code đặt hàng');
        $sheet->setCellValue('I1', 'Loại hàng hóa');
        $sheet->setCellValue('J1', 'Nhóm');

        $cellRange = 'A1:L15000';
        $sheet->getStyle($cellRange)->getFont()->setName('Times New Roman');
        $sheet->getStyle($cellRange)->getAlignment()->setWrapText(true);
        $sheet->getColumnDimension('A')->setWidth(15);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(15);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(30);
        $sheet->getColumnDimension('G')->setWidth(30);
        $sheet->getColumnDimension('H')->setWidth(30);
        $sheet->getColumnDimension('I')->setWidth(30);
        $sheet->getColumnDimension('J')->setWidth(30);

        foreach ($query->cursor() as $i => $product) {
            $index = $i + 2;
            $sheet->setCellValue('A'.$index, $product->code);
            $sheet->setCellValue('B'.$index, $product->model->name);
            $sheet->setCellValue('C'.$index, $product->name);
            $sheet->setCellValue('D'.$index, formatCurrency($product->base_price)."/".$product->base_unit->name);
            $sheet->setCellValue('E'.$index, $product->origin->name);
            $sheet->setCellValue('F'.$index, $product->attributes_for_excel);
            $sheet->setCellValue('G'.$index, excelSafe($product->product_attributes, "", false));
            $sheet->setCellValue('H'.$index,  ($product->order_code->name ?? ''));
            $sheet->setCellValue('I'.$index, (Product::PRODUCT_CATES[$product->product_cate] ?? ''));
            $sheet->setCellValue('J'.$index, $product->group->name);
        }

        $writer = new Xlsx($spreadsheet);
        $file = 'Hang_hoa_'.time().'_'.randomString(5).'.xlsx';
        $des = storage_path().'/exports/'.$file;
        $writer->save($file);
        File::move($file, $des);
        return $des;
    }

    public static function getUnitCoefficient($product_id, $unit_id) {
        $product_unit = ProductUnit::where('product_id', $product_id)
            ->where('unit_id', $unit_id)
            ->select(['unit_coefficient'])
            ->firstOrFail();
        return $product_unit->unit_coefficient;
    }

    public static function getListService($product_id) {
        $data = Service::join('service_has_products', 'service_has_products.service_id', 'services.id')
            ->join('service_levels', 'service_levels.service_id', 'services.id')
            ->join('levels', 'levels.id', 'service_levels.level_id')
            ->where('service_has_products.product_id', '=', $product_id)
            ->selectRaw(
                'services.id as service_id,
                            services.name as service_name,
                            levels.name as level_name,
                            levels.id as level_id,
                            service_levels.base_price * services.coefficient_cost_price_service as price'
            )->get();
        return $data;
    }

    public static function getUnitLiquidation($product_id, $unit_id) {
        $product_unit = ProductUnit::where('product_id', $product_id)
            ->where('unit_id', $unit_id)
            ->select(['liquidation_sale_max_percent'])
            ->first();
        return $product_unit ? $product_unit->liquidation_sale_max_percent : 0;
    }

    public function getLastestExportPriceAttribute() {
        $lastest = ProductExportDetail::query()
            ->where('product_id', $this->id)
            ->whereHas('parent.warehouse', function ($q) {
                $q->where('warehouses.company_id', Auth::user()->info->company_id);
            })
            ->orderBy('id', 'DESC')
            ->first();
        if ($lastest) return $lastest->export_price;
        return $this->units_info[0]->cost_price;
    }

    public static function checkInventory($id, $warehouse_id) {
        $exist = InventoryProduct::from('inventory_products as ip')
            ->join('inventories as i', 'ip.parent_id', '=', 'i.id')
            ->join('inventory_has_warehouses as ihw', 'ihw.inventory_id', '=', 'i.id')
            ->where('ip.product_id', $id)
            ->where('ihw.warehouse_id', $warehouse_id)
            ->where('i.status', '!=', 4)
            ->where('i.status', '!=', 3)
            ->first();
        if ($exist) return true;
        return false;
    }

    public static function longStockReportFilter($result, $request) {

        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
        } else {
            $warehouses = Warehouse::getWarehousesByCurrentUser();
        }

        $warehouse_ids = $warehouses->pluck('id')->toArray();
        $result = $result->whereIn('s.warehouse_id', $warehouse_ids);

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }

        if (!empty($request->group_ids)) {
            $result = $result->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->brand_ids)) {
            $result = $result->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->manufacture_ids)) {
            $result = $result->whereIn('p.manufacture_id', $request->manufacture_ids);
        }
    }

    public static function longStockReportSearchData($request) {
        $result = Product::fromSub(function($query) use ($request) {
            $select = [
                'p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand',
                'pm.name as model', 'wil.lot_number', 'wi.received_time',
                DB::raw('SUM((CASE WHEN wil.type = 1 THEN pid.import_price ELSE bs.import_price END) * spd.qty) as total_value'),
                DB::raw('SUM(spd.qty) as total_qty')
            ];
            $query->from('products as p')
                ->join('stock_position_details as spd', 'p.id', '=', 'spd.product_id')
                ->join('stock_positions as sp', 'sp.id', '=', 'spd.stock_position_id')
                ->join('stocks as s', 's.id', '=', 'sp.stock_id')
                ->join('warehouse_import_lots as wil', 'spd.import_lot_id', '=', 'wil.id')
                ->leftJoin('warehouse_imports as wi', 'wil.parent_id', '=', 'wi.id')
                ->leftJoin('product_import_details as pid', 'pid.lot_id', '=', 'wil.id')
                ->leftJoin('beginning_stocks as bs', 'wil.beginning_stock_id', '=', 'bs.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->leftJoin('groups as g', 'g.id', '=', 'p.group_id')
                ->where('spd.qty', '>', 0)
                ->where('g.long_stock_days', '!=', null)
                ->whereRaw('DATEDIFF(NOW(), wi.received_time) > g.long_stock_days');

            self::longStockReportFilter($query, $request);

            $query->groupBy([
                'p.id', 'p.name', 'p.code', 'b.name', 'pm.name', 'wil.lot_number', 'wi.received_time'
            ])
                ->select($select)
                ->orderBy('wi.received_time', 'ASC');
        }, 'sub')
            ->with([
                'units' => withUnits(),
            ])
            ->select(['*'])
            ->where('total_qty', '>', 0);

        return $result;
    }

    public static function longStockReportSummary($request) {
        $select = [DB::raw('SUM(spd.qty) as total_qty'), DB::raw('SUM((CASE WHEN wil.type = 1 THEN pid.import_price ELSE bs.import_price END) * spd.qty) as total_value')];
        $result = Product::from('products as p')
            ->join('stock_position_details as spd', 'p.id', '=', 'spd.product_id')
            ->join('stock_positions as sp', 'sp.id', '=', 'spd.stock_position_id')
            ->join('stocks as s', 's.id', '=', 'sp.stock_id')
            ->join('warehouse_import_lots as wil', 'spd.import_lot_id', '=', 'wil.id')
            ->leftJoin('warehouse_imports as wi', 'wil.parent_id', '=', 'wi.id')
            ->leftJoin('product_import_details as pid', 'pid.lot_id', '=', 'wil.id')
            ->leftJoin('beginning_stocks as bs', 'wil.beginning_stock_id', '=', 'bs.id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->leftJoin('groups as g', 'g.id', '=', 'p.group_id')
            ->where('spd.qty', '>', 0)
            ->where('g.long_stock_days', '!=', null)
            ->whereRaw('DATEDIFF(NOW(), wi.received_time) > g.long_stock_days');

        self::longStockReportFilter($result, $request);

        $result = $result->select($select)->first();

        return $result;
    }

    public static function liquidationReportFilter($result, $request) {
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $result = $result->whereIn('s.warehouse_id', $request->filter['warehouses']);
        } else {
            $liquidation_warehouses = Warehouse::where('type', Warehouse::THANH_LY)->pluck('id')->toArray();
            $result = $result->whereIn('s.warehouse_id', $liquidation_warehouses);
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->supplier_id)) {
            $ids = ProductSupplier::where('supplier_id', $request->supplier_id)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_type);
        }

        if (!empty($request->company_id)) {
            $result = $result->where('p.company_id', $request->company_id);
        }
    }

    public static function liquidationReportSearchData($request) {
        $result = Product::query()->fromSub(function($query) use ($request) {
            $select = [
                'p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand',
                'pm.name as model', 'p.rate_liquidation',
                DB::raw('SUM(s.accounting_qty) as total_qty')
            ];
            $query->from('products as p')
                ->join('stocks as s', 's.product_id', '=', 'p.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->leftJoin('groups as g', 'g.id', '=', 'p.group_id')
                ->where('s.accounting_qty', '>', 0);

            self::liquidationReportFilter($query, $request);

            $query->groupBy([
                'p.id', 'p.name', 'p.code', 'b.name', 'pm.name', 'p.rate_liquidation'
            ])
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
            ->with([
                'units' => function($q) {
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.is_base', 'DESC')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.*', 'units.name', 'units.english_name'])
                        ->with([
                            'prices'
                        ]);
                },
            ])
            ->select(['*'])
            ->where('total_qty', '>', 0);

        return $result;
    }

    public function canEdit() {
        return !$this->company_id || Auth::user()->info->company_id == $this->company_id;
    }

    public static function createRecord($request, $tmp_product_id = null) {
        $product = new self();
        $product->name = $request->name;
        $product->common_name = $request->common_name;
        $product->english_name = $request->english_name;
//        $product->barcode = $request->barcode;
        $product->status = 1;
        $product->product_type = $request->product_type;
        $product->model_id = $request->model_id;
        $product->code = randomString(20);
//        $product->guarantee = $request->guarantee;
//        $product->guarantee_type = $request->guarantee_type ?: 'thang';
        $product->brand_id = $request->brand_id;
//        $product->barcode_id = $request->barcode_id;
        $product->manufacture_id = $request->manufacture_id;
        $product->origin_id = $request->origin_id;
        $product->group_id = $request->group_id;
        $product->company_id = $request->company_id;
        $product->product_attributes = $request->product_attributes;
        $product->norm = $request->norm;
        $product->promotion = $request->promotion == 'true' ? 1 : 0;
        $product->need_environment_tax = $request->need_environment_tax == 'true' ? 1 : 0;
        $product->environment_tax_coefficient = $request->environment_tax_coefficient ? $request->environment_tax_coefficient : 1;
        $product->avatar = $request->avatar;
        $product->note = $request->note;
        $product->product_cate = $request->product_cate;
        $product->customs_name = $request->customs_name;
        $product->hs_code = $request->hs_code;
        $product->import_tax = $request->import_tax;
        $product->min_buy_qty = $request->min_buy_qty;
        $product->min_stock_qty = $request->min_stock_qty ? $request->min_stock_qty : 0;
        $product->standard_accessories = $request->standard_accessories;
        $product->rate_liquidation = $request->rate_liquidation;
        $product->weight = $request->weight;
        $product->size = $request->size;
        $product->tmp_product_id = $tmp_product_id;
        $product->vat_percent = $request->vat_percent;
        $product->save();

        $product->generateCode();

        $product->suppliers()->sync($request->suppliers);
        $product->syncVideos($request->videos);
        $product->syncAccessories($request->accessories);
        $product->syncInstallAccessories($request->install_accessories);
        $product->syncRepairAccessories($request->repair_accessories);
        $product->syncRecipeProducts($request->recipe_products);
        $product->syncTechAttachments($request->tech_attachments);
        $product->groupsUse()->sync($request->group_ids_use);
        $product->productsUse()->sync($request->product_ids_use);
        $product->vehicleManufacts()->sync($request->vehicle_manufact_ids);
        $product->vehicleBrands()->sync($request->vehicle_brand_ids);
        $product->vehicleModels()->sync($request->vehicle_model_ids);

        if(@$request->vehicle_models) {
            $product->syncVehicleModelLife($request->vehicle_models);
        }

        $product_attributes = [];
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
                    array_push($product_attributes, $product_attribute);
                }
            }
            AttributeProductInfo::insert($product_attributes);
        }

        $galleries = [];
        if ($request->galleries != null) {
            foreach ($request->galleries as $item) {
                $gallery = [
                    'product_info_id' => $product->id,
                    'name' => '',
                    'status' => 1,
                    'url' => $item,
                    'created_by' => Auth::user()->id
                ];
                array_push($galleries, $gallery);
            }
            ProductInfoGallery::insert($galleries);
        }

        foreach($request->units as $u) {
            $unit = new ProductInfoUnit();
            $unit->product_info_id = $product->id;
            $unit->unit_id = $u['unit_id'];
            $unit->unit_coefficient = $u['unit_coefficient'];
//            $unit->cost_price = $u['cost_price'];
//            $unit->buy_price = setDefault($u, 'buy_price');
            $unit->is_base = $u['is_base'] == 'true';
//            $unit->sale_max_percent_coefficient = $u['sale_max_percent_coefficient'];
//            $unit->liquidation_sale_max_percent = $u['liquidation_sale_max_percent'];
            $unit->save();
//            foreach($u['prices'] as $p) {
//                $price = new ProductUnitPrice();
//                $price->price_type_id = $p['price_type_id'];
//                $price->product_unit_id = $unit->id;
//                $price->price = $p['price'];
//                $price->coefficient = $p['coefficient'];
//                $price->sale_max_percent = isset($p['sale_max_percent']) ? $p['sale_max_percent'] : 0;
//                $price->save();
//
//                if (isset($p['expected_prices'])) {
//                    foreach($p['expected_prices'] as $e) {
//                        $expected_price = new ProductExpectedPrice();
//                        $expected_price->unit_price_id = $price->id;
//                        $expected_price->price = $e['price'];
//                        $expected_price->coefficient = $e['coefficient'];
//                        $expected_price->sale_max_percent = isset($e['sale_max_percent']) ? $e['sale_max_percent'] : 0;
//                        $expected_price->effect_date = $e['effect_date'];
//                        $expected_price->status = 2;
//                        $expected_price->save();
//                    }
//                }
//            }
        }
        return $product;
    }

    public function canDelete() {
        $json = new stdClass();

        if( Auth::user()->info->company_id != $this->company_id) {
            $json->success = false;
            $json->message = "Hàng không thuộc công ty";
            return $json;
        }

        $stock = Stock::where('product_id', $this->id)->where('accounting_qty', '>', 0)->first();
        if ($stock) {
            $json->success = false;
            $json->message = "Hàng có tồn kho!";
            return $json;
        }
        $borrow = ProductExportRequestDetail::from('product_export_request_details as perd')
            ->join('product_export_requests as per', 'perd.parent_id', '=', 'per.id')
            ->where('per.type', 3)
            ->where('product_id', $this->id)
            ->whereRaw('base_exported_qty > borrow_returned_qty')
            ->first();
        if ($borrow) {
            $json->success = false;
            $json->message = "Hàng đang mượn chưa trả hết!";
            return $json;
        };
        $accessory = ProductHasAccessory::where('product_id', $this->id)->first();
        if ($accessory) {
            $json->success = false;
            $json->message = "Hàng nằm trong danh sách phụ kiện!";
            return $json;
        }
        $recipe = RecipeProduct::where('product_id', $this->id)->first();
        if ($recipe) {
            $json->success = false;
            $json->message = "Hàng nằm trong công thức ghép bộ!";
            return $json;
        }
        $json->success = true;
        return $json;
    }

    public static function getWarehousesInvalid($warehouse_ids, $user = null)
    {
        if(! $user) {
            $user = \Auth::user();
        }

        if ($user->isRole('Tổng giám đốc')) {
            $warehouses = Warehouse::whereIn('id', $warehouse_ids)->get();
        } else {
            $warehouses = Warehouse::whereIn('id', $warehouse_ids)->where('company_id', $user->info->company_id)->get();
        }
        return $warehouses;
    }

    public static function getListForReport($filter) {
        $select = [
            'products.*', 'products.id as product_id', 'pm.name as model', 'b.name as brand'
        ];

        $products = Product::leftJoin('product_models as pm', 'pm.id', '=', 'products.model_id')
            ->leftJoin('brands as b', 'b.id', '=', 'products.brand_id')
            ->select($select)->with([
                'units' => withUnits()
            ])
            ->where('products.status', 1);

        if (!empty($filter->product_name)) {
            $products = $products->where('products.name', 'like', '%'.$filter->product_name.'%');
        }

        if (!empty($filter->product_code)) {
            $products = $products->where('products.code', 'like', '%'.$filter->product_code.'%');
        }

        if (!empty($filter->model)) {
            $products = $products->where('pm.name', 'like', '%'.$filter->model.'%');
        }

        if (!empty($filter->brand_ids)) {
            $products = $products->whereIn('products.brand_id', $filter->brand_ids);
        }

        if (!empty($filter->product_types)) {
            $products = $products->whereIn('products.product_type', $filter->product_types);
        }

        if (!empty($filter->group_ids)) {
            $products = $products->whereIn('products.group_id', $filter->group_ids);
        }

        if (!empty($filter->origin_ids)) {
            $products = $products->whereIn('products.origin_id', $filter->origin_ids);
        }

        if (!empty($filter->manufacture_ids)) {
            $products = $products->whereIn('products.manufacture_id', $filter->manufacture_ids);
        }

        if (!empty($filter->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $filter->supplier_ids)->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $ids);
        }

        if (empty($filter->order)) {
            $products = $products->orderBy('products.created_at', 'DESC');
        }

        return $products;
    }

    public function getIsSyncAttribute() {
        $model = ProductModel::query()->where('name', $this->model->name)->first();
        if (! $model) return false;
        if(Product::query()->where(['name' => $this->name, 'model_id' => $model->id])->exists()) return true;

        return false;
    }

    public static function getEmployeeOrderQuery($request) {
        return OrderRequestProductDetail2::from('order_request_product_detail2 as d')
            ->join('order_request_product2 as p', 'p.id', '=', 'd.parent_id')
            ->join('order_request2 as or', 'or.id', '=', 'd.order_request2_id')
            ->where('or.status', OrderRequest2::DA_DUYET)
            ->where('d.status', '!=', 0);
    }

    public static function getEmployeeOrder($request) {
        $product_ids = $request->products ?: [];
        return self::getEmployeeOrderQuery($request)
            ->whereIn('p.product_id', $product_ids)
            ->join('product_units as pu', function($join) {
                $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
            })
            ->select([
                'p.product_id', DB::raw('SUM((d.adjusted_qty - d.allocated_qty) * pu.unit_coefficient) as employee_order')
            ])
            ->groupBy(['p.product_id'])
            ->get();
    }

    public static function getEmployeeOrderDetails($request) {
        return self::getEmployeeOrderQuery($request)
            ->join('employees as e', 'or.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=' , 'ei.id')
            ->join('departments as de', 'ei.department_id', '=', 'de.id')
            ->where('p.product_id', $request->product_id)
            ->whereRaw('(d.adjusted_qty - d.allocated_qty) > 0')
            ->select([
                'or.id as request_id', 'or.code as request_code', 'p.product_name', 'p.product_id', 'p.code', 'd.customer_name', 'p.unit_name',
                DB::raw('(d.adjusted_qty - d.allocated_qty) as qty'), 'ei.fullname as employee', 'de.code as department'
            ])
            ->get();
    }

    public static function getStockOrderQuery($request) {
        return OrderSummaryProduct2::from('order_summary_product2 as d')
            ->join('order_summary2 as os', 'os.id', '=', 'd.parent_id')
            ->where('os.status', OrderSummary2::DA_DUYET);
    }

    public static function getStockOrder($request) {
        $product_ids = $request->products ?: [];
        return self::getStockOrderQuery($request)
            ->whereIn('d.product_id', $product_ids)
            ->join('product_units as pu', function($join) {
                $join->on('pu.product_id', '=', 'd.product_id')->on('pu.unit_id', '=', 'd.unit_id');
            })
            ->select([
                'd.product_id', DB::raw('SUM(d.order_company_qty * pu.unit_coefficient) as stock_order')
            ])
            ->groupBy(['product_id'])
            ->get();
    }

    public static function getStockOrderDetails($request) {
        return self::getStockOrderQuery($request)
            ->select([
                'os.id as summary_id', 'os.code as summary_code', 'd.product_name', 'd.product_id', 'd.code', 'd.unit_name',
                DB::raw('(d.addition - d.allocated_qty) as qty')
            ])
            ->where('d.product_id', $request->product_id)
            ->whereRaw('(d.addition - d.allocated_qty) > 0')
            ->get();
    }

    public static function getInlandEmployeeOrderQuery($request) {
        return InlandOrderRequestProductDetail2::from('inland_order_request_product_detail2 as d')
            ->join('inland_order_request_product2 as p', 'p.id', '=', 'd.parent_id')
            ->join('inland_order_request2 as or', 'or.id', '=', 'd.inland_order_request2_id')
            ->where('or.status', InlandOrderRequest2::DA_DUYET);
    }

    public static function getInlandEmployeeOrder($request) {
        $product_ids = $request->products ?: [];
        return self::getInlandEmployeeOrderQuery($request)
            ->whereIn('p.product_id', $product_ids)
            ->join('product_units as pu', function($join) {
                $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
            })
            ->select([
                'p.product_id', DB::raw('SUM((d.adjusted_qty - d.allocated_qty) * pu.unit_coefficient) as inland_employee_order')
            ])
            ->groupBy(['p.product_id'])
            ->get();
    }

    public static function getInlandEmployeeOrderDetails($request) {
        return self::getInlandEmployeeOrderQuery($request)
            ->join('employees as e', 'or.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=' , 'ei.id')
            ->join('departments as de', 'ei.department_id', '=', 'de.id')
            ->where('p.product_id', $request->product_id)
            ->whereRaw('(d.adjusted_qty - d.allocated_qty) > 0')
            ->select([
                'or.id as request_id', 'or.code as request_code', 'p.product_name', 'p.product_id', 'p.code', 'd.customer_name', 'p.unit_name',
                DB::raw('(d.adjusted_qty - d.allocated_qty) as qty'), 'ei.fullname as employee', 'de.code as department'
            ])
            ->get();
    }

    public static function getInlandStockOrderQuery($request) {
        return InlandOrderSummaryProduct2::from('inland_order_summary_product2 as d')
            ->join('inland_order_summary2 as os', 'os.id', '=', 'd.parent_id')
            ->where('os.status', InlandOrderSummary2::DA_DUYET);
    }

    public static function getInlandStockOrder($request) {
        $product_ids = $request->products ?: [];
        return self::getInlandStockOrderQuery($request)
            ->whereIn('d.product_id', $product_ids)
            ->join('product_units as pu', function($join) {
                $join->on('pu.product_id', '=', 'd.product_id')->on('pu.unit_id', '=', 'd.unit_id');
            })
            ->select([
                'd.product_id', DB::raw('SUM((d.addition - d.allocated_qty) * pu.unit_coefficient) as inland_stock_order')
            ])
            ->groupBy(['product_id'])
            ->get();
    }

    public static function getInlandStockOrderDetails($request) {
        return self::getInlandStockOrderQuery($request)
            ->select([
                'os.id as summary_id', 'os.code as summary_code', 'd.product_name', 'd.product_id', 'd.code', 'd.unit_name',
                DB::raw('(d.addition - d.allocated_qty) as qty')
            ])
            ->where('d.product_id', $request->product_id)
            ->whereRaw('(d.addition - d.allocated_qty) > 0')
            ->get();
    }

    public static function getOtherEmployeeOrderQuery($request) {
        return InlandOrderRequestProductDetail::from('inland_order_request_product_details as d')
            ->join('inland_order_request_products as p', 'p.id', '=', 'd.parent_id')
            ->join('inland_order_requests as or', 'or.id', '=', 'p.parent_id')
            ->where('or.status', InlandOrderRequest::DA_DUYET);
    }

    public static function getOtherEmployeeOrder($request) {
        $product_ids = $request->products ?: [];

        return self::getOtherEmployeeOrderQuery($request)
            ->whereIn('p.product_id', $product_ids)
            ->join('product_units as pu', function($join) {
                $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
            })
            ->select([
                'p.product_id', DB::raw('SUM((d.qty - d.allocated_qty) * pu.unit_coefficient) as other_employee_order')
            ])
            ->groupBy(['p.product_id'])
            ->get();
    }

    public static function getOtherEmployeeOrderDetails($request) {
        return self::getOtherEmployeeOrderQuery($request)
            ->join('employees as e', 'or.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=' , 'ei.id')
            ->join('departments as de', 'ei.department_id', '=', 'de.id')
            ->where('p.product_id', $request->product_id)
            ->whereRaw('(d.qty - d.allocated_qty) > 0')
            ->select([
                'or.id as request_id', 'or.code as request_code', 'p.product_name', 'p.product_id', 'p.code', 'd.customer_name', 'p.unit_name',
                DB::raw('(d.qty - d.allocated_qty) as qty'), 'ei.fullname as employee', 'de.code as department'
            ])
            ->get();
    }

    public function checkPriceAsked() {
        return PriceAskingRequestProduct::from('price_asking_request_products as parp')
            ->join('price_asking_requests as par', 'parp.parent_id', '=', 'par.id')
            ->where('parp.product_id', $this->id)
            ->where('par.status', PriceAskingRequest::DA_DUYET)
            ->first();
    }

    public static function stockOfProducts(Request $request, $user = null) {
        $data = [];
        if($user) {
            $employee_id = $request->employee_id ?: $user->id;
        }else{
            $employee_id = $request->employee_id ?: Auth::user()->id;
        }

        if ($request->warehouse_group_id) {
            $warehouse_ids = Warehouse::where('warehouse_group_id', $request->warehouse_group_id)->pluck('id')->toArray();
        } else if ($request->get_by_company) {
            $warehouse_ids = Warehouse::getByCompany()->pluck('id')->toArray();
        } else if ($request->warehouses) {
            $warehouse_ids = $request->warehouses;
        } else if ($request->warehouse_id) {
            $warehouse_ids = [$request->warehouse_id];
        } else {
            $warehouse_ids = [];
        }
        if ($request->products_collect) {
            foreach($request->products_collect as $p) {
                if (isset($p['product_id'])) {
                    $unit_id = isset($p['unit_id']) ? $p['unit_id'] : null;
                    $product = Product::getStockDetail($p['product_id'], $warehouse_ids, $unit_id, $employee_id, $request->customer_id);
                    array_push($data, $product);
                } else {
                    array_push($data, null);
                }
            }
        }

        return $data;
    }

    /**
     * @return mixed
     * trả về vehicle_life_ids của từng model theo product_id từ bảng 'product_vehicle_model_has_life'
     */
    public function getModelLifes() {
        $models = $this->vehicleModels()->with(['manufact', 'brand'])->get();
        $product = ProductInfo::query()->find($this->id);
        $models = $models->map(function ($model) use ($product) {
            $model->vehicle_life_ids = $model->vehicleLife()->where('product_id', $product->id)->pluck('life_id');
            return $model;
        });

        return $models;
    }

    /**
     * @param $vehicle_models
     * @return void
     * sync vào bảng 'product_info_vehicle_model_has_life'
     */
    public function syncVehicleModelLife($vehicle_models){
        ProductInfoVehicleModelHasLife::query()->where('product_info_id', $this->id)->delete();

        foreach ($vehicle_models as $vm) {
            if(@$vm['vehicle_life_ids']) {
                foreach ($vm['vehicle_life_ids'] as $life_id) {
                    $vehicle_modele_life = new ProductInfoVehicleModelHasLife();
                    $vehicle_modele_life->product_info_id = $this->id;
                    $vehicle_modele_life->model_id = $vm['id'];
                    $vehicle_modele_life->life_id = $life_id;
                    $vehicle_modele_life->save();
                }
            }

        }
    }

    public function checkInfoExists($productInfo) {
        // model
        $model = ProductModel::query()->where('name', $productInfo->model->name)->first();
        // thương hiệu
        $brand = Brand::query()->where('name', $productInfo->brand->name)
            ->where('code', $productInfo->brand->code)
            ->first();
        // xuất xứ
        $origin = Origin::query()->where('name', $productInfo->origin->name)->first();
        // hãng sản xuất
        $manu = Manufacture::query()->where('name', $productInfo->manufacture->name)
            ->where('code', $productInfo->manufacture->code)
            ->first();
        // group
        $group = Group::query()->where('name', $productInfo->group->name)->first();
        // đơn vị
        $units = $productInfo->units;
        $array_unit = [];
        $array_unit_ids = [];

        foreach ($units as $u) {
            $unit = Unit::query()->where('name', $u->unit->name)
                ->first();
            if(! $unit) {
                $array_unit[] = $u->unit->name;
                $array_unit_ids[] = $u->unit->id;
            }
        }

        // biến không tồn tại
        $not_exists = false;

        if(!$model || !$brand || !$origin || !$manu || !$unit || !$group || count($array_unit)) {
            $not_exists = true;
        }

        // nếu 1 trong các biến chưa tồn tại cần thêm mới
        $a = [
            ['name' => 'Model', 'key' =>'model', 'check' => $model ? true : false , 'value' => $productInfo->model->name, 'id' => $productInfo->model->id],
            ['name' => 'Thương hiệu', 'key' =>'brand', 'check' => $brand ? true : false , 'value' => $productInfo->brand->name,'id' => $productInfo->brand->id, 'code' => $productInfo->brand->code],
            ['name' => 'Xuất xứ', 'key' =>'origin', 'check' => $origin ? true : false ,'value' => $productInfo->origin->name,'id' => $productInfo->origin->id],
            ['name' => 'Hãng sản xuất', 'key' =>'manufacture', 'check' => $manu ? true : false , 'value' => $productInfo->manufacture->name, 'id' => $productInfo->manufacture->id, 'code' => $productInfo->manufacture->code],
            ['name' => 'Nhóm', 'key' =>'group', 'check' => $group ? true : false , 'value' => $productInfo->group->name, 'id' => $productInfo->group->id],
            ['name' => 'Đơn vị',  'key' =>'unit', 'check' => ! count($array_unit) ? true : false , 'value' => implode(', ', $array_unit), 'id' => $array_unit_ids],
        ];

        return [$not_exists, $a];
    }
}
