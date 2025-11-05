<?php

namespace App\Http\Controllers\Order;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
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
use App\Model\Order\RuleInlandBuyContract as ThisModel;
use App\Model\Order\RuleInlandBuyContractProduct;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Http\Traits\ResponseTrait;

class RuleInlandBuyContractController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.rule_inland_buy_contracts';

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        return view($this->view.'.index', compact(['suppliers', 'type']));
    }

    public function forApprover(Request $request) {
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        return view($this->view.'.approver_index', compact(['suppliers']));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'.route('ruleInlandBuyContract.show', $object->id).'">'.$object->code.'</a>';
                if ($object->type == ThisModel::PHU_LUC) {
                    $result .= '<div><small><i>Phụ lục cho hợp đồng <a href="'.route('ruleInlandBuyContract.show', $object->parent->id).'">'.$object->parent->code.'</a></i></small></div>';
                }
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('summaries', function ($object) {
                $result = '';
                foreach($object->summaries as $s) {
                    $result .= '<a href="'.route('inlandOrderSummary2.show', $s->id).'" target="_blank" style="font-size: 12px" class="btn btn-info mr-1 mb-1">'.$s->code.'</a>';
                }
                return $result;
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
                    $result = $result. ' <a href="'.route('ruleInlandBuyContract.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa hợp đồng</a>';
                    // $result = $result. ' <a href="' . route('buyContract2.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa hợp đồng</a>';
                }
                if ($object->canAnnexEdit()) {
                    $result = $result. ' <a href="'.route('ruleInlandBuyContract.annexEdit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa phụ lục</a>';
                }
                if ($object->canAnnex()) {
                    $result = $result. ' <a href="'.route('ruleInlandBuyContract.annex').'?contract_id='.$object->id.'" class="dropdown-item" title="Tạo phụ lục"><i class="fa fa-angle-right"></i> Tạo phụ lục</a>';
                }
				$result = $result. ' <a href="'.route('ruleInlandBuyContract.create').'?copy='.$object->id.'" class="dropdown-item" title="Sao chép"><i class="fa fa-angle-right"></i> Sao chép</a>';
                // $result = $result. ' <a href="' . route('ruleInlandBuyContract.print', $object->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In hợp đồng</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'summaries'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        return view($this->view.'.create', compact(['provinces', 'accounts']));
    }

    public function annex(Request $request) {
        $contracts = ThisModel::where('created_by', Auth::user()->id)
            ->where('type', ThisModel::HOP_DONG)
            ->where('status', 1)
            ->select(['id', 'code'])->get();
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where('company_id', Auth::user()->info->company->id)->get();
        return view($this->view.'.annex', compact(['contracts', 'provinces', 'accounts']));
    }

    public function store(Request $request) {
        $rule = [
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
            'company_account_id' => 'nullable|exists:company_accounts,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.note' => 'nullable|max:255',
            'vat_percent' => 'required|numeric|min:0|max:999999999999',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf|max:10240',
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
            'supplier_id.required' => 'Bắt buộc phải chọn',
            'contract_type.required' => 'Bắt buộc phải chọn',
            'template.required' => 'Bắt buộc phải nhập',
            'deputy_id.required' => 'Bắt buộc phải nhập',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'supplier_bank_id.required' => 'Bắt buộc phải nhập',
            'products.required' => 'Bắt buộc phải chọn',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.not_in' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.max' => 'Không được vượt quá 12 chữ số',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
            'attachments.required' => 'Bắt buộc phải chọn',
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Không hợp lệ',
            'attachments.*.max' => 'File quá lớn',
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

            $company = Auth::user()->info->company;
            $supplier = Supplier::findOrFail($request->supplier_id);
            $object = new ThisModel();
            $object->type = ThisModel::HOP_DONG;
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
            $object->vat_percent = $request->vat_percent;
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

    public function annexStore(Request $request) {
        $rule = [
            'template' => 'required',
            'parent_contract_id' => 'required|exists:rule_inland_buy_contracts,id',
            'status' => 'required|in:2,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.note' => 'nullable|max:255',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf|max:10240',
        ];

        $translate = [
            'contract_type.required' => 'Bắt buộc phải chọn',
            'template.required' => 'Bắt buộc phải nhập',
            'parent_contract_id.required' => 'Bắt buộc phải chọn',
            'products.required' => 'Bắt buộc phải chọn',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.not_in' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.max' => 'Không được vượt quá 12 chữ số',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
            'attachments.required' => 'Bắt buộc phải chọn',
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Không hợp lệ',
            'attachments.*.max' => 'File quá lớn',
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
            $json->message = "Tạo phụ lục thất bại!";
            return Response::json($json);
        }

        $parent = ThisModel::findOrFail($request->parent_contract_id);
        if (!$parent->canAnnex()) {
            $json->success = false;
            $json->message = "Không thể tạo phụ lục cho hợp đồng này!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object = new ThisModel();
            $object->type = ThisModel::PHU_LUC;
            $object->parent_contract_id = $request->parent_contract_id;
            $object->supplier_id = $parent->supplier_id;
            $object->supplier_type = $parent->supplier_type;
            $object->supplier_name = $parent->supplier_name;
            $object->supplier_address = $parent->supplier_address;
            $object->supplier_mobile = $parent->supplier_mobile;
            $object->supplier_fax = $parent->supplier_fax;
            $object->supplier_tax_code = $parent->supplier_tax_code;
            $object->deputy_id = $parent->deputy_id;
            $object->deputy_name = $parent->deputy_name;
            $object->deputy_role = $parent->deputy_role;
            $object->vat_percent = $parent->vat_percent;
            $object->status = $request->status;

            $object->contract_type = 65;
            $object->template = $request->template;

            $object->supplier_bank_id = $parent->supplier_bank_id;
            $object->account_number = $parent->account_number;
            $object->account_name = $parent->account_name;
            $object->bank_name = $parent->bank_name;
            $object->swift_code = $parent->swift_code;
            $object->bic_code = $parent->bic_code;
            $object->iban = $parent->iban;
            $object->bank_address = $parent->bank_address;
            $object->bank_province_id = $parent->bank_province_id;
            $object->bank_branch = $parent->bank_branch;

            $object->company_account_id = $parent->company_account_id;
            $object->company_account_number = $parent->company_account_number;
            $object->company_account_name = $parent->company_account_name;
            $object->company_bank_name = $parent->company_bank_name;
            $object->company_bank_branch = $parent->company_bank_branch;

            $object->company_name = $parent->company_name;
            $object->company_phone = $parent->company_phone;
            $object->company_address = $parent->company_address;
            $object->company_tax_code = $parent->company_tax_code;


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

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Phụ lục của bạn đã được lưu. Bạn cần gửi để phụ lục được xử lý";
            }

            if ($object->status == 2) {
                $object->send();
                $json->message = "Phụ lục của bạn đã được gửi";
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

    public function getDataForAnnex(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canAnnex()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $json->data = ThisModel::getDataForShow($id);
        $json->success = true;
        return Response::json($json);
    }

    public function getForPurchaseInvoice(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canPurchaseInvoice()) {
            return $this->responseErrors('Hợp đồng không hợp lệ');
        };
        $data = ThisModel::getDataForShow($id);
        return $this->responseSuccess($data);
    }

    public function annexEdit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canAnnexEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);
        $contracts = ThisModel::where('created_by', Auth::user()->id)
            ->where('type', ThisModel::HOP_DONG)
            ->where('status', 1)
            ->select(['id', 'code'])->get();
        $provinces = Province::where('nation_id', 1)->where('status', 1)->select(['id', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->get();
        return view($this->view.'.annex_edit', compact(['object', 'provinces', 'accounts', 'contracts']));
    }

    public function annexUpdate(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canAnnexEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'template' => 'required',
            'status' => 'required|in:2,3',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.note' => 'nullable|max:255',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        $translate = [
            'contract_type.required' => 'Bắt buộc phải chọn',
            'template.required' => 'Bắt buộc phải nhập',
            'products.required' => 'Bắt buộc phải chọn',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.not_in' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.max' => 'Không được vượt quá 12 chữ số',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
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
            $json->message = "Sửa phụ lục thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->status = $request->status;
            $object->contract_type = 65;
            $object->template = $request->template;


            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                DB::rollback();
                return Response::json($result);
            }

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Phụ lục của bạn đã được lưu. Bạn cần gửi để phụ lục được xử lý";
            }

            if ($object->status == 2) {
                $object->send();
                $json->message = "Phụ lục của bạn đã được gửi";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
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
            'company_account_id' => 'nullable|exists:company_accounts,id',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.note' => 'nullable|max:255',
            'vat_percent' => 'required|numeric|min:0|max:999999999999',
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
            'contract_type.required' => 'Bắt buộc phải chọn',
            'template.required' => 'Bắt buộc phải nhập',
            'deputy_id.required' => 'Bắt buộc phải nhập',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'company_account_id.required' => 'Bắt buộc phải nhập',
            'supplier_bank_id.required' => 'Bắt buộc phải nhập',
            'products.required' => 'Bắt buộc phải chọn',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.not_in' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.max' => 'Không được vượt quá 12 chữ số',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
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
            $object->vat_percent = $request->vat_percent;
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

            $result = $object->syncDetails($request->products);
            if (!$result->success) {
                DB::rollback();
                return Response::json($result);
            }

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

            $object->approve();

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

    public function printExtraContent(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        if ($request->lang == 'en') $template = ReportTemplate::where('id', ReportTemplate::PLHD_MUA_HANG_EN)->firstOrFail();
        else $template = ReportTemplate::where('id', ReportTemplate::PLHD_MUA_HANG_VI)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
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

	public function getDataForEdit($id) {
        return successResponse('', ThisModel::getDataForEdit($id));
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canDeleteFile()) {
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

    public function checkSupplier(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->result = !!ThisModel::where('supplier_id', $request->supplier_id)->first();
        return Response::json($json);
    }
}
