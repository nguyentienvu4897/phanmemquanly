<?php

namespace App\Model\Common;

use App\BaseModel;
use App\Model\Accounting\Bank;
use App\Model\Accounting\BankBranch;
use App\Model\Common\CompanyAccount;
use App\Model\Common\EmployeeInfo;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\Warehouse;
use App\Employee;
use Carbon\Carbon;
use DB;

class Company extends BaseModel
{
    protected $table = 'companies';

    protected $guarded = [];

    public const GIA_DICH_VU = 99;

    public function canDelete()
    {
        return false;
    }

    public static function boot()
    {
        parent::boot();

        self::saving(function ($model) {
            $model->name = mb_strtoupper($model->name, "UTF-8");
            $model->english_name = mb_strtoupper($model->english_name, "UTF-8");
        });
    }

    protected $casts = [
        'prepick_contract_types' => 'json'
    ];

    public function accounts()
    {
        return $this->hasMany('App\Model\Common\CompanyAccount', 'company_id', 'id');
    }

    public function warehouses()
    {
        return $this->hasMany('App\Model\Warehouse\Warehouse', 'company_id', 'id');
    }

    public function accounting_warehouse()
    {
        return $this->hasMany(AccountingWarehouse::class, 'company_id', 'id');
    }

    public function promo_warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'promo_warehouse_id', 'id');
    }

    public function deputy_role_obj()
    {
        return $this->belongsTo('App\Model\Common\Role', 'deputy_role', 'id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'id');
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class, 'ward_id', 'id');
    }

    public function hamlet()
    {
        return $this->belongsTo(Hamlet::class, 'hamlet_id', 'id');
    }

    public function intervalCustomerCare()
    {
        return $this->hasMany(CompanyIntervalCustomerCare::class, 'company_id');
    }

    public static function getAccountFroms()
    {
        $auth = auth()->user();

        $accounts = $auth->info->company ? $auth->info->company->accounts()->with(['currency'])->whereNotNull('bank_id')->get() : [];

        return $accounts ?? [];
    }

    public function getPromoWarehouseIdsAttribute($value)
    {
        return $value ? json_decode($value) : [];
    }

    public function setPromoWarehouseIdsAttribute($value)
    {
        return $this->attributes['promo_warehouse_ids'] = json_encode($value, true);
    }

    /**
     * @return HasMany
     */
    public function productTypes()
    {
        return $this->hasMany(CompanyProductTypes::class);
    }

    /**
     * @return HasMany
     */
    public function ruleCommissions()
    {
        return $this->hasMany(CompanyRuleCommission::class)->orderBy('room_qty');
    }

    /**
     * @return HasMany
     */
    public function priceTypes()
    {
        return $this->hasMany(CompanyPriceTypes::class);
    }

    public function syncProductTypes($product_types)
    {
        $this->productTypes()->delete();
        foreach ($product_types as $product_type) {
            $row = new CompanyProductTypes();
            $row->company_id = $this->id;
            $row->product_type_id = $product_type['product_type_id'];
            $row->name = $product_type['name'];
            $row->coefficient = $product_type['coefficient'];
            $row->save();
        }
    }

    public function syncRuleCommissions($rule_commissions)
    {
        $this->ruleCommissions()->delete();
        foreach ($rule_commissions as $item) {
            $row = new CompanyRuleCommission();
            $row->company_id = $this->id;
            $row->room_qty = $item['room_qty'] ?? 0;
            $row->delivery_address = $item['delivery_address'] ?? '';
            $row->customer_address = $item['customer_address'] ?? '';
            $row->department_main_percent = $item['department_main_percent'] ?? 0;
            $row->department_support_percent_1 = $item['department_support_percent_1'] ?? 0;
            $row->department_support_percent_2 = $item['department_support_percent_2'] ?? 0;
            $row->save();
        }
    }

    public function saveHistoryChangeRegulation($companyId, $oldValues, $newValues, $originalProductTypes, $originalPriceTypes, $newProductTypes, $newPriceTypes, $data_include) {
        $diffs = [];
        unset($oldValues['created_at']);
        unset($oldValues['updated_at']);
        unset($newValues['updated_at']);
        unset($newValues['updated_at']);
        $time = Carbon::now()->format('Y-m-d H:i:s');
        $created_by = auth()->user()->id;
        foreach ($data_include as $key => $name) {
            if ($oldValues[$key] != $newValues[$key]) {
                $diffs[] = [
                    'company_id' => $companyId,
                    'field_name' => $key,
                    'name' => $name,
                    'value_before' => $oldValues[$key] ?? 0,
                    'value_after' => $newValues[$key],
                    'created_by' => $created_by,
                    'created_at' => $time,
                    'updated_at' => $time
                ];
            }
        }
        if ($originalPriceTypes) {
            foreach ($newPriceTypes as $itemN) {
                foreach ($originalPriceTypes as $itemO) {
                    if ($itemO['price_type_id'] == $itemN['price_type_id']) {
                        if ($itemO['coefficient'] != $itemN['coefficient']) {
                            $diffs[] = [
                                'company_id' => $companyId,
                                'field_name' => $itemN['price_type_id'],
                                'name' => $itemN['name'],
                                'value_before' => $itemO['coefficient'] ?? 0,
                                'value_after' => $itemN['coefficient'] ?? 0,
                                'created_by' => $created_by,
                                'created_at' => $time,
                                'updated_at' => $time
                            ];
                        }
                    }

                }
            }
        }
        if ($originalProductTypes) {
            foreach ($newProductTypes as $itemN) {
                foreach ($originalProductTypes as $itemO) {
                    if ($itemO['product_type_id'] == $itemN['product_type_id']) {
                        if ($itemO['coefficient'] != $itemN['coefficient']) {
                            $diffs[] = [
                                'company_id' => $companyId,
                                'field_name' => $itemN['product_type_id'],
                                'name' => $itemN['name'],
                                'value_before' => $itemO['coefficient'] ?? 0,
                                'value_after' => $itemN['coefficient'],
                                'created_by' => $created_by,
                                'created_at' => $time,
                                'updated_at' => $time
                            ];
                        }
                    }

                }
            }
        }
        CompanyRegulationHistory::insert($diffs);
    }

    public function syncPriceTypes($price_types)
    {
        $this->priceTypes()->delete();
        foreach ($price_types as $price_type) {
            $row = new CompanyPriceTypes();
            $row->company_id = $this->id;
            $row->price_type_id = $price_type['price_type_id'];
            $row->name = $price_type['name'];
            $row->coefficient = $price_type['coefficient'];
            $row->save();
        }
    }

    public static function getYears()
    {
        $result = [];
        $now_year = Carbon::now()->format('Y');
        $last_year = 1970;
        $future_year = $now_year + 25;
        for ($i = $last_year; $i <= $future_year; $i++) {
            $item = [
                'id' => $i,
                'name' => 'Năm '. $i
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public static function getNowYears($now_year = null)
    {
        $result = [];
        $current_year = $now_year ? $now_year : Carbon::now()->format('Y');  // Lấy năm hiện tại
        $future_year = Carbon::now()->addYears(10)->format('Y');
        for ($i = $current_year; $i <= $future_year; $i++) {
            $item = [
                'id' => (int) $i,
                'name' => 'Năm '. $i
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public static function getMonths()
    {
        $result = [];
        $months = [1,2,3,4,5,6,7,8,9,10,11,12];
        foreach ($months as $key => $month) {
            $item = [
                'id' => $key + 1,
                'name' => 'Tháng '. $month
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public static function getNowMonths($year)
    {
        $result = [];
        $current_year = Carbon::now()->format('Y');
        if ($year > $current_year) {
            $months = [1,2,3,4,5,6,7,8,9,10,11,12];
            foreach ($months as $key => $month) {
                $item = [
                    'month' => $month,
                ];
                array_push($result, $item);
            }
        } else {
            $currentMonth = Carbon::now()->format('m');
            $months = [1,2,3,4,5,6,7,8,9,10,11,12];
            foreach ($months as $key => $month) {
                if ($month >= $currentMonth) {
                    $item = [
                        'month' => $month,
                    ];
                    array_push($result, $item);
                }
            }
        }
        return $result;
    }

    public static function getQuarterly()
    {
        $result = [];
        $quarterly = [1,2,3,4];
        foreach ($quarterly as $key => $q) {
            $item = [
                'id' => $key + 1,
                'name' => 'Quý '. $q
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public static function getPeriods()
    {
        $year = Carbon::now()->format('Y');
        $company = auth()->user()->info->company;
        $configs = $company->config_settlement_period ? json_decode($company->config_settlement_period, true) : [];
        $config = [];
        foreach ($configs as $cf) {
            if ($cf['year'] == $year) $config = $cf['details'];
        }
        return $config ?? [];
    }

    public static function getMonthSalePlan()
    {
        $months = [];
        for ($month = 1; $month <= 12; $month++) {
            $months[] = ['month' => $month];
        }
        return $months;
    }

    public static function getAllPeriods()
    {
        $company = auth()->user()->info->company;
        $configs = $company->config_settlement_period ? json_decode($company->config_settlement_period, true) : [];
        return $configs ?? [];
    }

    public function syncAccounts($accounts) {
        if ($accounts != null) {
            $exists = array_filter(array_map("getId", $accounts));
            CompanyAccount::where('company_id', '=', $this->id)->whereNotIn('id', $exists)->delete();
            foreach ($accounts as $item) {
                $account = null;
                if (isset($item['id'])) {
                    $account = CompanyAccount::find($item['id']);
                }
                if (!$account) $account = new CompanyAccount();

                $account->account_number = $item['account_number'];
                $account->account_name = $item['account_name'];
                $account->bank_name = Bank::query()->find($item['bank_id'])->name;
                $account->bank_branch = BankBranch::query()->find($item['bank_branch_id'])->name;
                $account->bank_id = $item['bank_id'];
                $account->bank_branch_id = $item['bank_branch_id'];
                $account->company_id = $this->id;

                $account->save();
            }
        }
    }

    public static function topSaleReport($startDate, $endDate, $sort)
    {
        $select = ['companies.name as col_1', 'companies.deputy_name as col_2'];
        $select_union = ['companies.name as col_1', 'companies.deputy_name as col_2'];

        // sort = 1: sắp xếp theo sl báo giá
        // sort = 2: sắp xếp theo doanh số
        if ($sort == 1) {
            array_push($select, DB::raw("COUNT(*) as col_3"));
            array_push($select_union, DB::raw("COUNT(*) as col_3"));
        } else {
            array_push($select, DB::raw("SUM(quotations.total_cost) as col_3"));
            array_push($select_union, DB::raw("SUM(firm_quotations.total_cost) as col_3"));
        }

        $data = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('companies', 'employee_infos.company_id', '=', 'companies.id')
            ->leftJoin('quotations', 'employees.id', '=', 'quotations.created_by')
            ->select($select)
            ->where('quotations.status', '!=', 0)
            ->where('quotations.created_by', '!=', config('admin'));

        $data_union = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->leftJoin('companies', 'employee_infos.company_id', '=', 'companies.id')
            ->leftJoin('firm_quotations', 'employees.id', '=', 'firm_quotations.created_by')
            ->select($select_union)
            ->where('firm_quotations.status', '!=', 0)
            ->where('firm_quotations.status', '!=', 3)
            ->where('firm_quotations.created_by', '!=', config('admin'));

        if (!empty($startDate)) {
            $data = $data->where('quotations.created_at', '>=', $startDate);
            $data_union = $data_union->where('firm_quotations.created_at', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $data = $data->where('quotations.created_at', '<=', $endDate);
            $data_union = $data_union->where('firm_quotations.created_at', '<=', $endDate);
        }

        $data = $data->union($data_union);

        $data = $data->groupBy(['companies.name', 'companies.deputy_name'])
            ->orderBy('col_3', 'DESC')
            ->take(10)->get();

        return $data;
    }

    public function getMembersAttribute()
    {
        $infos = EmployeeInfo::where('company_id', $this->id)->pluck('id')->toArray();
        return Employee::whereIn('employee_info_id', $infos)->pluck('id')->toArray();
    }

    public static function getMembers($id)
    {
        $infos = EmployeeInfo::where('company_id', $id)->pluck('id')->toArray();
        return Employee::whereIn('employee_info_id', $infos)->pluck('id')->toArray();
    }

    public static function getAll()
    {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function getForSelect()
    {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function getForSelectUsers($id = null)
    {
        $companies = self::where('status', 1)
            ->select(['id', 'name']);
        if ($id) {
            $companies = $companies->where('id', $id);
        }
        return $companies->orderBy('name', 'ASC')
            ->get();
    }

    public static function getAllForSelect()
    {
        return self::select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function getWarehouseAccountantsAttribute()
    {
        $result = Employee::role('Super Admin')->whereIn('id', $this->members)->pluck('id')->toArray();
        foreach ($this->warehouses as $w) {
            $result = array_merge($result, Warehouse::getAccountantIds($w->id));
        }
        return array_unique($result);
    }

    public function getAddressAttribute($value)
    {
        if ($this->province_id) {
            if ($this->apartment_number) {
                $str = $this->apartment_number . ', ' . ($this->hamlet->name ?? '') . ', ' . $this->ward->name . ', ' . $this->district->name . ', ' . $this->province->name . ', Việt Nam';
            } else {
                $str = ($this->hamlet->name ?? '') . ', ' . $this->ward->name . ', ' . $this->district->name . ', ' . $this->province->name . ', Việt Nam';
            }
            return $str;
        }
        return $value;
    }

    public function getNameProvinceAttribute()
    {
        if ($this->province_id) {
            return $this->province->name;
        }
    }

    public function getNameDistrictAttribute()
    {
        if ($this->district_id) {
            return $this->district->name;
        }
    }

    public function getNameWardAttribute()
    {
        if ($this->ward_id) {
            return $this->ward->name;
        }
    }

    public function getNameHamletAttribute()
    {
        if ($this->hamlet_id) {
            return $this->hamlet->name;
        }
    }

    public function syncIntervalCustomerCare($months) {
        $this->intervalCustomerCare()->delete();

        foreach ($months as $month) {
            $interValCustomerCare = new CompanyIntervalCustomerCare();
            $interValCustomerCare->company_id = $this->id;
            $interValCustomerCare->month = $month['month'];

            $interValCustomerCare->save();
        }
    }
}
