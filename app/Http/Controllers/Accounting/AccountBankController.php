<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\AccountBankStoreRequest;
use App\Http\Requests\Accounting\AccountBankUpdateRequest;
use App\Http\Requests\Accounting\BankBranchStoreRequest;
use App\Http\Requests\Accounting\BankBranchUpdateRequest;
use App\Http\Requests\Accounting\BankStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\Bank;
use App\Model\Accounting\BankBranch;
use App\Model\Common\Company;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\DataTables;

class AccountBankController extends Controller
{
    use ResponseTrait;

    protected $view = 'accounting.account_banks';

    public function index()
    {
        if (!Auth::user()->can('Quản lý danh mục tài khoản ngân hàng')) {
            return view('not_found');
        }

        $banks = Bank::query()->get();
        $bankBranches = BankBranch::query()->get();

        return view($this->view . '.index', compact('banks', 'bankBranches'));
    }

    public function searchData(Request $request)
    {
        $accountBanks = CompanyAccount::searchByFilter($request)->orderBy('created_at', 'desc');

        return Datatables::of($accountBanks)
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('currency', function ($object) {
                return $object->currency->name ?? null;
            })
            ->addColumn('statues', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">hoạt động</span>';
                } else if ($object->status == 0) {
                    return '<span class="bg-danger status-span">khóa</span>';
                }
            })
            ->rawColumns(['action', 'statues'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(AccountBankStoreRequest $request)
    {
        try {
            $data = $request->only(['bank_id', 'bank_branch_id', 'account_name', 'account_number', 'status', 'currency_id']);

            $data['bank_id'] = (int)$data['bank_id'];
            $data['bank_branch_id'] = (int)$data['bank_branch_id'];
            $data['bank_name'] = Bank::query()->find($data['bank_id'])->name;
            $data['bank_branch'] = BankBranch::query()->find($data['bank_branch_id'])->name;
            $data['company_id'] = auth()->user()->info->company_id;

            CompanyAccount::query()->create($data);

            return $this->responseSuccess();
        } catch (\Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(AccountBankUpdateRequest $request, $id)
    {
        try {
            $data = $request->only(['bank_id', 'bank_branch_id', 'account_name', 'account_number', 'status', 'currency_id']);

            $data['bank_id'] = (int)$data['bank_id'];
            $data['bank_branch_id'] = (int)$data['bank_branch_id'];
            $data['bank_name'] = Bank::query()->find($data['bank_id'])->name;
            $data['bank_branch'] = BankBranch::query()->find($data['bank_branch_id'])->name;
            $data['company_id'] = auth()->user()->info->company_id;

            $account = CompanyAccount::query()->findOrFail($id);
            $account->fill($data)->save();

            return $this->responseSuccess();
        } catch (\Exception $e) {
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

}
