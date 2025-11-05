<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupplierBank;
use App\Model\Common\Province;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Company;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\InlandOrderRequestProductBuyerGroup;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractProduct;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\InlandBuyContractExcel;
use App\Http\Traits\ResponseTrait;
use App\Model\Order\InlandBuyContractProductDetail;
use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandOrderRequestProductBuyer;
use App\Model\Order\InlandOrderRequestProductDetail;

class InlandBuyContractsController extends Controller
{
    use ResponseTrait;
    public function index(Request $request) {
        $approvers = InlandBuyContract::leftJoin('employees', 'employees.id', '=', 'inland_buy_contracts.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        $_type = $request->type ?: 'index';
        return view('orders.inland_buy_contracts.index', compact(['approvers', 'suppliers', '_type']));
    }

    public function forApprover(Request $request) {
        $created_by = InlandBuyContract::leftJoin('employees', 'employees.id', '=', 'inland_buy_contracts.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        return view('orders.inland_buy_contracts.approver_index', compact(['created_by', 'suppliers']));
    }

    public function searchData(Request $request) {
        $objects = InlandBuyContract::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a target="_blank" href="'.route('inlandBuyContract.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('supplier_name', function ($object) {
                return object_get($object, 'supplier.code') . '-' . $object->supplier_name;
            })
            ->editColumn('payed_cost', function ($object) {
                return formatCurrency($object->payed_cost);
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->date)->format("d/m/Y");
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandBuyContract.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa hợp đồng</a>';
                }
                $result = $result. ' <a href="' . route('inlandBuyContract.print', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In hợp đồng</a>';
                $result = $result. ' <a href="' . route('inlandBuyContract.printExtraContent', $object->id) . '" title="In phụ lục" class="dropdown-item"><i class="fa fa-angle-right"></i> In phụ lục</a>';
                if ($object->canCreateProductArrivedNotify()) {
                    $result = $result. ' <a href="'.route('productArrivedNotify.create').'?inland_contract='.$object->id.'" class="dropdown-item" title="Tạo phiếu báo hàng về"><i class="fa fa-angle-right"></i> Tạo phiếu báo hàng về</a>';
                }
                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('inlandBuyContract.show', $object->id).'" class="dropdown-item" title="Duyệt hợp đồng"><i class="fa fa-angle-right"></i> Duyệt hợp đồng</a>';
                }
                if ($object->canCancel()) {
                    $result = $result. ' <a href="'.route('inlandBuyContract.cancel', [$object->id]) . '" class="dropdown-item cancel" title="Hủy"><i class="fa fa-angle-right"></i> Hủy</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'supplier_name', 'created_by', 'approver', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        return view('orders.inland_buy_contracts.create', compact(['provinces', 'accounts', 'suppliers']));
    }

    public function store(Request $request) {
        $rule = [
            'buyer_groups' => 'required|array|min:1',
            'buyer_groups.*' => 'required|exists:inland_order_request_product_buyer_groups,id',
            'approver_id' => 'required|exists:employees,id',
            'approver_role_id' => 'required|exists:roles,id',
            'contract_type' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'supplier_type' => 'required',
            'status' => 'required|in:2,3',
            'account_number' => 'nullable|max:255',
            'account_name' => 'nullable|max:255',
            'bank_name' => 'nullable|max:255',
            'bank_province_id' => 'nullable|exists:provinces,id',
            'bank_branch' => 'nullable|max:255',
            'payments' => 'required|array|min:1',
            'products' => 'required|array|min:1',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.buyer_group_id' => 'required|exists:inland_order_request_product_buyer_groups,id',
            'products.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'company_account_id' => 'required|exists:company_accounts,id',
            'total_cost' => 'required|numeric|min:0|max:999999999999',
            'vat_percent' => 'nullable|numeric|min:0|max:99',
            'vat_cost' => 'nullable|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'signer_id' => 'required|exists:employees,id',
            'code' => 'required|unique:inland_buy_contracts,code',
            'date' => 'required|date_format:Y-m-d',
            'supplier_id' => 'required|exists:customers,id',
            'promotions' => 'nullable|array|min:0',
            'promotions.*.unit_id' => 'required|exists:units,id',
            'promotions.*.qty' => 'required|numeric|min:1|max:99999999',
            'promotions.*.price' => 'required|numeric|min:0|max:999999999999',
            'promotions.*.price_after_discount' => 'required|max:999999999999|min:0|numeric',

            'costs' => 'nullable|array|min:0',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.root_value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.value' => 'nullable|numeric|max:999999999999|min:0',

            'deliveries' => 'required|array|min:1',
			'deliveries.*.address' => 'required|max:255',
			'deliveries.*.time' => 'required|after_or_equal:today|date',

            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.note' => 'nullable|max:255',
            'payments.*.method' => 'required',
            'payments.*.payment_time' => 'required|max:255',
        ];

        if ($request->supplier_type == Supplier::TO_CHUC || $request->supplier_type == Supplier::NUOC_NGOAI) {
            $rule = array_merge($rule, [
                'deputy_id' => [
                    'required',
                    'exists:supplier_deputies,id'
                ],
                'deputy_name' => 'required',
                'deputy_role' => 'required',
            ]);
        }

        if ($request->supplier_type == Supplier::NUOC_NGOAI) {
            $rule = array_merge($rule, [
                'supplier_bank_id' => 'required|exists:supplier_banks,id'
            ]);
        }

        $translate = [
            'buyer_groups.required' => 'Bắt buộc phải chọn',
            'buyer_groups.min' => 'Bắt buộc phải chọn',
            'supplier_id.required' => 'Bắt buộc phải chọn',
            'approver_role_id.required' => 'Bắt buộc phải nhập',
            'approver_id.required' => 'Bắt buộc phải nhập',
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải chọn',
            'deputy_id.required' => 'Bắt buộc phải nhập',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'payments.required' => 'Không hợp lệ',
            'payments.*.amount.required' => 'Bắt buộc nhập',
            'payments.*.amount.numeric' => 'Không hợp lệ',
            'payments.*.amount.min' => 'Không hợp lệ',
            'payments.*.amount.max' => 'Không hợp lệ',
            'payments.*.percent.required' => 'Bắt buộc nhập',
            'payments.*.percent.numeric' => 'Không hợp lệ',
            'payments.*.percent.min' => 'Không hợp lệ',
            'payments.*.percent.max' => 'Không hợp lệ',
            'supplier_bank_id.required' => 'Bắt buộc phải nhập',
            'company_account_id.required' => 'Bắt buộc phải chọn',
            'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.min' => 'Không được nhập số âm',
        ];
        $input = $request->all();
        $input['code'] = $request->code ? 'HDMN-STT-' . $request->code : $request->code;
        $validate = Validator::make(
            $input,
            $rule,
            $translate
        );
        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo hợp đồng thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $supplier = Supplier::findOrFail($request->supplier_id);

            $role = Role::find($request->approver_role_id);
            $company = Auth::user()->info->company;
            $contract = new InlandBuyContract();

            $contract->supplier_id = $request->supplier_id;
            $contract->supplier_type = $supplier->type;
            $contract->supplier_name = $supplier->fullname;
            $contract->supplier_address = $contract->supplier_type == Supplier::NUOC_NGOAI ? $supplier->address_text : $supplier->address;
            $contract->supplier_mobile = $supplier->mobile;
            $contract->supplier_fax = $supplier->fax;
            $contract->supplier_tax_code = $supplier->tax_code;
            $contract->deputy_id = $request->deputy_id;
            $contract->deputy_name = $request->deputy_name;
            $contract->deputy_role = $request->deputy_role;
            $contract->approver_id = $request->approver_id;
            $contract->approver_role_id = $request->approver_role_id;
            $contract->approver_role = $role->display_name;
            $contract->total_cost = $request->total_cost;
            $contract->total_sum_qty = $request->total_sum_qty;
            $contract->total_sum_vat = $request->total_sum_vat;
            $contract->total_sum_promotion_qty = $request->total_sum_promotion_qty;
            $contract->total_amount_vat_promotion = $request->total_amount_vat_promotion;
            $contract->total_root_value_cost = $request->total_root_value_cost;
            $contract->total_discount_value_cost = $request->total_discount_value_cost;
            $contract->total_amount_vat_cost = $request->total_amount_vat_cost;
            $contract->total_after_value_vat_cost = $request->total_after_value_vat_cost;
            $contract->vat_percent = $request->vat_percent ?: 0;
            $contract->vat_cost = $request->vat_cost ?: 0;
            $contract->payed_cost = $request->payed_cost;
            $contract->status = $request->status;
            $contract->contract_type = $request->contract_type;
            $contract->template = $request->template;
            $contract->signer_id = $request->signer_id;
            $contract->signer_role_id = $request->signer_role_id;
            $contract->note = $request->note;
            $contract->date = $request->date;
            $contract->code = 'HDMN-STT-' . $request->code;

            if ($contract->supplier_type == Supplier::NUOC_NGOAI) {
                $bank = SupplierBank::where('supplier_id', $contract->supplier_id)
                ->where('id', $request->supplier_bank_id)
                ->firstOrFail();
                $contract->supplier_bank_id = $request->supplier_bank_id;
                $contract->account_number = $bank->account_number;
                $contract->account_name = $bank->account_name;
                $contract->bank_name = $bank->bank_name;
                $contract->swift_code = $bank->swift_code;
                $contract->bic_code = $bank->bic_code;
                $contract->iban = $bank->iban;
                $contract->bank_address = $bank->address;
            } else {
                $contract->account_number = $request->account_number;
                $contract->account_name = $request->account_name;
                $contract->bank_name = $request->bank_name;
                $contract->bank_province_id = $request->bank_province_id;
                $contract->bank_branch = $request->bank_branch;
            }

            $company_account = CompanyAccount::findOrFail($request->company_account_id);
            $contract->company_account_id = $request->company_account_id;
            $contract->company_account_number = $company_account->account_number;
            $contract->company_account_name = $company_account->account_name;
            $contract->company_bank_name = $company_account->bank_name;
            $contract->company_bank_branch = $company_account->bank_branch;

            $contract->company_name = $company->name;
            $contract->company_phone = $company->phone;
            $contract->company_address = $company->address;
            $contract->company_tax_code = $company->tax_code;

            // $contract->code = randomString(16);
            $contract->save();

            // $contract->generateCode();

            if (!$contract->validateDetails($request->buyer_groups, $request->products)) {
                DB::rollback();
                $json->success = false;
                $json->message = "Thông tin không khớp!";
                return Response::json($json);
            }
            $contract->syncDetails($request->buyer_groups, $request->products);
            $contract->syncCosts($request->costs);
            $contract->syncPromotions($request->promotions);
            $contract->syncDeliveries($request->deliveries);
            $contract->syncPayments($request->payments);
            $buy_obj = InlandOrderRequestProductBuyerGroup::whereIn('id', $request->buyer_groups)->get();
            foreach ($buy_obj as $obj) {
                $inland_order = InlandOrderRequest::where('id', $obj->parent_id)->first();
                $inland_order->status = InlandOrderRequest::DANG_LAP_HOP_DONG;
                $inland_order->save();
            }

            $json->success = true;

            if ($contract->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu. Bạn cần gửi để hợp đồng được xử lý";
            }

            if ($contract->status == 2) {
                $notification = new Notification();
                $notification->url = route("inlandBuyContract.show", $contract->id, false);
                $notification->content = Auth::user()->fullname." đã gửi hợp đồng đặt hàng mua ngoài <b>".$contract->code."</b>";
                $notification->status = 0;
                $notification->receiver_id = $contract->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$contract->approver_id, messageFromNotification($notification));
                $json->message = "Hợp đồng của bạn đã được gửi";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $contract = InlandBuyContract::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        $contract = InlandBuyContract::getDataForShow($id);
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where('company_id', Auth::user()->info->company->id)->get();
        return view('orders.inland_buy_contracts.show', compact(['contract', 'provinces', 'accounts']));
    }

    public function edit(Request $request, $id) {
        $contract = InlandBuyContract::findOrFail($id);
        if (!$contract->canEdit()) return view('not_found');
        $contract = InlandBuyContract::getDataForEdit($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name', 'fullname'])->orderBy('fullname', 'ASC')->get();
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        if ($contract) {
            $products = $contract->products;
            foreach ($products ?? [] as $item) {
                $product_details = object_get($item, 'details');
                foreach ($product_details ?? [] as $detail) {
                    // get inland buy contract product details
                    $inlandProductDetail = InlandOrderRequestProductDetail::select("qty")
                        ->where('id', $detail->inland_order_request_product_detail_id)
                        ->first();
                    $detail->request_qty = $inlandProductDetail->qty;
                    $contractProductDetailDiff = InlandBuyContractProductDetail::selectRaw("SUM(qty) as qty_in_contract")
                        ->where('buyer_group_id', $detail->buyer_group_id)
                        ->where('inland_order_request_product_detail_id', $detail->inland_order_request_product_detail_id)
                        ->where('id', '!=', $detail->id)
                        ->first();
                    $detail->qty_in_contract = ($contractProductDetailDiff) ? $contractProductDetailDiff->qty_in_contract : 0;
                }
            }
        }
        return view('orders.inland_buy_contracts.edit', compact(['contract', 'provinces', 'accounts', 'suppliers']));
    }

    public function update(Request $request, $id) {
        $contract = InlandBuyContract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'buyer_groups' => 'required|array|min:1',
            'buyer_groups.*' => 'required|exists:inland_order_request_product_buyer_groups,id',
            'approver_id' => 'required|exists:employees,id',
            'approver_role_id' => 'required|exists:roles,id',
            'contract_type' => 'required',
            'template' => 'required',
            'supplier_id' => 'required|exists:customers,id',
            'supplier_type' => 'required',
            'status' => 'required|in:2,3',
            'account_number' => 'nullable|max:255',
            'account_name' => 'nullable|max:255',
            'bank_name' => 'nullable|max:255',
            'bank_province_id' => 'nullable|exists:provinces,id',
            'bank_branch' => 'nullable|max:255',
            'payments' => 'required|array|min:1',
            'products' => 'required|array|min:1',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.buyer_group_id' => 'required|exists:inland_order_request_product_buyer_groups,id',
            'products.*.details.*.qty' => 'required|numeric|min:0|max:999999',
            'company_account_id' => 'required|exists:company_accounts,id',
            'total_cost' => 'required|numeric|min:0|max:999999999999',
            'vat_percent' => 'nullable|numeric|min:0|max:99',
            'vat_cost' => 'nullable|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'signer_id' => 'required|exists:employees,id',
//            'deputy_id' => 'required|exists:supplier_deputies,id',
//            'deputy_role' => 'required',
            // 'code' => 'required|unique:inland_buy_contracts,code,'.$id.',id',
            'date' => 'required|date_format:Y-m-d',
            'supplier_id' => 'required|exists:customers,id',

            'promotions' => 'nullable|array|min:0',
            'promotions.*.unit_id' => 'required|exists:units,id',
            'promotions.*.qty' => 'required|numeric|min:1|max:99999999',
            'promotions.*.price' => 'required|numeric|min:0|max:999999999999',
            'promotions.*.price_after_discount' => 'required|max:999999999999|min:0|numeric',

            'costs' => 'nullable|array|min:0',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.root_value' => 'required|numeric|max:999999999999|min:0',
            'costs.*.discount_value' => 'nullable|numeric|max:999999999999|min:0',
            'costs.*.value' => 'nullable|numeric|max:999999999999|min:0',

            'deliveries' => 'required|array|min:1',
			'deliveries.*.address' => 'required|max:255',
			'deliveries.*.time' => 'required|after_or_equal:today|date',

            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.note' => 'nullable|max:255',
            'payments.*.method' => 'required',
            'payments.*.payment_time' => 'required|max:255',
        ];


        if ($request->supplier_type == Supplier::TO_CHUC || $request->supplier_type == Supplier::NUOC_NGOAI) {
            $rule = array_merge($rule, [
                'deputy_id' => [
                    'required',
                    'exists:supplier_deputies,id'
                ],
                'deputy_name' => 'required',
                'deputy_role' => 'required',
            ]);
        }

        if ($request->supplier_type == Supplier::NUOC_NGOAI) {
            $rule = array_merge($rule, [
                'supplier_bank_id' => 'required|exists:supplier_banks,id'
            ]);
        }

        $translate = [
            'buyer_groups.required' => 'Bắt buộc phải chọn',
            'buyer_groups.min' => 'Bắt buộc phải chọn',
            'supplier_id.required' => 'Bắt buộc phải chọn',
            'approver_role_id.required' => 'Bắt buộc phải nhập',
            'approver_id.required' => 'Bắt buộc phải nhập',
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải chọn',
            'deputy_id.required' => 'Bắt buộc phải nhập',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'payments.required' => 'Không hợp lệ',
            'payments.*.amount.required' => 'Bắt buộc nhập',
            'payments.*.amount.numeric' => 'Không hợp lệ',
            'payments.*.amount.min' => 'Không hợp lệ',
            'payments.*.amount.max' => 'Không hợp lệ',
            'payments.*.percent.required' => 'Bắt buộc nhập',
            'payments.*.percent.numeric' => 'Không hợp lệ',
            'payments.*.percent.min' => 'Không hợp lệ',
            'payments.*.percent.max' => 'Không hợp lệ',
            'supplier_bank_id.required' => 'Bắt buộc phải nhập',
            'company_account_id.required' => 'Bắt buộc phải chọn',
            'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.min' => 'Không được nhập số âm',
        ];
        $input = $request->all();
        $validate = Validator::make(
            $input,
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa hợp đồng thất bại!";
            return Response::json($json);
        }

        if (!$contract->validateDetails($request->buyer_groups, $request->products)) {
            $json->success = false;
            $json->message = "Thông tin không khớp!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $supplier = Supplier::findOrFail($request->supplier_id);
            $role = Role::find($request->approver_role_id);
            $company = Auth::user()->info->company;

            $contract->supplier_id = $request->supplier_id;
            $contract->supplier_type = $supplier->type;
            $contract->supplier_name = $supplier->fullname;
            $contract->supplier_address = $contract->supplier_type == Supplier::NUOC_NGOAI ? $supplier->address_text : $supplier->address;
            $contract->supplier_mobile = $supplier->mobile;
            $contract->supplier_fax = $supplier->fax;
            $contract->supplier_tax_code = $supplier->tax_code;
            $contract->deputy_id = $request->deputy_id;
            $contract->deputy_name = $request->deputy_name;
            $contract->deputy_role = $request->deputy_role;
            $contract->approver_id = $request->approver_id;
            $contract->approver_role_id = $request->approver_role_id;
            $contract->approver_role = $role->display_name;
            $contract->total_cost = $request->total_cost;
            $contract->total_sum_qty = $request->total_sum_qty;
            $contract->total_sum_vat = $request->total_sum_vat;
            $contract->total_sum_promotion_qty = $request->total_sum_promotion_qty;
            $contract->total_amount_vat_promotion = $request->total_amount_vat_promotion;
            $contract->total_root_value_cost = $request->total_root_value_cost;
            $contract->total_discount_value_cost = $request->total_discount_value_cost;
            $contract->total_amount_vat_cost = $request->total_amount_vat_cost;
            $contract->total_after_value_vat_cost = $request->total_after_value_vat_cost;
            $contract->vat_percent = $request->vat_percent ?: 0;
            $contract->vat_cost = $request->vat_cost ?: 0;
            $contract->payed_cost = $request->payed_cost;
            $contract->status = $request->status;
            $contract->contract_type = $request->contract_type;
            $contract->template = $request->template;
            $contract->signer_id = $request->signer_id;
            $contract->signer_role_id = $request->signer_role_id;
            $contract->note = $request->note;
            $contract->date = $request->date;
            // $contract->code = 'HDMN-STT-' . $request->code;

            if ($contract->supplier_type == Supplier::NUOC_NGOAI) {
                $bank = SupplierBank::where('supplier_id', $contract->supplier_id)
                ->where('id', $request->supplier_bank_id)
                ->firstOrFail();
                $contract->supplier_bank_id = $request->supplier_bank_id;
                $contract->account_number = $bank->account_number;
                $contract->account_name = $bank->account_name;
                $contract->bank_name = $bank->bank_name;
                $contract->swift_code = $bank->swift_code;
                $contract->bic_code = $bank->bic_code;
                $contract->iban = $bank->iban;
                $contract->bank_address = $bank->address;
            } else {
                $contract->account_number = $request->account_number;
                $contract->account_name = $request->account_name;
                $contract->bank_name = $request->bank_name;
                $contract->bank_province_id = $request->bank_province_id;
                $contract->bank_branch = $request->bank_branch;
            }

            $company_account = CompanyAccount::findOrFail($request->company_account_id);
            $contract->company_account_id = $request->company_account_id;
            $contract->company_account_number = $company_account->account_number;
            $contract->company_account_name = $company_account->account_name;
            $contract->company_bank_name = $company_account->bank_name;
            $contract->company_bank_branch = $company_account->bank_branch;

            $contract->company_name = $company->name;
            $contract->company_phone = $company->phone;
            $contract->company_address = $company->address;
            $contract->company_tax_code = $company->tax_code;

            $contract->save();

            $contract->syncDetails($request->buyer_groups, $request->products);
            $contract->syncCosts($request->costs);
            $contract->syncPromotions($request->promotions);
            $contract->syncDeliveries($request->deliveries);

            $contract->syncPayments($request->payments);

            $json->success = true;

            if ($contract->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu. Bạn cần gửi để hợp đồng được xử lý";
            }

            if ($contract->status == 2) {
                $notification = new Notification();
                $notification->url = route("inlandBuyContract.show", $contract->id, false);
                $notification->content = Auth::user()->fullname." đã gửi hợp đồng đặt hàng mua ngoài <b>".$contract->code."</b>";
                $notification->status = 0;
                $notification->receiver_id = $contract->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$contract->approver_id, messageFromNotification($notification));
                $json->message = "Hợp đồng của bạn đã được gửi";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $contract = InlandBuyContract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => [
                Rule::requiredIf($request->status == 3),
                'max:255'
            ],
            'status' => 'required|in:1,3'
        ];

        $translate = [
            'comment.required' => 'Bắt buộc phải nhập',
            'comment.max' => 'Không được nhập quá 255 ký tự',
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

        if ($request->status == 1 && $contract->has_invalid_product) {
            $json->success = false;
            $json->message = "Có hàng hóa đã lập thành hợp đồng. Vui lòng kiểm tra lại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $contract->comment = $request->comment;
            $contract->status = $request->status;
            if ($contract->status == 1) {
                $contract->approved_time = Carbon::now();
                // $contract->approve();
            }
            $contract->save();

            $buy_groups = $request->buyer_group;
            foreach ($buy_groups as $groups) {
                $product_id = [];
                // Get product in inland request
                $inland_product = InlandOrderRequestProductBuyer::where('buyer_group_id', $groups['id'])->get();
                foreach ($inland_product as $product) {
                    $product_id[] = $product->product->product_id;
                }
                array_unique($product_id);

                $inland_contract_detail = InlandBuyContractProductDetail::where('buyer_group_id', $groups['id'])
                    ->where('qty', '!=', 0)
                    ->get();
                foreach ($inland_contract_detail as $detail) {
                    $status = $detail->contract_product->contract->status;
                    if ($status == 1) {
                        unset($product_id[array_search($detail->contract_product->product_id, $product_id)]);
                    }
                }
                if (!$product_id) {
                    $inland_request = InlandOrderRequest::where('id', $groups['parent_id'])->first();
                    $inland_request->status = InlandOrderRequest::DA_LAP_HOP_DONG;
                    $inland_request->save();
                }
            }

            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("inlandBuyContract.show", $contract->id, false);
            if ($contract->status == 1) {
                $notification->content = Auth::user()->fullname." đã duyệt hợp đồng đặt hàng mua ngoài <b>".$contract->code."</b>";
            } else {
                $notification->content = Auth::user()->fullname." không duyệt hợp đồng đặt hàng mua ngoài <b>".$contract->code."</b>";
            }
            $notification->status = 0;
            $notification->receiver_id = $contract->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$contract->created_by, messageFromNotification($notification));

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print(Request $request, $id) {
        $contract = InlandBuyContract::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        $template = fillReport($contract->template, $contract->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printExtraContent(Request $request, $id) {
        $contract = InlandBuyContract::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_MUA_TRONG_NUOC)->firstOrFail();
        $template = fillReport($template->template, $contract->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function getDataForBillPaymentRequest($id, Request $request)
    {
        $json = new stdClass();
        /** @var InlandBuyContract $contract */
        $contract = InlandBuyContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'supplier_id')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request);
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }

    public function export(Request $request) {
        $objects = InlandBuyContract::searchByFilter($request);
        $data = $objects->get();

        return (new InlandBuyContractExcel())
            ->forData($data)
            ->download('danh_sach_hop_dong_ngoai.xlsx');
    }

    public function cancel(Request $request, $id) {
        $object = InlandBuyContract::findOrFail($id);
        if (!$object->canCancel()) {
            $notificationMsg = array(
                "message" => "Không thể hủy phiếu yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        DB::beginTransaction();
        try {
            $object->status = 3;
            $object->approved_time = null;
            $object->save();

            $notification = new Notification();
            $notification->url = route("inlandBuyContract.show", $object->id, false);
            $notification->content = Auth::user()->fullname." vừa hủy duyệt hợp đồng đặt hàng <b>".$object->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            DB::commit();
            $message = array(
                "message" => "Hủy phiếu hợp đồng mua hàng ngoài thành công!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with($e->getMessage());
        }
    }

    public function getDataForProductArrived($id) {
        $result = InlandBuyContract::getDataForProductArrived($id);

        return $this->responseSuccess(['contract' => $result]);
    }

    // public function showPreviousPrice(Request $request) {
    //     $json = new stdClass();
    //     if (!$request->product_id) {
    //         $json->success = false;
    //         $json->message = "Chưa chọn hàng hóa";
    //         return Response::json($json);
    //     }
    //     $time = Carbon::now();
    //     if ($request->time) {
    //         $time = Carbon::parse($request->time);
    //     }
    //     $data = BuyContractProduct::leftJoin('inland_buy_contracts', 'buy_contract_products.parent_id', '=', 'inland_buy_contracts.id')
    //         ->where('buy_contract_products.product_id', $request->product_id)
    //         ->where('inland_buy_contracts.created_at', '<', $time)
    //         // ->where('inland_buy_contracts.status', 1)
    //         ->whereIn('inland_buy_contracts.created_by', Auth::user()->company_members)
    //         ->select(['buy_contract_products.supplier_price', 'inland_buy_contracts.supplier_name', 'inland_buy_contracts.currency', 'inland_buy_contracts.created_at', 'buy_contract_products.unit_id', 'buy_contract_products.unit_name'])
    //         ->orderBy('inland_buy_contracts.created_at', 'DESC')
    //         ->limit(3)
    //         ->get();
    //     $json->success = true;
    //     $json->data = $data;
    //     return Response::json($json);
    // }
}
