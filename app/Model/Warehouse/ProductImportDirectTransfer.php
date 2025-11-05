<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use Auth;
use App\Model\Common\Notification;

class ProductImportDirectTransfer extends BaseModel
{
    protected $fillable = [
        'code',
        'status',
        'receiver_id',
    ];

    const KHONG_DUYET = 4;
    const DA_DUYET = 3;
    const CHO_DUYET = 2;
    const DANG_TAO = 1;
    const HUY = 0;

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
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public function products() {
        return $this->hasMany('App\Model\Warehouse\ProductImportDirectTransferProduct', 'parent_id', 'id');
    }

    public function approver() {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public function receiver() {
        return $this->belongsTo('App\Employee', 'receiver_id', 'id');
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create'=> withInfo(true),
            'receiver'=> withInfo(),
        ]);

        $permissions = [
            'is_all_company' => (auth()->user()->can('Xem phiếu chuyển hàng nhập thẳng theo tổng công ty') ),
            'is_company' => auth()->user()->can('Xem phiếu chuyển hàng nhập thẳng theo công ty'),
            'is_department' => auth()->user()->can('Xem phiếu chuyển hàng nhập thẳng theo phòng ban'),
            'is_part' => auth()->user()->can('Xem phiếu chuyển hàng nhập thẳng theo bộ phận'),
        ];
        if ($request->type == 'all') {
            if ($permissions['is_all_company']) {
            } else if ($permissions['is_company']) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if ($permissions['is_department']) {
                $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')
                ->toArray();
                $result->whereIn('department_id', $department_ids);
            } else if ($permissions['is_part']) {
                $part_ids = EmployeeManagePart::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('part_id')
                ->toArray();
                $result->whereIn('part_id', $part_ids);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } elseif ($request->type == 'waiting_approve' && auth()->user()->can('Kế toán kho')) {
            $result = $result->where('status', '=', 2)->where('company_id', '=', auth()->user()->info->company_id);
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $result = $result->where('department_id', $request->department);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->receiver)) {
            $result = $result->where('receiver_id', $request->receiver);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->product_name)) {
            $result = $result->whereHas('products', function ($que) use ($request) {
                $que->where(function($q) use ($request) {
                    $q->where('product_name', 'like', '%'.$request->product_name.'%')->orWhere('product_code', 'like', '%'.$request->product_name.'%');
                });
            });
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code."_CHNT_".generateCode(3, $this->id);
        $this->save();
    }

    public function canView() {
        if (Auth::user()->hasRole('Super Admin')) return true;
        if ($this->created_by == Auth::user()->id) return true;
        if (auth()->user()->can('Kế toán kho') && Auth::user()->info->company_id == $this->company_id) return true;
        return false;
    }

    public function canApprove() {
        return $this->status == 2 && Auth::user()->info->company_id == $this->company_id && auth()->user()->can('Kế toán kho');
    }

    public function canEdit() {
        return ($this->status == 1 || $this->status == 4) && $this->created_by == Auth::user()->id;
    }

    public function syncProducts($products)
    {
        ProductImportDirectTransferProduct::where('parent_id', $this->id)->delete();
        foreach ($products as $key => $product) {
            $item = new ProductImportDirectTransferProduct();
            $item->parent_id = $this->id;
            $item->product_id = $product['product_id'];
            $item->product_name = $product['product_name'];
            $item->product_code = $product['product_code'];
            $item->unit_id = $product['unit_id'];
            $item->qty = $product['qty'];
            $item->changed_qty = $product['changed_qty'];
            $item->save();
        }
    }

    public static function getDataForEdit($id)
    {
        $result = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->with([
                        'units' => withUnits(),
                    ]);
                },
                'employee_create.info'
            ])
            ->first();

        return $result;
    }

    public function approve($comment) {
		$this->status = self::DA_DUYET;
		$this->approver_id = auth()->user()->id;
		$this->approver_comment = $comment;
		$this->save();

        $products = $this->products;
        foreach ($products as $product) {
            $employee_id = $this->created_by;
            $total_product_import_direct_detail = ProductImportDirectDetail::query()
                    ->where('product_id', $product->product_id)
                    ->where('employee_id', $employee_id)
                    ->where('company_id', $this->company_id)
                    ->where('qty', '>', 0)
                    ->sum('qty');
            $product_import_direct_details = ProductImportDirectDetail::query()
            ->where('product_id', $product->product_id)
            ->where('employee_id', $employee_id)
            ->where('company_id', $this->company_id)
            ->where('qty', '>', 0)
            ->orderBy('created_at', 'ASC')
            ->get();
            $tmp_qty = $product->changed_qty;

            if ($product_import_direct_details->count()) {
                if ($tmp_qty > $total_product_import_direct_detail) dd('Có sai sót');

                foreach ($product_import_direct_details as $detail) {
                    $detail_log = new ProductImportDirectDetailLog();
                    $detail_log->product_import_direct_detail_id = $detail->id;
                    $detail_log->objectable_type = get_class($product);
                    $detail_log->objectable_id = $product->id;
                    $detail_log->qty_before = $detail->qty;
                    if ($detail->qty > $tmp_qty) {
                        $detail->qty -= $tmp_qty;
                        $detail_log->change = -$tmp_qty;
                        $detail->save();
                        $tmp_qty = 0;
                    } else {
                        $tmp_qty = $tmp_qty - $detail->qty;
                        $detail_log->change = -$detail->qty;
                        $detail->qty = 0;
                        $detail->save();
                    }
                    $detail_log->qty_after = $detail->qty;
                    $detail_log->save();
                    if ($tmp_qty == 0) break;
                }
            }
        }
        foreach ($products as $product) {
            $employee_id = $this->receiver_id;
            $qty = $product->changed_qty;
            $product_id = $product->product_id;

            $employee = Employee::findOrFail($employee_id);
            $product_import_direct_detail = new ProductImportDirectDetail();
            $product_import_direct_detail->employee_id = $employee_id;
            $product_import_direct_detail->company_id = $employee->info->company_id;
            $product_import_direct_detail->department_id = $employee->info->department_id;
            $product_import_direct_detail->part_id = $employee->info->part_id ?? null;
            $product_import_direct_detail->product_id = $product_id;
            $product_import_direct_detail->objectable_id = $product->id;
            $product_import_direct_detail->objectable_type = get_class($product);
            $product_import_direct_detail->qty = 0;

            $product_import_direct_detail_log = new ProductImportDirectDetailLog();

            $product_import_direct_detail_log->objectable_id = $product->id;
            $product_import_direct_detail_log->objectable_type = get_class($product);

            $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
            $product_import_direct_detail_log->change = $qty;

            $product_import_direct_detail->qty += $qty;
            $product_import_direct_detail->save();

            $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
            $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
            $product_import_direct_detail_log->save();
        }

		$notification = new Notification();
		$notification->url = route("productImportDirectTransfers.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' vừa duyệt phiếu điều chuyển hàng nhập thẳng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->created_by;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}

	public function reject($comment) {
		$this->status = self::KHONG_DUYET;
		$this->approver_comment = $comment;
		$this->save();

		$notification = new Notification();
		$notification->url = route("productImportDirectTransfers.show", $this->id, false);
		$notification->content = Auth::user()->fullname.' không duyệt phiếu điều chuyển hàng nhập thẳng: <b>'.$this->code.'</b>';
		$notification->status = 0;
		$notification->receiver_id = $this->created_by;
		$notification->created_by = Auth::user()->id;
		$notification->save();

		$notification->send();
	}
}
