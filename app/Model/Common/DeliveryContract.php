<?php

namespace App\Model\Common;
use App\BaseModel;
use App\Product;
use App\Employee;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\CustomClasses\Report;

class DeliveryContract extends BaseModel
{
    public const HOP_DONG = 1;
    public const PHU_LUC = 2;

    public function vehicles() {
        return $this->hasMany(DeliveryContractVehicle::class, 'parent_id', 'id');
    }

    public function roads() {
        return $this->hasMany(DeliveryContractVehiclePayloadRoad::class, 'delivery_contract_id', 'id');
    }

    public function annexes() {
        return $this->hasMany(self::class, 'parent_contract_id', 'id');
    }

    public function supplier () {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function approver () {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    public function parent_contract () {
        return $this->belongsTo(self::class, 'parent_contract_id', 'id');
    }

	public function identity_card_province () {
        return $this->belongsTo('App\Model\Common\Province', 'identity_card_place', 'id');
    }

    public function warehouses() {
        return $this->belongsToMany('App\Model\Warehouse\Warehouse', 'App\Model\Common\DeliveryContractHasWarehouse', 'delivery_contract_id', 'warehouse_id');
    }

    public function priceListValid() {
        return $this->belongsTo(PriceListValidDelivery::class, 'price_list_valid_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'parent_contract' => function($q) {
                    $q->select(['id', 'code']);
                },
                'warehouses',
                'vehicles' => function($q1) {
                    $q1->with([
                        'payloads' => function($q2) {
                            $q2->with([
                                'roads' => function($q3) {
                                    $q3->with('road');
                                }
                            ]);
                        }
                    ]);
                },
                'employee_create' => withInfo()
            ])
            ->firstOrFail();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'parent_contract' => function($q) {
                    $q->select(['id', 'code']);
                },
                'warehouses',
                'vehicles' => function($q1) {
                    $q1->with([
                        'payloads' => function($q2) {
                            $q2->with([
                                'roads' => function($q3) {
                                    $q3->with([
                                        'road' => function($q4) {
                                            $q4->select(['id', 'name']);
                                        }
                                    ]);
                                },
                                'vehicle_payload' => function($q3) {
                                    $q3->select(['id', 'name']);
                                }
                            ]);
                        },
                        'vehicle_category' => function($q2) {
                            $q2->select(['id', 'name']);
                        }
                    ]);
                },
                'employee_create' => withInfo(),
                'priceListValid',
            ])
            ->firstOrFail();
    }

    public static function getDataForAnnex($id) {
        return self::where('id', $id)
            ->with([
                'warehouses',
            ])
            ->firstOrFail();
    }

    public function syncDetails($vehicles, $roads) {
        foreach($this->vehicles as $v) {
            $v->selfRemove();
        }
        foreach($vehicles as $vehicle) {
            $v = new DeliveryContractVehicle();
            $v->parent_id = $this->id;
            $v->vehicle_category_id = $vehicle['vehicle_category_id'];
            $v->save();
            $v->syncPayloads($vehicle['payloads'], $roads);
        }
    }

    public function getWarehousesNameAttribute() {
        $result = [];
        foreach($this->warehouses as $w) {
            array_push($result, $w->name);
        }
        return join(', ', $result);
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'supplier' => function($q) {
                $q->select(['id', 'fullname']);
            },
            'warehouses' => function($q) {
                $q->select(['warehouses.id', 'warehouses.name']);
            },
            'parent_contract' => function($q) {
                $q->select(['id', 'code']);
            },
            'approver' => withInfo(),
            'employee_create' => withInfo(),
        ]);

        if ($request->type == 'all') {
            $result = $result->where('status', '!=', 3);
        } else if ($request->type == 'can_annex') {
            $result = $result->where('created_by', Auth::user()->id)->active();
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->supplier)) {
            $result = $result->where('supplier_id', $request->supplier);
        }

        if (!empty($request->warehouse)) {
            $ids = DeliveryContractHasWarehouse::where('warehouse_id', $request->warehouse)->pluck('delivery_contract_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status) || $request->status === '0') {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function getPrintDataAttribute($value)
    {
        $result = [];
		$company = $this->employee_create->info->company;
		$supplier = $this->supplier;
        $result['SO_HOP_DONG'] = $this->type == self::HOP_DONG ? $this->code : $this->parent_contract->code;
		$result['SO_PHU_LUC'] = $this->type == self::PHU_LUC ? $this->code : '';
        $result['LOGO'] = $company->logo;
        $result['CONG_TY'] = $company->name;
		$result['TEN_CONG_TY'] = $company->name;
        $result['DIA_CHI_CONG_TY'] = $company->address;
		$result['DIEN_THOAI_CONG_TY'] = $company->phone;
		$result['FAX_CONG_TY'] = $company->fax;
		$result['STK_CONG_TY'] = $this->company_account_number;
		$result['NGAN_HANG_CONG_TY'] = $this->company_bank_name.' - Chi nhánh '.$this->company_bank_branch;
		$result['MST_CONG_TY'] = $company->tax_code;
		$result['DAI_DIEN_CONG_TY'] = $company->deputy_name;
		$result['CHUC_VU_DAI_DIEN_CONG_TY'] = $company->deputy_role_obj->display_name;
		$result['NCC'] = $supplier->fullname;
		$result['DIA_CHI_NCC'] = $this->supplier_address;
		$result['DIEN_THOAI_NCC'] = $supplier->mobile;
		$result['FAX_NCC'] = $supplier->fax;
		$result['STK_NCC'] = $this->supplier_account_number;
		$result['NGAN_HANG_NCC'] = $this->supplier_bank;
		$result['MST_NCC'] = $supplier->tax_code;
		$result['DAI_DIEN_NCC'] = $this->deputy_name;
		$result['CHUC_VU_DAI_DIEN_NCC'] = $this->deputy_role;
		$result['CMT'] = $this->identity_card_number;
		$result['NGAY_CAP_CMT'] = Carbon::parse($this->identity_card_date)->format('d/m/Y');
		$result['NOI_CAP_CMT'] = $this->identity_card_province ? $this->identity_card_province->name : '';
        $result['KHO_XUAT_PHAT'] = $this->warehouses_name;
        $result['KM_VUOT_TROI'] = formatCurrency($this->min_extra_km);
        $result['CHI_TIET'] = $this->details_table;
        return $result;
    }

    public function getDetailsTableAttribute() {
        $data = '';

        $roads = $this->vehicles[0]->payloads[0]->roads;

        foreach ($roads as $index => $r) {
            $data .= '<tr  style=" border: 1px solid black">';
            $data .= '<td style=" border: 1px solid black">'.$r->road->name.'</td>';
            $data .= '<td style=" border: 1px solid black">'.$r->km.'</td>';
            foreach ($this->vehicles as $v) {
                foreach ($v->payloads as $p) {
                    $data .= '<td style="text-align: right; border: 1px solid black">'.formatCurrency($p->roads[$index]->cost).'</td>';
                }
            }
            $data .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <th rowspan="2" style=" border: 1px solid black; width: 200px">Tuyến đường</th>
                    <th rowspan="2" style=" border: 1px solid black; width: 80px">Số km</th>';
        foreach ($this->vehicles as $v) {
            $result .= '<th colspan="'.count($v->payloads).'" style=" border: 1px solid black; width: 120px">'.$v->vehicle_category->name.'</th>';
        }
        $result .= '</tr>';

        $result .= '<tr>';
        foreach ($this->vehicles as $v) {
            foreach ($v->payloads as $p) {
                $result .= '<th style=" border: 1px solid black; width: 120px">'.$p->vehicle_payload->name.'</th>';
            }
        }
        $result .= '</tr>';

        $result .= '<tr>';
        $result .= '<th style=" border: 1px solid black">Giá cước vượt trội</th><th style="border: 1px solid black">-</th>';
        foreach ($this->vehicles as $v) {
            foreach ($v->payloads as $p) {
                $result .= '<th style="text-align: right; border: 1px solid black">'.formatCurrency($p->extra_price).'</th>';
            }
        }
        $result .= '</tr>';

        $result .= '</thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;
    }


    public function generateCode() {
        if ($this->type == self::HOP_DONG) $this->code = "HĐVC-".generateCode(5, $this->id);
        else if ($this->type == self::PHU_LUC) {
            $parent = $this->parent_contract;
            $this->code = $parent->code.":PL-".generateCode(2, count($parent->annexes) + 1);
        }
        $this->save();
    }

    public function canEdit() {
        return $this->type == self::HOP_DONG && Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function canAnnex() {
        return $this->type == self::HOP_DONG && Auth::user()->id == $this->created_by && $this->status == 1;
    }

    public function canAnnexEdit() {
        return $this->type == self::PHU_LUC && Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function canApprove() {
        return Auth::user()->can('Duyệt giá vận chuyển') && $this->status == 2;
    }

    public function canUpdateWarehouse() {
        return $this->type == self::HOP_DONG && Auth::user()->id == $this->created_by && $this->status == 1;
    }

    public function canDelete() {
        return Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function send() {
        $name = 'hợp đồng vận chuyển';
        if ($this->type == self::PHU_LUC) $name = 'phụ lục hợp đồng vận chuyển';
        foreach(Employee::withPermission('Duyệt giá vận chuyển') as $user) {
            $notification = new Notification();
            $notification->url = route("deliveryContract.show", $this->id, false);
            $notification->content = Auth::user()->fullname." vừa tạo $name: <b>".$this->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $user;
            $notification->created_by = Auth::user()->id;
            $notification->save();

            Redis::publish("user_notification_".$user, messageFromNotification($notification));
        }
    }

    public function approve() {
        $name = 'hợp đồng vận chuyển';
        if ($this->type == self::PHU_LUC) $name = 'phụ lục hợp đồng vận chuyển';

        $notification = new Notification();
        $notification->url = route("deliveryContract.show", $this->id, false);
        if ($this->status == 1) $notification->content = Auth::user()->fullname." vừa duyệt $name: <b>".$this->code."</b>";
        else if ($this->status == 3) $notification->content = Auth::user()->fullname." không duyệt $name: <b>".$this->code."</b>";
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;
        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));

        if ($this->status == 1) {
            if ($this->type == self::HOP_DONG) {
                $this->final_min_extra_km = $this->min_extra_km;
                $this->save();
                foreach ($this->roads as $road) {
                    $r = new FinalDeliveryContractVehiclePayloadRoad();
                    $r->delivery_contract_id = $road->delivery_contract_id;
                    $r->road_id = $road->road_id;
                    $r->km = $road->km;
                    $r->cost = $road->cost;
                    $r->extra_price = $road->parent->extra_price;
                    $r->vehicle_category_id = $road->vehicle_category_id;
                    $r->vehicle_payload_id = $road->vehicle_payload_id;
                    $r->save();
                }
            } else if ($this->type == self::PHU_LUC) {
                $this->parent_contract->final_min_extra_km = $this->min_extra_km;
                $this->parent_contract->save();
                foreach ($this->roads as $road) {
                    $r = FinalDeliveryContractVehiclePayloadRoad::where('delivery_contract_id', $this->parent_contract_id)
                        ->where('road_id', $road->road_id)
                        ->where('vehicle_category_id', $road->vehicle_category_id)
                        ->where('vehicle_payload_id', $road->vehicle_payload_id)
                        ->first();
                    if (!$r) {
                        $r = new FinalDeliveryContractVehiclePayloadRoad();
                        $r->delivery_contract_id = $this->parent_contract_id;
                        $r->road_id = $road->road_id;
                        $r->vehicle_category_id = $road->vehicle_category_id;
                        $r->vehicle_payload_id = $road->vehicle_payload_id;
                    }
                    $r->km = $road->km;
                    $r->cost = $road->cost;
                    $r->extra_price = $road->parent->extra_price;
                    $r->save();
                }
            }
        }
    }

    public function getPrintTemplateAttribute() {
        $template = fillReport($this->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

	public function getPrintListTemplateAttribute() {
		$template = ReportTemplate::find(ReportTemplate::BANG_KE_GIA_CUOC_VAN_CHUYEN);
        $template = fillReport($template->template, $this->print_data);
        $template = clearNull($template);
        return $template;
    }

    /**
     * @param array $warehouses_ids
     * đóng các hđ của nhà cung cấp khi duyệt, thêm kho
     * điều kiện: chỉ đóng các hợp đồng có cùng kho hoặc cùng xe
     */
    public function closeContract(array $warehouses_ids = []) {
        if($this->parent_contract_id) {
            $parent_contract = $this->parent_contract;
            $delivery_contract_ids = array_merge([$parent_contract->id], $parent_contract->annexes->pluck('id')->toArray());
        } else {
            $delivery_contract_ids = array_merge([$this->id], $this->annexes->pluck('id')->toArray());
        }

        $delivery_contracts_supplier = self::query()
            ->where('supplier_id', $this->supplier_id)
            ->whereNotIn('id', $delivery_contract_ids)
            ->get();

        if(count($warehouses_ids) == 0) {
            $warehouses_ids = $this->warehouses->pluck('id')->toArray();
        }

//        $vehicle_category_ids_object = $this->vehicles->pluck('vehicle_category_id')->toArray();

        $delivery_ids_close = [];
        // cùng kho nhưng khác xe vẫn đc
        foreach ($delivery_contracts_supplier as $d) {
            $ware_ids = $d->warehouses->pluck('id')->toArray();
//            $vehicle_category_ids = $d->vehicles->pluck('vehicle_category_id')->toArray();

            if((count(array_diff($warehouses_ids, $ware_ids)) != count($warehouses_ids))) {
                if($d->annexes()->count() > 0) {
                    array_push($delivery_ids_close, $d->id);
                    foreach ($d->annexes as $annex_close) {
                        array_push($delivery_ids_close, $annex_close->id);
                    }
                } else {
                    array_push($delivery_ids_close, $d->id);
                }
            }
        }

        self::query()->where('supplier_id', $this->supplier_id)
            ->whereNotIn('id', $delivery_contract_ids)
            ->whereIn('id', $delivery_ids_close)
            ->update(['status' => 4]);
    }
}
