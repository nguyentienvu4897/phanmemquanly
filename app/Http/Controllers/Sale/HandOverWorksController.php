<?php

namespace App\Http\Controllers\Sale;

use App\Employee;
use App\ExcelExports\ServiceExport;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\HandOverWorkStoreRequest;
use App\Http\Requests\ServiceStoreRequest;
use App\Http\Requests\ServiceUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Level;
use App\Model\Sale\Service;
use App\Model\Sale\HandOverWork as ThisModel;
use App\Model\Sale\HandOverWork;
use App\Model\Sale\HandOverWorkDetailEmployee;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class HandOverWorksController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.hand_over_works';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact(['type']));
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'.route('handOverWork.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('employee_id', function ($object) {
                return $object->employee_id ? $object->employee->fullname : '';
            })
            ->editColumn('reason', function ($object) {
                $obj = array_find_el(ThisModel::REASONS, function($el) use ($object) {
                    return $el['id'] == $object->reason;
                });
                if (!$obj) return '';
                return $obj['name'];
            })
            ->editColumn('date', function ($object) {
                return Carbon::parse($object->date)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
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
            ->editColumn('department_name', function ($object) {
                return $object->department ? $object->department->name : null;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) $result = $result . ' <a href="' . route('handOverWork.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                if ($object->canAcceptance()) $result = $result . ' <a href="' . route('handOverWork.show', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tiếp nhận</a>';
                if ($object->canDelete()) $result = $result . ' <a href="' . route('handOverWork.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';

                return $result . '</div></div>';
            })
            ->rawColumns(['status', 'action', 'code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $object = ThisModel::getDataForEdit($id);
        return view($this->view . '.show', compact(['object']));
    }

    public function create()
    {
        $sell_contracts = HandOverWork::getSellContract();
        // $buy_contracts = HandOverWork::getBuyContract();
        $buy_contracts = [];
        return view($this->view . '.create', compact(['sell_contracts', 'buy_contracts']));
    }

    public function edit($id)
    {
        $object = ThisModel::getDataForEdit($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        return view($this->view . '.edit', compact(['object']));
    }

    public function store(HandOverWorkStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->date = $request->date;
            $object->reason = $request->reason;
            $object->note = $request->note;
            $object->status = $request->status;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'hand_over_works');
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $object->generateCode();
            $object->syncDetails($request->details);

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(HandOverWorkStoreRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);
            $object->reason = $request->reason;
            $object->note = $request->note;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'services');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $object->syncDetails($request->details);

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
        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không có quyền!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        $object->employees()->delete();
        $object->details()->delete();
        $object->delete();
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function approve (Request $request, $id)
    {
        $object = ThisModel::query()->find($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        // nếu không có người tiếp nhận thì chuyển trạng thái về đã duyệt
        $receiver_ids = HandOverWorkDetailEmployee::query()->where('id', $id)->pluck('receiver_id')->toArray();
        if (!count($receiver_ids)) {
            $object->status = ThisModel::DA_DUYET;
        } else {
            $object->status = ThisModel::CHO_TIEP_NHAN;
        }

        $object->save();


        return $this->responseSuccess('Thao tác thành công!');
    }

    public function reject (Request $request, $id)
    {
        $object = ThisModel::query()->find($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $object->status = ThisModel::KHONG_DUYET;
        $object->comment = $request->comment;
        $object->save();

        return $this->responseSuccess('Thao tác thành công!');

    }

    public function acceptance (Request $request, $id)
    {
        $object = ThisModel::query()->find($id);
        if (!$object->canAcceptance()) {
            return $this->responseErrors('Không có quyền!');
        }

        $department_ids = EmployeeManageDepartment::query()->where('employee_id', auth()->user()->id)->pluck('department_id')->toArray();
        HandOverWorkDetailEmployee::query()->where('hand_over_work_id', $id)->whereIn('department_receiver_id', $department_ids)
        ->update([
            'is_acceptance' => 1,
            'acceptancer_id' => auth()->user()->id
        ]);

        // check chuyển trạng thái đã duyệt
        $isNotAcceptance= HandOverWorkDetailEmployee::query()->where('hand_over_work_id', $id)->where('is_acceptance', 0)->first();
        if (!$isNotAcceptance) {
            $object->status = ThisModel::DA_DUYET;
            $object->save();
        }

        return $this->responseSuccess('Thao tác thành công!');
    }

}
