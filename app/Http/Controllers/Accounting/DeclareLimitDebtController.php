<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Requests\Accounting\DeclareDeptUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\DeclareLimitDebt;
use App\Model\Common\Company;
use App\Model\Sale\Customer;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class DeclareLimitDebtController extends Controller
{
    use ResponseTrait;

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        $company_id = auth()->user()->info->company_id;
        $companies = Company::query();
            if (auth()->user()->can('Quản lý khai báo hạn mức công nợ khách hàng') && !auth()->user()->can('Xem khai báo hạn mức công nợ khách hàng')) {
                $companies->where('id', $company_id);
            }
        $companies = $companies->get();
        return view('accounting.declare-limit-debt.index', compact('companies'));
    }

    public function searchData(Request $request)
    {
        $customers = Customer::getDeclareLimitDebt($request);

        $data = [
            'customers' => $customers,
            'draw' => $request->draw
        ];
        return $this->responseSuccess($data);

    }



    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            DeclareLimitDebt::query()->where('customer_id', $id)->delete();
            foreach ($request->declare_limit_debt as $item) {
                DeclareLimitDebt::create([
                    'customer_id' =>  $id,
                    'company_id' => $item['company_id'],
                    'type_calculate_interest' => $item['type_calculate_interest'] ?? null,
                    'limit_debt_interest' => $item['limit_debt_interest'] ?? null,
                    'limit_debt_export' => $item['limit_debt_export'] ?? null
                ]);
            }
            DB::commit();
            return $this->responseSuccess([], 'Cập nhật thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật thất bại!');
        }
    }

}
