<?php

namespace App\Model\Accounting;

use App\Model\Sale\ContractCost;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\ServiceContractCost;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Auth;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property string $name
 * @property int $type
 * @property int $status
 * @property int $kind_of
 * @property float $rate_value_capital
 * @property float $revenue_calculation
 */
class Cost extends BaseModel
{
    public CONST QUOC_TE = 1;
    public CONST NOI_DIA = 2;
    public CONST NCC_QUOC_TE = 3;
    public CONST BAO_GIA_DICH_VU = 4;
    public CONST LAP_DAT = 5;
    public CONST DU_AN = 6;
	public CONST BAN_HANG = 7;
	public CONST GIA_HANG_HOA = 8;

    public const CHI_PHI_PHAI_TRA = 1;
    public const CHI_PHI_DICH_VU_KHAC = 2;
    public const CAN_NOT_EDIT = ['Chi phí đi lại', 'Chi phí vận chuyển'];

    protected $fillable = ['name', 'en_name', 'type', 'status', 'kind_of', 'rate_value_capital', 'revenue_calculation'];

    public function canDelete() {
        return $this->status == 1 && !in_array($this->name, self::CAN_NOT_EDIT);
    }

    public function canEdit() {
        return !in_array($this->name, self::CAN_NOT_EDIT);
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo()
        ]);

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->en_name)) {
            $result = $result->where('en_name', 'like', '%'.$request->en_name.'%');
        }

        if (!empty($request->updated_by)) {
            $result = $result->where(function($q) use ($request) {
                $q->where(function($q1) use ($request) {
                    $q1->where('created_by', $request->updated_by)->where('updated_by', null);
                })->orWhere('updated_by', $request->updated_by);
            });
        }

        if (!empty($request->type)) {
            $result = $result->where('type', $request->type);
        }

        if (!empty($request->kind_of)) {
            $result = $result->where('kind_of', $request->kind_of);
        }

        if ($request->status == '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }
        if (strlen($request->revenue_calculation) > 0) {
            $result = $result->where('revenue_calculation', $request->revenue_calculation);
        }

        if ($request->service_contract_id) {
            $cost_ids = ServiceContractCost::query()
                ->where('parent_id', $request->service_contract_id)
                ->where('exported', 0)
                ->where('is_decrease', 0)
                ->pluck('cost_id')
                ->toArray();
            $result = $result->whereIn('id', $cost_ids);
        }

        if ($request->firm_contract_id) {
            $cost_ids = FirmContractCost::query()
                ->where('firm_contract_id', $request->firm_contract_id)
                ->where('exported', 0)
                ->where('is_decrease', 0)
                ->pluck('cost_id')
                ->toArray();
            $result = $result->whereIn('id', $cost_ids);
        }

        if ($request->contract_id) {
            $cost_ids = ContractCost::query()->where('parent_id', $request->contract_id)->where('exported', 0)
                ->where('is_decrease', 0)
                ->pluck('cost_id')->toArray();
            $result = $result->whereIn('id', $cost_ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (isset($request->order) && $request->order[0]['column'] == 6) {
            $company_id = Auth::user()->info->company_id;
            $result = $result->select([
                DB::raw('(SELECT discount FROM company_costs WHERE cost_id = costs.id AND company_id = ?) as discount'),
                'costs.name',
                'costs.id',
                'costs.en_name',
                'costs.type',
                'costs.status',
                'costs.created_by',
                'costs.updated_by',
                'costs.created_at',
                'costs.updated_at',
                'costs.kind_of',
                'costs.rate_value_capital',
                'costs.revenue_calculation'
            ]);

            $result = $result->orderBy('discount', $request->order[0]['dir'], false, true, 'asc');
            $result = $result->addBinding([$company_id], 'select');
        }

        return $result;
    }

    public static function getForSelect()
    {
        return self::select(['id', 'name'])
            ->where('status', 1)
            ->where('kind_of', self::CHI_PHI_DICH_VU_KHAC)
            ->get();
    }

    public static function findCostArrange()
    {
        return Cost::query()->where('en_name','arrange_cost')->first();
    }

    public static function getForFeesSelect()
    {
        return self::select(['id', 'name'])
            ->where('status', 1)
            ->where('kind_of', self::CHI_PHI_PHAI_TRA)
            ->where('type', self::QUOC_TE)
            ->get();
    }

    public function getDiscountAttribute() {
        /** @var CompanyCost $company_cost */
        $company_cost = CompanyCost::query()->where(['company_id' => Auth::user()->info->company_id, 'cost_id' => $this->id])->first();
        return $company_cost ? $company_cost->discount : '';
    }
}
