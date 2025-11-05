<?php

namespace App\Model\Accounting;

use App\Model\Sale\Customer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

/**
 * @property string $code
 * @property string $name
 * @property string $loan_date
 * @property int $number_loan_date
 * @property string $due_date
 * @property string $loan_account
 * @property int $customer_id
 * @property string $number_identify
 * @property float $monthly_interest_rate
 * @property float $annual_interest_rate
 * @property int $status
 *
 * @property-read Customer $customer
 */

class Indenture extends Model
{
    protected $fillable = ['code', 'name', 'loan_date', 'number_loan_date', 'due_date', 'loan_account', 'customer_id', 'number_identify', 'monthly_interest_rate', 'annual_interest_rate', 'status'];

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }


    public static function searchByFilter($request)
    {
        $query = Indenture::query()->with(['customer']);

        if ($request->code) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->name) {
            $query->where('name', 'like', "%$request->name%");
        }

        if (!$request->order) {
            $query->orderBy('id', 'desc');
        }

        return $query;
    }

    public function saveDB($request)
    {
        $data = $request->only(['code', 'name', 'number_loan_date', 'loan_account', 'customer_id', 'number_identify', 'monthly_interest_rate', 'annual_interest_rate', 'status']);
        $this->fill($data);
        $this->loan_date = Carbon::createFromFormat('d/m/Y', $request->loan_date)->format('Y-m-d');
        $this->due_date = Carbon::createFromFormat('d/m/Y', $request->due_date)->format('Y-m-d');
        $this->save();
    }

    public static function getForSelect()
    {
        return Indenture::query()->where('status', 1)->select('id', DB::raw('CONCAT(code, " - ", name) as name'))->get();
    }
}
