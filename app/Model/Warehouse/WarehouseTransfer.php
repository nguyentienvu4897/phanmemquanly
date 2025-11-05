<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;
use App\Model\Warehouse\Position;

class WarehouseTransfer extends BaseModel
{

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $warehouseExportRequest = $model->warehouse_export_request;
            FilterDepartmentHelper::saveInfo($model, $warehouseExportRequest);
        });
    }

    public function warehouse_export_request() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExportRequest', 'warehouse_export_request_id','id');
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\WarehouseTransferLot', 'parent_id','id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id','id');
    }

    public function from_warehouse () {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'from_warehouse_id','id');
    }

    public function to_warehouse () {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'to_warehouse_id','id');
    }

    public function getProductExportRequestIdAttribute() {
        return $this->warehouse_export_request->product_export_request_id;
    }

    public static function getDataForShow($id) {
        $req = self::where('id', $id)
            ->with([
                'warehouse_export_request' => function($q) {
                    $q->with([
                        'employee_create' => withInfo()
                    ]);
                },
                'products' => function($q) {
                    $q->with([
                        'export_details' => function($q1) {
                            $q1->with(['import_lot']);
                        },
                        'import_details'
                    ]);
                },
                'employee_create' => withInfo(),
                'from_warehouse',
                'to_warehouse',
            ])
            ->firstOrFail();
        $result = $req->toArray();
        return $result;
    }

    public static function getDataForProductTransfer($id) {
        $req = self::where('id', $id)
            ->with([
                'products',
                'employee_create' => withInfo(),
                'from_warehouse',
                'to_warehouse',
            ])
            ->firstOrFail();
        $result = $req->toArray();
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_HOP_DONG'] = $this->type == 1 ? $this->parent->parent->code : '';
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_XUAT_PHIEU'] = date('d/m/Y');
        $result['MA_KH'] = $this->customer->code;
        $result['TEN_KH'] = $this->customer_name;
        $result['NGUOI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_name : $this->customer_contact_name;
        $result['DIEN_THOAI_LIEN_HE'] = $this->customer_type == 1 ? $this->customer_mobile : $this->customer_contact_phone;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['DIA_CHI_KH'] = $this->customer_address;
        $result['SDT_KH'] = $this->customer_mobile;
        $result['NGUOI_YEU_CAU'] = $this->parent->employee_create->fullname;
        $result['SDT_NGUOI_YEU_CAU'] = $this->parent->employee_create->info->telephone;
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['NGAY_YEU_CAU'] = Carbon::parse($this->parent->created_at)->format("d/m/Y");
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d/m/Y");
        $result['PHONG_BAN'] = $this->department;
        $result['DIEN_THOAI'] = $this->employee_phone;
        $result['EMAIL'] = $this->employee_email;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';
        $products = WarehouseExportRequestDetail::where('parent_id', $this->id)->with(['brand', 'unit'])->get();
        foreach ($products as $index => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center">'.($index + 1).'</td>';
            $data = $data.'<td>'.$product->name.'</td>';
            $data = $data.'<td>'.$product->model.'</td>';
            $data = $data.'<td>'.$product->code.'</td>';
            $data = $data.'<td>'.$product->brand->name.'</td>';
            $data = $data.'<td>'.$product->unit->name.'</td>';
            $data = $data.'<td style="text-align: center">'.formatCurrency($product->quantity).'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng hóa</b></td>
                    <td style="text-align: center"><b>Thương hiệu</b></td>
                    <td style="text-align: center"><b>ĐV</b></td>
                    <td style="text-align: center"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '<tr>
                <td style="text-align: center" colspan="6"><b>Tổng cộng</b></td>
                <td style="text-align: center"><b>'.formatCurrency($this->sum_qty).'</b></td>
            </tr>
            </tbody>
        </table>';
        return $result;
    }

    public function createExport() {
        $export = new WarehouseExport();
        $export->code = randomString(20);
        $export->type = WarehouseExport::XUAT_DIEU_CHUYEN_CUNG_THU_KHO;
        $export->warehouse_transfer_id = $this->id;
        $export->contract_id = $this->warehouse_export_request->contract_id;
        $export->warehouse_export_request_id = $this->warehouse_export_request_id;
        $export->department = Auth::user()->info->department->name;
        $export->employee_phone = Auth::user()->info->telephone;
        $export->employee_email = Auth::user()->info->email;

        $export->customer_id = $this->warehouse_export_request->customer_id;
        $export->customer_type = $this->warehouse_export_request->customer_type;
        $export->customer_name = $this->warehouse_export_request->customer_name;
        $export->customer_address = $this->warehouse_export_request->customer_address;
        $export->customer_mobile = $this->warehouse_export_request->customer_mobile;
        $export->customer_contact_phone = $this->warehouse_export_request->customer_contact_phone;
        $export->delivery_place = $this->warehouse_export_request->delivery_place;
        $export->gara_name = $this->warehouse_export_request->gara_name;
        $export->customer_contact_name = $this->warehouse_export_request->customer_contact_name;
        $export->contact_address = $this->warehouse_export_request->contact_address;

        $export->warehouse_id = $this->from_warehouse_id;
        $export->import_warehouse_id = $this->to_warehouse_id;
        $export->receiver_id = null;
        $export->note = $this->note;
        $export->status = 2;
        $export->received_time = Carbon::now();
        $export->step = WarehouseExport::DANG_XUAT;

        $export->save();

        $export->generateCode();

        foreach ($this->products as $product) {
            $l = new WarehouseExportLot();
            $l->product_id = $product->product_id;
            $l->product_name = $product->product_name;
            $l->model_id = $product->model_id;
            $l->model_name = $product->model_name;
            $l->unit_id = $product->unit_id;
            $l->export_unit_id = $product->unit_id;
            $l->unit_name = $product->unit_name;
            $l->brand_id = $product->brand_id;
            $l->brand_name = $product->brand_name;
            $l->code = $product->code;
            $l->request_qty = $product->request_qty;
            $l->qty = $product->qty;
            $l->unit_coefficient = $product->unit_coefficient;
            $l->export_unit_qty = $product->qty;
            $l->export_unit_coefficient = $product->unit_coefficient;
            $l->export_qty = $l->qty * $l->unit_coefficient;
            $l->parent_id = $export->id;
            $l->save();

            foreach($product->export_details as $d) {
                $detail = new WarehouseExportLotDetail();
                $detail->product_id = $product->product_id;
                $detail->product_name = $product->product_name;
                $detail->unit_name = $product->unit_name;
                $detail->qty = $d->qty;
                $detail->position_id = $d->position_id;
                $detail->import_lot_id = $d->import_lot_id;
                $detail->position_code = $d->position_code;
                $detail->parent_id = $l->id;
                $detail->save();
            }
        }

        $export->updateWarehouse();
    }

    public function createImport() {
        $import = new WarehouseImport();
        $import->code = randomString(20);
        $import->type = WarehouseImport::NHAP_DIEU_CHUYEN_CUNG_THU_KHO;
        $import->warehouse_transfer_id = $this->id;
        $import->warehouse_id = $this->to_warehouse_id;
        $import->department = Auth::user()->info->department->name;
        $import->employee_phone = Auth::user()->info->telephone;
        $import->employee_email = Auth::user()->info->email;
        $import->shipper = '';
        $import->status = 2;
        $import->step = WarehouseImport::DANG_NHAP;
        $import->save();

        $import->generateCode();

        foreach ($this->products as $product) {
            $l = new WarehouseImportLot();
            $l->product_id = $product->product_id;
            $l->product_name = $product->product_name;
            $l->model_id = $product->model_id;
            $l->model_name = $product->model_name;
            $l->unit_id = $product->unit_id;
            $l->unit_name = $product->unit_name;
            $l->brand_id = $product->brand_id;
            $l->brand_name = $product->brand_name;
            $l->code = $product->code;
            $l->request_qty = $product->qty;
            $l->qty = $product->qty;
            $l->unit_coefficient = $product->unit_coefficient;
            $l->import_qty = $l->qty * $l->unit_coefficient;
            $l->remain_qty = $l->import_qty;
            $l->parent_id = $import->id;
            $l->lot_number = randomString(10);
            $l->save();

            $l->generateLotNumber();

            foreach($product->import_details as $d) {
                $detail = WarehouseImportLotDetail::query()->where('product_id', $product->product_id)
                ->where('position_id', $d->position_id)->where('parent_id', $l->id)->first();
                if ($detail) {
                    $detail->qty += $d->qty;
                } else {
                    $detail = new WarehouseImportLotDetail();
                    $detail->product_id = $product->product_id;
                    $detail->product_name = $product->product_name;
                    $detail->unit_name = $product->unit_name;
                    $detail->qty = $d->qty;
                    $detail->position_id = $d->position_id;
                    $detail->position_code = $d->position_code;
                    $detail->parent_id = $l->id;
                }
                $detail->save();

            }
        }

        $import->updateWarehouse();
    }

    public function updateWarehouse() {
        $this->createExport();
        $this->createImport();
    }

    public static function searchByFilter($request) {
        $results = self::with([
            'employee_create' => withInfo(true),
            'approver' => withInfo(),
            'warehouse_export_request' => function($q) {
                $q->select(['id', 'code']);
            },
            'from_warehouse',
            'to_warehouse'
        ]);

        if ($request->type == 'all') {
            FilterDepartmentHelper::applyFilterWithCreatedBy($results, $request, false);
        } elseif ($request->type == 'approve') {
            $results = $results->where('status', '!=', 3)->whereIn('from_warehouse_id', Auth::user()->accounting_warehouse_ids);
        } elseif ($request->type == 'waiting_approve') {
            $results = $results->where('status', 2)->whereIn('from_warehouse_id', Auth::user()->accounting_warehouse_ids);
        } else $results = $results->where('created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $results = $results->where('created_by', $request->created_by);
        }

        if (!empty($request->approver)) {
            $results = $results->where('approver_id', $request->approver);
        }

        if (!empty($request->export_request)) {
            $request_ids = WarehouseExportRequest::where('code', 'like', '%'.$request->export_request.'%')->pluck('id')->toArray();
            $results = $results->whereIn('warehouse_export_request_id', $request_ids);
        }

        if (!empty($request->product)) {
            $ids = WarehouseTransferLot::where('product_name', 'like', '%'.$request->product.'%')
                ->orWhere('code', $request->product)
                ->pluck('parent_id')->toArray();
            $results = $results->whereIn('id', $ids);
        }

        if (!empty($request->startDate)) {
            $results = $results->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $results = $results->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->from_warehouse)) {
            $results = $results->where('from_warehouse_id', $request->from_warehouse);
        }

        if (!empty($request->to_warehouse)) {
            $results = $results->where('to_warehouse_id', $request->to_warehouse);
        }

        if (!empty($request->code)) {
            $results = $results->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $results = $results->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $results = $results->orderBy('created_at', 'DESC');
        }

        return $results;
    }

    function generateCode() {
        $this->code = "PDCK-".generateCode(5, $this->id);
        $this->save();
    }


    public function canView() {
        if ($this->status != 3 &&
            (Auth::user()->isWarehouseAccountant($this->from_warehouse_id) ||
            Auth::user()->isWarehouseAccountant($this->to_warehouse_id))) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function canApprove() {
        return Auth::user()->isWarehouseAccountant($this->from_warehouse_id) && $this->status == 2;
    }

    public function approve() {
        $this->status = 1;
        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->save();

        $export = WarehouseExport::where('warehouse_transfer_id', $this->id)->firstOrFail();
        $export->approve();

        $import = WarehouseImport::where('warehouse_transfer_id', $this->id)->firstOrFail();
        $import->approve();
    }
}
