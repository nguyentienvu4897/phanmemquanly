<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\CmcS3Helper;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Serial;
use App\Model\Sale\Customer;
use App\Model\Sale\ExternalEquipment;
use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;

class WarrantyRepairHandleRequest extends BaseModel
{
    const STATUS_CREATING = 1;
    const STATUS_AWAIT_INFORMATION = 2;
    const STATUS_HAS_INFORMATION = 3;
    const STATUS_AWAIT_EXTEND_INFORMATION = 4;
    const STATUS_CREATING_INFORMATION = 5; // đang tao phiếu cctt
    const STATUS_PHONE_CONSULTATION = 8; // Đã tư vấn điện thoại

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Chờ CCTT',
            'type' => 'warning'
        ],
        [
            'id' => 3,
            'name' => 'Đã CCTT',
            'type' => 'success'
        ],
        [
            'id' => 4,
            'name' => 'Chờ CCTT bổ sung',
            'type' => 'warning'
        ],
        [
            'id' => 5,
            'name' => 'Đang CCTT',
            'type' => 'warning'
        ],
        [
            'id' => 8,
            'name' => 'Đã tư vấn điện thoại',
            'type' => 'info'
        ],
    ];

    public CONST TYPES = [
        'warranty' => 'Bảo hành',
        'repair' => 'Sửa chữa',
    ];

    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->save();
        });

    }

    protected $fillable = [
        'code',
        'customer_id',
        'customer_address',
        'customer_mobile',
        'customer_name',
        'customer_type',
        'customer_contact_id',
        'customer_contact_name',
        'customer_contact_phones',
        'note',
        'status',
        'warranty_repair_request_id',
        'approved_time',
        'delivery_place',
        'delivery_place_id',
    ];

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(WarrantyRepairHandleRequestProduct::class);
    }

    public function warranty_repair_request()
    {
        return $this->belongsTo(WarrantyRepairRequest::class);
    }

    public function device_error_manage()
    {
        return $this->hasMany(WarrantyRepairHandleRequestProductManageDeviceError::class, 'warranty_repair_handle_request_id', 'id');
    }

    public function generateCode()
    {
        $this->code = \Auth::user()->info->company->code . ".PXL." . date("Y") .generateCode(6, $this->id);
        $this->save();
    }

    public function canEdit()
    {
        return $this->status == self::STATUS_CREATING && $this->created_by == auth()->user()->id;
    }

    public function canCreateRepairInformation()
    {
        return $this->status == self::STATUS_AWAIT_INFORMATION && auth()->user()->can('Tạo phiếu cung cấp thông tin');
    }

    public function canCreateQuotation()
    {
        return $this->status == self::STATUS_HAS_INFORMATION;
    }

    /**
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        return getStatus($this->status, self::STATUSES);
    }

    public function syncProduct($products, $customer) {
      WarrantyRepairHandleRequestProduct::where('warranty_repair_handle_request_id', $this->id)->delete();
      // Delete device errors
      WarrantyRepairHandleRequestProductManageDeviceError::where('warranty_repair_handle_request_id', $this->id)->delete();
      foreach($products as $product) {
        $device_errors = $product['device_error_id'];
        $product['device_error_id'] = null;
        $product['warranty_repair_handle_request_id'] = $this->id;
        $warrantyRepairHandleRequestProduct = new WarrantyRepairHandleRequestProduct();
        $warrantyRepairHandleRequestProduct->fill($product);

        if (isset($product['attachment'])) {
            if (is_object($product['attachment']) && get_class($product['attachment']) == UploadedFile::class) {
                $s3Client = new CmcS3Helper();
                $file = $product['attachment'];
                $result = $s3Client->putFile($file, 'wr_requests');
                if ($result) $warrantyRepairHandleRequestProduct->attachment = $result;
            } else {
                $warrantyRepairHandleRequestProduct->attachment = $product['attachment'];
            }
        }

          // cập nhật lại serial_name nếu nó chọn serial_id khác
          if($warrantyRepairHandleRequestProduct->serial_id) {
              $warrantyRepairHandleRequestProduct->serial = Serial::query()->find($warrantyRepairHandleRequestProduct->serial_id)->serial;
          }

        $warrantyRepairHandleRequestProduct->save();

        // Save device error
        foreach ($device_errors as $device) {
            $warrantyRepairHandleRequestProductDevice = new WarrantyRepairHandleRequestProductManageDeviceError();
            $warrantyRepairHandleRequestProductDevice->warranty_repair_handle_request_product_id = $warrantyRepairHandleRequestProduct->id;
            $warrantyRepairHandleRequestProductDevice->device_error_id = $device;
            $warrantyRepairHandleRequestProductDevice->warranty_repair_handle_request_id = $this->id;
            $warrantyRepairHandleRequestProductDevice->save();
        }

        if ($product['type'] == 'new') {
            $existing_external_equipment = ExternalEquipment::where('customer_id', $customer)
                ->where('product_id', $product['product_id'])
                ->first();

            if (!$existing_external_equipment) {
                $external_equipment = new ExternalEquipment();
                $external_equipment->customer_id = $customer;
                $external_equipment->product_id = $product['product_id'];
                $external_equipment->product_name = $product['product_name'];
                $external_equipment->qty = 1;

                $external_equipment->save();
            }
        }
      }
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::query()->with(['customer', 'products']);
        $permissions = [
            'is_all_company' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo tổng công ty',
            'is_company' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo công ty',
            'is_department' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo phòng ban'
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
            $query->where( function($que) {
                $que->where('status', '!=', self::STATUS_CREATING)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::STATUS_CREATING);
                });
            });
        } else if ($request->type == 'waiting_information') {
            if (auth()->user()->can('Tạo phiếu cung cấp thông tin')) {
                $query->where('status', self::STATUS_AWAIT_INFORMATION);
            } else {
                $query->where('created_by', auth()->user()->id);
            }
        } else if ($request->type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->request_code)) {
            $ids = WarrantyRepairRequest::query()->where('code', 'like', "%$request->request_code%")->pluck('id')->toArray();
            $query->whereIn('warranty_repair_request_id', $ids);
        }

        if (!empty($request->product_name)) {
            $ids = WarrantyRepairHandleRequestProduct::query()->where('product_name', 'like', "%$request->product_name%")->pluck('warranty_repair_handle_request_id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (!empty($request->model_name)) {
            $ids = WarrantyRepairHandleRequestProduct::query()->where('model_name', 'like', "%$request->model_name%")->pluck('warranty_repair_handle_request_id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->part_id)) {
            $query->where('part_id', $request->part_id);
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        return $query;
    }

    public static function getForShow($id) {
        $object = WarrantyRepairHandleRequest::query()
        ->with([
            'products' => function ($q) {
                $q->with(['device_error_manage' => function($r) {
                    $r->with(['device_error']);
                }]);
            },
            'warranty_repair_request' => function ($q) {
                $q->with([
                    'employee_create' => withInfo(true)
                ]);
            }
        ])
        ->findOrFail($id);

        for($i = 0; $i < count($object['products']); $i++) {
            $object['products'][$i]['device_errors'] = $object['products'][$i]->device_errors;
            $product = $object['products'][$i];
            $object['products'][$i]['serials'] = Serial::getSerialForProductOfCustomer($product['product_id'], $product['product_name'], $product['type'], @$product['product_no_sale_name'] ?? null, $object->customer_id,$product['supplier_id'], true, null, true);
        }

        return $object;
    }

    public function getPrintDataAttribute()
    {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['PHIEU_YEU_CAU'] = $this->wr_request_code;
        $result['NGUOI_YEU_CAU'] = $this->requester;
        $result['PHONG_YEU_CAU'] = $this->request_department_name;
        $result['NGAY_NHAN_YEU_CAU'] = $this->request_received_time;
        $result['KHACH_HANG'] = $this->customer_name;
        $result['NGUOI_LIEN_HE'] = $this->customer_contact_name;
        $result['SDT_LIEN_HE'] = $this->customer_contact_phones;
        $result['DIA_CHI_SUA_CHUA'] = $this->delivery_place;
        $result['NGUOI_LAP'] = $this->employee_create->info->fullname;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['CHI_TIET'] = $this->product_table;

        return $result;
    }

    public function getProductTableAttribute($value) {
        $data = '';
        $products = self::getForShow($this->id)->products;

        $action = [1 => 'Tư vấn điện thoại', 2 => 'Cung cấp thông tin làm báo giá', 3 => 'Giao việc'];

        foreach ($products as $indexProduct => $product) {
            $str = '<p>';
            foreach ($product->device_error_manage as $key => $device_error_manage) {
                $str .= '- ' . $device_error_manage->device_error->name . '<br>';
            }
            $str .= '</p>';
            $data = $data.'<tr>';
            $data = $data.'<td class="v-align-middle text-center">'.($indexProduct + 1).'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->product_name.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->brand_name.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->model_name.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->serial.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->handover_acceptance_record_code.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->request_description.'</td>';
            $data = $data.'<td class="v-align-middle">'.$str.'</td>';
            $data = $data.'<td class="v-align-middle">'.(@$action[$product->action_id] ? $action[$product->action_id] : '').'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Models</b></td>
                    <td style="text-align: center"><b>Serial</b></td>
                    <td style="text-align: center"><b>Số BBBGNT hoặc BBXNCV</b></td>
                    <td style="text-align: center"><b>Nội dung yêu cầu</b></td>
                    <td style="text-align: center"><b>Nguyên nhân</b></td>
                    <td style="text-align: center"><b>Hành động</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;

    }

    public static function getListTableAttribute($objects) {
        $data = '';

        foreach ($objects as $index => $object) {
            $warranty_repair_request = $object->warranty_repair_request ;

            $status = array_find_el(self::STATUSES, function($el) use ($object) {
                return $el['id'] == $object->status;
            })['name'];

            $strProduct = '';
            foreach ($object->products->pluck('product_name') as $p) {
                $strProduct .= '- ' .$p. '<br>';
            }
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.str_replace('&', ' &amp; ',($object->code)).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.str_replace('&', ' &amp; ',($warranty_repair_request->code ?? '')).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.str_replace('&', ' &amp; ',($object->customer->code .' - '.$object->customer_name)).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.str_replace('&', ' &amp; ',($strProduct)).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.str_replace('&', ' &amp; ',($warranty_repair_request ? $warranty_repair_request->employee_create->info->fullname : '')).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.(@$warranty_repair_request->approved_time ? Carbon::parse($warranty_repair_request->approved_time)->format("d/m/Y - H:i") : '').'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.str_replace('&', ' &amp; ',($object->employee_create->info->fullname ?? '')).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.($object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y - H:i") : '').'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">'.str_replace('&', ' &amp; ',($status)).'</td>';

            $data = $data.'</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Phiếu yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 230px"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 230px"><b>Tên thiết bị liên quan</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Ngày nhận yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Người xử lý</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Ngày xử lý</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;

    }
}
