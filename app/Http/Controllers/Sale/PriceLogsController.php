<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use App\Model\Product\PriceLog;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class PriceLogsController extends Controller
{
    public function index() {
        return view('sale.price_logs.index');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $objects = PriceLog::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('date', function ($object) {
                return \Carbon\Carbon::parse($object->date)->format("d/m/Y");
            })
            ->editColumn('file', function ($object) {
                return '<a href="/price_logs/'.$object->file.'">'.$object->file.'</a>';
            })
            ->rawColumns(['file'])
            ->make(true);
    }
}
