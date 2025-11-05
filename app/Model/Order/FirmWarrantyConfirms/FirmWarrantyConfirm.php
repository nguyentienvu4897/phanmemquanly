<?php

namespace App\Model\Order\FirmWarrantyConfirms;
use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Helpers\CmcS3Helper;
use App\Model\Accounting\Currency;
use App\Model\Common\Company;
use App\Model\Common\EmployeeManagePart;
use App\Model\Order\FirmWarrantyRequests\FirmWarrantyRequest;
use App\Model\Order\FirmWarrantys\FirmWarranty;
use App\Model\Product\Manufacture;
use App\Model\Sale\Supplier;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class FirmWarrantyConfirm extends BaseModel
{

    protected $fillable = [
        'firm_warranty_id',
        'firm_warranty_request_id',
        'firm_warranty_code',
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
	public const CHO_DUYET = 2;
	public const DUYET = 3;
	public const KHONG_DUYET = 4;
	public const DANG_XU_LY = 5;
	public const DA_XU_LY = 6;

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
            'name' => 'Duyệt',
            'type' => 'success'
        ],
        [
            'id' => 4,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 5,
            'name' => 'Đang xử lý',
            'type' => 'danger'
        ],
        [
            'id' => 6,
            'name' => 'Đã xử lý',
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
        return $this->hasMany(FirmWarrantyConfirmProduct::class, 'firm_warranty_confirm_id', 'id');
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

    public function firm_warranty () {
        return $this->belongsTo(FirmWarranty::class, 'firm_warranty_id', 'id');
    }

    public function items () {
        return $this->hasMany(FirmWarrantyConfirmProductItem::class, 'firm_warranty_confirm_id', 'id');
    }

    public function costs () {
        return $this->hasMany(FirmWarrantyConfirmProductCost::class, 'firm_warranty_confirm_id', 'id');
    }

    public function firm_warranty_request () {
        return $this->belongsTo(FirmWarrantyRequest::class, 'firm_warranty_request_id', 'id');
    }

    public function getLinkAttribute() {
        return '<a href="' . route('firmWarrantyConfirm.show', $this->id) . '" title="Xem" target="_blank">' . $this->code . '</a>';
    }

    public function getHandleCompleteAttribute() {
        $status = true;
        foreach ($this->items as $item) {
            if ($item->status != 2 && $item->status != 3) {
                return $status = false;
            }
        }

        foreach ($this->costs as $cost) {
            if ($cost->status != 2 && $cost->status != 3) {
                return $status = false;
            }
        }
        return $status;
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

    public static function searchByFilter($request) {
        $result = self::query()->with([
            'employee_create'=> withInfo(true),
            'approver'=> withInfo(),
            'brand' => function($q) {
                $q->select(['id', 'name']);
            }
        ]);

        if ($request->type == 'for-approved') {
            if (auth()->user()->can('Duyệt phiếu xác nhận bảo hành')) {
                $result->where('status', FirmWarrantyConfirm::CHO_DUYET)->where('company_id', auth()->user()->info->company_id);
            }
        } else {
            if (auth()->user()->can('Xem phiếu xác nhận bảo hành - theo tổng công ty')) {
            } else if (auth()->user()->can('Xem phiếu xác nhận bảo hành - theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem phiếu xác nhận bảo hành - theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
                $result->whereIn('department_id', $department_ids);
            } else if (auth()->user()->can('Xem phiếu xác nhận bảo hành - theo bộ phận')) {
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
            $ids = FirmWarrantyConfirmProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('product_code', 'like', '%'.$request->product.'%')
                ->pluck('firm_warranty_confirm_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->model_name)) {
            $ids = FirmWarrantyConfirmProduct::where('model_name', 'like', '%'.$request->model_name.'%')
                ->pluck('firm_warranty_confirm_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->all_barcodes)) {
            $ids = FirmWarrantyConfirmProduct::where('all_barcodes', 'like', '%'.$request->all_barcodes.'%')
                ->pluck('firm_warranty_confirm_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->customer_id)) {
            $ids = FirmWarrantyConfirmProduct::where('customer_id', $request->customer_id)
                ->pluck('firm_warranty_confirm_id')->toArray();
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
        FirmWarrantyConfirmProductItem::where('firm_warranty_confirm_id', $this->id)->delete();
        FirmWarrantyConfirmProductCost::where('firm_warranty_confirm_id', $this->id)->delete();
        FirmWarrantyConfirmProduct::where('firm_warranty_confirm_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $object = new FirmWarrantyConfirmProduct();
            $object->firm_warranty_confirm_id = $this->id;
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
            $object->contractable_id = $p['contractable_id'] ?? '';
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
                    $result = $s3Client->putFile($file, 'firm_warranty_confirm_products');
                    if ($result) $object->attachment = $result;
                } else {
                    $object->attachment = $p['attachment'];
                }
            }
            $object->save();

            if (isset($p['items'])) {
                foreach ($p['items'] as $detail) {
                    $d = new FirmWarrantyConfirmProductItem();
                    $d->firm_warranty_confirm_id = $this->id;
                    $d->firm_warranty_confirm_product_id = $object->id;
                    $d->product_id = $detail['product_id'] ?? null;
                    $product = Product::query()->find($detail['product_id']);
                    $d->product_name = $product->name ?? null;
                    $d->product_code = $product->code ?? null;
                    $d->english_name = $product->english_name ?? null;
                    $d->qty = $detail['qty'] ?? 0;
                    $d->price = $detail['price'] ?? 0;
                    $d->amount = $detail['amount'] ?? 0;
                    $d->save();
                }
            }
            if (isset($p['costs'])) {
                foreach ($p['costs'] as $detail) {
                    $d = new FirmWarrantyConfirmProductCost();
                    $d->firm_warranty_confirm_id = $this->id;
                    $d->firm_warranty_confirm_product_id = $object->id;
                    $d->cost_name = $detail['cost_name'] ?? null;
                    $d->english_name = $detail['english_name'] ?? null;
                    $d->amount = $detail['amount'] ?? 0;
                    $d->amount_confirm = $detail['amount_confirm'] ?? 0;
                    $d->amount_foreign = $detail['amount_foreign'] ?? 0;
                    $d->amount_foreign_confirm = $detail['amount_foreign_confirm'] ?? 0;
                    $d->note = $detail['note'] ?? '';
                    $d->save();
                }
            }

        }
    }

    public function generateCode() {
        $this->code = "PXNBH-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->canApprove()) return true;
        if (auth()->user()->can('Xem phiếu xác nhận bảo hành - theo tổng công ty')) return true;
        if (auth()->user()->can('Xem phiếu xác nhận bảo hành - theo công ty') && $this->company_id == auth()->user()->info->company_id) return true;
        if (auth()->user()->can('Xem phiếu xác nhận bảo hành - theo phòng ban' && $this->department_id == auth()->user()->info->department_id)) return true;
        if (auth()->user()->can('Xem phiếu xác nhận bảo hành - theo bộ phận' && $this->part_id == auth()->user()->info->part_id)) return true;
        return false;
    }

    public function canApprove() {
        if ($this->status == 2 && auth()->user()->can('Duyệt phiếu xác nhận bảo hành')) return true;
        if ($this->status == 2 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canReject () {
        if ($this->status == 3 && $this->created_by == auth()->user()->id) return true;
        return false;
    }

    public function canRejectItem () {
        if (($this->status == 3 || $this->status == 5) && $this->created_by == auth()->user()->id) return true;
        return false;
    }

    public function canEdit() {
        return $this->status == 1 && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return $this->status == 1 && $this->created_by == Auth::user()->id;
    }
    /**
     * Hàm này dùng chung lấy dữ liệu cho hợp đồng và lấy dữ liệu cho tổng hợp tình trạng trả bảo hành
     */
    public static function getDataForContract ($request, $permissions = []) {
        $query = FirmWarrantyConfirmProductItem::query()->with(['product.model'])
        ->from('firm_warranty_confirm_product_items as fwcpi')
        ->select([
            'fwcpi.*',
            'fwcpi.id as firm_warranty_confirm_item_id',
            'fwcpi.qty as root_qty',
            'fwc.code as firm_warranty_confirm_code',
            'fwc.created_at as firm_warranty_confirm_created_at',
            'fwcp.customer_id',
            'fwcp.customer_name',
            'fwcp.customer_code',
            'pm.name as model_name',
            'p.barcode as all_barcodes',
            'fwcp.unit_name as unit_name',
            DB::raw('COALESCE(contract.qty, 0) as contracting_qty'),
            DB::raw('fwcpi.qty - fwcpi.contracted_qty - COALESCE(contract.qty, 0) as available_qty'),
            ])
        ->leftJoin('firm_warranty_confirm_products as fwcp', 'fwcp.id', '=', 'fwcpi.firm_warranty_confirm_product_id')
        ->leftJoin('firm_warranty_confirms as fwc', 'fwc.id', '=', 'fwcpi.firm_warranty_confirm_id')
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('buy_contract2_product_guarantees as bc2p')
            ->select([
                'bc2p.firm_warranty_confirm_item_id',
                DB::raw('SUM(bc2p.qty) as qty')
            ])
            ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bc2p.buy_contract2_id')
            ->whereNotNull('bc2p.firm_warranty_confirm_item_id')
            ->where('bc2.status', 3);
            if ($request->ignore_contract_id) {
               $q = $q->where('bc2.id', '!=', $request->ignore_contract_id);
            }
            $q = $q->groupBy('bc2p.firm_warranty_confirm_item_id');
        }, 'contract', function ($join) {
            $join->on('contract.firm_warranty_confirm_item_id', '=', 'fwcpi.id');
        })
        ->leftJoin('products as p', 'p.id', '=', 'fwcpi.product_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->leftJoin('firm_warranty_requests as fwr', 'fwr.id', '=', 'fwc.firm_warranty_request_id')
        ->where('fwc.status', 3)
        ->orderBy('fwcpi.id', 'desc');

        if (count($permissions) > 0) {
            if ($permissions['is_all_company']) {
            } else if ($permissions['is_company']) {
                $query->where('fwc.company_id', auth()->user()->info->company_id);
            }
        }


        // if (!$request->all) {
        //     $query->havingRaw('available_qty > 0');
        // }

        if ($request->firm_warranty_code) {
            $query->where('fwc.code', $request->firm_warranty_code);
        }

        if ($request->manufacture_id) {
            $query->where('p.manufacture_id', $request->manufacture_id);
        }

        if ($request->product) {
            $query->where(function ($q) use ($request) {
                $q->where('fwcpi.product_code', 'like', "%$request->product%")
                ->orWhere('fwcpi.product_name', 'like', "%$request->product%")
                ->orWhere('fwcpi.english_name', 'like', "%$request->product%");
            });
        }

        if ($request->brand_id) {
            $query->where('p.brand_id', $request->brand_id);
        }

        if ($request->model_name) {
            $query->where('pm.name', $request->model_name);
        }

        if ($request->supplier_id) {
            $query->where('fwc.supplier_id', $request->supplier_id);
        }

        if ($request->customer_id) {
            $query->where('fwcp.customer_id', $request->customer_id);
        }

        if ($request->status_report) {
            if ($request->status_report == 1) {
                $query->whereRaw('fwcpi.qty - fwcpi.contracted_qty - COALESCE(contract.qty, 0) = 0');
            }
            if ($request->status_report == 2) {
                $query->whereRaw('fwcpi.qty - fwcpi.contracted_qty - COALESCE(contract.qty, 0) > 0');
            }
        }

        if ($request->status) {
            $query->where('fwc.status', $request->status);
        }

        if ($request->company_id) {
            $query->where('fwc.company_id', $request->company_id);
        }

        if ($request->department_id) {
            $query->where('fwr.department_id', $request->department_id);
        }

        if ($request->part_id) {
            $query->where('fwr.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $query->where('fwr.created_by', $request->employee_id);
        }

        if ($request->requester) {
            $query->where('fwr.created_by', $request->requester);
        }


        return $query;

    }



    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::YCDH_NHAP_KHAU)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['THUONG_HIEU'] = $this->brand->name;
        $result['GHI_CHU'] = $this->note;
        $result['GHI_CHU_DUYET'] = $this->approver_comment;
        $result['DAI_DIEN_HANG'] = $this->approver ? $this->approver->fullname : '';
        $result['DAI_DIEN_HANG_KY'] = in_array($this->status, [1, 4, 5]) ? 'Đã ký' : '';
        $result['TBP'] = $this->department_approver ? $this->department_approver->fullname : '';
        $result['TBP_KY'] = in_array($this->status, [1, 2, 4, 5]) ? 'Đã ký' : '';
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center" rowspan="'.$product->row_span.'">'.($index + 1).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'">'.
                $product->product_name.'<br>'.
                'Mã: '.$product->code.'<br>'.
                'Ghi chú: '.($product->note ? $product->note : '______').
            '</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.($product->unit_name).'</td>';
            $data = $data.'<td rowspan="'.$product->row_span.'" style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
            $data = $data.'<td>'.$product->customers[0]->customer_name.'</td>';
            $data = $data.'<td>'.formatCurrency($product->customers[0]->qty).'</td>';
            $data = $data.'<td>'.Carbon::parse($product->customers[0]->date_needed)->format('d/m/Y').'</td>';
            $data = $data.'<td>'.$product->customers[0]->note.'</td>';
            $data = $data.'</tr>';

            for ($i = 1; $i < count($product->customers); $i++) {
                $c = $product->customers[$i];
                $data = $data.'<tr>';
                $data = $data.'<td>'.$c->customer_name.'</td>';
                $data = $data.'<td>'.formatCurrency($c->qty).'</td>';
                $data = $data.'<td>'.Carbon::parse($c->date_needed)->format('d/m/Y').'</td>';
                $data = $data.'<td>'.$c->note.'</td>';
                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; width: 200px" rowspan="2"><b>Hàng hóa</b></td>
                    <td style="text-align: center" rowspan="2"><b>ĐVT</b></td>
                    <td style="text-align: center" rowspan="2"><b>SL</b></td>
                    <td style="text-align: center; width: 350px" colspan="4"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Khách hàng</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Ngày cần</b></td>
                    <td style="text-align: center"><b>Ghi chú</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
