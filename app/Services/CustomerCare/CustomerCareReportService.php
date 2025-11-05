<?php

namespace App\Services\CustomerCare;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\Work;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Serial;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrImportResult;
use App\Model\Customers\WrImportResultProduct;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Product\Group;
use App\Model\Sale\EquipmentOld;
use App\Model\Sale\ExternalEquipment;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CustomerCareReportService
{
    public function getContractsForReport($request)
    {
        $data = FirmContract::query()
            ->with(['employee_create.info.department'])
            ->where('customer_id', $request->customer)
            ->select('code', 'total_after_vat','created_at', 'created_by', 'approved_time');
        $logged_user = auth()->user();

        if ($logged_user->can('Xem tất cả hợp đồng')) {
            if (!empty($request->company)) {
                $data->whereHas('employee_create.info', function ($sql) use ($request) {
                    $sql->where('company_id', $request->company);
                });
            }
        } else {
            if ($logged_user->can('Xem hợp đồng công ty')) {
                $data->whereHas('employee_create.info', function ($sql) use ($logged_user) {
                    $sql->where('company_id', $logged_user->info->company_id);
                });
            } else {
                if ($logged_user->can('Xem hợp đồng phòng')) {
                    $department_ids = EmployeeManageDepartment::where('employee_id',
                        $logged_user->id)->pluck('department_id')->toArray();
                    $data->whereHas('employee_create.info', function ($sql) use ($department_ids) {
                        $sql->whereIn('department_id', $department_ids);
                    });
                } else {
                    if ($logged_user->can('Xem hợp đồng bộ phận')) {
                        $part_ids = EmployeeManagePart::where('employee_id',
                            $logged_user->id)->pluck('part_id')->toArray();
                        $data->whereHas('employee_create.info', function ($sql) use ($part_ids) {
                            $sql->whereIn('part_id', $part_ids);
                        });
                    } else {
                        $data->where('created_by', $logged_user->id);
                    }
                }
            }
        }

        if (!empty($request->department)) {
            $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                'employee_infos.id')
                ->where('department_id', $request->department)
                ->select(['e.id'])
                ->pluck('id')
                ->toArray();
            $data->whereIn('created_by', $employee_ids);
        }


        if (!empty($request->startDate)) {
            $data->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $data->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->employee_id)) {
            $data->where('created_by', $request->employee_id);
        }


        return $data;
    }

    public function getWrContractsForReport($request)
    {
        $data = WrServiceContract::query()
            ->with(['employee_create.info.department'])
            ->select('code', 'total_after_vat','created_at', 'created_by', 'approved_time')
            ->where('customer_id', $request->customer)
            ->where('type', WrServiceContract::HOP_DONG);

        $permissions = [
            'is_all_company' => 'Xem hợp đồng dịch vụ SC - BH theo tổng công ty',
            'is_company' => 'Xem hợp đồng dịch vụ SC - BH theo công ty',
            'is_department' => 'Xem hợp đồng dịch vụ SC - BH theo phòng ban'
        ];

        if (auth()->user()->can($permissions['is_all_company'])) {
        } else if (auth()->user()->can($permissions['is_company'])) {
            $data->where('company_id', auth()->user()->info->company_id);
        } else if (auth()->user()->can($permissions['is_department'])) {
            $data->where('department_id', auth()->user()->info->department_id);
        } else {
            $data->where('created_by', auth()->user()->id);
        }

        $data->where(function ($q) {
            $q->where('status', '!=', WrServiceContract::DANG_TAO)->orWhere(function ($qu) {
                $qu->where('created_by', auth()->user()->id)->where('status', WrServiceContract::DANG_TAO);
            });
        });

        if (!empty($request->department)) {
            $data->where('department_id', $request->department);
        }

        if (!empty($request->startDate)) {
            $data->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $data->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->employee_id)) {
            $data->where('created_by', $request->employee_id);
        }

        return $data;
    }

    public function getQuotationForReport($request)
    {
        $data = FirmQuotation::query()
            ->select('code', 'total_after_vat','created_at', 'created_by')
            ->with([
                'employee_create' => withInfo(true),
                'products' => function ($query) {
                    $query->select('tmp_product_id');
                },
                'customer',
                'groups',
                'costs'
            ])->where('customer_id', $request->customer);

        $logged_user = auth()->user();

        if ($logged_user->can('Xem tất cả báo giá')) {
            if (!empty($request->company)) {
                $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                    'employee_infos.id')
                    ->where('company_id', $request->company)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $data->whereIn('created_by', $employees);
            }
        } else {
            if ($logged_user->can('Xem báo giá công ty')) {
                $data->whereIn('created_by', $logged_user->company_members);
            } else {
                if ($logged_user->can('Xem báo giá phòng')) {
                    $department_ids = EmployeeManageDepartment::where('employee_id',
                        $logged_user->id)->pluck('department_id')->toArray();
                    $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                        'employee_infos.id')
                        ->whereIn('department_id', $department_ids)
                        ->select(['e.id'])
                        ->pluck('id')
                        ->toArray();
                    $data->whereIn('created_by', $employee_ids)->whereIn('created_by',
                        $logged_user->company_members);
                } else {
                    if ($logged_user->can('Xem báo giá bộ phận')) {
                        $part_ids = EmployeeManagePart::where('employee_id',
                            $logged_user->id)->pluck('part_id')->toArray();
                        $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id',
                            '=', 'employee_infos.id')
                            ->whereIn('part_id', $part_ids)
                            ->select(['e.id'])
                            ->pluck('id')
                            ->toArray();
                        $data->whereIn('created_by', $employee_ids);
                    } else {
                        $data->where('status', '!=', FirmQuotation::DANG_TAO)
                            ->where('created_by', '=', $logged_user->id);
                    }
                }
            }
        }

        if (!empty($request->department_id)) {
            $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=',
                'employee_infos.id')
                ->where('department_id', $request->department_id)
                ->select(['e.id'])
                ->pluck('id')
                ->toArray();
            $data->whereIn('created_by', $employee_ids);
        }

        if (!empty($request->startDate)) {
            $data->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $data->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->employee_id)) {
            $data->where('created_by', $request->employee_id);
        }

        return $data;
    }

    public function getWrQuotationForReport($request)
    {
        $data = WrServiceQuotation::query()
            ->with([
                'employee_create' => withInfo(true),
            ])
            ->select('code', 'total_after_vat','created_at', 'created_by')
            ->where('customer_id', $request->customer)
            ->where('type', WrServiceQuotation::QUOTATION);

        $permissions = [
            'is_all_company' => 'Xem báo giá dịch vụ SC - BH theo tổng công ty',
            'is_company' => 'Xem báo giá dịch vụ SC - BH theo công ty',
            'is_department' => 'Xem báo giá dịch vụ SC - BH theo phòng ban'
        ];

        if (auth()->user()->can($permissions['is_all_company'])) {
        } else if (auth()->user()->can($permissions['is_company'])) {
            $data->where('company_id', auth()->user()->info->company_id);
        } else if (auth()->user()->can($permissions['is_department'])) {
            $data->where('department_id', auth()->user()->info->department_id);
        } else {
            $data->where('created_by', auth()->user()->id);
        }

        if (!empty($request->department)) {
            $data->where('department_id', $request->department);
        }

        if (!empty($request->startDate)) {
            $data->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $data->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->employee_id)) {
            $data->where('created_by', $request->employee_id);
        }

        return $data;
    }

    public function getProductForReport($request)
    {
        // thiết bị cũ
        $equipment_old = EquipmentOld::query()
            ->leftJoin('products', 'equipments_old.product_id', 'products.id')
            ->leftJoin('groups', 'products.group_id', 'groups.id')
            ->leftJoin('brands as b', 'b.id', '=', 'products.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'products.model_id')
            ->leftJoin('customers', 'customers.id', '=', 'equipments_old.supplier_id')
            ->leftJoin('employees as emp', 'emp.id', '=', 'equipments_old.updated_by')
            ->leftJoin('employee_infos as emp_info', 'emp_info.id', '=', 'emp.employee_info_id')
            ->select(['equipments_old.id as id', 'groups.name as group_name', 'products.id as product_id', 'products.name as product_name',
                    'products.code as product_code', 'customers.fullname as supplier',
                    'products.guarantee',
                    'products.guarantee_type',
                    'products.avatar',
                    'groups.id as group_id', 'supplier_id',
                    'equipments_old.qty as exported_qty', 'b.name as brand', 'pm.name as model',
                    'emp_info.fullname as user_update',
                    'equipments_old.customer_id as customer_id', DB::raw('"external_old" as type'),
                    DB::raw('"" as product_no_sale_name'), 'equipments_old.usage_status',
                ]
            );

        if($request->type_supplier) {
            if($request->type_supplier == 'tp') {
                $equipment_old->whereNull('supplier_id');
            } else {
                $equipment_old->whereNotNull('supplier_id');
            }
        }

        if($request->product_name) {
            $equipment_old->where(function($q) use ($request) {
                $q->where('products.name', 'like', "%$request->product_name%")
                ->orWhere('products.code',  'like', "%$request->product_name%");
            });
        }

        $equipment_old->where('equipments_old.customer_id', $request->customer);

        self::filterProduct($request, $equipment_old);

        // thiết bị khách hàng
        $externalEquipments = ExternalEquipment::query()
            ->leftJoin('products', 'external_equipments.product_id', 'products.id')
            ->leftJoin('groups', 'products.group_id', 'groups.id')
            ->leftJoin('brands as b', 'b.id', '=', 'products.brand_id')
            ->leftJoin('customers', 'customers.id', '=', 'external_equipments.supplier_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'products.model_id')
            ->leftJoin('employees as emp', 'emp.id', '=', 'external_equipments.updated_by')
            ->leftJoin('employee_infos as emp_info', 'emp_info.id', '=', 'emp.employee_info_id')
            ->select(['external_equipments.id as id', 'groups.name as group_name', 'products.id as product_id', 'products.name as product_name',
                    'products.code as product_code', 'customers.fullname as supplier',
                    'products.guarantee',
                    'products.guarantee_type',
                    'products.avatar',
                    'groups.id as group_id', 'supplier_id',
                    'external_equipments.qty as exported_qty', 'b.name as brand', 'pm.name as model',
                    'emp_info.fullname as user_update',
                    'external_equipments.customer_id as customer_id', DB::raw('"external_equipment" as type'),
                    'external_equipments.product_no_sale_name',
                    'external_equipments.usage_status',
                ]
            );

        if($request->type_supplier) {
            if($request->type_supplier == 'tp') {
                $externalEquipments->whereNull('supplier_id');
            } else {
            }
        }

        if($request->product_name) {
            $externalEquipments->where(function($q) use ($request) {
                $q->where('products.name', 'like', "%$request->product_name%")
                ->orWhere('products.code',  'like', "%$request->product_name%");
            });
        }

        $externalEquipments->where('external_equipments.customer_id', $request->customer);
        self::filterProduct($request, $externalEquipments);

        $borrow_sell_query = BorrowSellRequestProduct::query()->with('parent.contractable.employee_create', 'parent.contractable.handover_acceptance_record')
            ->leftJoin('borrow_sell_requests', 'borrow_sell_request_products.parent_id', 'borrow_sell_requests.id')
            ->leftJoin('customers', 'borrow_sell_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'borrow_sell_request_products.product_id', 'products.id')
            ->leftJoin('groups', 'products.group_id', 'groups.id')
            ->join('borrow_sells', 'borrow_sell_requests.id', 'borrow_sells.borrow_sell_request_id')
            ->select('borrow_sell_request_products.id',
                'borrow_sell_requests.code as parent_code',
                'borrow_sell_request_products.parent_id',
                'products.product_type as product_type',
                'products.id as product_id',
                'products.guarantee',
                'products.guarantee_type',
                'products.avatar',
                'borrow_sell_request_products.product_name',
                'borrow_sell_request_products.code as product_code',
                'borrow_sell_request_products.approved_qty as exported_qty',
                'borrow_sell_requests.customer_name',
                'borrow_sell_requests.customer_type',
                'borrow_sell_requests.customer_mobile',
                'borrow_sell_requests.delivery_place',
                'borrow_sell_requests.customer_contact_name',
                'borrow_sell_requests.customer_contact_phone',
                'borrow_sell_requests.customer_id as customer_id',
                'borrow_sell_request_products.brand_id as brand_id',
                'borrow_sell_request_products.brand_name as brand',
                'borrow_sell_request_products.model_id as model_id',
                'borrow_sell_request_products.model_name as model',
                'borrow_sell_requests.created_at as date_export',
                'borrow_sell_request_products.usage_status',
                DB::raw('"borrow" as type'),
                'borrow_sells.created_at as approved_time',
                'borrow_sells.id as borrow_sell_id',
                'groups.id as group_id',
                'borrow_sell_requests.id as borrow_sell_request_id'
            )
            ->where('borrow_sell_requests.customer_id', $request->customer)
            ->where('qty', '>', 0);

        if($request->product_name) {
            $borrow_sell_query->where(function($q) use ($request) {
                $q->where('borrow_sell_request_products.product_name', 'like', "%$request->product_name%")
                ->orWhere('borrow_sell_request_products.code',  'like', "%$request->product_name%");
            });
        }

        self::filterProduct($request, $borrow_sell_query);

        $product_export_requests_query = ProductExportRequestDetail::query()->with(['parent', 'parent.firm_contract.employee_create',
            'parent.wr_service_contract.employee_create', 'parent.firm_contract.handover_acceptance_record'])
            ->leftJoin('product_export_requests', 'product_export_request_details.parent_id', 'product_export_requests.id')
            ->leftJoin('customers', 'product_export_requests.customer_id', 'customers.id')
            ->leftJoin('products', 'product_export_request_details.product_id', 'products.id')
            ->leftJoin('groups', 'products.group_id', 'groups.id')
            ->join('warehouse_export_requests', 'product_export_requests.id', 'warehouse_export_requests.product_export_request_id')
            ->join('warehouse_exports', 'warehouse_export_requests.id', 'warehouse_exports.warehouse_export_request_id')
            ->join('product_exports', 'warehouse_exports.id', 'product_exports.warehouse_export_id')
            ->select('product_export_request_details.id',
                'product_export_requests.code as parent_code',
                'product_export_request_details.parent_id',
                'products.product_type as product_type',
                'products.id as product_id',
                'products.guarantee',
                'products.guarantee_type',
                'products.avatar',
                'product_export_request_details.product_name',
                'product_export_request_details.code as product_code',
                'product_export_request_details.exported_qty',
                'product_export_requests.customer_name',
                'product_export_requests.customer_type',
                'product_export_requests.customer_mobile',
                'product_export_requests.delivery_place',
                'product_export_requests.customer_contact_name',
                'product_export_requests.customer_contact_phone',
                'product_export_requests.customer_id as customer_id',
                'product_export_request_details.brand_id as brand_id',
                'product_export_request_details.brand_name as brand',
                'product_export_request_details.model_id as model_id',
                'product_export_request_details.model_name as model',
                'product_export_request_details.created_at as date_export',
                'product_export_request_details.usage_status',
                DB::raw('"product_export" as type'),
                'product_exports.approved_time as approved_time',
                'product_exports.id as product_export_id',
                'groups.id as group_id',
                'product_export_requests.id as product_export_request_id'
            )
            ->where(['need_export' => true, 'detail_type' => ProductExportRequestDetail::HANG_HOA]);

        if($request->product_name) {
            $product_export_requests_query->where(function($q) use ($request) {
                $q->where('product_export_request_details.product_name',
                'like', "%$request->product_name%")
                ->orWhere('product_export_request_details.code','like', "%$request->product_name%");
            });
        }

        $product_export_requests_query->whereHas('parent', function ($query) {
            $query->where('product_export_requests.status', 5)
                ->whereIn('product_export_requests.type', [ProductExportRequest::XUAT_HANG_THUONG, ProductExportRequest::XUAT_HANG_KM,
                    ProductExportRequest::XUAT_BAN_DICH_VU, ProductExportRequest::XUAT_BAN_DU_AN, 14, 17]);
        })
            ->where('product_export_requests.customer_id', $request->customer);


        self::filterProduct($request, $product_export_requests_query);

        // product từ các phiếu xuất
        $query = $product_export_requests_query->unionAll($borrow_sell_query);

        $query = $query->get()->map(function ($q) {
            if($q->type == 'product_export') {
                $type = 'tp';
                $invoice = ['type' => 'product_export', 'invoice_id' => $q->product_export_request_id];

                $q->serials = Serial::getSerialForProductOfCustomer($q['product_id'], $q['product_name'], $type,
                    null, $q['customer_id'], null, false, $invoice);

                if($q->parent->firm_contract) {
                    $q->user_update = $q->parent->firm_contract->employee_create->info->fullname;
//                    HĐ bán hàng nếu HĐ có tích là Cần bàn giao thì em căn cứ vào phiếu bàn giao
//                    Còn HĐ k tích cần bàn giao thì lấy theo phiếu xuất
//                    Còn HĐ dịch vụ thì em căn cứ vào kết quả giao việc nhé, nhập kết quả ngày nào thì lấy ngày đó làm bàn giao
                    if($q->parent->firm_contract->handover_acceptance_record) {
                        $q->ngay_ban_giao = $q->parent->firm_contract->handover_acceptance_record->created_at;
                    } else {
                        $q->ngay_ban_giao = $q->date_export;
                    }

                    // thời gian bảo hành (lấy theo hđ hoặc trên thiết bị) tháng

                    $q->thoi_gian_bao_hanh = $q->parent->firm_contract->guarantee ? ($q->parent->firm_contract->guarantee. ' tháng') : '';
                    if($q->thoi_gian_bao_hanh) {
                        $q->thoi_gian_het_bao_hanh = Carbon::parse($q->ngay_ban_giao)->addMonths($q->parent->firm_contract->guarantee);
                    } else {
                        $q->thoi_gian_bao_hanh = $q->guarantee . ' ' . $q->guarantee_type;
                        if($q->guarantee_type == 'nam') {
                            $q->thoi_gian_het_bao_hanh = Carbon::parse($q->ngay_ban_giao)->addYears($q->guarantee);
                        } elseif ($q->guarantee_type == 'thang') {
                            $q->thoi_gian_het_bao_hanh = Carbon::parse($q->ngay_ban_giao)->addMonths($q->guarantee);
                        } else {
                            $q->thoi_gian_het_bao_hanh = Carbon::parse($q->ngay_ban_giao)->addDays($q->guarantee);
                        }
                    }


                } elseif ($q->parent->wr_service_contract) {
                    $q->user_update = $q->parent->wr_service_contract->employee_create->info->fullname;
                    $q->serial = '';
                    $wr_assign_task = WrAssignTask::query()->where('wr_service_contract_id', $q->parent->wr_service_contract->id)->first();
                    if($wr_assign_task) {
                        $q->ngay_ban_giao = $wr_assign_task->created_at;
                        $q->thoi_gian_het_bao_hanh = $wr_assign_task->created_at;
                    } else {
                        $q->ngay_ban_giao = null;
                        $q->thoi_gian_het_bao_hanh = null;
                    }
                    $q->thoi_gian_bao_hanh = null;
                }


            } else {
                $invoice = ['type' => 'borrow', 'invoice_id' => $q->borrow_sell_request_id];

                $q->serials = Serial::getSerialForProductOfCustomer($q['product_id'], $q['product_name'], 'tp',
                    null, $q['customer_id'], null, false, $invoice);
                if($q->parent && $q->parent->contractable) {
                    $q->user_update = $q->parent->contractable->employee_create->info->fullname;

                    if(get_class($q->parent->contractable) == FirmContract::class) {
                        if($q->parent->contractable->handover_acceptance_record) {
                            $q->ngay_ban_giao = $q->parent->contractable->handover_acceptance_record->created_at;
                        } else {
                            $q->ngay_ban_giao = $q->date_export;
                        }

                        // thời gian bảo hành (lấy theo hđ hoặc trên thiết bị) tháng

                        $q->thoi_gian_bao_hanh = $q->parent->contractable->guarantee ? ($q->parent->contractable->guarantee. ' tháng') : '';
                        if($q->thoi_gian_bao_hanh) {
                            $q->thoi_gian_het_bao_hanh = Carbon::parse($q->ngay_ban_giao)->addMonths($q->firm_contract->contractable->guarantee);
                        } else {
                            $q->thoi_gian_bao_hanh = $q->guarantee . ' ' . $q->guarantee_type;
                            if($q->guarantee_type == 'nam') {
                                $q->thoi_gian_het_bao_hanh = Carbon::parse($q->ngay_ban_giao)->addYears($q->guarantee);
                            } elseif ($q->guarantee_type == 'thang') {
                                $q->thoi_gian_het_bao_hanh = Carbon::parse($q->ngay_ban_giao)->addMonths($q->guarantee);
                            } else {
                                $q->thoi_gian_het_bao_hanh = Carbon::parse($q->ngay_ban_giao)->addDays($q->guarantee);
                            }
                        }


                    } elseif (get_class($q->parent->contractable) == WrServiceContract::class) {
                        $q->serial = '';
                        $wr_assign_task = WrAssignTask::query()->where('wr_service_contract_id', $q->parent->contractable->id)->first();
                        if($wr_assign_task) {
                            $q->ngay_ban_giao = $wr_assign_task->created_at;
                            $q->thoi_gian_het_bao_hanh = $wr_assign_task->created_at;
                            // serial

                        } else {
                            $q->ngay_ban_giao = null;
                            $q->thoi_gian_het_bao_hanh = null;
                        }

                        $q->thoi_gian_bao_hanh = null;
                    }
                }
            }


            return $q;
        });

//        $products = $equipment_old->unionAll($externalEquipments)->get()->merge($query);

        if($request->type_supplier == 'ncck') {
            $products = $externalEquipments->get();
        } else if($request->type_supplier == 'tp'){
            $products = $equipment_old->get()->merge($query);
        } else {
            $products = $equipment_old->unionAll($externalEquipments)->get()->merge($query);
        }


        $groups = Group::query()->whereIn('id', $products->pluck('group_id')->toArray())->get();

        $groups = $groups->map(function ($group) use ($products) {
            $product_data = [];
            foreach ($products as $product) {
                if ($product->group_id == $group->id) {
                    if($product->type == 'external_old' || $product->type == 'external_equipment') {
                        $product->thoi_gian_bao_hanh = $product->guarantee . ' ' . $product->guarantee_type;
                        if($product->type == 'external_old') {
                            $type = 'tp';
                            $product->serials = Serial::getSerialForProductOfCustomer($product->product_id, $product->product_name, $type,
                                @$product->product_no_sale_name ?? null, $product->customer_id, $product->supplier_id, false);
                        } else if($product->type == 'external_equipment') {
                            $type = 'ncck';
                            $product->serials = Serial::getSerialForProductOfCustomer($product->product_id, $product->product_name, $type,
                                @$product->product_no_sale_name ?? null, $product->customer_id, $product->supplier_id, false);
                        }
                    }
                    $product_data[] = $product;
                }
            }

            $group->products = $product_data;

            return $group;
        });

        $groups = $groups->transform(function ($group) {
            $productGroup = collect();
            $products = $group->products;
            foreach ($products as $index => $product) {
                if($product['type'] == 'external_old' || $product['type'] == 'external_equipment' || $product['type'] == 'borrow' || $product['type'] == 'product_export') {
                    $productGroup->push($product);
                    unset($products[$index]);
                }
            }


            $productGroup = $productGroup->map(function ($pgroup) {
                foreach ($pgroup['serials'] as $serial) {
                    if($pgroup['type'] == 'external_old' || $pgroup['type'] == 'external_equipment') {
                        $productAddSerial = [
                            'product_id' => $pgroup['product_id'],
                            'ngay_ban_giao' => '',
                            'thoi_gian_bao_hanh' => $pgroup['thoi_gian_bao_hanh'],
                            'thoi_gian_het_bao_hanh' => '',
                            'ngay_ban_giao' => '',
                            'parent_code' => $pgroup['parent_code'],
                            'parent_id' => $pgroup['parent_id'],
                        ];
                    } else {
                        $productAddSerial = [
                            'product_id' => $pgroup['product_id'],
                            'ngay_ban_giao' => $pgroup['ngay_ban_giao'],
                            'thoi_gian_bao_hanh' => $pgroup['thoi_gian_bao_hanh'],
                            'thoi_gian_het_bao_hanh' => $pgroup['thoi_gian_het_bao_hanh'],
                            'ngay_ban_giao' => $pgroup['ngay_ban_giao'],
                            'parent_code' => $pgroup['parent_code'],
                            'parent_id' => $pgroup['parent_id'],
                        ];
                    }

                    $serial['product'] = $productAddSerial;
                }

                return $pgroup;
            });

            if($productGroup->count()) {
                $productGroupExternalEquipment = $productGroup->filter(function ($p) {
                    return $p->type == 'external_equipment';
                });

                $productGroupTp = $productGroup->filter(function ($p) {
                    return $p->type != 'external_equipment';
                })->groupBy('product_id');

                $productGroup = $productGroupTp->map(function ($productGr) use ($productGroupExternalEquipment) {
                    $product_ = $productGr[0];

                    $hasOldEquimentProduct = $productGr->filter(function ($p) {
                        return $p->type == 'external_old';
                    });

                    $hasProductExport = $productGr->filter(function ($p) {
                        return $p->type == 'product_export' || $p->type == 'borrow';
                    });

                    $product_['hasOldEquimentProduct'] = $hasOldEquimentProduct->count() ? true : false;

                    $total_export_qty = $productGr->sum('exported_qty');

                    $hasProductExports_ = [];
                    foreach ($hasProductExport as $item) {
                        $serialActive = $item['serials']->filter(function ($item) {return $item['status'] == 1;});
                        $countSerials = count($serialActive) + 1;

                        if($item['exported_qty'] > count($serialActive)) {
                            for ($i = 0; $i <= ($item['exported_qty'] - $countSerials); $i ++) {
                                $item['serials']->push(new \stdClass());
                            }
                        }

                        $hasProductExports_[] = [
                            'product_id' => $item['product_id'],
                            'product_name' => $item['product_name'],
                            'customer_id' => $item['customer_id'],
                            'customer_name' => $item['customer_name'],
                            'supplier_id' => $item['supplier_id'],
                            'invoice_id' => $item['parent_id'],
                            'invoice_code' => $item['parent_code'],
                            'exported_qty' => $item['exported_qty'],
                            'total_export_qty' => $total_export_qty,
                            'type' => $item['type'],
                            'isEditSerial' => count($item['serials']) ? false : true,
                            'serials' => count($item['serials']) ? $item['serials'] : null,
                        ];
                    }

                    $product_['hasProductExport'] = false;

                    if($hasProductExport->count()) {
                        $product_['hasProductExport'] = true;
                        $product_['productExportAndBorrow'] = $hasProductExports_;
                    }

                    if(count($productGr) > 1) {
                        $serials = array_merge(...($productGr->pluck('serials')->toArray()));
                        $serials = array_filter($serials, function ($item) {
                            return is_array($item);
                        });

                        $product_['exported_qty'] = $total_export_qty;
                        $product_['serials'] = $serials;

                        $productGr->push($product_);

                        $productGr = $productGr->last();

                    } else {

                        $product_['serials'] = array_filter($product_['serials']->toArray(), function ($item) {
                            return is_array($item);
                        });
                    }

                    return $productGr;
                })->flatten();

                $productGroup = $productGroup->merge($productGroupExternalEquipment);
            }

            $group->products = $productGroup;
            return $group;
        });

        return $groups;
    }

    public static function filterProduct($request, $query) {
        if($request->group_id) {
            $query->where('group_id', $request->group_id);
        }
    }

    public function getTableQuotations($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. Carbon::parse($item->created_at)->format('d/m/Y'). '</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($item['code'] ?? '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['total_after_vat'] != 0 ? formatCurrency($item['total_after_vat']) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->employee_create->fullname ?? '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->employee_create->info->department->name ?? '-') .'</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Ngày lập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 420px"><b>Số báo giá</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Tổng thanh toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Người tạo</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 290px"><b>Phòng ban</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center;"><b></b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="2" ><b>Tổng cộng</b></td>
                    <td style="border: 1px solid black; text-align: right;"><b>'. formatCurrency($data['sum_total_money']) .'</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b></b></td>
                    <td style="border: 1px solid black; text-align: center;"><b></b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getTableContracts($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. Carbon::parse($item->created_at)->format('d/m/Y'). '</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($item['code'] ?? '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item['total_after_vat'] != 0 ? formatCurrency($item['total_after_vat']) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. (isset($item->approved_time) ? Carbon::parse($item->approved_time)->format('d/m/Y') : ''). '</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->employee_create->fullname ?? '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->employee_create->info->department->name ?? '-') .'</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Ngày lập</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 420px"><b>Số hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Tổng thanh toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Ngày hiệu lực</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Người tạo</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 290px"><b>Phòng ban</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center;"><b></b></td>
                    <td style="border: 1px solid black; text-align: center;" colspan="2" ><b>Tổng cộng</b></td>
                    <td style="border: 1px solid black; text-align: right;"><b>'. formatCurrency($data['sum_total_money']) .'</b></td>
                    <td style="border: 1px solid black; text-align: center;"><b></b></td>
                    <td style="border: 1px solid black; text-align: center;"><b></b></td>
                    <td style="border: 1px solid black; text-align: center;"><b></b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getTableGroupProducts($data)
    {
        $rows = '';
        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;" colspan="9"><b>'. str_replace('&', ' &amp; ',$item['name']) . '</b></td>';
            $rows .= '</tr>';
            foreach ($item->products as $key => $product) {
                $serials = [];
                foreach ($product['serials'] as $key => $serial) {
                    $serials[] = $serial->serial;
                }
                $serial_name = implode(', ', $serials);
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1) .'.'. ($key + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. (($product['product_no_sale_name'] != null) ? $product['product_no_sale_name'] .' - ' : '') . ($product['product_name']  ?? '').'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($product['brand'] ?? '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($product['model'] ?? '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($product['product_code'] ?? '') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($product['exported_qty'] != 0 ? formatCurrency($product['exported_qty']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. $serial_name . '</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($product['usage_status'] == 1 ? 'Đang sử dụng' : 'Ngưng sử dụng') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. (isset($product['supplier']) ? $product['supplier'] : 'Tân Phát') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($product['user_update'] ?? '-') .'</td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 420px"><b>Tên thiết bị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Thương hiệu</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Model</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Mã thiết bị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Số lượng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Serial thiết bị làm dịch vụ</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Tình trạng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>NCC thiết bị</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 190px"><b>Người nhập thông tin</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }
}
