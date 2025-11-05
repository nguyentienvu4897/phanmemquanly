<?php

namespace App\Model\Product;
use App\BaseModel;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use Auth;
use App\Product;
use \Carbon\Carbon;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\ReportTemplate;

class TmpProductRequest extends BaseModel
{
    protected $table = 'tmp_product_requests';

    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
        });
    }

	public CONST HOAN_THANH = 1;
	public CONST DANG_XU_LY = 2;
	public CONST CHO_XU_LY = 3;
	public CONST STATUSES = [
        [
            'id' => self::HOAN_THANH,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_XU_LY,
            'name' => 'Đang xử lý',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_XU_LY,
            'name' => 'Chờ xử lý',
            'type' => 'danger'
        ]
    ];

    public function products() {
        return $this->hasMany(TmpProduct::class, 'tmp_product_request_id', 'id');
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'products' => function($q) {
					$q->with(['model', 'brand']);
				},
                'employee_create' => withInfo(true),
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
        ]);

        if($request->type == 'all') {
            if(Auth::user()->can('Xem yêu cầu duyệt hàng tạm theo tổng công ty')) {
            } else if (Auth::user()->can('Xem yêu cầu duyệt hàng tạm theo công ty')) {
                $result = $result->where('company_id', Auth::user()->info->company_id);
            } else if (Auth::user()->can('Xem yêu cầu duyệt hàng tạm theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result = $result->whereIn('department_id', $department_ids);
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($q) {
                $q->whereHas('products', function ($query) {
                    $query->where('status', '!=', self::CHO_XU_LY);
                })->orWhere(function ($q1) {
                    $q1->whereHas('products', function ($query) {
                        $query->where(function ($q2) {
                            $q2->where('status', '!=', self::HOAN_THANH)->orWhere('status', '!=', self::DANG_XU_LY);
                        });
                    })->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'approve' && Auth::user()->can('Duyệt hàng tạm')) {
            $result = $result->whereHas('products', function ($query) {
                $query->where(function ($q2) {
                    $q2->where('status', '!=', self::HOAN_THANH)->orWhere('status', '!=', self::DANG_XU_LY);
                });
            })->where('company_id', Auth::user()->info->company_id);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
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

		if (!empty($request->product_name)) {
			$ids = TmpProduct::where('name', 'like', '%'.$request->product_name.'%')->pluck('tmp_product_request_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

		if (!empty($request->model_id)) {
			$ids = TmpProduct::where('model_id', $request->model_id)->pluck('tmp_product_request_id')->toArray();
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
        foreach ($products as $p) {
            $product = TmpProduct::findOrFail($p['tmp_product_id']);
            $product->tmp_product_request_id = $this->id;
            $product->save();
        }
    }

    public function generateCode() {
        $this->code = "PYCDHT-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Duyệt hàng tạm')) return true;
        return false;
    }

	public function send() {
		Notification::sendNotifyWithPermission("Duyệt hàng tạm", route('TmpProductRequest.show', $this->id, false), Auth::user()->fullname." vừa gửi yêu cầu duyệt hàng tạm <b>".$this->code."</b>");
    }

	public function getStatusAttribute() {
		$result = 3;
		$completed = true;
		foreach($this->products as $p) {
			if ($p->status == 2) $completed = false;
			else $result = 2;
		}
		if ($completed) $result = 1;
		return $result;
	}

	public function getPrintTemplateAttribute() {
        $template = ReportTemplate::where('id', ReportTemplate::YC_DUYET_HANG_TAM)->firstOrFail();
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
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = $this->products;
        foreach ($products as $index => $product) {
			if ($product->status == 0) {
				$status = 'Đã từ chối';
			} else if ($product->status == 2) {
				$status = 'Đang chờ duyệt';
			} else if ($product->status == 1) {
				$status = 'Đã duyệt';
			}
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->name.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->model->name.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->brand->name.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$status.'</td>';
			$data = $data.'<td style="vertical-align: top">'.$product->comment.'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng</b></td>
					<td style="text-align: center"><b>Model</b></td>
					<td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>Trạng thái</b></td>
                    <td style="text-align: center"><b>Ghi chú duyệt</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }
}
