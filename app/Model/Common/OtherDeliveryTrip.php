<?php
namespace App\Model\Common;
use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Warehouse\ActivityHasOtherDeliveryTrip;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use DB;
use Auth;
use \Carbon\Carbon;
use App\Model\Common\Vehicle;
use App\Model\Common\Road;
use App\Model\Common\TanPhatOtherDelivery;

class OtherDeliveryTrip extends BaseModel
{
    public CONST CHO_HACH_TOAN = 1;
    public CONST DANG_TAO = 2;
    public CONST DA_HACH_TOAN = 3;
    public CONST DANG_CHAY = 4;
    public CONST CHO_DUYET = 5;
    public CONST KHONG_DUYET = 6;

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

    public function vehicle_owner() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'vehicle_owner_id','id');
    }

    public function vehicle_company() {
        return $this->belongsTo('App\Model\Common\Company', 'vehicle_company_id','id');
    }

    public function road() {
        return $this->belongsTo(Road::class,'road_id');
    }

    public function activities() {
        return $this->hasMany(ActivityHasOtherDeliveryTrip::class, 'other_delivery_trip_id', 'id');
    }

    public function warehouse_exports() {
        return $this->belongsToMany('App\Model\Warehouse\WarehouseExport', 'App\Model\Warehouse\ActivityHasOtherDeliveryTrip', 'other_delivery_trip_id', 'warehouse_export_id');
    }

    public function warehouse_imports() {
        return $this->belongsToMany('App\Model\Warehouse\WarehouseImport', 'App\Model\Warehouse\ActivityHasOtherDeliveryTrip', 'other_delivery_trip_id', 'warehouse_import_id');
    }

    public function vehicleCategory() {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id');
    }

    public function vehiclePayload()
    {
        return $this->belongsTo(VehiclePayload::class,'vehicle_payload_id');
    }

    public function canAccounting() {
        return auth()->user()->can('Hạch toán chuyến xe khác') && $this->status == 1;
    }

    public function getRoadNameAttribute() {
        if($this->road_id) {
            return $this->road->name;
        }

        return $this->start_point.' - '.$this->end_point;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'license_plate' => function($q) {
                $q->select(['id', 'name']);
            },
        ]);

        if ($request->type == 'all') {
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
        } else if ($request->type == 'approve') {
            $result->where('status', 2)->where('company_id', auth()->user()->info->company_id);
        } else if ($request->type == 'waiting') {
            $result->where('status', 1)
                ->where('code', '!=', '')->where('company_id', auth()->user()->info->company_id);
        } else if ($request->type == 'waitingApprove') {
            $result->where('status', 5)->where('company_id', auth()->user()->info->company_id);
        } else $result = $result->whereIn('created_by', Auth::user()->company_members);


        if(!empty($request->forAccounting)) {
            $ids = OtherDeliveryTripAccounting::query()->pluck('other_delivery_trip_id')->toArray();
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

        if (!empty($request->vehicle_id)) {
            $result = $result->where('vehicle_id', $request->vehicle_id);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->startDate)) {
            $result = $result->where('approved_time', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('approved_time', '<=', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    function generateCode() {
        $prefixCompany = auth()->user()->info->company->code;
        $this->code = $prefixCompany."_CXK_".generateCode(5, $this->id);

        $this->save();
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
                'license_plate',
                'activities.employee.info',
                'activities.warehouse_export.warehouse_export_request.customer',
                'activities.warehouse_import.warehouse_import_request.customer'
            ])
            ->first();

        $result->date_start_run = $result->date_start_run ? Carbon::parse($result->date_start_run)->format('d/m/Y H:i') : null;
        $result->date_finish_run = $result->date_finish_run ? Carbon::parse($result->date_finish_run)->format('d/m/Y H:i') : null;

        $result = $result->toArray();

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
                        'road', 'firm_contract', 'wr_service_contract', 'warehouse_export_request.product_export_request.employee_create.info'
                    ]);
                },
                'warehouse_imports' => function($q1) {
                    $q1->with([
                        'road', 'firm_contract', 'wr_service_contract', 'warehouse_import_request.product_import_request.employee_create.info'
                    ]);
                },
                'vehiclePayload',
                'vehicleCategory',
                'activities',
                'activities.warehouse_export' => function($q1) {
                    $q1->with([
                        'road', 'warehouse_export_request.product_export_request.employee_create.info'
                    ]);
                },
                'activities.warehouse_import' => function($q1) {
                    $q1->with([
                        'road', 'warehouse_import_request.product_import_request.employee_create.info'
                    ]);
                },
                'activities.employee.info',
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

                'employee_create' => withInfo(),
            ])
            ->first();

        $object->warehouse_exports = $object->warehouse_exports->map(function ($w_ep) use ($object){
            $activityHasDeliveryTrip = ActivityHasOtherDeliveryTrip::query()->where([
                'other_delivery_trip_id' => $object->id,
                'warehouse_export_id' => $w_ep->id,
            ])->first();

            if($activityHasDeliveryTrip) {
                $w_ep->is_bulky = $activityHasDeliveryTrip->is_bulky;
                $w_ep->is_company_sp = $activityHasDeliveryTrip->is_company_sp;
                $w_ep->total_cost_transition = $activityHasDeliveryTrip->total_cost_transition;
                $w_ep->employee_id = $activityHasDeliveryTrip->employee_id;
            }

            return $w_ep;
        });

        $object->warehouse_imports = $object->warehouse_exports->map(function ($w_ip) use ($object){
            $activityHasDeliveryTrip = ActivityHasOtherDeliveryTrip::query()->where([
                'other_delivery_trip_id' => $object->id,
                'warehouse_import_id' => $w_ip->id,
            ])->first();

            if($activityHasDeliveryTrip) {
                $w_ip->is_bulky = $activityHasDeliveryTrip->is_bulky;
                $w_ip->is_company_sp = $activityHasDeliveryTrip->is_company_sp;
                $w_ip->total_cost_transition = $activityHasDeliveryTrip->total_cost_transition;
                $w_ip->employee_id = $activityHasDeliveryTrip->employee_id;
            }

            return $w_ip;
        });

        $result = $object->toArray();

        // 16/5/23
//        if ((count($result['warehouse_exports']) || count($result['warehouse_imports'])) && $result['vehicle_id']) {
//            $result['roads'] = Vehicle::getRoads($result['vehicle_id'], $object->warehouse_id);
//        }

        if(! $result['road_id']) {
            // lấy road_id trên các phiếu xuất
            if(count($result['warehouse_exports']))  {
                $road_ids = array_column($result['warehouse_exports'], 'road_id');
                $result['road_id'] = $road_ids[0];
//                if(count($road_ids) != count(array_unique($road_ids))) {
//                } else {
//                    $result['road_id'] = $road_ids[0];
//                }
            } elseif (count($result['warehouse_imports'])) {
                $road_ids = array_column($result['warehouse_imports'], 'road_id');
                $result['road_id'] = $road_ids[0];
//                if(count($road_ids) != count(array_unique($road_ids))) {
//                } else {
//                    $result['road_id'] = $road_ids[0];
//                }
            }
        }

        return $result;
    }

    public function canEdit() {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && Auth::user()->id == $this->created_by;
    }

    public function canDelete() {
        return ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET) && Auth::user()->id == $this->created_by;
    }

    public function canView() {
        return true;
    }

    // duyệt
    public function canApprove() {
       if($this->status == self::CHO_DUYET && auth()->user()->can('Duyệt chuyến xe khác')) return true;

       return false;
    }

    // không duyệt
    public function canDeny() {
        if($this->status == self::CHO_HACH_TOAN && auth()->user()->can('Hạch toán chuyến xe khác')) return true;

        return false;
    }

    // duyệt xe xuất phát
    public function canStart() {
        if($this->status == self::DANG_TAO && $this->created_by == auth()->user()->id) return true;

        return false;
    }

    // kết thúc chuyến xe
    public function canFinish() {
        if($this->status == self::DANG_CHAY) return true;

        return false;
    }

    public static function getDataForPaymentRequest($request) {
        $result = self::from('other_delivery_trips as dt')
            ->join('vehicles as v', 'dt.vehicle_id', '=', 'v.id')
            ->join('license_plates as lp', 'v.license_plate_id', '=', 'lp.id')
            ->where('dt.status', 1)
            ->where('dt.payment_status', self::CHO_HACH_TOAN);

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
            'dt.name', 'dt.id as other_delivery_trip_id', 'dt.approved_time as transition_date',
            'lp.name as license_plate', 'dt.approved_time', 'dt.start_point', 'dt.end_point',
            'dt.driver_name', 'dt.note as transition_note', 'dt.km', 'dt.total_cost_transition',
            'dt.driver_cost', 'dt.depreciation', 'dt.driver_name', 'dt.vehicle_owner_id', 'dt.vehicle_company_id',
            'dt.delivery_tax as tax', 'road_id'
        ])
        ->with([
            'vehicle_owner' => function($q) {
                $q->select(['id', 'fullname']);
            },
            'vehicle_company' => function($q1) {
                $q1->select(['id', 'name']);
            },
            'road'
        ])
        ->orderBy('dt.approved_time', 'ASC');

        return $result;
    }
}
