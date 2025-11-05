<?php

namespace App;

use App\Helpers\FileHelper;
use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\VehicleBrand;
use App\Model\Common\VehicleLife;
use App\Model\Common\VehicleManufact;
use App\Model\Common\VehicleModel;
use App\Model\Common\VehicleModelHasLife;
use App\Model\Common\WarehouseWarning;
use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandOrderRequest2;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InlandOrderRequestProductDetail;
use App\Model\Order\InlandOrderRequestProductDetail2;
use App\Model\Order\InlandOrderSummary2;
use App\Model\Order\InlandOrderSummaryProduct2;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderSummary2;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\PriceAskingRequest;
use App\Model\Order\PriceAskingRequestProduct;
use App\Model\Order\PurchaseInvoice;
use App\Model\Product\AttributeProduct;
use App\Model\Product\Barcode;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductBarcode;
use App\Model\Product\ProductCompanyCoefficient;
use App\Model\Product\ProductExpectedPrice;
use App\Model\Product\ProductGallery;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\ProductHasAccessory;
use App\Model\Product\ProductHasInstallAccessory;
use App\Model\Product\ProductHasRepairAccessory;
use App\Model\Product\ProductHistory;
use App\Model\Product\ProductModel;
use App\Model\Product\ProductSupplier;
use App\Model\Product\ProductTechAttachment;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\ProductVideo;
use App\Model\Product\RecipeProduct;
use App\Model\Sale\CompanyServiceCoefficient;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\BeginningStock;
use App\Model\Warehouse\House;
use App\Model\Warehouse\Inventory\WarehouseInventoryExportDetail;
use App\Model\Warehouse\Inventory\WarehouseInventoryImportDetail;
use App\Model\Warehouse\InventoryProduct;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PrepickDetail;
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
use App\Services\Product\ProductStockService;
use Auth;
use Carbon\Carbon;
use DB;
use File;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use stdClass;
use App\Model\Sale\Service;
use App\Model\Sale\ServiceHasProduct;
use App\Model\Sale\ServiceLevel;
use App\Model\Warehouse\AccountingStock;
use App\Model\Warehouse\BeginningAccountingStock;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\HoldDetail;
use App\Model\Warehouse\InventoryExportDetailAccWarehouse;
use App\Model\Warehouse\InventoryImportDetailAccWarehouse;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\ProductExportDetailAccounting;
use App\Model\Warehouse\ProductImportDetailAccounting;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductTransferDetail;
use App\Model\Warehouse\SelfInventoryProduct;
use App\Model\Warehouse\StockOfCompany;
use App\Model\Warehouse\StockPositionDetailLog;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseExportLotDetail;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportLot;
use App\Model\Warehouse\WarehouseImportLotDetail;
use App\Model\Warehouse\WarehouseReExportLotDetail;
use App\Model\Warehouse\WarehouseReImportLotDetail;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class Product extends BaseProduct
{
    const DANG_NHAP_THONG_TIN_CHUNG = 3;
    const CHO_NHAP_THONG_TIN_BAN_HANG = 4;
    const HOAT_DONG = 1;
    const KHOA = 0;

    public const STATUSES = [
        [
            'id' => self::DANG_NHAP_THONG_TIN_CHUNG,
            'name' => 'Đang nhập thông tin chung',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_NHAP_THONG_TIN_BAN_HANG,
            'name' => 'Chờ nhập thông tin bán hàng',
            'type' => 'warning'
        ],
        [
            'id' => self::HOAT_DONG,
            'name' => 'Hoạt động',
            'type' => 'success'
        ],
        [
            'id' => self::KHOA,
            'name' => 'Khóa',
            'type' => 'danger'
        ],
    ];

    protected $fillable = [
        'status', 'product_type', 'model_id', 'code', 'name', 'guarantee', 'guarantee_type', 'brand_id', 'note', 'product_cate',
        'manufacture_id', 'origin_id', 'unit_id', 'group_id', 'cost_price', 'avatar', 'product_attributes', 'norm',
        'created_by', 'updated_by', 'tmp_product_id', 'comment', 'promotion'
    ];

    protected $product_cates = [
        'hang_tieu_chuan' => 'Hàng tiêu chuẩn',
        'hang_nhap_thuong_xuyen' => 'Nhập thường xuyên',
        'hang_nhap_theo_yeu_cau' => 'Nhập theo yêu cầu',
        'hang_du_an_trong_diem' => 'Hàng dự án trọng điểm',
        'hang_nhap_mau' => 'Nhập mẫu',
//        'hang_mua_ngoai' => 'Hàng mua ngoài',
        'hang_bao_hanh' => 'Bảo hành, sửa chữa',
        'hang_ban_not_ton_kho' => 'Hàng tồn kho giảm giá cao thúc đẩy bán',
        'hang_trung_bay_thanh_ly' => 'Hàng trưng bày và cần thanh lý',
//        'hang_khong_ban_duoc' => 'Hàng không bán được',
        'service_product' => 'Hàng hoá làm dịch vụ',
        'san_pham_ngung_kinh_doanh' => 'Sản phẩm ngừng kinh doanh',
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
//            'image' => 'required',
            'units' => 'required|array|min:1',
            'units.*.unit_id' => 'required|exists:units,id|distinct',
//            'units.*.unit_coefficient' => 'required|numeric|min:0|max:999999999|not_in:0',
            'units.*.cost_price' => 'required|numeric|min:0|max:999999999999',
            'units.*.buy_price' => 'nullable|numeric|min:0|max:999999999999',
            'units.*.is_base' => 'required',

            'units.*.sale_max_percent_coefficient' => 'required|numeric|min:0|max:999999999999|not_in:0',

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
            'antidump_duty' => 'nullable|numeric|between:0,100',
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

    // rule validate hàng hóa nhập bước 1
    public static function getRuleStep1($request, $isService=false) {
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
            'model_id' => 'required|exists:product_models,id',
            'barcode_id' => 'nullable|exists:barcodes,id',
            'group_id' => 'required|exists:groups,id',
            'product_cate' => 'nullable',
            'manufacture_id' => 'required|exists:manufactures,id',
            'brand_id' => 'required|exists:brands,id',
            'origin_id' => 'required|exists:origins,id',
            'company_id' => 'required|exists:companies,id',
            'guarantee' => 'nullable|numeric|min:0|max:99',
            'norm' => 'nullable|numeric|min:0|max:1000|not_in:1000',
            'avatar' => 'required',
            'units' => 'required|array|min:1',
            'units.*.unit_id' => 'required|exists:units,id|distinct',
            'units.*.is_base' => 'required',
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
            'antidump_duty' => 'nullable|numeric|between:0,100',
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
            'group_ids_use.*' => 'required|exists:groups,id',
            'product_ids_use' => 'nullable|array|min:1',
            'product_ids_use.*' => 'required|exists:products,id',

            'vehicle_manufact_ids' => 'required_if:product_type,automotive_parts|nullable|array|min:1',
            'vehicle_manufact_ids.*' => 'required|exists:vehicle_manufacts,id',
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

    public function product_prices ()
    {
        return $this->hasMany('App\Model\Product\ProductPrice','product_id','id');
    }

    public function norms ()
    {
        return $this->hasMany('App\Model\Tech\JobNorm','product_id','id');
    }

    public function attributes ()
    {
        return $this->hasMany('App\Model\Product\AttributeProduct','product_id','id');
    }

    public function videos ()
    {
        return $this->hasMany('App\Model\Product\ProductVideo', 'product_id','id');
    }

    public function recipe_products ()
    {
        return $this->hasMany('App\Model\Product\RecipeProduct', 'base_product_id', 'id');
    }

    public function product_recipe_products ()
    {
        return $this->belongsToMany('App\Product', 'App\Model\Product\RecipeProduct', 'base_product_id', 'product_id');
    }

    public function product_accessories ()
    {
        return $this->belongsToMany('App\Product', 'App\Model\Product\ProductHasAccessory', 'base_product_id', 'product_id');
    }

    public function product_has_accessories ()
    {
        return $this->hasMany('App\Model\Product\ProductHasAccessory', 'base_product_id', 'id');
    }

    public function product_install_accessories ()
    {
        return $this->belongsToMany('App\Product', 'App\Model\Product\ProductHasInstallAccessory', 'base_product_id', 'product_id');
    }

    public function accessories ()
    {
        return $this->hasMany('App\Model\Product\ProductHasAccessory', 'base_product_id', 'id');
    }

    public function install_accessories ()
    {
        return $this->hasMany('App\Model\Product\ProductHasInstallAccessory', 'base_product_id', 'id');
    }

	public function repair_accessories ()
    {
        return $this->hasMany('App\Model\Product\ProductHasRepairAccessory', 'base_product_id', 'id');
    }

	public function product_repair_accessories ()
    {
        return $this->belongsToMany('App\Product', 'App\Model\Product\ProductHasRepairAccessory', 'base_product_id', 'product_id');
    }

    public function product_galleries() {
        return $this->hasMany('App\Model\Product\ProductGallery','product_id','id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'id');
    }

    public function tech_attachments() {
        return $this->hasMany('App\Model\Product\ProductTechAttachment', 'product_id', 'id');
    }

	public function company_coefficients() {
        return $this->hasMany('App\Model\Product\ProductCompanyCoefficient', 'product_id', 'id');
    }

    public function categories() {
        return $this->belongsToMany('App\Model\Product\Category', 'App\Model\Product\ProductCategory', 'product_id', 'category_id' );
    }

    public function suppliers() {
        return $this->belongsToMany('App\Model\Sale\Supplier', 'App\Model\Product\ProductSupplier', 'product_id', 'supplier_id' );
    }

    public function barcodes() {
        return $this->belongsToMany('App\Model\Product\Barcode', 'App\Model\Product\ProductBarcode', 'product_id', 'barcode_id' );
    }

    public function order_code() {
        return $this->belongsTo( 'App\Model\Product\Barcode', 'barcode_id', 'id' );
    }

    public function list_units() {
        return $this->belongsToMany('App\Model\Product\Unit', 'App\Model\Product\ProductUnit', 'product_id', 'unit_id');
    }

    public function group() {
        return $this->belongsTo(Group::class, 'group_id', 'id');
    }

    public function groupsUse() {
        return $this->morphedByMany(Group::class, 'productable');
    }

    public function productsUse() {
        return $this->morphedByMany(Product::class, 'productable');
    }

    public function vehicleManufacts()
    {
        return $this->morphedByMany(VehicleManufact::class, 'productable');
    }

    public function vehicleLifes()
    {
        return $this->morphedByMany(VehicleLife::class, 'productable');
    }

    public function vehicleBrands()
    {
        return $this->morphedByMany(VehicleBrand::class, 'productable');
    }

    public function vehicleModels()
    {
        return $this->morphedByMany(VehicleModel::class, 'productable');
    }

    public function stocks ()
    {
        return $this->hasMany(Stock::class, 'product_id', 'id');
    }

    public function origin ()
    {
        return $this->belongsTo(Origin::class, 'origin_id', 'id');
    }

    public function barcode() {
        return $this->belongsTo(Barcode::class, 'barcode_id' );
    }

    public function brand() {
        return $this->belongsTo(Brand::class, 'brand_id' );
    }

    public function company() {
        return $this->belongsTo(Company::class, 'company_id' );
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
            ProductVideo::where('product_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($videos as $item) {
                $video = null;
                if (isset($item['id'])) {
                    $video = ProductVideo::find($item['id']);
                }
                if (!$video) $video = new ProductVideo();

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

    public function image()
    {
        return $this->morphOne(\App\Model\Common\File::class, 'fileable')->where('type', 1);
    }

    public function thumbnails()
    {
        return $this->morphMany(\App\Model\Common\File::class, 'fileable')->where('type', 2);
    }

    public function validUnits($units) {
        $ids = array_filter(array_map("getId", $units));
        $exists = ProductUnit::whereIn('id', $ids)->where('product_id', $this->id)->get();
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
                $q->select(['id', 'url', 'product_id']);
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
            'attributes' => function ($q) {
                $q->with([
                    'attribute'
                ]);
            },
            'tech_attachments' => function($q) {
                $q->with([
                    'files'
                ]);
            },
            'productsUse',
            'image',
            'thumbnails'
        ])->firstOrFail();
        foreach ($data->recipe_products as $r) {
            $r['guarantee_data'] = $r->product->guarantee_data;
        }
        $data->product_cate = json_decode($data->product_cate, true);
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
                    $p->price = round($p->price * $company_coefficient / 1000 ) * 1000;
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
            'product_type_name' => @$this->product_type ? BaseProduct::PRODUCT_TYPES[$this->product_type] : '',
			'rate_liquidation' => $this->rate_liquidation !== null ? $this->rate_liquidation : ($this->group->rate_liquidation ?: 0),
            'fancy_gallery' => $this->fancy_gallery,
            'gallery' => $this->product_galleries,
            'base_price' => $this->base_price,
            'base_unit' => $this->base_unit,
            'norm' => $this->norm,
            'vat_percent' => $this->vat_percent ?? 0,
            'image' => $this->image,
            'thumbnails' => $this->thumbnails,
            'lastest_export_price' => $this->lastest_export_price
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

    public function baseUnitCondition () {
        return $this->hasOne(ProductUnit::class, 'product_id', 'id')->where('is_base', true);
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
            $select_union = ["products.avatar", "products.name", "product_models.name as model"];
            if ($sort == 1) {
                array_push($select, DB::raw("SUM(quotation_products.quantity) as amount"));
                array_push($select_union, DB::raw("SUM(firm_quotation_tab_products.quantity) as amount"));
            } else if ($sort == 2) {
                array_push($select, DB::raw("COUNT(*) as amount"));
                array_push($select_union, DB::raw("COUNT(*) as amount"));

            } else if ($sort == 3) {
                array_push($select, DB::raw("SUM(quotation_products.amount_after_sale) as amount"));
                array_push($select_union, DB::raw("SUM(firm_quotation_tab_products.total_cost) as amount"));
            }

            $products = Product::query()
            ->leftJoin('quotation_products', function($join) {
                    $join->on('products.id', '=', 'quotation_products.product_id')
                        ->orOn('products.tmp_product_id', '=', 'quotation_products.tmp_product_id');
                })
                ->leftJoin('quotations', 'quotation_products.quotation_id', '=', 'quotations.id')
                ->leftJoin('product_models', 'product_models.id', '=', 'products.model_id')
                ->select($select)
                ->where('quotations.status', '!=', 0)
                ->where('quotations.created_by', '!=', config('admin'));

            $products_union = Product::leftJoin('firm_quotation_tab_products', function($join) {
                $join->on('products.id', '=', 'firm_quotation_tab_products.product_id');
            })
                ->leftJoin('firm_quotations', 'firm_quotation_tab_products.firm_quotation_id', '=', 'firm_quotations.id')
                ->leftJoin('product_models', 'product_models.id', '=', 'products.model_id')
                ->select($select_union)
                ->where('firm_quotations.status', '!=', 0)
                ->where('firm_quotations.created_by', '!=', config('admin'));

            if (!empty($startDate)) {
                $products = $products->where('quotations.created_at', '>=', $startDate);
                $products_union = $products_union->where('firm_quotations.created_at', '>=', $startDate);
            }

            if (!empty($endDate)) {
                $products = $products->where('quotations.created_at', '<=', $endDate);
                $products_union = $products_union->where('firm_quotations.created_at', '>=', $startDate);

            }
            $products = $products->union($products_union);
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
            'products.*', 'u.name as unit_name', 'u_price.sale_max_percent as unit_sale_max_percent',
			'pu.unit_id as unit_id', 'pm.name as model_name',
			DB::raw('(CASE WHEN pcc.coefficient IS NOT NULL THEN pp.price * pcc.coefficient ELSE pp.price END) as price'),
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
                $q->select(['id', 'name']);
            },
            'order_code' => function($q) {
                $q->select(['id', 'name']);
            },
            'attributes' => function ($q) {
                $q->with([
                    'attribute',
                    'unittech'
                ]);
            },
            'company',
            'suppliers',
            'employee_update' => withInfo(),
            'employee_create' => withInfo(),
            'product_galleries',
            'model' => function($q) {
                $q->select(['id', 'name']);
            },
            'product_recipe_products' => function($q) {
                $q->select(['products.id', 'products.code', 'products.name']);
            },
            'product_accessories' => function($q) {
                $q->select(['products.id', 'products.code', 'products.name']);
            },
            'product_has_accessories' => function($q) {
                $q->with(['product', 'unit']);
            },
            'repair_accessories' => function($q) {
                $q->with(['product']);
            },
            'install_accessories' => function($q) {
                $q->with(['product', 'unit']);
            },
            'recipe_products' => function($q) {
                $q->with(['product', 'unit']);
            },
            'product_install_accessories' => function($q) {
                $q->select(['products.id', 'products.code', 'products.name']);
            },
            'company_coefficients' => function($q) {
                $q->with(['company']);
            },
            'barcode',
            'units' => function($q) {
                $q->with([
                    'unit',
                    'prices'
                ]);
            },
        ];
        if ($user_id) {
            $user = Employee::query()->find($user_id);
        } else {
            $user = Auth::user();
        }
        $products = Product::leftJoin('product_units as pu', function($join) {
            $join->on('products.id', '=', 'pu.product_id');
        })
		->leftJoin('product_company_coefficients as pcc', function($join) use ($user) {
			$join->on('pcc.product_id', '=', 'products.id')->on('pcc.company_id', '=', DB::raw($user->info->company_id));
		})
        ->leftJoin('product_unit_prices as pp', function($join) {
            $join->on('pp.product_unit_id', '=', 'pu.id');
        })
        ->leftJoin('units as u', function($join) {
            $join->on('pu.unit_id', '=', 'u.id');
        })
        ->leftJoin('product_unit_prices as u_price', function($join) {
            $join->on('pu.id', '=', 'u_price.product_unit_id')
                ->where('u_price.price_type_id', '=', 1);
        })
        ->leftJoin('product_models as pm', function($join) {
            $join->on('pm.id', '=', 'products.model_id');
        });

        $products->where('pu.is_base', '=', true)->where('pp.price_type_id', 1);

        $products->select($select)->with($relation);

        if (!empty($filter->type) && $filter->type == 'deleted') {
            $products = $products->where('products.status', '=', 0);
        } elseif(!empty($filter->type) && $filter->type == 'approver') {
            $products->where('products.status', self::CHO_NHAP_THONG_TIN_BAN_HANG);
        } elseif (!empty($filter->type) && $filter->type == 'creating') {
            $products->where('products.status', self::DANG_NHAP_THONG_TIN_CHUNG);
        } else {
            $products = $products->where('products.status', '=', 1);
        }

        if (!empty($filter->name)) {
            $products = $products->where('products.name', 'like', '%'.$filter->name.'%');
        }

        if (!empty($filter->barcodes)) {
            $barcodes = Barcode::where('name', 'like', '%'.$filter->barcodes.'%')->pluck('id')->toArray();
            $product_ids = ProductBarcode::whereIn('barcode_id', $barcodes)->pluck('product_id')->toArray();
            $products = $products->whereIn('products.id', $product_ids);
        }

        if (!empty($filter->order_code)) {
            $barcodes = Barcode::where('name', 'like', '%'.$filter->order_code.'%')->pluck('id')->toArray();
            $products = $products->whereIn('products.barcode_id', $barcodes);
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
            $products = $products->where('products.note', 'like', '%'.$filter->note.'%');
        }

        if (!empty($filter->english_name)) {
            $products = $products->where('products.english_name', 'like', '%'.$filter->english_name.'%');
        }

        if (!empty($filter->model)) {
            $products = $products->where('products.model_id', '=', $filter->model);
        }

        if (!empty($filter->brand)) {
            $products = $products->where('products.brand_id', '=', $filter->brand);
        }

        if (!empty($filter->product_type)) {
            $products = $products->where('products.product_type', '=', $filter->product_type);
        }

        if (!empty($filter->product_cate)) {
            $products = $products->whereJsonContains('products.product_cate', $filter->product_cate);
        }

        if (!empty($filter->product_cates)) {
            $products = $products->where(function ($q) use ($filter) {
                foreach ($filter->product_cates as $product_cate) {
                    $q->orWhereJsonContains('products.product_cate', $product_cate);
                }
            });
        }

        if (!empty($filter->group_id)) {
            $products = $products->where('products.group_id', '=', $filter->group_id);
        }

        if (!empty($filter->origin_id)) {
            $products = $products->where('products.origin_id', '=', $filter->origin_id);
        }

        if (!empty($filter->manufacture_id)) {
            $products = $products->where('products.manufacture_id', '=', $filter->manufacture_id);
        }

        if (!empty($filter->created_by)) {
            $products = $products->where('products.created_by', '=', $filter->created_by);
        }

        if (!empty($filter->updated_by)) {
            $products = $products->where('products.updated_by', '=', $filter->updated_by);
        }

        if (!empty($filter->code)) {
            $products = $products->where('products.code', 'like', '%'.$filter->code.'%');
        }

        if (!empty($filter->model_name)) {
            $products = $products->where('pm.name', 'like', '%'.$filter->model_name.'%');
        }

        if (!empty($filter->level_agent)) {
            $products = $products->where('products.level_agent', $filter->level_agent);
        }

        if (empty($filter->order)) {
            $products = $products->orderBy('products.created_at', 'DESC');
        }


        if (@$filter->product_ids) {
            $products = $products->whereIn('products.id', $filter->product_ids);
        }

        if (!empty($filter->scope_id)) {
            $group_ids = ProductGroupClassify::where('scope_id', $filter->scope_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($filter->chapter_id)) {
            $group_ids = ProductGroupClassify::where('chapter_id', $filter->chapter_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($filter->job_group_id)) {
            $group_ids = ProductGroupClassify::where('job_group_id', $filter->job_group_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (!empty($filter->job_cluster_id)) {
            $group_ids = ProductGroupClassify::where('job_cluster_id', $filter->job_cluster_id)->pluck('group_id')->toArray();
            $products = $products->whereIn('products.group_id', $group_ids);
        }

        if (@$filter->group_id_use) {
            $products->whereHas('groupsUse', function ($query) use ($filter) {
                $query->where('groups.id', $filter->group_id_use);
            });
        }

        if (@$filter->product_id_use) {
            $products->whereHas('productsUse', function ($query) use ($filter) {
                $query->where('products.id', $filter->product_id_use);
            });
        }

        if (@$filter->vehicle_manufact_id) {
            $products->whereHas('vehicleManufacts', function ($query) use ($filter) {
                $query->where('vehicle_manufacts.id', $filter->vehicle_manufact_id);
            });
        }

        if (@$filter->vehicle_brand_id) {
            $products->whereHas('vehicleBrands', function ($query) use ($filter) {
                $query->where('vehicle_brands.id', $filter->vehicle_brand_id);
            });
        }

        if (@$filter->vehicle_model_id) {
            $products->whereHas('vehicleModels', function ($query) use ($filter) {
                $query->where('vehicle_models.id', $filter->vehicle_model_id);
            });
        }

        if (@$filter->vehicle_life_id) {
            $products->whereHas('vehicleLifes', function ($query) use ($filter) {
                $query->where('vehicle_life.id', $filter->vehicle_life_id);
            });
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
                if ($old_value) {
                    $old_value = json_decode($old_value, true) ?? [];
                    $old_value = array_map(function ($val) {
                        return $this->product_cates[$val];
                    }, $old_value);
                    $old_value = json_encode($old_value);
                }
                if ($new_value) {
                    $new_value = json_decode($new_value, true) ?? [];
                    $new_value = array_map(function ($val) {
                        return $this->product_cates[$val];
                    }, $new_value);
                    $new_value = json_encode($new_value);
                }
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
     * Kiểm tra số lượng giữ còn đủ hay không

     * @param $product_id ID hàng
     * @param $qty số lượng cần kiểm tra
     * @param $unit_id ID đơn vị
     * @param $employee_id ID nhân viên giữ hàng
     * @param $customer_id ID khách hàng
     * @return boolean
     */
    public static function checkAvailablePrepick($product_id, $employee_id, $customer_id, $qty)
    {
        // Số lượng hàng hiện đang giữ
        $total_prepick = PrepickDetail::where('product_id', $product_id)
            ->where('employee_id', $employee_id)
            ->where('customer_id', $customer_id)
            ->sum('qty');
        // Số lượng đang xuất hàng
        $prepick_exporting = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
            ->where('wer.customer_id',  $customer_id)
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.need_export', true)
            ->where('wer.employee_created_request_id',$employee_id)
            ->where('werd.product_id', $product_id)
            ->sum('export_prepick_qty');
        if(($total_prepick - $prepick_exporting) < $qty) {
            return false;
        }
        return true;
    }

    /**
     * Trả về số lượng tồn của hàng hóa
     *
     * in_stock - Số lượng tồn dự kiến (không bao gồm số lượng giữ)
     * prepick_qty - Số lượng giữ dự kiến
     * in_warehouse - Số lượng tồn dự kiến (bao gồm số lượng giữ)
     * Ngày 25_3_2023 bổ sung logic nếu không gửi kho lên thì check số lượng giữ trên toàn bộ , ko theo kho
     * @param $id ID hàng
     * @param $warehouse_ids ID các kho cần check tồn
     * @param $unit_id ID đơn vị
     * @param $employee_id ID nhân viên (nếu cần check giữ hàng)
     * @param $customer_id ID khách hàng (nếu cần check giữ hàng)
     * @param $except ID phiếu đề nghị xuất kho cần bỏ qua khi tính tồn dự kiến
     * @return object
     */
    public static function getStockDetail($id, $warehouse_ids, $unit_id, $employee_id, $customer_id = null, $except = null) {
        if (!$warehouse_ids) $warehouse_ids = [];
        if (!is_array($warehouse_ids)) $warehouse_ids = [$warehouse_ids];
        if (!$employee_id) $employee_id = Auth::user()->id;

        $result = Stock::query();
        if ($warehouse_ids) {
            $result->whereIn('warehouse_id', $warehouse_ids);
        }
        $result->leftJoin('product_units as pu', 'pu.product_id', '=', 'stocks.product_id')
            ->where('stocks.product_id', $id);
        if ($unit_id) {
            $result = $result->where('pu.unit_id', $unit_id);
        } else {
            $result = $result->where('pu.is_base', true);
        }

        $result = $result->select(['stocks.product_id', 'pu.unit_id',
            DB::raw('SUM(stocks.total_qty) as in_warehouse'), 'pu.unit_coefficient'
        ])
        ->groupBy(['stocks.product_id', 'pu.unit_coefficient', 'pu.unit_id'])
        ->first();
        if (!$result) return [];
        $result->in_warehouse = floor($result->in_warehouse / $result->unit_coefficient);
        $result->in_stock = $result->in_warehouse;
        return $result;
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
    public static function getAccountingStockDetail($id, $acc_warehouse_ids, $params = []) {
        $auth = Auth::user();
        $info = $auth->info;
        $unit_id = $params['unit_id'] ?? null;
        $employee_id = $params['employee_id'] ?? null;
        $customer_id = $params['customer_id'] ?? null;
        $except = $params['except'] ?? null;
        $ignore_pending = $params['ignore_pending'] ?? false;
        $get_by_company = $params['get_by_company'] ?? false;
        $company_id = $params['company_id'] ?? null;
        $except_pr = $params['except_pr'] ?? null;
        if (!is_array($acc_warehouse_ids)) $acc_warehouse_ids = [$acc_warehouse_ids];
        if (!$company_id) $company_id = $info->company_id;
        if (!$employee_id) $employee_id = $auth->id;
        $result = AccountingStock::query();
        if (count($acc_warehouse_ids) > 0) {
            $result->whereIn('accounting_warehouse_id', $acc_warehouse_ids);
        } else {
            $acc_warehouse_ids = AccountingWarehouse::where('company_id', $company_id)->pluck('id')->toArray();
            $result->whereIn('accounting_warehouse_id', $acc_warehouse_ids)->whereNotNull('stock_id');
        }
        $result->leftJoin('product_units as pu', 'pu.product_id', '=', 'accounting_stocks.product_id')
            ->where('accounting_stocks.product_id', $id);
        if ($unit_id) {
            $result = $result->where('pu.unit_id', $unit_id);
        } else {
            $result = $result->where('pu.is_base', true);
        }
        $company = Company::find($company_id);
        $promotion_warehouse_ids = implode("','", $company->promo_warehouse_ids);
        $result = $result->select(['accounting_stocks.product_id', 'pu.unit_id',
            DB::raw('SUM(accounting_stocks.qty) as in_warehouse'),
            DB::raw("SUM(CASE WHEN accounting_stocks.accounting_warehouse_id IN ('$promotion_warehouse_ids') THEN accounting_stocks.qty ELSE 0 END) as in_promotion"),
            'pu.unit_coefficient'
        ])
        ->groupBy(['accounting_stocks.product_id', 'pu.unit_coefficient', 'pu.unit_id'])
        ->first();

        if (!$result) {
            $result = new AccountingStock();
            $result->hold_qty = 0;
            $result->prepick_qty = 0;
            $result->in_warehouse = 0;
            $result->in_stock = 0;
            $result->import_direct = 0;
            $result->in_promotion = 0;
            $result->in_promotion_stock = 0;
            $result->unit_coefficient = 1;
            $result->unit_id = $unit_id;
            $result->product_id = $id;
        };
        if($get_by_company) {
            $prepick = PrepickDetail::query()
                ->where('product_id', $id)
                ->where('company_id', $company_id);
        } else {
            $prepick = PrepickDetail::query()
                ->where('product_id', $id)
                ->where('employee_id', $employee_id)
                ->where('company_id', $company_id);
        }

        if (!empty($customer_id)) {
            $prepick = $prepick->where('customer_id', $customer_id);
        }
        $prepick = $prepick->sum('qty');
        $result->prepick_qty = $prepick;
        // tìm kho vật lý từ kho kế toán
        $warehouse_ids = AccountingWarehouse::query()->whereIn('id', $acc_warehouse_ids)
        ->where('is_import_export_direct', 0)
        ->pluck('warehouse_id')->toArray();
        //
        $hold = HoldDetail::query()
            ->where('product_id', $id)
            ->where('employee_id', $employee_id)
            ->where('company_id', $company_id)
            ->whereIn('warehouse_id', $warehouse_ids);
        if (!empty($customer_id)) {
            $hold = $hold->where('customer_id', $customer_id);
        }
        $hold = $hold->sum('qty');

        $result->hold_qty = $hold;

        // Tính các số lượng pending
        $pending_products = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->select(['d.export_total_qty', 'r.type', 'd.id'])
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('r.status', '!=', 5)
            ->where('d.product_id', $id)
            ->where('r.company_id', $company_id)
            ->whereIn('r.warehouse_id', $warehouse_ids);
        if ($except) {
            $pending_products = $pending_products->where('r.id', '!=', $except);
        }
        $pending_products = $pending_products->get();
        if (!$ignore_pending) {
            foreach($pending_products as $p) {
                $result->in_warehouse -= $p->export_total_qty;
                if ($p->type == ExportModel::XUAT_KM_HD_HANG) {
                    $result->in_promotion -= $p->export_total_qty;
                }
            }
        }

        $pending_prepicks = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->select(['r.warehouse_id', 'd.export_prepick_qty', 'd.export_hold_qty'])
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->join('product_export_requests as pr', 'r.product_export_request_id', '=', 'pr.id')
            ->where('pr.created_by', $employee_id)
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('r.company_id', $company_id)
            ->where('d.product_id', $id);
        if (!empty($customer_id)) {
            $pending_prepicks = $pending_prepicks->where('pr.customer_id', '=', $customer_id);
        }


        if ($except) {
            $pending_prepicks = $pending_prepicks->where('r.id', '!=', $except);
        }
        $pending_prepicks = $pending_prepicks->get();
        if (!$ignore_pending) {
            foreach($pending_prepicks as $p) {
                $result->prepick_qty -= $p->export_prepick_qty;
                if (in_array($p->warehouse_id, $warehouse_ids)) {
                    $result->hold_qty -= $p->export_hold_qty;
                }
            }
        }


        // Tổng số lượng hàng theo công ty
        $total_warehouse = AccountingStock::query()->from('accounting_stocks as ast')
        ->select([
            DB::raw('sum(ast.qty) as total_warehouse'), 'ast.product_id',
            DB::raw("SUM(CASE WHEN ast.accounting_warehouse_id in ('$promotion_warehouse_ids') THEN ast.qty ELSE 0 END) as total_promotion"),
            ])
        ->leftJoin('accounting_warehouses as aw', 'aw.id', '=', 'ast.accounting_warehouse_id')
        ->where('aw.company_id', $company_id)
        ->where('ast.product_id', $id)
        ->whereNotNull('ast.stock_id')
        ->groupBy(['ast.product_id'])
        ->first();

        $total_pending_products = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->select(['r.type','d.*'])
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('r.status', '!=', 5)
            ->where('d.product_id', $id)
            ->where('r.company_id', $company_id);
        if ($except) {
            $total_pending_products = $total_pending_products->where('r.id', '!=', $except);
        }
        $total_pending_products = $total_pending_products->get();
        // dd($total_warehouse);
        if (!$ignore_pending) {
            foreach($total_pending_products as $p) {
                if ($total_warehouse) {
                    $total_warehouse->total_warehouse -= $p->export_total_qty;
                    if ($p->type == ExportModel::XUAT_KM_HD_HANG) {
                        $total_warehouse->total_promotion -= $p->export_total_qty;
                    }
                }
            }
        }
        // dd($total_warehouse);
        // Tổng số lượng giữ hiện tại theo hàng hoá + công ty
        $total_prepick = PrepickDetail::query()
            ->select([
                'product_id',
                DB::raw('sum(qty) as total_prepick')
            ])
            ->where('company_id', $company_id)
            ->where('product_id', $id)
            ->groupBy(['product_id', 'company_id'])
            ->first();

        if (!$ignore_pending) {
            foreach($total_pending_products as $p) {
                if ($total_prepick) {
                    $total_prepick->total_prepick -= $p->export_prepick_qty;
                }
            }
        }

        // tổng số lượng gửi hiện tại theo hàng hóa + công ty
        $total_hold = HoldDetail::query()
        ->select([
            'product_id',
            DB::raw('sum(qty) as total_hold')
        ])
        ->where('company_id', $company_id)
        ->where('product_id', $id)
        ->groupBy(['product_id', 'company_id'])
        ->first();

        if (!$ignore_pending) {
            foreach($total_pending_products as $p) {
                if ($total_hold) {
                    $total_hold->total_hold -= $p->export_hold_qty;
                }
            }
        }

        $import_direct = ProductImportDirectDetail::query()
                ->where('product_id', $id)
                ->where('employee_id', $employee_id)
                ->where('company_id', $company_id)->sum('qty');
        $import_direct_pending_1 = ProductExportRequestDetail::from('product_export_request_details as pd')
                ->select(DB::raw('sum(pd.qty * pd.unit_coefficient) as qty'))
                ->leftJoin('product_export_requests as pr', 'pr.id', '=', 'pd.parent_id')
                ->where('pd.need_export', 1)
                ->where('pd.product_id', $id)
                ->where('pr.is_export_direct', 1)
                ->where('pr.status', ProductExportRequest::CHO_DUYET)
                ->where('pr.type', '!=', ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH)
                ->where('pr.created_by', $employee_id)
                ->where('pr.company_id', $company_id);
                if ($except_pr) {
                    $import_direct_pending_1 = $import_direct_pending_1->where('pr.id', '!=', $except_pr);
                }
                $import_direct_pending_1 = $import_direct_pending_1->first();
        $import_direct_pending_2 = ProductExportRequestDetail::from('product_export_request_details as pd')
                ->select(DB::raw('sum(pd.qty * pd.unit_coefficient) as qty'))
                ->leftJoin('product_export_requests as pr', 'pr.id', '=', 'pd.parent_id')
                ->leftJoin('product_transfer_requests as pt', 'pr.id', '=', 'pt.product_export_request_id')
                ->where('pd.need_export', 1)
                ->where('pd.product_id', $id)
                ->where('pr.is_export_direct', 1)
                ->where('pr.status', ProductExportRequest::CHO_DUYET)
                ->where('pr.type', ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH)
                ->where('pt.created_by', $employee_id)
                ->where('pt.company_id', $company_id);
                if ($except_pr) {
                    $import_direct_pending_2 = $import_direct_pending_2->where('pr.id', '!=', $except_pr);
                }
                $import_direct_pending_2 = $import_direct_pending_2->first();
        // Số lượng có thể xuất được theo công ty
        $available_qty = ($total_warehouse->total_warehouse ?? 0) - ($total_prepick->total_prepick ?? 0) - ($total_hold->total_hold ?? 0);
        // $available_promotion_qty = floor(($total_warehouse->total_promotion ?? 0) / $result->unit_coefficient);
        // End tinh pendding

        $result->hold_qty = $result->hold_qty;
        $result->prepick_qty = $result->prepick_qty;
        $result->in_warehouse = $result->in_warehouse;
        $result->in_stock = max(0, min($available_qty, $result->in_warehouse));
        $result->import_direct = $import_direct - $import_direct_pending_1->qty - $import_direct_pending_2->qty;
        $result->in_promotion_stock = $result->in_promotion;

        return $result;
    }

    public static function getStockByContract($id, $acc_warehouse_ids, $unit_id = null, $employee_id = null, $firm_contract_id, $except = null, $ignore_pending = false)
    {
        $auth = Auth::user();
        $info = $auth->info;
        if (!$employee_id) $employee_id = $auth->id;
        if (!is_array($acc_warehouse_ids)) $acc_warehouse_ids = [$acc_warehouse_ids];
        $company_id = $info->company_id;

        $result = AccountingStockLog::query()->from('accounting_stock_logs as ast_log');
        $result->leftJoin('accounting_stocks as ast', 'ast.id', '=', 'ast_log.accounting_stock_id');
        if (count($acc_warehouse_ids) > 0) {
            $result->whereIn('ast.accounting_warehouse_id', $acc_warehouse_ids);
        } else {
            $acc_warehouse_ids = AccountingWarehouse::where('company_id', $company_id)->pluck('id')->toArray();
            $result->whereIn('ast.accounting_warehouse_id', $acc_warehouse_ids)->whereNotNull('ast.stock_id');
        }
        $result->leftJoin('product_units as pu', 'pu.product_id', '=', 'ast.product_id')
            ->where('ast.product_id', $id);
        if ($unit_id) {
            $result = $result->where('pu.unit_id', $unit_id);
        } else {
            $result = $result->where('pu.is_base', true);
        }
        $result->where('ast_log.contractable_id', $firm_contract_id)->where('ast_log.contractable_type', FirmContract::class);
        $result = $result->select(['ast.product_id', 'pu.unit_id',
            DB::raw('SUM(ast_log.change) as in_warehouse'),
            'pu.unit_coefficient'
        ])
        ->groupBy(['ast.product_id', 'pu.unit_coefficient', 'pu.unit_id'])
        ->first();
        if (!$result) return [];
        // tìm kho vật lý từ kho kế toán
        $warehouse_ids = AccountingWarehouse::query()->whereIn('id', $acc_warehouse_ids)
        ->where('is_import_export_direct', 0)
        ->pluck('warehouse_id')->toArray();
        // Tính các số lượng pending
        $pending_products = WarehouseExportRequestDetail::from('warehouse_export_request_details as d')
            ->select(['d.export_total_qty', 'r.type', 'd.id'])
            ->join('warehouse_export_requests as r', 'd.parent_id', '=', 'r.id')
            ->where('r.is_complete', '!=', true)
            ->where('r.status', '!=', 3)
            ->where('r.status', '!=', 5)
            ->where('d.product_id', $id)
            ->where('r.company_id', $company_id)
            ->where('r.firm_contract_id', $firm_contract_id)
            ->whereIn('r.warehouse_id', $warehouse_ids);
        if ($except) {
            $pending_products = $pending_products->where('r.id', '!=', $except);
        }
        $pending_products = $pending_products->get();
        if (!$ignore_pending) {
            foreach($pending_products as $p) {
                $result->in_warehouse -= $p->export_total_qty;
            }
        }

        $import_direct = ProductImportDirectDetail::query()
                ->where('product_id', $id)
                ->where('employee_id', $employee_id)
                ->where('company_id', $company_id)->sum('qty');
        $import_direct_pending_1 = ProductExportRequestDetail::from('product_export_request_details as pd')
                ->select(DB::raw('sum(pd.qty * pd.unit_coefficient) as qty'))
                ->leftJoin('product_export_requests as pr', 'pr.id', '=', 'pd.parent_id')
                ->where('pd.need_export', 1)
                ->where('pd.product_id', $id)
                ->where('pr.is_export_direct', 1)
                ->where('pr.status', ProductExportRequest::CHO_DUYET)
                ->where('pr.type', '!=', ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH)
                ->where('pr.created_by', $employee_id)
                ->where('pr.company_id', $company_id)
                ->first();
        $import_direct_pending_2 = ProductExportRequestDetail::from('product_export_request_details as pd')
                ->select(DB::raw('sum(pd.qty * pd.unit_coefficient) as qty'))
                ->leftJoin('product_export_requests as pr', 'pr.id', '=', 'pd.parent_id')
                ->leftJoin('product_transfer_requests as pt', 'pr.id', '=', 'pt.product_export_request_id')
                ->where('pd.need_export', 1)
                ->where('pd.product_id', $id)
                ->where('pr.is_export_direct', 1)
                ->where('pr.status', ProductExportRequest::CHO_DUYET)
                ->where('pr.type', ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH)
                ->where('pt.created_by', $employee_id)
                ->where('pt.company_id', $company_id)
                ->first();

        $result->hold_qty = 0;
        $result->prepick_qty = 0;
        $result->in_promotion_stock = 0;
        $result->in_stock = $result->in_warehouse;
        $result->import_direct = $import_direct - $import_direct_pending_1->qty - $import_direct_pending_2->qty;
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
        if (!empty($request->accounting_warehouses)) {
            $warehouses = self::getAccountingWarehousesValid($request->accounting_warehouses);
        } else {
            $warehouses = AccountingWarehouse::getWarehousesByCurrentUser();
        }
        $warehouse_ids = $warehouses->pluck('id')->toArray();
        $result = $result->whereIn('s.accounting_warehouse_id', $warehouse_ids);

        if (!empty($request->contract_code)) {
            $contract_ids = FirmContract::where('code', 'like', '%'.$request->contract_code.'%')->pluck('id')->toArray();

            $result->where(function ($q) use ($contract_ids) {
                $q->whereIn('asl.contractable_id', $contract_ids)
                    ->where('asl.contractable_type', FirmContract::class);
            });

        }

            // if (!empty($request->to_date)) {
            //     $result = $result->where('asl.id', '=', DB::raw("(select max(id) from accounting_stock_logs where accounting_stock_id = s.id and created_at < '".addDay($request->to_date)."')"));
            // } else {
            //     $result = $result->where('asl.id', '=', DB::raw("(select max(id) from accounting_stock_logs where accounting_stock_id = s.id)"));
            // }

        if (!empty($request->to_date)) {
            $result = $result->where('asl.created_at', '<', addDay($request->to_date));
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

        if (!empty($request->product_cates)) {
            $result = $result->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('products.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->product_id)) {
            $result = $result->where('p.id', $request->product_id);
        }
        // dd($result->get());


    }

    public static function accountingWarehouseReportSearchData($request) {
        $result = Product::from('products as p')
            ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
            ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 's.id')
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

    public static function accountingWarehouseReportProductSearchData($request) {
        $result = Product::from('products as p')
            ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
            ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 's.id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->leftJoin('product_import_detail_accountings as pidac', function ($join) {
                $join->on('asl.objectable_id', '=', 'pidac.id')->where('asl.objectable_type', '=', ProductImportDetailAccounting::class);
            })
            ->leftJoin('product_export_detail_accounting as pedac', function ($join) {
                $join->on('asl.objectable_id', '=', 'pedac.id')->where('asl.objectable_type', '=', ProductExportDetailAccounting::class);
            })
            ->leftJoin('beginning_accounting_stocks as bas', function ($join) {
                $join->on('asl.objectable_id', '=', 'bas.id')->where('asl.objectable_type', '=', BeginningAccountingStock::class);
            })
            ->leftJoin('product_transfer_details as ptd', function ($join) {
                $join->on('asl.objectable_id', '=', 'ptd.id')->where('asl.objectable_type', '=', ProductTransferDetail::class);
            })
            ->leftJoin('inventory_export_detail_acc_warehouses as iedaw', function ($join) {
                $join->on('asl.objectable_id', '=', 'iedaw.id')->where('asl.objectable_type', '=', InventoryExportDetailAccWarehouse::class);
            })
            ->leftJoin('inventory_import_detail_acc_warehouses as iidaw', function ($join) {
                $join->on('asl.objectable_id', '=', 'iidaw.id')->where('asl.objectable_type', '=', InventoryImportDetailAccWarehouse::class);
            })
            ->with([
                'units' => withUnits(),
            ])
            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code',
                'b.name as brand', 'pm.name as model',
                DB::raw('SUM(asl.change) as total_qty'), DB::raw('SUM(asl.change * COALESCE(pidac.import_price, pedac.export_price, bas.import_price, iidaw.import_price, iedaw.export_price, ptd.export_price)) as value_after')
            ]);

        self::accountingWarehouseReportFilter($result, $request);

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])
            ->havingRaw('SUM(asl.change) > 0 OR SUM(asl.value_after) > 0')
            ->orderBy('p.name', 'ASC');

        return $result;
    }

    public static function accountingWarehouseReportSummary($request) {
        $result = Product::from('products as p')
            ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
            ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 's.id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->leftJoin('product_import_detail_accountings as pidac', function ($join) {
                $join->on('asl.objectable_id', '=', 'pidac.id')->where('asl.objectable_type', '=', ProductImportDetailAccounting::class);
            })
            ->leftJoin('product_export_detail_accounting as pedac', function ($join) {
                $join->on('asl.objectable_id', '=', 'pedac.id')->where('asl.objectable_type', '=', ProductExportDetailAccounting::class);
            })
            ->leftJoin('beginning_accounting_stocks as bas', function ($join) {
                $join->on('asl.objectable_id', '=', 'bas.id')->where('asl.objectable_type', '=', BeginningAccountingStock::class);
            })
            ->leftJoin('product_transfer_details as ptd', function ($join) {
                $join->on('asl.objectable_id', '=', 'ptd.id')->where('asl.objectable_type', '=', ProductTransferDetail::class);
            })
            ->leftJoin('inventory_export_detail_acc_warehouses as iedaw', function ($join) {
                $join->on('asl.objectable_id', '=', 'iedaw.id')->where('asl.objectable_type', '=', InventoryExportDetailAccWarehouse::class);
            })
            ->leftJoin('inventory_import_detail_acc_warehouses as iidaw', function ($join) {
                $join->on('asl.objectable_id', '=', 'iidaw.id')->where('asl.objectable_type', '=', InventoryImportDetailAccWarehouse::class);
            })
            ->select([
                DB::raw('SUM(asl.change) as total_qty'),
                DB::raw('FLOOR(SUM(asl.change * COALESCE(pidac.import_price, pedac.export_price, bas.import_price, iidaw.import_price, iedaw.export_price, ptd.export_price))) as value_after')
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
        $logged_user = auth()->user();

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
        ->join('accounting_stocks as ast', 'p.id', '=', 'ast.product_id')
        ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 'ast.id')
            ->select(['p.id as id',
                DB::raw('SUM(CASE WHEN asl.change > 0 THEN asl.change ELSE 0 END) as import_qty'),
                DB::raw('SUM(CASE WHEN asl.change < 0 THEN asl.change ELSE 0 END) as export_qty'),
            ])
            ->where('p.id', $request->product_id)
            ->where('asl.change', '!=', 0)
            ->whereIn('ast.accounting_warehouse_id', $request->accounting_warehouse_ids);

        if (!empty($request->from_date)) {
            $result = $result->where('asl.created_at', '>=', $request->from_date);
        }

        if (!empty($request->company_id)) {
            $result = $result->where('asl.company_id', '=', $request->company_id);
        }

        if (!empty($request->to_date)) {
            $result = $result->where('asl.created_at', '<', addDay($request->to_date));
        }

        $result = $result->groupBy(['p.id'])->first();
        if ($result) {
            $product->import_qty = $result->import_qty;
            $product->export_qty = $result->export_qty;

            $details = AccountingStockLog::query()->from('accounting_stock_logs as asl')
            ->select([
                'asl.*',
                'w.code as warehouse_code',
                DB::raw("
                CASE
                    WHEN pids.import_price <> 0 THEN pids.import_price
                    WHEN peds.export_price <> 0 THEN peds.export_price
                    WHEN bas.import_price <> 0 THEN bas.import_price
                    WHEN iidaw.import_price <> 0 THEN iidaw.import_price
                    WHEN iedaw.export_price <> 0 THEN iedaw.export_price
                    WHEN ptd.export_price <> 0 THEN ptd.export_price
                    ELSE 0
                END
                as price"),
                DB::raw("COALESCE(pis.id,pes.id,ii.id,ie.id,pt.id) as license_id"),
                DB::raw("COALESCE(pis.code,pes.code,ii.code,ie.code,pt.code) as license_code"),
                DB::raw("COALESCE(pis.note,pes.note,ii.note,ie.note,pt.note) as license_note"),
                DB::raw("COALESCE(pis.created_at,pes.created_at,ii.created_at,ie.created_at,pt.created_at) as license_date"),
                DB::raw("COALESCE(cus.code,sup.code,sup_nxt.code,sup_nxt_1.code) as target_code"),
                DB::raw("COALESCE(cus.fullname,sup.fullname,sup_nxt.fullname,sup_nxt_1.fullname) as target_fullname"),
                DB::raw("COALESCE(em_info1.code,em_info2.code,em_info3.code,em_info4.code,em_info5.code) as requester_code"),
                DB::raw("COALESCE(em_info1.fullname,em_info2.fullname,em_info3.fullname,em_info4.fullname,em_info5.fullname) as requester_name"),
                DB::raw("COALESCE(dept1.code,dept2.code,dept3.code,dept4.code,dept5.code) as department_code"),
            ])
                ->leftJoin('accounting_stocks as ast', 'ast.id', '=', 'asl.accounting_stock_id')
                ->leftJoin('accounting_warehouses as w', 'ast.accounting_warehouse_id', '=', 'w.id')

                ->leftJoin('product_import_detail_accountings as pida', function ($join) {
                    $join->on('asl.objectable_id', '=', 'pida.id')->where('asl.objectable_type', '=', ProductImportDetailAccounting::class);
                })->leftJoin('product_import_details as pids', 'pids.id', '=', 'pida.product_import_detail_id')
                ->leftJoin('product_imports as pis', 'pis.id', '=', 'pida.product_import_id')
                ->leftJoin('employees as e1', 'e1.id', '=', 'pis.employee_created_request_id')
                ->leftJoin('employee_infos as em_info1', 'e1.employee_info_id', '=', 'em_info1.id')
                ->leftJoin('departments as dept1', 'dept1.id', '=', 'em_info1.department_id')
                ->leftJoin('warehouse_imports as wis', 'pis.warehouse_import_id', '=', 'wis.id')
                ->leftJoin('customers as sup', 'sup.id', '=', 'wis.supplier_id')
                ->leftJoin('product_import_requests as pir', 'pir.id', '=', 'pis.product_import_request_id')
                ->leftJoin('customers as sup_nxt', 'sup_nxt.id', '=', 'pir.supplier_id')

                ->leftJoin('product_export_detail_accounting as peda', function ($join) {
                    $join->on('asl.objectable_id', '=', 'peda.id')->where('asl.objectable_type', '=', ProductExportDetailAccounting::class);
                })->leftJoin('product_export_details as peds', 'peds.id', '=', 'peda.product_export_detail_id')
                ->leftJoin('product_exports as pes', 'pes.id', '=', 'peda.product_export_id')
                ->leftJoin('employees as e2', 'e2.id', '=', 'pes.employee_created_request_id')
                ->leftJoin('employee_infos as em_info2', 'e2.employee_info_id', '=', 'em_info2.id')
                ->leftJoin('departments as dept2', 'dept2.id', '=', 'em_info2.department_id')
                ->leftJoin('customers as cus', 'cus.id', '=', 'pes.customer_id')

                ->leftJoin('product_export_requests as per', 'per.id', '=', 'pes.product_export_request_id')
                ->leftJoin('product_import_requests as pir_1', 'pir_1.id', '=', 'per.product_import_request_id')
                ->leftJoin('customers as sup_nxt_1', 'sup_nxt_1.id', '=', 'pir_1.supplier_id')

                ->leftJoin('inventory_import_detail_acc_warehouses as iidaw', function ($join) {
                    $join->on('asl.objectable_id', '=', 'iidaw.id')->where('asl.objectable_type', '=', InventoryImportDetailAccWarehouse::class);
                })
                ->leftJoin('inventory_imports as ii', 'ii.id', '=', 'iidaw.inventory_import_id')
                ->leftJoin('employees as e3', 'e3.id', '=', 'ii.employee_created_request_id')
                ->leftJoin('employee_infos as em_info3', 'e3.employee_info_id', '=', 'em_info3.id')
                ->leftJoin('departments as dept3', 'dept3.id', '=', 'em_info3.department_id')

                ->leftJoin('inventory_export_detail_acc_warehouses as iedaw', function ($join) {
                    $join->on('asl.objectable_id', '=', 'iedaw.id')->where('asl.objectable_type', '=', InventoryExportDetailAccWarehouse::class);
                })
                ->leftJoin('inventory_exports as ie', 'ie.id', '=', 'iedaw.inventory_export_id')
                ->leftJoin('employees as e4', 'e4.id', '=', 'ie.employee_created_request_id')
                ->leftJoin('employee_infos as em_info4', 'e4.employee_info_id', '=', 'em_info4.id')
                ->leftJoin('departments as dept4', 'dept4.id', '=', 'em_info4.department_id')

                ->leftJoin('product_transfer_details as ptd', function ($join) {
                    $join->on('asl.objectable_id', '=', 'ptd.id')->where('asl.objectable_type', '=', ProductTransferDetail::class);
                })
                ->leftJoin('product_transfers as pt', 'pt.id', '=', 'ptd.parent_id')
                ->leftJoin('employees as e5', 'e5.id', '=', 'pt.created_by')
                ->leftJoin('employee_infos as em_info5', 'e5.employee_info_id', '=', 'em_info5.id')
                ->leftJoin('departments as dept5', 'dept5.id', '=', 'em_info5.department_id')

                ->leftJoin('beginning_accounting_stocks as bas', function ($join) {
                    $join->on('asl.objectable_id', '=', 'bas.id')->where('asl.objectable_type', '=', BeginningAccountingStock::class);
                })

                ->where('ast.product_id', $request->product_id)
                ->whereIn('ast.accounting_warehouse_id', $request->accounting_warehouse_ids);

            if (!empty($request->from_date)) {
                $details = $details->where('asl.created_at', '>=', $request->from_date);
            }

            if (!empty($request->to_date)) {
                $details = $details->where('asl.created_at', '<', addDay($request->to_date));
            }

            if (!empty($request->company_id)) {
                $result = $result->where('asl.company_id', '=', $request->company_id);
            }

            if($logged_user->can('Xem báo cáo hàng tồn kho theo tổng công ty')) {

            } else {
                $details = $details->where('asl.company_id', $logged_user->info->company_id);
            }

            $details = $details
                ->orderBy('asl.id', 'ASC')
                ->get();
            if ($details) {
                for ($i=0; $i < count($details); $i++) {
                    if ($i != 0) {
                        $details[$i]->qty_after = ($details[$i - 1]->qty_after + $details[$i]->change);
                        $details[$i]->value_after = ($details[$i - 1]->value_after + ($details[$i]->change * $details[$i]->price));
                    }
                }
            }
            $data['details'] = $details;

        } else $data['details'] = [];

        // Tính tồn dầu kỳ
        $start = AccountingStockLog::query()->from('accounting_stock_logs as asl')
            ->leftJoin('accounting_stocks as ast', 'ast.id', '=', 'asl.accounting_stock_id')
            ->where('ast.product_id', $request->product_id)
            ->whereIn('ast.accounting_warehouse_id', $request->accounting_warehouse_ids);

        if (!empty($request->from_date)) $start = $start->where('asl.created_at', '<=', $request->from_date);

        $start = $start
                ->orderBy('asl.id', 'desc')
                ->select(['asl.*'])
                ->first();

        if ($start) {
            $product->qty_before = $start->qty_after;
            $product->value_before = $start->value_after;
        }

        // Tính tồn cuối kỳ
        // $end = AccountingStockLog::from('accounting_stock_logs as asl')
        //     ->leftJoin('accounting_stocks as ast', 'ast.id', '=', 'asl.accounting_stock_id')
        //     ->where('ast.product_id', $request->product_id)
        //     ->whereIn('ast.accounting_warehouse_id', $request->accounting_warehouse_ids);

        // if (!empty($request->to_date)) $end = $end->where('asl.created_at', '<', addDay($request->to_date));

        // $end = $end->orderBy('asl.created_at', 'ASC')
        //     ->orderBy('asl.id', 'ASC')
        //     ->select(['asl.*'])
        //     ->get();
        // dd($end);

        if ($data['details']) {
            $end = $data['details']
            ->sortByDesc('id')
            ->first();
            $product->qty_after = $end->qty_after;
            $product->value_after = $end->value_after;
            // if (!$start) {
            //     $product->qty_before = $product->qty_after;
            //     $product->value_before = $product->value_after;
            // }
        }

        $data['product'] = $product;

        // dd($data['product']);
        return $data;
    }

    public static function accountingMultiWarehouseReportFilter($result, $request, $user = null) {
//        if (!empty($request->accounting_warehouses)) {
//            $warehouses = self::getAccountingWarehousesInvalid($request->accounting_warehouses, $user);
//        } else {
//            $warehouses = AccountingWarehouse::getWarehousesByCurrentUser();
//        }

//        $warehouse_ids = $warehouses->pluck('id')->toArray();
        $warehouse_ids = $request->accounting_warehouses;

        $result = $result->whereIn('s.accounting_warehouse_id', $warehouse_ids);

        // if (!empty($request->to_date)) {
        //     $result = $result->where('asl.id', '=', DB::raw("(select max(id) from accounting_stock_logs where accounting_stock_id = s.id and created_at < '".addDay($request->to_date)."')"));
        // } else {
        //     $result = $result->where('asl.id', '=', DB::raw("(select max(id) from accounting_stock_logs where accounting_stock_id = s.id)"));
        // }
        if (!empty($request->to_date)) {
            $result = $result->where('asl.created_at', '<', addDay($request->to_date));
        }

        if (!empty($request->contract_code)) {
            $contract_ids = FirmContract::where('code', 'like', '%'.$request->contract_code.'%')->pluck('id')->toArray();

            $result->where(function ($q) use ($contract_ids) {
                $q->whereIn('asl.contractable_id', $contract_ids)
                    ->where('asl.contractable_type', FirmContract::class);
            });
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

        if (!empty($request->product_id)) {
            $result = $result->where('p.id', $request->product_id);
        }
    }

    public static function accountingMultiWarehouseReportSearchData($request, $user = null) {
        $result = Product::fromSub(function($query) use ($request, $user) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model', DB::raw('SUM(asl.change) as total_qty')];
            $query->from('products as p')
                ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
                ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->leftJoin('product_import_detail_accountings as pidac', function ($join) {
                    $join->on('asl.objectable_id', '=', 'pidac.id')->where('asl.objectable_type', '=', ProductImportDetailAccounting::class);
                })
                ->leftJoin('product_export_detail_accounting as pedac', function ($join) {
                    $join->on('asl.objectable_id', '=', 'pedac.id')->where('asl.objectable_type', '=', ProductExportDetailAccounting::class);
                })
                ->leftJoin('beginning_accounting_stocks as bas', function ($join) {
                    $join->on('asl.objectable_id', '=', 'bas.id')->where('asl.objectable_type', '=', BeginningAccountingStock::class);
                })
                ->leftJoin('product_transfer_details as ptd', function ($join) {
                    $join->on('asl.objectable_id', '=', 'ptd.id')->where('asl.objectable_type', '=', ProductTransferDetail::class);
                })
                ->leftJoin('inventory_export_detail_acc_warehouses as iedaw', function ($join) {
                    $join->on('asl.objectable_id', '=', 'iedaw.id')->where('asl.objectable_type', '=', InventoryExportDetailAccWarehouse::class);
                })
                ->leftJoin('inventory_import_detail_acc_warehouses as iidaw', function ($join) {
                    $join->on('asl.objectable_id', '=', 'iidaw.id')->where('asl.objectable_type', '=', InventoryImportDetailAccWarehouse::class);
                });

            foreach($request->accounting_warehouses as $warehouse_id) {
                array_push($select, DB::raw('SUM(CASE WHEN s.accounting_warehouse_id = '.$warehouse_id.' THEN asl.change ELSE 0 END) as warehouse_'.$warehouse_id));
                array_push($select, DB::raw('SUM(CASE WHEN s.accounting_warehouse_id = '.$warehouse_id.' THEN (asl.change * COALESCE(pidac.import_price, pedac.export_price, bas.import_price, iidaw.import_price, iedaw.export_price, ptd.export_price)) ELSE 0 END) as warehouse_value_'.$warehouse_id));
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

    public static function accountingMultiWarehouseReportSummary($request, $user = null) {
        $select = [];
        $result = Product::from('products as p')
            ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
            ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 's.id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->leftJoin('product_import_detail_accountings as pidac', function ($join) {
                $join->on('asl.objectable_id', '=', 'pidac.id')->where('asl.objectable_type', '=', ProductImportDetailAccounting::class);
            })
            ->leftJoin('product_export_detail_accounting as pedac', function ($join) {
                $join->on('asl.objectable_id', '=', 'pedac.id')->where('asl.objectable_type', '=', ProductExportDetailAccounting::class);
            })
            ->leftJoin('beginning_accounting_stocks as bas', function ($join) {
                $join->on('asl.objectable_id', '=', 'bas.id')->where('asl.objectable_type', '=', BeginningAccountingStock::class);
            })
            ->leftJoin('product_transfer_details as ptd', function ($join) {
                $join->on('asl.objectable_id', '=', 'ptd.id')->where('asl.objectable_type', '=', ProductTransferDetail::class);
            })
            ->leftJoin('inventory_export_detail_acc_warehouses as iedaw', function ($join) {
                $join->on('asl.objectable_id', '=', 'iedaw.id')->where('asl.objectable_type', '=', InventoryExportDetailAccWarehouse::class);
            })
            ->leftJoin('inventory_import_detail_acc_warehouses as iidaw', function ($join) {
                $join->on('asl.objectable_id', '=', 'iidaw.id')->where('asl.objectable_type', '=', InventoryImportDetailAccWarehouse::class);
            });

        foreach($request->accounting_warehouses as $warehouse_id) {
            array_push($select, DB::raw('SUM(CASE WHEN s.accounting_warehouse_id = '.$warehouse_id.' THEN asl.change ELSE 0 END) as warehouse_'.$warehouse_id));
            array_push($select, DB::raw('SUM(CASE WHEN s.accounting_warehouse_id = '.$warehouse_id.' THEN (asl.change * COALESCE(pidac.import_price, pedac.export_price, bas.import_price, iidaw.import_price, iedaw.export_price, ptd.export_price)) ELSE 0 END) as warehouse_value_'.$warehouse_id));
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
                    DB::raw("SUM(CASE WHEN date(spl.created_at) <= '".subDay($request->from_date)."' THEN spl.change ELSE 0 END) as qty_before")
                ]);

            if (isset($request->type_report) && !empty($request->type_report)) {
                if (($request->type_report ?? '') == 1) {
                    $query->where('spl.objectable_type', '!=', PositionTransferDetail::class);
                }

                if (($request->type_report ?? '') == 2) {
                    $query->where('spl.objectable_type', '=', PositionTransferDetail::class);
                }
            }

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

            if (!empty($request->acc_com_warehouses)) {
                $acc_com_warehouses = $request->acc_com_warehouses;
            } else {
                $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany($request->filter['warehouses']);
                $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
            }

            $query->whereIn('spl.company_id', $acc_com_warehouses);

            // if (!empty($request->from_date)) {
            //     $query = $query->addSelect([
            //         DB::raw("SUM(CASE WHEN date(spl.created_at) <= '".subDay($request->from_date)."' THEN spl.change ELSE 0 END) as qty_before")
            //     ]);
            // } else {
            //     $query = $query->addSelect([
            //         DB::raw('MIN(spl.id) as min_id')
            //     ]);

            // }

            $query->groupBy([
                'sp.id', 'sp.product_id'
            ]);
        }, 'sub')
        // ->leftJoin('stock_position_logs as spl1', function($join) {
        //     $join->on(DB::raw('spl1.stock_position_id'), '=', 'sub.id')
        //         ->on('spl1.id', '=' ,'sub.min_id');
        // })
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
            DB::raw('SUM(sub.qty_before) as qty_before'),
        ]);

        // if (!empty($request->from_date)) {
        //     $result = $result->addSelect([
        //         DB::raw('SUM(CASE WHEN spl1.qty_after THEN spl1.qty_after ELSE 0 END) as qty_before'),
        //     ]);
        // } else {
        //     $result = $result->addSelect([
        //         DB::raw('SUM(spl1.qty_before) as qty_before'),
        //     ]);
        // }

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



        if (!empty($request->product_cates)) {
            $result = $result->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->supplier_ids)) {
            $ids = ProductSupplier::whereIn('supplier_id', $request->supplier_ids)->pluck('product_id')->toArray();
            $result = $result->whereIn('p.id', $ids);
        }

        if (!empty($request->manufacture_ids)) {
            $result = $result->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        if (!empty($request->product_id)) {
            $result = $result->where('p.id', $request->product_id);
        }

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])
            ->havingRaw('(SUM(sub.import_qty) != 0 OR SUM(sub.export_qty) != 0 OR SUM(sub.qty_before) != 0)')
            ->orderBy('p.name', 'ASC');
        return $result;
    }

    public static function accountingChangeSummaryReportSearchData($request, $user = null) {
        $result = Product::fromSub(function ($query) use ($request, $user) {
            $query->from('accounting_stocks as s')
                ->leftJoin('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 's.id')
                ->select(['s.id as id', 's.product_id as product_id',
                    DB::raw("SUM(CASE WHEN asl.change > 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.change ELSE 0 END) as import_qty"),
                    DB::raw("SUM(CASE WHEN asl.change > 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.value_after - asl.value_before ELSE 0 END) as import_value"),
                    DB::raw("SUM(CASE WHEN asl.change < 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.change ELSE 0 END) as export_qty"),
                    DB::raw("SUM(CASE WHEN asl.change < 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.value_before - asl.value_after ELSE 0 END) as export_value"),
                ]);

            if (!empty($request->accounting_warehouses)) {
                $warehouses = self::getAccountingWarehousesValid($request->accounting_warehouses);
            } else {
                $warehouses = AccountingWarehouse::getWarehousesByCurrentUser($user);
            }
            $warehouse_ids = $warehouses->pluck('id')->toArray();
            $query->whereIn('s.accounting_warehouse_id', $warehouse_ids);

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
            $join->on(DB::raw('asl1.accounting_stock_id'), '=', 'sub.id')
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



        if (!empty($request->product_cates)) {
            $result = $result->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->product_cates)) {
            $result = $result->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->product_id)) {
            $result = $result->where('p.id', $request->product_id);
        }

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])
            ->orderBy('p.name', 'ASC');

        return $result;
    }

    public static function accountingChangeSummaryReportSummary($request) {
        $result = Product::fromSub(function ($query) use ($request) {
            $query->from('accounting_stocks as s')
                ->join('accounting_stock_logs as asl', 'asl.accounting_stock_id', '=', 's.id')
                ->select(['s.id as id', 's.product_id as product_id',
                    DB::raw("SUM(CASE WHEN asl.change > 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.change ELSE 0 END) as import_qty"),
                    DB::raw("SUM(CASE WHEN asl.change > 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.value_after - asl.value_before ELSE 0 END) as import_value"),
                    DB::raw("SUM(CASE WHEN asl.change < 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.change ELSE 0 END) as export_qty"),
                    DB::raw("SUM(CASE WHEN asl.change < 0 ".($request->from_date ? "AND date(asl.created_at) >= '$request->from_date'" : "").($request->to_date ? " AND date(asl.created_at) <= '$request->to_date'" : "")." THEN asl.value_before - asl.value_after ELSE 0 END) as export_value"),
                ]);

                if (! empty($request->accounting_warehouses)) {
                    $query->whereIn('s.accounting_warehouse_id', $request->accounting_warehouses);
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
            $join->on(DB::raw('asl1.accounting_stock_id'), '=', 'sub.id')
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



        if (!empty($request->product_cates)) {
            $result = $result->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->product_id)) {
            $result = $result->where('p.id', $request->product_id);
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



        if (!empty($request->product_cates)) {
            $result = $result->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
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
                if($request->company_id) {
                    $warehouses = Warehouse::getByCompany(null, $request->company_id);
                } else {
                    $warehouses = Warehouse::getByCompany();
                }
//                $warehouses = Warehouse::getWarehousesByCurrentUser();
            }
            $warehouse_ids = $warehouses->pluck('id')->toArray();
            $position_ids = Position::query()
                ->whereHas('warehouse', function ($q) use ($warehouse_ids) {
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

        if (!empty($request->filter) && empty($request->filter['positions'])) {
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
        $sub_query = StockPosition::query()->from('stock_positions as sp')
                ->join('stock_position_logs as spl', 'spl.stock_position_id', '=', 'sp.id')
                ->select(['sp.id as id', 'sp.product_id as product_id',
                    DB::raw('SUM(CASE WHEN spl.change > 0 AND spl.objectable_type != "App\Model\Warehouse\PositionTransferDetail" THEN spl.change ELSE 0 END) as import_qty'),
                    DB::raw('SUM(CASE WHEN spl.change < 0 AND spl.objectable_type != "App\Model\Warehouse\PositionTransferDetail" THEN spl.change ELSE 0 END) as export_qty')
                ])
                ->where('sp.product_id', $request->product_id)
                ->where('spl.change', '!=', 0);

        $sub_query->whereIn('sp.position_id', $position_ids);

        if (!empty($request->from_date)) {
            $sub_query->where('spl.created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $sub_query->where('spl.created_at', '<', addDay($request->to_date));
        }

        if ($request->type_report == 1) {
            $sub_query->where('spl.objectable_type', '!=', PositionTransferDetail::class);
        } else {
            $sub_query->addSelect([
                DB::raw('SUM(CASE WHEN spl.change > 0 AND spl.objectable_type = "App\Model\Warehouse\PositionTransferDetail" THEN spl.change ELSE 0 END) as transfer_import_qty'),
                DB::raw('SUM(CASE WHEN spl.change < 0 AND spl.objectable_type = "App\Model\Warehouse\PositionTransferDetail" THEN spl.change ELSE 0 END) as transfer_export_qty')
            ]);
        }
        if (!empty($request->acc_com_warehouses)) {
            $acc_com_warehouses = $request->acc_com_warehouses;
        } else {
            if(!empty($request->filter['warehouses'])) {
                $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany([$request->filter['warehouses']]);
                $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
            } else {
                $acc_com_warehouses = [$request->company_id];
            }
        }

        $sub_query->whereIn('spl.company_id', $acc_com_warehouses);

        $sub_query->groupBy([
                'sp.id', 'sp.product_id'
            ]);
        $result = Product::query()->from('products as p')
            ->where('p.id', $request->product_id)
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->with([
                'units' => function($q) {
                    $q->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                        ->orderBy('product_units.unit_coefficient', 'ASC')
                        ->select(['product_units.*', 'units.name']);
                },
            ])
            ->leftJoinSub($sub_query, 'sub', function ($join) {
                $join->on('sub.product_id', '=', 'p.id');
            })

            ->select(['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model',
                DB::raw('SUM(sub.import_qty) as import_qty'), DB::raw('SUM(sub.export_qty) as export_qty'),
            ]);
        if ($request->type_report != 1) {
            $result = $result->addSelect([
                DB::raw('SUM(sub.transfer_import_qty) as transfer_import_qty'), DB::raw('SUM(sub.transfer_export_qty) as transfer_export_qty')
            ]);
        }

        $result = $result->groupBy(['p.id', 'p.name', 'p.code', 'b.name', 'pm.name'])->first();
        // if (!$result) {
        //     $result = new Product();
        //     $result->import_qty = 0;
        //     $result->export_qty = 0;
        //     $result->transfer_import_qty = 0;
        //     $result->transfer_export_qty = 0;
        // }
        if ($result) {
            if (!empty($request->from_date)) {
                // $before_log = StockPositionLog::fromSub(function ($query) use ($request, $position_ids) {
                    $query = StockPosition::query()->from('stock_positions as sp')
                        ->join('stock_position_logs as spl', 'spl.stock_position_id', '=', 'sp.id')
                        ->select([
                            // 'sp.id as id',
                            'sp.product_id as product_id',
                            // DB::raw('MAX(spl.id) as max_id'),
                            DB::raw('SUM(spl.change) as qty')
                            ])
                        ->where('sp.product_id', $request->product_id)
                        ->where('spl.created_at', '<', $request->from_date);

                    if ($request->type_report == 1) {
                        $query->where('spl.objectable_type', '!=', PositionTransferDetail::class);
                    }
                    $query->whereIn('sp.position_id', $position_ids);

                    if (!empty($request->acc_com_warehouses)) {
                        $acc_com_warehouses = $request->acc_com_warehouses;
                    } else {
                        if(!empty($request->filter['warehouses'])) {
                            $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany([$request->filter['warehouses']]);
                            $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
                        } else {
                            $acc_com_warehouses = [$request->company_id];
                        }
                    }
                    $query->whereIn('spl.company_id', $acc_com_warehouses);

                    $before_log = $query->groupBy([
                        'sp.product_id'
                    ])->first();
                    // dd($before_log);
                // }, 'sub');
                    // ->join('stock_position_logs as spl2', function($join) {
                    //     $join->on(DB::raw('spl2.stock_position_id'), '=', 'sub.id')
                    //         ->on('spl2.id', '=' ,'sub.max_id');
                    // })
                    // ->select([
                    //     DB::raw('SUM(spl2.qty_after) as qty'),
                    // ])
                    // ->first();

                if ($before_log) $result->qty_before = $before_log->qty;
                else $result->qty_before = 0;
            } else {
                $result->qty_before = 0;
            }

            $result->qty_after = $result->import_qty - abs($result->export_qty) + $result->qty_before;
        }

//        $warehouses = Warehouse::getByCompany();
//        $warehouse_ids = $warehouses->pluck('id')->toArray();

        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $warehouses = self::getWarehousesInvalid($request->filter['warehouses']);
        } else {
            $warehouses = Warehouse::getByCompany(null, $request->company_id);
        }

        $warehouse_ids = $warehouses->pluck('id')->toArray();

        $details = StockPositionLog::query()->from('stock_position_logs as spl')
            ->select([
                'spl.*',
                'w.code as warehouse_code',
                'p.code as position_code',
                DB::raw("COALESCE(wil.lot_number,wil1.lot_number,wil2.lot_number, wil3.lot_number, wil4.lot_number) as lot_number"),
                DB::raw("COALESCE(wis.id,wes.id,pt.id, wiex.id, wiei.id, wri.id, wre.id) as license_id"),
                DB::raw("COALESCE(wis.code,wes.code,pt.code, wiex.code, wiei.code, wri.code, wre.code) as license_code"),
                DB::raw("COALESCE(wis.note,wes.note,pt.note, wiex.note, wiei.note, wri.note, wre.note) as license_note"),
                DB::raw("COALESCE(cus.code,sup.code) as target_code"),
                DB::raw("COALESCE(cus.fullname,sup.fullname) as target_fullname"),
                DB::raw("COALESCE(em_info.code,em_info1.code,em_info2.code, em_info3.code, em_info4.code, em_info5.code, em_info6.code) as requester_code"),
                DB::raw("COALESCE(em_info.fullname,em_info1.fullname,em_info2.fullname, em_info3.fullname, em_info4.fullname, em_info5.fullname, em_info6.fullname) as requester_name"),
                DB::raw("COALESCE(dept.code,dept1.code,dept2.code, dept3.code, dept4.code, dept5.code, dept6.code) as department_code"),
            ])
            ->leftJoin('stock_positions as sp', 'spl.stock_position_id', '=', 'sp.id')
            ->leftJoin('positions as p', 'sp.position_id', '=', 'p.id')
            ->leftJoin('warehouses as w', 'p.warehouse_id', '=', 'w.id')

            ->leftJoin('warehouse_import_lot_details as wild', function ($join) {
                $join->on('wild.id', '=', 'spl.objectable_id')->where('spl.objectable_type', WarehouseImportLotDetail::class);
            })
            ->leftjoin('warehouse_import_lots as wil', 'wil.id', '=', 'wild.parent_id')
            ->leftJoin('warehouse_imports as wis', 'wis.id', '=', 'wil.parent_id')
            ->leftJoin('customers as sup', 'sup.id', '=', 'wis.supplier_id')
            ->leftjoin('employees as e', 'e.id', '=', 'wis.employee_created_request_id')
            ->leftJoin('employee_infos as em_info', 'e.employee_info_id',  '=', 'em_info.id')
            ->leftJoin('departments as dept', 'em_info.department_id' ,'=', 'dept.id')

            ->leftJoin('warehouse_export_lot_details as weld', function ($join) {
                $join->on('weld.id', '=', 'spl.objectable_id')->where('spl.objectable_type', WarehouseExportLotDetail::class);
            })
            ->leftJoin('warehouse_import_lots as wil1', 'wil1.id', '=', 'weld.import_lot_id')
            ->leftJoin('warehouse_export_lots as wel', 'wel.id', '=', 'weld.parent_id')
            ->leftJoin('warehouse_exports as wes', 'wes.id', '=', 'wel.parent_id')
            ->leftJoin('customers as cus', 'cus.id', '=', 'wes.customer_id')
            ->leftJoin('employees as e1', 'e1.id', '=', 'wes.employee_created_request_id')
            ->leftJoin('employee_infos as em_info1', 'em_info1.id', '=', 'e1.employee_info_id')
            ->leftJoin('departments as dept1', 'em_info1.department_id', '=', 'dept1.id')

            ->leftJoin('position_transfer_details as ptd', function ($join) {
                $join->on('ptd.id', '=', 'spl.objectable_id')->where('spl.objectable_type', PositionTransferDetail::class);
            })
            ->leftJoin('warehouse_import_lots as wil2', 'wil2.id', '=', 'ptd.from_lot_id')

            ->leftJoin('beginning_stocks as bs', function ($join) {
                $join->on('bs.id', '=', 'spl.objectable_id')->where('spl.objectable_type', BeginningStock::class);
            })->leftJoin('warehouse_import_lots as wil3', 'wil3.beginning_stock_id', '=', 'bs.id')
            ->leftJoin('position_transfers as pt', 'ptd.parent_id', '=', 'pt.id')
            ->leftJoin('employees as e2', 'e2.id', '=', 'pt.employee_created_request_id')
            ->leftJoin('employee_infos as em_info2', 'em_info2.id', '=', 'e2.employee_info_id')
            ->leftJoin('departments as dept2', 'em_info2.department_id', '=', 'dept2.id')

            ->leftJoin('warehouse_inventory_export_details as wiexd', function ($join) {
                $join->on('wiexd.id', '=', 'spl.objectable_id')->where('spl.objectable_type', WarehouseInventoryExportDetail::class);
            })
            ->leftJoin('warehouse_import_lots as wil4', 'wil4.id', '=', 'wiexd.import_lot_id')
            ->leftJoin('warehouse_inventory_exports as wiex', 'wiexd.parent_id', '=', 'wiex.id')
            ->leftJoin('inventory_exports as iex', 'iex.warehouse_inventory_export_id', '=', 'wiex.id')
            ->leftJoin('employees as e3', 'e3.id', '=', 'iex.employee_created_request_id')
            ->leftJoin('employee_infos as em_info3', 'em_info3.id', '=', 'e3.employee_info_id')
            ->leftJoin('departments as dept3', 'em_info3.department_id', '=', 'dept3.id')

            //
            ->leftJoin('warehouse_inventory_import_details as wieid', function ($join) {
                $join->on('wieid.id', '=', 'spl.objectable_id')->where('spl.objectable_type', WarehouseInventoryImportDetail::class);
            })
            ->leftJoin('warehouse_inventory_imports as wiei', 'wieid.parent_id', '=', 'wiei.id')
            ->leftJoin('inventory_imports as iei', 'iei.warehouse_inventory_import_id', '=', 'wiei.id')
            ->leftJoin('employees as e4', 'e4.id', '=', 'iei.employee_created_request_id')
            ->leftJoin('employee_infos as em_info4', 'em_info4.id', '=', 'e4.employee_info_id')
            ->leftJoin('departments as dept4', 'em_info4.department_id', '=', 'dept4.id')

            ->leftJoin('warehouse_reimport_lot_details as wrild', function ($join) {
                $join->on('wrild.id', '=', 'spl.objectable_id')->where('spl.objectable_type', WarehouseReImportLotDetail::class);
            })
            ->leftJoin('warehouse_reimport_lots as wril', 'wril.id', '=', 'wrild.parent_id')
            ->leftJoin('warehouse_reimports as wri', 'wri.id', '=', 'wril.parent_id')
            ->leftJoin('employees as e5', 'e5.id', '=', 'wri.employee_created_request_id')
            ->leftJoin('employee_infos as em_info5', 'em_info5.id', '=', 'e5.employee_info_id')
            ->leftJoin('departments as dept5', 'em_info5.department_id', '=', 'dept5.id')

            ->leftJoin('warehouse_reexport_lot_details as wreld', function ($join) {
                $join->on('wreld.id', '=', 'spl.objectable_id')->where('spl.objectable_type', WarehouseReExportLotDetail::class);
            })
            ->leftJoin('warehouse_reexport_lots as wrel', 'wrel.id', '=', 'wreld.parent_id')
            ->leftJoin('warehouse_reexports as wre', 'wre.id', '=', 'wrel.parent_id')
            ->leftJoin('employees as e6', 'e6.id', '=', 'wre.employee_created_request_id')
            ->leftJoin('employee_infos as em_info6', 'em_info6.id', '=', 'e6.employee_info_id')
            ->leftJoin('departments as dept6', 'em_info6.department_id', '=', 'dept6.id')

            ->where('sp.product_id', $request->product_id)
            ->whereIn('w.id', $warehouse_ids);

        if (!empty($request->acc_com_warehouses)) {
            $acc_com_warehouses = $request->acc_com_warehouses;
        } else {
            if(!empty($request->filter['warehouses'])) {
                $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany([$request->filter['warehouses']]);
                $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
            } else {
                $acc_com_warehouses = [$request->company_id];

            }
        }


        $details = $details->whereIn('spl.company_id', $acc_com_warehouses);

        if (!empty($request->filter)) {
            $details = $details->whereIn('sp.position_id', $position_ids);
        }

        if (!empty($request->from_date)) {
            $details = $details->where('spl.created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $details = $details->where('spl.created_at', '<', addDay($request->to_date));
        }

        if ($request->type_report == 1) {
            $details = $details->where('spl.objectable_type', '!=', PositionTransferDetail::class);
        }

        $details = $details->orderBy('spl.created_at', 'ASC')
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

    public static function warehouseReportDetailCount($request, $page = null) {
        return Product::fromSub(function($query) use ($request) {
            // DB::raw('GROUP_CONCAT(s.id) as stock_id')
            $select = ['s.id as stock_id', 'p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'];
            $query->from('products as p')
                ->join('stocks as s', 'p.id', '=', 's.product_id')
                ->join('stock_logs as sl', 'sl.stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');

            if (!empty($request->warehouse_id)) {
                $query->where('s.warehouse_id', $request->warehouse_id);
            }

            if (!empty($request->to_date)) {
                $query->where('sl.created_at', '<', addDay($request->to_date));
            }

            if (!empty($request->brand_ids)) {
                $query->whereIn('p.brand_id', $request->brand_ids);
            }

            if (!empty($request->product_id)) {
                $query->where('p.id', $request->product_id);
            }

            if (!empty($request->model)) {
                $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
            }

            if (!empty($request->group_ids)) {
                $query->whereIn('p.group_id', $request->group_ids);
            }

            if (!empty($request->product_types)) {
                $query->whereIn('p.product_type', $request->product_types);
            }

            if (!empty($request->product_cates)) {
                $query->whereIn('p.product_cate', $request->product_cates);
            }

            if (!empty($request->product_cates)) {
                $query = $query->where(function ($q) use ($request) {
                    foreach ($request->product_cates as $product_cate) {
                        $q->orWhereJsonContains('p.product_cate', $product_cate);
                    }
                });
            }

            if (!empty($request->manufacture_ids)) {
                $query->whereIn('p.manufacture_id', $request->manufacture_ids);
            }
            if (!empty($request->acc_warehouses)) {
                $acc_com_warehouses = $request->acc_warehouses;
            } else {
                $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany([$request->warehouse_id]);
                $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
            }

            foreach($acc_com_warehouses as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN sl.company_id = '.$acc.' THEN sl.change ELSE 0 END) as rent_' . $acc));
            }
            array_push($select, DB::raw('SUM(CASE WHEN sl.company_id in ('. implode(',', $acc_com_warehouses) .') THEN sl.change ELSE 0 END) as qty_total_c'));

            $query->groupBy([
                    'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
                ])
                ->having('qty_total_c', '!=', 0)
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->with([
            'units' => withUnits(),
        ])
        ->count();
    }
    public static function warehouseReportDetailSearchData($request, $page = null) {
        $result = Product::fromSub(function($query) use ($request) {
            // DB::raw('GROUP_CONCAT(s.id) as stock_id')
            $select = ['s.id as stock_id', 'p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'];
            $query->from('products as p')
                ->join('stocks as s', 'p.id', '=', 's.product_id')
                ->join('stock_logs as sl', 'sl.stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');

            if (!empty($request->contract_code)) {
                $contract_ids = FirmContract::where('code', 'like', '%'.$request->contract_code.'%')->pluck('id')->toArray();
                $warehouse_import_ids = WarehouseImport::whereIn('firm_contract_id', $contract_ids)->pluck('id')->toArray();
                $warehouse_import_lot_ids = WarehouseImportLot::whereIn('parent_id', $warehouse_import_ids)->pluck('id')->toArray();

                $warehouse_export_ids = WarehouseExport::whereIn('firm_contract_id', $contract_ids)->pluck('id')->toArray();
                $warehouse_export_lot_ids = WarehouseExportLot::whereIn('parent_id', $warehouse_export_ids)->pluck('id')->toArray();
                $query->where(function ($q) use ($warehouse_import_lot_ids, $warehouse_export_lot_ids) {
                    $q->where(function ($query) use ($warehouse_import_lot_ids) {
                        $query->whereIn('sl.objectable_id', $warehouse_import_lot_ids)
                            ->where('sl.objectable_type', WarehouseImportLot::class);
                    })->orWhere(function ($query) use ($warehouse_export_lot_ids) {
                        $query->whereIn('sl.objectable_id', $warehouse_export_lot_ids)
                            ->where('sl.objectable_type', WarehouseExportLot::class);
                    });
                });
            }

            if (!empty($request->warehouse_id)) {
                $query->where('s.warehouse_id', $request->warehouse_id);
            }

            if (!empty($request->to_date)) {
                $query->where('sl.created_at', '<', addDay($request->to_date));
            }

            if (!empty($request->brand_ids)) {
                $query->whereIn('p.brand_id', $request->brand_ids);
            }

            if (!empty($request->product_id)) {
                $query->where('p.id', $request->product_id);
            }

            if (!empty($request->model)) {
                $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
            }

            if (!empty($request->group_ids)) {
                $query->whereIn('p.group_id', $request->group_ids);
            }

            if (!empty($request->product_types)) {
                $query->whereIn('p.product_type', $request->product_types);
            }



            if (!empty($request->product_cates)) {
                $query = $query->where(function ($q) use ($request) {
                    foreach ($request->product_cates as $product_cate) {
                        $q->orWhereJsonContains('p.product_cate', $product_cate);
                    }
                });
            }

            if (!empty($request->manufacture_ids)) {
                $query->whereIn('p.manufacture_id', $request->manufacture_ids);
            }
            if (!empty($request->acc_warehouses)) {
                $acc_com_warehouses = $request->acc_warehouses;
            } else {
                $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany([$request->warehouse_id]);
                $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
            }

            foreach($acc_com_warehouses as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN sl.company_id = '.$acc.' THEN sl.change ELSE 0 END) as rent_' . $acc));
            }
            array_push($select, DB::raw('SUM(CASE WHEN sl.company_id in ('. implode(',', $acc_com_warehouses) .') THEN sl.change ELSE 0 END) as qty_total_c'));

            $query->groupBy([
                'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
                ])
                ->having('qty_total_c', '!=', 0)
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->with([
            'units' => withUnits(),
        ])
        ->select(['*']);

        if ($page) {
            $results = $result->paginate($request->per_page, '', 'page', $request->current_page);
        } else {
            $results = $result->get();
        }
        if ($results->count() < 1) {
            return [];
        }
        if ($page) {
            $stock_id = collect($results->toArray()['data'])->pluck('stock_id')->toArray();
            $product_id = collect($results->toArray()['data'])->pluck('id')->toArray();
        } else {
            $stock_id = collect($results->toArray())->pluck('stock_id')->toArray();
            $product_id = collect($results->toArray())->pluck('id')->toArray();
        }

        if (!empty($request->acc_warehouses)) {
            $acc_com_warehouses = $request->acc_warehouses;
        } else {
            $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany([$request->warehouse_id]);
            $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
        }
        $stock_positions = StockPosition::select(['sl.id as sl_id', 'sl.company_id as company_id', 'sl.qty_after','s.product_id as product_id', 'stock_position_id', 'sl.created_at as created_at', 's.position_id', 's.stock_id', 'sl.change as change'])
            ->from('stock_positions as s')
            ->join('stock_position_logs as sl', 's.id', '=', 'sl.stock_position_id')
            ->where('sl.created_at', '<', addDay($request->to_date))
            ->whereIn('sl.company_id', $acc_com_warehouses)
            ->whereIn('s.stock_id', $stock_id)
            ->whereIn('s.product_id', $product_id)
            ->get()
            ->toArray();
        $stock_p_ids = $stock_positions ? collect($stock_positions)->unique('stock_position_id')->pluck('stock_position_id')->toArray() : [];
        $position_companies_details = StockPositionDetailLog::select([
                'sl.qty_after as qty_after_detail',
                'warehouse_import_lots.lot_number as code',
                'warehouse_import_lots.parent_id as warehouse_import_id',
                'sl.import_lot_id',
                's.product_id',
                'sl.position_id',
                's.stock_position_id',
                's.company_id',
                'sl.change',
                'sl.created_at',
                'sl.id'
            ])
            ->from('stock_position_detail_logs as sl')
            ->join('stock_position_details as s', 's.id', '=', 'sl.stock_position_detail_id')
            ->join('warehouse_import_lots', 'warehouse_import_lots.id', '=', 's.import_lot_id')
            ->whereIn('s.stock_position_id', $stock_p_ids)
            //->where('sl.id', '=', DB::raw("(select id from stock_position_detail_logs where stock_position_detail_id = s.id and created_at < '".addDay($request->to_date)."' order by created_at desc limit 1)"))
            ->whereIn('s.product_id', $product_id);
        if (!empty($request->contract_code)) {
            $position_companies_details->join('warehouse_imports', 'warehouse_imports.id', '=', 'warehouse_import_lots.parent_id')
            ->join('firm_contracts', 'firm_contracts.id', '=', 'warehouse_imports.firm_contract_id')
            ->where('firm_contracts.code', 'like', '%'.$request->contract_code.'%');
        }
        $position_companies_details = $position_companies_details
            ->get()
            ->toArray();
        if (!$position_companies_details) {
            return [];
        }
        $co = Company::get()->pluck('code', 'id')->toArray();
        $pos = Position::get()->pluck('code', 'id')->toArray();
        $position_companies_details_collection = collect($position_companies_details);
        foreach ($results as $result) {
            $stock_detail = [];
            $k = 0;
            foreach ($acc_com_warehouses as $id) {
                $rent = 'rent_' . $id;
                if ((int) $result->$rent > 0) {
                    $w_lot =  $position_companies_details_collection
                        ->where('company_id', $id)
                        ->where('product_id', $result->id)
                        ->groupBy('import_lot_id')
                        ->toArray();
                    if (!$w_lot) {
                        continue;
                    }

                    $stock_detail[$k] = [
                        'code' => $co[$id],
                        'companies_id' => $id,
                        'qty_companies' => $result->$rent
                    ];
                    $ki = 0;
                    foreach ($w_lot as $w => $p) {
                        $lot_number = $position_companies_details_collection
                            ->where('import_lot_id', $w)
                            ->first();
                        $sortedData = collect($p)
                            ->groupBy('position_id')
                            ->map(fn($group) => $group->sortByDesc('id')->first())
                            ->values();
                        $positions = $sortedData->filter(fn($item) => (float)$item['qty_after_detail'] > 0)->values()->toArray();
                        // $positions = collect($p)
                        //     ->groupBy('position_id')
                        //     ->map(function ($items) {
                        //         $totalChange = $items->sum('qty_after_detail');
                        //         return (int) $totalChange != 0 ? $totalChange : null;
                        //     })
                        //     ->filter()
                        //     ->all();
                        if (!$positions) {
                            continue;
                        }
                        $warehouse_import_arr = [];
                        if (isset($lot_number['warehouse_import_id'])) {
                            $warehouse_import = WarehouseImport::where('warehouse_imports.id', $lot_number['warehouse_import_id'])
                                ->join('firm_contracts', 'firm_contracts.id', '=', 'warehouse_imports.firm_contract_id')
                                ->join('firm_contract_information_orders', 'firm_contract_information_orders.firm_contract_id', '=', 'firm_contracts.id')
                                ->select([
                                    'firm_contracts.id as firm_contract_id',
                                    'firm_contracts.code as contract_code',
                                    'firm_contract_information_orders.patient_name as patient_name',
                                    'firm_contract_information_orders.patient_mobile as patient_mobile',
                                    'firm_contract_information_orders.patient_order_date as patient_order_date',
                                    'firm_contract_information_orders.patient_delivery_date as patient_delivery_date'
                                ])
                                ->first();

                            if ($warehouse_import) {
                                $firm_contract = FirmContract::find($warehouse_import->firm_contract_id);
                                $warehouse_import_arr['contract_code'] = $warehouse_import->contract_code ?? '';
                                $warehouse_import_arr['contract_link'] = $firm_contract->link ?? '';
                                $warehouse_import_arr['patient_name'] = $warehouse_import->patient_name ?? '';
                                $warehouse_import_arr['patient_mobile'] = $warehouse_import->patient_mobile ?? '';
                                $warehouse_import_arr['patient_order_date'] = Carbon::parse($warehouse_import->patient_order_date)->format('d/m/Y') ?? '';
                                $warehouse_import_arr['patient_delivery_date'] = Carbon::parse($warehouse_import->patient_delivery_date)->format('d/m/Y') ?? '';
                            }
                        }
                        $stock_detail[$k]['position_companies'][$ki] = [
                            'position_code' => $lot_number['code'],
                            'position_id' => $lot_number['import_lot_id'],
                            'stock_position_id' => $lot_number['stock_position_id'],
                            'patient' => !empty($warehouse_import_arr) ? '<span><b>Khách hàng: '.$warehouse_import_arr['patient_name'].' - '.$warehouse_import_arr['patient_mobile'].'</b></span><br><span><i>Ngày đặt hàng: </i>'.$warehouse_import_arr['patient_order_date'].'</span><br><span><i>Ngày trả hàng: </i>'.$warehouse_import_arr['patient_delivery_date'].'</span>' : '',
                            'contract_code' => !empty($warehouse_import_arr) ? $warehouse_import_arr['contract_code'] : '',
                            'contract_link' => !empty($warehouse_import_arr) ? $warehouse_import_arr['contract_link'] : '',
                        ];
                        // foreach ($positions as $pid => $qty) {
                        //     $pos_ary = collect($stock_positions)->where('position_id', $pid)
                        //         ->first();
                        //     $stock_detail[$k]['position_companies'][$ki]['position_detail'][] = [
                        //         'lot_code' => $pos_ary['code'],
                        //         'qty_after' => $qty
                        //     ];
                        // }
                        foreach ($positions as $po) {
                            $stock_detail[$k]['position_companies'][$ki]['position_detail'][] = [
                                'lot_code' => $pos[$po['position_id']],
                                'qty_after' => $po['qty_after_detail']
                            ];
                        }
                        $ki++;
                    }
                    $k++;
                }
            }
            $detail = self::transformInput($stock_detail);
            $result->companies = $detail;
            $result->total_stock_qty = collect($detail)->sum('qty_companies');
        }

        return $results;
    }

    public static function transformInput($input)
    {
        $results = [];
        foreach ($input as $key => $value) {
            $detailCount = 0;
            $result = [];
            if ($value['position_companies'] ?? '') {
                foreach ($value['position_companies'] as $posKey => $position) {
                    if ($position['position_detail'] ?? '') {
                        foreach ($position['position_detail'] as $detailKey => $detail) {
                            $rowData = [
                                'code' => '',
                                'position_code' => '',
                                'lot_code' => $detail['lot_code'],
                                'qty_after' => $detail['qty_after'],
                                'contract_code' => '',
                                'contract_link' => '',
                                'patient' => '',
                                'rowpans_company' => 0,
                                'rowpans_position' => 0,
                                'rowpans_detail' => 1,
                                'qty_companies' => 0,
                                'posKey' => $posKey
                            ];

                            if ($detailKey === 0) {
                                $rowData['position_code'] = $position['position_code'];
                                $rowData['patient'] = $position['patient'];
                                $rowData['contract_code'] = $position['contract_code'];
                                $rowData['contract_link'] = $position['contract_link'];
                                $rowData['rowpans_position'] = count($position['position_detail']);
                            }

                            if ($detailKey === 0 && $posKey == 0) {
                                $rowData['code'] = $value['code'];
                                $rowData['qty_companies'] = $value['qty_companies'];
                            }

                            $result[] = $rowData;
                            $detailCount++;
                        }
                    } else {
                        $rowData = [
                            'code' => '',
                            'position_code' => $position['position_code'],
                            'lot_code' => '-',
                            'patient' => $position['patient'],
                            'contract_code' => $position['contract_code'],
                            'contract_link' => $position['contract_link'],
                            'qty_after' => 0,
                            'rowpans_company' => 0,
                            'rowpans_position' => 1,
                            'rowpans_detail' => 1,
                            'qty_companies' => 0,
                            'posKey' => 1
                        ];
                        if ($posKey == 0) {
                            $rowData['code'] = $value['code'];
                            $rowData['qty_companies'] = $value['qty_companies'];
                        }
                        $detailCount++;
                        $result[] = $rowData;
                    }
                }
            } else {
                $rowData = [
                    'code' => $value['code'],
                    'position_code' => '-',
                    'lot_code' => '-',
                    'qty_after' => '-',
                    'contract_code' => '-',
                    'contract_link' => '-',
                    'patient' => '-',
                    'rowpans_company' => 0,
                    'rowpans_position' => 1,
                    'rowpans_detail' => 1,
                    'qty_companies' => $value['qty_companies'],
                    'posKey' => 1
                ];
                $detailCount++;
                $result[] = $rowData;
            }
            // Update rowpans_company for all rows
            foreach ($result as $key => $row) {
                if ($row['code']) {
                    $result[$key]['rowpans_company'] = $detailCount;
                }
            }
            $results = array_merge($results, $result);
        }
        return $results;
    }

    public static function warehouseReportGeneralSearchData($request) {
        $result = Product::fromSub(function($query) use ($request) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'];
            $query->from('products as p')
                ->join('stocks as s', 'p.id', '=', 's.product_id')
                ->join('stock_logs as sl', 'sl.stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');
            if (!empty($request->filter)) {
                if (isset($request->filter['warehouses'])) {
                    $query->whereIn('s.warehouse_id', $request->filter['warehouses']);
                }
            }

            if (!empty($request->contract_code)) {
                $contract_ids = FirmContract::where('code', 'like', '%'.$request->contract_code.'%')->pluck('id')->toArray();
                $warehouse_import_ids = WarehouseImport::whereIn('firm_contract_id', $contract_ids)->pluck('id')->toArray();
                $warehouse_import_lot_ids = WarehouseImportLot::whereIn('parent_id', $warehouse_import_ids)->pluck('id')->toArray();

                $warehouse_export_ids = WarehouseExport::whereIn('firm_contract_id', $contract_ids)->pluck('id')->toArray();
                $warehouse_export_lot_ids = WarehouseExportLot::whereIn('parent_id', $warehouse_export_ids)->pluck('id')->toArray();
                $query->where(function ($q) use ($warehouse_import_lot_ids, $warehouse_export_lot_ids) {
                    $q->where(function ($query) use ($warehouse_import_lot_ids) {
                        $query->whereIn('sl.objectable_id', $warehouse_import_lot_ids)
                            ->where('sl.objectable_type', WarehouseImportLot::class);
                    })->orWhere(function ($query) use ($warehouse_export_lot_ids) {
                        $query->whereIn('sl.objectable_id', $warehouse_export_lot_ids)
                            ->where('sl.objectable_type', WarehouseExportLot::class);
                    });
                });
            }

            if (!empty($request->to_date)) {
                $query->where('sl.created_at', '<', addDay($request->to_date));
            }

            if (!empty($request->brand_ids)) {
                $query->whereIn('p.brand_id', $request->brand_ids);
            }

            if (!empty($request->product_id)) {
                $query->where('p.id', $request->product_id);
            }

            if (!empty($request->model)) {
                $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
            }

            if (!empty($request->group_ids)) {
                $query->whereIn('p.group_id', $request->group_ids);
            }

            if (!empty($request->product_types)) {
                $query->whereIn('p.product_type', $request->product_types);
            }


            if (!empty($request->product_cates)) {
                $query = $query->where(function ($q) use ($request) {
                    foreach ($request->product_cates as $product_cate) {
                        $q->orWhereJsonContains('p.product_cate', $product_cate);
                    }
                });
            }

            if (!empty($request->manufacture_ids)) {
                $query->whereIn('p.manufacture_id', $request->manufacture_ids);
            }

            if (!empty($request->acc_com_warehouses)) {
                $acc_com_warehouses = $request->acc_com_warehouses;
            } else {
                $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany($request->filter['warehouses']);
                $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
            }

            foreach($acc_com_warehouses as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN sl.company_id = '.$acc.' THEN sl.change ELSE 0 END) as rent_' . $acc));
            }
            array_push($select, DB::raw('SUM(CASE WHEN sl.company_id in ('. implode(',', $acc_com_warehouses) .') THEN sl.change ELSE 0 END) as qty_total_c'));

            $query->groupBy([
                    'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
                ])
                ->having('qty_total_c', '!=', 0)
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->with([
            'units' => withUnits(),
        ])
        ->select(['*']);

        return $result;
    }

    public static function stockWareshouseProductSearchData($request) {
        $result = Product::fromSub(function($query) use ($request) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'mf.name as manufacture', 'pm.name as model'];
            $query->from('products as p')
                ->join('stocks as s', 'p.id', '=', 's.product_id')
                ->join('stock_logs as sl', 'sl.stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('manufactures as mf', 'mf.id', '=', 'p.manufacture_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');
            if (!empty($request->filter)) {
                if (isset($request->filter['warehouses'])) {
                    $query->whereIn('s.warehouse_id', $request->filter['warehouses']);
                }
            }

            if (!empty($request->contract_code)) {
                $contract_ids = FirmContract::where('code', 'like', '%'.$request->contract_code.'%')->pluck('id')->toArray();
                $warehouse_import_ids = WarehouseImport::whereIn('firm_contract_id', $contract_ids)->pluck('id')->toArray();
                $warehouse_import_lot_ids = WarehouseImportLot::whereIn('parent_id', $warehouse_import_ids)->pluck('id')->toArray();

                $warehouse_export_ids = WarehouseExport::whereIn('firm_contract_id', $contract_ids)->pluck('id')->toArray();
                $warehouse_export_lot_ids = WarehouseExportLot::whereIn('parent_id', $warehouse_export_ids)->pluck('id')->toArray();
                $query->where(function ($q) use ($warehouse_import_lot_ids, $warehouse_export_lot_ids) {
                    $q->where(function ($query) use ($warehouse_import_lot_ids) {
                        $query->whereIn('sl.objectable_id', $warehouse_import_lot_ids)
                            ->where('sl.objectable_type', WarehouseImportLot::class);
                    })->orWhere(function ($query) use ($warehouse_export_lot_ids) {
                        $query->whereIn('sl.objectable_id', $warehouse_export_lot_ids)
                            ->where('sl.objectable_type', WarehouseExportLot::class);
                    });
                });
            }

            if (!empty($request->to_date)) {
                $query->where('sl.created_at', '<', addDay($request->to_date));
            }

            if (!empty($request->brand_ids)) {
                $query->whereIn('p.brand_id', $request->brand_ids);
            }

            if (!empty($request->product_id)) {
                $query->where('p.id', $request->product_id);
            }

            if (!empty($request->model)) {
                $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
            }

            if (!empty($request->group_ids)) {
                $query->whereIn('p.group_id', $request->group_ids);
            }

            if (!empty($request->product_types)) {
                $query->whereIn('p.product_type', $request->product_types);
            }

            if (!empty($request->product_cates)) {
                $query = $query->where(function ($q) use ($request) {
                    foreach ($request->product_cates as $product_cate) {
                        $q->orWhereJsonContains('p.product_cate', $product_cate);
                    }
                });
            }

            if (!empty($request->manufacture_ids)) {
                $query->whereIn('p.manufacture_id', $request->manufacture_ids);
            }

            if (!empty($request->acc_com_warehouses)) {
                $query->whereIn('sl.company_id', $request->acc_com_warehouses);
            } else {
                $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany($request->filter['warehouses']);
                $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
                if ($acc_com_warehouses) {
                    $query->whereIn('sl.company_id', $request->acc_com_warehouses);
                }
            }

            foreach($request->filter['warehouses'] ?? [] as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN s.warehouse_id = '.$acc.' THEN sl.change ELSE 0 END) as warehouse_' . $acc));
            }
            array_push($select, DB::raw('SUM(CASE WHEN s.warehouse_id in ('. implode(',', $request->filter['warehouses'] ?? []) .') THEN sl.change ELSE 0 END) as qty_total_c'));

            $query->groupBy([
                    'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
                ])
                ->having('qty_total_c', '!=', 0)
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->with([
            'units' => withUnits(),
        ])
        ->select(['*']);

        return $result;
    }

    public static function stockCompaniesSearchData($request, $promo_warehouse_ids, $acc_com_warehouses) {
        $result = Product::fromSub(function($query) use ($request, $acc_com_warehouses) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'];
            $query->from('products as p')
                ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
                ->join('accounting_warehouses as aw', 'aw.id', '=', 's.accounting_warehouse_id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->whereIn('s.accounting_warehouse_id', $acc_com_warehouses);
            // if (!empty($request->filter)) {
            //     if (isset($request->filter['warehouses'])) {
            //         $query->whereIn('s.warehouse_id', $request->filter['warehouses']);
            //     }
            // }

            if (!empty($request->brand_ids)) {
                $query->whereIn('p.brand_id', $request->brand_ids);
            }

            if (!empty($request->product_id)) {
                $query->where('p.id', $request->product_id);
            }

            if (!empty($request->model)) {
                $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
            }

            if (!empty($request->group_ids)) {
                $query->whereIn('p.group_id', $request->group_ids);
            }

            if (!empty($request->product_types)) {
                $query->whereIn('p.product_type', $request->product_types);
            }

            if (!empty($request->product_cates)) {
                $query = $query->where(function ($q) use ($request) {
                    foreach ($request->product_cates as $product_cate) {
                        $q->orWhereJsonContains('p.product_cate', $product_cate);
                    }
                });
            }

            if (!empty($request->manufacture_ids)) {
                $query->whereIn('p.manufacture_id', $request->manufacture_ids);
            }

            foreach($request->filter['warehouses'] ?? [] as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN aw.warehouse_id = ' . $acc . ' THEN s.qty ELSE 0 END) as warehouse_' . $acc));
            }
            array_push($select, DB::raw('SUM(CASE WHEN aw.warehouse_id in ('. implode(',', $request->filter['warehouses'] ?? []) .') THEN s.qty ELSE 0 END) as warehouse_stock_total'));
            $query->groupBy([
                    'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
                ])
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->with([
            'units' => withUnits(),
        ])
        ->leftJoinSub(function ($q1) use ($request, $promo_warehouse_ids) {
            $select = ['as.product_id'];
            $q1->from('accounting_stocks as as')
                ->join('accounting_warehouses as aw', 'aw.id', '=', 'as.accounting_warehouse_id')
                ->whereIn('as.accounting_warehouse_id', $promo_warehouse_ids);
            foreach($request->filter['warehouses'] ?? [] as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN aw.warehouse_id = ' . $acc . ' THEN as.qty ELSE 0 END) as warehouse_km_' . $acc));
            }
            if (!empty($request->filter)) {
                if (isset($request->filter['warehouses'])) {
                    $q1->whereIn('aw.warehouse_id', $request->filter['warehouses']);
                }
            }
            array_push($select, DB::raw('SUM(CASE WHEN aw.warehouse_id in ('. implode(',', $request->filter['warehouses'] ?? []) .') THEN as.qty ELSE 0 END) as warehouse_km_stock_total'));
            $q1->select($select)
                ->groupBy('as.product_id');
        }, 'as', function ($join) {
            $join->on('sub.id', '=', 'as.product_id');
        })
        ->leftJoinSub(function ($q2) use ($request) {
            $select = [DB::raw('hd.product_id as h_product_id')];
            $q2->from('hold_details as hd')
                ->where('hd.company_id', $request->user_company_id);
            foreach($request->filter['warehouses'] ?? [] as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN hd.warehouse_id = '.$acc.' THEN hd.qty ELSE 0 END) as hold_detail_' . $acc));
            }
            if (!empty($request->filter)) {
                if (isset($request->filter['warehouses'])) {
                    $q2->whereIn('hd.warehouse_id', $request->filter['warehouses']);
                }
            }
            array_push($select, DB::raw('SUM(CASE WHEN hd.warehouse_id in ('. implode(',', $request->filter['warehouses'] ?? []) .') THEN hd.qty ELSE 0 END) as warehouse_hold_total'));
            $q2->select($select)
                ->groupBy('hd.product_id');
        }, 'hd', function ($join) {
            $join->on('sub.id', '=', 'hd.h_product_id');
        })
        ->leftJoinSub(function ($q3) use ($request) {
            $select = [DB::raw('werd.product_id as werd_product_id')];
            $q3->from('warehouse_export_request_details as werd')
                ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
                ->where('wer.is_complete', false)
                ->where('wer.status', '!=', 3)
                ->where('wer.status', '!=', 5)
                ->where('werd.need_export', true)
                ->where('wer.company_id', $request->user_company_id);
            foreach($request->filter['warehouses'] ?? [] as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id = '.$acc.' THEN werd.export_total_qty ELSE 0 END) as wer_' . $acc));
            }
            if (!empty($request->filter)) {
                if (isset($request->filter['warehouses'])) {
                    $q3->whereIn('wer.warehouse_id', $request->filter['warehouses']);
                }
            }
            array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id in ('. implode(',', $request->filter['warehouses'] ?? []) .') THEN werd.export_total_qty ELSE 0 END) as  wer_total'));
            $q3->select($select)
                ->groupBy('werd.product_id');
        }, 'werd', function ($join) {
            $join->on('sub.id', '=', 'werd.werd_product_id');
        })
        ->leftJoinSub(function ($q4) use ($request) {
            $select = [DB::raw('werd.product_id as werd_product_id_type')];
            $q4->from('warehouse_export_request_details as werd')
                ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
                ->leftJoin('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
                ->where('wer.is_complete', false)
                ->where('wer.status', '!=', 3)
                ->where('wer.status', '!=', 5)
                ->where('werd.need_export', true)
                ->where('wer.company_id', $request->user_company_id)
                ->where('pr.type', ExportModel::XUAT_KM_HD_HANG);
            foreach($request->filter['warehouses'] ?? [] as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id = '.$acc.' THEN werd.export_total_qty ELSE 0 END) as wer_km_' . $acc));
            }
            if (!empty($request->filter)) {
                if (isset($request->filter['warehouses'])) {
                    $q4->whereIn('wer.warehouse_id', $request->filter['warehouses']);
                }
            }
            array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id in ('. implode(',', $request->filter['warehouses'] ?? []) .') THEN werd.export_total_qty ELSE 0 END) as wer_km_total'));
            $q4->select($select)
                ->groupBy('werd.product_id');
        }, 'werd_type', function ($join) {
            $join->on('sub.id', '=', 'werd_type.werd_product_id_type');
        })
        ->leftJoinSub(function ($q5) use ($request) {
            $select = [DB::raw('prd.product_id as prd_product_id')];
            $q5->from('prepick_details as prd')
                ->where('prd.company_id', $request->user_company_id);
            array_push($select, DB::raw('SUM(prd.qty) as total_prepick'));
            $q5->select($select)
                ->groupBy('prd.product_id');
        }, 'prd', function ($join) {
            $join->on('sub.id', '=', 'prd.prd_product_id');
        })
        ->leftJoinSub(function ($q6) use ($request) {
            $select = [
				'p.product_id', DB::raw('SUM(d.arriving_qty) as employee_order')
			];
            $q6->from('order_request_product_detail2 as d')
                ->join('order_request_product2 as p', 'p.id', '=', 'd.parent_id')
                ->join('order_request2 as or', 'or.id', '=', 'd.order_request2_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('or.status', OrderRequest2::DA_DUYET)
                ->where('d.status', '!=', 0)
                ->where('d.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q6->where('p.product_id', $request->product_id);
            }
            $q6->select($select)
                ->groupBy('p.product_id');
        }, 'orpd2', function ($join) {
            $join->on('sub.id', '=', 'orpd2.product_id');
        })
        ->leftJoinSub(function ($q7) use ($request) {
            $select = [
				'p.product_id',
                DB::raw('JSON_ARRAYAGG(or.id) as order_request2_ary'),
                DB::raw('SUM(p.arriving_qty) as stock_order')
			];
            $q7->from('order_request_product2 as p')
                ->join('order_request2 as or', 'or.id', '=', 'p.parent_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('p.created_at', '>', '2024-07-01 01:00:00')
                ->where('or.status', OrderRequest2::DA_DUYET)
                ->where('p.arriving_qty', '>', 0);
            if (!empty($request->product_id)) {
                $q7->where('p.product_id', $request->product_id);
            }
            $q7->select($select)
                ->groupBy('p.product_id');
        }, 'orsp2', function ($join) {
            $join->on('sub.id', '=', 'orsp2.product_id');
        })
        // ->leftJoinSub(function ($q7) use ($request) {
        //     $select = [
		// 		'd.product_id', DB::raw('SUM(d.order_company_qty * pu.unit_coefficient) as stock_order')
		// 	];
        //     $q7->from('order_summary_product2 as d')
        //         ->join('order_summary2 as os', 'os.id', '=', 'd.parent_id')
        //         ->join('product_units as pu', function($join) {
        //             $join->on('pu.product_id', '=', 'd.product_id')->on('pu.unit_id', '=', 'd.unit_id');
        //         })
        //         ->where('os.status', OrderSummary2::DA_DUYET);
        //     if (!empty($request->product_id)) {
        //         $q7->where('d.product_id', $request->product_id);
        //     }
        //     $q7->select($select)
        //         ->groupBy('d.product_id');
        // }, 'orsp2', function ($join) {
        //     $join->on('sub.id', '=', 'orsp2.product_id');
        // })
        ->leftJoinSub(function ($q8) use ($request) {
            $select = [
				'p.product_id', DB::raw('SUM(d.arriving_qty) as inland_employee_order')
			];
            $q8->from('inland_order_request_new_product_details as d')
                ->join('inland_order_request_new_products as p', 'p.id', '=', 'd.parent_id')
                ->join('inland_order_request_news as or', 'or.id', '=', 'd.inland_order_request_new_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('or.status', InlandOrderRequestNew::DA_DUYET)
                ->where('d.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q8->where('p.product_id', $request->product_id);
            }
            $q8->select($select)
                ->groupBy('p.product_id');
        }, 'iorpd2', function ($join) {
            $join->on('sub.id', '=', 'iorpd2.product_id');
        })
        ->leftJoinSub(function ($q9) use ($request) {
            $select = [
                'p.product_id',
                DB::raw('JSON_ARRAYAGG(or.id) as inland_order_request_new_ary'),
                DB::raw('SUM(p.arriving_qty) as inland_stock_order')
			];
            $q9->from('inland_order_request_new_products as p')
                ->join('inland_order_request_news as or', 'or.id', '=', 'p.parent_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('or.status', InlandOrderRequestNew::DA_DUYET)
                ->where('p.created_at', '>', '2024-07-01 01:00:00')
                ->where('p.arriving_qty', '>', 0);
            if (!empty($request->product_id)) {
                $q9->where('p.product_id', $request->product_id);
            }
            $q9->select($select)
                ->groupBy('p.product_id');
        }, 'iosp2', function ($join) {
            $join->on('sub.id', '=', 'iosp2.product_id');
        })
        ->leftJoinSub(function ($q10) use ($request) {
            $select = [
				'p.product_id',
                DB::raw('JSON_ARRAYAGG(pir.id) as product_import_request_ary'),
                DB::raw('SUM(p.qty) as product_import_employee_order')
			];
            $q10->from('product_import_request_details as p')
                ->join('product_import_requests as pir', 'pir.id', '=', 'p.parent_id')
                ->whereNotIn('pir.status', [3,2,6,5])
                ->whereNotIn('pir.type', [1,2,11,14,15])
                ->where('p.created_at', '>=', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q10->where('p.product_id', $request->product_id);
            }
            $q10->select($select)
                ->groupBy('p.product_id');
        }, 'pier', function ($join) {
            $join->on('sub.id', '=', 'pier.product_id');
        })
        ->leftJoinSub(function ($q10) use ($request) {
            $select = [
				'p.product_id', DB::raw('SUM(p.qty) as product_import_buy_employee')
			];
            $q10->from('product_import_request_details as p')
                ->join('product_import_requests as pir', 'pir.id', '=', 'p.parent_id')
                ->whereNotIn('pir.status', [3,2,6,5])
                ->where('pir.type', 2);
            if (!empty($request->product_id)) {
                $q10->where('p.product_id', $request->product_id);
            }
            $q10->select($select)
                ->groupBy('p.product_id');
        }, 'pibe', function ($join) {
            $join->on('sub.id', '=', 'pibe.product_id');
        })
        ->leftJoinSub(function ($q14) use ($request) {
            $select = [
				'wird.product_id',
                DB::raw('JSON_ARRAYAGG(wir.id) as warehouse_import_request_ary'),
                DB::raw('SUM(wird.qty) as warehouse_product_import_rd')
			];
            $q14->from('warehouse_import_request_details as wird')
                ->join('warehouse_import_requests as wir', 'wir.id', '=', 'wird.parent_id')
                ->whereNotIn('wir.status', [3,4,5])
                ->whereIn('wir.type', [10])
                ->where('wir.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q14->where('wird.product_id', $request->product_id);
            }
            $q14->select($select)
                ->groupBy('wird.product_id');
        }, 'wird', function ($join) {
            $join->on('sub.id', '=', 'wird.product_id');
        })
        ->leftJoinSub(function ($q15) use ($request) {
            $select = [
				'wil.product_id',
                DB::raw('JSON_ARRAYAGG(wi.id) as warehouse_import_ary'),
                DB::raw('SUM(wil.qty) as warehouse_product_import_r')
			];
            $q15->from('warehouse_import_lots as wil')
                ->join('warehouse_imports as wi', 'wi.id', '=', 'wil.parent_id')
                ->whereNotIn('wi.status', [3,4,1,8,5,6])
                ->whereIn('wi.type', [8])
                ->where('wi.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q15->where('wil.product_id', $request->product_id);
            }
            $q15->select($select)
                ->groupBy('wil.product_id');
        }, 'wil', function ($join) {
            $join->on('sub.id', '=', 'wil.product_id');
        })
        ->leftJoinSub(function ($q16) use ($request) {
            $select = [
				'd.product_id',
                DB::raw('JSON_ARRAYAGG(os.id) as order_summary2_ary'),
                DB::raw('SUM(d.arriving_qty) AS stock_po_arriving_qty')
			];
            $q16->from('order_summary2 as os')
                ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                ->whereIn('os.status', [1])
                ->where('d.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q16->where('d.product_id', $request->product_id);
            }
            $q16->select($select)
                ->groupBy('d.product_id');
        }, 'ponk', function ($join) {
            $join->on('sub.id', '=', 'ponk.product_id');
        })
        ->leftJoinSub(function ($q17) use ($request) {
            $select = [
				'd.product_id',
                DB::raw('JSON_ARRAYAGG(os.id) as inland_order_summary_new_ary'),
                DB::raw('SUM(d.arriving_qty) AS stock_po_tn_arriving_qty')
			];
            $q17->from('inland_order_summary_news as os')
                ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                ->where('d.created_at', '>', '2024-07-01 01:00:00')
                ->whereIn('os.status', [1]);
            if (!empty($request->product_id)) {
                $q17->where('d.product_id', $request->product_id);
            }
            $q17->select($select)
                ->groupBy('d.product_id');
        }, 'potn', function ($join) {
            $join->on('sub.id', '=', 'potn.product_id');
        });
        // ->leftJoinSub(function ($q9) use ($request) {
        //     $select = [
		// 		'd.product_id', DB::raw('SUM((d.addition - d.allocated_qty) * pu.unit_coefficient) as inland_stock_order')
		// 	];
        //     $q9->from('inland_order_summary_product2 as d')
        //         ->join('inland_order_summary2 as os', 'os.id', '=', 'd.parent_id')
        //         ->join('product_units as pu', function($join) {
        //             $join->on('pu.product_id', '=', 'd.product_id')->on('pu.unit_id', '=', 'd.unit_id');
        //         })
        //         ->where('os.status', InlandOrderSummary2::DA_DUYET);
        //     if (!empty($request->product_id)) {
        //         $q9->where('d.product_id', $request->product_id);
        //     }
        //     $q9->select($select)
        //         ->groupBy('d.product_id');
        // }, 'iosp2', function ($join) {
        //     $join->on('sub.id', '=', 'iosp2.product_id');
        // });
        $select = ['*'];
        foreach($request->filter['warehouses'] ?? [] as $acc) {
            array_push($select, DB::raw('(COALESCE(wer_' . $acc . ', 0) - COALESCE(wer_km_' . $acc . ', 0)) as wer_sale_' . $acc));
        }
        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(warehouse_stock_total, 0) -
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(warehouse_hold_total, 0) -
            COALESCE(total_prepick, 0) -
            COALESCE(wer_total, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(warehouse_stock_total, 0) -
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(warehouse_hold_total, 0) -
            COALESCE(total_prepick, 0) -
            COALESCE(wer_total, 0)
        ) END AS stock_can_sale'));
        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) END AS stock_can_export'));
        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) END AS wer_km_sale'));
        array_push($select, DB::raw('(COALESCE(employee_order, 0) +
        COALESCE(inland_employee_order, 0) +
        COALESCE(product_import_buy_employee, 0)) AS display_employee_order'));

        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(inland_stock_order, 0) +
            COALESCE(stock_order, 0) + COALESCE(product_import_employee_order, 0) + COALESCE(warehouse_product_import_rd, 0) + COALESCE(warehouse_product_import_r, 0) + COALESCE(stock_po_arriving_qty, 0) + COALESCE(stock_po_tn_arriving_qty, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(inland_stock_order, 0) +
            COALESCE(stock_order, 0) + COALESCE(product_import_employee_order, 0) + COALESCE(warehouse_product_import_rd, 0) + COALESCE(warehouse_product_import_r, 0) + COALESCE(stock_po_arriving_qty, 0) + COALESCE(stock_po_tn_arriving_qty, 0)
        ) END AS display_stock_order'));

        return $result->select($select)
            ->whereRaw('(COALESCE(warehouse_stock_total, 0) + COALESCE(warehouse_km_stock_total,0) + COALESCE(warehouse_hold_total, 0) + COALESCE(wer_total, 0) + COALESCE(total_prepick,0)) > 0');
    }

    // public static function stockCompaniesGetData($request, $company_id, $promo_warehouse_ids, $warehouseId, $acc_com_warehouses) {
    //     $result = Product::fromSub(function($query) use ($request, $warehouseId, $acc_com_warehouses) {
    //         $select = ['s.product_id as product_id',  DB::raw('SUM(s.qty) as warehouse_stock_total')];
    //         $query->from('accounting_stocks as s')
    //             ->join('accounting_warehouses as aw', 'aw.id', '=', 's.accounting_warehouse_id')
    //             ->whereIn('s.accounting_warehouse_id', $acc_com_warehouses);
    //         $query->groupBy([
    //                 's.product_id'
    //             ])
    //             ->select($select);
    //     }, 'sub')
    //     ->leftJoinSub(function ($q1) use ($request, $promo_warehouse_ids, $company_id) {
    //         $select = ['as.product_id as as_product_id', DB::raw('SUM(as.qty) as warehouse_km_stock_total')];
    //         $q1->from('accounting_stocks as as')
    //             ->join('accounting_warehouses as aw', 'aw.id', '=', 'as.accounting_warehouse_id')
    //             ->whereIn('as.accounting_warehouse_id', $promo_warehouse_ids)
    //             ->where('aw.company_id', $company_id);
    //         $q1->select($select)
    //             ->groupBy('as.product_id');
    //     }, 'as', function ($join) {
    //         $join->on('sub.product_id', '=', 'as.as_product_id');
    //     })
    //     ->leftJoinSub(function ($q2) use ($request, $company_id, $warehouseId) {
    //         $select = [DB::raw('hd.product_id as h_product_id'), DB::raw('SUM(hd.qty) as warehouse_hold_total')];
    //         $q2->from('hold_details as hd')
    //             ->where('hd.company_id', $company_id)
    //             ->whereIn('hd.warehouse_id', $warehouseId);
    //         $q2->select($select)
    //             ->groupBy('hd.product_id');
    //     }, 'hd', function ($join) {
    //         $join->on('sub.product_id', '=', 'hd.h_product_id');
    //     })
    //     ->leftJoinSub(function ($q3) use ($request, $company_id, $warehouseId) {
    //         $select = [DB::raw('werd.product_id as werd_product_id'), DB::raw('SUM(werd.export_total_qty) as wer_total')];
    //         $q3->from('warehouse_export_request_details as werd')
    //             ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
    //             ->join('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
    //             ->where('wer.is_complete', false)
    //             ->where('wer.status', '!=', 3)
    //             ->where('wer.status', '!=', 5)
    //             ->where('werd.need_export', true)
    //             ->where('wer.company_id', $company_id)
    //             ->whereIn('wer.warehouse_id', $warehouseId);
    //         $q3->select($select)
    //             ->groupBy('werd.product_id');
    //     }, 'werd', function ($join) {
    //         $join->on('sub.product_id', '=', 'werd.werd_product_id');
    //     })
    //     ->leftJoinSub(function ($q4) use ($request, $company_id, $warehouseId) {
    //         $select = [DB::raw('werd.product_id as werd_product_id_type'), DB::raw('SUM(werd.export_total_qty) as wer_km_total')];
    //         $q4->from('warehouse_export_request_details as werd')
    //             ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
    //             ->join('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
    //             ->where('wer.is_complete', false)
    //             ->where('wer.status', '!=', 3)
    //             ->where('wer.status', '!=', 5)
    //             ->where('werd.need_export', true)
    //             ->where('wer.company_id', $company_id)
    //             ->where('pr.type', ExportModel::XUAT_KM_HD_HANG)
    //             ->whereIn('wer.warehouse_id', $warehouseId);
    //         $q4->select($select)
    //             ->groupBy('werd.product_id');
    //     }, 'werd_type', function ($join) {
    //         $join->on('sub.product_id', '=', 'werd_type.werd_product_id_type');
    //     })
    //     ->leftJoinSub(function ($q5) use ($request, $company_id) {
    //         $select = [DB::raw('prd.product_id as prd_product_id'),];
    //         $q5->from('prepick_details as prd')
    //             ->where('prd.company_id', $company_id);
    //         array_push($select, DB::raw('SUM(prd.qty) as total_prepick'));
    //         $q5->select($select)
    //             ->groupBy('prd.product_id');
    //     }, 'prd', function ($join) {
    //         $join->on('sub.product_id', '=', 'prd.prd_product_id');
    //     });
    //     $select = ['product_id'];
    //     array_push($select, DB::raw('
    //     CASE WHEN (
    //         COALESCE(warehouse_stock_total, 0) -
    //         COALESCE(warehouse_km_stock_total, 0) -
    //         COALESCE(warehouse_hold_total, 0) -
    //         COALESCE(total_prepick, 0) -
    //         COALESCE(wer_total, 0)
    //     ) < 0 THEN 0
    //     ELSE (
    //         COALESCE(warehouse_stock_total, 0) -
    //         COALESCE(warehouse_km_stock_total, 0) -
    //         COALESCE(warehouse_hold_total, 0) -
    //         COALESCE(total_prepick, 0) -
    //         COALESCE(wer_total, 0)
    //     ) END AS stock_can_sale'));
    //     array_push($select, DB::raw('
    //     CASE WHEN (
    //         COALESCE(warehouse_km_stock_total, 0) -
    //         COALESCE(wer_km_total, 0)
    //     ) < 0 THEN 0
    //     ELSE (
    //         COALESCE(warehouse_km_stock_total, 0) -
    //         COALESCE(wer_km_total, 0)
    //     ) END AS stock_can_export'));
    //     return $result->select($select);
    // }

    public static function stockCompanies () {
        $ac = AccountingStock::query()->from('accounting_stocks as ast')
        ->whereNotNull('stock_id')
        ->leftJoin('product_units as pu', 'pu.product_id', '=', 'ast.product_id')
        ->leftJoin('accounting_warehouses as aw', 'aw.id', '=', 'ast.accounting_warehouse_id')
        ->where('pu.is_base', true);
        $companies = Company::query()->whereNotNull('promo_warehouse_ids')->get();
        $arr_promotion_warehouse_ids = [];
        foreach ($companies as $company) {
            $arr_promotion_warehouse_ids = array_merge($arr_promotion_warehouse_ids, $company->promo_warehouse_ids);
        }
        $promotion_warehouse_ids = implode("','", $arr_promotion_warehouse_ids);
        $ac = $ac->select(['ast.product_id', 'aw.company_id',
            DB::raw("SUM(CASE WHEN ast.accounting_warehouse_id IN ('$promotion_warehouse_ids') THEN 0 ELSE ast.qty END) as in_warehouse"),
            DB::raw("SUM(CASE WHEN ast.accounting_warehouse_id IN ('$promotion_warehouse_ids') THEN ast.qty ELSE 0 END) as in_promotion"),
        ])
        ->groupBy(['ast.product_id', 'aw.company_id']);
        $sub_result = DB::table($ac, 'sub_ast')->select([
            'sub_ast.product_id',
            'sub_ast.company_id',
            DB::raw('COALESCE(sub_ast.in_warehouse, 0) - COALESCE(sub_prepick.qty, 0) - COALESCE(sub_hold.qty, 0) - COALESCE(sub_werd.qty, 0) as in_stock'),
            DB::raw('COALESCE(sub_ast.in_promotion, 0) - COALESCE(sub_werd.promotion_qty, 0) as in_promotion_stock'),
        ])
        ->leftJoinSub(function ($q) {
            $q->from('prepick_details as pd')
            ->select([
                DB::raw('SUM(pd.qty) as qty'),
                'pd.product_id',
                'pd.company_id'
            ])
            ->groupBy('pd.product_id', 'pd.company_id');
        }, 'sub_prepick', function ($join) {
            $join->on('sub_prepick.product_id', '=', 'sub_ast.product_id')->on('sub_prepick.company_id', '=', 'sub_ast.company_id');
        })
        ->leftJoinSub(function ($q) {
            $q->from('hold_details as hd')
            ->select([
                DB::raw('SUM(hd.qty) as qty'),
                'hd.product_id',
                'hd.company_id'
            ])
            ->groupBy('hd.product_id', 'hd.company_id');
        }, 'sub_hold', function ($join) {
            $join->on('sub_hold.product_id', '=', 'sub_ast.product_id')->on('sub_hold.company_id', '=', 'sub_ast.company_id');
        })
        ->leftJoinSub(function ($q) {
            $select = [
                'werd.product_id',
                'wer.company_id',
                DB::raw('SUM(werd.export_total_qty - werd.export_prepick_qty - werd.export_hold_qty) as qty'),
                DB::raw("SUM(CASE WHEN wer.type = 15 THEN werd.export_total_qty ELSE 0 END) as promotion_qty"),
            ];
            $q->from('warehouse_export_request_details as werd')
                ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
                ->where('wer.is_complete', false)
                ->where('wer.status', '!=', 3)
                ->where('wer.status', '!=', 5)
                ->where('werd.need_export', true);
            $q->select($select)
                ->groupBy('werd.product_id', 'wer.company_id');
        }, 'sub_werd', function ($join) {
            $join->on('sub_ast.product_id', '=', 'sub_werd.product_id')->on('sub_ast.company_id', '=', 'sub_werd.company_id');
        });

        $result = DB::table($sub_result, 'result')
        ->select([
            'result.product_id',
            DB::raw('SUM(result.in_stock) as in_stock'),
            DB::raw('SUM(result.in_promotion_stock) as in_promotion_stock'),
            DB::raw('group_concat(c.code) as company_codes'),
            DB::raw('group_concat(result.in_stock) as in_stocks'),
            DB::raw('group_concat(result.in_promotion_stock) as in_promotion_stocks'),
        ])
        ->leftJoin('companies as c', 'c.id', '=', 'result.company_id')
        ->groupBy('result.product_id');



        return $result;


    }

    public static function accountingMultiWarehouseKm($request, $accounting_warehouses) {
        $result = Product::fromSub(function($query) use ($request, $accounting_warehouses) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'];
            $query->from('products as p')
                ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->whereIn('s.accounting_warehouse_id', $accounting_warehouses);

            foreach($accounting_warehouses as $acc) {
                array_push($select, DB::raw('SUM(CASE WHEN s.accounting_warehouse_id = ' . $acc . ' THEN s.qty ELSE 0 END) as qty_km_' . $acc));
            }

            if (!empty($request->brand_ids)) {
                $query->whereIn('p.brand_id', $request->brand_ids);
            }

            if (!empty($request->product_id)) {
                $query->where('p.id', $request->product_id);
            }

            if (!empty($request->model)) {
                $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
            }

            if (!empty($request->group_ids)) {
                $query->whereIn('p.group_id', $request->group_ids);
            }

            if (!empty($request->product_types)) {
                $query->whereIn('p.product_type', $request->product_types);
            }

            if (!empty($request->product_cates)) {
                $query = $query->where(function ($q) use ($request) {
                    foreach ($request->product_cates as $product_cate) {
                        $q->orWhereJsonContains('p.product_cate', $product_cate);
                    }
                });
            }

            if (!empty($request->manufacture_ids)) {
                $query->whereIn('p.manufacture_id', $request->manufacture_ids);
            }

            $query->groupBy([
                'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
            ])
            ->select($select)
            ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->select(['*'])
        ->get()
        ->toArray();

        return $result;
    }

    public static function holdDetailSend($request) {
        $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'];
        $query = HoldDetail::query()->from('hold_details as hd')
            ->join('products as p', 'p.id', '=', 'hd.product_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');

        if (!empty($request->brand_ids)) {
            $query->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->product_id)) {
            $query->where('p.id', $request->product_id);
        }

        if (!empty($request->model)) {
            $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->user_company_id)) {
            $query->where('hd.company_id', $request->user_company_id);
        }

        if (!empty($request->group_ids)) {
            $query->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $query->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->product_cates)) {
            $query = $query->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->manufacture_ids)) {
            $query->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        foreach($request->filter['warehouses'] ?? [] as $acc) {
            array_push($select, DB::raw('SUM(CASE WHEN hd.warehouse_id = '.$acc.' THEN hd.qty ELSE 0 END) as hold_detail_' . $acc));
        }
        return $query->select($select)
            ->groupBy([
                'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
            ])
            ->get()
            ->toArray();
    }


    public static function saleByProductReport($request)
    {
        $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'];
        // // Số lượng hàng hiện đang giữ
        // $total_prepick = PrepickDetail::where('product_id', $product_id)
        //     ->where('employee_id', $employee_id)
        //     ->where('customer_id', $customer_id)
        //     ->sum('qty');
        // Số lượng đang xuất hàng
        $query = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
            ->join('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
            ->join('products as p', 'p.id', '=', 'werd.product_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.need_export', true);

        if (!empty($request->brand_ids)) {
            $query->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->product_id)) {
            $query->where('p.id', $request->product_id);
        }

        if (!empty($request->model)) {
            $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->user_company_id)) {
            $query->where('wer.company_id', $request->user_company_id);
        }

        if (!empty($request->group_ids)) {
            $query->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $query->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->product_cates)) {
            $query = $query->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->manufacture_ids)) {
            $query->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        foreach($request->filter['warehouses'] ?? [] as $acc) {
            array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id = '.$acc.' THEN werd.export_prepick_qty ELSE 0 END) as wer_' . $acc));
        }

        return $query->select($select)
        ->groupBy([
            'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
        ])
        ->get()
        ->toArray();

        return true;
    }

    public static function saleByProductKmReport($request)
    {
        $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model'];
        // // Số lượng hàng hiện đang giữ
        // $total_prepick = PrepickDetail::where('product_id', $product_id)
        //     ->where('employee_id', $employee_id)
        //     ->where('customer_id', $customer_id)
        //     ->sum('qty');
        // Số lượng đang xuất hàng
        $query = WarehouseExportRequestDetail::from('warehouse_export_request_details as werd')
            ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
            ->join('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
            ->join('products as p', 'p.id', '=', 'werd.product_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->where('wer.is_complete', false)
            ->where('wer.status', '!=', 3)
            ->where('wer.status', '!=', 5)
            ->where('werd.need_export', true)
            ->where('pr.type', ExportModel::XUAT_KM_HD_HANG);

        if (!empty($request->brand_ids)) {
            $query->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->product_id)) {
            $query->where('p.id', $request->product_id);
        }

        if (!empty($request->model)) {
            $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->user_company_id)) {
            $query->where('wer.company_id', $request->user_company_id);
        }

        if (!empty($request->group_ids)) {
            $query->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $query->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->product_cates)) {
            $query = $query->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
        }

        if (!empty($request->manufacture_ids)) {
            $query->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        foreach($request->filter['warehouses'] ?? [] as $acc) {
            array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id = '.$acc.' THEN werd.export_prepick_qty ELSE 0 END) as wer_' . $acc));
        }

        return $query->select($select)
            ->groupBy([
                'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
            ])
            ->get()
            ->toArray();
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

        if (!empty($request->product_types)) {
            $result = $result->whereIn('p.product_type', $request->product_types);
        }


        if (!empty($request->product_cates)) {
            $result = $result->where(function ($q) use ($request) {
                foreach ($request->product_cates as $product_cate) {
                    $q->orWhereJsonContains('p.product_cate', $product_cate);
                }
            });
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
        RecipeProduct::where('base_product_id', $this->id)->delete();
        if ($recipe_products) {
            foreach($recipe_products as $rp) {
                $recipe = new RecipeProduct();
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
        ProductHasAccessory::where('base_product_id', $this->id)->delete();
        if ($accessories) {
            foreach($accessories as $a) {
                $accessory = new ProductHasAccessory();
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
        ProductHasInstallAccessory::where('base_product_id', $this->id)->delete();
        if ($accessories) {
            foreach($accessories as $a) {
                $accessory = new ProductHasInstallAccessory();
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
        ProductHasRepairAccessory::where('base_product_id', $this->id)->delete();
        if ($accessories) {
            foreach($accessories as $a) {
                $accessory = new ProductHasRepairAccessory();
                $accessory->base_product_id = $this->id;
                $accessory->product_id = $a['product_id'];
                $accessory->save();
            }
        }
    }

    public function syncTechAttachments($attachments) {
        ProductTechAttachment::where('product_id', $this->id)->delete();
        if ($attachments) {
            foreach($attachments as $a) {
                $attachment = new ProductTechAttachment();
                if (isset($a['id'])) $attachment->id = $a['id'];
                $attachment->product_id = $this->id;
                $attachment->attachment_type_id = $a['attachment_type_id'];
                $attachment->save();

                if (isset($a['delete_attachments'])) {
                    FileHelper::deleteFiles($a['delete_attachments'], $attachment->id, ProductTechAttachment::class);
                }

                if (isset($a['attachments'])) {
                    FileHelper::uploadFiles($a['attachments'], 'products', $attachment->id, ProductTechAttachment::class);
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

    public static function getDataForInventory($id, $warehouse_ids, $company_rentals = []) {
        $product = self::findOrFail($id);
        $stock_ids = Stock::where('product_id', $id)
            ->whereIn('warehouse_id', $warehouse_ids)
            ->where('accounting_qty', '>', 0)->pluck('id')->toArray();

        if (!count($stock_ids)) return false;
        $positions = StockPosition::whereIn('stock_id', $stock_ids)
            ->with([
                'details' => function($q) {
                    $q->with([
                        'lot' => function($q1) {
                            $q1->select(['id', 'lot_number']);
                        },
                        'company'
                    ]);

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
            ->whereHas('details' , function ($q) use ($company_rentals) {
                $q->where('qty', '>', 0);
                if (count($company_rentals) > 0) {
                    $q->whereIn('company_id', $company_rentals);
                }
            })
            ->where('qty', '>', 0)
            ->orderBy('stock_id', 'ASC')
            ->get();
        if (count($positions) == 0) return false;
        $result = [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'code' => $product->code,
            'unit_name' => $product->base_unit->name,
            'unit_id' => $product->base_unit->id,
            'product' => [
                'units' => $product->units_info
            ],
            'model_name' => $product->model->name,
            'positions' => $positions,
            'qty' => collect($positions)->sum('qty')
        ];
        return $result;
    }

    public static function getDataForAccountingInventory($id, $warehouse_ids) {
        $product = self::findOrFail($id);
        $stock_ids = Stock::where('product_id', $id)
            ->whereIn('warehouse_id', $warehouse_ids)
            ->where('accounting_qty', '>', 0)->pluck('id')->toArray();
        if (!count($stock_ids)) return false;

        $accounting_warehouses = AccountingStock::query()
        ->with(['accounting_warehouse'])
        ->where('stock_id', $stock_ids)
        ->where('qty', '>', 0)
        ->get();

        $positions = StockPosition::whereIn('stock_id', $stock_ids)
        ->with([
            'details' => function($q) {
                $q->with([
                    'lot' => function($q1) {
                        $q1->select(['id', 'lot_number']);
                    },
                    'company'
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
            'product' => [
                'units' => $product->units_info
            ],
            'model_name' => $product->model->name,
            'acc_warehouses' => $accounting_warehouses,
            'positions' => $positions,
            'qty' => collect($accounting_warehouses)->sum('qty')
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
        $data = Service::query()
                    ->join('service_has_products', 'service_has_products.service_id', 'services.id')
                    ->join('service_levels', 'service_levels.service_id', 'services.id')
                    ->join('levels', 'levels.id', 'service_levels.level_id')
                    ->where('service_has_products.product_id', '=', $product_id)
                    ->where('services.status', '!=', 0)
                    ->selectRaw(
                        'services.id as service_id,
                        services.name as service_name,
                        levels.name as level_name,
                        levels.id as level_id,
                        service_levels.base_price,
                        services.company_id'
                    )->get();

        foreach ($data as $item) {
            $coefficient_auth_company = CompanyServiceCoefficient::query()->where('service_id', $item->service_id)
            ->where('company_id', auth()->user()->info->company_id)->value('coefficient');
            $item->price = $item->base_price * $coefficient_auth_company;
        }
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
                $q->where('warehouses.company_id', auth()->user()->info->company_id);
            })
            ->orderBy('id', 'DESC')
            ->first();
        if ($lastest && $lastest->export_price > 0) return $lastest->export_price;
        return $this->units_info[0]->cost_price;
    }

    public function getLastestExportPrice($user = null) {
        if(!$user) $user = auth()->user();

        $lastest = ProductExportDetail::query()
            ->where('product_id', $this->id)
            ->whereHas('parent.warehouse', function ($q) use ($user) {
                $q->where('warehouses.company_id', $user->info->company_id);
            })
            ->orderBy('id', 'DESC')
            ->first();
        if ($lastest && $lastest->export_price > 0) return $lastest->export_price;
        return $this->units_info[0]->cost_price;
    }

    public static function checkInventory($id, $warehouse_id) {
        $exist = SelfInventoryProduct::from('self_inventory_products as ip')
            ->join('self_inventories as i', 'ip.parent_id', '=', 'i.id')
            ->join('self_inventory_has_warehouses as ihw', 'ihw.self_inventory_id', '=', 'i.id')
            ->where('ip.product_id', $id)
            ->where('ihw.warehouse_id', $warehouse_id)
            ->whereIn('i.status', [1, 2])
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
        $product = new Product();
        $product->name = $request->name;
        $product->common_name = $request->common_name;
        $product->english_name = $request->english_name;
        $product->barcode = $request->barcode;
        $product->status = 1;
        $product->product_type = $request->product_type;
        $product->model_id = $request->model_id;
        $product->code = randomString(20);
        $product->guarantee = $request->guarantee;
        $product->guarantee_type = $request->guarantee_type ?: 'thang';
        $product->brand_id = $request->brand_id;
        $product->barcode_id = $request->barcode_id;
        $product->manufacture_id = $request->manufacture_id;
        $product->origin_id = $request->origin_id;
        $product->group_id = $request->group_id;
        $product->company_id = $request->company_id;
        $product->product_attributes = $request->product_attributes;
        $product->norm = $request->norm;
        $product->tech_coefficient = $request->tech_coefficient ?? 1;
        $product->promotion = $request->promotion == 'true' ? 1 : 0;
        $product->need_environment_tax = $request->need_environment_tax == 'true' ? 1 : 0;
        $product->environment_tax_coefficient = $request->environment_tax_coefficient ? $request->environment_tax_coefficient : 1;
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
        $product->standard_accessories = $request->standard_accessories;
        $product->rate_liquidation = $request->rate_liquidation;
		$product->weight = $request->weight;
		$product->size = $request->size;
        $product->tmp_product_id = $tmp_product_id;
        $product->vat_percent = $request->vat_percent;
        $product->save();

        $product->generateCode();

        $product->suppliers()->sync($request->suppliers);
        // $product->barcodes()->sync($request->barcodes);

        $product->syncVideos($request->videos);

        $product->syncAccessories($request->accessories);
        $product->syncInstallAccessories($request->install_accessories);
		$product->syncRepairAccessories($request->repair_accessories);
        $product->syncRecipeProducts($request->recipe_products);
        $product->syncTechAttachments($request->tech_attachments);
		$product->syncCompanyCoefficients($request->company_coefficients);

        $product->groupsUse()->sync($request->group_ids_use);
        $product->productsUse()->sync($request->product_ids_use);
        $product->vehicleManufacts()->sync($request->vehicle_manufact_ids);
        $product->vehicleBrands()->sync($request->vehicle_brand_ids);
        $product->vehicleModels()->sync($request->vehicle_model_ids);
//        $product->vehicleLifes()->sync($request->vehicle_life_ids);

        if(@$request->vehicle_models) {
            $product->syncVehicleModelLife($request->vehicle_models);
        }

        $product_attributes = [];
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
                    array_push($product_attributes, $product_attribute);
                }
            }
            AttributeProduct::insert($product_attributes);
        }

        $galleries = [];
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
            ProductGallery::insert($galleries);
        }

        // upload s3
//        if($request->image) {
//            FileHelper::uploadImageProduct($request->image, 'product_images', $product->id, Product::class, 1);
//        }
//
//        if ($request->galleries) {
//            FileHelper::uploadFiles($request->galleries, 'product_images', $product->id, Product::class, 2);
//        }

        foreach($request->units as $u) {
            $unit = new ProductUnit();
            $unit->product_id = $product->id;
            $unit->unit_id = $u['unit_id'];
            $unit->unit_coefficient = $u['unit_coefficient'];
            $unit->cost_price = $u['cost_price'];
            $unit->buy_price = setDefault($u, 'buy_price');
            $unit->is_base = $u['is_base'] == 'true';
            $unit->sale_max_percent_coefficient = $u['sale_max_percent_coefficient'];
            $unit->liquidation_sale_max_percent = $u['liquidation_sale_max_percent'];
            $unit->save();
            foreach($u['prices'] as $p) {
                $price = new ProductUnitPrice();
                $price->price_type_id = $p['price_type_id'];
                $price->product_unit_id = $unit->id;
                $price->price = $p['price'];
                $price->coefficient = $p['coefficient'];
                $price->sale_max_percent = isset($p['sale_max_percent']) ? $p['sale_max_percent'] : 0;
                $price->save();

                if (isset($p['expected_prices'])) {
                    foreach($p['expected_prices'] as $e) {
                        $expected_price = new ProductExpectedPrice();
                        $expected_price->unit_price_id = $price->id;
                        $expected_price->price = $e['price'];
                        $expected_price->coefficient = $e['coefficient'];
                        $expected_price->sale_max_percent = isset($e['sale_max_percent']) ? $e['sale_max_percent'] : 0;
                        $expected_price->effect_date = $e['effect_date'];
                        $expected_price->status = 2;
                        $expected_price->save();
                    }
                }
            }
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

    public static function getAccountingWarehousesInvalid($warehouse_ids, $user = null)
    {
        return AccountingWarehouse::whereIn('id', $warehouse_ids)->get();

//        if(! $user) {
//            $user = \Auth::user();
//        }
//
//        if ($user->isRole('Tổng giám đốc')) {
//            $warehouses = AccountingWarehouse::whereIn('id', $warehouse_ids)->get();
//        } else {
//            $warehouses = AccountingWarehouse::whereIn('id', $warehouse_ids)->where('company_id', $user->info->company_id)->get();
//        }
//        return $warehouses;
    }

    public static function getAccountingWarehousesValid($warehouse_ids)
    {
        $warehouses = AccountingWarehouse::whereIn('id', $warehouse_ids)->get();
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
        $productStockService = new ProductStockService();

        return $productStockService->getStockQty($request, $user);
    }

    /**
     * @return mixed
     * trả về vehicle_life_ids của từng model theo product_id từ bảng 'product_vehicle_model_has_life'
     */
    public function getModelLifes() {
        $models = $this->vehicleModels()->with(['manufact', 'brand'])->get();
        $product = Product::query()->find($this->id);
        $models = $models->map(function ($model) use ($product) {
           $model->vehicle_life_ids = $model->vehicleLife()->where('product_id', $product->id)->pluck('life_id');
           return $model;
        });

        return $models;
    }

    /**
     * @param $vehicle_models
     * @return void
     * sync vào bảng 'product_vehicle_model_has_life'
     */
    public function syncVehicleModelLife($vehicle_models){
        VehicleModelHasLife::query()->where('product_id', $this->id)->delete();

        foreach ($vehicle_models as $vm) {
            if(@$vm['vehicle_life_ids']) {
                foreach ($vm['vehicle_life_ids'] as $life_id) {
                    $vehicle_modele_life = new VehicleModelHasLife();
                    $vehicle_modele_life->product_id = $this->id;
                    $vehicle_modele_life->model_id = $vm['id'];
                    $vehicle_modele_life->life_id = $life_id;
                    $vehicle_modele_life->save();
                }
            }

        }
    }

    public static function uploadImageS3() {

    }

    public static function stockSearchData($request) {
        $all_warehouses = Warehouse::from('warehouses as w')
            ->join('accounting_warehouses as aw', 'aw.warehouse_id', '=', 'w.id')
            ->select('w.id', 'w.code', 'aw.company_id', 'w.name')
            ->where('aw.company_id', $request->company_id)
            ->groupBy(['w.id', 'aw.company_id'])
            ->get();
        $warehouseId = [];
        foreach ($all_warehouses as $w) {
            $warehouseId[] = $w->id;
        }
        $acc_com_warehouses = AccountingWarehouse::whereIn('warehouse_id', $warehouseId)->where('company_id', $request->company_id)->pluck('id', 'name')->toArray();
        $companies = Company::find($request->company_id);
        $promo_warehouse_ids = $companies->promo_warehouse_ids;
        foreach ($promo_warehouse_ids as $k => $w) {
            if (!in_array($w, $acc_com_warehouses)) {
                unset($promo_warehouse_ids[$k]);
            }
        }
        // Lấy danh sách sản phầm không nằm trong cảnh bảo
        $warningProductIds = WarehouseWarning::pluck('product_id')->toArray();
        // Get hàng NK có PI đã được duyệt
        $rootOrderRequestId = PurchaseInvoice::from('purchase_invoices as pi')
                        ->join('purchase_invoice_products as pip', 'pip.purchase_invoice_id', '=', 'pi.id')
                        ->join('purchase_invoice_product_deliveries as pipd', 'pipd.purchase_invoice_product_id', '=', 'pip.id')
                        ->join('purchase_invoice_product_delivery_customers as pipdc', 'pipdc.pi_product_delivery_id', '=', 'pipd.id')
                        ->join('order_request2', 'order_request2.id', '=', 'pipdc.order_request2_id')
                        ->where('pi.status', '=', 1)
                        ->groupBy('order_request2.root_order_request_id')
                        ->pluck('order_request2.root_order_request_id')
                        ->toArray();
        $rootInlandOrderRequestId = InlandPurchaseInvoice::from('inland_purchase_invoices as pi')
                        ->join('inland_purchase_invoice_products as pip', 'pip.inland_purchase_invoice_id', '=', 'pi.id')
                        ->join('inland_purchase_invoice_product_deliveries as pipd', 'pipd.inland_purchase_invoice_product_id', '=', 'pip.id')
                        ->join('inland_purchase_invoice_product_delivery_customers as pipdc', 'pipdc.inland_pi_product_delivery_id', '=', 'pipd.id')
                        ->join('inland_order_request_news', 'inland_order_request_news.id', '=', 'pipdc.inland_order_request_new_id')
                        ->where('pi.status', '=', 1)
                        ->groupBy('inland_order_request_news.root_order_request_id')
                        ->pluck('inland_order_request_news.root_order_request_id')
                        ->toArray();
        $result = Product::fromSub(function ($query) use ($request) {
            $query->select('p.id as id', 'p.min_stock_qty',  'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model')
                ->from('products as p')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->where('p.status', 1);
                if (!empty($request->brand_ids)) {
                    $query->whereIn('p.brand_id', $request->brand_ids);
                }

                if (!empty($request->product_id)) {
                    $query->where('p.id', $request->product_id);
                }

                if (!empty($request->model)) {
                    $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
                }

                if (!empty($request->group_ids)) {
                    $query->whereIn('p.group_id', $request->group_ids);
                }

                if (!empty($request->product_types)) {
                    $query->whereIn('p.product_type', $request->product_types);
                }

                if (!empty($request->product_cates)) {
                    $query = $query->where(function ($q) use ($request) {
                        foreach ($request->product_cates as $product_cate) {
                            $q->orWhereJsonContains('p.product_cate', $product_cate);
                        }
                    });
                }

                if (!empty($request->manufacture_ids)) {
                    $query->whereIn('p.manufacture_id', $request->manufacture_ids);
                }
                $query->groupBy([
                    'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
                ])
                ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->with([
            'units' => withUnits(),
        ])
        ->leftJoinSub(function($query) use ($request, $warehouseId, $acc_com_warehouses) {
            $select = ['p.id as p_id'];
            $query->from('products as p')
                ->join('accounting_stocks as s', 'p.id', '=', 's.product_id')
                ->join('accounting_warehouses as aw', 'aw.id', '=', 's.accounting_warehouse_id')
                ->whereIn('s.accounting_warehouse_id', $acc_com_warehouses);

            array_push($select, DB::raw('SUM(CASE WHEN aw.warehouse_id in ('. implode(',', $warehouseId ?? []) .') THEN s.qty ELSE 0 END) as warehouse_stock_total'));

            if (!empty($request->product_id)) {
                $query->where('p.id', $request->product_id);
            }

            $query->groupBy([
                    'p.id'
                ])
                ->select($select);
        }, 'sub1', 'sub1.p_id', '=', 'sub.id')
        ->leftJoinSub(function ($q1) use ($request, $warehouseId, $promo_warehouse_ids) {
            $select = ['as.product_id'];
            $q1->from('accounting_stocks as as')
                ->join('accounting_warehouses as aw', 'aw.id', '=', 'as.accounting_warehouse_id')
                ->whereIn('as.accounting_warehouse_id', $promo_warehouse_ids)
                ->whereIn('aw.warehouse_id', $warehouseId);
            array_push($select, DB::raw('SUM(CASE WHEN aw.warehouse_id in ('. implode(',', $warehouseId) .') THEN as.qty ELSE 0 END) as warehouse_km_stock_total'));
            $q1->select($select)
                ->groupBy('as.product_id');
        }, 'as', function ($join) {
            $join->on('sub.id', '=', 'as.product_id');
        })
        ->leftJoinSub(function ($q2) use ($request, $warehouseId) {
            $select = [DB::raw('hd.product_id as h_product_id')];
            $q2->from('hold_details as hd')
                ->where('hd.company_id', $request->company_id)
                ->whereIn('hd.warehouse_id', $warehouseId);
            array_push($select, DB::raw('SUM(CASE WHEN hd.warehouse_id in ('. implode(',', $warehouseId) .') THEN hd.qty ELSE 0 END) as warehouse_hold_total'));
            $q2->select($select)
                ->groupBy('hd.product_id');
        }, 'hd', function ($join) {
            $join->on('sub.id', '=', 'hd.h_product_id');
        })
        ->leftJoinSub(function ($q3) use ($request, $warehouseId) {
            $select = [DB::raw('werd.product_id as werd_product_id')];
            $q3->from('warehouse_export_request_details as werd')
                ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
                ->join('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
                ->where('wer.is_complete', false)
                ->where('wer.status', '!=', 3)
                ->where('wer.status', '!=', 5)
                ->where('werd.need_export', true)
                ->where('wer.company_id', $request->company_id)
                ->whereIn('wer.warehouse_id', $warehouseId);

            array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id in ('. implode(',', $warehouseId) .') THEN werd.export_total_qty ELSE 0 END) as  wer_total'));
            $q3->select($select)
                ->groupBy('werd.product_id');
        }, 'werd', function ($join) {
            $join->on('sub.id', '=', 'werd.werd_product_id');
        })
        ->leftJoinSub(function ($q4) use ($request, $warehouseId) {
            $select = [DB::raw('werd.product_id as werd_product_id_type')];
            $q4->from('warehouse_export_request_details as werd')
                ->join('warehouse_export_requests as wer','werd.parent_id','=','wer.id')
                ->join('product_export_requests as pr', 'wer.product_export_request_id', '=', 'pr.id')
                ->where('wer.is_complete', false)
                ->where('wer.status', '!=', 3)
                ->where('wer.status', '!=', 5)
                ->where('werd.need_export', true)
                ->where('wer.company_id', $request->company_id)
                ->where('pr.type', ExportModel::XUAT_KM_HD_HANG)
                ->whereIn('wer.warehouse_id', $warehouseId);
            array_push($select, DB::raw('SUM(CASE WHEN wer.warehouse_id in ('. implode(',', $warehouseId) .') THEN werd.export_total_qty ELSE 0 END) as wer_km_total'));
            $q4->select($select)
                ->groupBy('werd.product_id');
        }, 'werd_type', function ($join) {
            $join->on('sub.id', '=', 'werd_type.werd_product_id_type');
        })
        ->leftJoinSub(function ($q5) use ($request) {
            $select = [DB::raw('prd.product_id as prd_product_id')];
            $q5->from('prepick_details as prd')
                ->where('prd.company_id', $request->company_id);
            array_push($select, DB::raw('SUM(prd.qty) as total_prepick'));
            $q5->select($select)
                ->groupBy('prd.product_id');
        }, 'prd', function ($join) {
            $join->on('sub.id', '=', 'prd.prd_product_id');
        })
        ->leftJoinSub(function ($q6) use ($request) {
            $select = [
				'p.product_id', DB::raw('SUM(d.arriving_qty) as employee_order')
			];
            $q6->from('order_request_product_detail2 as d')
                ->join('order_request_product2 as p', 'p.id', '=', 'd.parent_id')
                ->join('order_request2 as or', 'or.id', '=', 'd.order_request2_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('or.status', OrderRequest2::DA_DUYET)
                ->where('d.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q6->where('p.product_id', $request->product_id);
            }
            $q6->select($select)
                ->groupBy('p.product_id');
        }, 'orpd2', function ($join) {
            $join->on('sub.id', '=', 'orpd2.product_id');
        })
        ->leftJoinSub(function ($q7) use ($request) {
            $select = [
				'p.product_id',
                DB::raw('JSON_ARRAYAGG(or.id) as order_request2_ary'),
                DB::raw('SUM(p.arriving_qty) as stock_order')
			];
            $q7->from('order_request_product2 as p')
                ->join('order_request2 as or', 'or.id', '=', 'p.parent_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('or.status', OrderRequest2::DA_DUYET)
                ->where('p.created_at', '>', '2024-07-01 01:00:00')
                ->where('p.arriving_qty', '>', 0);
            if (!empty($request->product_id)) {
                $q7->where('p.product_id', $request->product_id);
            }
            $q7->select($select)
                ->groupBy('p.product_id');
        }, 'orsp2', function ($join) {
            $join->on('sub.id', '=', 'orsp2.product_id');
        })
        // ->leftJoinSub(function ($q7) use ($request) {
        //     $select = [
		// 		'd.product_id', DB::raw('SUM(d.order_company_qty * pu.unit_coefficient) as stock_order')
		// 	];
        //     $q7->from('order_summary_product2 as d')
        //         ->join('order_summary2 as os', 'os.id', '=', 'd.parent_id')
        //         ->join('product_units as pu', function($join) {
        //             $join->on('pu.product_id', '=', 'd.product_id')->on('pu.unit_id', '=', 'd.unit_id');
        //         })
        //         ->where('os.status', OrderSummary2::DA_DUYET);
        //     if (!empty($request->product_id)) {
        //         $q7->where('d.product_id', $request->product_id);
        //     }
        //     $q7->select($select)
        //         ->groupBy('d.product_id');
        // }, 'orsp2', function ($join) {
        //     $join->on('sub.id', '=', 'orsp2.product_id');
        // })
        ->leftJoinSub(function ($q8) use ($request) {
            $select = [
				'p.product_id', DB::raw('SUM(d.arriving_qty) as inland_employee_order')
			];
            $q8->from('inland_order_request_new_product_details as d')
                ->join('inland_order_request_new_products as p', 'p.id', '=', 'd.parent_id')
                ->join('inland_order_request_news as or', 'or.id', '=', 'd.inland_order_request_new_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('or.status', InlandOrderRequestNew::DA_DUYET)
                ->where('d.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q8->where('p.product_id', $request->product_id);
            }
            $q8->select($select)
                ->groupBy('p.product_id');
        }, 'iorpd2', function ($join) {
            $join->on('sub.id', '=', 'iorpd2.product_id');
        })
        ->leftJoinSub(function ($q9) use ($request) {
            $select = [
				'p.product_id',
                DB::raw('JSON_ARRAYAGG(or.id) as inland_order_request_new_ary'),
                DB::raw('SUM(p.arriving_qty) as inland_stock_order')
			];
            $q9->from('inland_order_request_new_products as p')
                ->join('inland_order_request_news as or', 'or.id', '=', 'p.parent_id')
                ->join('product_units as pu', function($join) {
                    $join->on('pu.product_id', '=', 'p.product_id')->on('pu.unit_id', '=', 'p.unit_id');
                })
                ->where('or.status', InlandOrderRequestNew::DA_DUYET)
                ->where('p.created_at', '>', '2024-07-01 01:00:00')
                ->where('p.arriving_qty', '>', 0);
            if (!empty($request->product_id)) {
                $q9->where('p.product_id', $request->product_id);
            }
            $q9->select($select)
                ->groupBy('p.product_id');
        }, 'iosp2', function ($join) {
            $join->on('sub.id', '=', 'iosp2.product_id');
        })
        ->leftJoinSub(function ($q10) use ($request) {
            $select = [
				'p.product_id',
                DB::raw('JSON_ARRAYAGG(pir.id) as product_import_request_ary'),
                DB::raw('SUM(p.qty) as product_import_employee_order')
			];
            $q10->from('product_import_request_details as p')
                ->join('product_import_requests as pir', 'pir.id', '=', 'p.parent_id')
                ->whereNotIn('pir.status', [3,2,6,5])
                ->whereNotIn('pir.type', [1,2,11,14,15])
                ->where('p.created_at', '>=', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q10->where('p.product_id', $request->product_id);
            }
            $q10->select($select)
                ->groupBy('p.product_id');
        }, 'pier', function ($join) {
            $join->on('sub.id', '=', 'pier.product_id');
        })
        ->leftJoinSub(function ($q11) use ($request, $rootOrderRequestId, $rootInlandOrderRequestId) {
            $select = [
				'rorp.product_id', DB::raw('SUM(rorp.order_company_request_qty) AS stock_total_qty'),
                DB::raw('JSON_ARRAYAGG(ror.id) as ror_id_ary')
			];
            $q11->from('root_order_request_products as rorp')
                ->join('root_order_requests as ror', 'rorp.parent_id', '=', 'ror.id')
                ->whereRaw('rorp.order_company_request_qty is not null')
                ->whereNotIn('ror.status', [1, 5])
                ->whereNotIn('ror.id', $rootOrderRequestId)
                ->whereNotIn('ror.id', $rootInlandOrderRequestId);
                // ->leftJoinSub(function ($q12) {
                //     $q12->select('order_request2.root_order_request_id')
                //         ->from('purchase_invoices as pi')
                //         ->join('purchase_invoice_products as pip', 'pip.purchase_invoice_id', '=', 'pi.id')
                //         ->join('purchase_invoice_product_deliveries as pipd', 'pipd.purchase_invoice_product_id', '=', 'pip.id')
                //         ->join('purchase_invoice_product_delivery_customers as pipdc', 'pipdc.pi_product_delivery_id', '=', 'pipd.id')
                //         ->join('order_request2', 'order_request2.id', '=', 'pipdc.order_request2_id')
                //         ->where('pi.status', '!=', 1)
                //         ->groupBy('order_request2.root_order_request_id');
                // });
            if (!empty($request->product_id)) {
                $q11->where('rorp.product_id', $request->product_id);
            }
            $q11->select($select)
                ->groupBy('rorp.product_id');
        }, 'rorp', function ($join) {
            $join->on('sub.id', '=', 'rorp.product_id');
        })
        ->leftJoinSub(function ($q12) use ($request) {
            $select = [
				'd.product_id',  DB::raw('SUM(COALESCE(d.addition, 0)) AS stock_po_nk_total_qty'),
                DB::raw('JSON_ARRAYAGG(os.id) as summary2_id_ary')
			];
            $q12->from('order_summary2 as os')
                ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                ->leftJoin('purchase_invoices as pi', 'pi.order_summary2_id', '=', 'os.id')
                ->whereNotIn('os.status', [3, 0])
                ->where(function($u) {
                    $u->where('pi.status', '!=', 1)
                        ->orWhereNull('pi.status');
                });
            if (!empty($request->product_id)) {
                $q12->where('d.product_id', $request->product_id);
            }
            $q12->select($select)
                ->groupBy('d.product_id');
        }, 'os', function ($join) {
            $join->on('sub.id', '=', 'os.product_id');
        })
        ->leftJoinSub(function ($q13) use ($request) {
            $select = [
				'd.product_id', DB::raw('SUM(COALESCE(d.addition, 0)) AS stock_po_tn_total_qty'),
                DB::raw('JSON_ARRAYAGG(os.id) as inland_summary_id_ary')
			];
            $q13->from('inland_order_summary_news as os')
                ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                ->leftJoin('inland_purchase_invoices as pi', 'pi.inland_order_summary_new_id', '=', 'os.id')
                ->whereNotIn('os.status', [3, 0])
                ->where(function($u) {
                    $u->where('pi.status', '!=', 1)
                        ->orWhereNull('pi.status');
                });
            if (!empty($request->product_id)) {
                $q13->where('d.product_id', $request->product_id);
            }
            $q13->select($select)
                ->groupBy('d.product_id');
        }, 'ios', function ($join) {
            $join->on('sub.id', '=', 'ios.product_id');
        })
        ->leftJoinSub(function ($q14) use ($request) {
            $select = [
				'wird.product_id',
                DB::raw('JSON_ARRAYAGG(wir.id) as warehouse_import_request_ary'),
                DB::raw('SUM(wird.qty) as warehouse_product_import_rd')
			];
            $q14->from('warehouse_import_request_details as wird')
                ->join('warehouse_import_requests as wir', 'wir.id', '=', 'wird.parent_id')
                ->whereNotIn('wir.status', [3,4,5])
                ->whereIn('wir.type', [10])
                ->where('wir.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q14->where('wird.product_id', $request->product_id);
            }
            $q14->select($select)
                ->groupBy('wird.product_id');
        }, 'wird', function ($join) {
            $join->on('sub.id', '=', 'wird.product_id');
        })
        ->leftJoinSub(function ($q15) use ($request) {
            $select = [
				'wil.product_id',
                DB::raw('JSON_ARRAYAGG(wi.id) as warehouse_import_ary'),
                DB::raw('SUM(wil.qty) as warehouse_product_import_r')
			];
            $q15->from('warehouse_import_lots as wil')
                ->join('warehouse_imports as wi', 'wi.id', '=', 'wil.parent_id')
                ->whereNotIn('wi.status', [3,4,1,8,5,6])
                ->whereIn('wi.type', [8])
                ->where('wi.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q15->where('wil.product_id', $request->product_id);
            }
            $q15->select($select)
                ->groupBy('wil.product_id');
        }, 'wil', function ($join) {
            $join->on('sub.id', '=', 'wil.product_id');
        })
        ->leftJoinSub(function ($q16) use ($request) {
            $select = [
				'd.product_id',
                DB::raw('JSON_ARRAYAGG(os.id) as order_summary2_ary'),
                DB::raw('SUM(d.arriving_qty) AS stock_po_arriving_qty')
			];
            $q16->from('order_summary2 as os')
                ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                ->whereIn('os.status', [1])
                ->where('d.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q16->where('d.product_id', $request->product_id);
            }
            $q16->select($select)
                ->groupBy('d.product_id');
        }, 'ponk', function ($join) {
            $join->on('sub.id', '=', 'ponk.product_id');
        })
        ->leftJoinSub(function ($q17) use ($request) {
            $select = [
				'd.product_id',
                DB::raw('JSON_ARRAYAGG(os.id) as inland_order_summary_new_ary'),
                DB::raw('SUM(d.arriving_qty) AS stock_po_tn_arriving_qty')
			];
            $q17->from('inland_order_summary_news as os')
                ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                ->whereIn('os.status', [1])
                ->where('d.created_at', '>', '2024-07-01 01:00:00');
            if (!empty($request->product_id)) {
                $q17->where('d.product_id', $request->product_id);
            }
            $q17->select($select)
                ->groupBy('d.product_id');
        }, 'potn', function ($join) {
            $join->on('sub.id', '=', 'potn.product_id');
        });
        // ->leftJoinSub(function ($q9) use ($request) {
        //     $select = [
		// 		'd.product_id', DB::raw('SUM((d.addition - d.allocated_qty) * pu.unit_coefficient) as inland_stock_order')
		// 	];
        //     $q9->from('inland_order_summary_product2 as d')
        //         ->join('inland_order_summary2 as os', 'os.id', '=', 'd.parent_id')
        //         ->join('product_units as pu', function($join) {
        //             $join->on('pu.product_id', '=', 'd.product_id')->on('pu.unit_id', '=', 'd.unit_id');
        //         })
        //         ->where('os.status', InlandOrderSummary2::DA_DUYET);
        //     if (!empty($request->product_id)) {
        //         $q9->where('d.product_id', $request->product_id);
        //     }
        //     $q9->select($select)
        //         ->groupBy('d.product_id');
        // }, 'iosp2', function ($join) {
        //     $join->on('sub.id', '=', 'iosp2.product_id');
        // });
        $select = ['*'];
        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(warehouse_stock_total, 0) -
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(warehouse_hold_total, 0) -
            COALESCE(total_prepick, 0) -
            COALESCE(wer_total, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(warehouse_stock_total, 0) -
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(warehouse_hold_total, 0) -
            COALESCE(total_prepick, 0) -
            COALESCE(wer_total, 0)
        ) END AS stock_can_sale'));
        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) END AS stock_can_export'));
        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(warehouse_km_stock_total, 0) -
            COALESCE(wer_km_total, 0)
        ) END AS wer_km_sale'));
        array_push($select, DB::raw('(COALESCE(employee_order, 0) +
        COALESCE(inland_employee_order, 0) + COALESCE(product_import_employee_order, 0)) AS display_employee_order'));
        array_push($select, DB::raw('(COALESCE(stock_po_tn_total_qty, 0) +
        COALESCE(stock_total_qty, 0) + COALESCE(stock_po_nk_total_qty, 0)) AS total_stock_qty'));

        array_push($select, DB::raw('
        CASE WHEN (
            COALESCE(inland_stock_order, 0) +
            COALESCE(stock_order, 0) + COALESCE(product_import_employee_order, 0) + COALESCE(warehouse_product_import_rd, 0) + COALESCE(warehouse_product_import_r, 0) + COALESCE(stock_po_arriving_qty, 0) + COALESCE(stock_po_tn_arriving_qty, 0)
        ) < 0 THEN 0
        ELSE (
            COALESCE(inland_stock_order, 0) +
            COALESCE(stock_order, 0) + COALESCE(product_import_employee_order, 0) + COALESCE(warehouse_product_import_rd, 0) + COALESCE(warehouse_product_import_r, 0) + COALESCE(stock_po_arriving_qty, 0) + COALESCE(stock_po_tn_arriving_qty, 0)
        ) END AS display_stock_order'));

        $result = $result->select($select)
            // ->whereRaw('(COALESCE(warehouse_stock_total, 0) + COALESCE(warehouse_km_stock_total,0) + COALESCE(warehouse_hold_total, 0) + COALESCE(wer_total, 0) + COALESCE(total_prepick,0)) > 0')
            ->whereRaw('min_stock_qty > ((CASE WHEN (
                COALESCE(warehouse_stock_total, 0) -
                COALESCE(warehouse_km_stock_total, 0) -
                COALESCE(warehouse_hold_total, 0) -
                COALESCE(total_prepick, 0) -
                COALESCE(wer_total, 0)
            ) < 0 THEN 0
            ELSE (
                COALESCE(warehouse_stock_total, 0) -
                COALESCE(warehouse_km_stock_total, 0) -
                COALESCE(warehouse_hold_total, 0) -
                COALESCE(total_prepick, 0) -
                COALESCE(wer_total, 0)
            ) END) + (COALESCE(inland_stock_order, 0) +
            COALESCE(stock_order, 0) + COALESCE(product_import_employee_order, 0)))');
        if ($request->status == 1) {
            $result = $result->whereRaw('(COALESCE(stock_po_tn_total_qty, 0) +
            COALESCE(stock_total_qty, 0) + COALESCE(stock_po_nk_total_qty, 0)) > 0');
        } else if ($request->status == 2) {
            $result = $result->whereRaw('(COALESCE(stock_po_tn_total_qty, 0) +
            COALESCE(stock_total_qty, 0) + COALESCE(stock_po_nk_total_qty, 0)) < 1');
        }
        if ($warningProductIds) {
            $result = $result->whereNotIn('sub.id', $warningProductIds);
        }
        return $result;
    }

    public static function getProductTypes() {
        $configs = Config::first();
        return $configs->product_types ? explode(',', $configs->product_types) : [];
    }
}
