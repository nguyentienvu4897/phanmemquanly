<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\Http\Controllers\Controller;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SupportAccounting;
use App\Services\Sale\PrintSupportAccountingService;
use App\Services\Sale\SupportAccountingService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class SupportAccountingController extends Controller
{

    protected $view = 'sale.support_accounting';
    protected $route = 'supportAccounting';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        return view($this->view . '.index');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = SupportAccounting::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('contractable', function ($object) {
                if ($object->contractable) {
                    if ($object->contractable_type === ServiceContract::class) {
                        $url = route('serviceContract.show', $object->contractable_id);
                        return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                    } elseif ($object->contractable_type === ProjectQuotation::class) {
                        $url = route('ProjectQuotation.show', $object->contractable_id);
                        return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                    } else {
                        return $object->contractable->link;
                    }
                } else {
                    return "";
                }
            })
            ->editColumn('export', function ($object) {
                if ($object->product_export) {
                    $url = route('productExport.show', $object->product_export_id);
                    return '<div><a href="' . $url . '"  target="_blank">' . $object->product_export->code . '</a></div>';
                } elseif ($object->borrow_sell) {
                    $url = route('borrowSell.show', $object->borrow_sell_id);
                    return '<div><a href="' . $url . '"  target="_blank">' . $object->borrow_sell->code . '</a></div>';
                } else {
                    return "";
                }
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('employee', function ($object) {
                return $object->contractable ? $object->contractable->employee_create->fullname : '';
            })
            ->addColumn('customer', function ($object) {
                return $object->contractable ? $object->contractable->customer->code . ' - ' . $object->contractable->customer->fullname : '';
            })
            ->addColumn('action', function ($object) {
                return '<a target="_blank" href="' . route('supportAccounting.show',
                        ['id' => $object->id]) . '" class="btn btn-primary btn-sm">Xem HTHT</a>';
            })
            ->rawColumns(['export', 'contractable', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $accounting = SupportAccounting::query()->find($id);
        $template = (new PrintSupportAccountingService($accounting))->getPrintTemplate();
        return view('print', compact('template'));
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function preview(Request $request, $id)
    {
        $is_preview = true;

        if ($request->type == 'contract') {
            $contract = Contract::query()->findOrFail($id);
            if ($contract->type == Contract::HOP_DONG_NGUYEN_TAC) {
                $contract_type = RuleContract::class;
            } else {
                $contract_type = Contract::class;
            }
        } elseif ($request->type == 'service_contract') {
            $contract = ServiceContract::query()->findOrFail($id);
            $contract_type = ServiceContract::class;
        } else {
            abort(404);
        }

        $data = SupportAccountingService::getAccountingInfo($contract, $contract_type);
        return view('sale.support_accounting.preview', compact(['contract', 'data', 'is_preview']));
    }
}
