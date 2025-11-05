<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\BankBranchStoreRequest;
use App\Http\Requests\Accounting\BankBranchUpdateRequest;
use App\Http\Requests\Accounting\BankStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Bank;
use App\Model\Accounting\Bank as ThisModel;
use App\Model\Accounting\BankBranch;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\DataTables;

class BankController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.banks';

    public function index()
    {
        $provinces = Province::query()->get();
        return view($this->view . '.index', compact('provinces'));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request)->latest('created_at');

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('banks.delete',
                        $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addColumn('branch', function ($object) {
                return '<button class="btn btn-info btn-sm btn-branch" type="button">
                        ' . $object->branch()->count() . '
                </button>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['action', 'branch'])
            ->addIndexColumn()
            ->make(true);
    }


    public function store(BankStoreRequest $request)
    {
        try {
            $data = $request->only(['name', 'code', 'international_business_name', 'business_address']);

            /** @var Bank $bank */
            $bank = new ThisModel();
            $bank->newQuery()->create($data);

            return $this->responseSuccess();
        } catch (\Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function edit($id)
    {
        $bank = ThisModel::query()->with('branch')->findOrFail($id);
        return view($this->view . '.edit', compact('bank'));
    }

    public function update(BankStoreRequest $request, $id)
    {
        try {
            $data = $request->only(['name', 'code', 'international_business_name', 'business_address']);

            /** @var Bank $bank */
            $bank = ThisModel::query()->findOrFail($id);
            $bank->fill($data)->save();

            return $this->responseSuccess();
        } catch (\Exception $e) {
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
        return redirect()->route('banks.index')->with($message);
    }

    public function branchSearchData(Request $request)
    {
        $branches = BankBranch::searchByFilter($request)->orderBy('created_at', 'DESC');

        return Datatables::of($branches)
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="javascript:void(0)" title="Xóa" class="btn btn-mini btn-danger delete-branch" data-branchid="'.$object->id.'"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->addColumn('province', function ($object) {
                return $object->province_id ? Province::query()->find($object->province_id)->name : '';
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getBranch(Request $request)
    {
        $json = new \stdClass();
        $json->success = true;
        $branches = BankBranch::query()->where('bank_id', $request->bank_id)->get();
        $json->data = $branches;

        return Response::json($json);
    }

    public function addBranch(BankBranchStoreRequest $request)
    {
        BankBranch::query()->create([
            'name' => $request->name,
            'province_id' => $request->province_id,
            'bank_id' => $request->bank_id
        ]);

        return $this->responseSuccess();
    }

    public function editBranch(BankBranchUpdateRequest $request, $id)
    {
        $branch = BankBranch::query()->findOrFail($id);
        $branch->name = $request->name;
        $branch->province_id = $request->province_id;
        $branch->save();

        return $this->responseSuccess();
    }

    public function deleteBranch($id)
    {
        BankBranch::query()->findOrFail($id)->delete();

        $json = new \stdClass();
        $json->success = true;

        return Response::json($json);
    }

}
