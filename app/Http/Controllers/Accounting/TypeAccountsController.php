<?php

namespace App\Http\Controllers\Accounting;

use App\ExcelExports\ListTypeAccount;
use App\ExcelImports\TypeAccountImport;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\TypeAccount;
use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Accounting\AccountVersion;
use App\Model\Accounting\TypeAccountVersion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use \stdClass;
use Yajra\DataTables\DataTables;
use \Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class TypeAccountsController extends Controller
{
    use ResponseTrait;

    public function index() {
        return view('accounting.type_accounts.index');
    }

    public function searchData(Request $request)
	{
		$works = TypeAccount::searchByFilter($request);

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
                    $result .= '<a href="' . route('type_accounts.delete', $cost_debt->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                }
                $result .= '<a href="' . route('type_accounts.history', $cost_debt->id) . '" title="Xem lịch sử chỉnh sửa" class="btn btn-mini btn-success"><i class="fa fa-history"></i></a>';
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
                'code' => 'required|unique:type_accounts,code',
                'name' => 'required',
            ],
            [
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Mã loại tài khoản đã tồn tại',
                'name.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo loại tài khoản thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $cost_debt = new TypeAccount();
            $cost_debt->code = $request->code;
            $cost_debt->name = $request->name;
            $cost_debt->note = $request->note;
            $cost_debt->status = $request->status;
            $cost_debt->save();

            DB::commit();

            return $this->responseSuccess($cost_debt, 'Tạo loại tài khoản thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $validate = Validator::make(
            $request->all(),
            [
                'code' => 'required|unique:type_accounts,code,'.$id.',id',
                'name' => 'required',
            ],
            [
                'code.required' => 'Bắt buộc phải nhập',
                'code.unique' => 'Mã loại tài khoản đã tồn tại',
                'name.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật loại tài khoản thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $cost_debt = TypeAccount::query()->where('id', $id)->first();

            $version = TypeAccountVersion::create([
                'time' => Carbon::now(),
                'type_account_id' => $id,
                'data'=> json_encode($cost_debt),
                'created_by' => auth()->user()->id
            ]);

            $request_data = $request->all();
            $request_keys = array_keys($request->all());
            foreach ($request_keys as $key) {
                if ($cost_debt[$key] != $request_data[$key]) {
                    $cost_debt->createHistories($version->id, $key, $cost_debt[$key], $request_data[$key], 'update');
                }
            }

            $cost_debt->code = $request->code;
            $cost_debt->name = $request->name;
            $cost_debt->note = $request->note;
            if ($request->status == 2 && $cost_debt->canDelete()) {
                $cost_debt->status = $request->status;
            }
            $cost_debt->save();


            DB::commit();
            return $this->responseSuccess('', 'Cập nhật loại tài khoản thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete(Request $request, $id)
    {
        $cost_debt = TypeAccount::query()->where('id', $id)->first();
        if ($cost_debt->canDelete()) {
            $cost_debt->delete();
            return redirect()->route('type_accounts.index')->with([
                "message" => "Xóa loại tài khoản thành công!",
                "alert-type" => "success"
            ]);
        }
        return redirect()->route('type_accounts.index')->with([
            "message" => "Xóa loại tài khoản thất bại!",
            "alert-type" => "error"
        ]);
    }

    public function history($id)
    {
        $versions = TypeAccountVersion::where('type_account_versions.type_account_id', $id)
            ->select(['id', 'created_at as time', 'type_account_id', 'created_by'])
            ->with([
                'histories' => function ($q) use ($id) {
                    $q->where('type_account_id', $id);
                },
                'user' => function($q) {
                    $q->with([
                        'info' => function($q1) {
                            $q1->select(['id', 'fullname', 'image']);
                        }
                    ])->select(['id', 'employee_info_id', 'image']);
                }
            ])
            ->orderBy('id', 'DESC')
            ->get();

        $versions = $versions->map(function ($item, $key) {
           $item->idx = $key;
           return $item;
        });
        return view('accounting.type_accounts.history',  compact(['versions']));
    }

    public function export(Request $request)
    {
        $collections = TypeAccount::searchByFilter($request)->get();

        return (new ListTypeAccount())
            ->forData($collections)
            ->download('loai_tai_khoan.xlsx');
    }

     // Import Excel
	public function importExcel(Request $request) {
		$validate = Validator::make(
			$request->all(),
			[
                'file' => 'required|file|mimes:xlsx,xls',
			],
			[
				'file.required' => 'Không được để trống',
				'file.file' => 'Không hợp lệ',
				'file.mimes' => 'Không hợp lệ',
			]
		);

		$json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
			$import = new TypeAccountImport;
			Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
                'invalid_rows' => $import->getInvalidRow(),
            ];
            $json->message = "Import thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
	}



}
