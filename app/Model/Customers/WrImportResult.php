<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Serial;
use App\Model\Sale\Customer;
use App\Product;
use Illuminate\Http\UploadedFile;

class WrImportResult extends BaseModel
{

    protected $fillable = [
        'id',
        'code',
        'wr_assign_task_id',
        'wr_assign_task_code',
        'customer_id',
        'customer_name',
        'customer_code',
        'attachments',
        'sr_note',
        'status',
        'created_by',
        'updated_by',
        'approve_comment',
        'bks_approve_comment'
    ];

    const DANG_TAO = 1;
    const CHO_DUYET_KET_QUA = 2;
    const DA_DUYET_KET_QUA = 3;
    const CHO_BKS_DUYET = 4;
    const DANG_DUYET_KET_QUA = 5;
    const KHONG_DUYET = 6;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET_KET_QUA,
            'name' => 'Chờ duyệt kết quả',
            'type' => 'warning'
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
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt kết quả',
            'type' => 'danger'
        ],
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $current_employee = \Session::get('current_employee');
            $employee = \Auth::user() ? \Auth::user() : $current_employee;
            $model->company_id = $employee->info->company_id;
            $model->department_id = $employee->info->department_id;
            $model->save();
        });
    }


    public function wr_assign_task()
    {
        return $this->belongsTo(WrAssignTask::class, 'wr_assign_task_id', 'id');
    }

    public function product_warrantys()
    {
        return $this->hasMany(WrImportResultProduct::class, 'wr_import_result_id', 'id')->where('type', 1);
    }

    public function product_repairs()
    {
        return $this->hasMany(WrImportResultProduct::class, 'wr_import_result_id', 'id')->where('type', 2);
    }

    public function product_assembly()
    {
        return $this->hasMany(WrImportResultProduct::class, 'wr_import_result_id', 'id')->where('type', 3);
    }

    public function item_warrantys()
    {
        return $this->hasMany(WrImportResultItem::class, 'wr_import_result_id', 'id')->where('type', 1);
    }

    public function item_repairs()
    {
        return $this->hasMany(WrImportResultItem::class, 'wr_import_result_id', 'id')->where('type', 2);
    }

    public function item_extends()
    {
        return $this->hasMany(WrImportResultItem::class, 'wr_import_result_id', 'id')->where('type', 3);
    }

    public function service_warrantys()
    {
        return $this->hasMany(WrImportResultService::class, 'wr_import_result_id', 'id')->where('type', 1);
    }

    public function service_repairs()
    {
        return $this->hasMany(WrImportResultService::class, 'wr_import_result_id', 'id')->where('type', 2);
    }

    public function costs()
    {
        return $this->hasMany(WrImportResultCost::class, 'wr_import_result_id', 'id')->where('type', 1);
    }

    public function revenue_costs ()
    {
        return $this->hasMany(WrImportResultCost::class, 'wr_import_result_id', 'id')->where('type', 2);
    }

    public function works()
    {
        return $this->hasMany(WrImportResultWork::class, 'wr_import_result_id', 'id');
    }

    public function executors()
    {
        return $this->hasMany(WrImportResultExecutor::class, 'wr_import_result_id', 'id');
    }

    public function generateCode()
    {
        $text = 'PNKQ';
        $current_employee = \Session::get('current_employee');
        $employee = \Auth::user() ? \Auth::user() : $current_employee;
        $this->code = $employee->info->company->code . "." . $text . "." . date("Y") . generateCode(6, $this->id);
        $this->save();
    }


    public static function searchByFilter($request)
    {
        $query = WrImportResult::query()->with(['wr_assign_task']);

        $permissions = [
            'is_all_company' => 'Xem phiếu nhập kết quả theo tổng công ty',
            'is_company' => 'Xem phiếu nhập kết quả theo công ty',
            'is_department' => 'Xem phiếu nhập kết quả theo phòng ban'
        ];

        if ($request->type == 'all') {
            if (auth()->user()->can($permissions['is_all_company'])) {
            } else if (auth()->user()->can($permissions['is_company'])) {
                $query->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can($permissions['is_department'])) {
                $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
                $query->whereIn('department_id', $department_ids);
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->type == 'index') {
            $query->where('created_by', auth()->user()->id);
        } else if ($request->type == 'wait_approve_result' && auth()->user()->can('Duyệt phiếu nhập kết quả')) {
            $query->where('status', WrImportResult::CHO_DUYET_KET_QUA)->where('company_id', auth()->user()->info->company_id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->assign_task_code)) {
            $ids = WrAssignTask::where('code', 'like', '%' . $request->assign_task_code . '%')->pluck('id')->toArray();
            $query->whereIn('wr_assign_task_id', $ids);
        }

        if (!empty($request->wr_contract_code)) {
            $ids = WrAssignTask::whereHas('wr_service_contract', function($q) use ($request) {
                $q->where('code', 'like', '%' . $request->wr_contract_code . '%');
            })->pluck('id')->toArray();
            $query->whereIn('wr_assign_task_id', $ids);
        }

        if (!empty($request->request_code)) {
            $ids = WrAssignTask::whereHas('assembly_request', function($q) use ($request) {
                $q->where('code', 'like', '%' . $request->request_code . '%');
            })->pluck('id')->toArray();
            $id2s = WrAssignTask::whereHas('assign_other_request', function($q) use ($request) {
                $q->where('code', 'like', '%' . $request->request_code . '%');
            })->pluck('id')->toArray();
            $query->whereIn('wr_assign_task_id', array_merge($ids, $id2s));
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->startDate)) {
            $query->whereDate('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->whereDate('created_at', '<', addDay($request->endDate));
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public function canEdit()
    {
        return $this->created_by == auth()->user()->id && ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET);
    }

    public function canApproveResult()
    {
        return ($this->status == self::CHO_DUYET_KET_QUA) && auth()->user()->can('Duyệt phiếu nhập kết quả') && auth()->user()->info->company_id == $this->company_id;
    }

    public function syncProduct($products, $type)
    {
        WrImportResultProduct::where('wr_import_result_id', $this->id)
            ->where('type', $type)->delete();
        foreach ($products as $product) {
            //Check serial có tồn tại trong hệ thống không
            if (isset($product['serial_id'])) {
                $serial = Serial::where('product_id', $product['product_id'])->where('serial', $product['serial'])->first();
                if ($serial) {
                    $product['serial_id'] = $serial->id;
                } else {
                    $product['serial_id'] = null;
                }
            }
            $product['wr_import_result_id'] = $this->id;
            $object = new WrImportResultProduct();
            $product['device_error_id'] = @$product['product_device_errors'][0]['device_error_id'];
            $product['device_error_name'] = @$product['product_device_errors'][0]['device_error_name'];
            $object->fill($product);

            $object->save();

            if (!empty($product['product_device_errors'])) {
                $items = $product['product_device_errors'];
                foreach ($items as $item) {
                    $wrProductError = new WrImportResultProductDeviceError();
                    $wrProductError->wr_import_result_id = $this->id;
                    $wrProductError->wr_import_result_product_id = $object->id;
                    $wrProductError->device_error_name = $item['device_error_name'] ?? '';
                    $wrProductError->device_error_id = $item['device_error_id'];
                    $wrProductError->save();
                }
            }
        }
    }

    public function syncItem($items, $type)
    {
        WrImportResultItem::where('wr_import_result_id', $this->id)
            ->where('type', $type)->delete();
        foreach ($items as $product) {
            $product['wr_import_result_id'] = $this->id;
            $object = new WrImportResultItem();
            $object->fill($product);
            $object->save();
        }
    }

    public function syncService($services, $type)
    {
        WrImportResultService::where('wr_import_result_id', $this->id)
            ->where('type', $type)->delete();
        foreach ($services as $service) {
            $service['wr_import_result_id'] = $this->id;
            $object = new WrImportResultService();
            $object->fill($service);
            if (isset($service['attachment'])) {
                if (is_object($service['attachment']) && get_class($service['attachment']) == UploadedFile::class) {
                    $s3Client = new CmcS3Helper();
                    $file = $service['attachment'];
                    $result = $s3Client->putFile($file, 'wr_import_result_service');
                    if ($result) $object->attachment = $result;
                } else {
                    $object->attachment = $object['attachment'];
                }
            }
            $object->save();
        }
    }

    public function syncCost($costs)
    {
        WrImportResultCost::where('wr_import_result_id', $this->id)->where('type', 1)->delete();
        foreach ($costs as $cost) {
            $cost['wr_import_result_id'] = $this->id;
            $object = new WrImportResultCost();
            $object->fill($cost);
            if (isset($cost['attachment'])) {
                if (is_object($cost['attachment']) && get_class($cost['attachment']) == UploadedFile::class) {
                    $s3Client = new CmcS3Helper();
                    $file = $cost['attachment'];
                    $result = $s3Client->putFile($file, 'wr_import_result_cost');
                    if ($result) $object->attachment = $result;
                } else {
                    $object->attachment = $cost['attachment'];
                }
            }
            $object->save();
        }
    }

    public function syncRevenueCost($costs)
    {
        WrImportResultCost::where('wr_import_result_id', $this->id)->where('type', 2)->delete();
        foreach ($costs as $cost) {
            $cost['wr_import_result_id'] = $this->id;
            $object = new WrImportResultCost();
            $cost['type'] = 2;
            $object->fill($cost);
            if (isset($cost['attachment'])) {
                if (is_object($cost['attachment']) && get_class($cost['attachment']) == UploadedFile::class) {
                    $s3Client = new CmcS3Helper();
                    $file = $cost['attachment'];
                    $result = $s3Client->putFile($file, 'wr_import_result_cost');
                    if ($result) $object->attachment = $result;
                } else {
                    $object->attachment = $cost['attachment'];
                }
            }
            $object->save();
        }
    }

    public function syncWork($works)
    {
        WrImportResultWork::where('wr_import_result_id', $this->id)->delete();
        foreach ($works as $work) {
            $work['wr_import_result_id'] = $this->id;
            $object = new WrImportResultWork();
            $object->fill($work);
            $object->save();
        }
    }

    public function syncExecutor($executors)
    {
        WrImportResultExecutor::where('wr_import_result_id', $this->id)->delete();
        foreach ($executors as $executor) {
            $executor['wr_import_result_id'] = $this->id;
            $object = new WrImportResultExecutor();
            $object->fill($executor);
            $object->save();
        }
    }

    public function syncTimesheet($timesheets) {
        foreach ($timesheets as $timesheet) {
            $wrAssignTaskTimesheet = WrAssignTaskTimesheet::findOrFail($timesheet['id']);
            $wrAssignTaskTimesheet->checkin_actual = $timesheet['checkin_actual'];
            $wrAssignTaskTimesheet->checkout_actual = $timesheet['checkout_actual'];
            $wrAssignTaskTimesheet->time_actual = $timesheet['time_actual'];
            $wrAssignTaskTimesheet->save();
        }
    }

    public static function getForShow($id) {
        $wrImportResult = WrImportResult::query()
        ->with([
            'wr_assign_task.customer',
            'product_repairs' => function ($q) {
                $q->with([
                    'product_device_errors',
                    'product'
                ]);
            },
            'product_warrantys' => function ($q) {
                $q->with([
                    'product_device_errors',
                    'product'
                ]);
            },
            'product_assembly',
            'item_warrantys',
            'item_repairs',
            'item_extends',
            'service_warrantys',
            'service_repairs',
            'costs',
            'revenue_costs',
            'works',
            'executors',
            'employee_create' => function ($q) {
                $q->with(['info']);
            }
        ])->findOrFail($id);
        $wrImportResult->attachments = json_decode($wrImportResult->attachments, true);
        return $wrImportResult;
    }

    public static function getForEdit($id) {
        $wrImportResult = WrImportResult::query()
        ->with([
            'wr_assign_task.customer',
            'product_repairs' => function ($q) {
                $q->with([
                    'product_device_errors',
                    'product'
                ]);
            },
            'product_warrantys' => function ($q) {
                $q->with([
                    'product_device_errors',
                    'product'
                ]);
            },
            'product_assembly',
            'item_warrantys',
            'item_repairs',
            'item_extends',
            'service_warrantys',
            'service_repairs',
            'costs',
            'revenue_costs',
            'works',
            'executors',
            'employee_create' => function ($q) {
                $q->with(['info']);
            }
        ])->findOrFail($id);
        $wrImportResult->attachments = json_decode($wrImportResult->attachments, true);

        if ($wrImportResult->wr_assign_task->wr_service_contract_id) {
            $customer_products = Customer::getListProductOfCustomer($wrImportResult->customer_id);
            $customer_products_map = [];

            // Tạo một map để tra cứu nhanh hơn
            foreach ($customer_products as $customer_product) {
                $key = $customer_product['product_id'] . '|' . $customer_product['type'];
                $customer_products_map[$key] = $customer_product;
            }

            foreach ($wrImportResult->product_repairs as $product_repair) {
                $key = $product_repair->product_id . '|'  . ($product_repair->product_type == 'tpc' ? 'tp' : $product_repair->product_type);
                if (isset($customer_products_map[$key])) {
                    $customer_product = $customer_products_map[$key];
                    $product_repair->serials = $customer_product['serials']->toArray();
                    $product_repair->product_stock_qty = $customer_product['qty'];
                }
            }

            foreach ($wrImportResult->product_warrantys as $product_warranty) {
                $key = $product_warranty->product_id . '|' . ($product_warranty->product_type == 'tpc' ? 'tp' : $product_warranty->product_type);
                if (isset($customer_products_map[$key])) {
                    $customer_product = $customer_products_map[$key];
                    $product_warranty->serials = $customer_product['serials']->toArray();
                    $product_warranty->product_stock_qty = $customer_product['qty'];
                }
            }
        }
        return $wrImportResult;
    }

    public function syncSerial() {
        $wr_assign_task = $this->wr_assign_task;
        $wr_service_contract = $wr_assign_task->wr_service_contract;
        $wr_service_quotation = $wr_service_contract->wr_service_quotation;
        $wr_information = $wr_service_contract->wr_information ?? null;
        $warranty_repair_handle_request = $wr_service_contract->warranty_repair_handle_request ?? null;
        $warranty_repair_request = $warranty_repair_handle_request->warranty_repair_request ?? null;
        $wr_assign_task_products = $wr_assign_task->product_repairs;
        $wr_import_result_products = $this->product_repairs;

        $wr_service_contract_products = $wr_service_contract->product_repairs;
        $wr_service_quotation_products = $wr_service_quotation->product_repairs;
        $wr_information_products = $wr_information->product_repairs ?? [];
        $wr_handle_request_products = $warranty_repair_handle_request->products ?? [];
        $wr_request_products = $warranty_repair_request->products ?? [];

        foreach ($wr_import_result_products as $import_result_product) {
            // cập nhật lại serial product của phiếu giao việc
            foreach ($wr_assign_task_products as $assign_task_product) {
                if($assign_task_product->product_id == $import_result_product->product_id
                    && $assign_task_product->type == $import_result_product->product_type) {
                    $assign_task_product->serial = $import_result_product->serial;
                    $assign_task_product->serial_id = $import_result_product->serial_id;
                    $assign_task_product->add_serial = 0;
                    $assign_task_product->save();
                }
            }

            // cập nhật lại serial product của hợp đồng
            foreach ($wr_service_contract_products as $service_contract_product) {
                if($service_contract_product->product_id == $import_result_product->product_id
                    && $service_contract_product->type == $import_result_product->product_type) {
                    $service_contract_product->serial = $import_result_product->serial;
                    $service_contract_product->serial_id = $import_result_product->serial_id;
                    $service_contract_product->add_serial = 0;
                    $service_contract_product->save();
                }
            }

            // cập nhật lại serial product của báo giá
            foreach ($wr_service_quotation_products as $service_quotation_product) {
                if($service_quotation_product->product_id == $import_result_product->product_id
                    && $service_quotation_product->type == $import_result_product->product_type) {
                    $service_quotation_product->serial = $import_result_product->serial;
                    $service_quotation_product->serial_id = $import_result_product->serial_id;
                    $service_quotation_product->add_serial = 0;
                    $service_quotation_product->save();
                }
            }

            // cập nhật lại serial product của phiếu cc thông tin
            foreach ($wr_information_products as $information_product) {
                if($information_product->product_id == $import_result_product->product_id
                    && $information_product->type == $import_result_product->product_type) {
                    $information_product->serial = $import_result_product->serial;
                    $information_product->serial_id = $import_result_product->serial_id;
                    $information_product->add_serial = 0;
                    $information_product->save();
                }
            }

            // cập nhật lại serial product của phiếu xử lý y/c
            foreach ($wr_handle_request_products as $wr_handle_request_product) {
                if($wr_handle_request_product->product_id == $import_result_product->product_id
                    && $wr_handle_request_product->type == $import_result_product->product_type) {
                    $wr_handle_request_product->serial = $import_result_product->serial;
                    $wr_handle_request_product->serial_id = $import_result_product->serial_id;
                    $wr_handle_request_product->add_serial = 0;
                    $wr_handle_request_product->save();
                }
            }

            // cập nhật lại serial product của phiếu y/c
            foreach ($wr_request_products as $wr_request_product) {
                if($wr_request_product->product_id == $import_result_product->product_id
                    && $wr_request_product->type == $import_result_product->product_type) {
                    $wr_request_product->serial = $import_result_product->serial;
                    $wr_request_product->serial_id = $import_result_product->serial_id;
                    $wr_request_product->add_serial = 0;
                    $wr_request_product->save();
                }
            }

        }
    }

}
