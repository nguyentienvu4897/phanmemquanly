<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\RuleContract;
use App\Model\Warehouse\ActivityHasDeliveryTrip;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSell as ThisModel;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\BorrowSellProductDetail;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\BorrowSellRequestProductDetail;
use App\Model\Warehouse\DeliveryTrip;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Services\Sale\Firm\Contract\FirmContractBorrowSellService;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class BorrowSellsController extends Controller
{
    protected $view = 'warehouse.borrow_sells';

    public function index(Request $request) {
        $_type = $request->get('_type', 'index');

        return view($this->view.'.index', compact(['_type']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('borrowSell.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('parent', function ($object) {
                return '<a href="'.route('borrowSellRequest.show', $object->parent->id).'">'.$object->parent->code.'</a>';
            })
            ->editColumn('customer', function ($object) {
                $customer = $object->contractable->customer;
                return $customer ? ($customer->code. ' - '. $customer->fullname) : '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('requester', function ($object) {
                return $object->parent->employee_create->fullname;
            })
            ->editColumn('contract', function ($object) {
                return $object->contractable->link;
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
                // $result = $result.' <a href="'.route('borrowSell.print', $object->id).'" class="dropdown-item" title="In"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'parent', 'contract'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function edit(Request $request, $id) {
        // $object = ThisModel::findOrFail($id);
        // if (!$object->canEdit()) return view('not_found');
        // $data = ThisModel::getDataForEdit($id);
        // return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id, $object->contractable_type);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'borrow_sell_request_id' => 'required|exists:borrow_sell_requests,id',
            'products' => 'required|array|min:1',
            'products.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255',
        ];

        $translate =
            [
                'borrow_sell_request_id.required' => 'Bắt buộc phải chọn',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $parent = BorrowSellRequest::find($request->borrow_sell_request_id);
        if (!$parent->canApprove()) {
            $json->success = false;
            $json->message = "Không thể duyệt yêu cầu này!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->borrow_sell_request_id = $parent->id;
            $object->type = $parent->type;
            $object->status = 1;
            $object->contractable_id = $parent->contractable_id;
            $object->contractable_type = $parent->contractable_type;
            $object->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $object->note = $request->note;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost_allocated = $request->vat_cost_allocated;
            $object->sum_amount_allocated = $request->sum_amount_allocated;
            $object->sum_amount_allocated_after_vat = $request->sum_amount_allocated_after_vat;
            $object->sum_amount_after_extra = $request->sum_amount_after_extra;
            $object->sum_amount_after_extra_vat = $request->sum_amount_after_extra_vat;
            $object->sum_amount_after_extra_after_vat = $request->sum_amount_after_extra_after_vat;
            $object->bear_the_shipping = $request->bear_the_shipping;
            $object->save();

            $object->generateCode();

            $has_change = false;
            foreach ($request->products as $product) {
                if (!isset($product['details'])) continue;
                if ($object->type == ThisModel::HANG_THUONG) {
                    $request_product = BorrowSellRequestProduct::where('parent_id', $parent->id)
                        ->where('objectable_id', $product['objectable_id'])
                        ->where('objectable_type', $product['objectable_type'])
                        ->firstOrFail();
                    $contract_product = $request_product->objectable;
                }

                $p = new BorrowSellProduct();
                $p->parent_id = $object->id;
                $p->objectable_id = $request_product->objectable_id;
                $p->objectable_type = $request_product->objectable_type;
                $p->contract_promotion_id = $request_product->contract_promotion_id;
                $p->product_id = $request_product->product_id;
                $p->product_name = $request_product->product_name;
                $p->unit_id = $request_product->unit_id;
                $p->unit_name = $request_product->unit_name;
                $p->model_id = $request_product->model_id;
                $p->model_name = $request_product->model_name;
                $p->brand_id = $request_product->brand_id;
                $p->brand_name = $request_product->brand_name;
                $p->code = $request_product->code;
                $p->contract_qty = $request_product->contract_qty;
                $p->price = $request_product->price;
                $p->extra_price = $request_product->extra_price;
                $p->allocated_price = $request_product->allocated_price;
                $p->unit_coefficient = $request_product->unit_coefficient;
                $p->rebate_price = $request_product->rebate_price;
                $p->qty = 0;
                $p->export_price = 0;
                $p->save();
                $qty = 0;
                $total_export_price = 0;
                foreach ($product['details'] as $detail) {
                    $request_detail = BorrowSellRequestProductDetail::where('parent_id', $request_product->id)
                        ->where('product_export_request_detail_id', $detail['product_export_request_detail_id'])
                        ->firstOrFail();
                    $borrow_detail = $request_detail->product_export_request_detail;
                    $check_qty = ($borrow_detail->base_exported_qty - $borrow_detail->borrow_returned_qty - $borrow_detail->getReturningQty(null, $parent->id, null)) / $p->unit_coefficient;
                    if (($p->unit_coefficient != 1 && floor($check_qty) < $detail['qty']) || ($p->unit_coefficient == 1 && $check_qty < $detail['qty'])) {
                        DB::rollback();
                        $json->success = false;
                        $json->message = "Số lượng không hợp lệ";
                        return Response::json($json);
                    }

                    $qty += $detail['qty'];
                    $total_export_price += $detail['qty'] * $p->unit_coefficient * $borrow_detail->export_price;
                    if ($detail['qty'] > 0) $has_change = true;
                    $d = new BorrowSellProductDetail();
                    $d->parent_id = $p->id;
                    $d->product_export_request_id = $request_detail->product_export_request_id;
                    $d->product_export_request_detail_id = $request_detail->product_export_request_detail_id;
                    $d->unit_id = $request_detail->unit_id;
                    $d->product_id = $p->product_id;
                    $d->qty = $detail['qty'];
                    $d->save();
                }
                $p->qty = $qty;
                $p->export_price = $qty ? $total_export_price / $qty : 0;
                $p->save();

                $request_product->export_price = $p->export_price;
                $request_product->save();

                $contract_qty = $contract_product->quantity ?: $contract_product->qty;
                if ($object->contractable->need_check_exported && $contract_qty - $contract_product->exported_qty < $qty) {
                    DB::rollback();
                    $json->success = false;
                    $json->message = "Số lượng không hợp lệ";
                    return Response::json($json);
                }
            }

            if (!$has_change) {
                DB::rollback();
                $json->success = false;
                $json->message = "Không có thay đổi";
                return Response::json($json);
            }

            if ($object->contractable_type == FirmContract::class && $request->tabs) {
                $object->syncTabs($request->tabs);
            }

            $object->updateWarehouse();
            if ($object->status == 1) {
                // hạch toán lại chuyên xe vận chuyển
                $object->accountingDeliveryTrip();
                // lưu thông tin hạch toán cho hợp đồng nguyên tắc
                $contract = $object->contractable;
                $contractable_id = $object->contractable_id;
                $contractable_type = $object->contractable_type;
                if ($contractable_type === FirmContract::class) {
                    $firmContractBorrowSellService = new FirmContractBorrowSellService();
                    list($status, $data) = $firmContractBorrowSellService->getDataBorrowSellAccounting($object);
                    // nếu là PLBS của hd hãng thì lưu hạch toán về hợp đồng gốc
                    if ($contract->type == FirmContract::PL_BO_SUNG || $contract->type == FirmContract::HDDA_PLBS) {
                        $contractable_id = $contract->parent_contract_id;
                        $contract = $contract->parent_contract;
                    }
                } else {
                    if ($contract->type == WrServiceContract::PL_BO_SUNG) {
                        $contractable_id = $contract->parent_id;
                        $contract = $contract->parent;
                    }
                    list($status, $data) = $object->getDataCreateDept();
                }

                if (!$status) {
                    $json->success = false;
                    $json->message = $data;
                    return Response::json($json);
                }
                // lưu công nợ xuất hàng
                list($status, $message) = AccountDetail::saveAccountDetail($data, $object->id, BorrowSell::class, $contractable_id, $contractable_type);
                if (!$status) {
                    $json->success = false;
                    $json->message = $message;
                    return Response::json($json);
                }
            }

            $contract->updateHandoverDate();

            $json->success = true;
            $json->message = "Thao tác thành công";

            $parent->approve();

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::XUAT_BAN_HANG_MUON)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }
}
