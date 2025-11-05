<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Company;
use App\Product;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Customers\WrServiceContract;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\ProductExportRequest;
use Auth;
use Illuminate\Support\Facades\DB;

class HandOverWork extends BaseModel
{
    protected $fillable = [
        'code',
        'date',
        'reason',
        'note',
        'status',
        'department_id',
        'company_id',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at'
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->save();
        });
    }

    const DANG_TAO = 1;
    const CHO_TP_DUYET = 2;
    const KHONG_DUYET = 3;
    const CHO_TIEP_NHAN = 4;
    const DA_DUYET = 5;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_TP_DUYET,
            'name' => 'Chờ TP duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_TIEP_NHAN,
            'name' => 'Chờ tiếp nhận',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
    ];

    public const METHODS = [
        [
            'id' => 1,
            'name' => 'Đổi người phụ trách'
        ],
        [
            'id' => 2,
            'name' => 'Tiếp tục theo dõi'
        ],
        [
            'id' => 3,
            'name' => 'Bổ sung người phụ trách'
        ]
    ];

    public const REASONS = [
        [
            'id' => 1,
            'name' => 'Nghỉ việc'
        ],
        [
            'id' => 2,
            'name' => 'Chuyển phòng'
        ],
        [
            'id' => 3,
            'name' => 'Chuyển công ty'
        ],
        [
            'id' => 4,
            'name' => 'Chuyển thị trường'
        ]
    ];

    public function generateCode() {
        $this->code = "BGCV-".generateCode(5, $this->id);
        $this->save();
    }

    public function details () {
        return $this->hasMany(HandOverWorkDetail::class, 'hand_over_work_id', 'id');
    }

    public function employees () {
        return $this->hasMany(HandOverWorkDetailEmployee::class, 'hand_over_work_id', 'id');
    }


    public function department ()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function canEdit () {
        return $this->created_by == auth()->user()->id && $this->status == self::DANG_TAO;
    }

    public function canDelete () {
        return $this->created_by == auth()->user()->id && $this->status == self::DANG_TAO;
    }

    public function canApprove() {
        $department_ids = EmployeeManageDepartment::query()->where('employee_id', auth()->user()->id)->pluck('department_id')->toArray();
        return $this->status == self::CHO_TP_DUYET && (in_array($this->department_id, $department_ids) || auth()->user()->hasRole('Super Admin'));
    }

    public function canAcceptance () {
        // lấy các phòng chưa được duyệt
        $isAcceptance = false;
        $department_receiver_ids = HandOverWorkDetailEmployee::query()->where('hand_over_work_id', $this->id)->where('is_acceptance', 0)->pluck('department_receiver_id')->toArray();
        if (count($department_receiver_ids)) {
            $department_ids = EmployeeManageDepartment::query()->where('employee_id', auth()->user()->id)->pluck('department_id')->toArray();
            foreach ($department_receiver_ids as $id) {
                if (in_array($id, $department_ids)) {
                    $isAcceptance = true;
                }
            }
        }
        return $isAcceptance && $this->status == self::CHO_TIEP_NHAN;
    }

    public static function getDataForEdit($id)
    {
        $object = self::where('id', $id)
            ->with([
                'details.employees'
            ])->firstOrFail();
        foreach ($object->details as $detail) {
            foreach ($detail->employees as $employee) {
                $employee->employee_code = $employee->receiver->info->code;
                $employee->employee_name = $employee->receiver->fullname;
                $employee->department_receiver_name = $employee->department_receiver->name;
            }
        }
        return $object;
    }

    public static function searchByFilter($request)
    {
        $result = self::with([
            'employee_create' => withInfo(true),
            'employee_update' => withInfo(true),
            'details.employees'
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }




    public function syncDetails ($details)
    {
        HandOverWorkDetail::query()->where('hand_over_work_id', $this->id)->delete();
        HandOverWorkDetailEmployee::query()->where('hand_over_work_id', $this->id)->delete();
        foreach ($details as $detail) {
            $object = new HandOverWorkDetail();
            $detail['hand_over_work_id'] = $this->id;
            $object->fill($detail);
            $object->save();

            // lưu employees
            if (isset($detail['employees'])) {
                foreach ($detail['employees'] as $employee) {
                    $e = new HandOverWorkDetailEmployee();
                    $employee['hand_over_work_id'] = $this->id;
                    $employee['hand_over_work_detail_id'] = $object->id;
                    $e->fill($employee);
                    $e->save();
                }
            }

        }
    }

    public static function getSellContract ()
    {
        $firms = FirmContract::query()->from('firm_contracts as firm')
        ->where('firm.created_by', auth()->user()->id)->where('firm.status', FirmContract::CO_HIEU_LUC)
        ->select([
            'firm.id as contractable_id',
            'firm.code as contractable_code',
            DB::raw('"App\\Model\\Sale\\Firm\\Contract\\FirmContract" as contractable_type'),
            'firm.customer_id as objectable_id',
            'firm.customer_name as objectable_name',
            'c.code as objectable_code',
            'c.customer_type as objectable_type'
        ])->leftJoin('customers as c', 'c.id', '=', 'firm.customer_id');
        $wr_service_contracts =  WrServiceContract::query()->from('wr_service_contracts as wr')
        ->where('wr.created_by', auth()->user()->id)->where('wr.status', WrServiceContract::CO_HIEU_LUC)
        ->select([
            'wr.id as contractable_id',
            'wr.code as contractable_code',
            DB::raw('"App\\Model\\Customers\\WrServiceContract" as contractable_type'),
            'wr.customer_id as objectable_id',
            'wr.customer_name as objectable_name',
            'c.code as objectable_code',
            'c.customer_type as objectable_type'
        ])->leftJoin('customers as c', 'c.id', '=', 'wr.customer_id');

        return $firms->union($wr_service_contracts)->get();
    }

    public static function getBuyContract ()
    {
        $buy_contract2 = BuyContract2::query()->from('buy_contract2 as bc2')
        ->where('bc2.created_by', auth()->user()->id)->where('bc2.status', 1)
        ->select([
            'bc2.id as contractable_id',
            'bc2.code as contractable_code',
            DB::raw('"App\\Model\\Customers\\WrServiceContract" as contractable_type'),
            'supplier_id as objectable_id',
            'supplier_name as objectable_name',
            'sup.code as objectable_code'
        ])->leftJoin('customers as sup', 'sup.id', '=', 'bc2.supplier_id');

        $inland_buy_contract = InlandBuyContract::query()->from('inland_buy_contracts as ibc')
        ->where('ibc.created_by', auth()->user()->id)->where('ibc.status', 1)
        ->select([
            'ibc.id as contractable_id',
            'ibc.code as contractable_code',
            DB::raw('"App\\Model\\Order\\InlandBuyContract" as contractable_type'),
            'supplier_id as objectable_id',
            'supplier_name as objectable_name',
            'sup.code as objectable_code'
        ])->leftJoin('customers as sup', 'sup.id', '=', 'ibc.supplier_id');

        $inland_buy_contract_new = InlandBuyContractNew::query()->from('inland_buy_contract_news as ibcn')
        ->where('ibcn.created_by', auth()->user()->id)->where('ibcn.status', 1)
        ->select([
            'ibcn.id as contractable_id',
            'ibcn.code as contractable_code',
            DB::raw('"App\\Model\\Order\\InlandBuyContractNew" as contractable_type'),
            'supplier_id as objectable_id',
            'supplier_name as objectable_name',
            'ibcn.code as objectable_code'
        ])->leftJoin('customers as sup', 'sup.id', '=', 'ibcn.supplier_id');

        return $buy_contract2->union($inland_buy_contract)->union($inland_buy_contract_new)->get();
    }






}
