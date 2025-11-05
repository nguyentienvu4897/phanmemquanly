<?php

namespace App\Http\Controllers\Warehouse;


use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Common\CategoriesController;
use App\Http\Controllers\Controller;
use App\Http\Requests\DeliveryRequestStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Warehouse\DeliveryRequest;
use App\Model\Warehouse\ProductExportRequest;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class DeliveryRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'delivery_requests';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        return view($this->view . '.index', compact(['_type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request)
    {
        $delivery_request = DeliveryRequest::searchByFilter($request);

        return Datatables::of($delivery_request)
            ->editColumn('code', function ($record) {
                return '<a href="' . route('delivery_requests.show', $record->id) . '" title="Xem">' . $record->code . '</a>';
            })
            ->editColumn('created_at', function ($record) {
                return Carbon::parse($record->created_at)->format('d/m/Y');
            })
            ->editColumn('created_by', function ($record) {
                return $record->employee_create->info->fullname;
            })
            ->editColumn('contractable_link', function ($record) {
                return $record->contractable->link;
            })

            ->editColumn('status', function ($object) {
                return getStatus($object->status, DeliveryRequest::STATUSES);
            })
            ->editColumn('customer_name', function ($object) {
                $customer = $object->customer ?? null;
                return $customer ? $customer->code . ' - ' . $customer->fullname : null;
            })

            ->editColumn('approved_by', function ($object) {
                return $object->approved_by ? $object->approver->info->fullname : null;
            })

            ->editColumn('approved_date', function ($object) {
                return $object->approved_date ? Carbon::parse($object->approved_date)->format('d/m/Y') : null;
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route('delivery_requests.edit',
                            $object->id) . '" class="dropdown-item" title="Sửa">  Sửa </a>';
                }

                if ($object->canDelete()) {
                    $html .= ' <a href="' . route('delivery_requests.delete',
                            $object->id) . '" class="dropdown-item delete" title="Sửa">  Xóa </a>';
                }

                return $html;
            })
            ->rawColumns(['action', 'status', 'code', 'contractable_link'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $data = DeliveryRequest::getDataForEdit($id);
        return view($this->view . '.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    /**
     * @param DeliveryRequestStoreRequest $request
     * @return JsonResponse
     */
    public function store(DeliveryRequestStoreRequest $request)
    {
        $message = 'Thêm phiếu yêu cầu vận chuyển thành công!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            if (isset($data['delivery_date'])) {
                $data['delivery_date'] = Carbon::createFromFormat('d/m/Y H:i', $data['delivery_date'])->format('Y-m-d H:i');
            }
            if (isset($data['carry_date'])) {
                $data['carry_date'] = Carbon::createFromFormat('d/m/Y H:i', $data['carry_date'])->format('Y-m-d H:i');
            }
            /** @var DeliveryRequest $delivery_request */
            $delivery_request = DeliveryRequest::create(array_merge([
                'code' => DeliveryRequest::generateCode()
            ], $data));

            $delivery_request->syncDetails($request->details);

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$delivery_request->attachments];
                foreach($request->file('attachments') as  $file) {
                    $result = $s3Client->putFile($file, 'delivery_request');
                    if ($result) array_push($attachments, $result);
                }
                $delivery_request->attachments = join(', ', $attachments);
            }
            $delivery_request->save();

            if ($delivery_request->status == DeliveryRequest::STATUS_AWAITING_APPROVE) {
                $object = $delivery_request->objectable;
                $approver_id = null;
                if ($delivery_request->objectable_type == ProductExportRequest::class) {
                    $approver_id = $object->warehouse->stocker_id ?? null;
                }

                if (!$approver_id) {
                    return $this->responseErrors('Không tìm thấy thủ kho của phiếu!');
                }
                $delivery_request->approved_by = $approver_id;
                $delivery_request->save();
                // gui thong bao
                $content = "Bạn có phiếu yêu cầu vận chuyển cần duyệt từ " . auth()->user()->fullname;
                $url = route("delivery_requests.show", $delivery_request->id, false);
                NotificationHelper::sendNotify($approver_id, $url, $content);
                $message = "Phiếu yêu cầu vận chuyển tạo thành công!";
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Thêm phiếu yêu cầu vận chuyển thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $data = DeliveryRequest::getDataForEdit($id);

        return view($this->view . '.edit', compact('data'));
    }

    /**
     * @param DeliveryRequestStoreRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(DeliveryRequestStoreRequest $request, $id)
    {
        $message = 'Cập nhật phiếu yêu cầu vận chuyển!';
        DB::beginTransaction();
        try {
            $data = $request->all();
            if (isset($data['delivery_date'])) {
                $data['delivery_date'] = Carbon::createFromFormat('d/m/Y H:i', $data['delivery_date'])->format('Y-m-d H:i');
            }
            if (isset($data['carry_date'])) {
                $data['carry_date'] = Carbon::createFromFormat('d/m/Y H:i', $data['carry_date'])->format('Y-m-d H:i');
            }
            /** @var DeliveryRequest $delivery_request */
            $delivery_request = DeliveryRequest::query()->where('id', $id)->first();

            $delivery_request->syncDetails($request->details);

            $delivery_request->update($data);

            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$delivery_request->attachments];
                foreach($request->file('attachments') as  $file) {
                    $result = $s3Client->putFile($file, 'delivery_request');
                    if ($result) array_push($attachments, $result);
                }
                $delivery_request->attachments = join(', ', $attachments);
            }
            $delivery_request->save();

            if ($delivery_request->status == DeliveryRequest::STATUS_AWAITING_APPROVE) {
                $object = $delivery_request->objectable;
                $approver_id = null;
                if ($delivery_request->objectable_type == ProductExportRequest::class) {
                    $approver_id = $object->warehouse->stocker_id ?? null;
                }

                if (!$approver_id) {
                    return $this->responseErrors('Không tìm thấy thủ kho của phiếu!');
                }
                $delivery_request->approved_by = $approver_id;
                $delivery_request->save();
                // gui thong bao
                $content = "Bạn có một phiếu yêu cầu vận chuyển cần duyệt từ " . auth()->user()->fullname;
                $url = route("delivery_requests.show", $delivery_request->id);
                NotificationHelper::sendNotify($approver_id, $url, $content);
                $message = "Phiếu yêu cầu vận chuyển cập nhật thành công!";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Cập nhật phiếu yêu cầu vận chuyển thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        DeliveryRequest::query()->where('id', $id)->delete();

        return redirect()->back()->with([
            'message' => 'Xóa phiếu yêu cầu điều chỉnh thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function forApprove(Request $request)
    {
        $_type = 'for-approve';
        return view($this->view . '.forApprove', compact('_type'));
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function approve($id)
    {
        $delivery_request = DeliveryRequest::query()->where('id', $id)->first();
        if (!$delivery_request) {
            return $this->responseErrors('Không tìm thấy yêu cầu vận chuyển');
        }
        $delivery_request->status = DeliveryRequest::STATUS_APPROVED;
        $delivery_request->approved_date = Carbon::now();
        $delivery_request->save();
        // đổi loại vận chuyển
        $object = $delivery_request->objectable;
        if ($delivery_request->objectable_type == ProductExportRequest::class) {
            if (!$object->canDeliveryRequest()) {
                return $this->responseErrors('Phiếu yêu cầu xuất hàng không hợp lệ');
            }
            $object->transition_type = 2;
            $object->save();
        }
        return $this->responseSuccess();
    }

    public function reject(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'approver_comment' => 'required',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $delivery_request = DeliveryRequest::query()->where('id', $id)->first();
        if (!$delivery_request) {
            return $this->responseErrors('Không tìm thấy yêu cầu vận chuyển');
        }
        $delivery_request->status = DeliveryRequest::STATUS_REJECT;
        $delivery_request->approved_date = Carbon::now();
        $delivery_request->save();

        return $this->responseSuccess();
    }

}
