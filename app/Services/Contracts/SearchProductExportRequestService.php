<?php

namespace App\Services\Contracts;

use App\Contract;
use App\Model\Accounting\OpeningContract;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Support\Facades\DB;

class SearchProductExportRequestService
{
    // tìm kiếm theo code các loại hợp đồng
    public function searchAllProductExportRequest($request)
    {
        $product_export_request = ProductExportRequest::query()->with(['employee_create.info.department'])
            ->select('id', 'code', 'status', 'customer_id','contract_id', 'created_at', 'created_by', DB::raw('"product_export_request" as objectable_type'));
        $product_export_request = self::extrated($product_export_request, $request, 'product_export_request');

        $borrow_sell_request = BorrowSellRequest::query()->with(['employee_create.info.department'])
            ->select('id', 'code', 'status', 'customer_id', 'contractable_id', 'created_at', 'created_by', DB::raw('"borrow_sell_request" as objectable_type'));
        $borrow_sell_request = self::extrated($borrow_sell_request, $request, 'borrow_sell_request');

        return $product_export_request->union($borrow_sell_request);

    }

    public static function extrated($query, $request, $objectable_type)
    {
        if ($request->contract_id) {
            if ($objectable_type == 'product_export_request') {
                $query->where('contract_id', $request->contract_id);
            }
            if ($objectable_type == 'borrow_sell_request') {
                $query->where('contractable_id', $request->contract_id);
            }
        }

        if ($request->firm_contract_id) {
            $ids = FirmContract::whereIn('type', [FirmContract::PL_BO_SUNG, FirmContract::HDDA_PLBS, FirmContract::HDDA_PLG])->where('parent_contract_id', $request->firm_contract_id)->pluck('id')->toArray();
            $arr_ids = array_merge($ids, [$request->firm_contract_id]);
            if ($objectable_type == 'product_export_request') {
                $query->whereIn('firm_contract_id', $arr_ids);
                if ($request->request_type == 'assembly_request') {
                    $query->whereIn('status', [ProductExportRequest::DANG_XUAT_KHO,ProductExportRequest::DA_XUAT_KHO,ProductExportRequest::DANG_HACH_TOAN, ProductExportRequest::DA_HACH_TOAN, ProductExportRequest::DA_DE_NGHI])
                    ->whereNotIn('type', [2,8]);
                }
            }
            if ($objectable_type == 'borrow_sell_request') {
                $query->whereIn('contractable_id', $arr_ids)->where('contractable_type', FirmContract::class);
                if ($request->request_type == 'assembly_request') {
                    $query->whereIn('status', [1]);
                }
            }
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->request_type == 'done') {
            if ($objectable_type == 'product_export_request') {
                $query->whereIn('status', [5, 12, 13]);
            }
            if ($objectable_type == 'borrow_sell_request') {
                $query->whereIn('status', [1, 12, 13]);
            }
        }
        if ($request->request_type == 'done_ignore_promotion') {
            if ($objectable_type == 'product_export_request') {
                $query->whereIn('status', [5, 12, 13])->whereNotIn('type', [2,8]);
            }
            if ($objectable_type == 'borrow_sell_request') {
                $query->whereIn('status', [1, 12, 13]);
            }
        }

        if ($request->request_type == 'assembly_request') {
            $firm_contracts = FirmContract::where('parent_contract_id', $request->firm_contract_id)->where('type', FirmContract::PL_BO_SUNG)->pluck('id')->toArray();
            if ($objectable_type == 'product_export_request') {
                $query->orWhereIn('firm_contract_id', $firm_contracts)
                    ->whereIn('status', [ProductExportRequest::DANG_XUAT_KHO,ProductExportRequest::DA_XUAT_KHO,ProductExportRequest::DANG_HACH_TOAN, ProductExportRequest::DA_HACH_TOAN])
                    ->whereNotIn('type', [2,8]);
            }
            if ($objectable_type == 'borrow_sell_request') {
                $query->orWhereIn('contractable_id', $firm_contracts)->whereIn('status', [1]);
            }
        }

        if ($request->created_by_name) {
            $query->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('fullname', 'like', "%$request->created_by_name%");
            });
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', "%$request->code%");
        }

        if ($request->department_name) {
            $query->whereHas('employee_create.info.department', function ($sql) use ($request) {
                $sql->where('name', 'like', "%$request->department_name%");
            });
        }

        return $query;
    }


}
