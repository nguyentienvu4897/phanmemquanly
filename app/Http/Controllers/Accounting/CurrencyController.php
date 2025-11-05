<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Requests\CurrencyStoreRequest;
use App\Http\Requests\CurrencyUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Currency;
use App\Model\Accounting\Currency as ThisModel;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CurrencyController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.currencies';

    public function index()
    {
        return view($this->view . '.index');
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('currencies.delete',
                        $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('status', function ($object) {
                if($object->status == ThisModel::STATUS_ACTIVE) {
                    return 'Hoạt động';
                } else {
                    return 'Khóa';
                }
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('exchange_rate', function ($object) {
                return number_format($object->exchange_rate,2);
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view($this->view . '.create');
    }

    public function edit($id)
    {
        $object = ThisModel::findOrFail($id);
        return view($this->view . '.edit', compact(['object']));
    }

    public function store(CurrencyStoreRequest $request)
    {
        try {
            $data = $request->only(['name', 'code', 'other_name', 'exchange_rate', 'status']);

            /** @var Currency $currency */
            $currency = new ThisModel();
            $currency->newQuery()->create($data);

            return $this->responseSuccess();
        } catch (Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(CurrencyUpdateRequest $request, $id)
    {
        try {
            $data = $request->only(['name', 'code', 'other_name', 'exchange_rate', 'status']);

             /** @var Currency $currency */
            $currency = ThisModel::findOrFail($id);
            $currency->fill($data)->save();

            return $this->responseSuccess();
        } catch (Exception $e) {
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        ThisModel::destroy($id);

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('currencies.index')->with($message);
    }


}
