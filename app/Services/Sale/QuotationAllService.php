<?php

namespace App\Services\Sale;

use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\ProjectQuotation;
use App\Model\Sale\ProjectQuotationGroupProduct;
use App\Model\Sale\ServiceQuotation;
use App\Model\Sale\ServiceQuotationItemProduct;
use App\Quotation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class QuotationAllService {

    public static function getStatus()
    {
        return [
            [
                'id' => 'CO_HIEU_LUC',
                'name' => 'Có hiệu lực',
            ],
            [
                'id' => 'CHO_HIEU_LUC',
                'name' => 'Chờ hiệu lực',
            ],
            [
                'id' => 'DANG_TAO',
                'name' => 'Đang tạo',
            ],
            [
                'id' => 'CHO_DUYET',
                'name' => 'Chờ duyệt',
            ],
            [
                'id' => 'DA_DUYET',
                'name' => 'Đã duyệt',
            ],
            [
                'id' => 'TU_CHOI',
                'name' => 'Không duyệt',
            ],
            [
                'id' => 'TU_CHOI_DUYET_HIEU_LUC',
                'name' => 'Không duyệt hiệu lực',
            ],
            [
                'id' => 'HET_HIEU_LUC',
                'name' => 'Hết hiệu lực',
            ]
        ];
    }

    public static function getQuotationType()
    {
        return [
            [
                'id' => '1',
                'name' => 'Báo giá vật tư - hàng hóa - thiết bị',
                'type' => 'info',
                'create_route' => route("quotationCreate")
            ],
            [
                'id' => '2',
                'name' => 'Báo giá hàng thúc đẩy bán',
                'type' => 'info',
                'create_route' => route('liquidationQuotationCreate'),

            ],
//            [
//                'id' => '3',
//                'name' => 'Báo giá sửa chữa vật tư thay thế',
//                'type' => 'info',
//                'create_route' => route('quotationCreate') . '?quotation_type=cost-fix'
//            ],
            [
                'id' => '4',
                'name' => 'Báo giá dịch vụ bảo dưỡng, sửa chữa',
                'type' => 'info',
                'create_route' => route('serviceQuotation.create'),

            ],
            [
                'id' => '5',
                'name' => 'Báo giá dự án - hãng',
                'type' => 'info',
                'create_route' => route('ProjectQuotation.create')
            ],

            [
                'id' => '6',
                'name' => 'Báo giá hãng',
                'type' => 'info',
                'create_route' => route('firmQuotation.create')
            ],
        ];
    }

    public function searchDataAll($request)
    {
        $auth_id = auth()->id();

        $quotations = Quotation::query()->with('root', 'products')
            ->from('quotations as q')
            ->select([
                'q.id',
                'q.code',
                'q.customer_id',
                'q.customer_contact_phone',
                'q.customer_mobile',
                'q.customer_name',
                'c.code as customer_code',
                'q.payed_cost',
                'ei.fullname as employee_name',
                'ei.code as employee_code',

                'q.created_at',
                'q.created_by',
                'q.approved_date',

                'q.status',
                'q.quotation_type',
            ])
            ->leftJoin('customers as c', 'q.customer_id', '=', 'c.id')
            ->leftJoin('employees as e', 'q.created_by', '=', 'e.id')
            ->leftJoin('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->where('q.status', '!=', 0)
            ->whereNotIn('q.quotation_type', [3])
            ->whereRaw(DB::raw("(q.id) NOT IN (SELECT id FROM quotations where status = 3 and created_by != {$auth_id} )"));

        $quotations1 = Quotation::query()->with('root', 'products')
            ->from('quotations as q')
            ->select([
                'q.id',
                'q.code',
                'q.customer_id',
                'q.customer_contact_phone',
                'q.customer_mobile',
                'q.customer_name',
                'c.code as customer_code',
                'q.payed_cost',
                'ei.fullname as employee_name',
                'ei.code as employee_code',

                'q.created_at',
                'q.created_by',
                'q.approved_date',

                'q.status',
                'q.quotation_type',
            ])
            ->leftJoin('customers as c', 'q.customer_id', '=', 'c.id')
            ->leftJoin('employees as e', 'q.created_by', '=', 'e.id')
            ->leftJoin('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->where('q.status', '!=', 0)
            ->whereRaw(DB::raw("(q.id) NOT IN (SELECT id FROM quotations where status = 3 and created_by != {$auth_id} )"));

        $quotations2 = Quotation::query()->with('root', 'products')
            ->from('quotations as q')
            ->select([
                'q.id',
                'q.code',
                'q.customer_id',
                'q.customer_contact_phone',
                'q.customer_mobile',
                'q.customer_name',
                'c.code as customer_code',
                'q.payed_cost',
                'ei.fullname as employee_name',
                'ei.code as employee_code',

                'q.created_at',
                'q.created_by',
                'q.approved_date',

                'q.status',
                'q.quotation_type',
            ])
            ->leftJoin('customers as c', 'q.customer_id', '=', 'c.id')
            ->leftJoin('employees as e', 'q.created_by', '=', 'e.id')
            ->leftJoin('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->where('q.status', '!=', 0)
            ->whereRaw(DB::raw("(q.id) NOT IN (SELECT id FROM quotations where status = 3 and created_by != {$auth_id} )"));

        $quotations = self::filterQuotationAll($quotations, $request, 'q');

        $quotationsType1 = self::filterQuotationAll($quotations1, $request, 'q');
        $quotationsType2 = self::filterQuotationAll($quotations2, $request, 'q');

        $this->getStatistical($quotationsType1, 'statistical_quotation', 1);
        $this->getStatistical($quotationsType2, 'statistical_liquidation_quotation', 2);

        $service_quotations = ServiceQuotation::query()->from('service_quotations as svq')
        ->select([
            'svq.id',
            'svq.code',
            'svq.customer_id',
            'svq.customer_contact_phone',
            'svq.customer_mobile',
            'svq.customer_name',
            'c.code as customer_code',
            'svq.payed_cost',
            'ei.fullname as employee_name',
            'ei.code as employee_code',

            'svq.created_at',
            'svq.created_by',
            'svq.approved_time as approved_date',

            'svq.status',
            'svq.quotation_type',
        ])
        ->leftJoin('customers as c', 'svq.customer_id', '=', 'c.id')
        ->leftJoin('employees as e', 'svq.created_by', '=', 'e.id')
        ->leftJoin('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
        ->where('svq.status', '!=', 0)
        ->whereRaw(DB::raw("(svq.id) NOT IN (SELECT id FROM service_quotations where status = 3 and created_by != {$auth_id} )"));

        $service_quotations = self::filterQuotationAll($service_quotations, $request, 'svq');

        // lấy thống kê
        $this->getStatistical($service_quotations, 'statistical_service_quotation');

        $project_quotations = ProjectQuotation::from('project_quotations as proq')
        ->select([
            'proq.id',
            'proq.code',
            'proq.customer_id',
            'proq.customer_contact_phone',
            'proq.customer_mobile',
            'proq.customer_name',
            'c.code as customer_code',
            'proq.payed_cost',
            'ei.fullname as employee_name',
            'ei.code as employee_code',

            'proq.created_at',
            'proq.created_by',
            'proq.approved_time as approved_date',

            'proq.status',
            'proq.quotation_type',

        ])
        ->leftJoin('customers as c', 'proq.customer_id', '=', 'c.id')
        ->leftJoin('employees as e', 'proq.created_by', '=', 'e.id')
        ->leftJoin('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
        ->where('proq.status', '!=', 0)
        ->where('proq.is_template', '!=', 1)
        ->whereRaw(DB::raw("(proq.id) NOT IN (SELECT id FROM project_quotations where status = 3 and created_by != {$auth_id} )"));

        $project_quotations = self::filterQuotationAll($project_quotations, $request, 'proq');

        // lấy thống kê
        $this->getStatistical($project_quotations, 'statistical_project_quotation');

        // 12/12
        $firm_quotations = FirmQuotation::from('firm_quotations as firm_q')
            ->select([
                'firm_q.id',
                'firm_q.code',
                'firm_q.customer_id',
                'firm_q.customer_contact_phone',
                'firm_q.customer_mobile',
                'firm_q.customer_name',
                'c.code as customer_code',
                'firm_q.total_after_vat as payed_cost',
                'ei.fullname as employee_name',
                'ei.code as employee_code',

                'firm_q.created_at',
                'firm_q.created_by',
                'firm_q.approved_time as approved_date',
                'firm_q.status',
                DB::raw("6 as quotation_type"),
            ])
            ->leftJoin('customers as c', 'firm_q.customer_id', '=', 'c.id')
            ->leftJoin('employees as e', 'firm_q.created_by', '=', 'e.id')
            ->leftJoin('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->where('firm_q.status', '!=', 0)
            ->whereRaw(DB::raw("(firm_q.id) NOT IN (SELECT id FROM firm_quotations where status = 1 and created_by != {$auth_id} )"));

        if(!$request->quotation_type) {
            $firm_quotations = self::filterQuotationAll($firm_quotations, $request, 'firm_q');
        } elseif($request->quotation_type == 6) {
            $firm_quotations = self::filterQuotationAll($firm_quotations, $request, 'firm_q');
        } elseif($request->quotation_type != 6) {
            $firm_quotations = collect([]);
        }

        // lấy thống kê
        $this->getStatistical($firm_quotations, 'statistical_firm_quotation', 6);

        if($request->quotation_type == 6) {
            $quotations = $quotations->union($service_quotations)->union($project_quotations)->union($firm_quotations);
        } else {
            $quotations = $quotations->union($service_quotations)->union($project_quotations);
        }

        if (empty($request->get('order'))) {
            $quotations->orderBy('created_at', 'DESC');
        }
        return $quotations;

    }

    public function filterQuotationAll($quotations, $request, $table)
    {
        if ($request->_type == 'all') {
//            if (Auth::user()->can('Xem tất cả báo giá')) {
//            } else if (Auth::user()->can('Xem báo giá công ty')) {
//                $quotations->where($table.'.company_id', Auth::user()->info->company_id);
//            } else if (Auth::user()->can('Xem báo giá phòng')) {
//                $department_ids = EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
//                $quotations->whereIn($table.'.department_id', $department_ids);
//            } else if (Auth::user()->can('Xem báo giá bộ phận')) {
//                $part_ids = EmployeeManagePart::where('employee_id', Auth::user()->id)->pluck('part_id')->toArray();
//                $quotations->whereIn($table.'.part_id', $part_ids);
//            } else $quotations->where($table.'.created_by', Auth::user()->id);
//            $quotations->where($table.'.status', '!=', 3)->where($table.'.created_by', '!=', config('admin'));
            if (Auth::user()->can('Xem tất cả báo giá')) {
            } else if (Auth::user()->can('Xem báo giá công ty')) {
                $quotations->where('ei.company_id', Auth::user()->info->company_id);
            } else if (Auth::user()->can('Xem báo giá phòng')) {
                $department_ids = EmployeeManageDepartment::where('employee_id', Auth::user()->id)->pluck('department_id')->toArray();
                $quotations->whereIn('ei.department_id', $department_ids);
            } else if (Auth::user()->can('Xem báo giá bộ phận')) {
                $part_ids = EmployeeManagePart::where('employee_id', Auth::user()->id)->pluck('part_id')->toArray();
                $quotations->whereIn('ei.part_id', $part_ids);
            }  else $quotations->where($table.'.created_by', Auth::user()->id);
            if($table != 'firm_q') {
                $quotations->where($table.'.status', '!=', 3)->where($table.'.created_by', '!=', config('admin'));
            } else $quotations->where($table.'.status', '!=', 1)->where($table.'.created_by', '!=', config('admin'));
        }

        if ($request->_type == 'index') {
            $quotations->where('ei.created_by', Auth::user()->id);
        }

        if (!empty($request->company)) {
            $quotations->where('ei.company_id', $request->company);
        }

        if (!empty($request->department)) {
            $quotations->where('ei.department_id', $request->department);
        }

        if (!empty($request->part)) {
            $quotations->where('ei.part_id', $request->part);
        }

        if (!empty($request->quotation_type)) {
            if($table == 'firm_q' && $request->quotation_type == 6) {
                $quotations->where($table.'.quotation_type', 1);
            } else {
                $quotations->where($table.'.quotation_type', $request->quotation_type);
            }
        }

        if (!empty($request->startDate)) {
            $quotations->where($table.'.created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $quotations->where($table.'.created_at', '<', addDay($request->endDate));
        }

        if (!empty($request->productName)) {
            if ($table == 'q') {
                $ids = QuotationProduct::where('product_name', 'like', '%' . $request->productName . '%')->pluck('quotation_id')->toArray();
            } else if ($table == 'svq') {
                $ids = ServiceQuotationItemProduct::where('product_name', 'like', '%' . $request->productName . '%')->pluck('service_quotation_id')->toArray();
            } else {
                $ids = ProjectQuotationGroupProduct::where('product_name', 'like', '%' . $request->productName . '%')->pluck('project_quotation_id')->toArray();
            }
            $quotations->whereIn($table.'.id', array_unique($ids));

        }

        if (!empty($request->productCode)) {
            if ($table == 'q') {
                $ids = QuotationProduct::where('code', 'like', '%' . $request->productCode . '%')->pluck('quotation_id')->toArray();
            } else if ($table == 'svq') {
                $ids = ServiceQuotationItemProduct::where('code', 'like', '%' . $request->productCode . '%')->pluck('service_quotation_id')->toArray();
            } else {
                $ids = ProjectQuotationGroupProduct::where('code', 'like', '%' . $request->productCode . '%')->pluck('project_quotation_id')->toArray();
            }
            $ids = QuotationProduct::where('code', 'like', '%' . $request->productCode . '%')->pluck('quotation_id')->toArray();
            $quotations->whereIn($table.'.id', array_unique($ids));
        }

        if (!empty($request->code)) {
            $quotations->where($table.'.code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->customer)) {
            $quotations->where($table.'.customer_id', $request->customer);
        }

        if (!empty($request->customer_name)) {
            $quotations->where($table.'.customer_name', 'like', '%' . $request->customer_name . '%');
        }

        if (!empty($request->created_by)) {
            $quotations->where($table.'.created_by', $request->created_by);
        }

        if (!empty($request->customer_phone)) {
            $phone = $request->customer_phone;
            $quotations->where(function ($q) use ($phone, $table) {
                $q->where($table.'.customer_contact_phone', 'like', '%' . $phone . '%')
                    ->orWhere($table.'.customer_mobile', 'like', '%' . $phone . '%');
            });
        }

        if (!empty($request->status)) {
            $status = $request->status;
            if ($table == 'proq') {
                $quotations->where($table.'.status', ProjectQuotation::getConst($status));
            } else {
                $quotations->where($table.'.status', Quotation::getConst($status));
            }
        }
        return $quotations;


    }

    public function getStatistical($quotations, $key, $quotation_type = null) {
        Cache::forget($key);

        if($quotation_type == 1) {
            // báo giá vật tư hàng hóa
            $statistical_quotation = [
                'record_qty' => $quotations->where('quotation_type', 1)->count(),
                'payed_cost' => $quotations->where('quotation_type', 1)->sum('payed_cost'),
            ];
            Cache::forever($key, $statistical_quotation);
        } elseif ($quotation_type == 2) {
            // báo giá thúc đẩy
            $statistical_quotation_2 = [
                'record_qty' => $quotations->where('quotation_type', 2)->count(),
                'payed_cost' => $quotations->where('quotation_type', 2)->sum('payed_cost'),
            ];
            Cache::forever($key, $statistical_quotation_2);
        } elseif ($quotation_type == 3) {
            // báo giá sửa chữa
            $statistical_quotation_3 = [
                'record_qty' => $quotations->where('quotation_type', 3)->count(),
                'payed_cost' => $quotations->where('quotation_type', 3)->sum('payed_cost'),
            ];
            Cache::forever($key, $statistical_quotation_3);
        }
        elseif($quotation_type == 6){
            // báo giá hãng
            $statistical_quotation_6 = [
                'record_qty' => $quotations->count(),
                'payed_cost' => $quotations->sum('total_after_vat'),
            ];
            Cache::forever($key, $statistical_quotation_6);
        }
        else{
            $statistical_quotation = [
                'record_qty' => $quotations->count(),
                'payed_cost' => $quotations->sum('payed_cost'),
            ];

            Cache::forever($key, $statistical_quotation);
        }

    }

}
