<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Supplier;
use App\Model\Order\RuleInlandBuyContractProduct;
use App\Model\Accounting\Cost;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Employee;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use \Carbon\Carbon;
use \stdClass;

class RuleInlandBuyContract extends BaseModel
{
    protected $table = 'rule_inland_buy_contracts';

    public const HOP_DONG = 1;
    public const PHU_LUC = 2;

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
        return $this->hasMany('App\Model\Order\RuleInlandBuyContractProduct', 'parent_id', 'id');
    }

    public function final_products() {
        return $this->hasMany('App\Model\Order\FinalRuleInlandBuyContractProduct', 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\RuleInlandBuyContract', 'parent_contract_id', 'id');
    }

    public function annexes() {
        return $this->hasMany('App\Model\Order\RuleInlandBuyContract', 'parent_contract_id', 'id');
    }

    public function summaries() {
        return $this->hasMany('App\Model\Order\InlandOrderSummary2', 'rule_inland_buy_contract_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'approver' => withInfo(),
                'employee_create' => withInfo(),
                'products',
                'parent' => function($q) {
                    $q->select(['id', 'code']);
                },
                'supplier',
                'annexes.products'
            ])
            ->first();
        return $result;
    }

    public static function getDataForEdit($id) {
        $result = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'units' => withUnits(),
                    ]);
                },
                'supplier' => function($q) {
                    $q->with([
                        'deputies',
                        'supplier_banks'
                    ]);
                },
                'employee_create' => withInfo(),
            ])
            ->first();
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(),
            'approver'=> withInfo(),
            'parent' => function($q) {
                $q->select(['id', 'code']);
            },
            'summaries' => function($q) {
                $q->select(['id', 'code', 'rule_inland_buy_contract_id']);
            }
        ]);

        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $item) {
            $parent_ids = RuleInlandBuyContractProduct::where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id)->pluck('parent_id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }

        $permissions = [
            'is_all_company' => 'Xem hợp đồng nguyên tắc mua hàng theo tổng công ty',
            'is_company' => 'Xem hợp đồng nguyên tắc mua hàng theo công ty',
            'is_department' => 'Xem hợp đồng nguyên tắc mua hàng theo phòng ban',
            'is_part' => 'Xem hợp đồng nguyên tắc mua hàng theo bộ phận',
        ];

        $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();
        if ($request->type == 'all') {
            if (Auth::user()->can($permissions['is_all_company'])) {
            } else if (Auth::user()->can($permissions['is_company'])) {
                $result = $result->where('company_id', Auth::user()->info->company_id);
            } else if (Auth::user()->can($permissions['is_department'])) {
                $result = $result->whereIn('department_id', $department_ids);
            } else if (Auth::user()->can($permissions['is_part'])) {
                $part_ids = EmployeeManagePart::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('part_id')->toArray();
                $result = $result->whereIn('part_id', $part_ids);
            } else {
                $result = $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
                });
            }
            $result->where(function ($sql) {
                $sql->where('status', '!=', 3)->orWhere(function ($sql2) {
                    $sql2->where('status', 3)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'approve' && Auth::user()->can('Duyệt hợp đồng mua hàng trong nước')) {
            $result = $result->where('status', '=', 2)->where('company_id', Auth::user()->info->company_id);
        } else if ($request->type == 'use') {
            $result = $result->where('status', 1)->where('type', self::HOP_DONG);
        } else {
            $result = $result->where(function($sql) {
                $sql->where('created_by', Auth::user()->id);
            });
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if ($request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (!empty($request->approver)) {
            $result = $result->where('approver_id', $request->approver);
        }

        if (!empty($request->summary)) {
            $ids = InlandOrderSummary2::where('code', 'like', '%'.$request->summary.'%')
                ->where('type', InlandOrderSummary2::HDNT)
                ->pluck('rule_inland_buy_contract_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->product)) {
            $ids = RuleInlandBuyContractProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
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

    public function generateCode() {
        if ($this->type == self::HOP_DONG) $this->code = "HDNTDHTN-".generateCode(5, $this->id);
        else if ($this->type == self::PHU_LUC) $this->code = $this->parent->code."-PL".generateCode(3, count($this->parent->annexes));
        $this->save();
    }

    public function canEdit() {
        return $this->type == self::HOP_DONG && $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canAnnexEdit() {
        return $this->type == self::PHU_LUC && $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canDeleteFile() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canAnnex() {
        foreach($this->annexes as $a) {
            if ($a->status != 1) return false;
        }
        return $this->type == self::HOP_DONG && $this->status == 1 && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        $permissions = [
            'is_all_company' => 'Xem hợp đồng nguyên tắc mua hàng theo tổng công ty',
            'is_company' => 'Xem hợp đồng nguyên tắc mua hàng theo công ty',
            'is_department' => 'Xem hợp đồng nguyên tắc mua hàng theo phòng ban',
            'is_part' => 'Xem hợp đồng nguyên tắc mua hàng theo bộ phận',
        ];
        if ($this->created_by == Auth::user()->id) return true;
        if ((Auth::user()->can('Duyệt hợp đồng mua hàng trong nước') || Auth::user()->can($permissions['is_all_company']) || Auth::user()->can($permissions['is_company']) || Auth::user()->can($permissions['is_department']) || Auth::user()->can($permissions['is_part'])) && $this->status != 3) return true;
        return false;
    }

    public function canApprove() {
        return Auth::user()->can('Duyệt hợp đồng mua hàng trong nước') && $this->status == 2;
    }

    public function canPurchaseInvoice() {
        return $this->status == 1;
    }

    public function send() {
        $notifications = [];
        $type = $this->type == self::HOP_DONG ? 'hợp đồng nguyên tắc đặt hàng' : 'phụ lục hợp đồng nguyên tắc đặt hàng';
        foreach(Employee::withPermission('Duyệt hợp đồng mua hàng trong nước') as $user) {
            $notification = [
                'url' => route("ruleInlandBuyContract.show", $this->id, false),
                'content' => Auth::user()->fullname." đã gửi $type <b>".$this->code."</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => $this->created_by,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("ruleInlandBuyContract.show", $this->id, false),
            'content' => Auth::user()->fullname." đã gửi $type <b>".$this->code."</b>",
            'sender_name' => $this->employee_create->fullname,
            'sender_avatar' => $this->employee_create->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("hop_dong_dat_hang", json_encode($message));
    }

    public function syncDetails($products) {
        $json = new stdClass();
        $json->success = true;
        RuleInlandBuyContractProduct::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            $product = new RuleInlandBuyContractProduct();
            $request_product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            $product->product_id = $p['product_id'];
            $product->product_name = $request_product->name;
            $product->model_id = $request_product->model_id;
            $product->model_name = $request_product->model->name;
            $product->unit_id = $p['unit_id'];
            $product->unit_name = $unit->name;
            $product->brand_id = $request_product->brand_id;
            $product->brand_name = $request_product->brand->name;
            $product->manufacture_id = $request_product->manufacture_id;
            $product->manufacture_name = $request_product->manufacture->name;
            $product->origin_id = $request_product->origin_id;
            $product->origin_name = $request_product->origin->name;
            $product->code = $request_product->code;
            $product->supplier_price = $p['supplier_price'];
            $product->price_after_discount = $p['price_after_discount'];
            $product->note = isset($p['note']) ? $p['note'] : null;
            $product->discount_percent = isset($p['discount_percent']) ? $p['discount_percent'] : null;
            $product->note = isset($p['note']) ? $p['note'] : null;
            $product->parent_id = $this->id;
            $product->save();
        }
        return $json;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['SO_HOP_DONG'] = $this->code;
        $result['NHA_CUNG_CAP'] = $this->supplier_name;
        $result['DIA_CHI_NCC'] = $this->supplier_address;
        $result['DIEN_THOAI_NCC'] = $this->supplier_mobile;
        $result['FAX_NCC'] = $this->supplier_fax;
        $result['DAI_DIEN_NCC'] = $this->supplier_type == Supplier::CA_NHAN ? $this->supplier_name : $this->deputy_name;
        $result['CHUC_VU_DAI_DIEN_NCC'] = $this->supplier_type == Supplier::CA_NHAN ? '' : $this->deputy_role;
        $result['MST_NCC'] = $this->supplier_tax_code;
        $result['STK_NCC'] = $this->account_number;
        $result['NGAN_HANG_NCC'] = $this->supplier_type == Supplier::NUOC_NGOAI ? $this->bank_name." - ".$this->bank_branch : $this->bank_name;
        $result['TEN_TK_NCC'] = $this->account_name;
        $result['TEN_CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['DIEN_THOAI_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['DAI_DIEN_CONG_TY'] = $this->approver->fullname;
        $result['CHUC_VU_DAI_DIEN_CONG_TY'] = $this->approver_role;
        $result['CHI_TIET_HOP_DONG'] = $this->product_table;
        $result['MST_CONG_TY'] = $this->employee_create->info->company->tax_code;
        $result['SDT_CONG_TY'] = $this->employee_create->info->company->phone;
        $result['STK_CONG_TY'] = $this->company_account_number;
        $result['NGAN_HANG_CONG_TY'] = $this->company_bank_name." - ".$this->company_bank_branch;
        $result['TEN_TK_CONG_TY'] = $this->company_account_name;
        $result['GIA_TRI_HOP_DONG'] = formatCurrency($this->payed_cost);
        $result['THANH_TOAN'] = $this->payment_print;
        $result['BANG_CHU'] = ucfirst(convertNumberToWords($this->payed_cost));
        $result['NGAY'] = date('d/m/Y');
        $result['CHI_TIET_JX'] = $this->product_table_jx;
        $result['CHI_TIET_CALTEX'] = $this->product_table_caltex;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            if (!$product->need_contract) continue;
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->model_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty)." ".($product->unit_name).'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->brand_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->manufacture_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->supplier_price).'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->qty * $product->supplier_price).'</td>';
            $data = $data.'</tr>';
        }
        $summary = '<tr>
            <td colspan="7" style="text-align: center"><b>Tổng chưa thuế</b></td>
            <td style="text-align: right">'.formatCurrency($this->total_cost).'</td>
        </tr>';
        if ($this->vat_cost > 0) {
            $summary .= '<tr>
                <td colspan="7" style="text-align: center"><b>VAT</b></td>
                <td style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
            </tr>
            <tr>
                <td colspan="7" style="text-align: center"><b>Tổng có thuế</b></td>
                <td style="text-align: right">'.formatCurrency($this->payed_cost).'</td>
            </tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Hãng sản xuất</b></td>
                    <td style="text-align: center"><b>Đơn giá</b></td>
                    <td style="text-align: center"><b>Thành tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.$summary.
            '</tbody>
        </table>';
        return $result;
    }

    public function approve() {
        $type = $this->type == self::HOP_DONG ? 'hợp đồng' : 'phụ lục hợp đồng';
        $notification = new Notification();
        $notification->url = route("ruleInlandBuyContract.show", $this->id, false);
        if ($this->status == 1) {
            $notification->content = Auth::user()->fullname." đã duyệt $type đặt hàng <b>".$this->code."</b>";
        } else {
            $notification->content = Auth::user()->fullname." không duyệt $type đặt hàng <b>".$this->code."</b>";
        }
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
        if ($this->type == self::HOP_DONG) {
            FinalRuleInlandBuyContractProduct::where('parent_id', $this->id)->delete();
            foreach($this->products as $p) {
                $product = new FinalRuleInlandBuyContractProduct();
                $product->product_id = $p->product_id;
                $product->product_name = $p->product_name;
                $product->model_id = $p->model_id;
                $product->model_name = $p->model_name;
                $product->unit_id = $p->unit_id;
                $product->unit_name = $p->unit_name;
                $product->brand_id = $p->brand_id;
                $product->brand_name = $p->brand_name;
                $product->manufacture_id = $p->manufacture_id;
                $product->manufacture_name = $p->manufacture_name;
                $product->origin_id = $p->origin_id;
                $product->origin_name = $p->origin_name;
                $product->code = $p->code;
                $product->supplier_price = $p->supplier_price;
                $product->note = $p->note;
                $product->parent_id = $this->id;
                $product->save();
            }
        } else {
            foreach($this->products as $p) {
                $exist = FinalRuleInlandBuyContractProduct::where('parent_id', $this->parent_contract_id)
                    ->where('product_id', $p->product_id)
                    ->where('unit_id', $p->unit_id)
                    ->first();
                if (!$exist) {
                    $product = new FinalRuleInlandBuyContractProduct();
                    $product->product_id = $p->product_id;
                    $product->product_name = $p->product_name;
                    $product->model_id = $p->model_id;
                    $product->model_name = $p->model_name;
                    $product->unit_id = $p->unit_id;
                    $product->unit_name = $p->unit_name;
                    $product->brand_id = $p->brand_id;
                    $product->brand_name = $p->brand_name;
                    $product->manufacture_id = $p->manufacture_id;
                    $product->manufacture_name = $p->manufacture_name;
                    $product->origin_id = $p->origin_id;
                    $product->origin_name = $p->origin_name;
                    $product->code = $p->code;
                    $product->supplier_price = $p->supplier_price;
                    $product->note = $p->note;
                    $product->parent_id = $this->parent_contract_id;
                    $product->save();
                } else {
                    $exist->supplier_price = $p->supplier_price;
                    $exist->save();
                }
            }
        }
    }
}
