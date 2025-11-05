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
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImportDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderProductSaleService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {

        $inland_buy_contract = InlandBuyContractProduct::query()->from('inland_buy_contract_products as ibcp')
        ->select([
            'ibc.supplier_id',
            'ibc.supplier_name',
            'sup.code as supplier_code',
            'ibcp.product_id',
            'ibcp.product_name',
            'ibcp.code as product_code',
            'ibcp.model_name',
            'ibcp.qty',
            'ibc.code as contract_code',
            'ibc.id as contract_id',
            DB::raw('"" as parent_code'),
            DB::raw('"" as parent_id'),
            'ibc.payed_cost as payed_cost',
            DB::raw('ibcp.qty * ibcp.supplier_price as amount'),
            DB::raw('"VNĐ" as currency'),
            DB::raw('"2" as type_import'),
            DB::raw('"increase" as type_contract')
        ])
        ->leftJoin('products as p', 'p.id', '=', 'ibcp.product_id')
        ->leftJoin('inland_buy_contracts as ibc', 'ibc.id', '=', 'ibcp.parent_id')
        ->leftJoin('customers as sup', 'sup.id', '=', 'ibc.supplier_id')
        ->leftJoin('employees as e', 'e.id', '=', 'ibc.created_by')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->leftJoin('companies as com', 'com.id', '=', 'em_info.company_id')
        ->where('ibc.status', 1);
        $inland_buy_contract = $this->filter($inland_buy_contract, $request, 'ibc', 'ibcp');

        $buy_contract2 = BuyContractProductDetail2::query()->from('buy_contract_product_detail2 as bcpd2')
        ->select([
            'bc2.supplier_id',
            'bc2.supplier_name',
            'sup.code as supplier_code',
            'bcpd2.product_id',
            'p.name as product_name',
            'p.code as product_code',
            'bcp2.model_name',
            'bcpd2.qty',
            'bc2.code as contract_code',
            'bc2.id as contract_id',
            'bc2.parent_code as parent_code',
            'bc2.parent_id as parent_id',
            'bc2.payed_cost',
            DB::raw('bcpd2.qty * bcpd2.price as amount'),
            'bc2.currency',
            DB::raw('"11" as type_import'),
            DB::raw('CASE WHEN bc2.type in (1,2) THEN "increase" ELSE "decrease" END as type_contract')
        ])
        ->leftJoin('buy_contract_product2 as bcp2', 'bcp2.id', '=', 'bcpd2.parent_id')
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bcpd2.buy_contract2_id')
        ->leftJoin('customers as sup', 'sup.id', '=', 'bc2.supplier_id')
        ->leftJoin('products as p', 'p.id', '=', 'bcpd2.product_id')
        ->leftJoin('employees as e', 'e.id', '=', 'bc2.created_by')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->leftJoin('companies as com', 'com.id', '=', 'em_info.company_id')
        ->where('bc2.status', 1);
        $buy_contract2 = $this->filter($buy_contract2, $request, 'bc2', 'bcp2');

        $inland_buy_contract_new = InlandBuyContractNewProductDetail::query()->from('inland_buy_contract_new_product_details as ibcnpd')
        ->select([
            'ibcn.supplier_id',
            'ibcn.supplier_name',
            'sup.code as supplier_code',
            'ibcnpd.product_id',
            'p.name as product_name',
            'p.code as product_code',
            'ibcnp.model_name',
            'ibcnpd.qty',
            'ibcn.code as contract_code',
            'ibcn.id as contract_id',
            'ibcn.parent_code as parent_code',
            'ibcn.parent_id as parent_id',
            'ibcn.payed_cost',
            DB::raw('ibcnpd.qty * ibcnpd.price as amount'),
            DB::raw('"VNĐ" as currency'),
            DB::raw('"15" as type_import'),
            DB::raw('CASE WHEN ibcn.type in (1,2,3,4) THEN "increase" ELSE "decrease" END as type_contract')
        ])
        ->leftJoin('inland_buy_contract_new_products as ibcnp', 'ibcnp.id', '=', 'ibcnpd.parent_id')
        ->leftJoin('inland_buy_contract_news as ibcn', 'ibcn.id', '=', 'ibcnpd.inland_buy_contract_new_id')
        ->leftJoin('customers as sup', 'sup.id', '=', 'ibcn.supplier_id')
        ->leftJoin('products as p', 'p.id', '=', 'ibcnpd.product_id')
        ->leftJoin('employees as e', 'e.id', '=', 'ibcn.created_by')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->leftJoin('companies as com', 'com.id', '=', 'em_info.company_id')
        ->where('ibcn.status', 1);



        $inland_buy_contract_new = $this->filter($inland_buy_contract_new, $request, 'ibcn', 'ibcnp');

        $result = $inland_buy_contract->unionAll($buy_contract2)->unionAll($inland_buy_contract_new);

        $query = DB::table($result, 'result')
        ->select([
            'result.product_id',
            'result.product_name',
            'result.product_code',
            'result.model_name',
            'result.supplier_code',
            'result.supplier_name',
            'result.supplier_id',
            'result.contract_id',
            'result.contract_code',
            'result.parent_id',
            'result.parent_code',
            'result.currency',
            'result.type_import',
            'result.payed_cost',
            'result.type_contract',
            DB::raw('SUM(result.qty) as qty'),
        ]);

        if ($request->type_report == 1) {
            $query->addSelect([
                DB::raw('SUM(result.amount) as amount'),
            ]);
            $query->groupBy('result.supplier_id', 'result.product_id', 'result.currency')
            ->orderBy('result.supplier_id')
            ->orderBy('result.product_id');
            return $query->get();
        } else {

            $result1 = $query->groupBy('result.contract_id', 'result.contract_code')
            ->orderBy('result.supplier_id')
            ->orderBy('result.contract_id');

            $query1 = DB::table($result1, 'result1')
            ->select([
                'result1.*',
                'result1.payed_cost as amount',
                DB::raw('COALESCE(result1.parent_id, result1.contract_id) as contract_id'),
                DB::raw('COALESCE(result1.parent_code, result1.contract_code) as contract_code'),
                DB::raw('SUM(CASE WHEN result1.type_contract = "increase" THEN result1.payed_cost ELSE -result1.payed_cost END) as amount'),
            ])
            ->groupByRaw('COALESCE(result1.parent_id, result1.contract_id)')
            ->groupByRaw('COALESCE(result1.parent_code, result1.contract_code)')
            ->orderBy('result1.supplier_id')
            ->orderByRaw('COALESCE(result1.parent_id, result1.contract_id)');

            return $query1->get();
        }



    }

    public function filter ($query, $request, $contract, $product) {
        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $query->where('com.id', auth()->user()->info->company_id);
        }
        if ($request->company_id) {
            $query->where('com.id', $request->company_id);
        }
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where($contract.'.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where($contract.'.created_at', '<=', $date_to);
        }

        if ($request->supplier_id) {
            $query->where($contract.'.supplier_id', $request->supplier_id);
        }

        if ($request->contract_code) {
            $query->where($contract.'.code', 'like', "%$request->contract_code%");
        }

        if ($request->brand_id) {
            $query->whereIn('p.brand_id', $request->brand_id);
        }

        if ($request->manufacture_id) {
            $query->whereIn('p.manufacture_id', $request->manufacture_id);
        }

        if ($request->group_id) {
            $query->whereIn('p.group_id', $request->group_id);
        }

        if ($request->product_search) {
            $query->where('p.code', 'like', "%$request->product_search%")->orWhere('p.name', 'like', "%$request->product_search%");
        }

        if ($request->model_name) {
            $query->where($product.'.model_name', 'like', "%$request->model_name%");
        }


        return $query;
    }

    public function render($data, $request)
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
                    'amount' => $item->amount,
                    'qty' => $item->qty,
                    'products' => [],
                    'contracts' => [],
                ];
            } else {
                $suppliers[$supplier_id]['amount'] += $item->amount;
                $suppliers[$supplier_id]['qty'] += $item->qty;
            }
            if ($request->type_report == 1) {
                array_push($suppliers[$supplier_id]['products'], [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'product_code' => $item->product_code,
                    'model_name' => $item->model_name,
                    'qty' => $item->qty,
                    'amount' => $item->amount,
                    'currency' => $item->currency,
                ]);
            } else {
                array_push($suppliers[$supplier_id]['contracts'], [
                    'type_import' => $item->type_import,
                    'contract_id' => $item->contract_id,
                    'contract_code' => $item->contract_code,
                    'qty' => $item->qty,
                    'amount' => $item->amount,
                    'currency' => $item->currency,
                ]);
            }


        }

        return collect(array_values($suppliers));
    }

    public function getTablePrint($data, $request, $type = 'print')
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            if ($request->type_report == 1) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="3"><b>'. str_replace('&', ' &amp; ', $item['supplier_code']) .' - '. str_replace('&', ' &amp; ', $item['supplier_name']) .'</b></td>';
                if ($type == 'print') {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['qty'] != 0 ? formatCurrency($item['qty'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? formatCurrency($item['amount'], 2) : '-') .'</b></td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['qty'] != 0 ? ($item['qty']) : '-') .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? ($item['amount']) : '-') .'</b></td>';
                }
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>';
                $rows .= '</tr>';
                foreach ($item['products'] as $indexProduct => $product) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($indexProduct + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_name']) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['model_name']) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['product_code']) .'</td>';
                    if ($type == 'print') {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['qty'] != 0 ? formatCurrency($product['qty'], 2) : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['amount'] != 0 ? formatCurrency($product['amount'], 2) : '-') .'</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['qty'] != 0 ? ($product['qty']) : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['amount'] != 0 ? ($product['amount']) : '-') .'</td>';
                    }
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['currency'] ? $product['currency'] : '-') .'</td>';
                    $rows .= '</tr>';
                }
            } else {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $item['supplier_code']) .' - '. str_replace('&', ' &amp; ', $item['supplier_name']) .'</b></td>';
                if ($type == 'print') {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? formatCurrency($item['amount'], 2) : '-') .'</b></td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? ($item['amount']) : '-') .'</b></td>';
                }
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>';
                $rows .= '</tr>';
                foreach ($item['contracts'] as $indexContract => $contract) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($indexContract + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['contract_code']) .'</td>';
                    if ($type == 'print') {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['amount'] != 0 ? formatCurrency($contract['amount'], 2) : '-') .'</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['amount'] != 0 ? ($contract['amount']) : '-') .'</td>';
                    }
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['currency'] ? $contract['currency'] : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        }

        $total = '';
        $title = '';
        $total_colspan = 0;
        if ($request->type_report == 1) {
            $total_colspan = 4;
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 380px"><b>Tên hàng</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Model</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 220px"><b>Mã hàng</b></td>
            <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Số lượng</b></td>';
        } else {
            $total_colspan = 2;
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 480px"><b>Số hợp đồng</b></td>';
        }

        if ($type == 'print') {
            if ($request->type_report == 1) {
                $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['qty']) != 0 ? formatCurrency($data['summary']['qty'], 2) : '-') .'</b></td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['amount']) != 0 ? formatCurrency($data['summary']['amount'], 2) : '-') .'</b></td>';
            } else {
                $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['amount']) != 0 ? formatCurrency($data['summary']['amount'], 2) : '-') .'</b></td>';
            }
        } else {
            if ($request->type_report == 1) {
                $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['qty']) != 0 ? ($data['summary']['qty']) : '-') .'</b></td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['amount']) != 0 ? ($data['summary']['amount']) : '-') .'</b></td>';
            } else {
                $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['amount']) != 0 ? ($data['summary']['amount']) : '-') .'</b></td>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    '.$title.'
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Giá trị</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Đơn vị tiền</b></td>
                </tr>
                <tr style="font-size:14px;">
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="'.$total_colspan.'"><b>TỔNG CỘNG</b></td>
                    '.$total.'
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
