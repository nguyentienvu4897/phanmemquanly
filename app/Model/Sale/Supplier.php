<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\District;
use App\Model\Common\Hamlet;
use App\Model\Common\Nation;
use App\Model\Common\PickUpAddress;
use App\Model\Common\Province;
use App\Model\Common\Ward;
use Carbon\Carbon;
use DB;
use GuzzleHttp\Psr7\Request;

class Supplier extends BaseModel
{
    protected $table = "customers";

    public function newQuery()
    {
        $query = parent::newQuery();
        return $query->where('is_supplier', true);
    }

    public const CA_NHAN = 1;
    public const TO_CHUC = 2;
    public const NUOC_NGOAI = 3;

    public static function boot()
    {
        parent::boot();
        self::saving(function ($model) {
            $model->fullname = mb_strtoupper($model->fullname, "UTF-8");
            $model->account_name = mb_strtoupper($model->account_name, "UTF-8");
            $model->bank_name = mb_strtoupper($model->bank_name, "UTF-8");
        });
    }

    protected $ignoreProperties = ['id', 'created_by', 'updated_by', 'created_at', 'updated_at'];
    public $ignorePropertiesOnType = [
        1 => ['tax_code', 'invoice_export_address', 'fax', 'address_text'],
        2 => ['identity_card_number', 'date_of_birth', 'address_text'],
        3 => [
            'tax_code',
            'invoice_export_address',
            'nation_id',
            'province_id',
            'district_id',
            'ward_id',
            'hamlet_id',
            'apartment_number',
            'account_name',
            'account_number',
            'bank_name',
            'bank_province_id',
            'bank_branch',
            'identity_card_number',
            'date_of_birth'
        ]
    ];
    protected $types = [
        1 => 'Cá nhân',
        2 => 'Tổ chức',
        3 => 'Nước ngoài'
    ];



    protected $appends = ['type'];

    public function canDelete()
    {
        return false;
    }

    public function buyer()
    {
        return $this->belongsTo('App\Employee', 'buyer_id', 'id');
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
        return $this->hasMany('App\Model\Sale\SupplierDeputy', 'supplier_id', 'id');
    }

    public function contacts()
    {
        return $this->hasMany('App\Model\Sale\SupplierContact', 'supplier_id', 'id');
    }

    public function groups()
    {
        return $this->belongsToMany('App\Model\Sale\CustomerGroup', 'App\Model\Sale\SupplierHasGroup', 'supplier_id',
            'customer_group_id');
    }

    public function supplier_banks()
    {
        return $this->hasMany('App\Model\Sale\SupplierBank', 'supplier_id', 'id');
    }

    public function histories()
    {
        return $this->hasMany(SupplierHistory::class);
    }

    public function versions()
    {
        return $this->hasMany(SupplierVersion::class);
    }

    public function bank_province()
    {
        return $this->belongsTo(Province::class, 'bank_province_id', 'id');
    }

    public function pick_up_addresses()
    {
        return $this->hasMany(PickUpAddress::class, 'supplier_id', 'id');
    }

    public function getTypeAttribute()
    {
        return $this->customer_type;
    }

    public function syncContacts($contacts)
    {
        if ($contacts != null) {
            $exists = array_filter(array_map("getId", $contacts));
            SupplierContact::where('supplier_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($contacts as $item) {
                $contact = null;
                if (isset($item['id'])) {
                    $contact = SupplierContact::find($item['id']);
                    $exists[] = $item['id'];
                }
                if (!$contact) {
                    $contact = new SupplierContact();
                }

                $contact->fullname = $item['fullname'];
                $contact->date_of_birth = isset($item['date_of_birth']) ? Carbon::parse($item['date_of_birth']) : null;
                $contact->phones = join(", ", $item['phones']);
                $contact->email = $item['email'] ?? null;
                $contact->role = $item['role'];
                $contact->identity_card_number = $item['identity_card_number'] ?? null;
                if ($this->type == Supplier::TO_CHUC) {
                    $contact->account_number = $item['account_number'] ?? "";
                    $contact->account_name = $item['account_name'] ?? "";
                    $contact->bank_name = $item['bank_name'] ?? "";
                    $contact->bank_province_id = $item['bank_province_id'] ?? null;
                    $contact->bank_branch = $item['bank_branch'] ?? "";
                }
                $contact->supplier_id = $this->id;

                $contact->save();
            }
        }
    }

    public function getAddressAttribute($value)
    {
        return $this->type == self::NUOC_NGOAI ? $this->address_text :
            ($this->apartment_number ? $this->apartment_number . " " : "") .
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
            SupplierDeputy::where('supplier_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($deputies as $item) {
                $deputy = null;
                if (isset($item['id'])) {
                    $deputy = SupplierDeputy::find($item['id']);
                }
                if (!$deputy) {
                    $deputy = new SupplierDeputy();
                }

                $deputy->name = $item['name'];
                $deputy->role = $item['role'];
                $deputy->supplier_id = $this->id;

                $deputy->save();
            }
        }
    }

    public function syncBanks($banks, $is_main = true)
    {
        if ($banks != null) {
            $exists = array_filter(array_map("getId", $banks));
            SupplierBank::where('supplier_id', '=', $this->id)->whereNotIn('id', $exists)->where('is_main',
                $is_main)->delete();
            foreach ($banks as $item) {
                $bank = null;
                if (isset($item['id'])) {
                    $bank = SupplierBank::find($item['id']);
                }
                if (!$bank) {
                    $bank = new SupplierBank();
                }

                $bank->bank_name = $item['bank_name'];
                $bank->account_name = setDefault($item, 'account_name');
                $bank->account_number = setDefault($item, 'account_number');
                $bank->swift_code = $item['swift_code'];
                $bank->bic_code = $item['bic_code'] ?? '';
                $bank->iban = $item['iban'] ?? '';
                $bank->address = $item['address'];
                $bank->is_main = $is_main;
                $bank->supplier_id = $this->id;

                $bank->save();
            }
        }
    }

    public function createHistoryBanks($banks, $version, $is_main)
    {
        $origin_banks = $this->supplier_banks()->where('is_main', $is_main)->get();
        $banks_olds = [];
        foreach ($origin_banks as $item) {
            $item_bank_old = [
                'bank_name' => $item->bank_name,
                'account_name' => $item->account_name,
                'account_number' => $item->account_number,
                'swift_code' => $item->swift_code,
                'bic_code' => $item->bic_code,
                'iban' => $item->iban,
                'address' => $item->address,
            ];
            $banks_olds[] = $item_bank_old;
        }

        $bank_news = [];
        if (is_array($banks)) {
            foreach ($banks as $item) {
                $item_bank_new = [
                    'bank_name' => $item['bank_name'] ?? '',
                    'account_name' => $item['account_name'] ?? '',
                    'account_number' => $item['account_number'] ?? '',
                    'swift_code' => $item['swift_code'] ?? '',
                    'bic_code' => $item['bic_code'] ?? '',
                    'iban' => $item['iban'] ?? '',
                    'address' => $item['address'] ?? '',
                ];
                $bank_news[] = $item_bank_new;
            }
        }
        $table_name = $is_main ? 'supplier_banks' : 'supplier_banks_middle';
        // Lưu lịch sử
        if (!array_equal_assoc($banks_olds, $bank_news)) {
            self::createHistoryRecord(
                $table_name, $version->id, $table_name,
                json_encode($banks_olds), json_encode($bank_news), 1, $this->id
            );
        }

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
                            $old_value = $this->types[$old_value];
                        }
                        if ($new_value) {
                            $new_value = $this->types[$new_value];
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
                }

                self::createHistoryRecord('suppliers', $version, $key, $old_value, $new_value, 1, $this->id);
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
        $supplier_id
    ) {

        $history = new SupplierHistory();
        $history->supplier_version_id = $version_id;
        $history->table_name = $table_name;
        $history->column_name = $column_name;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->action = $action;
        $history->supplier_id = $supplier_id;
        $history->save();
    }

    public function getContactsForHistoryAttribute($value)
    {
        $all_contacts = SupplierContact::where('supplier_id', $this->id)->with(['bank_province'])->get();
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
                'account_number' => $item->account_number,
                'account_name' => $item->account_name,
                'bank_name' => $item->bank_name,
                'bank_province_id' => $item->bank_province ? $item->bank_province->name : '',
                'bank_branch' => $item->bank_branch
            ];
            $contacts[] = $item_contact;
        }
        return $contacts;
    }

    public static function getDataForHistory($id)
    {
        return self::where('id', $id)->with(['contacts', 'deputies', 'groups'])->firstOrFail();
    }

    public static function searchByFilter($filter)
    {
        $suppliers = Supplier::with([
            'nation',
            'province',
            'district',
            'ward',
            'hamlet',
            'employee_create',
            'employee_update',
            'groups',
            'buyer'
        ]);

        $group = $filter->group;
        if (!empty($group)) {
            $suppliers = $suppliers->whereHas('groups', function ($q) use ($group) {
                $q->where('customer_groups.id', '=', $group);
            });
        }

        if (!empty($filter->tax_code)) {
            $suppliers = $suppliers->where('tax_code', 'like', '%' . $filter->tax_code . '%');
        }

        if (!empty($filter->name)) {
            $suppliers = $suppliers->where('fullname', 'like', '%' . $filter->name . '%');
        }

        if (!empty($filter->code)) {
            $suppliers = $suppliers->where('code', 'like', '%' . $filter->code . '%');
        }

        if (!empty($filter->type)) {
            $suppliers = $suppliers->where('customer_type', '=', $filter->type);
        }


        if (!empty($filter->buyer_id)) {
            $suppliers = $suppliers->where('buyer_id', '=', $filter->buyer_id);
        }

        if ($filter->status === '0' || !empty($filter->status)) {
            $suppliers = $suppliers->where('status', '=', $filter->status);
        }

        if (!empty($filter->province)) {
            $suppliers = $suppliers->where('province_id', $filter->province);
        }

        if (empty($filter->order)) {
            $suppliers = $suppliers->orderBy('created_at', 'DESC');
        }

        return $suppliers;
    }

    public static function searchPickUpAddress($request) {
        $query = Supplier::query()->with([
            'pick_up_addresses'
        ])
        ->where('status', 1);
        if ($request->supplier_id) {
            $query->where('id', $request->supplier_id);
        }
        return $query->paginate($request->per_page, ['*'], 'page', $request->current_page);
    }

    public static function getData($id)
    {
        return self::where('id', $id)
            ->with(['supplier_banks', 'deputies'])
            ->orderBy('updated_at', 'desc')
            ->firstOrFail();
    }

    public static function getForSelect($types = null)
    {
        $result = self::query()->with(['buyer.info'])
        ->where('status', 1);

        if ($types) {
            $result = $result->whereIn('customer_type', $types);
        }

        return $result->select(['id', DB::raw('CONCAT(code, " - ", fullname) as name'), 'fullname', 'short_name', 'buyer_id', 'code'])
            ->orderBy('fullname', 'ASC')
            ->get();
    }

    public static function searchSuppliersByKeywords($keywords)
    {
        $q = self::query()
            ->select(['id', 'fullname as name', 'fullname', 'short_name']);
        if ($keywords) {
            $q->where('name', 'like', '%' . $keywords . '%')
                ->orWhere('code', 'like', '%' . $keywords . '%');
        }
        return $q
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get();
    }

    public function getPaymentMoney()
    {
        $status = true;
        $message = '';
        $account = Account::query()->where('identify_number', 3311)->first();
        if (!$account) {
            $status = false;
            $message = 'Tài khoản 3311 không tồn tại';
        }
        $account_details = AccountDetail::query()->where('supplier_id', $this->id)->where('account_id', $account->id)->get();
        $result = 0;
        foreach ($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result += $account_detail->money_value_exchange;
            }
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result -= $account_detail->money_value_exchange;
            }
        }
        return [$status, $message, $result];
    }

    public static function searchSupplierByKeywords($keywords)
    {

        $customer = Supplier::query();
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

    public static function searchSupplierAppendAddressByKeywords($keywords)
    {
        $customer = Supplier::query();
        $customer = $customer->select(['id', 'tax_code', 'mobile', 'fullname', 'id', 'code', 'short_name', 'customer_type', 'nation_id', 'province_id', 'district_id',
        'ward_id', 'hamlet_id', 'apartment_number', 'email', 'account_name',   'bank_name',
        'bank_province_id', 'account_number',
        'bank_branch', 'gara_name', 'type_calculate_interest', 'limit_export_debt', 'limit_interest_bearing_debt', 'is_manufacturer', DB::raw('CONCAT(code, " - ", fullname) as text')])
            ->with(['supplier_banks', 'deputies', 'nation', 'province', 'contacts', 'bank_province'])
            ->where(function ($q) use ($keywords) {
                $q->orWhere('fullname', 'like', '%' . $keywords . '%')
                    ->orWhere('mobile', 'like', '%' . $keywords . '%')
                    ->orWhere('code', 'like', '%' . $keywords . '%');
            })

            ->orderBy('created_at', 'DESC');

        if(strlen($keywords) < 3) {
            $customer = $customer->limit(20)->get();
        } else {
            $customer =  $customer->get();
        }
        foreach ($customer as $key => $c) {
            $address = $c->address;
            $customer[$key]->address = $address;
        }
        return $customer;
    }

    public static function searchSupplierNationByKeywords($keywords)
    {

        $customer = Supplier::query();
        $customer = $customer->select(['id', 'tax_code', 'mobile', 'code', 'fullname', DB::raw('CONCAT(code, " - ", fullname) as text')])
            ->where(function ($q) use ($keywords) {
                $q->orWhere('fullname', 'like', '%' . $keywords . '%')
                    ->orWhere('mobile', 'like', '%' . $keywords . '%')
                    ->orWhere('code', 'like', '%' . $keywords . '%');
            })
            ->where('customer_type', 3)
            ->orderBy('created_at', 'DESC');

        if(strlen($keywords) < 3) {
            return $customer->limit(20)->get();
        } else {
            return $customer->get();
        }
    }
}
