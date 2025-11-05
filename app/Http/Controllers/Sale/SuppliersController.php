<?php

namespace App\Http\Controllers\Sale;

use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Company;
use App\Model\Customers\SupplierConfigEmployee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Model\Common\Ward;
use App\Model\Common\Hamlet;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupplierContact;
use App\Model\Sale\SupplierVersion;
use App\Model\Sale\SupplierHistory;
use App\Model\Sale\SupplierDeputy;
use App\Model\Sale\SupplierBank;
use \Carbon\Carbon;
use Validator;
use \stdClass;
use Response;
use Auth;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\SuppliersImport;
use App\Http\Controllers\Controller;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;

class SuppliersController extends Controller
{
    use ResponseTrait;
    protected $view = 'sale.suppliers';
    //Lấy danh sách nhà cung cấp
    public function index() {
        $provinces = Province::where('status', 1)->select(['id', 'name'])->get();
        $groups = CustomerGroup::where('status', 1)->select(['id', 'name'])->get();
        return view($this->view.'.index', compact(['groups', 'provinces']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $suppliers = Supplier::searchByFilter($request);

        return Datatables::of($suppliers)
            // ->editColumn('fullname', function ($supplier) {
            //     return '<a href="'. route('supplierShow', $supplier->id) . '" title="Xem chi tiết nhà cung cấp">'.$supplier->fullname.'</a> ';
            // })
            ->editColumn('type', function ($supplier) {
                if ($supplier->type == Supplier::CA_NHAN) {
                    return 'Cá nhân';
                } else if ($supplier->type == Supplier::TO_CHUC) {
                    return 'Tổ chức';
                } else if ($supplier->type == Supplier::NUOC_NGOAI) {
                    return 'Nước ngoài';
                }
            })
            ->editColumn('status', function ($supplier) {
                if ($supplier->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                } else {
                    return '<span class="bg-danger status-span">Khóa</span>';
                }
            })
            ->editColumn('groups', function ($supplier) {
                $result = '<div class="d-flex flex-wrap">';
                foreach($supplier->groups as $group) {
                    $result = $result.'<div class="bg-default supplier-group">'.$group->name.'</div>';
                }
                return $result.'</div>';
            })
            ->editColumn('province', function ($supplier) {
                return $supplier->province ? $supplier->province->name : '';
            })
			->editColumn('buyer', function ($supplier) {
                return $supplier->buyer ? $supplier->buyer->fullname : '';
            })
            ->addColumn('address', function ($supplier) {
                return $supplier->type == Supplier::NUOC_NGOAI ? $supplier->address_text : $supplier->address;
            }, 2)
            ->editColumn('updated_by', function ($supplier) {
                if ($supplier->employee) return $supplier->employee->fullname;
                else return 'Admin';
            }, 3)
            ->addColumn('config', function ($supplier) {
                return '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">
                    <a href="'.route('suppliers.configEmployee', $supplier->id).'" class="dropdown-item" title="Cấu hình nhân viên"><i class="fa fa-angle-right"></i> Nhân viên hãng</a>
                </div></div>';
            })
            ->addColumn('action', function ($supplier) {
                return '<a href="'. route('suppliers.edit', $supplier->id) . '" title="Sửa nhà cung cấp" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('suppliers.delete', $supplier->id) . '" title="Xóa nhà cung cấp" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>'.
                    ' <a href="' . route('suppliers.history', $supplier->id) . '" title="Lịch sử chỉnh sửa nhà cung cấp" class="btn btn-mini btn-danger"> <i class="fa fa-history"></i></a>';
            })
            ->rawColumns(['fullname', 'updated_by', 'status', 'action', 'config', 'groups'])
            ->addIndexColumn()
            ->make(true);
    }

    // Trang tạo mới nhà cung cấp
    public function create()
	{
        $customers = Customer::where('status', 1)->select(['id', 'fullname'])->get();
        $nations = Nation::select(['id', 'name'])->get();
        $groups = CustomerGroup::where('status', '=', '1')->select(['id', 'name'])->get();
		return view($this->view.'.create', compact(['nations', 'groups', 'customers']));
	}

    // Trang sửa nhà cung cấp
	public function edit($id)
	{
        $supplier = Supplier::where('id', $id)
            ->with([
                'contacts', 'deputies', 'groups', 'supplier_banks'
            ])
            ->firstOrFail();

        $nations = Nation::select(['id', 'name'])->get();
        $provinces = Province::where('nation_id', '=', $supplier->nation_id)->select(['id', 'name'])->get();
        $districts = District::where('province_id', '=', $supplier->province_id)->select(['id', 'name'])->get();
        $wards = Ward::where('district_id', '=', $supplier->district_id)->select(['id', 'name'])->get();
        $hamlets = Hamlet::where('ward_id', '=', $supplier->ward_id)->select(['id', 'name'])->get();
        $groups = CustomerGroup::where('status', '=', '1')->select(['id', 'name'])->get();

		return view($this->view.'.edit', compact(['supplier', 'nations', 'provinces', 'districts', 'wards', 'groups', 'hamlets']));
    }

    public function show($id) {
        $supplier = Supplier::where('id', $id)
            ->with(['deputies', 'groups', 'nation', 'province', 'district'])
            ->firstOrFail();
        return view($this->view.'.show', compact(['supplier']));
	}

    // Hàm tạo mới 1 nhà cung cấp
    public function store(Request $request)
    {
        $rules = [
            'fullname' => 'required|max:255',
            'short_name' => 'required|max:255|unique:customers',
            'code' => 'required|max:255|regex:/^[a-zA-Z0-9\-]+$/|unique:customers',
            'type' => 'required|in:1,2,3',
            'groups' => 'required|array|min:1',
            'groups.*' => 'required|exists:customer_groups,id',
            'website' => 'nullable|max:255',
            'email' => ['nullable', 'email', 'max:255', 'unique:customers'],
            'customer_id' => 'nullable|exists:customers,id',
			'buyer_id' => 'nullable|exists:employees,id',
        ];
        if ($request->type == Supplier::CA_NHAN || $request->type == Supplier::TO_CHUC) {
            $rules = array_merge($rules, [
                'nation_id' => 'required|exists:nations,id',
                'province_id' => 'required|exists:provinces,id',
                'district_id' => 'required|exists:districts,id',
                'ward_id' => 'required|exists:wards,id',
                'hamlet_id' => 'nullable|exists:hamlets,id',
                'apartment_number' => 'nullable|max:255',
                'account_number' => 'nullable|max:255',
                'account_name' => 'nullable|max:255',
                'bank_name' => 'nullable|max:255',
                'bank_province_id' => 'nullable|exists:provinces,id',
                'bank_branch' => 'nullable|max:255',
            ]);
        }
        if ($request->type == Supplier::CA_NHAN) {
            $rules = array_merge($rules, [
                'identity_card_number' => ['nullable', 'max:255', 'regex:/^\d+$/', 'unique:customers'],
                'date_of_birth' => ['nullable', 'date'],
                'phones' => ['required', 'array', 'min:1'],
                'phones.*' => ['required', 'uniqueFullnameAndMobile:customers,'.$request->fullname],
            ]);
        } else if ($request->type == Supplier::TO_CHUC) {
            $rules = array_merge($rules, [
                'tax_code' => ['required', 'max:255', 'unique:customers,tax_code', 'regex:/^[A-Za-z0-9-]{1,18}$/'],
                'fax' => 'nullable|max:20',
                'deputies' => ['required', 'array', 'min:1'],
                'deputies.*.name' => ['required', 'max:255'],
                'deputies.*.role' => ['required', 'max:255'],
                'invoice_export_address' => ['required'],
                'contacts' => ['required', 'array', 'min:1'],
                'contacts.*.fullname' => ['required', 'max:255'],
                'contacts.*.identity_card_number' => ['nullable', 'max:255'],
                'contacts.*.date_of_birth' => ['nullable', 'date'],
                'contacts.*.phones' => ['required', 'array', 'min:1'],
                'contacts.*.phones.*' => ['required', 'uniqueSupplierContactPhone'],
                'contacts.*.email' => ['nullable', 'email', 'max:255'],
                'contacts.*.role' => ['required', 'max:255'],
                'contacts.*.account_number' => 'nullable|max:255',
                'contacts.*.account_name' => 'nullable|max:255',
                'contacts.*.bank_name' => 'nullable|max:255',
                'contacts.*.bank_province_id' => 'nullable|exists:provinces,id',
                'contacts.*.bank_branch' => 'nullable|max:255',
                'mobile' => ['nullable', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueFullnameAndMobile:customers,'.$request->fullname],
            ]);
        } else if ($request->type == Supplier::NUOC_NGOAI) {
            $rules = array_merge($rules, [
                'fax' => 'nullable|max:20',
                'address_text' => 'required|max:255',
                'deputies' => ['required', 'array', 'min:1'],
                'deputies.*.name' => ['required', 'max:255'],
                'deputies.*.role' => ['required', 'max:255'],
                'contacts' => ['required', 'array', 'min:1'],
                'contacts.*.fullname' => ['required', 'max:255'],
                'contacts.*.date_of_birth' => ['nullable', 'date'],
                'contacts.*.phones' => ['required', 'array', 'min:1'],
                'contacts.*.phones.*' => ['required', 'uniqueSupplierContactPhone'],
                'contacts.*.email' => ['nullable', 'email', 'max:255'],
                'contacts.*.role' => ['required', 'max:255'],
                'mobile' => ['nullable', 'uniqueFullnameAndMobile:customers,'.$request->fullname],
                'main_banks' => 'required|array|min:1',
                'main_banks.*.bank_name' => 'required|max:255',
                'main_banks.*.account_name' => 'required|max:255',
                'main_banks.*.account_number' => 'required|max:255',
                'main_banks.*.swift_code' => 'required|max:255',
                'main_banks.*.bic_code' => 'nullable|max:255',
                'main_banks.*.iban' => 'nullable|max:255',
                'main_banks.*.address' => 'required|max:255',

                'middle_banks' => 'nullable|array|min:0',
                'middle_banks.*.bank_name' => 'required|max:255',
                'middle_banks.*.account_name' => 'nullable|max:255',
                'middle_banks.*.account_number' => 'nullable|max:255',
                'middle_banks.*.swift_code' => 'required|max:255',
                'middle_banks.*.bic_code' => 'nullable|max:255',
                'middle_banks.*.iban' => 'nullable|max:255',
                'middle_banks.*.address' => 'required|max:255',
            ]);
        }
        $validate = Validator::make(
			$request->all(),
			$rules,
			[
                'fullname.required' => 'Bắt buộc phải nhập',
                'fullname.max' => 'Nhập tối đa 255 ký tự',
                'short_name.required' => 'Bắt buộc phải nhập',
                'short_name.max' => 'Nhập tối đa 255 ký tự',
                'short_name.unique' => 'Đã tồn tại trên hệ thống',
                'code.required' => 'Bắt buộc phải nhập',
                'code.max' => 'Nhập tối đa 255 ký tự',
                'code.regex' => 'Không hợp lệ',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'type.required' => 'Bắt buộc phải nhập',
                'type.in' => 'Không hợp lệ',
                'groups.required' => 'Bắt buộc phải nhập',
                'groups.array' => 'Không hợp lệ',
                'groups.min' => 'Bắt buộc phải nhập',
                'groups.*.required' => 'Bắt buộc phải nhập',
                'groups.*.exists' => 'Không tồn tại trên hệ thống',
                'identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                'identity_card_number.unique' => 'Đã tồn tại trên hệ thống',
                'identity_card_number.regex' => 'Không hợp lệ',
                'email.email' => 'Không hợp lệ',
                'email.max' => 'Nhập tối đa 255 ký tự',
                'email.unique' => 'Đã tồn tại trên hệ thống',
                'mobile.required' => 'Bắt buộc phải nhập',
                'mobile.regex' => 'Không hợp lệ',
                'mobile.unique' => 'Đã tồn tại trên hệ thống',
                'phones.required' => 'Cần ít nhất một số điện thoại',
                'phones.array' => 'Không hợp lệ',
                'phones.min' => 'Cần ít nhất một số điện thoại',
                'phones.*.required' => 'Bắt buộc phải nhập',
                'phones.*.regex' => 'Không hợp lệ',
                'date_of_birth.date' => 'Không hợp lệ',
                'tax_code.required' => 'Bắt buộc phải nhập',
                'tax_code.max' => 'Nhập tối đa 255 ký tự',
                'tax_code.unique' => 'Đã tồn tại trên hệ thống',
                'tax_code.regex' => 'Không hợp lệ',
                'fax.max' => 'Nhập tối đa 20 ký tự',
                'deputies.required' => 'Bắt buộc phải nhập',
                'deputies.array' => 'Không hợp lệ',
                'deputies.min' => 'Bắt buộc phải nhập',
                'deputies.*.name.required' => 'Bắt buộc phải nhập',
                'deputies.*.name.max' => 'Nhập tối đa 255 ký tự',
                'deputies.*.role.required' => 'Bắt buộc phải nhập',
                'deputies.*.role.max' => 'Nhập tối đa 255 ký tự',
                'invoice_export_address.required' => 'Bắt buộc phải nhập',
                'nation_id.required' => 'Bắt buộc phải nhập',
                'nation_id.exists' => 'Không tồn tại trên hệ thống',
                'province_id.required' => 'Bắt buộc phải nhập',
                'province_id.exists' => 'Không tồn tại trên hệ thống',
                'district_id.required' => 'Bắt buộc phải nhập',
                'district_id.exists' => 'Không tồn tại trên hệ thống',
                'ward_id.required' => 'Bắt buộc phải nhập',
                'ward_id.exists' => 'Không tồn tại trên hệ thống',
                'hamlet_id.exists' => 'Không tồn tại trên hệ thống',
                'apartment_number.max' => 'Nhập tối đa 255 ký tự',
                'account_number.max' => 'Nhập tối đa 255 ký tự',
                'account_name.max' => 'Nhập tối đa 255 ký tự',
                'bank_name.max' => 'Nhập tối đa 255 ký tự',
                'bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'bank_branch.max' => 'Nhập tối đa 255 ký tự',
                'website.max' => 'Nhập tối đa 255 ký tự',
                'contacts.required' => 'Bắt buộc phải nhập',
                'contacts.array' => 'Không hợp lệ',
                'contacts.min' => 'Bắt buộc phải nhập',
                'contacts.*.fullname.required' => 'Bắt buộc phải nhập',
                'contacts.*.fullname.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.date_of_birth.date' => 'Không hợp lệ',
                'contacts.*.phones.required' => 'Cần ít nhất một số điện thoại',
                'contacts.*.phones.array' => 'Không hợp lệ',
                'contacts.*.phones.min' => 'Cần ít nhất một số điện thoại',
                'contacts.*.phones.*.required' => 'Bắt buộc phải nhập',
                'contacts.*.phones.*.regex' => 'Không hợp lệ',
                'contacts.*.email.email' => 'Không hợp lệ',
                'contacts.*.email.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.role.required' => 'Bắt buộc phải nhập',
                'contacts.*.role.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.account_number.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.account_name.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.bank_name.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'contacts.*.bank_branch.max' => 'Nhập tối đa 255 ký tự',
                'address_text.required' => 'Bắt buộc phải nhập',
                'main_banks.required' => 'Bắt buộc phải nhập',
                'main_banks.min' => 'Bắt buộc phải nhập',
                'main_banks.*.bank_name.required' => 'Bắt buộc phải nhập',
                'main_banks.*.account_name.required' => 'Bắt buộc phải nhập',
                'main_banks.*.account_number.required' => 'Bắt buộc phải nhập',
                'main_banks.*.swift_code.required' => 'Bắt buộc phải nhập',
                'main_banks.*.swift_code.regex' => 'Không hợp lệ',
                'main_banks.*.bic_code.required' => 'Bắt buộc phải nhập',
                'main_banks.*.bic_code.regex' => 'Không hợp lệ',
                'main_banks.*.iban.required' => 'Bắt buộc phải nhập',
                'main_banks.*.iban.regex' => 'Không hợp lệ',
                'main_banks.*.address.required' => 'Bắt buộc phải nhập',

                'middle_banks.*.bank_name.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.account_name.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.account_number.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.swift_code.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.swift_code.regex' => 'Không hợp lệ',
                'middle_banks.*.bic_code.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.bic_code.regex' => 'Không hợp lệ',
                'middle_banks.*.iban.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.iban.regex' => 'Không hợp lệ',
                'middle_banks.*.address.required' => 'Bắt buộc phải nhập',
			]
		);

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo nhà cung cấp thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            if ($request->customer_id) {
                $supplier = Customer::query()->find($request->customer_id);
            } else {
                $supplier = new Supplier();
                $supplier->is_customer = false;
            }


            $supplier->is_supplier = true;
            if ($request->type == Supplier::CA_NHAN || $request->type == Supplier::TO_CHUC) {
                $supplier->nation_id = $request->nation_id;
                $supplier->province_id = $request->province_id;
                $supplier->district_id = $request->district_id;
                $supplier->ward_id = $request->ward_id;
                $supplier->hamlet_id = $request->hamlet_id;
                $supplier->apartment_number = $request->apartment_number;
                $supplier->account_number = $request->account_number;
                $supplier->account_name = $request->account_name;
                $supplier->bank_name = $request->bank_name;
                $supplier->bank_province_id = $request->bank_province_id;
                $supplier->bank_branch = $request->bank_branch;
            }

            if ($request->type == Supplier::CA_NHAN) {
                $supplier->identity_card_number = $request->identity_card_number;
                $supplier->date_of_birth = Carbon::parse($request->date_of_birth);
                $supplier->mobile = join(', ', $request->phones);
            } else if ($request->type == Supplier::TO_CHUC) {
                $supplier->tax_code = $request->tax_code;
                $supplier->fax = $request->fax;
                $supplier->invoice_export_address = $request->invoice_export_address;
                $supplier->mobile = $request->mobile;

            } else if ($request->type == Supplier::NUOC_NGOAI) {
                $supplier->fax = $request->fax;
                $supplier->mobile = $request->mobile;
                $supplier->address_text = $request->address_text;
            }

            foreach ($supplier->ignorePropertiesOnType[$request->type] as $key) {
                $supplier[$key] = null;
            }

            $supplier->customer_type = $request->type;
            $supplier->code = $request->code;
            $supplier->fullname = $request->fullname;
            $supplier->short_name = $request->short_name;
            $supplier->email = $request->email;
            $supplier->website = $request->website;
            $supplier->note = $request->note;
            $supplier->status = 1;
//            $supplier->customer_id = $request->customer_id;
			$supplier->buyer_id = $request->buyer_id;

            $supplier->is_customer = $request->is_customer == 'true' ? 1 : 0;

            $supplier->save();

            $supplier->groups()->sync($request->groups);

            if ($supplier->type == Supplier::TO_CHUC || $supplier->type == Supplier::NUOC_NGOAI) {
                $supplier->syncContacts($request->contacts);
                $supplier->syncDeputies($request->deputies);
            }

            if ($supplier->type == Supplier::NUOC_NGOAI) {
                $supplier->syncBanks($request->main_banks, true);
                $supplier->syncBanks($request->middle_banks, false);
            }

            DB::commit();

            $data = Supplier::where('id', $supplier->id)->select(['id', 'fullname', 'customer_type', 'nation_id', 'province_id', 'district_id', 'ward_id', 'hamlet_id', 'apartment_number', 'email', 'mobile'])
                ->with([
                    'nation', 'province', 'district', 'ward', 'hamlet', 'contacts',
                ])->first();
            $data->address = $data->address;
            $json->success = true;
            $json->data = $data;
            $json->message = "Tạo nhà cung cấp thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";

            return Response::json($json);
        }
    }

    // Hàm sửa nhà cung cấp
    public function update(Request $request, $id) {
        $rules = [
            'fullname' => 'required|max:255',
            'short_name' => 'required|max:255|unique:customers,short_name,'.$id,
            'code' => 'required|max:255|regex:/^[a-zA-Z0-9\-]+$/|unique:customers,code,'.$id,
            'type' => 'required|in:1,2,3',
            'groups' => 'required|array|min:1',
            'groups.*' => 'required|exists:customer_groups,id',
            'website' => 'nullable|max:255',
            'email' => ['nullable', 'email', 'max:255', 'unique:customers,email,'.$id],
			'buyer_id' => 'nullable|exists:employees,id',
        ];
        if ($request->type == Supplier::CA_NHAN || $request->type == Supplier::TO_CHUC) {
            $rules = array_merge($rules, [
                'nation_id' => 'required|exists:nations,id',
                'province_id' => 'required|exists:provinces,id',
                'district_id' => 'required|exists:districts,id',
                'ward_id' => 'required|exists:wards,id',
                'hamlet_id' => 'nullable|exists:hamlets,id',
                'apartment_number' => 'nullable|max:255',
                'account_number' => 'nullable|max:255',
                'account_name' => 'nullable|max:255',
                'bank_name' => 'nullable|max:255',
                'bank_province_id' => 'nullable|exists:provinces,id',
                'bank_branch' => 'nullable|max:255',
            ]);
        }
        if ($request->type == Supplier::CA_NHAN) {
            $rules = array_merge($rules, [
                'identity_card_number' => ['nullable', 'max:255', 'regex:/^\d+$/', 'unique:customers,identity_card_number,'.$id],
                'date_of_birth' => ['nullable', 'date'],
                'phones' => ['required', 'array', 'min:1'],
                'phones.*' => ['required', 'uniqueFullnameAndMobile:customers,'.$request->fullname.','.$id],
            ]);
        } else if ($request->type == Supplier::TO_CHUC) {
            $rules = array_merge($rules, [
                'tax_code' => ['required', 'max:255', 'unique:customers,tax_code,'.$id, 'regex:/^[A-Za-z0-9-]{1,18}$/'],
                'fax' => 'nullable|max:20',
                'deputies' => ['required', 'array', 'min:1'],
                'deputies.*.name' => ['required', 'max:255'],
                'deputies.*.role' => ['required', 'max:255'],
                'invoice_export_address' => ['required'],
                'contacts' => ['required', 'array', 'min:1'],
                'contacts.*.fullname' => ['required', 'max:255'],
                'contacts.*.identity_card_number' => ['nullable', 'max:255'],
                'contacts.*.date_of_birth' => ['nullable', 'date'],
                'contacts.*.phones' => ['required', 'array', 'min:1'],
                'contacts.*.phones.*' => ['required', 'uniqueSupplierContactPhone:'.$id],
                'contacts.*.email' => ['nullable', 'email', 'max:255'],
                'contacts.*.role' => ['required', 'max:255'],
                'contacts.*.account_number' => 'nullable|max:255',
                'contacts.*.account_name' => 'nullable|max:255',
                'contacts.*.bank_name' => 'nullable|max:255',
                'contacts.*.bank_province_id' => 'nullable|exists:provinces,id',
                'contacts.*.bank_branch' => 'nullable|max:255',
                'mobile' => ['nullable', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueFullnameAndMobile:customers,'.$request->fullname.','.$id],
            ]);
        } else if ($request->type == Supplier::NUOC_NGOAI) {
            $rules = array_merge($rules, [
                'fax' => 'nullable|max:20',
                'deputies' => ['required', 'array', 'min:1'],
                'address_text' => 'required|max:255',
                'deputies.*.name' => ['required', 'max:255'],
                'deputies.*.role' => ['required', 'max:255'],
                'contacts' => ['required', 'array', 'min:1'],
                'contacts.*.fullname' => ['required', 'max:255'],
                'contacts.*.date_of_birth' => ['nullable', 'date'],
                'contacts.*.phones' => ['required', 'array', 'min:1'],
                'contacts.*.phones.*' => ['required', 'uniqueSupplierContactPhone:'.$id],
                'contacts.*.email' => ['nullable', 'email', 'max:255'],
                'contacts.*.role' => ['required', 'max:255'],
                'mobile' => ['nullable', 'uniqueFullnameAndMobile:customers,'.$request->fullname.','.$id],
                'main_banks' => 'required|array|min:1',
                'main_banks.*.bank_name' => 'required|max:255',
                'main_banks.*.account_name' => 'required|max:255',
                'main_banks.*.account_number' => 'required|max:255',
                'main_banks.*.swift_code' => 'required|max:255',
                'main_banks.*.bic_code' => 'nullable|max:255',
                'main_banks.*.iban' => 'nullable|max:255',
                'main_banks.*.address' => 'required|max:255',

                'middle_banks' => 'nullable|array|min:0',
                'middle_banks.*.bank_name' => 'required|max:255',
                'middle_banks.*.account_name' => 'nullable|max:255',
                'middle_banks.*.account_number' => 'nullable|max:255',
                'middle_banks.*.swift_code' => 'required|max:255',
                'middle_banks.*.bic_code' => 'nullable|max:255',
                'middle_banks.*.iban' => 'nullable|max:255',
                'middle_banks.*.address' => 'required|max:255',
            ]);
        }
        $validate = Validator::make(
			$request->all(),
			$rules,
			[
                'fullname.required' => 'Bắt buộc phải nhập',
                'fullname.max' => 'Nhập tối đa 255 ký tự',
                'short_name.required' => 'Bắt buộc phải nhập',
                'short_name.max' => 'Nhập tối đa 255 ký tự',
                'short_name.unique' => 'Đã tồn tại trên hệ thống',
                'code.required' => 'Bắt buộc phải nhập',
                'code.max' => 'Nhập tối đa 255 ký tự',
                'code.regex' => 'Không hợp lệ',
                'code.unique' => 'Đã tồn tại trên hệ thống',
                'type.required' => 'Bắt buộc phải nhập',
                'type.in' => 'Không hợp lệ',
                'groups.array' => 'Không hợp lệ',
                'groups.min' => 'Bắt buộc phải nhập',
                'groups.*.required' => 'Bắt buộc phải nhập',
                'groups.*.exists' => 'Không tồn tại trên hệ thống',
                'identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                'identity_card_number.unique' => 'Đã tồn tại trên hệ thống',
                'identity_card_number.regex' => 'Không hợp lệ',
                'gara_name.max' => 'Chỉ nhập tối đa 255 ký tự',
                'email.email' => 'Không hợp lệ',
                'email.max' => 'Nhập tối đa 255 ký tự',
                'email.unique' => 'Đã tồn tại trên hệ thống',
                'mobile.required' => 'Bắt buộc phải nhập',
                'mobile.regex' => 'Không hợp lệ',
                'mobile.unique' => 'Đã tồn tại trên hệ thống',
                'phones.required' => 'Cần ít nhất một số điện thoại',
                'phones.array' => 'Không hợp lệ',
                'phones.min' => 'Cần ít nhất một số điện thoại',
                'phones.*.required' => 'Bắt buộc phải nhập',
                'phones.*.regex' => 'Không hợp lệ',
                'date_of_birth.date' => 'Không hợp lệ',
                'tax_code.required' => 'Bắt buộc phải nhập',
                'tax_code.max' => 'Nhập tối đa 255 ký tự',
                'tax_code.unique' => 'Đã tồn tại trên hệ thống',
                'tax_code.regex' => 'Không hợp lệ',
                'fax.max' => 'Nhập tối đa 20 ký tự',
                'deputies.required' => 'Bắt buộc phải nhập',
                'deputies.array' => 'Không hợp lệ',
                'deputies.min' => 'Bắt buộc phải nhập',
                'deputies.*.name.required' => 'Bắt buộc phải nhập',
                'deputies.*.name.max' => 'Nhập tối đa 255 ký tự',
                'deputies.*.role.required' => 'Bắt buộc phải nhập',
                'deputies.*.role.max' => 'Nhập tối đa 255 ký tự',
                'invoice_export_address.required' => 'Bắt buộc phải nhập',
                'nation_id.required' => 'Bắt buộc phải nhập',
                'nation_id.exists' => 'Không tồn tại trên hệ thống',
                'province_id.required' => 'Bắt buộc phải nhập',
                'province_id.exists' => 'Không tồn tại trên hệ thống',
                'district_id.required' => 'Bắt buộc phải nhập',
                'district_id.exists' => 'Không tồn tại trên hệ thống',
                'ward_id.required' => 'Bắt buộc phải nhập',
                'ward_id.exists' => 'Không tồn tại trên hệ thống',
                'hamlet_id.exists' => 'Không tồn tại trên hệ thống',
                'apartment_number.max' => 'Nhập tối đa 255 ký tự',
                'account_number.max' => 'Nhập tối đa 255 ký tự',
                'account_name.max' => 'Nhập tối đa 255 ký tự',
                'bank_name.max' => 'Nhập tối đa 255 ký tự',
                'bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'bank_branch.max' => 'Nhập tối đa 255 ký tự',
                'website.max' => 'Nhập tối đa 255 ký tự',
                'contacts.required' => 'Bắt buộc phải nhập',
                'contacts.array' => 'Không hợp lệ',
                'contacts.min' => 'Bắt buộc phải nhập',
                'contacts.*.fullname.required' => 'Bắt buộc phải nhập',
                'contacts.*.fullname.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.date_of_birth.date' => 'Không hợp lệ',
                'contacts.*.phones.required' => 'Cần ít nhất một số điện thoại',
                'contacts.*.phones.array' => 'Không hợp lệ',
                'contacts.*.phones.min' => 'Cần ít nhất một số điện thoại',
                'contacts.*.phones.*.required' => 'Bắt buộc phải nhập',
                'contacts.*.phones.*.regex' => 'Không hợp lệ',
                'contacts.*.email.email' => 'Không hợp lệ',
                'contacts.*.email.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.role.required' => 'Bắt buộc phải nhập',
                'contacts.*.role.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.account_number.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.account_name.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.bank_name.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'contacts.*.bank_branch.max' => 'Nhập tối đa 255 ký tự',
                'address_text.required' => 'Bắt buộc phải nhập',
                'main_banks.required' => 'Bắt buộc phải nhập',
                'main_banks.min' => 'Bắt buộc phải nhập',
                'main_banks.*.bank_name.required' => 'Bắt buộc phải nhập',
                'main_banks.*.account_name.required' => 'Bắt buộc phải nhập',
                'main_banks.*.account_number.required' => 'Bắt buộc phải nhập',
                'main_banks.*.swift_code.required' => 'Bắt buộc phải nhập',
                'main_banks.*.swift_code.regex' => 'Không hợp lệ',
                'main_banks.*.bic_code.required' => 'Bắt buộc phải nhập',
                'main_banks.*.bic_code.regex' => 'Không hợp lệ',
                'main_banks.*.iban.required' => 'Bắt buộc phải nhập',
                'main_banks.*.iban.regex' => 'Không hợp lệ',
                'main_banks.*.address.required' => 'Bắt buộc phải nhập',

                'middle_banks.*.bank_name.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.account_name.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.account_number.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.swift_code.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.swift_code.regex' => 'Không hợp lệ',
                'middle_banks.*.bic_code.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.bic_code.regex' => 'Không hợp lệ',
                'middle_banks.*.iban.required' => 'Bắt buộc phải nhập',
                'middle_banks.*.iban.regex' => 'Không hợp lệ',
                'middle_banks.*.address.required' => 'Bắt buộc phải nhập',
			]
		);

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa nhà cung cấp thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $supplier = Supplier::getDataForHistory($id);

            $version = SupplierVersion::create([
                'supplier_id' => $supplier->id,
                'data'=> json_encode($supplier)
            ]);

            if ($request->type == Supplier::CA_NHAN || $request->type == Supplier::TO_CHUC) {
                $supplier->nation_id = $request->nation_id;
                $supplier->province_id = $request->province_id;
                $supplier->district_id = $request->district_id;
                $supplier->ward_id = $request->ward_id;
                $supplier->hamlet_id = $request->hamlet_id;
                $supplier->apartment_number = $request->apartment_number;
                $supplier->account_number = $request->account_number;
                $supplier->account_name = $request->account_name;
                $supplier->bank_name = $request->bank_name;
                $supplier->bank_province_id = $request->bank_province_id;
                $supplier->bank_branch = $request->bank_branch;
            }

            if ($request->type == Supplier::CA_NHAN) {
                $supplier->identity_card_number = $request->identity_card_number;
                $supplier->date_of_birth = $request->date_of_birth;
                $supplier->mobile = join(', ', $request->phones);
            } else if ($request->type == Supplier::TO_CHUC) {
                $supplier->tax_code = $request->tax_code;
                $supplier->fax = $request->fax;
                $supplier->invoice_export_address = $request->invoice_export_address;
                $supplier->mobile = $request->mobile;
            } else if ($request->type == Supplier::NUOC_NGOAI) {
                $supplier->fax = $request->fax;
                $supplier->mobile = $request->mobile;
                $supplier->address_text = $request->address_text;
            }

            foreach ($supplier->ignorePropertiesOnType[$request->type] as $key) {
                $supplier[$key] = null;
            }

            $supplier->code = $request->code;
            $supplier->customer_type = $request->type;
            $supplier->fullname = $request->fullname;
            $supplier->short_name = $request->short_name;
            $supplier->email = $request->email;
            $supplier->website = $request->website;
			$supplier->buyer_id = $request->buyer_id;
            $supplier->note = $request->note;
            $supplier->status = 1;

            $supplier->saveHistory($version->id);


            $supplier->is_customer = $request->is_customer == 'true' ? 1 : 0;

            $supplier->save();

            $old_groups = $supplier->groups()->pluck('customer_groups.id')->toArray();

            if (!array_equal($old_groups, $request->groups)) {
                $old_group_values = join(", ", CustomerGroup::whereIn('id', $old_groups)->pluck('name')->toArray());
                $new_group_values = join(", ", CustomerGroup::whereIn('id', $request->groups)->pluck('name')->toArray());
                Supplier::createHistoryRecord(
                    "suppliers", $version->id, "groups",
                    $old_group_values, $new_group_values, 1, $supplier->id
                );
            }

            $supplier->groups()->sync($request->groups);

            if ($request->type == Supplier::TO_CHUC || $request->type == Supplier::NUOC_NGOAI) {
                // $contact_olds = [];
                // $contact_news = [];
                    // foreach ($supplier->contacts as $item) {
                    //     $item_contact = [
                    //         'fullname' => $item->fullname,
                    //         'date_of_birth' => $item->date_of_birth,
                    //         'phones' => $item->phones,
                    //         'email' => $item->email,
                    //         'identity_card_number' => $item->identity_card_number,
                    //         'role' => $item->role,
                    //         'account_number' => $item->account_number,
                    //         'account_name' => $item->account_name,
                    //         'bank_name' => $item->bank_name,
                    //         'bank_province_id' => $item->bank_province_id,
                    //         'bank_branch' => $item->bank_branch
                    //     ];
                    //     array_push($contact_olds, $item_contact);
                    // }

                    // foreach ($request->contacts as $item) {
                    //     $contact_new = [
                    //         'fullname' => $item['fullname'],
                    //         'date_of_birth' => $item['date_of_birth'],
                    //         'phones' => join(", ", $item['phones']),
                    //         'email' => $item['email'],
                    //         'identity_card_number' => $item['identity_card_number'],
                    //         'role' => $item['role'],
                    //         'account_number' => isset($item['account_number']) ? $item['account_number'] : "",
                    //         'account_name' => isset($item['account_name']) ? $item['account_name'] : "",
                    //         'bank_name' => isset($item['bank_name']) ? $item['bank_name'] : "",
                    //         'bank_province_id' => isset($item['bank_province_id']) ? $item['bank_province_id'] : "",
                    //         'bank_branch' => isset($item['bank_branch']) ? $item['bank_branch'] : ""
                    //     ];

                    //     array_push($contact_news, $contact_new);
                    // }
                    // // Lưu lịch sử
                    // if(!array_equal_assoc($contact_olds, $contact_news)){
                    //     Supplier::createHistoryRecord(
                    //         "supplier_contacts", $version->id, "supplier_contacts",
                    //         json_encode($contact_olds), json_encode($contact_news), 1, $supplier->id
                    //     );
                    // }
                $supplier->syncContacts($request->contacts);

                $deputy_olds = [];
                $deputy_news = [];
                if ($request->deputies != null) {
                    foreach ($supplier->deputies as $item) {
                        $item_deputy = [
                            'name' => $item->name,
                            'role' => $item->role,
                            'supplier_id' => $item->supplier_id,
                        ];
                        array_push($deputy_olds, $item_deputy);
                    }

                    foreach ($request->deputies as $item) {
                        $deputy_new = [
                            'name' => $item['name'],
                            'role' => $item['role'],
                            'supplier_id' => $supplier->id,
                        ];

                        array_push($deputy_news, $deputy_new);
                    }
                    // Lưu lịch sử
                    if(!array_equal_assoc($deputy_olds, $deputy_news)){
                        Supplier::createHistoryRecord(
                            "supplier_deputies", $version->id, "supplier_deputies",
                            json_encode($deputy_olds), json_encode($deputy_news), 1, $supplier->id
                        );
                    }
                    $supplier->syncDeputies($request->deputies);
                }
            } else {
                SupplierContact::where('supplier_id', '=', $supplier->id)->delete();
                SupplierDeputy::where('supplier_id', '=', $supplier->id)->delete();
            }

            if ($request->type == Supplier::NUOC_NGOAI) {
                /** @var Supplier $supplier  */
                $supplier->createHistoryBanks($request->main_banks, $version, true);
                $supplier->createHistoryBanks($request->middle_banks, $version, false);
                $supplier->syncBanks($request->main_banks, true);
                $supplier->syncBanks($request->middle_banks, false);
            } else {
                SupplierBank::where('supplier_id', '=', $supplier->id)->delete();
            }

            $history = SupplierHistory::where('supplier_version_id', $version->id)->first();

            if(!$history) $version->delete();

            DB::commit();

            $json->success = true;
            $json->message = "Sửa nhà cung cấp thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";

            return Response::json($json);
        }
    }




    //    Hàm xóa nhà cung cấp
    public function delete($id)
    {
        $supplier = Supplier::findOrFail($id);
        if ($supplier->canDelete()) {
            $supplier->status = 0;
            $supplier->save();
            $message = array(
                "message" => "Xóa nhà cung cấp thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể xóa",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('suppliers.index')->with($message);
    }

    // Import Excel
	public function importExcel(Request $request) {
		$validate = Validator::make(
			$request->all(),
			[
                'file' => 'required|file|mimes:xlsx,xls',
			],
			[
				'file.required' => 'Không được để trống',
				'file.file' => 'Không hợp lệ',
				'file.mimes' => 'Không hợp lệ',
			]
		);

		$json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
			$import = new SuppliersImport;
			Excel::import($import, $request->file('file'));

            DB::commit();

            $json->success = true;
            $json->details = [
                'import' => $import->getImportCount(),
                'skip' => $import->getSkipCount(),
                'invalid' => $import->getInvalidCount(),
                'invalid_rows' => $import->getInvalidRows(),
            ];
            $json->message = "Import thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    // Xuất Excel
    public function exportExcel() {
        return (new FastExcel(Supplier::with(['nation', 'province', 'district', 'ward', 'hamlet'])->get()))->download('suppliers.xlsx', function ($supplier) {
            return [
                'Mã KH' => $supplier->code,
                'Tên KH' => $supplier->fullname,
                'Đối tượng' => $supplier->type == 1 ? 'Cá nhân' : 'Tổ chức',
                'Địa chỉ' => $supplier->address,
                'Trạng thái' => $supplier->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(Supplier::with(['nation', 'province', 'district', 'ward', 'hamlet'])->get()))->download('suppliers.csv', function ($supplier) {
            return [
                'Mã KH' => $supplier->code,
                'Tên KH' => $supplier->fullname,
                'Đối tượng' => $supplier->type == 1 ? 'Cá nhân' : 'Tổ chức',
                'Địa chỉ' => $supplier->address,
                'Trạng thái' => $supplier->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $suppliers = Supplier::with(['nation', 'province', 'district', 'ward', 'hamlet'])->get();
        $pdf = PDF::loadView($this->view.'.pdf', compact('suppliers'));
        return $pdf->download('suppliers.pdf');
    }

    public function history($id) {
        $supplierVersion = SupplierVersion::where('supplier_versions.supplier_id', $id)
            ->with(['employee_create' => function ($query) {
                $query->with(['info' => function ($q) {
                    $q->select(['id', 'fullname', 'image']);
                }])->select(['id', 'image', 'employee_info_id']);
            }, 'histories'])->orderBy('created_at', 'DESC')->get();

        return view($this->view.'.history', compact('supplierVersion'));
    }

    public function version($id) {
        $supplierVersion = SupplierVersion::findOrFail($id);
        $supplier = json_decode($supplierVersion->data);

        $nations = Nation::select(['id', 'name'])->get();
        $provinces = Province::where('nation_id', '=', $supplier->nation_id)->select(['id', 'name'])->get();
        $districts = District::where('province_id', '=', $supplier->province_id)->select(['id', 'name'])->get();
        $wards = Ward::where('district_id', '=', $supplier->district_id)->select(['id', 'name'])->get();
        $hamlets = Hamlet::where('ward_id', '=', $supplier->ward_id)->select(['id', 'name'])->get();
        $groups = CustomerGroup::where('status', '=', '1')->select(['id', 'name'])->get();
        return view($this->view.'.version', compact(['supplier','nations', 'provinces', 'districts', 'wards', 'hamlets', 'groups']));
    }

    public function getData(Request $request, $id) {
        $json = new stdClass();
        $json->success = true;
        $json->data = Supplier::getData($id);
        return Response::json($json);
    }

    public function getDataSupplier($id)
    {
        $json = new stdClass();
        $json->success = true;
        $supplier = Supplier::query()->where('id', $id)->with('bank_province', 'supplier_banks')->first();
        list($status, $message, $data) = $supplier->getPaymentMoney();
        $json->success = $status;
        $json->message = $message;
        $supplier->payment_money = $data;
        $json->data = $supplier;
        return Response::json($json);
    }

    public function searchSuppliersByKeywords(Request $request)
    {
        $customers = Supplier::searchSupplierByKeywords($request->keywords);
        return $this->responseSuccess($customers);
    }

    public function searchSuppliersNationByKeywords(Request $request)
    {
        $customers = Supplier::searchSupplierNationByKeywords($request->keywords);
        return $this->responseSuccess($customers);
    }

    public function configEmployee($id)
    {
        return view('catalogs.suppliers.config_employee', compact('id'));
    }

    public function configEmployeeUpdate(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'company_id' => 'required',
                'buyer_id' => 'required',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật thất bại!',$validate->errors());
        }

        SupplierConfigEmployee::query()->where([
            'supplier_id' => $id,
            'company_id' => $request->company_id
        ])->delete();

        $item = new SupplierConfigEmployee();
        $item->supplier_id = $id;
        $item->company_id = $request['company_id'];
        $item->buyer_id = $request['buyer_id'] ?? 0;
        $item->save();
        return $this->responseSuccess('Cập nhật thành công!');
    }


    public function configEmployeeSearchData(Request $request, $id)
    {
        $query = SupplierConfigEmployee::query()->where('supplier_id', $id);

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }
        $configs = $query->get()->groupBy('company_id')->toArray();

        $company_query = Company::query()->where('status', 1);
        if ($request->company_id) {
            $company_query->where('id', $request->company_id);
        }
        $companies = $company_query->get();
        $result = [];
        foreach ($companies as $company) {
            $config = $configs[$company->id][0] ?? [];
            $config['company_name'] = $company->name;
            $config['company_id'] = $company->id;
            $result[] = $config;
        }
        return $this->responseSuccess($result);
    }

    public function getBuyer(Request $request) {
        $user = auth()->user();
        $buyer = SupplierConfigEmployee::query()->with('buyer.info')->where([
            'company_id' => $user->info->company->id,
            'supplier_id' => $request->supplier_id
        ])->first()->buyer ?? null;

        return $this->responseSuccess($buyer);
    }
}
