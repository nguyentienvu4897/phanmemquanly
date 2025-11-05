<?php

namespace App\Http\Controllers\Sale;

use App\CustomClasses\Report;
use App\Employee;
use App\ExcelExports\QuotationExcel;
use App\ExcelExports\QuotationExtraContent;
use App\ExcelExports\QuotationList;
use App\Http\Controllers\Controller;
use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Common\Nation;
use App\Model\Common\ReportTemplate;
use App\Model\Product\Barcode;
use App\Model\Product\Brand;
use App\Model\Product\Chapter;
use App\Model\Product\Group;
use App\Model\Product\JobCluster;
use App\Model\Product\JobGroup;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\CustomerRegister;
use App\Model\Sale\LiquidationQuotation;
use App\Model\Sale\Supplier;
use App\Quotation;
use Auth;
use Carbon\Carbon;
use DB;
use FastPDF;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Response;
use Spatie\Permission\Models\Role;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class LiquidationQuotationController extends Controller
{
    protected $view = 'sale.liquidation_quotations';

    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', ReportTemplate::getMerchandisePromoteSale())
            ->get();
        return view($this->view . '.index', compact(['type', 'merchandiseTemplates']));
    }

    public function create()
    {
        $employee = auth()->user();

        // check chưa hoàn thành phiếu hoàn thiện hồ sơ
        if($employee->checkOverdueDeadline()) {
            $message = array(
                "message" => "Có phiếu thông báo hoàn thiện hồ sơ chưa hoàn thành !",
                "alert-type" => "warning"
            );
            return redirect()->route('liquidationQuotationIndex')->with($message);
        }

        $quotation = new LiquidationQuotation();

        return view($this->view . '.create', compact([
            'quotation',
        ]));
    }

    public function store(Request $request)
    {
        $rule = [
            'type' => 'required|in:1,2',
            'price_type' => 'required',
            'date_of_entering' => 'required|numeric|min:1|max:9999',
            'customer_contact_id' => [
                Rule::requiredIf($request->customer_type == 2)
            ],
            'customer_id' => 'required|exists:customers,id',
            'customer_address' => 'required',
            'customer_mobile' => 'nullable',
            'note' => 'nullable|max:255',
            'vat_percent' => 'nullable|numeric|min:0|max:99',
            'vat_cost' => 'required|numeric|min:0|max:999999999999',
            'total_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'footer' => 'required',
            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_place' => 'required|max:255',
            'delivery_place_id' => 'required|exists:delivery_places,id',
            'delivery_ward' => 'nullable|exists:wards,id',
            'quotation_products.*.unit_id' => 'required|exists:units,id',
            'quotation_products.*.price_before_liquidation' => 'required|numeric|min:0|not_in:0',
            'quotation_products.*.price' => 'required|numeric|min:0|not_in:0',
            'quotation_products.*.quantity' => 'required|numeric|min:0|max:999999999999',
            'quotation_products' => 'required|array|min:1',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'revenue_costs.*.value' => 'required|numeric|max:999999999999',
        ];

//        $delivery_cost_tmp = $request->get('delivery_cost_tmp');
//        if($delivery_cost_tmp) {
//            $rule['delivery_cost'] = "nullable|numeric|min:$delivery_cost_tmp|max:999999999999";
//        } else {
//            $rule['delivery_cost'] = "nullable|numeric|min:0|max:999999999999";
//        }

        $translate =
            [
                'type.required' => 'Bắt buộc phải nhập',
                'date_of_entering.required' => 'Bắt buộc phải nhập',
                'date_of_entering.numeric' => 'Không hợp lệ',
                'date_of_entering.min' => 'Phải lớn hơn 0',
                'date_of_entering.max' => 'Phải nhỏ hơn hoặc bằng 9999',
                'customer_contact_id.required' => 'Bắt buộc phải nhập',
                'customer_contact_id.exists' => 'Không hợp lệ',
                'customer_id.required' => 'Bắt buộc phải nhập',
                'customer_id.exists' => 'Không hợp lệ',
                'customer_address.required' => 'Bắt buộc phải nhập',
                'customer_mobile.regex' => 'Không hợp lệ',
                'note.max' => 'Tối đa 255 ký tự',
                'footer.required' => 'Bắt buộc phải nhập',
                'delivery_place.required' => 'Bắt buộc phải nhập',
                'delivery_place.max' => 'Nhập tối đa 255 ký tự',
                'delivery_place_id.required' => 'Bắt buộc phải nhập',
                'delivery_place_id.exists' => 'Không tồn tại trên hệ thống',
                'delivery_cost.numeric' => 'Không hợp lệ',
                'delivery_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',
                'delivery_cost.min' => 'Lớn hơn hoặc bằng 0',

                'vat_cost.numeric' => 'Không hợp lệ',
                'vat_cost.min' => 'Lớn hơn hoặc bằng 0',
                'vat_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',

                'total_cost.numeric' => 'Không hợp lệ',
                'total_cost.min' => 'Lớn hơn hoặc bằng 0',
                'total_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',

                'payed_cost.numeric' => 'Không hợp lệ',
                'payed_cost.min' => 'Lớn hơn hoặc bằng 0',
                'payed_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',

                'quotation_products.*.quantity.numeric' => 'Không hợp lệ',
                'quotation_products.*.quantity.min' => 'Phải lớn hơn 0',
                'quotation_products.*.quantity.max' => 'Nhỏ hơn hoặc bằng 999999999999',
                'quotation_products.*.quantity.required' => 'Bắt buộc nhập',
                'quotation_products.*.quantity.not_in' => 'Phải lớn hơn 0',

                'quotation_products.*.price.min' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.not_in' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.required' => 'Hàng hóa chưa có giá',

                'vat_percent.numeric' => 'Không hợp lệ',
                'vat_percent.min' => 'Lớn hơn hoặc bằng 0',
                'vat_percent.max' => 'Nhỏ hơn hoặc bằng 99',
            ];

//        if($delivery_cost_tmp) {
//            $translate['delivery_cost.min'] = "Lớn hơn hoặc bằng ".number_format($delivery_cost_tmp);
//        } else {
//            $translate['delivery_cost.min'] = "Lớn hơn hoặc bằng 0";
//        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo báo giá thất bại!";
            return Response::json($json);
        }

        $employee = Auth::user();
        $customer = Customer::findOrFail($request->customer_id);
        if ($customer->status == 0) {
            $json->success = false;
            $json->message = "Khách hàng đã bị khóa!";
            return Response::json($json);
        }

        if ($request->vat_percent == 0 && !$customer->no_require_vat && Manufacture::checkVat($request->quotation_products)) {
            return errorResponse("Hàng hóa thuộc hãng " . Manufacture::checkVat($request->quotation_products)->name . " cần VAT khi bán");
        }

        DB::beginTransaction();
        try {
            $count = 1;
            if (Quotation::whereYear('created_at', date("Y"))->count() > 0) {
                $count = Quotation::whereYear('created_at', date("Y"))->max('count') + 1;
            }

            $quotation = new LiquidationQuotation();
            $quotation->parent_id = $request->parent_id;
            $quotation->price_type = $request->price_type;
            $quotation->type = $request->type;
            $quotation->customer_contact_id = $request->customer_contact_id;
            $quotation->customer_contact_name = $request->customer_contact_name;
            $quotation->customer_contact_phone = $request->customer_contact_phone;
            $quotation->code = generateQuotationCode($employee, $count);
            $quotation->count = $count;
            $quotation->date_of_entering = $request->date_of_entering;
            $quotation->customer_id = $request->customer_id;
            $quotation->identity_card_number = $customer->customer_type == 2 ? $customer->tax_code : $customer->identity_card_number;
            $quotation->gara_name = $request->gara_name;
            $quotation->customer_name = $request->customer_name;
            $quotation->customer_type = $customer->customer_type;
            $quotation->customer_mobile = $request->customer_mobile;
            $quotation->customer_fax = $customer->fax;
            $quotation->customer_short_name = $customer->short_name;
            $quotation->customer_address = $request->customer_address;
            $quotation->customer_email = $request->customer_email;
            $quotation->note = $request->note;
            $quotation->delivery_cost = $request->delivery_cost;
            $quotation->total_cost_before_liquidation = $request->total_cost_before_liquidation;
            $quotation->total_liquidation_sale = $request->total_liquidation_sale;
            $quotation->total_cost = $request->total_cost ? $request->total_cost : 0;
            $quotation->vat_percent = $request->vat_percent;
            $quotation->vat_cost = $request->vat_cost;
            $quotation->payed_cost = $request->payed_cost;
            $quotation->status = $request->status;
            $quotation->footer = $request->footer;
            $quotation->delivery_place = $request->delivery_place;
            $quotation->delivery_place_id = $request->delivery_place_id;
            $quotation->delivery_ward = $request->delivery_ward;
            $quotation->header = Auth::user()->info->company->header;
            $quotation->created_by = Auth::user()->id;
            $quotation->quotation_type = LiquidationQuotation::THANH_LY;

            if ($quotation->status == 1) {
                $quotation->approved_date = Carbon::now();
            }

            $quotation->save();

            $quotation->syncProducts($request->quotation_products);
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $quotation->syncCosts($costs);

            $json->success = true;
            if ($quotation->status == 1) {
                $json->message = "Báo giá của bạn đã có hiệu lực";
            }

            if ($quotation->status == 3) {
                $json->message = "Báo giá lưu thành công! Báo giá cần được duyệt trước khi có hiệu lực";
            }
            $json->id = $quotation->id;
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function showByJson($id)
    {
        $quotation = LiquidationQuotation::findOrFail($id);
        $json = new stdClass();
        if (!Auth::user()->canViewQuotation($quotation)) {
            $json->success = false;
            $json->data = [];
            return Response::json($json);
        }
        $data = LiquidationQuotation::getDataForEdit($id);
        $json->data = $data;
        return Response::json($json);
    }

    public function show($id)
    {
        $quotation = LiquidationQuotation::findOrFail($id);
        if (!Auth::user()->canViewQuotation($quotation)) {
            return view('not_found');
        }
        $data = LiquidationQuotation::getDataForShow($id);

        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', ReportTemplate::getMerchandisePromoteSale())
            ->get();

        return view($this->view . '.show', compact(['data', 'quotation', 'merchandiseTemplates']));
    }

    // Xem trước khi duyệt
    public function preview($id)
    {
        $json = new stdClass();
        $quotation = LiquidationQuotation::where('id', $id)->firstOrFail();
        if (!Auth::user()->canViewQuotation($quotation)) {
            $json->success = false;
            $json->data = [];
            return Response::json($json);
        }

        $json->success = true;
        $json->data = $quotation->print_template;
        return Response::json($json);
    }

    public function edit($id)
    {
        $quotation = LiquidationQuotation::findOrFail($id);
        if (!Auth::user()->canEditQuotation($quotation)) {
            return view('not_found');
        }

        $data = LiquidationQuotation::getDataForEdit($id);

        return view($this->view . '.edit', compact([
            'quotation',
            'data'
        ]));
    }

    public function update(Request $request, $id)
    {
        $rule = [
            'type' => 'required|in:1,2',
            'price_type' => 'required',
            'date_of_entering' => 'required|numeric|min:1|max:9999',
            'customer_contact_id' => [
                Rule::requiredIf($request->customer_type == 2)
            ],
            'customer_id' => 'required|exists:customers,id',
            'customer_address' => 'required',
            'customer_mobile' => 'nullable',
            'note' => 'nullable|max:255',
            'vat_percent' => 'nullable|numeric|min:0|max:99',
            'vat_cost' => 'required|numeric|min:0|max:999999999999',
            'total_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:0|max:999999999999',
            'footer' => 'required',
            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'delivery_place' => 'required|max:255',
            'delivery_place_id' => 'required|exists:delivery_places,id',
            'delivery_ward' => 'nullable|exists:wards,id',
            'quotation_products.*.unit_id' => 'required|exists:units,id',
            'quotation_products.*.price_before_liquidation' => 'required|numeric|min:0|not_in:0',
            'quotation_products.*.price' => 'required|numeric|min:0|not_in:0',
            'quotation_products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'quotation_products' => 'required|array|min:1',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'revenue_costs.*.value' => 'required|numeric|max:999999999999',
        ];

//        $delivery_cost_tmp = $request->get('delivery_cost_tmp');
//        if($delivery_cost_tmp) {
//            $rule['delivery_cost'] = "nullable|numeric|min:$delivery_cost_tmp|max:999999999999";
//        } else {
//            $rule['delivery_cost'] = "nullable|numeric|min:0|max:999999999999";
//        }

        $translate =
            [
                'type.required' => 'Bắt buộc phải nhập',
                'date_of_entering.required' => 'Bắt buộc phải nhập',
                'date_of_entering.numeric' => 'Không hợp lệ',
                'date_of_entering.min' => 'Phải lớn hơn 0',
                'date_of_entering.max' => 'Phải nhỏ hơn hoặc bằng 9999',
                'customer_contact_id.required' => 'Bắt buộc phải nhập',
                'customer_contact_id.exists' => 'Không hợp lệ',
                'customer_id.required' => 'Bắt buộc phải nhập',
                'customer_id.exists' => 'Không hợp lệ',
                'customer_address.required' => 'Bắt buộc phải nhập',
                'customer_mobile.regex' => 'Không hợp lệ',
                'note.max' => 'Tối đa 255 ký tự',
                'footer.required' => 'Bắt buộc phải nhập',
                'delivery_place.required' => 'Bắt buộc phải nhập',
                'delivery_place.max' => 'Nhập tối đa 255 ký tự',
                'delivery_place_id.required' => 'Bắt buộc phải nhập',
                'delivery_place_id.exists' => 'Không tồn tại trên hệ thống',
                'delivery_cost.numeric' => 'Không hợp lệ',
                'delivery_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',
                'delivery_cost.min' => 'Lớn hơn hoặc bằng 0',

                'vat_cost.numeric' => 'Không hợp lệ',
                'vat_cost.min' => 'Lớn hơn hoặc bằng 0',
                'vat_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',

                'total_cost.numeric' => 'Không hợp lệ',
                'total_cost.min' => 'Lớn hơn hoặc bằng 0',
                'total_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',

                'payed_cost.numeric' => 'Không hợp lệ',
                'payed_cost.min' => 'Lớn hơn hoặc bằng 0',
                'payed_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',

                'quotation_products.*.price.required' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.min' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.not_in' => 'Hàng hóa chưa có giá',
                'quotation_products.*.quantity.numeric' => 'Không hợp lệ',
                'quotation_products.*.quantity.min' => 'Phải lớn hơn 0',
                'quotation_products.*.quantity.max' => 'Nhỏ hơn hoặc bằng 999999999999',
                'quotation_products.*.quantity.required' => 'Bắt buộc nhập',
                'quotation_products.*.quantity.not_in' => 'Phải lớn hơn 0',

                'vat_percent.numeric' => 'Không hợp lệ',
                'vat_percent.min' => 'Lớn hơn hoặc bằng 0',
                'vat_percent.max' => 'Nhỏ hơn hoặc bằng 99',
            ];

//        if($delivery_cost_tmp) {
//            $translate['delivery_cost.min'] = "Lớn hơn hoặc bằng ".number_format($delivery_cost_tmp);
//        } else {
//            $translate['delivery_cost.min'] = "Lớn hơn hoặc bằng 0";
//        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );
        $quotation = LiquidationQuotation::findOrFail($id);

        $json = new stdClass();

        if ($validate->fails() || !Auth::user()->canEditQuotation($quotation)) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Chỉnh sửa báo giá thất bại!";
            return Response::json($json);
        }

        $customer = Customer::findOrFail($request->customer_id);
        if ($customer->status == 0) {
            $json->success = false;
            $json->message = "Khách hàng đã bị khóa!";
            return Response::json($json);
        }

        if ($request->vat_percent == 0 && !$customer->no_require_vat && Manufacture::checkVat($request->quotation_products)) {
            return errorResponse("Hàng hóa thuộc hãng " . Manufacture::checkVat($request->quotation_products)->name . " cần VAT khi bán");
        }

        DB::beginTransaction();
        try {

            $employee = Auth::user();
            $quotation->type = $request->type;
            $quotation->customer_contact_id = $request->customer_contact_id;
            $quotation->customer_contact_name = $request->customer_contact_name;
            $quotation->customer_contact_phone = $request->customer_contact_phone;
            $quotation->date_of_entering = $request->date_of_entering;

            $quotation->customer_id = $request->customer_id;
            $quotation->identity_card_number = $customer->customer_type == 2 ? $customer->tax_code : $customer->identity_card_number;
            $quotation->gara_name = $request->gara_name;
            $quotation->customer_name = $request->customer_name;
            $quotation->customer_type = $customer->customer_type;
            $quotation->customer_mobile = $request->customer_mobile;
            $quotation->customer_fax = $customer->fax;
            $quotation->customer_short_name = $customer->short_name;
            $quotation->customer_address = $request->customer_address;
            $quotation->customer_email = $request->customer_email;

            $quotation->note = $request->note;
            $quotation->delivery_cost = $request->delivery_cost;
            $quotation->total_cost_before_liquidation = $request->total_cost_before_liquidation;
            $quotation->total_liquidation_sale = $request->total_liquidation_sale;
            $quotation->total_cost = $request->total_cost ? $request->total_cost : 0;
            $quotation->vat_percent = $request->vat_percent;
            $quotation->vat_cost = $request->vat_cost;
            $quotation->payed_cost = $request->payed_cost;
            $quotation->status = $request->status;
            $quotation->footer = $request->footer;
            $quotation->delivery_place = $request->delivery_place;
            $quotation->delivery_place_id = $request->delivery_place_id;
            $quotation->delivery_ward = $request->delivery_ward;
            $quotation->header = Auth::user()->info->company->header;

            if ($quotation->status == 1) {
                $quotation->approved_date = Carbon::now();
            }

            $quotation->save();
            $quotation->syncProducts($request->quotation_products);
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $quotation->syncCosts($costs);

            $json->success = true;
            if ($quotation->status == 1) {
                $json->message = "Báo giá của bạn đã có hiệu lực";
            }
            if ($quotation->status == 3) {
                $json->message = "Báo giá lưu thành công! Báo giá cần được duyệt trước khi có hiệu lực";
            }
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    //    Hàm xóa báo giá
    public function delete($id)
    {
        $quotation = LiquidationQuotation::findOrFail($id);
        if (!Auth::user()->canEditQuotation($quotation)) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('quotationIndex')->with($message);
        }

        $quotation->status = 0;
        $quotation->save();

        $message = array(
            "message" => "Xóa báo giá thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('quotationIndex')->with($message);
    }

    // Xuất Excel danh sách
    public function exportExcelList()
    {
        $quotations = LiquidationQuotation::select([
            'id',
            'created_at',
            'code',
            'customer_id',
            'payed_cost',
            'created_by',
            'approved_date',
            'status'
        ])->with([
            'customer',
            'employee_create',
        ])->where('status', '!=', 0)->where('created_by', Auth::user()->id)->get();

        return (new QuotationList)
            ->forData($quotations)
            ->download('Danh_sach_bao_gia.xlsx');
    }

    // Xuất PDF danh sách
    public function exportPDFList()
    {
        $data = LiquidationQuotation::select([
            'id',
            'created_at',
            'code',
            'customer_id',
            'payed_cost',
            'created_by',
            'approver_id',
            'approved_date',
            'status'
        ])->with([
            'customer',
            'employee_create',
            'approver' => function ($query) {
                $query->with('info');
            }
        ])->where('status', '!=', 0)->where('created_by', Auth::user()->id)->get();
        $pdf = FastPDF::loadView('quotations.exports.list', compact('data'))->setPaper('a4');
        return $pdf->download('Danh_sach_bao_gia.pdf');
    }

    // Lấy dữ liệu để tạo hợp đồng
    public function getDataForContract($id)
    {
        $quotation = LiquidationQuotation::findOrFail($id);
        $json = new stdClass();
        if (!$quotation->canCreateLiquidationContract()) {
            $json->success = false;
            $json->message = 'Báo giá đã chọn không hợp lệ';
            $json->data = [];
            return Response::json($json);
        }
        $data = LiquidationQuotation::getDataForContract($id);
        $json->data = $data;
        return Response::json($json);
    }

    public function getDataForLiquidationOrder($id)
    {
        $quotation = LiquidationQuotation::findOrFail($id);
        $json = new stdClass();
        if (!$quotation->canCreateLiquidationOrder()) {
            $json->success = false;
            $json->message = 'Báo giá đã chọn không thể bán lẻ';
            $json->data = [];
            return Response::json($json);
        }
        $json->success = true;
        $data = LiquidationQuotation::getDataForContract($id);
        $json->data = $data;
        return Response::json($json);
    }

    // Lấy các thông tin để đăng ký khách hàng
    public function registerCustomerInfo($id)
    {
        $quotation = LiquidationQuotation::findOrFail($id);
        $json = new stdClass();
        $config = Config::getConfig();
        $json->data = [
            'employee' => Auth::user()->fullname,
            'customer_register_expiry' => $config->customer_register_expiry . ' ngày',
            'quotation_id' => $quotation->id,
            'quotation_code' => $quotation->code,
            'customer' => $quotation->customer,
            'contact' => $quotation->contact
        ];
        return Response::json($json);
    }

    // Đăng ký khách hàng
    public function registerCustomer($id, Request $request)
    {
        $quotation = LiquidationQuotation::findOrFail($id);
        $json = new stdClass();
        if (!Auth::user()->canRegisterCustomer($quotation)) {
            $json->success = false;
            $json->message = "Không có quyền đăng ký khách hàng này!";
            return Response::json($json);
        }

        if (Auth::user()->registedCustomer($quotation)) {
            $json->success = false;
            $json->message = "Bạn đã đăng ký khách hàng này rồi!";
            return Response::json($json);
        }

        $validate = Validator::make(
            $request->all(),
            [
                'note' => 'required|max:255'
            ],
            [
                'note.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được nhập quá 255 ký tự',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Đăng ký khách hàng thất bại!";
            return Response::json($json);
        }

        $config = Config::getConfig();

        $customer_register = new CustomerRegister();
        $customer_register->quotation_id = $quotation->id;
        $customer_register->employee_id = Auth::user()->id;
        $customer_register->customer_id = $quotation->customer_id;
        $customer_register->customer_contact_id = $quotation->customer_contact_id;
        $customer_register->expired_date = Carbon::now()->addDays($config->customer_register_expiry);
        $customer_register->note = $request->note;
        $customer_register->save();

        $json->success = true;
        $json->message = "Đăng ký khách hàng thành công!";
        return Response::json($json);
    }

    public function viewMerchandisePromoteSale($id, Request $request)
    {
        $json = new stdClass();

        $liquidationQuotation = LiquidationQuotation::where('id', $id)->firstOrFail();
        $template = $this->getTemplateMerchandisePromoteSale($liquidationQuotation, $request);

        $json->success = true;
        $json->data = $template;
        return Response::json($json);
    }

    public function printMerchandisePromoteSale($id, Request $request)
    {
        $liquidationQuotation = LiquidationQuotation::where('id', $id)->firstOrFail();

        $template = $this->getTemplateMerchandisePromoteSale($liquidationQuotation, $request);
        return view('print_landscape', compact('template'));
    }

    public function getTemplateMerchandisePromoteSale($liquidationQuotation, Request $request)
    {
        if (!Auth::user()->canViewQuotation($liquidationQuotation)) return view('not_found');

        $template_type = $request->template_type ?: 0;
        $template = ReportTemplate::where('id', $request->get('template_id'))->firstOrFail();
        /** @var LiquidationQuotation $liquidationQuotation */
        $template = fillReport($template->template, $liquidationQuotation->getPrintMerchandisePromoteSaleTemplate($template_type));
        $template = clearNull($template);

        if ($request->get('print_specifications')) {
            $template_ = ReportTemplate::where('id', ReportTemplate::BAO_GIA_THONG_SO_KY_THUAT)->firstOrFail();
            $template_ = fillReport($template_->template, $liquidationQuotation->getPrintSpecifications());
            $template_ = clearNull($template_);

            $template .= '<br><br><br><hr><br><br><br>' . $template_;
        }

        return $template;
    }
}
