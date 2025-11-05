<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\RootOrderRequestProduct;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Common\Notification;
use App\Employee;
use App\Model\Sale\Supplier;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\OrderRequest2;

use App\Model\Order\InlandOrderSummaryNew as ThisModel;

use App\Model\Order\OrderSummaryProductCustomerDetail2;

use Yajra\DataTables\DataTables;
use App\Model\Common\ReportTemplate;
use App\ExcelExports\OrderSummaryQuotation;
use App\Helpers\NotificationHelper;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\RootOrderRequestProductDetail;

class InlandOrderSummaryNewController  extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.inland_order_summary_new';

    public function index(Request $request) {
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        $_type = $request->_type ?: 'index';
        $type = $request->type ?: 'free';
        return view($this->view.'.index', compact(['suppliers', '_type', 'type']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('inlandOrderSummaryNew.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('first_received_time', function ($object) {
                return $object->first_received_time ? Carbon::parse($object->first_received_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('first_approved_time', function ($object) {
                return $object->first_approved_time ? Carbon::parse($object->first_approved_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('received_time', function ($object) {
                return $object->received_time ? Carbon::parse($object->received_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('object', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
            })
            ->editColumn('manufacture', function ($object) {
                return $object->notification->manufacture ? $object->notification->manufacture->name : '';
            })
            ->editColumn('first_approver', function ($object) {
                return $object->first_approver ? $object->first_approver->fullname : '';
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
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
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandOrderSummaryNew.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }

                if ($object->canPrintQuotation()) {
                    $result = $result. ' <a href="javascript:void(0)" class="dropdown-item printQuotation" data-id="'.$object->id.'" title="In yêu cầu báo giá"><i class="fa fa-angle-right"></i> In yêu cầu báo giá</a>';
                }

                if ($object->canCreatePI()) {
                    $result = $result. ' <a href="'.route('inlandPurchaseInvoice.create').'?inland_order_summary_new_id='.$object->id.'" class="dropdown-item" title="Tạo PI"><i class="fa fa-angle-right"></i> Lập PI</a>';
                }

                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('inlandOrderSummaryNew.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }

                if ($object->canCancelApprove()) {
                    $result = $result. ' <a href="'.route('inlandOrderSummaryNew.show', $object->id).'" class="dropdown-item" title="Hủy Duyệt"><i class="fa fa-angle-right"></i> Hủy duyệt</a>';
                }

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandOrderSummaryNew.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }


    public function approve(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|in:2,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.qty' => 'required|numeric|min:0|max:99999999',
            'products.*.adjusted_qty' => 'required|numeric|min:0|max:99999999',
            'products.*.addition' => 'required|numeric|min:0|max:99999999',
            'products.*.total_qty' => 'required|numeric|min:0|max:99999999',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'nullable|array|min:1',
            'products.*.details.*.inland_order_request_new_id' => 'required|exists:inland_order_request_news,id',
            'products.*.details.*.detail_id' => 'required_if:products.*.details.*.type,1',
            'products.*.details.*.adjusted_qty' => 'required|min:0|max:99999999',
            'products.*.details.*.qty' => 'required|min:0|max:99999999',
            'products.*.details.*.type' => 'required|in:1,2',
            'note' => 'nullable|max:255',
            'approver_comment' => 'required_if:status,3'
        ];
        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->approver_comment = $request->approver_comment;
            $object->approved_time = Carbon::now();
            $object->approver_id = auth()->user()->id;
            $object->status = $request->status;
            $object->save();
            if ($request->status == 2) {
                foreach ($object->customers as $customer) {
                    $order_request_detail = $customer->detail;
                    if ($order_request_detail) {
                        $root_order_request_detail = $order_request_detail->root_detail;
                        $root_order_request_detail->summary_date = Carbon::now();
                        $root_order_request_detail->status = RootOrderRequestProductDetail::DAM_PHAN_DON_HANG;
                        $root_order_request_detail->save();
                    }

                }
            }

            $object->syncProducts($request->products);

            $url = route("inlandOrderSummaryNew.show", $object->id, false);

            if($request->status == 2) {
                $content = Auth::user()->fullname." đã duyệt đơn hỏi hàng - PO <b>$object->code</b>";
            } else {
                $content = Auth::user()->fullname." không duyệt đơn hỏi hàng - PO <b>$object->code</b>";
            }

            NotificationHelper::sendNotify($object->created_by, $url, $content);

            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        return view($this->view.'.show', compact(['object', 'suppliers', 'data']));
    }

    public function getData(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canView()) {
            $json->success = false;
            $json->message = "Không có quyền xem tổng hợp này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);

        return view($this->view.'.edit', compact(['object', 'data']));
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }

        $rule = [
            'status' => 'required|in:3,2,5',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.qty' => 'required|numeric|min:0|max:99999999',
            'products.*.adjusted_qty' => 'required|numeric|min:0|max:99999999',
            'products.*.addition' => 'required|numeric|min:0|max:99999999',
            'products.*.total_qty' => 'required|numeric|min:0|max:99999999',
            'products.*.details' => 'nullable|array|min:1',
            'products.*.note' => 'nullable|max:255',
            'products.*.details.*.inland_order_request_new_id' => 'required|exists:inland_order_request_news,id',
            'products.*.details.*.detail_id' => 'required_if:products.*.details.*.type,1',
            'products.*.details.*.adjusted_qty' => 'required|min:0|max:99999999',
            'products.*.details.*.qty' => 'required|min:0|max:99999999',
            'products.*.details.*.type' => 'required|in:1,2',
            'note' => 'nullable|max:255'
        ];
        foreach ($request->products as $key_p => $product) {
            if (isset($product['details'])) {
                foreach($product['details'] as $key_d => $customer) {
                    if ($customer['adjusted_qty'] != $customer['qty'] && $request->status == 5 && $customer['type'] == 1) {
                        $rule['products.'.$key_p.'.details.'.$key_d.'.note'] = 'required';
                    }
                }
            }
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );


        if ($validate->fails()) {
            return $this->responseErrors('Sửa thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->rule_contract_id = $request->rule_contract_id;
            $object->rule_contract_code = $request->rule_contract_code;
            $object->supplier_id = $request->supplier_id;
            $object->delivery_address = $request->delivery_address;
            $object->note = $request->note;
            if ($object->status == 5) $object->received_time = Carbon::now();
            $object->save();
            $object->syncOrderNotifications($request->order_notifications);
            $data = $object->syncProducts($request->products);

            if ($object->status == 5) {
                $reduced_requests = OrderRequest2::whereIn('id', $data['reduced_requests'])->get();
                foreach($reduced_requests as $req) {
                    $url = route("orderRequest2.show", $req->id, false);
                    $content = "Phiếu yêu cầu đặt hàng <b>".$req->code."</b> có điều chỉnh số lượng";
                    NotificationHelper::sendNotify($req->created_by, $url, $content);
                }

                $url = route("inlandOrderSummaryNew.show", $object->id, false);
                $content = "Bạn có Đơn hỏi hàng - PO cần duyệt từ ".Auth::user()->fullname;
                NotificationHelper::sendNotifyWithPermission('Duyệt đơn hỏi hàng - PO trong nước', $url, $content);

                $message = "Phiếu tổng hợp đặt hàng của bạn đã được gửi";
            } else if ($object->status == 2) {
                $object->approver_id = Auth::user()->id;
                $object->approved_time = Carbon::now();
                $object->received_time = Carbon::now();
                // cập nhật ngày tổng hợp đơn về yêu cầu nhập hàng
                foreach ($object->details as $customer) {
                    $order_request_detail = $customer->detail;
                    if ($order_request_detail) {
                        $root_order_request_detail = $order_request_detail->root_detail;
                        $root_order_request_detail->summary_date = Carbon::now();
                        $root_order_request_detail->status = RootOrderRequestProductDetail::DAM_PHAN_DON_HANG;
                        $root_order_request_detail->save();
                    }
                }
                $message = "Thao tác thành công";
            } else {
                $message = "Phiếu tổng hợp đặt hàng của bạn đã được lưu. Bạn cần gửi để phiếu được xử lý";
            }

            DB::commit();
            return $this->responseSuccess($message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function printQuotation(Request $request, $id) {
        if (empty($request->supplier)) return view('not_found');
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        if ($request->export_type == 3) $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_BG_CALTEXT)->firstOrFail();
        else if ($request->export_type == 4) $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_BG_JX)->firstOrFail();
        else if ($request->lang == 'en') $template = ReportTemplate::where('id', ReportTemplate::YCBG_NCC_EN)->firstOrFail();
        else $template = ReportTemplate::where('id', ReportTemplate::YCBG_NCC_VI)->firstOrFail();
        $template = fillReport($template->template, $object->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportQuotation(Request $request, $id) {
        if (empty($request->supplier)) return view('not_found');
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        return (new OrderSummaryQuotation)
            ->forData($object->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type))
            ->forLanguage($request->lang ? $request->lang : 'vi')
            ->forType($request->export_type ? $request->export_type : '1')
            ->download('Bao_gia.xlsx');
    }

    public function validateLanguage(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        $json->success = true;
        if ($object->validateLanguage($request->lang)) {
            $json->valid = true;
            return Response::json($json);
        } else {
            $json->valid = false;
            $json->message = "Chưa đủ thông tin ngôn ngữ!";
            return Response::json($json);
        }
    }

    public function cancelDetail(Request $request) {
        $json = new stdClass();
        $json->success = true;
        if (!$request->detail_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $detail = OrderSummaryProductCustomerDetail2::findOrFail($request->detail_id);
        if (!$detail->canCancel()) {
            $json->success = false;
            $json->message = "Không thể hủy";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $detail->status = 0;
            $detail->save();
            $detail->detail->status = 0;
            $detail->detail->save();
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function cancelApprove($id)
    {
        DB::beginTransaction();
        try {
            $object = InlandOrderSummaryNew::query()->findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = InlandOrderSummaryNew::DANG_TAO;
            $object->save();

            $url = route('inlandOrderSummaryNew.show', $object->id, false);
            $content = 'Đơn hỏi hàng - PO '. $object->code . ' đã bị hủy duyệt';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            DB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors($e, 'Có lỗi xảy ra');
        }

    }

    public function getDataSummary2ForPI($id)
    {
        $order_summary2 = InlandOrderSummaryNew::getDataForEdit($id);
        if (!$order_summary2->canCreatePI()) {
            return $this->responseErrors('Không có quyền');
        }
        $products = $order_summary2->products;
        foreach ($products as $key => $product) {
            $product->list_price = Product::getPriceByUnitAndType($product->product_id, $product->unit_id, 1)->price ?? 0;
            $customers = [];
            $deliveries = [];
            $_customers = $product->details->where('adjusted_qty', '!=', 0);
            foreach ($_customers as $_cus) {
                $_cus->qty = $_cus->adjusted_qty;
            }
            $customers = array_merge($customers, $_customers->toArray());

            if ($product->addition > 0) {
                array_push($customers, [
                    'order_qty' => $product->addition,
                    'qty' => $product->addition,
                    'type' => 2
                ]);
            }
            if (count($customers) == 0) {
                $products->forget($key);
            }
            $deliveries[] = [
                'customers' => $customers
            ];
            $product->deliveries = $deliveries;
        }
        $result = $order_summary2->toArray();
        $result['products'] = $products->values();

        $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
            'company_id' => $result['employee_create']['info']['company_id'],
            'brand_id' => $result['brand_id'],
            'manufactures_id' => $result['manufacture_id'],
        ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first()->buyEmployee ?? null;

        $data = [
            'result' => $result,
            'buyer' => $buyer
        ];

        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id) {
        $object = ThisModel::findOrFail($id);

        if ($object->canEdit()) {
            // luồng trở về trạng thái "Đang tổng hợp"
            $notifications = $object->notifications;
            foreach ($notifications as $item) {
                $item->notification()->update(['status' => 2]);
            }

            foreach ($object->products as $product) {
                $product->details()->delete();
            }

            $object->products()->delete();
            $object->delete();

            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );

        } else {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->back()->with($message);
    }
}
