<?php

namespace App\Model\Sale;

use App\BaseModel;
use Auth;
use App\Model\Common\Notification;
use App\Model\Common\EmployeeInfo;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use \Carbon\Carbon;

class ServiceContractAnnex extends BaseModel
{
    protected $table = 'service_contract_annexes';

	public CONST DA_DUYET = 1;
    public CONST CHO_DUYET = 2;
    public CONST DANG_TAO = 3;

    public CONST STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
    ];

	public function products () {
        return $this->hasMany(ServiceContractAnnexProduct::class, 'parent_id','id');
    }

    public function items () {
        return $this->hasMany(ServiceContractAnnexItem::class, 'parent_id', 'id');
    }

	public function service_contract () {
        return $this->belongsTo(ServiceContract::class, 'service_contract_id','id');
    }

	public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function costs() {
        return $this->hasMany(ServiceContractAnnexCost::class, 'parent_id', 'id')->where('type', 1);
    }

    public function revenue_costs() {
        return $this->hasMany(ServiceContractAnnexCost::class, 'parent_id', 'id')->where('type', 2);
    }

    public function all_costs() {
        return $this->hasMany(ServiceContractAnnexCost::class, 'parent_id', 'id');
    }

	public function canEdit() {
		return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
	}

	public function canDelete() {
		return $this->status == self::DANG_TAO && Auth::user()->id == $this->created_by;
	}

	public function canView() {
        if ($this->status != 3 && $this->approver_id == Auth::user()->id) return true;
        return $this->service_contract->canView();
    }

	public function canApprove() {
		return $this->status == self::CHO_DUYET && Auth::user()->id == $this->approver_id;
	}

	public function send() {
		$notification = new Notification();
		$notification->url = route("ServiceContractAnnex.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' vừa gửi phụ lục hợp đồng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->approver_id;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}

	public function approve($comment) {
		$this->status = self::DA_DUYET;
		$this->approved_time = Carbon::now();
		$this->comment = $comment;
		$this->contract_value_before_annex = $this->service_contract->final_value;
		$this->contract_value_after_annex = $this->contract_value_before_annex - $this->total_decrease_after_vat;
		$this->save();

        $contract = $this->service_contract;
        $contract->delivery_after_annex_discount = $this->delivery_after_annex_discount;
        $contract->save();

		foreach($this->products as $p) {
			$contract_product = $p->contract_product;
			$contract_product->qty -= $p->qty;
			$contract_product->save();
		}

        foreach($this->items as $s) {
            $contract_item = $s->contract_item;
            $contract_item->qty -= $s->qty;
            $contract_item->save();
        }

        foreach($this->revenue_costs as $r) {
            $contract_cost = $r->contract_cost;
            $contract_cost->is_decrease = 1;
            $contract_cost->save();
        }

        foreach($this->costs as $c) {
            $contract_cost = $c->contract_cost;
            $contract_cost->is_decrease = 1;
            $contract_cost->save();
        }

		$notification = new Notification();
		$notification->url = route("ServiceContractAnnex.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' vừa duyệt phụ lục hợp đồng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->created_by;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}

	public function reject($comment) {
		$this->status = self::DANG_TAO;
		$this->comment = $comment;
		$this->save();

		$notification = new Notification();
		$notification->url = route("ServiceContractAnnex.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' không duyệt phụ lục hợp đồng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->created_by;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}

	public static function getDataForEdit($id) {
		$object = self::where('id', $id)
			->with([
				'service_contract' => function($q) {
					$q->with([
						'products', 'items.service_level.level'
					]);
				},
				'products',
				'approver' => function($q) {
                    $q->with(['info' => function($query) {
                        $query->select(['fullname', 'id']);
                    }])
                    ->with(['roles' => function($query) {
                        $query->select(['id', 'display_name']);
                    }]);
                },
                'items',
                'costs',
                'revenue_costs'
			])
			->first();
		$object->service_contract->final_value = $object->service_contract->final_value;
		$object->contract = $object->service_contract;
		return $object;
	}

	public static function getDataForShow($id) {
		$object = self::where('id', $id)
			->with([
				'service_contract' => function($q) {
					$q->with([
						'products', 'items.service_level.level'
					]);
				},
				'products',
                'items',
                'costs',
                'revenue_costs'
			])
			->first();
		if ($object->status != self::DA_DUYET) $object->contract_value_before_annex = $object->service_contract->final_value;
		$object->contract_value_after_annex = $object->contract_value_before_annex - $object->total_decrease_after_vat;
        $object->contract = $object->service_contract;
		return $object;
	}

    public function syncCosts($costs, $is_service_attachment = false)
    {
        $query = ServiceContractAnnexCost::query()->where('parent_id', $this->id);
        if ($is_service_attachment) {
            $query->where('type', 2);
        } else {
            $query->where('type', 1);
        }
        $query->delete();
        if ($costs) {
            foreach ($costs as $cost) {
                $c = new ServiceContractAnnexCost();
                $c->parent_id = $this->id;
                $c->service_contract_cost_id = $cost['service_contract_cost_id'];
                $c->contract_price = $c->contract_cost->total_price;
                $c->cost_id = $c->contract_cost->cost_id;
                $c->name = $c->contract_cost->name;
                $c->type = $is_service_attachment ? 2 : 1;
                $c->save();
            }
        }
    }

	public function syncProducts($products) {
		ServiceContractAnnexProduct::where('parent_id', $this->id)->delete();
		if ($products) {
			foreach ($products as $product) {
				$p = new ServiceContractAnnexProduct;
				$p->parent_id = $this->id;
				$p->service_contract_item_product_id = $product['service_contract_item_product_id'];
				$p->qty = $product['qty'];
				$p->note = setDefault($p, 'note');
				$p->price = $p->contract_product->price ?? 0;
				$p->total_decrease = $p->price * $p->qty;
				$p->product_id = $p->contract_product->product_id;
				$p->product_name = $p->contract_product->product_name;
				$p->code = $p->contract_product->code;
				$p->contract_qty = $p->contract_product->qty;
				$p->save();
			}
		}
	}

    public function syncServices($items) {
        ServiceContractAnnexItem::where('parent_id', $this->id)->delete();
        if ($items) {
            foreach ($items as $item) {
                $p = new ServiceContractAnnexItem;
                $p->parent_id = $this->id;
                $p->service_contract_item_id = $item['service_contract_item_id'];
                $p->qty = $item['qty'];
                $p->note = setDefault($p, 'note');
                $p->price = $p->contract_item ? ($p->contract_item->price - $p->contract_item->value_discount) : 0;
                $p->total_decrease = $p->price * $p->qty;
                $p->service_id = $p->contract_item->service_id;
                $p->service_name = $p->contract_item->service_name;
                $p->service_code = $p->contract_item->service_code;
                $p->contract_qty = $p->contract_item->qty;
                $p->save();
            }
        }
    }

	public function removeFromDB() {
		ServiceContractAnnexProduct::where('parent_id', $this->id)->delete();
		$this->delete();
	}

	public static function searchByFilter($request) {
        $result = self::from('service_contract_annexes as ca')
		->with([
            'service_contract' => function($q) {
				$q->select(['id', 'code', 'type', 'customer_name', 'customer_id']);
			},
            'service_contract.customer',
            'employee_create'=> withInfo(),
            'approver' => withInfo(),
        ])
		->leftJoin('service_contracts as c', 'ca.service_contract_id', '=', 'c.id')
		->select(['ca.*']);

		if ($request->type == 'approve') {
            $result = $result->where('ca.status', '!=', 3)->where('ca.approver_id', Auth::user()->id);
        } else if ($request->type == 'approved') {
            $result = $result->where('ca.status', 1)->where('ca.approver_id', Auth::user()->id);
        }  else if ($request->type == 'waiting') {
            $result = $result->where('ca.status', 2)->where('ca.approver_id', Auth::user()->id);
        } else if ($request->type == 'department') {
            if (Auth::user()->isRole('Trưởng phòng'))
                $result = $result->whereIn('ca.created_by', Auth::user()->department_members)->where('ca.status', '!=', self::DANG_TAO);
        } else if ($request->type == 'all') {
            if (Auth::user()->can('Xem tất cả hợp đồng')) {
                if (!empty($request->company)) {
                    $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                        ->where('company_id', $request->company)
                        ->select(['e.id'])
                        ->pluck('id')
                        ->toArray();
                    $result = $result->whereIn('ca.created_by', $employees);
                }
            } else if (Auth::user()->can('Xem hợp đồng công ty')) {
                $result = $result->whereIn('ca.created_by', Auth::user()->company_members);
            } else if (Auth::user()->can('Xem hợp đồng phòng')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->whereIn('department_id', $department_ids)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('ca.created_by', $employee_ids);
            } else if (Auth::user()->can('Xem hợp đồng bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id', Auth::user()->id)->pluck('part_id')->toArray();
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->whereIn('part_id', $part_ids)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('ca.created_by', $employee_ids);
            } else $result = $result->where('ca.created_by', Auth::user()->id);
            $result->where('ca.status', '!=', 3)->where('ca.created_by', '!=', config('admin'));
            if (!empty($request->department)) {
                $employee_ids = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                    ->where('department_id', $request->department)
                    ->select(['e.id'])
                    ->pluck('id')
                    ->toArray();
                $result = $result->whereIn('ca.created_by', $employee_ids);
            }
        } else $result = $result->where('ca.created_by', Auth::user()->id);

        if (!empty($request->service_contract)) {
            $result = $result->where('c.code', 'like', '%'.$request->service_contract.'%');
        }

        if (!empty($request->startDate)) {
            $result = $result->where('ca.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('ca.created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->product)) {
            $ids = ServiceContractAnnexProduct::where('product_name', 'like', '%'.$request->product.'%')
				->orWhere('code', 'like', '%'.$request->product.'%')
				->pluck('parent_id')->toArray();
            $result = $result->whereIn('ca.id', array_unique($ids));
        }

        if (!empty($request->code)) {
            $result = $result->where('ca.code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->customer_id)) {
            $result = $result->where('c.customer_id', $request->customer_id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('ca.created_by', $request->created_by);
        }

		if (!empty($request->approver_id)) {
            $result = $result->where('ca.approver_id', $request->approver_id);
        }

        if (!empty($request->status)) {
            $result = $result->where('ca.status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('ca.created_at', 'DESC');
        }

        return $result;
    }

	public function getPrintDataAttribute() {
		$result = $this->contract->print_data;
		$result['SO_PHU_LUC'] = $this->code;
		$result['CHI_TIET_PHU_LUC'] = $this->product_table;
		$result['NGUOI_DAI_DIEN_CONG_TY'] = mb_strtoupper($this->approver->fullname, "UTF-8");
        $result['CHUC_VU_NGUOI_DAI_DIEN_CONG_TY'] = $this->approver_role;
		return $result;
	}

	public function getPrintTemplateAttribute() {
        $template = fillReport($this->template, $this->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

	public function getProductTableAttribute($value)
    {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td>'.($index + 1).'</td>';
            $data = $data.'<td>'.
                '<p>'.$product->contract_product->product_name.'</p>'.
                '<p>Model: '.$product->contract_product->model_name.'</p>'.
                '<p>Thương hiệu: '.$product->contract_product->brand_name.'</p>'.
                '<p>Xuất xứ: '.$product->contract_product->origin_name.'</p>'.
            '</td>';
            $data = $data.'<td>'.formatCurrency($product->qty)." ".$product->contract_product->unit_name.'</td>';
            $data = $data.'<td>'.formatCurrency($product->price).'</td>';
            $data = $data.'<td style="text-align: right">'.formatCurrency($product->qty * $product->price).'</td>';
            $data = $data.'</tr>';
        }
        $footer = '';

		$contract_value_before_annex = $this->status == self::DA_DUYET ? $this->contract_value_before_annex : $this->contract->final_value;
		$contract_value_after_annex = $this->status == self::DA_DUYET ? $this->contract_value_after_annex : $this->contract->final_value - $this->total_decrease_after_vat;

		$footer = $footer.'<tr>
			<td colspan="3" style="text-align: center"><b>Giá trị trước điều chỉnh</b></td>
			<td colspan="2" style="text-align: right">'.formatCurrency($contract_value_before_annex).'</td>
		</tr>';
		$footer = $footer.'<tr>
			<td colspan="3" style="text-align: center"><b>Tổng điều chỉnh giảm</b></td>
			<td colspan="2" style="text-align: right">'.formatCurrency($this->total_decrease).'</td>
		</tr>';
		$footer = $footer.'<tr>
			<td colspan="3" style="text-align: center"><b>Thuế VAT ('.formatCurrency($this->vat_percent).'%)</b></td>
			<td colspan="2" style="text-align: right">'.formatCurrency($this->vat_cost).'</td>
		</tr>';
		$footer = $footer.'<tr>
			<td colspan="3" style="text-align: center"><b>Tổng điều chỉnh giảm sau VAT</b></td>
			<td colspan="2" style="text-align: right">'.formatCurrency($this->total_decrease_after_vat).'</td>
		</tr>';
		$footer = $footer.'<tr>
			<td colspan="3" style="text-align: center"><b>Giá trị sau điều chỉnh</b></td>
			<td colspan="2" style="text-align: right">'.formatCurrency($contract_value_after_annex).'</td>
		</tr>';
        $footer = $footer.'<tr>
            <td colspan="5" style="text-align: center">
                <i><b>Bằng chữ: </b>'.ucfirst(convertNumberToWords($contract_value_after_annex)).' đồng</i>
            </tr>';
        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center"><b>No</b></td>
                <td style="text-align: center"><b>Tên sản phẩm</b></td>
                <td style="text-align: center"><b>SL</b></td>
                <td style="text-align: center"><b>Đơn giá (VNĐ)</b></td>
                <td style="text-align: center"><b>Thành tiền (VNĐ)</b></td>
            </tr>'
            .$data.$footer.
            '</tbody>
        </table>';
        return $result;
    }
}
