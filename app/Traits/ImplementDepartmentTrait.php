<?php

namespace App\Traits;

use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use Auth;
use App\Contract;
use App\Employee;
use App\Model\Common\Department;
use App\Model\Sale\ImplementDepartment;
use App\Model\Sale\ImplementEmployee;

/**
 * ImplementDepartmentTrait
 */
trait ImplementDepartmentTrait
{
    public function getImplements($contractable_id, $contractable_type = Contract::class, $mode = 'create')
    {
        if ($contractable_type === RuleContract::class) {
            $contract = RuleContract::query()->find($contractable_id);
            $current_user_info = $contract->employee_create->info;
            $department = $current_user_info->department;
            $department->department_id = $department->id;
            $department->department_name = $department->name;
            $department->employees = [
                [
                    'employee_id' => $contract->employee_create->id,
                    'employee_code' => $current_user_info->code,
                    'employee_name' => $current_user_info->fullname,
                    'is_current_user' => true,
                    'contribution_rate' => 100,
                ]
            ];
            $this->department_main = $department;
            $this->departments_support = [];
        } else {
            if ($contractable_type === ProjectQuotation::class) {
                $contract = ProjectQuotation::query()->find($contractable_id);
            } elseif ($contractable_type === ProjectContract::class) {
                $contract = ProjectContract::query()->find($contractable_id)->project_quotation;
            } elseif ($contractable_type === ServiceContract::class) {
                $contract = ServiceContract::query()->find($contractable_id);
            } elseif ($contractable_type === FirmContract::class) {
                $contract = FirmContract::query()->find($contractable_id);
            } elseif ($contractable_type === WrServiceContract::class) {
                $contract = WrServiceContract::query()->find($contractable_id);
            } else {
                $contract = Contract::query()->find($contractable_id);
            }

            $current_user = $contract->employee_create;

            $departments = ImplementDepartment::query()
                ->where([
                    'contractable_type' => $contractable_type,
                    'contractable_id' => $contractable_id
                ])
                ->with('employees', 'department')
                ->orderBy('is_main', 'desc')
                ->get()
                ->toArray();

            if ($departments) {
                $department_main = $departments[0];
                $department_main['risk_fund'] = $department_main['department']['risk_fund'];
                foreach ($department_main['employees'] as $k => $v) {
                    if ($v['employee_id'] == $current_user->id) {
                        $department_main['employees'][$k]['is_current_user'] = true;
                        break;
                    }
                }

                $this->department_main = $department_main;
                $departments_support = [];
                if (count($departments) > 1) {
                    $departments_support = array_slice($departments, 1);
                    foreach ($departments_support as $k => $d) {
                        $departments_support[$k]['risk_fund'] = $d['department']['risk_fund'];
                        unset($departments_support[$k]['department']);
                    }
                }
                if ($mode == 'create') {
                    if (!$departments_support) {
                        $departments_support = [
                            ["department_id" => null, "employees" => []],
                            ["department_id" => null, "employees" => []],
                        ];
                    } elseif (count($departments_support) == 1) {
                        $departments_support[] = ["department_id" => null, "employees" => []];
                    }
                }
                $this->departments_support = $departments_support;
            } else {
                $current_user_info = $current_user->info;
                $department = $current_user_info->department()->select([
                    'id',
                    'name',
                    'created_by',
                    'created_at',
                    'code',
                    'company_id',
                    'risk_fund',
                    'email',
                    'status',
                    'department_lead_id'
                ])->first();
                $department->employees = [
                    [
                        'employee_id' => $current_user->id,
                        'employee_code' => $current_user_info->code,
                        'employee_name' => $current_user_info->fullname,
                        'is_current_user' => true,
                        'contribution_rate' => 100,
                    ]
                ];
                $department->department_id = $department->id;
                $department->department_name = $department->name;
                $this->department_main = $department;
                $this->departments_support = $mode === 'create' ? [
                    ["department_id" => null, "employees" => []],
                    ["department_id" => null, "employees" => []],
                ] : [];
            }
        }
    }


    public function ztGetImplements($contractable_id, $contractable_type = Contract::class, $mode = 'create')
    {
        if ($contractable_type === RuleContract::class) {
            $contract = RuleContract::query()->find($contractable_id);
            $current_user_info = $contract->employee_create->info;
            $department = $current_user_info->department;
            $department->department_id = $department->id;
            $department->department_name = $department->name;
            $department->employees = [
                [
                    'employee_id' => $contract->employee_create->id,
                    'employee_code' => $current_user_info->code,
                    'employee_name' => $current_user_info->fullname,
                    'is_current_user' => true,
                    'contribution_rate' => 100,
                ]
            ];
            $this->department_main = $department;
            $this->departments_support = [];
        } else {
            if ($contractable_type === ProjectQuotation::class) {
                $contract = ProjectQuotation::query()->find($contractable_id);
            } elseif ($contractable_type === ProjectContract::class) {
                $contract = ProjectContract::query()->find($contractable_id)->project_quotation;
            } elseif ($contractable_type === ServiceContract::class) {
                $contract = ServiceContract::query()->find($contractable_id);
            } elseif ($contractable_type === FirmContract::class) {
                $contract = FirmContract::query()->find($contractable_id);
            } elseif ($contractable_type === WrServiceContract::class) {
                $contract = WrServiceContract::query()->find($contractable_id);
            } else {
                $contract = Contract::query()->find($contractable_id);
            }

            $current_user = $contract->employee_create;

            $departments = ImplementDepartment::query()
                ->where([
                    'contractable_type' => $contractable_type,
                    'contractable_id' => $contractable_id
                ])
                ->with('employees', 'department')
                ->orderBy('is_main', 'desc')
                ->get()
                ->toArray();

            if ($departments) {
                $department_main = $departments[0];
                $department_main['risk_fund'] = $department_main['department']['risk_fund'];
                foreach ($department_main['employees'] as $k => $v) {
                    if ($v['employee_id'] == $current_user->id) {
                        $department_main['employees'][$k]['is_current_user'] = true;
                        break;
                    }
                }

                $this->department_main = $department_main;
                $departments_support = [];
                if (count($departments) > 1) {
                    $departments_support = array_slice($departments, 1);
                    foreach ($departments_support as $k => $d) {
                        $departments_support[$k]['risk_fund'] = $d['department']['risk_fund'];
                        unset($departments_support[$k]['department']);
                    }
                }

                if ($mode == 'create') {
                    if (!$departments_support) {
                        $departments_support = [
                            ["department_id" => null, "employees" => []],
                            ["department_id" => null, "employees" => []],
                        ];
                    } elseif (count($departments_support) == 1) {
                        $departments_support[] = ["department_id" => null, "employees" => []];
                    }
                }
                $this->departments_support = $departments_support;
            } else {
                $current_user_info = $current_user->info;
                $department = $current_user_info->department;
                $department->employees = [
                    [
                        'employee_id' => $current_user->id,
                        'employee_code' => $current_user_info->code,
                        'employee_name' => $current_user_info->fullname,
                        'is_current_user' => true,
                        'contribution_rate' => 100,
                    ]
                ];
                $department->department_id = $department->id;
                $department->department_name = $department->name;
                $this->department_main = $department;
                $this->departments_support = $mode === 'create' ? [
                    ["department_id" => null, "employees" => []],
                    ["department_id" => null, "employees" => []],
                ] : [];
            }
        }
    }

    public function syncImplement($request, $contractable_type = Contract::class)
    {
        ImplementEmployee::query()->where(['contractable_type' => $contractable_type, 'contractable_id' => $this->id])->delete();
        ImplementDepartment::query()->where(['contractable_type' => $contractable_type, 'contractable_id' => $this->id])->delete();
        $logged_user = Auth::user()->info;
        if ($this->syncImplementDepartment($logged_user->department, $request->department_main['employees'], true, $contractable_type)) {
            if($request->departments_support) {
                foreach ($request->departments_support as $d) {
                    $department = Department::query()->where('id', $d['department_id'])->first();
                    if ($department && isset($d['employees'])) {
                        $rsl = $this->syncImplementDepartment($department, $d['employees'], false, $contractable_type);
                        if ($rsl == false) {
                            return false;
                        }
                    }
                }
            }
            return true;
        } else {
            return false;
        }
    }

    public function ztSyncImplement($request, $contractable_type = Contract::class)
    {
        ImplementEmployee::query()->where(['contractable_type' => $contractable_type, 'contractable_id' => $this->id])->delete();
        ImplementDepartment::query()->where(['contractable_type' => $contractable_type, 'contractable_id' => $this->id])->delete();
        $logged_user = Auth::user()->info;
        $departmentM = Department::query()->where('id', $request->department_main['department_id'])->first();
        if ($this->syncImplementDepartment($departmentM, $request->department_main['employees'], true, $contractable_type)) {
            if($request->departments_support) {
                foreach ($request->departments_support as $d) {
                    $department = Department::query()->where('id', $d['department_id'])->first();
                    if ($department && isset($d['employees'])) {
                        $rsl = $this->syncImplementDepartment($department, $d['employees'], false, $contractable_type);
                        if ($rsl == false) {
                            return false;
                        }
                    }
                }
            }
            return true;
        } else {
            return false;
        }
    }

    public function syncImplementDepartment($department, $employees, $is_main = false, $contractable_type = Contract::class)
    {
        $row = new ImplementDepartment();
        $row->contractable_type = $contractable_type;
        $row->contractable_id = $this->id;
        $row->department_id = $department->id;
        $row->department_name = $department->name;
        $row->is_main = $is_main;
        $row->save();
        $total = 0;
        foreach ($employees as $e) {

            $employee = Employee::query()->where('id', $e['employee_id'])->first();
            if ($employee) {
                $ie = new ImplementEmployee();
                $ie->implement_department_id = $row->id;
                $ie->contractable_type = $contractable_type;
                $ie->contractable_id = $this->id;
                $ie->employee_id = $employee->id;
                $ie->employee_code = $employee->info->code;
                $ie->employee_name = $employee->info->fullname;
                $ie->contribution_rate = floatval($e['contribution_rate']);
                $ie->save();
                $total += $ie->contribution_rate;
            }
        }
        if ($total != 100) {
            return false;
        } else {
            return true;
        }
    }
}
