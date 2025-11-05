<?php

namespace App\Http\Controllers\Order;

use App\ExcelExports\FirmWarrantyExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;

use Illuminate\Http\Request;
use Auth;
use App\Product;
use Illuminate\Support\Facades\Validator;
use DB;
use \Carbon\Carbon;
use App\Model\Order\FirmWarrantyRequests\FirmWarrantyRequest;
use App\Model\Order\FirmWarrantys\FirmWarranty;
use App\Model\Order\FirmWarrantys\FirmWarranty as ThisModel;
use App\Model\Order\FirmWarrantys\FirmWarrantyProduct;
use App\Model\Order\FirmWarrantys\FirmWarrantyProductCost;
use App\Model\Order\FirmWarrantys\FirmWarrantyProductItem;
use App\Model\Product\Manufacture;
use App\Model\Product\ManufactureConfigEmployee;
use Yajra\DataTables\DataTables;

class FirmWarrantyController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.firm_warrantys';

    public function index(Request $request) {
        $type = $request->get('type', 'index');
        return view($this->view.'.index', compact('type'));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('firmWarranty.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                if (!$object->approver) return '';
                return "<div class='product-name text-info'>".$object->approver->fullname."</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>".($object->approver->email ?? '').
                        "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>".($object->approver->info->telephone ?? '')
                    ."</div></div>";
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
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
            ->addColumn('department', function ($object) {
                return $object->employee_create->info->department->name;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="'.route('firmWarranty.print', $object->id).'" title="In" class="dropdown-item" target="_blank"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. ' <a href="'.route('firmWarranty.printEn', $object->id).'" title="In" class="dropdown-item" target="_blank"><i class="fa fa-angle-right"></i> In NCC - TA</a>';
                $result = $result. ' <a href="'.route('firmWarranty.export', $object->id).'" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('firmWarranty.edit', $object->id).'"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result. ' <a href="' . route('firmWarranty.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('firmWarrantyConfirm.create').'?firm_warranty_id='.$object->id.'"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Lập phiếu xác nhận bảo hành</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })

            ->rawColumns(['code', 'status', 'action', 'approver'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        return view($this->view.'.create');
    }



    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'status' => 'required|numeric',
            'approver_request_id' => 'required|exists:employees,id',
            'brand_id' => 'required|exists:brands,id',
            'manufacture_id' => 'required',
            'supplier_id' => 'required',
            'firm_warranty_request_id' => 'required|exists:firm_warranty_requests,id',
            'note' => 'nullable|max:255',
            'content' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.content' => 'required',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.customer_id' => 'required_if:products.*.in_stock,0',
            'products.*.contractable_id' => 'required_unless:products.*.customer_id,null',
            'products.*.currency_id' => 'required_unless:products.*.english_name,null',
            'products.*.items' => 'nullable|array',
            'products.*.items.*.product_id' => 'required|exists:products,id',
            'products.*.items.*.qty' => 'required|numeric|min:1',
            'products.*.costs' => 'nullable|array',
            'products.*.costs.*.amount' => 'required|numeric',
            'products.*.costs.*.amount_foreign' => 'required_unless:products.*.english_name,null|numeric|min:1',
            'products.*.costs.*.cost_name' => 'required',
            'products.*.costs.*.english_name' => 'required_unless:products.*.english_name,null'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }
        $isset_products = [];
        foreach ($request->products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $key = $p['product_id'].'-'.$p['serial'];
            if (in_array($key, $isset_products)) {
                return $this->responseErrors("Hàng ".$product->name." có serial trùng nhau!");
            } else {
                array_push($isset_products, $key);
            }
            if ($product->brand_id != $request->brand_id) {
                return $this->responseErrors("Hàng ".$product->name." có thương hiệu không khớp!");
            }
        }

        DB::beginTransaction();

        try {
            $object = new ThisModel();
            $object->approver_request_id = $request->approver_request_id;
            $object->brand_id = $request->brand_id;
            $object->manufacture_id = $request->manufacture_id;
            $object->supplier_id = $request->supplier_id;
            $object->firm_warranty_request_id = $request->firm_warranty_request_id;
            $firm_warranty_request = FirmWarrantyRequest::find($request->firm_warranty_request_id);
            $object->firm_warranty_request_code = $firm_warranty_request->code;
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->content = $request->content;
            $object->note = $request->note;
            $object->save();
            $object->manufacture_name = $object->manufacture->name;
            $object->brand_name = $object->brand->name;
            $object->supplier_name = $object->supplier->fullname;
            $object->supplier_code = $object->supplier->code;
            $object->save();

            $object->generateCode();

            $object->syncProducts($request->products);
            $employee_create = $object->employee_create->info->fullname;

            $firm_warranty_request->approver_id = $object->approver_request_id;
            if ($object->status == FirmWarranty::DANG_TAO) {
                $firm_warranty_request->status = FirmWarrantyRequest::DANG_GUI_NCC;
            }

            if ($object->status == FirmWarranty::DA_GUI_NCC) {
                $firm_warranty_request->approved_time = Carbon::now();
                $firm_warranty_request->status = FirmWarrantyRequest::DA_GUI_NCC;

                $content = "Thư yêu cầu nhà cung cấp bảo hành cần duyệt từ " . $employee_create;
                $url = route("firmWarranty.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Lập phiếu xác nhận bảo hành', $url, $content);
            }

            $firm_warranty_request->save();


            DB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo yêu cầu thất bại');
        }
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric',
            'approver_request_id' => 'required|exists:employees,id',
            'brand_id' => 'required|exists:brands,id',
            'manufacture_id' => 'required',
            'supplier_id' => 'required',
            'firm_warranty_request_id' => 'required|exists:firm_warranty_requests,id',
            'note' => 'nullable|max:255',
            'content' => 'required',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.content' => 'required',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.customer_id' => 'required_if:products.*.in_stock,0',
            'products.*.contractable_id' => 'required_unless:products.*.customer_id,null',
            'products.*.currency_id' => 'required_unless:products.*.english_name,null',
            'products.*.items' => 'nullable|array',
            'products.*.items.*.product_id' => 'required|exists:products,id',
            'products.*.items.*.qty' => 'required|numeric|min:1',
            'products.*.costs' => 'nullable|array',
            'products.*.costs.*.amount' => 'required|numeric',
            'products.*.costs.*.amount_foreign' => 'required_unless:products.*.english_name,null|numeric',
            'products.*.costs.*.cost_name' => 'required',
            'products.*.costs.*.english_name' => 'required_unless:products.*.english_name,null'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }
        $isset_products = [];
        foreach ($request->products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $key = $p['product_id'].'-'.$p['serial'];
            if (in_array($key, $isset_products)) {
                return $this->responseErrors("Hàng ".$product->name." có serial trùng nhau!");
            } else {
                array_push($isset_products, $key);
            }
            if ($product->brand_id != $request->brand_id) {
                return $this->responseErrors("Hàng ".$product->name." có thương hiệu không khớp!");
            }
        }

        DB::beginTransaction();

        try {
            $object->approver_request_id = $request->approver_request_id;
            $object->brand_id = $request->brand_id;
            $object->manufacture_id = $request->manufacture_id;
            $object->supplier_id = $request->supplier_id;
            $object->firm_warranty_request_id = $request->firm_warranty_request_id;
            $firm_warranty_request = FirmWarrantyRequest::find($request->firm_warranty_request_id);
            $object->firm_warranty_request_code = $firm_warranty_request->code;
            $object->status = $request->status;
            $object->content = $request->content;
            $object->note = $request->note;
            $object->save();
            $object->manufacture_name = $object->manufacture->name;
            $object->brand_name = $object->brand->name;
            $object->supplier_name = $object->supplier->fullname;
            $object->supplier_code = $object->supplier->code;
            $object->save();
            $object->syncProducts($request->products);
            $employee_create = $object->employee_create->info->fullname;

            if ($object->status == FirmWarranty::DANG_TAO) {
                $firm_warranty_request->status = FirmWarrantyRequest::DANG_GUI_NCC;
            }

            if ($object->status == FirmWarranty::DA_GUI_NCC) {
                $firm_warranty_request->approved_time = Carbon::now();
                $firm_warranty_request->status = FirmWarrantyRequest::DA_GUI_NCC;

                $content = "Thư yêu cầu nhà cung cấp bảo hành cần duyệt từ " . $employee_create;
                $url = route("firmWarranty.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Lập phiếu xác nhận bảo hành', $url, $content);
            }

            $firm_warranty_request->save();


            DB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo yêu cầu thất bại');
        }
    }

    public function approve(Request $request, $id) {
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
            foreach($request->products as $key => $product) {
                if ($product['sum_qty'] > 0) {
                    $rule = array_merge($rule, [
                        'products.'.$key.'.type_order_request' => 'required',
                        'products.'.$key.'.notification_orderable_id' => 'required_if:products.'.$key.'.type_order_request,1,2,3',
                        'products.'.$key.'.stock_entry_flowable_id' => 'required_if:products.'.$key.'.type_order_request,5',
                        'products.'.$key.'.stock_entry_flowable_type' => 'required_if:products.'.$key.'.type_order_request,5',
                    ]);
                }
            }

        }

        foreach($request->products as $key => $product) {
            if (isset($product['details'])){
                foreach($product['details'] as $key2 => $detail) {
                    if ($detail['request_qty'] != $detail['qty']) {
                        $rule['products.'.$key.'.details.'.$key2.'.comment'] = 'required';
                    }
                }
            }

        }
        $message = 'Thao tác thất bại';
        // check hàng hóa không cùng hãng sản xuất và chưa được chuyển duyệt
        $translate = [];
        if ($request->status == firmWarranty::DA_DUYET) {
            foreach ($request->products as $key => $p) {
                if ($p['sum_qty'] > 0) {
                    $product = Product::query()->findOrFail($p['product_id']);
                    if ($object->manufacture_id != $product->manufacture_id) {
                        $message = 'Có hàng hóa không thuộc cùng hãng sản xuất đề nghị chuyển người nhận đơn!';
                        $rule['products.'.$key.'.type_order_request'] = 'required|in:4,6';
                        $translate['products.*.type_order_request.in'] = 'Cần chuyển người nhận đơn';
                    } else {
                        $message = 'Thất bại!';
                        $rule['products.'.$key.'.type_order_request'] = 'required|in:1,2,3,5,6';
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
            if ($request->status == firmWarranty::DA_DUYET) {
                $object->approved_time = Carbon::now();
            }
            $object->save();

            $service = new firmWarrantyRequestService();

            if ($request->status == firmWarranty::DA_DUYET) {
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
                    if (in_array($product->type_order_request, [1,2,3])) {
                         // check luong het han
                        $notification_orderable = $product->notification_orderable;
                        if ($notification_orderable->is_closed) {
                            $name_notification_orderable = $notification_orderable->employee_create->info->fullname. '-' .$notification_orderable->brand->name  .'-'.  ($notification_orderable->manufacture ? $notification_orderable->manufacture->name : '')  .'-'.  Carbon::parse($notification_orderable->expired_date)->format('d/m/Y');
                            $name_stream = $product->type_order_request == 2 ? 'nước ngoài' : ($product->type_order_request == 1 ? 'trong nước tự do' : 'trong nước hãng');
                            return $this->responseErrors('Luồng đặt hàng '.$name_stream.' đã hết hạn!'. "<b>".$name_notification_orderable."</b>");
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
                        $manufacture = Manufacture::query()->where('id', $product->manufacture_id)->firstOrFail();
                        $manufactureConfigEmployee = ManufactureConfigEmployee::query()->where([
                            'manufacture_id' => $manufacture->id,
                            'company_id' => $object->send_company_id])->first();
                        if (!$manufactureConfigEmployee->deputy_id) {
                            return $this->responseErrors('Hãng sản xuất '."<b>".$manufacture->name."</b>".' chưa cài đặt người mua hàng!');
                        }
                        if (!isset($switch_approves[$product->manufacture_id])) {
                            $switch_approves[$product->manufacture_id] = [$product];
                        } else {
                            $switch_approves[$product->manufacture_id][] = $product;
                        }
                    } else if ($product->type_order_request == 5) { // nhập tồn kho
                        if (in_array($product->stock_entry_flowable_type, [PurchaseInvoice::class, BuyContract2::class, Invoice2::class])) {
                            $key = $product->stock_entry_flowable_id.'-'.$product->stock_entry_flowable_type;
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

                // nhập tồn kho nước ngoài
                $service->stockEntryForeign($object, $foreign_stock_entry_orders);

                // chuyển duyệt đơn - tạo ra yc đặt hàng mới
                $service->switchApprove($object, $switch_approves);

            }

            $url = route("firmWarranty.show", $object->id, false);
            if ($object->status == firmWarranty::DA_DUYET) {
                $content =  Auth::user()->fullname." đã duyệt yêu cầu đặt hàng <b>$object->code</b>";
            } else {
                $content = Auth::user()->fullname." không duyệt yêu cầu đặt hàng <b>$object->code</b>";
            }
            NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            DB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function delete($id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canDelete()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        FirmWarrantyProduct::where('firm_warranty_id', $object->id)->delete();
        FirmWarrantyProductItem::where('firm_warranty_id', $object->id)->delete();
        FirmWarrantyProductCost::where('firm_warranty_id', $object->id)->delete();
        $firm_warranty_request = FirmWarrantyRequest::findOrFail($object->firm_warranty_request_id);
        $firm_warranty_request->approver_id = null;
        $firm_warranty_request->save();

        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('firmWarranty.index')->with($message);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::THU_YEU_CAU_NHA_CUNG_CAP_BAO_HANH)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function printEn(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::THU_YEU_CAU_NHA_CUNG_CAP_BAO_HANH_TA)->firstOrFail();
        $template = fillReport($template->template, $object->print_data_en);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $data = $object->print_data;

        return (new FirmWarrantyExcel())
            ->forData($data)
            ->download('thu_yeu_cau_nha_cung_cap_bao_hanh.xlsx');
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_THU_YEU_CAU_NHA_CUNG_CAP_BAO_HANH)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách thư yêu cầu nhà cung cấp bảo hành';
        $result['COLSPAN'] = 9;
        $result['WIDTH'] = 1130;

        return (new FirmWarrantyExcel())
            ->forData($result)
            ->download('danh_sach_thu_yeu_cau_nha_cung_cap_bao_hanh.xlsx');
    }

    public function getForFirmWarrantyConfirm ($id) {
        $object = ThisModel::query()->find($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = ThisModel::getForFirmWarrantyConfirm($id);

        return $this->responseSuccess($data);

    }



}
