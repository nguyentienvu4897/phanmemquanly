<?php

namespace App\Model\Sale\Firm\Design;

use App\BaseModel;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Product\Barcode;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Model;
use DB;
use App\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ManufactureRequirement extends BaseModel
{
    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->company_id;
            $model->department_id = auth()->user()->department_id;
            $model->part_id = auth()->user()->part_id;
            $model->save();
        });
    }

    protected $dates = ['created_at', 'updated_at'];

    /**
     * @return BelongsTo
     */
    public function design_requirement()
    {
        return $this->belongsTo(DesignRequirement::class, 'design_requirement_id');
    }

    /**
     * @return BelongsTo
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function customer()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function products () {
        return $this->hasMany(ManufactureRequirementProduct::class, 'manufacture_requirement_id');
    }


    // trạng thái phiếu
    const DANG_TAO = 1;
    const DA_DUYET = 2;
    const DANG_NHAP_HANG = 3;
    const HOAN_THANH = 4;

    // trạng thái phiếu duyệt kết quả
    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DA_DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::DANG_NHAP_HANG,
            'name' => 'Đang nhập hàng',
            'type' => 'success'
        ],
        [
            'id' => self::HOAN_THANH,
            'name' => 'Hoàn thành nhập hàng',
            'type' => 'success'
        ],
    ];

    public function generateCode($param_text = '')
    {
        $text = $param_text ?: 'YCSX';
        $this->code = \Auth::user()->info->company->code . "." . $text . "." . date("mY") . generateCode(6, $this->id);
        $this->save();
    }

    public static function searchByFilter($request)
    {
        $query = ManufactureRequirement::query()
            ->select(['design_requirements.code','design_requirements.zt_principle_order_id', 'design_requirements.zt_principle_order_code', 'design_requirements.clinic_name','design_requirements.patient_name','manufacture_requirements.id', 'manufacture_requirements.created_by','manufacture_requirements.created_at', 'manufacture_requirements.status as status', 'manufacture_requirements.id as m_id', 'manufacture_requirements.code as m_code'])
            ->join('design_requirements', 'design_requirements.id', '=', 'manufacture_requirements.design_requirement_id')
            ->with(['employee_create' => withInfo(true)]);

        $permissions = [
            'is_all_company' => 'Xem phiếu yêu cầu sản xuất theo tổng công ty',
            'is_company' => 'Xem phiếu yêu cầu sản xuất theo công ty',
            'is_department' => 'Xem phiếu yêu cầu sản xuất theo phòng ban',
            'is_part' => 'Xem phiếu yêu cầu sản xuất theo bộ phận'
        ];

        if (auth()->user()->can($permissions['is_all_company'])) {
        } else if (auth()->user()->can($permissions['is_company'])) {
            $query->where(function($q) {
                $q->where('company_id', auth()->user()->info->company_id);
            });
        } else if (auth()->user()->can($permissions['is_department'])) {
            $department_ids = EmployeeManageDepartment::query()
                ->where('employee_id', auth()->user()->id)
                ->where('company_id', auth()->user()->info->company_id)
                ->pluck('department_id')
                ->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif (auth()->user()->can($permissions['is_part'])) {
            $part_ids = EmployeeManagePart::where('employee_id',  auth()->user()->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            $query->where('manufacture_requirements.created_by', auth()->user()->id);
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->patient_name)) {
            $query->where('patient_name', 'like', '%' . $request->patient_name . '%');
        }

        if (!empty($request->customer)) {
            $query->where('supplier_id', $request->customer);
        }

        if (!empty($request->clinic_name)) {
            $query->where('clinic_name', 'like', '%' . $request->clinic_name . '%');
        }

        // if (!empty($request->contract_code)) {
        //     $query->whereHas('firm_contract', function($q) use ($request) {
        //         $q->where('code', 'like', '%' . $request->contract_code . '%');
        //     });
        // }

        if (!empty($request->status)) {
            $query->where('manufacture_requirements.status', $request->status);
        }

        if (!empty($request->company)) {
            $query->where('manufacture_requirements.company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('manufacture_requirements.department_id', $request->department);
        }


        if (!empty($request->created_by)) {
            $query->where('manufacture_requirements.manufacture_requirements.created_by', $request->created_by);
        }


        if (!empty($request->startDate)) {
            $query->whereDate('manufacture_requirements.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->whereDate('manufacture_requirements.created_at', '<=', $request->endDate);
        }

        if (empty($request->order)) {
            $query->orderBy('manufacture_requirements.created_at', 'desc');
        }

        return $query;
    }

    public function syncDetails($details)
    {
        ManufactureRequirementProduct::query()->where('manufacture_requirement_id', $this->id)->delete();
        foreach ($details as $detail) {
            $object = new ManufactureRequirementProduct();
            $object->manufacture_requirement_id = $this->id;
            $object->product_id = $detail['product_id'];
            $object->product_name = $detail['product_name'];
            $object->code = $detail['code'];
            $object->unit_name = $detail['unit_name'];
            $object->unit_id = $detail['unit_id'];
            $object->quantity = $detail['quantity'];
            $object->price = $detail['price'];
            $object->total_amount = $detail['total_amount'];
            $object->save();
        }
    }

    public static function getForShow($id) {
        $object = ManufactureRequirement::query()
        ->with([
            'employee_create' => withInfo(true),
            'products',
            'customer'
        ])->findOrFail($id);

        return $object->toArray();
    }

    public static function getDataForEdit($id) {
        $object = ManufactureRequirement::query()
        ->with([
            'employee_create' => withInfo(true),
            'products',
            'customer'
        ])->findOrFail($id);

        return $object->toArray();
    }

     /**
     * @return bool
     */
    public function canEdit()
    {
        return $this->created_by == auth()->id() && ($this->status == self::DANG_TAO);
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == auth()->id() && ($this->status == self::DANG_TAO);
    }

    /**
     * @return bool
     */
    public function canApprove()
    {
        return true;
    }


    public function canView() {
        return true;
    }


    public function canImport () {
        return $this->status == self::DA_DUYET && $this->created_by == auth()->user()->id;
    }

    public static function getDataForProductImport($id) {
        $object = self::where('id', $id)
            ->with([
                'products' => function ($q) {
                    $q->with([
                        'units' => withUnits()
                    ]);
                },
                'design_requirement',
                'supplier',

            ])
            ->first();
        $products = [];
        foreach ($object->products as $detail) {
            $product = $detail->product;
            $products[] = [
                'ztec_manufacture_requirement_product_id' => $detail->id,
                'product_id' => $detail->product_id,
                'product_name' => $detail->product_name,
                'model_id' => $product->model_id,
                'model_name' => $product->model->name,
                'unit_id' => $detail->unit_id,
                'unit_name' => $detail->unit_name,
                'brand_id' => $product->brand_id,
                'brand_name' => $product->brand->name,
                'code' => $product->code,
                'qty' => $detail->quantity,
                // 'arrived_qty' => $detail->quantity,
                'unit_coefficient' => Product::getUnitCoefficient($detail->product_id, $detail->unit_id),
                'detail_type' => 1,
                'supplier_price' => $detail->price,
                'units' => $detail->units,
                'vat_percent' => $product->vat_percent
            ];
        }
        $object->firm_contract_id = $object->design_requirement->zt_principle_order_id;
        $object->firm_contract_code = $object->design_requirement->zt_principle_order_code;
        $result = $object->toArray();

        $result['products'] = array_values($products);
        return $result;
    }

    public static function getTableList($data)
    {
        $company = \Auth::user()->info->company;

        $rows = '';

        foreach ($data as $index => $item) {
            $id_s = $item->status;
            $status = array_filter(self::STATUSES, function ($status) use ($id_s) {
                return $status['id'] === $id_s;
            });
            $status = reset($status);
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; word-wrap: break-word;text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border: 1px solid black; word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $item->code) . '</td>';
            $rows .= '<td style="border: 1px solid black; word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $item->zt_principle_order_code) . '</td>';
            $rows .= '<td style="border: 1px solid black; word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $item->patient_name) . '</td>';
            $rows .= '<td style="border: 1px solid black; word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $item->clinic_name) . '</td>';
            $data .= '<td style="border: 1px solid black; word-wrap: break-word;" >'.($item->created_at ? Carbon::parse($item->created_at)->format("d/m/Y - H:i") : '').'</td>';
            $rows .= '<td style="border: 1px solid black; word-wrap: break-word;" >' . $item->employee_create->info->fullname . '</td>';
            $rows .= '<td style="border: 1px solid black; word-wrap: break-word;" >' . str_replace('&', ' &amp; ', $status['name'] ?? '')  . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 200px"><b>Số phiếu</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 200px"><b>Đơn hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 200px"><b>Tên bệnh nhân</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 250px"><b>Tên phòng khám</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 150px"><b>Ngày lập</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 150px"><b>Ngừời lập</b></td>
                    <td style="text-align: center; border: 1px solid black; word-wrap: break-word; width: 100px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
}
