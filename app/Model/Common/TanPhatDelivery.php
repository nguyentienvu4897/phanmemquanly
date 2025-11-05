<?php

namespace App\Model\Common;
use App\BaseModel;
use App\Product;
use App\Employee;
use Auth;
use \Carbon\Carbon;

class TanPhatDelivery extends BaseModel
{

    public function vehicles() {
        return $this->hasMany('App\Model\Common\TanPhatDeliveryVehicle', 'parent_id', 'id');
    }

    public function warehouses() {
        return $this->belongsToMany('App\Model\Warehouse\Warehouse', 'App\Model\Common\TanPhatDeliveryHasWarehouse', 'tan_phat_delivery_id', 'warehouse_id');
    }

    public function company () {
        return $this->belongsTo('App\Model\Common\Company', 'company_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'warehouses',
                'vehicles' => function($q1) {
                    $q1->with([
                        'payloads' => function($q2) {
                            $q2->with([
                                'roads'
                            ]);
                        }
                    ]);
                },
            ])
            ->firstOrFail();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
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
            ])
            ->firstOrFail();
    }

    public function syncDetails($vehicles, $roads) {
        foreach($this->vehicles as $v) {
            $v->selfRemove();
        }
        foreach($vehicles as $vehicle) {
            $v = new TanPhatDeliveryVehicle();
            $v->parent_id = $this->id;
            $v->vehicle_category_id = $vehicle['vehicle_category_id'];
            $v->save();
            $v->syncPayloads($vehicle['payloads'], $roads);
        }
    }

    public function getWarehousesNameAttribute() {
        $result = [];
        foreach($this->warehouses as $w) {
            array_push($result, $w->code.' - '.$w->name);
        }
        return join(', ', $result);
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'company' => function($q) {
                $q->select(['id', 'name']);
            },
            'warehouses' => function($q) {
                $q->select(['warehouses.id', 'warehouses.name', 'warehouses.code']);
            },
            'employee_create' => withInfo(),
			'employee_update' => withInfo(),
        ])->where('company_id', auth()->user()->info->company_id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

		if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->warehouse)) {
            $ids = TanPhatDeliveryHasWarehouse::where('warehouse_id', $request->warehouse)->pluck('tan_phat_delivery_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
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
        $result['LOGO'] = $this->employee_create->info->company->logo;
        $result['CONG_TY'] = $this->employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $this->employee_create->info->company->address;

        return $result;
    }

    public function getProductTableAttribute($value) {
        $data = '';
        $products = self::getDataForShow($this->id)->products;
        foreach ($products as $indexProduct => $product) {
            $data = $data.'<tr>';
            $data = $data.'<td class="v-align-middle text-center">'.($indexProduct + 1).'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->product_name.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->model_name.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->code.'</td>';
            $data = $data.'<td class="v-align-middle">'.$product->unit_name.'</td>';
            $data = $data.'</tr>';
        }
        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Hàng hóa</b></td>
                    <td style="text-align: center"><b>Model</b></td>
                    <td style="text-align: center"><b>Mã hàng</b></td>
                    <td style="text-align: center"><b>ĐVT</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '
            </tbody>
        </table>';
        return $result;

    }

    public function generateCode() {
        $this->code = "TPVC-".generateCode(5, $this->id);
        $this->save();
    }

    public static function hasTanPhatDelivery() {
        $tp_delivery = TanPhatDelivery::query()
            ->with(['vehicles.payloads', 'vehicles.payloads.roads'])
            ->where('company_id', auth()->user()->info->company_id)->first();
        if($tp_delivery) return true;

        return false;
    }

}
