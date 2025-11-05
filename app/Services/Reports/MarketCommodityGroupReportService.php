<?php
namespace App\Services\Reports;

use App\BaseProduct as AppBaseProduct;
use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\ProductInfo\BaseProduct;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Product;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractService;
use App\Services\Sale\WarrantyRepairSupportAccountingService;
use EmptyIterator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MarketCommodityGroupReportService {

    public function getDataReport($request, $permissions) {
        $datas = new Collection();
        // Thống kê theo type
        $this->getDataTypeReportEmployee($datas, $request, $permissions);
        $datas = $datas->map(function ($item) use ($request, $permissions) {
            $group = new Collection();
            $group_ary = $item['customer_group_id'];
            self::getDataTypeReportEmployeeGroup($group, $request, $permissions, $item['type_name'], $group_ary);
            $item['customer_group'] = $group;
            $item['customer_group']->map(function ($cg) use ($item, $request, $permissions) {
                // Get customer
                $customer = new Collection();
                $customer_ary = $cg['customer_id'];
                self::getDataTypeReportEmployeeCustomer($customer, $request, $permissions, $item['type_name'], $cg['customer_group_id'], $customer_ary);
                $cg['customer'] = $customer;
                $cg['customer']->map(function ($ep) use ($item, $cg, $request, $permissions) {
                    $employee = new Collection();
                    $eps = $ep['created_by'];
                    self::getDataTypeReportEmployees($employee, $request, $permissions, $item['type_name'], $cg['customer_group_id'], $ep['customer_id'], $eps);
                    $ep['employee'] = $employee;
                    return $ep;
                });
                $cg['customer_number'] = count(array_unique($cg['customer_id']) ?? []);
                return $cg;
            });
            if ($request->report_type == 2) {
                $item['type_name'] = AppBaseProduct::PRODUCT_TYPES[$item['type_name']];
            }
            if ($request->report_type == 4) {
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
            $select = [DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(f.customer_group_id) as customer_group_id'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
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
            $id_ary = json_decode($item['customer_id'], true);
            $f_id = json_decode($item['f_id'], true);
            $company_id_ary = json_decode($item['customer_group_id'], true);
            unset($item['customer_id']);
            unset($item['customer_group_id']);
            unset($item['f_id']);
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['customer_group_id'] = array_unique($company_id_ary) ?? [];
            $item['f_id'] = array_unique($f_id) ?? [];
            $datas->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_group_id) as customer_group_id')];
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
            $id_ary = json_decode($item['customer_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            $company_id_ary = json_decode($item['customer_group_id'], true);
            unset($item['customer_id']);
            unset($item['customer_group_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['customer_group_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }

        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_group_id) as customer_group_id')];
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
            $id_ary = json_decode($item['customer_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            $company_id_ary = json_decode($item['customer_group_id'], true);
            unset($item['customer_id']);
            unset($item['customer_group_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['customer_group_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = [DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_group_id) as customer_group_id')];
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
            $id_ary = json_decode($item['customer_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            $company_id_ary = json_decode($item['customer_group_id'], true);
            unset($item['customer_id']);
            unset($item['customer_group_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary) ?? [];
            $item['customer_group_id'] = array_unique($company_id_ary) ?? [];
            // check type
           self::pushDatas($datas, $item);
        }
        return;
    }

    public static function getDataTypeReportEmployeeGroup(&$group, $request, $permissions, $type, $group_ary)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $group_ary) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['f.customer_group_name','f.customer_group_id',DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.customer_id) as customer_id'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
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
                            'f.customer_group_id'
                        ]);
                    break;
                case 2:
                    $query->where('p.product_type', $type)
                        ->groupBy([
                            'f.customer_group_id'
                        ]);
                    break;
                case 3:
                    $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'f.customer_group_id'
                        ]);
                    break;
                case 4:
                    $query->where('p.product_cate', $type)->groupBy([
                        'f.customer_group_id'
                    ]);
                    break;
                case 5:
                    $query->join('groups as g', 'g.id', '=', 'p.group_id')
                        ->where('g.name', $type)
                        ->groupBy([
                            'f.customer_group_id'
                        ]);
                    break;
                case 6:
                    $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'f.customer_group_id'
                        ]);
                    break;
            }
            $query->whereIn('f.customer_group_id', $group_ary)->select($select);
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();
        foreach ($firm_quotations as $item) {
            $f_id = json_decode($item['f_id'], true);
            $item['type_name'] = $type;
            $id_ary = json_decode($item['customer_id'], true);
            unset($item['customer_id']);
            unset($item['f_id']);
            $item['customer_id'] = array_unique($id_ary);
            $item['f_id'] = array_unique($f_id) ?? [];
            $group->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $group_ary) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['wsq.customer_group_name','wsq.customer_group_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_item, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('provinces as pr', 'pr.id', '=', 'wsq.province_id');
            array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
            array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
            $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
            switch ($report_type) {
                case 1:
                    $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                        ->where('b.name', $type)
                        ->groupBy([
                            'wsq.customer_group_id'
                        ]);
                    break;
                case 2:
                    $query->where('p.product_type', $type)
                        ->groupBy([
                            'wsq.customer_group_id'
                        ]);
                    break;
                case 3:
                    $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'wsq.customer_group_id'
                        ]);
                    break;
                case 4:
                    $query->where('p.product_cate', $type)->groupBy([
                        'wsq.customer_group_id'
                    ]);
                    break;
                case 5:
                    $query->join('groups as g', 'g.id', '=', 'p.group_id')
                        ->where('g.name', $type)
                        ->groupBy([
                            'wsq.customer_group_id'
                        ]);
                    break;
                case 6:
                    $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'wsq.customer_group_id'
                        ]);
                    break;
            }
            $query->whereIn('wsq.customer_group_id', $group_ary)->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_items as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            $item['type_name'] = $type;
            $id_ary = json_decode($item['customer_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary);
            // check type
           self::pushDatasGroup($group, $item, $type);
        }

        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $group_ary) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['wsq.customer_group_name','wsq.customer_group_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_extend_product_service_items, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('provinces as pr', 'pr.id', '=', 'wsq.province_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                switch ($report_type) {
                    case 1:
                        $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                            ->where('b.name', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                    case 2:
                        $query->where('p.product_type', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                    case 3:
                        $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                    case 4:
                        $query->where('p.product_cate', $type)->groupBy([
                            'wsq.customer_group_id'
                        ]);
                        break;
                    case 5:
                        $query->join('groups as g', 'g.id', '=', 'p.group_id')
                            ->where('g.name', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                    case 6:
                        $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                }
                $query->whereIn('wsq.customer_group_id', $group_ary)->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $item['type_name'] = $type;
            $id_ary = json_decode($item['customer_id'], true);
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary);
            // check type
           self::pushDatasGroup($group, $item, $type);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $group_ary) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['wsq.customer_group_name','wsq.customer_group_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.customer_id) as customer_id')];
            $query->from('products as p')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->joinSub($wr_service_quotation_merchandises, 'wsq', 'wsq.product_id', '=', 'p.id')
                ->join('provinces as pr', 'pr.id', '=', 'wsq.province_id');
                array_push($select, DB::raw('SUM(CASE WHEN wsq.quantity THEN wsq.quantity ELSE 0 END) as quotation_quantity'));
                array_push($select, DB::raw('SUM(CASE WHEN wsq.price THEN wsq.price ELSE 0 END) as quotation_price'));
                $query = self::filterSearchCommon($request, $report_type, $permissions, $query, $select);
                switch ($report_type) {
                    case 1:
                        $query->join('brands as b', 'b.id', '=', 'p.brand_id')
                            ->where('b.name', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                    case 2:
                        $query->where('p.product_type', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                    case 3:
                        $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                    case 4:
                        $query->where('p.product_cate', $type)->groupBy([
                            'wsq.customer_group_id'
                        ]);
                        break;
                    case 5:
                        $query->join('groups as g', 'g.id', '=', 'p.group_id')
                            ->where('g.name', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                    case 6:
                        $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.customer_group_id'
                            ]);
                        break;
                }
                $query->whereIn('wsq.customer_group_id', $group_ary)->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $item['type_name'] = $type;
            $wsq_id = json_decode($item['wsq_id'], true);
            $id_ary = json_decode($item['customer_id'], true);
            unset($item['customer_id']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['customer_id'] = array_unique($id_ary);
            // check type
           self::pushDatasGroup($group, $item, $type);
        }
        return;
    }

    public static function getDataTypeReportEmployeeCustomer(&$customer, $request, $permissions, $type, $customer_group_id, $customer_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $customer_group_id, $customer_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['f.customer_name as customer_name', 'f.customer_id as customer_id',DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('JSON_ARRAYAGG(f.created_by) as created_by'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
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
                            'f.customer_id'
                        ]);
                    break;
                case 2:
                    $query->where('p.product_type', $type)
                        ->groupBy([
                            'f.customer_id'
                        ]);
                    break;
                case 3:
                    $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'f.customer_id'
                        ]);
                    break;
                case 4:
                    $query->where('p.product_cate', $type)->groupBy([
                        'f.customer_id'
                    ]);
                    break;
                case 5:
                    $query->join('groups as g', 'g.id', '=', 'p.group_id')
                        ->where('g.name', $type)
                        ->groupBy([
                            'f.customer_id'
                        ]);
                    break;
                case 6:
                    $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'f.customer_id'
                        ]);
                    break;
            }
            $query->whereIn('f.customer_id', $customer_id)
                ->where('f.customer_group_id', $customer_group_id)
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
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            $item['f_id'] = array_unique($f_id) ?? [];
            $customer->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $customer_group_id, $customer_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['wsq.customer_name', 'wsq.customer_id as customer_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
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
                            'wsq.customer_id'
                        ]);
                    break;
                case 2:
                    $query->where('p.product_type', $type)
                        ->groupBy([
                            'wsq.customer_id'
                        ]);
                    break;
                case 3:
                    $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'wsq.customer_id'
                        ]);
                    break;
                case 4:
                    $query->where('p.product_cate', $type)->groupBy([
                        'wsq.customer_id'
                    ]);
                    break;
                case 5:
                    $query->join('groups as g', 'g.id', '=', 'p.group_id')
                        ->where('g.name', $type)
                        ->groupBy([
                            'wsq.customer_id'
                        ]);
                    break;
                case 6:
                    $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                        ->where('m.name', $type)
                        ->groupBy([
                            'wsq.customer_id'
                        ]);
                    break;
            }
            $query->whereIn('wsq.customer_id', $customer_id)
                ->where('wsq.customer_group_id', $customer_group_id)
                ->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_items as $item) {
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

        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $customer_group_id, $customer_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['wsq.customer_name', 'wsq.customer_id as customer_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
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
                                'wsq.customer_id'
                            ]);
                        break;
                    case 2:
                        $query->where('p.product_type', $type)
                            ->groupBy([
                                'wsq.customer_id'
                            ]);
                        break;
                    case 3:
                        $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.customer_id'
                            ]);
                        break;
                    case 4:
                        $query->where('p.product_cate', $type)->groupBy([
                            'wsq.customer_id'
                        ]);
                        break;
                    case 5:
                        $query->join('groups as g', 'g.id', '=', 'p.group_id')
                            ->where('g.name', $type)
                            ->groupBy([
                                'wsq.customer_id'
                            ]);
                        break;
                    case 6:
                        $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.customer_id'
                            ]);
                        break;
                }
                $query->whereIn('wsq.customer_id', $customer_id)
                    ->where('wsq.customer_group_id', $customer_group_id)
                    ->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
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

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $customer_group_id, $customer_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['wsq.customer_name', 'wsq.customer_id as customer_id',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id'), DB::raw('JSON_ARRAYAGG(wsq.created_by) as created_by')];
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
                                'wsq.customer_id'
                            ]);
                        break;
                    case 2:
                        $query->where('p.product_type', $type)
                            ->groupBy([
                                'wsq.customer_id'
                            ]);
                        break;
                    case 3:
                        $query->join('manufactures as m', 'm.id', '=', 'p.manufacture_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.customer_id'
                            ]);
                        break;
                    case 4:
                        $query->where('p.product_cate', $type)->groupBy([
                            'wsq.customer_id'
                        ]);
                        break;
                    case 5:
                        $query->join('groups as g', 'g.id', '=', 'p.group_id')
                            ->where('g.name', $type)
                            ->groupBy([
                                'wsq.customer_id',
                            ]);
                        break;
                    case 6:
                        $query->join('product_models as m', 'm.id', '=', 'p.model_id')
                            ->where('m.name', $type)
                            ->groupBy([
                                'wsq.customer_id'
                            ]);
                        break;
                }
                $query->whereIn('wsq.customer_id', $customer_id)
                    ->where('wsq.customer_group_id', $customer_group_id)
                    ->select($select);
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $$item['type_name'] = $type;
            $wsq_id = json_decode($item['wsq_id'], true);
            $company_id_ary = json_decode($item['created_by'], true);
            unset($item['created_by']);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['created_by'] = array_unique($company_id_ary) ?? [];
            // check type
            self::pushDatasCustomer($customer, $item, $type);
        }
        return;
    }

    public static function getDataTypeReportEmployees(&$employee, $request, $permissions, $type, $customer_group_id, $customer_id, $employee_id)
    {
        // Firm quotations
        $firm_quotations = Product::fromSub(function($query) use ($request, $permissions, $type, $customer_group_id, $customer_id, $employee_id) {
            $report_type = $request->report_type;
            $firm_quotation = self::getFirmQuotations($request, $permissions);
            $select = ['ef.fullname',DB::raw('JSON_ARRAYAGG(f.id) as f_id'), DB::raw('SUM(ftp.price) as quotation_price'), DB::raw('SUM(ftp.quantity) as quotation_quantity')];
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
                ->where('f.customer_group_id', $customer_group_id)
                ->select($select)
                ->groupBy('f.created_by');
        }, 'sub')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($firm_quotations as $item) {
            $f_id = json_decode($item['f_id'], true);
            unset($item['f_id']);
            $item['employee_id'] = $employee_id;
            $item['f_id'] = array_unique($f_id) ?? [];
            $employee->push(collect($item));
        }

        $wr_service_quotation_items = Product::fromSub(function($query) use ($request, $permissions, $type, $customer_group_id, $customer_id, $employee_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_item = self::getWrServiceQuotations($request, 'wr_service_quotation_product_items', 'quantity', 'price', $permissions);
            $select = ['ef.fullname', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id')];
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
                ->where('wsq.customer_group_id', $customer_group_id)
                ->select($select)
                ->groupBy('wsq.created_by');
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_items as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['employee_id'] = $employee_id;
            // check type
           self::pushDatasEmployeePart($employee, $item, $employee_id);
        }


        $wr_service_quotation_extend_product_service_items = Product::fromSub(function($query) use ($request, $permissions, $type, $customer_group_id, $customer_id, $employee_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_extend_product_service_items = self::getWrServiceQuotations($request, 'wr_service_quotation_extend_product_service_items', 'qty', 'price', $permissions);
            $select = ['ef.fullname', DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id')];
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
                    ->where('wsq.customer_group_id', $customer_group_id)
                    ->select($select)
                    ->groupBy('wsq.created_by');
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_extend_product_service_items as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
            $item['employee_id'] = $employee_id;
            // check type
           self::pushDatasEmployeePart($employee, $item, $employee_id);
        }

        $wr_service_quotation_merchandises = Product::fromSub(function($query) use ($request, $permissions, $type, $customer_group_id, $customer_id, $employee_id) {
            $report_type = $request->report_type;
            $wr_service_quotation_merchandises = self::getWrServiceQuotations($request, 'wr_service_quotation_merchandises', 'qty', 'price', $permissions);
            $select = ['ef.fullname',DB::raw('JSON_ARRAYAGG(wsq.id) as wsq_id')];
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
                    ->where('wsq.customer_group_id', $customer_group_id)
                    ->select($select)
                    ->groupBy('wsq.created_by');
        }, 'sub1')
        ->select('*')
        ->get()
        ->toArray();

        foreach ($wr_service_quotation_merchandises as $item) {
            $wsq_id = json_decode($item['wsq_id'], true);
            unset($item['wsq_id']);
            $item['wsq_id'] = array_unique($wsq_id) ?? [];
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
            $merged_customer_id = array_unique(array_merge($co['customer_id'], $item['customer_id']));
            $mergedCompanyIds = array_unique(array_merge($co['customer_group_id'], $item['customer_group_id']));
            $co['customer_id'] = array_values($merged_customer_id);
            $co['customer_group_id'] = array_values($mergedCompanyIds);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $datas->push(collect($item));
        }
    }

    public static function pushDatasGroup(&$group, $item, $type) {
        $co = $group->where('customer_group_id', $item['customer_group_id'])->where('type_name', $type)->first();
        if ($co) {
            $co['quotation_price'] += $item['quotation_price'];
            $co['quotation_quantity'] += $item['quotation_quantity'];
            $merged_wrs_id = array_unique(array_merge($co['wsq_id'] ?? [], $item['wsq_id']));
            $merged_customer_id = array_unique(array_merge($co['customer_id'], $item['customer_id']));
            $co['customer_id'] = array_values($merged_customer_id);
            $co['wsq_id'] = array_values($merged_wrs_id);
        } else {
            $group->push(collect($item));
        }
    }

    public static function pushDatasCustomer(&$customer, $item, $type) {
        $co = $customer->where('type_name', $type)->where('customer_id', $item['customer_id'])->first();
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

    public static function pushDatasEmployeePart(&$employee, $item, $employee_id) {
        $co = $employee->where('employee_id', $employee_id)->first();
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
            ->select('f.*', 'c.customer_group_id', 'cg.name as customer_group_name')
            ->join('customers as c', 'c.id', '=', 'f.customer_id')
            ->join('customer_groups as cg', 'cg.id', '=', 'c.customer_group_id')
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
            ->select('wrs.customer_name', 'wrs.department_id','wrs.created_by', 'wrs.id as id','c.customer_group_id as customer_group_id', $tableJoin . '.product_id', $tableJoin . '.' . $priceColumn . ' as price', $tableJoin . '.' . $qtyColumn . ' as quantity', 'wrs.customer_id', 'c.province_id', 'cg.name as customer_group_name')
            ->join('customers as c', 'c.id', '=', 'wrs.customer_id')
            ->join('customer_groups as cg', 'cg.id', '=', 'c.customer_group_id')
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

    public static function printListData($data)
    {
        $rows = '';
        if ($data['type_details'] == 1) {
            foreach ($data['data'] as $index => $detail) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $detail['type_name']). '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($detail['customer_number'] != 0 ? formatCurrency($detail['customer_number']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($detail['quotation_quantity'] != 0 ? formatCurrency($detail['quotation_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($detail['quotation_price'] != 0 ? formatCurrency($detail['quotation_price']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($detail['company'] as $companyIndex => $company) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. ($index + 1).'.'. ($companyIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. str_replace('&', ' &amp; ', $company['name'] ).'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;">'. ($company['customer_number'] != 0 ? formatCurrency($company['customer_number']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;">'. ($company['quotation_quantity'] != 0 ? formatCurrency($company['quotation_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($company['quotation_price'] != 0 ? formatCurrency($company['quotation_price']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($company['department'] as $departmentIndex => $department) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'.'. ($companyIndex + 1).'.'. ($departmentIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $department['name'] ).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($department['customer_number'] != 0 ? formatCurrency($department['customer_number']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($department['quotation_quantity'] != 0 ? formatCurrency($department['quotation_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['quotation_price'] != 0 ? formatCurrency($department['quotation_price']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                    }
                }
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 450px" rowspan="2"><b>Nhân viên</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 100px" rowspan="2"><b>SL khách hàng</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 300px" colspan="2"><b>Báo giá</b></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 100px"><b>SL</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 200px"><b>Giá trị</b></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; text-align: center" colspan="2"><b>Tổng cộng</b></td>
                        <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['customer_number']) .'</b></td>
                        <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['quotation_quantity']) .'</b></td>
                        <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['quotation_price']) .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } elseif ($data['type_details'] == 2) {
            foreach ($data['data'] as $index => $detail) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $detail['type_name']).'(<span style="color:#3498db">'.$detail['customer_number'].' khách</span>)'. '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($detail['quotation_quantity'] != 0 ? formatCurrency($detail['quotation_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($detail['quotation_price'] != 0 ? formatCurrency($detail['quotation_price']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($detail['province'] as $provinceIndex => $province) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. ($index + 1).'.'. ($provinceIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. str_replace('&', ' &amp; ', $province['name'] ). '(<span style="color:#3498db">'.$province['customer_number'].' khách</span>)'.'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;">'. ($province['quotation_quantity'] != 0 ? formatCurrency($province['quotation_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($province['quotation_price'] != 0 ? formatCurrency($province['quotation_price']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($province['customer'] as $customerIndex => $customer) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'.'. ($provinceIndex + 1).'.'. ($customerIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $customer['customer_name'] ).'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($customer['quotation_quantity'] != 0 ? formatCurrency($customer['quotation_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($customer['quotation_price'] != 0 ? formatCurrency($customer['quotation_price']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                    }
                }
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 450px" rowspan="2"><b>Nhân viên</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 300px" colspan="2"><b>Báo giá</b></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 100px"><b>SL</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 200px"><b>Giá trị</b></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; text-align: center" colspan="2"><b>Tổng cộng ('.formatCurrency($data['total']['customer_number']).' khách)</b></td>
                        <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['quotation_quantity']) .'</b></td>
                        <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['quotation_price']) .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        } else {
            foreach ($data['data'] as $index => $detail) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. str_replace('&', ' &amp; ', $detail['type_name']).'(<span style="color:#3498db">'.$detail['customer_number'].' khách</span>)'. '</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($detail['quotation_quantity'] != 0 ? formatCurrency($detail['quotation_quantity']) : '-') .'</b></td>';
                $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($detail['quotation_price'] != 0 ? formatCurrency($detail['quotation_price']) : '-') .'</b></td>';
                $rows .= '</tr>';
                foreach ($detail['customer_group'] as $customer_groupIndex => $customer_group) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. ($index + 1).'.'. ($customer_groupIndex + 1) .'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: left;">'. str_replace('&', ' &amp; ', $customer_group['customer_group_name'] ). '(<span style="color:#3498db">'.$customer_group['customer_number'].' khách</span>)'.'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right;">'. ($customer_group['quotation_quantity'] != 0 ? formatCurrency($customer_group['quotation_quantity']) : '-') .'</td>';
                    $rows .= '<td style="border: 1px solid black; color: #1abc9c; text-align: right"><b>'. ($customer_group['quotation_price'] != 0 ? formatCurrency($customer_group['quotation_price']) : '-') .'</b></td>';
                    $rows .= '</tr>';
                    foreach ($customer_group['customer'] as $customerIndex => $customer) {
                        $rows .= '<tr>';
                        $rows .= '<td style="border: 1px solid black; color: #3498db; text-align: left;">'. ($index + 1) .'.'. ($customer_groupIndex + 1).'.'. ($customerIndex + 1) .'</td>';
                        $rows .= '<td style="border: 1px solid black; color: #3498db; text-align: left;">'. str_replace('&', ' &amp; ', $customer['customer_name'] ).'</td>';
                        $rows .= '<td style="border: 1px solid black; color: #3498db; text-align: right;">'. ($customer['quotation_quantity'] != 0 ? formatCurrency($customer['quotation_quantity']) : '-') .'</td>';
                        $rows .= '<td style="border: 1px solid black; color: #3498db; text-align: right"><b>'. ($customer['quotation_price'] != 0 ? formatCurrency($customer['quotation_price']) : '-') .'</b></td>';
                        $rows .= '</tr>';
                        foreach ($customer['employee'] as $employeeIndex => $employee) {
                            $rows .= '<tr>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'.'. ($customer_groupIndex + 1).'.'. ($customerIndex + 1) .'.'. ($employeeIndex + 1) .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $employee['fullname'] ).'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($employee['quotation_quantity'] != 0 ? formatCurrency($employee['quotation_quantity']) : '-') .'</td>';
                            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($employee['quotation_price'] != 0 ? formatCurrency($employee['quotation_price']) : '-') .'</b></td>';
                            $rows .= '</tr>';
                        }
                    }
                }
            }

            $result = '<table style="width: 100%; table-layout: auto;">
                <thead>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 70px" rowspan="2"><b>STT</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 450px" rowspan="2"><b>Nhân viên</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 300px" colspan="2"><b>Báo giá</b></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; text-align: center; width: 100px"><b>SL</b></td>
                        <td style="border: 1px solid black; text-align: center; width: 200px"><b>Giá trị</b></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; text-align: center" colspan="2"><b>Tổng cộng ('.formatCurrency($data['total']['customer_number']).' khách)</b></td>
                        <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['quotation_quantity']) .'</b></td>
                        <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['quotation_price']) .'</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
        }


        return $result;
    }
}
