<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\DeliveryInternationalExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Order\BuyContract2;
use App\Model\Order\Invoice2;
use App\Model\Sale\Supplier;
use App\Model\ShippingQuote\ShippingDetailQuote;
use App\Model\ShippingQuote\ShippingQuote;
use App\Model\ShippingQuote\SummaryShippingDetailSpecificationPrice;
use App\Model\ShippingQuote\SummaryShippingPrice;
use App\Model\ShippingQuote\SummaryShippingSpecificationPrice;
use App\Model\ShippingQuote\SummaryShippingSupplierPrice;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use stdClass;
use Yajra\DataTables\Facades\DataTables;

class DeliveryInternationalGeneralController extends Controller
{
    use ResponseTrait;

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        $supplier_ids = SummaryShippingSupplierPrice::select([DB::raw('name')])->distinct()->get()->pluck('name')->toArray();
        $delivery_general_contracts = SummaryShippingPrice::select(['id', DB::raw('code AS name')])->get();
        $invoices = Invoice2::select(['id', DB::raw('code AS name')])->get();
        $contracts = BuyContract2::select(['id', DB::raw('code AS name')])->get();
        $delivery_request_contracts = ShippingQuote::select(['id', DB::raw('code AS name')])->get();
        return view('delivery_international_general.index', compact(['_type', 'invoices', 'contracts','delivery_request_contracts','delivery_general_contracts', 'supplier_ids']));
    }

    public function forApprove(Request $request)
    {
        $_type = $request->get('_type', 'forApprove');
        $delivery_general_contracts = SummaryShippingPrice::select(['id', DB::raw('code AS name')])->get();
        $invoices = Invoice2::select(['id', DB::raw('code AS name')])->get();
        $contracts = BuyContract2::select(['id', DB::raw('code AS name')])->get();
        $delivery_request_contracts = ShippingQuote::select(['id', DB::raw('code AS name')])->get();
        return view('delivery_international_general.forApprove', compact(['_type', 'invoices', 'contracts','delivery_request_contracts','delivery_general_contracts']));
    }

    public function forDepartmentApprove(Request $request)
    {
        $_type = $request->get('_type', 'department_approve');
        $delivery_general_contracts = SummaryShippingPrice::select(['id', DB::raw('code AS name')])->get();
        $invoices = Invoice2::select(['id', DB::raw('code AS name')])->get();
        $contracts = BuyContract2::select(['id', DB::raw('code AS name')])->get();
        $delivery_request_contracts = ShippingQuote::select(['id', DB::raw('code AS name')])->get();
        return view('delivery_international_general.forDepartmentApprove', compact(['_type', 'invoices', 'contracts','delivery_request_contracts','delivery_general_contracts']));
    }

    public function searchData(Request $request)
    {
        $delivery_general = SummaryShippingPrice::searchByFilter($request);
        return Datatables::of($delivery_general)
            ->editColumn('code', function ($record) {
                return '<a href="' . route('delivery_international_general.show', $record->id) . '" title="Code" target="_blank">' . $record->code . '</a>';
            })
            ->editColumn('shipping_quote_link', function ($record) {
                return '<a href="' . route('delivery_international_requests.show', $record->shipping_quote_id) . '" title="Xem" target="_blank">' . $record->shipping_quote->code . '</a>';
            })
            ->editColumn('created_at', function ($record) {
                return Carbon::parse($record->created_at)->format('d/m/Y') ?? '';
            })
            ->editColumn('received_time', function ($record) {
                return $record->received_time ? Carbon::parse($record->received_time)->format('d/m/Y') : '';
            })
            ->editColumn('approved_time', function ($record) {
                return $record->approved_time ? Carbon::parse($record->approved_time)->format('d/m/Y') : '';
            })
            ->editColumn('approved_by', function ($record) {
                return $record->employee_approved ? "<div class='product-name text-info'>" . $record->employee_approved->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($record->employee_approved->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($record->employee_approved->info->telephone ?? '')
                    . "</div></div>" : '';
            })
            ->editColumn('created_by', function ($record) {
                return "<div class='product-name text-info'>" . $record->employee_create->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($record->employee_create->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($record->employee_create->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('contractable_link', function ($record) {
                return '<a href="' . route('buyContract2.show', $record->buy_contract2_id)  . '" title="Contract" target="_blank">' . $record->buy_contract2->code . '</a>';
            })
            ->editColumn('invoice_link', function ($record) {
                return $record->invoice2_id ? '<a href="' . route('invoice2.show', $record->invoice2_id) . '" title="Invoice" target="_blank">' . $record->invoice2->code . '</a>' : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, SummaryShippingPrice::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canApprove()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_general.show',
                        $object->id
                    ) . '" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i>Duyệt </a>';
                }

                if ($object->canDepartmentApprove()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_general.show',
                        $object->id
                    ) . '" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i>TP Duyệt </a>';
                }

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_general.edit',
                        $object->id
                    ) . '" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i>Sửa </a>';
                }

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_general.delete',
                        $object->id
                    ) . '" class="dropdown-item delete" title="Sửa"><i class="fa fa-angle-right"></i>Xóa </a>';
                }

                $html = $html. ' <a href="#" title="Nhập báo giá NCC" class="dropdown-item"><i class="fa fa-angle-right"></i> Nhập báo giá NCC</a>';

                if($object->status == SummaryShippingPrice::DA_DUYET){
                    $html = $html. ' <a href="' . route(
                        'delivery_international_order.create', ['delivery_international_general' => $object->id]) . '" title="Lập đơn hàng vận chuyển" class="dropdown-item"><i class="fa fa-angle-right"></i> Lập đơn hàng VC </a>';
                }

                $html = $html. ' <a href="#" title="In" class="dropdown-item print-delivery-national" data-id="'.$object->id.'"><i class="fa fa-angle-right"></i> In & Xuất excel</a>';
                // $html = $html. ' <a href="#" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                $html = $html . '</div></div>';
                return $html;
            })
            ->rawColumns(['action', 'status', 'code', 'contractable_link', 'invoice_link', 'created_by', 'approved_by', 'shipping_quote_link'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $object = SummaryShippingPrice::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $objects = SummaryShippingPrice::getDataForEdit($id);
        // Get suppliers
        $supplier = Supplier::find($objects->supplier_id);
        $supliers[] = [
            'id' => $supplier->id ?? '',
            'name' => $supplier->fullname ?? ''
        ];
        $objects->supliers = $supliers;
        return view('delivery_international_general.show', compact('objects'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $object = collect([]);
        if ($request->delivery_international_request ?? '') {
            $data = ShippingQuote::findOrFail($request->delivery_international_request);
            if ($data) {
                $object = $data;
            }
        }
        return view('delivery_international_general.create', compact('object'));
    }

    public function getDataForCopy($id) {
        $object = ShippingQuote::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ShippingQuote::getDataForCopy($id);
        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $rule = [
            'status' => 'required|numeric|in:1,2',
            'code' => 'required|exists:shipping_quotes,code',
            'supplier_id' => 'required',
            'currency_id' => 'required',
            'invoice2_id' => 'nullable|required_if:buy_contract2_id,null|exists:invoice2,id',
            //'code' => 'required|unique:invoice2,code',
            'buy_contract2_id' => 'nullable|required_if:invoice2_id,null|exists:buy_contract2,id',
            //'buy_contract2_code' => 'required',
            'date_deadline' => 'required|date',
            'delivery_time' => 'required|string',
            'order_shipping_id' => 'required',
            'delivery_condition_id' => 'required',
            'start_port_id' => 'required_if:address,null',
            'address' => 'required_if:start_port_id,null',
            'end_port_id' => 'required|different:start_port_id|exists:ports,id',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
            'tabs' => 'required|array|min:1',
            'tabs.*.name' => 'required|distinct',
            'tabs.*.supplier_id' => 'required|exists:customers,id',
            'tabs.*.cont_nation' => 'nullable|array|min:1',
            'tabs.*.cont_nation.*.fees' => 'nullable|array|min:1',
            'tabs.*.cont_nation.*.fees.*.cost_id' => 'required|exists:costs,id',
            'tabs.*.cont_nation.*.fees.*.price' => 'required||numeric|min:0|max:99999999999999',
            'tabs.*.cont' => 'nullable|array|min:1',
            'tabs.*.cont.*.fees' => 'nullable|array|min:1',
            'tabs.*.cont.*.fees.*.cost_id' => 'required|exists:costs,id',
            'tabs.*.cont.*.fees.*.price' => 'required||numeric|min:0|max:99999999999999',
            'tabs.*.separate' => 'nullable|array|min:1',
            'tabs.*.separate.*.fees' => 'nullable|array|min:1',
            'tabs.*.separate.*.fees.*.cost_id' => 'required|exists:costs,id',
            'tabs.*.separate.*.fees.*.price' => 'required||numeric|min:0|max:99999999999999',
            'tabs.*.separate_port' => 'nullable|array|min:1',
            'tabs.*.separate_port.*.fees' => 'nullable|array|min:1',
            'tabs.*.separate_port.*.fees.*.cost_id' => 'required|exists:costs,id',
            'tabs.*.separate_port.*.fees.*.price' => 'required||numeric|min:0|max:99999999999999',

        ];

        $translate = [
            'suplier_id.required' => 'Bắt buộc chọn',
            'currency_id.required' => 'Bắt buộc chọn',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tổng hợp vận chuyển quốc tế thất bại!', $validate->errors());
        }
        $message = 'Tổng hợp vận chuyển quốc tế thành công!';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $object = new SummaryShippingPrice();
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->shipping_quote_id = $request->shipping_quote_id;
            $object->supplier_id = $request->supplier_id;
            $object->currency_id = $request->currency_id;
            $object->note = $request->note;
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->invoice2_id = $request->invoice2_id;
            $object->start_port_id = $request->start_port_id;
            $object->end_port_id = $request->end_port_id;
            $object->delivery_time = $request->delivery_time;
            $object->delivery_condition_id = $request->delivery_condition_id;
            $object->address = $request->address;
            $object->order_shipping_id = $request->order_shipping_id;
            $object->date_deadline = $request->date_deadline;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_international_general');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $object->generateCode();
            $object->syncTabs($input['tabs']);
            if ($object->status == SummaryShippingPrice::CHO_TP_DUYET) {
                $content = "Bạn có một yêu cầu tổng hợp vận chuyển quốc tế cần duyệt từ " . auth()->user()->fullname;
                $url = route("delivery_international_general.show", $object->id, false);
                $message = "Yêu cầu tổng hợp vận chuyển quốc tế đã được gửi đến trưởng phòng!";
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt giá vận chuyển quốc tế', $url, $content, true);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }
            $shipping = ShippingQuote::find($request->shipping_quote_id);
            $shipping->status = ShippingQuote::DANG_TOP_HOP_GIA;
            $shipping->save();
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Tạo tổng hợp vận chuyển quốc tế thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = SummaryShippingPrice::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = SummaryShippingPrice::getDataForEdit($id);
        // Get suppliers
        $supplier = Supplier::find($data->supplier_id);
        foreach ($data->tabs ?? [] as $item) {
            $supliers[] = [
                'id' => $item->supplier_id ?? '',
                'name' => $item->name ?? ''
            ];
        }
        $data->supliers = $supliers;
        return view('delivery_international_general.edit', compact(['data']));
    }

    public function update(Request $request, $id)
    {
        $object = SummaryShippingPrice::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
            'status' => 'required|numeric|in:1,2',
            'code' => 'required|exists:shipping_quotes,code',
            'supplier_id' => 'required',
            'currency_id' => 'required',
            'invoice2_id' => 'nullable|required_if:buy_contract2_id,null|exists:invoice2,id',
            //'code' => 'required|unique:invoice2,code',
            'buy_contract2_id' => 'nullable|required_if:invoice2_id,null|exists:buy_contract2,id',
            //'buy_contract2_code' => 'required',
            'date_deadline' => 'required|date',
            'delivery_time' => 'required|string',
            'order_shipping_id' => 'required',
            'delivery_condition_id' => 'required',
            'start_port_id' => 'required_if:address,null',
            'address' => 'required_if:start_port_id,null',
            'end_port_id' => 'required|different:start_port_id|exists:ports,id',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
            'tabs' => 'required|array|min:1',
            'tabs.*.supplier_id' => 'required|exists:customers,id',
            'tabs.*.name' => 'required|distinct',
            'tabs.*.cont_nation' => 'nullable|array|min:1',
            'tabs.*.cont_nation.*.fees' => 'nullable|array|min:1',
            'tabs.*.cont_nation.*.fees.*.cost_id' => 'required|exists:costs,id',
            'tabs.*.cont_nation.*.fees.*.price' => 'required||numeric|min:0|max:99999999999999',
            'tabs.*.cont' => 'nullable|array|min:1',
            'tabs.*.cont.*.fees' => 'nullable|array|min:1',
            'tabs.*.cont.*.fees.*.cost_id' => 'required|exists:costs,id',
            'tabs.*.cont.*.fees.*.price' => 'required||numeric|min:0|max:99999999999999',
            'tabs.*.separate' => 'nullable|array|min:1',
            'tabs.*.separate.*.fees' => 'nullable|array|min:1',
            'tabs.*.separate.*.fees.*.cost_id' => 'required|exists:costs,id',
            'tabs.*.separate.*.fees.*.price' => 'required||numeric|min:0|max:99999999999999',
            'tabs.*.separate_port' => 'nullable|array|min:1',
            'tabs.*.separate_port.*.fees' => 'nullable|array|min:1',
            'tabs.*.separate_port.*.fees.*.cost_id' => 'required|exists:costs,id',
            'tabs.*.separate_port.*.fees.*.price' => 'required||numeric|min:0|max:99999999999999',

        ];

        $translate = [
            'suplier_id.required' => 'Bắt buộc chọn',
            'currency_id.required' => 'Bắt buộc chọn',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật tổng hợp vận chuyển quốc tế thất bại!', $validate->errors());
        }
        $message = 'Cập nhật tổng hợp vận chuyển quốc tế thành công!';

        DB::beginTransaction();
        try {
            $input = $request->all();
            $object->status = $request->status;
            $object->shipping_quote_id = $request->shipping_quote_id;
            $object->supplier_id = $request->supplier_id;
            $object->currency_id = $request->currency_id;
            $object->note = $request->note;
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->invoice2_id = $request->invoice2_id;
            $object->start_port_id = $request->start_port_id;
            $object->end_port_id = $request->end_port_id;
            $object->delivery_time = $request->delivery_time;
            $object->delivery_condition_id = $request->delivery_condition_id;
            $object->address = $request->address;
            $object->order_shipping_id = $request->order_shipping_id;
            $object->date_deadline = $request->date_deadline;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_international_general');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $object->syncTabs($input['tabs']);
            if ($object->status == SummaryShippingPrice::CHO_TP_DUYET) {
                $content = "Bạn có một yêu cầu tổng hợp vận chuyển quốc tế cần duyệt từ " . auth()->user()->fullname;
                $url = route("delivery_international_general.show", $object->id, false);
                $message = "Yêu cầu tổng hợp vận chuyển quốc tế đã được gửi đến trưởng phòng!";
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt giá vận chuyển quốc tế', $url, $content, true);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }
            $shipping = ShippingQuote::find($request->shipping_quote_id);
            $shipping->status = ShippingQuote::DANG_TOP_HOP_GIA;
            $shipping->save();
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật tổng hợp vận chuyển quốc tế thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = SummaryShippingPrice::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa tổng hợp giá vận chuyển quốc tế",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        DB::beginTransaction();
        try {
            SummaryShippingDetailSpecificationPrice::where('summary_shipping_price_id', $object->id)->delete();
            SummaryShippingSpecificationPrice::where('summary_shipping_price_id', $object->id)->delete();
            SummaryShippingSupplierPrice::where('summary_shipping_price_id', $object->id)->delete();
            $object->delete();
            $shipping = ShippingQuote::find($object->shipping_quote_id);
            $shipping->status = ShippingQuote::DANG_TAO;
            $shipping->save();
            $message = array(
                "message" => "Xóa yêu cầu thành công!",
                "alert-type" => "success"
            );
            DB::commit();
            return redirect()->route('delivery_international_general.index')->with($message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Xóa yêu cầu thất bại!');
        }
    }

    public function caculatorTab(Request $request)
    {
        $json = (new SummaryShippingPrice())->getCaculatorTab($request);
        return $this->responseSuccess($json);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = SummaryShippingPrice::findOrFail($id);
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

    public function approve(Request $request, $id)
    {
        $object = SummaryShippingPrice::findOrFail($id);
        if (!$object->canView()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
            'status' => 'required|numeric|in:1,3,5',
        ];

        if ($request->status == SummaryShippingPrice::DANG_TAO && $request->permissions == 'canDepartmentApprove') {
            $rule = array_merge($rule, [
                'department_approver_comment' => 'required'
            ]);
        }

        if ($request->status == SummaryShippingPrice::DANG_TAO && $request->permissions == 'canApprove') {
            $rule = array_merge($rule, [
                'approver_comment' => 'required'
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        $message = 'Thao tác thành công';
        DB::beginTransaction();
        try {
            $status = $request->status;
            $object->status = $status;
            $url = route("delivery_international_general.show", $object->id, false);
            if ($request->status == SummaryShippingPrice::TP_DA_DUYET) {
                $content = "Bạn có một yêu cầu tổng hợp vận chuyển quốc tế cần duyệt từ " . auth()->user()->fullname;
                $message = "Yêu cầu tổng hợp vận chuyển quốc tế đã được gửi đến ban kiểm soát!";
                NotificationHelper::sendNotifyWithPermission('Ban kiểm soát duyệt giá vận chuyển quốc tế', $url, $content, false);
                $object->department_approver_id = auth()->user()->id;
                $object->department_approve_comment = $request->department_approver_comment;
                $object->department_approved_time = Carbon::now()->format('Y-m-d H:i:s');

                $content = "Trưởng phòng " . Auth::user()->fullname . " đã duyệt phiếu tổng hợp vận chuyển quốc tế <b>" . $object->code . "</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }

            if ($request->status == SummaryShippingPrice::DA_DUYET) {
                $object->approved_by = auth()->user()->id;
                $object->approve_comment = $request->approver_comment;
                $object->approved_time = Carbon::now()->format('Y-m-d H:i:s');
                $shipping = ShippingQuote::find($object->shipping_quote_id);
                $shipping->status = ShippingQuote::DA_TONG_HOP_GIA;
                $shipping->save();
                $content = "Ban kiểm soát " . Auth::user()->fullname . " đã duyệt phiếu tổng hợp vận chuyển quốc tế <b>" . $object->code . "</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }

            if ($request->status == SummaryShippingPrice::DANG_TAO) {
                if($request->department_approver_comment) {
                    $object->department_approve_comment = $request->department_approver_comment;
                }
                if($request->approver_comment){
                    $object->approve_comment = $request->approver_comment;
                }
                if ($request->permissions == 'canDepartmentApprove') {
                    $content = "Trưởng phòng " . Auth::user()->fullname . " không duyệt phiếu tổng hợp quốc tế <b>" . $object->code . "</b>";
                } else {
                    $content = "Ban kiếm soát " . Auth::user()->fullname . " không duyệt phiếu tổng hợp quốc tế <b>" . $object->code . "</b>";
                }

                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }
            $object->save();
            DB::commit();
            return $this->responseSuccess('', $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function printList(Request $request) {
        $data = SummaryShippingPrice::searchByFilter($request)->get();
        $result['CHI_TIET'] = SummaryShippingPrice::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_TONG_HOP_GIA_VAN_CHUYEN_QUOC_TE)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = SummaryShippingPrice::searchByFilter($request)->get();
        $result['CHI_TIET'] = SummaryShippingPrice::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách tổng hợp giá vận chuyển quốc tế';
        $result['COLSPAN'] = 10;

        return (new DeliveryInternationalExcel())
            ->forData($result)
            ->download('danh_sach_tong_hop_gia_van_chuyen_quoc_te.xlsx');
    }

    public function print(Request $request, $id) {
        $object = SummaryShippingPrice::getDataForShow($id);
        $result = (new SummaryShippingPrice())->getPrintTable($object, $request);
        if ($request->type == 'print') {
            if ($request->template == 1) {
                $template = ReportTemplate::where('id', ReportTemplate::CHI_TIET_GIA_VAN_CHUYEN_QUOC_TE)->firstOrFail();
            } else {
                $template = ReportTemplate::where('id', ReportTemplate::TONG_HOP_GIA_VAN_CHUYEN_QUOC_TE)->firstOrFail();
            }
            $template = fillReport($template->template, $result);
            $template = clearNull($template);
            return view('print_landscape', compact('template'));
        } else {
            return (new DeliveryInternationalExcel())
            ->forData($result)
            ->download('tong_hop_gia_van_chuyen_quoc_te.xlsx');
        }

    }

    public function getListSupplier(Request $request) {
        $object = SummaryShippingPrice::getDataForShow($request->id);
        $data = $object->tabs;
        return $this->responseSuccess($data);
    }

    // public function export(Request $request, $id) {
    //     $object = ShippingQuote::findOrFail($id);
    //     $result = $object->print_data;

    //     return (new SelfInventoryRequestReport())
    //         ->forData($result)
    //         ->download('phieu_kiem_ke_theo_mat_hang_'.$object->code.'.xlsx');
    // }

}
