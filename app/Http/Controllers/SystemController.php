<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\ListBillAccounting;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;

use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class SystemController extends Controller
{

    use ResponseTrait;

    /**
     * @return Application|Factory|View
     */
    public function listBillAccounting()
    {
        return view('systems.list_bill_accounting');
    }

    public function listBillSearchData(Request $request)
    {
        $objects = ListBillAccounting::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('type', function ($object) {
                $obj = array_find_el(ListBillAccounting::TYPES, function($el) use ($object) {
                    return $el['id'] == $object->type;
                });
                if (!$obj) return '';
                return $obj['name'];
            })
            ->editColumn('accounting', function ($object) {
                return $object->accounting ? '<span class="text-primary"><i class="fa fa-check"></i></span>' : '';
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? Carbon::parse($object->created_at)->format('d/m/Y') : '';
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at ? Carbon::parse($object->updated_at)->format('d/m/Y') : '';
            })
            ->addIndexColumn()
            ->rawColumns(['accounting'])
            ->make(true);
    }



}
