<?php

namespace App\Http\Controllers\Common;

use App\Http\Requests\Common\RegulationRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\Common\Regulation;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use Validator;
use \stdClass;
use Response;
use Auth;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Http\Controllers\Controller;

class PartsController extends Controller
{
    use ResponseTrait;
    //Lấy danh sách bộ phận
    public function index()
    {
        $is_big_boss = Auth::user()->isRole('Tổng giám đốc');
        $departments = Department::where([
            'status' => 1,
            'company_id' => Auth::user()->info->company_id
        ])->select(['id', 'name', 'company_id'])->get();
        $companies = Company::where('status', '!=', 0)->select(['id', 'name'])->get();

        return view('common.parts.index', compact(['companies','departments', 'is_big_boss']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $parts = Part::searchByFilter($request);

        return Datatables::of($parts)
            ->addColumn('company_id', function ($part) {
                return $part->department->company ? $part->department->company->id : '';
            })
            ->editColumn('regulations', function ($part) {
                return '<a class="bg-primary status-span" href="'.route('partRegulations', $part->id).'">Quy chế tính hoa hồng ('.$part->regulations_count.')</a>';
            })
            ->addColumn('action', function ($part) {
                return '<a href="javascript:void(0)" title="Sửa bộ phận" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('partDelete', $part->id) .'" title="Xóa bộ phận" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->rawColumns(['name', 'action', 'regulations'])
            ->make(true);
    }

    // Hàm tạo mới 1 phòng ban
    public function store(Request $request)
    {
        $department_id = $request->department_id;
        $validate = Validator::make(
            $request->all(),
            [
                'department_id' => 'required|exists:departments,id',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('parts')->where(function ($query) use ($request) {
                        return $query->where('department_id', $request->department_id);
                    })
                ],
                'telephone' => [
                    'nullable',
                    'string',
                    'max:20'
                ],
                'diff_part_lead_percent' => 'nullable|numeric|min:0|max:100',
				'commission_part_lead_percent' => 'nullable|numeric|min:0|max:100',
				'method_calculate_accounting_commission' => 'required',
				'part_lead_id' => 'required',
            ],
            [
                'name.required' => 'Tên bộ phận bắt buộc phải nhập',
                'name.unique' => 'Tên bộ phận đã tồn tại trên hệ thống',
                'name.max' => 'Tên bộ phận chỉ nhập tối đa 255 ký tự',
                'department_id.required' => 'Chưa chọn phòng ban',
                'department_id.exists' => 'Không tồn tại trên hệ thống',
                'telephone.max' => 'Nhập tối đa 20 ký tự',
                'month_part_lead_percent.required' => 'Bắt buộc phải nhập',
                'month_part_lead_percent.min' => 'Không hợp lệ',
                'month_part_lead_percent.max' => 'Không hợp lệ',
                'month_part_lead_percent.numeric' => 'Không hợp lệ',
                'part_year_reward_percent.required' => 'Bắt buộc phải nhập',
                'part_year_reward_percent.min' => 'Không hợp lệ',
                'part_year_reward_percent.max' => 'Không hợp lệ',
                'part_year_reward_percent.numeric' => 'Không hợp lệ',
                'method_calculate_accounting_commission.required' => 'Bắt buộc phải nhập',
                'part_lead_id.required' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo bộ phận thất bại!";
            return Response::json($json);
        }

        $part = new Part();

        $part->name = $request->name;
        $part->department_id = $request->department_id;
        $part->telephone = $request->telephone;
        $part->description = $request->description;
        $part->diff_part_lead_percent = $request->diff_part_lead_percent ?? 0;
		$part->commission_part_lead_percent = $request->commission_part_lead_percent ?? 0;
		$part->method_calculate_accounting_commission = $request->method_calculate_accounting_commission;
		$part->part_lead_id = $request->part_lead_id;
        $part->status = 1;
        $part->save();

        $json->success = true;
        $json->message = "Tạo bộ phận thành công!";

        return Response::json($json);
    }

    //    Hàm Update sửa bộ phận
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'department_id' => 'required|exists:departments,id',
                'name' => [
                    'required',
                    'max:255',
                    Rule::unique('parts')->where(function ($query) use ($request) {
                        return $query->where('department_id', $request->department_id);
                    })->ignore($id)
                ],
                'telephone' => [
                    'nullable',
                    'string',
                    'max:20'
                ],
                'diff_part_lead_percent' => 'nullable|numeric|min:0|max:100',
				'commission_part_lead_percent' => 'nullable|numeric|min:0|max:100',
				'method_calculate_accounting_commission' => 'required',
                'part_lead_id' => 'required',
            ],
            [
                'department_id.required' => 'Chưa chọn phòng ban',
                'department_id.exists' => 'Không tồn tại trên hệ thống',
                'name.required' => 'Tên bộ phận bắt buộc phải nhập',
                'name.unique' => 'Tên bộ phận đã tồn tại trên hệ thống 1',
                'name.max' => 'Tên bộ phận chỉ nhập tối đa 255 ký tự',
                'telephone.max' => 'Nhập tối đa 20 ký tự',
                'month_part_lead_percent.required' => 'Bắt buộc phải nhập',
                'month_part_lead_percent.min' => 'Không hợp lệ',
                'month_part_lead_percent.max' => 'Không hợp lệ',
                'month_part_lead_percent.numeric' => 'Không hợp lệ',
                'part_year_reward_percent.required' => 'Bắt buộc phải nhập',
                'part_year_reward_percent.min' => 'Không hợp lệ',
                'part_year_reward_percent.max' => 'Không hợp lệ',
                'part_year_reward_percent.numeric' => 'Không hợp lệ',
                'method_calculate_accounting_commission.required' => 'Bắt buộc phải nhập',
                'part_lead_id.required' => 'Bắt buộc phải nhập'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa bộ phận thất bại!";
            return Response::json($json);
        }

        $part = Part::findOrFail($id);

        $part->department_id = $request->department_id;
        $part->name = $request->name;
        $part->telephone = $request->telephone;
        $part->description = $request->description;
        $part->diff_part_lead_percent = $request->diff_part_lead_percent ?? 0;
		$part->commission_part_lead_percent = $request->commission_part_lead_percent ?? 0;
		$part->method_calculate_accounting_commission = $request->method_calculate_accounting_commission ?? 0;
		$part->part_lead_id = $request->part_lead_id ?? 0;
        $part->status = $request->status;
        $part->save();

        $json->success = true;
        $json->message = "Cập nhật bộ phận thành công!";

        return Response::json($json);
    }

    //    Hàm xóa phòng ban
    public function delete($id)
    {
        $part = Part::liqui($id);

        $part->status = 0;
        $part->save();

        $message = array(
            "message" => "Xóa bộ phận thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('partsIndex')->with($message);
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(Part::all()))->download('parts.xlsx', function ($part) {
            return [
                'ID' => $part->id,
                'Tên phòng ban' => $part->department->name,
                'Tên bộ phận' => $part->name,
                'Trạng thái' => $part->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(Part::all()))->download('parts.csv', function ($part) {
            return [
                'ID' => $part->id,
                'Tên phòng ban' => $part->department->name,
                'Tên bộ phận' => $part->name,
                'Trạng thái' => $part->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $parts = Part::all();
        $pdf = PDF::loadView('common.parts.pdf', compact('parts'));
        return $pdf->download('parts.pdf');
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function regulations($id)
    {
        $part = Part::query()->findOrFail($id);
        $regulations = $part->getRegulations();
        $company = Auth::user()->info->company;
        return view('common.parts.regulations', compact(['part', 'regulations', 'company']));
    }

    /**
     * @param $id
     * @param RegulationRequest $request
     * @return JsonResponse
     */
    public function storeRegulation($id, RegulationRequest $request)
    {
        $part = Part::query()->findOrFail($id);
        $data = $request->only([
            'condition_type',
            'condition_sale_type',
            'condition_compare_operator',
            'condition_compare_type',
            'condition_compare_value_start',
            'condition_compare_value_end_operator',
            'condition_compare_value_end',
            'change_approver',
            'month_percent',
            'month_type',
            'after_commission_percent',
            'after_commission_type',
            'conditions_commissions',
            'department_percent',
            'part_percent',
            'employee_percent',
            'department_support_percent'
        ]);
        $data['change_approver'] = isset($data['change_approver']) && ($data['change_approver'] == "true" || $data['change_approver'] == 1);
        $data['conditions_commissions'] = isset($data['conditions_commissions']) ? json_encode($data['conditions_commissions']) : null;
        $regulation = new Regulation();
        $regulation->fill($data);
        $regulation->objectable_id = $part->id;
        $regulation->objectable_type = Part::class;
        $regulation->save();
        $regulation->syncProductTypes($request->get('product_types', []));
        return $this->responseSuccess($part->getRegulations());
    }

    /**
     * @param $id
     * @param $regulationId
     * @param RegulationRequest $request
     * @return JsonResponse
     */
    public function updateRegulation($id, $regulationId, RegulationRequest $request)
    {
        $part = Part::query()->findOrFail($id);
        $data = $request->only([
            'condition_type',
            'condition_sale_type',
            'condition_compare_operator',
            'condition_compare_type',
            'condition_compare_value_start',
            'condition_compare_value_end_operator',
            'condition_compare_value_end',
            'change_approver',
            'month_percent',
            'month_type',
            'after_commission_percent',
            'after_commission_type',
            'conditions_commissions',
            'department_percent',
            'part_percent',
            'employee_percent',
            'department_support_percent'
        ]);
        $data['change_approver'] = isset($data['change_approver']) && ($data['change_approver'] == "true" || $data['change_approver'] == 1);
        $data['conditions_commissions'] = isset($data['conditions_commissions']) ? json_encode($data['conditions_commissions']) : null;
        $regulation = Regulation::query()->findOrFail($regulationId);
        $regulation->fill($data);
        $regulation->save();
        $regulation->syncProductTypes($request->get('product_types', []));
        return $this->responseSuccess($part->getRegulations());
    }

    /**
     * @param $id
     * @param $regulationId
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Exception
     */
    public function deleteRegulation($id, $regulationId)
    {
        $part = Part::query()->findOrFail($id);
        $regulation = Regulation::query()->findOrFail($regulationId);
        $regulation->productTypes()->delete();
        $regulation->delete();
        $message = array(
            "message" => "Xóa quy chế thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('partRegulations', $part->id)->with($message);
    }

    public function conditionQuarterBonus(Request $request, $id) {
        $part = Part::query()->findOrFail($id);
        $part->conditions_quarter_bonus = $request->conditions_quarter_bonus;
        $part->save();
        return $this->responseSuccess();
    }
}
