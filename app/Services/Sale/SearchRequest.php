<?php

namespace App\Services\Sale;


use App\Contract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\Service;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImportRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SearchRequest {

    public function searchAllBillRequest($request)
    {
        $product_export_requests = ProductExportRequest::query()->select('id', 'code', 'status', 'contract_id', 'created_at', 'type', DB::raw('"product_export_request" as objectable_type'));
        $product_export_requests = self::extrated($product_export_requests, $request, 'product_export_request');

        return $product_export_requests;

    }

    public static function extrated($query, $request, $contractable_type){
        if ($contractable_type == 'product_export_request') {
            if ($request->request_type == 'delivery_request') {
                $query->whereIn('status', [1,2,3,10,11]);
            }
            if ($request->contractable_id && $request->contractable_type) {
                if ($request->contractable_type == Contract::class) {
                    $query->where('contract_id', $request->contractable_id);
                }
                if ($request->contractable_type == ServiceContract::class) {
                    $query->where('service_contract_id', $request->service_contract_id);
                }
                if ($request->contractable_type == ProjectContract::class) {
                    $query->where('project_contract_id', $request->project_contract_id);
                }
            }
        }

        return $query;

    }

}
