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
use App\Model\ShippingQuote\ShippingDetailQuote;
use App\Model\ShippingQuote\ShippingQuote;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;
use Auth;

class DeliveryInternationalRequestController extends Controller
{
    use ResponseTrait;

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        $invoices = Invoice2::select(['id', DB::raw('code AS name')])->get();
        $contracts = BuyContract2::select(['id', DB::raw('code AS name')])->get();
        return view('delivery_international_requests.index', compact(['_type', 'invoices', 'contracts']));
    }

    public function searchData(Request $request)
    {
        $delivery_request = ShippingQuote::searchByFilter($request);
        return Datatables::of($delivery_request)
            ->editColumn('code', function ($record) {
                return '<a href="' . route('delivery_international_requests.show', $record->id) . '" title="Xem" target="_blank">' . $record->code . '</a>';
            })
            ->editColumn('created_at', function ($record) {
                return Carbon::parse($record->created_at)->format('d/m/Y');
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
                return $record->buy_contract2_id ? '<a href="' . route('buyContract2.show', $record->buy_contract2_id)  . '" title="Xem" target="_blank">' . $record->buy_contract2->code . '</a>' : '';
            })
            ->editColumn('invoice_link', function ($record) {
                return $record->invoice2 ? '<a href="' . route('invoice2.show', $record->invoice2_id) . '" title="Xem" target="_blank">' . $record->invoice2->code . '</a>' : '';
            })
            ->editColumn('delivery_time', function ($object) {
                return $object->delivery_time ? $object->delivery_time : '';
            })

            ->editColumn('deadline_quote', function ($object) {
                return $object->date_deadline ? Carbon::parse($object->date_deadline)->format('d/m/Y') : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ShippingQuote::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_requests.edit',
                        $object->id
                    ) . '" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i>  Sửa </a>';
                }

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_requests.delete',
                        $object->id
                    ) . '" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i>  Xóa </a>';
                }
                $html = $html . ' <a href="javascript:void(0);" title="In" class="dropdown-item print-delivery-national" data-id="'.$object->id.'"><i class ="fa fa-angle-right"></i> In</a>';

                if (auth()->user()->can('Lập yêu cầu và tổng hợp vận chuyển quốc tế')) {
                    $html .= ' <a href="' . route('delivery_international_general.create', ['delivery_international_request' => $object->id]) . '" class="dropdown-item" title="Tổng hợp vận chuyển quốc tế"><i class="fa fa-angle-right"></i> Tổng hợp vận chuyển quốc tế </a>';
                }
                $html = $html . '</div></div>';
                return $html;
            })
            ->rawColumns(['action', 'status', 'code', 'contractable_link', 'invoice_link', 'created_by'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $object = ShippingQuote::findOrFail($id);
        $objects = ShippingQuote::getDataForEdit($id);
        return view('delivery_international_requests.show', compact('objects'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $delivery = [
            [
                'id' => 1,
                'name' => 'Nguyên cont',
                'number' => 'I'
            ],
            [
                'id' => 1,
                'name' => 'Hàng rời lẻ',
                'number' => 'II'
            ],
        ];
        return view('delivery_international_requests.create', compact('delivery'));
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request)
    {
        $rule = [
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
            'status' => 'required|in:1,3',

            'cont' => 'required_if:separate,null',
            'cont.*.delivery_specification_id' => 'required|exists:delivery_specifications,id',
            'cont.*.quantity' => 'required|numeric|min:1|max:999999999999',
            'cont.*.note' => 'nullable|max:255',
            // 'cont.*.unit_id' => 'required|exists:units,id',
            'separate' => 'required_if:cont,null',
            'separate.*.delivery_specification_id' => 'required|exists:delivery_specifications,id',
            'separate.*.quantity' => 'required|numeric|min:1|max:999999999999',
            'separate.*.note' => 'nullable|max:255',
            //'cont.*.unit_id' => 'required|exists:units,id',
        ];

        $input = $request->all();
        if (!$request->cont) {
            $input['cont'] = null;
        }
        if (!$request->separate) {
            $input['separate'] = null;
        }

        $translate = [
            'cont.required' => 'Nhập hàng nguyên cont',
            'cont.array' => 'Nhập hàng nguyên cont',
            'cont.*.name.required' => 'Chọn quy cách vận chuyển',
            'cont.*.name.quantity.numeric' => 'Không hợp lệ',
        ];
        $validate = Validator::make(
            $input,
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu báo giá vận chuyển quốc tế thất bại!', $validate->errors());
        }
        $message = 'Tạo yêu cầu báo giá vận chuyển quốc tế thành công!';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $object = new ShippingQuote();
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->invoice2_id = $request->invoice2_id;
            $object->start_port_id = $request->start_port_id;
            $object->end_port_id = $request->end_port_id;
            $object->delivery_time = $request->delivery_time;
            $object->delivery_condition_id = $request->delivery_condition_id;
            $object->address = $request->address;
            $object->order_shipping_id = $request->order_shipping_id;
            $object->date_deadline = $request->date_deadline;
            $object->note = $request->note;
            $object->save();
            $object->generateCode();
            if ($input['cont'] ?? '') {
                $object->syncCont($input['cont']);
            }
            if ($input['separate'] ?? '') {
                $object->syncSeparate($input['separate']);
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Tạo yêu cầu báo giá vận chuyển quốc tế thất bại!');
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = ShippingQuote::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $objects = ShippingQuote::getDataForEdit($id);
        return view('delivery_international_requests.edit', compact(['objects']));
    }

    public function update(Request $request, $id)
    {
        $object = ShippingQuote::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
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
            'status' => 'required|in:1,3',
            'cont' => 'required_if:separate,null',
            'cont.*.delivery_specification_id' => 'required|exists:delivery_specifications,id',
            'cont.*.quantity' => 'required|numeric|min:1|max:999999999999',
            'cont.*.note' => 'nullable|max:255',
            // 'cont.*.unit_id' => 'required|exists:units,id',
            'separate' => 'required_if:cont,null',
            'separate.*.delivery_specification_id' => 'required|exists:delivery_specifications,id',
            'separate.*.quantity' => 'required|numeric|min:1|max:999999999999',
            'separate.*.note' => 'nullable|max:255',
            //'cont.*.unit_id' => 'required|exists:units,id',
        ];

        $translate = [
            'cont.required' => 'Nhập hàng nguyên cont',
            'cont.array' => 'Nhập hàng nguyên cont',
            'cont.*.name.required' => 'Chọn quy cách vận chuyển',
            'cont.*.name.quantity.numeric' => 'Không hợp lệ',
        ];
        $input = $request->all();
        if (!$request->cont) {
            $input['cont'] = null;
        }
        if (!$request->separate) {
            $input['separate'] = null;
        }
        $validate = Validator::make(
            $input,
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật tạo yêu cầu báo giá vận chuyển quốc tế thất bại!', $validate->errors());
        }
        $message = 'Cập nhật tạo yêu cầu báo giá vận chuyển quốc tế thành công!';

        DB::beginTransaction();
        try {
            $input = $request->all();
            $object->status = $request->status;
            $object->buy_contract2_id = $request->buy_contract2_id;
            $object->invoice2_id = $request->invoice2_id;
            $object->start_port_id = $request->start_port_id;
            $object->end_port_id = $request->end_port_id;
            $object->delivery_time = $request->delivery_time;
            $object->delivery_condition_id = $request->delivery_condition_id;
            $object->address = $request->address;
            $object->order_shipping_id = $request->order_shipping_id;
            $object->date_deadline = $request->date_deadline;
            $object->note = $request->note;
            $object->save();
            if ($input['cont'] ?? '') {
                $object->syncCont($input['cont']);
            }
            if ($input['separate'] ?? '') {
                $object->syncSeparate($input['separate']);
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật tạo yêu cầu báo giá vận chuyển quốc tế thất bại!');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = ShippingQuote::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập kế hoạch phát triển thị trường!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        ShippingDetailQuote::where('shipping_quote_id', $object->id)->delete();
        $object->delete();
        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('delivery_international_requests.index')->with($message);
    }

    public function printList(Request $request) {
        $data = ShippingQuote::searchByFilter($request)->get();
        $result['CHI_TIET'] = ShippingQuote::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_YEU_CAU_VAN_CHUYEN_QUOC_TE)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ShippingQuote::searchByFilter($request)->get();
        $result['CHI_TIET'] = ShippingQuote::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách yêu cầu vận chuyển quốc tế';
        $result['COLSPAN'] = 9;

        return (new DeliveryInternationalExcel())
            ->forData($result)
            ->download('danh_sach_yeu_cau_van_chuyen_quoc_te.xlsx');
    }

    public function print(Request $request, $id) {
        $object = ShippingQuote::getDataForEdit($id);
        $result = (new ShippingQuote())->getPrintTable($object, $request->template);
        if ($request->template == 1) {
            $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_VAN_CHUYEN_QUOC_TE)->firstOrFail();
        } else {
            $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_VAN_CHUYEN_QUOC_TE_TA)->firstOrFail();
        }

        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    // public function export(Request $request, $id) {
    //     $object = ShippingQuote::findOrFail($id);
    //     $result = $object->print_data;

    //     return (new SelfInventoryRequestReport())
    //         ->forData($result)
    //         ->download('phieu_kiem_ke_theo_mat_hang_'.$object->code.'.xlsx');
    // }
}
