<?php

namespace App\Services\OrderReports;

use App\Model\Accounting\Cost;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\Invoice2;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImportDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ImportProductSaleService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {
        $product_import = ProductImportDetail::query()->from('product_import_details as pid')
        ->select([
            'pid.product_id',
            'p.name as product_name',
            'p.code as product_code',
            'pm.name as model_name',
            'pid.qty as qty',
            'pid.supplier_price',
            'pi.exchange_rate',
            'pi.currency',
            'pir.supplier_id',
            'sup.code as supplier_code',
            'sup.fullname as supplier_name',
            DB::raw('pid.supplier_price * pid.qty as amount'),
            DB::raw('pid.supplier_price * pid.qty * COALESCE(pi.exchange_rate, 1) as amount_exchange'),
            DB::raw('COALESCE(ibc.code, bc2.code, ibcn.code) as contract_code'),
            DB::raw('COALESCE(ibc.id, bc2.id, ibcn.id) as contract_id'),
            DB::raw('"import" as type'),
            'pir.type as type_import'
        ])
        ->leftJoin('products as p', 'p.id', '=', 'pid.product_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->leftJoin('product_imports as pi', 'pi.id', '=', 'pid.parent_id')
        ->whereIn('pi.type', [2, 11, 15])

        ->leftJoin('product_import_requests as pir', 'pir.id', '=', 'pi.product_import_request_id')
        ->leftJoin('customers as sup', 'sup.id', '=', 'pir.supplier_id')

        ->leftJoin('product_arrived_notifies as pan', function ($join) {
            $join->on('pan.id', '=', 'pir.notify_id')->where('pir.type', 2);
        })
        ->leftJoin('inland_buy_contracts as ibc', 'ibc.id', '=', 'pan.inland_buy_contract_id')

        ->leftJoin('order_import_requests as oir', function ($join) {
            $join->on('oir.id', '=', 'pir.order_import_request_id')->where('pir.type', 11);
        })
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'oir.buy_contract2_id')

        ->leftJoin('inland_product_arrived_news as ipan', function ($join) {
            $join->on('ipan.id', '=', 'pir.inland_product_arrived_new_id')->where('pir.type', 15);
        })
        ->leftJoin('inland_buy_contract_news as ibcn', 'ibcn.id', '=', 'ipan.inland_buy_contract_new_id');
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $product_import->where('pi.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $product_import->where('pi.created_at', '<=', $date_to);
        }
        $product_import = $this->filter($product_import, $request);

        $product_export = ProductExportDetail::query()->from('product_export_details as ped')
        ->select([
            'ped.product_id',
            'p.name as product_name',
            'p.code as product_code',
            'pm.name as model_name',
            'ped.qty as qty',
            'ped.allocated_price as supplier_price',
            DB::raw('COALESCE(pir.exchange_rate, 1) as exchange_rate'),
            'pir.currency',
            'pir.supplier_id',
            'sup.code as supplier_code',
            'sup.fullname as supplier_name',
            DB::raw('ped.allocated_price * ped.qty as amount'),
            DB::raw('ped.allocated_price * ped.qty * COALESCE(pir.exchange_rate, 1) as amount_exchange'),
            DB::raw('COALESCE(ibc.code, bc2.code, ibcn.code) as contract_code'),
            DB::raw('COALESCE(ibc.id, bc2.id, ibcn.id) as contract_id'),
            DB::raw('"export" as type'),
            'pir.type as type_import'
        ])
        ->leftJoin('products as p', 'p.id', '=', 'ped.product_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->leftJoin('product_exports as pe', 'pe.id', '=', 'ped.parent_id')
        ->where('pe.type', 4)
        ->leftJoin('product_export_requests as per', 'per.id', '=', 'pe.product_export_request_id')
        ->leftJoin('product_import_requests as pir', 'pir.id', '=', 'per.product_import_request_id')
        ->leftJoin('customers as sup', 'sup.id', '=', 'pir.supplier_id')

        ->leftJoin('product_arrived_notifies as pan', function ($join) {
            $join->on('pan.id', '=', 'pir.notify_id')->where('pir.type', 2);
        })
        ->leftJoin('inland_buy_contracts as ibc', 'ibc.id', '=', 'pan.inland_buy_contract_id')

        ->leftJoin('order_import_requests as oir', function ($join) {
            $join->on('oir.id', '=', 'pir.order_import_request_id')->where('pir.type', 11);
        })
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'oir.buy_contract2_id')

        ->leftJoin('inland_product_arrived_news as ipan', function ($join) {
            $join->on('ipan.id', '=', 'pir.inland_product_arrived_new_id')->where('pir.type', 15);
        })
        ->leftJoin('inland_buy_contract_news as ibcn', 'ibcn.id', '=', 'ipan.inland_buy_contract_new_id');
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $product_export->where('pe.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $product_export->where('pe.created_at', '<=', $date_to);
        }
        $product_export = $this->filter($product_export, $request);

        $query = DB::table($product_import->union($product_export), 'result')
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
            'result.currency',
            'result.type_import',
            DB::raw('max(result.supplier_price) as supplier_price'),
            DB::raw('max(result.exchange_rate) as exchange_rate'),
            DB::raw('SUM(CASE WHEN result.type = "import" THEN result.qty ELSE -result.qty END) as qty'),
            DB::raw('SUM(CASE WHEN result.type = "import" THEN result.amount ELSE -result.amount END) as amount'),
            DB::raw('SUM(CASE WHEN result.type = "import" THEN result.amount_exchange ELSE -result.amount_exchange END) as amount_exchange'),
        ]);

        if ($request->type_report == 1) {
            $query->groupBy('result.supplier_id', 'result.product_id')->orderBy('result.supplier_id')->orderBy('result.product_id');
        } else {
            $query->groupBy('result.supplier_id', 'result.contract_id', 'result.contract_code', 'result.type_import')->orderBy('result.supplier_id')->orderBy('result.contract_id');
        }

        return $query->get();

    }

    public function filter ($query, $request) {

        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $query->where('pir.company_id', auth()->user()->info->company_id);
        }

        if ($request->supplier_id) {
            $query->where('pir.supplier_id', $request->supplier_id);
        }

        if ($request->contract_code) {
            $query->where(function ($q) use ($request) {
                $q->where('ibc.code', 'like', "%$request->contract_code%")->orWhere('bc2.code', 'like', "%$request->contract_code%")
                ->orWhere('ibcn.code', 'like', "%$request->contract_code%");
            });
        }

        if ($request->brand_id) {
            $query->where('p.brand_id', $request->brand_id);
        }

        if ($request->manufacture_id) {
            $query->where('p.manufacture_id', $request->manufacture_id);
        }

        if ($request->group_id) {
            $query->where('p.group_id', $request->group_id);
        }

        if ($request->product_search) {
            $query->where('p.code', 'like', "%$request->product_search%")->orWhere('p.name', 'like', "%$request->product_search%");
        }

        if ($request->model_name) {
            $query->where('pm.name', 'like', "%$request->model_name%");
        }

        if ($request->company_id) {
            $query->where('pir.company_id', $request->company_id);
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
                    'amount_exchange' => $item->amount_exchange,
                    'amount' => $item->amount,
                    'qty' => $item->qty,
                    'products' => [],
                    'contracts' => [],
                ];
            } else {
                $suppliers[$supplier_id]['amount_exchange'] += $item->amount_exchange;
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
                    'supplier_price' => $item->supplier_price,
                    'amount' => $item->amount,
                    'amount_exchange' => $item->amount_exchange,
                    'currency' => $item->currency,
                ]);
            } else {
                array_push($suppliers[$supplier_id]['contracts'], [
                    'type_import' => $item->type_import,
                    'contract_id' => $item->contract_id,
                    'contract_code' => $item->contract_code,
                    'qty' => $item->qty,
                    'supplier_price' => $item->supplier_price,
                    'amount' => $item->amount,
                    'amount_exchange' => $item->amount_exchange,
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
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount_exchange'] != 0 ? formatCurrency($item['amount_exchange']) : '-') .'</b></td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['qty'] != 0 ? ($item['qty']) : '-') .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? ($item['amount']) : '-') .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount_exchange'] != 0 ? ($item['amount_exchange']) : '-') .'</b></td>';
                }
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
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['currency'] ? $product['currency'] : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['amount_exchange'] != 0 ? formatCurrency($product['amount_exchange']) : '-') .'</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['qty'] != 0 ? ($product['qty']) : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['amount'] != 0 ? ($product['amount']) : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['currency'] ? $product['currency'] : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($product['amount_exchange'] != 0 ? ($product['amount_exchange']) : '-') .'</td>';
                    }
                    $rows .= '</tr>';
                }
            } else {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $item['supplier_code']) .' - '. str_replace('&', ' &amp; ', $item['supplier_name']) .'</b></td>';
                if ($type == 'print') {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? formatCurrency($item['amount'], 2) : '-') .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount_exchange'] != 0 ? formatCurrency($item['amount_exchange']) : '-') .'</b></td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? ($item['amount']) : '-') .'</b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($item['amount_exchange'] != 0 ? ($item['amount_exchange']) : '-') .'</b></td>';
                }
                $rows .= '</tr>';
                foreach ($item['contracts'] as $indexContract => $contract) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($indexContract + 1) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['contract_code']) .'</td>';
                    if ($type == 'print') {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['amount'] != 0 ? formatCurrency($contract['amount'], 2) : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['currency'] ? $contract['currency'] : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['amount_exchange'] != 0 ? formatCurrency($contract['amount_exchange']) : '-') .'</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['amount'] != 0 ? ($contract['amount']) : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['currency'] ? $contract['currency'] : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['amount_exchange'] != 0 ? ($contract['amount_exchange']) : '-') .'</td>';
                    }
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
            $total_colspan = 4;
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 480px"><b>Số hợp đồng</b></td>';
        }

        if ($type == 'print') {
            if ($request->type_report == 1) {
                $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['qty']) != 0 ? formatCurrency($data['summary']['qty'], 2) : '-') .'</b></td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['amount_exchange']) != 0 ? formatCurrency($data['summary']['amount_exchange']) : '-') .'</b></td>';
            } else {
                $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['amount_exchange']) != 0 ? formatCurrency($data['summary']['amount_exchange']) : '-') .'</b></td>';
            }
        } else {
            if ($request->type_report == 1) {
                $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['qty']) != 0 ? ($data['summary']['qty']) : '-') .'</b></td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>
                <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['amount_exchange']) != 0 ? ($data['summary']['amount_exchange']) : '-') .'</b></td>';
            } else {
                $total .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. (($data['summary']['amount_exchange']) != 0 ? ($data['summary']['amount_exchange']) : '-') .'</b></td>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    '.$title.'
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Thành tiền nguyên tệ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Đơn vị tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Thành tiền VNĐ</b></td>
                </tr>
                <tr style="font-size:14px;">
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="'.$total_colspan.'"><b>TỔNG CỘNG</b></td>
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
