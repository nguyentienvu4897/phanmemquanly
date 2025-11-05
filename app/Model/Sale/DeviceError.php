<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\Cost;
use App\Model\Customers\WarrantyRepairHandleRequestProductManageDeviceError;
use App\Model\Customers\WrServiceQuotationProductDeviceError;
use App\Model\Product\Group;
use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceError extends BaseModel
{
    const STATUS_ACTIVE = 1;
    const STATUS_BLOCK = 2;

    const DA_XAC_DINH = 1;
    const CHUA_RO_NGUYEN_NHAN = 2;
    const LAP_DAT_BAN_GIAO = 3;
    const THIET_KE_NEN_MONG = 4;
    const TU_VAN_KHAO_SAT = 5;
    const GIAM_SAT_THI_CONG = 6;

    public const TYPES = [
        [
            'value' => 1,
            'name' => 'Lỗi đã xác định'
        ],
        [
            'value' => 2,
            'name' => 'Lỗi chưa xác định'
        ],
        [
            'value' => 3,
            'name' => 'Lắp đặt bàn giao'
        ],
        [
            'value' => 4,
            'name' => 'Thiết kế nền móng'
        ],
        [
            'value' => 5,
            'name' => 'Tư vấn, khảo sát'
        ],
        [
            'value' => 6,
            'name' => 'Giám sát thi công'
        ],
    ];

    public static function searchByFilter($request)
    {
        $result = self::with(['employee_update' => withInfo(true)])->select('*');


        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        if (!empty($request->group)) {
            $product_ids = Product::where('group_id', $request->group)->pluck('id')->toArray();
            $device_error_ids = DeviceErrorProduct::whereIn('product_id', $product_ids)->pluck('device_error_id')->toArray();
            $result = $result->whereIn('id', $device_error_ids);
        }

        if (!empty($request->product_code)) {
            $product_ids = Product::where('name', 'like', '%' . $request->product_code . '%')->orWhere('code', 'like', '%' . $request->product_code . '%')->pluck('id')->toArray();
            $device_error_ids = DeviceErrorProduct::whereIn('product_id', $product_ids)->pluck('device_error_id')->toArray();
            $result = $result->whereIn('id', $device_error_ids);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->recipe_work_norm)) {
            $result = $result->where('recipe_work_norm', $request->recipe_work_norm);
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->price_from)) {
            $price_from = str_replace(',', '', $request->price_from);
            $company = \Auth::user()->info->company;

            $result = $result->whereRaw("(recipe_work_norm * $company->work_price * $company->coefficient_price_service) >= $price_from");
        }

        if (!empty($request->price_to)) {
            $price_to = str_replace(',', '', $request->price_to);
            $company = \Auth::user()->info->company;

            $result = $result->whereRaw("(recipe_work_norm * $company->work_price * $company->coefficient_price_service) <= $price_to");
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'desc');
        }
        return $result;
    }

    public function costs()
    {
        return $this->belongsToMany(Cost::class, 'device_error_costs', 'device_error_id', 'cost_id')->withPivot('price', 'price_service')->withTimestamps();
    }

    public function device_error_costs () {
        return $this->hasMany(DeviceErrorCost::class, 'device_error_id', 'id');
    }

    public function device_error_products () {
        return $this->hasMany(DeviceErrorProduct::class, 'device_error_id', 'id')->where('type', 2);
    }

    public function getProductItemsAttribute () {
        return DeviceErrorProduct::where('type', 2)->where('device_error_id', $this->id)->get();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     * áp dung cho thiết bị
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'device_error_products', 'device_error_id', 'product_id'
        )->withPivotValue('type', 1)->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     * vật tư thay thế
     */
    public function productReplacements()
    {
        return $this->belongsToMany(Product::class, 'device_error_products', 'device_error_id', 'product_id'
        )->withPivotValue('type', 2)->withTimestamps();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'device_error_has_group_product', 'device_error_id', 'group_id')->withTimestamps();
    }

    public function canEdit()
    {

        $user = \Auth::user()->can('Sửa dịch vụ');
        if ($this->status == self::STATUS_ACTIVE && ($this->created_by == auth()->id() || $user)){
            return true;
        }

        return false;
    }

    public function canDelete()
    {
        $user = \Auth::user()->can('Xóa dịch vụ');
        $warranty_repair_handle_request_products = WarrantyRepairHandleRequestProductManageDeviceError::select('device_error_id')->get();
        $wr_service_quotation_products = WrServiceQuotationProductDeviceError::select('device_error_id')->get();
        foreach ($warranty_repair_handle_request_products  as $key => $id ) {
            if ($id->device_error_id == $this->id) {
                return false;
            }
        }
        foreach ($wr_service_quotation_products  as $key => $id ) {
            if ($id->device_error_id == $this->id) {
                return false;
            }
        }
        if ($this->status == self::STATUS_ACTIVE && ($this->created_by == auth()->id() || $user)){
            return true;
        }

        return false;
    }

    public function recover()
    {
        if ($this->status == self::STATUS_BLOCK && $this->created_by == auth()->id()) return true;

        return false;
    }

    /**
     * @return \Illuminate\Support\Collection
     * lấy các thiết bị của các lỗi có type là chưa xác định rõ nguyên nhân
     */
    public static function getProductType2()
    {
        $products = collect([]);
        $deviceErrors = self::query()->where('type', self::CHUA_RO_NGUYEN_NHAN)->get();

        foreach ($deviceErrors as $deviceError) {
            $products->push($deviceError->products);
        }
        return $products->flatten();
    }

    public static function getForSelect()
    {
        return self::query()->get();
    }

    public static function getTableList($data)
    {
        $company = \Auth::user()->info->company;

        $rows = '';

        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->name) . '</td>';
            $data = $item->products()->pluck('name')->toArray();
            $string = '';
            foreach($data as $p) {
                $string .= '- ' .str_replace('&', ' &amp; ', $p). ' <br>';
            }
            $rows .= '<td style="border:1px solid black" >' . $string . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->recipe_work_norm . '</td>';
            $rows .= '<td style="border:1px solid black" >' . (number_format($company->work_price * $company->coefficient_price_service * $item->recipe_work_norm)) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . (number_format($company->work_price * $item->recipe_work_norm)) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->employee_update->info->fullname . '</td>';
            $rows .= '<td style="border:1px solid black" >' . Carbon::parse($item->updated_at)->format('d/m/Y') . '</td>';
            $rows .= '<td style="border:1px solid black" >' .($item->status ? 'Hoạt động' : 'Khóa') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên công việc / Tình trạng lỗi</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 750px"><b>Áp dụng cho thiết bị</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px"><b>Định mức công</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Công kỹ thuật</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 350px"><b>Đơn giá bán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Người sửa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Ngày sửa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 250px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public static function getTableData($object) {
        if ($object->products->count()) {
            $table1 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">I. ÁP DỤNG CHO THIẾT BỊ</b>';
            $rows1 = '';
            foreach ($object->products as $index1 => $product) {
                $rows1 .= '<tr>';
                $rows1 .= '<td style="border: 1px solid black">'.($index1 + 1).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->name).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->manufacture->name).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->model->name).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->code).'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->order_code->name ?? '').'</td>';
                $rows1 .= '<td style="border: 1px solid black">'.($product->group_name).'</td>';

                $rows1 .= '</tr>';

            }

            $table1 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên thiết bị</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Hãng sản xuất</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Model</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Mã</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Code đặt hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 100px"><b>Nhóm</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows1 .
                '</tbody>
            </table>';
        } else {
            $table1 = '';
        }

        if ($object->costs->count()) {
            $table2 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">II. DỊCH VỤ SỬA CHỮA</b>';
            $rows2 = '';
            foreach ($object->costs as $index2 => $cost) {
                $rows2 .= '<tr>';
                $rows2 .= '<td style="border: 1px solid black">'.($index2 + 1).'</td>';
                $rows2 .= '<td style="border: 1px solid black">'.($cost->name).'</td>';
                $rows2 .= '<td style="border: 1px solid black">'.($cost->price).'</td>';
                $rows2 .= '<td style="border: 1px solid black">'.($cost->price_service).'</td>';
                $rows2 .= '</tr>';
            }
            $table2 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên dịch vụ</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Giá vốn</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Giá dịch vụ</b></td>

                    </tr>
                </thead>
                <tbody>'
                . $rows2 .
                '</tbody>
            </table>';
        } else {
            $table2 = '';
        }

        if ($object->productReplacements->count()) {
            $table3 = '<b style="margin-bottom: 10px; margin-top:10px; display: block">III. VẬT TƯ THAY THẾ</b>';
            $rows3 = '';
            foreach ($object->productReplacements as $index3 => $productReplacement) {
                $rows3 .= '<tr>';
                $rows3 .= '<td style="border: 1px solid black">'.($index3 + 1).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->name).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->manufacture->name).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->model->name).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->code).'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->order_code->name ?? '').'</td>';
                $rows3 .= '<td style="border: 1px solid black">'.($productReplacement->group_name).'</td>';
                $rows3 .= '</tr>';
            }

            $table3 .= '<table style="width: 100%">
                <thead>
                    <tr>
                        <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Tên vật tư</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Hãng sản xuất</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Model</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Mã</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Code đặt hàng</b></td>
                        <td style="text-align: center; border: 1px solid black; width: 350px"><b>Nhóm</b></td>

                    </tr>
                </thead>
                <tbody>'
                . $rows3 .
                '</tbody>
            </table>';
        } else {
            $table3 = '';
        }

        return $table1 . $table2 . $table3;
    }
}
