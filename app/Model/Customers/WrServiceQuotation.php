<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use App\Model\Common\Serial;
use App\Model\Product\Unit;
use App\Model\Sale\CompanyServiceCoefficient;
use App\Model\Sale\Customer;
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorCost;
use App\Model\Sale\Service;
use App\Model\Sale\ServiceLevel;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Log;
use App\Helpers\NotificationHelper;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Sale\CustomerDeputy;
use App\Model\Sale\DeliveryPlace;

class WrServiceQuotation extends BaseModel
{
    // trạng thái phiếu cctt
    const STATUS_CREATING = 1;
    const STATUS_WAITING_QUOTATION = 2;
    const STATUS_WAITING_HANDLE = 3;
    const STATUS_HAS_QUOTATION = 4;
    const STATUS_HAS_CONTRACT = 5;
    const STATUS_COMPLETED = 6;
    const STATUS_FINISHED = 7;
    const STATUS_QUOTATION_HANDLE = 8;
    const STATUS_UN_APPROVE = 9;

    // trạng thái báo giá dich vụ
    const STATUS_QUOTATION_CREATING = 1;
    const STATUS_QUOTATION_APPROVED = 2;
    const STATUS_QUOTATION_HAS_CONTRACT = 3;
    const STATUS_QUOTATION_INVALID = 4;

    // trạng thái

    const INFORMATION = 0;
    const QUOTATION = 1;

    protected $fillable = [
        'id',
        'code',
        'parent_id',
        'warranty_repair_request_id',
        'warranty_repair_handle_request_id',
        'customer_id',
        'customer_contact_id',
        'customer_address',
        'customer_mobile',
        'customer_name',
        'customer_type',
        'customer_contact_id',
        'customer_contact_name',
        'customer_contact_phones',
        'note',
        'status',
        'footer',
        'quotation_term',
        'type',
        'vat_percent',
        'vat_cost',
        'total_before_vat',
        'total_after_vat',
        'customer_account_number',
        'customer_account_name',
        'customer_bank_name',
        'customer_bank_province',
        'customer_bank_branch',
        'delivery_place',
        'delivery_place_id',
        'receiver_name',
        'receiver_address',
        'receiver_mobile',

        'vat_service_item',
        'vat_oc',
        'vat_dc',
        'vat_repair',
        'vat_maintain',
        'vat_merchandise',
        'date_of_entering'

    ];

    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_WAITING_QUOTATION,
            'name' => 'Chờ làm báo giá',
            'type' => 'warning'
        ],
        [
            'id' => self::STATUS_WAITING_HANDLE,
            'name' => 'Chờ xử lý',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_QUOTATION_HANDLE,
            'name' => 'Đang báo giá',
            'type' => 'warning'
        ],
        [
            'id' => self::STATUS_HAS_QUOTATION,
            'name' => 'Báo giá đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_HAS_CONTRACT,
            'name' => 'Đã lập hợp đồng',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_COMPLETED,
            'name' => 'Đã hoàn thành',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_FINISHED,
            'name' => 'Kết thúc',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_UN_APPROVE,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ]
    ];

    public const STATUSES_QUOTATIONS = [
        [
            'id' => self::STATUS_QUOTATION_CREATING,
            'name' => 'Đang tạo',
            'type' => 'warning'
        ],
        [
            'id' => self::STATUS_QUOTATION_APPROVED,
            'name' => 'Duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_QUOTATION_HAS_CONTRACT,
            'name' => 'Đã tạo hợp đồng',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_QUOTATION_INVALID,
            'name' => 'Hết hiệu lực',
            'type' => 'danger'
        ],
    ];

    const CHO_TAO_PHIEU_BAO_HANH = 1;
    const DA_TAO_PHIEU_BAO_HANH = 2;

    public const STATUSES_WARRANTY = [
        [
            'id' => self::CHO_TAO_PHIEU_BAO_HANH,
            'name' => 'Chờ tạo phiếu bảo hành',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_TAO_PHIEU_BAO_HANH,
            'name' => 'Đã tạo phiếu bảo hành',
            'type' => 'success'
        ],
    ];

    public const TYPES = [
        '0' => 'Bảo hành',
        '1' => 'Sửa chữa',
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->save();
        });
    }

    public function warranty_repair_handle_request()
    {
        return $this->belongsTo(WarrantyRepairHandleRequest::class, 'warranty_repair_handle_request_id', 'id');
    }

    public function warranty_repair_information_request()
    {
        return $this->belongsTo(WrServiceQuotation::class, 'parent_id', 'id');
    }

    public function warranty_repair_request()
    {
        return $this->belongsTo(WarrantyRepairRequest::class, 'warranty_repair_request_id', 'id');
    }

    public function product_warrantys()
    {
        return $this->hasMany(WrServiceQuotationProduct::class, 'wr_service_quotation_id', 'id')->where('handle_type', WrServiceQuotationProduct::WARRANTY);
    }

    public function product_repairs()
    {
        return $this->hasMany(WrServiceQuotationProduct::class, 'wr_service_quotation_id', 'id')->where('handle_type', WrServiceQuotationProduct::REPAIR);
    }

    public function extend_products()
    {
        return $this->hasMany(WrServiceQuotationExtendProduct::class, 'wr_service_quotation_id', 'id');
    }

    public function product_services()
    {
        return $this->hasMany(WrServiceQuotationProductService::class, 'wr_service_quotaion_id', 'id');
    }

    public function product_items()
    {
        return $this->hasMany(WrServiceQuotationProductItem::class, 'wr_service_quotaion_id', 'id');
    }

    public function extend_product_services()
    {
        return $this->hasMany(WrServiceQuotationExtendProductService::class, 'wr_service_quotaion_id', 'id');
    }

    public function extend_product_items()
    {
        return $this->hasMany(WrServiceQuotationExtendProductServiceItem::class, 'wr_service_quotaion_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany(WrServiceQuotationCost::class, 'wr_service_quotation_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approved_by', 'id');
    }

    public function merchandises()
    {
        return $this->hasMany(WrServiceQuotationMerchandise::class, 'wr_service_quotation_id', 'id');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function delivery_place_root()
    {
        return $this->belongsTo(DeliveryPlace::class, 'delivery_place_id');
    }

    public function generateCode()
    {
        $text = $this->type == self::INFORMATION ? 'PCCTT' : 'BGDV';
        $this->code = \Auth::user()->info->company->code . "." . $text . "." . date("Y") . generateCode(6, $this->id);
        $this->save();
    }

    public function canEdit()
    {
        if (auth()->user()->hasRole('Super Admin') && $this->type == self::INFORMATION && ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_UN_APPROVE)) return true;
        return $this->type == self::INFORMATION && $this->created_by == auth()->user()->id && ($this->status == self::STATUS_CREATING || $this->status == self::STATUS_UN_APPROVE);
    }

    public function canCopy ()
    {
        return true;
    }

    /**
     * @return bool
     */
    public function canUpdateFile(): bool
    {
        return auth()->id() == $this->created_by;
    }

    public function canEditQuotation()
    {
        if (auth()->user()->hasRole('Super Admin') && $this->type == self::QUOTATION && $this->status == self::STATUS_QUOTATION_CREATING) return true;
        return $this->type == self::QUOTATION && $this->created_by == auth()->user()->id && $this->status == self::STATUS_QUOTATION_CREATING;
    }

    public function canCreateQuotation()
    {
        $product_repair = $this->product_repairs;
        $checkHasOneDeviceError = true;
        $has_repair = false;
        if (count($product_repair) > 0 || count($this->extend_products) > 0 || count($this->merchandises) > 0 || $this->costs->sum('repair_price') > 0) $has_repair = true;

        foreach ($product_repair as $p) {
            if($p->product_device_errors()->count() > 1) {
                $checkHasOneDeviceError = false;
                break;
            }
        }

        $wr_request = $this->warranty_repair_request;
        return $has_repair && $checkHasOneDeviceError && $this->type == self::INFORMATION && $this->status == self::STATUS_WAITING_QUOTATION && $wr_request->created_by == auth()->user()->id;
    }

    public function canCreateContract()
    {
        $has_repair = false;
        if (count($this->product_repairs) > 0 || count($this->extend_products) > 0 || count($this->merchandises) > 0 || $this->costs->sum('repair_price') > 0) {
            $has_repair = true;
        }
        if (auth()->user()->hasRole('Super Admin') && $has_repair && $this->status == self::STATUS_QUOTATION_APPROVED && $this->type == self::QUOTATION) return true;

        return $this->type == self::QUOTATION && $has_repair && $this->status == self::STATUS_QUOTATION_APPROVED && $this->created_by == auth()->user()->id;
    }

    public function canCreateWarranty()
    {
        return $this->type == self::QUOTATION && $this->has_warranty == 1 && $this->status_warranty == self::CHO_TAO_PHIEU_BAO_HANH && auth()->user()->can('Tạo phiếu bảo hành');
    }

    public static function searchByFilter($request, $request_type = 'information')
    {
        $query = WrServiceQuotation::query()->with(['customer', 'warranty_repair_handle_request', 'warranty_repair_request']);
        if ($request_type == 'quotation') {
            $query->where('type', self::QUOTATION);
            if ($request->type == 'warranty') {
                $query->where('has_warranty', 1);
            }
            $permissions = [
                'is_all_company' => 'Xem báo giá dịch vụ SC - BH theo tổng công ty',
                'is_company' => 'Xem báo giá dịch vụ SC - BH theo công ty',
                'is_department' => 'Xem báo giá dịch vụ SC - BH theo phòng ban'
            ];
        } else if ($request_type == 'information') {
            $query->where('type', self::INFORMATION);
            $permissions = [
                'is_all_company' => 'Xem phiếu cung cấp thông tin theo tổng công ty',
                'is_company' => 'Xem phiếu cung cấp thông tin theo công ty',
                'is_department' => 'Xem phiếu cung cấp thông tin theo phòng ban'
            ];
        }

        if ($request->permission == 'all') {
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $query->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can($permissions['is_department'])) {
                $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
                $query->where(function ($q) use ($department_ids) {
                    $q->whereIn('department_id', $department_ids)
                        ->orWhere('created_by', auth()->user()->id);
                });
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($qu) {
                $qu->where('status', '!=', self::STATUS_CREATING)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::STATUS_CREATING);
                });
            });
        } else if ($request->permission == 'index') {
            if ($request->type == 'warranty') {
                if (auth()->user()->can('Tạo phiếu bảo hành')) {
                    $query->where('status_warranty', self::CHO_TAO_PHIEU_BAO_HANH);
                }
            } else {
                $query->where('created_by', auth()->user()->id);
            }

        } else if ($request->permission == 'waiting_create_quotation') {
            $wr_request_ids = WarrantyRepairRequest::query()->where('created_by', auth()->user()->id)->pluck('id')->toArray();
            $wr_service_quotation_ids = WrServiceQuotationProduct::query()->where('handle_type', 1)->pluck('wr_service_quotation_id')->toArray();
            $wr_service_quotation_ids = array_unique(array_merge($wr_service_quotation_ids, WrServiceQuotationExtendProduct::query()->pluck('wr_service_quotation_id')->toArray()));
            $query->where(['type' => self::INFORMATION, 'status' => self::STATUS_WAITING_QUOTATION])->whereIn('warranty_repair_request_id', $wr_request_ids)->whereIn('id', $wr_service_quotation_ids);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->wr_handle_request_code)) {
            $ids = WarrantyRepairHandleRequest::where('code', 'like', '%' . $request->wr_handle_request_code . '%')->pluck('id')->toArray();
            $query->whereIn('warranty_repair_handle_request_id', $ids);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }
        if (!empty($request->department)) {
            if ($request_type == 'quotation') {
                $query->where('department_id', $request->department);

            } elseif ($request_type == 'information') {
                $info_ids = WarrantyRepairRequest::where(function ($q) use ($request){
                    $q->whereHas('employee_create', function ($r) use ($request) {
                        $r->where('department_id', $request->department);
                    });
                })->pluck('id')->toArray();

                $query->whereIn('warranty_repair_request_id', $info_ids);
            }
        }
        if (!empty($request->part_id)) {
            $query->where('part_id', $request->part_id);
        }
        if (!empty($request->employee_id)) {
            $query->where('created_by', $request->employee_id);
        }
        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }
        if (!empty($request->product_name)) {
            $ids = WrServiceQuotationProduct::query()->where(function($obj) use ($request) {
                $obj->where('product_name', 'like', "%$request->product_name%")->orWhere(function ($que) use ($request) {
                    $que->whereHas('product', function ($q) use ($request) {
                        $q->where('code', 'like', "%$request->product_name%");
                    });
                });
            })->pluck('wr_service_quotation_id')->toArray();
            $query->whereIn('id', $ids);
        }
        if (!empty($request->requester_id)) {
            $info_ids = WarrantyRepairRequest::query()->where(function ($q) use ($request){
                $q->whereHas('employee_create', function ($r) use ($request) {
                    $r->where('id', $request->requester_id);
                });
            })->pluck('id')->toArray();

            $query->whereIn('warranty_repair_request_id', $info_ids);
        }

        if (!empty($request->status_warranty)) {
            $query->where('status_warranty', $request->status_warranty);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        if (!empty($request->service)) {
            $wr_service_quotation_product_services = WrServiceQuotationProductService::where('cost_name', 'like', '%'.$request->service.'%')->pluck('wr_service_quotation_id')->toArray();
            $wr_service_quotation_product_service_device_errors = WrServiceQuotationProductServiceDeviceError::where('cost_name', 'like', '%'.$request->service.'%')->pluck('wr_service_quotation_id')->toArray();
            $wr_service_quotation_extend_product_services = WrServiceQuotationExtendProductService::where('service_name', 'like', '%'.$request->service.'%')->pluck('wr_service_quotation_id')->toArray();
            $device_errors = DeviceError::where('name', 'like', '%'.$request->service.'%')->pluck('id')->toArray();

            $query->where(function($que) use ($wr_service_quotation_product_services, $wr_service_quotation_product_service_device_errors, $wr_service_quotation_extend_product_services, $device_errors) {
                $que->where(function($q) use ($wr_service_quotation_product_services, $wr_service_quotation_product_service_device_errors, $wr_service_quotation_extend_product_services) {
                    $q->whereIn('id', $wr_service_quotation_product_services)
                    ->orWhereIn('id', $wr_service_quotation_product_service_device_errors)
                    ->orWhereIn('id', $wr_service_quotation_extend_product_services);
                })->orWhere(function ($q) use ($device_errors) {
                    $q->whereHas('warranty_repair_handle_request', function($w) use ($device_errors) {
                        $w->whereHas('device_error_manage', function($d) use ($device_errors) {
                            $d->whereIn('device_error_id', $device_errors);
                        });
                    });
                });

            });
        }

        return $query;
    }

    public function syncProduct($products, $handle_type)
    {
        $wrServiceQuotationProductIds = WrServiceQuotationProduct::where('wr_service_quotation_id', $this->id)
            ->where('handle_type', $handle_type)->pluck('id')->toArray();
        WrServiceQuotationProductItem::whereIn('wr_service_quotation_product_id', $wrServiceQuotationProductIds)->delete();
        WrServiceQuotationProductService::whereIn('wr_service_quotation_product_id', $wrServiceQuotationProductIds)->delete();
        WrServiceQuotationProductDeviceError::whereIn('wr_service_quotation_product_id', $wrServiceQuotationProductIds)->delete();
        WrServiceQuotationProductItemDeviceError::whereIn('wr_service_quotation_product_id', $wrServiceQuotationProductIds)->delete();
        WrServiceQuotationProductServiceDeviceError::whereIn('wr_service_quotation_product_id', $wrServiceQuotationProductIds)->delete();
        WrServiceQuotationProduct::whereIn('id', $wrServiceQuotationProductIds)->delete();
        foreach ($products as $product) {
            $product['wr_service_quotation_id'] = $this->id;
            $product['handle_type'] = $handle_type;
            $wrServiceQuotationProduct = new WrServiceQuotationProduct();
            $wrServiceQuotationProduct->fill($product);

            // trường hợp thiết bị thiết bị có serials và add thêm serial mới
            if(@$product['serials'] && (isset($product['add_serial']) &&
                    ($product['add_serial'] == 'true' || $product['add_serial'] == '1') )  ) {
                $wrServiceQuotationProduct->serial = $product['serial'];
                $wrServiceQuotationProduct->serial_id = null;
            }
            // trường hợp không có serial_id và gửi serial_name lên
            else if(!@$product['serial_id'] && $product['serial']) {
                $wrServiceQuotationProduct->serial = $product['serial'];
            }
            // trường hợp thiết bị thiết bị có serials chọn serial trong danh sách
            elseif (@$product['serials'] && ((isset($product['add_serial']) &&
                        ($product['add_serial'] == 'false' || $product['add_serial'] == '0')  ) || !$product['add_serial']) && $product['serial_id']) {
                $serial = Serial::query()->find($product['serial_id']);
                $wrServiceQuotationProduct->serial_id = $serial ? $serial->id : null;
                $wrServiceQuotationProduct->serial = $serial ? $serial->serial : $product['serial'];
            }

            // add_serial (thể hiện trường hợp thiết bị có serials nhưng họ nhập thêm)
            if(@$product['add_serial']) {
                $product['add_serial'] = ($product['add_serial'] == 'true' || $product['add_serial'] == '1')  ? 1 : 0;
            }

            $wrServiceQuotationProduct->add_serial = $product['add_serial'];
            ///
            $wrServiceQuotationProduct->save();

            $wrServiceQuotationProductDeviceErrror = new WrServiceQuotationProductDeviceError();
            $wrServiceQuotationProductDeviceErrror->wr_service_quotation_id = $this->id;
            $wrServiceQuotationProductDeviceErrror->wr_service_quotation_product_id = $wrServiceQuotationProduct->id;
            $wrServiceQuotationProductDeviceErrror->device_error_name = $product['device_error_name'] ?? '';
            $wrServiceQuotationProductDeviceErrror->device_error_id = $product['device_error_id'];
            $wrServiceQuotationProductDeviceErrror->engineering_work = $product['engineering_work'] ?? '';
            $wrServiceQuotationProductDeviceErrror->sell_engineering_work = $product['sell_engineering_work'] ?? '';
            $wrServiceQuotationProductDeviceErrror->save();

            if (!empty($product['products'])) {
                $items = $product['products'];
                foreach ($items as $item) {
                    $item['wr_service_quotation_product_id'] = $wrServiceQuotationProduct->id;
                    $item['wr_service_quotation_id'] = $this->id;
                    $wrServiceQuotationProductItem = new WrServiceQuotationProductItem();
                    $wrServiceQuotationProductItem->fill($item);
                    $wrServiceQuotationProductItem->save();
                }
            }

            if (!empty($product['services'])) {
                $services = $product['services'];
                foreach ($services as $service) {
                    $service['wr_service_quotation_product_id'] = $wrServiceQuotationProduct->id;
                    $service['wr_service_quotation_id'] = $this->id;
                    $wrServiceQuotationProductService = new WrServiceQuotationProductService();
                    $wrServiceQuotationProductService->fill($service);
                    $wrServiceQuotationProductService->save();
                }
            }
        }
    }

    public function syncProductDelete($handle_type)
    {
        $wrServiceQuotationProductIds = WrServiceQuotationProduct::where('wr_service_quotation_id', $this->id)
            ->where('handle_type', $handle_type)->pluck('id')->toArray();
        WrServiceQuotationProductItem::whereIn('wr_service_quotation_product_id', $wrServiceQuotationProductIds)->delete();
        WrServiceQuotationProductService::whereIn('wr_service_quotation_product_id', $wrServiceQuotationProductIds)->delete();
        WrServiceQuotationProduct::whereIn('id', $wrServiceQuotationProductIds)->delete();
    }

    public function syncExtendProductDelete()
    {
        $wrServiceQuotationExtendProductIds = WrServiceQuotationExtendProduct::where('wr_service_quotation_id', $this->id)->pluck('id')->toArray();
        $wrServiceQuotationExtendProductServiceIds = WrServiceQuotationExtendProductService::whereIn('wr_service_quotation_extend_product_id', $wrServiceQuotationExtendProductIds)->pluck('id')->toArray();
        WrServiceQuotationExtendProductServiceItem::whereIn('wr_service_quotation_extend_product_service_id', $wrServiceQuotationExtendProductServiceIds)->delete();
        WrServiceQuotationExtendProductService::whereIn('id', $wrServiceQuotationExtendProductServiceIds)->delete();
        WrServiceQuotationExtendProduct::whereIn('id', $wrServiceQuotationExtendProductIds)->delete();
    }

    public function syncExtendProducts($extend_products)
    {
        $wrServiceQuotationExtendProductIds = WrServiceQuotationExtendProduct::where('wr_service_quotation_id', $this->id)->pluck('id')->toArray();
        $wrServiceQuotationExtendProductServiceIds = WrServiceQuotationExtendProductService::whereIn('wr_service_quotation_extend_product_id', $wrServiceQuotationExtendProductIds)->pluck('id')->toArray();
        WrServiceQuotationExtendProductServiceItem::whereIn('wr_service_quotation_extend_product_service_id', $wrServiceQuotationExtendProductServiceIds)->delete();
        WrServiceQuotationExtendProductService::whereIn('id', $wrServiceQuotationExtendProductServiceIds)->delete();
        WrServiceQuotationExtendProduct::whereIn('id', $wrServiceQuotationExtendProductIds)->delete();
        foreach ($extend_products as $extend_product) {
            $extend_product['wr_service_quotation_id'] = $this->id;
            $wrServiceQuotationExtendProduct = new WrServiceQuotationExtendProduct();
            $wrServiceQuotationExtendProduct->fill($extend_product);
            if ($extend_product['add_serial'] == 'true' || $extend_product['add_serial'] == '1') {
                $wrServiceQuotationExtendProduct->add_serial = 1;
            } else {
                $wrServiceQuotationExtendProduct->add_serial = 0;
            }

            // trường hợp thiết bị thiết bị có serials và add thêm serial mới
            if(@$extend_product['serials'] && (isset($extend_product['add_serial']) && ($extend_product['add_serial'] == 'true' || $extend_product['add_serial'] == '1') )  ) {
                $wrServiceQuotationExtendProduct->serial = $extend_product['serial'];
                $wrServiceQuotationExtendProduct->serial_id = null;
            }
            // trường hợp thiết bị thiết bị có serials chọn serial trong danh sách
            elseif (@$extend_product['serials'] && ( (isset($extend_product['add_serial'])
                        && ($extend_product['add_serial'] == 'false' || $extend_product['add_serial'] == '0')  ) || !$extend_product['add_serial'] ) ) {
                $serial = Serial::query()->find($extend_product['serial_id']);
                $wrServiceQuotationExtendProduct->serial_id = $serial ? $serial->id : null;
                $wrServiceQuotationExtendProduct->serial = $serial ? $serial->serial : $extend_product['serial'];

            } // trường hợp không có serial_id và gửi serial_name lên
            else if(!@$extend_product['serial_id'] && $extend_product['serial']) {
                $wrServiceQuotationExtendProduct->serial = $extend_product['serial'];
            }

            $wrServiceQuotationExtendProduct->save();

            if (!empty($extend_product['services'])) {
                $services = $extend_product['services'];
                foreach ($services as $service) {
                    $service['wr_service_quotation_extend_product_id'] = $wrServiceQuotationExtendProduct->id;
                    $service['wr_service_quotation_id'] = $this->id;
                    $wrServiceQuotationExtendProductService = new WrServiceQuotationExtendProductService();
                    $wrServiceQuotationExtendProductService->fill($service);
                    $wrServiceQuotationExtendProductService->save();
                    if (!empty($service['products'])) {
                        $items = $service['products'];
                        foreach ($items as $item) {
                            $item['wr_service_quotation_extend_product_service_id'] = $wrServiceQuotationExtendProductService->id;
                            $item['wr_service_quotation_id'] = $this->id;
                            $wrServiceQuotationExtendProductServiceItem = new WrServiceQuotationExtendProductServiceItem();
                            $wrServiceQuotationExtendProductServiceItem->fill($item);
                            $wrServiceQuotationExtendProductServiceItem->save();
                        }
                    }
                }
            }
        }
    }

    public function syncCosts($costs)
    {
        WrServiceQuotationCost::where('wr_service_quotation_id', $this->id)->delete();
        foreach ($costs as $cost) {
            $cost['warranty_price'] = isset($cost['warranty_price'])  ?  $cost['warranty_price'] : 0;
            $cost['free_price'] = isset($cost['free_price']) ? $cost['free_price'] : 0;
            $cost['wr_service_quotation_id'] = $this->id;
            $wrServiceQuotationCost = new WrServiceQuotationCost();
            $wrServiceQuotationCost->fill($cost);
            $wrServiceQuotationCost->save();
        }
    }

    public function syncMerchandise($merchandises)
    {
        WrServiceQuotationMerchandise::query()->where('wr_service_quotation_id', $this->id)->delete();
        foreach ($merchandises as $merchandise) {
            $merchandise['wr_service_quotation_id'] = $this->id;
            $object = new WrServiceQuotationMerchandise();
            $object->fill($merchandise);
            $object->save();
        }
    }

    public function syncMerchandiseDelete($merchandises)
    {
        WrServiceQuotationMerchandise::query()->where('wr_service_quotation_id', $this->id)->delete();
    }

    // public static function getForEdit($id)
    // {
    //     $wrServiceQuotation = WrServiceQuotation::query()->with(['customer'])->find($id);
    //     $wrServiceQuotation['customer']['contact'] = [
    //         'fullname' => $wrServiceQuotation->customer_contact_name,
    //         'id' => $wrServiceQuotation->customer_contact_id,
    //     ];
    //     $wrServiceQuotation['product_repairs'] = self::getProducts($id, WrServiceQuotationProduct::REPAIR);
    //     $wrServiceQuotation['product_warrantys'] = self::getProducts($id, WrServiceQuotationProduct::WARRANTY);
    //     $result_products = WrServiceQuotationExtendProduct::query()->with(['product.model'])->where('wr_service_quotation_id', $id)->get();
    //     for ($i = 0; $i < count($result_products); $i++) {
    //         $result_products[$i]['services'] = WrServiceQuotationExtendProductService::where('wr_service_quotation_extend_product_id', $result_products[$i]->id)->get();
    //         for ($j = 0; $j < count($result_products[$i]['services']); $j++) {
    //             $products = WrServiceQuotationExtendProductServiceItem::query()->where('wr_service_quotation_extend_product_service_id', $result_products[$i]['services'][$j]->id)->get();
    //             for ($k = 0; $k < count($products); $k++) {
    //                 $product = Product::findOrFail($products[$k]->product_id);
    //                 $products[$k] = array_merge($products[$k]->toArray(), $product->data);
    //             }
    //             $result_products[$i]['services'][$j]['products'] = $products;
    //         }
    //     }
    //     $otherCost = WrServiceQuotationCost::where('wr_service_quotation_id', $id)->get();
    //     $result = [
    //         'warranty_repair_request' => $wrServiceQuotation,
    //         'result_products' => $result_products,
    //         'otherCost' => $otherCost,
    //     ];
    //     return $result;
    // }

    public static function getForShow($id) {
        $wrServiceQuotation = WrServiceQuotation::query()
        ->with([
            'delivery_place_root',
            'warranty_repair_handle_request',
            'warranty_repair_request',
            'warranty_repair_information_request',
            'customer' => function ($q) {
                $q->with([
                    'customer_groups',
                    'bank_province',
                    'deputies',
                    'customer_vehicle_manufacts',
                    'delivery_places' => function ($p) {
                        $p->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                    }
                ]);
            },
            'product_repairs' => function ($q) {
                $q->with([
                    'device_error',
                    'product',
                    'choose_services',
                    'choose_product_items.product.model',
                    'product_device_errors.device_error'
                ]);
            },
            'product_warrantys' => function ($q) {
                $q->with([
                    'device_error',
                    'product',
                    'choose_services',
                    'choose_product_items.product.model',
                    'product_device_errors.device_error'
                ]);
            },
            'costs',
            'merchandises.product',
            'extend_products' => function ($q) {
                $q->with([
                    'product.model',
                    'services' => function($q1) {
                        $q1->with('products');
                    }
                ]);
            },
            'employee_create.info'
        ])->findOrFail($id);

        $wrServiceQuotation->wr_information_id = $wrServiceQuotation->parent_id;
        $wrServiceQuotation->wr_information_code = $wrServiceQuotation->warranty_repair_information_request ? $wrServiceQuotation->warranty_repair_information_request->code : '';
        $wrServiceQuotation->wr_service_quotation_id = $id;
        $wrServiceQuotation->wr_service_quotation_code = $wrServiceQuotation->code;

        $productOfCustomer = Customer::getListProductOfCustomer($wrServiceQuotation->customer_id);

        foreach ($wrServiceQuotation->product_repairs as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceQuotationProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);

            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_product_items as $product_item) {
                $product_item->sale_max_percent = Product::getPriceByUnitAndType($product_item->product_id, $product_item->unit_id, 1)->sale_max_percent;
                $product_item->units = $product_item->product->units_info;

                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }

            foreach ($product->choose_services as $service) {
                $cost = CompanyCost::query()->where('company_id', auth()->user()->info->company_id)->where('cost_id', $service->cost_id)->first();
                $service->sale_max_percent = $cost->discount ?? 0;

                foreach ($service->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;

            $product->serials = Serial::getSerialForProductOfCustomer($product['product_id'], $product['product_name'], $product['type'], @$product['product_no_sale_name'] ?? null, $wrServiceQuotation->customer_id, $product->supplier_id, true, null, true);

            foreach ($productOfCustomer as $item) {
                if($product['type'] == 'ncck') {
                    if($item['type'] == 'ncck' && $item['product_id'] == $product['product_id'] && $item['supplier_id'] == $product['supplier_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                } elseif ($product['type'] == 'tpc') {
                    if($item['type'] == 'tpc' && $item['product_id'] == $product['product_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                } elseif ($product['type'] == 'tp') {
                    if($item['type'] == 'tp' && $item['product_id'] == $product['product_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                }
            }

        }

        foreach ($wrServiceQuotation->product_warrantys as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceQuotationProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);

            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }
            foreach ($product->choose_services as $product_item) {

                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }
            foreach ($product->choose_product_items as $product_item) {
                $product_item->sale_max_percent = Product::getPriceByUnitAndType($product_item->product_id, $product_item->unit_id, 1)->sale_max_percent;
                $product_item->units = $product_item->product->units_info;

                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($wrServiceQuotation->merchandises as $merchandise) {
            $product = Product::query()->find($merchandise->product_id);
            $merchandise->product_code = $product->code;
            $merchandise->fancy_gallery = $product->fancy_gallery;
            $unit = Unit::query()->find($merchandise->unit_id);
            $merchandise->unit_name = $unit->name ?? '';
            $merchandise->sale_max_percent = Product::getPriceByUnitAndType($merchandise->product_id, $merchandise->unit_id, 1)->sale_max_percent;
            $merchandise->units = $product->units_info;

        }
        foreach ($wrServiceQuotation->extend_products as $key => $item) {
            foreach ($item->services as $service) {
                $object = Service::query()->where('id', $service->service_id)->first();
                $service->sale_max_percent = $object->sale_max_percent;
                foreach ($service->products as $product) {
                    $product->sale_max_percent = Product::getPriceByUnitAndType($product->product_id, $product->unit_id, 1)->sale_max_percent;
                    $productData = Product::findOrFail($product->product_id)->data;
                    $product->units = $productData['units'];
                    $product->model_name = $productData['model_name'];
                    $product->product_code = $productData['code'];
                    $product->product_name = $productData['name'];
                }
            }
            $item->serials = Serial::getSerialForProductOfCustomer($item['product_id'],$item['product_name'], $item['type'], @$item['product_no_sale_name'] ?? null, $wrServiceQuotation->customer_id, $item->supplier_id, true, null, true);

            $result_products = [];
            for ($i = 0; $i < count($productOfCustomer); $i++) {
                $productOfCustomer[$i]['services'] = Product::getListService($productOfCustomer[$i]['product_id']);
                if (count($productOfCustomer[$i]['services']) > 0) array_push($result_products, $productOfCustomer[$i]);
            }

            foreach ($result_products as $product) {
                if($item['type'] == 'ncck' && $item['product_id'] == $product['product_id'] && $item['supplier_id'] == $product['supplier_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
                else if($item['type'] == 'tpc' && $item['product_id'] == $product['product_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
                else if($item['type'] == 'tp' && $item['product_id'] == $product['product_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
            }
        }

        return $wrServiceQuotation;
    }

    public static function getForCopy($id) {
        $wrServiceQuotation = WrServiceQuotation::query()
        ->with([
            'warranty_repair_handle_request',
            'warranty_repair_request',
            'warranty_repair_information_request',
            'customer' => function ($q) {
                $q->with([
                    'bank_province',
                    'deputies',
                    'delivery_places' => function ($p) {
                        $p->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                    }
                ]);
            },
            'product_repairs' => function ($q) {
                $q->with([
                    'device_error',
                    'product',
                    'choose_services',
                    'choose_product_items.product.model',
                    'product_device_errors.device_error'
                ]);
            },
            'product_warrantys' => function ($q) {
                $q->with([
                    'device_error',
                    'product',
                    'choose_services',
                    'choose_product_items.product.model',
                    'product_device_errors.device_error'
                ]);
            },
            'costs',
            'merchandises.product',
            'extend_products' => function ($q) {
                $q->with([
                    'product.model',
                    'services' => function($q1) {
                        $q1->with('products');
                    }
                ]);
            },
            'employee_create.info'
        ])->findOrFail($id);

        $wrServiceQuotation->wr_information_id = $wrServiceQuotation->parent_id;
        $wrServiceQuotation->wr_information_code = $wrServiceQuotation->warranty_repair_information_request ? $wrServiceQuotation->warranty_repair_information_request->code : '';
        $wrServiceQuotation->wr_service_quotation_id = $id;
        $wrServiceQuotation->wr_service_quotation_code = $wrServiceQuotation->code;

        $productOfCustomer = Customer::getListProductOfCustomer($wrServiceQuotation->customer_id);

        foreach ($wrServiceQuotation->product_repairs as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceQuotationProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            $deviceObj = DeviceError::where('id', $product->device_error->id)->first();
            if ($deviceObj) {
                $product->sell_engineering_work = $deviceObj->price;
            }
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_product_items as $product_item) {
                $product_item->sale_max_percent = Product::getPriceByUnitAndType($product_item->product_id, $product_item->unit_id, 1)->sale_max_percent;
                $product_item->units = $product_item->product->units_info;
                if ($product_item->units) {
                    $product_item->sell_price = $product_item->units[0]->prices[0]->price;
                }
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }

            foreach ($product->choose_services as $service) {
                $cost = CompanyCost::query()->where('company_id', auth()->user()->info->company_id)->where('cost_id', $service->cost_id)->first();
                $service->sale_max_percent = $cost->discount ?? 0;
                if ($deviceObj) {
                    $device_error_cost = DeviceErrorCost::where('device_error_id', $deviceObj->id)->where('cost_id', $service->cost_id)->first();
                    if ($device_error_cost) {
                        $service->sell_price = $device_error_cost->price_service;
                    }
                }
                foreach ($service->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;

            $product->serials = Serial::getSerialForProductOfCustomer($product['product_id'], $product['product_name'], $product['type'], @$product['product_no_sale_name'] ?? null, $wrServiceQuotation->customer_id, $product->supplier_id, true, null, true);

            foreach ($productOfCustomer as $item) {
                if($product['type'] == 'ncck') {
                    if($item['type'] == 'ncck' && $item['product_id'] == $product['product_id'] && $item['supplier_id'] == $product['supplier_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                } elseif ($product['type'] == 'tpc') {
                    if($item['type'] == 'tpc' && $item['product_id'] == $product['product_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                } elseif ($product['type'] == 'tp') {
                    if($item['type'] == 'tp' && $item['product_id'] == $product['product_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                }
            }

        }

        foreach ($wrServiceQuotation->product_warrantys as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceQuotationProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            $deviceObj = DeviceError::where('id', $product->device_error->id)->first();
            if ($deviceObj) {
                $product->sell_engineering_work = $deviceObj->price;
            }
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }
            foreach ($product->choose_services as $product_item) {
                if ($deviceObj) {
                    $device_error_cost = DeviceErrorCost::where('device_error_id', $deviceObj->id)->where('cost_id', $product_item->cost_id)->first();
                    if ($device_error_cost) {
                        $service->sell_price = $device_error_cost->price_service;
                    }
                }
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }
            foreach ($product->choose_product_items as $product_item) {
                $product_item->sale_max_percent = Product::getPriceByUnitAndType($product_item->product_id, $product_item->unit_id, 1)->sale_max_percent;
                $product_item->units = $product_item->product->units_info;
                if ($product_item->units) {
                    $product_item->sell_price = $product_item->units[0]->prices[0]->price;
                }
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($wrServiceQuotation->merchandises as $merchandise) {
            $product = Product::query()->find($merchandise->product_id);
            $merchandise->product_code = $product->code;
            $merchandise->fancy_gallery = $product->fancy_gallery;
            $unit = Unit::query()->find($merchandise->unit_id);
            $merchandise->unit_name = $unit->name ?? '';
            $merchandise->sale_max_percent = Product::getPriceByUnitAndType($merchandise->product_id, $merchandise->unit_id, 1)->sale_max_percent;
            $merchandise->units = $product->units_info;
            if ($merchandise->units) {
                $merchandise->price = $product->units[0]->prices[0]->price;
            }
        }
        foreach ($wrServiceQuotation->extend_products as $key => $item) {
            foreach ($item->services as $service) {
                $coefficient_auth_company = CompanyServiceCoefficient::query()->where('service_id', $service->service_id)
                    ->where('company_id', auth()->user()->info->company_id)->value('coefficient');
                $service_level = ServiceLevel::where('service_id', $service->service_id)->where('level_id', $service->level_id)->first();
                $object = Service::query()->where('id', $service->service_id)->first();
                $service->sale_max_percent = $object->sale_max_percent;
                $service->price = $coefficient_auth_company * $service_level->base_price;
                foreach ($service->products as $product) {
                    $product->sale_max_percent = Product::getPriceByUnitAndType($product->product_id, $product->unit_id, 1)->sale_max_percent;
                    $productData = Product::findOrFail($product->product_id)->data;
                    $product->units = $productData['units'];
                    $product->model_name = $productData['model_name'];
                    $product->product_code = $productData['code'];
                    $product->product_name = $productData['name'];
                }
            }
            $item->serials = Serial::getSerialForProductOfCustomer($item['product_id'], $item['product_name'], $item['type'], @$item['product_no_sale_name'] ?? null, $wrServiceQuotation->customer_id, $item->supplier_id, true, null, true);

            $result_products = [];
            for ($i = 0; $i < count($productOfCustomer); $i++) {
                $productOfCustomer[$i]['services'] = Product::getListService($productOfCustomer[$i]['product_id']);
                if (count($productOfCustomer[$i]['services']) > 0) array_push($result_products, $productOfCustomer[$i]);
            }

            foreach ($result_products as $product) {
                if($item['type'] == 'ncck' && $item['product_id'] == $product['product_id'] && $item['supplier_id'] == $product['supplier_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
                else if($item['type'] == 'tpc' && $item['product_id'] == $product['product_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
                else if($item['type'] == 'tp' && $item['product_id'] == $product['product_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
            }
        }

        return $wrServiceQuotation;
    }

    public static function getForEdit($id) {
        $wrServiceQuotation = WrServiceQuotation::query()
        ->with([
            'warranty_repair_handle_request',
            'warranty_repair_request',
            'warranty_repair_information_request',
            'customer' => function ($q) {
                $q->with([
                    'bank_province',
                    'deputies',
                    'delivery_places' => function ($p) {
                        $p->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                    }
                ]);
            },
            'product_repairs' => function ($q) {
                $q->with([
                    'device_error',
                    'product',
                    'choose_services',
                    'choose_product_items.product.model',
                    'product_device_errors.device_error'
                ]);
            },
            'product_warrantys' => function ($q) {
                $q->with([
                    'device_error',
                    'product',
                    'choose_services',
                    'choose_product_items.product.model',
                    'product_device_errors.device_error'
                ]);
            },
            'costs',
            'merchandises.product',
            'extend_products' => function ($q) {
                $q->with([
                    'product.model',
                    'services' => function($q1) {
                        $q1->with('products');
                    }
                ]);
            },
            'employee_create.info'
        ])->findOrFail($id);

        $wrServiceQuotation->wr_information_id = $wrServiceQuotation->parent_id;
        $wrServiceQuotation->wr_information_code = $wrServiceQuotation->warranty_repair_information_request ? $wrServiceQuotation->warranty_repair_information_request->code : '';
        $wrServiceQuotation->wr_service_quotation_id = $id;
        $wrServiceQuotation->wr_service_quotation_code = $wrServiceQuotation->code;

        $productOfCustomer = Customer::getListProductOfCustomer($wrServiceQuotation->customer_id);

        foreach ($wrServiceQuotation->product_repairs as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceQuotationProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);

            $deviceObj = DeviceError::where('id', $product->device_error->id)->first();
            if ($deviceObj && !$wrServiceQuotation->wr_information_id) {
                $product->sell_engineering_work = $deviceObj->price;
            }
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }

            foreach ($product->choose_product_items as $product_item) {
                $product_item->sale_max_percent = Product::getPriceByUnitAndType($product_item->product_id, $product_item->unit_id, 1)->sale_max_percent;
                $product_item->units = $product_item->product->units_info;
                if ($product_item->units) {
                    $product_item->sell_price = $product_item->units[0]->prices[0]->price;
                }
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }

            foreach ($product->choose_services as $service) {
                $cost = CompanyCost::query()->where('company_id', auth()->user()->info->company_id)->where('cost_id', $service->cost_id)->first();
                $service->sale_max_percent = $cost->discount ?? 0;
                if ($deviceObj && !$wrServiceQuotation->wr_information_id) {
                    $device_error_cost = DeviceErrorCost::where('device_error_id', $deviceObj->id)->where('cost_id', $service->cost_id)->first();
                    if ($device_error_cost) {
                        $service->sell_price = $device_error_cost->price_service;
                    }
                }
                foreach ($service->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;

            $product->serials = Serial::getSerialForProductOfCustomer($product['product_id'], $product['product_name'], $product['type'], @$product['product_no_sale_name'] ?? null, $wrServiceQuotation->customer_id, $product->supplier_id, true, null, true);

            foreach ($productOfCustomer as $item) {
                if($product['type'] == 'ncck') {
                    if($item['type'] == 'ncck' && $item['product_id'] == $product['product_id'] && $item['supplier_id'] == $product['supplier_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                } elseif ($product['type'] == 'tpc') {
                    if($item['type'] == 'tpc' && $item['product_id'] == $product['product_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                } elseif ($product['type'] == 'tp') {
                    if($item['type'] == 'tp' && $item['product_id'] == $product['product_id']) {
                        $product['qty'] = $item['qty'];
                        break;
                    }
                }
            }

        }

        foreach ($wrServiceQuotation->product_warrantys as $product) {
            $device_error_old = [];
            $product->type_do = $product->handle_type ==  WrServiceQuotationProduct::REPAIR ? 'repair' : 'warranty';
            $product->model_name = $product->product->model->name;
            $device_error_id = $product->product_device_errors ? array_map(function($item) {
                return $item['device_error_id'];
            }, $product->product_device_errors->toArray()) : [];
            $product->device_error_id = implode(',', $device_error_id);
            $deviceObj = DeviceError::where('id', $product->device_error->id)->first();
            if ($deviceObj && !$wrServiceQuotation->wr_information_id) {
                $product->sell_engineering_work = $deviceObj->price;
            }
            foreach ($product->product_device_errors ?? [] as $item) {
                $device_error_old[$item['device_error_id']] = [
                    'device_error_name' => $item['device_error_name'],
                    'engineering_work' => $item['engineering_work'],
                    'sell_engineering_work' => $item['sell_engineering_work'],
                ];
            }
            foreach ($product->choose_services as $product_item) {
                if ($deviceObj && !$wrServiceQuotation->wr_information_id) {
                    $device_error_cost = DeviceErrorCost::where('device_error_id', $deviceObj->id)->where('cost_id', $product_item->cost_id)->first();
                    if ($device_error_cost) {
                        $service->sell_price = $device_error_cost->price_service;
                    }
                }
                foreach ($product_item->product_service_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['service'][] = [
                        'cost_id' => $item['cost_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'cost_name' => $item['cost_name'],
                        'type' => $item['type'],
                    ];
                }
            }
            foreach ($product->choose_product_items as $product_item) {
                $product_item->sale_max_percent = Product::getPriceByUnitAndType($product_item->product_id, $product_item->unit_id, 1)->sale_max_percent;
                $product_item->units = $product_item->product->units_info;
                if ($product_item->units) {
                    $product_item->sell_price = $product_item->units[0]->prices[0]->price;
                }
                foreach ($product_item->product_item_device_errors ?? [] as $item) {
                    $device_error_old[$item['device_error_id']]['product_items'][] = [
                        'product_id' => $item['product_id'],
                        'price' => $item['price'],
                        'sell_price' => $item['sell_price'],
                        'unit_id' => $item['unit_id'],
                        'unit_name' => $item['unit_name'],
                        'product_name' => $item['product_name'],
                    ];
                }
            }
            $product->device_error_old = $device_error_old;
        }
        foreach ($wrServiceQuotation->merchandises as $merchandise) {
            $product = Product::query()->find($merchandise->product_id);
            $merchandise->product_code = $product->code;
            $merchandise->fancy_gallery = $product->fancy_gallery;
            $unit = Unit::query()->find($merchandise->unit_id);
            $merchandise->unit_name = $unit->name ?? '';
            $merchandise->sale_max_percent = Product::getPriceByUnitAndType($merchandise->product_id, $merchandise->unit_id, 1)->sale_max_percent;
            $merchandise->units = $product->units_info;
            if ($merchandise->units) {
                $merchandise->price = $product->units[0]->prices[0]->price;
            }
        }
        foreach ($wrServiceQuotation->extend_products as $key => $item) {
            foreach ($item->services as $service) {
                if (!$wrServiceQuotation->wr_information_id) {
                    $coefficient_auth_company = CompanyServiceCoefficient::query()->where('service_id', $service->service_id)
                        ->where('company_id', auth()->user()->info->company_id)->value('coefficient');
                    $service_level = ServiceLevel::where('service_id', $service->service_id)->where('level_id', $service->level_id)->first();
                    $service->price = $coefficient_auth_company * $service_level->base_price;
                }
                $object = Service::query()->where('id', $service->service_id)->first();
                $service->sale_max_percent = $object->sale_max_percent;
                foreach ($service->products as $product) {
                    $product->sale_max_percent = Product::getPriceByUnitAndType($product->product_id, $product->unit_id, 1)->sale_max_percent;
                    $productData = Product::findOrFail($product->product_id)->data;
                    $product->units = $productData['units'];
                    $product->model_name = $productData['model_name'];
                    $product->product_code = $productData['code'];
                    $product->product_name = $productData['name'];
                }
            }
            $item->serials = Serial::getSerialForProductOfCustomer($item['product_id'], $item['product_name'], $item['type'], @$item['product_no_sale_name'] ?? null, $wrServiceQuotation->customer_id, $item->supplier_id, true, null, true);

            $result_products = [];
            for ($i = 0; $i < count($productOfCustomer); $i++) {
                $productOfCustomer[$i]['services'] = Product::getListService($productOfCustomer[$i]['product_id']);
                if (count($productOfCustomer[$i]['services']) > 0) array_push($result_products, $productOfCustomer[$i]);
            }

            foreach ($result_products as $product) {
                if($item['type'] == 'ncck' && $item['product_id'] == $product['product_id'] && $item['supplier_id'] == $product['supplier_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
                else if($item['type'] == 'tpc' && $item['product_id'] == $product['product_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
                else if($item['type'] == 'tp' && $item['product_id'] == $product['product_id']) {
                    $item['qty'] = $product['qty'];
                    // break;
                }
            }
        }

        return $wrServiceQuotation;
    }

    public static function getProducts($wr_service_quotation_id, $handle_type)
    {
        $result = WrServiceQuotationProduct::where('wr_service_quotation_id', $wr_service_quotation_id)
        ->with(['product'])
            ->where('handle_type', $handle_type)
            ->get();
        for ($i = 0; $i < count($result); $i++) {
            $result[$i]['model_name'] = $result[$i]->product->model->name;
            $result[$i]['choose_services'] = WrServiceQuotationProductService::where('wr_service_quotation_product_id', $result[$i]->id)->get();
            $result[$i]['choose_product_items'] = WrServiceQuotationProductItem::where('wr_service_quotation_product_id', $result[$i]->id)->get();
            $result[$i]['type_do'] = $handle_type ==  WrServiceQuotationProduct::REPAIR ? 'repair' : 'warranty';
        }
        return $result;
    }

    public function getGaraName()
    {
        if ($this->customer->gara_name) {
            return $this->customer->gara_name;
        }
        return $this->customer->fullname;
    }

    // sync serial cho phieu nhap thong tin, xu ly yeu cau, yeu cau
    public function syncSerial() {
        $wr_information_request = $this->warranty_repair_information_request;
        $warranty_repair_request = $wr_information_request->warranty_repair_request;
        $warranty_repair_handle_request = $wr_information_request->warranty_repair_handle_request;

        $wr_information_products = $wr_information_request->product_repairs ?? [];
        $wr_information_extend_products = $wr_information_request->extend_products ?? [];

        $wr_handle_request_products = $warranty_repair_request->products ?? [];
        $wr_request_products = $warranty_repair_handle_request->products ?? [];

        //
        $wr_service_quotation_products = $this->product_repairs;
        $wr_service_quotation_extend_products = $this->extend_products;

        foreach ($wr_service_quotation_extend_products as $wr_service_quotation_extend_product) {

            // cập nhật lại serial product của phiếu cc thông tin
            foreach ($wr_information_extend_products as $wr_information_extend_product) {
                if($wr_information_extend_product->product_id == $wr_service_quotation_extend_product->product_id
                    && $wr_information_extend_product->type == $wr_service_quotation_extend_product->type) {
                    $wr_information_extend_product->serial = $wr_service_quotation_extend_product->serial;
                    $wr_information_extend_product->serial_id = $wr_service_quotation_extend_product->serial_id;
                    $wr_information_extend_product->add_serial = 0;
                    $wr_information_extend_product->save();
                }
            }
        }

        foreach ($wr_service_quotation_products as $wr_service_quotation_product) {
            // cập nhật lại serial product của phiếu cc thông tin
            foreach ($wr_information_products as $information_product) {
                if($information_product->product_id == $wr_service_quotation_product->product_id
                    && $information_product->type == $wr_service_quotation_product->type
                    && $information_product->device_error_id == $wr_service_quotation_product->device_error_id) {

                    $information_product->serial = $wr_service_quotation_product->serial;
                    $information_product->serial_id = $wr_service_quotation_product->serial_id;
                    $information_product->add_serial = 0;
                    $information_product->save();
                }
            }

            // cập nhật lại serial product của phiếu xử lý y/c
            foreach ($wr_handle_request_products as $wr_handle_request_product) {
                if($wr_handle_request_product->product_id == $wr_service_quotation_product->product_id
                    && $wr_handle_request_product->type == $wr_service_quotation_product->type
                    ) {
                    $wr_handle_request_product->serial = $wr_service_quotation_product->serial;
                    $wr_handle_request_product->serial_id = $wr_service_quotation_product->serial_id;
                    $wr_handle_request_product->add_serial = 0;
                    $wr_handle_request_product->save();
                }
            }

            // cập nhật lại serial product của phiếu y/c
            foreach ($wr_request_products as $wr_request_product) {
                if($wr_request_product->product_id == $wr_service_quotation_product->product_id
                    && $wr_request_product->type == $wr_service_quotation_product->type
                ) {
                    $wr_request_product->serial = $wr_service_quotation_product->serial;
                    $wr_request_product->serial_id = $wr_service_quotation_product->serial_id;
                    $wr_request_product->add_serial = 0;
                    $wr_request_product->save();
                }
            }

        }
    }

    public function createWrWarranty($products, $warranty)
    {
        $storeWarrantys['warranty_repair_request_id'] = $this->warranty_repair_request_id;
        $storeWarrantys['warranty_repair_handle_request_id'] = $this->warranty_repair_handle_request_id;
        $storeWarrantys['wr_information_id'] = $this->id;
        $storeWarrantys['wr_service_quotation_id'] = null;
        $storeWarrantys['customer_address'] = $this->customer_address;
        $storeWarrantys['customer_contact_id'] = $this->customer_contact_id;
        $storeWarrantys['customer_contact_name'] = $this->customer_contact_name;
        $storeWarrantys['customer_contact_phones'] = $this->customer_contact_phones;
        $storeWarrantys['customer_id'] = $this->customer_id;
        $storeWarrantys['customer_mobile'] = $this->customer_mobile;
        $storeWarrantys['customer_name'] = $this->customer_name;
        $storeWarrantys['customer_type'] = $this->customer_type;
        $storeWarrantys['delivery_place'] = $this->delivery_place;
        $storeWarrantys['department_reception_id'] = $this->employee_create->info->department_id;

        $customer = Customer::findOrFail($this->customer_id);
        $deputy = CustomerDeputy::where('customer_id', $this->customer_id)->latest()->first();
        $storeWarrantys['customer_code'] = $customer->code;
        $storeWarrantys['customer_tax_code'] = $customer->tax_code;
        $storeWarrantys['customer_identity_card_number'] = $customer->identity_card_number;
        $storeWarrantys['customer_grant_date'] = $customer->grant_date;
        $storeWarrantys['customer_grant_location'] = $customer->grant_location;
        $storeWarrantys['customer_account_number'] = $customer->account_number;
        $storeWarrantys['customer_account_name'] = $customer->account_name;
        $storeWarrantys['customer_bank_name'] = $customer->bank_name;
        $storeWarrantys['customer_bank_province'] = $customer->bank_province ? $customer->bank_province->name : null;
        $storeWarrantys['customer_bank_branch'] = $customer->bank_branch;
        if($deputy) {
            $storeWarrantys['customer_deputy_id'] = $deputy->id;
            $storeWarrantys['customer_deputy_name'] = $deputy->name;
            $storeWarrantys['customer_deputy_role'] = $deputy->role;
        }

        $storeWarrantys['note'] = $this->note;
        $storeWarrantys['template'] = $this->template;
        $storeWarrantys['footer'] = $this->footer;
        $storeWarrantys['warranty'] = $warranty;

        $storeWarrantys['status'] = 2;

        $storeWarrantys['vat_percent'] = 0;
        $storeWarrantys['vat_cost'] = 0;
        $storeWarrantys['total_after_vat'] = $warranty['total']['amount_after_discount'];
        $storeWarrantys['total_before_vat'] = $warranty['total']['amount'];

        $wr_warranty = new WrServiceContract();
        $wr_warranty->fill($storeWarrantys);
        $wr_warranty->type = WrServiceContract::BAO_HANH;
        $wr_warranty->save();
        $wr_warranty->code = \Auth::user()->info->company->code . "." . 'PBH' . "." . date("Y") . "." . generateCode(6, $wr_warranty->id);
        $wr_warranty->save();

        $wr_warranty->syncProduct($products, WrServiceContractProduct::WARRANTY);
        if ($this->costs) $wr_warranty->syncCosts($this->costs->toArray());

        $content = "Bạn có phiếu bảo hành: <b>" . $wr_warranty->code . "</b>";
        $url = route('WrWarrantys.show', $wr_warranty->id);
        NotificationHelper::sendNotify($wr_warranty->created_by, $url, $content);
    }
}
