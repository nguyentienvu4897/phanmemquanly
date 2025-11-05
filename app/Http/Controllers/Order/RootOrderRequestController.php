<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\RootListOrderRequestExcel;
use App\ExcelExports\RootOrderRequestExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;
use App\Model\Order\OrderNotification2;
use App\Model\Order\InlandOrderNotificationNew;

use App\Model\Order\RootOrderRequest;
use App\Model\Order\RootOrderRequestProduct;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Services\RootOrderRequests\RootOrderRequestPrintService;
use Illuminate\Http\Request;
use Auth;
use App\Product;
use Illuminate\Support\Facades\Validator;
use Response;
use \stdClass;
use DB;
use \Carbon\Carbon;
use App\Model\Common\Notification;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\InlandPurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\Invoice2;
use App\Model\Order\InvoiceProductDetail2;

use App\Model\Order\RootOrderRequest as ThisModel;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\PurchaseInvoiceProductDeliveryCustomer;
use App\Model\Product\Manufacture;
use App\Model\Product\ManufactureConfigEmployee;
use App\Model\ShippingQuote\SummaryShippingPrice;
use App\Services\RootOrderRequests\RootOrderRequestService;
use Yajra\DataTables\DataTables;

class RootOrderRequestController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.root_order_requests';

    public function index(Request $request)
    {
        $_type = $request->get('_type', 'index');
        return view($this->view . '.index', compact('_type'));
    }

    public function forApprover(Request $request)
    {
        $_type = 'for-approved';
        return view($this->view . '.approver_index', compact('_type'));
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('rootOrderRequest.show', $object->id) . '">' . $object->code . '</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                if (!$object->approver) return '';
                return "<div class='product-name text-info'>" . $object->approver->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($object->approver->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($object->approver->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('buyer', function ($object) {
                $assign_history = AssignHistory::with(['buyEmployee' => withInfo()])->where([
                    'company_id' => $object->send_company_id,
                    'brand_id' => $object->brand_id,
                    'manufactures_id' => $object->manufacture_id
                ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();

                if (!$assign_history) return '';
                $buyer = $assign_history->buyEmployee;
                if (!$buyer) return '';

                return "<div class='product-name text-info'>" . $buyer->info->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($buyer->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($buyer->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
            })
            ->editColumn('department_received_time', function ($object) {
                if (!$object->department_received_time) return '';
                return Carbon::parse($object->department_received_time)->format("d/m/Y H:i");
            })
            ->editColumn('department_approved_time', function ($object) {
                if (!$object->department_approved_time) return '';
                return Carbon::parse($object->department_approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('received_time', function ($object) {
                if (!$object->received_time) return '';
                return Carbon::parse($object->received_time)->format("d/m/Y H:i");
            })
            ->editColumn('department_name', function ($object) {
                return $object->department_id ? $object->department->name : '';
            })
            ->editColumn('manufacture_name', function ($object) {
                return $object->manufacture_id ? $object->manufacture->name : '';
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
                $result = $result . ' <a href="' . route('rootOrderRequest.print', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result . ' <a href="' . route('rootOrderRequest.export', $object->id) . '" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('rootOrderRequest.edit', $object->id) . '"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('rootOrderRequest.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canDepartmentApprove()) {
                    $result = $result . ' <a href="' . route('rootOrderRequest.show', $object->id) . '"  class="dropdown-item" title="Duyệt" target="_blank"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('rootOrderRequest.show', $object->id) . '"  class="dropdown-item" title="Tiếp nhận" target="_blank"><i class="fa fa-angle-right"></i> Tiếp nhận</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->addColumn('department', function ($object) {
                return $object->employee_create->info->department->name;
            })
            ->rawColumns(['code', 'status', 'action', 'approver', 'buyer'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    public function edit(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);

        return view($this->view . '.edit', compact(['object']));
    }

    public function show(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $object->manufacture_id = $object->root_products[0]->manufacture_id;
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $notifications = OrderNotification2::getDataForOrderRequest($object->brand_id, $object->manufacture_id);
        $inland_notification_news = InlandOrderNotificationNew::getDataForOrderRequest($object->brand_id, $object->manufacture_id);
        return view($this->view . '.show', compact(['data', 'object', 'notifications', 'inland_notification_news']));
    }

    public function store(Request $request)
    {
        $manufacture = Manufacture::query()->find($request->manufacture_id);
        $kpi_sale_company = $manufacture->kpi_sales->where('company_id', auth()->user()->info->company_id)->first();
        $total_time = ($kpi_sale_company->since_delivery_time ?? 0) + ($kpi_sale_company->since_approved_time ?? 0) + ($kpi_sale_company->since_PO_time ?? 0) + ($kpi_sale_company->since_PI_time ?? 0);
        $min_date = Carbon::now()->addDays(intval($total_time))->format('Y-m-d');
        $rule = [
            // 'approver_id' => 'required|exists:employees,id',
            'status' => 'required|numeric',
            'brand_id' => 'required|exists:brands,id',
            'manufacture_id' => 'required',
            'send_company_id' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'note' => 'nullable|max:255',
            'products.*.details.*.customer_id' => 'required|exists:customers,id',
            'products.*.details.*.request_qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.date_needed' => 'required|date|after:' . $min_date

        ];
        foreach ($request->products as $key =>  $product) {
            if (isset($product['order_company']) && $product['order_company']) {
                $rule = array_merge($rule, [
                    'products.' . $key . '.order_company_request_qty' => 'required|numeric|min:1',
                    'products.' . $key . '.details' => 'nullable|array',
                ]);
            } else {
                $rule = array_merge($rule, [
                    'products.' . $key . '.details' => 'required|array|min:1'
                ]);
            }
        }
        $translate = [
            'products.*.details.*.date_needed.after' => 'Không được nhỏ hơn ngày ' . Carbon::now()->addDays(intval($total_time + 1))->format('d/m/Y')
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }
        if ($request->status == RootOrderRequest::CHO_TP_DUYET) {
            $assign_history = AssignHistory::where([
                'company_id' => $request->send_company_id,
                'brand_id' => $request->brand_id,
                'manufactures_id' => $request->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
            if (!$assign_history || $assign_history && !$assign_history->buy_employee_id) {
                return $this->responseErrors('Chưa phân công người phụ trách thương hiệu, hãng sản xuất');
            }
        }


        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        DB::beginTransaction();

        try {
            $object = new ThisModel();
            // $object->approver_id = $request->approver_id;
            $object->brand_id = $request->brand_id;
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->note = $request->note;
            $object->send_company_id = $request->send_company_id;
            $object->manufacture_id = $request->manufacture_id;
            if ($object->status == 2) {
                $object->department_received_time = Carbon::now();
            }
            $object->save();

            $object->generateCode();

            foreach ($request->products as $p) {
                $product = Product::findOrFail($p['product_id']);
                if ($product->brand_id != $object->brand_id) {
                    return $this->responseErrors("Hàng " . $product->name . " có thương hiệu không khớp!");
                }
            }

            $object->syncProducts($request->products);
            $employee_create = $object->employee_create->info->fullname;
            if ($object->status == RootOrderRequest::CHO_TP_DUYET) {
                $content = "Bạn có một yêu cầu đặt hàng cần duyệt từ " . $employee_create;
                $url = route("rootOrderRequest.show", $object->id, false);
                $message = "Yêu cầu đặt hàng đã được gửi đến trưởng phòng!";
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt yêu cầu đặt hàng', $url, $content, true);
            }

            DB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo yêu cầu đặt hàng thất bại');
        }
    }

    public function update(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $manufacture = Manufacture::query()->find($request->manufacture_id);
        $kpi_sale_company = $manufacture->kpi_sales->where('company_id', auth()->user()->info->company_id)->first();
        $total_time = ($kpi_sale_company->since_delivery_time ?? 0) + ($kpi_sale_company->since_approved_time ?? 0) + ($kpi_sale_company->since_PO_time ?? 0) + ($kpi_sale_company->since_PI_time ?? 0);
        $min_date = Carbon::now()->addDays(intval($total_time))->format('Y-m-d');
        $rule = [
            // 'approver_id' => 'required|exists:employees,id',
            'status' => 'required|numeric',
            'brand_id' => 'required|exists:brands,id',
            'manufacture_id' => 'required',
            'send_company_id' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'note' => 'nullable|max:255',
            'products.*.details.*.customer_id' => 'required|exists:customers,id',
            'products.*.details.*.request_qty' => 'required|numeric|min:1|max:999999999',
            'products.*.details.*.date_needed' => 'required|date|after:' . $min_date
        ];
        foreach ($request->products as $key =>  $product) {
            if (isset($product['order_company']) && $product['order_company']) {
                $rule = array_merge($rule, [
                    'products.' . $key . '.order_company_request_qty' => 'required|numeric'
                ]);
            } else {
                $rule = array_merge($rule, [
                    'products.' . $key . '.details' => 'required|array|min:1'
                ]);
            }
        }
        $translate = [
            'products.*.details.*.date_needed.after' => 'Không được nhỏ hơn ngày ' . Carbon::now()->addDays(intval($total_time + 1))->format('d/m/Y')
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Sửa yêu cầu thất bại!', $validate->errors());
        }

        if ($request->status == RootOrderRequest::CHO_TP_DUYET) {
            $assign_history = AssignHistory::where([
                'company_id' => $request->send_company_id,
                'brand_id' => $request->brand_id,
                'manufactures_id' => $request->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
            if (!$assign_history || $assign_history && !$assign_history->buy_employee_id) {
                return $this->responseErrors('Chưa phân công người phụ trách thương hiệu, hãng sản xuất');
            }
        }

        DB::beginTransaction();
        try {
            // $object->approver_id = $request->approver_id;
            $object->brand_id = $request->brand_id;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->send_company_id = $request->send_company_id;
            $object->manufacture_id = $request->manufacture_id;
            if ($object->status == 2) {
                $object->department_received_time = Carbon::now();
            }
            $object->save();

            foreach ($request->products as $p) {
                $product = Product::findOrFail($p['product_id']);
                if ($product->brand_id != $object->brand_id) {
                    return $this->responseErrors("Hàng " . $product->name . " có thương hiệu không khớp!");
                }
            }


            $object->syncProducts($request->products);

            $message = 'Yêu cầu đặt hàng đã được lưu';
            if ($object->status == RootOrderRequest::CHO_TP_DUYET) {
                $employee_create = $object->employee_create->info->fullname;
                $content = "Bạn có một yêu cầu đặt hàng cần duyệt từ " . $employee_create;
                $url = route("rootOrderRequest.show", $object->id, false);
                $message = "Yêu cầu đặt hàng đã được gửi đến trưởng phòng!";
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt yêu cầu đặt hàng', $url, $content, true);
            } else {
                $message = 'Cập nhật yêu cầu đặt hàng thành công';
            }

            DB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($object, 'Cập nhật yêu cầu đặt hàng thất bại');
        }
    }

    public function departmentApprove(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canDepartmentApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric|in:1,3',
        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'department_approver_comment' => 'required'
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $assign_history = AssignHistory::where([
            'company_id' => $object->send_company_id,
            'brand_id' => $object->brand_id,
            'manufactures_id' => $object->manufacture_id
        ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
        if (!$assign_history || $assign_history && !$assign_history->buy_employee_id) {
            return $this->responseErrors('Chưa phân công người phụ trách thương hiệu, hãng sản xuất');
        }

        DB::beginTransaction();
        try {
            $status = $request->status;
            $object->department_approver_comment = $request->department_approver_comment;
            $object->department_approver_id = auth()->user()->id;
            $object->status = $status;
            if ($request->status == 3) {
                $object->department_approved_time = Carbon::now();
                $object->received_time = Carbon::now();
            }
            $object->save();

            $url = route("rootOrderRequest.show", $object->id, false);
            if ($object->status == RootOrderRequest::CHO_DUYET) {
                $employee_create = $object->employee_create->info->fullname;
                $content = "Bạn có một yêu cầu đặt hàng cần duyệt từ " . $employee_create;
                NotificationHelper::sendNotify($assign_history->buy_employee_id, $url, $content, $object->employee_create->id);

                $content = "Trưởng phòng " . Auth::user()->fullname . " đã duyệt yêu cầu đặt hàng <b>$object->code</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }

            if ($object->status == RootOrderRequest::DANG_TAO) {
                $content = "Trưởng phòng " . Auth::user()->fullname . " không duyệt yêu cầu đặt hàng <b>$object->code</b>";
                NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            }
            DB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
            'status' => 'required|numeric|in:1,4',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required',
            'products.*.sum_qty' => 'required',
            'products.*.unit_id' => 'required',
            'products.*.unit_id.*.details' => 'nullable|array'

        ];

        if ($request->status == 1) {
            $rule = array_merge($rule, [
                'approver_comment' => 'required'
            ]);
        } else {
            foreach ($request->products as $key => $product) {
                if ($product['sum_qty'] > 0) {
                    $rule = array_merge($rule, [
                        'products.' . $key . '.type_order_request' => 'required',
                        'products.' . $key . '.notification_orderable_id' => 'required_if:products.' . $key . '.type_order_request,1,2,3',
                        'products.' . $key . '.stock_entry_flowable_id' => 'required_if:products.' . $key . '.type_order_request,5',
                        'products.' . $key . '.stock_entry_flowable_type' => 'required_if:products.' . $key . '.type_order_request,5',
                    ]);
                }
            }
        }

        foreach ($request->products as $key => $product) {
            if (isset($product['details'])) {
                foreach ($product['details'] as $key2 => $detail) {
                    if ($detail['request_qty'] != $detail['qty']) {
                        $rule['products.' . $key . '.details.' . $key2 . '.comment'] = 'required';
                    }
                }
            }
        }
        $message = 'Thao tác thất bại';
        // check hàng hóa không cùng hãng sản xuất và chưa được chuyển duyệt
        $translate = [];
        if ($request->status == RootOrderRequest::DA_DUYET) {
            foreach ($request->products as $key => $p) {
                if ($p['sum_qty'] > 0) {
                    $product = Product::query()->findOrFail($p['product_id']);
                    if ($object->manufacture_id != $product->manufacture_id) {
                        $message = 'Có hàng hóa không thuộc cùng hãng sản xuất đề nghị chuyển người nhận đơn!';
                        $rule['products.' . $key . '.type_order_request'] = 'required|in:4,6';
                        $translate['products.*.type_order_request.in'] = 'Cần chuyển người nhận đơn';
                    } else {
                        $message = 'Thất bại!';
                        $rule['products.' . $key . '.type_order_request'] = 'required|in:1,2,3,5,6';
                    }
                }
                if ($p['type_order_request'] == 4) {
                    $pro = Product::query()->where('id', $p['product_id'])->firstOrFail();
                    $assign_history = AssignHistory::where([
                        'company_id' => $object->send_company_id,
                        'brand_id' => $pro->brand_id,
                        'manufactures_id' => $pro->manufacture_id
                    ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
                    if (!$assign_history || $assign_history && !$assign_history->buy_employee_id) {
                        $rule['products.' . $key . '.buy_employee'] = 'required';
                        $translate['products.*.buy_employee.required'] = 'Chưa phân công người phụ trách thương hiệu, hãng sản xuất';
                    }
                }
            }
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors($message, $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->approver_comment = $request->approver_comment;
            $object->status = $request->status;
            $assign_history = AssignHistory::where([
                'company_id' => $object->send_company_id,
                'brand_id' => $object->brand_id,
                'manufactures_id' => $object->manufacture_id
            ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
            $object->approver_id = $assign_history->buy_employee_id;
            if ($request->status == RootOrderRequest::DA_DUYET) {
                $object->approved_time = Carbon::now();
            }
            $object->save();

            $service = new RootOrderRequestService();
            if ($request->status == RootOrderRequest::DA_DUYET) {
                foreach ($request->products as $p) {
                    if ($p['sum_qty'] > 0) {
                        $service->syncProductSplits($object, $p);
                    }
                }

                $inland_orders = [];
                $inland_order_firms = [];
                $foreign_orders = [];
                $foreign_stock_entry_orders = [];
                $switch_approves = [];
                if (count($object->products) == 0) {
                    $products = $object->root_products;
                } else {
                    $products = $object->products;
                }

                foreach ($products as $product) {
                    if (($product->qty + $product->order_company_qty) == 0) continue;
                    if (in_array($product->type_order_request, [1, 2, 3])) {
                        // check luong het han
                        $notification_orderable = $product->notification_orderable;
                        if ($notification_orderable->is_closed) {
                            $name_notification_orderable = $notification_orderable->employee_create->info->fullname . '-' . $notification_orderable->brand->name  . '-' . ($notification_orderable->manufacture ? $notification_orderable->manufacture->name : '')  . '-' .  Carbon::parse($notification_orderable->expired_date)->format('d/m/Y');
                            $name_stream = $product->type_order_request == 2 ? 'nước ngoài' : ($product->type_order_request == 1 ? 'trong nước tự do' : 'trong nước hãng');
                            return $this->responseErrors('Luồng đặt hàng ' . $name_stream . ' đã hết hạn!' . "<b>" . $name_notification_orderable . "</b>");
                        }
                        // chia luồng
                        if ($product['type_order_request'] == 1) {
                            if (!isset($inland_orders[$product['notification_orderable_id']])) {
                                $inland_orders[$product['notification_orderable_id']] = [$product];
                            } else {
                                $inland_orders[$product['notification_orderable_id']][] = $product;
                            }
                        } else if ($product['type_order_request'] == 3) {
                            if (!isset($inland_order_firms[$product['notification_orderable_id']])) {
                                $inland_order_firms[$product['notification_orderable_id']] = [$product];
                            } else {
                                $inland_order_firms[$product['notification_orderable_id']][] = $product;
                            }
                        } else if ($product['type_order_request'] == 2) {
                            if (!isset($foreign_orders[$product['notification_orderable_id']])) {
                                $foreign_orders[$product['notification_orderable_id']] = [$product];
                            } else {
                                $foreign_orders[$product['notification_orderable_id']][] = $product;
                            }
                        }
                    } else if ($product->type_order_request == 4) {
                        $pro = Product::query()->where('id', $product->product_id)->firstOrFail();
                        $assign_history = AssignHistory::where([
                            'company_id' => $object->send_company_id,
                            'brand_id' => $pro->brand_id,
                            'manufactures_id' => $pro->manufacture_id
                        ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
                        if (!$assign_history || $assign_history && !$assign_history->buy_employee_id) {
                            return $this->responseErrors('Chưa phân công người phụ trách thương hiệu, hãng sản xuất');
                        }
                        $key_switch = $pro->brand_id . '-' . $pro->manufacture_id;
                        if (!isset($switch_approves[$key_switch])) {
                            $switch_approves[$key_switch] = [$product];
                        } else {
                            $switch_approves[$key_switch][] = $product;
                        }
                    } else if ($product->type_order_request == 5) { // nhập tồn kho
                        if (in_array($product->stock_entry_flowable_type, [PurchaseInvoice::class, BuyContract2::class, Invoice2::class, InlandBuyContractNew::class, InlandPurchaseInvoice::class])) {
                            $key = $product->stock_entry_flowable_id . '-' . $product->stock_entry_flowable_type;
                            if (!isset($foreign_stock_entry_orders[$key])) {
                                $foreign_stock_entry_orders[$key] = [
                                    'stock_entry_flowable_type' => $product->stock_entry_flowable_type,
                                    'stock_entry_flowable_id' => $product->stock_entry_flowable_id,
                                    'stock_entry_flowable_code' => $product->stock_entry_flowable_code,
                                    'products' => [$product]
                                ];
                            } else {
                                $foreign_stock_entry_orders[$key]['products'][] = $product;
                            }
                        }
                    }
                }

                // trong nuoc tự do
                $service->generateInland($object, $inland_orders, InlandOrderRequestNew::TYPE_FREE);

                // trong nuoc hãng
                $service->generateInland($object, $inland_order_firms, InlandOrderRequestNew::TYPE_FIRM);

                // nuoc ngoai
                $service->generateForeign($object, $foreign_orders);

                foreach ($foreign_stock_entry_orders as $item){
                    if (in_array($item['stock_entry_flowable_type'], [PurchaseInvoice::class, BuyContract2::class, Invoice2::class])) {
                        // nhập tồn kho nước ngoài
                        $service->stockEntryForeign($object, $item);
                    } else {
                        $service->stockEntryInland($object, $item);
                    }
                }


                // chuyển duyệt đơn - tạo ra yc đặt hàng mới
                $service->switchApprove($object, $switch_approves);
            }

            $url = route("rootOrderRequest.show", $object->id, false);
            if ($object->status == RootOrderRequest::DA_DUYET) {
                $content =  Auth::user()->fullname . " đã duyệt yêu cầu đặt hàng <b>$object->code</b>";
            } else {
                $content = Auth::user()->fullname . " không duyệt yêu cầu đặt hàng <b>$object->code</b>";
            }
            NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            DB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function updateApproverComment(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không có quyền";
            return Response::json($json);
        }
        $rule = [
            'approver_comment' => 'required|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required',
            'products.*.unit_id' => 'required',
        ];

        $translate =
            [
                'approver_comment.required' => 'Bắt buộc phải nhập',
                'approver_comment.max' => 'Không được nhập quá 255 ký tự',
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

        $object->approver_comment = $request->approver_comment;
        $object->save();

        foreach ($request->products as $p) {
            $request_product = OrderRequestProduct2::where('parent_id', $object->id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->firstOrFail();
            $request_product->comment = isset($p['comment']) ? $p['comment'] : null;
            $request_product->save();
        }

        $json->success = true;
        $json->message = 'Thao tác thành công';
        return Response::json($json);
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canDelete()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        RootOrderRequestProduct::where('parent_id', $object->id)->delete();
        RootOrderRequestProductDetail::where('root_order_request_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('rootOrderRequest.index')->with($message);
    }

    public function printList(Request $request)
    {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_YEU_CAU_DAT_HANG)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function print(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');

        $printService = new RootOrderRequestPrintService();

        $data = $printService->getDataPrint($object);

        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_DAT_HANG)->firstOrFail();

        $template = fillReport($template->template, $data);

        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function export(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $printService = new RootOrderRequestPrintService();
        $data = $printService->getDataPrint($object, 'excel');

        return (new RootOrderRequestExcel())
            ->forData($data)
            ->download('phieu_yeu_cau_dat_hang.xlsx');
    }

    public function exportList(Request $request)
    {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Quản lý yêu cầu đặt hàng';
        $result['COLSPAN'] = 12;

        return (new RootListOrderRequestExcel())
            ->forData($result)
            ->download('quan_ly_yeu_cau_dat_hang.xlsx');
    }

    public function getListOrderCompany(Request $request)
    {
        $product_id = $request->product_id;
        $qty = $request->qty;

        // nhập khẩu
        $sub = BuyContractProductDetail2::query()->from('buy_contract_product_detail2 as bcpd')
        ->leftJoin('buy_contract2 as bc2', 'bcpd.buy_contract2_id', '=', 'bc2.id')
        ->where('bc2.status', BuyContract2::DANG_TAO)
        ->groupBy('bcpd.purchase_invoice_customer_id')
        ->selectRaw('bcpd.purchase_invoice_customer_id, sum(bcpd.qty) as sum_qty');
        $pis = PurchaseInvoiceProductDeliveryCustomer::query()
            ->from('purchase_invoice_product_delivery_customers as pi_customer')
            ->select([
                'pi.pi_number as code',
                'pi.id as id',
                'pi.created_at as created_at',
                DB::raw('"purchase_invoice" as type_object'),
                'pi.status'
            ])
            ->leftJoin('purchase_invoices as pi', 'pi_customer.purchase_invoice_id', '=', 'pi.id')
            ->leftJoin('purchase_invoice_products as pi_product', 'pi_customer.pi_product_id', '=', 'pi_product.id')
            ->where('pi_customer.type', 2)
            ->where('pi_product.product_id', $product_id)
            ->leftJoinSub($sub, 'contracting', function ($join) {
                $join->on('pi_customer.id', '=', 'contracting.purchase_invoice_customer_id');
            })
            ->groupBy(['pi.id', 'pi.created_at', 'pi.pi_number', 'pi.status'])
            ->havingRaw('SUM(pi_customer.qty) - SUM(pi_customer.contracted_qty) - SUM(COALESCE(contracting.sum_qty, 0)) >= ?', [$qty]);


        $buy_contract2s = BuyContractProductDetail2::query()->from('buy_contract_product_detail2 as bcd2')
            ->select('bc2.code as code', 'bc2.id as id', 'bc2.created_at as created_at', DB::raw('"buy_contract2" as type_object'), 'bc2.status')
            ->leftJoin('buy_contract2 as bc2', 'bcd2.buy_contract2_id', '=', 'bc2.id')
            ->where('bcd2.type', 2)
            ->where('bcd2.status', '!=', 0)
            ->where('bc2.status', '!=', BuyContract2::DA_HUY)
            ->where('bcd2.product_id', $product_id)
            ->groupBy('bc2.code', 'bc2.id', 'bc2.created_at', 'bc2.status')
            ->havingRaw('SUM(bcd2.available_qty) >= ?', [$qty]);

        $invoice2 = InvoiceProductDetail2::query()->from('invoice_product_detail2 as invoice_detail2')
            ->select('invoice2.code as code', 'invoice2.id as id', 'invoice2.created_at as created_at', DB::raw('"invoice2" as type_object'), 'invoice2.status')
            ->leftJoin('invoice2', 'invoice_detail2.invoice2_id', '=', 'invoice2.id')
            ->where('invoice2.status', Invoice2::DANG_TAO)
            ->where('invoice_detail2.type', 2)
            ->where('invoice_detail2.product_id', $product_id)
            ->groupBy('invoice2.code', 'invoice2.id', 'invoice2.created_at', 'invoice2.status')
            ->havingRaw('SUM(invoice_detail2.qty) >= ?', [$qty]);

        // trong nước
        $inland_sub = InlandBuyContractNewProductDetail::query()->from('inland_buy_contract_new_product_details as ibcnpd')
        ->leftJoin('inland_buy_contract_news as ibcn', 'ibcnpd.inland_buy_contract_new_id', '=', 'ibcn.id')
        ->where('ibcn.status', InlandBuyContractNew::DANG_TAO)
        ->groupBy('ibcnpd.inland_purchase_invoice_customer_id')
        ->selectRaw('ibcnpd.inland_purchase_invoice_customer_id, sum(ibcnpd.qty) as sum_qty');
        $inland_pis = InlandPurchaseInvoiceProductDeliveryCustomer::query()
            ->from('inland_purchase_invoice_product_delivery_customers as pi_customer')
            ->select([
                'pi.pi_number as code',
                'pi.id as id',
                'pi.created_at as created_at',
                DB::raw('"inland_purchase_invoice" as type_object'),
                'pi.status'
            ])
            ->leftJoin('inland_purchase_invoices as pi', 'pi_customer.inland_purchase_invoice_id', '=', 'pi.id')
            ->leftJoin('inland_purchase_invoice_products as pi_product', 'pi_customer.inland_pi_product_id', '=', 'pi_product.id')
            ->where('pi_customer.type', 2)
            ->where('pi_product.product_id', $product_id)
            ->leftJoinSub($inland_sub, 'contracting', function ($join) {
                $join->on('pi_customer.id', '=', 'contracting.inland_purchase_invoice_customer_id');
            })
            ->groupBy(['pi.id', 'pi.created_at', 'pi.pi_number', 'pi.status'])
            ->havingRaw('SUM(pi_customer.qty) - SUM(pi_customer.contracted_qty) - SUM(COALESCE(contracting.sum_qty, 0)) >= ?', [$qty]);

        $inland_buy_contract_new = InlandBuyContractNewProductDetail::query()->from('inland_buy_contract_new_product_details as bcd2')
            ->select('bc2.code as code', 'bc2.id as id', 'bc2.created_at as created_at', DB::raw('"inland_buy_contract_new" as type_object'), 'bc2.status')
            ->leftJoin('inland_buy_contract_news as bc2', 'bcd2.inland_buy_contract_new_id', '=', 'bc2.id')
            ->where('bcd2.type', 2)
            ->where('bcd2.status', '!=', 0)
            ->where('bc2.status', '!=', InlandBuyContractNew::DA_HUY)
            ->where('bcd2.product_id', $product_id)
            ->groupBy('bc2.code', 'bc2.id', 'bc2.created_at', 'bc2.status')
            ->havingRaw('SUM(bcd2.available_qty) >= ?', [$qty]);


        $collections = $pis->union($buy_contract2s)->union($invoice2);
        // ->union($inland_pis)->union($inland_buy_contract_new);
        return Datatables::of($collections)
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format('d/m/Y');
            })
            ->editColumn('type_object_name', function ($object) {
                if ($object->type_object == 'purchase_invoice') {
                    $type_name = 'PI';
                } else if ($object->type_object == 'buy_contract2') {
                    $type_name = 'Hợp đồng nhập khẩu';
                } else if ($object->type_object == 'inland_purchase_invoice') {
                    $inland_pi = InlandPurchaseInvoice::query()->find($object->id);
                    $type_name = $inland_pi->type == 1 ? 'PI trong nước tự do' : 'PI trong nước theo hãng';
                } else if ($object->type_object == 'inland_buy_contract_new') {
                    $inland_contract = InlandBuyContractNew::query()->find($object->id);
                    if ($inland_contract->type == InlandBuyContractNew::HOP_DONG_HANG) {
                        $type_name = 'Hợp đồng trong nước theo hãng';
                    } else if ($inland_contract->type == InlandBuyContractNew::HOP_DONG_TU_DO) {
                        $type_name = 'Hợp đồng trong nước tự do';
                    } else if ($inland_contract->type == InlandBuyContractNew::DON_HANG){
                        $type_name = 'Đơn hàng NT';
                    }
                } else {
                    $type_name = 'Invoice';
                }
                return $type_name;
            })
            ->editColumn('code_link', function ($object) {
                if ($object->type_object == 'purchase_invoice') {
                    return '<a target="_blank" href="' . route('purchaseInvoice.show', $object->id) . '" >' . $object->code . '</a>';
                } else if ($object->type_object == 'buy_contract2') {
                    return '<a target="_blank" href="' . route('buyContract2.show', $object->id) . '" >' . $object->code . '</a>';
                } else if ($object->type_object == 'inland_buy_contract_new') {
                    return '<a target="_blank" href="' . route('inlandBuyContractNew.show', $object->id) . '" >' . $object->code . '</a>';
                } else if ($object->type_object == 'inland_purchase_invoice') {
                    return '<a target="_blank" href="' . route('inlandPurchaseInvoice.show', $object->id) . '" >' . $object->code . '</a>';
                } else {
                    return '<a target="_blank" href="' . route('invoice2.show', $object->id) . '" >' . $object->code . '</a>';;
                }
            })
            ->rawColumns(['code_link'])
            ->addIndexColumn()
            ->make(true);
    }
}
