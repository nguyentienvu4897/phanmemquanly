<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareLimitDebt;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Product\Unit;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ProjectContractTabProduct;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractItemProduct;
use App\Model\Warehouse\BorrowSellRequest as ThisModel;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\BorrowSellRequestProductDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Product;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class BorrowSellRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.borrow_sell_requests';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');

        return view($this->view . '.index', compact(['type']));
    }

    public function forAccounting()
    {
        return view($this->view . '.forAccounting', compact([]));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('borrowSellRequest.show', $object->id) . '">' . $object->code . '</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                if ($object->employee_create) {
                    return $object->employee_create->fullname;
                }
            })
            ->editColumn('approver', function ($object) {
                if ($object->approver) {
                    return $object->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('contract', function ($object) {
                return $object->contractable->code;
            })
            ->editColumn('contract_link', function ($object) {
                return $object->contractable ? $object->contractable->link : '';
            })
            ->editColumn('customer_name', function ($object) {
                return ($object->customer_id ? $object->customer->code.' - ' : '') .$object->contractable->customer->fullname;
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) {
                    return '';
                }
                return Carbon::parse($object->approved_time)->format("d/m/Y");
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-danger status-span">Không duyệt</span>';
                } else if ($object->status == 10) {
                    return '<span class="bg-danger status-span">Chờ TP duyệt</span>';
                } else if ($object->status == 11) {
                    return '<span class="bg-danger status-span">Chờ BGD duyệt</span>';
                } else if ($object->status == 12) {
                    return '<span class="bg-danger status-span">Đang quyết toán</span>';
                } else if ($object->status == 13) {
                    return '<span class="bg-success status-span">Đã quyết toán</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('borrowSell.create') . '?borrow_sell_request_id=' . $object->id . '" class="dropdown-item" title="Tạo phiếu xuất bán hàng mượn"><i class="fa fa-angle-right"></i> Tạo phiếu xuất bán hàng mượn</a>';
                }
                if ($object->canManagerApprove()) {
                    $result = $result . ' <a href="' . route('borrowSellRequest.show', $object->id) . '" class="dropdown-item" title="TP duyệt"><i class="fa fa-angle-right"></i> TP duyệt </a>';
                }
                if ($object->canBoardOfManagerApprove()) {
                    $result = $result . ' <a href="' . route('borrowSellRequest.show', $object->id) . '" class="dropdown-item" title="BGD duyệt"><i class="fa fa-angle-right"></i> BGD duyệt </a>';
                }
                $result = $result . ' <a href="' . route('borrowSellRequest.print',
                        $object->id) . '" class="dropdown-item" title="In yêu cầu"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'contract_link'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        return view($this->view . '.create', compact([]));
    }

    public function edit(Request $request, $id)
    {
        // $object = ThisModel::findOrFail($id);
        // if (!$object->canEdit()) return view('not_found');
        // $data = ThisModel::getDataForEdit($id);
        // return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function show(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        $data = ThisModel::getDataForShow($id, $object->contractable_type);
        $contract = $data->contractable;
        if (!$contract->sale_invoice_percent && $contract->sale_invoice) {
            $contract->sale_invoice_percent = $contract->sale_invoice / $contract->cost_after_commission * 100;
        }
        $data->contract = $contract;
        $data->support_accounting = $data->contractable->support_accounting;

        return view($this->view . '.show', compact(['data', 'object']));
    }

    public function store(Request $request)
    {
        $rule = [
            'type' => 'required|in:1,2',
            'products' => 'required|array|min:1',
            'products.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255',
            'contractable_id' => 'required',
            'contractable_type' => 'required',
            'product_export_request_ids' => 'required|array|min:1',
            'product_export_request_ids.*' => 'required|exists:product_export_requests,id',
            'firm_contract_id' => 'nullable|exists:firm_contracts,id',
            'firm_tab_vat_percent' => 'nullable',
            'tabs' => 'nullable|array|min:1',
            'tabs.*.firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
            'tabs.*.products' => 'required|array|min:1',
            'tabs.*.products.*.details.*.qty' => 'required|numeric|min:0|max:999999',
        ];

        $translate =
            [
                'type.required' => 'Bắt buộc phải chọn',
                'product_export_request_ids.required' => 'Bắt buộc phải chọn',
                'product_export_request_ids.min' => 'Bắt buộc phải chọn',
                'contractable_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.details.*.qty.numeric' => 'Không hợp lệ',
                'products.*.details.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.details.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.details.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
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
            $json->message = "Tạo yêu cầu thất bại!";
            return Response::json($json);
        }

        if ($request->contractable_type == FirmContract::class) {
            $contract = FirmContract::find($request->contractable_id);
            if (!$contract->canProductExport()) {
                $json->success = false;
                $json->message = "Không thể chọn hợp đồng này!";
                return Response::json($json);
            }
        } elseif ($request->contractable_type == WrServiceContract::class) {
            $contract = WrServiceContract::find($request->contractable_id);
            if (!$contract->canProductExport()) {
                $json->success = false;
                $json->message = "Không thể chọn hợp đồng này!";
                return Response::json($json);
            }
        }

        foreach ($request->product_export_request_ids as $id) {
            $export_request = ProductExportRequest::find($id);
            if (!$export_request->can_borrow_sell) {
                $json->success = false;
                $json->message = "Có yêu cầu xuất mượn không hợp lệ!";
                return Response::json($json);
            }
        }

        $support_accounting = $contract->support_accounting;
        if (!$support_accounting) {
            return $this->responseErrors('Hợp đồng không có hỗ trợ hạch toán');
        }

        $result = $this->checkLimitOverLimitExport($request, $contract->customer_id);
        if (!$result['status']) {
            $json->success = false;
            $json->message = $result['message'];
            $json->type = 'over_limit_export_customer';
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->type = $request->type;
            $object->status = $request->status;
            $object->contractable_id = $request->contractable_id;
            $object->contractable_type = $request->contractable_type;
            $object->project_tab_id = $request->project_tab_id;
            $object->firm_contract_tab_id = $request->firm_contract_tab_id;
            $object->note = $request->note;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost_allocated = $request->vat_cost_allocated;
            $object->sum_amount_allocated = $request->sum_amount_allocated;
            $object->sum_amount_allocated_after_vat = $request->sum_amount_allocated_after_vat;
            $object->sum_amount_after_extra = $request->sum_amount_after_extra;
            $object->sum_amount_after_extra_vat = $request->sum_amount_after_extra_vat;
            $object->sum_amount_after_extra_after_vat = $request->sum_amount_after_extra_after_vat;

            $object->customer_id = $contract->customer_id;
            $object->customer_type = $contract->customer_type;
            $object->customer_name = $contract->customer_name;
            $object->customer_address = $contract->customer_address;
            $object->customer_mobile = $contract->customer_mobile;
            $object->customer_contact_name = $contract->customer_contact_name;
            $object->customer_contact_phone = $contract->customer_contact_phone;
            $object->contact_address = $contract->contact_address;
            $object->firm_tab_vat_percent = $request->firm_tab_vat_percent;


            $object->save();

            $object->generateCode();

            $object->product_export_requests()->sync($request->product_export_request_ids);

            $has_change = false;
            foreach ($request->products as $product) {
                if (!isset($product['details'])) {
                    continue;
                }
                $p = new BorrowSellRequestProduct();
                if ($object->type == ThisModel::HANG_THUONG) {
                    if ($request->contractable_type == FirmContract::class) {
                        $contract_products = FirmContractTabProduct::query()
                            ->where([
                                'firm_contract_id' => $object->contractable_id,
                                'product_id' => $product['product_id'],
                                'unit_id' =>$product['unit_id'],
                            ])
                            ->whereIn('parent_id', $request->firm_tab_ids)
                            ->get();
                        $p->objectable_type = FirmContractTabProduct::class;
                        $contract_qty = $contract_products->sum(function ($p) { return $p->quantity; });
                        $contract_product = $contract_products[0];
                    } else if ($request->contractable_type == WrServiceContract::class) {
                        $contract_product = WrServiceContractItem::where('id', $product['wr_service_contract_item_id'])->firstOrFail();
                        $p->objectable_type = WrServiceContractItem::class;
                        $contract_qty = $contract_product->qty;
                    }

                    $p->objectable_id = $contract_product->id;
                }
                $p->price = $product['price'] ?? 0;
                $p->extra_price = $product['extra_price'] ?? 0;
                $p->allocated_price = $product['allocated_price'] ?? 0;
                $p->rebate_price = $product['rebate_price'] ?? 0;
                $p->net_price = $product['net_price'] ?? 0;

                $unit = Unit::query()->find($contract_product->unit_id);
                $productData = Product::query()->find($contract_product->product_id);
                $p->parent_id = $object->id;
                $p->product_id = $contract_product->product_id;
                $p->product_name = $contract_product->product_name;
                $p->unit_id = $contract_product->unit_id;
                $p->unit_name = $unit->name;
                $p->model_id = $productData->model_id;
                $p->model_name = $productData->model->name;
                $p->brand_id = $productData->brand_id;
                $p->brand_name = $productData->brand->name;
                $p->code = $productData->code;
                $p->contract_qty = $contract_qty;
                $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
                $p->qty = 0;
                $p->approved_qty = 0;
                $p->returned_qty = 0;
                $p->save();
                $qty = 0;
                foreach ($product['details'] as $detail) {
                    if (!in_array($detail['product_export_request_id'], $request->product_export_request_ids)) {
                        DB::rollback();
                        $json->success = false;
                        $json->message = "Dữ liệu không hợp lệ";
                        return Response::json($json);
                    }
                    $request_product = ProductExportRequestDetail::where('parent_id',
                        $detail['product_export_request_id'])
                        ->where('product_id', $p->product_id)
                        ->firstOrFail();
                    $check_qty = ($request_product->base_exported_qty - $request_product->borrow_returned_qty - $request_product->getReturningQty()) / $p->unit_coefficient;
                    if (($p->unit_coefficient != 1 && floor($check_qty) < $detail['qty']) || ($p->unit_coefficient == 1 && $check_qty < $detail['qty'])) {
                        DB::rollback();
                        $json->success = false;
                        $json->message = "Số lượng không hợp lệ";
                        return Response::json($json);
                    }

                    $qty += $detail['qty'];
                    if ($detail['qty'] > 0) {
                        $has_change = true;
                    }
                    $d = new BorrowSellRequestProductDetail();
                    $d->parent_id = $p->id;
                    $d->request_id = $object->id;
                    $d->product_export_request_id = $detail['product_export_request_id'];
                    $d->product_export_request_detail_id = $request_product->id;
                    $d->unit_id = $request_product->unit_id;
                    $d->product_id = $p->product_id;
                    $d->qty = $detail['qty'];
                    $d->approved_qty = 0;
                    $d->save();
                }
                $p->qty = $qty;
                $p->save();

                if ($object->contractable->need_check_exported && $contract_qty - $contract_product->exported_qty < $qty) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = "Số lượng không hợp lệ";
                    return Response::json($json);
                }
            }

            if ($object->contractable_type == FirmContract::class && $request->tabs) {
                $object->syncTabs($request->tabs);
            }

            if (!$has_change) {
                DB::rollback();
                $json->success = false;
                $json->message = "Không có thay đổi";
                return Response::json($json);
            }
            $json->success = true;
            $json->message = "Yêu cầu của bạn đã được gửi";
            if ($request->status == 2) {
                $content = auth()->user()->fullname . " vừa tạo yêu cầu xuất bán hàng mượn: <b>" . $object->code . "</b>";
                $url = route("borrowSellRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);
            }

            if ($request->status == BorrowSellRequest::CHO_TP_DUYET) {
                $content = "Bạn có một yêu cầu xuất bán hàng cần duyệt từ " . auth()->user()->fullname;
                $url = route("borrowSellRequest.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ', $url, $content, true);
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getDataForBorrowSell(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $data = ThisModel::getDataForBorrowSell($id, $object->contractable_type);
        $data['contract'] = $data['contractable'];
        $data['contract']['link'] = $data['contractable']['link'];
        if ($object->contractable_type == FirmContract::class) {
            $data['contract']['vat_cost'] = $data['contract']['total_vat'];
            $data['contract']['payed_cost'] = $data['contract']['total_after_vat'];
        }
        foreach ($data['products'] as $key => $p) {
            $data['products'][$key]['contract_product'] = $p['objectable'];
            unset($data['products'][$key]['objectable']);
        }
        unset($data['contractable']);
        $json->data = $data;
        return Response::json($json);
    }

    public function print($id)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) {
            return view('not_found');
        }
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_XUAT_BAN_HANG_MUON)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!($object->canApprove() || $object->canManagerApprove() || $object->canBoardOfManagerApprove())) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => 'required|max:255'
        ];

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'comment.max' => 'Không được vượt quá 255 ký tự'
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        $object->comment = $request->comment;
        $object->approver_id = Auth::user()->id;
        $object->approved_time = Carbon::now();
        $object->status = 4;
        $object->save();

        $notification = new Notification();
        $notification->url = route("borrowSellRequest.show", $object->id, false);
        $notification->content = Auth::user()->fullname . ' vừa từ chối yêu cầu xuất bán hàng mượn: <b>' . $object->code . '</b>';
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function getDataForReturn(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->canReturn()) {
            $json->success = false;
            $json->message = 'Không thể trả hàng cho yêu cầu này!';
            return Response::json($json);
        }
        $json->data = ThisModel::getDataForReturn($id);
        return Response::json($json);
    }

    public function managerApprove($id)
    {
        $json = new stdClass();
        $json->success = true;
        try {
            $object = BorrowSellRequest::query()->where('id', $id)->first();
            $object->status = 2;
            $object->save();
            $json->message = "Phiếu đã được duyệt thành công";
            return Response::json($json);

        } catch (\Exception $e) {
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }

    }

    public function switchBoardOfManager($id)
    {
        $json = new stdClass();
        $json->success = true;
        try {
            $object = BorrowSellRequest::query()->where('id', $id)->first();
            $object->status = BorrowSellRequest::CHO_BGD_DUYET;
            $object->save();
            $content = "Bạn có một yêu cầu xuất bán hàng mượn cần duyệt từ " . $object->employee_create->fullname;
            $url = route("borrowSellRequest.show", $id, false);
            NotificationHelper::sendNotifyWithPermission('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ', $url, $content);
            $json->message = "Chuyển BGD duyệt thành công!";
            return Response::json($json);
        } catch (\Exception $e) {
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }

    }

    public function checkLimitOverLimitExport($request, $customer_id)
    {
        $status = true;
        $message = '';
        $type = '';
        if ($request->check_over_limit_export == 'true') {
            // check theo hạn mức công nợ khách hàng theo nhân viên
            $export_debt_customer = $this->getDebtCustomerByEmployee($customer_id);
            $customer = Customer::query()->where('id', $customer_id)->first();
            $company_id = auth()->user()->info->company_id;
            $declare_limit_debt = DeclareLimitDebt::query()->where('customer_id', $customer->id)->where('company_id', $company_id)->first();
            $export_debt_current_customer = $export_debt_customer + $request->sum_amount_after_extra_after_vat;
            if ($declare_limit_debt && $declare_limit_debt->limit_export_debt && $export_debt_current_customer > $declare_limit_debt->limit_export_debt) {
                $status = false;
                $message = "Yêu cầu vượt hạn mức công nợ xuất hàng cho khách hàng (". number_format($declare_limit_debt->limit_export_debt) ." VNĐ), cần gửi trưởng phòng phê duyệt!";
                $type = 'over_limit_export_customer';
            }

            // $export_debt_employee = $this->getDebtEmployee(auth()->user()->id);
            // $export_debt_current_employee = $export_debt_employee + $request->sum_amount_after_extra_after_vat;
            // if (auth()->user()->limit_export_debt) {
            //     if ($export_debt_current_employee > auth()->user()->limit_export_debt) {
            //         $status = false;
            //         $message = "Yêu cầu vượt hạn mức công nợ xuất hàng của nhân viên (". auth()->user()->limit_export_debt ." VNĐ), cần gửi trưởng phòng phê duyệt!";
            //         $type = 'over_limit_export_employee';
            //     }
            // } else {
            //     $company = auth()->user()->info->company;
            //     if ($company->limit_export_debt_employee && $export_debt_current_employee > $company->limit_export_debt_employee) {
            //         $status = false;
            //         $message = "Yêu cầu vượt hạn mức công nợ xuất hàng của nhân viên (". $company->limit_export_debt_employee ." VNĐ), cần gửi trưởng phòng phê duyệt!";
            //         $type = 'over_limit_export_employee';
            //     }
            // }
        }
        return [
            'status' => $status,
            'message' => $message,
            'type' => $type
        ];
    }

    public function getDebtCustomerByEmployee($customer_id)
    {
        $result = 0;
        $accounts = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_detail = AccountDetail::query()->select([
            DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt'),
            DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has'),
        ])
            ->whereHasMorph('contractable', [
                FirmContract::class,
                OpeningContract::class,
                WrServiceContract::class
            ], function ($sql) {
                $sql->where('created_by', auth()->user()->id);
            })->where('customer_id', $customer_id)->whereIn('account_id', $accounts)->first();

        return $result + $account_detail->total_debt - $account_detail->total_has;
    }

    public function getDebtEmployee($employee_id)
    {
        $result = 0;
        $accounts = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_detail = AccountDetail::query()->select([
            DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as total_debt'),
            DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as total_has'),
        ])->whereHasMorph('contractable', [
            FirmContract::class,
            OpeningContract::class,
            WrServiceContract::class
        ], function ($sql) use ($employee_id) {
            $sql->where('created_by', $employee_id);
        })->whereIn('account_id', $accounts)->first();

        return $result + $account_detail->total_debt - $account_detail->total_has;
    }

}
