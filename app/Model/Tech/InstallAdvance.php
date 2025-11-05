<?php

namespace App\Model\Tech;
use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use \Carbon\Carbon;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class InstallAdvance extends BaseModel
{
    protected $table = 'install_advances';

	public const DA_DUYET = 1;
	public const CHO_DUYET = 2;
	public const DANG_TAO = 3;
	public const TU_CHOI = 4;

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
		[
            'id' => self::TU_CHOI,
            'name' => 'Từ chối',
            'type' => 'danger'
        ]
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
			$model->part_id = \Auth::user()->info->part_id;
        });
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

	public function install_summary() {
        return $this->belongsTo(InstallSummary::class, 'install_summary_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'install_summary' => function($q) {
                    $q->with([
                        'contract' => function($q) {
							$q->with([
								'employee_create' => withInfo(true)
							]);
						},
						'service_contract' => function($q) {
							$q->with([
								'employee_create' => withInfo(true)
							]);
						},
						'customer' => function($q) {
							$q->select(['id', 'fullname', 'code', 'mobile']);
						},
                    ]);
                },
            ])
            ->first();
        $result = $object->toArray();
        return $result;
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'install_summary' => function($q) {
                    $q->with([
                        'contract' => function($q) {
							$q->with([
								'employee_create' => withInfo(true)
							]);
						},
						'service_contract' => function($q) {
							$q->with([
								'employee_create' => withInfo(true)
							]);
						},
						'customer' => function($q) {
							$q->select(['id', 'fullname', 'code', 'mobile']);
						},
                    ]);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::with([
			'install_summary',
            'employee_create'=> withInfo(true),
            'approver'=> withInfo(true),
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Duyệt đề nghị tạm ứng chi phí lắp đặt')) {
            $result = $result->where('status', '!=', self::DANG_TAO);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

		if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->install_summary)) {
            $ids = InstallSummary::where('code', 'like', '%'.$request->install_summary.'%')
                ->pluck('id')->toArray();
            $result = $result->whereIn('install_summary_id', $ids);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

	public function removeFromDB() {
		$this->delete();
    }

    public function generateCode() {
        $this->code = "ĐNTUCPLĐ-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != self::DANG_TAO && Auth::user()->can('Duyệt đề nghị tạm ứng chi phí lắp đặt')) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == self::CHO_DUYET && Auth::user()->can('Duyệt đề nghị tạm ứng chi phí lắp đặt');
    }

	public function canReject() {
        return $this->status == self::CHO_DUYET && Auth::user()->can('Duyệt đề nghị tạm ứng chi phí lắp đặt');
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return $this->status == self::DANG_TAO && $this->created_by == Auth::user()->id;
    }

	public function send() {
		Notification::sendNotifyWithPermission("Duyệt đề nghị tạm ứng chi phí lắp đặt", route('InstallAdvance.show', $this->id, false), Auth::user()->fullname." vừa gửi đề nghị tạm ứng chi phí lắp đặt <b>".$this->code."</b>");
    }

    public function approve($request) {
		$this->status = self::DA_DUYET;
		$this->approver_id = Auth::user()->id;
		$this->approved_time = Carbon::now();
        $this->comment = $request->comment;
        $this->save();

		Notification::sendNotify($this->created_by, route('InstallAdvance.show', $this->id, false), Auth::user()->fullname." vừa duyệt đề nghị tạm ứng chi phí lắp đặt <b>".$this->code."</b>");
    }

	public function reject($request) {
		$this->status = self::TU_CHOI;
		$this->approver_id = Auth::user()->id;
        $this->comment = $request->comment;
        $this->save();

		Notification::sendNotify($this->created_by, route('InstallAdvance.show', $this->id, false), Auth::user()->fullname." không duyệt đề nghị tạm ứng chi phí lắp đặt <b>".$this->code."</b>");
    }

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::DE_NGHI_TAM_UNG_CHI_PHI_LAP_DAT)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
		$result['DIA_CHI_NGUOI_LAP'] = $this->employee_create->info->address;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['GHI_CHU_DUYET'] = $this->comment;
        $result['NGUOI_DUYET'] = $this->approver ? $this->approver->fullname : '';
        $result['TONG_HOP'] = $this->install_summary->code;
        $result['SO_HOP_DONG'] = $result['HOP_DONG'] = $this->install_summary->req_contract ? $this->install_summary->req_contract->code : '';
		$result['KHACH_HANG'] = $this->install_summary->req_contract ? $this->install_summary->req_contract->customer_name : '';
		$result['LY_DO'] = $this->note;
		$result['SO_TIEN'] = formatCurrency($this->money);
		$result['BANG_CHU'] = ucfirst(convertNumberToWords($this->money));
		$result['THOI_HAN_THANH_TOAN'] = Carbon::parse($this->deadline)->format('d/m/Y');
        return $result;
    }
}
