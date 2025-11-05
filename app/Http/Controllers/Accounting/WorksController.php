<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use \stdClass;
use Yajra\DataTables\DataTables;
use \Carbon\Carbon;

class WorksController extends Controller
{
    use ResponseTrait;

    public function index() {
        return view('accounting.works.index');
    }

    public function searchData(Request $request)
	{
		$works = Work::searchByFilter($request);

        return Datatables::of($works)
            ->editColumn('status-html', function ($work) {
                if ($work->status == 1) {
                    return '<lable class="badge badge-primary">Hoạt động</lable>';
                } else {
                    return '<lable class="badge badge-danger">Khóa</lable>';
                }
            })
            ->editColumn('created_at', function ($work) {
                return Carbon::parse($work->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($work) {
                if($work->employee_create){
                    return $work->employee_create->fullname;
                }
            })
            ->editColumn('updated_by', function ($work) {
                if($work->employee_update){
                    return $work->employee_update->fullname;
                }
            })
            ->editColumn('created_at', function ($work) {
                return $work->created_at ? Carbon::parse($work->created_at)->format('d/m/Y') : '';
            })
            ->editColumn('updated_at', function ($work) {
                return $work->updated_at ? Carbon::parse($work->updated_at)->format('d/m/Y') : '';
            })
            ->addColumn('action', function ($work) use ($request) {
                $result = '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                if ($work->canDelete()) {
                    $result .= '<a href="' . route('works.delete', $work->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                }
                return $result;
            })
            ->rawColumns(['code', 'action', 'status-html'])
            ->addIndexColumn()
            ->make(true);
	}

    public function store(Request $request) {
        $validate = Validator::make(
            $request->all(),
            [
                'code' => 'required|unique:works,code',
                'name' => 'required',
            ],
            [
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Mã vụ việc đã tồn tại',
                'name.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo vụ việc thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $work = new Work();
            $work->code = $request->code;
            $work->name = $request->name;
            $work->note = $request->note;
            $work->status = $request->status;
            $work->save();

            DB::commit();

            return $this->responseSuccess($work, 'Tạo vụ việc thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $validate = Validator::make(
            $request->all(),
            [
                'code' => 'required|unique:works,code,'.$id.',id',
                'name' => 'required',
            ],
            [
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Mã vụ việc đã tồn tại',
                'name.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật vụ việc thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $work = Work::query()->where('id', $id)->first();
            $work->code = $request->code;
            $work->name = $request->name;
            $work->note = $request->note;
            if ($request->status == 2 && $work->canDelete()) {
                $work->status = $request->status;
            }
            $work->save();

            DB::commit();
            return $this->responseSuccess('', 'Cập nhật vụ việc thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function delete(Request $request, $id)
    {
        $work = Work::query()->where('id', $id)->first();
        if ($work->canDelete()) {
            $work->delete();
            return redirect()->route('works.index')->with([
                "message" => "Xóa vụ việc thành công!",
                "alert-type" => "success"
            ]);
        }
        return redirect()->route('works.index')->with([
            "message" => "Xóa vụ việc thất bại!",
            "alert-type" => "error"
        ]);
    }

    public function checkHasAccounting($id) {
        $work = Work::query()->where('id', $id)->first();
        $account_detail = AccountDetail::query()->where('work_id', $work->id)->first();
        $check = true;

        if($account_detail) {
            $check = false;
        }

        return $this->responseSuccess($check);
    }
}
