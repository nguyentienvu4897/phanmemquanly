<?php

namespace App\Http\Controllers\Accounting;

use App\Employee;
use App\Model\Accounting\CompanyCost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use App\Model\Accounting\Cost;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Model\Common\Company;
use App\Http\Controllers\Controller;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Quotation\FirmQuotationCost;
use Illuminate\Support\Facades\Log;

class CostsController extends Controller
{
    public function index()
    {
        return view('accounting.costs.index', compact([]));
    }

    public function searchData(Request $request)
    {
        $employee = Auth::user()->info;
        $objects = Cost::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('created_by', function ($object) {
                return $object->employee->fullname;
            })
            ->editColumn('discount', function ($object) use ($employee) {
                /** @var CompanyCost $company_cost */
                // $company_cost = CompanyCost::query()->where(['company_id' => $employee->company_id, 'cost_id' => $object->id])->first();
                // return $company_cost ? $company_cost->discount : '';
                return $object->discount;
            })
            ->addColumn('action', function ($object) {
                $result = '';
                if($object->canEdit()) {
                    $result = '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                }
                if ($object->canDelete()) {
                    $result .= '<a href="'. route('cost.delete', $object->id) .'" title="Khóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                }
                return $result;
            })
            ->addIndexColumn()
            ->rawColumns(['name', 'action'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $kind_of = $request->kind_of;
        $type_rule = '';
        $rate_value_capital_rule = '';
        if ($kind_of == 1) {
            $type_rule = 'required|in:1,2,3,4,5,6,7,8';
        }else {
            $rate_value_capital_rule = 'required|numeric|min:0';
        }

        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('costs')->where(function ($query) use ($request) {
                        return $query->where('type', $request->type);
                    }),
                ],
                'type' => $type_rule,
                'discount' => 'nullable|numeric|min:0',
                'kind_of' => 'required|in:1,2',
                'rate_value_capital' => $rate_value_capital_rule,
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'type.required' => 'Bắt buộc phải chọn',
                'kind_of.required' => 'Bắt buộc phải chọn',
                'kind_of.in' => 'Không đúng định dạng',
                'rate_value_capital.required' => 'Bắt buộc phải nhập',
                'rate_value_capital.numeric' => 'Phải là số',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thêm chi phí thất bại!";
            return Response::json($json);
        }

        $employee = Auth::user()->info;

        DB::beginTransaction();
        try {
            $object = new Cost();
            $object->name = $request->name;
            $object->en_name = $request->en_name;
            $object->type = $request->kind_of == 1 ? $request->type : null;
            $object->kind_of = $request->kind_of;
            $object->rate_value_capital = $object->kind_of == 2 ? $request->rate_value_capital : null;
            $object->revenue_calculation = $object->kind_of == 2 ? ($request->revenue_calculation ? 1 : 0) : null;
            $object->status = 1;
            $object->save();
            if ($request->discount && $object->kind_of == 2) {
                $company_cost = new CompanyCost();
                $company_cost->company_id = $employee->company_id;
                $company_cost->cost_id = $object->id;
                $company_cost->discount = $request->discount;
                $company_cost->save();
            }

            DB::commit();

            $json->success = true;
            $json->message = "Thêm chi phí thành công!";

            return Response::json($json);
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();

            $json->errors =  $e->getMessage();
            $json->message = "Thêm chi phí thất bại!";

            return Response::json($json);
        }

    }

    public function update(Request $request, $id)
    {
        $kind_of = $request->kind_of;
        $type_rule = '';
        $rate_value_capital_rule = '';
        if ($kind_of == 1) {
            $type_rule = 'required|in:1,2,3,4,5,6,7,8';
        } else {
            $rate_value_capital_rule = 'required|numeric|min:0';
        }
        $validate = Validator::make(
            $request->all(),
            [
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('costs')->where(function ($query) use ($request) {
                        return $query->where('type', $request->type);
                    })->ignore($id),
                ],
                'status' => 'required|in:0,1',
                'type' => $type_rule,
                'discount' => 'nullable|numeric|min:0',
                'kind_of' => 'required|in:1,2',
                'rate_value_capital' => $rate_value_capital_rule,
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'type.required' => 'Bắt buộc phải chọn',
                'kind_of.required' => 'Bắt buộc phải chọn',
                'kind_of.in' => 'Không đúng định dạng',
                'rate_value_capital.required' => 'Bắt buộc phải nhập',
                'rate_value_capital.numeric' => 'Phải là số',
            ]
        );


        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa chi phí thất bại!";
            return Response::json($json);
        }
        $employee = Auth::user()->info;
        $object = Cost::query()->findOrFail($id);
        if(!$object->canEdit()) {
            $json->success = false;
            $json->errors = [];
            $json->message = "Không thể sửa";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            /** @var Cost $object */
            $object = Cost::query()->findOrFail($id);
            $object->name = $request->name;
            $object->en_name = $request->en_name;
            $object->type = $request->kind_of == 1 ? $request->type : null;
            $object->status = $request->status;
            $object->kind_of = $request->kind_of;
            $object->rate_value_capital = $request->kind_of == 2 ? $request->rate_value_capital : null;
            $object->revenue_calculation = $request->kind_of == 2 ? ($request->revenue_calculation == "true" ? 1 : 0) : null;
            $object->save();
            if ($request->discount && $request->kind_of == 2) {
                $company_cost = CompanyCost::query()->where(['company_id' => $employee->company_id, 'cost_id' => $object->id])->first();
                if (!$company_cost) {
                    $company_cost = new CompanyCost();
                }

                $company_cost->company_id = $employee->company_id;
                $company_cost->cost_id = $object->id;
                $company_cost->discount = $request->discount;
                $company_cost->save();
            } else {
                CompanyCost::query()->where(['company_id' => $employee->company_id, 'cost_id' => $object->id])->delete();
            }

            DB::commit();

            $json->success = true;
            $json->message = "Cập nhật chi phí thành công!";

            return Response::json($json);

         } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();

            $json->errors =  $e->getMessage();
            $json->message = "Thêm chi phí thất bại!";

            return Response::json($json);
        }


    }

    //    Hàm xóa chi phí
    public function delete($id)
    {
        $object = Cost::findOrFail($id);

        if ($object->canDelete()) {
            $exist_quotation = FirmQuotationCost::where('cost_id', $id)->exists();
            $exist_contract = FirmContractCost::where('cost_id', $id)->exists();
            if ($exist_quotation || $exist_contract) {
                $object->status = 0;
                $object->save();
                $message = array(
                    "message" => "Khóa chi phí thành công!",
                    "alert-type" => "success"
                );
            } else {
                $object->delete();
                $message = array(
                    "message" => "Xóa chi phí thành công!",
                    "alert-type" => "success"
                );
            }

        } else {
			$message = array(
                "message" => "Không thể khóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->back()->with($message);
    }

    public function getData(Request $request, $id) {
        $cost = Cost::findOrFail($id);
        $json = new stdclass();
        $json->success = true;
        $json->data = $cost;

        return Response::json($json);
    }

}
