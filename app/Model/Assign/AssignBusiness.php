<?php

namespace App\Model\Assign;

use App\Helpers\CmcS3Helper;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Company;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;

class AssignBusiness extends BaseModel
{
    protected $table = 'assign_business';

    const PHIEU_CONG_TAC = 1;
    const HO_SO_THANH_TOAN = 2;

    // STATUS
    const DANG_TAO = 1;
    const CHO_DUYET = 2;
    const DA_DUYET = 3;
    const DA_LAP_PHIEU_CONG_TAC = 4;

    const DA_LAP_HO_SO_THANH_TOAN = 5;

    public function company() {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function employees() {
        return $this->hasMany(AssignBusinessEmployee::class, 'assign_business_id');
    }

    public function otherCosts() {
        return $this->hasMany(AssignBusinessCostOther::class, 'assign_business_id');
    }

    public function parent() {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function canCreatePaymentProfile() {
        return $this->type == self::PHIEU_CONG_TAC && $this->status == self::DA_DUYET;
    }

    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')->where('money_value_exchange', '<>', 0)->orderBy('group')->orderBy('type')->orderBy('id');
    }

    public function assignBusinessTasks() {
        return $this->hasMany(AssignBusinessTask::class, 'assign_business_id');
    }

    public function assignBusinessJobRequests() {
        return $this->hasMany(AssignBusinessJobRequest::class, 'assign_business_id');
    }

    public function canApprovePaymentProfile() {
        return $this->type == self::HO_SO_THANH_TOAN && $this->status == 2 && auth()->user()->can('Duyệt hồ sơ thanh toán phiếu công tác');
    }

    public function canEditPaymentProfile() {
        return $this->type == self::HO_SO_THANH_TOAN && $this->status == 1 && $this->created_by == auth()->user()->id;
    }

    public static function searchByFilter($request)
    {
        $query = self::query()
            ->select('*')
            ->where('type', $request->type)
            ->with([
                'employees.employeeAssign.info',
                'otherCosts',
            ]);

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->business_type)) {
            $query->where('business_type', $request->business_type);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->company_id)) {
            $query->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('company_id', $request->company_id);
            });
        }

        if (!empty($request->department_id)) {
            $query->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('department_id', $request->department_id);
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    public static function searchByFilterPaymentProfile($request)
    {
        $query = self::query()
            ->select('*')
            ->where('type', $request->type_order)
            ->with([
                'employees.employeeAssign.info',
                'otherCosts',
            ]);

        if($request->type == 'all') {
            if (auth()->user()->hasPermissionTo('Xem hồ sơ thanh toán của tổng công ty')) {

            } else if (auth()->user()->hasPermissionTo('Xem hồ sơ thanh toán của công ty')) {
                $query->whereHas('employee_create.info', function ($q) {
                        $q->where('company_id', auth()->user()->info->company_id);
                });
            } else if (auth()->user()->hasPermissionTo('Xem hồ sơ thanh toán của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
                $query->whereHas('employee_create.info', function ($q) use ($department_ids) {
                    $q->whereIn('department_id', $department_ids);
                });
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } elseif ($request->type == 'waiting_approver' && auth()->user()->can('Duyệt hồ sơ thanh toán phiếu công tác')) {
            if (auth()->user()->hasPermissionTo('Xem hồ sơ thanh toán của tổng công ty')) {

            } else if (auth()->user()->hasPermissionTo('Xem hồ sơ thanh toán của công ty')) {
                $query->whereHas('employee_create.info', function ($q) {
                    $q->where('company_id', auth()->user()->info->company_id);
                });
            } else if (auth()->user()->hasPermissionTo('Xem hồ sơ thanh toán của phòng ban')) {
                $query->whereHas('employee_create.info', function ($q) {
                    $q->where('department_id', auth()->user()->info->department_id);
                });
            }

            $query->where('status', 2);
        } else {
            $query->where('created_by', auth()->user()->id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->business_type)) {
            $query->where('business_type', $request->business_type);
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->company_id)) {
            $query->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('company_id', $request->company_id);
            });
        }

        if (!empty($request->department_id)) {
            $query->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('department_id', $request->department_id);
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    public function syncEmployee($data) {
        foreach ($this->employees as $employee) {
            $employee->details()->delete();
        }


        $this->employees()->delete();

        foreach ($data as $item) {
            $employeeAssign = new AssignBusinessEmployee();
            $employeeAssign->assign_business_id = $this->id;
            $employeeAssign->employee_id = $item['employee_id'];
            $employeeAssign->is_leader = $item['is_leader'];
            $employeeAssign->work_coefficient = $item['work_coefficient'];
            $employeeAssign->coefficient_reality = $item['coefficient_reality'];
            $employeeAssign->coefficient_satisfy = $item['coefficient_satisfy'];
            $employeeAssign->save();

            $employeeAssign->syncDetails($item['details']);
        }
    }

    public function syncOtherCost($data) {
        $this->otherCosts()->delete();

        foreach ($data as $item) {
            $otherCost = new AssignBusinessCostOther();
            $otherCost->assign_business_id = $this->id;
            $otherCost->cost_name = $item['cost_name'];
            $otherCost->value = $item['value'];
            $otherCost->reality_value = $item['reality_value'];
            $otherCost->note = $item['note'];

            if (isset($item['attachment'])) {
                $file = $item['attachment'];
                $s3Client = new CmcS3Helper();
                $attach = $s3Client->putFile($file, 'payment_profile');
                if ($attach) $otherCost->cost_others_attachments = $attach;
            }

            $otherCost->save();
        }
    }

    public function syncWrAssignTask($data) {
        $this->assignBusinessTasks()->delete();
        foreach ($data as $item) {
            $assignBusinessTask = new AssignBusinessTask();
            $assignBusinessTask->assign_business_id = $this->id;
            $assignBusinessTask->wr_assign_task_id = $item['wr_assign_task_id'];
            $assignBusinessTask->word_stand = $item['word_stand'];
            $assignBusinessTask->places = json_encode($item['places']);
            $assignBusinessTask->coefficient_reality = $item['coefficient_reality'];
            $assignBusinessTask->coefficient_satisfy = $item['coefficient_satisfy'];

            $assignBusinessTask->save();
        }
    }


    public function syncJobRequest($data) {
        foreach ($this->assignBusinessJobRequests as $jobRequest) {
            $jobRequest->details()->delete();
        }

        $this->assignBusinessJobRequests()->delete();

        foreach ($data as $item) {
            $assignBusinessTask = new AssignBusinessJobRequest();
            $assignBusinessTask->assign_business_id = $this->id;
            $assignBusinessTask->job_request_id = $item['job_request_id'];
            $assignBusinessTask->places = $item['places'];
            $assignBusinessTask->work_address = $item['work_address'];
            $assignBusinessTask->places = $item['places'];
            $assignBusinessTask->save();

            $assignBusinessTask->syncDetail($item['details']);

        }
    }

}
