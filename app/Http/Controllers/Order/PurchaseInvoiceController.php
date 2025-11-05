<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Customers\SupplierConfigEmployee;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\PurchaseInvoiceProductDelivery;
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
use Illuminate\Pagination\LengthAwarePaginator;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\OrderRequest2;
use App\Model\Order\PurchaseInvoice as ThisModel;
use App\Model\Order\PurchaseInvoiceHistory;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\OrderSummaryProductCustomerDetail2;
use App\Model\Order\OrderSummaryProductDetail2;
use App\Model\Order\OrderSummaryPromotion2;
use App\Model\Order\BuyContractProductDetail2;
use Yajra\DataTables\DataTables;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\OrderSummaryQuotation;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Requests\Order\PurchaseInvoice\PIApproveRequest;
use App\Http\Requests\Order\PurchaseInvoice\PIStoreRequest;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\OrderSummary2;
use App\Model\Order\PurchaseInvoicePromotion;
use Exception;
use Illuminate\Support\Facades\Log;

class PurchaseInvoiceController  extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.purchase_invoice';

    public function index(Request $request) {
        $_type = $request->_type ?: 'index';
        return view($this->view.'.index', compact(['_type']));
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
                return '<a href="'.route('purchaseInvoice.show', $object->id).'">'.$object->pi_number.'</a>';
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
            ->editColumn('order_summary2_code', function ($object) {
                return '<a href="'.route('orderSummary2.show', $object->order_summary2_id).'" target="_blank">'.($object->order_summary2 ? $object->order_summary2->code : '').'</a>';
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
                    $result = $result. ' <a href="'.route('purchaseInvoice.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('purchaseInvoice.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canCreateBuyContract2()) {
                    $result = $result. ' <a href="'.route('buyContract2.create').'?supplier_id='.$object->supplier_id.'" class="dropdown-item" title="Lập hợp đồng"><i class="fa fa-angle-right"></i> Lập hợp đồng mua</a>';
                }

                if ($object->canEdit()) {
                    $result = $result. ' <a href="'. route('purchaseInvoice.delete', $object->id) . '" title="Xóa" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['pi_number', 'status', 'action', 'order_summary2_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create() {

        return view('orders.purchase_invoice.create');
    }

    public function store(PIStoreRequest $request) {
        if ($request->promotions) {
            foreach($request->promotions as $p) {
                $product = Product::find($p['product_id']);
                if (!$product->english_name) {
                    return $this->responseErrors("Hàng ".$product->name." chưa có tên Tiếng Anh!");
                }
                $unit = Unit::find($p['unit_id']);
                if (!$unit->english_name) {
                    return $this->responseErrors("Đơn vị ".$unit->name." chưa có tên Tiếng Anh!");
                }
            }
        }
        $order_summary2 = OrderSummary2::query()->with(['employee_create' => withInfo()])->find($request->order_summary2_id);
        if ($order_summary2->status != OrderSummary2::DA_DUYET) {
            return $this->responseErrors("Đơn hỏi hàng - PO không hợp lệ!");
        }
        DB::beginTransaction();
        try {
            $pi = new PurchaseInvoice();
            $pi->order_summary2_id = $request->order_summary2_id;
            $pi->order_summary2_code = $order_summary2->code;
            $pi->brand_id = $order_summary2->brand_id;
            $pi->brand_name = $order_summary2->brand_name;
            $pi->manufacture_id = $order_summary2->manufacture_id;
            $pi->manufacture_name = $order_summary2->manufacture->name;

            $pi->pi_number = $request->pi_number;
            $pi->pi_date = $request->pi_date;
            $pi->supplier_id = $request->supplier_id;
            $supplier = Supplier::query()->find($request->supplier_id);
            $pi->supplier_code = $supplier->code;
            $pi->supplier_name = $supplier->fullname;
            $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
                'company_id' => $order_summary2->employee_create->info->company_id,
                'brand_id' => $order_summary2->brand_id,
                'manufactures_id' => $order_summary2->manufacture_id,
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
            if (!$buyer->buy_employee_id) {
                return $this->responseErrors("Thương hiệu, hãng sản xuất chưa cài đặt người mua hàng");
            }
            $pi->buyer_id = $buyer->buy_employee_id;
            $pi->currency_id = $request->currency_id;
            $pi->currency = $request->currency;
            $pi->note = $request->note;
            $pi->status = $request->status;
            $pi->total_product_cost = $request->total_product_cost;
            $pi->sum_cost = $request->sum_cost;
            $pi->payed_cost = $request->payed_cost;
            $pi->sale_invoice = $request->sale_invoice;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'purchase_invoice');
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

            $order_summary2->status = OrderSummary2::DDH_DA_TAO_PI;
            $order_summary2->save();
            if ($pi->status == PurchaseInvoice::CHO_DUYET) {
                // send thong bao
                Notification::sendNotifyWithPermission('Duyệt PI mua hàng nhập khẩu',route("purchaseInvoice.show", $pi->id, false),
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
            $notification->url = route("purchaseInvoice.show", $object->id, false);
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
        if ($request->promotions) {
            foreach($request->promotions as $p) {
                $product = Product::find($p['product_id']);
                if (!$product->english_name) {
                    return $this->responseErrors("Hàng ".$product->name." chưa có tên Tiếng Anh!");
                }
                $unit = Unit::find($p['unit_id']);
                if (!$unit->english_name) {
                    return $this->responseErrors("Đơn vị ".$unit->name." chưa có tên Tiếng Anh!");
                }
            }
        }
        DB::beginTransaction();
        try {
            $pi->status = $request->status;
            $pi->approver_id = auth()->user()->id;
            $pi->approved_time = Carbon::now();
            $pi->approver_comment = $request->approver_comment;

            $pi->total_product_cost = $request->total_product_cost;
            $pi->sum_cost = $request->sum_cost;
            $pi->payed_cost = $request->payed_cost;
            $pi->sale_invoice = $request->sale_invoice;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'purchase_invoice');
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

            if ($pi->status == 1) {
                $content = Auth::user()->fullname." đã duyệt PI <b>$pi->pi_number</b>";
                // send notify đến người mua
                NotificationHelper::sendNotify(
                    $pi->buyer_id,
                    route("purchaseInvoice.show", $pi->id, false),
                    "Bạn có PI cần lập hợp đồng của thương hiệu ".$pi->brand->name,
                    Auth::user()->id
                );
            } else {
                $content =  "PI <b>$pi->pi_number</b> đã bị từ chối duyệt bởi ". Auth::user()->fullname;
            }
            // gửi đến người tạo
            NotificationHelper::sendNotify(
                $pi->created_by,
                route("purchaseInvoice.show", $pi->id, false),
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
        $rule = [
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
        ];
        if (!$object->attachments) {
            $rule['attachments'] = 'required';
        }
        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'purchase_invoice');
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

        if ($request->promotions) {
            foreach($request->promotions as $p) {
                $product = Product::find($p['product_id']);
                if (!$product->english_name) {
                    return $this->responseErrors("Hàng ".$product->name." chưa có tên Tiếng Anh!");
                }
                $unit = Unit::find($p['unit_id']);
                if (!$unit->english_name) {
                    return $this->responseErrors("Đơn vị ".$unit->name." chưa có tên Tiếng Anh!");
                }
            }
        }
        $order_summary2 = OrderSummary2::query()->with(['employee_create' => withInfo()])->find($request->order_summary2_id);

        DB::beginTransaction();
        try {
            $pi->order_summary2_id = $request->order_summary2_id;
            $pi->order_summary2_code = $order_summary2->code;
            $pi->pi_number = $request->pi_number;
            $pi->pi_date = $request->pi_date;
            $pi->supplier_id = $request->supplier_id;
            $supplier = Supplier::query()->find($request->supplier_id);
            $pi->supplier_code = $supplier->code;
            $pi->supplier_name = $supplier->fullname;
            $buyer = AssignHistory::query()->with('buyEmployee.info')->where([
                'company_id' => $order_summary2->employee_create->info->company_id,
                'brand_id' => $order_summary2->brand_id,
                'manufactures_id' => $order_summary2->manufacture_id,
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
            if (!$buyer->buy_employee_id) {
                return $this->responseErrors("Thương hiệu, hãng sản xuất chưa cài đặt người mua hàng");
            }
            $pi->buyer_id = $buyer->buy_employee_id;
            $pi->currency_id = $request->currency_id;
            $pi->currency = $request->currency;
            $pi->note = $request->note;
            $pi->status = $request->status;
            $pi->total_product_cost = $request->total_product_cost;
            $pi->sum_cost = $request->sum_cost;
            $pi->payed_cost = $request->payed_cost;
            $pi->sale_invoice = $request->sale_invoice;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'purchase_invoice');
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

            $order_summary2->status = OrderSummary2::DDH_DA_TAO_PI;
            $order_summary2->save();
            if ($pi->status == PurchaseInvoice::CHO_DUYET) {
                // send thong bao
                Notification::sendNotifyWithPermission('Duyệt PI mua hàng nhập khẩu',route("purchaseInvoice.show", $pi->id, false),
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

    public function ofSupplier() {
        return view($this->view.'.of_supplier');
    }

    public function getBySupplier(Request $request) {
        $result = ThisModel::getBySupplier($request, 'contract');
        $result = $result->get();

        $dataCollect = $result->filter(function ($item) {
            return $item->products->pluck('id')->count();
        });

        $dataPaginate = new LengthAwarePaginator($dataCollect->forPage($request->current_page, $request->per_page)->values()->all(), $dataCollect->count(), $request->per_page, $request->current_page);

        return $this->responseSuccess($dataPaginate);
    }

    public function getForContract(Request $request) {
        $result = ThisModel::getBySupplier($request, 'contract');
        $result = $result->get();
        foreach($result as $key => $pi) {
            foreach ($pi->products as $key1 => $product) {
                if (count($product->deliveries) == 0) {
                    unset($result[$key]['products'][$key1]);
                }
            }
            foreach ($pi->promotions as $key2 => $promotion) {
                $productData = $promotion->product->data;
                $promotion->units = $productData['units'];
                $promotion->english_name = $productData['english_name'];
                $promotion->available_qty = $promotion->qty - $promotion->contracted_qty - $promotion->getContractingQty();
                if ($promotion->available_qty == 0) {
                    unset($result[$key]['promotions'][$key2]);
                }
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

    public function getPromotionForContract (Request $request) {
        $query = PurchaseInvoicePromotion::query()->from('purchase_invoice_promotions as pip')->with(['product', 'purchase_invoice' => function ($q) {
            $q->with([
                'deliveries',
                'payments'
            ]);
        }])
        ->select(['pip.*', 'pip.id as pi_promotion_id',
        DB::raw('COALESCE(contract.qty, 0) as contracting_qty'),
        'pi.pi_number', 'pi.id as pi_id', 'pi.pi_date',
        'pi.manufacture_id',
        'pip.qty as pi_qty',
        'pip.product_name as english_name',
        'pi.currency_id',
        'pi.currency',
        DB::raw('pip.qty - pip.contracted_qty - COALESCE(contract.qty, 0) as available_qty'),
        DB::raw('pip.qty - pip.contracted_qty - COALESCE(contract.qty, 0) as qty'),
        ])
        ->leftJoin('purchase_invoices as pi', 'pi.id', '=', 'pip.purchase_invoice_id')
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('buy_contract2_promotions as bc2p')
            ->select([
                'bc2p.pi_promotion_id',
                DB::raw('SUM(bc2p.qty) as qty')
            ])
            ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bc2p.buy_contract2_id')
            ->whereNotNull('bc2p.pi_promotion_id')
            ->where('bc2.status', 3);
            if ($request->ignore_contract_id) {
               $q = $q->where('bc2.id', '!=', $request->ignore_contract_id);
            }
            $q = $q->groupBy('bc2p.pi_promotion_id');
        }, 'contract', function ($join) {
            $join->on('contract.pi_promotion_id', '=', 'pip.id');
        })
        ->where('pi.supplier_id', $request->supplier_id)
        ->orderBy('pip.id', 'desc')
        ->havingRaw('available_qty > 0');

        if ($request->pi_number) {
            $query->where('pi.pi_number', 'like', "%$request->pi_number%");
        }

        if ($request->product_code) {
            $query->where('pip.product_code', $request->product_code);
        }

        if (!$request->only_promotion && $request->pids) {
            $query->whereIn('pi.id', $request->pids);
        }

        $data = $query->get();

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        return $this->responseSuccess($paginate);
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
        /** @var PurchaseInvoice $object */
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

        $object->order_summary2()->update(['status' => OrderSummary2::DA_DUYET]);

        $object->delete();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->back()->with($message);
    }

    public function priceOfProducts (Request $request) {
        $data = [];
        if (!$request->supplier_id || !$request->currency_id || !$request->products) {
            $this->responseErrors('Thiếu thông tin gửi lên');
        }
        foreach ($request->products as $product) {
            $recommend_prices = PurchaseInvoiceProductDelivery::query()
                ->from('purchase_invoice_product_deliveries as pipd')
                ->select([
                    'pipd.id',
                    'pi.pi_number',
                    'pi.id as pi_id',
                    'pi.pi_date',
                    'pipd.price',
                    'pipd.price_after_discount'
                    ])
                ->leftJoin('purchase_invoices as pi', 'pipd.purchase_invoice_id', '=', 'pi.id')
                ->leftJoin('purchase_invoice_products as pip', 'pipd.purchase_invoice_product_id', '=', 'pip.id')
                ->where('pi.supplier_id', $request->supplier_id)
                ->where('pi.currency_id', $request->currency_id)
                ->where('pip.product_id', $product['product_id'])
                ->where('pip.unit_id', $product['unit_id'])
                ->where('pi.status', PurchaseInvoice::DA_DUYET)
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
