<?php

namespace App\Services\RootOrderRequests;


use App\Model\Common\Company;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\RootOrderRequest;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\Warehouse;
use App\Product;
use Carbon\Carbon;
use stdClass;

class RootOrderRequestPrintService {
    public function getDataPrint($object, $type = 'print') {
        $result = [];
        $result['SO_PHIEU'] = $object->code;
        $result['LOGO'] = $object->employee_create->info->company->header;
        $result['CONG_TY'] = $object->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $object->employee_create->info->company->address;
        $result['NGAY_LAP'] = Carbon::parse($object->created_at)->format('d/m/Y');
        $result['NGUOI_DAT_HANG'] = $object->employee_create->fullname;
        $result['PHONG_DAT_HANG'] = $object->employee_create->info->department->name;
        $assign_history = AssignHistory::with(['buyEmployee'=>withInfo()])->where([
            'company_id'=>$object->send_company_id,
            'brand_id'=>$object->brand_id,
            'manufactures_id'=>$object->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        $result['NGUOI_NHAN_DON'] = ($assign_history && $assign_history->buyEmployee) ? $assign_history->buyEmployee->fullname : '';
        $result['THUONG_HIEU'] = $object->brand->name;
        $result['HANG_SX'] = $object->manufacture->name;
        $result['CONG_TY_TIEP_NHAN'] = Company::query()->find($object->send_company_id)->name ?? '';
        $result['GHI_CHU'] = $object->note;
        $result['GHI_CHU_DUYET'] = $object->approver_comment;
        $result['DAI_DIEN_HANG'] = ($assign_history && $assign_history->buyEmployee) ? $assign_history->buyEmployee->fullname : '';
        $result['DAI_DIEN_HANG_KY'] = in_array($object->status, [1, 4, 5]) ? 'Đã ký' : '';
        $result['TBP'] = $object->department_approver ? $object->department_approver->fullname : '';
        $result['TBP_KY'] = in_array($object->status, [1, 2, 4, 5]) ? 'Đã ký' : '';
        if($type == 'print') {
            $result['CHI_TIET'] = $this->getProductTable($object);
        } else {
            $result['CHI_TIET'] = $this->getProductTable4Excel($object);
        }
        return $result;
    }

    public function getProductTable($object) {
        $data = '';

        $object = collect(RootOrderRequest::getDataForShow($object->id))->map(function ($val) {
            if(is_array($val)) {
                return collect($val);
            }
            return $val;
        });

        $products = $object['products']->map(function ($product) {
            $product['row_span'] = count($product['customers']);
            if (count($product['customers']) > 0 && $product['order_company_request_qty'] != 0) $product['row_span'] = count($product['customers']) + 1;
            if(! $product['row_span']) $product['row_span'] = 1;
            return $product;
        });
        foreach ($products as $index => $product) {
            if(is_array($product['customers'])) {
                $product['customers'] = collect($product['customers']);
            }

            $sum_request_qty = $product['customers']->sum(function($c) use ($product) {
                    return ($product['status'] == 3 ? $c['request_qty'] : $c['qty']);
                }) + ($product['status'] == 3 ? $product['order_company_request_qty'] : $product['order_company_qty']);

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" rowspan="'.$product['row_span'].'">'.($index + 1).'</td>';
            $data = $data.'<td rowspan="'.$product['row_span'].'">'.
                $product['product_name'].'<br>'.
                'Mã hàng: '.$product['code'].'<br>'.
                'Model: '.$product['model_name'].'<br>'.
                'Ghi chú: '.($product['note'] ? $product['note'] : '______').
                '</td>';
            $data = $data.'<td rowspan="'.$product['row_span'].'" style="vertical-align: top">'.($product['unit_name']).'</td>';
            if ($product['type_order_request'] == 1 || $product['type_order_request'] == 2 || $product['type_order_request'] == 3) {
                $data = $data.'<td rowspan="'.$product['row_span'].'" style="vertical-align: top; width: 300px">'. $product['notification_orderable']['employee_create']['info']['fullname'].' - '.$product['notification_orderable']['brand']['name'] .' - '. ($product['notification_orderable']['manufacture'] ? $product['notification_orderable']['manufacture']['name'] : '') .' - '. date('d/m/Y', strtotime($product['notification_orderable']['expired_date'])) .'</td>';
            } else if ($product['type_order_request'] == 4) {
                $data = $data.'<td rowspan="'.$product['row_span'].'" style="vertical-align: top; width: 200px">Phiếu đặt hàng: '.($product['root_order_request_switch_code'] ?? '').'</td>';
            } else {
                $data = $data.'<td rowspan="'.$product['row_span'].'" style="vertical-align: top; width: 200px">'.(isset($product['stock_entry_flowable_type_name']) ? $product['stock_entry_flowable_type_name'].': '. ($product['stock_entry_flowable_code'] ?? '') :'').'</td>';
            }

            if($product['order_company_request_qty'] != 0 && count($product['customers']) == 0) {
                $data = $data.'<td style="text-align: center">Đặt tồn kho</td>';
                $data = $data.'<td style="text-align: center">'.number_format($product['order_company_request_qty']).'</td>';
                $data = $data.'<td style="text-align: center">'.number_format($product['order_company_qty']).'</td>';

                if($product['status'] == 3) {
                    $order_company_qty = $product['order_company_request_qty'];
                } else {
                    $order_company_qty = $product['order_company_qty'];
                }

                $data = $data.'<td style="text-align: center">'.number_format($order_company_qty).'</td>';
                $data = $data.'</tr>';
            }

            if(count($product['customers']) > 0 && $product['order_company_request_qty'] == 0) {
                $customer_shift = $product['customers']->shift();
                $data = $data.'<td style="text-align: center">'.(@$customer_shift ? ($customer_shift['customer_code']. '-' . $customer_shift['customer_name']) : '').'</td>';
                $data = $data.'<td style="text-align: center">'.(@$customer_shift ? number_format( $customer_shift['request_qty']) : '').'</td>';
                $data = $data.'<td style="text-align: center">'.(@$customer_shift ? number_format( $customer_shift['qty']) : '').'</td>';
                $data = $data.'<td style="text-align: center" rowspan="'.($product['row_span']).'">'.number_format($sum_request_qty).'</td>';
                $data = $data.'</tr>';

                foreach ($product['customers'] as $customer) {
                    $data = $data.'<tr>';
                    $data = $data.'<td style="text-align: center">'.($customer['customer_code']. '-' . $customer['customer_name']).'</td>';
                    $data = $data.'<td style="text-align: center">'.number_format($customer['request_qty']).'</td>';
                    $data = $data.'<td style="text-align: center">'.number_format($customer['qty']).'</td>';
                    $data = $data.'</tr>';
                }
            }

            if(count($product['customers']) > 0 && $product['order_company_request_qty'] != 0) {
                $customer_shift = $product['customers']->shift();
                $data = $data.'<td style="text-align: center">'.(@$customer_shift ? ($customer_shift['customer_code']. '-' . $customer_shift['customer_name']) : '').'</td>';
                $data = $data.'<td style="text-align: center">'.(@$customer_shift ? number_format( $customer_shift['request_qty']) : '').'</td>';
                $data = $data.'<td style="text-align: center">'.(@$customer_shift ? number_format( $customer_shift['qty']) : '').'</td>';
                $data = $data.'<td style="text-align: center" rowspan="'.($product['row_span']).'">'.number_format($sum_request_qty).'</td>';
                $data = $data.'</tr>';

                foreach ($product['customers'] as $customer) {
                    $data = $data.'<tr>';
                    $data = $data.'<td style="text-align: center">'.($customer['customer_code']. '-' . $customer['customer_name']).'</td>';
                    $data = $data.'<td style="text-align: center">'.number_format($customer['request_qty']).'</td>';
                    $data = $data.'<td style="text-align: center">'.number_format($customer['qty']).'</td>';
                    $data = $data.'</tr>';
                }

                $data = $data.'<tr>';
                $data = $data.'<td style="text-align: center">Đặt tồn kho</td>';
                $data = $data.'<td style="text-align: center">'.number_format($product['order_company_request_qty']).'</td>';
                $data = $data.'<td style="text-align: center">'.number_format($product['order_company_qty']).'</td>';
                $data = $data.'</tr>';
            }
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; width: 250px" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>ĐVT</b></td>
                    <td style="text-align: center;" rowspan="2"><b>Luồng mua</b></td>
                    <td style="text-align: center; width: 350px" colspan="3"><b>Khách hàng</b></td>
                    <td style="text-align: center;" rowspan="2"><b>Tổng SL đặt</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Khách hàng</b></td>
                    <td style="text-align: center"><b>SL yêu cầu</b></td>
                    <td style="text-align: center"><b>SL duyệt</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function getProductTable4Excel($object) {
        $data = '';

        $object = collect(RootOrderRequest::getDataForShow($object->id))->map(function ($val) {
            if(is_array($val)) {
                return collect($val);
            }
            return $val;
        });

        $products = $object['products']->map(function ($product) {
            $product['row_span'] = count($product['customers']);
            if (count($product['customers']) > 0 && $product['order_company_request_qty'] != 0) $product['row_span'] = count($product['customers']) + 1;
            if(! $product['row_span']) $product['row_span'] = 1;
            return $product;
        });

        $warehouse_ids = Warehouse::getByCompany(null, auth()->user()->info->company_id)->pluck('id')->toArray();
        $accounting_warehouse_ids = AccountingWarehouse::query()
            ->whereIn('warehouse_id', $warehouse_ids)->pluck('id')->toArray();

        foreach ($products as $index => $product) {
            $params = ['unit_id' => $product['unit_id']];
            $stock_product = Product::getAccountingStockDetail($product['product_id'], $accounting_warehouse_ids, $params);
            $stock_qty = $stock_product->in_stock / $stock_product->unit_coefficient;

            if(is_array($product['customers'])) {
                $product['customers'] = collect($product['customers']);
            }
            $sum_request_qty = $product['customers']->sum(function($c) use ($product) {
                return ($product['status'] == 3 ? $c['request_qty'] : $c['qty']);
            }) + ($product['status'] == 3 ? $product['order_company_request_qty'] : $product['order_company_qty']);

            $data = $data.'<tr style="border: 1px solid black;">';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" rowspan="'.$product['row_span'].'">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" rowspan="'.$product['row_span'].'">'.
                $product['product_name'].'<br>'.
                'Ghi chú: '.($product['note'] ? $product['note'] : '______').
                '</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" rowspan="'.$product['row_span'].'">'.str_replace('&', ' &amp; ', $product['model_name']).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" rowspan="'.$product['row_span'].'">'.str_replace('&', ' &amp; ', $product['code']).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; " rowspan="'.$product['row_span'].'">'.str_replace('&', ' &amp; ',$product['unit_name']).'</td>';
            if ($product['type_order_request'] == 1 || $product['type_order_request'] == 2 || $product['type_order_request'] == 3) {
                $data = $data.'<td rowspan="'.$product['row_span'].'" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 300px">'. str_replace('&', ' &amp; ', $product['notification_orderable']['employee_create']['info']['fullname']).' - '.str_replace('&', ' &amp; ',$product['notification_orderable']['brand']['name']) .' - '. ($product['notification_orderable']['manufacture'] ? str_replace('&', ' &amp; ',$product['notification_orderable']['manufacture']['name']) : '') .' - '. date('d/m/Y', strtotime($product['notification_orderable']['expired_date'])) .'</td>';
            } else if ($product['type_order_request'] == 4) {
                $data = $data.'<td rowspan="'.$product['row_span'].'" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 200px">Phiếu đặt hàng: '.($product['root_order_request_switch_code'] ? str_replace('&', ' &amp; ', $product['root_order_request_switch_code']) : '').'</td>';
            } else {
                $data = $data.'<td rowspan="'.$product['row_span'].'" style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width: 200px">'.(isset($product['stock_entry_flowable_type_name']) ? str_replace('&', ' &amp; ',$product['stock_entry_flowable_type_name']).': '. ($product['stock_entry_flowable_code'] ? str_replace('&', ' &amp; ', $product['stock_entry_flowable_code']) : '') :'').'</td>';
            }

            if (count($product['customers']) > 0 && $product['order_company_request_qty'] == 0) {
                $customer_shift = $product['customers']->shift();
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">'.(@$customer_shift ? str_replace('&', ' &amp; ',$customer_shift['customer_code']). '-' . str_replace('&', ' &amp; ',$customer_shift['customer_name']) : '')
                    .'<br/>'. 'Ngày cần:'.(Carbon::parse($customer_shift['date_needed'])->format('d/m/Y'))
                    .'<br/>'. 'Ghi chú:' .($customer_shift['note'])
                    .'<br/>'. 'Ghi chú duyệt:
                </td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($customer_shift['request_qty']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($customer_shift['request_qty']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.number_format($sum_request_qty).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.formatCurrency($product['price']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.($stock_qty != 0 ? formatCurrency($stock_qty) : '').'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'"></td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'"></td>';
                $data = $data.'</tr>';

                foreach ($product['customers'] as $customer) {
                    $data = $data.'<tr>';
                    $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">'.(str_replace('&', ' &amp; ',$customer['customer_code']). '-' . str_replace('&', ' &amp; ',$customer['customer_name']))
                        .'<br/>'. 'Ngày cần:'.(Carbon::parse($customer['date_needed'])->format('d/m/Y'))
                        .'<br/>'. 'Ghi chú:' .($customer['note'])
                        .'<br/>'. 'Ghi chú duyệt:
                    </td>';
                    $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($customer['request_qty']).'</td>';
                    $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($customer['request_qty']).'</td>';
                    $data = $data.'</tr>';
                }
            }

            if (count($product['customers']) == 0 && $product['order_company_request_qty'] != 0) {
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">Đặt tồn kho</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($product['order_company_request_qty']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($product['order_company_qty']).'</td>';

                if($product['status'] == 3) {
                    $order_company_qty = $product['order_company_request_qty'];
                } else {
                    $order_company_qty = $product['order_company_qty'];
                }

                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.number_format($order_company_qty).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.formatCurrency($product['price']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.($stock_qty != 0 ? formatCurrency($stock_qty) : '').'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'"></td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'"></td>';
                $data = $data.'</tr>';
            }

            if (count($product['customers']) > 0 && $product['order_company_request_qty'] != 0) {
                $customer_shift = $product['customers']->shift();
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">'.(@$customer_shift ? str_replace('&', ' &amp; ',$customer_shift['customer_code']). '-' . str_replace('&', ' &amp; ',$customer_shift['customer_name']) : '')
                    .'<br/>'. 'Ngày cần:'.(Carbon::parse($customer_shift['date_needed'])->format('d/m/Y'))
                    .'<br/>'. 'Ghi chú:' .($customer_shift['note'])
                    .'<br/>'. 'Ghi chú duyệt:
                </td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($customer_shift['request_qty']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($customer_shift['request_qty']).'</td>';

                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.number_format($sum_request_qty).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.formatCurrency($product['price']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'">'.($stock_qty != 0 ? formatCurrency($stock_qty) : '').'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'"></td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" rowspan="'.($product['row_span'] ).'"></td>';
                $data = $data.'</tr>';

                foreach ($product['customers'] as $customer) {
                    $data = $data.'<tr>';
                    $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">'.(str_replace('&', ' &amp; ',$customer['customer_code']). '-' . str_replace('&', ' &amp; ',$customer['customer_name']))
                        .'<br/>'. 'Ngày cần:'.(Carbon::parse($customer['date_needed'])->format('d/m/Y'))
                        .'<br/>'. 'Ghi chú:' .($customer['note'])
                        .'<br/>'. 'Ghi chú duyệt:
                    </td>';
                    $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($customer['request_qty']).'</td>';
                    $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($customer['request_qty']).'</td>';
                    $data = $data.'</tr>';
                }

                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">Đặt tồn kho</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($product['order_company_request_qty']).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">'.number_format($product['order_company_qty']).'</td>';
                $data = $data.'</tr>';
            }
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 280px" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 140px" rowspan="2"><b>Model</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 140px" rowspan="2"><b>Mã hàng</b></td>
                    <td style="text-align: center;border: 1px solid black;  width: 70px" rowspan="2"><b>ĐVT</b></td>
                    <td style="text-align: center;border: 1px solid black;  width: 180px" rowspan="2"><b>Luồng mua</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px" colspan="3"><b>Khách hàng</b></td>
                    <td style="text-align: center;border: 1px solid black;  width: 100px" rowspan="2"><b>Tổng SL đặt</b></td>
                    <td style="text-align: center;border: 1px solid black;  width: 100px" rowspan="2"><b>Giá niêm yết</b></td>
                    <td style="text-align: center;border: 1px solid black;  width: 100px" rowspan="2"><b>Tồn bán được</b></td>
                    <td style="text-align: center;border: 1px solid black;  width: 100px" rowspan="2"><b>Tồn kho đang về</b></td>
                    <td style="text-align: center;border: 1px solid black;  width: 100px" rowspan="2"><b>SL tối thiểu đặt mua</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 200px;"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black;width: 100px"><b>SL yêu cầu</b></td>
                    <td style="text-align: center; border: 1px solid black;width: 100px"><b>SL duyệt</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

}
