<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\AccountBankStoreRequest;
use App\Http\Requests\Accounting\AccountBankUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\Bank;
use App\Model\Accounting\BankBranch;
use App\Model\Accounting\SourceCapital;
use App\Model\Common\Company;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\DataTables;
use Validator;

class SourceCapitalController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.source_capitals';

    public function index()
    {
        return view($this->view . '.index');
    }

    public function searchData(Request $request)
    {
        $accountBanks = SourceCapital::searchByFilter($request)->orderBy('created_at', 'desc');

        return Datatables::of($accountBanks)
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> '.
                '<a href="'. route('sourceCapitals.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';

            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('updated_at', function ($object) {
                return Carbon::parse($object->updated_at)->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:source_capitals',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Tên nguồn vốn đã tồn tại',
            ]
        );

        $json = new \stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        try {
            SourceCapital::query()->create(['name' => $request->name]);

            return $this->responseSuccess();
        } catch (\Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:source_capitals,name,'.$id,

            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Tên nguồn vốn đã tồn tại',
            ]
        );

        $json = new \stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        try {
            $obj = SourceCapital::query()->findOrFail($id);
            $obj->name = $request->name;
            $obj->save();

            return $this->responseSuccess();
        } catch (\Exception $e) {
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        $obj = SourceCapital::query()->findOrFail($id);
        $obj->status = SourceCapital::STATUS_BLOCK;
        $obj->save();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('sourceCapitals.index')->with($message);
    }

}
