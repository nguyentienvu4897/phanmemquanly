<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Model\Common\ReportTemplate;
use App\Model\Order\InlandOrderRequestNew as ThisModel;
use Illuminate\Http\Request;
use Auth;

use App\Model\Order\InlandOrderNotificationNew;

use \Carbon\Carbon;

use Yajra\DataTables\DataTables;

class InlandOrderRequestNewController extends Controller
{
    protected $view = 'orders.inland_order_request_new';

    public function index(Request $request) {
        $type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function forApprover(Request $request) {
        $notifications = InlandOrderNotificationNew::where('created_by', Auth::user()->id)
            ->with([
                'employee_create'=> withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])->get();
        return view($this->view.'.approver_index', compact(['notifications']));
    }

    public function forDepartmentApprover(Request $request) {
        $notifications = InlandOrderNotificationNew::where('created_by', Auth::user()->id)
            ->with([
                'employee_create'=> withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])->get();
        return view($this->view.'.department_approver_index', compact(['notifications']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('inlandOrderRequestNew.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('root_order_request_code', function ($object) {
                return $object->root_order_request_id ?  '<a href="'.route('rootOrderRequest.show', $object->root_order_request_id).'">'. $object->root_order_request->code.'</a>' : null;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return "<div class='product-name text-info'>".$object->approver->fullname."</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>".($object->approver->email ?? '').
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>".($object->approver->info->telephone ?? '')
                    ."</div></div>";
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
            })
            ->editColumn('department_received_time', function ($object) {
                if (!$object->department_received_time) return '';
                return Carbon::parse($object->department_received_time)->format("d/m/Y H:i");
            })
            ->editColumn('department_approved_time', function ($object) {
                if (!$object->department_approved_time) return '';
                return Carbon::parse($object->department_approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('received_time', function ($object) {
                if (!$object->received_time) return '';
                return Carbon::parse($object->received_time)->format("d/m/Y H:i");
            })
            ->editColumn('notification', function ($object) {
                if (!$object->notification) return "";
                return $object->notification->employee_create->fullname." - ".$object->notification->brand->name." - ".($object->notification->manufacture ? $object->notification->manufacture->name : '')." - ".Carbon::parse($object->notification->expired_date)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="'.route('inlandOrderRequestNew.print', $object->id).'"  class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandOrderRequestNew.edit', $object->id).'"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result. ' <a href="' . route('inlandOrderRequestNew.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->addColumn('department', function ($object) {
                return $object->employee_create->info->department->name;
            })
            ->rawColumns(['code', 'status', 'action', 'approver', 'root_order_request_code'])
            ->addIndexColumn()
            ->make(true);
    }


    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $notifications = InlandOrderNotificationNew::where('expired_date', '>=', date('Y-m-d'))
            ->where('status', 2)
            ->where('brand_id', $object->brand_id)
            ->where('created_by', Auth::user()->id)
            ->with([
                'employee_create' => withInfo(),
                'brand' => function($q) {
                    $q->select(['id', 'name']);
                }
            ])
            ->get();
        return view($this->view.'.show', compact(['data', 'notifications', 'object']));
    }


    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $template = ReportTemplate::where('id', ReportTemplate::YCDH_TRONG_NUOC_MOI)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

}
