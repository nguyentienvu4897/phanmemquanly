<?php

namespace App\Services\DeliveryTripAccounting;

use App\Contract;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\Company;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Department;
use App\Model\Common\Drive;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Road;
use App\Model\Common\Vehicle;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\ExportModel;
use App\Model\Warehouse\ImportModel;
use App\Model\Warehouse\ProductExport;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class DeliveryTripAccountingService
{
    public $total = [];

    public function getDataPrint($request, $data) {
        $deliveryTrip = DeliveryTrip::getDataForApprove($data['delivery_trip_id']);
        $result['CHI_TIET'] = $this->getTable($data);
        $result['SO_PHIEU'] = $data['code'];
        $result['NGAY_LAP'] = Carbon::parse($data['created_at'])->format('d/m/Y');

        $vehicle = Vehicle::query()->with(['license_plate', 'drivers', 'company_drivers'])->find($deliveryTrip['vehicle_id']);
        $result['BSX'] = $vehicle->license_plate->name;
        $result['CHUYEN_XE'] = $deliveryTrip['name'];

        if($vehicle->driver_type == 1) {
            $result['LAI_XE'] = Drive::query()->find($deliveryTrip['driver_id'])->name;
        } else {
            $result['LAI_XE'] = EmployeeInfo::query()->find($deliveryTrip['company_driver_id'])->fullname;
        }

        $result['SDT_LX'] = $deliveryTrip['driver_phone'];
        if($deliveryTrip['vehicle_owner']) {
            $result['NCC_VAN_CHUYEN'] = $deliveryTrip['vehicle_owner']['fullname'];
        }  elseif ($deliveryTrip['vehicle_company']) {
            $result['NCC_VAN_CHUYEN'] = $deliveryTrip['vehicle_company']['name'];
        }

        $result['DONG_XE_TINH_CUOC'] = $deliveryTrip['vehicle_category']['name'];
        $result['TAI_TRONG_XE_TINH_CUOC'] = $deliveryTrip['vehicle_payload']['name'];
        $road = Road::query()->find($deliveryTrip['road_id']);
        $result['TUYEN_DUONG'] = $road->name;

        $result['KM_1_CHIEU'] = $road->km;
        $result['CUOC_1_CHIEU'] = $road->cost;
        $result['DI_2_CHIEU'] = $road->is_two_way ? 'Có' : 'Không';

        $result['KM_2_CHIEU'] = null;
        $result['CUOC_2_CHIEU'] = null;

        if($road->is_two_way) {
            $result['KM_2_CHIEU'] = $road->km * 2;
            $result['CUOC_2_CHIEU'] = $road->cost * 2;
        }

        // bảng giá đang có hiệu lực
        $now = Carbon::now()->format('Y-m-d');
        $priceList = PriceListValidDelivery::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();


        // đơn giá cước vượt trội trong bảng giá hiệu lực lấy theo tải trọng và dòng xe
        $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $deliveryTrip['vehicle_category_id'])->first();
        $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $deliveryTrip['vehicle_payload_id'])->first();

        $result['CUOC_VUOT_TROI'] = formatCurrency($priceListDeliveryVehiclePayload->extra_price);
        $result['KM_CHOT'] = $deliveryTrip['total_km_actual'];
        $result['KM_BAT_DAU_TINH_CUOC_VUOT_TROI'] = $deliveryTrip['total_km_actual'] + $priceList->km_actual;


        $result['KM_VUOT_TROI_THUC_TE'] = $deliveryTrip['km_additional'];
        $result['CUOC_VUOT_TROI_THUC_TE'] = formatCurrency($deliveryTrip['price_additional']);
        $result['CUOC_VAN_CHUYEN_THUC_TE'] = formatCurrency($deliveryTrip['total_cost_transition']);
        $result['CUOC_VAN_CHUYEN_THEO_CONG_THUC'] = $road->is_two_way ? formatCurrency( $road->cost * 2) : formatCurrency($road->cost);
        $result['CHENH_LECH'] = formatCurrency($deliveryTrip['diff_cost']);
        $result['GHI_CHU'] = ($deliveryTrip['diff_note']);
        $result['KM_DI'] = formatCurrency($deliveryTrip['km_start']);
        $result['KM_VE'] = formatCurrency($deliveryTrip['km_finish']);
        return $result;
    }

    public function getTable($data)
    {
        $data = $data->toArray();
        $activities = array_merge($data['warehouse_exports'], $data['warehouse_imports']);
        $table = '';

        foreach ($activities as $index => $activity) {
            $employee_request = '';
            if(@$activity['warehouse_export_request_id']) {
                $employee_request = $activity['warehouse_export_request']['product_export_request']['employee_create']['info']['fullname'];
            }

            if(@$activity['warehouse_import_request_id']) {
                $employee_request = $activity['warehouse_import_request']['product_import_request']['employee_create']['info']['fullname'];
            }

            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . $activity['code']  . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $activity['road']['name']. '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  number_format($activity['total_km_actual']). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  formatCurrency($activity['total_cost_transition']). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . $employee_request . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  ($activity['is_bulky'] ? 'Có' : 'Không'). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  ($activity['is_company_sp'] ? 'Có' : 'Không'). '</td>';
            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Phiếu xuất kho</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Tuyến đường</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>KM</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Cước vận chuyển</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Người yêu cầu</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Hàng cồng kềnh</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Công ty hỗ trợ</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function getDataPrintList($request, $data) {
        $result['CHI_TIET'] = $this->getTableList($data);
        return $result;
    }

    public function getTableList($data){
        $table = '';

        foreach ($data as $index => $item) {
            if ($item->status == 1) {
                $status = 'Đang tạo';
            } else if ($item->status == 2) {
                $status = 'Đã hạch toán';
            }

            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . $item['code']  . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $item->delivery_trip->name. '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $item->supplier->fullname . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  formatCurrency($item->delivery_recipe) . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  formatCurrency($item->total_cost_transition) . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $item->employee_create->info->fullname . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $status. '</td>';
            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Số phiếu</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Chuyến xe</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Nhà cung cấp</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Cước vận chuyển theo CT</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Cước vận chuyển thực tế</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Người tạo</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Ngày tạo</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Trạng thái</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function accountingDelivery($activities, $deliveryTrip, $request, $deliveryTripAccounting) {
        $works = Work::getByCode();
        $cost_debts = CostDebt::getByCode();
        $accounts = [];
        $group = 1;
        $total_cost_transition = 0;

        foreach ($activities as $activity) {
            if (isset($activity->warehouse_export_id)) {
                $warehouse_export = $activity->warehouse_export;
                $warehouse_export_request = $warehouse_export->warehouse_export_request;
                $product_export_request = $warehouse_export_request->product_export_request;
                if (in_array($product_export_request->type ,[ExportModel::XUAT_HANG_THUONG, ExportModel::XUAT_HANG_KM, ExportModel::XUAT_BAN_HD_HANG, ExportModel::XUAT_KM_HD_HANG, ExportModel::XUAT_BD_SC])) {
                    if ($product_export_request->firm_contract_id) {
                        $contractable_id = $product_export_request->firm_contract_id;

                        // hạch toán vào hợp đồng gốc
                        $f_contract = FirmContract::query()->find($contractable_id);
                        if($f_contract->parent_contract_id) {
                            $contractable_id = $f_contract->parent_contract_id;
                        }

                        $contractable_type = FirmContract::class;
                    } else if ($product_export_request->wr_service_contract_id) {
                        $contractable_id = $product_export_request->wr_service_contract_id;

                        // hạch toán vào hợp đồng gốc
                        $wr_contract = WrServiceContract::query()->find($contractable_id);
                        if($wr_contract->parent_id) {
                            $contractable_id = $wr_contract->parent_id;
                        }

                        $contractable_type = WrServiceContract::class;
                    } else {
                        $contractable_id = null;
                        $contractable_type = null;
                    }

                    // xuất theo hđ nếu nhân viên chịu ht vào 35241

                    if ($activity->is_company_sp == 0) {
                        AccountDetail::createDataSaveDept($accounts, 35241, $activity->total_cost_transition, AccountDetail::TYPE_DEPT,[3311], [
                            Employee::class => $product_export_request->created_by,
                            'group' => $group,
                            Department::class => $product_export_request->employee_create->info->department_id,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                            'contractable_id' => $contractable_id,
                            'contractable_type' => $contractable_type,
                        ]);
                    } else {
                        AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            'group' => $group,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                            'contractable_id' => $contractable_id,
                            'contractable_type' => $contractable_type,
                        ]);
                    }
                    $total_cost_transition += $activity->total_cost_transition;
                    // nếu xuất khác nhân viên chịu phí -> hạch toán vào 33481, công ty chịu -> ht vào 6427
                } else if (in_array($product_export_request->type, [ExportModel::XUAT_MUON, ExportModel::KHAC])) {
                    // cty hỗ trợ
                    if($activity->is_company_sp == 1) {
                        AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            'group' => $group,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    } else {
                        //Nếu vận chuyển phát sinh theo phiếu của luồng nhập mua nước ngoài thì sẽ hạch toán ghi Nợ tài khoản 1541
                        AccountDetail::createDataSaveDept($accounts, 33481, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            Employee::class => $product_export_request->created_by,
                            Department::class => $product_export_request->employee_create->info->department_id,
                            'group' => $group,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    }

                } else if (in_array($product_export_request->type, [ExportModel::XUAT_TRA_NCC, ExportModel::XUAT_DIEU_KHO_NOI_BO])) {
                    if ($product_export_request->type == ExportModel::XUAT_TRA_NCC) {
                        $product_import_request = $product_export_request->product_import_request;
                        if ($product_import_request->contract_id) {
                            $contractable_id = $product_import_request->contract_id;
                            $contractable_type = Contract::class;
                        } else if ($product_import_request->service_contract_id) {
                            $contractable_id = $product_import_request->service_contract_id;
                            $contractable_type = ServiceContract::class;
                        } else if ($product_import_request->project_contract_id) {
                            $contractable_id = $product_import_request->project_contract_id;
                            $contractable_type = ProjectContract::class;
                        } else if ($product_import_request->firm_contract_id) {
                            $contractable_id = $product_import_request->firm_contract_id;
                            $contractable_type = FirmContract::class;

                            // hạch toán vào hợp đồng gốc
                            $f_contract = FirmContract::query()->find($contractable_id);
                            if($f_contract->parent_contract_id) {
                                $contractable_id = $f_contract->parent_contract_id;
                            }

                        }  else if ($product_import_request->wr_service_contract_id) {
                            $contractable_id = $product_import_request->wr_service_contract_id;
                            $contractable_type = WrServiceContract::class;

                            // hạch toán vào hợp đồng gốc
                            $wr_contract = WrServiceContract::query()->find($contractable_id);
                            if($wr_contract->parent_id) {
                                $contractable_id = $wr_contract->parent_id;
                            }

                        } else {
                            $contractable_id = null;
                            $contractable_type = null;
                        }
                    }

                    AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                        'group' => $group,
                        Work::class => $activity['work_id'] ?? 0,
                        CostDebt::class => $activity['cost_debt_id'] ?? 0,
                        'contractable_id' => $contractable_id ?? null,
                        'contractable_type' => $contractable_type ?? null
                    ]);
                    $total_cost_transition += $activity->total_cost_transition;
                } else if ($product_export_request->type == ExportModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                    if ($activity->is_company_sp == 0) { // nhan vien chiu phi
                        AccountDetail::createDataSaveDept($accounts, 33481, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            Employee::class => $product_export_request->created_by,
                            Department::class => $product_export_request->employee_create->info->department_id,
                            'group' => $group,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                        ]);
                    } else {
                        AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            'group' => $group,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                        ]);
                    }
                    $total_cost_transition += $activity->total_cost_transition;
                }
            }
        }

        foreach ($activities as $activity) {
            if (isset($activity->warehouse_import_id)) {
                $warehouse_import = $activity->warehouse_import;
                $warehouse_import_request = $warehouse_import->warehouse_import_request;
                $product_import_request =  $warehouse_import_request->product_import_request;
                if (!in_array($product_import_request->type, [15,11,2])) {
                    $product_export_request = $product_import_request->product_export_request;

                    if ($product_export_request->firm_contract_id) {
                        $contractable_id = $product_export_request->firm_contract_id;
                        $contractable_type = FirmContract::class;

                        // hạch toán vào hợp đồng gốc
                        $f_contract = FirmContract::query()->find($contractable_id);
                        if($f_contract->parent_contract_id) {
                            $contractable_id = $f_contract->parent_contract_id;
                        }

                    } else if ($product_export_request->wr_service_contract_id) {
                        $contractable_id = $product_export_request->wr_service_contract_id;
                        $contractable_type = WrServiceContract::class;

                        // hạch toán vào hợp đồng gốc
                        $wr_contract = WrServiceContract::query()->find($contractable_id);
                        if($wr_contract->parent_id) {
                            $contractable_id = $wr_contract->parent_id;
                        }

                    }else {
                        $contractable_id = null;
                        $contractable_type = null;
                    }
                }

                if(in_array($product_import_request->type, [15,11,2])) {
                    AccountDetail::createDataSaveDept($accounts, 1541, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                        'group' => $group,
                        Work::class => $activity['work_id'] ?? 0,
                        CostDebt::class => $activity['cost_debt_id'] ?? 0,
                    ]);
                    $total_cost_transition += $activity->total_cost_transition;
                } else {
                    // cty hỗ trợ
                    if($activity->is_company_sp == 1) {
                        AccountDetail::createDataSaveDept($accounts, 6427, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                            'group' => $group,
                            Work::class => $activity['work_id'] ?? 0,
                            CostDebt::class => $activity['cost_debt_id'] ?? 0,
                        ]);
                        $total_cost_transition += $activity->total_cost_transition;
                    } else {
                        // nhân viên chịu

                        // nếu có hợp đồng
                        if($contractable_id) {
                            $identify_number = 35241;

                            if($contractable_type == FirmContract::class) {
                                $contractable = FirmContract::query()->find($contractable_id);

                                if($contractable->status == FirmContract::DA_QUYET_TOAN) {
                                    $identify_number = 3351;
                                }
                            } else {
                                $contractable = WrServiceContract::query()->find($contractable_id);

                                if($contractable->status == WrServiceContract::DA_QUYET_TOAN) {
                                    $identify_number = 3351;
                                }
                            }

                            AccountDetail::createDataSaveDept($accounts, $identify_number, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                                Employee::class => $product_import_request->created_by,
                                Department::class => $product_import_request->employee_create->info->department_id,
                                'group' => $group,
                                Work::class => $activity['work_id'] ?? 0,
                                CostDebt::class => $activity['cost_debt_id'] ?? 0,
                                'contractable_id' => $contractable_id,
                                'contractable_type' => $contractable_type
                            ]);

                            $total_cost_transition += $activity->total_cost_transition;

                        } else {
                            AccountDetail::createDataSaveDept($accounts, 33481, $activity->total_cost_transition, AccountDetail::TYPE_DEPT, [3311], [
                                Employee::class => $product_import_request->created_by,
                                Department::class => $product_import_request->employee_create->info->department_id,
                                'group' => $group,
                                Work::class => $activity['work_id'] ?? 0,
                                CostDebt::class => $activity['cost_debt_id'] ?? 0,
                            ]);

                            $total_cost_transition += $activity->total_cost_transition;
                        }
                    }
                }

            }


        }

        // ht vat

        $supplier = null;
        if($deliveryTrip->vehicle_owner_id) {
            $supplier = $deliveryTrip->vehicle_owner;
        }

        $emp = null;
        if($deliveryTrip->sender_id) {
            $emp = $deliveryTrip->sender_id;
        }

        if ($request->is_sent) {
            // Hạch toán vào nhân viên
            if($deliveryTripAccounting->delivery_tax_included) {
                AccountDetail::createDataSaveDept($accounts, 1331, $deliveryTrip->delivery_tax, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 3311, ($total_cost_transition + $deliveryTrip->delivery_tax), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group,
                    Employee::class => $emp ? $emp : null,
                ]);
            } else {
                AccountDetail::createDataSaveDept($accounts, 3311, ($total_cost_transition),
                    AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group,
                        Employee::class => $emp ? $emp : null,
                    ]);
            }
        } else {
            // Hạch toán vào nhà cung cấp
            if($deliveryTripAccounting->delivery_tax_included) {
                AccountDetail::createDataSaveDept($accounts, 1331, $deliveryTrip->delivery_tax, AccountDetail::TYPE_DEPT, [3311], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 3311, ($total_cost_transition + $deliveryTrip->delivery_tax), AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group,
                    Supplier::class => $supplier ? $supplier->id : null,
                    // Hạch toán người gữi hàng
                    // Employee::class => $employee ? $employee->id : null
                ]);
            } else {
                AccountDetail::createDataSaveDept($accounts, 3311, ($total_cost_transition),
                    AccountDetail::TYPE_HAS, [3351, 6427, 35241, 1331], ['group' => $group,
                        Supplier::class => $supplier ? $supplier->id : null
                        // Hạch toán người gữi hàng
                        // Employee::class => $employee ? $employee->id : null
                    ]);
            }
        }

        // hạch toán công lái xe
        if($deliveryTrip->company_driver_id) {
            $supplier = null;
            $company = null;

            // xét xe tân phát sở hữu hay xe ngoài
            if($deliveryTrip->vehicle->is_tanphat) {
                $company = $deliveryTrip->vehicle_company_id;
            } else {
                $supplier = $deliveryTrip->vehicle_owner_id;
            }

            $companyDriver = EmployeeInfo::query()->find($deliveryTrip->company_driver_id);
            $employeeDriver = Employee::query()->where('employee_info_id', $companyDriver->id)->first();
            $total_cost_transition_lai_xe = $request->congLaiXe['cong_lai_xe'] + $request->congLaiXe['xang'] + $request->congLaiXe['mai_lo']
                + $request->congLaiXe['ve_cau_duong'] + $deliveryTrip->business_trip_cost;

            AccountDetail::createDataSaveDept($accounts, 33481, $request->congLaiXe['cong_lai_xe'], AccountDetail::TYPE_HAS,[3311], [
                Employee::class => $employeeDriver->id,
                Department::class => $companyDriver->department_id,
                'group' => $group + 1,
                Work::class => @$works['CLX'] ?? 0,
            ]);

            AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['xang'], AccountDetail::TYPE_HAS,[3311], [
                Employee::class => $employeeDriver->id,
                Department::class => $companyDriver->department_id,
                'group' => $group + 1,
                Work::class => @$works['XXE'] ?? 0,
            ]);

            AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['mai_lo'], AccountDetail::TYPE_HAS,[3311], [
                Employee::class => $employeeDriver->id,
                Department::class => $companyDriver->department_id,
                'group' => $group + 1,
                Work::class => @$works['CPK'] ?? 0,
            ]);

            AccountDetail::createDataSaveDept($accounts, 1411, $request->congLaiXe['ve_cau_duong'], AccountDetail::TYPE_HAS,[3311], [
                Employee::class => $employeeDriver->id,
                Department::class => $companyDriver->department_id,
                'group' => $group + 1,
                Work::class => @$works['VCD'] ?? 0,
            ]);

            AccountDetail::createDataSaveDept($accounts, 1411, $deliveryTrip->business_trip_cost, AccountDetail::TYPE_HAS,[3311], [
                Employee::class => $employeeDriver->id,
                Department::class => $companyDriver->department_id,
                'group' => $group + 1,
                Work::class => @$works['CTP'] ?? 0,
            ]);



            if($supplier) {
                AccountDetail::createDataSaveDept($accounts, 3311,
                    $total_cost_transition_lai_xe,
                    AccountDetail::TYPE_DEPT, [33481], ['group' => $group + 1, Supplier::class => $supplier]);
            } else {
                AccountDetail::createDataSaveDept($accounts, 3311,
                    $total_cost_transition_lai_xe,
                    AccountDetail::TYPE_DEPT, [33481], ['group' => $group + 1, Company::class => $company]);
            }

        }

        AccountDetail::saveAccountDetail($accounts, $deliveryTripAccounting->id, DeliveryTripAccounting::class);
    }
}
