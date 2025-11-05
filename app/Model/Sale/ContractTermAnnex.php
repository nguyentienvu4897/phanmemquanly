<?php

namespace App\Model\Sale;

use App\BaseModel;
use Auth;
use App\Model\Common\Notification;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use \Carbon\Carbon;
use App\Model\Common\File;
use App\Helpers\FileHelper;

class ContractTermAnnex extends BaseModel
{
    protected $table = 'contract_term_annexes';

	public CONST DA_DUYET = 1;
    public CONST CHO_DUYET = 2;
    public CONST DANG_TAO = 3;

    public CONST STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
    ];

	public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

	public function contract () {
        return $this->belongsTo('App\Contract', 'contract_id','id');
    }

	public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

	public function canEdit() {
		return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
	}

	public function canDelete() {
		return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
	}

	public function canView() {
        if ($this->status != 3 && $this->approver_id == Auth::user()->id) return true;
        return $this->contract->canView();
    }

	public function canApprove() {
		return $this->status == self::CHO_DUYET && Auth::user()->id == $this->approver_id;
	}

	public function send() {
		Notification::sendNotify($this->approver_id, route("ContractTermAnnex.show", $this->id, false), Auth::user()->fullname.' vừa gửi phụ lục hợp đồng: <b>'.$this->code.'</b>');
	}

	public function approve($comment) {
		$this->status = self::DA_DUYET;
		$this->approved_time = Carbon::now();
		$this->comment = $comment;
		$this->save();

		Notification::sendNotify($this->created_by, route("ContractTermAnnex.show", $this->id, false), Auth::user()->fullname.' vừa duyệt phụ lục hợp đồng: <b>'.$this->code.'</b>');
	}

	public function reject($comment) {
		$this->status = self::DANG_TAO;
		$this->comment = $comment;
		$this->save();

		Notification::sendNotify($this->created_by, route("ContractTermAnnex.show", $this->id, false), Auth::user()->fullname.' không duyệt phụ lục hợp đồng: <b>'.$this->code.'</b>');
	}

	public static function getDataForEdit($id) {
		$object = self::where('id', $id)
			->with([
				'contract',
				'attachments',
				'approver' => function($q) {
                    $q->with(['info' => function($query) {
                        $query->select(['fullname', 'id']);
                    }])
                    ->with(['roles' => function($query) {
                        $query->select(['id', 'display_name']);
                    }]);
                },
			])
			->first();
		return $object;
	}

	public static function getDataForShow($id) {
		$object = self::where('id', $id)
			->with([
				'contract',
				'attachments',
			])
			->first();
		return $object;
	}

	public function removeFromDB() {
		$this->delete();
	}

	public static function searchByFilter($request) {
        $result = self::from('contract_term_annexes as ca')
		->with([
            'contract' => function($q) {
				$q->select(['id', 'code', 'type', 'customer_name']);
			},
            'employee_create'=> withInfo(),
            'approver' => withInfo(),
        ])
		->leftJoin('contracts as c', 'ca.contract_id', '=', 'c.id')
		->select(['ca.*']);

		if ($request->type == 'approve') {
            $result = $result->where('ca.status', '!=', 3)->where('ca.approver_id', Auth::user()->id);
        } else if ($request->type == 'approved') {
            $result = $result->where('ca.status', 1)->where('ca.approver_id', Auth::user()->id);
        }  else if ($request->type == 'waiting') {
            $result = $result->where('ca.status', 2)->where('ca.approver_id', Auth::user()->id);
        } else if ($request->type == 'department') {
            if (Auth::user()->isRole('Trưởng phòng'))
                $result = $result->whereIn('ca.created_by', Auth::user()->department_members)->where('ca.status', '!=', self::DANG_TAO);
        } else if ($request->type == 'all') {
            if (Auth::user()->can('Xem tất cả hợp đồng')) {
                if (!empty($request->company)) {
                    $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                        ->where('company_id', $request->company)
                        ->select(['e.id'])
                        ->pluck('id')
                        ->toArray();
                    $result = $result->whereIn('ca.created_by', $employees);
                }
            } else if (Auth::user()->can('Xem hợp đồng công ty')) {
                $result = $result->whereIn('ca.created_by', Auth::user()->company_members);
            } else if (Auth::user()->can('Xem hợp đồng phòng')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->whereIn('department_id', $department_ids)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('ca.created_by', $employee_ids);
            } else if (Auth::user()->can('Xem hợp đồng bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id', Auth::user()->id)->pluck('part_id')->toArray();
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->whereIn('part_id', $part_ids)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('ca.created_by', $employee_ids);
            } else $result = $result->where('ca.created_by', Auth::user()->id);
            $result->where('ca.status', '!=', 3)->where('ca.created_by', '!=', config('admin'));
            if (!empty($request->department)) {
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->where('department_id', $request->department)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('ca.created_by', $employee_ids);
            }
        } else $result = $result->where('ca.created_by', Auth::user()->id);

        if (!empty($request->contract)) {
            $result = $result->where('c.code', 'like', '%'.$request->contract.'%');
        }

        if (!empty($request->startDate)) {
            $result = $result->where('ca.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('ca.created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $result = $result->where('ca.code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->customer_id)) {
            $result = $result->where('c.customer_id', $request->customer_id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('ca.created_by', $request->created_by);
        }

		if (!empty($request->approver_id)) {
            $result = $result->where('ca.approver_id', $request->approver_id);
        }

        if (!empty($request->status)) {
            $result = $result->where('ca.status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('ca.created_at', 'DESC');
        }

        return $result;
    }

	public function syncAttachments($attachments, $delete_attachments = null) {
        if ($delete_attachments) {
            FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
            FileHelper::uploadFiles($attachments, 'contract_term_annexes', $this->id, self::class);
        }
    }

	public function getPrintDataAttribute() {
		$result = $this->contract->print_data;
		$result['SO_PHU_LUC'] = $this->code;
		$result['NGUOI_DAI_DIEN_CONG_TY'] = mb_strtoupper($this->approver->fullname, "UTF-8");
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $this->approver_role;
		return $result;
	}

	public function getPrintTemplateAttribute() {
        $template = fillReport($this->template, $this->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }
}
