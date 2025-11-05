<?php

namespace App\Http\Controllers\Order;

use App\Helpers\FileHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\OrderSummary2;
use App\Model\Order\OrderSummaryInfo;
use App\Model\Order\RootOrderRequestProduct;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Common\Notification;
use App\Employee;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Model\Product\Unit;
use Illuminate\Support\Facades\Storage;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\OrderRequest2;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderNotification2;
use App\Model\Order\OrderSummary2 as ThisModel;
use App\Model\Order\OrderSummary2History;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\OrderSummaryProductCustomerDetail2;
use App\Model\Order\OrderSummaryProductDetail2;
use App\Model\Order\OrderSummaryPromotion2;
use App\Model\Order\BuyContractProductDetail2;
use Yajra\DataTables\DataTables;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\OrderSummaryQuotation;
use App\Helpers\NotificationHelper;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\OrderSummaryNotification2;
use App\Model\Order\RootOrderRequestProductDetail;

class OrderSummary2Controller  extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.order_summary2';

    public function index(Request $request) {
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])
            ->with(['contacts'])->orderBy('fullname', 'ASC')->get();
        $type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['suppliers', 'type']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('orderSummary2.show', $object->id).'">'.$object->code.'</a>';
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
                    $result = $result. ' <a href="'.route('orderSummary2.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canPrintQuotation()) {
                    $result = $result. ' <a href="javascript:void(0)" class="dropdown-item printQuotation" data-id="'.$object->id.'" title="In yêu cầu báo giá"><i class="fa fa-angle-right"></i> In yêu cầu báo giá</a>';
                }
                if ($object->canCreatePI()) {
                    $result = $result. ' <a href="'.route('purchaseInvoice.create').'?order_summary2_id='.$object->id.'" class="dropdown-item" title="Tạo PI"><i class="fa fa-angle-right"></i> Lập PI</a>';
                }

                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('orderSummary2.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }

                if ($object->canCancelApprove()) {
                    $result = $result. ' <a href="'.route('orderSummary2.show', $object->id).'" class="dropdown-item" title="Hủy Duyệt"><i class="fa fa-angle-right"></i> Hủy duyệt</a>';
                }

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('orderSummary2.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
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
            'products.*.details' => 'required|array|min:1',
            'products.*.note' => 'nullable|max:255',
            'products.*.details.*.order_request2_id' => 'required|exists:order_request2,id',
            'products.*.details.*.detail_id' => 'required_if:products.*.details.*.type,1',
            'products.*.details.*.adjusted_qty' => 'required_if:products.*.details.*.type,1',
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
                        if ($root_order_request_detail) {
                            $root_order_request_detail->summary_date = Carbon::now();
                            $root_order_request_detail->status = RootOrderRequestProductDetail::DAM_PHAN_DON_HANG;
                            $root_order_request_detail->save();
                        }
                    }
                }

            }

            $object->syncProducts($request->products);
            $url = route("orderSummary2.show", $object->id, false);

            if($request->status == 2) {
                $content = Auth::user()->fullname." đã duyệt đơn hỏi hàng - PO <b>$object->code</b>";
            } else {
                $content = Auth::user()->fullname." không duyệt đơn hỏi hàng - PO <b>$object->code</b>";
            }
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            $message = "Thao tác thành công";
            DB::commit();
            return $this->responseSuccess([], $message);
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
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Không đủ quyền');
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
            'products.*.details.*.order_request2_id' => 'required|exists:order_request2,id',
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

        foreach($request->products as $p) {
            $product = Product::find($p['product_id']);
            $unit = Unit::find($p['unit_id']);
            if (!$product->english_name || !$unit->english_name) {
                return $this->responseErrors('Chưa đủ thông tin ngôn ngữ!');
            }
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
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

                $url = route("orderSummary2.show", $object->id, false);
                $content = "Bạn có Đơn hỏi hàng - PO cần duyệt từ ".Auth::user()->fullname;
                NotificationHelper::sendNotifyWithPermission('Duyệt đơn hỏi hàng - PO nhập khẩu', $url, $content);
                // NotificationHelper::sendNotify($object->created_by,  $url, $content);

                $message = "Phiếu tổng hợp đặt hàng của bạn đã được gửi";
            } else if ($object->status == 2) {
                $object->approver_id = Auth::user()->id;
                $object->approved_time = Carbon::now();
                $object->received_time = Carbon::now();
                // cập nhật ngày tổng hợp đơn về yêu cầu nhập hàng
                foreach ($object->customers as $customer) {
                    $order_request_detail = $customer->detail;
                    if ($order_request_detail ) {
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
            return $this->responseSuccess([], $message);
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
        else if ($request->lang == 'song_ngu') $template = ReportTemplate::where('id', ReportTemplate::YCBG_NCC_SONG_NGU)->firstOrFail();
        else $template = ReportTemplate::where('id', ReportTemplate::YCBG_NCC_VI)->firstOrFail();
        $template = fillReport($template->template, $object->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportQuotation(Request $request, $id) {
        try {
            if (empty($request->supplier)) return view('not_found');
            $object = ThisModel::findOrFail($id);
            if (!$object->canView()) return view('not_found');

            // lưu vào bảng order_summary_infos (lưu các thông trên modal khi bấm xuất excel)
        $infoOrderSummary = new OrderSummaryInfo();
        $infoOrderSummary->order_summary2_id = $id;
        $infoOrderSummary->supplier_id = $request->supplier;
        $infoOrderSummary->contact_id = $request->contact_id;
        $infoOrderSummary->lang = $request->lang;
        $infoOrderSummary->export_type = $request->export_type;
        $infoOrderSummary->note = $request->note;
        $infoOrderSummary->save();

        $file = (new OrderSummaryQuotation)
            ->forData($object->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type))
            ->forLanguage($request->lang ? $request->lang : 'vi')
            ->forType($request->export_type ? $request->export_type : '1')
            ->download('Bao_gia.xlsx')->getFile();
        $file = FileHelper::getFileExcel($file);

        // đẩy lên s3
        $rsl = FileHelper::uploadFiles([$file], 'order_summary2_excel');
        $infoOrderSummary->path_excel = @$rsl[0] ? @$rsl[0]['path'] : null;
        $infoOrderSummary->save();

        return (new OrderSummaryQuotation)
            ->forData($object->printQuotation($request->supplier, $request->contact_id, $request->lang, $request->export_type))
            ->forLanguage($request->lang ? $request->lang : 'vi')
            ->forType($request->export_type ? $request->export_type : '1')
            ->download('Bao_gia.xlsx');
        }catch (\Exception $exception) {
            dd($exception->getMessage());
        }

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

    public function ofSupplier(Request $request) {
        return view($this->view.'.of_supplier');
    }

    public function getBySupplier(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $result = ThisModel::getBySupplier($request->supplier_id);
        $result = $result->paginate($request->per_page, '*', 'page', $request->current_page);
        $json->data = $result;
        return Response::json($json);
    }

    public function getForContract(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;

        $result = ThisModel::getBySupplier($request->supplier_id, 'contract');
        $result = $result->get();
        $json->data = $result;
        return Response::json($json);
    }

    public function getSummaryToMove(Request $request) {
        $json = new stdClass();
        $json->success = true;
        if (!$request->detail_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $detail = OrderSummaryProductCustomerDetail2::findOrFail($request->detail_id);
        $json->data = OrderSummaryProduct2::from('order_summary_product2 as osp')
            ->join('order_summary2 as os', 'osp.parent_id', '=', 'os.id')
            ->where('os.status', 1)
            ->where('os.id', '!=', $detail->summary_id)
            ->where('osp.product_id', $detail->parent->product_id)
            ->where('osp.unit_id', $detail->parent->parent->unit_id)
            ->whereRaw("osp.addition - osp.contract_qty >= $detail->adjusted_qty")
            ->with(['parent'])
            ->get();
        return Response::json($json);
    }

    public function moveDetailTo(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        if (!$request->detail_id) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $detail = OrderSummaryProductCustomerDetail2::findOrFail($request->detail_id);
        if (!$detail->canMove()) {
            $json->success = false;
            $json->message = "Không thể điều chuyển";
            return Response::json($json);
        }
        $summary = ThisModel::findOrFail($id);
        if ($summary->status != 1 || $id == $detail->summary_id) {
            $json->success = false;
            $json->message = "Đơn hàng đích không hợp lệ";
            return Response::json($json);
        }
        $summary_product = OrderSummaryProduct2::where('parent_id', $id)
            ->where('product_id', $detail->parent->product_id)
            ->where('unit_id', $detail->parent->parent->unit_id)
            ->firstOrFail();
        if ($summary_product->addition - $summary_product->contract_qty < $detail->adjusted_qty) {
            $json->success = false;
            $json->message = "Đơn hàng đích không hợp lệ";
            return Response::json($json);
        }
		$current_parent = $detail->parent;
        DB::beginTransaction();
        try {
			$origin_summary_id = $detail->summary_id;
            $d = OrderSummaryProductDetail2::where('parent_id', $summary_product->id)
                ->where('order_request2_id', $detail->parent->order_request2_id)
                ->first();
            if (!$d) {
                $d = new OrderSummaryProductDetail2();
                $d->parent_id = $summary_product->id;
                $d->summary_id = $summary->id;
                $d->product_id = $summary_product->product_id;
                $d->order_request2_id = $detail->parent->order_request2_id;
                $d->qty = 0;
                $d->reduction = 0;
                $d->adjusted_qty = 0;
            }
            $d->qty += $detail->qty;
            $d->reduction += $detail->reduction;
            $d->adjusted_qty += $detail->adjusted_qty;
            $d->save();
            $detail->parent_id = $d->id;
            $detail->summary_id = $summary->id;
            $detail->save();
            $summary_product->addition -= $detail->adjusted_qty;
            $summary_product->save();

			// Trừ ở các bản ghi cha cũ
			$current_parent->qty -= $detail->qty;
			$current_parent->reduction -= $detail->reduction;
            $current_parent->adjusted_qty -= $detail->adjusted_qty;
			$current_parent->save();

			$current_product = $current_parent->parent;
			$current_product->qty -= $detail->qty;
			$current_product->reduction -= $detail->reduction;
			$current_product->total_qty -= $detail->total_qty;

			// Lưu lịch sử
			$history = new OrderSummary2History();
			$history->from_order_summary2_id = $origin_summary_id;
			$history->to_order_summary2_id = $id;
			$history->employee_id = Auth::user()->id;
			$history->product_id = $summary_product->product_id;
			$history->product_name = $summary_product->product_name;
			$history->unit_id = $summary_product->unit_id;
			$history->unit_name = $summary_product->unit_name;
			$history->qty = $detail->adjusted_qty;
			$history->save();

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

	public function histories(Request $request, $id) {
		$data = OrderSummary2History::where('from_order_summary2_id', $id)
			->orWhere('to_order_summary2_id', $id)
			->with([
				'employee' => withInfo(),
				'from_order_summary2' => function($q) {
					$q->select(['id', 'code']);
				},
				'to_order_summary2' => function($q) {
					$q->select(['id', 'code']);
				}
			])
			->orderBy('created_at', 'DESC')
			->get();
		return successResponse('', $data, ['draw' => $request->draw]);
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

    public function updatePromotionContractQty(Request $request) {
        $json = new stdClass;
        if (!$request->promotion_id || !$request->qty) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $promotion = OrderSummaryPromotion2::findOrFail($request->promotion_id);
        if (!$promotion->parent->canUpdatePromotion()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }
        if ($request->qty < 0 || $request->qty > $promotion->qty) {
            $json->success = false;
            $json->message = "Số lượng không hợp lệ";
            return Response::json($json);
        }
        $promotion->contract_qty = $request->qty;
        $promotion->save();
        $json->success = true;
        $json->message = "Cập nhật thành công";
        $json->data = $promotion;
        return Response::json($json);
    }

    public function updatePromotionArrivedQty(Request $request) {
        $json = new stdClass;
        if (!$request->promotion_id || !$request->qty) {
            $json->success = false;
            $json->message = "Thiếu thông tin";
            return Response::json($json);
        }
        $promotion = OrderSummaryPromotion2::findOrFail($request->promotion_id);
        if (!$promotion->parent->canUpdatePromotion()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }
        if ($request->qty < 0 || $request->qty > $promotion->qty) {
            $json->success = false;
            $json->message = "Số lượng không hợp lệ";
            return Response::json($json);
        }
        $promotion->arrived_qty = $request->qty;
        $promotion->save();
        $json->success = true;
        $json->message = "Cập nhật thành công";
        $json->data = $promotion;
        return Response::json($json);
    }

    public function syncPreviousPrices(Request $request) {
        $json = new stdClass();
        if (!$request->products) {
            $json->success = false;
            $json->message = "Chưa chọn hàng hóa";
            return Response::json($json);
        }
        $time = Carbon::now();
        $data = [];
        foreach ($request->products as $p) {
            if (!isset($p['product_id']) || !isset($p['unit_id'])) continue;
            $item = OrderSummaryProduct2::from('order_summary_product2 as osp')
                ->join('order_summary2 as os', 'osp.parent_id', '=', 'os.id')
                ->where('osp.product_id', $p['product_id'])
                ->where('osp.unit_id', $p['unit_id'])

                ->where('os.created_at', '<', Carbon::now())
                ->where('os.status', 1);
            if ($request->supplier_id) {
                $item = $item->where('os.supplier_id', $request->supplier_id);
            }
            $item = $item
                ->select(['osp.supplier_price', 'os.currency', 'osp.unit_id', 'osp.product_id'])
                ->orderBy('os.created_at', 'DESC')
                ->first();
            if ($item) array_push($data, $item);
        }
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    public function getPreviousStockQty(Request $request) {
        $json = new stdClass();
        if (!$request->product_id) {
            $json->success = false;
            $json->message = "Chưa chọn hàng hóa";
            return Response::json($json);
        }

        $data = OrderSummaryProduct2::from('order_summary_product2 as osp')
            ->join('order_summary2 as os', 'osp.parent_id', '=', 'os.id')
            ->join('employees as e', 'e.id', '=', 'os.created_by')
            ->join('employee_infos as ei', 'ei.id', '=', 'e.employee_info_id')
            ->where('osp.product_id', $request->product_id);

        if ($request->unit_id) $data = $data->where('osp.unit_id', $request->unit_id);
        if ($request->supplier_id) $data = $data->where('os.supplier_id', $request->supplier_id);
        if ($request->before_summary_id) $data = $data->where('os.id', '<', $request->before_summary_id);
        if ($request->has_stock) $data = $data->where('osp.addition', '>', 0);

        $data = $data->where('os.created_at', '<', Carbon::now())
            ->where('os.status', 1)
            ->select([
                'os.code as summary_code', 'os.created_at as summary_date', 'ei.fullname as employee_name',
                'osp.unit_name', 'osp.addition as qty', 'os.id as summary_id'
            ])
            ->orderBy('os.created_at', 'DESC')
            ->get();

        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }

    public function stockOrderReport(Request $request) {
        return view($this->view.'.stock_order_report', compact([]));
    }

    public function stockOrderReportSearchData(Request $request) {
        $objects = ThisModel::stockOrderReportSearchData($request);

        return Datatables::of($objects)
            ->editColumn('po_code', function ($object) {
                return '<a href="'.route('orderSummary2.show', $object->po_id).'" target="_blank">'.$object->po_code.'</a>';
            })
            ->rawColumns(['po_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getDetailToReceiveStock(Request $request) {
        $json = new stdClass();
        $json->success = true;

        if (!$request->buy_contract_product_detail2_id) {
            $json->data = [];
            return Response::json($json);
        }

        $buy_contract_product_detail2 = BuyContractProductDetail2::findOrFail($request->buy_contract_product_detail2_id);

        if (!$buy_contract_product_detail2->canChooseDetailToReceiveStock()) {
            $json->success = false;
            $json->message = "Không thể thao tác trên dòng này";
            return Response::json($json);
        }

        $json->data = OrderSummaryProductCustomerDetail2::from('order_summary_product_customer_detail2 as ospcd')
            ->join('order_summary2 as os', 'ospcd.summary_id', '=', 'os.id')
            ->join('order_request2 as or', 'ospcd.order_request2_id', '=', 'or.id')
            ->join('order_request_product_detail2 as orpd', 'ospcd.detail_id', '=', 'orpd.id')
            ->join('order_summary_product_detail2 as ospd', 'ospcd.parent_id', '=', 'ospd.id')
            ->join('order_summary_product2 as osp', 'ospd.parent_id', '=', 'osp.id')
            ->join('employees as e', 'or.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('departments as d', 'ei.department_id', '=', 'd.id')
            ->where('os.status', 1)
            ->where('ospcd.status', 1)
            ->where('osp.product_id', $buy_contract_product_detail2->product_id)
            ->where('osp.unit_id', $buy_contract_product_detail2->unit_id)
            ->where('orpd.contract_qty', 0)
            ->where('ospcd.adjusted_qty', '>', 0)
            ->where('ospcd.adjusted_qty', '<=', $buy_contract_product_detail2->qty)
            ->select([
                'ospcd.id', 'or.code as request_code', 'ospcd.adjusted_qty as qty', 'ospcd.customer_name',
                'ei.fullname as employee_name', 'd.code as department_code'
            ])->get();
        return Response::json($json);
    }


    public function cancelApprove($id)
    {
        DB::beginTransaction();
        try {
            $object = OrderSummary2::query()->findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = OrderSummary2::DANG_TAO;
            $object->save();

            $url = route('orderSummary2.show', $object->id, false);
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
        $order_summary2 = OrderSummary2::getDataForEdit($id);
        if (!$order_summary2->canCreatePI()) {
            return $this->responseErrors('Không có quyền');
        }
        $products = $order_summary2->products;
        foreach ($products as $key => $product) {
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
            $order_summary_notification2 = $object->notifications;
            foreach ($order_summary_notification2 as $item) {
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
