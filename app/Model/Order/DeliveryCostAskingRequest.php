<?php

namespace App\Model\Order;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use \Carbon\Carbon;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Constant;

class DeliveryCostAskingRequest extends BaseModel
{

	public const DA_DUYET = 1;
	public const CHO_DUYET = 2;
	public const DANG_TAO = 3;
	public const KHONG_DUYET = 4;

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
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ]
    ];

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
        });
    }

    public function customers() {
        return $this->hasMany('App\Model\Order\DeliveryCostAskingRequestCustomer', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

	public function manufacture() {
        return $this->belongsTo('App\Model\Product\Manufacture', 'manufacture_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
				'customers' => function($q) {
					$q->with([
						'products' => function($q) {
							$q->with([
								'product' => function($query) {
									$query->with([
										'brand', 'model'
									]);
								},
								'units' => withUnits()
							]);
						},
						'customer' => function($q) {
							$q->select(['id', 'code', 'fullname']);
						}
					]);
				}
            ])
            ->first();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
				'customers' => function($q) {
					$q->with([
						'products' => function($q) {
							$q->with([
								'product' => function($query) {
									$query->with(['brand', 'model']);
								},
								'unit'
							]);
						},
						'customer' => function($q) {
							$q->select(['id', 'code', 'fullname']);
						}
					]);
				}
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
            'approver'=> withInfo(true),
			'manufacture'
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Mua hàng')) {
            $result = $result->where('status', '!=', self::DANG_TAO);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

		if (!empty($request->manufacture_id)) {
            $result = $result->where('manufacture_id', $request->manufacture_id);
        }

		if (!empty($request->product)) {
            $product_ids = Product::where('name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('id')->toArray();
			$ids = DeliveryCostAskingRequestCustomerProduct::whereIn('product_id', $product_ids)
				->pluck('delivery_cost_asking_request_id')
				->toArray();
            $result = $result->whereIn('id', $ids);
        }

		if (!empty($request->customer_id)) {
			$ids = DeliveryCostAskingRequestCustomer::where('customer_id', $request->customer_id)
				->pluck('parent_id')
				->toArray();
            $result = $result->whereIn('id', $ids);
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

    public function syncCustomers($list) {
        DeliveryCostAskingRequestCustomerProduct::where('delivery_cost_asking_request_id', $this->id)->delete();
		DeliveryCostAskingRequestCustomer::where('parent_id', $this->id)->delete();
        foreach ($list as $l) {
            $item = new DeliveryCostAskingRequestCustomer();
            $item->customer_id = $l['customer_id'];
            $item->shipping_method = $l['shipping_method'];
            $item->parent_id = $this->id;
            $item->save();

			$item->syncProducts($l['products']);
        }
    }

	public function syncReplyCustomers($list) {
        foreach ($list as $l) {
            $item = DeliveryCostAskingRequestCustomer::where('parent_id', $this->id)
				->where('customer_id', $l['customer_id'])
				->first();
			$item->cost = setDefault($l, 'cost');
			$item->save();
        }
    }

	public function removeFromDB() {
        DeliveryCostAskingRequestCustomerProduct::where('delivery_cost_asking_request_id', $this->id)->delete();
		DeliveryCostAskingRequestCustomer::where('parent_id', $this->id)->delete();
		$this->delete();
    }

    public function generateCode() {
        $this->code = "PYCHGVC-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != self::DANG_TAO && Auth::user()->can('Mua hàng')) return true;
        return false;
    }

    public function canReply() {
        if (!$this->approver_id) return $this->status == self::CHO_DUYET && Auth::user()->can('Mua hàng');
		return $this->status == self::CHO_DUYET && $this->approver_id == Auth::user()->id;
    }

    public function canEdit() {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && $this->created_by == Auth::user()->id;
    }

	public function send() {
		$this->received_time = Carbon::now();
		$this->save();
		Notification::sendNotifyWithPermission("Mua hàng", route('DeliveryCostAskingRequest.show', $this->id, false), Auth::user()->fullname." vừa gửi yêu cầu hỏi giá <b>".$this->code."</b>");
    }

    public function reply($request) {
		$this->status = $request->status;
		if ($this->status == self::DA_DUYET) $this->approver_id = Auth::user()->id;
		if ($this->status == self::DA_DUYET) $this->approved_time = Carbon::now();
        $this->comment = $request->comment;
        $this->save();

		$this->syncReplyCustomers($request->customers);

		if ($this->status == self::DA_DUYET) Notification::sendNotify($this->created_by, route('DeliveryCostAskingRequest.show', $this->id, false), Auth::user()->fullname." vừa trả lời yêu cầu hỏi giá vận chuyển <b>".$this->code."</b>");
		if ($this->status == self::KHONG_DUYET) Notification::sendNotify($this->created_by, route('DeliveryCostAskingRequest.show', $this->id, false), Auth::user()->fullname." vừa không duyệt yêu cầu hỏi giá vận chuyển <b>".$this->code."</b>");
    }

	public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::YC_HOI_GIA_VC)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
        return $template;
    }

	public function getPrintDataAttribute() {
        $result = [];
        $result['SO_PHIEU'] = $this->code;
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
		$result['NGAY'] = Carbon::parse($this->created_at)->format('d');
		$result['THANG'] = Carbon::parse($this->created_at)->format('m');
		$result['NAM'] = Carbon::parse($this->created_at)->format('Y');
 		$result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format('d/m/Y');
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['PHONG_BAN'] = $this->employee_create->info->department->name;
        $result['GHI_CHU'] = $this->note;
        $result['GHI_CHU_DUYET'] = $this->comment;
        $result['NGUOI_DUYET'] = $this->approver ? $this->approver->fullname : '';
		$result['NGAY_DUYET'] = $this->approved_time ? Carbon::parse($this->approved_time)->format('d/m/Y') : '';
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        foreach($this->customers as $ic => $customer) {
			foreach($customer->products as $ip => $product) {
				$data = $data.'<tr>';
				if ($ip == 0) {
					$data = $data.'<td rowspan="'.$customer->rowspan.'" style="text-align: center">'.($ic + 1).'</td>';
					$data = $data.'<td rowspan="'.$customer->rowspan.'">'.$customer->customer->fullname.'</td>';
				}
				$data = $data.'<td>'.$product->product->name.'</td>';
				$data = $data.'<td>'.$product->product->code.'</td>';
				// $data = $data.'<td>'.$product->product->model->name.'</td>';
				// $data = $data.'<td>'.$product->unit->name.'</td>';
				// $data = $data.'<td style="text-align: center">'.formatCurrency($product->product->weight).'</td>';
				// $data = $data.'<td style="text-align: center">'.formatCurrency($product->product->size).'</td>';
				$data = $data.'<td style="text-align: center">'.formatCurrency($product->qty).'</td>';
				if ($ip == 0) {
					$data = $data.'<td rowspan="'.$customer->rowspan.'">'.(Constant::SHIPPING_METHODS[$customer->shipping_method]).'</td>';
					$data = $data.'<td rowspan="'.$customer->rowspan.'" style="text-align: right">'.formatCurrency($customer->cost).'</td>';
				}
				$data = $data.'</tr>';
			}
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Khách hàng</b></td>
					<td style="text-align: center"><b>Tên hàng</b></td>
					<td style="text-align: center"><b>Mã hàng</b></td>
					<td style="text-align: center"><b>SL</b></td>
					<td style="text-align: center"><b>Phương thức giao hàng</b></td>
					<td style="text-align: center"><b>Chi phí vận chuyển</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
