<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\CostDebt;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use \stdClass;
use Yajra\DataTables\DataTables;
use \Carbon\Carbon;

class CostDebtsController extends Controller
{
    use ResponseTrait;

    public function index() {
        return view('accounting.cost_debts.index');
    }

    public function searchData(Request $request)
	{
		$works = CostDebt::searchByFilter($request);

        return Datatables::of($works)
            ->editColumn('status-html', function ($cost_debt) {
                if ($cost_debt->status == 1) {
                    return '<lable class="badge badge-primary">Hoạt động</lable>';
                } else {
                    return '<lable class="badge badge-danger">Khóa</lable>';
                }
            })
            ->editColumn('created_at', function ($cost_debt) {
                return Carbon::parse($cost_debt->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($cost_debt) {
                if($cost_debt->employee_create){
                    return $cost_debt->employee_create->fullname;
                }
            })
            ->editColumn('updated_by', function ($cost_debt) {
                if($cost_debt->employee_update){
                    return $cost_debt->employee_update->fullname;
                }
            })
            ->editColumn('created_at', function ($cost_debt) {
                return Carbon::parse($cost_debt->created_at)->format('d/m/Y');
            })
            ->editColumn('updated_at', function ($cost_debt) {
                return Carbon::parse($cost_debt->updated_at)->format('d/m/Y');
            })
            ->addColumn('action', function ($cost_debt) use ($request) {
                $result = '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                if ($cost_debt->canDelete()) {
                    $result .= '<a href="' . route('cost_debts.delete', $cost_debt->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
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
                'code' => 'required|unique:cost_debts,code',
                'name' => 'required',
            ],
            [
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Mã phí đã tồn tại',
                'name.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phí thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $cost_debt = new CostDebt();
            $cost_debt->code = $request->code;
            $cost_debt->name = $request->name;
            $cost_debt->note = $request->note;
            $cost_debt->status = $request->status;
            $cost_debt->save();

            DB::commit();

            return $this->responseSuccess($cost_debt, 'Tạo phí thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $validate = Validator::make(
            $request->all(),
            [
                'code' => 'required|unique:cost_debts,code,'.$id.',id',
                'name' => 'required',
            ],
            [
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Mã phí đã tồn tại',
                'name.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật phí thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $cost_debt = CostDebt::query()->where('id', $id)->first();
            $cost_debt->code = $request->code;
            $cost_debt->name = $request->name;
            $cost_debt->note = $request->note;
            if ($request->status == 2 && $cost_debt->canDelete()) {
                $cost_debt->status = $request->status;
            }
            $cost_debt->save();

            DB::commit();
            return $this->responseSuccess('', 'Cập nhật phí thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete(Request $request, $id)
    {
        $cost_debt = CostDebt::query()->where('id', $id)->first();
        if ($cost_debt->canDelete()) {
            $cost_debt->delete();
            return redirect()->route('cost_debts.index')->with([
                "message" => "Xóa phí thành công!",
                "alert-type" => "success"
            ]);
        }
        return redirect()->route('cost_debts.index')->with([
            "message" => "Xóa phí thất bại!",
            "alert-type" => "error"
        ]);
    }

}
