<?php

namespace App\Http\Controllers\Order;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Order\OrderSummaryInfo;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupplierContact;
use Illuminate\Http\Request;
use \Carbon\Carbon;
use DB;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Yajra\DataTables\DataTables;

class OrderSummaryInfoController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.order_summary_infos';

    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->distinct()
            ->get();
        $departments = Department::where('status', 1)->select(['id', 'name', 'company_id'])->get();
        $companies = Company::where('status', 1)->select(['id', 'name'])->get();

        return view($this->view . '.index2', compact('type', 'employees', 'departments', 'companies'));
    }

    public function searchData(Request $request)
    {
        $data = OrderSummaryInfo::getData($request);
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        $objects = OrderSummaryInfo::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('order_summary2_id', function ($object) {
                if($object->order_summary2_id) {
                    return '<a href="'.route('orderSummary2.show', $object->order_summary2_id).'" target = "_blank">'.$object->order_summary2->code.'</a>';
                }
                return '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('supplier_id', function ($object) {
                return $object->supplier->fullname ?? '';
            })
            ->editColumn('contact_id', function ($object) {
                $supplier = Supplier::findOrFail($object->supplier_id);
                $contact = SupplierContact::findOrFail($object->contact_id);
                return $supplier->type == Supplier::CA_NHAN ? $supplier->fullname : ($contact ? $contact->fullname : $supplier->fullname);
            })
            ->editColumn('attachment', function ($object) {
                if($object->attachment) {
                    return '<a href="' . $object->attachment . '" target="_blank">Tệp đính kèm</a>';
                }
                return '';
            })
            ->editColumn('export_type', function ($object) {
                return OrderSummaryInfo::EXPORT_TYPES[$object->export_type];
            })
            ->editColumn('lang', function ($object) {
                return $object->lang == 'vi' ? 'Tiếng Việt' : 'Tiếng Anh';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if($object->canUpFile()) {
                    $result = $result . ' <a href="javascript:void(0)" class="dropdown-item add-file" data-id="' . $object->id . '" title="Thêm file đính kèm"><i class="fa fa-angle-right"></i> Thêm file đính kèm</a>';
                }

                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['attachment', 'order_summary2_id', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function uploadFile(Request $request, $id)
    {
        $orderSummaryInfo = OrderSummaryInfo::query()->find($id);
        $s3Client = new CmcS3Helper();
        $file = $request->file;
        $result = $s3Client->putFile($file, 'order_summary_infos');
        if ($result) $orderSummaryInfo->attachment = $result;
        $orderSummaryInfo->save();

        return response()->json(['success' => true]);
    }

    public function getData(Request $request) {
        $data = OrderSummaryInfo::getData($request);;
        $dataPaginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);;
        $json = new \stdClass();

        $json->success = true;
        $json->data = $dataPaginate;
        return response()->json($json);
    }
}
