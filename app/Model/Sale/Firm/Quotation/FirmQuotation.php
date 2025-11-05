<?php


namespace App\Model\Sale\Firm\Quotation;

use App\BaseModel;
use App\Employee;
use App\Helpers\FileHelper;
use App\Model\Product\Unit;
use App\Model\Sale\ComboCampaign;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerContact;
use App\Model\Sale\DeliveryPlace;
use App\Product;
use App\Services\PrintTemplate\FirmQuotationPrint;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class FirmQuotation extends BaseModel
{
    const DANG_TAO = 1;
    const DA_DUYET = 2;
    const DA_LAP_HD = 3;
    const KHONG_HIEU_LUC = 4;

    const BG_HANG = 1;
    const BG_DU_AN = 2;
    const BG_HD_NGUYEN_TAC = 3;

    const TITLE = [
        1 => 'Vật tư - Hàng hoá - Thiết bị',
        2 => 'Dự án',
        3 => 'Hợp đồng nguyên tắc'
    ];

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::DA_LAP_HD,
            'name' => 'Đã lập hợp đồng',
            'type' => 'danger'
        ],
        [
            'id' => self::KHONG_HIEU_LUC,
            'name' => 'Hết hiệu lực',
            'type' => 'danger'
        ]
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $user_info = auth()->user()->info;
            $model->company_id = $user_info->company_id;
            $model->department_id = $user_info->department_id;
            $model->part_id = $user_info->part_id;
            $model->save();
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'quotation_type',
        'customer_type',
        'customer_id',
        'customer_name',
        'customer_address',
        'customer_mobile',
        'customer_contact_id',
        'customer_contact_name',
        'customer_contact_phone',
        'price_type',
        'status',
        'footer',
        'delivery_place_id',
        'delivery_place',
        'delivery_ward',
        'total_product_cost',
        'total_product_vat',
        'total_product_after_vat',
        'total_revenue_cost',
        'total_revenue_vat',
        'total_revenue_after_vat',
        'total_other_cost',
        'total_other_vat',
        'total_other_after_vat',
        'delivery_cost',
        'delivery_vat_percent',
        'delivery_vat',
        'delivery_after_vat',
        'total_cost',
        'total_vat',
        'total_after_vat',
        'date_of_entering',
        'path_pdf',
        'customer_demand_ids',
        'note'
    ];

    public $dates = ['approved_time', 'created_at', 'updated_at'];

    /**
     * @return void
     */
    public function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $department_code = $auth->info->department->code ?? '';
        $now = Carbon::now();
        if ($this->quotation_type == self::BG_DU_AN) {
            $prefix_code = 'BGDA_' . $company_code . '_' . $department_code . '_' . $now->format('y') . '_';
        } else {
            $prefix_code = 'BGBH_' . $company_code . '_' . $department_code . '_' . $now->format('y') . '_';
        }
        $this->code = autoGenerateCode(4, $prefix_code, self::class);
    }

    /**
     * @return HasMany
     */
    public function tabs()
    {
        return $this->hasMany(FirmQuotationTab::class, 'firm_quotation_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function tabProducts()
    {
        return $this->hasMany(FirmQuotationTabProduct::class, 'firm_quotation_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(FirmQuotationGroupProduct::class, 'firm_quotation_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function groups()
    {
        return $this->hasMany(FirmQuotationGroup::class, 'firm_quotation_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function combo_campaigns()
    {
        return $this->hasMany(FirmQuotationCombo::class, 'parent_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function combo_categories()
    {
        return $this->hasMany(FirmQuotationComboCategory::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function contact()
    {
        return $this->belongsTo(CustomerContact::class, 'customer_contact_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function all_costs()
    {
        return $this->hasMany(FirmQuotationCost::class, 'firm_quotation_id', 'id');
    }

    /**
     * @return HasMany
     */
    public function costs()
    {
        return $this->hasMany(FirmQuotationCost::class, 'firm_quotation_id', 'id')->where('revenue_calculation', false);
    }

    /**
     * @return HasMany
     */
    public function revenue_costs()
    {
        return $this->hasMany(FirmQuotationCost::class, 'firm_quotation_id', 'id')->where('revenue_calculation', true);
    }

    /**
     * @return BelongsTo
     */
    public function delivery_place_root()
    {
        return $this->belongsTo(DeliveryPlace::class, 'delivery_place_id');
    }

    /**
     * @return bool
     */
    public function getHasTmpProductAttribute()
    {
        foreach ($this->products as $p) {
            if ($p->tmp_product_id) {
                return true;
            }
        }
        return false;
    }

    /**
     * @return string
     */
    public function getLinkAttribute(): string
    {
        return '<a href="' . route('firmQuotation.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    /**
     * @return bool
     */
    public function canEdit(): bool
    {
        return auth()->id() == $this->created_by && $this->status == self::DANG_TAO && !$this->has_tmp_product;
    }

    /**
     * @return bool
     */
    public function canUpdateFile(): bool
    {
        return auth()->id() == $this->created_by;
    }

    /**
     * @return bool
     */
    public function canCreateContract()
    {
        return auth()->id() == $this->created_by && $this->status == self::DA_DUYET && !$this->has_tmp_product;
    }

    /**
     * @return bool
     */
    public function canCopy()
    {
        return auth()->user()->hasAnyPermission([
            'Xem tất cả báo giá',
            'Xem báo giá công ty',
            'Xem báo giá phòng',
            'Xem báo giá bộ phận'
        ]);
    }

    /**
     * @return void
     */
    public function savePDFFile()
    {
        $service = new FirmQuotationPrint();
        $dataPrint = $service->getPrintSyntheTemplate($this, 1, false, true);
        $pdf = \App::make('dompdf.wrapper');
        $pdf = $pdf->loadView('sale.firm.quotations.partials.pdf', ['data' => $dataPrint]);

        // lưu vào folder storage
        Storage::put('public/quotation_pdf/' . $this->code . '.pdf', $pdf->output());
        $path = storage_path('app/public/quotation_pdf/' . $this->code . '.pdf');
        $file = FileHelper::getFilePDF($path);

        // đẩy lên s3
        $rsl = FileHelper::uploadFiles([$file], 'firm_quotation_pdf');

        //
        $this->path_pdf = @$rsl[0] ? @$rsl[0]['path'] : null;
        $this->save();

        // xóa file trong storage
        if (file_exists($path)) {
            unlink($path);
        }
    }

    /**
     * @param $campaigns
     * @return bool
     */
    public function validateComboCampaigns($campaigns)
    {
        if (!$campaigns) {
            return true;
        }
        foreach ($campaigns as $c) {
            if (isset($c['combo_campaign_id'])) {
                if (!ComboCampaign::checkActive($c['combo_campaign_id'], $this->customer_id, $this->created_by)) {
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * @param $campaignCategories
     * @return bool
     */
    public function validateComboCategories($campaignCategories)
    {
        if (!$campaignCategories) {
            return true;
        }
        foreach ($campaignCategories as $category) {
            if (isset($category['combo_campaigns'])) {
                $check = $this->validateComboCampaigns($category['combo_campaigns']);
                if (!$check) {
                    return $check;
                }
            }
        }
        return true;
    }

    /**
     * @param $promotions
     * @return void
     */
    public function syncPromotions($promotions)
    {
        FirmQuotationPromotion::where('firm_quotation_id', $this->id)->delete();
        if ($promotions) {
            foreach ($promotions as $promotion) {
                $product = Product::findOrFail($promotion['product_id']);
                $product_attributes = $product->attribute_product;
                $product_videos = $product->videos;
                $product_galleries = $product->product_galleries;
                $product_categories = $product->categories;
                $unit = Unit::findOrFail($promotion['unit_id']);
                $item = new FirmQuotationPromotion();
                $item->product_id = $promotion['product_id'];
                $item->product_name = $product->name;
                $item->avatar = $product->avatar;
                $item->model_name = $product->model->name;
                $item->model_id = $product->model_id;
                $item->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;
                $item->product_videos = isset($product_videos) ? json_encode($product_videos) : null;
                $item->product_galleries = isset($product_galleries) ? json_encode($product_galleries) : null;
                $item->product_categories = isset($product_categories) ? json_encode($product_categories) : null;
                $item->extend_attributes = $product->product_attributes;
                $item->standard_accessories = $product->standard_accessories;
                $item->unit_id = $unit->id;
                $item->unit_name = $unit->name;
                $item->quantity = $promotion['quantity'];
                $item->price = Product::getPriceByUnitAndType($item->product_id, $item->unit_id,
                    $this->price_type)->price;
                $item->total_amount = $item->price * $item->quantity;
                $item->sale_percent = 100;
                $item->sale_amount = $item->total_amount;
                $item->amount_after_sale = 0;
                $item->firm_quotation_id = $this->id;
                $item->product_type = $product->product_type;
                $item->serial_number = $product->serial_number;
                $item->code = $product->code;
                $item->brand_id = $product->brand_id;
                $item->manufacture_id = $product->manufacture_id;
                $item->origin_id = $product->origin_id;
                $item->brand_name = $product->brand->name;
                $item->manufacture_name = $product->manufacture->name;
                $item->origin_name = $product->origin->name;
                $item->group_id = $product->group_id;
                $item->norm = $product->norm;
                $item->guarantee = $product->guarantee;
                $item->guarantee_type = $product->guarantee_type;
                $item->unit_coefficient = Product::getUnitCoefficient($item->product_id, $item->unit_id);
                $item->sale_max_percent = Product::getPriceByUnitAndType($item->product_id, $item->unit_id,
                    $this->price_type)->sale_max_percent;
                $item->net_price = $item->price - ($item->price * $item->sale_max_percent / 100);
                $item->created_by = auth()->id();
                $item->save();
            }
        }
    }

    /**
     * @param $categories
     * @return void
     */
    public function syncComboCategories($categories)
    {

        FirmQuotationComboGroupOptionProduct::where('firm_quotation_id', $this->id)->delete();
        FirmQuotationComboGroupOption::where('firm_quotation_id', $this->id)->delete();
        FirmQuotationComboGroup::where('firm_quotation_id', $this->id)->delete();
        FirmQuotationComboProduct::where('firm_quotation_id', $this->id)->delete();
        FirmQuotationCombo::where('parent_id', $this->id)->delete();
        FirmQuotationComboCategory::where('parent_id', $this->id)->delete();
        if (!$categories) {
            return;
        }
        foreach ($categories as $category) {
            $comboCategory = new FirmQuotationComboCategory();
            $comboCategory->combo_category_id = $category['combo_category_id'];
            $comboCategory->combo_category_name = $category['combo_category_name'];
            $comboCategory->parent_id = $this->id;
            $comboCategory->save();
            $campaigns = $category['combo_campaigns'];
            foreach ($campaigns as $c) {
                $campaign = new FirmQuotationCombo();
                $campaign->parent_id = $this->id;
                $campaign->firm_quotation_combo_category_id = $comboCategory->id;
                $campaign->group_texts = $c['group_texts'];
                $campaign->type = $c['type'];
                $campaign->combo_campaign_id = $c['combo_campaign_id'];
                $campaign->save();
                if (isset($c['groups'])) {
                    $campaign->syncComboGroups($c['groups']);
                }
                if (isset($c['products'])) {
                    $campaign->syncComboProducts($c['products']);
                }
            }
            if (isset($category['gifts'])) {
                $gifts = $category['gifts'];
                foreach ($gifts as $c) {
                    $campaign = new FirmQuotationCombo();
                    $campaign->parent_id = $this->id;
                    $campaign->firm_quotation_combo_category_id = $comboCategory->id;
                    $campaign->group_texts = $c['group_texts'];
                    $campaign->combo_campaign_id = $c['combo_campaign_id'];
                    $campaign->type = $c['type'];
                    $campaign->save();
                    if (isset($c['groups'])) {
                        $campaign->syncComboGroups($c['groups']);
                    }
                    if (isset($c['products'])) {
                        $campaign->syncComboProducts($c['products']);
                    }
                }
            }
        }
    }

    /**
     * @return void
     * @throws \Exception
     */
    public function removeFromDB()
    {
        $this->products()->delete();
        $this->tabProducts()->delete();
        $this->tabs()->delete();
        $this->groups()->delete();
        $this->all_costs()->delete();
        $quotation_id = $this->id;
        FirmQuotationPromotion::where('firm_quotation_id', $quotation_id)->delete();
        FirmQuotationComboGroupOptionProduct::where('firm_quotation_id', $quotation_id)->delete();
        FirmQuotationComboGroupOption::where('firm_quotation_id', $quotation_id)->delete();
        FirmQuotationComboGroup::where('firm_quotation_id', $quotation_id)->delete();
        FirmQuotationComboProduct::where('firm_quotation_id', $quotation_id)->delete();
        FirmQuotationCombo::where('parent_id', $quotation_id)->delete();
        FirmQuotationComboCategory::where('parent_id', $quotation_id)->delete();
        $this->delete();
    }

}
