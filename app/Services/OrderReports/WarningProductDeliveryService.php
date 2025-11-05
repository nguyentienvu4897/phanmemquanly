<?php

namespace App\Services\OrderReports;

use App\Model\Accounting\Cost;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\Invoice2;
use App\Model\Warehouse\OrderImportRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Constant;
use App\Model\Order\Port;

class WarningProductDeliveryService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {
        $now = Carbon::now()->toDateString();
        $company = auth()->user()->info->company;

        $warning_product_delivery = $company->warning_product_delivery ?? 0;

        $query = BuyContractProductDetail2::query()->from('buy_contract_product_detail2 as bcpd')
        ->select([
            'bc2.code',
            'bc2.id as buy_contract2_id',
            'bc2.supplier_id as supplier_id',
            'sup.code as supplier_code',
            'bc2.supplier_name as supplier_name',
            'bcpd.customer_id',
            'bcpd.customer_name',
            'bcpd.date_needed',
            'bcpd.request_note',
            'bcpd.type',
            'c.code as customer_code',
            'or2.id as order_request2_id',
            'or2.code as order_request2_code',
            'em_info.fullname as employee_name',
            'dept.code as department_code',
            'bcp2.product_id',
            'bcp2.product_name as english_name',
            'bcp2.product_code',
            'p.name as product_name',
            'pi.id as pi_id',
            'bcp2.pi_number',
            'bcp2.pi_date',
            'bcp2.unit_id',
            'bcp2.unit_name',
            'bcp2.brand_id',
            'bcp2.manufacture_id',
            'bcpd.id',
            'bcpd.delivery_expected_time',
            'bcpd.group_end_port_id',
            'bcpd.method',
            'bcpd.qty',
        ])
        ->where('bcpd.invoice_qty', '>', 0)
        ->leftJoin('buy_contract_product2 as bcp2', 'bcp2.id', '=', 'bcpd.parent_id')
        ->leftJoin('purchase_invoices as pi', 'pi.pi_number', '=', 'bcp2.pi_number')
        ->leftJoin('products as p', 'bcp2.product_id', '=', 'p.id')
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bcp2.parent_id')
        ->leftJoin('customers as sup', 'sup.id', '=', 'bc2.supplier_id')
        ->leftJoin('customers as c', 'c.id', '=', 'bcpd.customer_id')
        ->leftJoin('order_request2 as or2', 'or2.id', '=', 'bcpd.order_request2_id')
        ->leftJoin('employees as e', 'e.id', '=', 'or2.created_by')
        ->leftJoin('employee_infos as em_info', 'e.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'dept.id', '=', 'em_info.department_id')
        ->whereRaw('DATE_SUB(bcpd.delivery_expected_time, INTERVAL ? DAY) < ?', [$warning_product_delivery, $now])
        ->whereRaw('bcp2.product_id not in (Select ip2.product_id from invoice2
        join invoice_product2 as ip2 on ip2.parent_id = invoice2.id where invoice2.buy_contract2_id = bc2.id
        )')
        ->orderBy('bc2.supplier_id')
        ->orderBy('bc2.id');

        if ($request->company_id) {
            $query->where('em_info.company_id', $request->company_id);
        }

        if ($request->supplier_id) {
            $query->where('bc2.supplier_id', $request->supplier_id);
        }

        if ($request->contract_code) {
            $query->where('bc2.code', 'like', "%$request->contract_code%");
        }

        if ($request->pi_number) {
            $query->where('bcp2.pi_number', 'like', "%$request->pi_number%");
        }

        if ($request->brand_id) {
            $query->where('bcp2.brand_id', 'like', "%$request->brand_id%");
        }

        if ($request->manufacture_id) {
            $query->where('bcp2.manufacture_id', 'like', "%$request->manufacture_id%");
        }

        if ($request->product_search) {
            $query->where(function ($q) use ($request) {
                $q->where('p.name', 'like', "%$request->product_search%")->orWhere('bcp2.product_code', 'like', "$request->product_search")
                ->orWhere('bcp2.product_name', 'like', "%$request->product_search%");
            });
        }

        return $query->get();
    }

    public function render($data)
    {

        $suppliers = [];
        foreach ($data as $item) {
            $supplier_id = $item->supplier_id;
            if (!isset($suppliers[$supplier_id])) {
                $suppliers[$supplier_id] = [
                    'supplier_id' => $item->supplier_id,
                    'supplier_name' => $item->supplier_name,
                    'supplier_code' => $item->supplier_code,
                    'buy_contract2' => []
                ];
            }

            if (!isset($suppliers[$supplier_id]['buy_contract2'][$item->buy_contract2_id])) {
                $suppliers[$supplier_id]['buy_contract2'][$item->buy_contract2_id] = [
                    'buy_contract2_id' => $item->buy_contract2_id,
                    'code' => $item->code,
                    'products' => []
                ];
            }

            if (!isset($suppliers[$supplier_id]['buy_contract2'][$item->buy_contract2_id]['products'][$item->product_id])) {
                $suppliers[$supplier_id]['buy_contract2'][$item->buy_contract2_id]['products'][$item->product_id] = [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'product_code' => $item->product_code,
                    'english_name' => $item->english_name,
                    'unit_name' => $item->unit_name,
                    'pi_id' => $item->pi_id,
                    'pi_date' => $item->pi_date,
                    'pi_number' => $item->pi_number,
                    'details' => []
                ];
            }

            array_push($suppliers[$supplier_id]['buy_contract2'][$item->buy_contract2_id]['products'][$item->product_id]['details'], [
                'customer_id' => $item->customer_id,
                'customer_name' => $item->customer_name,
                'customer_code' => $item->customer_code,
                'delivery_expected_time' => $item->delivery_expected_time,
                'group_end_port_id' => $item->group_end_port_id,
                'method' => $item->method,
                'order_request2_code' => $item->order_request2_code,
                'order_request2_id' => $item->order_request2_id,
                'employee_name' => $item->employee_name,
                'department_code' => $item->department_code,
                'date_needed' => $item->date_needed,
                'request_note' => $item->request_note,
                'type' => $item->type,
                'qty' => $item->qty
            ]);

        }
        foreach ($suppliers as $key => $supplier) {
            foreach ($supplier['buy_contract2'] as $key2 => $buy_contract2) {
                $suppliers[$key]['buy_contract2'][$key2]['products'] = array_values($buy_contract2['products']);
            }
            $suppliers[$key]['buy_contract2'] = array_values($suppliers[$key]['buy_contract2']);
        }
        return collect(array_values($suppliers));
    }

    public function getTablePrint($data)
    {
        $rows = '';
        $ports = Port::GROUP_END_PORTS;

        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" colspan="9"><b>'. str_replace('&', ' &amp; ', $item['supplier_code']) .' - '. str_replace('&', ' &amp; ', $item['supplier_name']) .'</b></td>';
            $rows .= '</tr>';
            foreach ($item['buy_contract2'] as $indexContract => $contract) {
                $rowspan = collect($contract['products'])->reduce(function ($acc, $cur) {
                    return $acc + count($cur['details']);
                }, 0);
                $product_shift = collect($contract['products'])->shift();
                $rowspan_product = collect($product_shift['details'])->count();
                $detail_shift = collect($product_shift['details'])->shift();
                $port = array_find_el($ports, function($el) use ($detail_shift) {
                    return $el['id'] == $detail_shift['group_end_port_id'];
                });

                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. ($index + 1).'.'. ($indexContract + 1) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan.'">'. str_replace('&', ' &amp; ', $contract['code']) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"'. ($rowspan_product > 1 ? ' rowspan="'.$rowspan_product.'"': '') .'>'.
                    '<span style="font-weight: bold">Số PI: </span>'. str_replace('&', ' &amp; ', $product_shift['pi_number']) .'<br>'.
                    '<span style="font-weight: bold">Ngày PI: </span>'. Carbon::parse($product_shift['pi_date'])->format('d/m/Y') .
                '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"'. ($rowspan_product > 1 ? ' rowspan="'.$rowspan_product.'"': '') .'>'.
                    '<span style="font-weight: bold">'. str_replace('&', ' &amp; ', $product_shift['english_name']) .'</span><br>'.
                    '<span style="font-weight: bold">Tên TV: </span>'. str_replace('&', ' &amp; ', $product_shift['product_name']) . '<br>'.
                    '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ', $product_shift['product_code']) .
                '</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan_product.'">'. str_replace('&', ' &amp; ', $product_shift['unit_name']) .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. Carbon::parse($detail_shift['delivery_expected_time'])->format('d/m/Y') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($detail_shift['method'] ? Constant::SHIPPING_METHODS[$detail_shift['method']] : '-') .'</td>';
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($port ? $port['name'] : '-') .'</td>';
                if ($detail_shift['type'] == 1) {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                        str_replace('&', ' &amp; ', $detail_shift['customer_code']) .'<br>'.
                        str_replace('&', ' &amp; ', $detail_shift['order_request2_code']) . ' - '. str_replace('&', ' &amp; ', $detail_shift['employee_name']) . ' - '. str_replace('&', ' &amp; ', $detail_shift['department_code']) .
                    '</td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Tồn kho</b></td>';
                }
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. formatCurrency($detail_shift['qty']) .'</td>';
                $rows .= '</tr>';

                foreach (collect($product_shift['details'])->skip(1) as $key => $detail) {
                    $port = array_find_el($ports, function($el) use ($detail) {
                        return $el['id'] == $detail['group_end_port_id'];
                    });

                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. Carbon::parse($detail['delivery_expected_time'])->format('d/m/Y') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($detail['method'] ? Constant::SHIPPING_METHODS[$detail['method']] : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($port ? $port['name'] : '-') .'</td>';
                    if ($detail['type'] == 1) {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                            str_replace('&', ' &amp; ', $detail['customer_code']) .'<br>'.
                            str_replace('&', ' &amp; ', $detail['order_request2_code']) . ' - '. str_replace('&', ' &amp; ', $detail['employee_name']) . ' - '. str_replace('&', ' &amp; ', $detail['department_code']) .
                        '</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Tồn kho</b></td>';
                    }
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. formatCurrency($detail['qty']) .'</td>';
                    $rows .= '</tr>';
                }

                foreach (collect($contract['products'])->skip(1) as $key => $product) {
                    $rowspan_product = collect($product['details'])->count();
                    $detail_shift = collect($product['details'])->shift();
                    $port = array_find_el($ports, function($el) use ($detail_shift) {
                        return $el['id'] == $detail_shift['group_end_port_id'];
                    });

                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"'. ($rowspan_product > 1 ? ' rowspan="'.$rowspan_product.'"': '') .'>'.
                        '<span style="font-weight: bold">Số PI: </span>'. str_replace('&', ' &amp; ', $product['pi_number']) .'<br>'.
                        '<span style="font-weight: bold">Ngày PI: </span>'. Carbon::parse($product['pi_date'])->format('d/m/Y') .
                    '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;"'. ($rowspan_product > 1 ? ' rowspan="'.$rowspan_product.'"': '') .'>'.
                        '<span style="font-weight: bold">'. str_replace('&', ' &amp; ', $product['english_name']) .'</span><br>'.
                        '<span style="font-weight: bold">Tên TV: </span>'. str_replace('&', ' &amp; ', $product['product_name']) . '<br>'.
                        '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ', $product['product_code']) .
                    '</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;" rowspan="'.$rowspan_product.'">'. str_replace('&', ' &amp; ', $product['unit_name']) .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. Carbon::parse($detail_shift['delivery_expected_time'])->format('d/m/Y') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($detail_shift['method'] ? Constant::SHIPPING_METHODS[$detail_shift['method']] : '-') .'</td>';
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($port ? $port['name'] : '-') .'</td>';
                    if ($detail_shift['type'] == 1) {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                            str_replace('&', ' &amp; ', $detail_shift['customer_code']) .'<br>'.
                            str_replace('&', ' &amp; ', $detail_shift['order_request2_code']) . ' - '. str_replace('&', ' &amp; ', $detail_shift['employee_name']) . ' - '. str_replace('&', ' &amp; ', $detail_shift['department_code']) .
                        '</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Tồn kho</b></td>';
                    }
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. formatCurrency($detail_shift['qty']) .'</td>';
                    $rows .= '</tr>';

                    foreach (collect($product['details'])->skip(1) as $key => $detail) {
                        $port = array_find_el($ports, function($el) use ($detail) {
                            return $el['id'] == $detail['group_end_port_id'];
                        });
                        $rows .= '<tr>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. Carbon::parse($detail['delivery_expected_time'])->format('d/m/Y') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($detail['method'] ? Constant::SHIPPING_METHODS[$detail['method']] : '-') .'</td>';
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($port ? $port['name'] : '-') .'</td>';
                        if ($detail['type'] == 1) {
                            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left;">'.
                                str_replace('&', ' &amp; ', $detail['customer_code']) .'<br>'.
                                str_replace('&', ' &amp; ', $detail['order_request2_code']) . ' - '. str_replace('&', ' &amp; ', $detail['employee_name']) . ' - '. str_replace('&', ' &amp; ', $detail['department_code']) .
                            '</td>';
                        } else {
                            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Tồn kho</b></td>';
                        }
                        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. formatCurrency($detail['qty']) .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 14px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px" rowspan="2"><b>Số HĐ</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 140px" rowspan="2"><b>PI</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 400px" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center;" colspan="5"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Dự kiến giao hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Phương thức giao</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Nhóm cảng đến</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 400px"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

}
