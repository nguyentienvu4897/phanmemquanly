<?php

namespace App\Http\Controllers\Sale;

use App\Helpers\CmcS3Helper;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\DeclareLimitDebt;
use App\Model\Common\Serial;
use App\Model\Customers\CustomerGallery;
use App\Model\Customers\CustomerVideo;
use App\Model\Sale\EquipmentOld;
use App\Model\Sale\ExternalEquipment;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\ProductExportRequestDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Rap2hpoutre\FastExcel\FastExcel;
use PDF;
use App\Model\Sale\Customer;
use App\Employee;
use App\Model\Sale\CustomerContact;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\District;
use App\Model\Common\Ward;
use App\Model\Common\Hamlet;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\CustomerRegister;
use App\Model\Sale\CustomerVersion;
use App\Model\Sale\CustomerHistory;
use App\Model\Sale\CustomerDeputy;
use App\Model\Sale\DeliveryPlace;
use \Carbon\Carbon;
use Validator;
use \stdClass;
use Response;
use Auth;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\ExcelImports\CustomersImport;
use App\Http\Controllers\Controller;
use App\Model\Accounting\BankBranch;
use App\Model\Common\VehicleManufact;
use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\CustomerHasBankAccount;
use App\Model\Sale\CustomerHasVehicleManufact;
use App\Model\Sale\Firm\Quotation\FirmQuotation;

use function GuzzleHttp\Promise\all;

class CustomersController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.customers';

    //Lấy danh sách khách hàng
    public function index()
    {
        $provinces = Province::where('status', 1)->select(['id', 'name'])->get();
        $groups = CustomerGroup::where('status', 1)->select(['id', 'name'])->get();
        $created_by = Employee::getAll();

        return view($this->view . '.index', compact(['groups', 'provinces', 'created_by']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $customers = Customer::searchByFilter($request);

        return Datatables::of($customers)
            ->editColumn('fullname', function ($customer) {
                return '<a href="' . route('customerManager', $customer->id) . '" title="Xem chi tiết khách hàng">' . $customer->fullname . '</a> ';
            })
            ->editColumn('name', function ($customer) {
                return $customer->fullname;
            })
            ->editColumn('customer_type', function ($customer) {
                if ($customer->customer_type == 1) {
                    return 'Cá nhân';
                } else if ($customer->customer_type == 2) {
                    return 'Tổ chức';
                }
            })
            ->editColumn('tax_code', function ($customer) {
                if ($customer->customer_type == 1) {
                    return $customer->mobile;
                } else {
                    return $customer->tax_code;
                }
            })
            ->editColumn('status', function ($customer) {
                if ($customer->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                } else {
                    return '<span class="bg-danger status-span">Khóa</span>';
                }
            })
            ->editColumn('customer_groups', function ($customer) {
                $result = '<div class="d-flex flex-wrap">';
                foreach ($customer->customer_groups as $group) {
                    $result = $result . '<div class="bg-default customer-group">' . $group->name . '</div>';
                }
                return $result . '</div>';
            })
            ->addColumn('parent_company', function ($customer) {
                return $customer->parent ? $customer->parent->fullname : '';
            })
            ->addColumn('vehicle_manufact', function ($customer) {
                if ($customer->customer_vehicle_manufacts->count() > 0) {
                    $result = '<div class="d-flex flex-wrap">';
                    foreach ($customer->customer_vehicle_manufacts as $vehicle_manufact) {
                        $result = $result . '<div class="bg-default customer-group">' . $vehicle_manufact->name . '</div>';
                    }
                    return $result . '</div>';
                }
                return '';
            })
            ->editColumn('province', function ($customer) {
                return $customer->province ? $customer->province->name : '';
            })
            ->addColumn('address', function ($customer) {
                return $customer->address;
            }, 2)
            ->editColumn('updated_by', function ($customer) {
                if ($customer->employee) return $customer->employee->fullname;
                else return 'Admin';
            }, 3)
            ->editColumn('created_by', function ($customer) {
                if ($customer->employee_create) return $customer->employee_create->fullname;
                else return 'Admin';
            })
            ->addColumn('action', function ($customer) {
                $html = '<a href="' . route('customerEdit', $customer->id) . '" title="Sửa khách hàng" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                if ($customer->status == 1) {
                    $html .= '<a href="' . route('customerDelete', $customer->id) . '" title="Khóa" class="btn btn-mini btn-danger lock"><i class="fa fa-lock"></i></a>';
                } else {
                    $html .= '<a href="' . route('customerUnlock', $customer->id) . '" title="Mở khóa" class="btn btn-mini btn-warning unlock"><i class="fa fa-unlock"></i></a>';
                }
                $html .= ' <a href="' . route('customerHistory', $customer->id) . '" title="Lịch sử chỉnh sửa khách hàng" class="btn btn-mini btn-danger"> <i class="fa fa-history"></i></a>';
                return $html;
            })
            ->rawColumns(['fullname', 'updated_by', 'status', 'action', 'customer_groups', 'vehicle_manufact'])
            ->addIndexColumn()
            ->make(true);
    }

    // Trang tạo mới khách hàng
    public function create()
    {
        $parents = Customer::where('status', 1)
            ->where('parent_id', null)
            ->where('customer_type', 2)
            ->select(['id', 'fullname', 'tax_code'])
            ->get();
        $nations = Nation::select(['id', 'name'])->get();
        $groups = CustomerGroup::where('status', '=', '1')->select(['id', 'name'])->get();
        $vehicleManufacts = VehicleManufact::getForSelect();
        return view($this->view . '.create', compact(['nations', 'groups', 'parents', 'vehicleManufacts']));
    }

    // Trang sửa khách hàng
    public function edit($id)
    {
        $customer = Customer::where('id', $id)
            ->with([
                'deputies', 'customer_groups', 'customer_vehicle_manufacts', 'customer_accounts',
                'delivery_places' => function ($q) {
                    $q->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                },
                'contacts' => function ($q) {
                    $q->with(['customer_contact_accounts']);
                }
            ])
            ->firstOrFail();

        if ($customer->grant_date && $customer->grant_date == '0000-00-00') {
            $customer->grant_date = '';
        }
        $customer->customer_accounts = $customer->customer_accounts->map(function ($account) {
            $account->bank_branches = BankBranch::where('bank_id', $account->bank_id)->where('province_id', $account->bank_province_id)->get();
            return $account;
        });

        $parents = Customer::where('status', 1)
            ->where('parent_id', null)
            ->where('id', '!=', $id)
            ->where('customer_type', 2)
            ->select(['id', 'fullname', 'tax_code'])
            ->get();
        $nations = Nation::select(['id', 'name'])->get();
        $provinces = Province::where('nation_id', '=', $customer->nation_id)->select(['id', 'name'])->get();
        $districts = District::where('province_id', '=', $customer->province_id)->select(['id', 'name'])->get();
        $wards = Ward::where('district_id', '=', $customer->district_id)->select(['id', 'name'])->get();
        $hamlets = Hamlet::where('ward_id', '=', $customer->ward_id)->select(['id', 'name'])->get();
        $groups = CustomerGroup::where('status', '=', '1')->select(['id', 'name'])->get();
        $vehicleManufacts = VehicleManufact::getForSelect();
        return view($this->view . '.edit', compact(['customer', 'nations', 'provinces', 'districts', 'wards', 'groups', 'hamlets', 'parents', 'vehicleManufacts']));
    }

    public function show($id)
    {
        $customer = Customer::where('id', $id)
            ->with(['deputies', 'group', 'nation', 'province', 'district'])
            ->firstOrFail();
        if ($customer->grant_date && $customer->grant_date == '0000-00-00') {
            $customer->grant_date = '';
        }
        return view($this->view . '.show', compact(['customer']));
    }

    // Hàm tạo mới 1 khách hàng
    public function store(Request $request)
    {
        $rules = [
            'parent_id' => 'nullable|exists:customers,id',
            'fullname' => 'required|max:255',
            'short_name' => 'nullable|max:255',
            'customer_type' => 'required|in:1,2',
            'groups' => 'required|array|min:1',
            'groups.*' => 'required|exists:customer_groups,id',
            'vehicle_manufacts' => 'required_if:is_manufacturer,1|array|min:1',
            'vehicle_manufacts.*' => 'required|exists:vehicle_manufacts,id',
            'nation_id' => 'required|exists:nations,id',
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'ward_id' => 'required|exists:wards,id',
            'hamlet_id' => 'nullable|exists:hamlets,id',
            'apartment_number' => 'nullable|max:255',
            'website' => 'nullable|max:255',
            'customer_accounts' => 'nullable|array|min:1',
            'customer_accounts.*.account_number' => 'required|max:255',
            'customer_accounts.*.account_name' => 'required|max:255',
            'customer_accounts.*.bank_name' => 'required|max:255',
            'customer_accounts.*.bank_province_id' => 'required|exists:provinces,id',
            'customer_accounts.*.bank_branch' => 'nullable|max:255',
            'email' => ['nullable', 'email', 'max:255', 'unique:customers'],
            'limit_interest_bearing_debt' => 'nullable|min:1',
            'limit_export_debt' => 'nullable|min:1',

        ];
        if ($request->customer_type == 1) {
            $rules = array_merge($rules, [
                'identity_card_number' => ['nullable', 'max:255', 'regex:/^\d+$/', 'unique:customers'],
                'gara_name' => ['required', 'max:255'],
                'date_of_birth' => ['nullable', 'date'],
                'phones' => ['required', 'array', 'min:1'],
//                'phones.*' => ['required', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueMobiles:customers'],
                'phones.*' => ['required', 'numeric', 'uniqueMobiles:customers'],
                'grant_date' => 'nullable|date',
                'grant_location' => 'max:255',
            ]);
        } else if ($request->customer_type == 2) {
            $rules = array_merge($rules, [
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
//                'contacts.*.phones.*' => ['required', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueContactPhone'],
                'contacts.*.phones.*' => ['required', 'numeric', 'uniqueContactPhone'],
                'contacts.*.email' => ['nullable', 'email', 'max:255'],
                'contacts.*.role' => ['required', 'max:255'],
                'contacts.*.customer_contact_accounts' => ['nullable', 'array', 'min:1'],
                'contacts.*.customer_contact_accounts.*.account_number' => 'nullable|max:255',
                'contacts.*.customer_contact_accounts.*.account_name' => 'nullable|max:255',
                'contacts.*.customer_contact_accounts.*.bank_name' => 'nullable|max:255',
                'contacts.*.customer_contact_accounts.*.bank_province_id' => 'nullable|exists:provinces,id',
                'contacts.*.customer_contact_accounts.*.bank_branch' => 'nullable|max:255',
                'mobile' => ['nullable', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueMobiles:customers'],
            ]);
            if (!$request->parent_id) {
                $rules = array_merge($rules, [
                    'tax_code' => ['required', 'max:255', 'unique:customers,tax_code', 'regex:/^[A-Za-z0-9-]{1,18}$/'],
                ]);
            } else {
                $rules = array_merge($rules, [
                    'tax_code' => ['nullable', 'max:255', 'unique:customers,tax_code', 'regex:/^[A-Za-z0-9-]{1,18}$/'],
                ]);
            }
        }
        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'parent_id.exists' => 'Không tồn tại trên hệ thống',
                'fullname.required' => 'Bắt buộc phải nhập',
                'fullname.max' => 'Nhập tối đa 255 ký tự',
                'short_name.max' => 'Nhập tối đa 255 ký tự',
                // 'code.required' => 'Bắt buộc phải nhập',
                // 'code.max' => 'Nhập tối đa 255 ký tự',
                // 'code.unique' => 'Đã tồn tại trên hệ thống',
                'customer_type.required' => 'Bắt buộc phải nhập',
                'customer_type.in' => 'Không hợp lệ',
                'groups.required' => 'Bắt buộc phải nhập',
                'groups.array' => 'Không hợp lệ',
                'groups.min' => 'Bắt buộc phải nhập',
                'groups.*.required' => 'Bắt buộc phải nhập',
                'groups.*.exists' => 'Không tồn tại trên hệ thống',
                'vehicle_manufacts.required_if' => 'Bắt buộc phải nhập',
                'vehicle_manufacts.array' => 'Không hợp lệ',
                'vehicle_manufacts.min' => 'Bắt buộc phải nhập',
                'vehicle_manufacts.*.required' => 'Bắt buộc phải nhập',
                'vehicle_manufacts.*.exists' => 'Không tồn tại trên hệ thống',
                // 'identity_card_number.required' => 'Bắt buộc phải nhập',
                'identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                'identity_card_number.unique' => 'Đã tồn tại trên hệ thống',
                'identity_card_number.regex' => 'Không hợp lệ',
                'gara_name.required' => 'Bắt buộc phải nhập',
                'gara_name.max' => 'Chỉ nhập tối đa 255 ký tự',
                // 'email.required' => 'Bắt buộc phải nhập',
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
                // 'date_of_birth.required' => 'Bắt buộc phải nhập',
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
                // 'apartment_number.required' => 'Bắt buộc phải nhập',
                'apartment_number.max' => 'Nhập tối đa 255 ký tự',
                'customer_accounts.array' => 'Không hợp lệ',
                'customer_accounts.min' => 'Bắt buộc phải nhập',
                'customer_accounts.*.account_number.max' => 'Nhập tối đa 255 ký tự',
                'customer_accounts.*.account_name.max' => 'Nhập tối đa 255 ký tự',
                'customer_accounts.*.bank_name.max' => 'Nhập tối đa 255 ký tự',
                'customer_accounts.*.bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'customer_accounts.*.bank_branch.max' => 'Nhập tối đa 255 ký tự',
                'website.max' => 'Nhập tối đa 255 ký tự',
                'contacts.required' => 'Bắt buộc phải nhập',
                'contacts.array' => 'Không hợp lệ',
                'contacts.min' => 'Bắt buộc phải nhập',
                'contacts.*.fullname.required' => 'Bắt buộc phải nhập',
                'contacts.*.fullname.max' => 'Nhập tối đa 255 ký tự',
                // 'contacts.*.identity_card_number.required' => 'Bắt buộc phải nhập',
                'contacts.*.identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                // 'contacts.*.date_of_birth.required' => 'Bắt buộc phải nhập',
                'contacts.*.date_of_birth.date' => 'Không hợp lệ',
                'contacts.*.phones.required' => 'Cần ít nhất một số điện thoại',
                'contacts.*.phones.array' => 'Không hợp lệ',
                'contacts.*.phones.min' => 'Cần ít nhất một số điện thoại',
                'contacts.*.phones.*.required' => 'Bắt buộc phải nhập',
                'contacts.*.phones.*.regex' => 'Không hợp lệ',
                // 'contacts.*.email.required' => 'Bắt buộc phải nhập',
                'contacts.*.email.email' => 'Không hợp lệ',
                'contacts.*.email.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.role.required' => 'Bắt buộc phải nhập',
                'contacts.*.role.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.customer_contact_accounts.array' => 'Không hợp lệ',
                'contacts.*.customer_contact_accounts.min' => 'Bắt buộc phải nhập',
                'contacts.*.customer_contact_accounts.*.account_number.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.customer_contact_accounts.*.account_name.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.customer_contact_accounts.*.bank_name.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.customer_contact_accounts.*.bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'contacts.*.customer_contact_accounts.*.bank_branch.max' => 'Nhập tối đa 255 ký tự',
                'grant_date.date' => 'Ngày cấp không hợp lệ',
                'grant_location.max' => 'Nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo khách hàng thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $customer = new Customer();

            if ($request->customer_type == 1) {
                $customer->gara_name = $request->gara_name;
                $customer->identity_card_number = $request->identity_card_number;
                $customer->grant_date = $request->grant_date ? Carbon::parse($request->grant_date) : '';
                $customer->grant_location = $request->grant_location;
                $customer->date_of_birth = Carbon::parse($request->date_of_birth);
                $customer->mobile = join(', ', $request->phones);

                $customer->tax_code = null;
                $customer->fax = '';
                $customer->invoice_export_address = '';
                $customer->parent_id = null;
                $customer->short_name = '';
            } else if ($request->customer_type == 2) {
                if ($request->parent_id) {
                    $parent = Customer::where('id', $request->parent_id)
                        ->where('customer_type', 2)
                        ->where('parent_id', null)
                        ->firstOrFail();
                    $customer->parent_id = $request->parent_id;
                }
                $customer->tax_code = $request->tax_code ? $request->tax_code : null;
                $customer->short_name = $request->short_name;
                $customer->fax = $request->fax;
                $customer->invoice_export_address = $request->invoice_export_address;
                $customer->mobile = $request->mobile;

                $customer->gara_name = '';
                $customer->identity_card_number = '';
            }

            $customer->is_supplier = (bool)$request->is_supplier;
            $customer->is_manufacturer = (bool)$request->is_manufacturer;
            $customer->customer_type = $request->customer_type;
            // $customer->customer_group_id = $request->customer_group_id;
            $customer->fullname = $request->fullname;
            $customer->code = randomString(16);
            $customer->email = $request->email;

            $customer->nation_id = $request->nation_id;
            $customer->province_id = $request->province_id;
            $customer->district_id = $request->district_id;
            $customer->ward_id = $request->ward_id;
            $customer->hamlet_id = $request->hamlet_id;
            $customer->apartment_number = $request->apartment_number;
            $customer->account_number = $request->account_number;
            $customer->account_name = $request->account_name;
            $customer->bank_name = $request->bank_name;
            $customer->bank_province_id = $request->bank_province_id;
            $customer->bank_branch = $request->bank_branch;
            $customer->website = $request->website;
            $customer->note = $request->note;
            $customer->limit_interest_bearing_debt = $request->limit_interest_bearing_debt ?: 0;
            $customer->limit_export_debt = $request->limit_export_debt ?: 0;
            $customer->type_calculate_interest = $request->type_calculate_interest;
            $customer->note = $request->note;
            $customer->status = 1;
            $customer->level_agent = $request->level_agent;
            $customer->employee_agent_id = $request->employee_agent_id;

            $customer->save();

            // Customer Groups
            $customer->customer_groups()->sync($request->groups);

            // Customer Vehicle Manufacts
            if ($request->vehicle_manufacts) {
                $customer->customer_vehicle_manufacts()->sync($request->vehicle_manufacts);
            }

            // Customer Accounts
            if ($request->customer_accounts) {
                $customer->syncCustomerAccounts($request->customer_accounts);
            }

            $customer->code = generateCustomerCode($customer);
            $customer->save();

            if ($request->customer_type == 2) {
                $customer->syncContacts($request->contacts);

                $customer->syncDeputies($request->deputies);
            }

            DB::commit();

            $data = Customer::query()
                ->where('id', $customer->id)
                ->select([
                    'id', 'fullname', 'customer_type', 'nation_id', 'province_id', 'district_id', 'ward_id', 'hamlet_id',
                    'apartment_number', 'email', 'mobile', 'gara_name', 'code'
                ])
                ->with([
                    'nation', 'province', 'district', 'ward', 'hamlet', 'contacts',
                    'delivery_places' => function ($q) {
                        $q->with(['nation', 'province', 'district', 'ward', 'hamlet']);
                    }
                ])->first();
            $data->address = $data->address;
            $json->success = true;
            $json->data = $data;
            $json->message = "Tạo khách hàng thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";

        return Response::json($json);
    }

    // Hàm sửa khách hàng
    public function update(Request $request, $id)
    {
        $json = new stdClass();
        if (!(auth()->user()->can('Xem khách hàng') || auth()->user()->can('Sửa khách hàng'))) {
            $json->success = false;
            $json->message = "Không có quyền truy cập chức năng này!";
            return Response::json($json);
        }
        $rules = [
            'parent_id' => 'nullable|exists:customers,id',
            'fullname' => 'required|max:255',
            'short_name' => 'nullable|max:255',
            'customer_type' => 'required|in:1,2',
            'groups' => 'required|array|min:1',
            'groups.*' => 'required|exists:customer_groups,id',
            'vehicle_manufacts' => 'required_if:is_manufacturer,1|array',
            'vehicle_manufacts.*' => 'required|exists:vehicle_manufacts,id',
            'nation_id' => 'required|exists:nations,id',
            'province_id' => 'required|exists:provinces,id',
            'district_id' => 'required|exists:districts,id',
            'ward_id' => 'required|exists:wards,id',
            'hamlet_id' => 'nullable|exists:hamlets,id',
            'apartment_number' => 'nullable|max:255',
            'website' => 'nullable|max:255',
            'customer_accounts' => 'nullable|array',
            'customer_accounts.*.account_number' => 'required|max:255',
            'customer_accounts.*.account_name' => 'required|max:255',
            'customer_accounts.*.bank_name' => 'required|max:255',
            'customer_accounts.*.bank_province_id' => 'required|exists:provinces,id',
            'customer_accounts.*.bank_branch' => 'nullable|max:255',
            'email' => ['nullable', 'email', 'max:255', 'unique:customers,email,' . $id],
            'limit_interest_bearing_debt' => 'nullable|min:1',
            'limit_export_debt' => 'nullable|min:1',
        ];
        if ($request->customer_type == 1) {
            $rules = array_merge($rules, [
                'identity_card_number' => ['nullable', 'max:255', 'regex:/^\d+$/', 'unique:customers,identity_card_number,' . $id],
                'gara_name' => ['required', 'max:255'],
                'date_of_birth' => ['nullable', 'date'],
                'phones' => ['required', 'array', 'min:1'],
//                'phones.*' => ['required', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueMobiles:customers,' . $id],
                'phones.*' => ['required', 'numeric', 'uniqueMobiles:customers,' . $id],
                'grant_date' => 'nullable|date',
                'grant_location' => 'max:255',
            ]);
        } else if ($request->customer_type == 2) {
            $customer_find = Customer::findOrFail($id);
            if (count($customer_find->contacts) > 0 || $request->no_set_contacts) {
                $rules = array_merge($rules, [
                    'contacts' => ['nullable', 'array'],
                ]);
            } else {
                $rules = array_merge($rules, [
                    'contacts' => ['required', 'array', 'min:1'],
                ]);
            }

            $rules = array_merge($rules, [
                'fax' => 'nullable|max:20',
                'deputies' => ['required', 'array', 'min:1'],
                'deputies.*.name' => ['required', 'max:255'],
                'deputies.*.role' => ['required', 'max:255'],
                'invoice_export_address' => ['required'],
                // 'contacts' => ['required', 'array', 'min:1'],
                'contacts.*.fullname' => ['required', 'max:255'],
                'contacts.*.identity_card_number' => ['nullable', 'max:255'],
                'contacts.*.date_of_birth' => ['nullable', 'date'],
                'contacts.*.phones' => ['required', 'array', 'min:1'],
//                'contacts.*.phones.*' => ['required', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueContactPhone:' . $id],
                'contacts.*.phones.*' => ['required', 'numeric', 'uniqueContactPhone:' . $id],
                'contacts.*.email' => ['nullable', 'email', 'max:255'],
                'contacts.*.role' => ['required', 'max:255'],
                'contacts.*.customer_contact_accounts' => ['nullable', 'array'],
                'contacts.*.customer_contact_accounts.*.account_number' => 'nullable|max:255',
                'contacts.*.customer_contact_accounts.*.account_name' => 'nullable|max:255',
                'contacts.*.customer_contact_accounts.*.bank_name' => 'nullable|max:255',
                'contacts.*.customer_contact_accounts.*.bank_province_id' => 'nullable|exists:provinces,id',
                'contacts.*.customer_contact_accounts.*.bank_branch' => 'nullable|max:255',
                'mobile' => ['nullable', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueMobiles:customers,' . $id],
            ]);
            if (!$request->parent_id) {
                $rules = array_merge($rules, [
                    'tax_code' => ['required', 'max:255', 'unique:customers,tax_code,' . $id, 'regex:/^[A-Za-z0-9-]{1,18}$/'],
                ]);
            } else {
                $rules = array_merge($rules, [
                    'tax_code' => ['nullable', 'max:255', 'unique:customers,tax_code,' . $id, 'regex:/^[A-Za-z0-9-]{1,18}$/'],
                ]);
            }
        }
        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'parent_id' => 'Không tồn tại trên hệ thống',
                'fullname.required' => 'Bắt buộc phải nhập',
                'fullname.max' => 'Nhập tối đa 255 ký tự',
                'short_name.max' => 'Nhập tối đa 255 ký tự',
                'customer_type.required' => 'Bắt buộc phải nhập',
                'customer_type.in' => 'Không hợp lệ',
                'groups.array' => 'Không hợp lệ',
                'groups.min' => 'Bắt buộc phải nhập',
                'groups.*.required' => 'Bắt buộc phải nhập',
                'groups.*.exists' => 'Không tồn tại trên hệ thống',
                'vehicle_manufacts.required_if' => 'Bắt buộc phải nhập',
                'vehicle_manufacts.array' => 'Không hợp lệ',
                // 'vehicle_manufacts.min' => 'Bắt buộc phải nhập',
                'vehicle_manufacts.*.required' => 'Bắt buộc phải nhập',
                'vehicle_manufacts.*.exists' => 'Không tồn tại trên hệ thống',
                // 'identity_card_number.required' => 'Bắt buộc phải nhập',
                'identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                'identity_card_number.unique' => 'Đã tồn tại trên hệ thống',
                'identity_card_number.regex' => 'Không hợp lệ',
                'gara_name.required' => 'Bắt buộc phải nhập',
                'gara_name.max' => 'Chỉ nhập tối đa 255 ký tự',
                // 'email.required' => 'Bắt buộc phải nhập',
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
                // 'date_of_birth.required' => 'Bắt buộc phải nhập',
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
                // 'apartment_number.required' => 'Bắt buộc phải nhập',
                'apartment_number.max' => 'Nhập tối đa 255 ký tự',
                'customer_accounts.array' => 'Không hợp lệ',
                // 'customer_accounts.min' => 'Bắt buộc phải nhập',
                'customer_accounts.*.account_number.max' => 'Nhập tối đa 255 ký tự',
                'customer_accounts.*.account_name.max' => 'Nhập tối đa 255 ký tự',
                'customer_accounts.*.bank_name.max' => 'Nhập tối đa 255 ký tự',
                'customer_accounts.*.bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'customer_accounts.*.bank_branch.max' => 'Nhập tối đa 255 ký tự',
                'website.max' => 'Nhập tối đa 255 ký tự',
                'contacts.required' => 'Bắt buộc phải nhập',
                'contacts.array' => 'Không hợp lệ',
                'contacts.min' => 'Bắt buộc phải nhập',
                'contacts.*.fullname.required' => 'Bắt buộc phải nhập',
                'contacts.*.fullname.max' => 'Nhập tối đa 255 ký tự',
                // 'contacts.*.identity_card_number.required' => 'Bắt buộc phải nhập',
                'contacts.*.identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                // 'contacts.*.date_of_birth.required' => 'Bắt buộc phải nhập',
                'contacts.*.date_of_birth.date' => 'Không hợp lệ',
                'contacts.*.phones.required' => 'Cần ít nhất một số điện thoại',
                'contacts.*.phones.array' => 'Không hợp lệ',
                'contacts.*.phones.min' => 'Cần ít nhất một số điện thoại',
                'contacts.*.phones.*.required' => 'Bắt buộc phải nhập',
                'contacts.*.phones.*.regex' => 'Không hợp lệ',
                // 'contacts.*.email.required' => 'Bắt buộc phải nhập',
                'contacts.*.email.email' => 'Không hợp lệ',
                'contacts.*.email.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.role.required' => 'Bắt buộc phải nhập',
                'contacts.*.role.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.customer_contact_accounts.array' => 'Không hợp lệ',
                // 'contacts.*.customer_contact_accounts.min' => 'Bắt buộc phải nhập',
                'contacts.*.customer_contact_accounts.*.account_number.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.customer_contact_accounts.*.account_name.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.customer_contact_accounts.*.bank_name.max' => 'Nhập tối đa 255 ký tự',
                'contacts.*.customer_contact_accounts.*.bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'contacts.*.customer_contact_accounts.*.bank_branch.max' => 'Nhập tối đa 255 ký tự',
                'grant_date.date' => 'Ngày cấp không hợp lệ',
                'grant_location.max' => 'Nhập tối đa 255 ký tự',
            ]
        );


        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa khách hàng thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $customer = Customer::getDataForHistory($id);

            $now = new \DateTime();

            $version = CustomerVersion::create([
                'time' => $now,
                'customer_id' => $customer->id,
                'customer_data' => json_encode($customer)
            ]);

            if ($request->customer_type == 1) {
                $customer->gara_name = $request->gara_name;
                $customer->identity_card_number = $request->identity_card_number;
                $customer->date_of_birth = $request->date_of_birth;
                $customer->mobile = join(', ', $request->phones);

                $customer->tax_code = null;
                $customer->invoice_export_address = '';
                $customer->fax = '';
                $customer->parent_id = null;
                $customer->short_name = '';
                $customer->grant_date = $request->grant_date ?? '';
                $customer->grant_location = $request->grant_location;
            } else if ($request->customer_type == 2) {
                if ($request->parent_id) {
                    $parent = Customer::where('id', $request->parent_id)
                        ->where('id', '!=', $id)
                        ->where('customer_type', 2)
                        ->where('parent_id', null)
                        ->firstOrFail();
                    $customer->parent_id = $request->parent_id;
                }
                $customer->tax_code = $request->tax_code ? $request->tax_code : null;
                $customer->short_name = $request->short_name;
                $customer->fax = $request->fax;
                $customer->invoice_export_address = $request->invoice_export_address;
                $customer->mobile = $request->mobile;

                $customer->gara_name = '';
                $customer->identity_card_number = '';
                $customer->date_of_birth = null;
            }
            $customer->is_supplier = (bool)$request->is_supplier;
            $customer->is_manufacturer = (bool)$request->is_manufacturer;
            $customer->customer_type = $request->customer_type;
            // $customer->customer_group_id = $request->customer_group_id;
            $customer->fullname = $request->fullname;
            $customer->email = $request->email;

            $customer->nation_id = $request->nation_id;
            $customer->province_id = $request->province_id;
            $customer->district_id = $request->district_id;
            $customer->ward_id = $request->ward_id;
            $customer->hamlet_id = $request->hamlet_id;
            $customer->apartment_number = $request->apartment_number;
            $customer->website = $request->website;
            $customer->note = $request->note;
            $customer->limit_interest_bearing_debt = $request->limit_interest_bearing_debt ?: 0;
            $customer->limit_export_debt = $request->limit_export_debt ?: 0;
            $customer->type_calculate_interest = $request->type_calculate_interest;
//            $customer->status = 1;
            $customer->level_agent = $request->level_agent;
            $customer->employee_agent_id = $request->employee_agent_id;

            $customer->saveHistory($version->id);

            $customer->save();

            // Customer Groups
            $old_groups = $customer->customer_groups()->pluck('customer_groups.id')->toArray();
            if (!array_equal($old_groups, $request->groups)) {
                $old_group_values = join(", ", CustomerGroup::whereIn('id', $old_groups)->pluck('name')->toArray());
                $new_group_values = join(", ", CustomerGroup::whereIn('id', $request->groups)->pluck('name')->toArray());
                Customer::createHistoryRecord(
                    "customers", $version->id, "customer_groups",
                    $old_group_values, $new_group_values, 1, $customer->id
                );
            }
            $customer->customer_groups()->sync($request->groups);

            // Customer Vehicle Manufacts
            if (!empty($request->vehicle_manufacts)) {
                $old_vehicle_manufacts = $customer->customer_vehicle_manufacts()->pluck('vehicle_manufacts.id')->toArray();
                if (!array_equal($old_vehicle_manufacts, $request->vehicle_manufacts)) {
                    $old_vehicle_manufacts_values = join(", ", VehicleManufact::whereIn('id', $old_vehicle_manufacts)->pluck('name')->toArray());
                    $new_vehicle_manufacts_values = join(", ", VehicleManufact::whereIn('id', $request->vehicle_manufacts)->pluck('name')->toArray());
                    Customer::createHistoryRecord(
                        "customers", $version->id, "customer_vehicle_manufacts",
                        $old_vehicle_manufacts_values, $new_vehicle_manufacts_values, 1, $customer->id
                    );
                }
                $customer->customer_vehicle_manufacts()->sync($request->vehicle_manufacts);
            } else {
                $request->vehicle_manufacts = [];
                $old_vehicle_manufacts = $customer->customer_vehicle_manufacts()->pluck('vehicle_manufacts.id')->toArray();
                if (!array_equal($old_vehicle_manufacts, $request->vehicle_manufacts)) {
                    $old_vehicle_manufacts_values = join(", ", VehicleManufact::whereIn('id', $old_vehicle_manufacts)->pluck('name')->toArray());
                    $new_vehicle_manufacts_values = join(", ", VehicleManufact::whereIn('id', $request->vehicle_manufacts)->pluck('name')->toArray());
                    Customer::createHistoryRecord(
                        "customers", $version->id, "customer_vehicle_manufacts",
                        $old_vehicle_manufacts_values, $new_vehicle_manufacts_values, 1, $customer->id
                    );
                }
                $customer->customer_vehicle_manufacts()->sync($request->vehicle_manufacts);
            }

            // Customer Accounts
            if (!empty($request->customer_accounts)) {
                $customer_account_olds = [];
                $customer_account_news = [];
                foreach ($customer->customer_accounts as $item) {
                    $item_customer_account = [
                        'account_number' => $item->account_number,
                        'account_name' => $item->account_name,
                        'bank_name' => $item->bank_name,
                        'bank_province_id' => $item->bank_province_id,
                        'bank_branch' => $item->bank_branch,
                        'customer_id' => $item->customer_id,
                    ];
                    array_push($customer_account_olds, $item_customer_account);
                }

                foreach ($request->customer_accounts as $item) {
                    $customer_account_new = [
                        'account_number' => $item['account_number'],
                        'account_name' => $item['account_name'],
                        'bank_name' => $item['bank_name'],
                        'bank_province_id' => $item['bank_province_id'],
                        'bank_branch' => $item['bank_branch'],
                        'customer_id' => $customer->id,
                    ];

                    array_push($customer_account_news, $customer_account_new);
                }
                // Lưu lịch sử
                if (!array_equal_assoc($customer_account_olds, $customer_account_news)) {
                    Customer::createHistoryRecord(
                        "customer_accounts", $version->id, "customer_accounts",
                        json_encode($customer_account_olds), json_encode($customer_account_news), 1, $customer->id
                    );
                }
                $customer->syncCustomerAccounts($request->customer_accounts);
            } else {
                $request->customer_accounts = [];
                $customer_account_olds = [];
                $customer_account_news = [];
                foreach ($customer->customer_accounts as $item) {
                    $item_customer_account = [
                        'account_number' => $item->account_number,
                        'account_name' => $item->account_name,
                        'bank_name' => $item->bank_name,
                        'bank_province_id' => $item->bank_province_id,
                        'bank_branch' => $item->bank_branch,
                        'customer_id' => $item->customer_id,
                    ];
                    array_push($customer_account_olds, $item_customer_account);
                }

                foreach ($request->customer_accounts as $item) {
                    $customer_account_new = [
                        'account_number' => $item['account_number'],
                        'account_name' => $item['account_name'],
                        'bank_name' => $item['bank_name'],
                        'bank_province_id' => $item['bank_province_id'],
                        'bank_branch' => $item['bank_branch'],
                        'customer_id' => $customer->id,
                    ];

                    array_push($customer_account_news, $customer_account_new);
                }
                // Lưu lịch sử
                if (!array_equal_assoc($customer_account_olds, $customer_account_news)) {
                    Customer::createHistoryRecord(
                        "customer_accounts", $version->id, "customer_accounts",
                        json_encode($customer_account_olds), json_encode($customer_account_news), 1, $customer->id
                    );
                }
                $customer->syncCustomerAccounts($request->customer_accounts);
            }

            if ($request->customer_type == 2) {
                $contact_olds = [];
                $contact_news = [];
                if ($request->contacts != null) {
                    foreach ($customer->contacts as $item) {
                        $item_contact = [
                            'fullname' => $item->fullname,
                            'date_of_birth' => $item->date_of_birth,
                            'phones' => $item->phones,
                            'email' => $item->email,
                            'identity_card_number' => $item->identity_card_number,
                            'role' => $item->role,
                            'customer_contact_accounts' => $item->customer_contact_accounts ? implode(' | ', array_map(function($obj) {
                                return implode(', ', (array) $obj);
                            }, $item->customer_contact_accounts->toArray())) : '',
                        ];
                        array_push($contact_olds, $item_contact);
                    }

                    foreach ($request->contacts as $item) {
                        $contact_new = [
                            'fullname' => $item['fullname'],
                            'date_of_birth' => isset($item['date_of_birth']) ? $item['date_of_birth'] : null,
                            'phones' => join(", ", $item['phones']),
                            'email' => isset($item['email']) ? $item['email'] : null,
                            'identity_card_number' => isset($item['identity_card_number']) ? $item['identity_card_number'] : null,
                            'role' => $item['role'],
                            'customer_contact_accounts' => isset($item['customer_contact_accounts']) ? implode(' | ', array_map(function($obj) {
                                return implode(', ', (array) $obj);
                            }, $item['customer_contact_accounts'])) : '',
                        ];

                        array_push($contact_news, $contact_new);
                    }
                    // Lưu lịch sử
                    if (!array_equal_assoc($contact_olds, $contact_news)) {
                        Customer::createHistoryRecord(
                            "customer_contacts", $version->id, "customer_contacts",
                            json_encode($contact_olds), json_encode($contact_news), 1, $customer->id
                        );
                    }
                    $customer->syncContacts($request->contacts);
                }

                $deputy_olds = [];
                $deputy_news = [];
                if ($request->deputies != null) {
                    foreach ($customer->deputies as $item) {
                        $item_deputy = [
                            'name' => $item->name,
                            'role' => $item->role,
                            'customer_id' => $item->customer_id,
                        ];
                        array_push($deputy_olds, $item_deputy);
                    }

                    foreach ($request->deputies as $item) {
                        $deputy_new = [
                            'name' => $item['name'],
                            'role' => $item['role'],
                            'customer_id' => $customer->id,
                        ];

                        array_push($deputy_news, $deputy_new);
                    }
                    // Lưu lịch sử
                    if (!array_equal_assoc($deputy_olds, $deputy_news)) {
                        Customer::createHistoryRecord(
                            "customer_deputies", $version->id, "customer_deputies",
                            json_encode($deputy_olds), json_encode($deputy_news), 1, $customer->id
                        );
                    }
                    $customer->syncDeputies($request->deputies);
                }
            } else {
//                CustomerRegister::where('customer_id', '=', $customer->id)->delete();
//                CustomerContact::where('customer_id', '=', $customer->id)->delete();
                DB::statement('SET FOREIGN_KEY_CHECKS = 0');

                CustomerDeputy::where('customer_id', '=', $customer->id)->delete();
            }

            $history = CustomerHistory::where('customer_version_id', $version->id)->first();

            if (!$history) $version->delete();

            DB::commit();

            $json->success = true;
            $json->message = "Sửa khách hàng thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";

        return Response::json($json);
    }

    public function customerMediaUpdate(Request $request, $id) {
        $customer = Customer::query()->find($id);
        $galleries = [];
        CustomerGallery::where('customer_id', $id)->delete();
        if ($request->galleries != null) {

            foreach ($request->galleries as $item) {
                $gallery = [
                    'customer_id' => $customer->id,
                    'name' => '',
                    'status' => 1,
                    'url' => $item,
                    'created_by' => auth()->id()
                ];
                array_push($galleries, $gallery);
            }
            CustomerGallery::insert($galleries);
        }

        if ($request->attachments) {
            $s3Client = new CmcS3Helper();
            $results = $s3Client->putFiles($request->attachments, 'customers');
            $results[] = $customer->attachments;
            $customer->attachments = join(', ', $results);
        }

        if ($request->videos) {
            $exists = array_filter(array_map("getId", $request->videos));
            CustomerVideo::where('customer_id', '=', $customer->id)->whereNotIn('id', $exists)->delete();
            foreach ($request->videos as $item) {
                $video = null;
                if (isset($item['id'])) {
                    $video = CustomerVideo::find($item['id']);
                }
                if (!$video) $video = new CustomerVideo();

                $video->name = isset($item['name']) ? $item['name'] : "";
                $video->url = isset($item['url']) ? $item['url'] : "";
                $video->position = 1;
                $video->status = 1;
                $video->customer_id = $customer->id;

                $video->save();
            }
        }

        $customer->save();

        $json = new stdClass();
        $json->success = true;
        $json->message = "Sửa khách hàng thành công!";

        return Response::json($json);
    }


    //    Hàm xóa khách hàng
    public function delete($id)
    {
        $customer = Customer::findOrFail($id);

        if ($customer->canDelete()) {
            $customer->status = 0;
            $customer->save();

            $message = array(
                "message" => "Khóa khách hàng thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể khóa",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('customerIndex')->with($message);
    }

    //    Hàm xóa khách hàng
    public function unlock($id)
    {
        $customer = Customer::findOrFail($id);
        if ($customer->canDelete()) {
            $customer->status = 1;
            $customer->save();

            $message = array(
                "message" => "Mở khóa khách hàng thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể mở khóa",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('customerIndex')->with($message);
    }

    // Tìm kiếm theo số điện thoại người liên hệ
    public function searchContact(Request $request)
    {
        $json = new stdClass();
        $json->success = true;

        $validate = Validator::make(
            $request->all(),
            [
               'phone' => 'required|regex:/^(0)[0-9]{8,11}$/',
                // 'phone' => 'required',
                'customer_id' => 'required'
            ]
        );

        if ($validate->fails()) return Response::json($json);

        $contacts = CustomerContact::where('customer_id', $request->customer_id)
            ->where('phones', 'regexp', "(^|, |,)" . $request->phone . "(,|$)")
            ->with([
                'registers' => function ($q) {
                    $q->where('expired_date', '>=', Carbon::now())->where('employee_id', '!=', Auth::user()->id);
                }
            ])
            ->get();

        $json->data = $contacts;
        return Response::json($json);
    }

    public function searchContactCustomer(Request $request)
    {
        $json = new stdClass();
        $json->success = true;
        $contacts = Customer::select('c.*', 'cc.fullname as c_fullname', 'cc.phones as c_phones')
                ->from('customers as c')
                ->leftJoin('customer_contacts as cc', 'cc.customer_id', '=', 'c.id')
                ->where('status', 1)
                ->whereIn('c.id', $request->id)
                ->paginate($request->per_page, '', 'page', $request->current_page);
        foreach ($contacts as $c) {
            $c->address = $c->address;
        }
        $json->data = $contacts;
        return Response::json($json);
    }

    // Thêm nhanh người liên hệ
    public function addContact(Request $request)
    {
        $rules = [
            'customer_id' => 'required|exists:customers,id',
            'fullname' => ['required', 'max:255'],
            'identity_card_number' => ['nullable', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'phones' => ['required', 'array', 'min:1'],
//            'phones.*' => ['required', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueContactPhoneFast'],
            'phones.*' => ['required', 'uniqueContactPhoneFast'],
            'email' => ['nullable', 'email', 'max:255'],
            'role' => ['required', 'max:255'],
            'customer_contact_accounts' => 'nullable|array',
            'customer_contact_accounts.*.account_number' => 'required|max:255',
            'customer_contact_accounts.*.account_name' => 'required|max:255',
            'customer_contact_accounts.*.bank_name' => 'required|max:255',
            'customer_contact_accounts.*.bank_province_id' => 'required|exists:provinces,id',
            'customer_contact_accounts.*.bank_branch' => 'nullable|max:255'
        ];

        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'fullname.required' => 'Bắt buộc phải nhập',
                'fullname.max' => 'Nhập tối đa 255 ký tự',
                'identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                'date_of_birth.date' => 'Không hợp lệ',
                'phones.required' => 'Cần ít nhất một số điện thoại',
                'phones.array' => 'Không hợp lệ',
                'phones.min' => 'Cần ít nhất một số điện thoại',
                'phones.*.required' => 'Bắt buộc phải nhập',
                'phones.*.regex' => 'Không hợp lệ',
                'email.email' => 'Không hợp lệ',
                'email.max' => 'Nhập tối đa 255 ký tự',
                'role.required' => 'Bắt buộc phải nhập',
                'role.max' => 'Nhập tối đa 255 ký tự',
                'customer_contact_accounts.array' => 'Không hợp lệ',
                'customer_contact_accounts.*.account_number.required' => 'Bắt buộc phải nhập',
                'customer_contact_accounts.*.account_number.max' => 'Nhập tối đa 255 ký tự',
                'customer_contact_accounts.*.account_name.required' => 'Bắt buộc phải nhập',
                'customer_contact_accounts.*.account_name.max' => 'Nhập tối đa 255 ký tự',
                'customer_contact_accounts.*.bank_name.required' => 'Bắt buộc phải nhập',
                'customer_contact_accounts.*.bank_name.max' => 'Nhập tối đa 255 ký tự',
                'customer_contact_accounts.*.bank_province_id.required' => 'Bắt buộc phải nhập',
                'customer_contact_accounts.*.bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'customer_contact_accounts.*.bank_branch.required' => 'Bắt buộc phải nhập',
                'customer_contact_accounts.*.bank_branch.max' => 'Nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        $customer = Customer::getDataForHistory($request->customer_id);

        if ($validate->fails() || $customer->type == 1) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thêm người liên hệ thất bại!";
            return Response::json($json);
        }

        $old_contacts = $customer->contacts_for_history;

        $contact = new CustomerContact();

        $contact->fullname = $request->fullname;
        $contact->date_of_birth = $request->date_of_birth;
        $contact->phones = join(", ", $request->phones);
        $contact->email = $request->email;
        $contact->identity_card_number = $request->identity_card_number;
        $contact->role = $request->role;
        $contact->customer_id = $request->customer_id;

        $contact->save();

        $customer->syncCustomerContactAccounts($contact, isset($request->customer_contact_accounts) ? $request->customer_contact_accounts : []);

        $new_contacts = $customer->contacts_for_history;

        if (!array_equal_assoc($old_contacts, $new_contacts)) {

            $version = CustomerVersion::create([
                'time' => Carbon::now(),
                'customer_id' => $customer->id,
                'customer_data' => json_encode($customer)
            ]);

            Customer::createHistoryRecord(
                "customer_contacts", $version->id, "customer_contacts",
                json_encode($old_contacts), json_encode($new_contacts), 1, $customer->id
            );
        }

        $json->success = true;
        $json->message = "Thêm người liên hệ thành công!";
        $json->data = $contact;
        return Response::json($json);
    }

    // Sửa nhanh người liên hệ
    public function updateContact(Request $request)
    {
        $rules = [
            'id' => 'required|exists:customer_contacts,id',
            'fullname' => ['required', 'max:255'],
            'identity_card_number' => ['nullable', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'phones' => ['required', 'array', 'min:1'],
            'phones.*' => ['required', 'regex:/^(0)[0-9]{9,11}$/', 'uniqueContactPhoneFast:' . $request->id],
            'email' => ['nullable', 'email', 'max:255'],
            'role' => ['required', 'max:255'],
            'account_number' => 'nullable|max:255',
            'account_name' => 'nullable|max:255',
            'bank_name' => 'nullable|max:255',
            'bank_province_id' => 'nullable|exists:provinces,id',
            'bank_branch' => 'nullable|max:255'
        ];

        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'fullname.required' => 'Bắt buộc phải nhập',
                'fullname.max' => 'Nhập tối đa 255 ký tự',
                'identity_card_number.max' => 'Nhập tối đa 255 ký tự',
                'date_of_birth.date' => 'Không hợp lệ',
                'phones.required' => 'Cần ít nhất một số điện thoại',
                'phones.array' => 'Không hợp lệ',
                'phones.min' => 'Cần ít nhất một số điện thoại',
                'phones.*.required' => 'Bắt buộc phải nhập',
                'phones.*.regex' => 'Không hợp lệ',
                'email.email' => 'Không hợp lệ',
                'email.max' => 'Nhập tối đa 255 ký tự',
                'role.required' => 'Bắt buộc phải nhập',
                'role.max' => 'Nhập tối đa 255 ký tự',
                'account_number.max' => 'Nhập tối đa 255 ký tự',
                'account_name.max' => 'Nhập tối đa 255 ký tự',
                'bank_name.max' => 'Nhập tối đa 255 ký tự',
                'bank_province_id.exists' => 'Không tồn tại trên hệ thống',
                'bank_branch.max' => 'Nhập tối đa 255 ký tự',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa người liên hệ thất bại!";
            return Response::json($json);
        }

        $contact = CustomerContact::findOrFail($request->id);

        if (!Auth::user()->canEditContact($contact)) {
            $json->success = false;
            $json->message = "Không có quyền sửa!";
        }

        $customer = Customer::getDataForHistory($contact->customer_id);

        $old_contacts = $customer->contacts_for_history;

        $contact->fullname = $request->fullname;
        $contact->date_of_birth = $request->date_of_birth;
        $contact->phones = join(", ", $request->phones);
        $contact->email = $request->email;
        $contact->identity_card_number = $request->identity_card_number;
        $contact->role = $request->role;
        $contact->account_number = $request->account_number;
        $contact->account_name = $request->account_name;
        $contact->bank_name = $request->bank_name;
        $contact->bank_province_id = $request->bank_province_id;
        $contact->bank_branch = $request->bank_branch;

        $contact->save();

        $new_contacts = $customer->contacts_for_history;

        if (!array_equal_assoc($old_contacts, $new_contacts)) {

            $version = CustomerVersion::create([
                'time' => Carbon::now(),
                'customer_id' => $customer->id,
                'customer_data' => json_encode($customer)
            ]);

            Customer::createHistoryRecord(
                "customer_contacts", $version->id, "customer_contacts",
                json_encode($old_contacts), json_encode($new_contacts), 1, $customer->id
            );
        }

        $json->success = true;
        $json->message = "Sửa người liên hệ thành công!";
        $json->data = $contact;
        return Response::json($json);
    }

    // Import Excel
    public function importExcel(Request $request)
    {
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
            $import = new CustomersImport;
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

    // Thêm địa chỉ giao hàng
    public function addDelivery(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'customer_id' => 'required|exists:customers,id',
                'nation_id' => 'required|exists:nations,id',
                'province_id' => 'required|exists:provinces,id',
                'district_id' => 'required|exists:districts,id',
                'ward_id' => 'required|exists:wards,id',
                'hamlet_id' => 'nullable|exists:hamlets,id',
                'apartment_number' => 'nullable|max:255',
            ],
            [
                'customer_id.required' => 'Không được để trống',
                'customer_id.exists' => 'Không tồn tại trên hệ thống',
                'nation_id.required' => 'Không được để trống',
                'nation_id.exists' => 'Không tồn tại trên hệ thống',
                'province_id.required' => 'Không được để trống',
                'province_id.exists' => 'Không tồn tại trên hệ thống',
                'district_id.required' => 'Không được để trống',
                'district_id.exists' => 'Không tồn tại trên hệ thống',
                'ward_id.required' => 'Không được để trống',
                'ward_id.exists' => 'Không tồn tại trên hệ thống',
                'hamlet_id.exists' => 'Không tồn tại trên hệ thống',
                'apartment_number.max' => 'Không được vượt quá 255 ký tự'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thêm thất bại!";
            return Response::json($json);
        }

        $customer = Customer::getDataForHistory($request->customer_id);

        $old_places = $customer->delivery_places_for_history;

        $place = new DeliveryPlace();
        $place->customer_id = $request->customer_id;
        $place->nation_id = $request->nation_id;
        $place->province_id = $request->province_id;
        $place->district_id = $request->district_id;
        $place->ward_id = $request->ward_id;
        $place->hamlet_id = $request->hamlet_id;
        $place->apartment_number = $request->apartment_number;
        $place->save();

        $new_places = $customer->delivery_places_for_history;

        if (!array_equal_assoc($old_places, $new_places)) {

            $version = CustomerVersion::create([
                'time' => Carbon::now(),
                'customer_id' => $customer->id,
                'customer_data' => json_encode($customer)
            ]);

            Customer::createHistoryRecord(
                "delivery_places", $version->id, "delivery_places",
                json_encode($old_places), json_encode($new_places), 1, $customer->id
            );
        }

        $json->success = true;
        $json->message = "Thêm thành công!";
        $json->data = DeliveryPlace::where('id', $place->id)
            ->with(['nation', 'province', 'district', 'ward', 'hamlet'])
            ->first();
        return Response::json($json);
    }

    // Sửa địa chỉ giao hàng
    public function updateDelivery(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'customer_id' => 'required|exists:customers,id',
                'nation_id' => 'required|exists:nations,id',
                'province_id' => 'required|exists:provinces,id',
                'district_id' => 'required|exists:districts,id',
                'ward_id' => 'required|exists:wards,id',
                'hamlet_id' => 'nullable|exists:hamlets,id',
                'apartment_number' => 'nullable|max:255',
            ],
            [
                'customer_id.required' => 'Không được để trống',
                'customer_id.exists' => 'Không tồn tại trên hệ thống',
                'nation_id.required' => 'Không được để trống',
                'nation_id.exists' => 'Không tồn tại trên hệ thống',
                'province_id.required' => 'Không được để trống',
                'province_id.exists' => 'Không tồn tại trên hệ thống',
                'district_id.required' => 'Không được để trống',
                'district_id.exists' => 'Không tồn tại trên hệ thống',
                'ward_id.required' => 'Không được để trống',
                'ward_id.exists' => 'Không tồn tại trên hệ thống',
                'hamlet_id.exists' => 'Không tồn tại trên hệ thống',
                'apartment_number.max' => 'Không được vượt quá 255 ký tự'
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        $place = DeliveryPlace::findOrFail($id);

        if (!Auth::user()->canEditDeliveryPlace($place)) {
            $json->success = false;
            $json->message = "Không có quyền sửa!";
        }

        $customer = Customer::getDataForHistory($place->customer_id);
        $old_places = $customer->delivery_places_for_history;

        $place->customer_id = $request->customer_id;
        $place->nation_id = $request->nation_id;
        $place->province_id = $request->province_id;
        $place->district_id = $request->district_id;
        $place->ward_id = $request->ward_id;
        $place->hamlet_id = $request->hamlet_id;
        $place->apartment_number = $request->apartment_number;
        $place->save();

        $new_places = $customer->delivery_places_for_history;

        if (!array_equal_assoc($old_places, $new_places)) {

            $version = CustomerVersion::create([
                'time' => Carbon::now(),
                'customer_id' => $customer->id,
                'customer_data' => json_encode($customer)
            ]);

            Customer::createHistoryRecord(
                "delivery_places", $version->id, "delivery_places",
                json_encode($old_places), json_encode($new_places), 1, $customer->id
            );
        }

        $json->success = true;
        $json->message = "Sửa thành công!";
        $json->data = DeliveryPlace::where('id', $place->id)
            ->with(['nation', 'province', 'district', 'ward', 'hamlet'])
            ->first();
        return Response::json($json);
    }

    // Xóa địa chỉ giao hàng
    public function deleteDelivery(Request $request, $id)
    {
        $json = new stdClass();

        $place = DeliveryPlace::findOrFail($id);

        if (!Auth::user()->canEditDeliveryPlace($place)) {
            $json->success = false;
            $json->message = "Không có quyền sửa!";
            return Response::json($json);
        }
        if (FirmQuotation::where('delivery_place_id', $place->id)->exists()
            || WrServiceQuotation::where('delivery_place_id', $place->id)->exists()
            || AssemblyRequest::where('delivery_place_id', $place->id)->exists()
            || WarrantyRepairRequest::where('delivery_place_id', $place->id)->exists()
        ) {
            $json->success = false;
            $json->message = "Không thể xóa, vì đã được sử dụng!";
            return Response::json($json);
        }

        $customer = Customer::getDataForHistory($place->customer_id);
        $old_places = $customer->delivery_places_for_history;

        $place->delete();

        $new_places = $customer->delivery_places_for_history;

        if (!array_equal_assoc($old_places, $new_places)) {

            $version = CustomerVersion::create([
                'time' => Carbon::now(),
                'customer_id' => $customer->id,
                'customer_data' => json_encode($customer)
            ]);

            Customer::createHistoryRecord(
                "delivery_places", $version->id, "delivery_places",
                json_encode($old_places), json_encode($new_places), 1, $customer->id
            );
        }

        $delivery_places = DeliveryPlace::where('customer_id', $customer->id)->get();

        $json->success = true;
        $json->message = "Xóa thành công!";
        $json->data = $delivery_places;
        return Response::json($json);
    }

    // Xuất Excel
    public function exportExcel()
    {
        return (new FastExcel(Customer::with(['nation', 'province', 'district', 'ward', 'hamlet'])->get()))->download('customers.xlsx', function ($customer) {
            return [
                'Mã KH' => $customer->code,
                'Tên KH' => $customer->fullname,
                'Đối tượng' => $customer->customer_type == 1 ? 'Cá nhân' : 'Tổ chức',
                'Địa chỉ' => $customer->address,
                'Trạng thái' => $customer->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất CSV
    public function exportCSV()
    {
        return (new FastExcel(Customer::with(['nation', 'province', 'district', 'ward', 'hamlet'])->get()))->download('customers.csv', function ($customer) {
            return [
                'Mã KH' => $customer->code,
                'Tên KH' => $customer->fullname,
                'Đối tượng' => $customer->customer_type == 1 ? 'Cá nhân' : 'Tổ chức',
                'Địa chỉ' => $customer->address,
                'Trạng thái' => $customer->status == 0 ? 'Khóa' : 'Hoạt động',
            ];
        });
    }

    // Xuất PDF
    public function exportPDF()
    {
        $customers = Customer::with(['nation', 'province', 'district', 'ward', 'hamlet'])->limit(1)->get();
        $pdf = PDF::loadView($this->view . '.pdf', compact('customers'));
        return $pdf->download('customers.pdf');
    }

    public function getDataForSupplier(Request $request, $id)
    {
        $customer = Customer::where('id', $id)
            ->with([
                'deputies', 'customer_groups'
            ])
            ->firstOrFail();
        $provinces = Province::where('nation_id', '=', $customer->nation_id)->select(['id', 'name'])->get();
        $districts = District::where('province_id', '=', $customer->province_id)->select(['id', 'name'])->get();
        $wards = Ward::where('district_id', '=', $customer->district_id)->select(['id', 'name'])->get();
        $hamlets = Hamlet::where('ward_id', '=', $customer->ward_id)->select(['id', 'name'])->get();
        $json = new stdClass();
        $json->success = true;
        $json->data = $customer;
        $json->extra = [
            'provinces' => $provinces,
            'districts' => $districts,
            'wards' => $wards,
            'hamlets' => $hamlets,
        ];
        return Response::json($json);
    }

    public function searchCustomerByKeywords(Request $request)
    {
        $customers = Customer::searchCustomerByKeywords($request->keywords, $request->all);
        return $this->responseSuccess($customers);
    }

    public function getDataCustomer($id)
    {
        $company_id = auth()->user()->info->company_id;
        $customer = Customer::query()->where('id', $id)->with(['customer_accounts', 'customer_accounts.bank_province'])->first();

        $declare_limit_debt = DeclareLimitDebt::query()->where('customer_id', $id)->where('company_id', $company_id)->first();

        $customer->type_calculate_interest = $declare_limit_debt->type_calculate_interest ?? null;
        $customer->type_calculate_interest_name = $declare_limit_debt ? Customer::TYPE_CALCULATE_INTERESTS[$declare_limit_debt->type_calculate_interest] ?? null : null;
        $customer->limit_interest_bearing_debt = $declare_limit_debt->limit_debt_interest ?? null;
        return $this->responseSuccess($customer);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * thêm nhanh số điện thoại (cá nhân)
     */
    public function createPhoneCustomer(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'phone' => ['required', 'numeric'],
            ],
            [
                'phone.required' => 'Bắt buộc phải nhập',
                'phone.numeric' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thêm SĐT thất bại";
            return Response::json($json);
        }

        $customer = Customer::query()->find($request->customer_id);
        $customer_mobiles = explode(', ', $customer->mobile);
        array_push($customer_mobiles, $request->phone);
        $customer->mobile = implode(", ", $customer_mobiles);
        $customer->save();

        $json->success = true;
        $json->message = "Thêm số điện thoại thành công!";
        $json->data = $customer;

        return Response::json($json);
    }

    public function getInfoContact(Request $request)
    {
        $json = new stdClass();

        $customer = Customer::query()->find($request->customer_id);
        $contacts = $customer->contacts()->select('phones')->addSelect(DB::raw("CONCAT(fullname, ' - ' , phones) AS phone"))->get();;

        $json->success = true;
        $json->data = $contacts;

        return Response::json($json);
    }

    public function submitEditContact(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'fullname' => ['required'],
                'role' => ['required'],
                'phones' => ['required'],
            ],
            [
                'phones.required' => 'Bắt buộc phải nhập',
                'role.required' => 'Bắt buộc phải nhập',
                'fullname.required' => 'Bắt buộc phải nhập',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại";
            return Response::json($json);
        }

        $customerContact = CustomerContact::query()->find($request->id);
        $customerContact->role = $request->role;
        $customerContact->fullname = $request->fullname;
        $customerContact->phones = $request->phones;
        $customerContact->save();

        $json->success = true;
        $json->message = "Thao tác thành công!";
        $json->data = $customerContact;

        return Response::json($json);
    }

    public function submitUsageStatus(Request $request)
    {
        if($request->type == 'product_export') {
            $object = ProductExportRequestDetail::query()->find($request->id);
            $object->usage_status = $request->usage_status;
            $object->save();
        } elseif ($request->type == 'borrow') {
            $object = BorrowSellRequestProduct::query()->find($request->id);
            $object->usage_status = $request->usage_status;
            $object->save();
        } elseif ($request->type == 'external_equipment') {
            $object = ExternalEquipment::query()->find($request->id);
            $object->usage_status = $request->usage_status;
            $object->save();
        } elseif ($request->type == 'external_old') {
            $object = EquipmentOld::query()->find($request->id);
            $object->usage_status = $request->usage_status;
            $object->save();
        }

        $json = new stdClass();
        $json->success = true;
        $json->message = "Thao tác thành công!";

        return Response::json($json);
    }

    public function getDetailExternalOld(Request $request) {
        $oldEquipments = EquipmentOld::query()
            ->with(['product', 'product.model', 'product.brand', 'product.units'])
            ->where('id', $request->id)
            ->orderByDesc('product_export_date')->get();
        $oldEquipments = $oldEquipments->map(function ($item) {
            $item->product_export_date = $item->product_export_date ? Carbon::parse($item->product_export_date)->format('d/m/Y') : null;
            return $item;
        });

        $oldEquipment = $oldEquipments->first();
        $oldEquipment['serials'] = Serial::getSerialForProductOfCustomer($oldEquipment['product_id'], $oldEquipment['product_name'], 'tp',
            null, $oldEquipment['customer_id'], null);

        return $this->responseSuccess($oldEquipment);
    }

    public function getDetailExternalEquipment(Request $request) {
        $externalEquipments = ExternalEquipment::query()
            ->with(['product', 'product.model', 'supplier', 'product.brand', 'product.units'])
            ->where('id', $request->id)->get();


        $externalEquipment = $externalEquipments->first();
        $externalEquipment['serials'] = Serial::getSerialForProductOfCustomer($externalEquipment['product_id'], $externalEquipment['product_name'], 'ncck', @$externalEquipment['product_no_sale_name'] ?? null, $externalEquipment['customer_id'], $externalEquipment['supplier_id']);

        return $this->responseSuccess($externalEquipment);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $customer = Customer::findOrFail($id);
        $attachments = explode(", ", $customer->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);

        $customer->attachments = join(", ", $attachments);

        $customer->save();

        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $customer;

        return Response::json($json);
    }

    public function getCustomerAccounts($id) {
        $customer = Customer::findOrFail($id);
        if ($customer) {
            $customerAccounts = CustomerHasBankAccount::getCustomerAccounts($customer->id);
            return $this->responseSuccess($customerAccounts);
        }
        return $this->responseSuccess([]);
    }

}
