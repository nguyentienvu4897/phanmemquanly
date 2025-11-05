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
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\ProductVersion;
use App\Model\Product\ProductHistory;
use App\Model\Product\ProductExpectedPrice;

class PriceCalculate extends BaseModel
{
    protected $table = 'price_calculates';

	public const DA_DUYET = 1;
	public const DANG_TAO = 3;

    public CONST STATUSES = [
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ]
    ];

    public function products() {
        return $this->hasMany('App\Model\Order\PriceCalculateProduct', 'parent_id', 'id');
    }


	public function price_calculate_request() {
        return $this->belongsTo(PriceCalculateRequest::class, 'price_calculate_request_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
				'price_calculate_request',
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with([
								'model', 'order_code'
							]);
                        },
						'costs',
						'prices' => function($q1) {
							$q1->with([
								'expected_prices' => function($q2) {
									$q2->where('effect_date', '>', date('Y-m-d'));
								}
							]);
						}
                    ]);
                },
            ])
            ->first();
        return $object;
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
				'price_calculate_request',
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with([
								'model', 'order_code'
							]);
                        },
						'costs',
						'prices' => function($q1) {
							$q1->with([
								'expected_prices'
							]);
						}
                    ])->where('chosen', true);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
    }


    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
			'price_calculate_request'
        ]);

        if ($request->type == 'all') {

        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

		if (!empty($request->price_calculate_request)) {
			$req_ids = PriceCalculateRequest::where('code', 'like', '%'.$request->price_calculate_request.'%')->pluck('id')->toArray();
            $result = $result->whereIn('price_calculate_request_id', $req_ids);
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

        if (!empty($request->product)) {
            $ids = PriceCalculateProduct::where('product_name', 'like', '%'.$request->product.'%')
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
		PriceCalculateProductExpectedPrice::where('price_calculate_id', $this->id)->delete();
		PriceCalculateProductPrice::where('price_calculate_id', $this->id)->delete();
		PriceCalculateProductCost::where('price_calculate_id', $this->id)->delete();
        PriceCalculateProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $item = new PriceCalculateProduct();
            $item->product_id = $p['product_id'];
            $item->product_name = $product->name;
            $item->unit_id = $unit->id;
            $item->unit_name = $unit->name;
            $item->code = $product->code;
            $item->parent_id = $this->id;
			$item->supplier_price = $p['supplier_price'];
			$item->other_cost = $p['other_cost'];
			$item->chosen = setDefault($p, 'chosen') == 'true';
            $item->save();

			$item->syncCosts(setDefault($p, 'costs'));
			$item->syncPrices($p['prices']);
        }
    }

	public function removeFromDB() {
		PriceCalculateProductExpectedPrice::where('price_calculate_id', $this->id)->delete();
		PriceCalculateProductPrice::where('price_calculate_id', $this->id)->delete();
		PriceCalculateProductCost::where('price_calculate_id', $this->id)->delete();
        PriceCalculateProduct::where('parent_id', $this->id)->delete();
		$this->delete();
    }

    public function generateCode() {
        $this->code = "PTG-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Kế toán mua hàng')) return true;
        return false;
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
		return false;
        return $this->status == self::DANG_TAO && $this->created_by == Auth::user()->id;
    }

	public function approve() {
		$this->updatePrice();
		$this->sendNotify();
	}

	public function updatePrice() {
		foreach ($this->products as $pro) {
			if (!$pro->chosen) continue;
			$product = $pro->product;
			$version_data = Product::getDataForVersion($product->id);

			$version = ProductVersion::create([
				'time' => Carbon::now(),
				'product_id' => $product->id,
				'product_data'=> json_encode($version_data),
				'created_by' => Auth::user()->id
			]);

			$unit_old = $product->units_for_history;

			$unit = ProductUnit::where('product_id', $product->id)
				->where('unit_id', $pro->unit_id)
				->firstOrFail();
			foreach($pro->prices as $p) {
				$price = ProductUnitPrice::where('price_type_id', $p->price_type_id)
					->where('product_unit_id', $unit->id)
					->first();
				if (!$price) $price = new ProductUnitPrice();
				$price->price_type_id = $p->price_type_id;
				$price->product_unit_id = $unit->id;
				$price->price = $p->price;
				$price->coefficient = $p->coefficient;
				$price->sale_max_percent = $p->sale_max_percent;
				$price->save();

				ProductExpectedPrice::where('unit_price_id', $price->id)
					->where('effect_date', '>', date('Y-m-d'))
					->delete();
				foreach($p->expected_prices as $e) {
					if ($e->effect_date < date('Y-m-d')) continue;
					$expected_price = new ProductExpectedPrice();
					$expected_price->unit_price_id = $price->id;
					$expected_price->price = $e->price;
					$expected_price->coefficient = $e->coefficient;
					$expected_price->sale_max_percent = $e->sale_max_percent;
					$expected_price->effect_date = $e->effect_date;
					$expected_price->status = 2;
					$expected_price->save();
				}
			}

			$unit->cost_price = $pro->cost_price;
			$unit->save();

			$unit_new = $product->units_for_history;

			if(json_encode($unit_old) != json_encode($unit_new)){
				$product->createHistoryRecord($version->id, 'units', json_encode($unit_old), json_encode($unit_new));
			}

			$product->saveHistory($version->id);
			$product->save();

			$saveHistory = ProductHistory::where('product_version_id', $version->id)->get();
			if(count($saveHistory) == 0) {
				$version->delete();
			}
		}
	}

	public function sendNotify() {
		$calculate_request = $this->price_calculate_request;
		$asking_request = $calculate_request->price_asking_request;

		$result = new PriceCalculateResult();
		$result->price_asking_request_id = $asking_request->id;
		$result->price_calculate_request_id = $calculate_request->id;
		$result->price_calculate_id = $this->id;
		$result->requester_id = $asking_request->created_by;
		$result->save();

		$result->syncProducts($this->products);

		$calculate_request->calculated($result);
		$asking_request->calculated($result);
	}

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::TINH_GIA)->firstOrFail();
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
		$result['YC_TING_GIA'] = $this->price_calculate_request->code;
		$result['NGUOI_YEU_CAU'] = $this->price_calculate_request->employee_create->info->fullname;
		$result['DON_VI_TIEN'] = $this->currency;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
		$result['CHI_PHI'] = $this->cost_table;
		$result['TINH_GIA'] = $this->result_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->product_name.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->code.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->product->model->name.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->product->order_code->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
			$data = $data.'<td></td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; width: 40px"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng</b></td>
					<td style="text-align: center"><b>Mã hàng</b></td>
					<td style="text-align: center"><b>Model</b></td>
					<td style="text-align: center"><b>Code đặt hàng</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>Giá NCC('.$this->currency.')</b></td>
					<td style="text-align: center"><b>Đơn giá VNĐ</b></td>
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
				$data = $data.'<td style="text-align: right">'.formatCurrency($cost->cost_value).'</td>';
				$data = $data.'</tr>';
			}
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center; width: 40px"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Tên hàng</b></td>
					<td rowspan="2" style="text-align: center"><b>Mã hàng</b></td>
					<td colspan="3" style="text-align: center"><b>Chi phí</b></td>
                </tr>
				<tr>
					<td style="text-align: center"><b>Tên</b></td>
					<td style="text-align: center"><b>Tỉ lệ</b></td>
					<td style="text-align: center"><b>Tiền chi phí</b></td>
				</tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

	public function getIsForeignAttribute() {
		return $this->currency != 'VNĐ';
	}

	public function getChosenProductsAttribute() {
		return PriceCalculateProduct::where('parent_id', $this->id)->where('chosen', true)->get();
	}

	public function getHasCostProductsAttribute() {
		$result = [];
		foreach($this->chosen_products as $p) {
			if (count($p->costs)) array_push($result, $p);
		}
		return $result;
	}
}
