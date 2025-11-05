<?php

namespace App\Model\Order\FirmWarrantyRequests;
use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\Helpers\CmcS3Helper;
use App\Model\Common\EmployeeManagePart;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Product\Manufacture;
use Illuminate\Http\UploadedFile;

class FirmWarrantyRequest extends BaseModel
{

    protected $fillable = [
        'code',
        'status',
        'brand_id',
        'brand_name',
        'manufacture_id',
        'manufacture_name',
        'approver_id',
        'note',
        'created_by',
        'company_id',
        'department_id',
        'part_id'
    ];

	public const DANG_TAO = 1;
	public const CHO_DUYET = 2;
	public const DANG_GUI_NCC = 3;
	public const DA_GUI_NCC = 4;
	public const KHONG_DUYET = 5;
	public const DA_XAC_NHAN_BH = 6;
	public const HOAN_THANH = 7;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang gửi NCC',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Đã gửi NCC',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 6,
            'name' => 'Đã xác nhận BH',
            'type' => 'success'
        ],
        [
            'id' => 7,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if (\Auth::user()) {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
                $model->save();
            }

        });
    }

    public function products() {
        return $this->hasMany(FirmWarrantyRequestProduct::class, 'firm_warranty_request_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function brand() {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function manufacture() {
        return $this->belongsTo(Manufacture::class, 'manufacture_id', 'id');
    }

    public function department () {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }

    public function getLinkAttribute() {
        return '<a href="' . route('firmWarrantyRequest.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'approver' => withInfo(),
                'products.items',
                'products.costs',
                'manufacture',
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
		return $object;
    }

    public static function getDataForShow($id) {
        $order = self::where('id', $id)
            ->with([
                'approver' => withInfo(),
                'products.items',
                'products.costs',
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();

        return $order;
    }

    public static function getForFirmWarranty($id) {
        $order = self::where('id', $id)
            ->with([
                'approver' => withInfo(),
                'products.items',
                'products.product',
                'products.costs',
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                },
                'manufacture' => function($q) {
                    $q->select(['id', 'name']);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
            $order->firm_warranty_request_id = $order->id;
            $order->firm_warranty_request_code = $order->code;
            $order->approver_request_id = $order->approver_id;
            $order->approver_request = $order->approver;

        return $order;
    }

    public static function searchByFilter($request) {
        $result = self::query()->with([
            'employee_create'=> withInfo(true),
            'approver'=> withInfo(),
            'brand' => function($q) {
                $q->select(['id', 'name']);
            }
        ]);
        $brand_ids = AssignHistory::where([
            'company_id'=>auth()->user()->info->company_id,
            'buy_employee_id'=>auth()->user()->id
            ])->whereNull('employee_date_to')->pluck('brand_id')->toArray();
        $manufacture_ids = AssignHistory::where([
            'company_id'=>auth()->user()->info->company_id,
            'buy_employee_id'=>auth()->user()->id
            ])->whereNull('employee_date_to')->pluck('manufactures_id')->toArray();

        if ($request->type == 'for-approved') {
            $result->where('status', FirmWarrantyRequest::CHO_DUYET)->whereIn('brand_id', $brand_ids)->whereIn('manufacture_id', $manufacture_ids);
        } else if ($request->type == 'all') {
            if (auth()->user()->can('Xem phiếu yêu cầu hãng bảo hành - theo tổng công ty')) {
            } else if (auth()->user()->can('Xem phiếu yêu cầu hãng bảo hành - theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem phiếu yêu cầu hãng bảo hành - theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result->whereIn('department_id', $department_ids);
            } else if (auth()->user()->can('Xem phiếu yêu cầu hãng bảo hành - theo bộ phận')) {
                $part_ids = EmployeeManagePart::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('part_id')
                    ->toArray();
                $result->whereIn('part_id', $part_ids);
            } else {
                $result = $result->where(function($sql) use ($brand_ids, $manufacture_ids) {
                    $sql->whereIn('brand_id', $brand_ids)->whereIn('manufacture_id', $manufacture_ids)->orWhere('created_by', Auth::user()->id)->orWhere('approver_id', auth()->user()->id);
                });
            }
            $result->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } else {
            $result = $result->where(function($sql) use ($brand_ids, $manufacture_ids) {
                $sql->whereIn('brand_id', $brand_ids)->whereIn('manufacture_id', $manufacture_ids)->orWhere('created_by', Auth::user()->id)->orWhere('approver_id', auth()->user()->id);
            });
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (strlen($request->status) > 0) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->product)) {
            $ids = FirmWarrantyRequestProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('firm_warranty_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->model_name)) {
            $ids = FirmWarrantyRequestProduct::where('model_name', 'like', '%'.$request->model_name.'%')
                ->pluck('firm_warranty_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->all_barcodes)) {
            $ids = FirmWarrantyRequestProduct::where('all_barcodes', 'like', '%'.$request->all_barcodes.'%')
                ->pluck('firm_warranty_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->customer_id)) {
            $ids = FirmWarrantyRequestProduct::where('customer_id', $request->customer_id)
                ->pluck('firm_warranty_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function syncProducts($products) {
        FirmWarrantyRequestProductItem::where('firm_warranty_request_id', $this->id)->delete();
        FirmWarrantyRequestProductCost::where('firm_warranty_request_id', $this->id)->delete();
        FirmWarrantyRequestProduct::where('firm_warranty_request_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $object = new FirmWarrantyRequestProduct();
            $object->firm_warranty_request_id = $this->id;
            $object->product_id = $p['product_id'];
            $object->product_name = $product->name;
            $object->product_code = $product->code;
            $object->model_name = $product->model->name;
            $object->model_id = $product->model_id;
            $object->all_barcodes = $product->all_barcodes;
            $object->unit_id = $unit->id;
            $object->unit_name = $unit->name;
            $object->content = $p['content'] ?? '';
            $object->note = $p['note'] ?? '';
            $object->serial = $p['serial'] ?? '';
            $object->customer_id = $p['customer_id'] ?? null;
            $customer = Customer::query()->find($object->customer_id);
            if ($customer) {
                $object->customer_code = $customer->code;
                $object->customer_name = $customer->fullname;
            }
            $object->contractable_id = $p['contractable_id'] ?? null;
            $object->contractable_type = $p['contractable_type'] ?? '';
            $object->contractable_code = $p['contractable_code'] ?? '';
            $object->handover_date = $p['handover_date'] ?? null;
            $object->in_stock = $p['in_stock'] ?? 0;

            $results = [];
            if (isset($p['attachment'])) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($p['attachment'], 'firm_warranty_request_products');
            }
            if (isset($p['attachment_old'])) {
                $results[] = $p['attachment_old'];
            }
            $object->attachment = join(', ', $results);

            $object->save();
            if (isset($p['items'])) {
                foreach ($p['items'] as $detail) {
                    $d = new FirmWarrantyRequestProductItem();
                    $d->firm_warranty_request_id = $this->id;
                    $d->firm_warranty_request_product_id = $object->id;
                    $d->product_id = $detail['product_id'] ?? null;
                    $product = Product::query()->find($detail['product_id']);
                    $d->product_name = $product->name ?? null;
                    $d->product_code = $product->code ?? null;
                    $d->qty = $detail['qty'] ?? 0;
                    $d->save();
                }
            }
            if (isset($p['costs'])) {
                foreach ($p['costs'] as $detail) {
                    $d = new FirmWarrantyRequestProductCost();
                    $d->firm_warranty_request_id = $this->id;
                    $d->firm_warranty_request_product_id = $object->id;
                    $d->cost_name = $detail['cost_name'] ?? null;
                    $d->amount = $detail['amount'] ?? 0;
                    $d->save();
                }
            }

        }
    }

    public function generateCode() {
        $this->code = "PYCHBH-".generateCode(5, $this->id);
        $this->save();
    }


    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        $assign_history = AssignHistory::where([
            'company_id'=>$this->send_company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if (Auth::user()->id == $assign_history->buy_employee_id) return true;
        }
        if (auth()->user()->can('Xem phiếu yêu cầu hãng bảo hành - theo tổng công ty')) return true;
        if (auth()->user()->can('Xem phiếu yêu cầu hãng bảo hành - theo công ty') && $this->company_id == auth()->user()->info->company_id) return true;
        if (auth()->user()->can('Xem phiếu yêu cầu hãng bảo hành - theo phòng ban' && $this->department_id == auth()->user()->info->department_id)) return true;
        if (auth()->user()->can('Xem phiếu yêu cầu hãng bảo hành - theo bộ phận' && $this->part_id == auth()->user()->info->part_id)) return true;
        return false;
    }

    public function canApprove() {
        $assign_history = AssignHistory::where([
            'company_id'=>$this->send_company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if ($assign_history) {
            if (Auth::user()->id == $assign_history->buy_employee_id && $this->status == 2) return true;
        }
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canEdit() {
        return ( $this->status == 1 || $this->status == 5 ) && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return ( $this->status == 1 || $this->status == 5 ) && $this->created_by == Auth::user()->id;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NHA_CUNG_CAP'] = $this->supplier_code .'-'. $this->supplier_name;
        $result['THUONG_HIEU'] = $this->brand_name;
        $result['HANG_SAN_XUAT'] = $this->manufacture_name;
        $result['GHI_CHU'] = $this->note;
        $result['NGUOI_NHAN_DON'] = $this->approver ? $this->approver->fullname : '';
        $result['NGUOI_YEU_CAU'] = $this->employee_create->fullname;
        $result['PHONG_YEU_CAU'] = $this->employee_create->info->department->name;
        $result['CHI_TIET'] = $this->product_table;
        $result['COLSPAN'] = 6;
        $result['WIDTH'] = 1260;
        $result['TYPE'] = 'detail';
        $result['TITLE'] = 'Phiếu yêu cầu hãng bảo hành';

        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $object = $this->getDataForShow($this->id);
        $products = $object->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>'.
                $product->product_name.'</b><br>'.
                '<b>Tên TA: </b>'.$product->english_name.'<br>'.
                '<b>Model: </b>'.$product->model_name.'<br>'.
                '<b>Code đặt hàng: </b>'.($product->all_barcodes ?? '_____').'<br>'.
                '<b>Mã hàng: </b>'.$product->product_code.'<br>'.
                '<b>ĐVT: </b>'.$product->unit_name.'<br>'.
                '<b>Ghi chú: </b>'.($product->note ? $product->note : '______').
            '</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($product->serial).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($product->content).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($product->customer_id ? $product->customer_code .'-'. $product->customer_name : '').'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.
                'Hợp đồng: '.($product->contractable_code ?? '').'<br>'.
                'Ngày bàn giao: '.($product->handover_date ?? '').'<br>'.
            '</td>';
            $data = $data.'</tr>';

            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'.1</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Bảo hành bằng hàng</b></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>SL</b></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="3"><b></b></td>';
            $data = $data.'</tr>';

            foreach ($product->items as $itemIndex => $item) {
                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'.1.'.($itemIndex + 1).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.$item->product_code.'-'.$item->product_name.'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.$item->qty.'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="3"></td>';
                $data = $data.'</tr>';
            }

            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'.2</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Bảo hành bằng tiền</b></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Giá trị</b></td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="3"><b></b></td>';
            $data = $data.'</tr>';

            foreach ($product->costs as $costIndex => $cost) {
                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'.2.'.($costIndex + 1).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.$cost->cost_name.'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.formatCurrency($cost->amount).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="3"></td>';
                $data = $data.'</tr>';
            }
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 340px"><b>Hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Số serial</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Nội dung cần bảo hành</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Hợp đồng</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';

        return $result;
    }

    public static function printListData($data)
    {
        $rows = '';
        foreach ($data as $index=>$item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }

            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($index + 1) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->code .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->manufacture_name) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approver ? str_replace('&', ' &amp; ', $item->approver->fullname) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->employee_create->fullname) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->employee_create->info->department->name) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approved_time ? (Carbon::parse($item->approved_time)->format('d/m/Y')) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Hãng sản xuất</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người nhận đơn</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Phòng yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
}
