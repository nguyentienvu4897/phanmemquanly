<?php

namespace App\Services\DeliveryTrip;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Drive;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Road;
use App\Model\Common\Vehicle;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class DeliveryTripPrintService
{
    public $total = [];

    public function getDataPrint($request, $data) {
        $result['CHI_TIET'] = $this->getTable($data);

        $vehicle = Vehicle::query()->with(['license_plate', 'drivers', 'company_drivers'])->find($data['vehicle_id']);
        $result['BSX'] = $vehicle->license_plate->name;
        $result['CHUYEN_XE'] = $data['name'];
        $result['SO_PHIEU'] = $data['name'];

        if($vehicle->driver_type == 1) {
            $result['LAI_XE'] = Drive::query()->find($data['driver_id'])->name;
        } else {
            $em_info = EmployeeInfo::query()->find($data['company_driver_id']);
            $result['LAI_XE'] = $em_info ? $em_info->fullname : '';
        }

        $result['SDT_LX'] = $data['driver_phone'];
        if($data['vehicle_owner']) {
            $result['NCC_VAN_CHUYEN'] = $data['vehicle_owner']['fullname'];
        }  elseif ($data['vehicle_company']) {
            $result['NCC_VAN_CHUYEN'] = $data['vehicle_company']['name'];
        }

        $result['DONG_XE_TINH_CUOC'] = $data['vehicle_category']['name'];
        $result['TAI_TRONG_XE_TINH_CUOC'] = $data['vehicle_payload']['name'];
        $road = Road::query()->find($data['road_id']);
        $result['TUYEN_DUONG'] = $road->name ?? '';

        $result['KM_1_CHIEU'] = $road->km ?? '';
        $result['CUOC_1_CHIEU'] = $road->cost ?? '';
        $result['DI_2_CHIEU'] = $road ? ($road->is_two_way ? 'Có' : 'Không') : '';

        $result['KM_2_CHIEU'] = null;
        $result['CUOC_2_CHIEU'] = null;

        if($road) {
            if($road->is_two_way) {
                $result['KM_2_CHIEU'] = $road ? ($road->km * 2) : '';
                $result['CUOC_2_CHIEU'] = $road ? ($road->cost * 2) : '';
            }
        }

        // bảng giá đang có hiệu lực
        $now = Carbon::now()->format('Y-m-d');
        $priceList = PriceListValidDelivery::query()->with(['vehicles', 'vehicles.vehicle', 'quotations.attachment',
            'vehicles.payloads.roads', 'vehicles.payloads.payload', 'vehicles.payloads.roads.road'])
            ->where('company_id', auth()->user()->info->company_id)
            ->where('date_valid_from', '<=', $now)
            ->where('date_valid_to', '>=', $now)->first();


        // đơn giá cước vượt trội trong bảng giá hiệu lực lấy theo tải trọng và dòng xe
        $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $data['vehicle_category_id'])->first();
        $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $data['vehicle_payload_id'])->first();

        $result['CUOC_VUOT_TROI'] = formatCurrency($priceListDeliveryVehiclePayload->extra_price);
        $result['KM_CHOT'] = $data['total_km_actual'];
        $result['KM_BAT_DAU_TINH_CUOC_VUOT_TROI'] = $data['total_km_actual'] + $priceList->km_actual;

        $result['KM_VUOT_TROI_THUC_TE'] = $data['km_additional'];
        $result['CUOC_VUOT_TROI_THUC_TE'] = formatCurrency($data['price_additional']);
        $result['CUOC_VAN_CHUYEN_THUC_TE'] = formatCurrency($data['total_cost_transition']);
        if($road) {
            $result['CUOC_VAN_CHUYEN_THEO_CONG_THUC'] = $road->is_two_way ? formatCurrency( $road->cost * 2) : formatCurrency($road->cost);
        }
        $result['CHENH_LECH'] = formatCurrency($data['diff_cost']);
        $result['GHI_CHU'] = ($data['diff_note']);
        $result['KM_DI'] = formatCurrency($data['km_start']);
        $result['KM_VE'] = formatCurrency($data['km_finish']);
        return $result;
    }

    public function getDataPrintList($request, $data) {
        $result['CHI_TIET'] = $this->getTableList($data);
        return $result;
    }

    public function getTable($data)
    {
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

    public function getTableList($data){
        $table = '';

        foreach ($data as $index => $item) {
            $supplier = '';
            if($item->vehicle_owner) {
                $supplier = $item->vehicle_owner->fullname;
            } elseif ($item->vehicle_company) {
                $supplier = $item->vehicle_company->name;
            }

            $phieu = '';
            foreach($item->warehouse_exports as $s) {
                $phieu .= $s->code . ', ';
            }
            foreach($item->warehouse_imports as $s) {
                $phieu .= $s->code . ', ';
            }

            if ($item->status == 1) {
               $status = 'Chờ hạch toán';
            } else if ($item->status == 2) {
                $status = 'Đang tạo';
            } else if ($item->status == 3) {
                $status = 'Đã hạch toán';
            } else if ($item->status == 4) {
                $status = 'Đang chạy';
            }


            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . $item['code']  . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $item['name']. '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $item['license_plate']['name']. '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $supplier. '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $phieu. '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $status. '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  $item->employee_create->info->fullname . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  Carbon::parse($item->created_at)->format('d/m/Y') . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  ($item->approved_time ? (Carbon::parse($item->updated_at)->format('d/m/Y') ) : ""). '</td>';

            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Số phiếu</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Chuyến xe</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>BSX</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Nhà cung cấp</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Phiếu</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Trạng thái</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Người tạo</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Ngày tạo</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Ngày duyệt</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

}
