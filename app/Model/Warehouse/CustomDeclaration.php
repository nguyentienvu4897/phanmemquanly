<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Helpers\CmcS3Helper;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Common\Notification;
use App\Model\Order\ProductArrivedNotify2;
use App\Model\Order\BuyContractCost;
use App\Model\Order\BuyContract2;
use App\Model\Order\CustomsDeclaration;
use Illuminate\Support\Facades\Redis;
use App\Model\Accounting\Cost;
use App\Employee;
use App\Model\Accounting\Currency;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\Invoice2;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Sale\Supplier;
use \Carbon\Carbon;
use \stdClass;
use DB;
use Illuminate\Http\UploadedFile;

class CustomDeclaration extends BaseModel
{
    protected $fillable = [
        'code',
        'parent_id',
        'type',
        'invoice2_id',
        'invoice2_date',
        'buy_contract2_id',
        'buy_contract2_code',
        'supplier_id',
        'supplier_code',
        'supplier_name',
        'numbers',
        'number_first',
        'tmp_number',
        'revenue_unit_id',
        'revenue_unit_code',
        'revenue_unit_name',
        'treasury_id',
        'treasury_code',
        'treasury_name',
        'import_export_type_id',
        'import_export_type_code',
        'import_export_type_name',
        'CO',
        'note',
        'attachments',
        'status',
        'created_by',
        'updated_by',
        'approver_id',
        'approved_time',
        'currency_id',
        'currency_name',
        'is_import_direct',
        'exchange_rate',
        'sum_supplier_cost',
        'sum_foreign_cost_with_tax',
        'total',
        'status_cancel'
    ];
    const PHIEU_GOC = 1;
    const PHIEU_TACH = 2;

    const DANG_TAO = 1;
    const CHO_DUYET = 2;
    const DA_DUYET = 3;
    const KHONG_DUYET = 4;
    const HUY = 5;
    const TACH_TO_KHAI = 7;
    const DA_TONG_HOP = 8;
    const DANG_TONG_HOP = 9;

    const KHONG_HOAN_THUE = 1;
    const CHO_HOAN_THUE = 2;
    const DA_HOAN_THUE = 3;

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $info = auth()->user()->info;
            $model->company_id = $info->company_id;
            $model->department_id = $info->department_id;
            $model->save();
        });
    }

    public CONST STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::HUY,
            'name' => 'Hủy',
            'type' => 'danger'
        ],
        [
            'id' => self::TACH_TO_KHAI,
            'name' => 'Tách tờ khai',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_TONG_HOP,
            'name' => 'Đang tổng hợp',
            'type' => 'success'
        ],
        [
            'id' => self::DA_TONG_HOP,
            'name' => 'Đã tổng hợp',
            'type' => 'success'
        ],

    ];

    public CONST STATUSES_CANCEL = [
        [
            'id' => self::KHONG_HOAN_THUE,
            'name' => 'Không hoàn thuế',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_HOAN_THUE,
            'name' => 'Chờ hoàn thuế',
            'type' => 'danger'
        ],

        [
            'id' => self::DA_HOAN_THUE,
            'name' => 'Đã hoàn thuế',
            'type' => 'success'
        ],

    ];



    protected $casts = [
        'total' => 'json',
    ];

    public function invoice2() {
        return $this->belongsTo(Invoice2::class, 'invoice2_id', 'id');
    }

    public function buy_contract2() {
        return $this->belongsTo(BuyContract2::class, 'buy_contract2_id', 'id');
    }

    public function products() {
        return $this->hasMany(CustomDeclarationProduct::class, 'custom_declaration_id', 'id');
    }

    public function foreign_costs()
    {
        return $this->hasMany(CustomDeclarationCost::class, 'custom_declaration_id', 'id');
    }

    public function approver()
    {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function currency() {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public function supplier () {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(CustomDeclaration::class, 'parent_id', 'id');
    }



    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'buy_contract2',
                'currency',
                'employee_create' => withInfo(),
                'products' => function ($q) {
                    $q->with([
                        'product', 'details'
                    ]);
                },
                'foreign_costs'
            ])
            ->first();
        $invoice2 = Invoice2::getDataForShow($result->invoice2_id);
        $result->invoice2 = $invoice2;

        return $result;
    }

    public static function getDataForShow($id)
    {
        $result = self::where('id', $id)
            ->with([
                'buy_contract2',
                'currency',
                'employee_create' => withInfo(),
                'products' => function ($q) {
                    $q->with([
                        'product', 'details'
                    ]);
                },
                'foreign_costs'
            ])
            ->first();
        $invoice2 = Invoice2::getDataForShow($result->invoice2_id);
        $result->invoice2 = $invoice2;
        return $result;
    }

    public static function getDataForImport($id)
    {
        $object = self::where('id', $id)
            ->with([
                'products'
            ])
            ->first();

        $contract_costs = [];
        foreach ($object->contract_ids as $contract_id) {
            $contract = BuyContract2::where('id', $contract_id)->select(['id', 'code'])
                ->with([
                    'costs' => function ($q) {
                        $q->select(['*', 'value as total_value', DB::raw('value - allocated_value as value'), 'id as buy_contract_cost_id']);
                    }
                ])
                ->first();
            $cost = [
                'buy_contract2_id' => $contract_id,
                'contract' => $contract,
                'costs' => $contract->costs
            ];
            array_push($contract_costs, $cost);
        }

        $result = $object->toArray();
        $result['contract_costs'] = $contract_costs;
        return $result;
    }

    public function syncDetails($products)
    {

        CustomDeclarationProductDetail::where('custom_declaration_id', $this->id)->delete();
        CustomDeclarationProduct::where('custom_declaration_id', $this->id)->delete();
        foreach ($products as $p) {
            $root_product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $product = new CustomDeclarationProduct();
            $product->custom_declaration_id = $this->id;
            $product->pi_number = $p['pi_number'] ?? null;
            $product->pi_date = $p['pi_date'] ?? null;
            $product->product_id = $p['product_id'];
            $product->product_name = $root_product->name;
            $product->product_code = $root_product->code;
            $product->model_id = $root_product->model_id;
            $product->model_name = $root_product->model->name;
            $product->unit_id = $unit->id;
            $product->unit_name = $unit->name;
            $product->brand_id = $root_product->brand_id;
            $product->brand_name = $root_product->brand->name;
            $product->all_barcodes = $root_product->all_barcodes;
            $product->unit_coefficient = Product::getUnitCoefficient($p['product_id'], $p['unit_id']);
            $product->qty = $p['qty'];
            $product->price = $p['price'] ?? 0;
            $product->amount = $p['amount'] ?? 0;
            $product->price_exchange = $p['exchanged_price'] ?? 0;
            $product->amount_exchange = $p['amount_exchange'] ?? 0;
            $product->cost_supplier = $p['cost_supplier'] ?? 0;
            $product->cost_foreign = $p['cost_foreign'] ?? 0;
            $product->amount_for_tax_tmp = $p['amount_for_tax_tmp'] ?? 0;
            $product->amount_for_tax = $p['amount_for_tax'] ?? 0;
            $product->import_tax = $p['import_tax'] ?? 0;
            $product->amount_import_tax = $p['amount_import_tax'] ?? 0;
            $product->environment_tax_coefficient = $p['environment_tax_coefficient'] ?? 0;
            $product->need_environment_tax = $p['need_environment_tax'] ?? 0;
            $product->amount_environment_tax = $p['amount_environment_tax'] ?? 0;
            $product->anti_dumping_duty = $p['anti_dumping_duty'] ?? 0;
            $product->amount_anti_dumping_duty = $p['amount_anti_dumping_duty'] ?? 0;
            $product->amount_after_vat = $product->amount_for_tax + $product->amount_import_tax + $product->amount_environment_tax + $product->amount_anti_dumping_duty;
            $product->invoice_promotion2_id = $p['invoice_promotion2_id'] ?? null;
            $product->invoice_product_guarantee_id = $p['invoice_product_guarantee_id'] ?? null;
            $product->invoice_product_discrepancy_id = $p['invoice_product_discrepancy_id'] ?? null;
            $product->invoice_product2_id = $p['invoice_product2_id'] ?? null;
            $product->contract_product2_id = $p['contract_product2_id'] ?? null;

            $product->vat_percent = $p['vat_percent'] ?? 0;
            $product->vat_cost = $p['vat_cost'] ?? 0;
            $product->save();
            foreach ($p['details'] as $d) {
                $detail = new CustomDeclarationProductDetail();
                $detail->custom_declaration_id = $this->id;
                $detail->custom_declaration_product_id = $product->id;
                $detail->invoice_detail2_id = $d['invoice_detail2_id'] ?? null;
                $invoice_detail2 = InvoiceProductDetail2::query()->find($detail->invoice_detail2_id);
                $detail->order_request_detail2_id = $invoice_detail2->contract_detail->order_request_detail2_id ?? null;
                $detail->order_request2_id = $d['order_request2_id'] ?? null;
                $detail->contract_detail2_id = $d['contract_detail2_id'] ?? null;
                $detail->buy_contract2_id = $d['buy_contract2_id'] ?? null;
                $detail->customer_id = $d['customer_id'] ?? null;
                $detail->customer_name = $d['customer_name'] ?? null;
                $detail->qty = $d['qty'] ?? 0;
                $detail->request_note = $d['request_note'] ?? null;
                $detail->date_needed = $d['date_needed'] ?? null;
                $detail->product_id = $product->product_id;
                $detail->unit_id = $product->unit_id;
                $detail->unit_coefficient = $product->unit_coefficient;
                $detail->save();
            }
        }
    }

    public function syncForeignCosts($foreign_costs)
    {
        if ($foreign_costs) {
            CustomDeclarationCost::where('custom_declaration_id', '=', $this->id)->delete();
            foreach ($foreign_costs as $c) {
                $cost = new CustomDeclarationCost();
                $cost->custom_declaration_id = $this->id;
                $cost->cost_id = $c['cost_id'];
                $cost_obj = Cost::where('id', $c['cost_id'])->firstOrFail();
                $cost->name = $cost_obj->name;
                $cost->amount = $c['amount'];
                $cost->amount_exchange = $c['amount_exchange'];
                $cost->currency_id = $c['currency_id'];
                $currency = Currency::query()->find($c['currency_id']);
                $cost->currency_name = $currency->name;
                $cost->exchange_rate = $c['exchange_rate'];
                $cost->supplier_id = $c['supplier_id'];
                $supplier = Supplier::query()->find($c['supplier_id']);
                if ($supplier) {
                    $cost->supplier_code = $supplier->code;
                    $cost->supplier_name = $supplier->fullname;
                }

                if (isset($c['attachment'])) {
                    if (is_object($c['attachment']) && get_class($c['attachment']) == UploadedFile::class) {
                        $s3Client = new CmcS3Helper();
                        $file = $c['attachment'];
                        $result = $s3Client->putFile($file, 'custom_declaration_cost');
                        if ($result) $cost->attachment = $result;
                    } else {
                        $cost->attachment = $c['attachment'];
                    }
                }
                $cost->save();
            }
        }
    }



    public function getContractIdsAttribute()
    {
        $ids = OrderImportRequestProductDetail::where('order_import_request_id', $this->id)->pluck('buy_contract2_id')->toArray();
        return array_unique($ids);
    }

    public function getWarehouseIdsAttribute()
    {
        $ids = OrderImportRequestProductDetail::where('order_import_request_id', $this->id)->pluck('warehouse_id')->toArray();
        return array_unique($ids);
    }

    public static function searchByFilter($request)
    {
        $result = self::query()->with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
            'invoice2',
            'buy_contract2',
        ]);

        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $item) {
            $parent_ids = CustomDeclarationProduct::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('custom_declaration_id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }
        $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();

        if ($request->type == 'all') {
            if (auth()->user()->can('Xem tờ khai hải quan theo tổng công ty')) {
            } else if (auth()->user()->can('Xem tờ khai hải quan theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem tờ khai hải quan theo phòng ban')) {
                $result->whereIn('department_id', $department_ids);
            } else {
                $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
                });
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', self::DANG_TAO)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', self::DANG_TAO);
                });
            });
        } else if ($request->type == 'approve') {
            if (auth()->user()->can('Duyệt tờ khai hải quan')) {
                $result->where('status', 2)->where('company_id', auth()->user()->info->company_id);
            }
        } else {
            $result->where(function($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', auth()->user()->id);
            });
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->invoice2_code)) {
            $result = $result->where('invoice2_code', 'like', '%' . $request->invoice2_code . '%');
        }

        if (!empty($request->numbers)) {
            $result = $result->where('numbers', 'like', '%' . $request->numbers . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->status_cancel)) {
            $result = $result->where('status_cancel', $request->status_cancel);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->productName)) {
            $ids = CustomDeclarationProduct::query()->where('product_name', 'like', "%$request->productName%")->pluck('custom_declaration_id');
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->productCode)) {
            $ids = CustomDeclarationProduct::query()->where('product_code', 'like', "%$request->productCode%")->pluck('custom_declaration_id');
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->contract)) {
            $contract_ids = BuyContract2::where('code', 'like', '%'.$request->contract.'%')->pluck('id')->toArray();
            $result = $result->whereIn('buy_contract2_id', $contract_ids);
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


    public function generateCode()
    {
        $this->code = "TKHQ-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canView()
    {
        if (Auth::user()->can('Kế toán kho') || Auth::user()->can('Kế toán mua hàng')) return true;
        if ($this->canApprove()) return true;
        if (auth()->user()->can('Xem tờ khai khải quan - theo tổng công ty')) return true;
        if (auth()->user()->can('Xem tờ khai khải quan - theo công ty') && auth()->user()->info->company_id == $this->company_id) return true;

        $products = $this->products;
        $_check_buyer = false;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        if ($_check_buyer) return true;
        return false;
    }

    public function canApprove()
    {
        return $this->status == 2 && Auth::user()->can('Duyệt tờ khai hải quan');
    }

    public function send()
    {
        $this->received_time = Carbon::now();
        $this->save();

        foreach (Employee::withPermission('Kế toán mua hàng') as $user) {
            $notification = new Notification();
            $notification->url = route("customDeclaration.show", $this->id, false);
            $notification->content = Auth::user()->fullname . ' vừa gửi tổng hợp chi phí nhập khẩu: <b>' . $this->code . '</b>';
            $notification->status = 0;
            $notification->receiver_id = $user;
            $notification->created_by = Auth::user()->id;
            $notification->save();

            Redis::publish("user_notification_" . $user, messageFromNotification($notification));
        }
    }

    public function canEdit() {
        $products = $this->products;
        $_check_buyer = false;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        return ($this->status == self::KHONG_DUYET || $this->status == self::DANG_TAO || $this->status == self::TACH_TO_KHAI) && $_check_buyer;
    }

    public function canDelete () {
        $_check_buyer = false;
        $products = $this->products;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        return ($this->status == self::KHONG_DUYET || $this->status == self::DANG_TAO || $this->status == self::TACH_TO_KHAI) && ($_check_buyer || $this->created_by == auth()->user()->id);
    }

    public function canCancel () {
        $products = $this->products;
        $_check_buyer = false;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        return $this->status == self::DA_DUYET && $_check_buyer;
    }

    public function canReturnTax () {
        $products = $this->products;
        $_check_buyer = false;
        $assign_histories = AssignHistory::query()
            ->where('company_id', Auth::user()->info->company_id)
            ->where('buy_employee_id', Auth::user()->id)
            ->whereNull('employee_date_to')
            ->get();

        $assign_keys = $assign_histories->mapWithKeys(function ($item) {
            return [$item->brand_id . '-' . $item->manufactures_id => true];
        })->toArray();
        foreach ($products as $product) {
            $product_key = $product->brand_id . '-' . $product->product->manufacture_id;

            if (isset($assign_keys[$product_key])) {
                $_check_buyer = true;
                break;
            }
        }
        return  $this->status == self::HUY && $this->status_cancel == self::CHO_HOAN_THUE && $_check_buyer;
    }

    public static function printListData($data)
    {
        // dd($data);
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
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->date ? Carbon::parse($item->date)->format("d/m/Y") : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->invoice2->code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->buy_contract2_code) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->supplier ? (str_replace('&', ' &amp; ', $item->supplier->code) .' - '. str_replace('&', ' &amp; ', $item->supplier->fullname)) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. str_replace('&', ' &amp; ', $item->employee_create->info->department->code) .' - '.$item->employee_create->fullname .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. Carbon::parse($item->created_at)->format('d/m/Y') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approver ? str_replace('&', ' &amp; ',$item->approver->info->department->code).' - '.$item->approver->fullname : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($item->approved_time ? Carbon::parse($item->approved_time)->format("d/m/Y") : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. ($status ? $status['name'] : '') .'</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Số tờ khai</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày tờ khai</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 150px;"><b>Invoice</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 150px;"><b>Hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 240px;"><b>Nhà cung cấp</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px;"><b>Người tạo</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày tạo</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px;"><b>Người duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Ngày duyệt</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }

    public function printListProductTranslation($data)
    {
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CODE'] = $data->code .' - '. $data->invoice2_code;
        $result['CHI_TIET'] = $this->getProductTranslateTable($data->products);

        return $result;
    }

    public function getProductTranslateTable($data)
    {
        $rows = '';

        $total_tri_gia = 0;
        $total_thue_nk = 0;
        $total_thue_bvmt = 0;
        $total_thue_cbpg = 0;
        $total_vat = 0;
        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->product_name .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->product->customs_name .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->model_name .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->all_barcodes .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->product->hs_code .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. formatCurrency($item->qty) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: left">'. $item->unit_name .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. formatCurrency($item->price, 2) .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($item->amount_for_tax != 0 ? formatCurrency($item->amount_for_tax, 2) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($item->import_tax != 0 ? formatCurrency($item->import_tax) : '').'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($item->amount_import_tax != 0 ? formatCurrency($item->amount_import_tax, 2) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($item->environment_tax_coefficient != 0 ? formatCurrency($item->environment_tax_coefficient) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($item->amount_environment_tax != 0 ? formatCurrency($item->amount_environment_tax, 2) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($item->anti_dumping_duty != 0 ? formatCurrency($item->anti_dumping_duty) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($item->amount_anti_dumping_duty != 0 ? formatCurrency($item->amount_anti_dumping_duty, 2) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">'. ($item->vat_percent != 0 ? formatCurrency($item->vat_percent) : '') .'</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right">'. ($item->vat_cost != 0 ? formatCurrency($item->vat_cost, 2) : '') .'</td>';
            $rows .= '</tr>';

            $total_tri_gia += $item->amount_for_tax;
            $total_thue_nk += $item->amount_import_tax;
            $total_thue_bvmt += $item->amount_environment_tax;
            $total_thue_cbpg += $item->amount_anti_dumping_duty;
            $total_vat += $item->vat_cost;
        }
        $rows .= '<tr>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center" colspan="8"><b>Tổng cộng</b></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($total_tri_gia != 0 ? formatCurrency($total_tri_gia, 2) : '') .'</b></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($total_thue_nk != 0 ? formatCurrency($total_thue_nk, 2) : '') .'</b></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($total_thue_bvmt != 0 ? formatCurrency($total_thue_bvmt, 2) : '') .'</b></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($total_thue_cbpg != 0 ? formatCurrency($total_thue_cbpg, 2) : '') .'</b></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"></td>';
        $rows .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: right"><b>'. ($total_vat != 0 ? formatCurrency($total_vat, 2) : '') .'</b></td>';
        $rows .= '</tr>';

        $table = '<table style="width: 100%; font-size: 12px;">
            <thead>
                <tr>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 240px;"><b>Tên hàng ERP</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 240px;"><b>Tên khai báo hải quan</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Model</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>Code đặt hàng</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px;"><b>HS code</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>Số lượng</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>Đơn vị tính</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Đơn giá</b></td>
                    <td rowspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Trị giá</b></td>
                    <td colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;"><b>Thuế NK</b></td>
                    <td colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;"><b>Thuế BVMT</b></td>
                    <td colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;"><b>Thuế chống bán phá giá</b></td>
                    <td colspan="2" style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black;"><b>VAT</b></td>
                </tr>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>%</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Số tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>Hệ số</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Số tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>%</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Số tiền</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px;"><b>%</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px;"><b>Số tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
    public function canCopy () {
        if (OrderImportRequest::query()->where('invoice2_id', $this->invoice2_id)->first()) {
            return false;
        }
        $invoice2 = Invoice2::query()->find($this->invoice2_id);
        if ($invoice2->status == Invoice2::DA_HUY_TO_KHAI || $invoice2->status == Invoice2::DANG_TAO) {
            return false;
        }
        return ($this->status == self::HUY || $this->status == self::DA_HOAN_THUE) && $this->is_splited == 1 && auth()->user()->id == $this->created_by;
    }

}
