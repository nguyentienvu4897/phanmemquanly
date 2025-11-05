<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\DebtReminder;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class DebtRemindersController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.debt_reminders';
    protected $route = 'debtReminders';

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        return view($this->view . '.index', compact([]));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $reminders = DebtReminder::searchByFilter($request);

        return Datatables::of($reminders)
            ->editColumn('code', function ($object) {
                return $object->code;
            })
            ->editColumn('customer', function ($object) {
                return $object->customer->code .' - '.$object->customer->fullname;
            })
            ->editColumn('contract_id', function ($object) {
                return '<a href="' . route('contractShow',
                        $object->contract->id) . '" target="_blank" title="Xem chi tiết">' . $object->contract->code . '</a>';
            })
            ->editColumn('process_payment', function ($object) {
                return $object->process_payment ? ("Đợt " . $object->process_payment->index . ' - ' . truncate_number($object->process_payment->percent) . '%'): '';
            })
            ->editColumn('product_export', function ($object) {
                return $object->product_export ? ('<a href="' . route('productExport.show',
                        $object->product_export->id) . '" target="_blank" title="Xem chi tiết">' . $object->product_export->code . '</a>') : '';
            })
            ->editColumn('dept_value', function ($object) {
                return formatCurrency($object->dept_value);
            })
            ->rawColumns(['code', 'contract_id', 'dept_value', 'product_export'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return JsonResponse
     */
    public function list() {
        $rsl = DebtReminder::getListOfCurrentUser();
        return $this->responseSuccess($rsl);
    }
}
