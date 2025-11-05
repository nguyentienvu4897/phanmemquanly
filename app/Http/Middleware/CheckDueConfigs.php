<?php

namespace App\Http\Middleware;

use App\Model\Common\CompanyDueConfigs;
use App\Model\Common\DueConfigs;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImportDirectDetail;
use Closure;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImportRequest;

class CheckDueConfigs
{
    use ResponseTrait;

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $config_ids = CompanyDueConfigs::where('company_id', Auth::user()->info->company_id)->pluck('due_config_id')->toArray();

        $prepick_products = PrepickDetail::where('qty', '>', 0)->where('expire_date', '<', date('Y-m-d'))->where('employee_id', Auth::user()->id)->pluck('product_id')->toArray();

        $borrow_products = ProductExportRequestDetail::from('product_export_request_details as per_detail')
            ->join('product_export_requests as per','per.id','=', 'per_detail.parent_id')
            ->join('warehouse_export_requests as wer', 'wer.product_export_request_id', '=', 'per.id')
            ->join('warehouses as w', 'wer.warehouse_id', '=', 'w.id')
            ->where('per.type', ProductExportRequest::XUAT_MUON)
            ->where('per.borrow_status', ProductExportRequest::DA_MUON)
            ->where('per.return_date', '<', date('Y-m-d'))
            ->whereRaw('per_detail.base_exported_qty > per_detail.borrow_returned_qty')
            ->where('per.created_by', Auth::user()->id)
            ->select([
                'w.code as warehouse_code', 'w.name as warehouse_name',
                'per.return_date', 'per.borrow_date', 'per.created_by', 'per_detail.product_id', 'per_detail.product_name',
                'per_detail.code as product_code', 'per_detail.unit_name',
                \DB::raw('SUM(per_detail.base_exported_qty - per_detail.borrow_returned_qty) as remain_qty')
            ])
            ->groupBy(['per_detail.product_id', 'per.created_by'])
            ->pluck('per_detail.product_id')->toArray();

        $config_overdue_date_export_direct = Auth::user()->info->company->overdue_date_export_direct;
        $product_import_direct_details = ProductImportDirectDetail::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('employee_id', Auth::user()->id)
            ->where('qty', '>', 0)
            ->orderBy('created_at', 'ASC')
            ->get();
        $product_import_overdue_date = false;
        foreach ($product_import_direct_details as $detail) {
            $createdAt = Carbon::parse($detail->created_at);

            $newDate = $createdAt->addDays($config_overdue_date_export_direct);

            if ($newDate->isPast()) {
                $product_import_overdue_date = true;
                break;
            } else {
                $product_import_overdue_date = false;
            }
        }
        $block_routes_1 = [];
        $block_routes_2 = [];
        $block_routes_3 = [];
        $block_create_routes_1 = [];
        $block_create_routes_2 = [];
        $block_create_routes_3 = [];
        if (count($prepick_products) > 0) {
            foreach ($config_ids as $config_id) {
                $due_config = DueConfigs::where('id', $config_id)->where('group', 'Hàng giữ quá hạn')->first();
                if ($due_config && $due_config->name == 'Lập báo giá') {
                    $block_routes_1[] = 'firmQuotation.store';
                    $block_routes_1[] = 'firmQuotation.update';
                    $block_routes_1[] = 'WarrantyRepairServiceQuotations.store';
                    $block_routes_1[] = 'WarrantyRepairServiceQuotations.update';
                    $block_create_routes_1[] = 'firmQuotation.create';
                    $block_create_routes_1[] = 'WarrantyRepairServiceQuotations.create';
                }
                if ($due_config && $due_config->name == 'Lập hợp đồng') {
                    $block_routes_1[] = 'firmContract.store';
                    $block_routes_1[] = 'firmContract.update';
                    $block_routes_1[] = 'WarrantyRepairContracts.store';
                    $block_routes_1[] = 'WarrantyRepairContracts.update';
                    $block_create_routes_1[] = 'firmContract.create';
                    $block_create_routes_1[] = 'WarrantyRepairContracts.create';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu xuất hàng') {
                    $block_routes_1[] = 'productExportRequest.store';
                    $block_routes_1[] = 'productExportRequest.update';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu nhập hàng') {
                    $block_routes_1[] = 'productImportRequest.store';
                    $block_routes_1[] = 'productImportRequest.update';
                    $block_create_routes_1[] = 'productImportRequest.create';
                }
                if ($due_config && $due_config->name == 'Sửa hàng hóa') {
                    $block_routes_1[] = 'productUpdate';
                    $block_create_routes_1[] = 'productEdit';
                }
                if ($due_config && $due_config->name == 'Duyệt hàng tạm') {
                    $block_routes_1[] = 'tmpProductApprove';
                    $block_routes_1[] = 'tmpProductReject';
                    $block_create_routes_1[] = 'tmpProductEdit';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu xuất giữ') {
                    $block_routes_1[] = 'productPrepickRequest.store';
                    $block_routes_1[] = 'productPrepickRequest.update';
                    $block_create_routes_1[] = 'productPrepickRequest.create';
                }
            }
        }
        if (count($borrow_products) > 0) {
            foreach ($config_ids as $config_id) {
                $due_config = DueConfigs::where('id', $config_id)->where('group', 'Hàng mượn quá hạn')->first();
                if ($due_config && $due_config->name == 'Lập báo giá') {
                    $block_routes_2[] = 'firmQuotation.store';
                    $block_routes_2[] = 'firmQuotation.update';
                    $block_routes_2[] = 'WarrantyRepairServiceQuotations.store';
                    $block_routes_2[] = 'WarrantyRepairServiceQuotations.update';
                    $block_create_routes_2[] = 'firmQuotation.create';
                    $block_create_routes_2[] = 'WarrantyRepairServiceQuotations.create';
                }
                if ($due_config && $due_config->name == 'Lập hợp đồng') {
                    $block_routes_2[] = 'firmContract.store';
                    $block_routes_2[] = 'firmContract.update';
                    $block_routes_2[] = 'WarrantyRepairContracts.store';
                    $block_routes_2[] = 'WarrantyRepairContracts.update';
                    $block_create_routes_2[] = 'firmContract.create';
                    $block_create_routes_2[] = 'WarrantyRepairContracts.create';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu xuất hàng') {
                    $block_routes_2[] = 'productExportRequest.store';
                    $block_routes_2[] = 'productExportRequest.update';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu nhập hàng') {
                    $block_routes_2[] = 'productImportRequest.store';
                    $block_routes_2[] = 'productImportRequest.update';
                }
                if ($due_config && $due_config->name == 'Sửa hàng hóa') {
                    $block_routes_2[] = 'productUpdate';
                    $block_create_routes_2[] = 'productEdit';
                }
                if ($due_config && $due_config->name == 'Duyệt hàng tạm') {
                    $block_routes_2[] = 'tmpProductApprove';
                    $block_routes_2[] = 'tmpProductReject';
                    $block_create_routes_2[] = 'tmpProductEdit';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu xuất giữ') {
                    $block_routes_2[] = 'productPrepickRequest.store';
                    $block_routes_2[] = 'productPrepickRequest.update';
                    $block_create_routes_2[] = 'productPrepickRequest.create';
                }
                if ($due_config && $due_config->name == 'Gia hạn hàng giữ') {
                    $block_routes_2[] = 'prepickExtendRequest.store';
                    $block_routes_2[] = 'prepickExtendRequest.update';
                    $block_create_routes_2[] = 'prepickExtendRequest.create';
                }
                if ($due_config && $due_config->name == 'Điều chuyển hàng giữ') {
                    $block_routes_2[] = 'PrepickTransfer2.store';
                    $block_routes_2[] = 'PrepickTransfer2.update';
                    $block_create_routes_2[] = 'PrepickTransfer2.create';
                }
            }
        }
        if ($product_import_overdue_date) {
            foreach ($config_ids as $config_id) {
                $due_config = DueConfigs::where('id', $config_id)->where('group', 'Hàng nhập thẳng quá hạn')->first();
                if ($due_config && $due_config->name == 'Lập báo giá') {
                    $block_routes_3[] = 'firmQuotation.store';
                    $block_routes_3[] = 'firmQuotation.update';
                    $block_routes_3[] = 'WarrantyRepairServiceQuotations.store';
                    $block_routes_3[] = 'WarrantyRepairServiceQuotations.update';
                    $block_create_routes_3[] = 'firmQuotation.create';
                    $block_create_routes_3[] = 'WarrantyRepairServiceQuotations.create';
                }
                if ($due_config && $due_config->name == 'Lập hợp đồng') {
                    $block_routes_3[] = 'firmContract.store';
                    $block_routes_3[] = 'firmContract.update';
                    $block_routes_3[] = 'WarrantyRepairContracts.store';
                    $block_routes_3[] = 'WarrantyRepairContracts.update';
                    $block_create_routes_3[] = 'firmContract.create';
                    $block_create_routes_3[] = 'WarrantyRepairContracts.create';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu xuất hàng') {
                    $block_routes_3[] = 'productExportRequest.store';
                    $block_routes_3[] = 'productExportRequest.update';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu nhập hàng') {
                    $block_routes_3[] = 'productImportRequest.store';
                    $block_routes_3[] = 'productImportRequest.update';
                    $block_create_routes_3[] = 'productImportRequest.create';
                }
                if ($due_config && $due_config->name == 'Lập yêu cầu xuất giữ') {
                    $block_routes_3[] = 'productPrepickRequest.store';
                    $block_routes_3[] = 'productPrepickRequest.update';
                    $block_create_routes_3[] = 'productPrepickRequest.create';
                }
                if ($due_config && $due_config->name == 'Gia hạn hàng giữ') {
                    $block_routes_3[] = 'prepickExtendRequest.store';
                    $block_routes_3[] = 'prepickExtendRequest.update';
                    $block_create_routes_3[] = 'prepickExtendRequest.create';
                }
                if ($due_config && $due_config->name == 'Điều chuyển hàng giữ') {
                    $block_routes_3[] = 'PrepickTransfer2.store';
                    $block_routes_3[] = 'PrepickTransfer2.update';
                    $block_create_routes_3[] = 'PrepickTransfer2.create';
                }
                if ($due_config && $due_config->name == 'Sửa hàng hóa') {
                    $block_routes_3[] = 'productUpdate';
                    $block_create_routes_3[] = 'productEdit';
                }
                if ($due_config && $due_config->name == 'Duyệt hàng tạm') {
                    $block_routes_3[] = 'tmpProductApprove';
                    $block_routes_3[] = 'tmpProductReject';
                    $block_create_routes_3[] = 'tmpProductEdit';
                }
            }
        }
        if (in_array($request->route()->getName(), $block_routes_1)) {
            $message = "Có hàng giữ quá hạn!";
            if (($request->route()->getName() === 'productExportRequest.store' || $request->route()->getName() === 'productExportRequest.update')) {
                if ($request->products) {
                    $exist_product = true;
                    foreach ($request->products as $product) {
                        if (!in_array($product['product_id'], $prepick_products)) {
                            $exist_product = false;
                            break;
                        }
                    }
                }
                if ($exist_product || $request->is_export_direct) {
                    return $next($request);
                }
            }

            return $this->responseErrors($message);
        }
        if (in_array($request->route()->getName(), $block_routes_2)) {
            $message = "Có hàng mượn quá hạn!";
            if (($request->route()->getName() === 'productExportRequest.store' || $request->route()->getName() === 'productExportRequest.update')) {
                if ($request->products) {
                    $exist_product = true;
                    foreach ($request->products as $product) {
                        if (!in_array($product['product_id'], $prepick_products)) {
                            $exist_product = false;
                            break;
                        }
                    }
                }
                if ($exist_product || $request->is_export_direct) {
                    return $next($request);
                }
            }
            if (($request->route()->getName() === 'productImportRequest.store' || $request->route()->getName() === 'productImportRequest.update') && $request->type == ProductImportRequest::MUON_TRA_LAI) {
                return $next($request);
            }

            return $this->responseErrors($message);
        }
        if (in_array($request->route()->getName(), $block_routes_3)) {
            $message = "Có hàng nhập thẳng quá hạn!";
            if (($request->route()->getName() === 'productExportRequest.store' || $request->route()->getName() === 'productExportRequest.update') && $request->is_export_direct) {
                return $next($request);
            }

            return $this->responseErrors($message);
        }
        if (in_array($request->route()->getName(), $block_create_routes_1)) {
            $message = array(
                "message" => "Có hàng giữ quá hạn!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        if (in_array($request->route()->getName(), $block_create_routes_2)) {
            $message = array(
                "message" => "Có hàng mượn quá hạn!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        if (in_array($request->route()->getName(), $block_create_routes_3)) {
            $message = array(
                "message" => "Có hàng nhập thẳng quá hạn!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }

        return $next($request);
    }
}
