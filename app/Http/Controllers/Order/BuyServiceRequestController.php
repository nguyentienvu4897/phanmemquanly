<?php

namespace App\Http\Controllers\Order;

use App\Employee;
use App\ExcelExports\BuyServiceRequestExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;

use App\Http\Requests\Order\BuyServiceRequestStoreRequest;

use App\Http\Traits\ResponseTrait;

use App\Model\Common\ReportTemplate;
use App\Model\Sale\BuyServiceRequest;
use App\Model\Sale\BuyServiceRequestDetail;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;
use stdClass;
use Yajra\DataTables\DataTables;
use Validator;
use Auth;

class BuyServiceRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.buy_service_requests';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');
        return view($this->view . '.index', compact('type'));
    }

    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $buyServiceRequest = BuyServiceRequest::searchByFilter($request);

        return Datatables::of($buyServiceRequest)

            ->editColumn('code', function ($buyServiceRequest) {
                return '<a href="' . route('buyServiceRequest.show',
                $buyServiceRequest->id) . '" title="Xem">'.$buyServiceRequest->code.'</a>';
            })

            ->editColumn('status', function ($buyServiceRequest) {
                return getStatus($buyServiceRequest->status, BuyServiceRequest::STATUSES);
            })
            ->editColumn('department', function ($buyServiceRequest) {
                if ($buyServiceRequest->department) {
                    return $buyServiceRequest->department->name;
                }
                return '';
            })
            ->editColumn('created_at', function ($buyServiceRequest) {
                return Carbon::parse($buyServiceRequest->created_at)->format('d/m/Y H:i');
            })
            ->editColumn('approved_time', function ($buyServiceRequest) {
                return Carbon::parse($buyServiceRequest->approved_time)->format('d/m/Y H:i');
            })
            ->editColumn('received_time', function ($buyServiceRequest) {
                return Carbon::parse($buyServiceRequest->received_time)->format('d/m/Y H:i');
            })
            ->editColumn('approver', function ($buyServiceRequest) {
                if ($buyServiceRequest->approver) {
                    return $buyServiceRequest->approver->fullname;
                }
                return '';
            })
            ->editColumn('created_by', function ($buyServiceRequest) {
                return $buyServiceRequest->employee_create->info->fullname;
            })
            ->addColumn('action', function ($buyServiceRequest) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($buyServiceRequest->canEdit()) {
                    $result = $result . ' <a href="' . route('buyServiceRequest.edit',
                            $buyServiceRequest->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }

                if ($buyServiceRequest->canDelete()) {
                    $result = $result . ' <a href="' . route('buyServiceRequest.delete',
                            $buyServiceRequest->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                if ($buyServiceRequest->canDepartmentApprove()) {
                    $result = $result . ' <a href="' . route('buyServiceRequest.show',
                            $buyServiceRequest->id) . '" title="Xóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Trưởng phòng duyệt</a>';
                }

                if ($buyServiceRequest->canKsApprove()) {
                    $result = $result . ' <a href="' . route('buyServiceRequest.show',
                            $buyServiceRequest->id) . '" title="Xóa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Kiểm soát duyệt</a>';
                }

                if ($buyServiceRequest->canCreateContract()) {
                    $result = $result . ' <a href="' . route('buyServiceContract.create') . '?buy_service_request_id='.$buyServiceRequest->id.'" title="Lập hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Lập hợp đồng mua dịch vụ</a>';
                }

                if ($buyServiceRequest->canSendKsApproveAgain()) {
                    $result = $result . ' <a href="' . route('buyServiceRequest.show', $buyServiceRequest->id) .'" title="Yêu cầu duyệt lại giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu duyệt lại giá</a>';
                }

                if ($buyServiceRequest->canCancel()) {
                    $result = $result . ' <a href="' . route('buyServiceRequest.show', $buyServiceRequest->id) .'" title="Hủy yêu cầu" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Hủy yêu cầu</a>';
                }

                $result = $result. ' <a href="'.route('buyServiceRequest.print', $buyServiceRequest->id).'" title="In" class="dropdown-item" target="_blank"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. ' <a href="'.route('buyServiceRequest.export', $buyServiceRequest->id).'" title="Xuất excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất excel</a>';

                return $result;
            })
            ->rawColumns(['status', 'action', 'code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param BuyServiceRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(BuyServiceRequestStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $dataInsert = $request->except('attachments');
            $object = new BuyServiceRequest();
            $object->fill($dataInsert);
            $object->save();

            $object->generateCode();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_service_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            if ($request->details) {
                $object->syncDetails($request->details);
            }

            if ($object->status == BuyServiceRequest::CHO_TP_DUYET) {
                $content = "Bạn có 1 yêu cầu mua dich vụ cần duyệt từ " . auth()->user()->fullname;
                $url = route("buyServiceRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt yêu cầu mua dịch vụ', $url, $content, true);
            }


            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = BuyServiceRequest::getDataForShow($id);

        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = BuyServiceRequest::query()->find($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = BuyServiceRequest::getDataForShow($id);
        return view($this->view . '.edit', compact('object', 'data'));
    }

    /**
     * @param $id
     * @param BuyServiceRequestUpdateRequest $request
     * @return JsonResponse
     */
    public function update(BuyServiceRequestStoreRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = BuyServiceRequest::query()->find($id);

            $dataInsert = $request->except('attachments');
            $object->fill($dataInsert);
            $object->save();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_service_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            if ($request->details) {
                $object->syncDetails($request->details);
            }

            if ($object->status == BuyServiceRequest::CHO_TP_DUYET) {
                $content = "Bạn có 1 yêu cầu mua dich vụ cần duyệt từ" . auth()->user()->fullname;
                $url = route("buyServiceRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt yêu cầu mua dịch vụ', $url, $content);
            }


            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }
    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function departmentApprove (Request $request, $id)
    {
        $object = BuyServiceRequest::query()->find($id);
        if (!$object->canDepartmentApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $object->status = BuyServiceRequest::CHO_KS_DUYET;
        $object->comment = $request->comment;
        $object->department_approver_id = auth()->user()->id;
        $object->save();

        if ($object->status == BuyServiceRequest::CHO_KS_DUYET) {
            $content = "Bạn có 1 yêu cầu mua dich vụ cần duyệt từ" . auth()->user()->fullname;
            $url = route("buyServiceRequest.show", $object->id, false);
            NotificationHelper::sendNotifyWithPermission('Ban kiểm soát duyệt giá mua dịch vụ', $url, $content);
        }

        return $this->responseSuccess('Thao tác thành công!');
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function ksApprove (Request $request, $id)
    {
        $object = BuyServiceRequest::query()->find($id);
        if (!$object->canKsApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $object->status = BuyServiceRequest::DA_DUYET;
        $object->ks_comment = $request->ks_comment;
        $object->summary = $request->summary;
        $object->approver_id = auth()->user()->id;

        $object->save();
        if ($request->details) {
            $object->syncDetails($request->details);
        }

        return $this->responseSuccess('Thao tác thành công!');
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function sendKsApproveAgain (Request $request, $id)
    {
        $object = BuyServiceRequest::query()->find($id);
        if (!$object->canSendKsApproveAgain()) {
            return $this->responseErrors('Không có quyền!');
        }

        $object->status = BuyServiceRequest::CHO_KS_DUYET;
        $object->save();
        if ($request->details) {
            $object->syncDetails($request->details);
        }

        $content = "Bạn có 1 yêu cầu mua dich vụ cần duyệt lại từ" . auth()->user()->fullname;
        $url = route("buyServiceRequest.show", $object->id, false);
        NotificationHelper::sendNotifyWithPermission('Ban kiểm soát duyệt giá mua dịch vụ', $url, $content);

        return $this->responseSuccess('Thao tác thành công!');
    }

     /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function cancel (Request $request, $id)
    {
        $object = BuyServiceRequest::query()->find($id);
        if (!$object->canCancel()) {
            return $this->responseErrors('Không có quyền!');
        }

        $object->status = BuyServiceRequest::HUY;
        $object->save();

        return $this->responseSuccess('Thao tác thành công!');
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function reject (Request $request, $id)
    {
        $rule = [
            'comment' => 'required_if:type,1',
            'ks_comment' => 'required_if:type,2'
        ];

        $validator = Validator::make($request->all(), $rule);
        if ($validator->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validator->errors());
        }
        $object = BuyServiceRequest::query()->find($id);
        if (!$object->canDepartmentApprove() && !$object->canKsApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $object->status = BuyServiceRequest::KHONG_DUYET;
        $object->comment = $request->comment;
        $object->ks_comment = $request->ks_comment;
        $object->save();

        $content = "Yêu cầu mua dich vụ đã bị " . auth()->user()->fullname . " từ chối duyệt";
        $url = route("buyServiceRequest.show", $object->id, false);
        NotificationHelper::sendNotify($object->created_by, $url, $content);

        return $this->responseSuccess('Thao tác thành công!');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $buyServiceRequest = BuyServiceRequest::findOrFail($id);
        BuyServiceRequestDetail::query()->where('parent_id')->delete();

        $buyServiceRequest->delete();

        return redirect()->back();
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForContract ($id)
    {
        $object = BuyServiceRequest::query()->where('id', $id)->first();
        if (!$object->canCreateContract()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = $object->getDataForContract($id);
        if ($data->details->sum('available_qty') <= 0) {
            return $this->responseErrors('Không có dịch vụ chưa lập hợp đồng!');
        }
        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = BuyServiceRequest::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không có quyền!');
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            return $this->responseErrors('Không có file');
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $object->attachments = join(", ", $attachments);
        $object->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $object;
        return Response::json($json);
    }

    public function printList(Request $request) {
        $data = BuyServiceRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = BuyServiceRequest::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_YEU_CAU_MUA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = BuyServiceRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = BuyServiceRequest::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách yêu cầu mua dịch vụ';
        $result['COLSPAN'] = 9;
        $result['WIDTH'] = 1120;

        return (new BuyServiceRequestExcel())
            ->forData($result)
            ->download('danh_sach_yeu_cau_mua_dich_vu.xlsx');
    }

    public function print(Request $request, $id) {
        $object = BuyServiceRequest::findOrFail($id);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_MUA_DICH_VU)->firstOrFail();
        $template = fillReport($template->template, $object->getPrintDataAttribute('print'));
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = BuyServiceRequest::findOrFail($id);
        $result = $object->getPrintDataAttribute('export');

        return (new BuyServiceRequestExcel())
            ->forData($result)
            ->download('phieu_yeu_cau_mua_dich_vu_'.$object->code.'.xlsx');
    }
}
