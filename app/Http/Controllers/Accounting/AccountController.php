<?php

namespace App\Http\Controllers\Accounting;

use App\ExcelExports\ListAccountRoot;
use App\ExcelImports\AccountImport;
use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\AccountStoreRequest;
use App\Http\Requests\Accounting\CustomerDeptStoreRequest;
use App\Http\Requests\Accounting\CustomerDeptUpdateRequest;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountHistory;
use App\Model\Accounting\AccountVersion;
use App\Model\Accounting\CustomerDept;
use App\Model\Accounting\TypeAccount;
use App\Model\Common\ReportTemplate;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use stdClass;
use Response;
use Validator;
use Maatwebsite\Excel\Facades\Excel;

class AccountController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        return view('accounting.accounts.index');
    }

    public function searchData(Request $request)
    {
        $objects = Account::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('level_1', function ($object) {
                return $object->level == 1 ? '<b>'.$object->identify_number.'</b>' : '';
            })
            ->editColumn('level_2', function ($object) {
                return $object->level == 2 ? $object->identify_number : '';
            })
            ->editColumn('level_3', function ($object) {
                return $object->level == 3 ? $object->identify_number : '';
            })
            ->editColumn('type', function ($object) {
                return $object->type_account ? $object->type_account->name : '';
            })
            ->editColumn('name', function ($object) {
                return $object->level == 1 ? '<b>'.$object->name.'</b>' : $object->name;
            })
            ->editColumn('is_account_follow_dept', function ($object) {
                return $object->is_account_follow_dept ? '<span class="text-primary"><i class="fa fa-check"></i></span>' : '';
            })
            ->editColumn('debt', function ($object) {
                return $object->debt > 0 ? formatCurrency($object->debt) : '';
            })
            ->editColumn('debt_have', function ($object) {
                return $object->debt < 0 ? formatCurrency(abs($object->debt)) : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, Account::STATUSES);
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? Carbon::parse($object->created_at)->format('d/m/Y') : '';
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at ? Carbon::parse($object->updated_at)->format('d/m/Y') : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->created_by ? $object->employee_create->fullname : '';
            })
            ->editColumn('updated_by', function ($object) {
                return $object->updated_by ? $object->employee_update->fullname : '';
            })
           ->addColumn('action', function ($object) use ($request) {
                $result = '';
                if ($object->canEdit()) {
                    $result .= '<a href="'.route('account.edit', $object->id).'" title="Sửa" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ';
                }
                if ($object->canLock()) {
                    $result .= '<a href="' . route('account.lock', $object->id) . '" title="Khóa" class="btn btn-mini btn-danger confirm"><i class="fa fa-lock"></i></a>';
                }
                if ($object->canDelete()) {
                    $result .= '<a href="' . route('account.delete', $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                }
                if ($object->canUnlock()) {
                    $result .= '<a href="' . route('account.unlock', $object->id) . '" title="Mở khóa" class="btn btn-mini btn-success confirm"><i class="fa fa-unlock"></i></a>';
                }
                $result .= '<a href="' . route('account.history', $object->id) . '" title="Xem lịch sử chỉnh sửa" class="btn btn-mini btn-success"><i class="fa fa-history"></i></a>';
               return $result;
           })
            ->addIndexColumn()
            ->rawColumns(['level_1', 'name', 'is_account_follow_dept', 'action', 'status'])
            ->make(true);
    }

    public function create () {
        return view('accounting.accounts.create');
    }

    public function store(AccountStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $object = new Account();
            $object->fill($request->all());
            $object->root = $this->getRootOrder(trim($request['identify_number']));
            $object->save();
            DB::commit();
            return $this->responseSuccess([], 'Thêm thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm thất bại!');
        }

    }

    public function edit ($id) {
        $object = Account::find($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        return view('accounting.accounts.edit', compact(['object']));
    }

    public function update(AccountStoreRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            /** @var Account $object */
            $object = Account::query()->findOrFail($id);
            $version = AccountVersion::create([
                'time' => Carbon::now(),
                'account_id' => $id,
                'data'=> json_encode($object),
                'created_by' => auth()->user()->id
            ]);

            $request_data = $request->all();
            $request_keys = array_keys($request->all());
            foreach ($request_keys as $key) {
                if ($object[$key] != $request_data[$key]) {
                    $object->createHistories($version->id, $key, $object[$key], $request_data[$key], 'update');
                }
            }

            $object->fill($request->all());
            $object->root = $this->getRootOrder(trim($request['identify_number']));
            $object->save();

            DB::commit();
            return $this->responseSuccess([], 'Cập nhật thành công!');
        } catch (\Exception $e) {
            dd($e);
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật thất bại!');
        }


    }

    public function lock($id)
    {
        $object = Account::findOrFail($id);
        if (!$object->canLock()) {
            return redirect()->route('account.index')->with([
                "message" => "Không có quyền!",
                "alert-type" => "warning"
            ]);
        }
        $object->status = 2;
        $object->save();

        return redirect()->route('account.index')->with([
            "message" => "Khóa thành công!",
            "alert-type" => "success"
        ]);
    }

    public function unlock($id)
    {
        $object = Account::findOrFail($id);
        if (!$object->canUnlock()) {
            return redirect()->route('account.index')->with([
                "message" => "Không có quyền!",
                "alert-type" => "warning"
            ]);
        }
        $object->status = 1;
        $object->save();

        return redirect()->route('account.index')->with([
            "message" => "Mở khóa thành công!",
            "alert-type" => "success"
        ]);
    }

    public function delete($id)
    {
        $object = Account::findOrFail($id);
        if (!$object->canDelete()) {
            return redirect()->route('account.index')->with([
                "message" => "Không có quyền!",
                "alert-type" => "warning"
            ]);
        }
        $object->delete();

        return redirect()->route('account.index')->with([
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        ]);
    }


    public function export(Request $request)
    {
        $collections = Account::searchByFilter($request)->get();
        $data['CHI_TIET'] = Account::getTableList($collections);
        $data['HEADER'] = auth()->user()->info->company->header;
        $data['TITLE'] = 'Danh sách tài khoản gốc';
        $data['COLSPAN'] = 12;

        return (new ListAccountRoot())
            ->forData($data)
            ->download('tai_khoan_goc.xlsx');
    }

    // In danh sách
    public function print(Request $request) {
        $data = Account::searchByFilter($request)->get();
        $result['CHI_TIET'] = Account::getTableList($data);
        $result['HEADER'] = auth()->user()->info->company->header;

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_TAI_KHOAN);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function getRootOrder($str_number)
    {
        $before = substr($str_number, 0, 3);
        $after = substr($str_number, 3, 5);
        return floatval($before.'.'.$after);
    }

    public function history($id)
    {
        $versions = AccountVersion::where('account_versions.account_id', $id)
            ->select(['id', 'created_at as time', 'account_id', 'created_by'])
            ->with([
                'histories' => function ($q) use ($id) {
                    $q->where('account_id', $id);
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
        return view('accounting.accounts.history',  compact(['versions']));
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
			$import = new AccountImport;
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
