<?php

namespace App\Model\Sale;

use App\Contract;
use App\Employee;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class DebtReminder extends Model
{
    protected $fillable = [
        'code',
        'employee_id',
        'customer_id',
        'contract_id',
        'contract_process_payment_id',
        'product_export_id',
        'bill_income_id',
        'dept_value',
        'status',
        'note',
        'company_id'
    ];

    /**
     * @return BelongsTo
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * @return BelongsTo
     */
    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id');
    }

    /**
     * @return BelongsTo
     */
    public function process_payment()
    {
        return $this->belongsTo(ContractProcessPayment::class, 'contract_process_payment_id');
    }

    /**
     * @return BelongsTo
     */
    public function product_export()
    {
        return $this->belongsTo(ProductExport::class, 'product_export_id');
    }

    public function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.NN.";
        return autoGenerateCode(5, $prefix_code, self::class);
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $employee = auth()->user();
        $query = self::query()
            ->with(['customer', 'contract', 'process_payment', 'product_export'])
            ->where([
                'employee_id' => $employee->id,
                'company_id' => $employee->info->company_id,
                'status' => 1
            ]);

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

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

        if ($request->contract_code) {
            $query->whereHas('contract', function ($sql) use ($request){
                $sql->where('code', 'like',"%$request->contract_code%");
            });
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    /**
     * @return Builder[]|Collection
     */
    public static function getListOfCurrentUser()
    {
        $employee = auth()->user();
        return self::query()
            ->select([
                'customers.id',
                'customers.fullname',
                DB::raw('SUM(dept_value) as total_dept_value')
            ])
            ->join('customers', 'customers.id', '=', 'debt_reminders.customer_id')
            ->where([
                'employee_id' => $employee->id,
                'company_id' => $employee->info->company_id,
                'debt_reminders.status' => 1
            ])
            ->groupBy(['customers.id', 'customers.fullname'])
            ->get();
    }
}
