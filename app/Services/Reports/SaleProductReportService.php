<?php
namespace App\Services\Reports;

use App\BaseProduct as AppBaseProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\ProductInfo\BaseProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ImportModel;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImportDetail;
use App\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SaleProductReportService {

    public function getDataReport($request, $permissions) {


        // xuất hàng
        $product_export = ProductExportDetail::query()->from('product_export_details as ped')
        ->select([
            'ped.product_id',
            DB::raw('ped.qty as qty'),
            DB::raw('((ped.price + ped.extra_price) * ped.qty) as amount'),
            'em_info.department_id',
            'em_info.company_id',
            'em_info.part_id',
            'c.province_id',
            'p.manufacture_id',
            DB::raw('"export" as data_type')
            ])
        ->leftJoin('product_exports as pe', 'pe.id', '=', 'ped.parent_id')
        ->leftJoin('customers as c', 'c.id', '=', 'pe.customer_id')
        ->leftJoin('products as p', 'p.id', '=', 'ped.product_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->leftJoin('employees as e', 'e.id', '=', 'pe.employee_created_request_id')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->whereIn('pe.type', [ExportModel::XUAT_BAN_HD_HANG, ExportModel::XUAT_BD_SC])
        ->where('pe.status', [1,12,13]);

        $product_export = $this->filterSearchCommon($request, $product_export, $permissions, 'pe', 'em_info');
        $product_export = $this->filterSearchProduct($request, $product_export);



        // xuất bán hàng mượn
        $borrow_sell_export = BorrowSellProduct::query()->from('borrow_sell_products as brp')
        ->select([
            'brp.product_id',
            DB::raw('brp.qty as qty'),
            DB::raw('((brp.price + brp.extra_price) * brp.qty) as amount'),
            'em_info.department_id',
            'em_info.company_id',
            'em_info.part_id',
            'c.province_id',
            'p.manufacture_id',
            DB::raw('"export" as data_type'),
            ])
        ->leftJoin('borrow_sells as br', 'br.id', '=', 'brp.parent_id')
        ->leftJoin('borrow_sell_requests as brsr', 'brsr.id', '=', 'br.borrow_sell_request_id')
        ->leftJoin('employees as e', 'e.id', '=', 'brsr.created_by')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->leftJoin('customers as c', 'c.id', '=', 'brsr.customer_id')
        ->leftJoin('products as p', 'p.id', '=', 'brp.product_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->where('br.status', 1);
        $borrow_sell_export = $this->filterSearchCommon($request, $borrow_sell_export, $permissions, 'br', 'em_info');
        $borrow_sell_export = $this->filterSearchProduct($request, $borrow_sell_export);

        // nhập trả lại
        $product_import = ProductImportDetail::query()->from('product_import_details as pid')
        ->select([
            'pid.product_id',
            DB::raw('pid.qty as qty'),
            DB::raw('((pid.price + pid.extra_price) * pid.qty) as amount'),
            'em_info.department_id',
            'em_info.company_id',
            'em_info.part_id',
            'c.province_id',
            'p.manufacture_id',
            DB::raw('"import" as data_type')
            ])
        ->leftJoin('product_imports as pi', 'pi.id', '=', 'pid.parent_id')
        ->leftJoin('customers as c', 'c.id', '=', 'pi.customer_id')
        ->leftJoin('products as p', 'p.id', '=', 'pid.product_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->leftJoin('employees as e', 'e.id', '=', 'pi.employee_created_request_id')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->whereIn('pi.type', [ImportModel::BAN_TRA_LAI, ImportModel::NHAP_BAN_MUON_TRA_LAI])
        ->where('pi.status', 1);
        $product_import = $this->filterSearchCommon($request, $product_import, $permissions, 'pi', 'em_info');
        $product_import = $this->filterSearchProduct($request, $product_import);

        $result = $product_export->union($borrow_sell_export)->union($product_import);

        $query = DB::table($result, 'result');
        $select = [
            // 'result.product_id',
            DB::raw("COALESCE(SUM(CASE WHEN result.data_type = 'export' THEN result.qty ELSE 0 END), 0) as export_qty"),
            DB::raw("COALESCE(SUM(CASE WHEN result.data_type = 'import' THEN result.qty ELSE 0 END), 0) as import_qty"),
            DB::raw("COALESCE(SUM(CASE WHEN result.data_type = 'export' THEN result.qty ELSE -result.qty END), 0) as qty"),
            DB::raw("COALESCE(SUM(CASE WHEN result.data_type = 'export' THEN result.amount ELSE 0 END), 0) as export_amount"),
            DB::raw("COALESCE(SUM(CASE WHEN result.data_type = 'import' THEN result.amount ELSE 0 END), 0) as import_amount"),
            DB::raw("COALESCE(SUM(CASE WHEN result.data_type = 'export' THEN result.amount ELSE -result.amount END), 0) as amount"),
        ];
        $query->leftJoin('products as p', 'p.id', '=', 'result.product_id');
        if ($request->report_type == 2) {
            array_push($select, 'p.product_type');
            $query->groupBy('p.product_type')->orderBy('p.product_type');
        } else if ($request->report_type == 4) {
            array_push($select, 'p.product_cate');
            $query->groupBy('p.product_cate')->orderBy('p.product_cate');
        } else if ($request->report_type == 5) {
            array_push($select, 'p.group_id');
            array_push($select, 'g.name as group_name');
            $query->leftJoin('groups as g', 'g.id', '=', 'p.group_id')->groupBy('p.group_id')->orderBy('p.group_id');
        } else if ($request->report_type == 6) {
            array_push($select, 'p.model_id');
            array_push($select, 'pm.name as model_name');
            $query->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')->groupBy('p.model_id')->orderBy('p.model_id');
        }

        if ($request->report_type_detail == 1) {
            $select = array_merge ($select, [
                'result.department_id',
                'result.company_id',
                'com.name as company_name',
                'dept.name as department_name',
            ]);
            $query->leftJoin('companies as com', 'com.id', '=', 'result.company_id')
            ->leftJoin('departments as dept', 'dept.id', '=', 'result.department_id')
            ->groupBy('result.department_id')->orderBy('result.department_id');
        } else if ($request->report_type_detail == 2) {
            $select = array_merge ($select, [
                'result.manufacture_id',
                'man.name as manufacture_name',
            ]);
            $query->leftJoin('manufactures as man', 'man.id', '=', 'result.manufacture_id')
            ->groupBy('result.manufacture_id')->orderBy('result.manufacture_id');
        } else {
            $select = array_merge ($select, [
                'result.province_id',
                'pro.name as province_name',
            ]);
            $query->leftJoin('provinces as pro', 'pro.id', '=', 'result.province_id')
            ->groupBy('result.province_id')->orderBy('result.province_id');
        }
        return $query->select($select)->get();
    }




    public function filterSearchCommon($request, $query, $permissions, $prefix, $sub_prefix = '') {
        if (!$sub_prefix) $sub_prefix = $prefix;
        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where($sub_prefix.'.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where($sub_prefix.'.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where($sub_prefix.'.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where($prefix.'.created_by', '=', auth()->user()->id);
        }

        if ($request->from_date) {
            $query->where($prefix.'.created_at','>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->where($prefix.'.created_at', '<=', $request->to_date);
        }

        if ($request->company_id) {
            $query->where($sub_prefix.'.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where($sub_prefix.'.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where($sub_prefix.'.part_id', $request->part_id);
        }

        if ($request->created_by) {
            $query->where($prefix.'.created_by', $request->employee_id);
        }

        return $query;
    }

    public function filterSearchProduct($request, $query)
    {
        if (!empty($request->brand_ids)) {
            $query->whereIn('p.brand_id', $request->brand_ids);
        }

        if (!empty($request->product_id)) {
            $query->where('p.id', $request->product_id);
        }

        if (!empty($request->model)) {
            $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->group_ids)) {
            $query->whereIn('p.group_id', $request->group_ids);
        }

        if (!empty($request->product_types)) {
            $query->whereIn('p.product_type', $request->product_types);
        }

        if (!empty($request->product_cates)) {
            $query->whereIn('p.product_cate', $request->product_cates);
        }

        if (!empty($request->manufacture_ids)) {
            $query->whereIn('p.manufacture_id', $request->manufacture_ids);
        }

        if (!empty($request->province_id)) {
            $query->whereIn('c.province_id', $request->province_id);
        }

        return $query;
    }

    public function render ($data, $request) {
        $group_key_id = '';
        $group_key_name = '';
        $group = [];
        foreach ($data as $item) {
            if ($request->report_type == 2) {
                $group_key_id = $item->product_type;
                $group_key_name = BaseProduct::PRODUCT_TYPES[$item->product_type];
            } else if ($request->report_type == 4) {
                $group_key_id = $item->product_cate;
                $group_key_name = BaseProduct::PRODUCT_CATES[$item->product_cate];
            } else if ($request->report_type == 5) {
                $group_key_id = $item->group_id;
                $group_key_name = $item->group_name;
            } else if ($request->report_type == 6) {
                $group_key_id = $item->model_id;
                $group_key_name = $item->model_name;
            }
            if ($group_key_id) {
                if (isset($group[$group_key_id])) {
                    $group[$group_key_id]['qty'] += $item->qty;
                    $group[$group_key_id]['amount'] += $item->amount;
                    $group[$group_key_id]['export_qty'] += $item->export_qty;
                    $group[$group_key_id]['import_qty'] += $item->import_qty;
                    $group[$group_key_id]['export_amount'] += $item->export_amount;
                    $group[$group_key_id]['import_amount'] += $item->import_amount;
                } else {
                    $group[$group_key_id] = [
                        'name' => $group_key_name,
                        'qty' => $item->qty ?? 0,
                        'amount' => $item->amount ?? 0,
                        'export_qty' => $item->export_qty ?? 0,
                        'import_qty' => $item->import_qty ?? 0,
                        'export_amount' => $item->export_amount ?? 0,
                        'import_amount' => $item->import_amount ?? 0,
                        'company' => [],
                        'manufactures' => [],
                        'provinces' => []
                    ];
                }
                if ($request->report_type_detail == 1) {
                    $company = $group[$group_key_id]['company'];
                    if (isset($company[$item->company_id])) {
                        $company[$item->company_id]['qty'] += $item->qty;
                        $company[$item->company_id]['amount'] += $item->amount;
                        $company[$item->company_id]['export_qty'] += $item->export_qty;
                        $company[$item->company_id]['import_qty'] += $item->import_qty;
                        $company[$item->company_id]['export_amount'] += $item->export_amount;
                        $company[$item->company_id]['import_amount'] += $item->import_amount;
                    } else {
                        $company[$item->company_id] =  [
                            'id' => $item->company_id,
                            'name' => $item->company_name,
                            'qty' => $item->qty ?? 0,
                            'amount' => $item->amount ?? 0,
                            'export_qty' => $item->export_qty ?? 0,
                            'import_qty' => $item->import_qty ?? 0,
                            'export_amount' => $item->export_amount ?? 0,
                            'import_amount' => $item->import_amount ?? 0,
                            'departments' => []
                        ];
                    }
                    $group[$group_key_id]['company'] = $company;


                    $department = [
                        'id' => $item->department_id,
                        'name' => $item->department_name,
                        'qty' => $item->qty ?? 0,
                        'amount' => $item->amount ?? 0,
                        'export_qty' => $item->export_qty ?? 0,
                        'import_qty' => $item->import_qty ?? 0,
                        'export_amount' => $item->export_amount ?? 0,
                        'import_amount' => $item->import_amount ?? 0,
                    ];
                    array_push($group[$group_key_id]['company'][$item->company_id]['departments'], $department);
                } else if ($request->report_type_detail == 2) {
                    $manufacture = [
                        'id' => $item->manufacture_id,
                        'name' => $item->manufacture_name,
                        'qty' => $item->qty ?? 0,
                        'amount' => $item->amount ?? 0,
                        'export_qty' => $item->export_qty ?? 0,
                        'import_qty' => $item->import_qty ?? 0,
                        'export_amount' => $item->export_amount ?? 0,
                        'import_amount' => $item->import_amount ?? 0,
                    ];
                    array_push($group[$group_key_id]['manufactures'], $manufacture);
                } else if ($request->report_type_detail == 3) {
                    $province = [
                        'id' => $item->province_id,
                        'name' => $item->province_name,
                        'qty' => $item->qty ?? 0,
                        'amount' => $item->amount ?? 0,
                        'export_qty' => $item->export_qty ?? 0,
                        'import_qty' => $item->import_qty ?? 0,
                        'export_amount' => $item->export_amount ?? 0,
                        'import_amount' => $item->import_amount ?? 0,
                    ];
                    array_push($group[$group_key_id]['provinces'], $province);
                }
            }
        }

        if ($request->report_type_detail == 1) {
            foreach ($group as $key => $item) {
                $group[$key]['company'] = array_values($group[$key]['company']);
            }
        }

        return collect(array_values($group));
    }

    public function getTable($data, $type)
    {
        $rows = '';
        if ($type == 1) {
            foreach ($data['data'] as $index => $item) {
                $rows .= '<tr style="font-size:18px;">';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $item['name'] ) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['export_qty'] != 0 ? formatCurrency($item['export_qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['export_amount'] != 0 ? formatCurrency($item['export_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['import_qty'] != 0 ? formatCurrency($item['import_qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['import_amount'] != 0 ? formatCurrency($item['import_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['qty'] != 0 ? formatCurrency($item['qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? formatCurrency($item['amount']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($item['company'] as $companyIndex => $company) {
                    $rows .= '<tr style="font-size:15px;">';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1).'.'. ($companyIndex + 1) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $company['name'] ) .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['export_qty'] != 0 ? formatCurrency($company['export_qty']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['export_amount'] != 0 ? formatCurrency($company['export_amount']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['import_qty'] != 0 ? formatCurrency($company['import_qty']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['import_amount'] != 0 ? formatCurrency($company['import_amount']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['qty'] != 0 ? formatCurrency($company['qty']) : '-') .'</b></td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($company['amount'] != 0 ? formatCurrency($company['amount']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($company['departments'] as $departmentIndex => $department) {
                        $rows .= '<tr style="font-size:15px;">';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($departmentIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $department['name'] ) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department['export_qty'] != 0 ? formatCurrency($department['export_qty']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department['export_amount'] != 0 ? formatCurrency($department['export_amount']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department['import_qty'] != 0 ? formatCurrency($department['import_qty']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department['import_amount'] != 0 ? formatCurrency($department['import_amount']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department['qty'] != 0 ? formatCurrency($department['qty']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right">'. ($department['amount'] != 0 ? formatCurrency($department['amount']) : '-') .'</td>';
                        $rows .= '</tr>';
                    }
                }
            }
        } else if($type == 2) {
            foreach ($data['data'] as $index => $item) {
                $rows .= '<tr style="font-size:18px;">';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $item['name'] ) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['export_qty'] != 0 ? formatCurrency($item['export_qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['export_amount'] != 0 ? formatCurrency($item['export_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['import_qty'] != 0 ? formatCurrency($item['import_qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['import_amount'] != 0 ? formatCurrency($item['import_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['qty'] != 0 ? formatCurrency($item['qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? formatCurrency($item['amount']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($item['manufactures'] as $manufactureIndex => $manufacture) {
                    $rows .= '<tr style="font-size:15px;">';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($manufactureIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $manufacture['name'] ) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($manufacture['export_qty'] != 0 ? formatCurrency($manufacture['export_qty']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($manufacture['export_amount'] != 0 ? formatCurrency($manufacture['export_amount']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($manufacture['import_qty'] != 0 ? formatCurrency($manufacture['import_qty']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($manufacture['import_amount'] != 0 ? formatCurrency($manufacture['import_amount']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($manufacture['qty'] != 0 ? formatCurrency($manufacture['qty']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($manufacture['amount'] != 0 ? formatCurrency($manufacture['amount']) : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        } else {
            foreach ($data['data'] as $index => $item) {
                $rows .= '<tr style="font-size:18px;">';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $item['name'] ) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['export_qty'] != 0 ? formatCurrency($item['export_qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['export_amount'] != 0 ? formatCurrency($item['export_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['import_qty'] != 0 ? formatCurrency($item['import_qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['import_amount'] != 0 ? formatCurrency($item['import_amount']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['qty'] != 0 ? formatCurrency($item['qty']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($item['amount'] != 0 ? formatCurrency($item['amount']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($item['provinces'] as $provinceIndex => $province) {
                    $rows .= '<tr style="font-size:15px;">';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($provinceIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $province['name'] ) .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($province['export_qty'] != 0 ? formatCurrency($province['export_qty']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($province['export_amount'] != 0 ? formatCurrency($province['export_amount']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($province['import_qty'] != 0 ? formatCurrency($province['import_qty']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($province['import_amount'] != 0 ? formatCurrency($province['import_amount']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($province['qty'] != 0 ? formatCurrency($province['qty']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; text-align: right">'. ($province['amount'] != 0 ? formatCurrency($province['amount']) : '-') .'</td>';
                    $rows .= '</tr>';
                }
            }
        }

        $title = '';
        if ($type == 1) {
            $title = '<td style="border: 1px solid black; text-align: center; width: 320px" rowspan="2"><b>Phòng ban</b></td>';
        } else if($type == 2) {
            $title = '<td style="border: 1px solid black; text-align: center; width: 320px" rowspan="2"><b>Hãng sản xuất</b></td>';
        } else {
            $title = '<td style="border: 1px solid black; text-align: center; width: 320px" rowspan="2"><b>Tỉnh/TP</b></td>';
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px" rowspan="2"><b>STT</b></td>
                    '.$title.'
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Bán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Nhập trả lại</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px" colspan="2"><b>Thực bán</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>SL</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Giá trị hàng</b></td>
                </tr>
                <tr style="font-size:18px;">
                    <td style="border: 1px solid black; text-align: center" colspan="2"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['export_qty']) != 0 ? formatCurrency($data['total']['export_qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['export_amount']) != 0 ? formatCurrency($data['total']['export_amount']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['import_qty']) != 0 ? formatCurrency($data['total']['import_qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['import_amount']) != 0 ? formatCurrency($data['total']['import_amount']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['qty']) != 0 ? formatCurrency($data['total']['qty']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['amount']) != 0 ? formatCurrency($data['total']['amount']) : '-') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
