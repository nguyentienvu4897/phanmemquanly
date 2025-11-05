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

class PriceAskingRequest extends BaseModel
{
    protected $table = 'price_asking_requests';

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

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
        });
    }

    public function products() {
        return $this->hasMany('App\Model\Order\PriceAskingRequestProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public static function getDataForEdit($id) {
        $object = self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with(['brand', 'model']);
                        },
                    ]);
                },
            ])
            ->first();
        $products = [];
        foreach($object->products as $product) {
            array_push($products, $product->getDataForEdit());
        }
        $result = $object->toArray();
        $result['products'] = $products;
        return $result;
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'approver' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with(['brand', 'model']);
                        },
                    ]);
                },
                'employee_create' => withInfo(true),
            ])
            ->first();
    }

	public static function getDataForPriceCalculate($id) {
        return self::where('id', $id)
            ->with([
                'products' => function($q) {
                    $q->with([
                        'product' => function($query) {
                            $query->with([
								'brand', 'model',
								'manufacture' => function($q) {
									$q->with([
										'costs' => function($q) {
											$q->with([
												'cost'
											]);
										}
									]);
								}
							]);
                        },
                    ]);
                },
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
            'approver'=> withInfo(true),
        ]);

        if ($request->type == 'approve' && Auth::user()->can('Tổng hợp đặt hàng')) {
            $result = $result->where('status', '!=', self::DANG_TAO);
        } else if ($request->type == 'calculate') {
            $result = $result->where('status', self::DA_DUYET);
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
            $ids = PriceAskingRequestProduct::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', 'like', '%'.$request->product.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

		if (!empty($request->brand_id)) {
			$product_ids = Product::where('brand_id', $request->brand_id)->pluck('id')->toArray();
            $ids = PriceAskingRequestProduct::whereIn('product_id', $product_ids)->pluck('parent_id')->toArray();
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
        PriceAskingRequestProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $item = new PriceAskingRequestProduct();
            $item->product_id = $p['product_id'];
            $item->product_name = $product->name;
            $item->unit_id = $unit->id;
            $item->unit_name = $unit->name;
            $item->code = $product->code;
            $item->parent_id = $this->id;
            $item->save();
        }
    }

	public function removeFromDB() {
        PriceAskingRequestProduct::where('parent_id', $this->id)->delete();
		$this->delete();
    }

    public function generateCode() {
        $this->code = "PYCHG-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if ($this->status != self::DANG_TAO && Auth::user()->can('Tổng hợp đặt hàng')) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == self::CHO_DUYET && Auth::user()->can('Tổng hợp đặt hàng');
    }

	public function canReject() {
        return $this->status == self::CHO_DUYET && Auth::user()->can('Tổng hợp đặt hàng');
    }

    public function canEdit() {
        return $this->status == self::DANG_TAO && $this->created_by == Auth::user()->id;
    }

    public function canDelete() {
        return $this->status == self::DANG_TAO && $this->created_by == Auth::user()->id;
    }

	public function canCalculate() {
		return $this->status == self::DA_DUYET && Auth::user()->can('Tổng hợp đặt hàng');
	}

	public function send() {
		$this->received_time = Carbon::now();
		$this->save();
		Notification::sendNotifyWithPermission("Tổng hợp đặt hàng", route('PriceAskingRequest.show', $this->id, false), Auth::user()->fullname." vừa gửi yêu cầu hỏi giá <b>".$this->code."</b>");
    }

    public function approve($request) {
		$this->status = self::DA_DUYET;
		$this->approver_id = Auth::user()->id;
		$this->approved_time = Carbon::now();
        $this->comment = $request->comment;
        $this->save();

		Notification::sendNotify($this->created_by, route('PriceAskingRequest.show', $this->id, false), Auth::user()->fullname." vừa duyệt yêu cầu hỏi giá <b>".$this->code."</b>");
    }

	public function reject($request) {
		$this->status = self::DANG_TAO;
		$this->approver_id = Auth::user()->id;
        $this->comment = $request->comment;
        $this->save();

		Notification::sendNotify($this->created_by, route('PriceAskingRequest.show', $this->id, false), Auth::user()->fullname." không duyệt yêu cầu hỏi giá <b>".$this->code."</b>");
    }

	public function calculated($result) {
		$this->status = self::DA_TINH_GIA;
        $this->save();
		Notification::sendNotify($this->created_by, route('PriceCalculateResult.show', $result->id, false), Auth::user()->fullname." vừa trả kết quả yêu cầu hỏi giá <b>".$this->code."</b>");
	}

    public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::YC_HOI_GIA)->firstOrFail();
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
        $result['GHI_CHU'] = $this->note;
        $result['GHI_CHU_DUYET'] = $this->comment;
        $result['NGUOI_DUYET'] = $this->approver ? $this->approver->fullname : '';
        $result['CHI_TIET'] = $this->product_table;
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
			$data = $data.'<td style="vertical-align: top">'.$product->product->brand->name.'</td>';
            $data = $data.'<td style="vertical-align: top">'.$product->unit_name.'</td>';
            $data = $data.'<td style="vertical-align: top; text-align: center">1</td>';
			$data = $data.'<td></td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng</b></td>
					<td style="text-align: center"><b>Mã hàng</b></td>
					<td style="text-align: center"><b>Model</b></td>
					<td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                    <td style="text-align: center; width: 70px"><b>Giá bán</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
