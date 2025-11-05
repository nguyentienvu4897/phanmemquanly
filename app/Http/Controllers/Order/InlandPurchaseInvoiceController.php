<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\InlandPurchaseInvoice;
use App\Services\Sale\PrintPurchaseInvoiceDetailService;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use App\Model\Common\Notification;

use App\Model\Sale\Supplier;
use App\Model\Product\Unit;
use Illuminate\Pagination\LengthAwarePaginator;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\InlandPurchaseInvoice as ThisModel;

use App\Model\Order\OrderSummaryProductCustomerDetail2;

use Yajra\DataTables\DataTables;
use App\Model\Common\ReportTemplate;
use App\ExcelExports\OrderSummaryQuotation;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Requests\Order\InlandPurchaseInvoice\PIApproveRequest;
use App\Http\Requests\Order\InlandPurchaseInvoice\PIStoreRequest;
use App\Model\Customers\SupplierConfigEmployee;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\InlandPurchaseInvoiceProductDelivery;
use App\Model\Order\PurchaseInvoice;
use Exception;
use Illuminate\Support\Facades\Log;

class InlandPurchaseInvoiceController  extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.inland_purchase_invoice';

    public function index(Request $request) {
        $_type = $request->_type ?: 'index';
        $type = $request->type ?: 'free';
        return view($this->view.'.index', compact(['type', '_type']));
    }

    public function searchData(Request $request) {
        $rule = [];
        if ((!empty($request->startDate) || !empty($request->endDate)) && empty($request->type_date)) {
            $rule['type_date'] = 'required';
        }
        $translate =
            [
                'type_date.required' => 'Bắt buộc chọn chỉ tiêu thời gian',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return response()->json([
                'draw' => intval($request->draw), // Đảm bảo rằng 'draw' được trả về nếu có trong yêu cầu
                'recordsTotal' => 0, // Không có bản ghi nào do lỗi xảy ra
                'recordsFiltered' => 0, // Không có bản ghi nào được lọc do lỗi
                'data' => [], // Không có dữ liệu do lỗi
                'errors' => $validate->errors(), // Trả về lỗi
                'message' => 'Thao tác thất bại'
            ], 422); // Mã trạng thái HTTP cho Unprocessable Entity
        }

        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('pi_number', function ($object) {
                return '<a href="'.route('inlandPurchaseInvoice.show', $object->id).'">'.$object->pi_number.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('pi_date', function ($object) {
                return $object->pi_date ? Carbon::parse($object->pi_date)->format("d/m/Y") : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
            })
            ->editColumn('inland_order_summary_new_code', function ($object) {
                return '<a href="'.route('inlandOrderSummaryNew.show', $object->inland_order_summary_new_id).'" target="_blank">'.($object->inland_order_summary_new ? $object->inland_order_summary_new->code : '').'</a>';
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->editColumn('buyer', function ($object) {
                return $object->buyer ? $object->buyer->info->fullname : '';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandPurchaseInvoice.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('inlandPurchaseInvoice.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'. route('inlandPurchaseInvoice.delete', $object->id) . '" title="Xóa" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                $result = $result . ' <a href="' . route('inlandPurchaseInvoice.print',
                        $object->id) . '" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In</a>';

                // if ($object->canCreateInlandBuyContract()) {
                //     $result = $result. ' <a href="'.route('inlandBuyContractNew.create').'?supplier_id='.$object->supplier_id.'" class="dropdown-item" title="Lập hợp đồng"><i class="fa fa-angle-right"></i> Lập hợp đồng mua</a>';
                // }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['pi_number', 'status', 'action', 'inland_order_summary_new_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create() {

        return view('orders.inland_purchase_invoice.create');
    }

    public function store(PIStoreRequest $request) {
        if (InlandPurchaseInvoice::query()->where('inland_order_summary_new_id', $request->inland_order_summary_new_id)->exists()) {
            return $this->responseErrors('PO này đã được tồn tại trên PI khác.');
        }
        DB::beginTransaction();
        try {
            $pi = new InlandPurchaseInvoice();
            $pi->inland_order_summary_new_id = $request->inland_order_summary_new_id;
            $inland_order_summary_new = InlandOrderSummaryNew::query()->with(['employee_create' => withInfo()])->find($request->inland_order_summary_new_id);
            $pi->inland_order_summary_new_code = $inland_order_summary_new->code;
            $pi->brand_id = $inland_order_summary_new->brand_id;
            $pi->brand_name = $inland_order_summary_new->brand_name;
            $pi->manufacture_id = $inland_order_summary_new->manufacture_id;
            $pi->manufacture_name = $inland_order_summary_new->manufacture->name;

            $pi->pi_number = $request->pi_number;
            $pi->pi_date = $request->pi_date;
            $pi->supplier_id = $request->supplier_id;
            $supplier = Supplier::query()->find($request->supplier_id);
            $pi->supplier_code = $supplier->code;
            $pi->supplier_name = $supplier->fullname;
            $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
                'company_id' => $inland_order_summary_new->employee_create->info->company_id,
                'brand_id' => $inland_order_summary_new->brand_id,
                'manufactures_id' => $inland_order_summary_new->manufacture_id,
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
            if (!$buyer->buy_employee_id) {
                return $this->responseErrors("Thương hiệu, hãng sản xuất chưa cài đặt người mua hàng");
            }
            $pi->buyer_id = $buyer->buy_employee_id;
            $pi->rule_contract_id = $request->rule_contract_id;
            $pi->rule_contract_code = $request->rule_contract_code;
            $pi->type = $request->type;
            $pi->note = $request->note;
            $pi->status = $request->status;
            $pi->total_pay = $request->total_pay;

            $pi->save();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_purchase_invoice');
                $results[] = $pi->attachments;
                $pi->attachments = join(', ', $results);
                $pi->save();
            }

            $pi->syncProducts($request->products);
            $pi->syncCosts($request->costs);
            $pi->syncPromotions($request->promotions);
			$pi->syncPayments($request->payments);
			$pi->syncDeliveries($request->deliveries);
            $pi->syncFastDeliveries($request->fast_deliveries);

            $inland_order_summary_new->status = InlandOrderSummaryNew::DDH_DANG_TAO_PI;
            $inland_order_summary_new->save();
            if ($pi->status == InlandPurchaseInvoice::CHO_DUYET) {
                $inland_order_summary_new->status = InlandOrderSummaryNew::DDH_DA_TAO_PI;
                $inland_order_summary_new->save();

                $pi->send_approve_time = Carbon::now();
                $pi->save();

                // send thong bao
                Notification::sendNotifyWithPermission('Duyệt PI mua hàng trong nước',route("inlandPurchaseInvoice.show", $pi->id, false),
                    $pi->employee_create->fullname." đã gửi PI <b>".$pi->code."</b>",
                    $pi->created_by
                );
            }

            DB::commit();
            return $this->responseSuccess($pi, 'Tạo PI thành công');
        } catch (Exception $e) {
            Log::error($e);
            DB::rollback();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function reject(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canReject()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'buyer_comment' => 'required|max:255'
        ];

        $translate =
            [
                'buyer_comment.required' => 'Bắt buộc phải nhập',
                'buyer_comment.max' => 'Không được nhập quá 255 ký tự',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->buyer_comment = $request->buyer_comment;
            $object->approver_id = '';
            $object->status = 3;
            $object->save();



            $json->success = true;
            $notification = new Notification();
            $notification->url = route("inlandPurchaseInvoice.show", $object->id, false);
            $notification->content = Auth::user()->fullname." từ chối lập hợp đồng PI: <b>$object->code</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(PIApproveRequest $request, $id) {
        $pi = ThisModel::findOrFail($id);
        if (!$pi->canApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        DB::beginTransaction();
        try {
            $pi->status = $request->status;
            $pi->approver_id = auth()->user()->id;
            $pi->approved_time = Carbon::now();
            $pi->approver_comment = $request->approver_comment;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_purchase_invoice');
                $results[] = $pi->attachments;
                $pi->attachments = join(', ', $results);
            }

            $pi->save();

            $pi->syncProducts($request->products);
            $pi->syncCosts($request->costs);
            $pi->syncPromotions($request->promotions);
			$pi->syncPayments($request->payments);
			$pi->syncDeliveries($request->deliveries);
            $pi->syncFastDeliveries($request->fast_deliveries);

            // nếu là hợp đồng hãng
            if ($pi->status == 1 && $pi->type == ThisModel::FIRM && $pi->rule_contract_id) {
                $pi->createRuleContract();
            }

            if ($pi->status == 1) {
                $content = Auth::user()->fullname." đã duyệt PI <b>$pi->pi_number</b>";
                // send notify đến người mua
                NotificationHelper::sendNotify(
                    $pi->buyer_id,
                    route("inlandPurchaseInvoice.show", $pi->id, false),
                    "Bạn có PI cần lập hợp đồng của thương hiệu ".$pi->brand->name,
                    Auth::user()->id
                );
            } else {
                $content =  "PI <b>$pi->pi_number</b> đã bị từ chối duyệt bởi ". Auth::user()->fullname;
            }
            // gửi đến người tạo
            NotificationHelper::sendNotify(
                $pi->created_by,
                route("inlandPurchaseInvoice.show", $pi->id, false),
                $content,
                Auth::user()->id
            );

            DB::commit();
            return $this->responseSuccess($pi, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);

        return view($this->view.'.show', compact(['object', 'data']));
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

    public function updateFile(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_purchase_invoice');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            DB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(PIStoreRequest $request, $id) {
        $json = new stdClass();
        $pi = ThisModel::findOrFail($id);
        if (!$pi->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền";
            return Response::json($json);
        }
        if (InlandPurchaseInvoice::query()->where('inland_order_summary_new_id', $request->inland_order_summary_new_id)->where('id', '!=', $id)->exists()) {
            return $this->responseErrors('PO này đã được tồn tại trên PI khác.');
        }

        DB::beginTransaction();
        try {
            $pi->inland_order_summary_new_id = $request->inland_order_summary_new_id;
            $inland_order_summary_new = InlandOrderSummaryNew::query()->with(['employee_create' => withInfo()])->find($request->inland_order_summary_new_id);

            $pi->pi_number = $request->pi_number;
            $pi->pi_date = $request->pi_date;
            $pi->supplier_id = $request->supplier_id;
            $supplier = Supplier::query()->find($request->supplier_id);
            $pi->supplier_code = $supplier->code;
            $pi->supplier_name = $supplier->fullname;
            $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
                'company_id' => $inland_order_summary_new->employee_create->info->company_id,
                'brand_id' => $inland_order_summary_new->brand_id,
                'manufactures_id' => $inland_order_summary_new->manufacture_id,
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
            if (!$buyer->buy_employee_id) {
                return $this->responseErrors("Thương hiệu, hãng sản xuất chưa cài đặt người mua hàng");
            }
            $pi->buyer_id = $buyer->buy_employee_id;
            $pi->rule_contract_id = $request->rule_contract_id;
            $pi->rule_contract_code = $request->rule_contract_code;
            $pi->note = $request->note;
            $pi->status = $request->status;
            $pi->save();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inland_purchase_invoice');
                $results[] = $pi->attachments;
                $pi->attachments = join(', ', $results);
                $pi->save();
            }

            $pi->syncProducts($request->products);
            $pi->syncCosts($request->costs);
            $pi->syncPromotions($request->promotions);
			$pi->syncPayments($request->payments);
			$pi->syncDeliveries($request->deliveries);
            $pi->syncFastDeliveries($request->fast_deliveries);

            $inland_order_summary_new->status = InlandOrderSummaryNew::DDH_DANG_TAO_PI;
            $inland_order_summary_new->save();
            if ($pi->status == InlandPurchaseInvoice::CHO_DUYET) {
                $inland_order_summary_new->status = InlandOrderSummaryNew::DDH_DA_TAO_PI;
                $inland_order_summary_new->save();

                $pi->send_approve_time = Carbon::now();
                $pi->save();

                // send thong bao
                Notification::sendNotifyWithPermission('Duyệt PI mua hàng trong nước',route("inlandPurchaseInvoice.show", $pi->id, false),
                    $pi->employee_create->fullname." đã gửi PI <b>".$pi->code."</b>",
                    $pi->created_by
                );
            }

            DB::commit();
            return $this->responseSuccess($pi, 'Tạo PI thành công');
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors($e->getMessage());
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

    public function ofSupplier(Request $request) {
        $type = $request->type;
        return view($this->view.'.of_supplier', compact('type'));
    }

    public function getBySupplier(Request $request) {
        $result = ThisModel::getBySupplier($request);
        $result = $result->paginate($request->per_page, '*', 'page', $request->current_page);
        return $this->responseSuccess($result);
    }

    public function getForContract(Request $request) {
        $result = ThisModel::getBySupplier($request, 'contract');

        if($request->return_type == 2) {
            $result = $result->get();

            $dataCollect = $result->filter(function ($item) {
                return $item->products->pluck('id')->count();
            });

            $dataPaginate = new LengthAwarePaginator($dataCollect->forPage($request->current_page, $request->per_page)->values()->all(), $dataCollect->count(), $request->per_page, $request->current_page);

            return $this->responseSuccess($dataPaginate);
        }


        $result = $result->get();
        foreach($result as $key => $pi) {
            foreach ($pi->products as $key1 => $product) {
                if (count($product->deliveries) == 0) {
                    unset($result[$key]['products'][$key1]);
                }
            }
            foreach ($pi->promotions as $promotion) {
                $productData = $promotion->product->data;
                $promotion->units = $productData['units'];
                $promotion->english_name = $productData['english_name'];
            }
            foreach ($pi->deliveries as $shipping) {
                $shipping->products = json_decode($shipping->products);
            }
        }

        foreach($result as $key1 => $pi1) {
            if (count($pi1->products) == 0) {
                unset($result[$key1]);
            }
        }

        $result = $result->toArray();
        foreach($result as $key2 => $pi2) {
            $result[$key2]['products'] = array_values($pi2['products']);
        }


        return $this->responseSuccess(array_values($result));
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

    public function cancelDetailBeforeCreateContract($detail_id)
    {
        $summary_detail = OrderSummaryProductCustomerDetail2::query()->where('id', $detail_id)->firstOrFail();
        $summary = $summary_detail->summary;
        if (!$summary->canCancel()) {
            return $this->responseErrors('Không có quyền hủy yêu cầu');
        }
        $summary_detail->can_cancel = 0;
        $summary_detail->status = 0;
        $summary_detail->reduction = $summary_detail->qty;
        $summary_detail->adjusted_qty = 0;
        $summary_detail->save();

        $product_detail = $summary_detail->parent;
        $product_detail->reduction = $summary_detail->reduction;
        $product_detail->adjusted_qty = $product_detail->qty - $product_detail->reduction;
        $product_detail->save();

        return $this->responseSuccess([], 'Thao tác thành công');
    }

    public function cancel($id)
    {
        $object = InlandPurchaseInvoice::query()->find($id);
        if (!$object->canCancel()) {
            return $this->responseErrors('Không có quyền hủy yêu cầu');
        }
        $object->status = InlandPurchaseInvoice::DA_HUY;
        $object->can_cancel = 0;
        $object->save();
        return $this->responseSuccess($object, 'Thao tác thành công');
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $object->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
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

    public function delete($id)
    {
        /** @var InlandPurchaseInvoice $object */
        $object = ThisModel::findOrFail($id);

        if (!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );

            return redirect()->back()->with($message);
        }

        $object->deleteProducts();
        $object->deleteCosts();
        $object->deletePromotions();
        $object->deletePayments();
        $object->deleteDeliveries();
        $object->deleteFastDeliveries();

        $object->inland_order_summary_new()->update(['status' => InlandOrderSummaryNew::DA_DUYET]);

        $object->delete();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->back()->with($message);
    }

    public function print($id, Request $request) {
        $data = ThisModel::getDataForShow($id);

        $printService = new PrintPurchaseInvoiceDetailService($data);
        $result['NHA_CUNG_CAP'] = $data->supplier_name;
        $result['SO_PI'] = $data->pi_number;
        $result['NGAY_PI'] = Carbon::parse($data->pi_date)->format('d/m/Y');
        $result['SO_PO'] = $data->inland_order_summary_new_code;
        $result['THUONG_HIEU'] = $data->brand->name;
        $result['HANG_SAN_XUAT'] = $data->manufacture_name;
        $result['NGUOI_MUA_HANG'] = $data->buyer ? $data->buyer->info->fullname : '';
        $result['NGUOI_TAO'] = $data->employee_create->info->fullname;
        $result['NGUOI_DUYET'] = $data->approver->fullname ?? '';

        $result['DA_DUYET'] = $data->status == 1 ? 'Đã ký' : '';

        $result['CHI_TIET'] = $printService->geTableData($data);

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::CHI_TIET_PI);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function priceOfProducts (Request $request) {
        $data = [];
        if (!$request->supplier_id || !$request->products) {
            $this->responseErrors('Thiếu thông tin gửi lên');
        }
        foreach ($request->products as $product) {
            $recommend_prices = InlandPurchaseInvoiceProductDelivery::query()
                ->from('inland_purchase_invoice_product_deliveries as pipd')
                ->select([
                    'pipd.id',
                    'pi.pi_number',
                    'pi.id as pi_id',
                    'pi.pi_date',
                    'pipd.price',
                    'pipd.price_after_discount'
                    ])
                ->leftJoin('inland_purchase_invoices as pi', 'pipd.inland_purchase_invoice_id', '=', 'pi.id')
                ->leftJoin('inland_purchase_invoice_products as pip', 'pipd.inland_purchase_invoice_product_id', '=', 'pip.id')
                ->where('pi.supplier_id', $request->supplier_id)
                ->where('pip.product_id', $product['product_id'])
                ->where('pip.unit_id', $product['unit_id'])
                ->where('pi.status', InlandPurchaseInvoice::DA_DUYET)
                ->orderBy('pipd.id', 'desc')
                ->limit(3)
                ->get();
            $data[] = [
                'product_id' => $product['product_id'],
                'recommend_prices' => $recommend_prices
            ];
        }
        return $this->responseSuccess($data);
    }
}
