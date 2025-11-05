<?php

namespace App\Model\Order\FirmWarrantys;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\Helpers\CmcS3Helper;
use App\Model\Accounting\Currency;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\FirmWarrantyRequests\FirmWarrantyRequest;
use App\Model\Product\Manufacture;
use App\Model\Sale\Supplier;
use Illuminate\Http\UploadedFile;

class FirmWarranty extends BaseModel
{
    protected $fillable = [
        'firm_warranty_request_id',
        'firm_warranty_request_code',
        'supplier_id',
        'supplier_code',
        'supplier_name',
        'code',
        'status',
        'brand_id',
        'brand_name',
        'manufacture_id',
        'manufacture_name',
        'approver_request_id',
        'approver_id',
        'approved_time',
        'note',
        'created_by',
        'company_id',
        'department_id',
        'part_id'
    ];

	public const DANG_TAO = 1;
	public const DA_GUI_NCC = 2;
	public const DANG_XAC_NHAN_BH = 3;
	public const XAC_NHAN_BH = 4;

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Đã gửi NCC',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang xác nhận BH',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Xác nhận BH',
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

    public function supplier () {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function products() {
        return $this->hasMany(FirmWarrantyProduct::class, 'firm_warranty_id', 'id');
    }

    public function approver_request() {
        return $this->belongsTo('App\Employee', 'approver_request_id', 'id');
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

    public function firm_warranty_request () {
        return $this->belongsTo(FirmWarrantyRequest::class, 'firm_warranty_request_id', 'id');
    }

    public function getLinkAttribute() {
        return '<a href="' . route('firmWarranty.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'approver_request' => withInfo(),
                'products.items',
                'products.costs',
                'products.product',
                'manufacture'
            ])
            ->first();
		return $object;
    }

    public static function getDataForShow($id) {
        $order = self::where('id', $id)
            ->with([
                'approver' => withInfo(),
                'approver_request' => withInfo(),
                'products.items',
                'products.costs',
                'products.product',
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

    public static function getForFirmWarrantyConfirm($id) {
        $order = self::where('id', $id)
            ->with([
                'approver_request' => withInfo(),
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
            $order->firm_warranty_id = $order->id;
            $order->firm_warranty_code = $order->code;
        foreach ($order->products as $product) {
            foreach ($product->costs as $cost) {
                $cost->amount_confirm = $cost->amount;
                $cost->amount_foreign_confirm = $cost->amount_foreign;
            }
        }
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

        if ($request->type == 'for-approved') {
            if (auth()->user()->can('Lập phiếu xác nhận bảo hành')) {
                $result->where('status', FirmWarranty::DA_GUI_NCC)->where('company_id', auth()->user()->info->company_id);
            }
        } else {
            if (auth()->user()->can('Xem thư yêu cầu hãng bảo hành - theo tổng công ty')) {
            } else if (auth()->user()->can('Xem thư yêu cầu hãng bảo hành - theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem thư yêu cầu hãng bảo hành - theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
                $result->whereIn('department_id', $department_ids);
            } else if (auth()->user()->can('Xem thư yêu cầu hãng bảo hành - theo bộ phận')) {
                $part_ids = EmployeeManagePart::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('part_id')->toArray();
                $result->whereIn('part_id', $part_ids);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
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
            $result = $result->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->brand)) {
            $result = $result->where('brand_id', $request->brand);
        }

        if (!empty($request->product)) {
            $ids = FirmWarrantyProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('firm_warranty_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->model_name)) {
            $ids = FirmWarrantyProduct::where('model_name', 'like', '%'.$request->model_name.'%')
                ->pluck('firm_warranty_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->all_barcodes)) {
            $ids = FirmWarrantyProduct::where('all_barcodes', 'like', '%'.$request->all_barcodes.'%')
                ->pluck('firm_warranty_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->customer_id)) {
            $ids = FirmWarrantyProduct::where('customer_id', $request->customer_id)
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
        FirmWarrantyProductItem::where('firm_warranty_id', $this->id)->delete();
        FirmWarrantyProductCost::where('firm_warranty_id', $this->id)->delete();
        FirmWarrantyProduct::where('firm_warranty_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $object = new FirmWarrantyProduct();
            $object->firm_warranty_id = $this->id;
            $object->product_id = $p['product_id'];
            $object->product_name = $product->name;
            $object->english_name = $product->english_name;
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
            $object->in_stock = $p['in_stock'] ?? 0;
            $object->handover_date = $p['handover_date'] ?? null;
            $object->currency_id = $p['currency_id'] ?? null;
            $currency = Currency::query()->find($object->currency_id);
            if ($currency) {
                $object->exchange_rate = $currency->exchange_rate;
                $object->save();
            }
            if (isset($p['attachment'])) {
                if (is_object($p['attachment']) && get_class($p['attachment']) == UploadedFile::class) {
                    $s3Client = new CmcS3Helper();
                    $file = $p['attachment'];
                    $result = $s3Client->putFile($file, 'firm_warranty_products');
                    if ($result) $object->attachment = $result;
                } else {
                    $object->attachment = $p['attachment'];
                }
            }
            $object->save();

            if (isset($p['items'])) {
                foreach ($p['items'] as $detail) {
                    $d = new FirmWarrantyProductItem();
                    $d->firm_warranty_id = $this->id;
                    $d->firm_warranty_product_id = $object->id;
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
                    $d = new FirmWarrantyProductCost();
                    $d->firm_warranty_id = $this->id;
                    $d->firm_warranty_product_id = $object->id;
                    $d->cost_name = $detail['cost_name'] ?? null;
                    $d->english_name = $detail['english_name'] ?? null;
                    $d->amount = $detail['amount'] ?? 0;
                    $d->amount_foreign = $detail['amount_foreign'] ?? 0;
                    $d->save();
                }
            }

        }
    }

    public function generateCode() {
        $this->code = "TYCHBH-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->id == $this->approver_id) return true;
        if (auth()->user()->can('Xem thư yêu cầu hãng bảo hành - theo tổng công ty')) return true;
        if (auth()->user()->can('Xem thư yêu cầu hãng bảo hành - theo công ty') && $this->company_id == auth()->user()->info->company_id) return true;
        if (auth()->user()->can('Xem thư yêu cầu hãng bảo hành - theo phòng ban' && $this->department_id == auth()->user()->info->department_id)) return true;
        if (auth()->user()->can('Xem thư yêu cầu hãng bảo hành - theo bộ phận' && $this->part_id == auth()->user()->info->part_id)) return true;
        return false;
    }

    public function canApprove() {
        if ($this->status == 2 && Auth::user()->can('Lập phiếu xác nhận bảo hành')) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canEdit() {
        $assign_history = AssignHistory::where([
            'company_id'=>$this->company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        return $this->status == 1 && $assign_history->buy_employee_id == Auth::user()->id;
    }

    public function canDelete() {
        $assign_history = AssignHistory::where([
            'company_id'=>$this->company_id,
            'brand_id'=>$this->brand_id,
            'manufactures_id'=>$this->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        return $this->status == 1 && $assign_history->buy_employee_id == Auth::user()->id;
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
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->firm_warranty_request->code .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->supplier_name) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->manufacture_name) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->firm_warranty_request->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Số phiếu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Phiếu yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Nhà cung cấp</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px;"><b>Hãng sản xuất</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Người lập</b></td>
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

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NHA_CUNG_CAP'] = $this->supplier_code .'-'. $this->supplier_name;
        $result['THUONG_HIEU'] = $this->brand_name;
        $result['HANG_SAN_XUAT'] = $this->manufacture_name;
        $result['GHI_CHU'] = $this->note;
        $result['PHIEU_YEU_CAU'] = $this->firm_warranty_request_code;
        $result['NGUOI_NHAN_DON'] = $this->approver_request ? $this->approver_request->fullname : '';
        $result['NGUOI_YEU_CAU'] = $this->employee_create->fullname;
        $result['PHONG_YEU_CAU'] = $this->employee_create->info->department->name;
        $result['CHI_TIET'] = $this->product_table;
        $result['COLSPAN'] = 6;
        $result['WIDTH'] = 1260;
        $result['TYPE'] = 'detail';
        $result['TITLE'] = 'Thư yêu cầu nhà cung cấp bảo hành';

        return $result;
    }

    public function getPrintDataEnAttribute() {
        $result = [];
        $result['CODE'] = $this->code;
        $result['HEADER'] = $this->employee_create->info->company->header;
        $result['SUPPLIER'] = $this->supplier_code .'-'. $this->supplier_name;
        $result['MANUFACTURER'] = $this->manufacture_name;
        $result['CHI_TIET'] = $this->product_table_en;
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

            if ($product->currency_id) {
                $currency = Currency::findOrFail($product->currency_id);
                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'.2</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Bảo hành bằng tiền</b></td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Giá trị đề xuất (VND)</b></td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Giá trị đề xuất ('.$currency->name.')</b></td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="2"><b></b></td>';
                $data = $data.'</tr>';
            } else {
                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'.2</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Bảo hành bằng tiền</b></td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"><b>Giá trị đề xuất (VND)</b></td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="3"><b></b></td>';
                $data = $data.'</tr>';
            }


            foreach ($product->costs as $costIndex => $cost) {
                $data = $data.'<tr>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'.($index + 1).'.2.'.($costIndex + 1).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.$cost->cost_name.'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.formatCurrency($cost->amount).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.formatCurrency($cost->amount_foreign).'</td>';
                $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;" colspan="2"></td>';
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

    public function getProductTableEnAttribute() {
        $data = '';
        $object = $this->getDataForShow($this->id);
        $products = $object->products;
        foreach ($products as $index => $product) {
            $unit_name = Unit::findOrFail($product->unit_id)->english_name;
            $currency = $product->currency_id ? Currency::findOrFail($product->currency_id)->name : '';
            $handling = '';
            foreach ($product->items as $item) {
                $english_name = Product::findOrFail($item->product_id)->english_name;
                $handling = $handling.'<span>'.(isset($english_name) && $english_name != '' ? ($item->product_code.' - '.$english_name) : ($item->product_code.' - '.$item->product_name )).' - '.formatCurrency($item->qty).'</span><br>';
            }

            foreach ($product->costs as $cost) {
                $handling = $handling.'<span>'.(isset($cost->english_name) && $cost->english_name != '' ? $cost->english_name : $cost->cost_name ).' - '.formatCurrency($cost->amount_foreign).' '.$currency.'</span>';
            }

            $att = [];
            $product_image = '';
            if (isset($product->attachment)) {
                $att = explode(", ", $product->attachment);
                foreach ($att as $item) {
                    $product_image .= '<div><img width="75" height="75" src="'.($item).'"></div>';
                }
            }

            $data = $data.'<tr>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. $product->english_name. '</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. $product->model_name. '</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'. ($product->all_barcodes ?? ''). '</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($unit_name).'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">1</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($product->customer_id ? $product->customer_name : '').'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.($object->content ?? '').'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.$handling.'</td>';
            $data = $data.'<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">'.$product_image.'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 50px"><b>Series</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Commodity</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Model</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 120px"><b>Code</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Unit</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 100px"><b>Quantity</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Customer Information</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Defective Situation</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 240px"><b>Handling Proposal</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 80px"><b>Attached file / Photos</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
