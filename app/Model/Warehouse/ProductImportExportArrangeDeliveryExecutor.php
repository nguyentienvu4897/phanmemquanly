<?php

namespace App\Model\Warehouse;

use App\Model\Accounting\AccountDetail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProductImportExportArrangeDeliveryExecutor extends Model
{
    public static function searchReportArrangeGoodByEmployeeSearchData($request) {
        $data = ProductImportExportArrangeDeliveryExecutor::query()
            ->from('product_import_export_arrange_delivery_executors as pi_a_e')
            ->leftJoin('employees as e', 'e.id', 'pi_a_e.employee_id')
            ->leftJoin('employee_infos as ei', 'ei.id', 'e.employee_info_id');

        if(auth()->user()->can('Xem báo cáo bốc xếp theo tổng công ty')) {
        } else if (auth()->user()->can('Xem báo cáo bốc xếp theo công ty')) {
            $data = $data->where('ei.company_id', auth()->user()->info->company_id);
        } else {
            $data = $data->where('e.id', auth()->user()->id);
        }

        if ($request->startDate && $request->endDate) {
            $data = $data->where('pi_a_e.created_at', '>=', $request->startDate)
                ->where('pi_a_e.created_at', '<=', addDay($request->endDate));
        }

        if ($request->employee_id) {
            $data = $data->where('pi_a_e.employee_id', $request->employee_id);
        }

        if ($request->company_id) {
            $data = $data->where('ei.company_id', $request->company_id);
        }

        $data = $data->select(['pi_a_e.employee_id', 'pi_a_e.employee_name',
            DB::raw('SUM(employee_price) as total_employee_price')])
            ->groupBy('pi_a_e.employee_id');

        return $data;
    }

    public static function searchReportArrangeGoodDetailByEmployeeSearchData($request) {

        $product_export_ids = DB::table('product_import_export_arrange_deliveries as pi_a_e')
            ->select('parent_id')->where('type_name', 'export')->pluck('parent_id')->toArray();

        $product_import_ids = DB::table('product_import_export_arrange_deliveries as pi_a_e')
            ->select('parent_id')->where('type_name', 'import')->pluck('parent_id')->toArray();

        $account_detail_ids_p_export = DB::table('account_details')
            ->whereIn('invoiceable_type', [ProductExport::class ])
            ->whereIn('invoiceable_id', $product_export_ids)
            ->select('id', 'invoiceable_date_accounting', 'invoiceable_id');

        $account_detail_ids_p_import = DB::table('account_details')
            ->whereIn('invoiceable_type', [ProductImport::class ])
            ->whereIn('invoiceable_id', $product_import_ids)
            ->select('id', 'invoiceable_date_accounting', 'invoiceable_id');

        $data = ProductImportExportArrangeDeliveryExecutor::query()
            ->select(['pi_a_e.employee_name', 'pi_a_e.employee_price', 'pi_a.type_name', 'pi_a.weight', 'pi_a.arrange_type_name', 'pi_a.arrange_type',
                'acc_export.invoiceable_date_accounting as invoiceable_date_accounting_p_export',
                'acc_import.invoiceable_date_accounting as invoiceable_date_accounting_p_import',
                DB::raw('(CASE WHEN pi_a.type_name = "export" THEN p_ep.code ELSE p_ip.code END) as code'),
                DB::raw('(CASE WHEN pi_a.type_name = "export" THEN p_ep.id ELSE p_ip.id END) as code_id'),
                DB::raw('(CASE WHEN pi_a.type_name = "export" THEN p_ep.created_at ELSE p_ip.created_at END) as date_arrange'),
                DB::raw('(CASE WHEN pi_a.type_name = "export" THEN w_ex.code ELSE w_ip.code END) as parent_code'),
                DB::raw('(CASE WHEN pi_a.type_name = "export" THEN w_ex.id ELSE w_ip.id END) as parent_code_id'),
            ])
            ->from('product_import_export_arrange_delivery_executors as pi_a_e')
            ->leftJoin('product_import_export_arrange_deliveries as pi_a', 'pi_a.id', 'pi_a_e.product_import_export_arrange_delivery_id')
            ->leftJoin('product_exports as p_ep', function ($join) {
                $join->on('pi_a.parent_id', '=', 'p_ep.id')
                    ->where('pi_a.type_name', 'export');
            })
            ->leftJoin('product_imports as p_ip', function ($join) {
                $join->on('pi_a.parent_id', '=', 'p_ip.id')
                    ->where('pi_a.type_name', 'import');
            })

//            ->leftJoin('account_details as acc', function ($join) {
//                $join->on(function ($q) {
//                    $q->on('acc.invoiceable_id', '=', 'p_ep.id')
//                        ->where('acc.invoiceable_type', ProductExport::class);
//                })->orOn(function ($q) {
//                    $q->on('acc.invoiceable_id', '=', 'p_ip.id')
//                        ->where('acc.invoiceable_type', ProductImport::class);
//                });
//            })

            ->leftJoinSub($account_detail_ids_p_export, 'acc_export', function ($join) {
                $join->on('acc_export.invoiceable_id', '=', 'p_ep.id');
            })
            ->leftJoinSub($account_detail_ids_p_import, 'acc_import', function ($join) {
                $join->on('acc_import.invoiceable_id', '=', 'p_ip.id');
            })

            ->leftJoin('warehouse_exports as w_ex', 'w_ex.id', 'p_ep.warehouse_export_id')
            ->leftJoin('warehouse_imports as w_ip', 'w_ip.id', 'p_ip.warehouse_import_id')
            ->leftJoin('employees as e', 'e.id', 'pi_a_e.employee_id')
            ->leftJoin('employee_infos as ei', 'ei.id', 'e.employee_info_id')
            ->distinct();


        if(auth()->user()->can('Xem báo cáo bốc xếp theo tổng công ty')) {
        } else if (auth()->user()->can('Xem báo cáo bốc xếp theo công ty')) {
            $data = $data->where('ei.company_id', auth()->user()->info->company_id);
        } else {
            $data = $data->where('e.id', auth()->user()->id);
        }

        if ($request->startDate && $request->endDate) {
            $data = $data->where(function ($q) use ($request) {
                $q->where(function ($q) use ($request) {
                    $q->where('acc_export.invoiceable_date_accounting', '>=', $request->startDate)
                        ->where('acc_export.invoiceable_date_accounting', '<=',addDay($request->endDate) );
                })->orWhere(function ($q) use ($request) {
                    $q->where('acc_import.invoiceable_date_accounting', '>=', $request->startDate)
                        ->where('acc_import.invoiceable_date_accounting', '<=',addDay($request->endDate) );
                });
            });
        }

        if ($request->employee_id) {
            $data = $data->where('pi_a_e.employee_id', $request->employee_id);
        }

        if ($request->company_id) {
            $data = $data->where('ei.company_id', $request->company_id);
        }

        if ($request->arrange_types) {
            $data = $data->whereIn('pi_a.arrange_type', $request->arrange_types);

        }

        if ($request->warehouse_export_id) {
            $data = $data->where('w_ex.id', $request->warehouse_export_id);
        }

        if ($request->warehouse_import_id) {
            $data = $data->where('w_ip.id', $request->warehouse_import_id);
        }

        if ($request->product_import_id) {
            $data = $data->where('p_ip.id', $request->product_import_id);
        }

        if ($request->product_export_id) {
            $data = $data->where('p_ep.id', $request->product_export_id);
        }

        return $data;
    }

}
