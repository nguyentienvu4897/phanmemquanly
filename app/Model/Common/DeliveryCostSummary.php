<?php

namespace App\Model\Common;
use App\BaseModel;
use App\Employee;
use Auth;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class DeliveryCostSummary extends BaseModel
{
    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => 2,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 3,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Đã lập hợp đồng',
            'type' => 'success'
        ],
        [
            'id' => 5,
            'name' => 'Đang lập hợp đồng',
            'type' => 'success'
        ],
    ];

    public function base_quotation() {
        return $this->belongsTo(DeliveryQuotation::class, 'delivery_quotation_id', 'id');
    }

    public function quotations() {
        return $this->hasMany(DeliveryCostSummaryQuotation::class, 'parent_id', 'id');
    }

    public function approver () {
        return $this->belongsTo('App\Employee', 'approver_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'base_quotation' => function($q) {
                    $q->with([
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
                    ]);
                },
                'quotations' => function($q) {
                    $q->with([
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
                        'attachment'
                    ]);
                },
                'employee_create' => withInfo()
            ])
            ->firstOrFail();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'base_quotation' => function($q) {
                    $q->with([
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
                    ]);
                },
                'quotations' => function($q) {
                    $q->with([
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
                        'supplier' => function($q2) {
                            $q2->select(['id', 'fullname']);
                        },
                        'attachment'
                    ]);
                },
                'employee_create' => withInfo()
            ])
            ->firstOrFail();
    }

    public function getExcelDataAttribute($value)
    {
        $result = [];
        $data = $this->getDataForShow($this->id);
        $result['NOTE'] = $data->note;
        $result['CODE'] = $data->code;
        $result['STATUS'] = $data->status;
        $result['QUOTATIONS'] = $data->quotations->toArray();
        $result['BASE_QUOTATION'] = $data->base_quotation->toArray();
        $result['HEADER'] = $this->employee_create->info->company->header;

        $payload_base = [];

        foreach($result['QUOTATIONS'] as $index => $quotation) {
            $payloads = [];

//            foreach($quotation['vehicles'] as $vehicle) {
//                $payloads = array_merge($vehicle['payloads'], $payloads);
//            }
//
//
//
//            $result['QUOTATIONS'][$index]['payloads'] = array_values($payloads);


            $result['QUOTATIONS'][$index]['payloads'] = array_reduce($quotation['vehicles'] , function($acc, $cur) {
                return array_merge($acc, $cur['payloads']);
            }, []);
        }


        $result['BASE_QUOTATION']['payloads'] = array_reduce($result['BASE_QUOTATION']['vehicles'], function($acc, $cur) {
            return array_merge($acc, $cur['payloads']);
        }, []);

//        foreach($result['BASE_QUOTATION']['vehicles'] as $vehicleBase) {
//            $payload_base = array_merge($vehicleBase['payloads'], $payload_base);
//        }
//
//        $result['BASE_QUOTATION']['payloads'] = array_values($payload_base);

        $roads = [];
        $vehicles = $data->base_quotation->vehicles->toArray();
        if (isset($vehicles[0]) && isset($vehicles[0]['payloads']) && isset($vehicles[0]['payloads'][0])) {
            $roads = $vehicles[0]['payloads'][0]['roads'];
        }
        $result['ROADS'] = $roads;

        $maxCol = 2;
        foreach($result['BASE_QUOTATION']['payloads'] as $payload) {
            $maxCol = $maxCol + count($data['QUOTATIONS']) + 1;
        }
        $result['MAX_COLS'] = $maxCol;
        return $result;
    }

    public function syncQuotations($quotations) {
        DeliveryCostSummaryQuotationVehiclePayloadRoad::where('delivery_cost_summary_id', $this->id)->delete();
        DeliveryCostSummaryQuotationVehiclePayload::where('delivery_cost_summary_id', $this->id)->delete();
        DeliveryCostSummaryQuotationVehicle::where('delivery_cost_summary_id', $this->id)->delete();
        DeliveryCostSummaryQuotation::where('parent_id', $this->id)->delete();
        foreach($quotations as $quotation) {
            $q = new DeliveryCostSummaryQuotation();
            $q->parent_id = $this->id;
            $q->supplier_id = $quotation['supplier_id'];
            $q->status = 2;
            $q->save();
            $q->syncVehicles($quotation['vehicles'], $quotation['roads']);
        }
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'base_quotation'
        ]);

        if ($request->type == 'all') {
            if (Auth::user()->can('Xem tổng hợp giá vận chuyển đề xuất theo tổng công ty')) {
            } else if (Auth::user()->can('Xem tổng hợp giá vận chuyển đề xuất theo công ty')) {
                $result = $result->whereIn('created_by', Company::getMembers(Auth::user()->info->company_id));
            } else if (Auth::user()->can('Xem tổng hợp giá vận chuyển đề xuất theo phòng ban')) {
                $result = $result->whereIn('created_by', Department::getMembers(Auth::user()->info->department_id));
            } else {
                $result = $result->where('created_by', Auth::user()->id);
            }
            $result->where(function ($qu) {
                $qu->where('status', '!=', 3)->orWhere(function ($q) {
                    $q->where('created_by', auth()->user()->id)->where('status', 3);
                });
            });
        } elseif ($request->type == 'approve' && Auth::user()->can('Duyệt giá vận chuyển')) {
            $result = $result->where('status', '=', 2)->whereIn('created_by', Company::getMembers(Auth::user()->info->company_id));
        } else $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->approver_id)) {
            $result = $result->where('approver_id', $request->approver_id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->order)) {
//            $result = $result->orderBy('send_time', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "THGVC-".generateCode(5, $this->id);
        $this->save();
    }

    public function canApprove() {
        return Auth::user()->can('Duyệt giá vận chuyển') && $this->status == 2;
    }

    public function canEdit() {
        return Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function canDelete() {
        return Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function canCreateContract() {
        return Auth::user()->id == $this->created_by && $this->status == 1;
    }

    public function send() {
        foreach(Employee::withPermission('Duyệt giá vận chuyển') as $user) {
            $notification = new Notification();
            $notification->url = route("DeliveryCostSummary.show", $this->id, false);
            $notification->content = Auth::user()->fullname." vừa tạo tổng hợp giá vận chuyển đề xuất: <b>".$this->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $user;
            $notification->created_by = Auth::user()->id;
            $notification->save();

            Redis::publish("user_notification_".$user, messageFromNotification($notification));
        }
    }

    public function approve($request, $object) {
        ini_set('max_execution_time', 900);

        $this->approver_id = Auth::user()->id;
        $this->approved_time = Carbon::now();
        $this->approver_comment =  $request->approver_comment;
        $this->status = $request->status;
        $this->save();

        if ($this->status == 1) {
            foreach ($this->quotations as $q) {
                foreach ($q->vehicles as $iv => $v) {
                    foreach ($v->payloads as $ip => $p) {
                        $p->approve_extra_price = $request->vehicles[$iv]['payloads'][$ip]['approve_extra_price'];
                        $p->save();
                        foreach ($p->roads as $ir => $r) {
                            $r->approve_cost = $request->vehicles[$iv]['payloads'][$ip]['roads'][$ir]['approve_cost'];
                            $r->save();
                        }
                    }
                }
                $q->status = 1;
                $q->save();
            }
        }

        $notification = new Notification();
        $notification->url = route("DeliveryCostSummary.show", $this->id, false);
        if ($this->status == 1) $notification->content = Auth::user()->fullname." vừa duyệt tổng hợp giá vận chuyển đề xuất: <b>".$this->code."</b>";
        else $notification->content = Auth::user()->fullname." không duyệt tổng hợp giá vận chuyển đề xuất: <b>".$this->code."</b>";
        $notification->status = 0;
        $notification->receiver_id = $this->created_by;
        $notification->created_by = Auth::user()->id;
        $notification->save();

        Redis::publish("user_notification_".$this->created_by, messageFromNotification($notification));
    }
}
