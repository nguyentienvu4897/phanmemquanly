<?php

namespace App\Services\OrderReports;

use App\Model\Accounting\Cost;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandBuyContractProduct;
use App\Model\Order\Invoice2;
use App\Model\Warehouse\ImportCost;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImportDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class CostImportService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {
        $query1 = ImportCost::query()->from('import_costs as ic')
            ->select([
                'c.code as supplier_code',
                'c.fullname as supplier_name',
                'bc2.supplier_id as supplier_id',
                'bc2.code as contract_code',
                'bc2.id as contract_id',
                'bc2.payed_cost as payed_cost',
                DB::raw('COALESCE(bc2.currency, "VNĐ") as currency'),
                DB::raw('COALESCE(oir.exchange_rate, 1) as exchange_rate'),
                DB::raw('CASE WHEN ic.type = 1 AND ic.calculate_tax = 1 THEN ic.value * ic.exchange_rate ELSE 0 END as foreign_cost_with_tax'),
                DB::raw('CASE WHEN ic.type = 1 AND ic.calculate_tax = 0 THEN ic.value_before_vat * ic.exchange_rate ELSE 0 END as foreign_cost_not_tax'),
                DB::raw('CASE WHEN ic.type = 2 THEN ic.value_before_vat ELSE 0 END as inland_cost'),
                DB::raw('CASE WHEN ic.type = 5 THEN ic.value_before_vat ELSE 0 END as pick_up_cost'),
                'pir.type as type_import'
            ])
            ->whereIn('pi.type', [11])
            ->join('product_imports as pi', 'pi.id', '=', 'ic.product_import_id')
            ->join('product_import_requests as pir', 'pir.id', '=', 'pi.product_import_request_id')
            ->join('order_import_requests as oir', function ($join) {
                $join->on('oir.id', '=', 'pir.order_import_request_id')->where('pir.type', 11);
            })
            ->join('buy_contract2 as bc2', 'bc2.id', '=', 'oir.buy_contract2_id')
            ->join('customers as c', 'c.id', '=', 'bc2.supplier_id');
        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $query1->where('pi.company_id', auth()->user()->info->company_id);
        }
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query1->where('pi.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query1->where('pi.created_at', '<=', $date_to);
        }

        if ($request->contract_code) {
            $query1->Where('bc2.code', 'like', "%$request->contract_code%");
        }

        if ($request->supplier_id) {
            $query1->where('bc2.supplier_id', "$request->supplier_id");
        }


        if ($request->company_id) {
            $query1->where('pir.company_id', $request->company_id);
        }

        $query2 = ImportCost::query()->from('import_costs as ic')
            ->select([
                'c.code as supplier_code',
                'c.fullname as supplier_name',
                'ibc.supplier_id as supplier_id',
                'ibc.code as contract_code',
                'ibc.id as contract_id',
                'ibc.payed_cost as payed_cost',
                DB::raw('"VNĐ" as currency'),
                DB::raw('1 as exchange_rate'),
                DB::raw('CASE WHEN ic.type = 1 AND ic.calculate_tax = 1 THEN ic.value * ic.exchange_rate ELSE 0 END as foreign_cost_with_tax'),
                DB::raw('CASE WHEN ic.type = 1 AND ic.calculate_tax = 0 THEN ic.value_before_vat * ic.exchange_rate ELSE 0 END as foreign_cost_not_tax'),
                DB::raw('CASE WHEN ic.type = 2 THEN ic.value_before_vat ELSE 0 END as inland_cost'),
                DB::raw('CASE WHEN ic.type = 5 THEN ic.value_before_vat ELSE 0 END as pick_up_cost'),
                'pir.type as type_import'
            ])
            ->whereIn('pi.type', [2])
            ->join('product_imports as pi', 'pi.id', '=', 'ic.product_import_id')
            ->join('product_import_requests as pir', 'pir.id', '=', 'pi.product_import_request_id')
            ->join('product_arrived_notifies as pan', function ($join) {
                $join->on('pan.id', '=', 'pir.notify_id')->where('pir.type', 2);
            })
            ->join('inland_buy_contracts as ibc', 'ibc.id', '=', 'pan.inland_buy_contract_id')
            ->join('customers as c', 'c.id', '=', 'ibc.supplier_id');
        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $query2->where('pi.company_id', auth()->user()->info->company_id);
        }
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query2->where('pi.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query2->where('pi.created_at', '<=', $date_to);
        }

        if ($request->contract_code) {
            $query2->Where('ibc.code', 'like', "%$request->contract_code%");
        }

        if ($request->supplier_id) {
            $query2->where('ibc.supplier_id', "$request->supplier_id");
        }


        if ($request->company_id) {
            $query2->where('pir.company_id', $request->company_id);
        }

        $query3 = ImportCost::query()->from('import_costs as ic')
            ->select([
                'c.code as supplier_code',
                'c.fullname as supplier_name',
                'ibcn.supplier_id as supplier_id',
                'ibcn.code as contract_code',
                'ibcn.id as contract_id',
                'ibcn.payed_cost as payed_cost',
                DB::raw('"VNĐ" as currency'),
                DB::raw('1 as exchange_rate'),
                DB::raw('CASE WHEN ic.type = 1 AND ic.calculate_tax = 1 THEN ic.value * ic.exchange_rate ELSE 0 END as foreign_cost_with_tax'),
                DB::raw('CASE WHEN ic.type = 1 AND ic.calculate_tax = 0 THEN ic.value_before_vat * ic.exchange_rate ELSE 0 END as foreign_cost_not_tax'),
                DB::raw('CASE WHEN ic.type = 2 THEN ic.value_before_vat ELSE 0 END as inland_cost'),
                DB::raw('CASE WHEN ic.type = 5 THEN ic.value_before_vat ELSE 0 END as pick_up_cost'),
                'pir.type as type_import'
            ])
            ->whereIn('pi.type', [15])
            ->join('product_imports as pi', 'pi.id', '=', 'ic.product_import_id')
            ->join('product_import_requests as pir', 'pir.id', '=', 'pi.product_import_request_id')
            ->join('inland_product_arrived_news as ipan', function ($join) {
                $join->on('ipan.id', '=', 'pir.inland_product_arrived_new_id')->where('pir.type', 15);
            })
            ->join('inland_buy_contract_news as ibcn', 'ibcn.id', '=', 'ipan.inland_buy_contract_new_id')
            ->join('customers as c', 'c.id', '=', 'ibcn.supplier_id');
        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $query3->where('pi.company_id', auth()->user()->info->company_id);
        }
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query3->where('pi.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query3->where('pi.created_at', '<=', $date_to);
        }

        if ($request->contract_code) {
            $query3->Where('ibcn.code', 'like', "%$request->contract_code%");
        }

        if ($request->supplier_id) {
            $query3->where('ibcn.supplier_id', "$request->supplier_id");
        }


        if ($request->company_id) {
            $query3->where('pir.company_id', $request->company_id);
        }

        $unionQuery = $query1->unionAll($query2)->unionALL($query3);

        $result = DB::table($unionQuery, 'result')
        ->select([
            'result.supplier_id',
            'result.supplier_code',
            'result.supplier_name',
            'result.currency',
            'result.contract_id',
            'result.contract_code',
            'result.type_import',
            'result.payed_cost',
            DB::raw('result.payed_cost * result.exchange_rate as payed_cost_exchange'),
            DB::raw('SUM(result.foreign_cost_with_tax) as foreign_cost_with_tax'),
            DB::raw('SUM(result.foreign_cost_not_tax) as foreign_cost_not_tax'),
            DB::raw('SUM(result.inland_cost) as inland_cost'),
            DB::raw('SUM(result.pick_up_cost) as pick_up_cost'),
            DB::raw('SUM(result.foreign_cost_with_tax + result.foreign_cost_not_tax + result.inland_cost + result.pick_up_cost) as total_cost'),
        ])
        ->groupBy('result.supplier_id', 'result.supplier_code', 'result.supplier_name', 'result.contract_id', 'result.contract_code', 'result.type_import', 'result.currency', 'result.payed_cost', 'result.exchange_rate')
        ->orderBy('result.supplier_id');

        return $result->get();

    }



    public function render($data)
    {

        $suppliers = [];
        foreach ($data as $item) {
            $supplier_id = $item->supplier_id;
            if (!$supplier_id) continue;
            if (!isset($suppliers[$supplier_id])) {
                $suppliers[$supplier_id] = [
                    'supplier_id' => $item->supplier_id,
                    'supplier_name' => $item->supplier_name,
                    'supplier_code' => $item->supplier_code,
                    'payed_cost_exchange' => $item->payed_cost_exchange,
                    'foreign_cost_with_tax' => $item->foreign_cost_with_tax,
                    'foreign_cost_not_tax' => $item->foreign_cost_not_tax,
                    'inland_cost' => $item->inland_cost,
                    'pick_up_cost' => $item->pick_up_cost,
                    'total_cost' => $item->total_cost,
                    'rate' => $item->payed_cost_exchange ? $item->total_cost / $item->payed_cost_exchange * 100 : 0,
                    'contracts' => [],
                ];
            } else {
                $suppliers[$supplier_id]['payed_cost_exchange'] += $item->payed_cost_exchange;
                $suppliers[$supplier_id]['foreign_cost_with_tax'] += $item->foreign_cost_with_tax;
                $suppliers[$supplier_id]['foreign_cost_not_tax'] += $item->foreign_cost_not_tax;
                $suppliers[$supplier_id]['inland_cost'] += $item->inland_cost;
                $suppliers[$supplier_id]['pick_up_cost'] += $item->pick_up_cost;
                $suppliers[$supplier_id]['total_cost'] += $item->total_cost;
                $suppliers[$supplier_id]['rate'] = $suppliers[$supplier_id]['payed_cost_exchange'] ? $suppliers[$supplier_id]['total_cost'] / $suppliers[$supplier_id]['payed_cost_exchange'] * 100 : 0;
            }


            array_push($suppliers[$supplier_id]['contracts'], [
                'currency' => $item->currency,
                'type_import' => $item->type_import,
                'contract_id' => $item->contract_id,
                'contract_code' => $item->contract_code,
                'payed_cost' => $item->payed_cost,
                'payed_cost_exchange' => $item->payed_cost_exchange,
                'foreign_cost_with_tax' => $item->foreign_cost_with_tax,
                'foreign_cost_not_tax' => $item->foreign_cost_not_tax,
                'inland_cost' => $item->inland_cost,
                'pick_up_cost' => $item->pick_up_cost,
                'total_cost' => $item->total_cost,
                'rate' => $item->payed_cost_exchange ? $item->total_cost / $item->payed_cost_exchange * 100 : 0,
            ]);


        }

        return collect(array_values($suppliers));
    }

    public function getTablePrint($data, $type = 'print')
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $item['supplier_code']) .' - '. str_replace('&', ' &amp; ', $item['supplier_name']) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b></b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b></b></td>';
            if ($type == 'print') {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['payed_cost_exchange'] != 0 ? formatCurrency($item['payed_cost_exchange']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['foreign_cost_with_tax'] != 0 ? formatCurrency($item['foreign_cost_with_tax']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['foreign_cost_not_tax'] != 0 ? formatCurrency($item['foreign_cost_not_tax']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['inland_cost'] != 0 ? formatCurrency($item['inland_cost']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['pick_up_cost'] != 0 ? formatCurrency($item['pick_up_cost']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['total_cost'] != 0 ? formatCurrency($item['total_cost']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['rate'] != 0 ? formatCurrency($item['rate'], 2) : '-') .'%</b></td>';
            } else {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['payed_cost_exchange'] != 0 ? ($item['payed_cost_exchange']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['foreign_cost_with_tax'] != 0 ? ($item['foreign_cost_with_tax']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['foreign_cost_not_tax'] != 0 ? ($item['foreign_cost_not_tax']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['inland_cost'] != 0 ? ($item['inland_cost']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['pick_up_cost'] != 0 ? ($item['pick_up_cost']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['total_cost'] != 0 ? ($item['total_cost']) : '-') .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['rate'] != 0 ? ($item['rate']) : '-') .'</b></td>';
            }

            $rows .= '</tr>';
            foreach ($item['contracts'] as $indexContract => $contract) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($indexContract + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['contract_code']) .'</td>';
                if ($type == 'print') {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['payed_cost'] != 0 ? formatCurrency($contract['payed_cost'], 2) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['currency'] ? $contract['currency'] : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['payed_cost_exchange'] != 0 ? formatCurrency($contract['payed_cost_exchange']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['foreign_cost_with_tax'] != 0 ? formatCurrency($contract['foreign_cost_with_tax']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['foreign_cost_not_tax'] != 0 ? formatCurrency($contract['foreign_cost_not_tax']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['inland_cost'] != 0 ? formatCurrency($contract['inland_cost']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['pick_up_cost'] != 0 ? formatCurrency($contract['pick_up_cost']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['total_cost'] != 0 ? formatCurrency($contract['total_cost']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['rate'] != 0 ? formatCurrency($contract['rate'], 2) : '-') .'%</td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['payed_cost'] != 0 ? ($contract['payed_cost']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['currency'] ? $contract['currency'] : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['payed_cost_exchange'] != 0 ? ($contract['payed_cost_exchange']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['foreign_cost_with_tax'] != 0 ? ($contract['foreign_cost_with_tax']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['foreign_cost_not_tax'] != 0 ? ($contract['foreign_cost_not_tax']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['inland_cost'] != 0 ? ($contract['inland_cost']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['pick_up_cost'] != 0 ? ($contract['pick_up_cost']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['total_cost'] != 0 ? ($contract['total_cost']) : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['rate'] != 0 ? ($contract['rate']) : '-') .'</td>';
                }
                $rows .= '</tr>';
            }
        }

        $total = '';
        if ($type == 'print') {
            $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['payed_cost_exchange']) != 0 ? formatCurrency($data['summary']['payed_cost_exchange']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['foreign_cost_with_tax']) != 0 ? formatCurrency($data['summary']['foreign_cost_with_tax']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['foreign_cost_not_tax']) != 0 ? formatCurrency($data['summary']['foreign_cost_not_tax']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['inland_cost']) != 0 ? formatCurrency($data['summary']['inland_cost']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['pick_up_cost']) != 0 ? formatCurrency($data['summary']['pick_up_cost']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['total_cost']) != 0 ? formatCurrency($data['summary']['total_cost']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['rate']) != 0 ? formatCurrency($data['summary']['rate'], 2) : '-') .'%</b></td>';
        } else {
            $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['payed_cost_exchange']) != 0 ? ($data['summary']['payed_cost_exchange']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['foreign_cost_with_tax']) != 0 ? ($data['summary']['foreign_cost_with_tax']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['foreign_cost_not_tax']) != 0 ? ($data['summary']['foreign_cost_not_tax']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['inland_cost']) != 0 ? ($data['summary']['inland_cost']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['pick_up_cost']) != 0 ? ($data['summary']['pick_up_cost']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['total_cost']) != 0 ? ($data['summary']['total_cost']) : '-') .'</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['rate']) != 0 ? ($data['summary']['rate']) : '-') .'</b></td>';
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 380px"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền nguyên tệ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>Đơn vị tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền (VNĐ)</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Chi phí quốc tế có tính thuế (VNĐ)</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Chi phí quốc tế không tính thuế (VNĐ)</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Chi phí giao nhận hàng nội địa (VNĐ)</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Chi phí giao nhận hàng tại kho (VNĐ)</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Tổng chi phí (VNĐ)</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Tỉ lệ chi phí/Giá trị đơn hàng</b></td>
                </tr>
                <tr style="font-size:14px;">
                    '.$total.'
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
