<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $customer_id
 * @property float $dept_value
 * @property int $type
 * @property int $created_by
 * @property int $update_by
 * @property int $product_export_id
 * @property int $product_import_id
 * @property int $deptable_id
 * @property string $deptable_type
 * @property int $account_id
 * @property float $exchange_rate
 * @property float $dept_value_exchange
 * @property int $account_ref_id
 * @property int $type_dept
 * @property int $contract_id
 * @property int $currency_id
 *
 * @property-read Customer $customer
 * @property-read Account $account
 * @property-read Indenture $indenture
 */
class CustomerDept extends BaseModel
{
    protected $fillable = [
        'customer_id',
        'dept_value',
        'dept_value_exchange',
        'type',
        'type_dept',
        'account_id',
        'indenture_id',
        'deptable_id',
        'deptable_type',
        'contract_id',
        'currency_id',
        'exchange_rate',
        'created_by',
        'updated_by',
    ];

    const DU_NO_DAU_KI = 1;
    const DU_CO_DAU_KI = 2;
    const CONG_NO_XUAT_HANG_CHO_HOP_DONG = 3;
    const CONG_NO_TRA_HANG = 4;
    const CONG_NO_THU_KHACH_HANG = 5;

    const TYPES = [
        1 => 'Dư nợ đầu kì',
        2 => 'Dư có đầu kì',
        3 => 'Công nợ xuất hàng cho hợp đồng',
        4 => 'Công nợ trả hàng',
        5 => 'Công nợ thu khách hàng',
    ];

    const TYPE_DEPT = 1;
    const TYPE_HAS = 2;

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id', 'id');
    }

    public function indenture()
    {
        return $this->belongsTo(Indenture::class, 'indenture_id', 'id');
    }


    public function deptable()
    {
        return $this->morphTo();
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id', 'id');
    }

    public function account_ref()
    {
        return $this->belongsTo(Account::class, 'account_ref_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }



    public static function searchByFilter($request)
    {
        $query = CustomerDept::query()->with(['customer']);

        if ($request->customer_name) {
            $query->whereHas('customer', function ($sql) use ($request){
                $sql->where('fullname', 'like',"%$request->customer_name%");
            });
        }

        if ($request->customer_code) {
            $query->whereHas('customer', function ($sql) use ($request){
                $sql->where('code', 'like',"%$request->customer_code%");
            });
        }

        if ($request->account_id) {
            $query->where('account_id', $request->account_id);
        }

        if ($request->indenture_id) {
            $query->where('indenture_id', $request->indenture_id);
        }

        if ($request->type_customer) {
            $query->whereHas('customer', function ($sql) use ($request) {
                $sql->where('customer_type', $request->type_customer);
            });
        }

        if ($request->province_id) {
            $query->whereHas('customer', function ($sql) use ($request) {
                $sql->where('province_id', $request->province_id);
            });
        }

        if ($request->code) {
            $query->whereHasMorph('deptable', [BillIncome::class], function ($sql) use ($request) {
               $sql->where('code', 'like', "%$request->code%");
            });
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }

        if ($request->contract_code) {
            $query->whereHas('contract', function ($sql) use ($request) {
                $sql->where('code', 'like', "%$request->contract_code%");
            });

        }

        if ($request->product_export_code) {
            $query->whereHas('product_export', function ($sql) use ($request) {
                $sql->where('code', 'like', "%$request->product_export_code%");
            });
        }

        if ($request->type) {
            $query->where('type', $request->type);
        }


        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    public static function getDeptAbleType($object)
    {
        $deptable_type = $object->deptable_type;
        $deptable_id = $object->deptable_id;

        if ($deptable_type == BillIncome::class) {
            $link = '<a href="'.route('bill_income.show', $deptable_id).'">'.$object->deptable->code.'</a>';
            $type = 'Phiếu thu khách hàng';
        } else if ($deptable_type == ProductExport::class) {
            $link = '<a href="'.route('product_export.show', $deptable_id).'">'.$object->deptable->code.'</a>';
            $type = 'Phiếu xuất hàng';
        } else if ($deptable_type == ProductImport::class) {
            $link = '<a href="'.route('product_import.show', $deptable_id).'">'.$object->deptable->code.'</a>';
            $type = 'Phiếu nhập hàng';
        } else {
            $link = '';
            $type = '';
        }
        return [
            'link' => $link,
            'type' => $type
        ];

    }


    public function generateCodeDept($prefix = 'CNDK')
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.$prefix.";
        return autoGenerateCode(5, $prefix_code, CustomerDept::class);
    }

    public function saveDB($request, $is_edit = false)
    {
        $data = $request->only(['customer_id', 'account_id', 'indenture_id', 'type', 'dept_value']);
        $this->fill($data);
//        if (!$is_edit) {
//            $this->code = $this->generateCodeDept();
//        }
        $this->save();
    }

    public static function saveDeptProduct($obj, $cost_after_vat, $type)
    {
        $customerDept = new CustomerDept();
//        $customerDept->code = $customerDept->generateCodeDept('CN');
        $customerDept->customer_id = $obj->customer_id;
        if ($type == CustomerDept::CONG_NO_XUAT_HANG_CHO_HOP_DONG) {
            $customerDept->product_export_id = $obj->id;
        } else {
            $customerDept->product_import_id = $obj->id;
        }
        $customerDept->deptable_id = $obj->contract_id;
        $customerDept->deptable_type = Contract::class;
        $customerDept->type = $type;
        $customerDept->dept_value = $cost_after_vat;
        $customerDept->save();

    }

}
