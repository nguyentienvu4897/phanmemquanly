<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Province;
use App\Model\Common\Serial;
use App\Model\Product\Brand;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerContact;
use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;

class WarrantyRepairRequest extends BaseModel
{
    const STATUS_CREATING = 1;
    const STATUS_WAITING_HANDLE = 2; // đợi xử lý
    const STATUS_HANDLING = 3; // đang xử lý
    const STATUS_HAS_INFORMATION = 4; // đã có phiếu cctt
    const STATUS_HAS_QUOTATION = 5; // đã có báo giá
    const STATUS_HAS_CONTRACT = 6; // đã có hợp đồng
    const STATUS_HANDLED = 7; // đã xử lý xong
    const STATUS_PHONE_CONSULTATION = 8; // đã tư vấn điện thoại
    const STATUS_CREATING_INFORMATION = 9; // đâng tạo phiếu cctt

    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_WAITING_HANDLE,
            'name' => 'Chờ xử lý',
            'type' => 'warning'
        ],
        [
            'id' => self::STATUS_HANDLING,
            'name' => 'Đang xử lý',
            'type' => 'warning'
        ],
        [
            'id' => self::STATUS_CREATING_INFORMATION,
            'name' => 'Đang CCTT',
            'type' => 'warning'
        ],
        [
            'id' => self::STATUS_HAS_INFORMATION,
            'name' => 'Đã CCTT báo giá',
            'type' => 'info'
        ],
        [
            'id' => self::STATUS_HAS_QUOTATION,
            'name' => 'Đã báo giá',
            'type' => 'info'
        ],
        [
            'id' => self::STATUS_HAS_CONTRACT,
            'name' => 'Đã lập hợp đồng',
            'type' => 'info'
        ],
        [
            'id' => self::STATUS_HANDLED,
            'name' => 'Đã xử lý',
            'type' => 'success'
        ],
        [
            'id' => self::STATUS_PHONE_CONSULTATION,
            'name' => 'Đã tư vấn điện thoại',
            'type' => 'info'
        ]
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
        'approver_id',
        'approved_time',
        'delivery_place',
        'delivery_place_id',
        'department_reception_id',
        'send_request_time'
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
        return $this->hasMany(WarrantyRepairRequestProduct::class);
    }


    public function generateCode()
    {
        $this->code = \Auth::user()->info->company->code . ".YCSCBH." . date("y") . '.' . generateCode(6, $this->id);
        $this->save();
    }

    public function approver() {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    public function canHandelRequest()
    {
        $department_id = auth()->user()->info->department_id;
        $warranty_repair_handle_request_ids = WarrantyRepairHandleRequest::pluck('warranty_repair_request_id')->toArray();
        if (auth()->user()->hasRole('Super Admin') && $this->status == self::STATUS_WAITING_HANDLE && !in_array($this->id, $warranty_repair_handle_request_ids)) return true;

        return $this->status == self::STATUS_WAITING_HANDLE && auth()->user()->can('Xử lý yêu cầu sửa chữa') && $this->department_reception_id == $department_id && !in_array($this->id, $warranty_repair_handle_request_ids);
    }

    public function canEdit()
    {
        return $this->status == self::STATUS_CREATING && $this->created_by == auth()->user()->id;
    }

    public function canTransferDepartmentReception()
    {
        $department_id = auth()->user()->info->department_id;

        return $this->status == self::STATUS_WAITING_HANDLE && $department_id == $this->department_reception_id && auth()->user()->can('Xử lý yêu cầu sửa chữa');
    }

    /**
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        return getStatus($this->status, self::STATUSES);
    }

    public function syncProduct($products, $customer_id = null)
    {
        WarrantyRepairRequestProduct::where('warranty_repair_request_id', $this->id)->delete();
        foreach ($products as $product) {

            $product['warranty_repair_request_id'] = $this->id;
            if (isset($product['brand_id'])) {
                $brand = Brand::query()->find($product['brand_id']);
                $product['brand_name'] = $brand->name;
            }
            $warrantyRepairRequestProduct = new WarrantyRepairRequestProduct();
            $warrantyRepairRequestProduct->fill($product);

            if (isset($product['attachment'])) {
                if (is_object($product['attachment']) && get_class($product['attachment']) == UploadedFile::class) {
                    $s3Client = new CmcS3Helper();
                    $file = $product['attachment'];
                    $result = $s3Client->putFile($file, 'wr_requests');
                    if ($result) $warrantyRepairRequestProduct->attachment = $result;
                } else {
                    $warrantyRepairRequestProduct->attachment = $product['attachment'];
                }
            }

            // trường hợp thiết bị thiết bị có serials và add thêm serial mới
            if(@$product['serials'] && (isset($product['add_serial']) && ($product['add_serial'] == 'true' || $product['add_serial'] == '1') )  ) {
                $warrantyRepairRequestProduct->serial = $product['serial'];
                $warrantyRepairRequestProduct->serial_id = null;
            }
            // trường hợp thiết bị thiết bị có serials chọn serial trong danh sách
            elseif (@$product['serials'] && (isset($product['add_serial']) && ($product['add_serial'] == 'false' || $product['add_serial'] == '0')  )  ) {
                $serial = Serial::query()->find($product['serial_id']);
                $warrantyRepairRequestProduct->serial_id = $serial->id;
                $warrantyRepairRequestProduct->serial = $serial->serial;
            } // trường hợp không có serial_id và gửi serial_name lên
            else if(!@$product['serial_id'] && $product['serial']) {
                $warrantyRepairRequestProduct->serial = $product['serial'];
            }


            // add_serial (thể hiện trường hợp thiết bị có serials nhưng họ nhập thêm)

            if(@$product['add_serial']) {
                $product['add_serial'] = ($product['add_serial'] == 'true' || $product['add_serial'] == '1')  ? 1 : 0;
                $warrantyRepairRequestProduct->add_serial = $product['add_serial'];
            } else {
                $warrantyRepairRequestProduct->add_serial = 0;
            }

            $warrantyRepairRequestProduct->save();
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
            'is_all_company' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo tổng công ty',
            'is_company' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo công ty',
            'is_department' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo phòng ban'
        ];
        if ($request->type == 'all') {
            $query->where(function ($que) use ($permissions) {
                if (auth()->user()->can($permissions['is_all_company'])) {
                    $que->whereNotNull('company_id');
                } else if (auth()->user()->can($permissions['is_company'])) {
                    $que->where('company_id', auth()->user()->info->company_id);
                } else if (auth()->user()->can($permissions['is_department'])) {
                    $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')
                        ->toArray();
                    $que->whereIn('department_id', $department_ids);
                } else {
                    $que->where('created_by', auth()->user()->id);
                }

                if (auth()->user()->can('Xử lý yêu cầu sửa chữa')) {
                    $department_id = auth()->user()->info->department_id;
                    $que->orWhere(function ($subQuery) use ($department_id) {
                        $subQuery->where('department_reception_id', $department_id);
                    });
                }

            });
            $query->where(function ($q) {
                $q->where('status', '!=', self::STATUS_CREATING)->orWhere(function ($q2) {
                    $q2->where('created_by', auth()->user()->id)->where('status', self::STATUS_CREATING);
                });
            });
        } else if ($request->type == 'waiting_handle') {
            if (auth()->user()->can('Xử lý yêu cầu sửa chữa')) {
                $department_id = auth()->user()->info->department_id;
                $query->where('status', self::STATUS_WAITING_HANDLE)
                    ->where('department_reception_id', $department_id);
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

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->province_id)) {
            $customer_ids = Customer::where('province_id', $request->province_id)->pluck('id')->toArray();
            $query->whereIn('customer_id', $customer_ids);

        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->product_name)) {
            $ids = WarrantyRepairRequestProduct::where('product_name', 'like', '%' . $request->product_name . '%')->pluck('id')->toArray();
            $query->whereIn('id', $ids);
        }

        if (empty($request->order)) {
            $query->orderBy('created_at', 'desc');
        }

        if (!empty($request->customer_id)) {
            $query->where('customer_id', $request->customer_id);
        }

        return $query;
    }

    public static function getForShow($id)
    {
        $warranty_repair_request = WarrantyRepairRequest::query()
            ->with([
                'products', 'employee_create' => withInfo(true),
                'customer' => function ($q) {
                    $q->with([
                        'delivery_places' => function($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                }
            ])
            ->where('id', $id)
            ->firstOrFail();

        $warranty_repair_request['customer']['contact'] = [
            'phones' => $warranty_repair_request->customer_contact_phones,
            'fullname' => $warranty_repair_request->customer_contact_name,
            'id' => $warranty_repair_request->customer_contact_id,
        ];

        return $warranty_repair_request;
    }

    public static function getForEdit($id)
    {
        $warranty_repair_request = WarrantyRepairRequest::query()
            ->with([
                'products', 'employee_create' => withInfo(true),
                'customer' => function ($q) {
                    $q->with([
                        'delivery_places' => function($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                }
            ])
            ->where('id', $id)
            ->firstOrFail();

        $warranty_repair_request['customer']['contact'] = [
            'phones' => $warranty_repair_request->customer_contact_phones,
            'fullname' => $warranty_repair_request->customer_contact_name,
            'id' => $warranty_repair_request->customer_contact_id,
        ];

        $productOfCustomer = Customer::getListProductOfCustomer($warranty_repair_request->customer_id);

        for($i = 0; $i < count($warranty_repair_request['products']); $i++) {
            $warranty_repair_request['products'][$i]['device_errors'] = $warranty_repair_request['products'][$i]->device_errors;
            if (!$warranty_repair_request['products'][$i]['handover_acceptance_record_code']) {
                $warranty_repair_request['products'][$i]['can_update'] = 1;
            }

            $product = $warranty_repair_request['products'][$i];

            $item = null;
            if($product['type'] == 'ncck') {
                $item = collect($productOfCustomer)->where('type', 'ncck')->where('product_id', $product['product_id'])->where('supplier_id', $product['supplier_id'])->first();
            } elseif ($product['type'] == 'tpc') {
                $item = collect($productOfCustomer)->where('type', 'tpc')->where('product_id', $product['product_id'])->first();
            } elseif ($product['type'] == 'tp') {
                $item = collect($productOfCustomer)->where('type', 'tp')->where('product_id', $product['product_id'])->first();
            }

            if($item) {
                $warranty_repair_request['products'][$i]['qty'] = $item['qty'];
                $warranty_repair_request['products'][$i]['serials'] = $item['serials'];
            }
        }

        return $warranty_repair_request;
    }

    public static function getForDataHandleRequest($id)
    {
        $warranty_repair_request = WarrantyRepairRequest::query()
            ->with([
                'products', 'employee_create' => withInfo(true),
                'customer' => function ($q) {
                    $q->with([
                        'delivery_places' => function($query) {
                            $query->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                        }
                    ]);
                }
            ])
            ->where('id', $id)
            ->firstOrFail();

        $warranty_repair_request['customer']['contact'] = [
            'phones' => $warranty_repair_request->customer_contact_phones,
            'fullname' => $warranty_repair_request->customer_contact_name,
            'id' => $warranty_repair_request->customer_contact_id,
        ];

        for($i = 0; $i < count($warranty_repair_request['products']); $i++) {
            $warranty_repair_request['products'][$i]['device_errors'] = $warranty_repair_request['products'][$i]->device_errors;
            if (!$warranty_repair_request['products'][$i]['handover_acceptance_record_code']) {
                $warranty_repair_request['products'][$i]['can_update'] = 1;
            }
        }

        return $warranty_repair_request;
    }

    public static function getListTableAttribute($objects) {
        $data = '';

        foreach ($objects as $index => $object) {

            $status = array_find_el(self::STATUSES, function($el) use ($object) {
                return $el['id'] == $object->status;
            })['name'];

            foreach ($object->products->pluck('product_name') as $p) {
                $data = $data.'<tr>';
                $data = $data.'<td style="border: 1px solid black" >'.($index + 1).'</td>';
                $data = $data.'<td style="border: 1px solid black">'.($object->code).'</td>';
                $data = $data.'<td style="border: 1px solid black" >'.($object->customer->code . ' - ' .$object->customer_name).'</td>';
                $data = $data.'<td style="border: 1px solid black">'.($p).'</td>';
                $data = $data.'<td style="border: 1px solid black" >'.($object->delivery_place).'</td>';
                $data = $data.'<td style="border: 1px solid black" >'.($object->employee_create->info->fullname).'</td>';
                $data = $data.'<td style="border: 1px solid black" >'.(Carbon::parse($object->created_at)->format('d/m/Y')).'</td>';
                $data = $data.'<td style="border: 1px solid black" >'.($object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y - H:i') : '').'</td>';
                $data = $data.'<td style="border: 1px solid black" >'.($object->approver_id ? $object->approver->fullname : '').'</td>';
                $data = $data.'<td style="border: 1px solid black">'.($status).'</td>';

                $data = $data.'</tr>';

            }
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Tên thiết bị liên quan</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 230px"><b>Địa chỉ sửa chữa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người yêu cầu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ngày yêu cầu</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Ngày xử lý</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Người xử lý</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 180px"><b>Trạng thái</b></td>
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
