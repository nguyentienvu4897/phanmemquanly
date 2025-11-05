<?php

namespace App\Http\Controllers\Assign;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Assign\AssignEmployeeBallot;
use App\Model\Assign\AssignEmployeeBrand;
use App\Model\Assign\AssignEmployeeManufacture;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentBallot;
use App\Model\Order\AssignDepartmentBallot\AssignDepartmentManufacture;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use \stdClass;
use \Carbon\Carbon;
use Response;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use Illuminate\Pagination\LengthAwarePaginator;

class AssignEmployeeController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $supplier = InventoryDiscrepancyHandlingImport::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'inventory_discrepancy_handling_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        return view('assign_employee_brand.index', compact(['type', 'supplier']));
    }

    public function getDataDepartment(Request $request) {
        $department_id = $request->department_id;
        $department = Department::query()
            ->select('id as department_id', 'name')
            ->where('id', $department_id)->first();
        $departmentDataExist = AssignDepartmentManufacture::query()
            ->select(['brand_id', 'manufactures_id', 'manufactures_name', 'assign_department_brand_id', 'updated_at',
            DB::raw("(CASE WHEN brand_department_id not in ('$department_id') THEN brand_department_id ELSE '' END) as brand_department_id"),
            DB::raw("(CASE WHEN brand_department_name not in ('" . $department->name . "') THEN brand_department_name ELSE '' END) as brand_department_name"),
            DB::raw("(CASE WHEN buy_department_id not in ('$department_id') THEN buy_department_id ELSE '' END) as buy_department_id"),
            DB::raw("(CASE WHEN buy_department_name not in ('" . $department->name . "') THEN buy_department_name ELSE '' END) as buy_department_name")])
            // ->where('brand_department_id', '!=', $department_id)
            // ->where('buy_department_id', '!=', $department_id)
            ->whereHas('assignDepartmentBallot', function($q2) {
                $q2->where('status', AssignDepartmentBallot::DA_DUYET);
            })
            ->get()
            ->toArray();
        $departmentDataExistC = collect($departmentDataExist);
        // Get data theo phòng
        $departmentData = AssignDepartmentManufacture::query()
            ->select(['brand_id', 'manufactures_id', 'manufactures_name', 'assign_department_brand_id', 'updated_at',
            DB::raw("(CASE WHEN brand_department_id in ('$department_id') THEN brand_department_id ELSE '' END) as brand_department_id"),
            DB::raw("(CASE WHEN brand_department_name in ('" . $department->name . "') THEN brand_department_name ELSE '' END) as brand_department_name"),
            DB::raw("(CASE WHEN buy_department_id in ('$department_id') THEN buy_department_id ELSE '' END) as buy_department_id"),
            DB::raw("(CASE WHEN buy_department_name in ('" . $department->name . "') THEN buy_department_name ELSE '' END) as buy_department_name"),
            ])
            ->with(['brand'])
            ->whereHas('assignDepartmentBallot', function($q2) {
                $q2->where('status', AssignDepartmentBallot::DA_DUYET);
            })
            ->where(function($q) use ($department_id) {
                $q->where('brand_department_id', $department_id)
                ->orWhere('buy_department_id', $department_id);
            });

            if ($request->brand_id) {
                $departmentData = $departmentData->where('brand_id', $request->brand_id);
            }

            if ($request->manufacture_id) {
                $departmentData = $departmentData->where('manufactures_id', $request->manufacture_id);
            }

        $departmentData = $departmentData->orderBy('created_at', 'desc')->get()->toArray();

        $filteredData = [];
        foreach ($departmentData as $item) {
            $checkBM = $departmentDataExistC->where('brand_id', $item['brand_id'])
                ->where('manufactures_id', $item['manufactures_id'])
                ->values();
            if ($checkBM->count() > 0) {
                if ($item['buy_department_id']) {
                    foreach ($checkBM as $c) {
                        if ($c['buy_department_id'] && (strtotime($c['updated_at']) > strtotime($item['updated_at']))) {
                            $item['buy_department_id'] = '';
                            $item['buy_department_name'] = '';
                        }
                    }
                }
                if ($item['brand_department_id']) {
                    foreach ($checkBM as $c) {
                        if ($c['brand_department_id'] && (strtotime($c['updated_at']) > strtotime($item['updated_at']))) {
                            $item['brand_department_id'] = '';
                            $item['brand_department_name'] = '';
                        }
                    }
                }
            }

            if ($item['buy_department_id'] || $item['brand_department_id']) {
                $found = false;
                foreach ($filteredData as $index => $existingItem) {
                    if ($existingItem['brand_id'] == $item['brand_id'] && $existingItem['manufactures_id'] == $item['manufactures_id']) {
                        // Nếu đã tồn tại thì so sánh theo approved_time
                        if (strtotime($item['updated_at']) > strtotime($existingItem['updated_at'])) {
                            $filteredData[$index] = $item;
                        }
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    // Nếu chưa tồn tại thì thêm mới vào
                    $filteredData[] = $item;
                }
            }
        }

        $filteredData = array_reduce($filteredData, function ($carry, $item) {
            $key = $item['brand_id'] . '-' . $item['manufactures_id'];
            if (!isset($carry[$key]) || strtotime($item['updated_at']) > strtotime($carry[$key]['updated_at'])) {
                $carry[$key] = $item;
            }
            return $carry;
        }, []);

        $departmentFData = array_values($filteredData);
        $assing_emp = AssignEmployeeManufacture::with(['brandEmployee.info', 'buyEmployee.info'])
                ->whereHas('assignEmployeeBallot', function($q) use ($department_id) {
                    $q->where('department_in_charge_id', $department_id);
                })
                ->orderBy('updated_at', 'desc')
                ->get()
                ->toArray();

        $empFilteredData = array_reduce($assing_emp, function ($carry, $item) {
            $key = $item['brand_id'] . '-' . $item['manufactures_id'];
            if (!isset($carry[$key]) || strtotime($item['updated_at']) > strtotime($carry[$key]['updated_at'])) {
                $carry[$key] = $item;
            }
            return $carry;
        }, []);

        $empFData = array_values($empFilteredData);
        $result = [];

        foreach ($departmentFData as $item) {
            $brandId = $item['brand_id'];
            $manufacturesId = $item['manufactures_id'];
            $assing_emp = [];
            foreach ($empFData as $i) {
                if ($i['brand_id'] == $brandId && $i['manufactures_id'] == $manufacturesId) {
                    // Tìm thấy mảng có brand_id và manufactures_id mong muốn
                    $assing_emp = $i;
                    break;
                }
            }


            if ($request->status == 1) {
                if (!$assing_emp) {
                    continue;
                }
                // Get data
                if (!isset($result[$brandId])) {
                    $result[$brandId] = [
                        'brand_id' => $brandId,
                        'brand_name' => $item['brand']['brand_name'] ?? '',
                        'manufactures' => [],
                    ];
                }
                $result[$brandId]['manufactures'][] = [
                    'manufactures_id' => $manufacturesId,
                    'manufactures_name' => $item['manufactures_name'],
                    'brand_department_id' => $item['brand_department_id'],
                    'brand_department_name' => $item['brand_department_name'],
                    'buy_department_id' => $item['buy_department_id'],
                    'buy_department_name' => $item['buy_department_name'],
                    // nhân viên
                    'brand_employee_id' => Arr::get($assing_emp, 'brand_employee_id'),
                    'brand_employee_name' => Arr::get($assing_emp, 'brand_employee_id') ? Arr::get($assing_emp, 'brand_employee.info.fullname') : '',
                    'buy_employee_id' => Arr::get($assing_emp, 'buy_employee_id'),
                    'buy_employee_name' => Arr::get($assing_emp, 'buy_employee_id') ? Arr::get($assing_emp, 'buy_employee.info.fullname') : '',
                ];
            } else if ($request->status == 2) {
                if ($assing_emp) {
                    continue;
                }
                // Get data
                if (!isset($result[$brandId])) {
                    $result[$brandId] = [
                        'brand_id' => $brandId,
                        'brand_name' => $item['brand']['brand_name'] ?? '',
                        'manufactures' => [],
                    ];
                }
                $result[$brandId]['manufactures'][] = [
                    'manufactures_id' => $manufacturesId,
                    'manufactures_name' => $item['manufactures_name'],
                    'brand_department_id' => $item['brand_department_id'],
                    'brand_department_name' => $item['brand_department_name'],
                    'buy_department_id' => $item['buy_department_id'],
                    'buy_department_name' => $item['buy_department_name'],
                    // nhân viên
                    'brand_employee_id' => Arr::get($assing_emp, 'brand_employee_id'),
                    'brand_employee_name' => Arr::get($assing_emp, 'brand_employee_id') ? Arr::get($assing_emp, 'brand_employee.info.fullname') : '',
                    'buy_employee_id' => Arr::get($assing_emp, 'buy_employee_id'),
                    'buy_employee_name' => Arr::get($assing_emp, 'buy_employee_id') ? Arr::get($assing_emp, 'buy_employee.info.fullname') : '',
                ];
            } else {
                // Get data
                if (!isset($result[$brandId])) {
                    $result[$brandId] = [
                        'brand_id' => $brandId,
                        'brand_name' => $item['brand']['brand_name'] ?? '',
                        'manufactures' => [],
                    ];
                }

                $result[$brandId]['manufactures'][] = [
                    'manufactures_id' => $manufacturesId,
                    'manufactures_name' => $item['manufactures_name'],
                    'brand_department_id' => $item['brand_department_id'],
                    'brand_department_name' => $item['brand_department_name'],
                    'buy_department_id' => $item['buy_department_id'],
                    'buy_department_name' => $item['buy_department_name'],
                    // nhân viên
                    'brand_employee_id' => Arr::get($assing_emp, 'brand_employee_id'),
                    'brand_employee_name' => Arr::get($assing_emp, 'brand_employee_id') ? Arr::get($assing_emp, 'brand_employee.info.fullname') : '',
                    'buy_employee_id' => Arr::get($assing_emp, 'buy_employee_id'),
                    'buy_employee_name' => Arr::get($assing_emp, 'buy_employee_id') ? Arr::get($assing_emp, 'buy_employee.info.fullname') : '',
                ];
            }
        }

        // $data = array_values($result);
        $data = collect(array_values($result));
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        return $this->responseSuccess($paginate);
    }

    public function searchData(Request $request)
    {
        $objects = AssignEmployeeBallot::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route('assign.employee.show', $object->id) . '" title="Xem" target="_blank">' . $object->code . '</a></div>';
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code .' - '. $object->employee_create->fullname;
            })
            ->editColumn('approved_by', function ($object) {
                return $object->approve_created ? $object->approve_created->info->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y') : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, AssignEmployeeBallot::STATUSES);
            })

            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="' . route('assign.employee.show', $object->id) . '" title="Xem" class="dropdown-item" target="_blank"><i class="fa fa-angle-right"></i> Xem</a>';

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('assign.employee.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                     $result = $result. ' <a href="' . route('assign.employee.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        $info = auth()->user()->info;
        if (auth()->user()->hasRole('Super Admin')) {
            $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('company_id', $info->company_id)->get();
        } else {
            $departments = EmployeeManageDepartment::query()
                ->join('departments', 'departments.id', '=', 'employee_manage_departments.department_id')
                ->where('employee_manage_departments.employee_id', auth()->user()->id)
                ->where('employee_manage_departments.company_id', $info->company_id)->get();
        }
        $department_name = $info->department->name;

        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->whereHas('info', function ($q) use ($request) {
                $q->where('employee_infos.status', 1);
            })
            ->distinct()
            ->get();

        $objects = [];
        $objects_detail = [];
        $result = [];
        $department_id = $info->department->id;
        $objects['brands'] = [];
        $objects['department_name'] = $department_name;
        $objects['department_id'] = $info->department->id;
        $objects_detail['brands'] = array_values($result);
        return view('assign_employee_brand.create', compact(['objects', 'departments', 'department_id', 'objects_detail', 'employees']));
    }


    public function store(Request $request)
    {
        $rule = [];
        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 1) {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'department_in_charge_id' => 'required',
                'brands' => 'required|array|min:1',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'brands' => 'required|array|min:1',
                'brands.*.brand_id' => 'required|exists:brands,id',
                'brands.*.manufactures' => 'required|array|min:1',
                'brands.*.manufactures.*.manufactures_id' => 'required|exists:manufactures,id',
                'brands.*.manufactures.*.brand_employee_id' => function ($attribute, $value, $fail) use ($request) {
                    $brand_department_id = Arr::get($request->all(), str_replace('brand_employee_id', 'brand_department_id', $attribute));
                    if ($brand_department_id && empty($value)) {
                        $fail('Bắt buộc nhập');
                    }
                },
                'brands.*.manufactures.*.buy_employee_id' => function ($attribute, $value, $fail) use ($request) {
                    $buy_department_id = Arr::get($request->all(), str_replace('buy_employee_id', 'buy_department_id', $attribute));
                    if ($buy_department_id && empty($value)) {
                        $fail('Bắt buộc nhập');
                    }
                },
            ];
            // if(@$request->brands) {
            //     $this->validationEmployeeDuplicate($request->brands, $rule);
            // }
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Phân công nhân viên vụ trách hãng thất bại!', $validate->errors());
        }
        $message = 'Phân công nhân viên vụ trách hãng thành công!';
        DB::beginTransaction();
        try {
            $assignEmployeeBallot = new AssignEmployeeBallot();
            $assignEmployeeBallot->note = $request->note;
            $assignEmployeeBallot->status = $request->status;
            $assignEmployeeBallot->department_in_charge_id = $request->department_in_charge_id;
            $assignEmployeeBallot->received_time = Carbon::now();
            $assignEmployeeBallot->save();

            $assignEmployeeBallot->generateCode();

            if($request->brands) {
                $assignEmployeeBallot->syncBrands($request->brands);
            }

            if ($request->status == AssignEmployeeBallot::DA_DUYET) {
                $assignEmployeeBallot->approved_time = Carbon::now();
                $assignEmployeeBallot->approved_by = auth()->user()->id;
                $assignEmployeeBallot->save();
                foreach ($request->brands as $brandRequest) {
                    foreach ($brandRequest['manufactures'] as $manufactureRequest) {
                        // Tìm xem log phòng phụ trách
                        $assignLogHistory = AssignHistory::query()->where([
                            'brand_id' => $brandRequest['brand_id'],
                            'manufactures_id' => $manufactureRequest['manufactures_id'],
                        ])
                        ->where(function($q) use ($request) {
                            $q->where('brand_department_id', $request->department_in_charge_id)
                                ->orWhere('buy_department_id', $request->department_in_charge_id);
                        })
                        ->whereNull('employee_date_to')
                        ->first();
                        if (($manufactureRequest['brand_employee_id'] ?? '') &&  ($manufactureRequest['buy_employee_id'] ?? '')) {
                            if ($assignLogHistory) {
                                if (!object_get($assignLogHistory, 'brand_employee_id') && !object_get($assignLogHistory, 'buy_employee_id')) {
                                    // Update lịch sử
                                    $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                    $assignLogHistory->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
                                    $assignLogHistory->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
                                    $assignLogHistory->employee_type = 0;
                                    $assignLogHistory->save();
                                } else {
                                    if ((($assignLogHistory->brand_employee_id ?? '') != ($manufactureRequest['brand_employee_id'] ?? '')) || (($assignLogHistory->buy_employee_id ?? '') != ($manufactureRequest['buy_employee_id'] ?? ''))) {
                                        // Kết thúc
                                        $assignLogHistory->employee_date_to = Carbon::now()->format('Y-m-d');
                                        $assignLogHistory->save();
                                        // Thêm mới
                                        $assignHistory = new AssignHistory();
                                        $assignHistory->brand_id = $assignLogHistory->brand_id;
                                        $assignHistory->manufactures_id = $assignLogHistory->manufactures_id;
                                        $assignHistory->brand_department_id = $assignLogHistory->brand_department_id;
                                        $assignHistory->buy_department_id = $assignLogHistory->buy_department_id;
                                        $assignHistory->date_from = $assignLogHistory->date_from;
                                        $assignHistory->date_to = $assignLogHistory->date_to;
                                        $assignHistory->company_id = $assignEmployeeBallot->company_id;
                                        $assignHistory->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
                                        $assignHistory->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
                                        $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                        if ($assignLogHistory->brand_employee_id != ($manufactureRequest['brand_employee_id'] ?? '') && $assignLogHistory->buy_employee_id != ($manufactureRequest['buy_employee_id'] ?? '')) {
                                            $assignHistory->employee_type = 3;
                                        } else if (($assignLogHistory->brand_employee_id ?? '') != ($manufactureRequest['brand_employee_id'] ?? '')) {
                                            $assignHistory->employee_type = 1;
                                        } else {
                                            $assignHistory->employee_type = 2;
                                        }
                                        $assignHistory->save();
                                    }
                                }
                            }
                        } else if (($manufactureRequest['brand_employee_id'] ?? '')) {
                            if ($assignLogHistory) {
                                if (!object_get($assignLogHistory, 'brand_employee_id')) {
                                    // Update lịch sử
                                    $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                    $assignLogHistory->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
                                    $assignLogHistory->employee_type = 0;
                                    $assignLogHistory->save();
                                } else {
                                    if (($assignLogHistory->brand_employee_id ?? '') != ($manufactureRequest['brand_employee_id'] ?? '')) {
                                        // Kết thúc
                                        $assignLogHistory->employee_date_to = Carbon::now()->format('Y-m-d');
                                        $assignLogHistory->save();
                                        // Thêm mới
                                        $assignHistory = new AssignHistory();
                                        $assignHistory->brand_id = $assignLogHistory->brand_id;
                                        $assignHistory->manufactures_id = $assignLogHistory->manufactures_id;
                                        $assignHistory->brand_department_id = $assignLogHistory->brand_department_id;
                                        $assignHistory->buy_department_id = $assignLogHistory->buy_department_id;
                                        $assignHistory->date_from = $assignLogHistory->date_from;
                                        $assignHistory->date_to = $assignLogHistory->date_to;
                                        $assignHistory->company_id = $assignEmployeeBallot->company_id;
                                        $assignHistory->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
                                        $assignHistory->buy_employee_id = $assignLogHistory->buy_employee_id ?? null;
                                        $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                        $assignHistory->employee_type = 1;
                                        $assignHistory->save();
                                    }
                                }
                            }
                        } else {
                            if ($assignLogHistory) {
                                if (!object_get($assignLogHistory, 'buy_employee_id')) {
                                    // Update lịch sử
                                    $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                    $assignLogHistory->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
                                    $assignLogHistory->employee_type = 0;
                                    $assignLogHistory->save();
                                } else {
                                    if (($assignLogHistory->buy_employee_id ?? '') != ($manufactureRequest['buy_employee_id'] ?? '')) {
                                        // Kết thúc
                                        $assignLogHistory->employee_date_to = Carbon::now()->format('Y-m-d');
                                        $assignLogHistory->save();
                                        // Thêm mới
                                        $assignHistory = new AssignHistory();
                                        $assignHistory->brand_id = $assignLogHistory->brand_id;
                                        $assignHistory->manufactures_id = $assignLogHistory->manufactures_id;
                                        $assignHistory->brand_department_id = $assignLogHistory->brand_department_id;
                                        $assignHistory->buy_department_id = $assignLogHistory->buy_department_id;
                                        $assignHistory->date_from = $assignLogHistory->date_from;
                                        $assignHistory->date_to = $assignLogHistory->date_to;
                                        $assignHistory->company_id = $assignEmployeeBallot->company_id;
                                        $assignHistory->brand_employee_id = $assignLogHistory->brand_employee_id;
                                        $assignHistory->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
                                        $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                        $assignHistory->employee_type = 2;
                                        $assignHistory->save();
                                    }
                                }
                            }
                        }
                    }
                }
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Phân công nhân viên vụ trách hãng thất bại!');
        }
    }


    public function edit(Request $request, $id)
    {
        $object = AssignEmployeeBallot::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không tồn tại');
        }
        $info = auth()->user()->info;
        $objects = AssignEmployeeBallot::query()->with([
            'brands' => function($q) {
                $q->with(['manufactures' => function($q1) {
                    $q1->with([
                        'brandEmployee' => function($q2) {
                            $q2->with('info');
                        },
                        'buyEmployee' => function($q3) {
                            $q3->with('info');
                        },
                    ]);
                }]);
            },
            'employee_create.info'
        ])->find($id);
        $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('id', $objects->department_in_charge_id)
                ->get();
        $department_id = $objects->department_in_charge_id;
        $objects['department_id'] = $objects->department_in_charge_id;
        // Employee theo phòng ban
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->whereHas('info', function ($q) use ($request) {
                $q->where('employee_infos.status', 1);
            })
            ->where('employee_infos.department_id', $objects->department_in_charge_id)
            ->distinct()
            ->get();
        return view('assign_employee_brand.edit', compact(['objects', 'departments', 'department_id', 'employees']));
    }

    public function update(Request $request, $id)
    {
        $object = AssignEmployeeBallot::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [];
        // khi lưu và gửi duyệt -> bắt validate
        if($request->status == 1) {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'department_in_charge_id' => 'required',
                'brands' => 'required|array|min:1',
            ];
        } else {
            $rule =  [
                'status' => 'required|numeric|in:1,2',
                'brands' => 'required|array|min:1',
                'brands.*.brand_id' => 'required|exists:brands,id',
                'brands.*.manufactures' => 'required|array|min:1',
                'brands.*.manufactures.*.manufactures_id' => 'required|exists:manufactures,id',
                'brands.*.manufactures.*.brand_employee_id' => function ($attribute, $value, $fail) use ($request) {
                    $brand_department_id = Arr::get($request->all(), str_replace('brand_employee_id', 'brand_department_id', $attribute));
                    if ($brand_department_id && empty($value)) {
                        $fail('Bắt buộc nhập');
                    }
                },
                'brands.*.manufactures.*.buy_employee_id' => function ($attribute, $value, $fail) use ($request) {
                    $buy_department_id = Arr::get($request->all(), str_replace('buy_employee_id', 'buy_department_id', $attribute));
                    if ($buy_department_id && empty($value)) {
                        $fail('Bắt buộc nhập');
                    }
                },
            ];
            // if(@$request->brands) {
            //     $this->validationEmployeeDuplicate($request->brands, $rule, $id);
            // }
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Phân công nhân viên vụ trách hãng thất bại!', $validate->errors());
        }

        $message = 'Phân công nhân viên vụ trách hãng thành công!';
        DB::beginTransaction();
        try {
            DB::commit();
            $object->status = $request->status;
            $object->note = $request->note;
            $object->save();

            if($request->brands) {
                $object->syncBrands($request->brands);
            }

            if ($request->status == AssignEmployeeBallot::DA_DUYET) {
                $object->approved_time = Carbon::now();
                $object->approved_by = auth()->user()->id;
                $object->save();
                foreach ($request->brands as $brandRequest) {
                    foreach ($brandRequest['manufactures'] as $manufactureRequest) {
                        // Tìm xem log phòng phụ trách
                        $assignLogHistory = AssignHistory::query()->where([
                            'brand_id' => $brandRequest['brand_id'],
                            'manufactures_id' => $manufactureRequest['manufactures_id'],
                        ])
                        ->where(function($q) use ($request) {
                            $q->where('brand_department_id', $request->department_in_charge_id)
                                ->orWhere('buy_department_id', $request->department_in_charge_id);
                        })
                        ->whereNull('employee_date_to')
                        ->first();
                        if (($manufactureRequest['brand_employee_id'] ?? '') &&  ($manufactureRequest['buy_employee_id'] ?? '')) {
                            if ($assignLogHistory) {
                                if (!object_get($assignLogHistory, 'brand_employee_id') && !object_get($assignLogHistory, 'buy_employee_id')) {
                                    // Update lịch sử
                                    $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                    $assignLogHistory->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
                                    $assignLogHistory->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
                                    $assignLogHistory->employee_type = 0;
                                    $assignLogHistory->save();
                                } else {
                                    if ((($assignLogHistory->brand_employee_id ?? '') != ($manufactureRequest['brand_employee_id'] ?? '')) || (($assignLogHistory->buy_employee_id ?? '') != ($manufactureRequest['buy_employee_id'] ?? ''))) {
                                        // Kết thúc
                                        $assignLogHistory->employee_date_to = Carbon::now()->format('Y-m-d');
                                        $assignLogHistory->save();
                                        // Thêm mới
                                        $assignHistory = new AssignHistory();
                                        $assignHistory->brand_id = $assignLogHistory->brand_id;
                                        $assignHistory->manufactures_id = $assignLogHistory->manufactures_id;
                                        $assignHistory->brand_department_id = $assignLogHistory->brand_department_id;
                                        $assignHistory->buy_department_id = $assignLogHistory->buy_department_id;
                                        $assignHistory->date_from = $assignLogHistory->date_from;
                                        $assignHistory->date_to = $assignLogHistory->date_to;
                                        $assignHistory->company_id = $object->company_id;
                                        $assignHistory->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
                                        $assignHistory->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
                                        $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                        if ($assignLogHistory->brand_employee_id != ($manufactureRequest['brand_employee_id'] ?? '') && $assignLogHistory->buy_employee_id != ($manufactureRequest['buy_employee_id'] ?? '')) {
                                            $assignHistory->employee_type = 3;
                                        } else if (($assignLogHistory->brand_employee_id ?? '') != ($manufactureRequest['brand_employee_id'] ?? '')) {
                                            $assignHistory->employee_type = 1;
                                        } else {
                                            $assignHistory->employee_type = 2;
                                        }
                                        $assignHistory->save();
                                    }
                                }
                            }
                        } else if (($manufactureRequest['brand_employee_id'] ?? '')) {
                            if ($assignLogHistory) {
                                if (!object_get($assignLogHistory, 'brand_employee_id')) {
                                    // Update lịch sử
                                    $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                    $assignLogHistory->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
                                    $assignLogHistory->employee_type = 0;
                                    $assignLogHistory->save();
                                } else {
                                    if (($assignLogHistory->brand_employee_id ?? '') != ($manufactureRequest['brand_employee_id'] ?? '')) {
                                        // Kết thúc
                                        $assignLogHistory->employee_date_to = Carbon::now()->format('Y-m-d');
                                        $assignLogHistory->save();
                                        // Thêm mới
                                        $assignHistory = new AssignHistory();
                                        $assignHistory->brand_id = $assignLogHistory->brand_id;
                                        $assignHistory->manufactures_id = $assignLogHistory->manufactures_id;
                                        $assignHistory->brand_department_id = $assignLogHistory->brand_department_id;
                                        $assignHistory->buy_department_id = $assignLogHistory->buy_department_id;
                                        $assignHistory->date_from = $assignLogHistory->date_from;
                                        $assignHistory->date_to = $assignLogHistory->date_to;
                                        $assignHistory->company_id = $object->company_id;
                                        $assignHistory->brand_employee_id = $manufactureRequest['brand_employee_id'] ?? null;
                                        $assignHistory->buy_employee_id = $assignLogHistory->buy_employee_id ?? null;
                                        $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                        $assignHistory->employee_type = 1;
                                        $assignHistory->save();
                                    }
                                }
                            }
                        } else {
                            if ($assignLogHistory) {
                                if (!object_get($assignLogHistory, 'buy_employee_id')) {
                                    // Update lịch sử
                                    $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                    $assignLogHistory->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
                                    $assignLogHistory->employee_type = 0;
                                    $assignLogHistory->save();
                                } else {
                                    if (($assignLogHistory->buy_employee_id ?? '') != ($manufactureRequest['buy_employee_id'] ?? '')) {
                                        // Kết thúc
                                        $assignLogHistory->employee_date_to = Carbon::now()->format('Y-m-d');
                                        $assignLogHistory->save();
                                        // Thêm mới
                                        $assignHistory = new AssignHistory();
                                        $assignHistory->brand_id = $assignLogHistory->brand_id;
                                        $assignHistory->manufactures_id = $assignLogHistory->manufactures_id;
                                        $assignHistory->brand_department_id = $assignLogHistory->brand_department_id;
                                        $assignHistory->buy_department_id = $assignLogHistory->buy_department_id;
                                        $assignHistory->date_from = $assignLogHistory->date_from;
                                        $assignHistory->date_to = $assignLogHistory->date_to;
                                        $assignHistory->company_id = $object->company_id;
                                        $assignHistory->brand_employee_id = $$assignLogHistory->brand_employee_id;
                                        $assignHistory->buy_employee_id = $manufactureRequest['buy_employee_id'] ?? null;
                                        $assignLogHistory->employee_date_from = Carbon::now()->format('Y-m-d');
                                        $assignHistory->employee_type = 2;
                                        $assignHistory->save();
                                    }
                                }
                            }
                        }
                    }
                }
            }
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
            return $this->responseErrors('Chỉnh sửa phiếu xử lý hàng thiếu thất bại!');
        }
    }


    public function show($id)
    {
        $object = AssignEmployeeBallot::findOrFail($id);
        if (!$object) {
            return $this->responseErrors('Không tồn tại');
        }
        $info = auth()->user()->info;
        $objects = AssignEmployeeBallot::query()->with([
            'brands' => function($q) {
                $q->with(['manufactures' => function($q1) {
                    $q1->with([
                        'brandEmployee' => function($q2) {
                            $q2->with('info');
                        },
                        'buyEmployee' => function($q3) {
                            $q3->with('info');
                        },
                    ]);
                }]);
            },
            'employee_create.info'
        ])->find($id);
        $departments = Department::query()
                ->select('id as department_id', 'name')
                ->where('id', $objects->department_in_charge_id)
                ->get();
        $department_id = $objects->department_in_charge_id;
        $objects['department_id'] = $objects->department_in_charge_id;
        return view('assign_employee_brand.show', compact(['objects', 'departments', 'department_id']));
    }

    public function delete($id)
    {
        $object = AssignEmployeeBallot::find($id);
        if (!$object->canEdit()) {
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
        return redirect()->route('assign.employee.index')->with($message);
    }

    public function validationEmployeeDuplicate($brands, &$rule, $id = null) {
        foreach ($brands as $keyBrand => $brandRequest) {
            if(@$brandRequest['manufactures']) {
                foreach ($brandRequest['manufactures'] as $keyManufacture => $manufacture) {

                    if((@$manufacture['brand_employee_id'] ?? '') || (@$manufacture['buy_employee_id'] ?? '')) {
                        $row = AssignEmployeeManufacture::query()
                            ->where(['brand_id' => $brandRequest['brand_id']])
                            ->where('manufactures_id', $manufacture['manufactures_id'])
                            ->whereHas('assignEmployeeBallot', function ($q) {
                                $q->where('status', AssignEmployeeBallot::DA_DUYET);
                            });

                        if($id) {
                            $row->whereNotIn('assign_employee_ballot_id', [$id]);
                        }

                        $row->where(function ($q) use ($manufacture) {
                            if(@$manufacture['brand_employee_id'] ?? '') {
                                $q->where('brand_employee_id', $manufacture['brand_employee_id']);
                            }

                            if(@$manufacture['buy_employee_id'] ?? '') {
                                $q->orWhere('buy_employee_id', $manufacture['buy_employee_id']);
                            }
                        });

                        if($row->exists()) {
                            $item = $row->first();
                            if(@$manufacture['brand_employee_id']) {
                                if(@$manufacture['brand_employee_id'] == $item->brand_employee_id) {
                                    $rule['brands.'.$keyBrand.'.manufactures.'.$keyManufacture.'.brand_employee_id'] = [function ($attribute, $value, $fail) {
                                        return $fail('Đã trùng với nhân viên đang phụ trách');
                                    } ];
                                }
                            }

                            if(@$manufacture['buy_employee_id']) {
                                if(@$manufacture['buy_employee_id'] == $item->buy_employee_id) {
                                    $rule['brands.'.$keyBrand.'.manufactures.'.$keyManufacture.'.buy_employee_id'] = [function ($attribute, $value, $fail) {
                                        return $fail('Đã trùng với nhân viên đang phụ trách');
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
