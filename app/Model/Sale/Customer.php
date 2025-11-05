<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareLimitDebt;
use App\Model\Common\District;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Hamlet;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\Serial;
use App\Model\Common\Ward;
use App\Model\Customers\CustomerGallery;
use App\Model\Customers\CustomerVideo;
use App\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Model\Warehouse\ProductExportRequest;

class Customer extends BaseModel
{
    public function newQuery()
    {
        $query = parent::newQuery();
        return $query->where('is_customer', true);
    }

    public const CA_NHAN = 1;
    public const TO_CHUC = 2;

    public static function boot()
    {
        parent::boot();

        self::saving(function ($model) {
            $model->fullname = mb_strtoupper($model->fullname, "UTF-8");
            $model->account_name = mb_strtoupper($model->account_name, "UTF-8");
            $model->bank_name = mb_strtoupper($model->bank_name, "UTF-8");
        });

        self::saved(function ($model) {
            if ($model->customer_type == 2) {
                $children = Customer::where('parent_id', $model->id);
                foreach ($children as $child) {
                    $child->tax_code = $model->tax_code;
                    $child->save();
                }
            }
        });
    }

    protected $ignoreProperties = ['id', 'created_by', 'updated_by', 'created_at', 'updated_at', 'customer_group_id'];
    protected $ignorePropertiesOnType = [
        1 => ['tax_code', 'invoice_export_address', 'fax', 'parent_id', 'short_name'],
        2 => ['gara_name', 'identity_card_number', 'date_of_birth']
    ];
    protected $customerType = [
        1 => 'Cá nhân',
        2 => 'Tổ chức'
    ];

    const TYPE_CALCULATE_INTERESTS = [
        1 =>'Theo vượt hạn mức công nợ',
        2 => 'Theo thời gian thanh toán',
    ];

    public static function type_calculate_for_select()
    {
        $result = [];
        foreach (self::TYPE_CALCULATE_INTERESTS as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }


//    protected $appends = ['address'];

    public function canDelete()
    {
        return true;
    }

    public function customer_galleries() {
        return $this->hasMany(CustomerGallery::class,'customer_id','id');
    }

    public function videos() {
        return $this->hasMany(CustomerVideo::class,'customer_id','id');
    }

    public function declare_limit_debt ()
    {
        return $this->hasMany(DeclareLimitDebt::class, 'customer_id', 'id');
    }

    public function registers()
    {
        return $this->hasMany('App\Model\Sale\CustomerRegister', 'customer_id', 'id');
    }

    public function group()
    {
        return $this->belongsTo('App\Model\Sale\CustomerGroup', 'customer_group_id', 'id');
    }

    public function nation()
    {
        return $this->belongsTo('App\Model\Common\Nation', 'nation_id', 'id');
    }

    public function province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'province_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo('App\Model\Common\District', 'district_id', 'id');
    }

    public function ward()
    {
        return $this->belongsTo('App\Model\Common\Ward', 'ward_id', 'id');
    }

    public function hamlet()
    {
        return $this->belongsTo('App\Model\Common\Hamlet', 'hamlet_id', 'id');
    }

    public function deputies()
    {
        return $this->hasMany('App\Model\Sale\CustomerDeputy', 'customer_id', 'id');
    }

    public function delivery_places()
    {
        return $this->hasMany('App\Model\Sale\DeliveryPlace', 'customer_id', 'id');
    }

    public function contacts()
    {
        return $this->hasMany('App\Model\Sale\CustomerContact', 'customer_id', 'id');
    }

    public function contracts()
    {
        return $this->hasMany('App\Contract', 'customer_id', 'id');
    }

    public function customer_groups()
    {
        return $this->belongsToMany('App\Model\Sale\CustomerGroup', 'App\Model\Sale\CustomerHasGroup', 'customer_id',
            'customer_group_id');
    }

    public function customer_vehicle_manufacts()
    {
        return $this->belongsToMany('App\Model\Common\VehicleManufact', 'App\Model\Sale\CustomerHasVehicleManufact', 'customer_id',
            'vehicle_manufact_id');
    }

    public function parent()
    {
        return $this->belongsTo('App\Model\Sale\Customer', 'parent_id', 'id');
    }

    public function bank_province()
    {
        return $this->belongsTo(Province::class, 'bank_province_id', 'id');
    }

    public function customer_accounts() {
        return $this->hasMany(CustomerHasBankAccount::class, 'customer_id');
    }


    public static function getDataCustomers($customers)
    {
        $result = [];
        foreach ($customers as $customer) {
            $address = $customer->address;
            $customer_contacts = $customer->contacts;
            $object = [
                'id' => $customer->id,
                'fullname' => $customer->fullname,
                'email' => $customer->email,
                'mobile' => $customer->mobile,
                'address' => $address,
                'contacts' => $customer_contacts,
                'customer_type' => $customer->customer_type
            ];
            $result[] = $object;
        }
        return $result;
    }

    public function syncContacts($contacts)
    {
        if ($contacts != null) {
            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->pluck('department_id')
                ->toArray();
            $exists = array_filter(array_map("getId", $contacts));
            CustomerContact::where('customer_id', '=', $this->id)
            ->where(function($q) use ($department_employee_ids) {
                if(auth()->user()->isRole('Giám đốc')) {
                    // Không có điều kiện bổ sung cho 'Giám đốc'
                } elseif (auth()->user()->isRole('Trưởng phòng')) {
                    $q->whereHas('firm_quotations', function ($q1) use ($department_employee_ids) {
                        $q1->whereHas('employee_create.info', function ($q2) use ($department_employee_ids) {
                            $q2->whereIn('department_id', $department_employee_ids);
                        });
                    })->orWhereHas('wr_service_quotations', function ($q1) use ($department_employee_ids) {
                        $q1->whereHas('employee_create.info', function ($q2) use ($department_employee_ids) {
                            $q2->whereIn('department_id', $department_employee_ids);
                        });
                    });
                } else {
                    $q->whereHas('firm_quotations', function ($q1) {
                        $q1->where('created_by', auth()->user()->id);
                    })->orWhereHas('wr_service_quotations', function ($q1) {
                        $q1->where('created_by', auth()->user()->id);
                    });
                }
            })
            ->whereNotIn('id', $exists)->delete();
            foreach ($contacts as $item) {
                $contact = null;
                if (isset($item['id'])) {
                    $contact = CustomerContact::find($item['id']);
                }
                if (!$contact) {
                    $contact = new CustomerContact();
                }

                $contact->fullname = $item['fullname'];
                $contact->date_of_birth = isset($item['date_of_birth']) ? Carbon::parse($item['date_of_birth']) : null;
                $contact->phones = join(", ", $item['phones']);
                $contact->email = $item['email'] ?? null;
                $contact->identity_card_number = $item['identity_card_number'] ?? null;
                $contact->role = $item['role'];
                $contact->customer_id = $this->id;

                $contact->save();

                $this->syncCustomerContactAccounts($contact, isset($item['customer_contact_accounts']) ? $item['customer_contact_accounts'] : []);
                // if (isset($item['customer_contact_accounts'])) {
                //     $old_customer_contact_accounts = CustomerContactHasBankAccount::where('customer_id', $this->id)->where('customer_contact_id', $contact->id)->pluck('id')->toArray();
                //     $ids = array_map(function($account) {
                //         return isset($account['id']) ? $account['id'] : null;
                //     }, $item['customer_contact_accounts']);
                //     foreach ($old_customer_contact_accounts as $value) {
                //         if (!in_array($value, $ids)) {
                //             CustomerContactHasBankAccount::where('id', $value)->where('customer_id', $this->id)->where('customer_contact_id', $contact->id)->delete();
                //         }
                //     }
                //     foreach ($item['customer_contact_accounts'] as $account) {
                //         if (isset($account['id'])) {
                //             $customerContactAccount = CustomerContactHasBankAccount::find($account['id']);
                //         } else {
                //             $customerContactAccount = new CustomerContactHasBankAccount();
                //         }
                //         $customerContactAccount->customer_id = $this->id;
                //         $customerContactAccount->customer_contact_id = $contact->id;
                //         $customerContactAccount->account_number = $account['account_number'];
                //         $customerContactAccount->account_name = $account['account_name'];
                //         $customerContactAccount->bank_name = $account['bank_name'];
                //         $customerContactAccount->bank_province_id = $account['bank_province_id'];
                //         $customerContactAccount->bank_branch = $account['bank_branch'];
                //         $customerContactAccount->save();
                //     }
                // } else {
                //     CustomerContactHasBankAccount::where('customer_id', $this->id)->where('customer_contact_id', $contact->id)->delete();
                // }
            }
        }
    }

    public function syncCustomerContactAccounts($contact, $accounts)
    {
        if (isset($accounts) && count($accounts) > 0) {
            $old_customer_contact_accounts = CustomerContactHasBankAccount::where('customer_id', $this->id)->where('customer_contact_id', $contact->id)->pluck('id')->toArray();
            $ids = array_map(function($account) {
                return isset($account['id']) ? $account['id'] : null;
            }, $accounts);
            foreach ($old_customer_contact_accounts as $value) {
                if (!in_array($value, $ids)) {
                    CustomerContactHasBankAccount::where('id', $value)->where('customer_id', $this->id)->where('customer_contact_id', $contact->id)->delete();
                }
            }
            foreach ($accounts as $account) {
                if (isset($account['id'])) {
                    $customerContactAccount = CustomerContactHasBankAccount::find($account['id']);
                } else {
                    $customerContactAccount = new CustomerContactHasBankAccount();
                }
                $customerContactAccount->customer_id = $this->id;
                $customerContactAccount->customer_contact_id = $contact->id;
                $customerContactAccount->account_number = $account['account_number'];
                $customerContactAccount->account_name = $account['account_name'];
                $customerContactAccount->bank_name = $account['bank_name'];
                $customerContactAccount->bank_province_id = $account['bank_province_id'];
                $customerContactAccount->bank_branch = $account['bank_branch'];
                $customerContactAccount->save();
            }
        } else {
            CustomerContactHasBankAccount::where('customer_id', $this->id)->where('customer_contact_id', $contact->id)->delete();
        }
    }

    public function getAddressAttribute()
    {
        return ($this->apartment_number ? $this->apartment_number . " " : "") .
            ($this->hamlet ? $this->hamlet->name . ", " : "") .
            ($this->ward ? $this->ward->name . ", " : "") .
            ($this->district ? $this->district->name . ", " : "") .
            ($this->province ? $this->province->name . ", " : "") .
            ($this->nation ? $this->nation->name : "");
    }

    public function syncDeputies($deputies)
    {
        if ($deputies != null) {
            $exists = array_filter(array_map("getId", $deputies));
            CustomerDeputy::where('customer_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($deputies as $item) {
                $deputy = null;
                if (isset($item['id'])) {
                    $deputy = CustomerDeputy::find($item['id']);
                }
                if (!$deputy) {
                    $deputy = new CustomerDeputy();
                }

                $deputy->name = $item['name'];
                $deputy->role = $item['role'];
                $deputy->customer_id = $this->id;

                $deputy->save();
            }
        }
    }

    public function syncCustomerAccounts($customerAccounts)
    {
        if ($customerAccounts != null) {
            $exists = array_filter(array_map("getId", $customerAccounts));
            CustomerHasBankAccount::where('customer_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($customerAccounts as $item) {
                $customerAccount = null;
                if (isset($item['id'])) {
                    $customerAccount = CustomerHasBankAccount::find($item['id']);
                }
                if (!$customerAccount) {
                    $customerAccount = new CustomerHasBankAccount();
                }

                $customerAccount->account_number = $item['account_number'];
                $customerAccount->account_name = $item['account_name'];
                $customerAccount->bank_id = $item['bank_id'];
                $customerAccount->bank_name = $item['bank_name'];
                $customerAccount->bank_province_id = $item['bank_province_id'];
                $customerAccount->bank_branch_id = $item['bank_branch_id'];
                $customerAccount->bank_branch = $item['bank_branch'];
                $customerAccount->customer_id = $this->id;

                $customerAccount->save();
            }
        } else {
            CustomerHasBankAccount::where('customer_id', $this->id)->delete();
        }
    }

    // Lấy danh sách khách hàng để làm báo cáo doanh thu
    public static function revenueReport($startDate, $endDate, $type, $group)
    {
        $customers = Customer::leftJoin('quotations', 'customers.id', '=', 'quotations.customer_id')
            ->select([
                "customers.id",
                "customers.fullname as name",
                "customers.code",
                "customers.email",
                "customers.mobile",
                DB::raw("COUNT(*) as sl_bao_gia"),
                DB::raw("SUM(quotations.payed_cost) as tong_gt_bao_gia"),
                DB::raw("SUM(quotations.sale_cost + quotations.sale_invoice) as tong_giam_gia"),
                DB::raw("SUM(quotations.total_extra_cost) as tong_gui_gia"),
            ])
            ->where('quotations.status', 1)
            ->where('quotations.created_by', '!=', config('admin'));

        if (!empty($type)) {
            $customers = $customers->where('customers.customer_type', $type);
        }

        if (!empty($group)) {
            $customers = $customers->whereHas('customer_groups', function ($q) use ($group) {
                $q->where('customer_groups.id', '=', $group);
            });
        }

        if (!empty($startDate)) {
            $customers = $customers->where('quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $customers = $customers->where('quotations.created_at', '<=', $endDate);
        }

        $customers = $customers->groupBy([
            "customers.id",
            "customers.fullname",
            "customers.code",
            "customers.email",
            "customers.mobile"
        ]);
        return $customers;
    }

    public static function getListProduct($customer_id) {
        $request = [
            'customer_id' => $customer_id
        ];
        $product_type = ['tool_and_device', 'product', 'tool', 'accessories'];
        $externalEquipments = ExternalEquipment::query()
            ->with(['product', 'product.model', 'supplier', 'product.brand'])
            ->whereHas('product', function($q) use ($product_type) {
                $q->whereIn('product_type', $product_type);
            })
            ->where('customer_id', $customer_id)->get();
        $oldEquipments = EquipmentOld::query()
            ->with(['product', 'product.model', 'product.brand'])
            ->whereHas('product', function($q) use ($product_type) {
                $q->whereIn('product_type', $product_type);
            })
            ->where('customer_id', $customer_id)->orderByDesc('product_export_date')->get();

        $oldEquipments = $oldEquipments->map(function ($item) {
           $item->product_export_date = $item->product_export_date ? Carbon::parse($item->product_export_date)->format('d/m/Y') : null;
           return $item;
        });
        $data = ProductExportRequest::getReportDetailData($request, $product_type)->get()->toArray();
        $result = [];

        $allData = array_merge($data, $oldEquipments->map(function ($d) {
            $product = $d->product;
            $product->qty = $d->qty;
            return $product;
        })->toArray());

        $mergedItems = [];

        foreach ($allData as $obj) {
            $key = ($obj->product_id ?? $obj['id']) . '-' . ($obj->product_code ?? $obj['code']) . '-' . ($obj->product_name ?? $obj['name']);

            if (!isset($mergedItems[$key])) {
                $mergedItems[$key] = [
                    'product_code' => $obj->product_code ?? $obj['code'],
                    'product_name' => $obj->product_name ?? $obj['name'],
                    'product_id' => $obj->product_id ?? $obj['id'],
                    'brand_id' => $obj->brand_id ?? $obj['brand_id'],
                    'brand_name' => $obj->brand_name ?? $obj['brand']['name'],
                    'model_id' => $obj->model_id ?? $obj['model_id'],
                    'model_name' => $obj->model_name ?? $obj['model']['name'],
                    'serial' => null,
                    'qty' => $obj->exported_qty ?? $obj['qty'],
                    'handover_acceptance_record_code' => $obj->handover_acceptance_record_code ?? null,
                    'supplier_id' => null,
                    'supplier_name' => null,
                    'product_type' => $obj->product_type ?? $obj['product_type'],
                    'type' => 'tp',
                    'type_text' => 'Tân Phát',
                ];
            } else {
                $mergedItems[$key]['qty'] += $obj->exported_qty ?? $obj['qty'];
            }
        }
        // foreach($data as $obj) {
        //     $item = [
        //         'product_name' => $obj['product_name'],
        //         'product_code' => $obj['product_code'],
        //         'product_id'=> $obj['product_id'],
        //         'brand_id' => $obj['brand_id'],
        //         'brand_name' => $obj['brand_name'],
        //         'model_id' => $obj['model_id'],
        //         'model_name' => $obj['model_name'],
        //         'qty' => $obj['exported_qty'],
        //         'serial' => null,
        //         'handover_acceptance_record_code' => $obj['handover_acceptance_record_code'],
        //         'supplier_id' => null,
        //         'supplier_name' => null,
        //         'product_type' => $obj['product_type'],
        //         'type' => 'tp',
        //         'type_text' => 'Tân Phát'
        //     ];
        //     array_push($result, $item);
        // }

        // foreach($oldEquipments as $data) {
        //     $obj = $data->product;
        //     $item = [
        //         'product_name' => $obj->name,
        //         'product_code' => $obj->code,
        //         'product_id'=> $obj->id,
        //         'brand_id' => $obj->brand_id,
        //         'brand_name' => $obj->brand->name,
        //         'model_id' => $obj->model_id,
        //         'model_name' => $obj->model->name,
        //         'qty' => $data->qty,
        //         'serial' => null,
        //         'handover_acceptance_record_code' => null,
        //         'supplier_id' => null,
        //         'supplier_name' => null,
        //         'product_type' => $obj->product_type,
        //         'type' => 'tpc',
        //         'type_text' => 'Tân Phát (xuất ngoài phần mềm)'
        //     ];
        //     array_push($result, $item);
        // }

        // $mergedItems = [];
        // foreach ($result as $item) {
        //     $key = $item['product_id'] .'-'. $item['product_code'] .'-'. $item['product_name'];

        //     if (!isset($mergedItems[$key])) {
        //         $mergedItems[$key] = $item;
        //         $mergedItems[$key]['type'] = 'tp';
        //         $mergedItems[$key]['type_text'] = 'Tân Phát';
        //     }else {
        //         $mergedItems[$key]['qty'] += $item['qty'];
        //     }
        // }
        $result = array_values($mergedItems);

        foreach($externalEquipments as $data) {
            $obj = $data->product;
            if ($obj) {
                $item = [
                    'product_name' => $data->product_no_sale_name ? $data->product_no_sale_name : $obj['name'],
                    'product_code' => $obj['code'],
                    'product_id'=> $obj['id'],
                    'brand_id' => $obj['brand_id'],
                    'brand_name' => $obj['brand_name'],
                    'model_id' => $obj['model_id'],
                    'model_name' => $obj['model']['name'],
                    'qty' => $data['qty'],
                    'serial' => null,
                    'handover_acceptance_record_code' => null,
                    'supplier_id' => $data['supplier_id'],
                    'supplier_name' => @$data['supplier']['name'] ? $data['supplier']['name'] : null,
                    'product_type' => $obj['product_type'],
                    'type' => 'ncck',
                    'type_text' => 'Nhà cung cấp khác'
                ];
                array_push($result, $item);
            }
        }

        return $result;
    }

    public static function summaryRevenueReport($startDate, $endDate, $type, $group)
    {
        $customers = Customer::leftJoin('quotations', 'customers.id', '=', 'quotations.customer_id')
            ->select([
                DB::raw("COUNT(*) as sl_bao_gia"),
                DB::raw("SUM(quotations.payed_cost) as tong_gt_bao_gia"),
                DB::raw("SUM(quotations.sale_cost + quotations.sale_invoice) as tong_giam_gia"),
                DB::raw("SUM(quotations.total_extra_cost) as tong_gui_gia"),
            ])
            ->where('quotations.status', 1)
            ->where('quotations.created_by', '!=', config('admin'));

        if (!empty($type)) {
            $customers = $customers->where('customers.customer_type', $type);
        }

        if (!empty($group)) {
            $customers = $customers->whereHas('customer_groups', function ($q) use ($group) {
                $q->where('customer_groups.id', '=', $group);
            });
        }

        if (!empty($startDate)) {
            $customers = $customers->where('quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $customers = $customers->where('quotations.created_at', '<=', $endDate);
        }

        $customers = $customers->get();
        return $customers;
    }

    // Lưu lịch sử thay đổi
    public function saveHistory($version)
    {
        $origin = $this->getOriginal();
        $changes = $this->getAttributes();

        foreach ($origin as $key => $value) {
            if (!in_array($key, $this->ignoreProperties, true) &&
                !in_array($key, $this->ignorePropertiesOnType[$changes['customer_type']], true) &&
                checkDiff($origin[$key], $changes[$key])) {
                $old_value = $origin[$key];
                $new_value = $changes[$key];

                switch ($key) {
                    case "customer_type":
                        if ($old_value) {
                            $old_value = $this->customerType[$old_value];
                        }
                        if ($new_value) {
                            $new_value = $this->customerType[$new_value];
                        }
                        break;
                    case "customer_group_id":
                        if ($old_value) {
                            $old_value = CustomerGroup::findOrFail($old_value)->name;
                        }
                        if ($new_value) {
                            $new_value = CustomerGroup::findOrFail($new_value)->name;
                        }
                        break;
                    case "nation_id":
                        if ($old_value) {
                            $old_value = Nation::findOrFail($old_value)->name;
                        }
                        if ($new_value) {
                            $new_value = Nation::findOrFail($new_value)->name;
                        }
                        break;
                    case "bank_province_id":
                    case "province_id":
                        if ($old_value) {
                            $old_value = Province::findOrFail($old_value)->name;
                        }
                        if ($new_value) {
                            $new_value = Province::findOrFail($new_value)->name;
                        }
                        break;
                    case "district_id":
                        if ($old_value) {
                            $old_value = District::findOrFail($old_value)->name;
                        }
                        if ($new_value) {
                            $new_value = District::findOrFail($new_value)->name;
                        }
                        break;
                    case "ward_id":
                        if ($old_value) {
                            $old_value = Ward::findOrFail($old_value)->name;
                        }
                        if ($new_value) {
                            $new_value = Ward::findOrFail($new_value)->name;
                        }
                        break;
                    case "hamlet_id":
                        if ($old_value) {
                            $old_value = Hamlet::findOrFail($old_value)->name;
                        }
                        if ($new_value) {
                            $new_value = Hamlet::findOrFail($new_value)->name;
                        }
                        break;
                    case "parent_id":
                        if ($old_value) {
                            $old_value = Customer::findOrFail($old_value)->fullname;
                        }
                        if ($new_value) {
                            $new_value = Customer::findOrFail($new_value)->fullname;
                        }
                        break;
                }

                self::createHistoryRecord('customers', $version, $key, $old_value, $new_value, 1, $this->id);
            }
        }
    }

    public static function createHistoryRecord(
        $table_name,
        $version_id,
        $column_name,
        $old_value,
        $new_value,
        $action,
        $customer_id
    ) {

        $history = new CustomerHistory();
        $history->customer_version_id = $version_id;
        $history->table_name = $table_name;
        $history->column_name = $column_name;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->action = $action;
        $history->customer_id = $customer_id;
        $history->save();
    }

    public function getContactsForHistoryAttribute($value)
    {
        $all_contacts = CustomerContact::where('customer_id', $this->id)->with(['customer_contact_accounts'])->get();
        $contacts = [];
        foreach ($all_contacts as $item) {
            $item_contact = [
                'id' => $item->id,
                'fullname' => $item->fullname,
                'date_of_birth' => $item->date_of_birth,
                'phones' => $item->phones,
                'email' => $item->email,
                'identity_card_number' => $item->identity_card_number,
                'role' => $item->role,
                // 'account_number' => $item->account_number,
                // 'account_name' => $item->account_name,
                // 'bank_name' => $item->bank_name,
                // 'bank_province_id' => $item->bank_province ? $item->bank_province->name : '',
                'customer_contact_accounts' => $item->customer_contact_accounts ? implode(' | ', array_map(function($obj) {
                    return implode(', ', (array) $obj);
                }, $item->customer_contact_accounts->toArray())) : '',
            ];
            $contacts[] = $item_contact;
        }
        return $contacts;
    }

    public function getDeliveryPlacesForHistoryAttribute($value)
    {
        $all_places = DeliveryPlace::where('customer_id', $this->id)->with([
            'nation',
            'province',
            'district',
            'ward',
            'hamlet'
        ])->get();
        $places = [];
        foreach ($all_places as $item) {
            $item_place = [
                'id' => $item->id,
                'nation' => $item->nation ? $item->nation->name : '',
                'province' => $item->province ? $item->province->name : '',
                'district' => $item->district ? $item->district->name : '',
                'ward' => $item->ward ? $item->ward->name : '',
                'hamlet' => $item->hamlet ? $item->hamlet->name : '',
                'apartment_number' => $item->apartment_number,
            ];
            $places[] = $item_place;
        }
        return $places;
    }

    public static function getDataForHistory($id)
    {
        return self::where('id', $id)->with(
            [
                'contacts',
                'deputies',
                'customer_groups',
                'customer_vehicle_manufacts',
                'customer_accounts',
                'delivery_places' => function ($q) {
                    $q->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                }
            ])->first();
    }

    public static function searchByFilter($filter)
    {
        $customers = Customer::select([
            'id',
            'tax_code',
            'mobile',
            'code',
            'fullname',
            'customer_type',
            'status',
            'apartment_number',
            'nation_id',
            'province_id',
            'district_id',
            'ward_id',
            'hamlet_id',
            'created_by',
            'updated_by',
            'created_at',
            'customer_group_id',
            'gara_name',
            'short_name',
            'invoice_export_address',
            'parent_id',
        ])->with([
            'nation',
            'province',
            'district',
            'ward',
            'hamlet',
            'employee_create',
            'employee_update',
            'customer_groups',
            'customer_vehicle_manufacts'
        ]);

        $user = Auth::user();
        if ($user->can('Xem tất cả khách hàng')) {
            if (!empty($filter->company) || !empty($filter->department)) {
                $customers->where(function ($query) use ($user, $filter) {
                    $query->whereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('service_quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('wr_service_quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('firm_quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    });
                });
            }

            if (!empty($filter->member)) {
                $created_by = $filter->member;
                $customers->where(function ($query) use ($created_by) {
                    $query->whereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('service_quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('wr_service_quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('firm_quotations')
                            ->where('created_by', $created_by);
                    });
                });
            }

        } elseif ($user->can('Xem tất cả khách hàng của công ty')) {
            $customers->where(function ($query) use ($user) {
                $query->whereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('quotations')
                        ->where('company_id', $user->info->company_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('service_quotations')
                        ->where('company_id', $user->info->company_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('wr_service_quotations')
                        ->where('company_id', $user->info->company_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('firm_quotations')
                        ->where('company_id', $user->info->company_id);
                });
            });

            if (!empty($filter->company) || !empty($filter->department)) {
                $customers->where(function ($query) use ($user, $filter) {
                    $query->whereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('service_quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                            $q->select('customer_id')
                                ->from('wr_service_quotations');
                            if ($filter->company) {
                                $q->where('company_id', $filter->company);
                            }
                            if ($filter->department) {
                                $q->where('department_id', $filter->department);
                            }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('firm_quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    });
                });
            }


            if (!empty($filter->member)) {
                $created_by = $filter->member;
                $customers->where(function ($query) use ($created_by) {
                    $query->whereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('service_quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('wr_service_quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('firm_quotations')
                            ->where('created_by', $created_by);
                    });
                });
            }

        } elseif ($user->can('Xem tất cả khách hàng của phòng ban')) {
            $customers->where(function ($query) use ($user) {
                $query->whereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('quotations')
                        ->where('department_id', $user->info->department_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('service_quotations')
                        ->where('department_id', $user->info->department_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('wr_service_quotations')
                        ->where('department_id', $user->info->department_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('firm_quotations')
                        ->where('department_id', $user->info->department_id);
                });
            });

            if (!empty($filter->company) || !empty($filter->department)) {
                $customers->where(function ($query) use ($user, $filter) {
                    $query->whereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('service_quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('wr_service_quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    })->orWhereIn('id', function ($q) use ($user, $filter) {
                        $q->select('customer_id')
                            ->from('firm_quotations');
                        if ($filter->company) {
                            $q->where('company_id', $filter->company);
                        }
                        if ($filter->department) {
                            $q->where('department_id', $filter->department);
                        }
                    });
                });
            }

            if (!empty($filter->member)) {
                $created_by = $filter->member;
                $customers->where(function ($query) use ($created_by) {
                    $query->whereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('service_quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('wr_service_quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('firm_quotations')
                            ->where('created_by', $created_by);
                    });
                });
            }

        } elseif ($user->can('Xem tất cả khách hàng của bộ phận')) {
            $customers->where(function ($query) use ($user) {
                $query->whereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('quotations')
                        ->where('part_id', $user->info->part_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('service_quotations')
                        ->where('part_id', $user->info->part_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('wr_service_quotations')
                        ->where('part_id', $user->info->part_id);
                })->orWhereIn('id', function ($q) use ($user) {
                    $q->select('customer_id')
                        ->from('firm_quotations')
                        ->where('part_id', $user->info->part_id);
                });
            });

            if (!empty($filter->member)) {
                $created_by = $filter->member;
                $customers->where(function ($query) use ($created_by) {
                    $query->whereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('service_quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('wr_service_quotations')
                            ->where('created_by', $created_by);
                    })->orWhereIn('id', function ($q) use ($created_by) {
                        $q->select('customer_id')
                            ->from('firm_quotations')
                            ->where('created_by', $created_by);
                    });
                });
            }

        } else {
            if (!empty($filter->member)) {
                $created_by = $filter->member;
            } else {
                $created_by = $user->id;
            }
            $customers->where(function ($query) use ($created_by) {
                $query->whereIn('id', function ($q) use ($created_by) {
                    $q->select('customer_id')
                        ->from('quotations')
                        ->where('created_by', $created_by);
                })->orWhereIn('id', function ($q) use ($created_by) {
                    $q->select('customer_id')
                        ->from('service_quotations')
                        ->where('created_by', $created_by);
                })->orWhereIn('id', function ($q) use ($created_by) {
                    $q->select('customer_id')
                        ->from('wr_service_quotations')
                        ->where('created_by', $created_by);
                })->orWhereIn('id', function ($q) use ($created_by) {
                    $q->select('customer_id')
                        ->from('firm_quotations')
                        ->where('created_by', $created_by);
                });
            });

        }


        $group = $filter->group;
        if (!empty($group)) {
            $customers = $customers->whereHas('customer_groups', function ($q) use ($group) {
                $q->where('customer_groups.id', '=', $group);
            });
        }

        if (!empty($filter->tax_code)) {
            $customers = $customers->where(function ($q) use ($filter) {
                $q->where('tax_code', 'like', '%' . $filter->tax_code . '%')
                    ->orWhere('mobile', 'like', '%' . $filter->tax_code . '%');
            });
        }

        if (!empty($filter->name)) {
            $customers = $customers->where('fullname', 'like', '%' . $filter->name . '%');
        }

        if (!empty($filter->identity_card_number)) {
            $customers = $customers->where('identity_card_number', 'like', '%' . $filter->identity_card_number . '%');
        }

        if (!empty($filter->gara_name)) {
            $customers = $customers->where('gara_name', 'like', '%' . $filter->gara_name . '%');
        }

        if (!empty($filter->code)) {
            $customers = $customers->where('code', 'like', '%' . $filter->code . '%');
        }

        if (!empty($filter->type)) {
            $customers = $customers->where('customer_type', '=', $filter->type);
        }

        if (!empty($filter->vehicle_manufact_id)) {
            $customer_has_vehicle_manufact = CustomerHasVehicleManufact::where('vehicle_manufact_id', $filter->vehicle_manufact_id)->pluck('customer_id')->toArray();
            $customers = $customers->whereIn('id', $customer_has_vehicle_manufact);
        }

        if (!empty($filter->created_by)) {
            $customers = $customers->where(function ($q) use ($filter) {
                $q->where(function ($q) use ($filter) {
                    $q->where('created_by', $filter->created_by)
                        ->where('updated_by', null);
                })->orWhere('updated_by', $filter->created_by);
            });
        }

        if ($filter->status === '0' || !empty($filter->status)) {
            $customers = $customers->where('status', '=', $filter->status);
        }

        if (!empty($filter->nationality)) {
            $customers = $customers->where('nation_id', $filter->nationality);
        }

        if (!empty($filter->province)) {
            $customers = $customers->where('province_id', $filter->province);
        }

        if (!empty($filter->is_manufacturer)) {
            $customers = $customers->where('is_manufacturer', $filter->is_manufacturer);
        }

        if (!empty($filter->level_agent)) {
            $customers = $customers->where('level_agent', $filter->level_agent);
        }


        if (empty($filter->order)) {
            $customers = $customers->orderBy('created_at', 'DESC');
        }

        return $customers;
    }

    public static function getDeclareLimitDebt($request) {
        $company_id = auth()->user()->info->company_id;
        $customer = Customer::query()->with(['declare_limit_debt.company', 'declare_limit_debt' => function ($sql) use ($company_id) {
            if (auth()->user()->can('Quản lý khai báo hạn mức công nợ khách hàng') && !auth()->user()->can('Xem khai báo hạn mức công nợ khách hàng')) {
                $sql->where('company_id', $company_id)->get();
            }
        }]);

        if ($request->get('customer_id')) {
            $customer->where('id', $request->customer_id);
        }

        return $customer->paginate($request->per_page, ['*'], 'page', $request->current_page);
    }

    public static function searchCustomerByKeywords($keywords, $all = false)
    {
        if ($all) {
            $customer = DB::table('customers');
        } else {
            $customer = Customer::query();
        }
        $customer = $customer->select(['id', 'tax_code', 'mobile', 'code', 'fullname', DB::raw('CONCAT(code, " - ", fullname) as text')])
            ->where(function ($q) use ($keywords) {
                $q->orWhere('fullname', 'like', '%' . $keywords . '%')
                    ->orWhere('mobile', 'like', '%' . $keywords . '%')
                    ->orWhere('code', 'like', '%' . $keywords . '%');
            })

            ->orderBy('created_at', 'DESC');

        if(strlen($keywords) < 3) {
            return $customer->limit(20)->get();
        } else {
            return $customer->get();
        }
    }



    public static function getForSelect()
    {
        return self::where('status', 1)->select(['id', DB::raw('CONCAT(code, " - ", fullname) as name')])->get();
    }

    public static function getParent()
    {
        return self::where('status', 1)
            ->where('parent_id', null)
            ->where('customer_type', 2)
            ->select(['id', 'fullname', 'tax_code'])
            ->get();
    }

    public function getNoRequireVatAttribute()
    {
        foreach ($this->customer_groups as $g) {
            if ($g->no_require_vat) {
                return true;
            }
        }
        return false;
    }


    public static function getListProductOfCustomer($customer_id) {
        $product_type = ['tool_and_device', 'product', 'tool', 'accessories', 'product_wait_build'];
        $customer = Customer::where('id', $customer_id)
            ->with(['deputies', 'group', 'nation', 'province', 'district'])
            ->firstOrFail();

        $externalEquipments = ExternalEquipment::query()
            ->with(['product', 'product.model', 'supplier', 'product.brand', 'product.units'])
            ->whereHas('product', function($q) use ($product_type) {
                $q->whereIn('product_type', $product_type);
            })
            ->where('customer_id', $customer->id)->get();

        $oldEquipments = EquipmentOld::query()
            ->with(['product', 'product.model', 'product.brand', 'product.units'])
            ->whereHas('product', function($q) use ($product_type) {
                $q->whereIn('product_type', $product_type);
            })
            ->where('customer_id', $customer->id)->groupBy('product_id')->orderByDesc('product_export_date')->get();

        $oldEquipments = $oldEquipments->map(function ($item) {
            $item->product_export_date = $item->product_export_date ? Carbon::parse($item->product_export_date)->format('d/m/Y') : null;
            return $item;
        });

        $request = new Request([
            'customer_id'   => $customer_id,
        ]);

        $data = ProductExportRequest::getReportDetailData($request, $product_type)->get()->toArray();

        $result = [];

        if (auth()->user()) {
            $companyName = auth()->user()->info->company->name ?? '';
        } else {
            $companyName = '';
        }

        $device_error_products = DeviceErrorProduct::all()->toArray();
        $device_error_product_collect = collect($device_error_products);
        $device_errors = DeviceError::with([
            'device_error_costs' => function($q4) {
                $q4->with('cost');
            },
            'device_error_products' => function($q) {
                $q->with([
                    'product' => function($q1) {
                        $q1->with(['baseUnitCondition' => function ($q2) {
                            $q2->with(['unit', 'unit_price']);
                        }
                    ]);
                }]);
            }])
            ->get();

        $device_error_collect = collect($device_errors);

        $allData = array_merge($data, $oldEquipments->map(function ($d) {
            $product = $d->product;
            $product->qty = $d->qty;
            return $product;
        })->toArray());

        $mergedItems = [];

        foreach ($allData as $obj) {
            $key = ($obj->product_id ?? $obj['id']) . '-' . ($obj->product_code ?? $obj['code']) . '-' . ($obj->product_name ?? $obj['name']);

            if (!isset($mergedItems[$key])) {
                $mergedItems[$key] = [
                    'code' => $obj->product_code ?? $obj['code'],
                    'product_name' => $obj->product_name ?? $obj['name'],
                    'product_id' => $obj->product_id ?? $obj['id'],
                    'brand_id' => $obj->brand_id ?? $obj['brand_id'],
                    'brand_name' => $obj->brand_name ?? $obj['brand']['name'],
                    'model_id' => $obj->model_id ?? $obj['model_id'],
                    'model_name' => $obj->model_name ?? $obj['model']['name'],
                    'serial' => null,
                    'qty' => $obj->exported_qty ?? $obj['qty'],
                    'handover_acceptance_record_code' => $obj->handover_acceptance_record_code ?? null,
                    'supplier_id' => null,
                    'supplier_name' => $companyName,
                    'product_type' => $obj->product_type ?? $obj['product_type'],
                    'product_type_name' => 'Tân Phát',
                    'type' => 'tp',
                    'type_text' => 'Tân Phát',
                ];
                $mergedItems[$key] += self::getUnitAndErrors($obj, $obj->product_id ?? $obj['id'], $device_error_product_collect, $device_error_collect);
            } else {
                $mergedItems[$key]['qty'] += $obj->exported_qty ?? $obj['qty'];
            }
        }

        // foreach ($data as $obj) {
        //     $key = $obj['product_id'] . '-' . $obj['product_code'] . '-' . $obj['product_name'];

        //     if (!isset($mergedItems[$key])) {
        //         $mergedItems[$key] = [
        //             'code' => $obj['product_code'],
        //             'product_name' => $obj['product_name'],
        //             'product_id' => $obj['product_id'],
        //             'brand_id' => $obj['brand_id'],
        //             'brand_name' => $obj['brand_name'],
        //             'model_id' => $obj['model_id'],
        //             'model_name' => $obj['model_name'],
        //             'serial' => null,
        //             'qty' => $obj['exported_qty'],
        //             'handover_acceptance_record_code' => $obj['handover_acceptance_record_code'],
        //             'supplier_id' => null,
        //             'supplier_name' => $companyName,
        //             'product_type' => $obj['product_type'],
        //             'product_type_name' => 'Tân Phát',
        //             'type' => 'tp',
        //             'type_text' => 'Tân Phát',
        //         ];
        //         $mergedItems[$key] += self::getUnitAndErrors($obj, $obj['product_id'], $device_error_product_collect, $device_error_collect);
        //     } else {
        //         $mergedItems[$key]['qty'] += $obj['exported_qty'];
        //     }
        // }

        // foreach ($oldEquipments as $data) {
        //     $obj = $data->product;
        //     $key = $obj->id . '-' . $obj->code . '-' . $obj->name;

        //     if (!isset($mergedItems[$key])) {
        //         $mergedItems[$key] = [
        //             'code' => $obj->code,
        //             'product_name' => $obj->name,
        //             'product_id' => $obj->id,
        //             'brand_id' => $obj->brand_id,
        //             'brand_name' => $obj->brand->name,
        //             'model_id' => $obj->model_id,
        //             'model_name' => $obj->model->name,
        //             'serial' => null,
        //             'qty' => $data->qty,
        //             'handover_acceptance_record_code' => null,
        //             'supplier_id' => null,
        //             'supplier_name' => $companyName,
        //             'product_type' => $obj->product_type,
        //             'product_type_name' => 'Tân Phát', // Tân Phát (xuất ngoài phần mềm)
        //             'type' => 'tp', // tpc
        //             'type_text' => 'Tân Phát', // Tân Phát (xuất ngoài phần mềm)
        //         ];
        //         $mergedItems[$key] += self::getUnitAndErrors($obj, $obj->id, $device_error_product_collect, $device_error_collect);
        //     } else {
        //         $mergedItems[$key]['qty'] += $data->qty;
        //     }
        // }

        $result = array_values($mergedItems);

        foreach ($externalEquipments as $data) {
            $obj = $data->product;

            $item = [
                'code' => $obj['code'],
                'product_name' => $obj['name'],
                'product_no_sale_name' => $data['product_no_sale_name'],
                'product_id'=> $obj['id'],
                'brand_id' => $obj['brand_id'],
                'brand_name' => $obj['brand']['name'] ?? null,
                'model_id' => $obj['model_id'],
                'model_name' => $obj['model']['name'],
                'serial' => null,
                'qty' => $data->qty,
                'handover_acceptance_record_code' => null,
                'supplier_id' => $data['supplier_id'],
                'supplier_name' => @$data['supplier']['fullname'] ? $data['supplier']['fullname'] : '',
                'product_type' => $obj['product_type'],
                'product_type_name' => 'NCC khác',
                'type' => 'ncck',
                'type_text' => 'Nhà cung cấp khác',
            ];

            $unitAndErrors = self::getUnitAndErrors($obj, $obj['id'], $device_error_product_collect, $device_error_collect);
            $item += $unitAndErrors;

            array_push($result, $item);
        }

        $result_products = [];
        if (auth()->user()) {
            for ($i = 0; $i < count($result); $i++) {
                $result[$i]['services'] = Product::getListService($result[$i]['product_id']);
                if (count($result[$i]['services']) > 0) array_push($result_products, $result[$i]);
            }
        }
        $costs = [
            [
                'cost_id' => 1
            ],
            [
                'cost_id' => 2
            ],
            [
                'cost_id' => 3
            ],
            [
                'cost_id' => 4
            ],
            [
                'cost_id' => 5
            ],
        ];

        // lấy danh sách serial của thiết bị và của kh này
        $result = array_map(function ($item) use ($customer_id) {
            $item['serials'] = Serial::getSerialForProductOfCustomer($item['product_id'], $item['product_name'], $item['type'], @$item['product_no_sale_name'] ?? null, $customer_id, $item['supplier_id'], true, null, true);
            $item['add_serial'] = false;
            return $item;
        }, $result);

        return $result;
    }

    // Hàm chung để lấy thông tin về đơn vị và lỗi thiết bị
    private static function getUnitAndErrors($obj, $product_id, $device_error_product_collect, $device_error_collect) {
        $deviceErrorIds = $device_error_product_collect->where('product_id', $product_id)->pluck('device_error_id')->toArray();

        $device_errors = $device_error_collect->whereIn('id', $deviceErrorIds)
            ->map(function ($error) {
                return (object) $error;
            })
            ->values(); // Trả về collection của device_errors dưới dạng object

        // Lấy danh sách các units
        $units = collect($obj->units ?? [])->map(function ($u) {
            return [
                'unit_id' => $u->unit_id,
                'name' => optional($u->unit)->name,
            ];
        });

        return ['units' => $units, 'device_errors' => $device_errors];
    }

}
