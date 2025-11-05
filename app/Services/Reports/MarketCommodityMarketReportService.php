<?php
namespace App\Services\Reports;

use App\BaseProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MarketCommodityMarketReportService {

    public function getDataReport($request, $permissions) {
        $datas = new Collection();
        // Thống kê theo type
        $this->getDataTypeReportEmployee($datas, $request, $permissions);
        $datas = $datas->map(function ($item) use ($request, $permissions) {
            $province = new Collection();
            $provice_ary = $item['province_id'];
            self::getDataTypeReportEmployeeProvice($province, $request, $permissions, $item['type_name'], $provice_ary);
            $item['province'] = $province;
            $customer = new Collection();
            self::getDataTypeReportEmployeeCustomer($customer, $request, $permissions, $item['type_name'], $provice_ary);
            $employee = new Collection();
            self::getDataTypeReportProvinceEmployees($employee, $request, $permissions, $item['type_name'], $provice_ary);

            $item['province']->map(function ($pr) use ($customer, $employee) {
                // Get customer
                $customer_obj = $customer->where('province_id', $pr['province_id'])->values();
                $pr['customer'] = $customer_obj;
                $pr['customer']->map(function ($ep) use ($pr, $employee) {
                    $customer_obj = $employee->where('province_id', $pr['province_id'])
                        ->where('customer_id', $ep['customer_id'])
                        ->values();
                    $ep['employee'] = $customer_obj;
                    return $ep;
                });
                $pr['customer_number'] = count(array_unique($pr['customer_id']) ?? []);
                return $pr;
            });
            if ($request->report_type == 2) {
                $item['type_name'] = BaseProduct::PRODUCT_TYPES[$item['type_name']];
            }
            if ($request->report_type == 4) {
                $item['type_name'] = BaseProduct::PRODUCT_CATES[$item['type_name']];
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
            $select = [DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(f.province_id) as province_id'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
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
            $company_id_ary = json_decode($item['province_id'], true);
            unset($item['customer_id']);
            unset($item['province_id']);
            unset($item['f_id']);
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['province_id'] = array_unique($company_id_ary) ?? [];
            $item['f_id'] = array_unique($f_id) ?? [];
            $datas->push(collect($item));
        }
        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.province_id) as province_id')];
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
            $company_id_ary = json_decode($item['province_id'], true);
            unset($item['customer_id']);
            unset($item['province_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['province_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }

        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.province_id) as province_id')];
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
            $company_id_ary = json_decode($item['province_id'], true);
            unset($item['customer_id']);
            unset($item['province_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['province_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.province_id) as province_id')];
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
            $company_id_ary = json_decode($item['province_id'], true);
            unset($item['customer_id']);
            unset($item['province_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['province_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }
        return;
    }

    public static function getDataTypeReportEmployeeProvice(&$province, $request, $permissions, $type, $province_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['f.name','f.province_id',DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.customer_id) as customer_id'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->join('firm_quotation_tab_products as ftp', 'ftp.product_id', '=', 'p.id')
                ->joinSub($firm_quotation, 'f', function ($join) {
                    $join->on('f.id', '=', 'ftp.firm_quotation_id');
                });
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            switch ($report_type) {
                case 1:
                    $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                        ->where('b.name', $type)
                        ->groupBy([
                            'f.province_id'
                        ]);
                    break;
                case 2:
                    $query->where('p.product_type', $type)
                        ->groupBy([
                            'f.province_id'
                        ]);
                    break;
                case 3:
                    $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'f.province_id'
                        ]);
                    break;
                case 4:
                    $query->where('p.product_cate', $type)->groupBy([
                        'f.province_id'
                    ]);
                    break;
                case 5:
                    $query->join('groups as g', 'g.id', '=', 'p.group_id')
                        ->where('g.name', $type)
                        ->groupBy([
                            'f.province_id'
                        ]);
                    break;
                case 6:
                    $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'f.province_id'
                        ]);
                    break;
            }
            $query->whereIn('f.province_id', $province_id)->select($select);
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();
        foreach ($firm_quotations as $item) {
            $item['type_name'] = $type;
            $f_id = json_decode($item['f_id'], true);
            $id_ary = json_decode($item['customer_id'], true);
            unset($item['customer_id']);
            unset($item['f_id']);
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $province->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['wsq.name','wsq.province_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            switch ($report_type) {
                case 1:
                    $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                        ->where('b.name', $type)
                        ->groupBy([
                            'wsq.province_id'
                        ]);
                    break;
                case 2:
                    $query->where('p.product_type', $type)
                        ->groupBy([
                            'wsq.province_id'
                        ]);
                    break;
                case 3:
                    $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'wsq.province_id'
                        ]);
                    break;
                case 4:
                    $query->where('p.product_cate', $type)->groupBy([
                        'wsq.province_id'
                    ]);
                    break;
                case 5:
                    $query->join('groups as g', 'g.id', '=', 'p.group_id')
                        ->where('g.name', $type)
                        ->groupBy([
                            'wsq.province_id'
                        ]);
                    break;
                case 6:
                    $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'wsq.province_id'
                        ]);
                    break;
            }
            $query->whereIn('wsq.province_id', $province_id)->select($select);
            $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_items as $item) {
            $item['type_name'] = $type;
            $wsq_id = json_decode($item['wsq_id'], true);
            $id_ary = json_decode($item['customer_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            // check type
           self::pushDatasProvices($province, $item, $type);
        }

        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['wsq.name','wsq.province_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                switch ($report_type) {
                    case 1:
                        $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                            ->where('b.name', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                    case 2:
                        $query->where('p.product_type', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                    case 3:
                        $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                    case 4:
                        $query->where('p.product_cate', $type)->groupBy([
                            'wsq.province_id'
                        ]);
                        break;
                    case 5:
                        $query->join('groups as g', 'g.id', '=', 'p.group_id')
                            ->where('g.name', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                    case 6:
                        $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                }
                $query->whereIn('wsq.province_id', $province_id)->select($select);
                $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $item['type_name'] = $type;
            $wsq_id = json_decode($item['wsq_id'], true);
            $id_ary = json_decode($item['customer_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            // check type
           self::pushDatasProvices($province, $item, $type);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['wsq.name','wsq.province_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                switch ($report_type) {
                    case 1:
                        $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                            ->where('b.name', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                    case 2:
                        $query->where('p.product_type', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                    case 3:
                        $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                    case 4:
                        $query->where('p.product_cate', $type)->groupBy([
                            'wsq.province_id'
                        ]);
                        break;
                    case 5:
                        $query->join('groups as g', 'g.id', '=', 'p.group_id')
                            ->where('g.name', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                    case 6:
                        $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.province_id'
                            ]);
                        break;
                }
                $query->whereIn('wsq.province_id', $province_id)->select($select);
                $query->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $item['type_name'] = $type;
            $id_ary = json_decode($item['customer_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            // check type
           self::pushDatasProvices($province, $item, $type);
        }
        return;
    }

    public static function getDataTypeReportEmployeeCustomer(&$customer, $request, $permissions, $type, $province_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['f.province_id','f.customer_name as customer_name', 'f.customer_id as customer_id',DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.created_by) as created_by'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->join('firm_quotation_tab_products as ftp', 'ftp.product_id', '=', 'p.id')
                ->joinSub($firm_quotation, 'f', function ($join) {
                    $join->on('f.id', '=', 'ftp.firm_quotation_id');
                });
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            $query = self::switchFollowCustomer($query, $report_type, $type, 'f');
            $query->whereIn('f.province_id', $province_id)
                ->select($select);
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();
        foreach ($firm_quotations as $item) {
            $item['type_name'] = $type;
            $f_id = json_decode($item['f_id'], true);
            $company_id_ary = json_decode($item['created_by'], true);
            unset($item['created_by']);
            unset($item['f_id']);
            $item['f_id'] = array_unique($f_id) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            $customer->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['wsq.province_id', 'wsq.customer_name', 'wsq.customer_id as customer_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            $query = self::switchFollowCustomer($query, $report_type, $type, 'wsq');
            $query->whereIn('wsq.province_id', $province_id)
                ->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_items as $item) {
            $item['type_name'] = $type;
            $wsq_id = json_decode($item['wsq_id'], true);
            $company_id_ary = json_decode($item['created_by'], true);
            unset($item['created_by']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatasCustomer($customer, $item, $type);
        }

        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['wsq.province_id', 'wsq.customer_name', 'wsq.customer_id as customer_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                $query = self::switchFollowCustomer($query, $report_type, $type, 'wsq');
                $query->whereIn('wsq.province_id', $province_id)
                    ->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $item['type_name'] = $type;
            $company_id_ary = json_decode($item['created_by'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['created_by']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            // check type
            self::pushDatasCustomer($customer, $item, $type);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['wsq.province_id', 'wsq.customer_name', 'wsq.customer_id as customer_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                $query = self::switchFollowCustomer($query, $report_type, $type, 'wsq');
                $query->whereIn('wsq.province_id', $province_id)
                    ->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $item['type_name'] = $type;
            $company_id_ary = json_decode($item['created_by'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['created_by']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            // check type
            self::pushDatasCustomer($customer, $item, $type);
        }
        return;
    }

    public static function getDataTypeReportProvinceEmployees(&$employee, $request, $permissions, $type, $province_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['ef.fullname', 'f.created_by', 'f.customer_id','f.province_id', DB::raw('SUM(ftp.price) as quotation_price'),DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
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
            $query->whereIn('f.province_id', $province_id)
                ->select($select)
                ->groupBy([
                    'f.created_by',
                    'f.customer_id',
                    'f.province_id'
                ]);
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $f_id = json_decode($item['f_id'], true);
            $item['employee_id'] = $item['created_by'];
            $item['f_id'] = array_unique($f_id) ?? [];
            $employee->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['ef.fullname', 'wsq.created_by', 'wsq.customer_id','wsq.province_id', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            $query = self::switchFollow($query, $report_type, $type);
            $query->whereIn('wsq.province_id', $province_id)
                ->select($select)
                ->groupBy([
                    'wsq.created_by',
                    'wsq.customer_id',
                    'wsq.province_id'
                ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_items as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            $item['employee_id'] = $item['created_by'];
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            // check type
           self::pushDatasEmployeePart($employee, $item);
        }


        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['ef.fullname', 'wsq.created_by', 'wsq.customer_id','wsq.province_id', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                $query = self::switchFollow($query, $report_type, $type);
                $query->whereIn('wsq.province_id', $province_id)
                    ->select($select)
                    ->groupBy([
                        'wsq.created_by',
                        'wsq.customer_id',
                        'wsq.province_id'
                    ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            $item['employee_id'] = $item['created_by'];
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            // check type
            self::pushDatasEmployeePart($employee, $item);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['ef.fullname', 'wsq.created_by', 'wsq.customer_id','wsq.province_id', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                $query = self::switchFollow($query, $report_type, $type);
                $query->whereIn('wsq.province_id', $province_id)
                    ->select($select)
                    ->groupBy([
                        'wsq.created_by',
                        'wsq.customer_id',
                        'wsq.province_id'
                    ]);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            $item['employee_id'] = $item['created_by'];
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            // check type
            self::pushDatasEmployeePart($employee, $item);
        }
        return;
    }

    public static function getDataTypeReportEmployees(&$employee, $request, $permissions, $type, $province_id, $customer_id, $employee_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id, $customer_id, $employee_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['ef.fullname', DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->join('firm_quotation_tab_products as ftp', 'ftp.product_id', '=', 'p.id')
                ->joinSub($firm_quotation, 'f', function ($join) {
                    $join->on('f.id', '=', 'ftp.firm_quotation_id');
                })
                ->join('employees as e', 'e.id', '=', 'f.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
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
            $query->whereIn('f.created_by', $employee_id)
                ->where('f.customer_id', $customer_id)
                ->where('f.province_id', $province_id)
                ->select($select)
                ->groupBy('f.created_by');
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $item['employee_id'] = $employee_id;
            $employee->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id, $customer_id, $employee_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['ef.fullname', DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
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
            $query->whereIn('wsq.created_by', $employee_id)
                ->where('wsq.customer_id', $customer_id)
                ->where('wsq.province_id', $province_id)
                ->select($select)
                ->groupBy('wsq.created_by');
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_items as $item) {
            $item['employee_id'] = $employee_id;
            // check type
           self::pushDatasEmployeePart($employee, $item, $employee_id);
        }


        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id, $customer_id, $employee_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['ef.fullname'];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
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
                $query->whereIn('wsq.created_by', $employee_id)
                    ->where('wsq.customer_id', $customer_id)
                    ->where('wsq.province_id', $province_id)
                    ->select($select)
                    ->groupBy('wsq.created_by');
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $item['employee_id'] = $employee_id;
            // check type
           self::pushDatasEmployeePart($employee, $item, $employee_id);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $province_id, $customer_id, $employee_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['ef.fullname'];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('employees as e', 'e.id', '=', 'wsq.created_by')
                ->join('employee_infos as ef', 'ef.id', '=', 'e.employee_info_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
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
                $query->whereIn('wsq.created_by', $employee_id)
                    ->where('wsq.customer_id', $customer_id)
                    ->where('wsq.province_id', $province_id)
                    ->select($select)
                    ->groupBy('wsq.created_by');
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $item['employee_id'] = $employee_id;
            // check type
           self::pushDatasEmployeePart($employee, $item, $employee_id);
        }
        return;
    }

    public static function pushDatas(&$datas, $item) {
        $co = $datas->where('type_name', $item['type_name'])->first();
        if ($co) {
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $mergedCompanyIds = array_unique(array_merge($co['province_id'], $item['province_id']));
            $merged_customer_id = array_unique(array_merge($co['customer_id'], $item['customer_id']));
            $co['province_id'] = array_values($mergedCompanyIds);
            $co['customer_id'] = array_values($merged_customer_id);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $datas->push(collect($item));
        }
    }

    public static function pushDatasProvices(&$province, $item, $type) {
        $co = $province->where('province_id', $item['province_id'])->where('type_name', $type)->first();
        if ($co) {
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $merged_customer_id = array_unique(array_merge($co['customer_id'], $item['customer_id']));
            $co['customer_id'] = array_values($merged_customer_id);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $province->push(collect($item));
        }
    }

    public static function pushDatasCustomer(&$customer, $item, $type) {
        $co = $customer->where('type_name', $type)
            ->where('province_id', $item['province_id'])
            ->where('customer_id', $item['customer_id'])
            ->first();
        if ($co) {
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $mergedCompanyIds = array_unique(array_merge($co['created_by'], $item['created_by']));
            $co['created_by'] = array_values($mergedCompanyIds);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $customer->push(collect($item));
        }
    }

    public static function pushDatasEmployeePart(&$employee, $item) {
        $co = $employee->where('province_id', $item['province_id'])
            ->where('customer_id', $item['customer_id'])
            ->where('employee_id', $item['created_by'])->first();
        if ($co) {
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $employee->push(collect($item));
        }
    }

    public static function getFirmQuotations($request, $permissions) {
        $query = FirmQuotation::from('firm_quotations as f')
            ->select('f.*', 'c.province_id', 'pr.name')
            ->join('customers as c', 'c.id', '=', 'f.customer_id')
            ->join('provinces as pr', 'pr.id', '=', 'c.province_id')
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
            ->select('wrs.customer_name','wrs.created_by', 'wrs.id as id', $tableJoin . '.product_id', $tableJoin . '.' . $priceColumn . ' as price', $tableJoin . '.' . $qtyColumn . ' as quantity', 'wrs.customer_id', 'c.province_id', 'pr.name')
            ->join('customers as c', 'c.id', '=', 'wrs.customer_id')
            ->join('provinces as pr', 'pr.id', '=', 'c.province_id')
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

    public static function switchFollowCustomer($query, $report_type, $type, $prefix)
    {
        switch ($report_type) {
            case 1:
                $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                    ->where('b.name', $type)
                    ->groupBy([
                        $prefix . '.customer_id',
                        $prefix . '.province_id'
                    ]);
                break;
            case 2:
                $query->where('p.product_type', $type)
                    ->groupBy([
                        $prefix . '.customer_id',
                        $prefix . '.province_id'
                    ]);
                break;
            case 3:
                $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                    ->where('m.name', $type)
                    ->groupBy([
                        $prefix . '.customer_id',
                        $prefix . '.province_id'
                    ]);
                break;
            case 4:
                $query->where('p.product_cate', $type)->groupBy([
                    $prefix . '.customer_id',
                    $prefix . '.province_id'
                ]);
                break;
            case 5:
                $query->join('groups as g', 'g.id', '=', 'p.group_id')
                    ->where('g.name', $type)
                    ->groupBy([
                        $prefix . '.customer_id',
                        $prefix . '.province_id'
                    ]);
                break;
            case 6:
                $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                    ->where('m.name', $type)
                    ->groupBy([
                        $prefix . '.customer_id',
                        $prefix . '.province_id'
                    ]);
                break;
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
