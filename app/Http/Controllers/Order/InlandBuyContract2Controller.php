<?php

namespace App\Http\Controllers\Order;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Model\Order\InlandBuyContract2;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\Product;
use App\Model\Product\Unit;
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
use App\Model\Order\InlandBuyContract2 as ThisModel;
use App\Model\Order\InlandBuyContractProduct2;
use App\Model\Order\InlandBuyContractProductDetail2;
use App\Model\Order\InlandOrderSummaryProductCustomerDetail2;
use App\Model\Order\InlandOrderSummaryProduct2;
use App\Model\Order\InlandOrderSummary2;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class InlandBuyContract2Controller extends Controller
{
    protected $view = 'orders.inland_buy_contract2';

    public function index(Request $request) {
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        return view($this->view.'.index', compact(['suppliers']));
    }

    public function forApprover(Request $request) {
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        return view($this->view.'.approver_index', compact(['suppliers']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'.route('inlandBuyContract2.show', $object->id).'">'.$object->code.'</a>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('payed_cost', function ($object) {
                return formatCurrency($object->payed_cost)." ".$object->currency;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('expected_time', function ($object) {
                $obj = $object->products()->orderBy('expected_time')->first();
                return $obj->expected_time ? Carbon::parse($obj->expected_time)->format('d/m/Y') : '';
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 0) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('inlandBuyContract2.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa hợp đồng</a>';
                    // $result = $result. ' <a href="' . route('buyContract2.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa hợp đồng</a>';
                }
                if ($object->canCreateProductArrivedNotify()) {
                    $result = $result. ' <a href="'.route('inlandProductArrivedNotify.create').'?inland_buy_contract2_id='.$object->id.'" class="dropdown-item" title="Tạo phiếu báo hàng về"><i class="fa fa-angle-right"></i> Tạo phiếu báo hàng về</a>';
                }
                $result = $result. ' <a href="' . route('inlandBuyContract2.print', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In hợp đồng</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        return view($this->view.'.create', compact(['provinces', 'accounts']));
    }

    public function store(Request $request) {
        $rule = [
            'inland_order_summary2_id' => 'required|exists:inland_order_summary2,id',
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
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.note' => 'nullable|max:255',
            'company_account_id' => 'nullable|exists:company_accounts,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.expected_time' => 'required|date|after_or_equal:tomorrow',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.type' => 'required|in:1,2,3',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'total_cost' => 'required|numeric|min:1|max:999999999999',
            'vat_percent' => 'required|numeric|min:0|max:999999999999',
            'vat_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:1|max:999999999999',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf',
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
            'inland_order_summary2_id.required' => 'Bắt buộc phải chọn',
            'supplier_id.required' => 'Bắt buộc phải chọn',
            'contract_type.required' => 'Bắt buộc phải chọn',
            'template.required' => 'Bắt buộc phải nhập',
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
            'products.required' => 'Bắt buộc phải chọn',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.not_in' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.max' => 'Không được vượt quá 12 chữ số',
            'products.*.expected_time.required' => 'Bắt buộc phải nhập',
            'products.*.expected_time.date' => 'Không hợp lệ',
            'products.*.expected_time.after_or_equal' => 'Phải nhập ngày tương lai',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
            'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.min' => 'Bắt buộc phải nhập',
            'attachments.required' => 'Bắt buộc phải chọn',
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Không hợp lệ',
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

        $summary = InlandOrderSummary2::find($request->inland_order_summary2_id);
        if (!$summary->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn đơn hàng này!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $company = Auth::user()->info->company;
            $supplier = Supplier::findOrFail($request->supplier_id);
            $object = new ThisModel();
            $object->inland_order_summary2_id = $request->inland_order_summary2_id;
            $object->supplier_id = $request->supplier_id;
            $object->supplier_type = $supplier->type;
            $object->supplier_name = $supplier->fullname;
            $object->supplier_address = $object->supplier_type == Supplier::NUOC_NGOAI ? $supplier->address_text : $supplier->address;
            $object->supplier_mobile = $supplier->mobile;
            $object->supplier_fax = $supplier->fax;
            $object->supplier_tax_code = $supplier->tax_code;
            $object->deputy_id = $request->deputy_id;
            $object->deputy_name = $request->deputy_name;
            $object->deputy_role = $request->deputy_role;
            $object->total_cost = $request->total_cost;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->status = $request->status;

            $object->contract_type = $request->contract_type;
            $object->template = $request->template;

            if ($object->supplier_type == Supplier::NUOC_NGOAI) {
                $bank = SupplierBank::where('supplier_id', $object->supplier_id)
                    ->where('id', $request->supplier_bank_id)
                    ->firstOrFail();
                $object->supplier_bank_id = $request->supplier_bank_id;
                $object->account_number = $bank->account_number;
                $object->account_name = $bank->account_name;
                $object->bank_name = $bank->bank_name;
                $object->swift_code = $bank->swift_code;
                $object->bic_code = $bank->bic_code;
                $object->iban = $bank->iban;
                $object->bank_address = $bank->address;
            } else {
                $object->account_number = $request->account_number;
                $object->account_name = $request->account_name;
                $object->bank_name = $request->bank_name;
                $object->bank_province_id = $request->bank_province_id;
                $object->bank_branch = $request->bank_branch;
            }

            if ($request->company_account_id) {
                $company_account = CompanyAccount::findOrFail($request->company_account_id);
                $object->company_account_id = $request->company_account_id;
                $object->company_account_number = $company_account->account_number;
                $object->company_account_name = $company_account->account_name;
                $object->company_bank_name = $company_account->bank_name;
                $object->company_bank_branch = $company_account->bank_branch;
            } else if (!$request->company_account_id) {
                $object->company_account_id = null;
                $object->company_account_number = null;
                $object->company_account_name = null;
                $object->company_bank_name = null;
                $object->company_bank_branch = null;
            }

            $object->company_name = $company->name;
            $object->company_phone = $company->phone;
            $object->company_address = $company->address;
            $object->company_tax_code = $company->tax_code;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->code = randomString(16);
            $object->save();

            $object->generateCode();

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                DB::rollback();
                return Response::json($result);
            }

            $object->syncPayments($request->payments);

            $summary->type = InlandOrderSummary2::HD_THUONG;
            $summary->save();
            $summary->approve();

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu. Bạn cần gửi để hợp đồng được xử lý";
            }

            if ($object->status == 2) {
                $object->send();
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
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $object = ThisModel::getDataForShow($id);
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where('company_id', Auth::user()->info->company->id)->get();
        return view($this->view.'.show', compact(['object', 'provinces', 'accounts']));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        return view($this->view.'.edit', compact(['object', 'provinces', 'accounts']));
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'contract_type' => 'required',
            'template' => 'required',
            'supplier_type' => 'required',
            'status' => 'required|in:2,3',
            'account_number' => 'nullable|max:255',
            'account_name' => 'nullable|max:255',
            'bank_name' => 'nullable|max:255',
            'bank_province_id' => 'nullable|exists:provinces,id',
            'bank_branch' => 'nullable|max:255',
            'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',
            'payments.*.note' => 'nullable|max:255',
            'company_account_id' => 'nullable|exists:company_accounts,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.expected_time' => 'required|date|after_or_equal:tomorrow',
            'products.*.note' => 'nullable|max:255',
            'products.*.details' => 'required|array|min:1',
            'products.*.details.*.type' => 'required|in:1,2,3',
            'products.*.details.*.qty' => 'required|numeric|min:1|max:999999999',
            'total_cost' => 'required|numeric|min:1|max:999999999999',
            'vat_percent' => 'required|numeric|min:0|max:999999999999',
            'vat_cost' => 'required|numeric|min:0|max:999999999999',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf',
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
            'contract_type.required' => 'Bắt buộc phải nhập',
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
            'products.required' => 'Bắt buộc phải chọn',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.not_in' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.max' => 'Không được vượt quá 12 chữ số',
            'products.*.expected_time.required' => 'Bắt buộc phải nhập',
            'products.*.expected_time.date' => 'Không hợp lệ',
            'products.*.expected_time.after_or_equal' => 'Phải nhập ngày tương lai',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
            'products.*.details.*.qty.required' => 'Bắt buộc phải nhập',
            'products.*.details.*.qty.min' => 'Bắt buộc phải nhập',
            'attachments.required' => 'Bắt buộc phải chọn',
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Không hợp lệ',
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
            $company = Auth::user()->info->company;
            $supplier = Supplier::findOrFail($object->supplier_id);

            $object->supplier_type = $supplier->type;
            $object->supplier_name = $supplier->fullname;
            $object->supplier_address = $object->supplier_type == Supplier::NUOC_NGOAI ? $supplier->address_text : $supplier->address;
            $object->supplier_mobile = $supplier->mobile;
            $object->supplier_fax = $supplier->fax;
            $object->supplier_tax_code = $supplier->tax_code;
            $object->deputy_id = $request->deputy_id;
            $object->deputy_name = $request->deputy_name;
            $object->deputy_role = $request->deputy_role;
            $object->total_cost = $request->total_cost;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->status = $request->status;

            $object->contract_type = $request->contract_type;
            $object->template = $request->template;

            if ($object->supplier_type == Supplier::NUOC_NGOAI) {
                $bank = SupplierBank::where('supplier_id', $object->supplier_id)
                    ->where('id', $request->supplier_bank_id)
                    ->firstOrFail();
                $object->supplier_bank_id = $request->supplier_bank_id;
                $object->account_number = $bank->account_number;
                $object->account_name = $bank->account_name;
                $object->bank_name = $bank->bank_name;
                $object->swift_code = $bank->swift_code;
                $object->bic_code = $bank->bic_code;
                $object->iban = $bank->iban;
                $object->bank_address = $bank->address;
            } else {
                $object->account_number = $request->account_number;
                $object->account_name = $request->account_name;
                $object->bank_name = $request->bank_name;
                $object->bank_province_id = $request->bank_province_id;
                $object->bank_branch = $request->bank_branch;
            }

            if ($request->company_account_id) {
                $company_account = CompanyAccount::findOrFail($request->company_account_id);
                $object->company_account_id = $request->company_account_id;
                $object->company_account_number = $company_account->account_number;
                $object->company_account_name = $company_account->account_name;
                $object->company_bank_name = $company_account->bank_name;
                $object->company_bank_branch = $company_account->bank_branch;
            } else if (!$request->company_account_id) {
                $object->company_account_id = null;
                $object->company_account_number = null;
                $object->company_account_name = null;
                $object->company_bank_name = null;
                $object->company_bank_branch = null;
            }

            $object->company_name = $company->name;
            $object->company_phone = $company->phone;
            $object->company_address = $company->address;
            $object->company_tax_code = $company->tax_code;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            foreach ($object->products as $p) {
                foreach ($p->details as $d) {
                    if ($d->type == 1) {
                        $detail = $d->summary_detail->detail;
                        $detail->contract_qty -= $d->qty;
                        $detail->save();
                    } else if ($d->type == 2) {
                        $summary_product = $d->summary_product;
                        $summary_product->contract_qty -= $d->qty;
                        $summary_product->save();
                    }
                    $d->delete();
                }
                $p->delete();
            }

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                DB::rollback();
                return Response::json($result);
            }

            $object->syncPayments($request->payments);

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Hợp đồng của bạn đã được lưu. Bạn cần gửi để hợp đồng được xử lý";
            }

            if ($object->status == 2) {
                $object->send();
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
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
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

            $object->comment = $request->comment;
            $object->status = $request->status;
            $object->approver_id = Auth::user()->id;
            $object->approver_role_id = Auth::user()->roles[0]->id;
            $object->approver_role = Auth::user()->roles[0]->display_name;
            if ($object->status == 1) $object->approved_time = Carbon::now();
            $object->save();

            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("inlandBuyContract2.show", $object->id, false);
            if ($object->status == 1) {
                $notification->content = Auth::user()->fullname." đã duyệt hợp đồng đặt hàng <b>".$object->code."</b>";
            } else {
                $notification->content = Auth::user()->fullname." không duyệt hợp đồng đặt hàng <b>".$object->code."</b>";
            }
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = fillReport($object->template, $object->print_data);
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
        $data = BuyContractProduct2::from('buy_contract_product2 as bcp')
            ->join('buy_contract2 as bc', 'bcp.parent_id', '=', 'bc.id')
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

    public function getData($id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = ThisModel::getDataForShow($id);
        return Response::json($json);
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

    public function getDataForBillPaymentRequest($id)
    {
        $json = new stdClass();
        /** @var InlandBuyContract2 $contract */
        $contract = InlandBuyContract2::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'supplier_id')->first();

        list($status, $message, $data) = $contract->getDataForBillPaymentRequest();
        $contract->payment_money = $data;
        $json->success = $status;
        $json->message = $message;
        $json->data = $contract;
        return Response::json($json);
    }
}
