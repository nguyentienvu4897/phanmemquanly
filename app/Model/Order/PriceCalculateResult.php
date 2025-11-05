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
use App\Model\Product\ProductVersion;
use App\Model\Product\ProductHistory;
use App\Model\Product\ProductExpectedPrice;

class PriceCalculateResult extends BaseModel
{
    protected $table = 'price_calculate_results';

    public function products() {
        return $this->hasMany('App\Model\Order\PriceCalculateResultProduct', 'parent_id', 'id');
    }

	public function price_asking_request() {
        return $this->belongsTo(PriceAskingRequest::class, 'price_asking_request_id', 'id');
    }

	public function price_calculate_request() {
        return $this->belongsTo(PriceCalculateRequest::class, 'price_calculate_request_id', 'id');
    }

	public function price_calculate() {
        return $this->belongsTo(PriceCalculate::class, 'price_calculate_id', 'id');
    }

	public function requester() {
        return $this->belongsTo('App\Employee', 'requester_id', 'id');
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
			'requester'=> withInfo(true),
			'price_asking_request',
			'price_calculate_request',
			'price_calculate',
        ]);

        if ($request->type == 'all') {

        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

		if (!empty($request->price_asking_request)) {
			$req_ids = PriceAskingRequest::where('code', 'like', '%'.$request->price_asking_request.'%')->pluck('id')->toArray();
            $result = $result->whereIn('price_asking_request_id', $req_ids);
        }

		if (!empty($request->price_calculate_request)) {
			$req_ids = PriceCalculateRequest::where('code', 'like', '%'.$request->price_calculate_request.'%')->pluck('id')->toArray();
            $result = $result->whereIn('price_calculate_request_id', $req_ids);
        }

		if (!empty($request->price_calculate)) {
			$req_ids = PriceCalculate::where('code', 'like', '%'.$request->price_calculate.'%')->pluck('id')->toArray();
            $result = $result->whereIn('price_calculate_id', $req_ids);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

		if (!empty($request->requester)) {
            $result = $result->where('requester_id', $request->requester);
        }

        if (!empty($request->product)) {
            $ids = PriceCalculateResultProduct::where('product_name', 'like', '%'.$request->product.'%')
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

	public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
				'price_asking_request',
				'price_calculate_request',
				'price_calculate',
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with([
								'model'
							]);
                        },
						'prices' => function($q1) {
							$q1->with([
								'expected_prices'
							]);
						}
                    ]);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
    }


    public function syncProducts($products) {
        foreach ($products as $p) {
			if (!$p->chosen) continue;
            $item = new PriceCalculateResultProduct();
            $item->product_id = $p->product_id;
            $item->product_name = $p->product_name;
            $item->unit_id = $p->unit_id;
            $item->unit_name = $p->unit_name;
            $item->code = $p->code;
            $item->parent_id = $this->id;
            $item->save();

			$item->syncPrices($p->prices);
        }
    }

    public function canView() {
		return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Kế toán mua hàng')) return true;
        return false;
    }

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::KET_QUA_TINH_GIA)->firstOrFail();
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
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        // $products = $this->products;
        // foreach ($products as $index => $product) {
        //     $data = $data.'<tr>';
        //     $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
        //     $data = $data.'<td>'.$product->product_name.'</td>';
		// 	$data = $data.'<td style="vertical-align: top">'.$product->code.'</td>';
		// 	$data = $data.'<td style="vertical-align: top">'.$product->product->model->name.'</td>';
		// 	$data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
        //     $data = $data.'<td style="vertical-align: top">'.$product->unit_name.'</td>';
        //     $data = $data.'<td style="vertical-align: top">'.formatCurrency($product->qty).'</td>';
		// 	$data = $data.'<td></td>';
        //     $data = $data.'</tr>';
        // }
        // $result = '<table style="width: 100%">
        //     <thead>
        //         <tr>
        //             <td style="text-align: center"><b>STT</b></td>
        //             <td style="text-align: center"><b>Tên hàng</b></td>
		// 			<td style="text-align: center"><b>Mã hàng</b></td>
		// 			<td style="text-align: center"><b>Model</b></td>
		// 			<td style="text-align: center"><b>Thương hiệu</b></td>
        //             <td style="text-align: center"><b>ĐVT</b></td>
        //             <td style="text-align: center"><b>SL</b></td>
        //             <td style="text-align: center"><b>Giá bán</b></td>
        //         </tr>
        //     </thead>
        //     <tbody>'
        //     .$data.
        //     '</tbody>
        // </table>';
        return $result;
    }
}
