<?php

namespace App\Services\Accounting;

use App\Model\Accounting\AccountDetail;

class PrintBalanceDebtService
{
    protected $request;

    public function __construct($request)
    {
        $this->request = $request;
    }

    public function getDataForPrint()
    {
        $request = $this->request;


        $records = AccountDetail::searchByFilter($request);
        $records->map(function ($item) {
            if ($item->currency_id == 1) {
                $item->remain_debt_begin = $item->debt_begin - $item->has_begin;
                $item->remain_debt_begin_exchange = $item->debt_begin_exchange - $item->has_begin_exchange;
            }

            $item->debt = $item->debt_begin + $item->debt_in;
            $item->debt_exchange = $item->debt_begin_exchange + $item->debt_in_exchange;
            $item->has = $item->has_begin + $item->has_in;
            $item->has_exchange = $item->has_begin_exchange + $item->has_in_exchange;
            $item->remain_debt = $item->debt - $item->has;
            $item->remain_debt_exchange = $item->debt_exchange - $item->has_exchange;

            $item->remain_debt_in = $item->debt_in - $item->has_in;
            $item->remain_debt_in_exchange = $item->debt_in - $item->has_in_exchange;

            return $item;
        });
        $data = [];
        foreach ($records as $key => $item) {
            if ($item['remain_debt_begin_exchange'] != 0 || $item['debt_in_exchange'] != 0 || $item['has_in_exchange'] != 0 || $item['remain_debt_exchange'] != 0) {
                array_push($data, $item);
            }
        }


        $sumHasDebt = [
            'sumDebtBeginExchange_a' => $records->filter(function ($record) {
                return $record->remain_debt_begin_exchange > 0;
            })->sum('remain_debt_begin_exchange'),
            'sumDebtBeginExchange_b' => $records->filter(function ($record) {
                return $record->remain_debt_begin_exchange < 0;
            })->sum('remain_debt_begin_exchange'),
            'sumDebtExchange_a' => $records->filter(function ($record) {
                return $record->remain_debt_exchange > 0;
            })->sum('remain_debt_exchange'),
            'sumDebtExchange_b' => $records->filter(function ($record) {
                return $record->remain_debt_exchange < 0;
            })->sum('remain_debt_exchange'),
            'sumDebtInExchange' => $records->sum('debt_in_exchange'),
            'sumHasInExchange' => $records->sum('has_in_exchange'),
            'sumDebtBegin' => $records->sum('remain_debt_begin'),
            'sumDebtIn' => $records->sum('remain_debt_in'),
            'sumDebt' => $records->sum('remain_debt'),
        ];

        $result = [
            'data' => $data,
            'sumHasDebt' => $sumHasDebt
        ];

        return $result;
    }

    public function getData4Excel()
    {
        $request = $this->request;


        $records = AccountDetail::searchByFilter($request);
        $records->map(function ($item) {
            if ($item->currency_id == 1) {
                $item->remain_debt_begin = $item->debt_begin - $item->has_begin;
                $item->remain_debt_begin_exchange = $item->debt_begin_exchange - $item->has_begin_exchange;
            }

            $item->debt = $item->debt_begin + $item->debt_in;
            $item->debt_exchange = $item->debt_begin_exchange + $item->debt_in_exchange;
            $item->has = $item->has_begin + $item->has_in;
            $item->has_exchange = $item->has_begin_exchange + $item->has_in_exchange;
            $item->remain_debt = $item->debt - $item->has;
            $item->remain_debt_exchange = $item->debt_exchange - $item->has_exchange;

            $item->remain_debt_in = $item->debt_in - $item->has_in;
            $item->remain_debt_in_exchange = $item->debt_in - $item->has_in_exchange;

            return $item;
        });
//        dd($records);


        $sumHasDebt = [
            'sumDebtBeginExchange' => $records->sum('remain_debt_begin_exchange'),
            'sumDebtInExchange' => $records->sum('remain_debt_in_exchange'),
            'sumDebtExchange' => $records->sum('remain_debt_exchange'),

            'sumDebtBegin' => $records->sum('remain_debt_begin'),
            'sumDebtIn' => $records->sum('remain_debt_in'),
            'sumDebt' => $records->sum('remain_debt'),
        ];

        $result = [
            'data' => $records,
            'sumHasDebt' => $sumHasDebt
        ];

        return $result;
    }
}
