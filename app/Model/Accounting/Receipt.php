<?php

namespace App\Model\Accounting;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class Receipt extends BaseModel
{

    public function customer () {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public function contract () {
        return $this->belongsTo('App\Contract', 'contract_id','id');
    }

    public function payments () {
        return $this->hasMany('App\Model\Accounting\ReceiptPayment', 'receipt_id','id');
    }

    public static function getData($id) {
        $receipt = Receipt::findOrFail($id);
        return Receipt::where('id', $id)
            ->with([
                'customer' => function($q) use ($receipt) {
                    $q->select(['id', 'fullname', 'code', 'tax_code'])
                        ->with([
                            'contracts' => function($q1) use ($receipt) {
                                $q1->where([
                                    ['status', 1],
                                    ['payment_complete', '!=', 1]
                                ])
                                ->orWhere('id', $receipt->contract_id)
                                ->with([
                                    'payments' => function($q2) {
                                        $q2->select(['id', 'contract_id', 'amount', 'percent', 'deadline', 'index']);
                                    }
                                ])
                                ->select(['id', 'code', 'customer_id']);
                            }
                        ]);
                },
                'payments'
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $receipts = Receipt::with([
            'employee_create' => withInfo()
        ]);

        if (!empty($request->created_by)) {
            $receipts = $receipts->where('created_by', $request->created_by);
        }

        if (empty($request->get('order'))) {
            $receipts = $receipts->orderBy('created_at', 'DESC');
        }

        return $receipts;
    }
}
