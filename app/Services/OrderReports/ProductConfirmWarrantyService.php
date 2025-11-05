<?php

namespace App\Services\OrderReports;

use App\Model\Accounting\Cost;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductCost;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductItem;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandBuyContractProduct;
use App\Model\Order\Invoice2;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImportDetail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProductConfirmWarrantyService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {

        $item = FirmWarrantyConfirmProductItem::query()->from('firm_warranty_confirm_product_items as fwcpi')
        ->select([
            'fwc.id as confirm_id',
            'fwc.code as confirm_code',
            'fwc.approved_time as confirm_date',
            'fwr.created_at as confirm_date_request',
            'fwcp.product_id',
            'fwcp.product_code',
            'fwcp.product_name',
            'fwcp.model_name',
            'fwcp.serial',
            'fwcp.customer_id',
            'fwcp.customer_code',
            'fwcp.customer_name',
            'fwcpi.product_id as object_id',
            'fwcpi.product_code as object_code',
            'fwcpi.product_name as object_name',
            'pm.name as model_name',
            'fwcpi.qty',
            DB::raw('fwcpi.qty * fwcpi.price as amount'),
            'fwcpi.status',
            'c.code as currency',
        ])
        ->leftJoin('firm_warranty_confirm_products as fwcp', 'fwcp.id', '=', 'fwcpi.firm_warranty_confirm_product_id')
        ->leftJoin('firm_warranty_confirms as fwc', 'fwc.id', '=', 'fwcpi.firm_warranty_confirm_id')
        ->leftJoin('firm_warranty_requests as fwr', 'fwr.id', '=', 'fwc.firm_warranty_request_id')
        ->leftJoin('products as p', 'p.id', '=', 'fwcp.product_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->leftJoin('currencies as c', 'c.id', '=', 'fwcp.currency_id')
        ->whereIn('fwc.status', [3,5,6]);
        if (strlen($request->status) > 0) {
            $item->where('fwcpi.status', $request->status);
        }
        $item = $this->filter($item, $request);


        $cost = FirmWarrantyConfirmProductCost::query()->from('firm_warranty_confirm_product_costs as fwcpc')
        ->select([
            'fwc.id as confirm_id',
            'fwc.code as confirm_code',
            'fwc.approved_time as confirm_date',
            'fwr.created_at as confirm_date_request',
            'fwcp.product_id',
            'fwcp.product_code',
            'fwcp.product_name',
            'fwcp.model_name',
            'fwcp.serial',
            'fwcp.customer_id',
            'fwcp.customer_code',
            'fwcp.customer_name',
            DB::raw('"" as object_id'),
            DB::raw('"" as object_code'),
            'fwcpc.cost_name as object_name',
            DB::raw('"" as model_name'),
            DB::raw('"" as qty'),
            'fwcpc.amount_confirm as amount',
            'fwcpc.status',
            'c.code as currency',
        ])
        ->leftJoin('firm_warranty_confirm_products as fwcp', 'fwcp.id', '=', 'fwcpc.firm_warranty_confirm_product_id')
        ->leftJoin('firm_warranty_confirms as fwc', 'fwc.id', '=', 'fwcpc.firm_warranty_confirm_id')
        ->leftJoin('firm_warranty_requests as fwr', 'fwr.id', '=', 'fwc.firm_warranty_request_id')
        ->leftJoin('products as p', 'p.id', '=', 'fwcp.product_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->leftJoin('currencies as c', 'c.id', '=', 'fwcp.currency_id')
        ->whereIn('fwc.status', [3,5,6]);
        if (strlen($request->status) > 0) {
            $cost->where('fwcpc.status', $request->status);
        }
        $cost = $this->filter($cost, $request);

        return $item->union($cost)->get();

    }

    public function filter ($query, $request) {
        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $query->where('fwc.company_id', auth()->user()->info->company_id);
        }

        if ($request->company_id) {
            $query->where('fwc.company_id', $request->company_id);
        }

        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where('fwc.approved_time', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where('fwc.approved_time', '<=', $date_to);
        }



        if ($request->firm_warranty_confirm_code) {
            $query->where('fwc.code', $request->firm_warranty_confirm_code);
        }

        if ($request->supplier_id) {
            $query->where('fwc.supplier_id', $request->supplier_id);
        }

        if ($request->customer_id) {
            $query->where('fwcp.customer_id', $request->customer_id);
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
            $query->where(function ($q) use ($request) {
                $q->orWhere('p.code', 'like', "%$request->product_search%")->orWhere('p.name', 'like', "%$request->product_search%");
            });
        }

        if ($request->model_name) {
            $query->where('pm.name', 'like', "%$request->model_name%");
        }


        return $query;
    }

    public function render($data, $request)
    {

        $confirms = [];
        foreach ($data as $item) {
            $key = $item->confirm_id.'-'.$item->product_id.'-'.$item->customer_id;
            if (!$key) continue;
            if (!isset($confirms[$key])) {
                $confirms[$key] = [
                    'confirm_id' => $item->confirm_id,
                    'confirm_code' => $item->confirm_code,
                    'confirm_date' => $item->confirm_date,
                    'confirm_date_request' => $item->confirm_date_request,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'product_code' => $item->product_code,
                    'model_name' => $item->model_name,
                    'serial' => $item->serial,
                    'customer_id' => $item->customer_id,
                    'customer_code' => $item->customer_code,
                    'customer_name' => $item->customer_name,
                    'products' => [],
                ];
            }
            array_push($confirms[$key]['products'], [
                'object_id' => $item->object_id,
                'object_code' => $item->object_code,
                'object_name' => $item->object_name,
                'model_name' => $item->model_name,
                'qty' => $item->qty,
                'amount' => $item->amount,
                'status' => $item->status,
                'currency' => $item->currency,
            ]);

        }

        return collect(array_values($confirms));
    }

    public function getTablePrint($data, $type = 'print')
    {
        $rows = '';
        $statuses = FirmWarrantyConfirmProductCost::STATUSES;

        foreach ($data['data'] as $index => $item) {
            $rowspan = collect($item['products'])->count();
            $product_shift = collect($item['products'])->shift();
            $status = array_find_el($statuses, function($el) use ($product_shift) {
                return $el['id'] == $product_shift['status'];
            });

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. str_replace('&', ' &amp; ', $item['confirm_code']) .'</td>';
            if ($type == 'export') {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. Carbon::parse($item['confirm_date'])->format('d/m/Y') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. Carbon::parse($item['confirm_date_request'])->format('d/m/Y') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"'. ($rowspan > 1 ? ' rowspan="'.$rowspan.'"': '') .'>'.
                        '<span>'. str_replace('&', ' &amp; ', $item['product_name']) .'</span><br>'.
                        '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ', $item['product_code']) .
                    '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. str_replace('&', ' &amp; ', $item['model_name']) .'</td>';
            } else {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"'. ($rowspan > 1 ? ' rowspan="'.$rowspan.'"': '') .'>'.
                        '<span>'. str_replace('&', ' &amp; ', $item['product_name']) .'</span><br>'.
                        '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ', $item['product_code']) .'<br>'.
                        '<span style="font-weight: bold">Model: </span>'. str_replace('&', ' &amp; ', $item['model_name']) .
                    '</td>';
            }
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. str_replace('&', ' &amp; ', $item['serial']) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. str_replace('&', ' &amp; ', $item['customer_code']) .' - '. str_replace('&', ' &amp; ', $item['customer_name']) .'</td>';
            if (isset($product_shift['object_id']) && $product_shift['object_id'] != '') {
                if ($type == 'export') {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                            '<span>'. str_replace('&', ' &amp; ', $product_shift['object_name']) .'</span><br>'.
                            '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ', $product_shift['object_code']) .
                        '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product_shift['model_name']) .'</td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                            '<span>'. str_replace('&', ' &amp; ', $product_shift['object_name']) .'</span><br>'.
                            '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ', $product_shift['object_code']) . '<br>'.
                            '<span style="font-weight: bold">Model: </span>'. str_replace('&', ' &amp; ', $product_shift['model_name']) .
                        '</td>';
                }

            } else {
                if ($type == 'export') {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                            '<span>'. str_replace('&', ' &amp; ', $product_shift['object_name']) .'</span>'.
                        '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product_shift['model_name']) .'</td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                            '<span>'. str_replace('&', ' &amp; ', $product_shift['object_name']) .'</span>'.
                        '</td>';
                }
            }

            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($product_shift['qty'] ? formatCurrency($product_shift['qty']) : '').'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. formatCurrency($product_shift['amount'], 2).' '. $product_shift['currency'] .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
            foreach (collect($item['products'])->skip(1) as $product) {
                $status = array_find_el($statuses, function($el) use ($product) {
                    return $el['id'] == $product['status'];
                });

                $rows .= '<tr>';
                if (isset($product['object_id']) && $product['object_id'] != '') {
                    if ($type == 'export') {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                                '<span>'. str_replace('&', ' &amp; ', $product['object_name']) .'</span><br>'.
                            '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ', $product['object_code']) .
                        '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['model_name']) .'</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                                '<span>'. str_replace('&', ' &amp; ', $product['object_name']) .'</span><br>'.
                            '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ', $product['object_code']) . '<br>'.
                            '<span style="font-weight: bold">Model: </span>'. str_replace('&', ' &amp; ', $product['model_name']) .
                        '</td>';
                    }
                } else {
                    if ($type == 'export') {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                                '<span>'. str_replace('&', ' &amp; ', $product['object_name']) .'</span>'.
                        '</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $product['model_name']) .'</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                                '<span>'. str_replace('&', ' &amp; ', $product['object_name']) .'</span>'.
                        '</td>';
                    }
                }

                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($product['qty'] ? formatCurrency($product['qty']) : '') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. formatCurrency($product['amount'], 2).' '. $product['currency'] .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'. ($status ? $status['name'] : '') .'</td>';
                $rows .= '</tr>';
            }
        }

        $title = '';
        $title_detail = '';
        if ($type == 'export') {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Ngày xác nhận BH</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>Ngày yêu cầu BH</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 400px" rowspan="2"><b>Tên hàng hóa được BH</b></td>';
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Model</b></td>';

            $title_detail .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 400px"><b>Tên hàng/Dịch vụ</b></td>';
            $title_detail .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px"><b>Model</b></td>';
        } else {
            $title .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 400px" rowspan="2"><b>Tên hàng hóa được BH</b></td>';

            $title_detail .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 400px"><b>Tên hàng/Dịch vụ</b></td>';
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Xác nhận BH</b></td>
                    '.$title.'
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px" rowspan="2"><b>Serial</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 400px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="5"><b>Bảo hành bằng hàng/tiền</b></td>
                </tr>
                <tr>
                    '.$title_detail.'
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Giá trị</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
