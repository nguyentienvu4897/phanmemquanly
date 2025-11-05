<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\OtherDeliveryTrip;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Monolog\Handler\FingersCrossed\ActivationStrategyInterface;

/**
 * @property int $id
 * @property string $code
 *
 *
 */
class OtherDeliveryTripAccounting extends BaseModel
{
    const DANG_TAO = 1;
    const DA_HACH_TOAN = 2;

    protected $table = 'other_delivery_trip_accounting';

    function generateCode() {
        $prefixCompany = auth()->user()->info->company->code;
        $this->code = $prefixCompany."_HTCXK_".generateCode(5, $this->id);

        $this->save();
    }

    public function activities()
    {
        return $this->hasMany(ActivityHasOtherDeliveryTripAccounting::class, 'other_delivery_trip_accounting_id');
    }

    public function warehouse_exports() {
        return $this->belongsToMany('App\Model\Warehouse\WarehouseExport', 'App\Model\Warehouse\ActivityHasOtherDeliveryTripAccounting', 'other_delivery_trip_accounting_id', 'warehouse_export_id');
    }

    public function warehouse_imports() {
        return $this->belongsToMany('App\Model\Warehouse\WarehouseImport', 'App\Model\Warehouse\ActivityHasOtherDeliveryTripAccounting', 'other_delivery_trip_accounting_id', 'warehouse_import_id');
    }

    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')->where('money_value_exchange', '<>', 0)->orderBy('group')->orderBy('type')->orderBy('id');
    }

    public function other_delivery_trip()
    {
        return $this->belongsTo(OtherDeliveryTrip::class, 'other_delivery_trip_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public static function getDataForShow($id) {
        $otherDeliveryTripAccounting = OtherDeliveryTripAccounting::query()
            ->with([
                'accounting.account',
                'accounting.refs',
                'accounting.customer',
                'accounting.employee.info',
                'accounting.product',
                'accounting.obj_department',
                'accounting.obj_company',
                'accounting.obj_part',
                'accounting.work',
                'accounting.cost_debt',
                'accounting.supplier',
                'warehouse_exports' => function($q1) {
                    $q1->with([
                        'road', 'warehouse_export_request.product_export_request.employee_create.info'
                    ]);
                },
                'warehouse_imports' => function($q1) {
                    $q1->with([
                        'road', 'warehouse_import_request.product_import_request.employee_create.info'
                    ]);
                },
                'activities.warehouse_export',
                'activities.warehouse_import'
            ])->find($id);


        $otherDeliveryTripAccounting->warehouse_exports = $otherDeliveryTripAccounting->warehouse_exports->map(function ($w_ep) use ($otherDeliveryTripAccounting){
            $activityHasDeliveryTrip = ActivityHasOtherDeliveryTripAccounting::query()->where([
                'other_delivery_trip_accounting_id' => $otherDeliveryTripAccounting->id,
                'warehouse_export_id' => $w_ep->id,
            ])->first();


            if($activityHasDeliveryTrip) {
                $w_ep->is_bulky = $activityHasDeliveryTrip->is_bulky;
                $w_ep->is_company_sp = $activityHasDeliveryTrip->is_company_sp;
                $w_ep->total_cost_transition = $activityHasDeliveryTrip->total_cost_transition;
                $w_ep->cost_debt_id = $activityHasDeliveryTrip->cost_debt_id;
                $w_ep->work_id = $activityHasDeliveryTrip->work_id;
            }

            return $w_ep;
        });


        $otherDeliveryTripAccounting->warehouse_imports = $otherDeliveryTripAccounting->warehouse_imports->map(function ($w_ip) use ($otherDeliveryTripAccounting){
            $activityHasDeliveryTrip = ActivityHasOtherDeliveryTripAccounting::query()->where([
                'other_delivery_trip_accounting_id' => $otherDeliveryTripAccounting->id,
                'warehouse_import_id' => $w_ip->id,
            ])->first();

            if($activityHasDeliveryTrip) {
                $w_ip->is_bulky = $activityHasDeliveryTrip->is_bulky;
                $w_ip->is_company_sp = $activityHasDeliveryTrip->is_company_sp;
                $w_ip->total_cost_transition = $activityHasDeliveryTrip->total_cost_transition;
                $w_ip->cost_debt_id = $activityHasDeliveryTrip->cost_debt_id;
                $w_ip->work_id = $activityHasDeliveryTrip->work_id;
            }

            return $w_ip;
        });

        return $otherDeliveryTripAccounting;
    }

    public static function searchByFilter($request)
    {
        $query = self::query()
            ->select('*')
            ->with([
                'activities',
                'other_delivery_trip',
                'employee_create'
            ]);

        if ($request->type == 'all') {
            if(auth()->user()->can('Xem tất cả phiếu hạch toán vận chuyển theo tổng công ty')) {
            } else if (auth()->user()->can('Xem tất cả phiếu hạch toán vận chuyển theo công ty')) {
                $query->whereHas('employee_create.info', function ($q) {
                    $q->where('company_id', auth()->user()->info->company_id);
                });
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else {
            $query->where('created_by', auth()->user()->id);
        }


        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->delivery_trip)) {
            $query->whereHas('other_delivery_trip', function ($d) use ($request) {
                $d->where('name', 'like', '%'.$request->delivery_trip.'%');
            });
        }

        if (!empty($request->supplier_id)) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    public function canEdit() {
        if($this->status == self::DANG_TAO && $this->created_by == auth()->id()) return true;

        return false;
    }

    public function canDelete() {
        if($this->status == self::DANG_TAO && $this->created_by == auth()->id()) return true;

        return false;
    }

    public function getPaymentMoney($billable_id) {
        $result = AccountDetail::query()
            ->select('money_value_exchange')
            ->whereIn('invoiceable_type', [BillPayment::class, BillPaymentAuthorization::class, BillAdjustDept::class])
            ->whereIn('billable_type', [OtherDeliveryTripAccounting::class])
            ->where(['account_id' => 99, 'type' => 1, 'billable_id' => $billable_id])
            ->get();

        $paymentMoney = 0;

       if($result->count()) {
            $paymentMoney = $result->sum('money_value_exchange');
        }

        return $paymentMoney;
    }

}
