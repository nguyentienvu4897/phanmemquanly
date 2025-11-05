<?php

namespace App\Model\Contract;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * @property int $created_by
 * @property int $update_by
 *
 * @property-read Customer $customer
 * @property-read Account $account
 */
class BuyDebtContractBeginning extends BaseModel
{

    protected $fillable = [
        'code',
        'supplier_id',
        'address',
        'phone',
        'sign_date',
        'created_by',
        'updated_by',
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->company_id;
            $model->department_id = auth()->user()->department_id;
            $model->part_id = auth()->user()->part_id;
            $model->save();
        });
    }

    protected $dates = ['created_at', 'updated_at'];

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * @return BelongsTo
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }


    public static function searchByFilter($request)
    {
        $result = self::select('*', 'sign_date as approved_date');

        if ($request->type == 'all') {
            if(auth()->user()->can('Xem hợp đồng mua đầu kỳ theo tổng công ty')) {
            } else if(auth()->user()->can('Xem hợp đồng mua đầu kỳ theo công ty')) {
                $result = $result->whereIn('company_id', Company::getMembers(auth()->user()->info->company_id));
            } else if(auth()->user()->can('Xem hợp đồng mua đầu kỳ theo phòng ban')) {
                $result = $result->whereIn('department_id', Department::getMembers(auth()->user()->info->department_id));
            } else if(auth()->user()->can('Xem hợp đồng mua đầu kỳ theo bộ phận')) {
                $result = $result->whereIn('part_id', Part::getMembers(auth()->user()->info->part_id));
            } else {
                $result->where('created_by', Auth::id());
            }
        } else {
            $result->where('created_by', Auth::id());
        }

        if ($request->code) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->startDate) {
            $result = $result->where('sign_date', '>=', $request->startDate);
        }

        if ($request->endDate) {
            $result = $result->where('sign_date', '<', $request->endDate);
        }

        if ($request->customer) {
            $result = $result->where('supplier_id', $request->customer);
        }

        if ($request->created_by) {
            $result = $result->where('created_by', $request->created_by);
        }

        if ($request->created_by_name) {
            $result->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('fullname', 'like', "%$request->created_by_name%");
            });
        }

        if ($request->department_name) {
            $result->whereHas('employee_create.info.department', function ($sql) use ($request) {
                $sql->where('name', 'like', "%$request->department_name%");
            });
        }

        return $result;
    }

    public function createBy()
    {
        return $this->belongsTo(Employee::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(Employee::class, 'updated_by');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('buyDebtBeginning.show', $this->id) . '" title="Xem">' . $this->code . '</a>';
    }

    public static function getTableList($data)
    {
        $rows = '';

        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->code)  . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->sign_date)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->supplier->code).' - '.str_replace('&', ' &amp; ', $item->supplier->fullname) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . $item->employee_create->info->fullname . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . $item->employee_update->info->fullname . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->updated_at)->format('d/m/Y') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày ký</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 280px"><b>Nhà cung cấp</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người tạo</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày tạo</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người cập nhật</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày cập nhật</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public function getDataForBillPaymentRequest($request)
    {
        $status = true;
        $message = '';
        $result = 0;
        $supplier_id = $request->supplier_id;
        $account = Account::query()->where('identify_number', 3311)->first();

        $account_details = AccountDetail::query()->where('contractable_id', $this->id)->where('contractable_type', BuyDebtContractBeginning::class)
            ->where('supplier_id', $supplier_id)->where('account_id', $account->id)->get();

        foreach($account_details as $account_detail) {
            if ($account_detail->type == AccountDetail::TYPE_HAS) {
                $result += $account_detail->money_value_exchange;

            }
            if ($account_detail->type == AccountDetail::TYPE_DEPT) {
                $result -= $account_detail->money_value_exchange;
            }
        }

        // if ($result <= 0) {
        //     $status = false;
        //     $message = 'Hợp đồng không có nợ cần trả!';
        // }

        return [$status, $message, $result];
    }
}
