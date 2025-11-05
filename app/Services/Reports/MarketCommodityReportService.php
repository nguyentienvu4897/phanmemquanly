<?php
namespace App\Services\Reports;

use App\BaseProduct as AppBaseProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MarketCommodityReportService {

    public function getDataReport($request, $permissions) {
        $datas = new Collection();
        // Thống kê theo type
        $this->getDataTypeReportEmployee($datas, $request, $permissions);
        $datas = $datas->map(function ($item) use ($request, $permissions) {
            $company = new Collection();
            $comp = $item['company_id'];
            self::getDataTypeReportEmployeeCompany($company, $request, $permissions, $item['type_name'], $comp);
            $item['company'] = $company;
            $department = new Collection();
            self::getDataTypeReportEmployeeDepartment($department, $request, $permissions,$item['type_name'], $comp);
            $employee = new Collection();
            self::getDataTypeReportEmployees($employee, $request, $permissions, $item['type_name'], $comp);
            $item['company']->map(function ($de) use ($department, $employee) {
                $department_obj = $department->where('company_id', $de['company_id'])->values();
                $de['department'] = $department_obj;
                $de['department']->map(function ($ep) use ($de, $employee) {
                    $employee_obj = $employee->where('company_id', $de['company_id'])
                        ->where('department_id', $ep['department_id'])
                        ->values();
                    foreach ($employee_obj as $e) {
                        $e['customer_number'] = count(array_unique($e['customer_id']) ?? []);
                    }
                    $ep['employee'] = $employee_obj;
                    $ep['customer_number'] = count(array_unique($ep['customer_id']) ?? []);
                    return $ep;
                });
                $de['customer_number'] = count(array_unique($de['customer_id']) ?? []);
                return $de;
            });
            if ($request->report_type == 2) {
                $item['type_name'] = AppBaseProduct::PRODUCT_TYPES[$item['type_name']];
            } else if ($request->report_type == 4) {
                $item['type_name'] = AppBaseProduct::PRODUCT_CATES[$item['type_name']];
            }
            $item['customer_number'] = count(array_unique($item['customer_id']) ?? []);
            return $item;
        });
        return $datas;
    }

    public function getDataTypeReportEmployee(&$datas, $request, $permissions)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(f.company_id) as company_id'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->join('firm_quotation_tab_products as ftp', 'ftp.product_id', '=', 'p.id')
                ->joinSub($firm_quotation, 'f', function ($join) {
                    $join->on('f.id', '=', 'ftp.firm_quotation_id');
                });
            $query = $this->filterSearch($request, $report_type, $permissions, $query, $select);
            $query->select($select);
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $f_id = json_decode($item['f_id'], true);
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['company_id'], true);
            unset($item['customer_id']);
            unset($item['company_id']);
            unset($item['f_id']);
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['company_id'] = array_unique($company_id_ary) ?? [];
            $item['f_id'] = array_unique($f_id) ?? [];
            $datas->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.company_id) as company_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = $this->filterSearch($request, $report_type, $permissions, $query, $select);
            $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_items as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['company_id'], true);
            unset($item['customer_id']);
            unset($item['company_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['company_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }

        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.company_id) as company_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = $this->filterSearch($request, $report_type, $permissions, $query, $select);
            $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['company_id'], true);
            unset($item['customer_id']);
            unset($item['company_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['company_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.company_id) as company_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = $this->filterSearch($request, $report_type, $permissions, $query, $select);
            $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['company_id'], true);
            unset($item['customer_id']);
            unset($item['company_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['company_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }
        return;
    }

    public static function getDataTypeReportEmployeeCompany(&$company, $request, $permissions, $type, $company_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['c.name', 'f.company_id', DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(f.department_id) as department_id'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->join('firm_quotation_tab_products as ftp', 'ftp.product_id', '=', 'p.id')
                ->joinSub($firm_quotation, 'f', function ($join) {
                    $join->on('f.id', '=', 'ftp.firm_quotation_id');
                })
                ->join('companies as c', 'c.id', '=', 'f.company_id');
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            switch ($report_type) {
                case 1:
                    $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                        ->where('b.name', $type)
                        ->groupBy([
                            'f.company_id'
                        ]);
                    break;
                case 2:
                    $query->where('p.product_type', $type)
                        ->groupBy([
                            'f.company_id'
                        ]);
                    break;
                case 3:
                    $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'f.company_id'
                        ]);
                    break;
                case 4:
                    $query->where('p.product_cate', $type)->groupBy([
                        'f.company_id'
                    ]);
                    break;
                case 5:
                    $query->join('groups as g', 'g.id', '=', 'p.group_id')
                        ->where('g.name', $type)
                        ->groupBy([
                            'f.company_id'
                        ]);
                    break;
                case 6:
                    $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'f.company_id'
                        ]);
                    break;
            }
            $query->whereIn('f.company_id', $company_id)->select($select);
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['department_id'], true);
            $f_id = json_decode($item['f_id'], true);
            unset($item['customer_id']);
            unset($item['department_id']);
            unset($item['f_id']);
            $item['f_id'] = array_unique($f_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['department_id'] = array_unique($company_id_ary) ?? [];
            $company->push(collect($item));
        }
        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['wsq.company_id', 'c.name',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.department_id) as department_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('companies as c', 'c.id', '=', 'wsq.company_id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            switch ($report_type) {
                case 1:
                    $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                        ->where('b.name', $type)
                        ->groupBy([
                            'wsq.company_id'
                        ]);
                    break;
                case 2:
                    $query->where('p.product_type', $type)
                        ->groupBy([
                            'wsq.company_id'
                        ]);
                    break;
                case 3:
                    $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'wsq.company_id'
                        ]);
                    break;
                case 4:
                    $query->where('p.product_cate', $type)->groupBy([
                        'wsq.company_id'
                    ]);
                    break;
                case 5:
                    $query->join('groups as g', 'g.id', '=', 'p.group_id')
                        ->where('g.name', $type)
                        ->groupBy([
                            'wsq.company_id'
                        ]);
                    break;
                case 6:
                    $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'wsq.company_id'
                        ]);
                    break;
            }
            $query->whereIn('wsq.company_id', $company_id)->select($select);
            $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();
        foreach ($wr_service_quotation_items as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['department_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['department_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['department_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatasDepartment($company, $item);
        }
        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['wsq.company_id', 'c.name', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.department_id) as department_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('companies as c', 'c.id', '=', 'wsq.company_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                switch ($report_type) {
                    case 1:
                        $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                            ->where('b.name', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                    case 2:
                        $query->where('p.product_type', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                    case 3:
                        $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                    case 4:
                        $query->where('p.product_cate', $type)->groupBy([
                            'wsq.company_id'
                        ]);
                        break;
                    case 5:
                        $query->join('groups as g', 'g.id', '=', 'p.group_id')
                            ->where('g.name', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                    case 6:
                        $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                }
                $query->whereIn('wsq.company_id', $company_id)->select($select);
                $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['department_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['department_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['department_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatasDepartment($company, $item);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['wsq.company_id', 'c.name', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.department_id) as department_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('companies as c', 'c.id', '=', 'wsq.company_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                switch ($report_type) {
                    case 1:
                        $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                            ->where('b.name', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                    case 2:
                        $query->where('p.product_type', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                    case 3:
                        $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                    case 4:
                        $query->where('p.product_cate', $type)->groupBy([
                            'wsq.company_id'
                        ]);
                        break;
                    case 5:
                        $query->join('groups as g', 'g.id', '=', 'p.group_id')
                            ->where('g.name', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                    case 6:
                        $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.company_id'
                            ]);
                        break;
                }
                $query->whereIn('wsq.company_id', $company_id)->select($select);
                $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['department_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['department_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['department_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatasDepartment($company, $item);
        }
        return;
    }

    public static function getDataTypeReportEmployeeDepartment(&$department, $request, $permissions, $type, $company_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['d.name','f.company_id', 'f.department_id', DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(f.created_by) as created_by'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->join('firm_quotation_tab_products as ftp', 'ftp.product_id', '=', 'p.id')
                ->joinSub($firm_quotation, 'f', function ($join) {
                    $join->on('f.id', '=', 'ftp.firm_quotation_id');
                })
                ->join('departments as d', 'd.id', '=', 'f.department_id');
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            $query = self::switchFollow($query, $report_type, $type);
            $query->whereIn('f.company_id', $company_id)
                ->select($select)
                ->groupBy([
                    'f.department_id',
                    'f.company_id'
                ]);
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['created_by'], true);
            $f_id = json_decode($item['f_id'], true);
            unset($item['customer_id']);
            unset($item['created_by']);
            $item['f_id'] = array_unique($f_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            $department->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['d.name','wsq.company_id', 'wsq.department_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('departments as d', 'd.id', '=', 'wsq.department_id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            $query = self::switchFollow($query, $report_type, $type);
            $query->whereIn('wsq.company_id', $company_id)
                ->select($select)
                ->groupBy([
                    'wsq.department_id',
                    'wsq.company_id'
                ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();
        foreach ($wr_service_quotation_items as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['created_by'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['created_by']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatasEmployee($department, $item);
        }


        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['d.name','wsq.company_id','wsq.department_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('departments as d', 'd.id', '=', 'wsq.department_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                $query = self::switchFollow($query, $report_type, $type);
                $query->whereIn('wsq.company_id', $company_id)
                    ->select($select)
                    ->groupBy([
                        'wsq.department_id',
                        'wsq.company_id'
                    ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['created_by'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['created_by']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatasEmployee($department, $item);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['d.name','wsq.company_id', 'wsq.department_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('departments as d', 'd.id', '=', 'wsq.department_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                $query = self::switchFollow($query, $report_type, $type);
                $query->whereIn('wsq.company_id', $company_id)
                    ->select($select)
                    ->groupBy([
                        'wsq.department_id',
                        'wsq.company_id'
                    ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $company_id_ary = json_decode($item['created_by'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['created_by']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatasEmployee($department, $item);
        }
        return;
    }


    public static function getDataTypeReportEmployees(&$employee, $request, $permissions, $type, $company_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['ef.fullname', 'f.company_id', 'f.department_id', 'f.created_by',DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.customer_id) as customer_id'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->join('firm_quotation_tab_products as ftp', 'ftp.product_id', '=', 'p.id')
                ->joinSub($firm_quotation, 'f', function ($join) {
                    $join->on('f.id', '=', 'ftp.firm_quotation_id');
                })
                ->join('employees as e', 'e.id', '=', 'f.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            $query = self::switchFollow($query, $report_type, $type);
            $query->whereIn('f.company_id', $company_id)
                ->select($select)
                ->groupBy([
                    'f.created_by',
                    'f.department_id',
                    'f.company_id'
                ]);
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $f_id = json_decode($item['f_id'], true);
            unset($item['customer_id']);
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['f_id'] = array_unique($f_id) ?? [];
            $employee->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['ef.fullname','wsq.company_id', 'wsq.department_id', 'wsq.created_by',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            $query = self::switchFollow($query, $report_type, $type);
            $query->whereIn('wsq.company_id', $company_id)
                ->select($select)
                ->groupBy([
                    'wsq.created_by',
                    'wsq.department_id',
                    'wsq.company_id'
                ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();
        foreach ($wr_service_quotation_items as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            // check type
           self::pushDatasEmployeePart($employee, $item);
        }


        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['ef.fullname','wsq.company_id', 'wsq.department_id', 'wsq.created_by', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                $query = self::switchFollow($query, $report_type, $type);
                $query->whereIn('wsq.company_id', $company_id)
                    ->select($select)
                    ->groupBy([
                        'wsq.created_by',
                        'wsq.department_id',
                        'wsq.company_id'
                    ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            // check type
           self::pushDatasEmployeePart($employee, $item);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $company_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['ef.fullname','wsq.company_id', 'wsq.department_id', 'wsq.created_by', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                $query = self::switchFollow($query, $report_type, $type);
                $query->whereIn('wsq.company_id', $company_id)
                    ->select($select)
                    ->groupBy([
                        'wsq.created_by',
                        'wsq.department_id',
                        'wsq.company_id'
                    ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $id_ary = json_decode($item['customer_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            // check type
           self::pushDatasEmployeePart($employee, $item);
        }
        return;
    }

    public static function pushDatas(&$datas, $item) {
        $co = $datas->where('type_name', $item['type_name'])->first();
        if ($co) {
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $merged_customer_id = array_unique(array_merge($co['customer_id'], $item['customer_id']));
            $mergedCompanyIds = array_unique(array_merge($co['company_id'], $item['company_id']));
            $co['company_id'] = array_values($mergedCompanyIds);
            $co['customer_id'] = array_values($merged_customer_id);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $datas->push(collect($item));
        }
    }

    public static function pushDatasDepartment(&$company, $item) {
        $co = $company->where('company_id', $item['company_id'])->first();
        if ($co) {
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $merged_customer_id = array_unique(array_merge($co['customer_id'], $item['customer_id']));
            $mergedCompanyIds = array_unique(array_merge($co['department_id'], $item['department_id']));
            $co['department_id'] = array_values($mergedCompanyIds);
            $co['customer_id'] = array_values($merged_customer_id);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $company->push(collect($item));
        }
    }

    public static function pushDatasEmployee(&$department, $item) {
        $co = $department->where('company_id', $item['company_id'])->where('department_id', $item['department_id'])->first();
        if ($co) {
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $merged_customer_id = array_unique(array_merge($co['customer_id'], $item['customer_id']));
            $mergedCompanyIds = array_unique(array_merge($co['created_by'], $item['created_by']));
            $co['created_by'] = array_values($mergedCompanyIds);
            $co['customer_id'] = array_values($merged_customer_id);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $department->push(collect($item));
        }
    }

    public static function pushDatasEmployeePart(&$employee, $item) {
        $co = $employee->where('company_id', $item['company_id'])->where('department_id', $item['department_id'])->where('created_by', $item['created_by'])->first();
        if ($co) {
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $merged_customer_id = array_unique(array_merge($co['customer_id'], $item['customer_id']));
            $co['customer_id'] = array_values($merged_customer_id);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $employee->push(collect($item));
        }
    }

    public static function getFirmQuotations($request, $permissions) {
        $query = FirmQuotation::from('firm_quotations as f')
            ->select('f.*')
            ->join('customers as c', 'c.id', '=', 'f.customer_id')
            ->where('f.status', FirmQuotation::DA_DUYET);
        if ($request->province_id) {
            $query->where('c.province_id', $request->province_id);
        }

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('f.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('f.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('f.part_id', '=', auth()->user()->info->part_id);
        } else {
            $query->where('f.created_by', '=', auth()->user()->id);
        }

        if ($request->from_date) {
            $query->where('f.created_at','>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->where('f.created_at', '<=', $request->to_date);
        }

        if ($request->company_id) {
            $query->where('f.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('f.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('f.part_id', $request->part_id);
        }

        if ($request->created_by) {
            $query->where('f.created_by', $request->employee_id);
        }
        return $query;
    }

    public static function getWrServiceQuotations($request, $tableJoin, $qtyColumn, $priceColumn, $permissions) {
        $query = WrServiceQuotation::from('wr_service_quotations as wrs')
            ->select('wrs.company_id','wrs.department_id','wrs.created_by', 'wrs.id as id', $tableJoin . '.product_id', $tableJoin . '.' . $priceColumn . ' as price', $tableJoin . '.' . $qtyColumn . ' as quantity', 'wrs.customer_id')
            ->join('customers as c', 'c.id', '=', 'wrs.customer_id')
            ->join($tableJoin, $tableJoin . '.wr_service_quotation_id', '=', 'wrs.id')
            ->where('wrs.status', WrServiceQuotation::STATUS_QUOTATION_APPROVED);

        if ($permissions['is_all_company']) {
        } else if($permissions['is_company']) {
            $query->where('wrs.company_id', '=', auth()->user()->info->company_id);
        } else if($permissions['is_department']) {
            $query->where('wrs.department_id', '=', auth()->user()->info->department_id);
        } else if($permissions['is_part']) {
            $query->where('wrs.department_id', '=', auth()->user()->info->department_id);
        } else {
            $query->where('wrs.created_by', '=', auth()->user()->id);
        }

        if ($request->province_id) {
            $query->where('c.province_id', $request->province_id);
        }

        if ($request->from_date) {
            $query->where('wrs.created_at','>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->where('wrs.created_at', '<=', $request->to_date);
        }

        if ($request->company_id) {
            $query->where('wrs.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('wrs.department_id', $request->department_id);
        }

        // if ($request->part_id) {
        //     $query->where('wrs.part_id', $request->part_id);
        // }

        if ($request->created_by) {
            $query->where('wrs.created_by', $request->employee_id);
        }
        return $query;
    }


    public function filterSearch($request, $report_type, $permissions, $query, &$select)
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

        switch ($report_type) {
            case 1:
                $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                    ->groupBy([
                        'p.brand_id'
                    ]);
                array_push($select, 'b.name as type_name');
                break;
            case 2:
                $query->groupBy([
                    'p.product_type'
                ]);
                array_push($select, 'p.product_type as type_name');
                break;
            case 3:
                $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                    ->groupBy([
                        'p.manufacture_id'
                    ]);
                array_push($select, 'm.name as type_name');
                break;
            case 4:
                $query->groupBy([
                    'p.product_cate'
                ]);
                array_push($select, 'p.product_cate as type_name');
                break;
            case 5:
                $query->join('groups as g', 'g.id', '=', 'p.group_id')
                    ->groupBy([
                        'p.group_id'
                    ]);
                array_push($select, 'g.name as type_name');
                break;
            case 6:
                $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                    ->groupBy([
                        'p.model_id'
                    ]);
                array_push($select, 'm.name as type_name');
                break;
        }

        return $query;
    }

    public static function filterSearchCommon($request, $report_type, $permissions, $query, &$select)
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

        return $query;
    }

    public static function switchFollow($query, $report_type, $type)
    {
        switch ($report_type) {
            case 1:
                $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                    ->where('b.name', $type);
                break;
            case 2:
                $query->where('p.product_type', $type);
                break;
            case 3:
                $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                    ->where('m.name', $type);
                break;
            case 4:
                $query->where('p.product_cate', $type);
                break;
            case 5:
                $query->join('groups as g', 'g.id', '=', 'p.group_id')
                    ->where('g.name', $type);
                break;
            case 6:
                $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                    ->where('m.name', $type);
                break;
        }

        return $query;
    }
}
