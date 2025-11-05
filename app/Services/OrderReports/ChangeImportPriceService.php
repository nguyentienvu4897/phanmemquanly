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

class ChangeImportPriceService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {

        $inland_buy_contract = InlandBuyContractProduct::query()->from('inland_buy_contract_products as ibcp')
        ->select([
            'ibcp.product_id',
            'ibcp.product_name',
            'ibcp.code as product_code',
            'ibcp.model_name',
            'ibc.code as contract_code',
            'ibc.id as contract_id',
            'ibcp.supplier_price as price',
            DB::raw('"VNĐ" as currency'),
            DB::raw('"2" as type_import'),
            'ibc.created_at'
        ])
        ->leftJoin('products as p', 'p.id', '=', 'ibcp.product_id')
        ->leftJoin('inland_buy_contracts as ibc', 'ibc.id', '=', 'ibcp.parent_id')
        ->where('ibc.status', 1);
        $inland_buy_contract = $this->filter($inland_buy_contract, $request, 'ibc', 'ibcp');

        $buy_contract2 = BuyContractProductDetail2::query()->from('buy_contract_product_detail2 as bcpd2')
        ->select([
            'bcpd2.product_id',
            'p.name as product_name',
            'p.code as product_code',
            'bcp2.model_name',
            'bc2.code as contract_code',
            'bc2.id as contract_id',
            'bcpd2.price as price',
            'bc2.currency',
            DB::raw('"11" as type_import'),
            'bc2.created_at'
        ])
        ->leftJoin('buy_contract_product2 as bcp2', 'bcp2.id', '=', 'bcpd2.parent_id')
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bcpd2.buy_contract2_id')
        ->leftJoin('products as p', 'p.id', '=', 'bcpd2.product_id')
        ->where('bc2.status', 1);
        $buy_contract2 = $this->filter($buy_contract2, $request, 'bc2', 'bcp2');

        $inland_buy_contract_new = InlandBuyContractNewProductDetail::query()->from('inland_buy_contract_new_product_details as ibcnpd')
        ->select([
            'ibcnpd.product_id',
            'p.name as product_name',
            'p.code as product_code',
            'ibcnp.model_name',
            'ibcn.code as contract_code',
            'ibcn.id as contract_id',
            'ibcnpd.price',
            DB::raw('"VNĐ" as currency'),
            DB::raw('"15" as type_import'),
            'ibcn.created_at'
        ])
        ->leftJoin('inland_buy_contract_new_products as ibcnp', 'ibcnp.id', '=', 'ibcnpd.parent_id')
        ->leftJoin('inland_buy_contract_news as ibcn', 'ibcn.id', '=', 'ibcnpd.inland_buy_contract_new_id')
        ->leftJoin('products as p', 'p.id', '=', 'ibcnpd.product_id')
        ->where('ibcn.status', 1);
        $inland_buy_contract_new = $this->filter($inland_buy_contract_new, $request, 'ibcn', 'ibcnp');

        $result = $inland_buy_contract->union($buy_contract2)->union($inland_buy_contract_new);

        $query = DB::table($result, 'result')
        ->select([
            'result.product_id',
            'result.product_name',
            'result.product_code',
            'result.model_name',
            'result.contract_id',
            'result.contract_code',
            'result.currency',
            'result.price',
            'result.type_import',
            'result.created_at',
            DB::raw("'' as prev_price")
        ]);

        $query->groupBy('result.product_id', 'result.contract_id', 'result.contract_code', 'result.currency', 'result.price', 'result.type_import', 'result.model_name', 'result.created_at')
        ->orderBy('result.product_id')
        ->orderBy('result.created_at');
        
        $data = $query->get();
        $prev_price = null;
        $product_id = null;
        foreach ($data as $item) {
            if ($item->product_id == $product_id) {
                $item->prev_price = $prev_price;
            }
            $prev_price = $item->price;
            $product_id = $item->product_id;
        }
        return $data;

    }

    public function filter ($query, $request, $contract, $product) {
        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $query->where($contract.'.company_id', auth()->user()->info->company_id);
        }
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where($contract.'.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where($contract.'.created_at', '<=', $date_to);
        }

        // if ($request->contract_code) {
        //     $query->where($contract.'.code', 'like', "%$request->contract_code%");
        // }

        if ($request->supplier_id) {
            $query->where($contract.'.supplier_id', $request->supplier_id);
        }

        if ($request->brand_id) {
            $query->where('p.brand_id', $request->brand_id);
        }

        if ($request->supplier_id) {
            $query->where($contract . '.supplier_id', $request->supplier_id);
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
            $query->where($product.'.model_name', 'like', "%$request->model_name%");
        }

        if ($request->company_id) {
            $query->where($contract.'.company_id', $request->company_id);
        }
        return $query;
    }

    public function render($data, $request)
    {

        $products = [];
        foreach ($data as $item) {
            $product_id = $item->product_id;
            if (!$product_id) continue;
            if (!isset($products[$product_id])) {
                $products[$product_id] = [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'product_code' => $item->product_code,
                    'model_name' => $item->model_name,
                    'contracts' => [],
                ];
            }
            $change = 0;
            if ($item->prev_price) {
                $change = ($item->price - $item->prev_price) / $item->prev_price * 100;
            }
            array_push($products[$product_id]['contracts'], [
                'type_import' => $item->type_import,
                'contract_id' => $item->contract_id,
                'contract_code' => $item->contract_code,
                'price' => $item->price,
                'prev_price' => $item->prev_price,
                'currency' => $item->currency,
                'created_at' => $item->created_at,
                'change' => $change
            ]);


        }

        return collect(array_values($products));
    }

    public function getTablePrint($data) 
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. 
                '<b>'. str_replace('&', ' &amp; ', $item['product_name']) .'</b>' .
                '<br><b>Model: </b>'. str_replace('&', ' &amp; ', $item['model_name']) .
                '<br><b>Mã hàng: </b>'. str_replace('&', ' &amp; ', $item['product_code']) .
            '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b></b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b></b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b></b></td>';
            $rows .= '</tr>';
            foreach ($item['contracts'] as $indexContract => $contract) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($indexContract + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $contract['contract_code']) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['currency'] ? $contract['currency'] : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['price'] != 0 ? formatCurrency($contract['price'], 2) : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($contract['change'] != 0 ? formatCurrency($contract['change'], 2) : '-') .'</td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 480px"><b>Hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Đơn vị tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Đơn giá</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Biến động (%)</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
