<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\ProductArrivedNotifyExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\Model\Sale\Supplier;
use App\Model\Common\Province;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Company;
use App\Model\Warehouse\Warehouse;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Order\ProductArrivedNotifyDetail;
use App\Model\Order\BuyContract;
use App\Model\Order\BuyContractProduct;
use App\Model\Order\BuyRequest;
use App\Model\Order\BuyRequestProduct;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractProduct;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Model\Common\ReportTemplate;


class ProductArrivedNotifiesController extends Controller
{
    public function index(Request $request) {
        return view('orders.product_arrived_notifies.index');
    }

    public function all(Request $request) {
        return view('orders.product_arrived_notifies.all');
    }

    public function forWarehouse(Request $request) {
        return view('orders.product_arrived_notifies.warehouse_index');
    }

    public function searchData(Request $request) {
        $notifies = ProductArrivedNotify::searchByFilter($request);

        return Datatables::of($notifies)
            ->editColumn('code', function ($notify) {
                return '<a href="'.route('productArrivedNotify.show', $notify->id).'">'.$notify->code.'</a>';
            })
            ->editColumn('created_at', function ($notify) {
                return Carbon::parse($notify->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($notify) {
                return $notify->employee_create->fullname;
            })
			->editColumn('supplier', function ($notify) {
                return $notify->inland_contract ? $notify->inland_contract->code." - ".$notify->inland_contract->supplier_name : '';
            })
            ->editColumn('payed_cost', function ($notify) {
                return $notify->payed_cost ? formatCurrency($notify->payed_cost) : '';
            })
            ->addColumn('contract', function ($notify) {
                return '<a href="'.route('inlandBuyContract.show', $notify->inland_contract->id).'">'.$notify->inland_contract->code.'</a>';
            })
            ->editColumn('warehouse', function ($notify) {
                if ($notify->warehouse) {
                    return $notify->warehouse->code." - ".$notify->warehouse->name;
                }
                return '';
            })
            ->editColumn('status', function ($notify) {
                if ($notify->status == 1) {
                    return '<span class="bg-success status-span">Đã yêu cầu nhập hàng</span>';
                } else if ($notify->status == 2) {
                    return '<span class="bg-danger status-span">Đã gửi</span>';
                }
            })
            ->addColumn('action', function ($notify) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($notify->canProductImportRequest()) {
                    $result = $result.' <a href="'.route('productImportRequest.create').'?notify_id='.$notify->id.'&type=2" class="dropdown-item" title="Tạo yêu cầu nhập hàng"><i class="fa fa-angle-right"></i> Tạo yêu cầu nhập hàng</a>';
                }
                $result = $result . ' <a href="' . route('productArrivedNotify.print',
                        $notify->id) . '" title="In" class="dropdown-item"  target="_blank"><i class ="fa fa-angle-right"></i>   In</a>';
                $result .= '<a href="' . route('productArrivedNotify.export', $notify->id) . '" title="Xuất Excel" class="dropdown-item export-billcome"
                data-id="' . $notify->id . '"> Xuất Excel</a> ';

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'contract'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $contract_id = $request->contract;
        $inland_contract_id = $request->inland_contract;
        // if (empty($contract_id) && empty($inland_contract_id)) return view('not_found');
        if ($contract_id) {
            $type = ProductArrivedNotify::NUOC_NGOAI;
            $contract = BuyContract::findOrFail($contract_id);
            if (!$contract->canCreateProductArrivedNotify()) return view('not_found');
            $contract = BuyContract::getDataForProductArrived($contract_id);
        } elseif ($inland_contract_id) {
            $type = ProductArrivedNotify::TRONG_NUOC;
            $contract = InlandBuyContract::findOrFail($inland_contract_id);
            if (!$contract->canCreateProductArrivedNotify()) return view('not_found');
            $contract = InlandBuyContract::getDataForProductArrived($inland_contract_id);
        } else {
            $type = ProductArrivedNotify::TRONG_NUOC;
            $contract = [];
        }
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])->orderBy('fullname', 'ASC')->get();
        $warehouses = Warehouse::getByCompany();
        return view('orders.product_arrived_notifies.create', compact(['contract', 'suppliers', 'warehouses', 'type']));
    }

    public function store(Request $request) {
        $rule = [
            'type' => 'required|in:1,2',
            'note' => 'nullable|max:255',
            'expected_time' => 'required|date|after_or_equal:today',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            // 'products.*.arrived_qty' => 'required|numeric|min:0|max:999999999999',
            'promotions.*.product_id' => 'required',
            'promotions.*.unit_id' => 'required',
            'inland_buy_contract_id' => 'required|exists:inland_buy_contracts,id',
        ];

        if ($request->is_import_direct != 'true') {
            $rule = array_merge($rule, [
                'warehouse_id' => 'required|exists:warehouses,id',
            ]);
        }

        $translate = [
            'expected_time.required' => 'Bắt buộc phải nhập',
            'products.*.expected_time.date' => 'Không hợp lệ',
            'warehouse_id.required' => 'Bắt buộc phải nhập',
            'inland_buy_contract_id.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Không được nhập quá 255 ký tự',
            'products.*.arrived_qty.required' => 'Bắt buộc phải nhập',
            'products.*.arrived_qty.numeric' => 'Không hợp lệ',
            'products.*.arrived_qty.min' => 'Bắt buộc phải nhập',
            'products.*.arrived_qty.max' => 'Không được vượt quá 12 chữ số',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
            'products.*.expected_time.required_if' => 'Bắt buộc phải nhập',
            'products.*.expected_time.date' => 'Không hợp lệ',
            'products.*.expected_time.after_or_equal' => 'Phải nhập ngày tương lai',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        if ($request->type == ProductArrivedNotify::NUOC_NGOAI) {
            $contract_id = $request->buy_contract_id;
            $buy_contract = BuyContract::findOrFail($contract_id);
        } else if ($request->type == ProductArrivedNotify::TRONG_NUOC) {
            $contract_id = $request->inland_buy_contract_id;
            $buy_contract = InlandBuyContract::findOrFail($contract_id);
        }

        if (!$buy_contract->canCreateProductArrivedNotify()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $arrived = false;
        foreach($request->products as $p) {
            if ($p['qty_arrived'] > 0 && $p['arrived'] == 'true') $arrived = true;
        }
        if (!$arrived) {
            $json->success = false;
            $json->message = "Không có hàng về!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $notify = new ProductArrivedNotify();
            // 1 có chọn kho, 2 ship thẳng
            $notify->type = ($request->is_import_direct != 'true') ? 1 : 2;
            $notify->inland_buy_contract_id = $request->inland_buy_contract_id;
            $notify->expected_time = $request->expected_time;
            $notify->note = $request->note;
            ($request->is_import_direct != 'true') ? $notify->warehouse_id = $request->warehouse_id : $notify->warehouse_id = null;
            $notify->status = 2;
            $notify->code = randomString(16);
            $notify->save();

            $notify->generateCode();

            $result = $notify->syncDetails($request->products);
            if (!$result->success) {
                return Response::json($result);
            }
            $notify->syncPromotions($request->promotions);

            $json->success = true;
            $json->message = "Phiếu đã được gửi";

            $notifications = [];
            if ($request->is_import_direct != 'true') {
                foreach(Warehouse::getStockerIds($notify->warehouse_id) as $user) {
                    $notification = [
                        'url' => route("productArrivedNotify.show", $notify->id, false),
                        'content' => Auth::user()->fullname." đã gửi phiếu báo hàng về <b>".$notify->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => Auth::user()->id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);
            }

            $message = [
                'url' => route("productArrivedNotify.show", $notify->id, false),
                'content' => Auth::user()->fullname." đã gửi phiếu báo hàng về <b>".$notify->code."</b>",
                'sender_name' => Auth::user()->fullname,
                'sender_avatar' => Auth::user()->avatar,
                'status' => 0,
                'created_at' => Carbon::now()
            ];

            Redis::publish("thu_kho".$notify->warehouse_id, json_encode($message));

            foreach($buy_contract->requesters as $user) {
                $notification = new Notification();
                $notification->url = route("productArrivedNotify.show", $notify->id, false);
                $notification->content = "Đã có hàng về cho yêu cầu đặt hàng của bạn";
                $notification->status = 0;
                $notification->receiver_id = $user;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$user, messageFromNotification($notification));
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $notify = ProductArrivedNotify::findOrFail($id);
        if (!$notify->canView()) return view('not_found');
        $notify = ProductArrivedNotify::getDataForShow($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])->orderBy('fullname', 'ASC')->get();
        $warehouses = Warehouse::getByCompany();
        $type = ProductArrivedNotify::TRONG_NUOC;
        return view('orders.product_arrived_notifies.show', compact(['notify', 'suppliers', 'warehouses', 'type']));
    }

    public function print(Request $request, $id)
    {
        $notify = ProductArrivedNotify::getDataForShow($id);
        $result['SO_PHIEU'] = $notify->code;
        $result['SO_HOP_DONG'] = $notify->inland_buy_contract_code;
        $result['NGAY_VE'] = date('d-m-Y', strtotime($notify->expected_time));
        $result['KHO_NHAP'] = $notify->warehouse->code ."-". $notify->warehouse->name;
        $result['CHI_TIET'] = ProductArrivedNotify::getDataTable($notify);
        $template = ReportTemplate::query()->findOrFail(ReportTemplate::CHI_TIET_PHIEU_BAO_HANG_VE);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export($id, Request $request)
    {
        $notify = ProductArrivedNotify::getDataForShow($id);
        $result['SO_PHIEU'] = $notify->code;
        $result['SO_HOP_DONG'] = $notify->inland_buy_contract_code;
        $result['NGAY_VE'] = date('d-m-Y', strtotime($notify->expected_time));
        $result['KHO_NHAP'] = $notify->warehouse->code ."-". $notify->warehouse->name;
        $result['CHI_TIET'] = ProductArrivedNotify::getDataTable($notify);
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return (new ProductArrivedNotifyExport())
            ->forData($result)
            ->download('phieu_bao_hang_ve.xlsx');
    }

    public function getDataForProductImportRequest(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = ProductArrivedNotify::getDataForProductImportRequest($id);
        $json->data->type = 2;
        // if (!empty($request->type)) {
        //     if ($json->data->type != $request->type) {
        //         $json->success = false;
        //         $json->message = "Thông tin phiếu không khớp";
        //     }
        // }
        return Response::json($json);
    }

    public function getDataForProductImport(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = ProductArrivedNotify::getDataForProductImport($id);
//        $json->data->type = 2;
        return Response::json($json);
    }
}
