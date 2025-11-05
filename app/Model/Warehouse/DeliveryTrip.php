<?php
namespace App\Model\Warehouse;
use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Common\Company;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehiclePayload;
use DB;
use Auth;
use \Carbon\Carbon;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Common\Vehicle;
use App\Model\Common\Road;
use App\Model\Common\TanPhatDelivery;
use App\Model\Common\TanPhatDeliveryHasWarehouse;
use App\Model\Common\TanPhatDeliveryVehiclePayloadRoad;
use App\Model\Common\DeliveryContract;
use App\Model\Common\DeliveryContractHasWarehouse;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\FinalDeliveryContractVehiclePayloadRoad;

class DeliveryTrip extends BaseModel
{
    public CONST CHUA_THANH_TOAN = 1;
    public CONST DA_THANH_TOAN = 2;

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = \Auth::user()->info->company_id;
            $model->department_id = \Auth::user()->info->department_id;
            $model->part_id = \Auth::user()->info->part_id;
            $model->save();
        });
    }

    public function vehicle() {
        return $this->belongsTo('App\Model\Common\Vehicle', 'vehicle_id','id');
    }

    public function license_plate() {
        return $this->belongsTo('App\Model\Common\LicensePlate', 'license_plate_id','id');
    }

    public function activities() {
        return $this->hasMany('App\Model\Warehouse\ActivityHasDeliveryTrip', 'delivery_trip_id', 'id');
    }

    public function warehouse_exports() {
        return $this->belongsToMany('App\Model\Warehouse\WarehouseExport', 'App\Model\Warehouse\ActivityHasDeliveryTrip', 'delivery_trip_id', 'warehouse_export_id');
    }

    public function warehouse_imports() {
        return $this->belongsToMany('App\Model\Warehouse\WarehouseImport', 'App\Model\Warehouse\ActivityHasDeliveryTrip', 'delivery_trip_id', 'warehouse_import_id');
    }

    public function vehicle_owner() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'vehicle_owner_id','id');
    }

    public function vehicle_company() {
        return $this->belongsTo('App\Model\Common\Company', 'vehicle_company_id','id');
    }

    public function road(){
        return $this->belongsTo('App\Model\Common\Road', 'road_id','id');
    }

    public function vehicleCategory() {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id');
    }

    public function vehiclePayload()
    {
        return $this->belongsTo(VehiclePayload::class,'vehicle_payload_id');
    }

    function generateCode() {
        $prefixCompany = auth()->user()->info->company->code;
        $this->code = $prefixCompany."_CXCH_".generateCode(5, $this->id);

        $this->save();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'license_plate' => function($q) {
                $q->select(['id', 'name']);
            },
            'warehouse_exports' => function($q) {
                $q->select(['warehouse_exports.id', 'warehouse_exports.code', 'warehouse_exports.step']);
            },
            'warehouse_imports' => function($q) {
                $q->select(['warehouse_imports.id', 'warehouse_imports.code', 'warehouse_imports.step']);
            }
        ])->whereNull('is_hidden');

        if ($request->type == 'all') {
            // $result->where('status', '<>', 2);
            // FilterDepartmentHelper::applyFilterWithCreatedBy($result, $request);
            if (auth()->user()->can('Xem chuyến xe theo tổng công ty')) {
            } else if (auth()->user()->can('Xem chuyến xe theo công ty')) {
                $result->where('company_id', auth()->user()->info->company_id);
            } else if (auth()->user()->can('Xem chuyến xe theo phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $result->whereIn('department_id', $department_ids);
            } else {
                $result->where('created_by', auth()->user()->id);
            }
            $result->where(function ($q) {
                $q->where('status', '!=', 2)->orWhere(function ($q1) {
                    $q1->where('status', 2)->where('created_by', auth()->user()->id);
                });
            });
        } else if ($request->type == 'accounting') {
            $result->whereIn('status', [1,3]);
        } else if ($request->type == 'waiting') {
            $result->where('status', 1);
        } else $result = $result->whereIn('created_by', Auth::user()->company_members);

        if(!empty($request->forAccounting)) {
            $ids = DeliveryTripAccounting::query()->pluck('delivery_trip_id')->toArray();
            $result = $result->whereNotIn('id', $ids);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }


        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->warehouse_export)) {
            $ids = WarehouseExport::where('code', 'like', '%'.$request->warehouse_export.'%')->pluck('id')->toArray();

            $result = $result->whereHas('warehouse_exports', function ($q) use ($ids) {
                $q->whereIn('warehouse_exports.id', $ids);
            });
        }

        if (!empty($request->vehicle_id)) {
            $result = $result->where('vehicle_id', $request->vehicle_id);
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->license_plate)) {
            $result = $result->where('vehicle_id', $request->license_plate);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('approved_time', '>=', $request->startDate);
        }

        if (!empty($request->supplier)) {
            $result = $result->where('vehicle_owner_id', $request->supplier);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('approved_time', '<=', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function getDataForApprove($id) {

        $object = self::where('id', $id)
            ->with([
                'vehicle_owner' => function($q) {
                    $q->select(['id', 'fullname']);
                },
                'vehicle_company' => function($q1) {
                    $q1->select(['id', 'name']);
                },
                'warehouse_exports' => function($q1) {
                    $q1->with([
                        'road', 'firm_contract', 'wr_service_contract', 'warehouse_export_request.product_export_request.employee_create.info',
                        'warehouse_export_request.customer'
                    ]);
                },
                'warehouse_imports' => function($q1) {
                    $q1->with([
                        'road', 'firm_contract', 'wr_service_contract', 'warehouse_import_request.product_import_request.employee_create.info',
                        'warehouse_import_request.customer'
                    ]);
                },
                'vehiclePayload',
                'vehicleCategory',
                'employee_create' => withInfo(),
                'vehicle' => function($q1) {
                    $q1->with([
                        'drivers' => function($q) {
                            $q->select(['drives.id', 'drives.name', 'drives.phone']);
                        },
                        'company_drivers' => function($q) {
                            $q->select(['employee_infos.id', 'employee_infos.fullname as name', 'employee_infos.telephone as phone']);
                        },
                        'fuel',
                    ]);
                },
            ])
            ->first();

        $object->warehouse_exports = $object->warehouse_exports->map(function ($w_ep) use ($object){
            $activityHasDeliveryTrip = ActivityHasDeliveryTrip::query()->where([
                'delivery_trip_id' => $object->id,
                'warehouse_export_id' => $w_ep->id,
            ])->first();

            if($activityHasDeliveryTrip) {
                $w_ep->is_bulky = $activityHasDeliveryTrip->is_bulky;
                $w_ep->is_company_sp = $activityHasDeliveryTrip->is_company_sp;
                $w_ep->total_cost_transition = $activityHasDeliveryTrip->total_cost_transition;
            }
            return $w_ep;
        });

        $object->warehouse_imports = $object->warehouse_imports->map(function ($w_ip) use ($object){
            $activityHasDeliveryTrip = ActivityHasDeliveryTrip::query()->where([
                'delivery_trip_id' => $object->id,
                'warehouse_import_id' => $w_ip->id,
            ])->first();

            if($activityHasDeliveryTrip) {
                $w_ip->is_bulky = $activityHasDeliveryTrip->is_bulky;
                $w_ip->is_company_sp = $activityHasDeliveryTrip->is_company_sp;
                $w_ip->total_cost_transition = $activityHasDeliveryTrip->total_cost_transition;
            }

            return $w_ip;
        });

        $object->date_start_run = $object->date_start_run ? Carbon::parse($object->date_start_run)->format('d/m/Y H:i') : null;
        $object->date_finish_run = $object->date_finish_run ? Carbon::parse($object->date_finish_run)->format('d/m/Y H:i') : null;

        $result = $object->toArray();

        // 16/5/23
//        if ((count($result['warehouse_exports']) || count($result['warehouse_imports'])) && $result['vehicle_id']) {
//            $result['roads'] = Vehicle::getRoads($result['vehicle_id'], $object->warehouse_id);
//        }

        $road_ids = [];

        if(count($result['warehouse_exports']))  {
            $road_ids = array_column($result['warehouse_exports'], 'road_id');
        } elseif (count($result['warehouse_imports'])) {
            $road_ids = array_column($result['warehouse_imports'], 'road_id');
        }

        if(! $result['road_id']) {
            $result['road_id'] = @$road_ids[0] ?? null;
        } else {
            $road_ids[] = $result['road_id'];
        }

        $result['road_ids'] = array_unique($road_ids);

        return $result;
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'vehicle_owner' => function($q) {
                    $q->select(['id', 'fullname']);
                },
                'vehicle_company' => function($q1) {
                    $q1->select(['id', 'name']);
                },
                'vehicle',
                'road',
                'activities' => function($q) use ($id) {
                    $q->with([
                        'warehouse_export' => function($q1) {
                            $q1->with([
                                'road', 'warehouse_export_request.product_export_request.employee_create.info'
                            ]);
                        },
                        'warehouse_import' => function($q1) {
                            $q1->with([
                                'road', 'warehouse_import_request.product_import_request.employee_create.info'
                            ]);
                        },
                    ]);
                }
            ])
            ->first()
            ->toArray();
        return $result;
    }

    public function canEdit() {
        return Auth::user()->id == $this->created_by && $this->status == 2;
    }

    public function canDelete() {
        return Auth::user()->id == $this->created_by && count($this->warehouse_exports) == 0 && count($this->warehouse_imports) == 0;
    }

    public function canView() {
        return $this->status == 1 || $this->status == 3 || $this->status == 6 || Auth::user()->id == $this->created_by || auth()->user()->can('Xem chuyến xe theo tổng công ty') || auth()->user()->can('Xem chuyến xe theo công ty') || auth()->user()->can('Xem chuyến xe theo phòng ban');
    }

    public function canFinish() {
        return Auth::user()->id == $this->created_by && ($this->status == 4 || $this->status == 6);
    }

    public function canApproveAgain() {
        return Auth::user()->id == $this->created_by && $this->status == 6;
    }

    public function canNotApprove() {
        return Auth::user()->id == $this->created_by && $this->status == 1;
    }

    public function canAccounting() {
        return auth()->user()->can('Hạch toán chuyến xe chở hàng') && $this->status == 1;
    }

    public function canApprove() {
        foreach($this->warehouse_exports as $e) {
            if ($e->step != WarehouseExport::DANG_XUAT) return false;
        }
		foreach($this->warehouse_imports as $e) {
            if ($e->step != WarehouseImport::DANG_NHAP) return false;
        }

        return Auth::user()->id == $this->created_by && $this->status == 2 && (count($this->warehouse_exports) > 0 || count($this->warehouse_imports) > 0);
    }

    public static function getForSelect($status = 2, $objeactable_id = null, $objectable_type = null) {
        $deliveryTrips = self::where('status', $status)
            ->with([
                'license_plate' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->select(['id', 'name', 'license_plate_id'])
            ->orderBy('name', 'ASC')
            ->get();

        if($objectable_type && $objectable_type == WarehouseExport::class) {
            $activityHasDeliveryTrip = ActivityHasDeliveryTrip::query()->where('warehouse_export_id', $objeactable_id)
                ->pluck('delivery_trip_id')->toArray();

            if(count($activityHasDeliveryTrip)) {
                $deliveryTripHasWarehouseExport = self::query()->whereIn('id', $activityHasDeliveryTrip)->get();
                $deliveryTrips = $deliveryTrips->merge($deliveryTripHasWarehouseExport);
            }

        }

        if($objectable_type && $objectable_type == WarehouseImport::class) {
            $activityHasDeliveryTrip = ActivityHasDeliveryTrip::query()->where('warehouse_import_id', $objeactable_id)
                ->pluck('delivery_trip_id')->toArray();

            if(count($activityHasDeliveryTrip)) {
                $deliveryTripHasWarehouseExport = self::query()->whereIn('id', $activityHasDeliveryTrip)->get();
                $deliveryTrips = $deliveryTrips->merge($deliveryTripHasWarehouseExport);
            }

        }

        return $deliveryTrips;
    }

    public static function getAll() {
        return self::with([
                'license_plate' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->select(['id', 'name', 'license_plate_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function getWarehouseIdAttribute() {
        if (!count($this->warehouse_exports) && !count($this->warehouse_imports)) return null;
        return count($this->warehouse_exports) ? $this->warehouse_exports[0]->warehouse_id : $this->warehouse_imports[0]->warehouse_id;
    }

    public static function getRoadInfo($id, $road_id) {
        $trip = self::find($id);
        $vehicle = $trip->vehicle;

        return Vehicle::getRoadInfo($vehicle->id, $trip->warehouse_id, $road_id);
    }

    public static function getDataForPaymentRequest($request) {
        $result = self::from('delivery_trips as dt')
            ->join('vehicles as v', 'dt.vehicle_id', '=', 'v.id')
            ->join('vehicle_payloads as vp', 'v.vehicle_payload_id', '=', 'vp.id')
            ->join('license_plates as lp', 'v.license_plate_id', '=', 'lp.id')
            ->where('dt.status', 1)
            ->where('dt.payment_status', self::CHUA_THANH_TOAN);

        if (!empty($request->from_date)) {
            $result = $result->where('dt.approved_time', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $result = $result->where('dt.approved_time', '<=', addDay($request->to_date));
        }

        if ($request->supplier_type == 2) {
            if (!empty($request->supplier_id)) {
                $result = $result->where('dt.vehicle_owner_id', $request->supplier_id);
            }
        }

        if ($request->supplier_type == 1) {
            if (!empty($request->company_id)) {
                $result = $result->where('dt.vehicle_company_id', $request->company_id);
            }

            if (!empty($request->driver_id)) {
                $result = $result->where('dt.driver_id', $request->driver_id);
            }

            if (!empty($request->company_driver_id)) {
                $result = $result->where('dt.company_driver_id', $request->company_driver_id);
            }
        }

        if (!empty($request->vehicles)) {
            $result = $result->whereIn('v.id', $request->vehicles);
        }

        $result = $result->select([
            'dt.*', 'dt.id as delivery_trip_id', 'dt.approved_time as transition_date',
            DB::raw('(dt.delivery_tax) as tax'), 'lp.name as license_plate', 'vp.name as payload'
        ])
        ->with([
            'vehicle_owner' => function($q) {
                $q->select(['id', 'fullname']);
            },
            'vehicle_company' => function($q1) {
                $q1->select(['id', 'name']);
            },
            'road',
            'activities' => function($q) {
                $q->with([
                    'warehouse_export' => function($q1) {
                        $q1->with([
                            'road',
                            'customer' => function($q) {
                                $q->select(['id', 'fullname', 'code']);
                            },
                            'warehouse_export_request' => function($q) {
                                $q->select(['id', 'product_export_request_id'])
                                    ->with([
                                        'product_export_request' => function($q) {
                                            $q->select(['id', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo()
                                                ]);
                                        }
                                    ]);
                            }
                        ]);
                    },
                    'warehouse_import' => function($q1) {
                        $q1->with([
                            'road',
                            'customer' => function($q) {
                                $q->select(['id', 'fullname', 'code']);
                            },
                            'warehouse_import_request' => function($q) {
                                $q->select(['id', 'product_import_request_id'])
                                    ->with([
                                        'product_import_request' => function($q) {
                                            $q->select(['id', 'created_by'])
                                                ->with([
                                                    'employee_create' => withInfo()
                                                ]);
                                        }
                                    ]);
                            }
                        ]);
                    },
                ]);
            }
        ])
        ->orderBy('dt.approved_time', 'ASC');

        return $result;
    }

    public static function getDataForEmployeePayment($request) {
        $export = WarehouseExport::from('warehouse_exports as we')
            ->join('warehouse_export_requests as wer', 'we.warehouse_export_request_id', '=', 'wer.id')
            ->join('product_export_requests as per', 'wer.product_export_request_id', '=', 'per.id')
            ->join('employees as e', 'per.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('contracts as c', 'we.contract_id', '=', 'c.id')
            ->leftJoin('customers as cus', 'we.customer_id', '=', 'cus.id')
            ->where('we.employee_delivery_payment_status', WarehouseExport::CHUA_THANH_TOAN)
            ->where('we.transition_type', WarehouseExport::CONG_TY_VAN_CHUYEN)
            ->where('we.status', 1)
            ->where('per.created_by', $request->employee_id)
            ->select([
                'we.id', 'we.id as warehouse_export_id', 'ei.fullname as employee_name', 'd.code as department_code', 'cus.fullname as customer_name',
                'c.code as contract_code', 'we.code as activity_code', 'we.approved_time',
                DB::raw("'export' as type")
            ])
            ->with([
                'trip_details' => function($q) {
                    $q->with([
                        'trip' => function($q) {
                            $q->with([
                                'road'
                            ]);
                        }
                    ]);
                }
            ]);

        if (!empty($request->from_date)) {
            $export = $export->where('we.approved_time', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $export = $export->where('we.approved_time', '<=', addDay($request->to_date));
        }

        $export = $export->get()->toArray();

        $import = WarehouseImport::from('warehouse_imports as wi')
            ->join('warehouse_import_requests as wir', 'wi.warehouse_import_request_id', '=', 'wir.id')
            ->join('product_import_requests as pir', 'wir.product_import_request_id', '=', 'pir.id')
            ->join('employees as e', 'pir.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('departments as d', 'ei.department_id', '=', 'd.id')
            ->leftJoin('contracts as c', 'wi.contract_id', '=', 'c.id')
            ->leftJoin('customers as cus', 'wi.customer_id', '=', 'cus.id')
            ->where('wi.employee_delivery_payment_status', WarehouseImport::CHUA_THANH_TOAN)
            ->where('wi.transition_type', WarehouseImport::CONG_TY_VAN_CHUYEN)
            ->where('wi.status', 1)
            ->where('pir.created_by', $request->employee_id)
            ->select([
                'wi.id', 'wi.id as warehouse_import_id', 'ei.fullname as employee_name', 'd.code as department_code', 'cus.fullname as customer_name',
                'c.code as contract_code', 'wi.code as activity_code', 'wi.approved_time',
                DB::raw("'import' as type")
            ])
            ->with([
                'trip_details' => function($q) {
                    $q->with([
                        'trip' => function($q) {
                            $q->with([
                                'road'
                            ]);
                        }
                    ]);
                }
            ]);

        if (!empty($request->from_date)) {
            $import = $import->where('wi.approved_time', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $import = $import->where('wi.approved_time', '<=', addDay($request->to_date));
        }

        $import = $import->get()->toArray();

        return array_merge($export, $import);
    }
}
