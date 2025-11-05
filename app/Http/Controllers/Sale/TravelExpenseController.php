<?php

namespace App\Http\Controllers\Sale;

use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use Response;
use App\Model\Common\DeliveryStartPoint;
use App\Model\Common\Drive;
use App\Model\Common\Road;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Http\Controllers\Controller;
use App\Model\Common\Company;
use App\Model\Sale\TravelExpense;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use App\Model\Accounting\Cost;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\TravelExpensesImport;
use App\ExcelExports\TravelExpenseList;

class TravelExpenseController extends Controller
{
  use ResponseTrait;
  protected $view = 'sale.travel_expenses';
  public function index()
    {
        $company_id = auth()->user()->info->company_id;
        $company = Company::find($company_id);
        $start_point_id = $company->delivery_start_point_id;
        $delivery_start_points = DeliveryStartPoint::query()->get();
        if(!$start_point_id) {
          $start_point = DeliveryStartPoint::query()->first();
          if($start_point) $start_point_id = $start_point->id;
        }
        return view($this->view.'.index', compact(['start_point_id', 'delivery_start_points']));
    }
  public function searchData(Request $request)
  {
      $roads = Road::getTravelExpense($request);

      $data = [
          'roads' => $roads,
          'draw' => $request->draw
      ];
      return $this->responseSuccess($data);

  }

  public function update(Request $request, $id)
    {
        $company_id = auth()->user()->info->company_id;
        $road_id = $id;
        $road = Road::find($road_id);
        $company = Company::find($company_id);
        DB::beginTransaction();
        try {
            $travel_expense = TravelExpense::where('road_id', '=', $road_id)
                                            ->where('company_id', '=', $company_id)->first();
            $company->delivery_start_point_id = $road->start_point_id;
            $company->save();
            if(!$travel_expense) {
                $travel_expense = new TravelExpense();
                $travel_expense->company_id = $company_id;
                $travel_expense->road_id = $road_id;
                $travel_expense->total_cost = $request->total_cost;
                $travel_expense->travel_cost = $request->travel_cost;
                $travel_expense->fuel_cost = $request->fuel_cost;
                $travel_expense->save();
            } else {
                $travel_expense->company_id = $company_id;
                $travel_expense->road_id = $road_id;
                $travel_expense->total_cost = $request->total_cost;
                $travel_expense->travel_cost = $request->travel_cost;
                $travel_expense->fuel_cost = $request->fuel_cost;
                $travel_expense->save();
            }
            DB::commit();
            return $this->responseSuccess($travel_expense, 'Cập nhật thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật thất bại!');
        }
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
			$import = new TravelExpensesImport($request->file('file'));
			Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount()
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

    public function exportExcel() {
        $company_id = auth()->user()->info->company_id;
        $company = Company::find($company_id);
        $data = Road::getAllTravelExpense($company);
        return (new TravelExpenseList)
            ->forData($data)
            ->download('Danh_muc_chi_phi_di_lai.xlsx');
    }

    public function calcCost(Request $request) {
        $company_id = auth()->user()->info->company_id;
        $company = Company::find($company_id);
        $start_point_id = $company->delivery_start_point_id;
        $province_id = $request->province_id;
        $district_id = $request->district_id;
        $ward_id = $request->ward_id;

        $cost = 0;
        $road = Road::where('province_id', '=', $province_id)
                    ->where('district_id', '=', $district_id)
                    ->where('ward_id', '=', $ward_id)
                    ->where('start_point_id', '=', $start_point_id)
                    ->first();
        if(!$road) {
            $road = Road::where('province_id', '=', $province_id)
                    ->where('district_id', '=', $district_id)
                    ->where('start_point_id', '=', $start_point_id)
                    ->first();
        }
        if($road) {
            $travel_expense = TravelExpense::where('road_id', '=', $road->id)
                                            ->where('company_id', '=', $company_id)->first();
            if($travel_expense) $cost = $travel_expense->total_cost;
        }
        $costObj = Cost::where('name', '=', 'Chi phí đi lại')->first();
        if($cost > 0 && $costObj) {
            $data= [
                'name'=> $costObj->name,
                'cost_id'=> $costObj->id,
                'value'=>$cost,
                'note'=>null
            ];
        } else {
            $data = [
                'name'=> $costObj->name,
                'cost_id'=> $costObj->id,
                'value'=>null,
                'note'=>null
            ];
        }
        return $this->responseSuccess($data, 'Thành công!');
    }
}