<?php

namespace App\Model\Order;

use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Warehouse\Warehouse;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Redis;
use App\Employee;
use App\Model\Common\Company;
use \Carbon\Carbon;
use DB;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class ProductArrivedNotify2 extends BaseModel
{
    protected $table = 'product_arrived_notify2';

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if (\Auth::user()) {
                $model->company_id = \Auth::user()->info->company_id;
                $model->department_id = \Auth::user()->info->department_id;
                $model->part_id = \Auth::user()->info->part_id;
                $model->save();
            }
        });
    }

    public function products()
    {
        return $this->hasMany('App\Model\Order\ProductArrivedNotifyProduct2', 'parent_id', 'id');
    }

    public function product_details()
    {
        return $this->hasMany(ProductArrivedNotifyProductDetail2::class, 'product_arrived_notify2_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function invoice2()
    {
        return $this->belongsTo(Invoice2::class, 'invoice2_id', 'id');
    }

    public function promotions()
    {
        return $this->hasMany(ProductArrivedNotify2Promotion::class, 'product_arrived_notify2_id', 'id');
    }

    public function product_guarantees()
    {
        return $this->hasMany(ProductArrivedNotify2ProductGuarantee::class, 'product_arrived_notify2_id', 'id');
    }

    public static function getDataForShow($id)
    {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'products' => function ($q) {
                    $q->with([
                        'product',
                        'details' => function ($q1) {
                            $q1->with([
                                'order_request2' => function ($q3) {
                                    $q3->select(['id', 'code', 'created_by'])
                                        ->with([
                                            'employee_create' => withInfo(true)
                                        ]);
                                },
                                'customer'
                            ]);
                        }
                    ]);
                },
                'warehouse' => function ($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'promotions',
                'product_guarantees'
            ])
            ->first();
            $invoice2 = Invoice2::getDataForShow($result->invoice2_id);
            $result->invoice2 = $invoice2;
            $result->invoice_link = $result->invoice2->link ?? null;
            $result->contract_link = $result->invoice2->buy_contract2->link ?? null;
            $result->is_import_direct = (bool) $result->is_import_direct;
        return $result;
    }

    public static function getDataForImport($id)
    {
        $result = self::where('id', $id)->first();
        $invoice2 = Invoice2::getDataForShow($result->invoice2_id);
        $result->invoice2 = $invoice2;
        $result->is_import_direct = (bool) $result->is_import_direct;
        return $result;
    }

    public function getContractIdsAttribute()
    {
        $ids = ProductArrivedNotifyProductDetail2::where('product_arrived_notify2_id', $this->id)->pluck('buy_contract2_id')->toArray();
        return array_unique($ids);
    }

    public function getContractsAttribute()
    {
        return BuyContract2::whereIn('id', $this->contract_ids)->get();
    }

    public static function searchByFilter($request)
    {
        $result = self::with([
            'employee_create' => withInfo(),
            'warehouse' => function ($q) {
                $q->select(['id', 'name', 'code']);
            },
        ]);

        $assign_histories = AssignHistory::where(['company_id'=>auth()->user()->info->company_id, 'buy_employee_id'=>auth()->user()->id])->whereNull('employee_date_to')->get();
        $ids = [];
        foreach ($assign_histories as $item) {
            $parent_ids = ProductArrivedNotifyProduct2::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('parent_id')->toArray();
            $guarantee_parent_ids = ProductArrivedNotify2ProductGuarantee::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('product_arrived_notify2_id')->toArray();
            $promotion_parent_ids = ProductArrivedNotify2Promotion::whereHas('product', function($sql) use ($item) {
                $sql->where('brand_id', $item->brand_id)->where('manufacture_id', $item->manufactures_id);
            })->pluck('product_arrived_notify2_id')->toArray();
            foreach ($parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
            foreach ($guarantee_parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
            foreach ($promotion_parent_ids as $parent_id) {
                if (!in_array($parent_id, $ids)) {
                    $ids[] = $parent_id;
                }
            }
        }

        $department_ids = EmployeeManageDepartment::query()
                        ->where('employee_id', auth()->user()->id)
                        ->where('company_id', auth()->user()->info->company_id)
                        ->pluck('department_id')->toArray();

        if ($request->type = 'all'){
            if (auth()->user()->can('Xem phiếu báo hàng về mua nhập khẩu theo tổng công ty')) {
            } else if (auth()->user()->can('Xem phiếu báo hàng về mua nhập khẩu theo công ty')) {
                $result = $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem phiếu báo hàng về mua nhập khẩu theo phòng ban')) {
                $result = $result->whereIn('department_id', $department_ids);
            } else {
                $result = $result->where(function($sql) use ($ids) {
                    $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
                });
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', 1)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', 1);
                });
            });
        } else {
            $result = $result->where(function($sql) use ($ids) {
                $sql->whereIn('id', $ids)->orWhere('created_by', Auth::user()->id);
            });
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->department)) {
            $result = $result->whereIn('created_by', Department::getMembers($request->department));
        }

        if (!empty($request->company)) {
            $result = $result->whereIn('created_by', Company::getMembers($request->company));
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
        }

        if (!empty($request->supplier_id)) {
            $ids = Invoice2::query()->where('supplier_id', $request->supplier_id)->pluck('id');
            $result = $result->whereIn('invoice2_id', $ids);
        }

        if (!empty($request->invoice_code)) {
            $ids = Invoice2::query()->where('code', 'like', "%$request->invoice_code%")->pluck('id');
            $result = $result->whereIn('invoice2_id', $ids);
        }

        if (!empty($request->contract)) {
            $ids = Invoice2::query()->where('buy_contract2_code', 'like', "%$request->contract%")->pluck('id');
            $result = $result->whereIn('invoice2_id', $ids);
        }

        if (!empty($request->product)) {
            $ids = ProductArrivedNotifyProduct2::where('product_name', 'like', '%' . $request->product . '%')
                ->orWhere('code', 'like', '%' . $request->product . '%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->model_name)) {
            $ids = ProductArrivedNotifyProduct2::where('model_name', 'like', '%' . $request->model_name . '%')
            ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->all_barcodes)) {
            $ids = ProductArrivedNotifyProduct2::where('all_barcodes', 'like', '%' . $request->all_barcodes . '%')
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

    public function getRequestersAttribute()
    {
        $result = [];
        foreach ($this->products as $p) {
            foreach ($p->details as $d) {
                if ($d->type == 1) {
                    array_push($result, $d->order_request2->created_by);
                }
            }
        }
        return array_unique($result);
    }

    public function generateCode()
    {
        $this->code = "PBHV-" . generateCode(5, $this->id);
        $this->save();
    }

    public function canImport()
    {
        return $this->status == 2 && Auth::user()->id == $this->created_by;
    }

    public function canDelete()
    {
        return $this->status == 2 && auth()->user()->id == $this->created_by;
    }

    public function send()
    {
        $notifications = [];
        foreach (Warehouse::getStockerIds($this->warehouse_id) as $user) {
            $notification = [
                'url' => route("productArrivedNotify2.show", $this->id, false),
                'content' => Auth::user()->fullname . " đã gửi phiếu báo hàng về <b>" . $this->code . "</b>",
                'status' => 0,
                'receiver_id' => $user,
                'created_by' => Auth::user()->id,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ];
            array_push($notifications, $notification);
        }
        Notification::insert($notifications);

        $message = [
            'url' => route("productArrivedNotify2.show", $this->id, false),
            'content' => Auth::user()->fullname . " đã gửi phiếu báo hàng về <b>" . $this->code . "</b>",
            'sender_name' => Auth::user()->fullname,
            'sender_avatar' => Auth::user()->avatar,
            'status' => 0,
            'created_at' => Carbon::now()
        ];

        Redis::publish("thu_kho" . $this->warehouse_id, json_encode($message));

        foreach ($this->requesters as $user) {
            $notification = new Notification();
            $notification->url = route("productArrivedNotify2.show", $this->id, false);
            $notification->content = "Đã có hàng về cho yêu cầu đặt hàng của bạn";
            $notification->status = 0;
            $notification->receiver_id = $user;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $user, messageFromNotification($notification));
        }
    }

    public function getPrintData($data, $type = 'print')
    {
        $result = [];
        $result['HEADER'] = FacadesAuth::user()->info->company->header;
        $result['MA_PHIEU'] = $data->code;
        $result['SO_INVOICE'] = $data->invoice2->buy_contract2_code ?? '';
        $result['NGAY_TAO'] = Carbon::parse($data->created_at)->format("d/m/Y");
        $result['KHO_NHAN'] = $data->warehouse ? $data->warehouse->code. ' - ' . $data->warehouse->name : '';
        $result['NGAY_DU_KIEN_VE_KHO'] = Carbon::parse($data->expected_time)->format('d/m/Y');
        $result['SO_HOP_DONG'] = $data->invoice2->buy_contract2->code ?? '';
        $result['NGUOI_TAO'] = $data->employee_create->info->fullname;
        $result['GHI_CHU'] = $data->note;
        $result['CHI_TIET'] = $type == 'print' ? $this->getProductTable($data) : $this->getProductTableExcel($data);
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        if ($type == 'excel') {
            if ($data->products->count()) {
                $result['COLSPAN'] = 9;
                $result['WIDTH'] = 1060;
            } else {
                $result['COLSPAN'] = 4;
                $result['WIDTH'] = 570;
            }
        }
        return $result;
    }

    public function getProductTable($data)
    {
        $products = $data->products;
        $promotions = $data->invoice2->promotions;
        $product_guarantees = $data->invoice2->product_guarantees;
        $product_discrepancies = $data->invoice2->product_discrepancies;
        $stt = [
            '1' => 'I',
            '2' => 'II',
            '3' => 'III',
            '4' => 'IV',
            '5' => 'V',
        ];
        $stt_index = 1;

        $tableProducts = '';
        if ($products->count()) {
            $rows = '<b style="margin-bottom: 10px; display: block">' . $stt[$stt_index] . '. HÀNG HÓA</b>';
            foreach ($products as $index => $product) {
                $rowspan = count($product->details);
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; text-align: center" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word;" rowspan="' . $rowspan . '">';
                if ($product->pi_number) $rows = $rows . '<div><b>' . $product->pi_number . '</b></div>';
                if ($product->pi_date) $rows = $rows . '<div><b>' .  Carbon::parse($product->pi_date)->format("d/m/Y") . '</b></div>';
                $rows = $rows . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word;" rowspan="' . $rowspan . '">' . $product->model_name . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word;" rowspan="' . $rowspan . '">' . $product->all_barcodes . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word;" rowspan="' . $rowspan . '">';
                // $rows = $rows . '<div><b>' . $product->product_name . '</b></div>';
                $rows = $rows . '<div><b>' . $product->product->name . '</b></div>';
                $rows = $rows . '<div><b>' . $product->product->code . '</b></div>';
                $rows = $rows . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word;" rowspan="' . $rowspan . '">' . $product->unit_name . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; text-align: center" rowspan="' . $rowspan . '">' . $product->qty . '</td>';

                $detailShift = $product->details->shift();

                if ($detailShift->type == 1) {
                    $request = '<div>';
                    $request .= $detailShift->customer->code;
                    $request .= '<div>';
                    $request .= $detailShift->order_request2->code . '-' . $detailShift->order_request2->employee_create->info->fullname . '-' . $detailShift->order_request2->employee_create->info->department->code;
                    $request .= '<div><b>Tên khách:</b>' . $detailShift->customer_name . '</div>';
                    // $request .= '<div><b>Ngày cần:</b>' . $detailShift->date_needed . '</div>';
                    // $request .= '<div><b>Ghi chú:</b>' . $detailShift->request_note . '</div>';
                    $request .= '</div>';
                    $request .= '</div>';
                } elseif ($detailShift->type == 2) {
                    $request = 'Tồn kho';
                }

                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word;">' . $request . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . number_format($detailShift->qty) . '</td>';
                $rows = $rows . '</tr>';

                foreach ($product->details as $detail) {
                    if ($detail->type == 1) {
                        $request = '<div>';
                        $request .= $detail->customer->code ?? '';
                        $request .= '<div>';
                        $request .= $detail->order_request2->code . '-' . $detail->order_request2->employee_create->info->fullname . '-' . $detail->order_request2->employee_create->info->department->code;
                        $request .= '<div><b>Tên khách:</b>' . $detail->customer_name . '</div>';
                        // $request .= '<div><b>Ngày cần:</b>' . $detail->date_needed . '</div>';
                        // $request .= '<div><b>Ghi chú:</b>' . $detail->request_note . '</div>';
                        $request .= '</div>';
                        $request .= '</div>';
                    } elseif ($detail->type == 2) {
                        $request = 'Tồn kho';
                    }

                    $rows = $rows . '<tr>';
                    $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word;">' . $request . '</td>';
                    $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . number_format($detail->qty) . '</td>';
                    $rows = $rows . '</tr>';
                }
            }

            $tableProducts = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:100px"><b>PI</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:100px"><b>Model</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:100px"><b>Code đặt hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:200px"><b>Hàng hóa</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:70px"><b>ĐVT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:70px"><b>Tổng SL</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:300px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:70px"><b>SL</b></td>
                    </tr>
                </thead>
                <tbody>'
                    . $rows .
                    '</tbody>
            </table>';

            $stt_index++;
        }

        $tablePromotions = '';
        if ($promotions->count()) {
            $rowsPromotions = '<b style="margin-bottom: 10px; margin-top:10px; display: block">' . $stt[$stt_index] . '. HÀNG KHUYẾN MẠI</b>';
            foreach ($promotions as $indexPromotion => $promotion) {
                $annex_qty = 0;
                foreach ($promotion->annex_addition_json as $val) {
                    $annex_qty += $val->qty;
                }

                $rowsPromotions = $rowsPromotions . '<tr>';
                $rowsPromotions = $rowsPromotions . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($indexPromotion + 1) . '</td>';
                $stringProduct = '';
                $stringQty = '';
                $stringProduct .= '<div><b>' . $promotion->product_name . '</b></div>';
                $stringProduct .= '<div><b>Tên TV: </b>' . $promotion->product->name . '</div>';
                $stringProduct .= '<div><b>Mã hàng: </b>' . $promotion->product->code . '</div>';
                $stringQty .= '<div><b>Hợp đồng: </b>' . ($promotion->qty - $annex_qty). '</div>';

                $rowsPromotions = $rowsPromotions . '<td style="vertical-align: center; word-wrap: break-word;">' . $stringProduct . '</td>';
                $rowsPromotions = $rowsPromotions . '<td style="vertical-align: center; word-wrap: break-word;">' . $promotion->unit_name . '</td>';
                $rowsPromotions = $rowsPromotions . '<td style="vertical-align: center; word-wrap: break-word;">' . $promotion->qty . $stringQty . '</td>';


            }

            $tablePromotions = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Hàng hóa</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                    </tr>
                </thead>
                <tbody>'
                    . $rowsPromotions .
                    '</tbody>
            </table>';

            $stt_index++;
        }

        $tableGuarantees = '';
        if ($product_guarantees->count()) {
            $rowsGuarantees = '<b style="margin-bottom: 10px; margin-top:10px; display: block">' . $stt[$stt_index] . '. HÀNG BẢO HÀNH</b>';
            foreach ($product_guarantees as $indexG => $guarantee) {
                $annex_qty = 0;
                foreach ($guarantee->annex_addition_json as $val) {
                    $annex_qty += $val->qty;
                }

                $rowsGuarantees = $rowsGuarantees . '<tr>';
                $rowsGuarantees = $rowsGuarantees . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($indexG + 1) . '</td>';
                $stringProduct = '';
                $stringQty = '';
                $stringProduct .= '<div><b>' . $guarantee->product_name . '</b></div>';
                $stringProduct .= '<div><b>Tên TV: </b>' . $guarantee->product->name . '</div>';
                $stringProduct .= '<div><b>Mã hàng: </b>' . $guarantee->product->code . '</div>';
                $stringQty .= '<div><b>Hợp đồng: </b>' . ($guarantee->qty - $annex_qty) . '</div>';

                $rowsGuarantees = $rowsGuarantees . '<td style="vertical-align: center; word-wrap: break-word;">' . $stringProduct . '</td>';
                $rowsGuarantees = $rowsGuarantees . '<td style="vertical-align: center; word-wrap: break-word;">' . $guarantee->unit_name . '</td>';
                $rowsGuarantees = $rowsGuarantees . '<td style="vertical-align: center; word-wrap: break-word;">' . $guarantee->qty . $stringQty . '</td>';


            }
            $tableGuarantees = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Hàng hóa</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                    </tr>
                </thead>
                <tbody>'
                    . $rowsGuarantees .
                    '</tbody>
            </table>';

            $stt_index++;
        }

        $tableDiscrepancies = '';
        if ($product_discrepancies->count()) {
            $rowsDiscrepancies = '<b style="margin-bottom: 10px; margin-top:10px; display: block">' . $stt[$stt_index] . '. HÀNG THỪA THIẾU</b>';
            foreach ($product_discrepancies as $indexG => $discrepancy) {
                $annex_qty = 0;
                foreach ($discrepancy->annex_addition_json as $val) {
                    $annex_qty += $val->qty;
                }

                $rowsDiscrepancies = $rowsDiscrepancies . '<tr>';
                $rowsDiscrepancies = $rowsDiscrepancies . '<td style="vertical-align: center; word-wrap: break-word; text-align: center">' . ($indexG + 1) . '</td>';
                $stringProduct = '';
                $stringQty = '';
                $stringProduct .= '<div><b>' . $discrepancy->product_name . '</b></div>';
                $stringProduct .= '<div><b>Tên TV: </b>' . $discrepancy->product->name . '</div>';
                $stringProduct .= '<div><b>Mã hàng: </b>' . $discrepancy->product->code . '</div>';
                $stringQty .= '<div><b>Hợp đồng: </b>' . ($discrepancy->qty - $annex_qty) . '</div>';

                $rowsDiscrepancies = $rowsDiscrepancies . '<td style="vertical-align: center; word-wrap: break-word;">' . $stringProduct . '</td>';
                $rowsDiscrepancies = $rowsDiscrepancies . '<td style="vertical-align: center; word-wrap: break-word;">' . $discrepancy->unit_name . '</td>';
                $rowsDiscrepancies = $rowsDiscrepancies . '<td style="vertical-align: center; word-wrap: break-word;">' . $discrepancy->qty . $stringQty . '</td>';


            }
            $tableDiscrepancies = '<table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center; width:50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>Hàng hóa</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; text-align: center"><b>SL</b></td>
                    </tr>
                </thead>
                <tbody>'
                    . $rowsDiscrepancies .
                    '</tbody>
            </table>';

            $stt_index++;
        }

        return $tableProducts . $tablePromotions . $tableGuarantees . $tableDiscrepancies;
    }

    public function getProductTableExcel($data)
    {
        $rows = '';
        $products = $data->products;
        $promotions = $data->invoice2->promotions;
        $product_guarantees = $data->invoice2->product_guarantees;
        $product_discrepancies = $data->invoice2->product_discrepancies;

        $stt_index = 1;
        $stt = [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',

        ];

        $tableProducts = '';
        if ($products->count()) {
            foreach ($products as $index => $product) {
                $rowspan = count($product->details);
                $rows = $rows . '<tr>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center"  rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"  rowspan="' . $rowspan . '">';
                if ($product->pi_number) $rows = $rows . '<span style="font-weight: bold">Số PI: </span> <span>'.$product->pi_number.'</span><br>';
                if ($product->pi_date) $rows = $rows . '<span style="font-weight: bold">Ngày PI: </span> <span>' .Carbon::parse($product->pi_date)->format('d/m/Y'). '</span><br>';
                $rows = $rows . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; "  rowspan="' . $rowspan . '">' . $product->model_name . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; "  rowspan="' . $rowspan . '">' . $product->all_barcodes . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; width:350px"  rowspan="' . $rowspan . '">';
                $rows = $rows . '<span style="font-weight: bold">Tên TV: </span>'. str_replace('&', ' &amp; ', $product->product->name)  .'<br>';
                $rows = $rows . '<span style="font-weight: bold">Mã hàng: </span>'. str_replace('&', ' &amp; ',  $product->product->code) .'<br>';
                $rows = $rows . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"  rowspan="' . $rowspan . '">' . $product->unit_name. '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;"  rowspan="' . $rowspan . '">' . $product->qty . '</td>';

                $request = '';
                $detailShift = $product->details->shift();
                if ($detailShift->type == 1) {
                    $request = '<div>';
                    $request .= $detailShift->customer->code ?? '';
                    $request .= '<div>';
                    $request .= $detailShift->order_request2->code .'-'.$detailShift->order_request2->employee_create->info->fullname.'-'.$detailShift->order_request2->employee_create->info->department->code;
                    $request .= 'Tên khách:'. str_replace('&', ' &amp; ', $detailShift->customer_name) .'<br>';
                    // $request .= 'Ngày cần:'. Carbon::parse($detailShift->date_needed)->format('d/m/Y') .'<br>';
                    // $request .= 'Ghi chú:'. $detailShift->request_note .'<br>';

                    $request .= '</div>';
                    $request .= '</div>';
                } elseif ($detailShift->type == 2) {
                    $request = 'Tồn kho';
                }

                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $request . '</td>';
                $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $detailShift->qty . '</td>';
                $rows = $rows . '</tr>';

                foreach ($product->details as $detail) {
                    if ($detail->type == 1) {
                        $request = '<div>';
                        $request .= $detail->customer->code ?? '';
                        $request .= '<div>';
                        $request .= $detail->order_request2->code .'-'.$detail->order_request2->employee_create->info->fullname.'-'.$detail->order_request2->employee_create->info->department->code .'<br>';
                        $request .= 'Tên khách:'. str_replace('&', ' &amp; ', $detail->customer_name) .'<br>';
                        // $request .= 'Ngày cần:'. Carbon::parse($detail->date_needed)->format('d/m/Y') .'<br>';
                        // $request .= 'Ghi chú:'. $detail->request_note .'<br>';
                        $request .= '</div>';
                        $request .= '</div>';
                    } elseif ($detail->type == 2) {
                        $request = 'Tồn kho';
                    }

                    $rows = $rows . '<tr>';
                    $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $request . '</td>';
                    $rows = $rows . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $detail->qty . '</td>';
                    $rows = $rows . '</tr>';
                }
            }

            $tableProducts = '
            <table style="width:100%">
                <tr>
                    <td colspan="9"><b>'.$stt[$stt_index].'. HÀNG HÓA</b></td>
                </tr>
            </table>
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:100px"><b>PI</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:100px"><b>Model</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:100px"><b>Code đặt hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:200px"><b>Hàng hóa</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:70px"><b>ĐVT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:70px"><b>Tổng SL</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:300px"><b>Khách hàng</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:70px"><b>SL</b></td>
                    </tr>
                </thead>
                <tbody>'
                . $rows .
                '</tbody>
            </table>';
            $stt_index++;
        }


        $tablePromotions = '';
        if ($promotions->count()) {
            $rowsPromotions = '';
            foreach ($promotions as $indexPromotion => $promotion) {
                $annex_qty = 0;
                foreach ($promotion->annex_addition_json as $val) {
                    $annex_qty += $val->qty;
                }

                $rowsPromotions = $rowsPromotions . '<tr>';
                $rowsPromotions = $rowsPromotions . '<td style="border: 1px solid black; vertical-align: center; word-wrap: break-word; text-align: center">' . ($indexPromotion + 1) . '</td>';
                $stringProduct = '';
                $stringQty = '';
                $stringProduct .= '<div><b>' . $promotion->product_name . '</b></div><br>';
                $stringProduct .= '<div><b>Tên TV: </b>' . $promotion->product->name . '</div><br>';
                $stringProduct .= '<div><b>Mã hàng: </b>' . $promotion->product->code . '</div><br>';
                $stringQty .= '<div><b>Hợp đồng: </b>' . ($promotion->qty - $annex_qty). '</div>';

                $rowsPromotions = $rowsPromotions . '<td style="border: 1px solid black;  width:350px; vertical-align: center; word-wrap: break-word; text-align: center">';
                $rowsPromotions = $rowsPromotions . $stringProduct;
                $rowsPromotions = $rowsPromotions . '</td>';

//                $rowsPromotions = $rowsPromotions . '<td style="border: 1px solid black; vertical-align: center">' . $stringProduct . '</td>';
                $rowsPromotions = $rowsPromotions . '<td style="border: 1px solid black; vertical-align: center; word-wrap: break-word;">' . $promotion->unit_name . '</td>';
                $rowsPromotions = $rowsPromotions . '<td style="border: 1px solid black; vertical-align: center; word-wrap: break-word;">' . $promotion->qty .'<br>'. $stringQty . '</td>';


            }

            $tablePromotions = '
            <table style="width:100%">
                <tr>
                    <td colspan="9"><b>'.$stt[$stt_index].'. KHUYẾN MÃI</b></td>
                </tr>
            </table>
            <table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center; width:50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center; width:350px"><b>Hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center; width:70px"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center; width:100px"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
                . $rowsPromotions .
                '</tbody>
        </table>';
        $stt_index++;
        }

        $tableGuarantees = '';
        if ($product_guarantees->count()) {
            $rowsGuarantees = '';
            foreach ($product_guarantees as $indexG => $guarantee) {
                $annex_qty = 0;
                foreach ($guarantee->annex_addition_json as $val) {
                    $annex_qty += $val->qty;
                }

                $rowsGuarantees = $rowsGuarantees . '<tr>';
                $rowsGuarantees = $rowsGuarantees . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">' . ($indexG + 1) . '</td>';
                $stringProduct = '';
                $stringQty = '';
                $stringProduct .= '<div><b>' . $guarantee->product_name . '</b></div><br>';
                $stringProduct .= '<div><b>Tên TV: </b>' . $guarantee->product->name . '</div><br>';
                $stringProduct .= '<div><b>Mã hàng: </b>' . $guarantee->product->code . '</div><br>';
                $stringQty .= '<div><b>Hợp đồng: </b>' . ($guarantee->qty - $annex_qty) . '</div>';

                $rowsGuarantees = $rowsGuarantees . '<td style="border: 1px solid black;  width:350px">';
                $rowsGuarantees = $rowsGuarantees . $stringProduct;
                $rowsGuarantees = $rowsGuarantees . '</td>';

//                $rowsGuarantees = $rowsGuarantees . '<td style="border: 1px solid black; vertical-align: center">' . $stringProduct . '</td>';
                $rowsGuarantees = $rowsGuarantees . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $guarantee->unit_name . '</td>';
                $rowsGuarantees = $rowsGuarantees . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $guarantee->qty .'<br>'. $stringQty . '</td>';


            }
            $tableGuarantees = '
            <table style="width:100%">
            <tr>
                <td colspan="9"><b>'.$stt[$stt_index].'. HÀNG BẢO HÀNH</b></td>
            </tr>
        </table>
            <table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center; width:50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center; width:350px"><b>Hàng hóa</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center; width:70px"><b>ĐVT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;text-align: center; width:100px"><b>SL</b></td>
                </tr>
            </thead>
            <tbody>'
                . $rowsGuarantees .
                '</tbody>
        </table>';
        $stt_index++;
        }

        $tableDiscrepancies = '';
        if ($product_discrepancies->count()) {
            $rowsDiscrepancies = '';
            foreach ($product_discrepancies as $indexG => $discrepancy) {
                $annex_qty = 0;
                foreach ($discrepancy->annex_addition_json as $val) {
                    $annex_qty += $val->qty;
                }

                $rowsDiscrepancies = $rowsDiscrepancies . '<tr>';
                $rowsDiscrepancies = $rowsDiscrepancies . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center">' . ($indexG + 1) . '</td>';
                $stringProduct = '';
                $stringQty = '';
                $stringProduct .= '<div><b>' . $discrepancy->product_name . '</b></div><br>';
                $stringProduct .= '<div><b>Tên TV: </b>' . $discrepancy->product->name . '</div><br>';
                $stringProduct .= '<div><b>Mã hàng: </b>' . $discrepancy->product->code . '</div><br>';
                $stringQty .= '<div><b>Hợp đồng: </b>' . ($discrepancy->qty - $annex_qty) . '</div>';

                $rowsDiscrepancies = $rowsDiscrepancies . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $stringProduct . '</td>';
                $rowsDiscrepancies = $rowsDiscrepancies . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $discrepancy->unit_name . '</td>';
                $rowsDiscrepancies = $rowsDiscrepancies . '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black;">' . $discrepancy->qty .'<br>'. $stringQty . '</td>';


            }
            $tableDiscrepancies = '<table style="width: 100%;">
            <tr>
                <td colspan="9"><b>'.$stt[$stt_index].'. HÀNG THỪA THIẾU</b></td>
            </tr>
            </table>
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:50px"><b>STT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:350px"><b>Hàng hóa</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:70px"><b>ĐVT</b></td>
                        <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width:100px"><b>SL</b></td>
                    </tr>
                </thead>
                <tbody>'
                    . $rowsDiscrepancies .
                    '</tbody>
            </table>';

            $stt_index++;
        }

        return $tableProducts . $tablePromotions . $tableGuarantees . $tableDiscrepancies;
    }

    public function syncProducts($products) {
        if (isset($products)) {
            foreach ($products as $p) {
                $root_product = Product::find($p['product_id']);
                $unit = Unit::find($p['unit_id']);
                $product = new ProductArrivedNotifyProduct2();
                $product->parent_id = $this->id;
                $product->product_id = $p['product_id'];
                $product->product_name = $root_product->english_name;
                $product->unit_id = $p['unit_id'];
                $product->unit_name = $unit->name;
                $product->model_id = $root_product->model_id;
                $product->model_name = $root_product->model->name;
                $product->brand_id = $root_product->brand_id;
                $product->brand_name = $root_product->brand->name;
                $product->code = $root_product->code;
                $product->all_barcodes = $root_product->all_barcodes;
                $product->hs_code = $root_product->hs_code;
                $product->qty = $p['qty'];
                $product->pi_number = $p['pi_number'];
                $product->pi_date = $p['pi_date'];
                $product->invoice_product2_id = $p['invoice_product2_id'];
                $product->save();
                foreach ($p['details'] as $d) {
                    $customer = Customer::query()->find($d['customer_id'] ?? 0);
                    $detail = new ProductArrivedNotifyProductDetail2();
                    $detail->parent_id = $product->id;
                    $detail->invoice_detail2_id = $d['invoice_detail2_id'];
                    $invoice_detail2 = InvoiceProductDetail2::query()->find($detail->invoice_detail2_id);
                    $detail->order_request_detail2_id = $invoice_detail2->contract_detail->order_request_detail2_id ?? null;
                    $detail->product_arrived_notify2_id = $this->id;
                    $detail->order_request2_id = $d['order_request2_id'] ?? null;
                    $detail->product_id = $product->product_id;
                    $detail->unit_id = $product->unit_id;
                    $detail->customer_id = $d['customer_id'] ?? null;
                    $detail->customer_name = $customer->fullname ?? null;
                    $detail->qty = $d['qty'];
                    $detail->request_note = $d['request_note'];
                    $detail->date_needed = $d['date_needed'];
                    $detail->type = $d['type'];
                    $detail->save();

                    $order_request_detail = $detail->order_request_detail2;
                    if ($order_request_detail) {
                        // lưu ngày về cảng thực tế
                        $root_order_request_detail = $order_request_detail->root_detail;
                        $root_order_request_detail->expected_port_real = Carbon::now();
                        $root_order_request_detail->save();
                    }

                    // lưu tồn kho đang về về phiếu yêu cầu đặt hàng gốc
                    if ($detail->type == 2) {
                        $order_request_product = OrderRequestProduct2::query()->where('parent_id', $detail->order_request2_id)
                        ->where('product_id', $detail->product_id)->first();
                        if ($order_request_product) {
                            $root_order_request_product = $order_request_product->root_order_request_product;
                            if ($root_order_request_product) {
                                $root_order_request_product->stock_incoming_invoice -= $detail->qty;
                                $root_order_request_product->stock_incoming_product_arrived_notify += $detail->qty;
                                $root_order_request_product->save();
                            }
                        } 

                    }
                }

            }
        }


    }

    public function syncPromotions($promotions) {
        if ($promotions) {
            foreach($promotions as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new ProductArrivedNotify2Promotion();
                $p->product_arrived_notify2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->annex_addition_json = $pro['annex_addition_json'] ?? null;
                $p->save();
            }
        }

    }

    public function syncProductGuarantees($product_guarantees) {
        if ($product_guarantees) {
            foreach($product_guarantees as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new ProductArrivedNotify2ProductGuarantee();
                $p->product_arrived_notify2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->annex_addition_json = $pro['annex_addition_json'] ?? null;
                $p->save();
            }
        }

    }

    public function syncProductDiscrepancies($product_discrepancies) {
        if ($product_discrepancies) {
            foreach($product_discrepancies as $pro) {
                $product = Product::find($pro['product_id']);
                $unit = Unit::find($pro['unit_id']);
                $p = new ProductArrivedNotify2ProductDiscrepancy();
                $p->product_arrived_notify2_id = $this->id;
                $p->product_id = $product->id;
                $p->product_name = $product->english_name;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->english_name ?? $unit->name;
                $p->model_id = $product->model_id;
                $p->model_name = $product->model->name;
                $p->product_code = $product->code;
                $p->all_barcodes = $product->all_barcodes;
                $p->qty = $pro['qty'];
                $p->annex_addition_json = $pro['annex_addition_json'] ?? null;
                $p->save();
            }
        }

    }
}
