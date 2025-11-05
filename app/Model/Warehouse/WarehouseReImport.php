<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;
use App\Model\Warehouse\Position;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class WarehouseReImport extends BaseModel
{

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $warehouseExport = $model->warehouse_export;
            FilterDepartmentHelper::saveInfo($model, $warehouseExport);
        });
    }

    protected $table = 'warehouse_reimports';

    public function warehouse_export() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExport', 'warehouse_export_id','id');
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\WarehouseReImportLot', 'parent_id','id');
    }

    public function product_export () {
        return $this->hasOne('App\Model\Warehouse\ProductExport', 'warehouse_export_id','id');
    }

    public static function getDataForShow($id) {
        $object = self::where('id', $id)
            ->with([
                'warehouse_export' => function($q) {
                    $q->with([
                        'employee_create' => withInfo(),
                        'receiver' => withInfo(),
                        'products' => function($q) {
                            $q->with([
                                'details' => function($q1) {
                                    $q1->with(['position', 'import_lot']);
                                }
                            ]);
                        },
                        'warehouse' => function($q) {
                            $q->select(['id', 'code', 'name']);
                        },
                        'customer' => function($q) {
                            $q->select(['id', 'code']);
                        },
                    ]);
                },
            ])
            ->firstOrFail();
        $result = $object->toArray();
        return $result;
    }

    public static function getDataForProductExport($id) {
        $data = self::where('id', $id)
            ->with([
                'warehouse_export_request' => function($q) {
                    $q->select(['id', 'code', 'product_export_request_id'])
                        ->with([
                            'products' => function($q1) {
                                $q1->select(['id', 'parent_id', 'export_prepick_qty', 'export_total_qty', 'product_id', 'unit_id', 'detail_type']);
                            }
                        ]);
                },
                'employee_create' => withInfo(),
                'products' => function($q) {
                    $q->with([
                        'product' => function($q1) {
                            $q1->select(['id'])
                                ->with([
                                    'units' => function($q2) {
                                        $q2->leftJoin('units', 'product_units.unit_id', '=', 'units.id')
                                            ->orderBy('product_units.unit_coefficient', 'ASC')
                                            ->select(['product_units.*', 'units.name']);
                                    },
                                ]);
                        }
                    ]);
                },
                'warehouse',
                'customer' => function($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'receiver' => withInfo(),
            ])
            ->firstOrFail();
        $result = $data->toArray();
        if ($data->type == self::XUAT_HANG_THUONG || $data->type == self::XUAT_HANG_KM) {
            $product_export_request = $data->warehouse_export_request->product_export_request;
            $result['contract'] = $product_export_request->contract;
            $result['request_products'] = $product_export_request->products;
        }
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;
        $result['SO_PHIEU'] = $this->code;
        $result['NGAY_LAP'] = Carbon::parse($this->created_at)->format("d");
        $result['THANG_LAP'] = Carbon::parse($this->created_at)->format("m");
        $result['NAM_LAP'] = Carbon::parse($this->created_at)->format("Y");
        $result['SO_DE_NGHI'] = $this->warehouse_export_request->code;
        $result['LOAI_XUAT'] = self::TYPES[$this->type];
        $result['NGUOI_NHAN_HANG'] = $this->receiver ? $this->receiver->fullname : '';
        $result['NGUOI_YEU_CAU'] = $this->warehouse_export_request->product_export_request ? $this->warehouse_export_request->product_export_request->employee_create->fullname : '';
        $result['HOP_DONG_DON_HANG'] = $this->type == self::XUAT_HANG_THUONG ? $this->warehouse_export_request->product_export_request->parent->code : '';
        $result['NGUOI_DE_NGHI'] = $this->warehouse_export_request->employee_create->fullname;
        $result['KHACH_HANG'] = $this->customer_name;
        $result['NGUOI_LAP'] = $this->employee_create->fullname;
        $result['DIEN_THOAI'] = $this->customer_mobile;
        $result['KHO_XUAT'] = $this->warehouse->name;
        $result['MA_KHO'] = $this->warehouse->code;
        $result['DIA_CHI_GIAO_HANG'] = $this->delivery_place;
        $result['GHI_CHU'] = $this->note;
        $result['CHI_TIET'] = $this->product_table;
        $result['NGUOI_NHAN_HANG'] = $this->receiver ? $this->receiver->fullname : '';
        $result['THU_KHO'] = $this->employee_create->fullname;
        $result['DATE'] = date('d');
        $result['MONTH'] = date('m');
        $result['YEAR'] = date('Y');
        return $result;
    }

    public function getProductTableAttribute() {
        $data = '';

        $products = $this->products;
        foreach ($products as $index => $product) {
            $rowspan = count($product->details);
            foreach ($product->details as $index_detail => $detail) {
                $data = $data.'<tr>';
                if($index_detail == 0) {
                    $data = $data.'<td rowspan="'.$rowspan.'" style="text-align: center">'.($index + 1).'</td>';
                    $data = $data.'<td rowspan="'.$rowspan.'">'.$product->code.'</td>';
                    $data = $data.'<td rowspan="'.$rowspan.'">'.$product->product_name.'</td>';
                    $data = $data.'<td rowspan="'.$rowspan.'">'.$product->unit_name.'</td>';
                }
                $data = $data.'<td style="text-align: center">'.$detail->position->code.'</td>';
                $data = $data.'<td style="text-align: center">'.$detail->import_lot->lot_number.'</td>';
                $data = $data.'<td style="text-align: center">'.formatCurrency($detail->qty).'</td>';
                $data = $data.'</tr>';
            }
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td rowspan="2" style="text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="text-align: center"><b>Mã hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>Tên hàng</b></td>
                    <td rowspan="2" style="text-align: center"><b>ĐVT</b></td>
                    <td colspan="3" style="text-align: center"><b>Chi tiết</b></td>
                </tr>
                <tr>
                    <td style="text-align: center"><b>Vị trí</b></td>
                    <td style="text-align: center"><b>Lô</b></td>
                    <td style="text-align: center"><b>SL xuất</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }

    public function updateWarehouse() {
        foreach($this->products as $lot) {
            $stock = Stock::where('warehouse_id', $this->warehouse_export->warehouse_id)->where('product_id', $lot->product_id)->firstOrFail();

            $stock_log = new StockLog();
            $stock_log->stock_id = $stock->id;
            $stock_log->qty_before = $stock->total_qty;
            $stock_log->change = $lot->import_qty;
            $stock_log->qty_after = $stock->total_qty + $lot->import_qty;
            $stock_log->objectable_id = $lot->id;
            $stock_log->objectable_type = get_class($lot);
            $stock_log->save();

            $stock->total_qty += $lot->import_qty;
            $stock->save();

            $stock_of_company = StockOfCompany::query()->where('stock_id', $stock->id)->where('company_id', $stock_log->company_id)
            ->first();
            if (!$stock_of_company) {
                $stock_of_company = new StockOfCompany();
                $stock_of_company->stock_id = $stock->id;
                $stock_of_company->product_id = $stock->product_id;
                $stock_of_company->company_id = $stock_log->company_id;
                $stock_of_company->qty = 0;
            }
            $stock_of_company->qty += $lot->import_qty;
            $stock_of_company->save();

            foreach($lot->details as $detail) {
                $stock_position = StockPosition::where('stock_id', $stock->id)
                    ->where('product_id', $lot->product_id)
                    ->where('position_id', $detail->position_id)
                    ->firstOrFail();

                $stock_position_log = new StockPositionLog();
                $stock_position_log->qty_before = $stock_position->qty;
                $stock_position_log->change = $detail->qty * $lot->unit_coefficient;
                $stock_position_log->objectable_id = $detail->id;
                $stock_position_log->objectable_type = get_class($detail);
                $stock_position_log->stock_position_id = $stock_position->id;

                $stock_position->qty += $detail->qty * $lot->unit_coefficient;
                $stock_position->save();

                $stock_position_log->qty_after = $stock_position->qty;
                $stock_position_log->save();

                $stock_position_detail = StockPositionDetail::where('stock_position_id', $stock_position->id)
                    ->where('product_id', $lot->product_id)
                    ->where('position_id', $detail->position_id)
                    ->where('import_lot_id', $detail->import_lot_id)
                    ->firstOrFail();

                $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $stock_position->id)
                    ->where('company_id', $stock_position_detail->company_id)
                    ->first();
                if (!$stock_position_company) {
                    $stock_position_company = new StockPositionOfCompany();
                    $stock_position_company->stock_position_id = $stock_position->id;
                    $stock_position_company->position_id = $stock_position->position_id;
                    $stock_position_company->product_id = $stock_position->product_id;
                    $stock_position_company->company_id = $stock_position_detail->company_id;
                    $stock_position_company->qty = 0;
                }
                $stock_position_company->qty += $detail->qty * $lot->unit_coefficient;
                $stock_position_company->save();

                // stock_position_detail_log
                $lastest_position_detail_log = StockPositionDetailLog::where('type', StockPositionDetailLog::NHAP_THUONG)
                    ->where('stock_position_detail_id', $stock_position_detail->id)
                    ->orderBy('id', 'DESC')
                    ->first();

                $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : $stock_position_detail->qty;

                $stock_position_detail_log = new StockPositionDetailLog();
                $stock_position_detail_log->stock_position_detail_id = $stock_position_detail->id;
                $stock_position_detail_log->product_id = $lot->product_id;
                $stock_position_detail_log->position_id = $detail->position_id ;
                $stock_position_detail_log->import_lot_id = $detail->import_lot_id ;
                $stock_position_detail_log->qty_before = $stock_position_detail_qty;
                $stock_position_detail_log->change = $detail->qty * $lot->unit_coefficient;
                $stock_position_detail_log->qty_after = $stock_position_detail_qty + ($detail->qty * $lot->unit_coefficient);
                $stock_position_detail_log->objectable_id = $detail->id;
                $stock_position_detail_log->objectable_type = get_class($detail);
                $stock_position_detail_log->type = StockPositionDetailLog::NHAP_THUONG;
                $stock_position_detail_log->timestamps = false;
                $stock_position_detail_log->created_at = Carbon::now();
                $stock_position_detail_log->save();

                $stock_position_detail->qty += $detail->qty * $lot->unit_coefficient;
                $stock_position_detail->save();
            }
        }
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(true),
            'warehouse_export' => function($q) {
                $q->select(['id', 'code', 'created_by', 'status'])
                    ->with([
                        'employee_create' => withInfo(),
                    ]);
            }
        ]);

        if ($request->type === 'all') {
            FilterDepartmentHelper::applyFilterWithCreatedBy($result, $request, false);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->warehouse_export)) {
            $ids = WarehouseExport::where('code', 'like', '%'.$request->warehouse_export.'%')->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_export_id', $ids);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->product_name)) {
            $ids = WarehouseReImportLot::where('product_name', 'like', '%'.$request->product_name.'%')
                ->orWhere('code', 'like', '%'.$request->product_name.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        return $result;
    }

    function generateCode() {
        $this->code = "PNL-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id || auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canReExport() {
        return Auth::user()->id == $this->created_by && $this->status == 2;
    }
}
