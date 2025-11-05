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
use App\Model\Order\BuyRequest;
use App\Model\Order\BuyRequestProduct;
use App\Model\Order\BuyContract;
use App\Model\Order\BuyContractProduct;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class BuyContractsController extends Controller
{
    public function index(Request $request) {
        $approvers = BuyContract::leftJoin('employees', 'employees.id', '=', 'buy_contracts.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        return view('orders.buy_contracts.index', compact(['approvers', 'suppliers']));
    }

    public function forApprover(Request $request) {
        $created_by = BuyContract::leftJoin('employees', 'employees.id', '=', 'buy_contracts.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        return view('orders.buy_contracts.approver_index', compact(['created_by', 'suppliers']));
    }

    public function searchData(Request $request) {
        $contracts = BuyContract::searchByFilter($request);

        return Datatables::of($contracts)
            ->editColumn('code', function ($contract) {
                $result = '<a href="'.route('buyContract.show', $contract->id).'">'.$contract->code.'</a>';
                if ($contract->parent_contract) $result .= '<div><small><i>Bổ sung cho hợp đồng <a href="'.route('buyContract.show', $contract->parent_contract->id).'">'.$contract->parent_contract->code.'</a></i></small></div>';
                return $result;
            })
            ->editColumn('created_at', function ($contract) {
                return Carbon::parse($contract->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($contract) {
                return $contract->employee_create->fullname;
            })
            ->editColumn('payed_cost', function ($contract) {
                return formatCurrency($contract->payed_cost)." ".$contract->currency;
            })
            ->editColumn('approver', function ($contract) {
                return $contract->approver ? $contract->approver->fullname : '';
            })
            ->editColumn('status', function ($contract) {
                if ($contract->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($contract->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($contract->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($contract->status == 0) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                }
            })
            ->addColumn('action', function ($contract) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($contract->canEdit()) {
                    $result = $result. ' <a href="'.route('buyContract.edit', $contract->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa hợp đồng</a>';
                    // $result = $result. ' <a href="' . route('buyContract.delete', $contract->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa hợp đồng</a>';
                }
                $result = $result. ' <a href="' . route('buyContract.print', $contract->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In hợp đồng</a>';
                $result = $result. ' <a href="' . route('buyContract.printExtraContent', $contract->id) . '" title="In phụ lục" class="dropdown-item"><i class="fa fa-angle-right"></i> In phụ lục</a>';
                if ($contract->canCreateProductArrivedNotify()) {
                    $result = $result. ' <a href="'.route('productArrivedNotify.create').'?contract='.$contract->id.'" class="dropdown-item" title="Tạo phiếu báo hàng về"><i class="fa fa-angle-right"></i> Tạo phiếu báo hàng về</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $req_id = $request->get('request');
        if (empty($req_id)) return view('not_found');
        $buy_request = BuyRequest::findOrFail($req_id);
        if (!$buy_request->canCreateBuyContract()) return view('not_found');
        $buy_request = BuyRequest::getDataForBuyContract($req_id);
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        $parents = BuyContract::where('created_by', Auth::user()->id)
            ->where('supplier_id', $buy_request->supplier_id)
            ->where('brand_id', $buy_request->brand_id)
            ->where('currency', $buy_request->currency)
            ->orderBy('created_at', 'DESC')
            ->select(['id', 'code', 'lang', 'company_account_id'])->get();
        return view('orders.buy_contracts.create', compact(['buy_request', 'provinces', 'accounts', 'parents']));
    }

    public function store(Request $request) {
        $rule = [
            'request_id' => 'required|exists:buy_requests,id',
            'lang' => 'required',
            'type' => 'required|in:1,2',
            'template' => 'required',
            'supplier_type' => 'required',
            'parent_id' => [
                Rule::requiredIf($request->type == BuyContract::PHU_LUC),
            ],
            'status' => 'required|in:2,3',
            'account_number' => 'nullable|max:255',
            'account_name' => 'nullable|max:255',
            'bank_name' => 'nullable|max:255',
            'bank_province_id' => 'nullable|exists:provinces,id',
            'bank_branch' => 'nullable|max:255',
            'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.payment_method' => 'required',
            'payments.*.note' => 'nullable|max:255',
            'company_account_id' => 'nullable|exists:company_accounts,id'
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
            'lang.required' => 'Bắt buộc phải nhập',
            'template.required' => 'Bắt buộc phải nhập',
            'deputy_id.required' => 'Bắt buộc phải nhập',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'type.required' => 'Bắt buộc phải nhập',
            'parent_id.required' => 'Bắt buộc phải nhập',
            'payments.required' => 'Không hợp lệ',
            'payments.*.amount.required' => 'Bắt buộc nhập',
            'payments.*.amount.numeric' => 'Không hợp lệ',
            'payments.*.amount.min' => 'Không hợp lệ',
            'payments.*.amount.max' => 'Không hợp lệ',
            'payments.*.percent.required' => 'Bắt buộc nhập',
            'payments.*.percent.numeric' => 'Không hợp lệ',
            'payments.*.percent.min' => 'Không hợp lệ',
            'payments.*.percent.max' => 'Không hợp lệ',
            'payments.*.payment_method.required' => 'Bắt buộc nhập',
            'supplier_bank_id.required' => 'Bắt buộc phải nhập',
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
            $json->message = "Tạo hợp đồng thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $req = BuyRequest::findOrFail($request->request_id);

            if (!$req->validateLanguage($request->lang)) {
                $json->success = false;
                $json->message = "Chưa đủ thông tin ngôn ngữ!";
                return Response::json($json);
            }

            if (!$req->canCreateBuyContract()) {
                $json->success = false;
                $json->message = "Không có quyền!";
                return Response::json($json);
            }

            if ($request->type == BuyContract::PHU_LUC) {
                $parent = BuyContract::findOrFail($request->parent_id);
                if ($parent->supplier_id != $req->supplier_id || $parent->brand_id != $req->brand_id || $parent->currency != $req->currency) {
                    $json->success = false;
                    $json->message = "Thông tin không khớp!";
                    return Response::json($json);
                }
            }

            $req->status = 4;
            $req->save();

            $company = Auth::user()->info->company;
            $contract = new BuyContract();
            $contract->request_id = $req->id;
            $contract->type = $request->type;
            if ($contract->type == BuyContract::PHU_LUC) $contract->parent_id = $request->parent_id;
            $contract->supplier_id = $req->supplier_id;
            $contract->supplier_type = $req->supplier->type;
            $contract->supplier_name = $req->supplier->fullname;
            $contract->supplier_address = $contract->supplier_type == Supplier::NUOC_NGOAI ? $req->supplier->address_text : $req->supplier->address;
            $contract->supplier_mobile = $req->supplier->mobile;
            $contract->supplier_fax = $req->supplier->fax;
            $contract->supplier_tax_code = $req->supplier->tax_code;
            $contract->deputy_id = $request->deputy_id;
            $contract->deputy_name = $request->deputy_name;
            $contract->deputy_role = $request->deputy_role;
            $contract->currency = $req->currency;
            $contract->brand_id = $req->brand_id;
            $contract->brand_name = $req->brand->name;
            $contract->total_product_cost = $req->total_product_cost;
            $contract->total_cost = $req->total_cost;
            $contract->vat_percent = $req->vat_percent;
            $contract->vat_cost = $req->vat_cost;
            $contract->payed_cost = $req->payed_cost;
            $contract->status = $request->status;
            $contract->lang = $contract->type == BuyContract::HOP_DONG ? $request->lang : $parent->lang;
            $contract->template = $request->template;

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

            if ($request->company_account_id && $contract->type == BuyContract::HOP_DONG) {
                $company_account = CompanyAccount::findOrFail($request->company_account_id);
                $contract->company_account_id = $request->company_account_id;
                $contract->company_account_number = $company_account->account_number;
                $contract->company_account_name = $company_account->account_name;
                $contract->company_bank_name = $company_account->bank_name;
                $contract->company_bank_branch = $company_account->bank_branch;
            } else if ($contract->type == BuyContract::PHU_LUC) {
                $contract->company_account_id = $parent->company_account_id;
                $contract->company_account_number = $parent->company_account_number;
                $contract->company_account_name = $parent->company_account_name;
                $contract->company_bank_name = $parent->company_bank_name;
                $contract->company_bank_branch = $parent->company_bank_branch;
            } else if (!$request->company_account_id) {
                $contract->company_account_id = null;
                $contract->company_account_number = null;
                $contract->company_account_name = null;
                $contract->company_bank_name = null;
                $contract->company_bank_branch = null;
            }

            $contract->company_name = $company->name;
            $contract->company_phone = $company->phone;
            $contract->company_address = $company->address;
            $contract->company_tax_code = $company->tax_code;

            $contract->code = randomString(16);
            $contract->save();

            $contract->generateCode();

            foreach($req->products as $p) {
                $product = new BuyContractProduct();
                $request_product = $p->product;
                $product->product_id = $p->product_id;
                $product->product_name = $contract->lang == 'vi' ? $p->product->name : $p->product->english_name;;
                $product->model_id = $p->model_id;
                $product->model_name = $p->model_name;
                $product->all_barcodes = $p->all_barcodes;
                $product->unit_id = $p->unit_id;
                $product->unit_name = $contract->lang == 'vi' ? $p->unit->name : $p->unit->english_name;
                $product->brand_id = $request_product->brand_id;
                $product->brand_name = $request_product->brand->name;
                $product->manufacture_id = $request_product->manufacture_id;
                $product->manufacture_name = $request_product->manufacture->name;
                $product->origin_id = $request_product->origin_id;
                $product->origin_name = $request_product->origin->name;
                $product->hs_code = $request_product->hs_code;
                $product->code = $p->code;
                $product->supplier_price = $p->supplier_price;
                $product->qty = $p->qty;
                $product->final_contract_qty = $p->qty;
                $product->parent_id = $contract->id;
                $product->save();
            }

            $contract->syncPayments($request->payments);

            $json->success = true;

            if ($contract->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu. Bạn cần gửi để hợp đồng được xử lý";
            }

            if ($contract->status == 2) {
                $notifications = [];
                foreach(Employee::withPermission('Duyệt hợp đồng đặt hàng') as $user) {
                    $notification = [
                        'url' => route("buyContract.show", $contract->id, false),
                        'content' => Auth::user()->fullname." đã gửi hợp đồng đặt hàng <b>".$contract->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $contract->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("buyContract.show", $contract->id, false),
                    'content' => Auth::user()->fullname." đã gửi hợp đồng đặt hàng <b>".$contract->code."</b>",
                    'sender_name' => $contract->employee_create->fullname,
                    'sender_avatar' => $contract->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("hop_dong_dat_hang", json_encode($message));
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
        $contract = BuyContract::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        $contract = BuyContract::getDataForShow($id);
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where('company_id', Auth::user()->info->company->id)->get();
        return view('orders.buy_contracts.show', compact(['contract', 'provinces', 'accounts']));
    }

    public function edit(Request $request, $id) {
        $contract = BuyContract::findOrFail($id);
        if (!$contract->canEdit($contract)) return view('not_found');
        $contract = BuyContract::getDataForEdit($id);
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        $parents = BuyContract::where('created_by', Auth::user()->id)
            ->where('supplier_id', $contract->supplier_id)
            ->where('brand_id', $contract->brand_id)
            ->where('currency', $contract->currency)
            ->where('id', '!=', $id)
            ->select(['id', 'code', 'lang', 'company_account_id'])
            ->orderBy('created_at', 'DESC')
            ->get();
        return view('orders.buy_contracts.edit', compact(['contract', 'provinces', 'accounts', 'parents']));
    }

    public function update(Request $request, $id) {
        $contract = BuyContract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'lang' => 'required',
            'template' => 'required',
            'supplier_type' => 'required',
            'status' => 'required|in:2,3',
            'parent_id' => [
                Rule::requiredIf($request->type == 2),
            ],
            'account_number' => 'nullable|max:255',
            'account_name' => 'nullable|max:255',
            'bank_name' => 'nullable|max:255',
            'bank_province_id' => 'nullable|exists:provinces,id',
            'bank_branch' => 'nullable|max:255',
            'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.payment_method' => 'required',
            'payments.*.note' => 'nullable|max:255',
            'company_account_id' => 'nullable|exists:company_accounts,id'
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
            'lang.required' => 'Bắt buộc phải nhập',
            'template.required' => 'Bắt buộc phải nhập',
            'deputy_id.required' => 'Bắt buộc phải nhập',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'company_account_id.required' => 'Bắt buộc phải nhập',
            'supplier_bank_id.required' => 'Bắt buộc phải nhập',
            'payments.required' => 'Không hợp lệ',
            'payments.*.amount.required' => 'Bắt buộc nhập',
            'payments.*.amount.numeric' => 'Không hợp lệ',
            'payments.*.amount.min' => 'Không hợp lệ',
            'payments.*.amount.max' => 'Không hợp lệ',
            'payments.*.percent.required' => 'Bắt buộc nhập',
            'payments.*.percent.numeric' => 'Không hợp lệ',
            'payments.*.percent.min' => 'Không hợp lệ',
            'payments.*.percent.max' => 'Không hợp lệ',
            'payments.*.payment_method.required' => 'Bắt buộc nhập',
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
            $json->message = "Sửa hợp đồng thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $req = BuyRequest::findOrFail($contract->request_id);
            $company = Auth::user()->info->company;

            if (!$req->validateLanguage($request->lang)) {
                $json->success = false;
                $json->message = "Chưa đủ thông tin ngôn ngữ!";
                return Response::json($json);
            }

            if ($request->type == BuyContract::PHU_LUC) {
                $parent = BuyContract::findOrFail($request->parent_id);
                if ($parent->supplier_id != $req->supplier_id || $parent->brand_id != $req->brand_id || $parent->currency != $req->currency) {
                    $json->success = false;
                    $json->message = "Thông tin không khớp!";
                    return Response::json($json);
                }
            }

            $contract->type = $request->type;
            if ($contract->type == BuyContract::PHU_LUC) $contract->parent_id = $request->parent_id;
            $contract->supplier_type = $req->supplier->type;
            $contract->supplier_name = $req->supplier->fullname;
            $contract->supplier_address = $contract->supplier_type == Supplier::NUOC_NGOAI ? $req->supplier->address_text : $req->supplier->address;
            $contract->supplier_mobile = $req->supplier->mobile;
            $contract->supplier_fax = $req->supplier->fax;
            $contract->supplier_tax_code = $req->supplier->tax_code;
            $contract->deputy_id = $request->deputy_id;
            $contract->deputy_name = $request->deputy_name;
            $contract->deputy_role = $request->deputy_role;
            $contract->status = $request->status;
            $contract->lang = $contract->type == BuyContract::HOP_DONG ? $request->lang : $parent->lang;
            $contract->template = $request->template;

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

            if ($request->company_account_id && $contract->type == BuyContract::HOP_DONG) {
                $company_account = CompanyAccount::findOrFail($request->company_account_id);
                $contract->company_account_id = $request->company_account_id;
                $contract->company_account_number = $company_account->account_number;
                $contract->company_account_name = $company_account->account_name;
                $contract->company_bank_name = $company_account->bank_name;
                $contract->company_bank_branch = $company_account->bank_branch;
            } else if ($contract->type == BuyContract::PHU_LUC) {
                $contract->company_account_id = $parent->company_account_id;
                $contract->company_account_number = $parent->company_account_number;
                $contract->company_account_name = $parent->company_account_name;
                $contract->company_bank_name = $parent->company_bank_name;
                $contract->company_bank_branch = $parent->company_bank_branch;
            } else if (!$request->company_account_id) {
                $contract->company_account_id = null;
                $contract->company_account_number = null;
                $contract->company_account_name = null;
                $contract->company_bank_name = null;
                $contract->company_bank_branch = null;
            }

            $contract->company_name = $company->name;
            $contract->company_phone = $company->phone;
            $contract->company_address = $company->address;
            $contract->company_tax_code = $company->tax_code;

            $contract->save();

            foreach($contract->products as $product) {
                $product->product_name = $contract->lang == 'vi' ? $product->product->name : $product->product->english_name;
                $product->unit_name = $contract->lang == 'vi' ? $product->unit->name : $product->unit->english_name;
                $product->save();
            }

            $contract->syncPayments($request->payments);

            $json->success = true;

            if ($contract->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu. Bạn cần gửi để hợp đồng được xử lý";
            }

            if ($contract->status == 2) {
                $notifications = [];
                foreach(Employee::withPermission('Duyệt hợp đồng đặt hàng') as $user) {
                    $notification = [
                        'url' => route("buyContract.show", $contract->id, false),
                        'content' => Auth::user()->fullname." đã gửi hợp đồng đặt hàng <b>".$contract->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $contract->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("buyContract.show", $contract->id, false),
                    'content' => Auth::user()->fullname." đã gửi hợp đồng đặt hàng <b>".$contract->code."</b>",
                    'sender_name' => $contract->employee_create->fullname,
                    'sender_avatar' => $contract->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("hop_dong_dat_hang", json_encode($message));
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
        $contract = BuyContract::findOrFail($id);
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

        DB::beginTransaction();
        try {

            $contract->comment = $request->comment;
            $contract->status = $request->status;
            $contract->approver_id = Auth::user()->id;
            $contract->approver_role_id = Auth::user()->roles[0]->id;
            $contract->approver_role = Auth::user()->roles[0]->display_name;
            if ($contract->status == 1) $contract->approved_time = Carbon::now();
            $contract->save();

            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("buyContract.show", $contract->id, false);
            if ($contract->status == 1) {
                $notification->content = Auth::user()->fullname." đã duyệt hợp đồng đặt hàng <b>".$contract->code."</b>";
            } else {
                $notification->content = Auth::user()->fullname." không duyệt hợp đồng đặt hàng <b>".$contract->code."</b>";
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
        $contract = BuyContract::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        $template = fillReport($contract->template, $contract->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printExtraContent(Request $request, $id) {
        $contract = BuyContract::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        if ($request->lang == 'en') $template = ReportTemplate::where('id', ReportTemplate::PLHD_MUA_HANG_EN)->firstOrFail();
        else $template = ReportTemplate::where('id', ReportTemplate::PLHD_MUA_HANG_VI)->firstOrFail();
        $template = fillReport($template->template, $contract->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function showPreviousPrice(Request $request) {
        $json = new stdClass();
        if (!$request->product_id) {
            $json->success = false;
            $json->message = "Chưa chọn hàng hóa";
            return Response::json($json);
        }
        $time = Carbon::now();
        if ($request->time) {
            $time = Carbon::parse($request->time);
        }
        $data = BuyContractProduct::from('buy_contract_products as bcp')
            ->join('buy_contracts as bc', 'bcp.parent_id', '=', 'bc.id')
            ->where('bcp.product_id', $request->product_id)
            ->where('bc.created_at', '<', $time)
            // ->where('buy_contracts.status', 1)
            ->select(['bcp.supplier_price', 'bc.supplier_name', 'bc.currency', 'bc.created_at', 'bcp.unit_id', 'bcp.unit_name'])
            ->orderBy('bc.created_at', 'DESC')
            ->limit(3)
            ->get();
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }
}
