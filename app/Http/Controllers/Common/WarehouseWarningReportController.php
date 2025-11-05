<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\BenefitRateHasGroupProducts;
use App\Model\Common\Company;
use App\Model\Common\WarehouseWarning as ThisModel;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\OrderSummary2;
use App\Model\Order\RootOrderRequest;
use App\Model\Product\Group;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\Warehouse;
use App\Product;
use Carbon\Carbon;
use Exception;
use Yajra\DataTables\DataTables;
use stdClass;
use Validator;
use Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class WarehouseWarningReportController extends Controller
{
    use ResponseTrait;

    protected $view = 'common.warehouse_warnings.reports';

    public function index(Request $request)
    {
        $companies = Company::getForSelectUsers();
        $company_id = auth()->user()->info->company_id;
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem cảnh báo đặt hàng tồn kho theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem cảnh báo đặt hàng tồn kho theo công ty'),
        ];
        if (!($permissions['is_all_company'] || $permissions['is_company'])) {
            return view('not_found');
        }
        if (!$permissions['is_all_company']) {
            $current_company = session('current_company');
            $company_id = $current_company->id;
        }
        return view($this->view . '.index', compact(['companies', 'company_id', 'permissions']));
    }

    public function searchData(Request $request)
    {
        ini_set('memory_limit', '256M');
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $results = Product::stockSearchData($request);
        $results = $results->paginate($request->per_page, '', 'page', $request->current_page);
        $status = true;
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }

    public function getWarningWarehouse(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $root = $request->root;
        $ponk = $request->ponk;
        $potn = $request->potn;
        $data = [];
        if ($root) {
            $rootAry = json_decode($root, true);
            $dataRootOrderRequests = RootOrderRequest::whereNotIn('ror.status', [1, 5])
                ->select([
                    'ror.code', 
                    'ror.id',
                    'ei.fullname as name',
                    DB::raw('(rorp.order_company_request_qty) AS stock_qty'),
                ])
                ->join('employees as e', 'ror.created_by', '=', 'e.id')
                ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                ->from('root_order_requests as ror')
                ->join('root_order_request_products as rorp', 'ror.id', '=', 'rorp.parent_id')
                ->where('rorp.product_id', $request->product_id)
                ->whereIn('ror.id', $rootAry)
                ->where('rorp.order_company_request_qty', '>', 0)
                ->get()
                ->toArray();


            $poDataTn = InlandOrderSummaryNew::from('inland_order_summary_news as os')
                        ->select(['os.id', 'os.code', 'inland_order_request_news.root_order_request_id',  DB::raw("'tn' AS type")])
                        ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                        ->join('inland_order_summary_new_product_details as d2', 'd2.parent_id', '=', 'd.id')
                        ->join('inland_order_request_news', 'inland_order_request_news.id', '=', 'd2.inland_order_request_new_id')
                        ->whereIn('inland_order_request_news.root_order_request_id', $rootAry)
                        ->where('d.product_id', $request->product_id)
                        ->groupBy(['os.id',  'inland_order_request_news.root_order_request_id']);

            $poDataNK = OrderSummary2::from('order_summary2 as os')
                        ->select(['os.id', 'os.code', 'order_request2.root_order_request_id', DB::raw("'nk' AS type")])
                        ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                        ->join('order_summary_product_customer_detail2 as d2', 'd2.parent_id', '=', 'd.id')
                        ->join('order_request2',  'order_request2.id', '=', 'd2.order_request2_id')
                        ->whereIn('order_request2.root_order_request_id', $rootAry)
                        ->where('d.product_id', $request->product_id)
                        ->groupBy(['os.id',  'order_request2.root_order_request_id']);
            $summaries = $poDataTn->unionAll($poDataNK)->get()->toArray();
            
            $unmatched = [];
            // Tạo một mảng để lưu thông tin nhóm của các phần tử trong $b
            $groupedB = [];
            foreach ($summaries as $itemB) {
                $id = $itemB['id'];
                if (!isset($groupedB[$id])) {
                    $groupedB[$id] = [
                        'id' => $itemB['id'],
                        'code' => $itemB['code'],
                        'type' => $itemB['type'],
                        'rq' => []
                    ];
                }
                $groupedB[$id]['rq'][] = $itemB['root_order_request_id'];
            }

            foreach ($dataRootOrderRequests as $key => $itemA) {
                $found = false;
                foreach ($groupedB as $id => $group) {
                    if (in_array($itemA['id'], $group['rq'])) {
                        $groupedB[$id]['rq'][array_search($itemA['id'], $group['rq'])] = $itemA;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    $unmatched[] = [
                        'id' => null,
                        'code' => null,
                        'type' => null,
                        'rq' => [$itemA]
                    ];
                }
            }
            // Hợp nhất kết quả cuối cùng
            $data = array_merge(array_values($groupedB), $unmatched);
        }

        if ($ponk && $potn) {
            $ponkAry = json_decode($ponk, true);
            $potnAry = json_decode($potn, true);
            $poDataTn = InlandOrderSummaryNew::from('inland_order_summary_news as os')
                        ->select(['os.id', 'os.code', 'ei.fullname as name', DB::raw('SUM(d.addition) AS stock_qty'), DB::raw("'tn' AS type")])
                        ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                        ->join('employees as e', 'os.created_by', '=', 'e.id')
                        ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                        ->leftJoin('inland_purchase_invoices as pi', 'pi.inland_order_summary_new_id', '=', 'os.id')
                        ->where(function($u) {
                            $u->where('pi.status', '!=', 1)
                                ->orWhereNull('pi.status');
                        })
                        ->whereIn('os.id', $potnAry)
                        ->where('d.product_id', $request->product_id)
                        ->groupBy(['os.id']);

            $poDataNK = OrderSummary2::from('order_summary2 as os')
                        ->select(['os.id', 'os.code','ei.fullname as name',  DB::raw('SUM(d.addition) AS stock_qty'), DB::raw("'nk' AS type")])
                        ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                        ->join('employees as e', 'os.created_by', '=', 'e.id')
                        ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                        ->leftJoin('purchase_invoices as pi', 'pi.order_summary2_id', '=', 'os.id')
                        ->where(function($u) {
                            $u->where('pi.status', '!=', 1)
                                ->orWhereNull('pi.status');
                        })
                        ->whereIn('os.id', $ponkAry)
                        ->where('d.product_id', $request->product_id)
                        ->groupBy(['os.id']);
            $summaries = $poDataTn->unionAll($poDataNK)->get()->toArray();

            foreach ($summaries as $itemB) {
                $tmp = [
                    "id" => $itemB['id'],
                    "code" => $itemB['code'],
                    "type" => $itemB['type'],
                    "name" => $itemB['name'],
                    "stock_qty" => $itemB['stock_qty'],
                    "rq" => []
                ];
                array_push($data, $tmp);
            }

        } else if ($ponk) {
            $ponkAry = json_decode($ponk, true);
            $poDataNK = OrderSummary2::from('order_summary2 as os')
                            ->select(['os.id', 'os.code',  'ei.fullname as name', DB::raw('SUM(d.addition) AS stock_qty'), DB::raw("'nk' AS type")])
                            ->join('order_summary_product2 as d', 'd.parent_id', '=', 'os.id')
                            ->join('employees as e', 'os.created_by', '=', 'e.id')
                            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                            ->leftJoin('purchase_invoices as pi', 'pi.order_summary2_id', '=', 'os.id')
                            ->where(function($u) {
                                $u->where('pi.status', '!=', 1)
                                    ->orWhereNull('pi.status');
                            })
                            ->whereIn('os.id', $ponkAry)
                            ->where('d.product_id', $request->product_id)
                            ->groupBy(['os.id'])
                            ->get()
                            ->toArray();
            foreach ($poDataNK as $itemB) {
                $tmp = [
                    "id" => $itemB['id'],
                    "code" => $itemB['code'],
                    "type" => $itemB['type'],
                    "name" => $itemB['name'],
                    "stock_qty" => $itemB['stock_qty'],
                    "rq" => []
                ];
                array_push($data, $tmp);
            }
        } else if ($potn) {
            $potnAry = json_decode($potn, true);
            $poDataTn = InlandOrderSummaryNew::from('inland_order_summary_news as os')
                    ->select(['os.id', 'os.code', 'ei.fullname as name', DB::raw('SUM(d.addition) AS stock_qty'), DB::raw("'tn' AS type")])
                    ->join('inland_order_summary_new_products as d', 'd.parent_id', '=', 'os.id')
                    ->join('employees as e', 'os.created_by', '=', 'e.id')
                    ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
                    ->leftJoin('inland_purchase_invoices as pi', 'pi.inland_order_summary_new_id', '=', 'os.id')
                    ->where('pi.status', '!=', 1)
                    ->whereIn('os.id', $potnAry)
                    ->where('d.product_id', $request->product_id)
                    ->groupBy(['os.id'])
                    ->get()
                    ->toArray();
            foreach ($poDataTn as $itemB) {
                $tmp = [
                    "id" => $itemB['id'],
                    "code" => $itemB['code'],
                    "type" => $itemB['type'],
                    "name" => $itemB['name'],
                    "stock_qty" => $itemB['stock_qty'],
                    "rq" => []
                ];
                array_push($data, $tmp);
            }
        }
        $dataObj = collect($data);
        $results = new LengthAwarePaginator($dataObj->forPage($request->current_page, $request->per_page)->values(), $dataObj->count(), $request->per_page, $request->current_page);
        $status = true;
        $json->data = $results;
        $json->status = $status;
        return Response::json($json);
    }
}
