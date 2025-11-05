<?php

namespace App\Model\Accounting;

use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractPayment;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use \CArbon\Carbon;

class ServiceContractPaymentRequest extends BaseModel
{
    public function customer () {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public function service_contract () {
        return $this->belongsTo(ServiceContract::class, 'service_contract_id','id');
    }

    public function payment () {
        return $this->belongsTo(ServiceContractPayment::class, 'payment_id','id');
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'customer' => function($q) {
                    $q->select(['id', 'fullname']);
                },
                'service_contract' => function($q1) {
                    $q1->select(['id', 'code']);
                },
                'payment' => function($q) {
                    $q->select(['id', 'parent_id', 'amount', 'percent', 'deadline', 'index']);
                },
                'employee_create' => withInfo()
            ])
            ->first();
    }

//    public static function searchByFilter($request) {
//        $payment_requests = PaymentRequest::with([
//            'employee_create' => withInfo(),
//            'customer' => function($q) {
//                $q->select(['id', 'fullname']);
//            },
//            'contract' => function($q) {
//                $q->select(['id', 'code']);
//            },
//        ]);
//
//        if (!empty($request->created_by)) {
//            $payment_requests = $payment_requests->where('created_by', $request->created_by);
//        }
//
//        if (!empty($request->customer)) {
//            $payment_requests = $payment_requests->where('customer_id', $request->customer);
//        }
//
//        if (empty($request->get('order'))) {
//            $payment_requests = $payment_requests->orderBy('created_at', 'DESC');
//        }
//
//        return $payment_requests;
//    }
//
//    public function getPrintDataAttribute($value) {
//        $result = [];
//        $result['SO_PHIEU'] = $this->code;
//        $result['KHACH_HANG'] = $this->customer->fullname;
//        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $this->contract->code;
//        $result['LAN_THANH_TOAN'] = $this->payment->index;
//        $result['THOI_HAN'] = Carbon::parse($this->payment->deadline)->format('d/M/Y');
//        $result['SO_TIEN'] = formatCurrency($this->payment->amount);
//        $result['CAN_THANH_TOAN'] = formatCurrency($this->amount);
//        $result['GHI_CHU'] = $this->note;
//        $result['NGUOI_TAO'] = $this->employee_create->fullname;
//        $result['NGAY_TAO'] = Carbon::parse($this->created_at)->format('d/M/Y');
//        return $result;
//    }
}
