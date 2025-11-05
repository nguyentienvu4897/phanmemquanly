<?php

namespace App\Http\Controllers\Order;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Product\Unit;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\Group;
use App\Model\Sale\Supplier;
use App\Model\Common\Notification;
use App\Employee;
use App\ExcelExports\InlandOrderRequestsExcel;
use App\ExcelExports\ReportForBuyerExcel;
use App\ExcelExports\ReportForBuyerExcelRequest;
use App\Jobs\ReportForBuyerMailJob;
use App\Jobs\ReportForBuyerRequestMailJob;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\Customer;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\ReportTemplate;
use App\Model\Order\OrderNotification;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\ProductModel;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\Barcode;
use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandOrderRequestProductBuyer;
use App\Model\Order\InlandOrderRequestProductBuyerGroup;
use App\Model\Order\InlandOrderRequestProduct;
use App\Model\Order\InlandOrderRequestProductDetail;
use Yajra\DataTables\DataTables;

class InlandOrderRequestsController extends Controller
{
    public function index(Request $request) {
        $type = $request->type ?: 'index';
        $approvers = InlandOrderRequest::leftJoin('employees', 'employees.id', '=', 'inland_order_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        return view('orders.inland_order_requests.index', compact(['approvers', 'type']));
    }

    public function forApprover(Request $request) {
        $created_by = InlandOrderRequest::leftJoin('employees', 'employees.id', '=', 'inland_order_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $departments = Department::select(['id', 'name'])->get();
        return view('orders.inland_order_requests.approver_index', compact(['created_by', 'departments']));
    }

    public function forBuyer(Request $request) {
        $created_by = InlandOrderRequest::leftJoin('employees', 'employees.id', '=', 'inland_order_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $departments = Department::select(['id', 'name'])->get();
        return view('orders.inland_order_requests.buyer_index', compact(['created_by', 'departments']));
    }

    public function reportForBuyer(Request $request) {
        if (!(auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo công ty') || auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty'))) {
            return view('not_found');
        }
        $company_id = auth()->user()->info->company_id;
        if (auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty')) {
            $departments = Department::getForSelect();
            $created_by = Employee::getEmployeeData();
            // Duyệt giá
            $aprrove = Employee::getEmployeeApprove($company_id);
        } else {
            $departments = Department::getForSelect(auth()->user()->info->company_id);
            $created_by = Employee::getEmployeeData($company_id);
            // Duyệt giá
            $aprrove = Employee::getEmployeeApprove($company_id);
        }

        return view('orders.inland_order_requests.report_buyer_index', compact(['created_by', 'departments', 'aprrove']));
    }

    public function reportForBuyerSearchData(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $response = InlandOrderRequest::reportForBuyerSearchData($request);
        $summary =  $response->get()->toArray();
        $data = $response->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $data;
        $sum_qty = $summary ? collect($summary)->sum('p_qty') : 0;
        $sum_supplier_price = $summary ? collect($summary)->sum('p_supplier_price') : 0;
        $sum_total_supplier_price = $summary ? collect($summary)->sum('total_supplier_price') : 0;
        $sum_suggest_price = $summary ? collect($summary)->sum('p_suggest_price') : 0;
        $sum_total_suggest_price = $summary ? collect($summary)->sum('total_suggest_price') : 0;
        $sum_diff_price = $summary ? collect($summary)->sum('diff_price') : 0;
        $json->summary = [
            'sum_qty' => $sum_qty,
            'sum_supplier_price' => $sum_supplier_price,
            'sum_total_supplier_price' => $sum_total_supplier_price,
            'sum_suggest_price' => $sum_suggest_price,
            'sum_total_suggest_price' => $sum_total_suggest_price,
            'sum_diff_price' => $sum_diff_price,

        ];
        return Response::json($json);
    }

    public function printReportForBuyer(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo công ty') || auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty'))) {
            return view('not_found');
        }
        $filter = $request->all();
        // Count data
        $response = InlandOrderRequest::reportForBuyerSearchData($request);
        $count = $response->count();
        $user = auth()->user();
        if ($count < 1000) {
            $data = $response->get();
            $summary =  $response->get()->toArray();
            $data->sum_qty = $summary ? collect($summary)->sum('p_qty') : 0;
            $data->sum_supplier_price = $summary ? collect($summary)->sum('p_supplier_price') : 0;
            $data->sum_total_supplier_price = $summary ? collect($summary)->sum('total_supplier_price') : 0;
            $data->sum_suggest_price = $summary ? collect($summary)->sum('p_suggest_price') : 0;
            $data->sum_total_suggest_price = $summary ? collect($summary)->sum('total_suggest_price') : 0;
            $data->sum_diff_price = $summary ? collect($summary)->sum('diff_price') : 0;

            $result['CHI_TIET'] = InlandOrderRequest::printReportForBuyer($data);
            $result['HEADER'] = $user->info->company->header;
            $result['TU_NGAY'] = $filter['from_date'] ? Carbon::parse($filter['from_date'])->format('d/m/Y') : '';
            $result['DEN_NGAY'] = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
            $template = ReportTemplate::query()->findOrFail(ReportTemplate::BAO_CAO_CHI_TIET_DUYET_GIA_HANG_MUA_NGOAI);
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            ReportForBuyerMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo chi tiết duyệt giá hàng mua ngoài sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    // xuất excel báo cáo tồn theo kho
    public function exportReportForBuyer(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo công ty') || auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty'))) {
            return view('not_found');
        }

        $filter = $request->all();
        // Count data
        $response = InlandOrderRequest::reportForBuyerSearchData($request);
        $count = $response->count();
        $user = auth()->user();
        if ($count < 1000) {
            $data = $response->get();
            $summary =  $response->get()->toArray();
            $data->sum_qty = $summary ? collect($summary)->sum('p_qty') : 0;
            $data->sum_supplier_price = $summary ? collect($summary)->sum('p_supplier_price') : 0;
            $data->sum_total_supplier_price = $summary ? collect($summary)->sum('total_supplier_price') : 0;
            $data->sum_suggest_price = $summary ? collect($summary)->sum('p_suggest_price') : 0;
            $data->sum_total_suggest_price = $summary ? collect($summary)->sum('total_suggest_price') : 0;
            $data->sum_diff_price = $summary ? collect($summary)->sum('diff_price') : 0;
            return (new ReportForBuyerExcel)
                ->forData($data, $filter, $user)
                ->download('bao_cao_chi_tiet_duyet_gia_hang_mua_ngoai.xlsx');
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            ReportForBuyerMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo chi tiết duyệt giá hàng mua ngoài sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function reportForBuyerRequest(Request $request) {
        if (!(auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo công ty') || auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty'))) {
            return view('not_found');
        }
        $company_id = auth()->user()->info->company_id;
        if (auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty')) {
            $departments = Department::getForSelect();
            $created_by = Employee::getEmployeeData();
            // Duyệt giá
            $aprrove = Employee::getEmployeeApprove($company_id);
        } else {
            $departments = Department::getForSelect(auth()->user()->info->company_id);
            $created_by = Employee::getEmployeeData($company_id);
            // Duyệt giá
            $aprrove = Employee::getEmployeeApprove($company_id);
        }
        return view('orders.inland_order_requests.report_buyer_request_index', compact(['created_by', 'departments', 'aprrove']));
    }

    public function reportForBuyerRequestSearchData(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $response = InlandOrderRequest::reportForBuyerRequestSearchData($request);
        $summary =  $response->get()->toArray();
        $data = $response->paginate($request->per_page, '', 'page', $request->current_page);
        $json->data = $data;
        $sum_qty = $summary ? collect($summary)->sum('p_qty') : 0;
        $sum_supplier_price = $summary ? collect($summary)->sum('p_supplier_price') : 0;
        $sum_total_supplier_price = $summary ? collect($summary)->sum('total_supplier_price') : 0;
        $sum_suggest_price = $summary ? collect($summary)->sum('p_suggest_price') : 0;
        $sum_total_suggest_price = $summary ? collect($summary)->sum('total_suggest_price') : 0;
        $sum_diff_price = $summary ? collect($summary)->sum('diff_price') : 0;
        $json->summary = [
            'sum_qty' => $sum_qty,
            'sum_supplier_price' => $sum_supplier_price,
            'sum_total_supplier_price' => $sum_total_supplier_price,
            'sum_suggest_price' => $sum_suggest_price,
            'sum_total_suggest_price' => $sum_total_suggest_price,
            'sum_diff_price' => $sum_diff_price,

        ];
        return Response::json($json);
    }

    public function printReportForBuyerRequest(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo công ty') || auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty'))) {
            return view('not_found');
        }
        $filter = $request->all();

        $response = InlandOrderRequest::reportForBuyerRequestSearchData($request);
        $count = $response->count();
        $user = auth()->user();

        if ($count < 1000) {
            $data = $response->get();
            $summary =  $response->get()->toArray();
            $data->sum_qty = $summary ? collect($summary)->sum('p_qty') : 0;
            $data->sum_supplier_price = $summary ? collect($summary)->sum('p_supplier_price') : 0;
            $data->sum_total_supplier_price = $summary ? collect($summary)->sum('total_supplier_price') : 0;
            $data->sum_suggest_price = $summary ? collect($summary)->sum('p_suggest_price') : 0;
            $data->sum_total_suggest_price = $summary ? collect($summary)->sum('total_suggest_price') : 0;
            $data->sum_diff_price = $summary ? collect($summary)->sum('diff_price') : 0;

            $result['CHI_TIET'] = InlandOrderRequest::printReportForBuyerRequest($data);
            $result['HEADER'] = $user->info->company->header;
            $result['TU_NGAY'] = $filter['from_date'] ? Carbon::parse($filter['from_date'])->format('d/m/Y') : '';
            $result['DEN_NGAY'] = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
            $template = ReportTemplate::query()->findOrFail(ReportTemplate::BAO_CAO_TONG_HOP_DUYET_GIA_HANG_MUA_NGOAI);
            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            ReportForBuyerRequestMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo tổng hợp duyệt giá hàng mua ngoài sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    // xuất excel báo cáo tồn theo kho
    public function exportReportForBuyerRequest(Request $request)
    {
        if (!(auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo công ty') || auth()->user()->can('Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty'))) {
            return view('not_found');
        }

        $filter = $request->all();
        // Count data
        $response = InlandOrderRequest::reportForBuyerRequestSearchData($request);
        $count = $response->count();
        $user = auth()->user();
        if ($count < 1000) {
            $data = $response->get();
            $summary =  $response->get()->toArray();
            $data->sum_qty = $summary ? collect($summary)->sum('p_qty') : 0;
            $data->sum_supplier_price = $summary ? collect($summary)->sum('p_supplier_price') : 0;
            $data->sum_total_supplier_price = $summary ? collect($summary)->sum('total_supplier_price') : 0;
            $data->sum_suggest_price = $summary ? collect($summary)->sum('p_suggest_price') : 0;
            $data->sum_total_suggest_price = $summary ? collect($summary)->sum('total_suggest_price') : 0;
            $data->sum_diff_price = $summary ? collect($summary)->sum('diff_price') : 0;
            return (new ReportForBuyerExcelRequest)
                ->forData($data, $filter, $user)
                ->download('bao_cao_tong_hop_duyet_gia_hang_mua_ngoai.xlsx');
        } else {
            $userIsBoss = $user->isRole('Tổng giám đốc');
            ReportForBuyerRequestMailJob::dispatch($user, $request, $userIsBoss);
            $message = array(
                "message" => "Báo cáo tổng hợp duyệt giá hàng mua ngoài sẽ gửi về mail của bạn trong ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }

    public function forDepartmentApprover(Request $request) {
        $created_by = InlandOrderRequest::leftJoin('employees', 'employees.id', '=', 'inland_order_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $departments = Department::select(['id', 'name'])->get();
        return view('orders.inland_order_requests.department_approver_index', compact(['created_by', 'departments']));
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = InlandOrderRequest::findOrFail($id);
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $req->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

    public function searchData(Request $request) {
        $objects = InlandOrderRequest::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('inlandOrderRequest.show', $object->id).'"  target="_blank">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('received_time', function ($object) {
                return $object->received_time ? Carbon::parse($object->received_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                if (!$object->employee_create) return '';
                return "<div class='product-name text-info'>".$object->employee_create->fullname."</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>".($object->employee_create->email ?? '').
                        "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>".($object->employee_create->info->telephone ?? '')
                    ."</div></div>";
            })
             ->addColumn('department', function ($object) {
                return $object->employee_create->info->department->name;
            })
            // ->editColumn('department_name', function ($object) {
            //     return $object->department_approver_id ? $object->department_approver->departments->name : '';
            // })
            ->editColumn('approver', function ($object) {
                if (!$object->approver) return '';
                return "<div class='product-name text-info'>".$object->approver->fullname."</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>".($object->approver->email ?? '').
                        "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>".($object->approver->info->telephone ?? '')
                    ."</div></div>";
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt giá</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt giá</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 6) {
                    return '<span class="bg-danger status-span">Chờ TP duyệt</span>';
                } else if ($object->status == 0) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-success status-span">Đang lập hợp đồng</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-success status-span">Đã lập hợp đồng</span>';
                }
            })
            ->addColumn('action', function ($object) {
                /** @var InLandOrderRequest $object */
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="'.route('inlandOrderRequest.print', $object->id).'"  class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandOrderRequest.edit', $object->id).'"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                    $result = $result. ' <a href="' . route('inlandOrderRequest.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa yêu cầu</a>';
                }
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('inlandOrderRequest.preApprove', $object->id).'"  class="dropdown-item" title="Duyệt yêu cầu"><i class="fa fa-angle-right"></i> Duyệt yêu cầu</a>';
                }
                if ($object->canDepartmentApprove()) {
                    $result = $result. ' <a href="'.route('inlandOrderRequest.show', $object->id).'"  class="dropdown-item" title="TP duyệt yêu cầu"><i class="fa fa-angle-right"></i> TP duyệt yêu cầu</a>';
                }
                if ($object->canBackApproved()) {
                    $result = $result. ' <a href="'.route('inlandOrderRequest.backApprove', $object->id).'"  class="dropdown-item" title="Yêu cầu duyệt lại giá"><i class="fa fa-angle-right"></i> Yêu cầu duyệt lại giá</a>';
                }
                if ($object->canContract()) {
                    $result = $result. ' <a href="'.route('inlandBuyContract.create', ['buyer_group_id' => $object->buyers[0]->id]).'"  class="dropdown-item" title="Lập hợp đồng"><i class="fa fa-angle-right"></i> Lập hợp đồng</a>';
                }
                if ($object->status == InlandOrderRequest::DA_DUYET) {
                    $result = $result. ' <a href="'.route('inlandOrderRequest.cancel', $object->id).'"  class="dropdown-item cancel" title="Hủy"><i class="fa fa-angle-right"></i> Hủy</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'created_by', 'status', 'action', 'approver', 'department_name'])
            ->addIndexColumn()
            ->make(true);
    }

    public function searchForInlandContract(Request $request) {
        $objects = InlandOrderRequest::searchForInlandContract($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="javascript:void(0)">'.$object->parent->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->parent->created_at)->format("d/m/Y");
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getDataForInlandContract(Request $request) {
        $json = new stdClass();
        if (empty($request->buyer_group)) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $buyer_group = InlandOrderRequestProductBuyerGroup::findOrFail($request->buyer_group);
        if ($buyer_group->is_finished) {
            $json->success = false;
            $json->message = "Toàn bộ hàng hóa đã được lập thành hợp đồng";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = InlandOrderRequestProductBuyerGroup::getDataForBuyContract($request->buyer_group);
        return Response::json($json);
    }

    public function create(Request $request) {
        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::where('status', 1)->select(['id', 'name'])->orderBy('name', 'desc')->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $units = Unit::where('status', 1)->orderBy('created_at', 'desc')->get();
        $brands = Brand::where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::where('status', 1)->orderBy('created_at', 'desc')->get();
        $origins = Origin::where('status', 1)->orderBy('created_at', 'desc')->get();
        $groups = Group::where('status', 1)->orderBy('created_at', 'desc')->get();
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();

        $parents = Customer::where('status', 1)
            ->where('parent_id', null)
            ->where('customer_type', 2)
            ->select(['id', 'fullname', 'tax_code'])
            ->get();

        return view('orders.inland_order_requests.create', compact(['units', 'brands', 'manufactures', 'origins', 'groups', 'customer_groups', 'parents',
            'models', 'scopes', 'chapters', 'job_groups', 'clusters', 'groupClassify', 'barcodes', 'suppliers']));
    }

    public function edit(Request $request, $id) {
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = InlandOrderRequest::getDataForEdit($id);
        $groupClassify = ProductGroupClassify::select(['scope_id', 'chapter_id', 'job_group_id', 'job_cluster_id', 'group_id'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::where('status', 1)->select(['id', 'name'])->orderBy('name', 'desc')->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $units = Unit::where('status', 1)->orderBy('created_at', 'desc')->get();
        $brands = Brand::where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::where('status', 1)->orderBy('created_at', 'desc')->get();
        $origins = Origin::where('status', 1)->orderBy('created_at', 'desc')->get();
        $groups = Group::where('status', 1)->orderBy('created_at', 'desc')->get();
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();

        $parents = Customer::where('status', 1)
            ->where('parent_id', null)
            ->where('customer_type', 2)
            ->select(['id', 'fullname', 'tax_code'])
            ->get();
        return view('orders.inland_order_requests.edit', compact(['units', 'brands', 'manufactures', 'origins', 'groups', 'customer_groups', 'parents',
            'models', 'scopes', 'chapters', 'job_groups', 'clusters', 'groupClassify', 'barcodes', 'object', 'suppliers']));
    }

    public function show(Request $request, $id) {
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = InlandOrderRequest::getDataForShow($id);
        return view('orders.inland_order_requests.show', compact(['object', 'data']));
    }

    public function store(Request $request) {
        $rule = [
            'status' => 'required|numeric|in:6,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.note' => 'nullable|max:255',
            'products.*.suggest_price' => 'required|numeric|min:1|max:999999999999',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.customer_id' => 'required|exists:customers,id',
            'products.*.details.*.date_needed' => 'required|date|after:today',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.note' => 'nullable|max:255',
            'note' => 'required|max:255',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240'
        ];

        $translate = [
            'brand_id.required' => 'Bắt buộc phải nhập',
            'products.required' => 'Bắt buộc phải nhập',
            'products.min' => 'Bắt buộc phải nhập',
            'products.*.product_id.required' => 'Bắt buộc phải nhập',
            'products.*.suggest_price.required' => 'Bắt buộc phải nhập',
            'products.*.suggest_price.numeric' => 'Không hợp lệ',
            'products.*.suggest_price.min' => 'Không hợp lệ',
            'products.*.suggest_price.max' => 'Không hợp lệ',
            'products.*.unit_id.required' => 'Bắt buộc phải nhập',
            'products.*.details.required' => 'Bắt buộc phải nhập',
            'products.*.details.min' => 'Bắt buộc phải nhập',
            'products.*.details.*.customer_id.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.numeric' => 'Không hợp lệ',
            'products.*.details.*.qty.min' => 'Không hợp lệ',
            'products.*.details.*.qty.max' => 'Không hợp lệ',
            'products.*.details.*.date_needed.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.date_needed.date' => 'Không hợp lệ',
            'products.*.details.*.date_needed.after' => 'Không hợp lệ',
            'note.max' => 'Không được nhập quá 255 ký tự',
            'attachments.required' => 'Bắt buộc phải chọn',
            'attachments.min' => 'Bắt buộc phải chọn',
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Không hợp lệ',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo yêu cầu thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = new InlandOrderRequest();
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->note = $request->note;
            $object->vat_percent = $request->vat_percent;
            $object->cost_after_vat = $request->cost_after_vat;
            $object->vat_cost = $request->vat_cost;
            $object->total_cost = $request->total_cost;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_order_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();

            $object->syncProducts($request->products);

            $json->success = true;
            if ($object->status == 6) {
                $permission = 'Duyệt yêu cầu đặt hàng ngoài';
                $employees = Employee::permission($permission);
                $employees->leftJoin('employee_infos', 'employee_infos.id', '=', 'employees.employee_info_id')
                    ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
                    ->where('employees.status', 1);
                $department_employee_ids = EmployeeManageDepartment::where('department_id', Auth::user()->info->department_id)->pluck('employee_id')->toArray();
                $part_employee_ids = EmployeeManagePart::where('part_id', Auth::user()->info->part_id)->pluck('employee_id')->toArray();
                $employee_ids = array_merge($department_employee_ids, $part_employee_ids);
                $employees = $employees->whereIn('employees.id', $employee_ids);
                $employees = $employees->select(['employee_infos.fullname as name', 'employee_infos.code', 'employees.id', 'departments.name as department_name', 'departments.id as department_id'])
                    ->with([
                        'roles' => function ($query) use ($request) {
                            $query->orderBy('employee_has_roles.position');
                            if ($request->role_by_company_current == "true") {
                                $query->where('company_id', Auth::user()->info->company_id);
                            }
                        }
                    ])
                    ->get();
                foreach ($employees as $employee) {
                    $notification = new Notification();
                    $notification->url = route("inlandOrderRequest.show", $object->id, false);
                    $notification->content = "Bạn có một yêu cầu đặt hàng ngoài cần duyệt từ " . Auth::user()->fullname;
                    $notification->status = 0;
                    $notification->receiver_id = $employee->id;
                    $notification->created_by = Auth::user()->id;

                    $notification->save();

                    Redis::publish("user_notification_" . $employee->id, messageFromNotification($notification));
                    $json->message = "Yêu cầu của bạn đã được gửi";
                }
            }

            if ($object->status == 3) {
                $json->message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
            }
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'status' => 'required|numeric|in:6,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.note' => 'nullable|max:255',
            'products.*.suggest_price' => 'required|numeric|min:1|max:999999999999',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.customer_id' => 'required|exists:customers,id',
            'products.*.details.*.date_needed' => 'required|date|after:today',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.note' => 'nullable|max:255',
            'note' => 'required|max:255',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240'
        ];

        $translate = [
            'brand_id.required' => 'Bắt buộc phải nhập',
            'products.required' => 'Bắt buộc phải nhập',
            'products.min' => 'Bắt buộc phải nhập',
            'products.*.product_id.required' => 'Bắt buộc phải nhập',
            'products.*.note.required' => 'Bắt buộc phải nhập',
            'products.*.suggest_price.required' => 'Bắt buộc phải nhập',
            'products.*.suggest_price.numeric' => 'Không hợp lệ',
            'products.*.suggest_price.min' => 'Không hợp lệ',
            'products.*.suggest_price.max' => 'Không hợp lệ',
            'products.*.unit_id.required' => 'Bắt buộc phải nhập',
            'products.*.details.required' => 'Bắt buộc phải nhập',
            'products.*.details.min' => 'Bắt buộc phải nhập',
            'products.*.details.*.customer_id.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.numeric' => 'Không hợp lệ',
            'products.*.details.*.qty.min' => 'Không hợp lệ',
            'products.*.details.*.qty.max' => 'Không hợp lệ',
            'products.*.details.*.date_needed.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.date_needed.date' => 'Không hợp lệ',
            'products.*.details.*.date_needed.after' => 'Không hợp lệ',
            'products.*.details.*.note.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Không được nhập quá 255 ký tự',
            'attachments.required' => 'Bắt buộc phải chọn',
            'attachments.min' => 'Bắt buộc phải chọn',
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Không hợp lệ',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa yêu cầu thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->note = $request->note;
            $object->vat_percent = $request->vat_percent;
            $object->cost_after_vat = $request->cost_after_vat;
            $object->vat_cost = $request->vat_cost;
            $object->total_cost = $request->total_cost;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_order_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->syncProducts($request->products);

            $json->success = true;
            if ($object->status == 6) {
                $permission = 'Duyệt yêu cầu đặt hàng ngoài';
                $employees = Employee::permission($permission);
                $employees->leftJoin('employee_infos', 'employee_infos.id', '=', 'employees.employee_info_id')
                    ->leftJoin('departments', 'employee_infos.department_id', '=', 'departments.id')
                    ->where('employees.status', 1);
                $department_employee_ids = EmployeeManageDepartment::where('department_id', Auth::user()->info->department_id)->pluck('employee_id')->toArray();
                $part_employee_ids = EmployeeManagePart::where('part_id', Auth::user()->info->part_id)->pluck('employee_id')->toArray();
                $employee_ids = array_merge($department_employee_ids, $part_employee_ids);
                $employees = $employees->whereIn('employees.id', $employee_ids);
                $employees = $employees->select(['employee_infos.fullname as name', 'employee_infos.code', 'employees.id', 'departments.name as department_name', 'departments.id as department_id'])
                    ->with([
                        'roles' => function ($query) use ($request) {
                            $query->orderBy('employee_has_roles.position');
                            if ($request->role_by_company_current == "true") {
                                $query->where('company_id', Auth::user()->info->company_id);
                            }
                        }
                    ])
                    ->get();
                foreach ($employees as $employee) {
                    $notification = new Notification();
                    $notification->url = route("inlandOrderRequest.show", $object->id, false);
                    $notification->content = "Bạn có một yêu cầu đặt hàng ngoài cần duyệt từ " . Auth::user()->fullname;
                    $notification->status = 0;
                    $notification->receiver_id = $employee->id;
                    $notification->created_by = Auth::user()->id;

                    $notification->save();

                    Redis::publish("user_notification_" . $employee->id, messageFromNotification($notification));
                    $json->message = "Yêu cầu của bạn đã được gửi";
                }
            }

            if ($object->status == 3) {
                $json->message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
            }
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function departmentApprove(Request $request, $id) {
        $json = new stdClass();
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canDepartmentApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'status' => 'required|numeric|in:2,3',
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'department_approver_comment' => 'required|max:255'
            ]);
        }

        $translate =
            [
                'department_approver_comment.required' => 'Bắt buộc phải nhập',
                'department_approver_comment.max' => 'Không được nhập quá 255 ký tự',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->department_approver_comment = $request->department_approver_comment;
            $object->status = $request->status;
            $object->department_approver_id = Auth::user()->id;
            $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
            $object->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("inlandOrderRequest.show", $object->id, false);
            if ($object->status == 2) $notification->content = "Trưởng phòng ".Auth::user()->fullname." đã duyệt yêu cầu đặt hàng ngoài <b>$object->code</b>";
            else if ($object->status == 3) $notification->content = "Trưởng phòng ".Auth::user()->fullname." không duyệt yêu cầu đặt hàng ngoài <b>$object->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            if ($object->status == 2) {
                $notifications = [];
                foreach(Employee::withPermission('Kiểm soát yêu cầu đặt hàng ngoài') as $user) {
                    $notification = [
                        'url' => route("inlandOrderRequest.preApprove", $object->id, false),
                        'content' => "Bạn có một yêu cầu đặt hàng ngoài cần duyệt từ ".$object->employee_create->fullname,
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $object->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("inlandOrderRequest.preApprove", $object->id, false),
                    'content' => "Bạn có một yêu cầu đặt hàng ngoài cần duyệt từ ".$object->employee_create->fullname,
                    'sender_name' => $object->employee_create->fullname,
                    'sender_avatar' => $object->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("kiem_soat".Auth::user()->info->company_id, json_encode($message));
            }
            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function preApprove(Request $request, $id) {
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canApprove()) return redirect()->route("inlandOrderRequest.show", $object->id);
        $data = InlandOrderRequest::getDataForShow($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();
        $buyers = Employee::leftJoin('employee_infos', 'employee_infos.id', '=', 'employees.employee_info_id')
            ->leftJoin('departments', 'departments.id', '=', 'employee_infos.department_id')
            ->select(['employees.id', DB::raw("CONCAT(departments.code, ' - ' , employee_infos.fullname) AS name")])
            ->get();
        return view('orders.inland_order_requests.preApprove', compact(['object', 'suppliers', 'buyers', 'data']));
    }

    public function reject(Request $request, $id) {
        $json = new stdClass();
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'approver_comment' => 'required|max:255'
        ];

        $translate =
            [
                'approver_comment.required' => 'Bắt buộc phải nhập',
                'approver_comment.max' => 'Không được nhập quá 255 ký tự',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->approver_comment = $request->approver_comment;
            $object->status = 3;
            $object->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("inlandOrderRequest.show", $object->id, false);
            $notification->content = Auth::user()->fullname." không duyệt yêu cầu đặt hàng ngoài <b>$object->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));
            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $json = new stdClass();
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.supplier_price' => 'required|numeric|min:1|max:999999999999',
            'products.*.supplier_id' => 'nullable|exists:customers,id',
            'products.*.buyers' => 'required|array|min:1',
            'products.*.buyers.*.qty' => 'required|numeric|min:1',
        ];

        $translate = [
            'products.required' => 'Bắt buộc phải nhập',
            'products.min' => 'Bắt buộc phải nhập',
            'products.*.product_id.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_id.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Không hợp lệ',
            'products.*.supplier_price.max' => 'Không hợp lệ',
            'products.*.buyers.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.buyers.*.qty.min' => 'Bắt buộc phải nhập',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Duyệt yêu cầu thất bại!";
            return Response::json($json);
        }

        if (count($object->products) != count($request->products)) {
            $json->success = false;
            $json->message = "Thông tin không khớp!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->status = 1;
            $object->approver_comment = $request->approver_comment;
            $object->approved_time = Carbon::now();
            $object->approver_id = Auth::user()->id;

            $object->save();
            $buyer_id = $request->person_buyer;

            foreach($request->products as $pro) {
                $product = InlandOrderRequestProduct::where('parent_id', $object->id)
                    ->where('product_id', $pro['product_id'])
                    ->firstOrFail();
                $product->supplier_price = $pro['supplier_price'];
                $product->supplier_id = isset($pro['supplier_id']) ? $pro['supplier_id'] : null;
                foreach($pro['buyers'] as $b) {
                    $group = InlandOrderRequestProductBuyerGroup::where('parent_id', $object->id)
                        ->where('buyer_id', $buyer_id)
                        ->first();
                    if (!$group) {
                        $group = new InlandOrderRequestProductBuyerGroup();
                        $group->buyer_id = $buyer_id;
                        $group->parent_id =  $object->id;
                        $group->save();
                    }
                    $buyer = InlandOrderRequestProductBuyer::where('buyer_id', $buyer_id)
                        ->where('buyer_group_id', $group->id)
                        ->where('request_product_id', $product->id)
                        ->where('product_id', $product->product_id)
                        ->first();
                    if (!$buyer) {
                        $buyer = new InlandOrderRequestProductBuyer();
                        $buyer->buyer_id = $buyer_id;
                        $buyer->buyer_group_id = $group->id;
                        $buyer->request_product_id = $product->id;
                        $buyer->product_id = $product->product_id;
                        $buyer->qty = $b['qty'];
                        $buyer->qty_in_contract = 0;
                        $buyer->arrived_qty = 0;
                        $buyer->save();
                    }
                }
                $product->save();
            }

            $groups = InlandOrderRequestProductBuyerGroup::where('parent_id', $object->id)->get();

            foreach($groups as $group) {
                $notification = new Notification();
                $notification->url = route("inlandOrderRequest.show", $object->id, false);
                $notification->content = "Bạn có một yêu cầu đặt hàng cần đi mua từ ".$object->employee_create->fullname;
                $notification->status = 0;
                $notification->receiver_id = $group->buyer_id;
                $notification->created_by = $object->created_by;

                $notification->save();

                Redis::publish("user_notification_".$group->buyer_id, messageFromNotification($notification));
            }

            $notification = new Notification();
            $notification->url = route("inlandOrderRequest.show", $object->id, false);
            $notification->content = Auth::user()->fullname." đã duyệt giá yêu cầu đặt hàng ngoài <b>".$object->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            $json->success = true;
            $json->message = "Duyệt yêu cầu thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function backApproveSm(Request $request, $id) {
        $json = new stdClass();
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canBackApproved()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }

        $rule = [
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.supplier_price' => 'required|numeric|min:1|max:999999999999',
            'products.*.supplier_id' => 'nullable|exists:customers,id',
            'products.*.suggest_price' => 'required|numeric|min:1|max:999999999999',
            'products.*.buyers' => 'required|array|min:1',
            'products.*.buyers.*.qty' => 'required|numeric|min:1',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240'
        ];

        $translate = [
            'products.required' => 'Bắt buộc phải nhập',
            'products.min' => 'Bắt buộc phải nhập',
            'products.*.product_id.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_id.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Không hợp lệ',
            'products.*.supplier_price.max' => 'Không hợp lệ',
            'products.*.buyers.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.buyers.*.qty.min' => 'Bắt buộc phải nhập',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Yêu cầu duyệt lại giá thất bại!";
            return Response::json($json);
        }

        if (count($object->products) != count($request->products)) {
            $json->success = false;
            $json->message = "Thông tin không khớp!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->status = $request->status;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_order_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            foreach($request->products as $pro) {
                $product = InlandOrderRequestProduct::where('parent_id', $object->id)
                    ->where('product_id', $pro['product_id'])
                    ->firstOrFail();
                $product->suggest_price = $pro['suggest_price'];
                $product->supplier_id = isset($pro['supplier_id']) ? $pro['supplier_id'] : null;
                $product->save();
            }
            $json->success = true;
            if ($object->status == 2) {
                $notifications = [];
                foreach(Employee::withPermission('Kiểm soát yêu cầu đặt hàng ngoài') as $user) {
                    $notification = [
                        'url' => route("inlandOrderRequest.preApprove", $object->id, false),
                        'content' => "Bạn có một yêu cầu đặt hàng ngoài cần duyệt lại giá từ ".$object->employee_create->fullname,
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $object->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("inlandOrderRequest.preApprove", $object->id, false),
                    'content' => "Bạn có một yêu cầu đặt hàng ngoài cần duyệt lại giá từ ".$object->employee_create->fullname,
                    'sender_name' => $object->employee_create->fullname,
                    'sender_avatar' => $object->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("kiem_soat".Auth::user()->info->company_id, json_encode($message));
            }
            $json->message = "Thao tác thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id) {
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canDelete()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        $product_ids = InlandOrderRequestProduct::where('parent_id', $object->id)->pluck('id')->toArray();
        InlandOrderRequestProductDetail::whereIn('parent_id', $product_ids)->delete();
        InlandOrderRequestProduct::where('parent_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('inlandOrderRequest.index')->with($message);
    }

    public function print(Request $request, $id) {
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = $object->print_template ?? '';
        return view('print', compact('template'));
    }

    public function export(Request $request) {
        $object = InlandOrderRequest::searchByFilter($request);
        $data = $object->get();

        return (new InlandOrderRequestsExcel())
            ->forData($data)
            ->download('danh_sach_dat_hang_ngoai.xlsx');
    }

    public function backApprove(Request $request, $id) {
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canBackApproved()) return view('not_found');
        $data = InlandOrderRequest::getDataForShow($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();
        $buyers = Employee::leftJoin('employee_infos', 'employee_infos.id', '=', 'employees.employee_info_id')
            ->leftJoin('departments', 'departments.id', '=', 'employee_infos.department_id')
            ->select(['employees.id', DB::raw("CONCAT(departments.code, ' - ' , employee_infos.fullname) AS name")])
            ->get();
        $brands = Brand::where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::where('status', 1)->orderBy('created_at', 'desc')->get();
        $origins = Origin::where('status', 1)->orderBy('created_at', 'desc')->get();
        $groups = Group::where('status', 1)->orderBy('created_at', 'desc')->get();
        $customer_groups = CustomerGroup::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = ProductModel::where('status', 1)->select(['id', 'name'])->orderBy('name', 'desc')->get();

        return view('orders.inland_order_requests.backApprove', compact(['object', 'suppliers', 'buyers', 'data', 'brands', 'manufactures', 'origins', 'groups', 'models']));
    }

    public function cancel($id)
    {
        $object = InlandOrderRequest::findOrFail($id);
        if (!$object->canCancel()) {
            $notificationMsg = array(
                "message" => "Không thể hủy phiếu yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $object->status = InlandOrderRequest::DA_HUY;
        $object->save();
        $message = array(
            "message" => "Hủy phiếu yêu cầu mua hàng ngoài thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }
}
