<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;
use Auth;
use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class DeliveryCostSummaryQuotation extends Model
{
    public function vehicles() {
        return $this->hasMany(DeliveryCostSummaryQuotationVehicle::class, 'parent_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(DeliveryCostSummary::class, 'parent_id', 'id');
    }

    public function supplier () {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function syncVehicles($vehicles, $roads) {
        foreach($vehicles as $vehicle) {
            $v = new DeliveryCostSummaryQuotationVehicle();
            $v->parent_id = $this->id;
            $v->delivery_cost_summary_id = $this->parent_id;
            $v->vehicle_category_id = $vehicle['vehicle_category_id'];
            $v->save();
            $v->syncPayloads($vehicle['payloads'], $roads);
        }
    }

    /**
     * @return MorphOne
     */
    public function attachment()
    {
        return $this->morphOne(File::class, 'fileable');
    }

    public function canCreateContract() {
        return Auth::user()->id == $this->parent->created_by && $this->status == 1;
    }

    public static function getDataForContractCreate($id) {
        return self::where('id', $id)
            ->with([
                'vehicles' => function($q1) {
                    $q1->with([
                        'payloads' => function($q2) {
                            $q2->select([
                                'id', 'parent_id', 'delivery_cost_summary_id', 'vehicle_payload_id', 'approve_extra_price as extra_price'
                            ])->with([
                                'roads' => function($q3) {
                                    $q3->select([
                                        'id', 'parent_id', 'delivery_cost_summary_id', 'road_id', 'km',
                                        'vehicle_category_id', 'vehicle_payload_id', 'approve_cost as cost'
                                    ])->with([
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

    public function markContractCreated() {
        $this->status = 3;
        $this->save();
        $pending = DeliveryCostSummaryQuotation::where('parent_id', $this->parent_id)->where('status', 1)->first();
        $parent = $this->parent;
        if (!$pending) $parent->status = 4;
        else $parent->status = 5;
        $parent->save();
    }
}
