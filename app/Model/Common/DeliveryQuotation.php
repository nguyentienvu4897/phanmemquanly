<?php

namespace App\Model\Common;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;

class DeliveryQuotation extends BaseModel
{

    public function vehicles() {
        return $this->hasMany(DeliveryQuotationVehicle::class, 'parent_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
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
        DeliveryQuotationVehiclePayloadRoad::where('delivery_quotation_id', $this->id)->delete();
        DeliveryQuotationVehiclePayload::where('delivery_quotation_id', $this->id)->delete();
        DeliveryQuotationVehicle::where('parent_id', $this->id)->delete();
        foreach($vehicles as $vehicle) {
            $v = new DeliveryQuotationVehicle();
            $v->parent_id = $this->id;
            $v->vehicle_category_id = $vehicle['vehicle_category_id'];
            $v->save();
            $v->syncPayloads($vehicle['payloads'], $roads);
        }
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->note)) {
            $result = $result->where('note', 'like', '%'.$request->note.'%');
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

    public function getExcelDataAttribute($value)
    {
        $result = [];
        $data = $this->getDataForShow($this->id);
        $vehicles = $data->vehicles->toArray();
        $maxCol = 2;
        $roads = [];
        if (isset($vehicles[0]) && isset($vehicles[0]['payloads']) && isset($vehicles[0]['payloads'][0])) {
            $roads = $vehicles[0]['payloads'][0]['roads'];
        }
        foreach($vehicles as $vehicle) {
            $maxCol = $maxCol + count($vehicle['payloads']);
        }
        $result['NOTE'] = $data->note;
        $result['CODE'] = $data->code;
        $result['VEHICLES'] = $data->vehicles->toArray();
        $result['ROADS'] = $roads;
        $result['MAX_COLS'] = $maxCol;
        return $result;
    }

    public function generateCode() {
        $this->code = "BGVC-".generateCode(5, $this->id);
        $this->save();
    }

    public function canEdit() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canDelete() {
        return $this->status == 3 && Auth::user()->id == $this->created_by;
    }

    public function canSummaryCost() {
        return $this->status == 1 || Auth::user()->id == $this->created_by;
    }
}
