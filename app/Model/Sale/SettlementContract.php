<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\FileHelper;
use App\Helpers\FilterDepartmentHelper;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\File;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrSettlement\WrSettlementContractDetail;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Services\Sale\LiquidationRecordService;
use App\Traits\ContractApproveHistoryTrait;
use App\Traits\GenerateCodeTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SettlementContract extends BaseModel
{
    use GenerateCodeTrait, ContractApproveHistoryTrait;

    protected $prefix = "QTHD";

    public const DANG_TAO = 1;
    public const DOI_TP_DUYET = 2;
    public const DOI_BGD_DUYET = 3;
    public const DOI_KT_DUYET = 4;
    public const DA_DUYET = 5;
    public const TU_CHOI = 6;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DOI_TP_DUYET,
            'name' => 'Chờ TP duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DOI_BGD_DUYET,
            'name' => 'Chờ BGD duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DOI_KT_DUYET,
            'name' => 'Chờ KT duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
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
        self::created(function ($model) {
            $employee_create = Auth::user();
            $info = $employee_create->info ?? null;
            if (!$model->company_id) {
                $model->company_id = $info->company_id;
                $model->department_id = $info->department_id;
                $model->part_id = $info->part_id;
                $model->save();
            }


            // xóa khỏi danh sách chờ quyết toán
            $condition = [
                'contractable_id' => $model->contractable_id,
                'contractable_type' => $model->contractable_type,
            ];

            ContractWaitingSettlement::query()
                ->where($condition)
                ->delete();
        });
    }

    protected $dates = ['created_at', 'updated_at', 'handover_date', 'payment_due_date', 'latest_payment_date', 'approved_time'];

    protected $fillable = [
        'code',
        'status',
        'parent_id',
        'contractable_id',
        'contractable_type',
        'product_export_id',
        'product_export_code',
        'product_export_request_id',
        'product_export_request_code',
        'borrow_sell_id',
        'borrow_sell_code',
        'borrow_sell_request_id',
        'borrow_sell_request_code',
        'contract_code',
        'customer_id',
        'customer_name',
        'identity_card_number',
        'employee_name',
        'department_name',
        'customer_address',
        'customer_mobile',
        'actual_revenue',
        'actual_amount',
        'amount_owed',
        'handover_date',
        'payment_due_date',
        'latest_payment_date',
        'days_overdue',
        'calculate_interest',
        'amount_calculate_interest',
        'number_days_calculate_interest',
        'interest_rate',
        'amount_interest',
        'approver_id',
        'approved_time',
        'approved_comment',
        'note',
        'reject_note',
        'company_id',
        'department_id',
        'part_id',
        'commission_sale'
    ];

    public function parent () {
        return $this->belongsTo(SettlementContract::class, 'parent_id');
    }

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo
     */
    public function product_export_request()
    {
        return $this->belongsTo(ProductExportRequest::class);
    }

    /**
     * @return BelongsTo
     */
    public function product_export()
    {
        return $this->belongsTo(ProductExport::class);
    }

    /**
     * @return BelongsTo
     */
    public function borrow_sell_request()
    {
        return $this->belongsTo(BorrowSellRequest::class);
    }

    /**
     * @return BelongsTo
     */
    public function borrow_sell()
    {
        return $this->belongsTo(BorrowSell::class);
    }

    /**
     * @return MorphMany
     */
    public function attachments()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @return BelongsTo
     */
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id');
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return $this->created_by == Auth::id() && in_array($this->status, [self::DANG_TAO, self::TU_CHOI]);
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == Auth::id() && in_array($this->status, [self::DANG_TAO, self::TU_CHOI]);
    }

    /**
     * @return HasOne
     */
    public function detail()
    {
        return $this->hasOne(SettlementContractDetail::class);
    }

    /**
     * @return HasOne
     */
    public function firm_detail()
    {
        return $this->hasOne(FirmSettlementContractDetail::class);
    }

    /**
     * @return HasOne
     */
    public function wr_detail()
    {
        return $this->hasOne(WrSettlementContractDetail::class);
    }


    /**
     * @return HasMany
     */
    public function departments()
    {
        return $this->hasMany(SettlementContractDepartment::class);
    }

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(SettlementContractEmployee::class);
    }

    public function settlement_tabs ()
    {
        return $this->hasMany(SettlementContractTab::class, 'settlement_id');
    }

    public function support_customer_1()
    {
        return $this->belongsTo(Customer::class, 'support_customer_1', 'id');
    }

    public function support_customer_2()
    {
        return $this->belongsTo(Customer::class, 'support_customer_2', 'id');
    }

    public function canChooseCustomerSupport1 ()
    {
        $contract = $this->contractable;
        if (!$contract) return false;
        $firm_support_accounting = $contract->support_accounting;
        $department_main_company = $firm_support_accounting->department_main->department_root->company_id;
        $ds = $firm_support_accounting->departments_support[0] ?? null;
        if ($ds && ($department_main_company != $ds->department_root->company_id)) return true;
        return false;
    }

    public function canChooseCustomerSupport2 ()
    {
        $contract = $this->contractable;
        if (!$contract) return false;
        $firm_support_accounting = $contract->support_accounting;
        $department_main_company = $firm_support_accounting->department_main->department_root->company_id;
        $ds = $firm_support_accounting->departments_support[1] ?? null;
        if ($ds && ($department_main_company != $ds->department_root->company_id)) return true;
        return false;
    }

    /**
     * @return MorphMany
     */
    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')
            ->orderBy('group')
            ->orderBy('id');
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::with([
            'contractable.customer',
            'employee_create' => withInfo()
        ]);
        $query->whereNull('parent_id');
        $permissions = [
            'is_all_company' => Auth::user()->can('Xem quyết toán hợp đồng theo tổng công ty'),
            'is_company' => Auth::user()->can('Xem quyết toán hợp đồng theo công ty'),
            'is_department' => Auth::user()->can('Xem quyết toán hợp đồng theo phòng ban'),
            'is_part' => Auth::user()->can('Xem quyết toán hợp đồng theo bộ phận'),
        ];
        $user = Auth::user();
        $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
        if ($request->type == 'all') {
            if ($permissions['is_all_company']) {
                $query = $query->where(function ($qu) {
                    $qu->orWhere(function($q) {
                        $q->where('status', '!=', self::DANG_TAO);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else if ($permissions['is_company']) {
                $query = $query->where(function ($qu) use ($user) {
                    $qu->orWhere(function($q) use ($user) {
                        $q->where('company_id', auth()->user()->info->company_id)
                        ->where('status', '!=', self::DANG_TAO);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else if ($permissions['is_department']) {
                $query = $query->where(function ($qu)  use ($department_ids) {
                    $qu->orWhere(function($q)  use ($department_ids) {
                        $q->whereIn('department_id', $department_ids)
                        ->where('status', '!=', self::DANG_TAO);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else if ($permissions['is_part']) {
                $part_ids = EmployeeManagePart::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('part_id')
                    ->toArray();
                $query = $query->where(function ($qu)  use ($part_ids) {
                        $qu->orWhere(function($q)  use ($part_ids) {
                            $q->whereIn('part_id', $part_ids)
                            ->where('status', '!=', self::DANG_TAO);
                        })
                        ->orWhere(function ($q2) {
                            $q2->where('created_by', auth()->user()->id);
                        });
                });
            } else if ($user->can('Kế toán duyệt quyết toán hợp đồng')){
                $query = $query->where(function ($qu) use ($user) {
                    $qu->orWhere(function($q) use ($user) {
                        $q->where('company_id', auth()->user()->info->company_id)
                            ->whereIn('status', [self::DOI_KT_DUYET]);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else if ($user->can('Trưởng phòng duyệt quyết toán hợp đồng')) {
                $query = $query->where(function ($qu)  use ($department_ids) {
                    $qu->orWhere(function($q)  use ($department_ids) {
                        $q->whereIn('department_id', $department_ids)
                        ->whereIn('status', [self::DOI_TP_DUYET])
                        ->where('company_id', Auth::user()->info->company_id);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else if ($user->can('Ban giám đốc duyệt quyết toán hợp đồng')) {
                $query = $query->where(function ($qu) {
                    $qu->orWhere(function($q) {
                        $q->whereIn('status', [self::DOI_BGD_DUYET])
                        ->where('valid_approver_id', auth()->user()->id)
                        ->where('company_id', Auth::user()->info->company_id);
                    })
                    ->orWhere(function ($q2) {
                        $q2->where('created_by', auth()->user()->id);
                    });
                });
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            // $query->where(function ($q) {
            //     $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
            //         $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
            //     });
            // });
        } elseif ($request->type == 'waiting') {
            if ($user->can('Kế toán duyệt quyết toán hợp đồng')) {
                $query->whereIn('status', [self::DOI_KT_DUYET])
                    ->where('company_id', Auth::user()->info->company_id);
            } elseif ($user->can('Trưởng phòng duyệt quyết toán hợp đồng')) {
                $query->whereIn('status', [self::DOI_TP_DUYET])
                    ->whereIn('department_id', $department_ids)
                    ->where('company_id', Auth::user()->info->company_id);
            } else {
                $query->whereIn('status', [self::DOI_BGD_DUYET])->where('valid_approver_id', auth()->user()->id)
                ->where('company_id', Auth::user()->info->company_id);
            }
        } elseif ($request->type == 'accounting' && $user->can('Kế toán duyệt quyết toán hợp đồng')) {
            $query->whereIn('status', [self::DOI_KT_DUYET, self::DA_DUYET]);
            FilterDepartmentHelper::applyFilterWithCreatedBy($query, $request);
        } else {
            $query->where('created_by', '=', Auth::id());
        }

        if (!empty($request->startDate)) {
            $query = $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->contract_code)) {
            $query->whereHasMorph('contractable', [Contract::class, FirmContract::class, WrServiceContract::class],
                function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->contract_code . '%');
                });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($customer = $request->customer) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class, FirmContract::class],
                function ($q) use ($customer) {
                    $q->whereHas('customer', function ($q) use ($customer) {
                        $q->where('customer_id', $customer);
                    });
                });
        }

        if ($request->technical_staff_id) {
            $query->where('technical_staff_id', $request->technical_staff_id);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->approver_id) {
            $query->where('approver_id', $request->approver_id);
        }

        if ($request->date) {
            $query->where('date', Carbon::createFromFormat('d/m/Y', $request->date)->format('Y-m-d'));
        }

        return $query;
    }

    /**
     * @return void
     */
    public function sendApprove($permission, $is_same_department = true)
    {
        $content = "Bạn có một yêu cầu quyết toán hợp đồng cần duyệt từ " . $this->employee_create->info->fullname;
        $url = route("settlementContract.show", $this->id, false);
        NotificationHelper::sendNotifyWithPermission($permission, $url, $content, $is_same_department);
    }

    // public function canApprove()
    // {
    //     return $this->status == 2 || $this->status == 4 || $this->status == 3;
    // }

    /**
     * @return void
     */
    public function checkAndCreateLiquidationRecord()
    {
        $contractable = $this->contractable;
        if (!$contractable->liquidation_record) {
            $data = LiquidationRecordService::getDataForLiquidationRecord($contractable, get_class($contractable));
            $record = new LiquidationRecord();
            $record->fill([
                'code' => LiquidationRecord::generateCode(),
                'status' => 3,
                'contractable_id' => $this->contractable_id,
                'contractable_type' => $this->contractable_type,
                'contract_code' => $this->contract_code,
                'customer_id' => $this->customer_id,
                'customer_name' => $this->customer_name,
                'identity_card_number' => $this->identity_card_number,
                'customer_address' => $data['customer_address'],
                'customer_mobile' => $data['customer_contact_phone'],
                'employee_name' => $data['employee_name'],
                'department_name' => $data['department_name'],
                'payed_cost' => $data['payed_cost'],
                'total_amount_processed' => $data['total_amount_processed'],
                'total_amount_paid' => $data['total_amount_paid'],
                'amount_purchaser_fine' => 0,
                'amount_seller_fine' => 0,
                'amount_left_to_pay' => $data['total_amount_processed'] - $data['total_amount_paid'],
                'approver_id' => $this->approver_id,
                'approved_time' => $this->approver_id,
                'print_template' => '',
            ]);
            $record->save();
        }
    }

    /**
     * @return bool
     */
    public function canDepartmentApprove()
    {
        if (in_array($this->status, [self::DANG_TAO, self::DA_DUYET, self::TU_CHOI])) {
            return false;
        }
        if (Auth::user()->hasRole('Super Admin')) return true;
        $user = Auth::user();
        if ($this->status == self::DOI_TP_DUYET && $user->can('Trưởng phòng duyệt quyết toán hợp đồng')) {
            $department_id = $this->department_id;
            $departments = $user->departments()->pluck('department_id')->toArray();
            return (in_array($department_id, $departments));
        } elseif ($this->status == self::DOI_BGD_DUYET && Auth::id() == $this->valid_approver_id) {
            return true;
        } elseif ($this->status == self::DOI_KT_DUYET && $user->can('Kế toán duyệt quyết toán hợp đồng')) {
            return true;
        }
        return false;
    }

    /**
     * @param $attachments
     * @param $delete_attachments
     */
    public function syncAttachments($attachments, $delete_attachments)
    {
        if ($delete_attachments) {
            FileHelper::deleteFiles($delete_attachments, $this->id, self::class);
        }

        if ($attachments) {
            FileHelper::uploadFiles($attachments, 'settlement_contracts', $this->id, self::class);
        }
    }

    /**
     * @return void
     */
    public function markSettlementing()
    {
        if ($this->product_export_request_id) {
            $this->product_export_request()->update(['status' => ProductExportRequest::DANG_QUYET_TOAN]);
            $this->product_export()->update(['status' => ProductExport::DANG_QUYET_TOAN]);
        } elseif($this->borrow_sell_request_id) {
            $this->borrow_sell_request()->update(['status' => BorrowSellRequest::DANG_QUYET_TOAN]);
            $this->borrow_sell()->update(['status' => BorrowSell::DANG_QUYET_TOAN]);
        } else {
            $this->contractable->markSettlementingContract();
        }
    }

    /**
     * @return void
     */
    public function markSettlement()
    {
        if ($this->product_export_request_id) {
            $this->product_export_request()->update(['status' => ProductExportRequest::DA_QUYET_TOAN]);
            $this->product_export()->update(['status' => ProductExport::DA_QUYET_TOAN]);
        } elseif ($this->borrow_sell_request_id) {
            $this->borrow_sell_request()->update(['status' => BorrowSellRequest::DA_QUYET_TOAN]);
            $this->borrow_sell()->update(['status' => BorrowSell::DA_QUYET_TOAN]);
        } else {
            $this->contractable->markSettlementContract();
        }
    }

    /**
     * @return void
     */
    public function unMarkSettlement()
    {
        if ($this->product_export_request_id) {
            $this->product_export_request()->update(['status' => ProductExportRequest::DA_HACH_TOAN]);
            $this->product_export()->update(['status' => 1]);
        } elseif ($this->borrow_sell_request_id) {
            $this->borrow_sell_request()->update(['status' => 1]);
            $this->borrow_sell()->update(['status' => 1]);
        } else {
            $this->contractable->unMarkSettlementContract();
        }
    }

    public static function getDataForRender($request)
    {
        $query = SettlementContract::query()->select([
            DB::raw("CONCAT(contractable_id,'-',contractable_type) as key_group"),
            'contractable_id',
            'contractable_type',
            'product_export_id',
            'borrow_sell_id',
            'date_accounting'
        ]);
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->whereDate('date_accounting', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->whereDate('date_accounting', '<=', $date_to);
        }
        return $query->get()->groupBy('key_group');
    }

    public function getDataForExport($data, $request, $user = null) {
        $current_user = $user ?? auth()->user();
        $result['HEADER'] = $current_user->info->company->header;
        $result['CHI_TIET'] = $this->getTableList($data, $request);
        $result['TITLE'] = 'DANH SÁCH QUYẾT TOÁN HỢP ĐỒNG';
        $result['COLSPAN'] = 11;
        $result['WIDTH'] = 1780;
        $result['COUNT_DATA'] = count($data);
        $result['COLUMN'] = 'E';
        return $result;
    }

    public function getTableList($data, $request){
        $table = '';

        $commission_sale = 0;
        foreach ($data as $index => $item) {

            $status = array_find_el(self::STATUSES, function($el) use ($item) {
                return $el['id'] == $item->status;
            })['name'];

            $commission_sale += $item['commission_sale'];

            $table = $table . '<tr>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $item['code'])  . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' . ($item->contractable ? str_replace('&', ' &amp; ', $item->contractable->code) : '')  . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->contractable ? str_replace('&', ' &amp; ', $item->contractable->customer->code) . ' - ' . str_replace('&', ' &amp; ', $item->contractable->customer->fullname) : ''). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black">' .  ($item['commission_sale']). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item->employee_create->fullname) . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->date_accounting ? (Carbon::parse($item->date_accounting)->format('d/m/Y') ) : ""). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approved_time ? (Carbon::parse($item->approved_time)->format('d/m/Y') ) : ""). '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  ($item->approver ? str_replace('&', ' &amp; ', $item->approver->fullname) : '') . '</td>';
            $table = $table . '<td style="vertical-align: center; word-wrap: break-word; text-align: left; border: 1px solid black">' .  str_replace('&', ' &amp; ', $status) . '</td>';
            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Số quyết toán</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Số hợp đồng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 280px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 160px; border: 1px solid black"><b>Doanh số tiêu chuẩn</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày tạo</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người tạo</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người hạch toán</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Ngày duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Người duyệt</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; width: 120px; border: 1px solid black"><b>Trạng thái</b></td>
            </tr>

            ' . $table . '
            <tr>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black" colspan="3"><b>Tổng cộng</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: right; border: 1px solid black"><b>' . ($commission_sale) . '</b></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
                <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black"></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }
}
