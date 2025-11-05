<?php

namespace App\Datatables\Sale;

use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\SettlementContract;
use App\Services\Sale\Firm\Settlement\FirmSettlementContractService;
use App\Services\Sale\WarrantyRepair\Settlement\WrSettlementContractService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class SettlementContractDatatable
{
    protected $route = 'settlementContract';

    public function dataTable($request)
    {
        $objects = SettlementContract::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route(
                        $this->route . '.show',
                        $object->id
                    ) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('contract_code', function ($object) {
                return $object->contractable ? $object->contractable->link : '';
            })
            ->editColumn('product_export_code', function ($object) {
                if ($object->product_export_code) {
                    return '<a target="_blank" href="'.route('productExport.show', $object->product_export_id).'">'.$object->product_export_code.'</a>' . ' (<a target="_blank" href="'.route('productExportRequest.show', $object->product_export_request_id).'">'.$object->product_export_request_code.'</a>)';
                } elseif ($object->borrow_sell_code) {
                    return '<a target="_blank" href="'.route('borrowSell.show', $object->borrow_sell_id).'">'.$object->borrow_sell_code.'</a>' . ' (<a target="_blank" href="'.route('borrowSellRequest.show', $object->borrow_sell_request_id).'">'.$object->borrow_sell_request_code.'</a>)';
                } else {
                    return '-';
                }
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code . ' - ' . $object->employee_create->fullname;
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? $object->approved_time->format("d/m/Y - H:i") : '';
            })
            ->editColumn('date_accounting', function ($object) {
                return $object->date_accounting ? Carbon::parse($object->date_accounting)->format("d/m/Y") : '';
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('commission_sale', function ($object) {
                if (!$object->commission_sale) {
                    if ($object->contractable_type === FirmContract::class) {
                        list($status, $rsl) = FirmSettlementContractService::getDataForSettlementContract($object->contractable_id,
                            $object->calculate_interest);
                    } else if ($object->contractable_type === WrServiceContract::class) {
                        list($status, $rsl) = WrSettlementContractService::getDataForSettlementContract($object->contractable_id,
                            $object->calculate_interest);
                    }

                    return formatCurrency($rsl['settlement_info']['commission_sale'] ?? '');
                }
                return formatCurrency($object->commission_sale);
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, SettlementContract::STATUSES);
            })
            ->addColumn('customer', function ($object) {
                return $object->contractable ? $object->contractable->customer->code . ' - ' . $object->contractable->customer->fullname : '';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route(
                            $this->route . '.edit',
                            $object->id
                        ) . '" title="Chỉnh sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }
                if ($object->canDelete()) {
                    $result = $result . ' <a href="' . route(
                            $this->route . '.delete',
                            $object->id
                        ) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'contract_code', 'status', 'action', 'product_export_code'])
            ->addIndexColumn()
            ->make(true);
    }
}
