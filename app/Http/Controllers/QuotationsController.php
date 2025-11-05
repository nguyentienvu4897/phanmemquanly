<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationHelper;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerGroup;
use App\Model\Sale\CustomerContact;
use App\Model\Sale\PromoCampaign;
use App\Employee;
use App\Model\Common\Nation;
use App\Model\Product\ProductCategory;
use App\Quotation;
use App\Model\Sale\QuotationProduct;
use App\Model\Product\TmpProduct;
use Illuminate\Http\Request;
use App\Model\Product\Origin;
use App\Model\Product\Unit;
use App\Model\Product\Unittech;
use App\Model\Sale\CustomerRegister;
use App\Model\Common\Config;
use App\Model\Common\Department;
use Illuminate\Validation\Rule;
use Validator;
use Auth;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Category;
use App\Product;
use Spatie\Permission\Models\Role;
use \stdClass;
use Response;
use DB;
use \Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Common\Company;
use App\Model\Sale\Supplier;
use App\Model\Sale\NormalQuotation;
use FastPDF;
use App\CustomClasses\Report;
use App\ExcelExports\QuotationExcel;
use App\ExcelExports\QuotationList;
use App\ExcelExports\QuotationExtraContent;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\JobCluster;
use App\Model\Product\Barcode;
use App\Model\Product\ProductGroupClassify;

class QuotationsController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $quotation_type = $request->get('quotation_type');

        if ($quotation_type == 'cost-fix') {
            $printMerchandiseIds = ReportTemplate::printMerchandiseTemplates2();
        } else {
            $printMerchandiseIds = ReportTemplate::printMerchandiseTemplates();
        }
        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', $printMerchandiseIds)
            ->get();

        return view('quotations.index', compact(['type', 'merchandiseTemplates', 'quotation_type']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $quotations = Quotation::searchByFilter($request);

        return Datatables::of($quotations)
            ->addColumn('customer_phone', function ($quotation) {
                return $quotation->customer_contact_phone ? $quotation->customer_contact_phone : $quotation->customer_mobile;
            }, 4)
            ->editColumn('code', function ($quotation) {
                $result = '';
                if ($quotation->quotation_type == Quotation::THUONG) {
                    $result = '<div><a target="_blank" href="' . route('quotationShowData', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
                    if ($quotation->root) {
                        $result = $result . '<small><i>Được tạo lại từ báo giá <a href="' . route('quotationShowData', $quotation->root->id) . '"><small>' . $quotation->root->code . '</small></a></i></small>';
                    }
                } else if ($quotation->quotation_type == Quotation::THANH_LY) {
                    $result = '<div><a target="_blank" href="' . route('liquidationQuotationShow', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
                } else if ($quotation->quotation_type == Quotation::SUA_CHUA) {
                    $result = '<div><a target="_blank" href="' . route('quotationShowData', $quotation->id) . '" title="Xem báo giá">' . $quotation->code . '</a></div>';
                    if ($quotation->root) {
                        $result = $result . '<small><i>Được tạo lại từ báo giá <a href="' . route('quotationShowData', $quotation->root->id) . '"><small>' . $quotation->root->code . '</small></a></i></small>';
                    }
                }
                return $result;
            })
            ->editColumn('created_at', function ($quotation) {
                if ($quotation->created_at) {
                    return Carbon::parse($quotation->created_at)->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('approved_date', function ($quotation) {
                if ($quotation->approved_date) {
                    return Carbon::parse($quotation->approved_date)->format("d/m/Y");
                } else {
                    return '';
                }
            })
            ->editColumn('customer_id', function ($quotation) {
                return $quotation->customer ? $quotation->customer->code . " - " . $quotation->customer_name : '';
            })
            ->editColumn('created_by', function ($quotation) {
                if ($quotation->employee_create) {
                    return $quotation->employee_create->info->department->code . ' - ' . $quotation->employee_create->fullname;
                }
            })
            ->editColumn('payed_cost', function ($quotation) {
                return formatCurrency($quotation->payed_cost);
            })
            ->editColumn('status', function ($quotation) {
                if ($quotation->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($quotation->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($quotation->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($quotation->status == 4) {
                    return '<span class="bg-danger status-span">Hết hiệu lực</span>';
                } else if ($quotation->status == 5) {
                    return '<span class="bg-success status-span">Đã lập hợp đồng</span>';
                }
            })
            ->addColumn('action', function ($quotation) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result . '<a href="' . route('quotation.print', $quotation->id) . '" title="In báo giá" class="dropdown-item print-quotation" data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   In báo giá</a> ';
                if (Auth::user()->can('Xuất Excel báo giá')) {
                    $result = $result . '<a href="#" title="Xuất Excel" class="dropdown-item export-quotation" data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   Xuất Excel</a> ';
                }
                if ($quotation->quotation_type == Quotation::THUONG) {
                    if($quotation->canCopy() || auth()->id() == $quotation->created_by) {
                        $result = $result . '<a href="' . route('quotationCreate') . '?copy=' . $quotation->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    }
                    if (Auth::user()->id == $quotation->created_by) {
                        if ($quotation->has_tmp_product && !$quotation->child) $result = $result . '<a href="' . route('quotation.tmpProductChange', $quotation->id) . '" title="Làm lại báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Làm lại báo giá</a> ';
                        if ($quotation->status == 3) {
                            $result = $result . ' <a href="' . route('quotationEdit', $quotation->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                            $result = $result . ' <a href="' . route('quotationDelete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                        }
                        if ($quotation->status == 1) {
                            $result = $result . '<a href="javascript:void(0)" title="Đăng ký khách hàng" data-quotation="' . $quotation->id . '" class="dropdown-item customer-register"><i class ="fa fa-angle-right"></i> Đăng ký khách hàng</a>';
                        }
                    }

                    if ($quotation->canCreateContract() || $quotation->canCreateSaleOrder() || $quotation->canCreateRuleContract()) {
                        $result = $result . '<a href="" title="Lập đơn hàng, hợp đồng" class="dropdown-item create-order-contract"
                        data-can_create_contract = "' . $quotation->canCreateContract() . ' "
                        data-can_sale_order = "' . $quotation->canCreateSaleOrder() . ' "
                        data-can_ruler_contract = "' . $quotation->canCreateRuleContract() . ' "
                     data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   Lập đơn hàng, hợp đồng</a> ';
                    }

                } else if ($quotation->quotation_type == Quotation::THANH_LY) {

                    if($quotation->canCopy() || auth()->id() == $quotation->created_by) {
                        $result = $result . '<a href="' . route('liquidationQuotationCreate') . '?copy=' . $quotation->id . '" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    }

                    if (Auth::user()->id == $quotation->created_by) {
                        if ($quotation->status == 3) {
                            $result = $result . ' <a href="' . route('liquidationQuotationEdit', $quotation->id) . '" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                            $result = $result . ' <a href="' . route('liquidationQuotationDelete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                        }
                    }

                    if ($quotation->canCreateLiquidationContract()) {
                        $result = $result . '<a href="" title="Lập đơn hàng, hợp đồng" class="dropdown-item create-order-contract"
                        data-can_create_liquidation_contract = "' . $quotation->canCreateLiquidationContract() . ' "
                        data-can_create_liquidation_order = "' . $quotation->canCreateLiquidationOrder() . ' "

                     data-id="' . $quotation->id . '"><i class ="fa fa-angle-right"></i>   Lập đơn hàng, hợp đồng</a> ';
                    }

                } else if ($quotation->quotation_type == Quotation::SUA_CHUA) {
                    if($quotation->canCopy() || auth()->id() == $quotation->created_by) {
                        $result = $result . '<a href="' . route('quotationCreate') . '?copy=' . $quotation->id . '&quotation_type=cost-fix" title="Sao chép báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép báo giá</a> ';
                    }

                    if (Auth::user()->id == $quotation->created_by) {
                        if ($quotation->has_tmp_product && !$quotation->child) $result = $result . '<a href="' . route('quotation.tmpProductChange', $quotation->id) . '" title="Làm lại báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Làm lại báo giá</a> ';
                        if ($quotation->status == 3) {
                            $result = $result . ' <a href="' . route('quotationEdit', $quotation->id) . '?quotation_type=cost-fix" title="Chỉnh sửa báo giá" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa báo giá</a>';
                            $result = $result . ' <a href="' . route('quotationDelete', $quotation->id) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa báo giá</a>';
                        }
                        if ($quotation->status == 1) {
                            $result = $result . '<a href="javascript:void(0)" title="Đăng ký khách hàng" data-quotation="' . $quotation->id . '" class="dropdown-item customer-register"><i class ="fa fa-angle-right"></i> Đăng ký khách hàng</a>';
                        }
                    }

                    if ($quotation->canCreateContract()) {
                        $result = $result . ' <a href="' . route('contractCreate') . '?quotation=' . $quotation->id . '" title="Tạo hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo hợp đồng</a>';
                    }
                    if ($quotation->canCreateSaleOrder()) {
                        $result = $result . ' <a href="' . route('saleOrder.create') . '?quotation=' . $quotation->id . '" title="Tạo đơn hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo đơn hàng</a>';
                    }
                }
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'status', 'action', 'customer_id'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        return "Chức năng không còn được sử dụng ! vui lòng ấn nút quay lại trên trình duyệt !";
        $employee = Auth::user();

        // check chưa hoàn thành phiếu hoàn thiện hồ sơ
        if($employee->checkOverdueDeadline()) {
            $message = array(
                "message" => "Có phiếu thông báo hoàn thiện hồ sơ chưa hoàn thành !",
                "alert-type" => "warning"
            );
            return redirect()->route('quotationIndex')->with($message);
        }

        $quotation_type = $request->get('quotation_type');
        $quotation = new Quotation();
        $coefficient_price_delivery = auth()->user()->info->company->coefficient_price_delivery;

        return view('quotations.create', compact(['quotation', 'quotation_type', 'coefficient_price_delivery']));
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
            'delivery_place' => 'required|max:255',
            'delivery_place_id' => 'required|exists:delivery_places,id',
            'delivery_ward' => 'nullable|exists:wards,id',
            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'quotation_products.*.unit_id' => 'required|exists:units,id',
            'quotation_products.*.price' => 'required|numeric|min:0|not_in:0',
            'quotation_products.*.quantity' => 'required|numeric|min:0|max:999999999999',
            'quotation_products' => [
                Rule::requiredIf($request->quotation_type != 3),
                'array',
                'min:1'
            ],
            'quotation_attachment_ids' => 'nullable|array|exists:files,id',

            'costs' => 'required_if:quotation_type,3|array|min:1',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|min:1|max:999999999999',

            'revenue_costs' => 'required_if:quotation_type,3|array|min:1',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'revenue_costs.*.value' => 'required|numeric|min:1|max:999999999999',
        ];

//        $delivery_cost_tmp = $request->get('delivery_cost_tmp');
//        if($delivery_cost_tmp) {
//            $rule['delivery_cost'] = "nullable|numeric|min:$delivery_cost_tmp|max:999999999999";
//        } else {
//            $rule['delivery_cost'] = "nullable|numeric|min:0|max:999999999999";
//        }

        $translate = [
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


                'vat_percent.numeric' => 'Không hợp lệ',
                'vat_percent.min' => 'Lớn hơn hoặc bằng 0',
                'vat_percent.max' => 'Nhỏ hơn hoặc bằng 99',

                'quotation_products.*.price.min' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.not_in' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.required' => 'Hàng hóa chưa có giá',

                'costs.required_if' => 'Chi phí là bắt buộc',
                'costs.*.min' => 'Không được để trống',

                'revenue_costs.required_if' => 'Chi phí là bắt buộc',
                'revenue_costs.*.min' => 'Không được để trống'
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

        if ($request->quotation_products && !$this->validatePromoCampaigns($request->quotation_products, $request->customer_id, Auth::user()->id)) {
            $json->success = false;
            $json->message = "Có chương trình khuyến mại không hợp lệ 33!";
            return Response::json($json);
        }

        /** @var Employee $employee */
        $employee = Auth::user();

        $customer = Customer::findOrFail($request->customer_id);
        if ($customer->status == 0) {
            $json->success = false;
            $json->message = "Khách hàng đã bị khóa!";
            return Response::json($json);
        }

        if ($request->vat_percent == 0 && !$customer->no_require_vat && $request->quotation_products && Manufacture::checkVat($request->quotation_products)) {
            return errorResponse("Hàng hóa thuộc hãng " . Manufacture::checkVat($request->quotation_products)->name . " cần VAT khi bán");
        }

        DB::beginTransaction();
        try {
            $count = 1;
            if (Quotation::whereYear('created_at', date("Y"))->count() > 0) {
                $count = Quotation::whereYear('created_at', date("Y"))->max('count') + 1;
            }

            $quotation = new Quotation();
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
            $quotation->quotation_type = $request->quotation_type;

            if ($quotation->status == 1) $quotation->approved_date = Carbon::now();

            $quotation->save();

            if ($request->quotation_products)
                $quotation->syncProducts($request->quotation_products);
            $quotation->syncAttachments($request->quotation_attachment_ids);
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
        $quotation = Quotation::findOrFail($id);
        $json = new stdClass();
        if (!Auth::user()->canViewQuotation($quotation)) {
            $json->success = false;
            $json->data = [];
            return Response::json($json);
        }
        $data = Quotation::getDataForEdit($id);
        $json->data = $data;
        return Response::json($json);
    }

    public function show($id)
    {
        $quotation = Quotation::findOrFail($id);
        if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        $data = Quotation::getDataForShow($id);

        $vatNote = formatCurrency($quotation->vat_percent) ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';
        $deliveryNote = formatCurrency($quotation->delivery_cost) ? 'Đã bao gồm chi phí vận chuyển' : 'Chưa bao gồm chi phí vận chuyển';

        $footerReplace = str_replace('{{VAT_NOTE}}', $vatNote, $quotation->footer);
        $footerReplace2 = str_replace('{{VAN_CHUYEN_NOTE}}', $deliveryNote, $footerReplace);

        $data['footer'] = $footerReplace2;

        $printMerchandiseIds = ReportTemplate::printMerchandiseTemplates();

        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', $printMerchandiseIds)
            ->get();

        return view('quotations.show', compact(['data', 'quotation', 'merchandiseTemplates']));
    }

    // In
    public function print(Request $request, $id)
    {
        $quotation = Quotation::where('id', $id)->firstOrFail();
        if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        $print_type = empty($request->print_type) ? 0 : $request->print_type;
        $template = $quotation->getPrintTemplate($print_type);
        return view('print', compact('template'));
    }

    // In thông số đầy đủ
    public function printExtraContent(Request $request, $id)
    {
        $quotation = Quotation::where('id', $id)->firstOrFail();
        if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        $price = empty($request->price) ? 0 : $request->price;
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_BAO_GIA)->firstOrFail();
        $template = fillReport($template->template, $quotation->getExtraContent($price));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    // Xuất Excel
    public function exportExcel($id, Request $request)
    {
        $quotation = Quotation::where('id', $id)->firstOrFail();
        if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new QuotationExcel)
            ->forData($quotation->excel_data)
            ->forOrientation($request->orientation ? $request->orientation : 'portrait')
            ->download('Bao_gia.xlsx');
    }

    // Xuất excel phụ lục
    public function exportExtraContentExcel($id)
    {
        $quotation = Quotation::where('id', $id)->firstOrFail();
        if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new QuotationExtraContent)
            ->forData($quotation->excel_extra_content)
            ->download('Ban_in_day_du_thong_so_ky_thuat.xlsx');
    }

    // Xem trước khi duyệt
    public function preview($id)
    {
        $quotation = Quotation::where('id', $id)->firstOrFail();
        $json = new stdClass();

        if (!Auth::user()->canViewQuotation($quotation)) {
            $json->success = false;
            $json->data = [];
            return Response::json($json);
        }

        $json->success = true;
        $json->data = $quotation->print_template;

        return Response::json($json);
    }

    public function edit(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);
        $quotation_type = $request->get('quotation_type');
        if (!Auth::user()->canEditQuotation($quotation)) return view('not_found');
        $coefficient_price_delivery = auth()->user()->info->company->coefficient_price_delivery;

        $data = Quotation::getDataForEdit($id);

        return view('quotations.edit', compact(['quotation', 'data', 'quotation_type', 'coefficient_price_delivery']));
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
            'delivery_place' => 'required|max:255',
            'delivery_place_id' => 'required|exists:delivery_places,id',
            'delivery_ward' => 'nullable|exists:wards,id',
            'delivery_cost' => 'nullable|numeric|min:0|max:999999999999',
            'quotation_products.*.unit_id' => 'required|exists:units,id',
            'quotation_products.*.price' => 'required|numeric|min:0|not_in:0',
            'quotation_products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'quotation_products' => [
                Rule::requiredIf($request->quotation_type != 3),
                'array',
                'min:1'
            ],
            'costs' => 'required_if:quotation_type,3|array|min:1',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|min:1|max:999999999999',

            'revenue_costs' => 'required_if:quotation_type,3|array|min:1',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'revenue_costs.*.value' => 'required|numeric|min:1|max:999999999999',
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
                'delivery_cost.min' => 'Lớn hơn hoặc bằng 0',
                'delivery_cost.max' => 'Nhỏ hơn hoặc bằng 999999999999',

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

                'vat_percent.numeric' => 'Không hợp lệ',
                'vat_percent.min' => 'Lớn hơn hoặc bằng 0',
                'vat_percent.max' => 'Nhỏ hơn hoặc bằng 99',

                'quotation_products.*.price.min' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.not_in' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.required' => 'Hàng hóa chưa có giá',

                'costs.required_if' => 'Chi phí là bắt buộc',
                'costs.*.min' => 'Không được để trống',

                'revenue_costs.required_if' => 'Chi phí là bắt buộc',
                'revenue_costs.*.min' => 'Không được để trống'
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
        /** @var Quotation $quotation */
        $quotation = Quotation::findOrFail($id);

        $json = new stdClass();

        if ($validate->fails() || !Auth::user()->canEditQuotation($quotation)) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Chỉnh sửa báo giá thất bại!";
            return Response::json($json);
        }

        if ($request->quotation_products && !$this->validatePromoCampaigns($request->quotation_products, $request->customer_id, Auth::user()->id)) {
            $json->success = false;
            $json->message = "Có chương trình khuyến mại không hợp lệ 44!";
            return Response::json($json);
        }

        $customer = Customer::findOrFail($request->customer_id);
        if ($customer->status == 0) {
            $json->success = false;
            $json->message = "Khách hàng đã bị khóa!";
            return Response::json($json);
        }

        if ($request->vat_percent == 0 && !$customer->no_require_vat && $request->quotation_products && Manufacture::checkVat($request->quotation_products)) {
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

            if ($quotation->status == 1) $quotation->approved_date = Carbon::now();

            $quotation->save();
            if ($request->quotation_products)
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
        $quotation = Quotation::findOrFail($id);
        if (!Auth::user()->canEditQuotation($quotation)) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }

        $quotation->status = 0;
        $quotation->save();

        $message = array(
            "message" => "Xóa báo giá thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    // Xuất Excel danh sách
    public function exportExcelList()
    {
        $quotations = Quotation::select([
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
        $data = Quotation::select([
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
        $quotation = Quotation::findOrFail($id);
        $json = new stdClass();
        if (!$quotation->canCreateContract()) {
            $json->success = false;
            $json->message = 'Báo giá đã chọn không hợp lệ';
            $json->data = [];
            return Response::json($json);
        }
        $data = NormalQuotation::getDataForContract($id);
        $json->data = $data;
        return Response::json($json);
    }

    public function getDataForSaleOrder($id)
    {
        $quotation = Quotation::findOrFail($id);
        $json = new stdClass();
        if (!$quotation->canCreateSaleOrder()) {
            $json->success = false;
            $json->message = 'Báo giá đã chọn không thể bán lẻ';
            $json->data = [];
            return Response::json($json);
        }
        $json->success = true;
        $data = NormalQuotation::getDataForContract($id);
        $json->data = $data;
        return Response::json($json);
    }

    public function getDataForRuleContract($id)
    {
        $quotation = Quotation::findOrFail($id);
        $json = new stdClass();
        if (!$quotation->canCreateRuleContract()) {
            $json->success = false;
            $json->message = 'Báo giá đã chọn không hợp lệ';
            $json->data = [];
            return Response::json($json);
        }
        $json->success = true;
        $data = Quotation::getDataForContract($id);
        $json->data = $data;
        return Response::json($json);
    }

    // Lấy các thông tin để đăng ký khách hàng
    public function registerCustomerInfo($id)
    {
        $quotation = Quotation::findOrFail($id);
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
        $quotation = Quotation::findOrFail($id);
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

        // gửi thông báo cho users có quyền xem danh sách đăng ký khách hàng
        $customer = Customer::query()->findOrFail($quotation->customer_id);
        $content = Auth::user()->fullname . ' - ' . 'Phòng ' . Auth::user()->info->department->name .
            " vừa đăng ký khách hàng <b>" . $customer->code . ' - ' . $customer->fullname . "</b>";
        $url = route("customerRegister.index", false);
        NotificationHelper::sendNotifyWithPermission('Xem danh sách khách hàng đã đăng ký', $url, $content);

        return Response::json($json);
    }

    public function tmpProductChange($id)
    {
        $quotation = Quotation::findOrFail($id);
        if ($quotation->created_by != Auth::user()->id) return view('not_found');

        $data = Quotation::getDataForTmpProductChange($id);

        return view('quotations.tmp_product_change', compact(['quotation', 'data']));
    }

    public function tmpProductChangeStore(Request $request, $id)
    {
        $rule = [
            'quotation_products.*.unit_id' => 'required|exists:units,id',
            'quotation_products.*.price' => 'required|numeric|min:0|not_in:0',
            'quotation_products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'quotation_products' => 'required|array|min:1'
        ];

        $translate =
            [

                'quotation_products.*.quantity.numeric' => 'Không hợp lệ',
                'quotation_products.*.quantity.min' => 'Phải lớn hơn 0',
                'quotation_products.*.quantity.max' => 'Nhỏ hơn hoặc bằng 999999999999',
                'quotation_products.*.quantity.required' => 'Bắt buộc nhập',
                'quotation_products.*.quantity.not_in' => 'Phải lớn hơn 0',

                'quotation_products.*.price.min' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.not_in' => 'Hàng hóa chưa có giá',
                'quotation_products.*.price.required' => 'Hàng hóa chưa có giá'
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
            $json->message = "Tạo báo giá thất bại!";
            return Response::json($json);
        }

        foreach ($request->quotation_products as $quotation_product) {
            if (!isset($quotation_product['product_id'])) {
                $json->success = false;
                $json->message = "Báo giá còn hàng tạm chưa duyệt!";
                return Response::json($json);
            }
        }

        $root = Quotation::findOrFail($id);

        $exist = Quotation::where('root_id', $root->id)->first();
        if ($exist) {
            $json->success = false;
            $json->message = "Không thể tạo lại một báo giá nhiều lần!";
            return Response::json($json);
        }

        $customer = Customer::findOrFail($root->customer_id);
        if ($customer->status == 0) {
            $json->success = false;
            $json->message = "Khách hàng đã bị khóa!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $employee = Auth::user();
            $count = 1;
            if (Quotation::whereYear('created_at', date("Y"))->count() > 0) {
                $count = Quotation::whereYear('created_at', date("Y"))->max('count') + 1;
            }

            $quotation = new Quotation();
            $quotation->root_id = $root->id;
            $quotation->customer_type = $root->customer_type;
            $quotation->identity_card_number = $root->identity_card_number;
            $quotation->type = $root->type;
            $quotation->price_type = $root->price_type;
            $quotation->customer_contact_id = $root->customer_contact_id;
            $quotation->customer_contact_name = $root->customer_contact_name;
            $quotation->customer_contact_phone = $root->customer_contact_phone;
            $quotation->gara_name = $root->gara_name;
            $quotation->code = generateQuotationCode($employee, $count);
            $quotation->count = $count;
            $quotation->date_of_entering = $root->date_of_entering;
            $quotation->approver_id = $root->approver_id;
            $quotation->customer_id = $root->customer_id;
            $quotation->customer_name = $root->customer_name;
            $quotation->customer_mobile = $root->customer_mobile;
            $quotation->customer_fax = $root->fax;
            $quotation->customer_address = $root->customer_address;
            $quotation->customer_email = $root->customer_email;
            $quotation->note = $root->note;
            $quotation->total_cost = $request->total_cost ? $request->total_cost : 0;
            $quotation->vat_percent = $root->vat_percent;
            $quotation->vat_cost = $request->vat_cost;
            $quotation->payed_cost = $request->payed_cost;
            $quotation->status = $root->status;
            $quotation->footer = $root->footer;
            $quotation->delivery_place = $root->delivery_place;
            $quotation->delivery_place_id = $root->delivery_place_id;
            $quotation->delivery_ward = $root->delivery_ward;
            $quotation->delivery_cost = $root->delivery_cost;
            $quotation->created_by = Auth::user()->id;
            $quotation->header = Auth::user()->info->company->header;
            $quotation->quotation_type = Quotation::THUONG;

            if ($root->status == 1) $quotation->approved_date = Carbon::now();

            $quotation->save();
            $quotation->syncProducts($request->quotation_products);
            $quotation->syncCosts($request->costs);

            $json->success = true;
            $json->message = "Tạo báo giá thành công";

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function validatePromoCampaigns($products, $customer_id, $employee_id)
    {
        foreach ($products as $p) {
            if (isset($p['promo_campaign_id'])) {
                if (!PromoCampaign::checkActive($p['promo_campaign_id'], $customer_id, $employee_id)) return false;
            }
        }
        return true;
    }

    public function viewMerchandise($id, Request $request)
    {
        $json = new stdClass();
        $quotation = Quotation::where('id', $id)->firstOrFail();
        $template = $this->getTemplateMerchandise($quotation, $request);

        $json->success = true;
        $json->data = $template;

        return Response::json($json);
    }

    public function printMerchandise($id, Request $request)
    {
        $quotation = Quotation::where('id', $id)->firstOrFail();
        $template = $this->getTemplateMerchandise($quotation, $request);

        return view($request->print_type == 'landscape' ? 'print_landscape' : 'print', compact('template'));
    }

    public function viewSpecifications($id, Request $request)
    {
        $json = new stdClass();

        $quotation = Quotation::where('id', $id)->firstOrFail();
        $template = $this->getTemplateSpecifications($quotation);

        $json->success = true;
        $json->data = $template;
        return Response::json($json);
    }

    public function printSpecifications($id, Request $request)
    {
        $quotation = Quotation::where('id', $id)->firstOrFail();
        $template = $this->getTemplateSpecifications($quotation);

        return view($request->print_type == 'landscape' ? 'print_landscape' : 'print', compact('template'));
    }

    public function getTemplateMerchandise($quotation, Request $request)
    {
        if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        $template_type = $request->template_type ?: 0;
        $template = ReportTemplate::where('id', $request->get('template_id'))->firstOrFail();
        /** @var Quotation $quotation */

        $template = fillReport($template->template, $quotation->getPrintMerchandiseTemplate($template_type));

        $template = clearNull($template);

        if ($request->get('print_specifications')) {
            $template_ = ReportTemplate::where('id', ReportTemplate::BAO_GIA_THONG_SO_KY_THUAT)->firstOrFail();
            $template_ = fillReport($template_->template, $quotation->getPrintSpecifications());
            $template_ = clearNull($template_);

            $template .= '<br><br><br><hr><br><br><br>' . $template_;
        }

        return $template;
    }

    public function getTemplateSpecifications($quotation)
    {
        if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_THONG_SO_KY_THUAT)->firstOrFail();
        $template = fillReport($template->template, $quotation->getPrintSpecifications());
        $template = clearNull($template);

        return $template;
    }
}
