<?php
namespace App\Services\Reports;

use App\BaseProduct as AppBaseProduct;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Product\ProductUnit;
use App\Model\ProductInfo\BaseProduct;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\BorrowSellRequestProductDetail;
use App\Model\Warehouse\BorrowSellRequestTabProductDetail;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ImportModel;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImportDetail;
use App\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SummarySaleReportService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request, $type = '') {
        $product_export = ProductExportRequestDetail::query()->from('product_export_request_details as perd');
        if ($type != 'detail') {
            $select = [
                'perd.id',
                'perd.parent_id',
                'perd.product_id',
                'perd.product_name',
                'perd.code',
                'perd.created_at',
                DB::raw('SUM((perd.exported_qty - perd.returned_qty) * perd.unit_coefficient) as real_qty'),
                DB::raw('SUM(perd.exported_qty * perd.unit_coefficient) as exported_qty'),
                DB::raw('SUM(perd.returned_qty * perd.unit_coefficient) as returned_qty'),
                DB::raw('SUM(perd.allocated_price * (perd.exported_qty - perd.returned_qty)) as allocated_price_amount'),
                DB::raw('SUM((perd.price - (perd.price * COALESCE(fctp.sale_max_percent, wrsci.sale_max_percent) / 100)) * (perd.exported_qty - perd.returned_qty)) as net_price_amount'),
                DB::raw('SUM(perd.export_price * (perd.exported_qty - perd.returned_qty)) as export_price_amount')
            ];
        } else {
            $select = [
                DB::raw('COALESCE(f.code, wr.code) as contract_code'),
                DB::raw('COALESCE(f.id, wr.id) as contract_id'),
                'per.type as type',
                'c.code as customer_code',
                'c.fullname as customer_name',
                'u.name as unit_name',
                DB::raw('(perd.exported_qty - perd.returned_qty) * perd.unit_coefficient as real_qty'),
                DB::raw('(perd.exported_qty * perd.unit_coefficient) as exported_qty'),
                DB::raw('(perd.returned_qty * perd.unit_coefficient) as returned_qty'),
                DB::raw('perd.allocated_price / perd.unit_coefficient as allocated_price'),
                DB::raw('(perd.allocated_price * (perd.exported_qty - perd.returned_qty)) as allocated_price_amount'),
                DB::raw('(perd.price - (perd.price * COALESCE(fctp.sale_max_percent, wrsci.sale_max_percent) / 100)) / perd.unit_coefficient as net_price'),
                DB::raw('(perd.price - (perd.price * COALESCE(fctp.sale_max_percent, wrsci.sale_max_percent) / 100)) * (perd.exported_qty - perd.returned_qty) as net_price_amount'),
                DB::raw('perd.export_price / perd.unit_coefficient as export_price'),
                DB::raw('perd.export_price * (perd.exported_qty - perd.returned_qty) as export_price_amount'),
            ];
        }
        $product_export->select($select)
        ->leftJoin('product_export_requests as per', 'per.id', '=', 'perd.parent_id')
        ->leftJoin('firm_contracts as f', 'f.id', '=', 'per.firm_contract_id')
        ->leftJoin('wr_service_contracts as wr', 'wr.id', '=', 'per.wr_service_contract_id')
        ->whereIn('per.type', [
            ProductExportRequest::XUAT_BAN_HD_HANG,
            ProductExportRequest::XUAT_KM_HD_HANG,
            ProductExportRequest::XUAT_BD_SC])
        ->leftJoin('products as p', 'p.id', '=', 'perd.product_id')
        ->leftJoin('customers as c', 'c.id', '=', 'per.customer_id')

        ->leftJoin('firm_contract_tab_products as fctp', function ($join) {
            $join->on('fctp.product_id', '=', 'perd.product_id')->on('fctp.firm_contract_id', '=', 'per.firm_contract_id');
        })
        ->leftJoin('wr_service_contract_items as wrsci', function ($join) {
            $join->on('wrsci.id', '=', 'perd.wr_service_contract_item_id');
        })

        ->leftJoin('product_units as pu', 'pu.product_id', '=', 'perd.product_id')
        ->where('pu.is_base', 1)
        ->leftJoin('units as u', 'u.id', '=', 'pu.unit_id')

        ->whereIn('per.status', [5, 12, 13])
        ->where('perd.exported_qty', '>', 0);
        if ($type != 'detail') {
            $product_export->groupBy('perd.product_id');
        }

        $user = auth()->user();

        if (isset($this->permissions['is_all_company']) && $this->permissions['is_all_company']) {
        } else if (isset($this->permissions['is_company']) && $this->permissions['is_company']) {
            $product_export->where('per.company_id', $user->info->company_id);
        } else if (isset($this->permissions['is_department']) && $this->permissions['is_department']) {
            $product_export->where('per.department_id', $user->info->department_id);
        } else if (isset($this->permissions['is_part']) && $this->permissions['is_part']) {
            $product_export->where('per.part_id', $user->info->part_id);
        } else {
            $product_export->where('per.created_by', $user->id);
        }

        if ($request->part_id) {
            $product_export->where('per.part_id', $request->part_id);
        }

        $product_export = $this->filter($product_export, $request, 'per', 'perd');
        if (isset($request->warehouses) && count($request->warehouses) > 0) {
            $product_export->whereIn('per.warehouse_id', $request->warehouses);
        }

        if (isset($request->buy_type) && $request->buy_type == 1) {
            $product_export->whereIn('per.type', [ProductExportRequest::XUAT_BAN_HD_HANG, ProductExportRequest::XUAT_BD_SC]);
        }

        if (isset($request->buy_type) && $request->buy_type == 2) {
            $product_export->whereIn('per.type', [ProductExportRequest::XUAT_KM_HD_HANG]);
        }


        $borrow = BorrowSellRequestProduct::query()->from('borrow_sell_request_products as bsrp');
        if ($type != 'detail') {
            $select = [
                'bsrp.id',
                'bsrp.parent_id',
                'bsrp.product_id',
                'bsrp.product_name',
                'bsrp.code',
                'bsrp.created_at',
                DB::raw('SUM((bsrp.approved_qty - bsrp.returned_qty) * bsrp.unit_coefficient) as real_qty'),
                DB::raw('SUM(bsrp.approved_qty * bsrp.unit_coefficient) as exported_qty'),
                DB::raw('SUM(bsrp.returned_qty * bsrp.unit_coefficient) as returned_qty'),
                DB::raw('SUM(bsrp.allocated_price * (bsrp.approved_qty - bsrp.returned_qty)) as allocated_price_amount'),
                DB::raw('SUM((bsrp.price - (bsrp.price * COALESCE(fctp.sale_max_percent, wrsci.sale_max_percent) / 100)) * (bsrp.approved_qty - bsrp.returned_qty)) as net_price_amount'),
                DB::raw('SUM(bsrp.export_price * (bsrp.approved_qty - bsrp.returned_qty)) as export_price_amount'),
            ];
        } else {
            $select = [
                DB::raw('COALESCE(f.code, wr.code) as contract_code'),
                DB::raw('COALESCE(f.id, wr.id) as contract_id'),
                'bsr.contractable_type as type',
                'c.code as customer_code',
                'c.fullname as customer_name',
                'u.name as unit_name',
                DB::raw('(bsrp.approved_qty - bsrp.returned_qty) * bsrp.unit_coefficient as real_qty'),
                DB::raw('(bsrp.approved_qty * bsrp.unit_coefficient) as exported_qty'),
                DB::raw('(bsrp.returned_qty * bsrp.unit_coefficient) as returned_qty'),
                DB::raw('bsrp.allocated_price / bsrp.unit_coefficient as allocated_price'),
                DB::raw('(bsrp.allocated_price * (bsrp.approved_qty - bsrp.returned_qty)) as allocated_price_amount'),
                DB::raw('(bsrp.price - (bsrp.price * COALESCE(fctp.sale_max_percent, wrsci.sale_max_percent) / 100)) / bsrp.unit_coefficient as net_price'),
                DB::raw('(bsrp.price - (bsrp.price * COALESCE(fctp.sale_max_percent, wrsci.sale_max_percent) / 100)) * (bsrp.approved_qty - bsrp.returned_qty) as net_price_amount'),
                DB::raw('bsrp.export_price / bsrp.unit_coefficient as export_price'),
                DB::raw('bsrp.export_price * (bsrp.approved_qty - bsrp.returned_qty) as export_price_amount'),
            ];
        }
        $borrow->select($select)
        ->where('bsrp.approved_qty', '>', 0)
        ->leftJoin('borrow_sell_requests as bsr', 'bsr.id', '=', 'bsrp.parent_id')
        ->leftJoin('products as p', 'p.id', '=', 'bsrp.product_id')
        ->leftJoin('employees as e', 'e.id', '=', 'bsr.created_by')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->leftJoin('firm_contracts as f', function ($join) {
            $join->on('bsr.contractable_id', '=', 'f.id')->where('bsr.contractable_type', FirmContract::class);
        })
        ->leftJoin('wr_service_contracts as wr', function ($join) {
            $join->on('bsr.contractable_id', '=', 'wr.id')->where('bsr.contractable_type', WrServiceContract::class);
        })
        ->leftJoin('customers as c', 'c.id', '=', 'bsr.customer_id')

        ->leftJoin('firm_contract_tab_products as fctp', function ($join) {
            $join->on('fctp.id', '=', 'bsrp.objectable_id')->where('bsrp.objectable_type', FirmContractTabProduct::class);
        })
        ->leftJoin('wr_service_contract_items as wrsci', function ($join) {
            $join->on('wrsci.id', '=', 'bsrp.objectable_id')->where('bsrp.objectable_type', WrServiceContractItem::class);
        })
        ->leftJoin('product_units as pu', 'pu.product_id', '=', 'bsrp.product_id')
        ->where('pu.is_base', 1)
        ->leftJoin('units as u', 'u.id', '=', 'pu.unit_id')

        ->whereIn('bsr.status', [1, 12, 13]);
        if ($type != 'detail') {
            $borrow->groupBy('bsrp.product_id');
        }

        $user = auth()->user();

        if (isset($this->permissions['is_all_company']) && $this->permissions['is_all_company']) {
        } else if (isset($this->permissions['is_company']) && $this->permissions['is_company']) {
            $borrow->where('bsr.company_id', $user->info->company_id);
        } else if (isset($this->permissions['is_department']) && $this->permissions['is_department']) {
            $borrow->where('bsr.department_id', $user->info->department_id);
        } else if (isset($this->permissions['is_part']) && $this->permissions['is_part']) {
            $borrow->where('em_info.part_id', $user->info->part_id);
        } else {
            $borrow->where('bsr.created_by', $user->id);
        }

        if ($request->part_id) {
            $borrow->where('em_info.part_id', $request->part_id);
        }
        if (isset($request->buy_type) && $request->buy_type == 1) {
            $borrow->whereIn('bsr.type', [1]);
        }

        if (isset($request->buy_type) && $request->buy_type == 2) {
            $borrow->whereIn('bsr.type', [2]);
        }
        $borrow = $this->filter($borrow, $request, 'bsr', 'bsrp');
        if (isset($request->warehouses) && count($request->warehouses) > 0) {
            $ids = BorrowSellRequestProductDetail::query()->from('borrow_sell_request_product_details as bsrqd')
            ->leftJoin('product_export_requests as per', 'per.id', '=', 'bsrqd.product_export_request_id')
            ->whereIn('per.warehouse_id', $request->warehouses)
            ->pluck('bsrqd.parent_id')->unique()->toArray();
            $borrow->whereIn('bsrp.id', $ids);
        }

        if ($type != 'detail') {
            $result = DB::table($product_export->union($borrow), 'result')
            ->select([
                'result.product_id',
                'result.product_name',
                'result.code as product_code',
                'u.name as unit_name',
                DB::raw('SUM(result.real_qty) as real_qty'),
                DB::raw('SUM(result.exported_qty) as exported_qty'),
                DB::raw('SUM(result.returned_qty) as returned_qty'),
                DB::raw('(SUM(result.allocated_price_amount) / NULLIF(SUM(result.real_qty), 0)) as allocated_price'),
                DB::raw('SUM(result.allocated_price_amount) as allocated_price_amount'),
                DB::raw('(SUM(result.net_price_amount) / NULLIF(SUM(result.real_qty), 0)) as net_price'),
                DB::raw('SUM(result.net_price_amount) as net_price_amount'),
                DB::raw('(SUM(result.allocated_price_amount) - SUM(result.net_price_amount)) as diff'),
                DB::raw('(SUM(result.export_price_amount) / NULLIF(SUM(result.real_qty), 0)) as export_price'),
                DB::raw('SUM(result.export_price_amount) as export_price_amount'),
                DB::raw('(SUM(result.allocated_price_amount) - SUM(result.export_price_amount)) as profit_loss')
            ])
            ->leftJoin('product_units as pu', 'pu.product_id', '=', 'result.product_id')
            ->where('pu.is_base', 1)
            ->leftJoin('units as u', 'u.id', '=', 'pu.unit_id')
            ->groupBy('result.product_id');

            return $result->get();
        }
        return $product_export->union($borrow)->get();

    }

    public function filter ($query, $request, $parent, $product) {
        if ($request->product_id) {
            $query->where($product.'.product_id', $request->product_id);
        }

        if ($request->company_id) {
            $query->where($parent.'.company_id', $request->company_id);
        }
        if ($request->department_id) {
            $query->where($parent.'.department_id', $request->department_id);
        }


        if ($request->employee_id) {
            $query->where($parent.'.created_by', $request->employee_id);
        }

        if ($request->date_from) {
            $data_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where($product.'.created_at', '>=', $data_from. ' 00:00:00');
        }

        if ($request->date_to) {
            $data_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where($product.'.created_at', '<=', $data_to. ' 23:59:59');
        }

        if ($request->product_name) {
            $query->where($product.'.product_name', 'like', "%$request->product_name%");
        }

        if ($request->product_code) {
            $query->where($product.'.code', 'like', "%$request->product_code%");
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



        if ($request->customer_id) {
            $query->where($parent.'.customer_id', $request->customer_id);
        }

        return $query;
    }

    public function getTablePrint($data, $type)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item->product_code ) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item->product_name ) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item->unit_name ) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->exported_qty != 0 ? formatCurrency($item->exported_qty) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->returned_qty != 0 ? formatCurrency($item->returned_qty) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->real_qty != 0 ? formatCurrency($item->real_qty) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->allocated_price != 0 ? formatCurrency($item->allocated_price) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->allocated_price_amount != 0 ? formatCurrency($item->allocated_price_amount) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->net_price != 0 ? formatCurrency($item->net_price) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->net_price_amount != 0 ? formatCurrency($item->net_price_amount) : '-') .'</td>';
            if ($type == 'all') {
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->export_price != 0 ? formatCurrency($item->export_price) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->export_price_amount != 0 ? formatCurrency($item->export_price_amount) : '-') .'</td>';
            }
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->diff != 0 ? formatCurrency($item->diff) : '-') .'</td>';
            if ($type == 'all') {
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->profit_loss != 0 ? formatCurrency($item->profit_loss) : '-') .'</td>';
            }
            $rows .= '</tr>';
        }

        $title = '';
        $total_title = '';
        if ($type == 'all') {
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Đơn giá vốn</b></td>';
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền vốn</b></td>';
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Chênh lệch</b></td>';
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Lãi lỗ</b></td>';

            $total_title .= '<td style="border: 1px solid black; text-align: right"><b></b></td>';
            $total_title .= '<td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['export_price_amount']) != 0 ? formatCurrency($data['total']['export_price_amount']) : '-') .'</b></td>';
            $total_title .= '<td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['diff']) != 0 ? formatCurrency($data['total']['diff']) : '-') .'</b></td>';
            $total_title .= '<td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['profit_loss']) != 0 ? formatCurrency($data['total']['profit_loss']) : '-') .'</b></td>';
        } else {
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Chênh lệch</b></td>';

            $total_title .= '<td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['diff']) != 0 ? formatCurrency($data['total']['diff']) : '-') .'</b></td>';
        }


        $result = '<table style="width: 100%; table-layout: auto; font-size: 11px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Mã hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>ĐVT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL bán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL trả lại</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL bán thực tế</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Đơn giá bán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền bán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Đơn giá net</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền net</b></td>
                    '.$title.'
                </tr>
                <tr style="font-size:12px;">
                    <td style="border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['exported_qty']) != 0 ? formatCurrency($data['total']['exported_qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['returned_qty']) != 0 ? formatCurrency($data['total']['returned_qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['real_qty']) != 0 ? formatCurrency($data['total']['real_qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b></b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['allocated_price_amount']) != 0 ? formatCurrency($data['total']['allocated_price_amount']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b></b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['net_price_amount']) != 0 ? formatCurrency($data['total']['net_price_amount']) : '-') .'</b></td>
                    '.$total_title.'
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getTable4Excel($data, $type)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item->product_code ) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item->product_name ) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item->unit_name ) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->exported_qty) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->returned_qty) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->real_qty) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->allocated_price) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->allocated_price_amount) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->net_price) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->net_price_amount) .'</td>';
            if ($type == 'all') {
                $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->export_price) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->export_price_amount) .'</td>';
            }
            $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->diff) .'</td>';
            if ($type == 'all') {
                $rows .= '<td style="border: 1px solid black; text-align: right">'. round($item->profit_loss) .'</td>';
            }
            $rows .= '</tr>';
        }

        $title = '';
        $total_title = '';
        if ($type == 'all') {
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Đơn giá vốn</b></td>';
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền vốn</b></td>';
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Chênh lệch</b></td>';
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Lãi lỗ</b></td>';

            $total_title .= '<td style="border: 1px solid black; text-align: right"><b></b></td>';
            $total_title .= '<td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['export_price_amount']) .'</b></td>';
            $total_title .= '<td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['diff']) .'</b></td>';
            $total_title .= '<td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['profit_loss']) .'</b></td>';
        } else {
            $title .= '<td style="border: 1px solid black; text-align: center; width: 120px"><b>Chênh lệch</b></td>';

            $total_title .= '<td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['diff']) .'</b></td>';
        }

// dd(round(($data['total']['allocated_price_amount'])));
        $result = '<table style="width: 100%; table-layout: auto; font-size: 11px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 240px"><b>Mã hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 360px"><b>Tên hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>ĐVT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL bán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL trả lại</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL bán thực tế</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Đơn giá bán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền bán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Đơn giá net</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Thành tiền net</b></td>
                    '.$title.'
                </tr>
                <tr style="font-size:12px;">
                    <td style="border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['exported_qty']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['returned_qty']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['real_qty']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b></b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['allocated_price_amount']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b></b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. round($data['total']['net_price_amount']) .'</b></td>
                    '.$total_title.'
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
