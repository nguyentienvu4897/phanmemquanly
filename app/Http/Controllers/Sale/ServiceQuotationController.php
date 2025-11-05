<?php

namespace App\Http\Controllers\Sale;

use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\ServiceQuotationStoreRequest;
use App\Http\Requests\Sale\ServiceQuotationUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\ServiceQuotation;
use App\Model\Sale\ServiceQuotation as ThisModel;
use App\Model\Sale\Supplier;
use Auth;
use Carbon\Carbon;
use DB;
use FastPDF;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Response;
use Spatie\Permission\Models\Role;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class ServiceQuotationController extends Controller
{
    use ResponseTrait;
    protected $view = 'sale.service_quotations';

    public function index(Request $request)
    {
        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', ReportTemplate::printServiceQuotationTemplates())
            ->get();
        $type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['merchandiseTemplates', 'type']));
    }

    public function ofDepartment()
    {
        if (!Auth::user()->isRole('Trưởng phòng')) return view('not_found');
        return view($this->view . '.of_department', compact([]));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->addColumn('customer_phone', function ($object) {
                return $object->customer_contact_phone ? $object->customer_contact_phone : $object->customer_mobile;
            }, 4)
            ->editColumn('code', function ($object) {
                $result = '<div><a href="' . route('serviceQuotation.show', $object->id) . '" title="Xem báo giá">' . $object->code . '</a></div>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                if ($object->created_at) {
                    return Carbon::parse($object->created_at)->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('approved_time', function ($object) {
                if ($object->approved_time) {
                    return Carbon::parse($object->approved_time)->format("d/m/Y");
                } else {
                    return '';
                }
            })
            ->editColumn('customer_id', function ($object) {
                return $object->customer->code . ' - ' . $object->customer_name;
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code. ' - ' .$object->employee_create->fullname;
            })
            ->editColumn('payed_cost', function ($object) {
                return formatCurrency($object->payed_cost);
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) use ($request) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                $result = $result . '<a href="' . route('serviceQuotation.print', $object->id) . '" title="In báo giá" class="dropdown-item print-quotation" data-id="' . $object->id . '"><i class ="fa fa-angle-right"></i>   In báo giá</a> ';
                //     '<a href="'.route('quotation.printExtraContent', $object->id).'" title="In thông số đầy đủ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In thông số đầy đủ</a> ';
                if (Auth::user()->id == $object->created_by) {
                    $result = $result . '<a href="' . route('serviceQuotation.create') . '?copy=' . $object->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    if ($object->status == 3) {
                        $result = $result . ' <a href="' . route('serviceQuotation.edit', $object->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                        $result = $result . ' <a href="' . route('serviceQuotation.delete', $object->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                    }
                    if ($object->status == 1) {
                        // $result = $result.'<a href="javascript:void(0)" title="Đăng ký khách hàng" data-quotation="'.$object->id.'" class="dropdown-item customer-register"><i class ="fa fa-angle-right"></i> Đăng ký khách hàng</a>';
                    }
                }
                if ($object->canCreateContract()) {
                    $result = $result . ' <a href="' . route('serviceContract.create') . '?quotation=' . $object->id . '" title="Tạo hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo hợp đồng</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'customer_id'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create() {
        $employee = auth()->user();

        // check chưa hoàn thành phiếu hoàn thiện hồ sơ
//        if($employee->checkOverdueDeadline()) {
//            $message = array(
//                "message" => "Có phiếu thông báo hoàn thiện hồ sơ chưa hoàn thành !",
//                "alert-type" => "warning"
//            );
//            return redirect()->route('serviceQuotation.index')->with($message);
//        }

        return view($this->view.'.create',  compact([]));
    }

    public function store(ServiceQuotationStoreRequest $request)
    {
        $employee = Auth::user();
        $customer = Customer::findOrFail($request->customer_id);
        if ($customer->status == 0) {
            return $this->responseErrors('Khách hàng đã bị khóa!');
        }

        DB::beginTransaction();
        try {
            $count = 1;
            if (ThisModel::whereYear('created_at', date("Y"))->count() > 0) {
                $count = ThisModel::whereYear('created_at', date("Y"))->max('count') + 1;
            }
            /** @var ServiceQuotation $object */
            $object = new ThisModel();
            $object->price_type = $request->price_type;
            $object->customer_contact_id = $request->customer_contact_id;
            $object->customer_contact_name = $request->customer_contact_name;
            $object->customer_contact_phone = $request->customer_contact_phone;
            $object->code = generateQuotationCode($employee, $count, 'BGDV_');
            $object->count = $count;
            $object->date_of_entering = $request->date_of_entering;
            $object->customer_id = $request->customer_id;
            $object->identity_card_number = $customer->customer_type == 2 ? $customer->tax_code : $customer->identity_card_number;
            $object->gara_name = $request->gara_name;
            $object->customer_name = $request->customer_name;
            $object->customer_type = $customer->customer_type;
            $object->customer_mobile = $request->customer_mobile;
            $object->customer_fax = $customer->fax;
            $object->customer_short_name = $customer->short_name;
            $object->customer_address = $request->customer_address;
            $object->customer_email = $request->customer_email;
            $object->note = $request->note;
            $object->product_price = $request->product_price;
            $object->work_price = $request->work_price;
            $object->sum_cost = $request->sum_cost;
            $object->total_price = $request->total_price;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->status = $request->status;
            $object->footer = $request->footer;
            $object->delivery_cost = $request->delivery_cost;
            $object->delivery_place = $request->delivery_place;
            $object->delivery_place_id = $request->delivery_place_id;
            $object->delivery_ward = $request->delivery_ward;
            $object->header = Auth::user()->info->company->header;

            if ($object->status == 1) $object->approved_time = Carbon::now();

            $object->save();

            $object->syncItems($request->get('items', []));
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);
            $object->syncQuotationProducts($request->get('quotation_products', []));

            $message = null;
            if ($object->status == 1) {
                $message = "Báo giá của bạn đã có hiệu lực";
            } elseif ($object->status == 3) {
                $message = "Báo giá lưu thành công! Báo giá cần được duyệt trước khi có hiệu lực";
            }
            DB::commit();

            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view . '.show', compact(['data', 'object']));
    }

    // In
    public function print($id)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = $object->print_template;
        return view('print', compact('template'));
    }

    public function edit($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');

        $data = ThisModel::getDataForEdit($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $roles = Role::where('status', 1)->orderBy('created_at', 'desc')->get();
        $parents = Customer::where('status', 1)
            ->where('parent_id', null)
            ->where('customer_type', 2)
            ->select(['id', 'fullname', 'tax_code'])
            ->get();

        return view($this->view.'.edit',  compact(['object', 'suppliers',
            'roles', 'data', 'customer_groups', 'parents']));
    }

    public function update(ServiceQuotationUpdateRequest $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $customer = Customer::findOrFail($request->customer_id);
        if ($customer->status == 0) {
            return $this->responseErrors('Khách hàng đã bị khóa!');
        }

        DB::beginTransaction();
        try {
            $object->customer_contact_id = $request->customer_contact_id;
            $object->customer_contact_name = $request->customer_contact_name;
            $object->customer_contact_phone = $request->customer_contact_phone;
            $object->date_of_entering = $request->date_of_entering;
            $object->customer_id = $request->customer_id;
            $object->identity_card_number = $customer->customer_type == 2 ? $customer->tax_code : $customer->identity_card_number;
            $object->gara_name = $request->gara_name;
            $object->customer_name = $request->customer_name;
            $object->customer_type = $customer->customer_type;
            $object->customer_mobile = $request->customer_mobile;
            $object->customer_fax = $customer->fax;
            $object->customer_short_name = $customer->short_name;
            $object->customer_address = $request->customer_address;
            $object->customer_email = $request->customer_email;
            $object->note = $request->note;
            $object->product_price = $request->product_price;
            $object->work_price = $request->work_price;
            $object->sum_cost = $request->sum_cost;
            $object->total_price = $request->total_price;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->status = $request->status;
            $object->footer = $request->footer;
            $object->delivery_cost = $request->delivery_cost;
            $object->delivery_place = $request->delivery_place;
            $object->delivery_place_id = $request->delivery_place_id;
            $object->delivery_ward = $request->delivery_ward;
            $object->header = Auth::user()->info->company->header;

            if ($object->status == 1) $object->approved_time = Carbon::now();

            $object->save();
            $object->syncItems($request->get('items', []));
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);
            $object->syncQuotationProducts($request->get('quotation_products', []));

            $message = null;
            if ($object->status == 1) {
                $message = "Báo giá của bạn đã có hiệu lực";
            } elseif ($object->status == 3) {
                $message = "Báo giá lưu thành công! Báo giá cần được duyệt trước khi có hiệu lực";
            }
            DB::commit();

            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    //    Hàm xóa báo giá
    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('serviceQuotation.index')->with($message);
        }

        $object->status = 0;
        $object->save();

        $message = array(
            "message" => "Xóa báo giá thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('serviceQuotation.index')->with($message);
    }

    // Lấy dữ liệu để tạo hợp đồng
    public function getDataForContract($id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canCreateContract()) {
            $json->success = false;
            $json->message = 'Báo giá đã chọn không hợp lệ';
            $json->data = [];
            return Response::json($json);
        }
        $data = ThisModel::getDataForContract($id);
        $json->data = $data;
        return Response::json($json);
    }

    public function getDataForEdit($id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        $data = ThisModel::getDataForEdit($id);
        $json->data = $data;
        return Response::json($json);
    }

    public function printTemplate($id, Request $request)
    {
        $quotation = ServiceQuotation::where('id', $id)->firstOrFail();
        if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        $template_type = $request->template_type ?: 0;
        $template = ReportTemplate::where('id', $request->get('template_id'))->firstOrFail();
        /** @var ServiceQuotation $quotation */
        $template = fillReport($template->template, $quotation->getPrintTemplate($template_type));
        $template = clearNull($template);

        if ($request->get('print_check_list')) {
            $services = $quotation->items->groupBy('service_id');
            foreach ($services as $items) {
                $count = 1;
                while ($count <= intval($items->sum('qty'))) {
                    $template_ = ReportTemplate::where('id', ReportTemplate::DANH_MUC_KIEM_TRA_BAO_DUONG)->firstOrFail();
                    $template_ = fillReport($template_->template, $quotation->printListServiceMaintain($items));
                    $template_ = clearNull($template_);
                    $template .= '<br><div class="page-break active"></div>' . $template_;
                    $count++;
                }
            }

        }

        return view($request->print_type == 'landscape' ? 'print_landscape' : 'print', compact('template'));

    }
}
