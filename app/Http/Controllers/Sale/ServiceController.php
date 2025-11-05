<?php

namespace App\Http\Controllers\Sale;

use App\Employee;
use App\ExcelExports\ServiceExport;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceStoreRequest;
use App\Http\Requests\ServiceUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Level;
use App\Model\Sale\NoteMaintenance;
use App\Model\Sale\Service;
use App\Model\Sale\Service as ThisModel;
use App\Model\Sale\ServiceLevel;
use App\Model\Sale\ServiceMaintain;
use App\Model\Sale\ServiceMaintainLevel;
use App\Model\Sale\ServiceQuotationItem;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Response;
use Validator;
use Yajra\DataTables\DataTables;

class ServiceController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.services';

    public function index()
    {
        return view($this->view . '.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('name', function ($object) {
                $companyWorkPrice = $object->company->work_price ?? 0;
                $coefficient_cost_price_service = $object->coefficient_cost_price_service;
                $service_level = $object->service_levels;

                $str = '';
                foreach ($service_level as $item) {
                    if($item->level) {
                        $str .= ($item->level->name ?? ''). ': '.  formatCurrency(floor($companyWorkPrice * $item->quota_work * $coefficient_cost_price_service)) . '</br>';
                    }
                }

                return "<a class='product-name'>$object->name</a>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Giá:</b></u></div>"
                    .$str
                    ."</div></div>";
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                } else {
                    if ($object->status == 0) {
                        return '<span class="bg-danger status-span">Khóa</span>';
                    }
                }
            })
            ->addColumn('action', function ($object) {
                return '<a href="' . route('service.create', ['service_id' => $object->id]) . '" title="Sao chép" class="btn btn-mini btn-primary edit"><i class="fa fa-copy"></i></a>
                        <a href="' . route('service.edit',
                        $object->id) . '" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('service.print',
                        $object->id) . '" title="In" class="btn btn-mini btn-info print"><i class="fa fa-print"></i></a> &nbsp;' .
                    '<a href="' . route('service.delete',
                        $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('company', function ($object) {
                return $object->company->name ?? '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->rawColumns(['status', 'action', 'name'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        $company = \Auth::user()->info->company;
        $company_work_price = $company->work_price;
        $companies = Company::all();
        foreach ($companies as $company) {
            $company->coefficient = 1;
        }
        return view($this->view . '.create', compact(['company_work_price', 'companies']));
    }

    public function edit($id)
    {
        list($object, $companies) = ThisModel::getDataForEdit($id);
        return view($this->view . '.edit', compact(['object', 'companies']));
    }

    // Hàm tạo mới
    public function store(ServiceStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->name = $request->name;
            $object->code = $request->code;
            $object->sale_max_percent = $request->sale_max_percent;
            $object->note = $request->note;
            $object->company_id = $request->company_id;
            $object->coefficient_cost_price_service = $request->coefficient_cost_price_service;
            $object->status = 1;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'services');
                $object->attachments = join(', ', $results);
            }

            $object->save();

            if ($request->maintains) {
                $object->saveServiceMaintain($request->maintains);
            }

            if ($request->companies) {
                $companies = [];
                foreach ($request->companies as $c) {
                    $companies[$c['id']] = ['coefficient' => $c['coefficient']];
                }
                $object->companies()->sync($companies);
            }

            $product_groups = $request->product_groups ?? [];
            $product_ids = [];
            foreach ($product_groups as $product_groups) {
                $product_ids[$product_groups['product_id']] = ['group_id' => $product_groups['group_id']];
            }
            $object->products()->sync($product_ids);

            DB::commit();

            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(ServiceUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);

            $object->name = $request->name;
            $object->code = $request->code;
            $object->sale_max_percent = $request->sale_max_percent;
            $object->note = $request->note;
            $object->company_id = $request->company_id;
            $object->status = $request->status;
            $object->coefficient_cost_price_service = $request->coefficient_cost_price_service;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'services');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            if ($request->maintains) {
                if(!$object->saveServiceMaintain($request->maintains)) {
                    return $this->responseErrors('Không thể xóa cấp dịch vụ đã được sử dụng!');
                }
            }

            if ($request->companies) {
                $companies = [];
                foreach ($request->companies as $c) {
                    $companies[$c['id']] = ['coefficient' => $c['coefficient']];
                }
                $object->companies()->sync($companies);
            }

            $product_groups = $request->product_groups ?? [];
            $product_ids = [];
            foreach ($product_groups as $product_groups) {
                $product_ids[$product_groups['product_id']] = ['group_id' => $product_groups['group_id']];
            }
            $object->products()->sync($product_ids);

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        if ($object->canDelete())
        {
            $object->deleteDB();
        } else {
            $object->status = 0;
            $object->save();
        }

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('service.index')->with($message);
    }

    public function getData($id, Request $request)
    {
        $customer_id = $request->customer_id;
        $object = ThisModel::query()
            ->select(['*', 'id as service_id'])
            ->with('related_products', 'related_products.group', 'service_levels', 'service_levels.level', 'companies')
            ->findOrFail($id);
        $object = $object->getDataForEditServiceQuotation($customer_id);
        return $this->responseSuccess($object);
    }

    public function print($id)
    {
        /** @var Employee $user */
        $service = Service::query()->findOrFail($id);
        $data = [];
        $data['HEADER'] = \Auth::user()->info->company->header;
        $data['NOI_DUNG_BAO_DUONG'] = $service->print_data;
        $data['TEN_DICH_VU'] = @$service ? mb_strtoupper($service->name, "UTF-8") : '';
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_MUC_KIEM_TRA_BAO_DUONG);
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function copy($id)
    {
        list($object, $companies) = ThisModel::getDataForEdit($id);
        return $this->responseSuccess([
            'service' => $object,
            'companies' => $companies
        ]);
    }

    // xuất excel
    public function exportExcel()
    {
        $services = ThisModel::with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'service_levels'=> function ($q) {
                $q->with('level');
            },
            'companies',
            'products' => function ($q) {
                $q->select(['products.id', 'products.name', 'products.code']);
            },
        ])->get();

        return (new ServiceExport())
            ->forData($services)
            ->download('Danh_sach_dich_vu.xlsx');
    }

    public function checkk() {
        $service_levels = ServiceLevel::query()->pluck('level_id')->toArray();
        $levels = Level::query()->pluck('id')->toArray();
        $diff = (array_unique(array_diff($service_levels, $levels)));

        $objects = ServiceLevel::query()->whereIn('level_id', array_unique(array_diff($service_levels, $levels)))->get()->pluck('service_id')->toArray();


        $service = Service::query()->whereIn('id', $objects)->with('service_levels.level')->get();

        $data = ['level_ids' => $diff, 'services' => $service];
        return $this->responseSuccess($data);
    }
}
