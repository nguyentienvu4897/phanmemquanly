<?php

namespace App\Http\Controllers\Order;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Assign\AssignEmployeeBrand;
use App\Model\Assign\AssignEmployeeManufacture;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentBallot;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentBrand;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentManufacture;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Services\AssignDepartmentBrand\AssignDepartmentBrandReportService;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\ExcelExports\AssignDepartmentBrandReportServiceExcel;
use App\Jobs\AssignDepartmentBrandReportServiceJob;
use App\Model\Common\ReportTemplate;
use Illuminate\Pagination\LengthAwarePaginator;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use Yajra\DataTables\DataTables;

class AssignDepartmentBrandController extends Controller
{
    use ResponseTrait;
    public function index(Request $request) {
        $type = $request->type ?: 'index';

        return view('assign_department_brand.index', compact('type'));
    }

    public function searchData(Request $request)
    {
        $objects = AssignDepartmentBallot::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('assign-department-brand.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('department_id', function ($object) {
                return $object->employee_create->info->department->name;
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code .' - '. $object->employee_create->fullname;
            })
            ->editColumn('approved_by', function ($object) {
                return $object->approved ? $object->approved->info->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y') : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, AssignDepartmentBallot::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="' . route('assign-department-brand.show', $object->id) . '" title="Xem" class="dropdown-item" target="_blank"><i class="fa fa-angle-right"></i> Xem</a>';

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('assign-department-brand.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('assign-department-brand.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('assign-department-brand.approve', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'contractable', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        if(auth()->user()->can('Tạo phiếu phân công phòng phụ trách thương hiệu hãng sản xuất')) {
            return view('assign_department_brand.create');
        }

        return view('not_found');
    }


    public function store(Request $request)
    {
        $json = new stdClass();
        $rule = [];

        $totalRecords = count($request->brands);

        if($totalRecords > 200) {
            $json->success = false;
            $json->message = "Số lượng thương hiệu gửi lên không được vượt quá 200";
            return Response::json($json);
        }

        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 2) {
            $rule =  [
                'brands' => 'required|array|min:1',
                'brands.*.brand_id' => 'required|exists:brands,id',
                'brands.*.manufactures' => 'required|array|min:1',
                'brands.*.manufactures.*.manufactures_id' => 'required|exists:manufactures,id',
                'brands.*.manufactures.*.brand_department_id' => 'required|exists:departments,id',
                'brands.*.manufactures.*.buy_department_id' => 'required|exists:departments,id',
            ];
        }


        if(@$request->brands) {
            $this->validationDepartmentDuplicate($request->brands, $rule);
            $this->validationBrandDuplicate($request->brands, $rule);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'brands.required' => 'Bắt buộc phải chọn',
                'brands.*.brand_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.manufactures_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.brand_department_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.buy_department_id.required' => 'Bắt buộc phải chọn',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $userLogged = auth()->user();

            $assignDepartmentBallot = new AssignDepartmentBallot();
            $assignDepartmentBallot->note = $request->note;
            $assignDepartmentBallot->status = $request->status;
            $assignDepartmentBallot->company_id = $userLogged->info->company_id;
            $assignDepartmentBallot->department_id = $userLogged->info->department_id;
            $assignDepartmentBallot->part_id = $userLogged->info->part_id;

            $assignDepartmentBallot->save();

            $assignDepartmentBallot->generateCode();

            if($request->brands) {
                $manufactureCollect = DB::table('manufactures')->select(['id', 'name'])->pluck('name', 'id');
                $departmentCollect = DB::table('departments')->select(['id', 'name'])->pluck('name', 'id');
                $brandsCollect = DB::table('brands')->select(['id', 'name'])->pluck('name', 'id');

                $assignDepartmentBallot->syncBrands($request->brands, $brandsCollect, $manufactureCollect, $departmentCollect);
            }

            if($request->status == AssignDepartmentBallot::CHO_DUYET) {
                // gửi thông báo có phiếu cần duyệt
                $content = "Bạn có một phiếu phân công phòng phụ trách thương hiệu cần duyệt từ " . auth()->user()->fullname;
                $url = route("assign-department-brand.approve", $assignDepartmentBallot->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu phân công phòng phụ trách thương hiệu hãng sản xuất', $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($assignDepartmentBallot);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    public function show($id) {
        $object = AssignDepartmentBallot::query()->with(['employee_create.info', 'brands.manufactures'])->find($id);

        return view('assign_department_brand.show', compact('object'));
    }

    public function edit($id) {
        $object = AssignDepartmentBallot::query()->with(['brands.manufactures'])->find($id);

        if(! $object->canEdit()) {
            return view('not_found');
        }

        return view('assign_department_brand.edit', compact('object'));
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $rule = [];

        $totalRecords = count($request->brands);

        if($totalRecords > 200) {
            $json->success = false;
            $json->message = "Số lượng thương hiệu gửi lên không được vượt quá 200";
            return Response::json($json);
        }

        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 2) {
            $rule =  [
                'brands' => 'required|array|min:1',
                'brands.*.brand_id' => 'required|exists:brands,id',
                'brands.*.manufactures' => 'required|array|min:1',
                'brands.*.manufactures.*.manufactures_id' => 'required|exists:manufactures,id',
                'brands.*.manufactures.*.brand_department_id' => 'required|exists:departments,id',
                'brands.*.manufactures.*.buy_department_id' => 'required|exists:departments,id',
            ];
        }

        if(@$request->brands) {
            $this->validationDepartmentDuplicate($request->brands, $rule, $id);
            $this->validationBrandDuplicate($request->brands, $rule);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'brands.required' => 'Bắt buộc phải chọn',
                'brands.*.brand_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.manufactures_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.brand_department_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.buy_department_id.required' => 'Bắt buộc phải chọn',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $userLogged = auth()->user();

            $assignDepartmentBallot = AssignDepartmentBallot::query()->find($id);
            $assignDepartmentBallot->note = $request->note;
            $assignDepartmentBallot->status = $request->status;
            $assignDepartmentBallot->company_id = $userLogged->info->company_id;
            $assignDepartmentBallot->department_id = $userLogged->info->department_id;
            $assignDepartmentBallot->part_id = $userLogged->info->part_id;

            $assignDepartmentBallot->save();

            if($request->brands) {
                $manufactureCollect = DB::table('manufactures')->select(['id', 'name'])->pluck('name', 'id');
                $departmentCollect = DB::table('departments')->select(['id', 'name'])->pluck('name', 'id');
                $brandsCollect = DB::table('brands')->select(['id', 'name'])->pluck('name', 'id');

                $assignDepartmentBallot->syncBrands($request->brands, $brandsCollect, $manufactureCollect, $departmentCollect);
            }

            if($request->status == AssignDepartmentBallot::CHO_DUYET) {
                // gửi thông báo có phiếu cần duyệt
                $content = "Bạn có một phiếu phân công phòng phụ trách thương hiệu cần duyệt từ " . auth()->user()->fullname;
                $url = route("assign-department-brand.approve", $assignDepartmentBallot->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu phân công phòng phụ trách thương hiệu hãng sản xuất', $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($assignDepartmentBallot);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }

    }

    public function delete($id)
    {
        $object = AssignDepartmentBallot::query()->find($id);

        if (! $object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa phiếu này!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        foreach ($object->brands as $brandOrigin) {
            $brandOrigin->manufactures()->delete();
        }

        $object->brands()->delete();

        $object->delete();

        $message = array(
            "message" => "Xóa phiếu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('assign-department-brand.index')->with($message);
    }
    public function approve(Request $request, $id) {
        $object = AssignDepartmentBallot::query()->with(['brands.manufactures'])->find($id);

        if(! $object->canApprove()) {
            return view('not_found');
        }

        return view('assign_department_brand.approve', compact('object'));
    }

    public function submitApprove(Request $request, $id) {
        $json = new stdClass();

        $totalRecords = count($request->brands);

        if($totalRecords > 200) {
            $json->success = false;
            $json->message = "Số lượng thương hiệu gửi lên không được vượt quá 200";
            return Response::json($json);
        }


        $rule =  [
            'brands' => 'required|array|min:1',
            'brands.*.brand_id' => 'required|exists:brands,id',
            'brands.*.manufactures' => 'required|array|min:1',
            'brands.*.manufactures.*.manufactures_id' => 'required|exists:manufactures,id',
            'brands.*.manufactures.*.brand_department_id' => 'required|exists:departments,id',
            'brands.*.manufactures.*.buy_department_id' => 'required|exists:departments,id',
        ];

        if(@$request->brands) {
            $this->validationDepartmentDuplicate($request->brands, $rule, $id);
            $this->validationBrandDuplicate($request->brands, $rule);
        }

        if($request->status == AssignDepartmentBallot::KHONG_DUYET) {
            $rule['approver_comment'] = 'required';
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'brands.required' => 'Bắt buộc phải chọn',
                'brands.*.brand_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.manufactures_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.brand_department_id.required' => 'Bắt buộc phải chọn',
                'brands.*.manufactures.*.buy_department_id.required' => 'Bắt buộc phải chọn',
            ]
        );


        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $assignDepartmentBallot = AssignDepartmentBallot::query()->find($id);
            $assignDepartmentBallot->note = $request->note;
            $assignDepartmentBallot->status = $request->status;
            $assignDepartmentBallot->approver_comment = $request->approver_comment;
            $assignDepartmentBallot->approved_time = Carbon::now();
            $assignDepartmentBallot->approved_by = auth()->id();

            $assignDepartmentBallot->save();

            if($request->brands) {
                $manufactureCollect = DB::table('manufactures')->select(['id', 'name'])->pluck('name', 'id');
                $departmentCollect = DB::table('departments')->select(['id', 'name'])->pluck('name', 'id');
                $brandsCollect = DB::table('brands')->select(['id', 'name'])->pluck('name', 'id');

                $assignDepartmentBallot->syncBrands($request->brands, $brandsCollect, $manufactureCollect, $departmentCollect);
            }

            if($request->status == AssignDepartmentBallot::DA_DUYET) {

                // khi duyệt phiếu, lưu thông tin ngày bắt đầu phụ trách
                // lưu thông tin ngày kết thúc phụ trách của bản ghi thương hiệu, hãng sản xuất gần nhất
                $brandRequestIds = [];
                foreach ($request->brands as $brandRequest) {
                    $brandRequestIds[] = $brandRequest['brand_id'];
                }

                $assignHistories = AssignHistory::query()
                    ->where('company_id', auth()->user()->info->company_id)
                    ->whereIn('brand_id', $brandRequestIds)
                    ->select('*', DB::raw('CONCAT(brand_id, "-", manufactures_id) as code') )
                    ->get()->keyBy('code');

                foreach ($request->brands as $brandRequest) {
                    foreach ($brandRequest['manufactures'] as $manufactureRequest) {
                        $assignHistory = new AssignHistory();
                        $assignHistory->brand_id = $brandRequest['brand_id'];
                        $assignHistory->manufactures_id = $manufactureRequest['manufactures_id'];
                        $assignHistory->brand_department_id = $manufactureRequest['brand_department_id'];
                        $assignHistory->buy_department_id = $manufactureRequest['buy_department_id'];
                        // department_type = 0 (khởi tạo giá trị ban đầu)
                        $assignHistory->department_type = 0;
                        $assignHistory->date_from = Carbon::now();

                        $assignHistory->company_id = $assignDepartmentBallot->company_id;

                        $assignHistory->save();

                        // tìm bản ghi log gần nhất
                        $keyCode = $brandRequest['brand_id'] .'-'. $manufactureRequest['manufactures_id'];
                        $assignHistoryLasted = @$assignHistories[$keyCode] ?? null;

//                        $assignHistoryLasted = AssignHistory::query()->where([
//                            'brand_id' => $brandRequest['brand_id'],
//                            'manufactures_id' => $manufactureRequest['manufactures_id'],
//                        ])->where('company_id', auth()->user()->info->company_id)->whereNotIn('id', [$assignHistory->id])->latest()->first();

                        if($assignHistoryLasted) {
                            $assignBrandEmployeeId = $assignHistoryLasted->brand_employee_id;
                            $assignBuyEmployeeId = $assignHistoryLasted->buy_employee_id;

                            if( ($assignHistoryLasted->brand_department_id != $assignHistory->brand_department_id) && ($assignHistoryLasted->buy_department_id != $assignHistory->buy_department_id) ) {
                                // đổi cả 2 phòng
                                $department_type = 3;

                                $assignBrandEmployeeId = null;
                                $assignBuyEmployeeId = null;

                            } elseif ($assignHistoryLasted->brand_department_id != $assignHistory->brand_department_id) {
                                // đổi phòng đại diện
                                $department_type = 1;

                                $assignBrandEmployeeId = null;

                            } elseif ($assignHistoryLasted->buy_department_id != $assignHistory->buy_department_id) {
                                // đổi phòng mua hàng
                                $department_type = 2;

                                $assignBuyEmployeeId = null;
                            }

                            $assignHistoryLasted->date_to = Carbon::now();
                            $assignHistoryLasted->employee_date_to = Carbon::now();
                            $assignHistoryLasted->save();

                            //
                            $assignHistory->brand_employee_id = $assignBrandEmployeeId;
                            $assignHistory->buy_employee_id = $assignBuyEmployeeId;
                            $assignHistory->department_type = $department_type;
                            $assignHistory->save();

                        }
                    }
                }
                //

                // gửi thông báo cho nhân viên phiếu đã được duyệt
                $content = "Phiếu phân công phòng phụ trách thương hiệu của bạn đã được duyệt";
                $url = route("assign-department-brand.show", $assignDepartmentBallot->id, false);
                NotificationHelper::sendNotify($assignDepartmentBallot->created_by, $url, $content);

                // gửi thông báo phân công nhân viên phụ trách hãng
                $assignHistories_ = AssignHistory::query()
                    ->where('company_id', auth()->user()->info->company_id)
                    ->whereIn('brand_id', $brandRequestIds)
                    ->select('*', DB::raw('CONCAT(brand_id, "-", manufactures_id) as code') )
                    ->get()->keyBy('code');

                $department_send_ids = [];

                foreach ($request->brands as $brandRequest) {
                    foreach ($brandRequest['manufactures'] as $manufactureRequest) {
                        $keyCode = $brandRequest['brand_id'] .'-'. $manufactureRequest['manufactures_id'];
                        $assignHistoryLasted = @$assignHistories_[$keyCode] ?? null;

                        if($assignHistoryLasted) {
                            if(!$assignHistoryLasted->brand_employee_id) {
                                $department_send_ids[] = $assignHistoryLasted->brand_department_id;
                            }

                            if(!$assignHistoryLasted->buy_employee_id) {
                                $department_send_ids[] = $assignHistoryLasted->buy_department_id;
                            }
                        }
                    }
                }

                $employeeManagerDepartments = EmployeeManageDepartment::query()
                    ->whereIn('department_id', $department_send_ids)
                    ->where('company_id', auth()->user()->info->company_id)->pluck('employee_id')->toArray();

                foreach($employeeManagerDepartments as $empId) {
                    $content = "Cảnh báo phân công nhân viên phụ trách hãng";
                    $url = route("assign.employee.create", $assignDepartmentBallot->id, false);
                    NotificationHelper::sendNotify($empId, $url, $content);
                }

            }

            if($request->status == AssignDepartmentBallot::KHONG_DUYET) {
                // gửi thông báo cho nhân viên phiếu không được duyệt
                $content = "Phiếu phân công phòng phụ trách thương hiệu của bạn không được duyệt";
                $url = route("assign-department-brand.show", $assignDepartmentBallot->id, false);
                NotificationHelper::sendNotify($assignDepartmentBallot->created_by, $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($assignDepartmentBallot);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }

    }

    public function validationDepartmentDuplicate($brands, &$rule, $id = null) {
        foreach ($brands as $keyBrand => $brandRequest) {
            if(@$brandRequest['manufactures']) {
                foreach ($brandRequest['manufactures'] as $keyManufacture => $manufacture) {

                    if(@$manufacture['brand_department_id'] || @$manufacture['buy_department_id']) {
                        $row = AssignHistory::query()
                            ->where('company_id', auth()->user()->info->company_id);

                        if(@$brandRequest['brand_id']) {
                            $row->where('brand_id', $brandRequest['brand_id']);
                        }

                        if(@$manufacture['manufactures_id']) {
                            $row->where('manufactures_id', $manufacture['manufactures_id']);
                        }

                        if($row->exists()) {
                            $item = $row->latest()->first();

                            if(@$manufacture['brand_department_id'] && !@$manufacture['buy_department_id']) {
                                if(@$manufacture['brand_department_id'] == $item->brand_department_id) {
                                    $rule['brands.'.$keyBrand.'.manufactures.'.$keyManufacture.'.brand_department_id'] = [function ($attribute, $value, $fail) {
                                        return $fail('Đã trùng với phòng đang phụ trách');
                                    } ];
                                }
                            }

                            if(@$manufacture['buy_department_id'] && !@$manufacture['brand_department_id']) {
                                if(@$manufacture['buy_department_id'] == $item->buy_department_id) {
                                    $rule['brands.'.$keyBrand.'.manufactures.'.$keyManufacture.'.buy_department_id'] = [function ($attribute, $value, $fail) {
                                        return $fail('Đã trùng với phòng đang phụ trách');
                                    } ];
                                }

                            }

                            if(@$manufacture['buy_department_id'] && @$manufacture['brand_department_id']) {
                                if(($item->brand_department_id && $item->buy_department_id)) {
                                    if((@$manufacture['buy_department_id'] == $item->buy_department_id) && (@$manufacture['brand_department_id'] == $item->brand_department_id)) {
                                        $rule['brands.'.$keyBrand.'.manufactures.'.$keyManufacture.'.buy_department_id'] = [function ($attribute, $value, $fail) {
                                            return $fail('Đã trùng với phòng đang phụ trách');
                                        } ];
                                        $rule['brands.'.$keyBrand.'.manufactures.'.$keyManufacture.'.brand_department_id'] = [function ($attribute, $value, $fail) {
                                            return $fail('Đã trùng với phòng đang phụ trách');
                                        } ];
                                    }
                                }
                            }

                        }

                    }
                }
            }
        }

    }

    public function validationBrandDuplicate($brands, &$rule) {
        foreach ($brands as $keyBrand => $brandRequest) {
            $brandIds = array_column($brands, 'brand_id');
            if(@$brandRequest['brand_id']) {
                $brandsFilter = array_filter($brandIds, function ($item) use ($brandRequest){
                    return $item == $brandRequest['brand_id'];
                });

                if(count($brandsFilter) > 1) {
                    $rule['brands.'.$keyBrand.'.brand_id'] = [function ($attribute, $value, $fail) {
                        return $fail('Thương hiệu không được trùng nhau');
                    } ];
                }

                if(@$brandRequest['manufactures']) {
                    $manuIds = array_column($brandRequest['manufactures'], 'manufactures_id');
                    foreach ($brandRequest['manufactures'] as $keyManu => $manufactureRequest) {
                        $manusFilter = array_filter($manuIds, function ($item) use ($manufactureRequest){
                            return $item == $manufactureRequest['manufactures_id'];
                        });

                        if(count($manusFilter) > 1) {
                            $rule['brands.'.$keyBrand.'.manufactures.'.$keyManu.'.manufactures_id'] = [function ($attribute, $value, $fail) {
                                return $fail('Hãng sản xuất không được trùng nhau');
                            } ];
                        }
                    }
                }

            }

        }
    }

    public function reportAssignDepartmentBrands(Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo danh sách thương hiệu hãng sản xuất theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo danh sách thương hiệu hãng sản xuất theo công ty'),
        ];


        $departmentsAssignHistory = AssignHistory::query()->whereNull('employee_date_to')->select('brand_department_id', 'buy_department_id')
            ->distinct()->get()->toArray();

        $resultArray = [];
        $brand_departments_ids = [];
        $buy_departments_ids = [];

        foreach ($departmentsAssignHistory as $item) {
            $resultArray[] = $item["brand_department_id"];
            $resultArray[] = $item["buy_department_id"];

            $buy_departments_ids[] = $item["buy_department_id"];
            $brand_departments_ids[] = $item["brand_department_id"];
        }

        $departmentsAssignHistory = array_unique($resultArray);

        $departments = Department::query()
            ->whereIn('id', $departmentsAssignHistory)
            ->select(['id', 'name', 'company_id']);

        if(! $permissions['is_all_company']) {
            $departments = Department::query()
                ->whereIn('id', $departmentsAssignHistory)
                ->where('company_id', auth()->user()->info->company_id)
                ->select(['id', 'name', 'company_id']);
        }

        $departments = $departments->get();

        $brand_departments = $departments->filter(function ($d) use ($brand_departments_ids) {
           return in_array($d->id, $brand_departments_ids) ;
        })->values();

        $buy_departments = $departments->filter(function ($d) use ($buy_departments_ids) {
            return in_array($d->id, $buy_departments_ids) ;
        })->values();

        $companies = Company::where('status', 1)->select(['id', 'name'])->get();

        $employeeAssignHistory = AssignHistory::query()->whereNull('employee_date_to')->select('brand_employee_id', 'buy_employee_id')->get()->toArray();

        $brand_employee_ids = [];
        $buy_employee_ids = [];

        foreach ($employeeAssignHistory as $item) {
            $brand_employee_ids[] = $item["brand_employee_id"];
            $buy_employee_ids[] = $item["buy_employee_id"];
        }

        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->distinct()
            ->get();


        $employeesBrands = $employees->filter(function ($emp) use ($brand_employee_ids) {
            return in_array($emp->id, $brand_employee_ids);
        });

        $employeesBuy = $employees->filter(function ($emp) use ($buy_employee_ids) {
            return in_array($emp->id, $buy_employee_ids);
        });


        return view('assign_department_brand.report.assign_department_brand_report', compact('permissions', 'companies', 'departments', 'buy_departments', 'brand_departments', 'employeesBrands', 'employeesBuy'));
    }

    public function reportAssignDepartmentBrandsSearchData(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = (new AssignDepartmentBrandReportService())->getData($request);

        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);

        $json->data = $paginate;
        return Response::json($json);
    }

    public function reportAssignDepartmentBrandsPrint(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = (new AssignDepartmentBrandReportService())->getData($request);

        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);

        $json->data = $paginate;
        $result['CHI_TIET'] = (new AssignDepartmentBrandReportService())->getTablePrint($json, $request->group_type);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_DANH_SACH_THUONG_HIEU_HANG_SAN_XUAT)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function reportAssignDepartmentBrandsExport(Request $request) {
        $json = new \stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $result = (new AssignDepartmentBrandReportService())->getData($request);

        $paginate = new LengthAwarePaginator($result->forPage($request->current_page, $request->per_page)->values()->all(), $result->count(), $request->per_page, $request->current_page);

        $json->data = $paginate;

        if ($request->group_type == 'brand') {
            $count = count($json->data) + $json->data->reduce(function($acc, $cur){
                return $acc + count($cur->manufactures);
            }, 0);
        } else {
            $count = count($json->data) + $json->data->reduce(function($acc, $cur){
                return $acc + count($cur->brands);
            }, 0);
        }

        if ($count < 2000) {
            $result['CHI_TIET'] = (new AssignDepartmentBrandReportService())->getTablePrint($json, $request->group_type);
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['TITLE'] = 'Báo cáo danh sách thương hiệu - hãng sản xuất';
            $result['COLSPAN'] = 6;
            $result['WIDTH'] = 980;
            return (new AssignDepartmentBrandReportServiceExcel())
                ->forData($result)
                ->download('bao_cao_danh_sach_thuong_hieu_hang_san_xuat.xlsx');
        } else {
            $user = auth()->user();
            AssignDepartmentBrandReportServiceJob::dispatch($user, $json, $request->group_type);
            $message = array(
                "message" => "Báo cáo danh sách thương hiệu - hãng sản xuất sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        }
    }

    public function getHistoryAssignDepartmentBrand(Request $request) {
        $data = (new AssignDepartmentBrandReportService())->getHistoryAssignBrandManufacture($request)
            ->paginate($request->per_page, '', 'page', $request->current_page);

        return successResponse("", $data, [
            'draw' => $request->draw
        ]);
    }


    public function reset() {
        AssignDepartmentBallot::query()->truncate();
        AssignDepartmentManufacture::query()->truncate();
        AssignDepartmentBrand::query()->truncate();

        AssignEmployeeBallot::query()->truncate();
        AssignEmployeeBrand::query()->truncate();
        AssignEmployeeManufacture::query()->truncate();

        AssignHistory::query()->truncate();
    }
}
