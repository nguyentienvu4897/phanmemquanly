<?php

namespace App\Http\Controllers;

use App\Http\Traits\ResponseTrait;
use App\Jobs\ReRunSupportAccounting;
use App\Jobs\ReRunWrSupportAccounting;
use App\Jobs\ReServiceAccounting;
use App\Jobs\ReWrServiceAccounting;
use App\Jobs\RunExportProduct;
use App\Jobs\RunImportProduct;
use App\Jobs\RunSetlementContract;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RunSupportAccountingController extends Controller
{

    use ResponseTrait;

    /**
     * @return Application|Factory|View
     */
    public function form()
    {
        return view('form_run_support_accounting');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws Exception
     */
    public function run(Request $request)
    {
        DB::beginTransaction();
        try {
            // if ($request->wr_support_accounting != 'true' && !$request->get('employees')) {
            //     return $this->responseErrors('Chưa chọn nhân viên để chạy lại');
            // }
            if($request->employees) {
                $employee_ids = array_column($request->employees, "id");
            }

            $contractable_code = $request->get('contractable_code');
            $product_export_code = $request->get('product_export_code');
            if ($request->wr_service_accounting == 'true' || $request->support_accounting == 'true') {

            } else {
                if (!$contractable_code && !$product_export_code) {
                    return $this->responseErrors('Thiếu thông tin!');
                }
            }


            if ($request->wr_support_accounting == 'true') {
                ReRunWrSupportAccounting::dispatch(Auth::user(), $contractable_code);
            } else if ($request->support_accounting == 'true') {
                ReRunSupportAccounting::dispatch(Auth::user(), $contractable_code, $request->re_cal_all == 'true');
            } else if ($request->settlement_contract == 'true') {
                RunSetlementContract::dispatch(Auth::user(), $contractable_code);
            } else if ($request->wr_service_accounting == 'true') {
                ReWrServiceAccounting::dispatch(Auth::user(), $request->get('code'));
            } else if ($request->service_accounting == 'true') {
                ReServiceAccounting::dispatch(Auth::user(), $employee_ids, $contractable_code);
            } else if ($request->export_product == 'true') {
                if ($product_export_code) {
                    RunExportProduct::dispatch(Auth::user(), $request->employees, $contractable_code, $product_export_code);
                }
            } else if ($request->import_product == 'true') {
                if ($product_export_code) {
                    RunImportProduct::dispatch(Auth::user(), $request->employees, $contractable_code, $product_export_code);
                }
            }

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            dd($e);
            DB::rollBack();
            return $this->responseErrors($e);
        }
    }


}
