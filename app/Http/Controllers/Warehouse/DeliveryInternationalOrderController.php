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
use App\Model\ShippingQuote\SummaryOrderShippingPrice;
use App\Model\ShippingQuote\SummaryShippingPrice;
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

class DeliveryInternationalOrderController extends Controller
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
        $delivery_order_contracts = SummaryOrderShippingPrice::select(['id', DB::raw('code AS name')])->get();
        $invoices = Invoice2::select(['id', DB::raw('code AS name')])->get();
        $contracts = BuyContract2::select(['id', DB::raw('code AS name')])->get();
        return view('delivery_international_order.index', compact(['_type', 'invoices', 'contracts','delivery_order_contracts', 'supplier_ids']));
    }

    public function forApprove(Request $request)
    {
        $_type = $request->get('_type', 'forApprove');
        $supplier_ids = SummaryShippingSupplierPrice::select([DB::raw('name')])
            ->distinct()
            ->get()
            ->pluck('name')
            ->toArray();
        $delivery_order_contracts = SummaryOrderShippingPrice::select(['id', DB::raw('code AS name')])->get();
        $invoices = Invoice2::select(['id', DB::raw('code AS name')])->get();
        $contracts = BuyContract2::select(['id', DB::raw('code AS name')])->get();
        return view('delivery_international_order.forApprove', compact(['_type', 'invoices', 'contracts','delivery_order_contracts', 'supplier_ids']));
    }

    public function searchData(Request $request)
    {
        $delivery_order = SummaryOrderShippingPrice::searchByFilter($request);
        return Datatables::of($delivery_order)
            ->editColumn('code', function ($record) {
                return '<a href="' . route('delivery_international_order.show', $record->id) . '" title="Code" target="_blank">' . $record->code . '</a>';
            })
            ->editColumn('supplier_id', function ($record) {
                $supplier = '';
                if ($record->shipping_prices) {
                    $supplier = Supplier::find($record->shipping_prices->supplier_id);
                    $supplier = $supplier->fullname ?? '';

                }
                return $supplier;
            })
            ->editColumn('created_at', function ($record) {
                return Carbon::parse($record->created_at)->format('d/m/Y') ?? '';
            })
            ->editColumn('price_before_vat', function ($record) {
                return $record->price_before_vat ? number_format($record->price_before_vat) : 0;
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
                return object_get($record, 'shipping_prices.buy_contract2') ? '<a href="' . route('buyContract2.show', $record->shipping_prices->buy_contract2->id)  . '" title="Contract" target="_blank">' . $record->shipping_prices->buy_contract2->code . '</a>' : '';
            })
            ->editColumn('invoice_link', function ($record) {
                return  object_get($record, 'shipping_prices.invoice2') ? '<a href="' . route('invoice2.show', $record->shipping_prices->invoice2->id) . '" title="Invoice" target="_blank">' . $record->shipping_prices->invoice2->code . '</a>' : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, SummaryOrderShippingPrice::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $html = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_order.edit',
                        $object->id
                    ) . '" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i>Sửa </a>';
                }

                if ($object->canEdit()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_order.delete',
                        $object->id
                    ) . '" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i>Xóa </a>';
                }

                if ($object->canApprove()) {
                    $html .= ' <a href="' . route(
                        'delivery_international_order.show',
                        $object->id
                    ) . '" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i>Duyệt </a>';
                }

                $html = $html. ' <a href="'.route('delivery_international_order.print', $object->id ).'" title="In" class="dropdown-item" target="_blank"><i class="fa fa-angle-right"></i> In</a>';
                $html = $html. ' <a href="'.route('delivery_international_order.export', $object->id ).'" title="Xuất excel" class="dropdown-item" target="_blank"><i class="fa fa-angle-right"></i> Xuất excel</a>';
                $html = $html . '</div></div>';
                return $html;
            })
            ->rawColumns(['action', 'status', 'code', 'contractable_link', 'invoice_link', 'created_by', 'approved_by', 'shipping_quote_link'])
            ->addIndexColumn()
            ->make(true);
    }

    public function show($id)
    {
        $object = SummaryOrderShippingPrice::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = SummaryOrderShippingPrice::getDataForEdit($object);
        return view('delivery_international_order.show', compact('data'));
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $object = collect([]);
        if ($request->delivery_international_general ?? '') {
            $data = SummaryShippingPrice::findOrFail($request->delivery_international_general);
            if ($data) {
                $object = $data;
            }
        }
        return view('delivery_international_order.create', compact('object'));
    }

    public function getDataForCopy($id) {
        $object = SummaryShippingPrice::findOrFail($id);
        // if (!$object->canEdit()) return view('not_found');
        $data = SummaryShippingPrice::getDataForCopy($object);
         // Get suppliers
         $supplier = Supplier::find($data->supplier_id);
         $supliers[] = [
             'id' => $supplier->id ?? '',
             'name' => $supplier->fullname ?? ''
         ];
         $data->supliers = $supliers;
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
            'code' => 'required|exists:summary_shipping_prices,code',
            'currency_id' => 'required',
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
            return $this->responseErrors('Tạo đơn hàng vận chuyển quốc tế thất bại!', $validate->errors());
        }

        $message = 'Tạo đơn hàng vận chuyển quốc tế thành công!';
        DB::beginTransaction();
        try {
            $object = new SummaryOrderShippingPrice();
            $total_fee = $request->tabs[0]['total_sum_fee'] ?? 0;
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->summary_shipping_prices_id = $request->summary_shipping_prices_id;
            $object->summary_shipping_supplier_prices_id = $request->summary_shipping_supplier_prices_id;
            $object->price_before_vat = $total_fee;
            $object->save();
            $object->generateCode();
            if ($object->status == SummaryOrderShippingPrice::CHO_DUYET) {
                $content = "Bạn có một yêu cầu tạo đơn hàng vận chuyển quốc tế cần duyệt từ " . auth()->user()->fullname;
                $url = route("delivery_international_order.show", $object->id, false);
                $message = "Yêu cầu tạo đơn hàng vận chuyển quốc tế đã được gửi đến ban kiểm soát!";
                NotificationHelper::sendNotifyWithPermission('Lập đơn hàng vận chuyển quốc tế', $url, $content, false);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }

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
        $object = SummaryOrderShippingPrice::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = SummaryOrderShippingPrice::getDataForEdit($object);
        return view('delivery_international_order.edit', compact(['data']));
    }

    public function update(Request $request, $id)
    {
        $object = SummaryOrderShippingPrice::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
            'status' => 'numeric|in:1,2',
            'code' => 'exists:summary_shipping_prices,code',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật đơn hàng vận chuyển quốc tế thất bại!', $validate->errors());
        }
        $message = 'Cập nhật đơn hàng vận chuyển quốc tế thành công!';
        DB::beginTransaction();
        try {
            $total_fee = $request->tabs[0]['total_sum_fee'] ?? 0;
            $object->status = $request->status;
            $object->summary_shipping_prices_id = $request->summary_shipping_prices_id;
            $object->summary_shipping_supplier_prices_id = $request->summary_shipping_supplier_prices_id;
            $object->price_before_vat = $total_fee;
            $object->save();
            if ($object->status == SummaryOrderShippingPrice::CHO_DUYET) {
                $content = "Bạn có một yêu cầu tạo đơn hàng vận chuyển quốc tế cần duyệt từ " . auth()->user()->fullname;
                $url = route("delivery_international_order.show", $object->id, false);
                $message = "Yêu cầu tạo đơn hàng vận chuyển quốc tế đã được gửi đến ban kiểm soát!";
                NotificationHelper::sendNotifyWithPermission('Lập đơn hàng vận chuyển quốc tế', $url, $content, true);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }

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
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = SummaryOrderShippingPrice::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa đơn hàng vận chuyển quốc tế!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $object->delete();
        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('delivery_international_order.index')->with($message);
    }

    public function approve(Request $request, $id)
    {
        $object = SummaryOrderShippingPrice::findOrFail($id);
        if (!$object->canView()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
            'status' => 'required|numeric|in:1,3',
        ];

        if($request->status == SummaryOrderShippingPrice::DANG_TAO){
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
            $url = route("delivery_international_order.show", $object->id, false);

            if ($request->status == SummaryOrderShippingPrice::DA_DUYET) {
                $object->approver_comment = $request->approver_comment ?? '';
                $object->approved_by = auth()->user()->id;
                $object->approved_time = Carbon::now()->format('Y-m-d H:i:s');
            }

            if ($request->status == SummaryOrderShippingPrice::DANG_TAO) {
                $object->approver_comment = $request->approver_comment ?? '';
                $content = Auth::user()->fullname . " không duyệt đơn hàng vận chuyển quốc tế <b>" . $object->code . "</b>";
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
        $data = SummaryOrderShippingPrice::searchByFilter($request)->get();
        $result['CHI_TIET'] = SummaryOrderShippingPrice::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_DON_HANG_VAN_CHUYEN_QUOC_TE)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = SummaryOrderShippingPrice::searchByFilter($request)->get();
        $result['CHI_TIET'] = SummaryOrderShippingPrice::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách đơn hàng vận chuyển quốc tế';
        $result['COLSPAN'] = 9;

        return (new DeliveryInternationalExcel())
            ->forData($result)
            ->download('danh_sach_don_hang_van_chuyen_quoc_te.xlsx');
    }

    public function print(Request $request, $id) {
        $object = SummaryOrderShippingPrice::findOrFail($id);
        $data = SummaryOrderShippingPrice::getDataForEdit($object);
        // dd($data);
        $result = (new SummaryOrderShippingPrice())->getPrintTable($data);
        $template = ReportTemplate::where('id', ReportTemplate::DON_HANG_VAN_CHUYEN_QUOC_TE)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = SummaryOrderShippingPrice::findOrFail($id);
        $data = SummaryOrderShippingPrice::getDataForEdit($object);
        // dd($data);
        $result = (new SummaryOrderShippingPrice())->getPrintTable($data);
        return (new DeliveryInternationalExcel())
            ->forData($result)
            ->download('don_hang_van_chuyen_quoc_te.xlsx');
    }
}
