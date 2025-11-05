<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Model\Common\BenefitRateHasGroupProducts;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Serial;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use App\Product;
use Auth;
use Carbon\Carbon;
use GuzzleHttp\Psr7\UploadedFile;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use stdClass;
use DB;

class WrAssignTask extends BaseModel
{
    // trạng thái phiếu giao việc
    const DANG_GIAO = 1;
    const DANG_NHAP_KET_QUA = 7;
    const DA_NHAP_KET_QUA = 2;
    const DA_DUYET_KET_QUA = 3;
    const CHO_BKS_DUYET = 4;
    const DANG_DE_NGHI_THANH_TOAN = 5;
    const DA_THANH_TOAN = 6;
    const DANG_DUYET_KET_QUA = 8;
    const HUY = 9;

    // trạng thái phiếu duyệt kết quả
    const KQ_DANG_TAO = 3;
    const KQ_CHO_HACH_TOAN = 1;
    const KQ_DA_HACH_TOAN = 2;
    const KQ_CHO_BKS_DUYET = 4;

    // type phiếu giao việc giống hợp đồng
    const HOP_DONG = 1;
    const BAO_HANH = 2;
    const PL_BO_SUNG = 3;
    const LAP_DAT = 4;
    const GIAO_VIEC_KHAC = 5;

    protected $fillable = [
        'id',
        'code',
        'assembly_request_id',
        'wr_service_contract_id',
        'assign_other_request_id',
        'customer_id',
        'customer_contact_id',
        'customer_contact_name',
        'customer_contact_phones',
        'customer_mobile',
        'customer_name',
        'customer_code',
        'delivery_place',
        'status',
        'expected_start_time',
        'expected_end_time',
        'sum_amount_rate_effort',
        'product_export_requests',
        'created_by',
        'updated_by',
        'company_id',
        'department_id',
        'part_id',
        'shift_to',
        'shift_from',
        'type',
        'work_price',
        'performent_work',
        'parent_id',
        'time_to_go',
        'timekeeping_begin_day',
        'full_timekeeper',
        'fixed_position',
        'summary'
    ];

    protected $casts = [
        'summary' => 'json'
    ];

    // trạng thái phiếu giao việc
    public const STATUSES = [
        [
            'id' => self::DANG_GIAO,
            'name' => 'Đang giao',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_NHAP_KET_QUA,
            'name' => 'Đang nhập kết quả',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_NHAP_KET_QUA,
            'name' => 'Đã nhập kết quả',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_DUYET_KET_QUA,
            'name' => 'Đang duyệt kết quả',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_DUYET_KET_QUA,
            'name' => 'Đã duyệt kết quả',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_BKS_DUYET,
            'name' => 'Chờ BKS duyệt kết quả',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_DE_NGHI_THANH_TOAN,
            'name' => 'Đang đề nghị thanh toán',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_THANH_TOAN,
            'name' => 'Đã thanh toán',
            'type' => 'success'
        ],
    ];
    // trạng thái phiếu duyệt kết quả
    public const APPROVE_STATUSES = [
        [
            'id' => self::KQ_CHO_HACH_TOAN,
            'name' => 'Chờ hạch toán',
            'type' => 'warning'
        ],
        [
            'id' => self::KQ_CHO_BKS_DUYET,
            'name' => 'Chờ BKS duyệt kết quả',
            'type' => 'warning'
        ],
        [
            'id' => self::KQ_DA_HACH_TOAN,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
        [
            'id' => self::KQ_DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
    ];

    public const TYPES = [
        '0' => 'Bảo hành',
        '1' => 'Sửa chữa',
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->company_id = Auth::user()->info->company_id;
            $model->department_id = Auth::user()->info->department_id;
            $model->save();
        });
    }

    // có parent là phiếu duyệt kết quả
    public function parent () {
        return $this->belongsTo(WrAssignTask::class, 'parent_id', 'id');
    }

    public function wr_import_result()
    {
        return $this->hasOne(WrImportResult::class, 'wr_assign_task_id');
    }

    public function wr_service_contract()
    {
        return $this->belongsTo(WrServiceContract::class, 'wr_service_contract_id', 'id');
    }

    public function assembly_request()
    {
        return $this->belongsTo(AssemblyRequest::class, 'assembly_request_id', 'id');
    }

    public function assign_other_request()
    {
        return $this->belongsTo(AssignOtherRequest::class, 'assign_other_request_id', 'id');
    }

    public function product_warrantys()
    {
        return $this->hasMany(WrAssignTaskProduct::class, 'wr_assign_task_id', 'id')->where('handle_type', WrAssignTaskProduct::WARRANTY);
    }

    public function product_repairs()
    {
        return $this->hasMany(WrAssignTaskProduct::class, 'wr_assign_task_id', 'id')->where('handle_type', WrAssignTaskProduct::REPAIR);
    }

    public function extend_products()
    {
        return $this->hasMany(WrAssignTaskExtendProduct::class, 'wr_assign_task_id', 'id');
    }

    public function product_services()
    {
        return $this->hasMany(WrAssignTaskProductService::class, 'wr_assign_task_id', 'id');
    }

    public function product_items()
    {
        return $this->hasMany(WrAssignTaskProductItem::class, 'wr_assign_task_id', 'id');
    }

    public function extend_product_services()
    {
        return $this->hasMany(WrAssignTaskExtendProductService::class, 'wr_assign_task_id', 'id');
    }

    public function extend_product_items()
    {
        return $this->hasMany(WrAssignTaskExtendProductServiceItem::class, 'wr_assign_task_id', 'id');
    }

    public function costs()
    {
        return $this->hasMany(WrAssignTaskCost::class, 'wr_assign_task_id', 'id');
    }

    public function revenue_costs () {
        return $this->hasMany(WrAssignTaskRevenueCost::class, 'wr_assign_task_id', 'id');
    }

    public function merchandises()
    {
        return $this->hasMany(WrAssignTaskMerchandise::class, 'wr_assign_task_id', 'id');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function assembly() {
        return $this->hasMany(WrAssignTaskAssemble::class, 'wr_assign_task_id', 'id');
    }

    public function work_p12 () {
        return $this->hasMany(WrAssignTaskP12Work::class, 'wr_assign_task_id', 'id');
    }

    public function work_p3 () {
        return $this->hasMany(WrAssignTaskP3Work::class, 'wr_assign_task_id', 'id');
    }

    public function executors () {
        return $this->hasMany(WrAssignTaskExecutor::class, 'wr_assign_task_id', 'id');
    }

    public function timesheets () {
        return $this->hasMany(WrAssignTaskTimesheet::class, 'wr_assign_task_id', 'id');
    }

    public function generateCode($param_text = '')
    {
        $text = $param_text ?: 'PGV';
        $this->code = Auth::user()->info->company->code . "." . $text . "." . date("Y") . generateCode(6, $this->id);
        $this->save();
    }

    public static function getDataExecutor ($employee_ids) {
        $data = WrAssignTaskExecutor::query()->from('wr_assign_task_executors as wrate')
        ->select('wrate.employee_id', 'wrate.wr_assign_task_id', 'wrat.code')
        ->leftJoin('wr_assign_tasks as wrat', 'wrate.wr_assign_task_id', '=', 'wrat.id')
        ->whereIn('wrate.employee_id', $employee_ids)
        ->where('wrat.status', WrAssignTask::DANG_GIAO)
        ->whereNull('wrat.parent_id')
        ->get();
        $wr_assigns = [];
        foreach ($data as $item) {
            if (isset($wr_assigns[$item->employee_id])) {
                array_push($wr_assigns[$item->employee_id], [
                    'id' => $item->wr_assign_task_id,
                    'code' => $item->code
                ]);
            } else {
                $wr_assigns[$item->employee_id][] = [
                    'id' => $item->wr_assign_task_id,
                    'code' => $item->code
                ];
            }
        }
        return $wr_assigns;
    }

    public function canImportResult()
    {
        return true;
        $hasExecutors = true;
        if(! WrAssignTaskExecutor::query()->where('wr_assign_task_id', $this->id)->exists()) {
            $hasExecutors = false;
        }

        $wr_assign_task_ids = WrAssignTaskExecutor::where('employee_id', auth()->user()->id)->pluck('wr_assign_task_id')->toArray();
        if (auth()->user()->hasRole('Super Admin')) return true;
        return $this->status == self::DANG_GIAO && $this->has_assign_business && $hasExecutors && (( in_array($this->id, $wr_assign_task_ids)  || auth()->user()->can('Nhập kết quả thực hiện')));
    }

    public function canDelete () {
        return $this->status == WrAssignTask::DANG_GIAO && (auth()->user()->id == $this->created_by || auth()->user()->hasRole('Super Admin')) && ! $this->has_assign_business;
    }

    public function canBKSApproveResult ()
    {
        return $this->parent_id && $this->status == self::KQ_CHO_BKS_DUYET && auth()->user()->can('Ban kiểm soát duyệt kết quả giao việc');
    }

    public function canAccountingService ()
    {
        // return auth()->user()->hasRole('Super Admin');
        return $this->parent_id && $this->status == self::KQ_CHO_HACH_TOAN && auth()->user()->can('Kế toán kho') && auth()->user()->info->company_id == $this->company_id;
    }

    public function canEdit () {
        return $this->parent_id && $this->status == WrAssignTask::KQ_DANG_TAO && auth()->user()->id == $this->created_by;
    }


    public static function searchByFilter($request, $request_type = '')
    {
        $query = WrAssignTask::query()->where('status', '!=', WrAssignTask::HUY)->with([
            'wr_service_contract.employee_create',
            'employee_create',
            'executors.employee.info',
            'assembly_request.employee_create',
            'assign_other_request.employee_create'
        ]);
        $permissions = [];
        if ($request_type == 'assign_task') {
            $query->whereNull('parent_id');
            $permissions = [
                'is_all_company' => 'Xem phiếu giao việc theo tổng công ty',
                'is_company' => 'Xem phiếu giao việc theo công ty',
                'is_department' => 'Xem phiếu giao việc theo phòng ban'
            ];
        } elseif ($request_type == 'approve_result') {
            $query->whereNotNull('parent_id');
            $permissions = [
                'is_all_company' => 'Xem phiếu duyệt kết quả theo tổng công ty',
                'is_company' => 'Xem phiếu duyệt kết quả theo công ty',
                'is_department' => 'Xem phiếu duyệt kết quả theo phòng ban'
            ];
        }

        if ($request->type == 'all') {
            if ($request_type == 'assign_task') {
                if (auth()->user()->can($permissions['is_all_company'])) {
                } else if (auth()->user()->can($permissions['is_company'])) {
                    $query = $query->where(function ($qu) {
                        $qu->orWhere(function($q) {
                            $q->where('company_id', auth()->user()->info->company_id);
                        })
                        ->orWhere(function ($q2) {
                            $q2->where('created_by', auth()->user()->id);
                        });
                    });
                } else if (auth()->user()->can($permissions['is_department'])) {
                    $department_ids = EmployeeManageDepartment::query()
                            ->where('employee_id', auth()->user()->id)
                            ->where('company_id', auth()->user()->info->company_id)
                            ->pluck('department_id')->toArray();

                    $query = $query->where(function ($qu)  use ($department_ids) {
                        $qu->orWhere(function($q)  use ($department_ids) {
                            $q->whereIn('department_id', $department_ids);
                        })
                        ->orWhere(function ($q2) {
                            $q2->where('created_by', auth()->user()->id);
                        });
                    });
                } else if(WrAssignTaskExecutor::where('employee_id', auth()->user()->id)->exists() || auth()->user()->can('Nhập kết quả thực hiện')) {
                    $wr_assign_task_ids =  WrAssignTaskExecutor::where('employee_id', auth()->user()->id)->pluck('wr_assign_task_id')->toArray();
                    $query = $query->where(function ($qu)  use ($wr_assign_task_ids) {
                        $qu->orWhere(function($q)  use ($wr_assign_task_ids) {
                            $q->whereIn('id', $wr_assign_task_ids);
                        })
                        ->orWhere(function ($q2) {
                            $q2->where('created_by', auth()->user()->id);
                        });
                    });
                } else {
                    $query->where('created_by', auth()->user()->id);
                }
            } else {
                if (auth()->user()->can($permissions['is_all_company'])) {
                } else if (auth()->user()->can($permissions['is_company'])) {
                    $query = $query->where('company_id', auth()->user()->info->company_id);
                } else if (auth()->user()->can($permissions['is_department'])) {
                    $department_ids = EmployeeManageDepartment::query()
                            ->where('employee_id', auth()->user()->id)
                            ->where('company_id', auth()->user()->info->company_id)
                            ->pluck('department_id')->toArray();

                    $query = $query->where('department_id', $department_ids);
                } else if (auth()->user()->can('Kế toán kho')) {
                    $query->where('status', WrAssignTask::KQ_CHO_HACH_TOAN)->where('company_id', auth()->user()->info->company_id);
                } else {
                    $query->where('created_by', auth()->user()->id);
                }
                $query->where(function ($qu) {
                    $qu->where('status', '!=', self::KQ_DANG_TAO)->orWhere(function ($q) {
                        $q->where('created_by', auth()->user()->id)->where('status', self::KQ_DANG_TAO);
                    });
                });
            }
        } else if ($request->type == 'index') {
            $query->where('created_by', auth()->user()->id);
        } else if ($request->type == 'waiting_import_result') {
            $wr_assign_task_ids = WrAssignTaskExecutor::where('employee_id', auth()->user()->id)->pluck('wr_assign_task_id')->toArray();
            $query->whereIn('id', $wr_assign_task_ids);
        } else if ($request->type == 'wait_accounting_service' && auth()->user()->can('Kế toán kho')) {
            $query->where('status', WrAssignTask::KQ_CHO_HACH_TOAN)->where('company_id', auth()->user()->info->company_id);
        } else if ($request->type == 'bks_approve_result') {
            $query->where('status', WrAssignTask::CHO_BKS_DUYET);
        } else {
            $query->where('created_by', auth()->user()->id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->wr_assign_task_code)) {
            $ids = WrAssignTask::whereHas('parent', function($q) use ($request) {
                $q->where('code', 'like', '%' . $request->wr_assign_task_code . '%');
            })->pluck('id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (!empty($request->wr_service_contract_code)) {
            $wr_service_contract_ids = WrServiceContract::where('code', 'like', '%' . $request->wr_service_contract_code . '%')->pluck('id')->toArray();
            $firm_contract_ids = FirmContract::where('code', 'like', '%' . $request->wr_service_contract_code . '%')->pluck('id')->toArray();
            $assembly_request_ids = AssemblyRequest::whereIn('firm_contract_id', $firm_contract_ids)->pluck('id')->toArray();
            $query->where(function($q) use ($wr_service_contract_ids, $assembly_request_ids) {
                $q->whereIn('wr_service_contract_id', $wr_service_contract_ids)->orWhereIn('assembly_request_id', $assembly_request_ids);
            });
        }

        if (!empty($request->request_code)) {
            $ids = AssemblyRequest::where('code', 'like', '%' . $request->request_code . '%')->pluck('id')->toArray();
            $id2s = AssignOtherRequest::where('code', 'like', '%' . $request->request_code . '%')->pluck('id')->toArray();
            $query->whereIn('assembly_request_id', array_merge($ids, $id2s));
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->requester_id)) {
            $wr_service_contract_ids = WrServiceContract::query()->where('created_by', $request->requester_id)->pluck('id')->toArray();
            $query->whereIn('wr_service_contract_id', $wr_service_contract_ids);
        }

        if (!empty($request->expected_start_time)) {
            $query->whereDate('expected_start_time', '>=', Carbon::createFromFormat('d/m/Y', $request->expected_start_time)->format('Y-m-d'));
        }

        if (!empty($request->expected_end_time)) {
            $query->whereDate('expected_end_time', '<=',  Carbon::createFromFormat('d/m/Y', $request->expected_end_time)->format('Y-m-d'));
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        if (!empty($request->executor)) {
            $wr_assign_ids = WrAssignTaskExecutor::where('employee_id', $request->executor)->pluck('wr_assign_task_id')->toArray();
            $query->whereIn('id', $wr_assign_ids);
        }

        if (!empty($request->company)) {
            $wr_service_contract_ids = WrServiceContract::query()->where('company_id', $request->company)->pluck('id')->toArray();
            $query->whereIn('wr_service_contract_id', $wr_service_contract_ids);
        }

        if (!empty($request->department)) {
            $wr_service_contract_ids = WrServiceContract::query()->where('department_id', $request->department)->pluck('id')->toArray();
            $query->whereIn('wr_service_contract_id', $wr_service_contract_ids);
        }

        return $query;
    }

    /**
     * @param $data
     * @return array
     */
    public static function mapImportResult ($data) {
        // $object = $data->toArray();
        $extend_products = $data->extend_products->filter(function($product) {
            return $product->can_assign_task;
        })->values()->toArray();
        $product_repairs = $data->product_repairs->filter(function($product_repair) {
            return $product_repair->can_assign_task;
        })->values()->toArray();
        $assembly = $data->assembly->filter(function($item) {
            return $item->qty > 0;
        })->values()->toArray();
        $object = $data->toArray();
        $object['extend_products'] = $extend_products;
        $object['product_repairs'] = $product_repairs;
        $object['assembly'] = $assembly;
        $wr_import_result = $object['wr_import_result'];

        $wr_ir_items = WrImportResultItem::query()->where('wr_import_result_id', $wr_import_result['id'])->where('type', 1)->pluck('delivery_qty', 'product_id')->toArray();
        foreach ($object['product_warrantys'] as $key => $product) {
            $device_errors = $product['product_device_errors'];
            $device_error_ids = [];
            foreach ($device_errors as $device_error) {
                $device_error_ids[] = $device_error['device_error_id'];
            }
            $wr_ir_product = null;
            $wr_ir_products = WrImportResultProduct::query()->where('type', 1)

            ->where('wr_import_result_id', $wr_import_result['id'])
            ->where('product_id', $product['product_id']);

            if ($product['serial']) {
                $wr_ir_products->where('product_type', $product['type'])->where('serial_old', $product['serial_old']);
            }
            $wr_ir_products = $wr_ir_products->get();
            foreach ($wr_ir_products as $item) {
                $_device_error_ids = $item->product_device_errors()->pluck('device_error_id')->toArray();
                if (!array_diff($device_error_ids, $_device_error_ids) && !array_diff($_device_error_ids, $device_error_ids)) {
                    $wr_ir_product = $item;
                }
            }


            $object['product_warrantys'][$key]['is_completed'] = (bool)$wr_ir_product->is_completed ?? 0;
            $object['product_warrantys'][$key]['note_import_result'] = $wr_ir_product->note ?? '';
            $object['product_warrantys'][$key]['serial'] = $wr_ir_product->serial ?? '';
            $object['product_warrantys'][$key]['serial_id'] = $wr_ir_product->serial_id ?? '';
            $object['product_warrantys'][$key]['serial_old'] = $wr_ir_product->serial_old ?? '';
            $object['product_warrantys'][$key]['benefit_rate'] = $product['benefit_rate'] != 0 ? $product['benefit_rate'] : '';
            $object['product_warrantys'][$key]['rate_effort_approve'] = $product['rate_effort_approve'] != 0 ? $product['rate_effort_approve'] : '';
            $object['product_warrantys'][$key]['rate_effort_result'] = $product['rate_effort_result'] != 0 ? $product['rate_effort_result'] : '';

            foreach ($product['services'] as $key1 => $service) {
                $object['product_warrantys'][$key]['services'][$key1]['is_completed'] = (bool)$wr_ir_product->is_completed ?? 0;
                $wr_ir_service = WrImportResultService::query()->where('service_name', $service['cost_name'])
                    ->where('wr_import_result_id', $wr_import_result['id'])->where('type', 1);
                if ($product['serial']) {
                    $wr_ir_service->where('serial_old', $product['serial_old']);
                }
                $wr_ir_service = $wr_ir_service->first();
                $object['product_warrantys'][$key]['services'][$key1]['outsourcing_price'] = $wr_ir_service->price;
                $object['product_warrantys'][$key]['services'][$key1]['attachment'] = $wr_ir_service->attachment;

                $wr_contract_prod_service = WrServiceContractProductService::query()->from('wr_service_contract_product_services as wrscps')
                    ->where('wrscps.wr_service_contract_id', $object['wr_service_contract_id'])
                    ->leftJoin('wr_service_contract_products as wrscp', 'wrscp.id', '=', 'wrscps.wr_service_contract_product_id')
                    ->where('wrscps.cost_name', $service['cost_name']);
                if ($product['serial']) {
                    $wr_contract_prod_service->where('wrscp.serial_old', $product['serial_old']);
                }
                $wr_contract_prod_service = $wr_contract_prod_service->first();
                $object['product_warrantys'][$key]['services'][$key1]['cost_price'] = $wr_contract_prod_service->price;
                $object['product_warrantys'][$key]['services'][$key1]['sell_price'] = $wr_contract_prod_service->sell_price;
            }

            foreach ($product['items'] as $key2 => $item) {
                $delivery_qty = 0;
                if (isset($wr_ir_items[$item['product_id']])) {
                    $delivery_qty = min($wr_ir_items[$item['product_id']], $item['qty']);
                    $wr_ir_items[$item['product_id']] -= $delivery_qty;
                }

                $object['product_warrantys'][$key]['items'][$key2]['is_completed'] = (bool)$wr_ir_product->is_completed ?? 0;
                $object['product_warrantys'][$key]['items'][$key2]['delivery_customer_qty'] = $delivery_qty;
            }

        }

        $wr_ir_items = WrImportResultItem::query()->where('wr_import_result_id', $wr_import_result['id'])->where('type', 2)->pluck('delivery_qty', 'product_id')->toArray();
        foreach ($object['product_repairs'] as $key => $product) {
            $device_errors = $product['product_device_errors'];
            $device_error_ids = [];
            foreach ($device_errors as $device_error) {
                $device_error_ids[] = $device_error['device_error_id'];
            }
            $wr_ir_product = null;
            $wr_ir_products = WrImportResultProduct::query()->where('type', 2)

            ->where('wr_import_result_id', $wr_import_result['id'])
            ->where('product_id', $product['product_id']);

            if ($product['serial']) {
                $wr_ir_products->where('product_type', $product['type'])->where('serial_old', $product['serial_old']);
            }
            $wr_ir_products = $wr_ir_products->get();

            foreach ($wr_ir_products as $item) {
                $_device_error_ids = $item->product_device_errors()->pluck('device_error_id')->toArray();
                if (!array_diff($device_error_ids, $_device_error_ids) && !array_diff($_device_error_ids, $device_error_ids)) {
                    $wr_ir_product = $item;
                }
            }

            $object['product_repairs'][$key]['is_completed'] = (bool)$wr_ir_product->is_completed ?? 0;
            $object['product_repairs'][$key]['note_import_result'] = $wr_ir_product->note ?? '';
            $object['product_repairs'][$key]['serial'] = $wr_ir_product->serial ?? '';
            $object['product_repairs'][$key]['serial_id'] = $wr_ir_product->serial_id ?? '';
            $object['product_repairs'][$key]['serial_old'] = $wr_ir_product->serial_old ?? '';
            $object['product_repairs'][$key]['benefit_rate'] = $product['benefit_rate'] != 0 ? $product['benefit_rate'] : '';
            $object['product_repairs'][$key]['rate_effort_approve'] = $product['rate_effort_approve'] != 0 ? $product['rate_effort_approve'] : '';
            $object['product_repairs'][$key]['rate_effort_result'] = $product['rate_effort_result'] != 0 ? $product['rate_effort_result'] : '';

            foreach ($product['services'] as $key1 => $service) {
                $object['product_repairs'][$key]['services'][$key1]['is_completed'] = (bool)$wr_ir_product->is_completed ?? '';
                $wr_ir_service = WrImportResultService::query()->where('service_name', $service['cost_name'])
                ->where('wr_import_result_id', $wr_import_result['id'])->where('type', 2);
                if ($product['serial']) {
                    $wr_ir_service->where('serial_old', $product['serial_old']);
                }
                $wr_ir_service = $wr_ir_service->first();

                $object['product_repairs'][$key]['services'][$key1]['outsourcing_price'] = $wr_ir_service->price;
                $object['product_repairs'][$key]['services'][$key1]['attachment'] = $wr_ir_service->attachment;

                $wr_contract_prod_service = WrServiceContractProductService::query()->from('wr_service_contract_product_services as wrscps')
                    ->where('wrscps.wr_service_contract_id', $object['wr_service_contract_id'])
                    ->leftJoin('wr_service_contract_products as wrscp', 'wrscp.id', '=', 'wrscps.wr_service_contract_product_id')
                    ->where('wrscps.cost_name', $service['cost_name']);
                if ($product['serial']) {
                    $wr_contract_prod_service->where('wrscp.serial_old', $product['serial_old']);
                }
                $wr_contract_prod_service = $wr_contract_prod_service->first();
                $object['product_repairs'][$key]['services'][$key1]['cost_price'] = $wr_contract_prod_service->price;
                $object['product_repairs'][$key]['services'][$key1]['sell_price'] = $wr_contract_prod_service->sell_price;
            }

            foreach ($product['items'] as $key2 => $item) {
                $delivery_qty = 0;
                if (isset($wr_ir_items[$item['product_id']])) {
                    $delivery_qty = min($wr_ir_items[$item['product_id']], $item['qty']);
                    $wr_ir_items[$item['product_id']] -= $delivery_qty;
                }
                $object['product_repairs'][$key]['items'][$key2]['is_completed'] = (bool)$wr_ir_product->is_completed ?? 0;
                $object['product_repairs'][$key]['items'][$key2]['delivery_customer_qty'] = $delivery_qty;
            }

        }

        if (isset($object['extend_products'])) {
            foreach ($object['extend_products'] as $key => $extend) {
                $wr_ir_product = WrImportResultProduct::query()
                ->where('type', 2)
                ->where('wr_import_result_id', $wr_import_result['id'])
                ->where('product_id', $extend['product_id'])
                ->whereNull('device_error_id');
                if ($extend['serial']) {
                    $wr_ir_product->where('product_type', $extend['type'])->where('serial_old', $extend['serial_old']);
                }
                $wr_ir_product = $wr_ir_product->first();

                $object['extend_products'][$key]['is_completed'] = (bool)$wr_ir_product->is_completed;
                $object['extend_products'][$key]['note_import_result'] = (bool)$wr_ir_product->note;
                $object['extend_products'][$key]['serial'] = $wr_ir_product->serial;
                $object['extend_products'][$key]['serial_old'] = $wr_ir_product->serial_old;
                $object['extend_products'][$key]['serial_id'] = $wr_ir_product->serial_id;
                foreach ($extend['services'] as $key1 => $service) {
                    $object['extend_products'][$key]['services'][$key1]['is_completed'] = (bool)$wr_ir_product->is_completed;
                    $wr_ir_items = WrImportResultItem::query()->where('wr_import_result_id', $wr_import_result['id'])->where('type', 2)->pluck('delivery_qty', 'product_id')->toArray();
                    $object['extend_products'][$key]['services'][$key1]['rate_effort_approve'] = $service['rate_effort_approve'] != 0 ? $service['rate_effort_approve'] : '';
                    $object['extend_products'][$key]['services'][$key1]['rate_effort_result'] = $service['rate_effort_result'] != 0 ? $service['rate_effort_result'] : '';
                    $object['extend_products'][$key]['services'][$key1]['benefit_coefficient'] = $service['benefit_coefficient'] != 0 ? $service['benefit_coefficient'] : '';
                    foreach ($service['products'] as $key2 => $product) {
                        $delivery_qty = 0;
                        if (isset($wr_ir_items[$product['product_id']])) {
                            $delivery_qty = min($wr_ir_items[$product['product_id']], $product['qty']);
                            $wr_ir_items[$product['product_id']] -= $delivery_qty;
                        }
                        $object['extend_products'][$key]['services'][$key1]['products'][$key2]['is_completed'] = (bool)$wr_ir_product->is_completed ?? 0;
                        $object['extend_products'][$key]['services'][$key1]['products'][$key2]['delivery_customer_qty'] = $delivery_qty;
                    }
                }
            }
        }

        // lắp đặt bàn giao
        $object['assembly'] = WrImportResultProduct::query()->where('type', 3)->where('wr_import_result_id', $wr_import_result['id'])->where('is_completed', 1)->get();
        foreach ($object['assembly'] as $key => $product) {
            $object['assembly'][$key]['benefit_rate'] = $product['benefit_rate'] != 0 ? $product['benefit_rate'] : BenefitRateHasGroupProducts::getCoefficientOfProduct($product['product_id']);
            $object['assembly'][$key]['rate_effort_approve'] = $product['rate_effort_approve'] != 0 ? $product['rate_effort_approve'] : '';
            $object['assembly'][$key]['rate_effort_result'] = $product['rate_effort_result'] != 0 ? $product['rate_effort_result'] : '';
            $object['assembly'][$key]['qty'] = 1;
        }

        // hàng bán thêm
        foreach ($object['merchandises'] as $key => $merchandise) {
            $wr_ir_item = WrImportResultItem::query()->where('type', 3)
            ->where('wr_import_result_id', $wr_import_result['id'])->where('product_id', $merchandise['product_id'])->first();
            $object['merchandises'][$key]['delivery_staff_qty'] = $wr_ir_item->qty;
            $object['merchandises'][$key]['delivery_customer_qty'] = $wr_ir_item->delivery_qty;
            $object['merchandises'][$key]['staff_reimport_qty'] = $wr_ir_item->qty - $wr_ir_item->delivery_qty;
        }

        foreach ($wr_import_result->works as $wr_work) {
            if ($object['work_p3']) {
                foreach ($object['work_p3'] as $key => $work) {
                    if ($wr_work->work_name == $work['work_name']) {
                        $object['work_p3'][$key]['is_completed'] = (bool)$wr_work->is_completed ?? 0;
                    } else {
                        $exists = !empty(array_filter($object['work_p3'], function($item) use ($wr_work) {
                            return $wr_work->work_name == $item['work_name'];
                        }));
                        if (!$exists) {
                            $object['work_p3'][] = $wr_work;
                        }
                    }
                }
            } else {
                $object['work_p3'][] = $wr_work;
            }
        }
        // foreach ($object['work_p3'] as $key => $work) {
        //     $wr_ir_item = WrImportResultWork::query()
        //         ->where('wr_import_result_id', $wr_import_result['id'])->where('work_name', $work['work_name'])->first();
        //     $object['work_p3'][$key]['is_completed'] = (bool)$wr_ir_item->is_completed ?? 0;
        // }

        // người thực hiện
        foreach ($object['executors'] as $key => $executor) {
            $wr_executor = WrImportResultExecutor::query()->where('employee_id', $executor['employee_id'])->where('wr_import_result_id', $wr_import_result['id'])->first();
            $object['executors'][$key]['real_work'] = $wr_executor->rate_effort ?? 0;
        }

        // chi phí
        foreach ($object['costs'] as $key => $cost) {
            $wr_ir_cost = WrImportResultCost::query()
            ->where('wr_import_result_id', $wr_import_result['id'])->where('cost_id', $cost['cost_id'])->where('type', 1)->first();
            $object['costs'][$key]['real_price'] = $wr_ir_cost['price'];
            $object['costs'][$key]['suggest_price'] = $wr_ir_cost['price'];
            $object['costs'][$key]['note_import_result'] = $wr_ir_cost['note'];
            $object['costs'][$key]['attachment'] = $wr_ir_cost['attachment'];
        }
        foreach ($object['revenue_costs'] as $key => $cost) {
            $wr_ir_cost = WrImportResultCost::query()
                ->where('wr_import_result_id', $wr_import_result['id'])->where('cost_id', $cost['cost_id'])->where('type', 2)->first();
            $object['revenue_costs'][$key]['is_completed'] = (bool)$wr_ir_cost->is_completed ?? 0;
        }
        $object['attachments'] = json_decode($wr_import_result['attachments']);

        return $object;

    }

    /**
     * @param $products
     * @param $handle_type
     */
    public function syncProduct($products, $handle_type)
    {
        $wrAssignTaskProductIds = WrAssignTaskProduct::where('wr_assign_task_id', $this->id)
            ->where('handle_type', $handle_type)->pluck('id')->toArray();
        WrAssignTaskProductItem::whereIn('wr_assign_task_product_id', $wrAssignTaskProductIds)->delete();
        WrAssignTaskProductService::whereIn('wr_assign_task_product_id', $wrAssignTaskProductIds)->delete();
        WrAssignTaskProductDeviceError::whereIn('wr_assign_task_product_id', $wrAssignTaskProductIds)->delete();
        WrAssignTaskProduct::whereIn('id', $wrAssignTaskProductIds)->delete();
        if ($this->status == self::KQ_CHO_HACH_TOAN && $this->parent_id) {
            $product_type = ['tool_and_device', 'product', 'tool', 'accessories'];
            $request = [
                'customer_id' => $this->customer_id
            ];
            $list_product_export_of_customer = ProductExportRequest::getReportDetailData3($request, $product_type);
        }
        foreach ($products as $product) {
            $product['wr_assign_task_id'] = $this->id;
            $product['handle_type'] = $handle_type;
            $wrAssignTaskProduct = new WrAssignTaskProduct();
            $wrAssignTaskProduct->fill($product);

            if($this->status == self::KQ_CHO_HACH_TOAN && $this->parent_id && isset($product['serial'])) {
                if(isset($product['serial_id'])) {
                    $serial = Serial::query()->find($product['serial_id']);
                    if (!$serial) {
                        $product['serial_id'] = null;
                    }
                }
                if(@$product['serial_id']) {
                    // $serial = Serial::query()->find($product['serial_id']);
                    $exist_serial = Serial::where('serial', $product['serial'])->where('status', Serial::STATUS_DANG_SU_DUNG)->exists();
                    // th đổi serial khác
                    // đổi tt serial cũ về ngừng sử dụng
                    // thêm serial mới này vào
                    if(isset($serial) && $product['serial'] != $serial->serial) {
                        $serialAdd = Serial::insertSerial($product, $this->customer_id);
                        $serialAdd->parent_id = $serial->id;
                        $serialAdd->invoiceable_id = @$serial['invoiceable_id'] ?? null;
                        $serialAdd->invoiceable_type = @$serial['invoiceable_type'] ?? null;
                        $serialAdd->save();

                        $wrAssignTaskProduct->serial_id = $serialAdd->id;
                        $wrAssignTaskProduct->serial = $serialAdd->serial;

                        if(!$exist_serial) {
                            $serial->status = Serial::STATUS_NGUNG_SU_DUNG;
                            $serial->save();
                        }
                    }
                } else {
                    $list_product_export = DB::query()->fromSub($list_product_export_of_customer, 'subquery')
                                                ->where('product_id', $product['product_id'])
                                                ->get();

                    $list_product_export = $list_product_export->map(function ($item) {
                        $newItem = new stdClass;
                        $newItem->product_id = $item->product_id;
                        $newItem->product_name = $item->product_name;
                        $newItem->customer_id = $item->customer_id;
                        $newItem->qty = $item->exported_qty;
                        $newItem->invoiceable_id = $item->parent_id;
                        $newItem->invoiceable_type = $item->type == 'borrow' ? (BorrowSellRequest:: class) : (ProductExportRequest::class);
                        return $newItem;
                    });

                    $list_serial = Serial::where('product_type', 'tp')->where('status', Serial::STATUS_DANG_SU_DUNG)->where('customer_id', $this->customer_id)->where('product_id', $product['product_id'])->select(
                        'product_id',
                        'product_name',
                        'customer_id',
                        DB::raw("COUNT(*) as qty"),
                        'invoiceable_id',
                        'invoiceable_type'
                    )->groupBy('product_id', 'product_name', 'customer_id', 'invoiceable_id', 'invoiceable_type')->get();
                    $list_serial = $list_serial->map(function($item) {
                        $newItem = new stdClass;
                        $newItem->product_id = $item->product_id;
                        $newItem->product_name = $item->product_name;
                        $newItem->customer_id = $item->customer_id;
                        $newItem->qty = $item->qty;
                        $newItem->invoiceable_id = $item->invoiceable_id;
                        $newItem->invoiceable_type = $item->invoiceable_type;
                        return $newItem;
                    });

                    $list_product_export_has_not_serial = $list_product_export->reject(function ($item) use ($list_serial) {
                        return $list_serial->contains($item);
                    });

                    $serialAdd = Serial::insertSerial($product, $this->customer_id);
                    if (count($list_product_export_has_not_serial) > 0) {
                        $serialAdd->invoiceable_id = $list_product_export_has_not_serial->first()->invoiceable_id;
                        $serialAdd->invoiceable_type = $list_product_export_has_not_serial->first()->invoiceable_type;
                        $serialAdd->save();
                    }

                    $wrAssignTaskProduct->serial_id = $serialAdd->id;
                    $wrAssignTaskProduct->serial = $serialAdd->serial;
                }
            }

            $wrAssignTaskProduct->save();

            if (!empty($product['product_device_errors'])) {
                $items = $product['product_device_errors'];
                foreach ($items as $item) {
                    $wrAssignTaskProductError = new WrAssignTaskProductDeviceError();
                    $wrAssignTaskProductError->wr_assign_task_id = $this->id;
                    $wrAssignTaskProductError->wr_assign_task_product_id = $wrAssignTaskProduct->id;
                    $wrAssignTaskProductError->device_error_name = $item['device_error_name'] ?? '';
                    $wrAssignTaskProductError->device_error_id = $item['device_error_id'];
                    $wrAssignTaskProductError->save();
                }
            }
            if (!empty($product['items'])) {
                $items = $product['items'];
                foreach ($items as $item) {
                    $item['wr_assign_task_product_id'] = $wrAssignTaskProduct->id;
                    $item['wr_assign_task_id'] = $this->id;
                    $p = Product::query()->with(['model'])->find($item['product_id']);
                    $item['model_id'] = $p->model_id;
                    $item['model_name'] = $p->model->name;
                    $wrAssignTaskProductItem = new WrAssignTaskProductItem();
                    $wrAssignTaskProductItem->fill($item);
                    $wrAssignTaskProductItem->save();
                }
            }
            if (!empty($product['services'])) {
                $services = $product['services'];
                foreach ($services as $service) {
                    $service['wr_assign_task_product_id'] = $wrAssignTaskProduct->id;
                    $service['wr_assign_task_id'] = $this->id;
                    $service['approve_price'] = $service['payed_price'] ?? 0;
                    $wrAssignTaskProductService = new WrAssignTaskProductService();
                    $wrAssignTaskProductService->fill($service);
                    if (isset($service['attachment'])) {
                        if (is_object($service['attachment']) && get_class($service['attachment']) == UploadedFile::class) {
                            $s3Client = new CmcS3Helper();
                            $file = $service['attachment'];
                            $result = $s3Client->putFile($file, 'wr_assign_task_services');
                            if ($result) $wrAssignTaskProductService->attachment = $result;
                        } else {
                            $wrAssignTaskProductService->attachment = $service['attachment'];
                        }
                    }
                    $wrAssignTaskProductService->save();
                }
            }
        }
    }

    /**
     * @param $extend_products
     */
    public function syncExtendProducts($extend_products)
    {
        $wrAssignTaskExtendProductIds = WrAssignTaskExtendProduct::where('wr_assign_task_id', $this->id)->pluck('id')->toArray();
        $wrAssignTaskExtendProductServiceIds = WrAssignTaskExtendProductService::whereIn('wr_assign_task_extend_product_id', $wrAssignTaskExtendProductIds)->pluck('id')->toArray();
        WrAssignTaskExtendProductServiceItem::whereIn('wr_assign_task_extend_product_service_id', $wrAssignTaskExtendProductServiceIds)->delete();
        WrAssignTaskExtendProductService::whereIn('id', $wrAssignTaskExtendProductServiceIds)->delete();
        WrAssignTaskExtendProduct::whereIn('id', $wrAssignTaskExtendProductIds)->delete();
        if ($this->status == self::KQ_CHO_HACH_TOAN && $this->parent_id) {
            $product_type = ['tool_and_device', 'product', 'tool', 'accessories'];
            $request = [
                'customer_id' => $this->customer_id
            ];
            $list_product_export_of_customer = ProductExportRequest::getReportDetailData2($request, $product_type);
        }
        foreach ($extend_products as $extend_product) {
            $extend_product['wr_assign_task_id'] = $this->id;
            $product = Product::query()->with(['model'])->find($extend_product['product_id']);
            $extend_product['model_id'] = $product->model_id;
            $extend_product['model_name'] = $product->model->name;
            $wrAssignTaskExtendProduct = new WrAssignTaskExtendProduct();
            $wrAssignTaskExtendProduct->fill($extend_product);
            if($this->status == self::KQ_CHO_HACH_TOAN && $this->parent_id && isset($extend_product['serial'])) {
                if(isset($extend_product['serial_id'])) {
                    $serial = Serial::query()->find($extend_product['serial_id']);
                    if (!$serial) {
                        $extend_product['serial_id'] = null;
                    }
                }
                if(@$extend_product['serial_id']) {
                    // $serial = Serial::query()->find($extend_product['serial_id']);
                    $exist_serial = Serial::where('serial', $extend_product['serial'])->where('status', Serial::STATUS_DANG_SU_DUNG)->exists();
                    // th đổi serial khác
                    // đổi tt serial cũ về ngừng sử dụng
                    // thêm serial mới này vào

                    if(isset($serial) && $extend_product['serial'] != $serial->serial) {
                        $serialAdd = Serial::insertSerial($extend_product, $this->customer_id);
                        $serialAdd->parent_id = $serial->id;
                        $serialAdd->invoiceable_id = @$serial['invoiceable_id'] ?? null;
                        $serialAdd->invoiceable_type = @$serial['invoiceable_type'] ?? null;
                        $serialAdd->save();

                        $wrAssignTaskExtendProduct->serial_id = $serialAdd->id;
                        $wrAssignTaskExtendProduct->serial = $serialAdd->serial;

                        if(!$exist_serial) {
                            $serial->status = Serial::STATUS_NGUNG_SU_DUNG;
                            $serial->save();
                        }
                    }
                } else {
                    $list_product_export = DB::query()->fromSub($list_product_export_of_customer, 'subquery')
                                                ->where('product_id', $extend_product['product_id'])
                                                ->get();

                    $list_product_export = $list_product_export->map(function ($item) {
                        $newItem = new stdClass;
                        $newItem->product_id = $item->product_id;
                        $newItem->product_name = $item->product_name;
                        $newItem->customer_id = $item->customer_id;
                        $newItem->qty = $item->exported_qty;
                        $newItem->invoiceable_id = $item->parent_id;
                        $newItem->invoiceable_type = $item->type == 'borrow' ? (BorrowSellRequest::class) : (ProductExportRequest::class);
                        return $newItem;
                    });

                    $list_serial = Serial::where('product_type', 'tp')->where('status', Serial::STATUS_DANG_SU_DUNG)->where('customer_id', $this->customer_id)->where('product_id', $extend_product['product_id'])->select(
                        'product_id',
                        'product_name',
                        'customer_id',
                        DB::raw("COUNT(*) as qty"),
                        'invoiceable_id',
                        'invoiceable_type'
                    )->groupBy('product_id', 'product_name', 'customer_id', 'invoiceable_id', 'invoiceable_type')->get();
                    $list_serial = $list_serial->map(function($item) {
                        $newItem = new stdClass;
                        $newItem->product_id = $item->product_id;
                        $newItem->product_name = $item->product_name;
                        $newItem->customer_id = $item->customer_id;
                        $newItem->qty = $item->qty;
                        $newItem->invoiceable_id = $item->invoiceable_id;
                        $newItem->invoiceable_type = $item->invoiceable_type;
                        return $newItem;
                    });
                    $list_product_export_has_not_serial = $list_product_export->reject(function ($item) use ($list_serial) {
                        return $list_serial->contains($item);
                    });

                    $serialAdd = Serial::insertSerial($extend_product, $this->customer_id);
                    if (count($list_product_export_has_not_serial) > 0) {
                        $serialAdd->invoiceable_id = $list_product_export_has_not_serial->first()->invoiceable_id;
                        $serialAdd->invoiceable_type = $list_product_export_has_not_serial->first()->invoiceable_type;
                        $serialAdd->save();
                    }

                    $wrAssignTaskExtendProduct->serial_id = $serialAdd->id;
                    $wrAssignTaskExtendProduct->serial = $serialAdd->serial;
                }
            }
            $wrAssignTaskExtendProduct->save();

            if (!empty($extend_product['services'])) {
                $services = $extend_product['services'];
                foreach ($services as $service) {
                    $service['wr_assign_task_extend_product_id'] = $wrAssignTaskExtendProduct->id;
                    $service['wr_assign_task_id'] = $this->id;
                    $wrAssignTaskExtendProductService = new WrAssignTaskExtendProductService();
                    $wrAssignTaskExtendProductService->fill($service);
                    $wrAssignTaskExtendProductService->save();
                    if (!empty($service['products'])) {
                        $items = $service['products'];
                        foreach ($items as $item) {
                            $item['wr_assign_task_extend_product_service_id'] = $wrAssignTaskExtendProductService->id;
                            $item['wr_assign_task_extend_product_id'] = $wrAssignTaskExtendProduct->id;
                            $item['wr_assign_task_id'] = $this->id;
                            $product = Product::query()->with(['model'])->find($item['product_id']);
                            $item['model_name'] = $product->model->name;
                            $item['model_id'] = $product->model->id;
                            $wrAssignTaskExtendProductServiceItem = new WrAssignTaskExtendProductServiceItem();
                            $wrAssignTaskExtendProductServiceItem->fill($item);
                            $wrAssignTaskExtendProductServiceItem->save();
                        }
                    }
                }
            }
        }
    }

    /**
     * @param $costs
     */
    public function syncCosts($costs)
    {
        WrAssignTaskCost::where('wr_assign_task_id', $this->id)->delete();
        foreach ($costs as $cost) {
            $cost['wr_assign_task_id'] = $this->id;
            $cost['approve_price'] = $cost['suggest_price'] ?? 0;
            $wrAssignTaskCost = new WrAssignTaskCost();
            $wrAssignTaskCost->fill($cost);
            if (isset($cost['attachment'])) {
                if (is_object($cost['attachment']) && get_class($cost['attachment']) == UploadedFile::class) {
                    $s3Client = new CmcS3Helper();
                    $file = $cost['attachment'];
                    $result = $s3Client->putFile($file, 'wr_approve_result_cost');
                    if ($result) $wrAssignTaskCost->attachment = $result;
                } else {
                    $wrAssignTaskCost->attachment = $cost['attachment'];
                }
            }
            $wrAssignTaskCost->save();
        }
    }

    public function syncRevenueCosts ($costs) {
        WrAssignTaskRevenueCost::where('wr_assign_task_id', $this->id)->delete();
        foreach ($costs as $cost) {
            $cost['wr_assign_task_id'] = $this->id;
            $wrAssignTaskCost = new WrAssignTaskRevenueCost();
            $wrAssignTaskCost->fill($cost);
            $wrAssignTaskCost->save();
        }
    }

    /**
     * @param $work_12
     */
    public function syncWorkP12($work_12)
    {
        WrAssignTaskP12Work::where('wr_assign_task_id', $this->id)->delete();
        foreach ($work_12 as $work) {
            $work['wr_assign_task_id'] = $this->id;
            $object = new WrAssignTaskP12Work();
            $object->fill($work);
            $object->save();
        }
    }

    /**
     * @param $work_p3
     */
    public function syncWorkP3($work_p3)
    {
        WrAssignTaskP3Work::where('wr_assign_task_id', $this->id)->delete();
        foreach ($work_p3 as $work) {
            $work['wr_assign_task_id'] = $this->id;
            $object = new WrAssignTaskP3Work();
            $object->fill($work);
            $object->save();
        }
    }

    /**
     * @param $assembly
     */
    public function syncAssembly($assembly)
    {
        WrAssignTaskAssemble::where('wr_assign_task_id', $this->id)->delete();
        if (count($this->assembly_request->exportables) <= 0) {
            // $product_type = ['tool_and_device', 'product', 'tool'];
            $request = [
                'customer_id' => $this->customer_id
            ];
            $list_product_export_of_customer = ProductExportRequest::getReportDetailData2($request);
        }
        foreach ($assembly as $item) {
            $item['wr_assign_task_id'] = $this->id;
            $item['rate_effort'] = $item['rate_effort'] ?? 0;
            $object = new WrAssignTaskAssemble();
            $object->fill($item);
            if (isset($item['serial'])) $object->serial = $item['serial'];
            $object->save();

            if (isset($item['serial']) && $this->status == self::KQ_DA_HACH_TOAN && $this->parent_id) {
                $item['type'] = 'tp';
                if (count($this->assembly_request->exportables) <= 0) {
                    $list_product_export = DB::query()->fromSub($list_product_export_of_customer, 'subquery')
                                                ->where('product_id', $item['product_id'])
                                                ->get();

                    $list_product_export = $list_product_export->map(function ($item) {
                        $newItem = new stdClass;
                        $newItem->product_id = $item->product_id;
                        $newItem->product_name = $item->product_name;
                        $newItem->customer_id = $item->customer_id;
                        $newItem->qty = $item->exported_qty;
                        $newItem->invoiceable_id = $item->parent_id;
                        $newItem->invoiceable_type = $item->type == 'borrow' ? (BorrowSellRequest:: class) : (ProductExportRequest::class);
                        return $newItem;
                    });

                    $list_serial = Serial::where('product_type', 'tp')->where('status', Serial::STATUS_DANG_SU_DUNG)->where('customer_id', $this->customer_id)->where('product_id', $item['product_id'])->select(
                        'product_id',
                        'product_name',
                        'customer_id',
                        DB::raw("COUNT(*) as qty"),
                        'invoiceable_id',
                        'invoiceable_type'
                    )->groupBy('product_id', 'product_name', 'customer_id', 'invoiceable_id', 'invoiceable_type')->get();
                    $list_serial = $list_serial->map(function($item) {
                        $newItem = new stdClass;
                        $newItem->product_id = $item->product_id;
                        $newItem->product_name = $item->product_name;
                        $newItem->customer_id = $item->customer_id;
                        $newItem->qty = $item->qty;
                        $newItem->invoiceable_id = $item->invoiceable_id;
                        $newItem->invoiceable_type = $item->invoiceable_type;
                        return $newItem;
                    });

                    $list_product_export_has_not_serial = $list_product_export->reject(function ($item) use ($list_serial) {
                        return $list_serial->contains($item);
                    });

                    if (count($list_product_export_has_not_serial) > 0) {
                        $item['invoiceable_id'] = $list_product_export_has_not_serial->first()->invoiceable_id;
                        $item['invoiceable_type'] = $list_product_export_has_not_serial->first()->invoiceable_type;
                    }
                } else {
                    $item['invoiceable_id'] = $object->exportable_id;
                    $item['invoiceable_type'] = $object->exportable_type;
                }
                Serial::insertSerial($item, $this->customer_id, false);
            }
        }
    }

    /**
     * @param $data
     */
    public function syncExecutors($data)
    {
        WrAssignTaskExecutor::where('wr_assign_task_id', $this->id)->delete();
        foreach ($data as $item) {
            $item['wr_assign_task_id'] = $this->id;
            $object = new WrAssignTaskExecutor();
            $object->fill($item);
            $object->save();
        }
    }

    /**
     * @param $merchandises
     */
    public function syncMerchandise($merchandises)
    {
        WrAssignTaskMerchandise::query()->where('wr_assign_task_id', $this->id)->delete();
        foreach ($merchandises as $merchandise) {
            $merchandise['wr_assign_task_id'] = $this->id;
            $object = new WrAssignTaskMerchandise();
            $object->fill($merchandise);
            $object->save();
            $object->unit_name = $object->unit->name;
            $object->save();
        }
    }

    /**
     * @param $id
     * @return Builder|Builder[]|Collection|Model|null
     */
    public static function getForShow($id) {
        $wrAssignTask = WrAssignTask::query()
        ->with([
            'wr_service_contract',
            'assembly_request',
            'assign_other_request',
            'customer',
            'product_repairs' => function ($q) {
                $q->with([
                    'product',
                    'services',
                    'items',
                    'product_device_errors.device_error'
                ]);
            },
            'product_warrantys' => function ($q) {
                $q->with([
                    'product',
                    'services',
                    'items',
                    'product_device_errors.device_error'
                ]);
            },
            'costs',
            'extend_products' => function ($q) {
                $q->with(['services.products.product.model', 'product']);
            },
            'merchandises.product',
            'assembly',
            'work_p12',
            'work_p3',
            'executors',
            'timesheets',
            'revenue_costs',
            'employee_create' => function ($q) {
                $q->with(['info']);
            }
        ])->findOrFail($id);

        $wrAssignTask->wr_service_contract_code = $wrAssignTask->wr_service_contract->code ?? "";
        $wrAssignTask->assembly_request_code = $wrAssignTask->assembly_request->code ?? "";
        $wrAssignTask->assign_other_request_code = $wrAssignTask->assign_other_request->code ?? "";
        $wrAssignTask->product_export_requests = json_decode($wrAssignTask->product_export_requests, true);
        $wrAssignTask->places = json_decode($wrAssignTask->places, true);
        $wrAssignTask->customer_code = $wrAssignTask->customer->code;

        foreach ($wrAssignTask->product_repairs as $product_repair) {
            $assigned_task = false;
            if ($product_repair->qty > 0) {
                $assigned_task = true;
            }
            foreach ($product_repair->services as $service) {
                if ($service->qty > 0) {
                    $assigned_task = true;
                }
            }
            foreach ($product_repair->items as $item) {
                if ($item->qty > 0) {
                    $assigned_task = true;
                }
            }
            if ($assigned_task) {
                $product_repair->can_assign_task = true;
            }
        }

        foreach ($wrAssignTask->extend_products as $extend_product) {
            $assigned_task = false;
            foreach ($extend_product->services as $service) {
                if ($service->qty > 0) {
                    $assigned_task = true;
                }
                foreach ($service->products as $product) {
                    if ($product->qty > 0) {
                        $extend_product->assigned_task = true;
                    }
                }
            }
            if ($assigned_task) {
                $extend_product->can_assign_task = true;
            }
        }

        return $wrAssignTask;
    }

    /**
     * @param $id
     * @return Builder|Builder[]|Collection|Model|null
     */
    public static function getForEdit($id) {
        $wrAssignTask = WrAssignTask::query()
        ->with([
            'wr_service_contract',
            'assembly_request',
            'assign_other_request',
            'customer',
            'product_repairs' => function ($q) {
                $q->with([
                    'product',
                    'services',
                    'items',
                    'product_device_errors.device_error'
                ]);
            },
            'product_warrantys' => function ($q) {
                $q->with([
                    'product',
                    'services',
                    'items',
                    'product_device_errors.device_error'
                ]);
            },
            'costs',
            'extend_products.services.products.product.model',
            'extend_products.product',
            'merchandises.product',
            'assembly',
            'work_p12',
            'work_p3',
            'executors',
            'timesheets',
            'revenue_costs',
            'employee_create' => function ($q) {
                $q->with(['info']);
            }
        ])->findOrFail($id);

        $wrAssignTask->wr_service_contract_code = $wrAssignTask->wr_service_contract->code ?? "";
        $wrAssignTask->assembly_request_code = $wrAssignTask->assembly_request->code ?? "";
        $wrAssignTask->assign_other_request_code = $wrAssignTask->assign_other_request->code ?? "";
        $wrAssignTask->product_export_requests = json_decode($wrAssignTask->product_export_requests, true);
        $wrAssignTask->places = json_decode($wrAssignTask->places, true);
        $wrAssignTask->customer_code = $wrAssignTask->customer->code;

        return $wrAssignTask;
    }

    /**
     * @param $id
     * @return Builder|Builder[]|Collection|Model|null
     */
    public static function getForDataImportResult($id) {
        $wrAssignTask = WrAssignTask::query()
        ->with([
            'wr_service_contract',
            'assembly_request',
            'assign_other_request',
            'customer',
            'product_repairs' => function ($q) {
                $q->with([
                    'product',
                    'services',
                    'items',
                    'product_device_errors.device_error'
                ]);
            },
            'product_warrantys' => function ($q) {
                $q->with([
                    'product',
                    'services',
                    'items',
                    'product_device_errors.device_error'
                ]);
            },
            'costs',
            'extend_products.services.products.product.model',
            'extend_products.product',
            'merchandises.product',
            'assembly',
            'work_p12',
            'work_p3',
            'executors',
            'timesheets',
            'revenue_costs'
        ])->findOrFail($id);

        $wrAssignTask->wr_service_contract_code = $wrAssignTask->wr_service_contract->code ?? "";
        $wrAssignTask->assembly_request_code = $wrAssignTask->assembly_request->code ?? "";
        $wrAssignTask->assign_other_request_code = $wrAssignTask->assign_other_request->code ?? "";
        $wrAssignTask->product_export_requests = json_decode($wrAssignTask->product_export_requests, true);
        $wrAssignTask->places = json_decode($wrAssignTask->places, true);
        $wrAssignTask->customer_code = $wrAssignTask->customer->code;

        $wrAssignTask->assembly = $wrAssignTask->assembly->filter(function($item) {
            return $item->qty > 0;
        })->values()->toArray();

        if ($wrAssignTask->wr_service_contract_id) {
            $customer_products = Customer::getListProductOfCustomer($wrAssignTask->customer_id);
            $customer_products_map = [];

            // Tạo một map để tra cứu nhanh hơn
            foreach ($customer_products as $customer_product) {
                $key = $customer_product['product_id'] . '|' . $customer_product['type'];
                $customer_products_map[$key] = $customer_product;
            }

            foreach ($wrAssignTask->product_repairs as $product_repair) {
                $assigned_task = false;
                $product_type = '';
                if ($product_repair->type == 'tpc' || $product_repair->type == 'tp') {
                    $product_type = 'tp';
                } else if ($product_repair->type == 'ncck' || $product_repair->type == 'new') {
                    $product_type = 'ncck';
                }
                $key = $product_repair->product_id . '|' . $product_type;

                if (isset($customer_products_map[$key])) {
                    $customer_product = $customer_products_map[$key];
                    $product_repair->serials = $customer_product['serials']->toArray();
                    $product_repair->product_stock_qty = $customer_product['qty'];
                }
                if ($product_repair->qty > 0) {
                    $assigned_task = true;
                }
                foreach ($product_repair->services as $service) {
                    if ($service->qty > 0) {
                        $assigned_task = true;
                    }
                }
                foreach ($product_repair->items as $item) {
                    if ($item->qty > 0) {
                        $assigned_task = true;
                    }
                }
                $product_repair->can_import_result = $assigned_task;
            }
            $wrAssignTask->product_repairs = $wrAssignTask->product_repairs->filter(function($product_repair) {
                return $product_repair->can_import_result;
            })->values()->toArray();

            foreach ($wrAssignTask->product_warrantys as $product_warranty) {
                $assigned_task = false;
                $product_type = '';
                if ($product_warranty->type == 'tpc' || $product_warranty->type == 'tp') {
                    $product_type = 'tp';
                } else if ($product_warranty->type == 'ncck' || $product_warranty->type == 'new') {
                    $product_type = 'ncck';
                }
                $key = $product_warranty->product_id . '|' . $product_type;
                if (isset($customer_products_map[$key])) {
                    $customer_product = $customer_products_map[$key];
                    $product_warranty->serials = $customer_product['serials']->toArray();
                    $product_warranty->product_stock_qty = $customer_product['qty'];
                }
                if ($product_warranty->qty > 0) {
                    $assigned_task = true;
                }
                foreach ($product_warranty->services as $service) {
                    if ($service->qty > 0) {
                        $assigned_task = true;
                    }
                }
                foreach ($product_warranty->items as $item) {
                    if ($item->qty > 0) {
                        $assigned_task = true;
                    }
                }
                $product_warranty->can_import_result = $assigned_task;
            }
            $wrAssignTask->product_warrantys = $wrAssignTask->product_warrantys->filter(function($product_warranty) {
                return $product_warranty->can_import_result;
            })->values()->toArray();

            foreach ($wrAssignTask->extend_products as $extend_product) {
                $assigned_task = false;
                $product_type = '';
                if ($extend_product->type == 'tpc' || $extend_product->type == 'tp') {
                    $product_type = 'tp';
                } else if ($extend_product->type == 'ncck' || $extend_product->type == 'new') {
                    $product_type = 'ncck';
                }
                $key = $extend_product->product_id . '|' . $product_type;
                if (isset($customer_products_map[$key])) {
                    $customer_product = $customer_products_map[$key];
                    $extend_product->serials = $customer_product['serials']->toArray();
                    $extend_product->product_stock_qty = $customer_product['qty'];
                }
                foreach ($extend_product->services as $service) {
                    if ($service->qty > 0) {
                        $assigned_task = true;
                    }
                    foreach ($service->products as $item) {
                        if ($item->qty > 0) {
                            $assigned_task = true;
                        }
                    }
                }
                $extend_product->can_import_result = $assigned_task;
            }
            $wrAssignTask->extend_products = $wrAssignTask->extend_products->filter(function($extend_product) {
                return $extend_product->can_import_result;
            })->values()->toArray();
        }

        $result = $wrAssignTask->toArray();
        $result['assembly'] = $wrAssignTask->assembly;
        $result['product_repairs'] = $wrAssignTask->product_repairs;
        $result['product_warrantys'] = $wrAssignTask->product_warrantys;
        $result['extend_products'] = $wrAssignTask->extend_products;

        return $result;
    }

    /**
     * @throws \Exception
     */
    public function deleteAll() {
        WrAssignTaskProduct::query()->where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskProductService::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskProductItem::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskProductDeviceError::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskP3Work::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskP12Work::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskMerchandise::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskExtendProduct::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskExtendProductService::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskExtendProductServiceItem::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskExecutor::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskCost::where('wr_assign_task_id', $this->id)->delete();
        WrAssignTaskAssemble::where('wr_assign_task_id', $this->id)->delete();
        $this->delete();
    }

    /**
     *  Cập nhật công việc hoàn thành, dịch vụ hoàn thành về hợp đồng
     *  Cập nhật số lượng đã giao về hợp đồng
     */
    public function updateContract () {
        $wr_service_contract = $this->wr_service_contract;

        foreach ($wr_service_contract->product_repairs as $key=> $product_repair) {
            $device_error_ids = $product_repair->product_device_errors()->pluck('device_error_id')->toArray();
            $product_repair_approves = WrAssignTaskProduct::query()
                ->where('wr_assign_task_id', $this->id)
                ->where('handle_type', WrAssignTaskProduct::REPAIR)
                ->where('product_id', $product_repair->product_id);
            if (isset($product_repair->serial)) {
                $product_repair_approves->where('serial_old', $product_repair->serial_old);
            }

            $product_repair_approves = $product_repair_approves->where('type', $product_repair->type)->get();

            $product_repair_approve = null;
            foreach ($product_repair_approves as $item) {
                $_device_error_ids = $item->product_device_errors()->pluck('device_error_id')->toArray();
                if (!array_diff($_device_error_ids, $device_error_ids)) {
                    $product_repair_approve = $item;
                }
            }
            if ($product_repair_approve) {
                if ($product_repair_approve->is_completed) {
                    $product_repair->assign_qty += $product_repair_approve->qty;
                }
                $product_repair->save();

                foreach ($product_repair->items as $item) {
                    $item_approve = WrAssignTaskProductItem::query()->where('wr_assign_task_product_id', $product_repair_approve->id)
                        ->where('product_id', $item->product_id)->first();

                    if ($item_approve->is_completed) {
                        $item->assign_qty += $item_approve->qty;
                    }
                    $item->save();
                }
                foreach ($product_repair->services as $service) {
                    $service_approve = WrAssignTaskProductService::query()->where('wr_assign_task_product_id', $product_repair_approve->id)
                        ->where('cost_id', $service->cost_id)->where('cost_name', $service->cost_name)->first();
                    if ($service_approve->is_completed) {
                        $service->assign_qty += $service_approve->qty;
                    }
                    $service->save();
                }
            }
        }

        foreach ($wr_service_contract->product_warrantys as $product_warranty) {
            $device_error_ids = $product_warranty->product_device_errors()->pluck('device_error_id')->toArray();
            $product_warranty_approves = WrAssignTaskProduct::query()
                ->where('wr_assign_task_id', $this->id)
                ->where('handle_type', WrAssignTaskProduct::WARRANTY)
                ->where('product_id', $product_warranty->product_id);

            if (isset($product_warranty->serial)) {
                $product_warranty_approves->where('serial_old', $product_warranty->serial_old);
            }

            $product_warranty_approves = $product_warranty_approves->where('type', $product_warranty->type)->get();

            $product_warranty_approve = null;
            foreach ($product_warranty_approves as $item) {
                $_device_error_ids = $item->product_device_errors()->pluck('device_error_id')->toArray();
                if (!array_diff($_device_error_ids, $device_error_ids)) {
                    $product_warranty_approve = $item;
                }
            }

            if ($product_warranty_approve) {
                if ($product_warranty_approve->is_completed) {
                    $product_warranty->assign_qty += $product_warranty_approve->qty;
                }

                $product_warranty->save();

                foreach ($product_warranty->items as $item) {
                    $item_approve = WrAssignTaskProductItem::query()
                        ->where('wr_assign_task_product_id', $product_warranty_approve->id)
                        ->where('product_id', $item->product_id)->first();

                    if ($item_approve->is_completed) {
                        $item->assign_qty += $item_approve->qty;
                    }
                    $item->save();
                }
                foreach ($product_warranty->services as $service) {
                    $service_approve = WrAssignTaskProductService::query()
                        ->where('wr_assign_task_product_id', $product_warranty_approve->id)
                        ->where('cost_id', $service->cost_id)->where('cost_name', $service->cost_name)->first();
                    if ($service_approve->is_completed) {
                        $service->assign_qty += $service_approve->qty;
                    }
                    $service->save();
                }
            }
        }

        foreach ($wr_service_contract->extend_products as $extend) {
            $extend_product_approve = WrAssignTaskExtendProduct::query()
                ->where('wr_assign_task_id', $this->id)
                ->where('product_id',  $extend->product_id);

            if (isset($extend->serial)) {
                $extend_product_approve->where('serial_old', $extend->serial_old);
            }
            $extend_product_approve = $extend_product_approve->first();
            if ($extend_product_approve) {
                foreach ($extend->services as $service) {
                    $service_approve = WrAssignTaskExtendProductService::query()->where('wr_assign_task_extend_product_id', $extend_product_approve->id)
                        ->where('service_id', $service->service_id)->where('service_name', $service->service_name)
                        ->first();
                    if ($service_approve->is_completed) {
                        $service->assign_qty += $service_approve->qty;
                    }
                    $service->save();

                    foreach ($service->products as $item) {
                        $item_approve = WrAssignTaskExtendProductServiceItem::query()->where('wr_assign_task_extend_product_service_id', $service_approve->id)
                            ->where('product_id', $item->product_id)->first();
                        if ($item_approve->is_completed) {
                            $item->assign_qty += $item_approve->qty;
                        }
                        $item->save();
                    }
                }
            }
        }

        foreach ($wr_service_contract->merchandises as $merchandise) {
            $merchandise_approve = WrAssignTaskMerchandise::query()->where('product_id', $merchandise->product_id)
            ->where('wr_assign_task_id', $this->id)
            ->first();
            $merchandise->assign_qty += $merchandise_approve->qty;
            $merchandise->save();
        }
    }

    public function updateContractWhenUnApprove($request)
    {
        $wr_service_contract = $this->wr_service_contract;
        if (isset($request->product_repairs) && count($request->product_repairs) > 0) {
            foreach ($request->product_repairs as $product_repair) {
                $wr_service_contract_product = WrServiceContractProduct::query()
                    ->where('wr_service_contract_id', $wr_service_contract->id)
                    ->where('product_id', $product_repair['product_id'])
                    ->where('device_error_id', $product_repair['device_error_id'])
                    ->where('type', $product_repair['type'])
                    ->where('serial', $product_repair['serial'])
                    ->where('serial_old', $product_repair['serial_old'])->first();
                $wr_service_contract_product->assign_qty -= $product_repair['qty'];
                $wr_service_contract_product->save();
                if (isset($product_repair['items']) && count($product_repair['items']) > 0) {
                    foreach ($product_repair['items'] as $item) {
                        $wr_service_contract_product_item = WrServiceContractProductItem::query()
                                ->where('wr_service_contract_id', $wr_service_contract->id)
                                ->where('wr_service_contract_product_id', $wr_service_contract_product->id)
                                ->where('product_id', $item['product_id'])->first();
                        $wr_service_contract_product_item->assign_qty -= $item['qty'];
                        $wr_service_contract_product_item->save();
                    }
                }
                if (isset($product_repair['services']) && count($product_repair['services']) > 0) {
                    foreach ($product_repair['services'] as $service) {
                        $wr_service_contract_service = WrServiceContractProductService::query()
                            ->where('wr_service_contract_id', $wr_service_contract->id)
                            ->where('wr_service_contract_product_id', $wr_service_contract_product->id)
                            ->where('cost_id', $service['cost_id'])
                            ->where('cost_name', $service['cost_name'])->first();
                        $wr_service_contract_service->assign_qty -= $service['qty'];
                        $wr_service_contract_service->save();
                    }
                }
            }
        }

        if (isset($request->product_warrantys) && count($request->product_warrantys) > 0) {
            foreach ($request->product_warrantys as $product_warranty) {
                $wr_service_contract_product = WrServiceContractProduct::query()
                    ->where('wr_service_contract_id', $wr_service_contract->id)
                    ->where('product_id', $product_warranty['product_id'])
                    ->where('device_error_id', $product_warranty['device_error_id'])
                    ->where('type', $product_warranty['type'])
                    ->where('serial', $product_warranty['serial'])
                    ->where('serial_old', $product_warranty['serial_old'])->first();
                $wr_service_contract_product->assign_qty -= $product_warranty['qty'];
                $wr_service_contract_product->save();
                if (isset($product_warranty['items']) && count($product_warranty['items']) > 0) {
                    foreach ($product_warranty['items'] as $item) {
                        $wr_service_contract_product_item = WrServiceContractProductItem::query()
                            ->where('wr_service_contract_id', $wr_service_contract->id)
                            ->where('wr_service_contract_product_id', $wr_service_contract_product->id)
                            ->where('product_id', $item['product_id'])->first();
                        $wr_service_contract_product_item->assign_qty -= $item['qty'];
                        $wr_service_contract_product_item->save();
                    }
                }
                if (isset($product_warranty['services']) && count($product_warranty['services']) > 0) {
                    foreach ($product_warranty['services'] as $service) {
                        $wr_service_contract_service = WrServiceContractProductService::query()
                            ->where('wr_service_contract_id', $wr_service_contract->id)
                            ->where('wr_service_contract_product_id', $wr_service_contract_product->id)
                            ->where('cost_id', $service['cost_id'])
                            ->where('cost_name', $service['cost_name'])->first();
                        $wr_service_contract_service->assign_qty -= $service['qty'];
                        $wr_service_contract_service->save();
                    }
                }
            }
        }

        if (isset($request->extend_products) && count($request->extend_products) > 0) {
            foreach ($request->extend_products as $extend_product) {
                $wr_service_contract_extend_product = WrServiceContractExtendProduct::query()
                    ->where('wr_service_contract_id', $wr_service_contract->id)
                    ->where('product_id', $extend_product['product_id'])
                    ->where('serial', $extend_product['serial'])
                    ->where('serial_old', $extend_product['serial_old'])->first();
                if (isset($extend_product['services']) && count($extend_product['services']) > 0) {
                    foreach ($extend_product['services'] as $service) {
                        $wr_service_contract_extend_product_service = WrServiceContractExtendProductService::query()
                            ->where('wr_service_contract_id', $wr_service_contract->id)
                            ->where('wr_service_contract_extend_product_id', $wr_service_contract_extend_product->id)
                            ->where('level_id', $service['level_id'])
                            ->where('level_name', $service['level_name'])
                            ->where('service_id', $service['service_id'])
                            ->where('service_name', $service['service_name'])->first();
                        $wr_service_contract_extend_product_service->assign_qty -= $service['qty'];
                        $wr_service_contract_extend_product_service->save();
                        if (isset($service['items']) && count($service['items']) > 0) {
                            foreach ($service['items'] as $item) {
                                $wr_service_contract_extend_product_item = WrServiceContractExtendProductServiceItem::query()
                                    ->where('wr_service_contract_extend_product_service_id', $wr_service_contract_extend_product_service->id)
                                    ->where('wr_service_contract_id', $wr_service_contract->id)
                                    ->where('product_id', $item['product_id'])->first();
                                $wr_service_contract_extend_product_item->assign_qty -= $item['qty'];
                                $wr_service_contract_extend_product_item->save();
                            }
                        }
                    }
                }
            }
        }

        if (isset($request->merchandises) && count($request->merchandises) > 0) {
            foreach ($request->merchandises as $merchandise) {
                $wr_service_contract_merchandise = WrServiceContractMerchandise::query()
                    ->where('wr_service_contract_id', $wr_service_contract->id)
                    ->where('product_id', $merchandise['product_id'])->first();
                $wr_service_contract_merchandise->assign_qty -= $merchandise['qty'];
                $wr_service_contract_merchandise->save();
            }
        }
    }

    /**
     *  Cập nhật công việc hoàn thành về yêu cầu lắp đặt bàn giao
     *  Cập nhật số lượng đã giao về yêu cầu lắp đặt bàn giao
     */
    public function updateAssemblyRequest() {
        $assembly_request = $this->assembly_request;

        foreach ($assembly_request->details as $detail) {
            $detail_approve = WrAssignTaskAssemble::query()
                ->where('product_id', $detail->product_id)
                ->where('model_id', $detail->model_id)
                ->where('unit_id', $detail->unit_id)
                ->where('product_code', $detail->product_code)
                ->where('wr_assign_task_id', $this->id)
                ->sum('qty');
            $detail->assign_qty += $detail_approve;
            $detail->save();
        }
    }

    public function syncSerial() {
        $wr_import_result = $this->parent->wr_import_result;
        $wr_service_contract = $this->wr_service_contract;
        $wr_service_quotation = $wr_service_contract->wr_service_quotation ?? null;
        $wr_information = $wr_service_contract->wr_information ?? null;
        $warranty_repair_handle_request = $wr_service_contract->warranty_repair_handle_request ?? null;
        $warranty_repair_request = $warranty_repair_handle_request->warranty_repair_request ?? null;
        $wr_approve_products = $this->product_repairs;

        $wr_import_result_products = $wr_import_result->product_repairs;

        $wr_service_contract_products = $wr_service_contract->product_repairs;
        // $wr_service_quotation_products = $wr_service_quotation->product_repairs;
        // $wr_information_products = $wr_information->product_repairs ?? [];
        // $wr_handle_request_products = $warranty_repair_handle_request->products ?? [];
        // $wr_request_products = $warranty_repair_request->products ?? [];

        $wr_approve_extend_products = $this->extend_products;
        $wr_service_contract_extend_products = $wr_service_contract->extend_products;
        // $wr_service_quotation_extend_products = $wr_service_quotation->extend_products;
        // $wr_information_extend_products = $wr_information->extend_products ?? [];

        // bảo hành
        $wr_assign_task_product_warrantys = $this->product_warrantys;
        $wr_import_result_product_warrantys = $wr_import_result->product_warrantys;
        $wr_service_contract_product_warrantys = $wr_service_contract->product_warrantys;
        // $wr_service_quotation_product_warrantys = $wr_service_quotation->product_warrantys;
        // $wr_information_product_warrantys = $wr_information->product_warrantys ?? [];

        foreach ($wr_approve_extend_products as $wr_approve_extend_product) {
            $is_completed = 0;
            foreach ($wr_approve_extend_product->services as $key => $service) {
                if ($service->is_completed) {
                    $is_completed = 1;
                }
            }
            if ($is_completed) {
                foreach ($wr_import_result_products as $import_result_product) {
                    if($import_result_product->product_id == $wr_approve_extend_product->product_id
                        && $import_result_product->product_type == $wr_approve_extend_product->type && $import_result_product->serial_old == $wr_approve_extend_product->serial_old) {
                        $import_result_product->serial = $wr_approve_extend_product->serial;
                        $import_result_product->serial_id = $wr_approve_extend_product->serial_id;
                        $import_result_product->save();
                    }
                }

                // cập nhật lại serial product của hợp đồng
                foreach ($wr_service_contract_extend_products as $wr_service_contract_extend_product) {
                    if($wr_service_contract_extend_product->product_id == $wr_approve_extend_product->product_id
                        && $wr_service_contract_extend_product->type == $wr_approve_extend_product->type && $wr_approve_extend_product->serial_old == $wr_service_contract_extend_product->serial_old) {
                        $wr_service_contract_extend_product->serial = $wr_approve_extend_product->serial;
                        $wr_service_contract_extend_product->serial_id = $wr_approve_extend_product->serial_id;
                        $wr_service_contract_extend_product->add_serial = 0;
                        $wr_service_contract_extend_product->save();
                    }
                }

                // // cập nhật lại serial product của báo giá
                // foreach ($wr_service_quotation_extend_products as $wr_service_quotation_extend_product) {
                //     if($wr_service_quotation_extend_product->product_id == $wr_approve_extend_product->product_id
                //         && $wr_service_quotation_extend_product->type == $wr_approve_extend_product->type && $wr_approve_extend_product->serial_old == $wr_service_quotation_extend_product->serial) {
                //         $wr_service_quotation_extend_product->serial = $wr_approve_extend_product->serial;
                //         $wr_service_quotation_extend_product->serial_id = $wr_approve_extend_product->serial_id;
                //         $wr_service_quotation_extend_product->add_serial = 0;
                //         $wr_service_quotation_extend_product->save();
                //     }
                // }

                // // cập nhật lại serial product của phiếu cc thông tin
                // foreach ($wr_information_extend_products as $wr_information_extend_product) {
                //     if($wr_information_extend_product->product_id == $wr_approve_extend_product->product_id
                //         && $wr_information_extend_product->type == $wr_approve_extend_product->type && $wr_approve_extend_product->serial_old == $wr_information_extend_product->serial) {
                //         $wr_information_extend_product->serial = $wr_approve_extend_product->serial;
                //         $wr_information_extend_product->serial_id = $wr_approve_extend_product->serial_id;
                //         $wr_information_extend_product->add_serial = 0;
                //         $wr_information_extend_product->save();
                //     }
                // }
            }
        }

        foreach ($wr_approve_products as $approve_product) {
            $is_completed = 0;
            if ($approve_product->is_completed) {
                $is_completed = 1;
            }
            if (isset($approve_product->services)) {
                foreach ($approve_product->services as $service) {
                    if (isset($service->is_completed) && $service->is_completed) {
                        $is_completed = 1;
                    }
                }
            }
            if (isset($approve_product->items)) {
                foreach ($approve_product->items as $item) {
                    if (isset($item->is_completed) && $item->is_completed) {
                        $is_completed = 1;
                    }
                }
            }

            if ($is_completed) {
                // cập nhật lại serial product của phiếu nhập kết quả
                foreach ($wr_import_result_products as $import_result_product) {
                    if($import_result_product->product_id == $approve_product->product_id
                        && $import_result_product->product_type == $approve_product->type && $import_result_product->serial_old == $approve_product->serial_old
                        && $import_result_product->device_error_id == $approve_product->device_error_id) {
                        $import_result_product->serial_id = $approve_product->serial_id;
                        $import_result_product->save();
                    }
                }

                // cập nhật lại serial product của hợp đồng
                foreach ($wr_service_contract_products as $service_contract_product) {
                    if($service_contract_product->product_id == $approve_product->product_id
                        && $service_contract_product->type == $approve_product->type && $service_contract_product->serial_old == $approve_product->serial_old && $service_contract_product->device_error_id == $approve_product->device_error_id) {
                        $service_contract_product->serial = $approve_product->serial;
                        $service_contract_product->serial_id = $approve_product->serial_id;
                        $service_contract_product->add_serial = 0;
                        $service_contract_product->save();
                    }
                }

                // // cập nhật lại serial product của báo giá
                // foreach ($wr_service_quotation_products as $service_quotation_product) {
                //     if($service_quotation_product->product_id == $approve_product->product_id
                //         && $service_quotation_product->type == $approve_product->type && $service_quotation_product->serial == $approve_product->serial_old && $service_quotation_product->device_error_id == $approve_product->device_error_id) {
                //         $service_quotation_product->serial = $approve_product->serial;
                //         $service_quotation_product->serial_id = $approve_product->serial_id;
                //         $service_quotation_product->add_serial = 0;
                //         $service_quotation_product->save();
                //     }
                // }

                // // cập nhật lại serial product của phiếu cc thông tin
                // foreach ($wr_information_products as $information_product) {
                //     if($information_product->product_id == $approve_product->product_id
                //         && $information_product->type == $approve_product->type
                //         && $information_product->serial == $approve_product->serial_old
                //         && $information_product->device_error_id == $approve_product->device_error_id) {

                //         $information_product->serial = $approve_product->serial;
                //         $information_product->serial_id = $approve_product->serial_id;
                //         $information_product->add_serial = 0;
                //         $information_product->save();
                //     }
                // }

                // // cập nhật lại serial product của phiếu xử lý y/c
                // foreach ($wr_handle_request_products as $wr_handle_request_product) {
                //     if($wr_handle_request_product->product_id == $approve_product->product_id
                //         && $wr_handle_request_product->type == $approve_product->type
                //         && $wr_handle_request_product->serial == $approve_product->serial_old
                //         ) {
                //         $wr_handle_request_product->serial = $approve_product->serial;
                //         $wr_handle_request_product->serial_id = $approve_product->serial_id;
                //         $wr_handle_request_product->add_serial = 0;
                //         $wr_handle_request_product->save();
                //     }
                // }

                // // cập nhật lại serial product của phiếu y/c
                // foreach ($wr_request_products as $wr_request_product) {
                //     if($wr_request_product->product_id == $approve_product->product_id
                //         && $wr_request_product->type == $approve_product->type &&
                //         $wr_request_product->serial == $approve_product->serial_old) {
                //         $wr_request_product->serial = $approve_product->serial;
                //         $wr_request_product->serial_id = $approve_product->serial_id;
                //         $wr_request_product->add_serial = 0;
                //         $wr_request_product->save();
                //     }
                // }
            }

        }

        // cho bảo hành
        foreach ($wr_assign_task_product_warrantys as $assign_task_product_warranty) {
            $is_completed = 0;
            if ($assign_task_product_warranty->is_completed) {
                $is_completed = 1;
            }
            if (isset($assign_task_product_warranty->services)) {
                foreach ($assign_task_product_warranty->services as $service) {
                    if (isset($service->is_completed) && $service->is_completed) {
                        $is_completed = 1;
                    }
                }
            }
            if (isset($assign_task_product_warranty->items)) {
                foreach ($assign_task_product_warranty->items as $item) {
                    if (isset($item->is_completed) && $item->is_completed) {
                        $is_completed = 1;
                    }
                }
            }
            if ($is_completed) {
                // cập nhật lại serial product của phiếu nhap ket qua
                foreach ($wr_import_result_product_warrantys as $import_result_product_warranty) {
                    if($import_result_product_warranty->product_id == $assign_task_product_warranty->product_id
                        && $import_result_product_warranty->product_type == $assign_task_product_warranty->type &&
                        $import_result_product_warranty->serial_old == $assign_task_product_warranty->serial_old
                        && $import_result_product_warranty->device_error_id == $assign_task_product_warranty->device_error_id) {
                        $import_result_product_warranty->serial = $assign_task_product_warranty->serial;
                        $import_result_product_warranty->serial_id = $assign_task_product_warranty->serial_id;
                        $import_result_product_warranty->save();
                    }
                }

                // cập nhật lại serial product của hợp đồng
                foreach ($wr_service_contract_product_warrantys as $service_contract_product_warranty) {
                    if($service_contract_product_warranty->product_id == $assign_task_product_warranty->product_id
                        && $service_contract_product_warranty->type == $assign_task_product_warranty->type
                        && $service_contract_product_warranty->serial_old == $assign_task_product_warranty->serial_old
                        && $service_contract_product_warranty->device_error_id == $assign_task_product_warranty->device_error_id) {
                        $service_contract_product_warranty->serial = $assign_task_product_warranty->serial;
                        $service_contract_product_warranty->serial_id = $assign_task_product_warranty->serial_id;
                        $service_contract_product_warranty->add_serial = 0;
                        $service_contract_product_warranty->save();
                    }
                }

                // // cập nhật lại serial product của báo giá
                // foreach ($wr_service_quotation_product_warrantys as $quotation_product_warranty) {
                //     if($quotation_product_warranty->product_id == $assign_task_product_warranty->product_id
                //         && $quotation_product_warranty->type == $assign_task_product_warranty->type
                //         && $quotation_product_warranty->serial == $assign_task_product_warranty->serial_old
                //         && $quotation_product_warranty->device_error_id == $assign_task_product_warranty->device_error_id) {
                //         $quotation_product_warranty->serial = $assign_task_product_warranty->serial;
                //         $quotation_product_warranty->serial_id = $assign_task_product_warranty->serial_id;
                //         $quotation_product_warranty->add_serial = 0;
                //         $quotation_product_warranty->save();
                //     }
                // }

                // // cập nhật lại serial product của phiếu cc thông tin
                // foreach ($wr_information_product_warrantys as $information_product_warranty) {
                //     if($information_product_warranty->product_id == $assign_task_product_warranty->product_id
                //         && $information_product_warranty->type == $assign_task_product_warranty->type
                //         && $information_product_warranty->serial == $assign_task_product_warranty->serial_old
                //         && $information_product_warranty->device_error_id == $assign_task_product_warranty->device_error_id) {

                //         $information_product_warranty->serial = $assign_task_product_warranty->serial;
                //         $information_product_warranty->serial_id = $assign_task_product_warranty->serial_id;
                //         $information_product_warranty->add_serial = 0;
                //         $information_product_warranty->save();
                //     }
                // }

                // // cập nhật lại serial product của phiếu xử lý y/c
                // foreach ($wr_handle_request_products as $wr_handle_request_product) {
                //     if($wr_handle_request_product->product_id == $assign_task_product_warranty->product_id
                //         && $wr_handle_request_product->type == $assign_task_product_warranty->type
                //         && $wr_handle_request_product->serial == $assign_task_product_warranty->serial_old
                //     ) {
                //         $wr_handle_request_product->serial = $assign_task_product_warranty->serial;
                //         $wr_handle_request_product->serial_id = $assign_task_product_warranty->serial_id;
                //         $wr_handle_request_product->add_serial = 0;
                //         $wr_handle_request_product->save();
                //     }
                // }

                // // cập nhật lại serial product của phiếu y/c
                // foreach ($wr_request_products as $wr_request_product) {
                //     if($wr_request_product->product_id == $assign_task_product_warranty->product_id
                //         && $wr_request_product->type == $assign_task_product_warranty->type &&
                //         $wr_request_product->serial == $assign_task_product_warranty->serial_old) {
                //         $wr_request_product->serial = $assign_task_product_warranty->serial;
                //         $wr_request_product->serial_id = $assign_task_product_warranty->serial_id;
                //         $wr_request_product->add_serial = 0;
                //         $wr_request_product->save();
                //     }
                // }
            }
        }
    }
}
