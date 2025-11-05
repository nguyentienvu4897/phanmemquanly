<?php

namespace App\Model\Order;
use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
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
use App\Model\Product\ProductUnit;

class PriceCalculateRequest extends BaseModel
{
    protected $table = 'price_calculate_requests';

	public const DA_DUYET = 1;
	public const CHO_DUYET = 2;
	public const DANG_TAO = 3;
	public const DA_TINH_GIA = 4;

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
            'id' => self::DA_TINH_GIA,
            'name' => 'Đã tính giá',
            'type' => 'success'
        ],
    ];

    public function products() {
        return $this->hasMany('App\Model\Order\PriceCalculateRequestProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

	public function price_asking_request() {
        return $this->belongsTo(PriceAskingRequest::class, 'price_asking_request_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
				'price_asking_request',
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with(['brand', 'model']);
                        },
						'costs'
                    ]);
                },
            ])
            ->first();
        return $object;
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
				'price_asking_request',
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with(['brand', 'model']);
                        },
						'costs'
                    ]);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
    }

	public static function getDataForPriceCalculate($id) {
        $object = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with([
								'model', 'order_code'
							]);
                        },
						'costs'
                    ])->where('chosen', true);
                },
            ])
            ->first();
		foreach ($object->products as $p) {
			$product_unit = ProductUnit::where('product_id', $p->product_id)
				->where('unit_id', $p->unit_id)
				->with([
					'prices' => function($q1) {
						$q1->with([
							'expected_prices' => function($q2) {
								$q2->where('effect_date', '>', date('Y-m-d'));
							}
						]);
					}
				])
				->first();
			$p->prices = $product_unit->prices;
		}
		return $object;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
            'approver'=> withInfo(true),
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Kế toán mua hàng')) {
            $result = $result->where('status', '!=', self::DANG_TAO);
        } else if ($request->type == 'calculate') {
            $result = $result->where('status', self::CHO_DUYET);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

		if (!empty($request->price_asking_request)) {
			$req_ids = PriceAskingRequest::where('code', 'like', '%'.$request->price_asking_request.'%')->pluck('id')->toArray();
            $result = $result->whereIn('price_asking_request_id', $req_ids);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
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

        if (!empty($request->product)) {
            $ids = PriceCalculateRequestProduct::where('product_name', 'like', '%'.$request->product.'%')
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

    public function syncProducts($products) {
		PriceCalculateRequestProductCost::where('price_calculate_request_id', $this->id)->delete();
        PriceCalculateRequestProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $item = new PriceCalculateRequestProduct();
            $item->product_id = $p['product_id'];
            $item->product_name = $product->name;
            $item->unit_id = $unit->id;
            $item->unit_name = $unit->name;
            $item->code = $product->code;
            $item->parent_id = $this->id;
			$item->supplier_price = setDefault($p, 'supplier_price');
			$item->chosen = setDefault($p, 'chosen') == 'true';
            $item->save();

			$item->syncCosts(setDefault($p, 'costs'));
        }
    }

	public function removeFromDB() {
		PriceCalculateRequestProductCost::where('price_calculate_request_id', $this->id)->delete();
        PriceCalculateRequestProduct::where('parent_id', $this->id)->delete();
		$this->delete();
    }

    public function generateCode() {
        $this->code = "PYCTG-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != self::DANG_TAO && Auth::user()->can('Kế toán mua hàng')) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == self::CHO_DUYET && Auth::user()->can('Kế toán mua hàng');
    }

	public function canReject() {
        return $this->status == self::CHO_DUYET && Auth::user()->can('Kế toán mua hàng');
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return $this->status == self::DANG_TAO && $this->created_by == Auth::user()->id;
    }

	public function send() {
		Notification::sendNotifyWithPermission("Kế toán mua hàng", route('PriceCalculateRequest.show', $this->id, false), Auth::user()->fullname." vừa gửi yêu cầu tính giá <b>".$this->code."</b>");
    }

    public function approve() {
		$this->status = self::DA_DUYET;
		$this->approver_id = Auth::user()->id;
		$this->approved_time = Carbon::now();
        $this->save();

		Notification::sendNotify($this->created_by, route('PriceCalculateRequest.show', $this->id, false), Auth::user()->fullname." vừa duyệt yêu cầu tính giá <b>".$this->code."</b>");
    }

	public function reject($request) {
		$this->status = self::DANG_TAO;
		$this->approver_id = Auth::user()->id;
        $this->comment = $request->comment;
        $this->save();

		Notification::sendNotify($this->created_by, route('PriceCalculateRequest.show', $this->id, false), Auth::user()->fullname." không duyệt yêu cầu tính giá <b>".$this->code."</b>");
    }

	public function calculated($result) {
		$this->status = self::DA_TINH_GIA;
        $this->save();
		Notification::sendNotify($this->created_by, route('PriceCalculateResult.show', $result->id, false), Auth::user()->fullname." vừa trả kết quả yêu cầu tính giá <b>".$this->code."</b>");
	}

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::YC_TINH_GIA)->firstOrFail();
        $template = fillReport($template->template, $this->print_data);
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
		$result['YC_HOI_GIA'] = $this->price_asking_request->code;
		$result['NGUOI_YEU_CAU'] = $this->price_asking_request->employee_create->info->fullname;
		$result['DON_VI_TIEN'] = $this->currency;
        $result['GHI_CHU'] = $this->note;
        $result['GHI_CHU_DUYET'] = $this->comment;
        $result['NGUOI_DUYET'] = $this->approver ? $this->approver->fullname : '';
        $result['CHI_TIET'] = $this->product_table;
		$result['CHI_PHI'] = $this->cost_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->chosen_products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->code.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->product->model->name.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">1</td>';
			$data = $data.'<td style="vertical-align: top; text-align: right">'.formatCurrency($product->supplier_price).'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; width: 40px"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng</b></td>
					<td style="text-align: center"><b>Mã hàng</b></td>
					<td style="text-align: center"><b>Model</b></td>
					<td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center; width: 70px"><b>Giá NCC</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

	public function getCostTableAttribute() {
		if (!count($this->has_cost_products)) return '';
        $data = '';
        foreach($this->has_cost_products as $ip => $product) {
			foreach($product->costs as $ic => $cost) {
				$data = $data.'<tr>';
				if ($ic == 0) {
					$data = $data.'<td rowspan="'.$product->rowspan.'" style="text-align: center">'.($ip + 1).'</td>';
					$data = $data.'<td rowspan="'.$product->rowspan.'">'.$product->product_name.'</td>';
					$data = $data.'<td rowspan="'.$product->rowspan.'">'.$product->code.'</td>';
				}
				$data = $data.'<td>'.$cost->cost_name.'</td>';
				$data = $data.'<td style="text-align: center">'.formatCurrency($cost->value).'</td>';
				$data = $data.'</tr>';
			}
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center; width: 40px"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Tên hàng</b></td>
					<td rowspan="2" style="text-align: center"><b>Mã hàng</b></td>
					<td colspan="2" style="text-align: center"><b>Chi phí</b></td>
                </tr>
				<tr>
					<td style="text-align: center"><b>Tên</b></td>
					<td style="text-align: center"><b>Tỉ lệ</b></td>
				</tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

	public function getChosenProductsAttribute() {
		return PriceCalculateRequestProduct::where('parent_id', $this->id)->where('chosen', true)->get();
	}

	public function getHasCostProductsAttribute() {
		$result = [];
		foreach($this->chosen_products as $p) {
			if (count($p->costs)) array_push($result, $p);
		}
		return $result;
	}
}
