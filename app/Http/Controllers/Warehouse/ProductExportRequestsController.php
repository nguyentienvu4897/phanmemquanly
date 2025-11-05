<?php

namespace App\Http\Controllers\Warehouse;

use App\Contract;
use App\Employee;
use App\ExcelExports\ProductExportRequestDetailExport;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Jobs\ProductExportRequestDetailMailJob;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareLimitDebt;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\Config;
use App\Model\Common\Notification;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\PrintTemplate;
use App\Model\Common\ReportTemplate;
use App\Model\Common\TanPhatDelivery;
use App\Model\Customers\WrServiceContract;
use App\Model\Product\ProductCompanyCoefficient;
use App\Model\Product\ProductUnit;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequest as ThisModel;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductTransferRequest;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Product;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use League\Flysystem\Exception;
use phpDocumentor\Reflection\Types\This;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class ProductExportRequestsController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.product_export_requests';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');
        // $templates = ReportTemplate::printAcceptanceDeliveryTemplates();
        $templates = PrintTemplate::printAcceptanceDeliveryTemplates();
        return view($this->view . '.index', compact(['type', 'templates']));
    }

    public function forManager()
    {
        $warehouses = Warehouse::all();
        return view($this->view . '.forManager', compact(['warehouses']));
    }

    public function forAccounting()
    {
        $warehouses = Warehouse::all();
        return view($this->view . '.forAccounting', compact(['warehouses']));
    }

    public function all()
    {
        return view($this->view . '.all', compact([]));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('productExportRequest.show', $object->id) . '">' . $object->code . '</a>';
            })
            ->editColumn('customer', function ($object) {
                $customer = $object->customer;
                return $customer ? ($customer->code. ' - ' .$customer->fullname) : '';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info ?
                    ($object->employee_create->info->department->code . ' - ' . $object->employee_create->fullname) : '';
            })
            ->editColumn('department', function ($object) {
                return $object->employee_create->info->department->name;
            })
            ->editColumn('sum_amount_after_extra_after_vat', function ($object) {
                return number_format($object->sum_amount_after_extra_after_vat);
            })
            ->editColumn('approver', function ($object) {
                if ($object->approver) {
                    return $object->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('contract', function ($object) {
                if ($object->type == ThisModel::XUAT_BAN_DU_AN) {
                    return $object->project_contract ? $object->project_contract->link : '';
                }

                if ($object->type == ThisModel::XUAT_BAN_HD_HANG || $object->type == ThisModel::XUAT_KM_HD_HANG) {
                    return $object->firm_contract ? $object->firm_contract->link : '';
                }

                if ($object->type == ThisModel::XUAT_BAN_DICH_VU) {
                    return $object->service_contract ? $object->service_contract->link : '';
                }

                if ($object->type == ThisModel::XUAT_BD_SC) {
                    return $object->wr_service_contract ? $object->wr_service_contract->link : '';
                }

                return $object->contract ? $object->contract->link : '';
            })
            ->editColumn('received_time', function ($object) {
                if (!$object->received_time) return '';
                return Carbon::parse($object->received_time)->format("d/m/Y H:i");
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->editColumn('install_status', function ($object) {
                return getStatus($object->install_status, ThisModel::INSTALL_STATUSES);
            })
            ->addColumn('action', function ($object) {
                /** @var ProductExportRequest $object */
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('productExportRequest.edit', $object->id) . '" class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                }
                if ($object->canCancel()) {
                    $result = $result . ' <a href="' . route('productExportRequest.cancel', $object->id) . '" class="dropdown-item delete" title="Hủy yêu cầu"><i class="fa fa-angle-right"></i> Hủy yêu cầu</a>';
                }
                if ($object->canApprove()) {
                    $result = $result . ' <a href="' . route('warehouseExportRequest.create') . '?product_export_request_id=' . $object->id . '" class="dropdown-item" title="Tạo đề nghị xuất kho"><i class="fa fa-angle-right"></i> Tạo đề nghị xuất kho</a>';
                }
                if ($object->canProductExport()) {
                    $result = $result . ' <a href="' . route('productExport.create') . '?product_export_request_id=' . $object->id . '" class="dropdown-item" title="Tạo phiếu xuất hàng"><i class="fa fa-angle-right"></i> Tạo phiếu xuất hàng</a>';
                }
                if ($object->canInstallRequest()) {
                    $result = $result . ' <a href="' . route('InstallRequest.create') . '?request_id=' . $object->id . '" class="dropdown-item" title="Tạo yêu cầu lắp đặt"><i class="fa fa-angle-right"></i> Tạo yêu cầu lắp đặt</a>';
                }
                if ($object->canManagerApprove()) {
                    $result = $result . ' <a href="' . route('productExportRequest.show', $object->id) . '" class="dropdown-item" title="TP duyệt"><i class="fa fa-angle-right"></i> TP duyệt </a>';
                }
                if ($object->canBoardOfManagerApprove()) {
                    $result = $result . ' <a href="' . route('productExportRequest.show', $object->id) . '" class="dropdown-item" title="BGD duyệt"><i class="fa fa-angle-right"></i> BGD duyệt </a>';
                }
                $result = $result . ' <a href="' . route('productExportRequest.print', $object->id) . '" class="dropdown-item" title="In yêu cầu" target="_blank"><i class="fa fa-angle-right"></i> In yêu cầu</a>';
                if (!$object->is_export_direct) {
                    $warehouse_export_request = WarehouseExportRequest::where('product_export_request_id', $object->id)->first();
                    if ($warehouse_export_request) {
                        $result = $result . ' <a href="' . route('warehouseExportRequest.printMove', $warehouse_export_request->id) . '" class="dropdown-item" title="In bộ giấy đi đường"><i class="fa fa-angle-right"></i> In bộ giấy đi đường</a>';
                    }
                } else {
                    $result = $result . ' <a href="' . route('productExportRequest.printMove', $object->id) . '" class="dropdown-item" title="In bộ giấy đi đường"><i class="fa fa-angle-right"></i> In bộ giấy đi đường</a>';
                }

                $result = $result . ' <a href="#" class="dropdown-item print-acceptance-report"
                        data-object-id="' . $object->id . '"
                        title="In biên bản giao nhận - bàn giao"><i class="fa fa-angle-right"></i>  In biên bản giao nhận - bàn giao</a>';
                $result = $result . ' <a href="'. route('productExportRequest.exportListProduct', $object->id) .'" class="dropdown-item"
                        title="Xuất excel danh sách hàng" target="_blank"><i class="fa fa-angle-right"></i>  Xuất excel danh sách hàng</a>';
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'status', 'action', 'install_status', 'contract'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        $employees = Employee::getAll();
        $customers = Customer::getForSelect();

        return view($this->view . '.create', compact(['customers', 'employees']));
    }

    public function edit(Request $request, $id)
    {
        $req = ThisModel::findOrFail($id);
        if (!$req->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view . '.edit', compact(['data', 'req']));
    }

    public function show(Request $request, $id)
    {
        $req = ThisModel::findOrFail($id);
        if (!$req->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view . '.show', compact(['data', 'req']));
    }

    public function store(Request $request)
    {
        $rule = [
            'type' => 'required|in:1,2,3,4,5,6,7,11,12,13,14,15,16,17,18,99',
            'status' => 'required|in:2,3,10',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        if ($request->type != ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH && !$request->is_export_direct) {
            $rule = array_merge($rule, [
                'warehouse_id' => 'required|exists:warehouses,id',
            ]);
        }

        if ($request->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            $rule = array_merge($rule, [
                'export_company_id' => 'required|exists:companies,id',
                'kind_of_import' => 'required',
                // 'warehouse_import_id' => 'required_if:kind_of_import,2',
                'product_transfer_requests' => 'required|array|min:1',
                'product_transfer_requests.*' => 'required|exists:product_transfer_requests,id',
            ]);
        }

        if ($request->type == ThisModel::XUAT_BD_SC) {
            $rule = array_merge($rule, [
                'wr_service_contract_id' => 'required|exists:wr_service_contracts,id',
            ]);
        }


        if ($request->type == ThisModel::XUAT_BAN_HD_HANG) {
            $rule = array_merge($rule, [
                'firm_contract_id' => 'required|exists:firm_contracts,id',
                'firm_tab_vat_percent' => 'required',
                'tabs' => 'required|array|min:1',
                'tabs.*.firm_contract_tab_id' => 'required|exists:firm_contract_tabs,id',
                'tabs.*.products' => 'required|array|min:1',
                'tabs.*.products.*.contract_qty' => 'required|numeric|min:0|max:999999',
                'tabs.*.products.*.qty' => 'required|numeric|min:0|max:999999',
            ]);
        }

        if ($request->type == ThisModel::XUAT_MUON) {
            $rule = array_merge($rule, [
                'expected_borrow_date' => 'required|date|after_or_equal:today',
                'return_date' => 'required|date|after:expected_borrow_date',
            ]);
        }

        if ($request->type == ThisModel::XUAT_TRA_NCC) {
            $rule = array_merge($rule, [
                'product_import_request_id' => 'required|exists:product_import_requests,id',
            ]);
        }

        if (!$request->is_export_direct && in_array($request->type, ThisModel::getHasDeliveryTypes())) {
            $rule = array_merge($rule, [
                'transition_type' => 'required|in:1,2,3',
            ]);

            if ($request->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                $rule = array_merge($rule, [
                    'total_km_expected' => 'required|numeric|min:1|max:999999',
                ]);
            }
        }


        if (in_array($request->type, ThisModel::getTransferTypes())) {
            $rule = array_merge($rule, [
                'import_warehouse_id' => 'required|exists:warehouses,id|different:warehouse_id',
            ]);
        }

        if ($request->type == ThisModel::XUAT_GUI) {
            $rule = array_merge($rule, [
                'customer_id' => 'required|exists:customers,id',
            ]);
        }

        if ($request->is_export_direct && !in_array($request->type, ThisModel::getTransferTypes())) {
            unset($rule['warehouse_id']);
        }
        $translate =
            [
                'type.required' => 'Bắt buộc phải chọn',
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'export_company_id.required' => 'Bắt buộc phải chọn',
                'import_warehouse_id.required' => 'Bắt buộc phải chọn',
                'import_warehouse_id.different' => 'Cần chọn khác kho xuất',
                'product_import_request_id.required' => 'Bắt buộc phải chọn',
                'service_contract_id.required' => 'Bắt buộc phải chọn',
                'project_contract_id.required' => 'Bắt buộc phải chọn',
                'project_tab_id.required' => 'Bắt buộc phải chọn',
                'firm_contract_id.required' => 'Bắt buộc phải chọn',
                'firm_contract_tab_id.required' => 'Bắt buộc phải chọn',
                'contract_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'transition_type.required' => 'Bắt buộc phải chọn',
                'total_km_expected.required' => 'Bắt buộc phải chọn',
                'total_km_expected.numeric' => 'Không hợp lệ',
                'total_km_expected.min' => 'Phải lớn hơn 0',
                'total_km_expected.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'expected_borrow_date.required' => 'Bắt buộc phải nhập',
                'expected_borrow_date.after_or_equal' => 'Phải chọn ngày tương lai',
                'return_date.required' => 'Bắt buộc phải nhập',
                'return_date.after' => 'Phải chọn ngày sau ngày mượn',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
                'product_transfer_requests.required' => 'Bắt buộc phải chọn',
                'product_transfer_requests.min' => 'Bắt buộc phải chọn',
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

        if ($request->type == ThisModel::XUAT_DIEU_CHUYEN_CUNG_THU_KHO &&
            !Warehouse::checkSameStocker($request->warehouse_id, $request->import_warehouse_id)) {
            $json->success = false;
            $json->message = "Hai kho không có cùng thủ kho!";
            return Response::json($json);
        }

        if ($request->type == ThisModel::XUAT_DIEU_KHO_NOI_BO) {
            if($request->warehouse_id == $request->import_warehouse_id) {
                $json->success = false;
                $json->message = "Kho xuất và kho nhập không được trùng nhau!";
                return Response::json($json);
            }
            // Check xem kho vật lý đã có kho kế toán của công ty?
            if(AccountingWarehouse::checkByWarehouse($request->warehouse_id) <= 0 || AccountingWarehouse::checkByWarehouse($request->import_warehouse_id) <= 0) {
                $json->success = false;
                $json->message = "Kho đã chọn không thuộc Công ty!";
                return Response::json($json);
            }
        }

        if ($request->type == ThisModel::XUAT_MUON) {
            $config = Config::getConfig();
            $max_borrow = Carbon::now()->addDays($config->max_borrow_date);
            if ($request->return_date > $max_borrow) {
                $json->success = false;
                $json->message = "Không thể mượn quá " . $max_borrow->format('d/m/Y');
                return Response::json($json);
            }
        }

        $productNeedExports = array_filter($request->products, function ($p) {
            return $p['need_export'] != "false";
        });

        if (!$this->validateProducts($productNeedExports, $request->type)) {
            $json->success = false;
            $json->message = "Có hàng hóa bị trùng lặp";
            return Response::json($json);
        }

        if (!$this->validateProductTransferRequests($request->product_transfer_requests, $request->type, null)) {
            $json->success = false;
            $json->message = "Có phiếu yêu cầu chuyển hàng không hợp lệ!";
            return Response::json($json);
        }


        if (!$this->validateWarehouse($request->warehouse_id) || !$this->validateWarehouse($request->import_warehouse_id)) {
            $json->success = false;
            $json->message = "Không thể thao tác trên kho đã chọn!";
            return Response::json($json);
        }

        if(!$request->is_export_direct && $request->transition_type == 2) {
            if(! PriceListValidDelivery::getRoadsValid()->count() && ! TanPhatDelivery::hasTanPhatDelivery()) {
                $json->success = false;
                $json->message = "Chưa có bảng giá hiệu lực và công thức vận chuyển !";
                return Response::json($json);
            }
        }

        $object = new ThisModel();


        if ($request->type == ThisModel::XUAT_BAN_HD_HANG || $request->type == ThisModel::XUAT_BD_SC) {
            if ($request->type == ThisModel::XUAT_BAN_HD_HANG) {
                $parent = FirmContract::where('id', $request->firm_contract_id)->firstOrFail();
            } else {
                $parent = WrServiceContract::where('id', $request->wr_service_contract_id)->firstOrFail();
            }
            if (!$parent->support_accounting) {
                return $this->responseErrors('Hợp đồng không có hỗ trợ hạch toán');
            }
            $result = $this->checkLimitOverLimitExport($request, $parent->customer_id);
            if (!$result['status']) {
                $json->success = false;
                $json->message = $result['message'] . ', cần gửi trưởng phòng phê duyệt!';
                $json->type = $result['type'];
                return Response::json($json);
            }
            if ($request->type == ThisModel::XUAT_BAN_HD_HANG || $request->type == ThisModel::XUAT_BD_SC) {
                $result = $this->checkDiffPrice($request, $parent);
                if (!$result['status']) {
                    $json->errors = $result['errors'];
                    $json->success = false;
                    $json->message = $result['message'];
                    $json->type = $result['type'];
                    return Response::json($json);
                }
            }
        }

        if ($request->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH && ($request->kind_of_import == 1 || $request->is_export_direct)) {
            $created_by = [];
            foreach ($request->product_transfer_requests as $product_transfer_request_id) {
                $request_transfer = ProductTransferRequest::query()->where('id', $product_transfer_request_id)->first();
                if (!in_array($request_transfer->created_by, $created_by)) {
                    $created_by[] = $request_transfer->created_by;
                }
            }
            if (count($created_by) > 1) {
                return $this->responseErrors('Phiếu yêu cầu chuyển hàng không cùng 1 người yêu cầu. Vui lòng kiểm tra lại!');
            }
        }
        DB::beginTransaction();
        try {
            $object->code = randomString(20);
            $object->type = $request->type;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost_allocated = $request->vat_cost_allocated;
            $object->sum_amount_allocated = $request->sum_amount_allocated;
            $object->sum_amount_allocated_after_vat = $request->sum_amount_allocated_after_vat;
            $object->sum_amount_after_extra = $request->sum_amount_after_extra;
            $object->sum_amount_after_extra_vat = $request->sum_amount_after_extra_vat;
            $object->sum_amount_after_extra_after_vat = $request->sum_amount_after_extra_after_vat;
            $object->sum_amount = $request->sum_amount;
            $object->vat_percent_inland_cost = $request->vat_percent_inland_cost;
            $object->promo_warehouse_id = $request->promo_warehouse_id;
            $object->is_export_direct = $request->is_export_direct;

            if ($object->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                $object->export_company_id = $request->export_company_id;
                // $object->warehouse_import_id = $request->warehouse_import_id;
                $object->kind_of_import = $request->kind_of_import;
            }
            if ($object->has_warehouse) $object->warehouse_id = $request->warehouse_id;

            if ($request->type == ThisModel::XUAT_BAN_HD_HANG || $request->type == ThisModel::XUAT_KM_HD_HANG) {
                $object->firm_contract_id = $request->firm_contract_id;
                $parent = FirmContract::where('id', $request->firm_contract_id)->firstOrFail();
                if (!$parent->canProductExport() && $request->type == ThisModel::XUAT_BAN_HD_HANG) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Chưa thể xuất hàng cho hợp đồng này!";
                    return Response::json($json);
                }
                if (!$parent->canProductExportPromotion() && $request->type == ThisModel::XUAT_KM_HD_HANG) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Chưa thể xuất hàng cho hợp đồng này!";
                    return Response::json($json);
                }
                $object->customer_id = $parent->customer_id;
                $object->customer_type = $parent->customer_type;
                $object->customer_name = $parent->customer_name;
                $object->customer_address = $parent->customer_address;
                $object->delivery_place = $parent->delivery_place;
                $object->customer_contact_phone = $parent->customer_contact_phone;
                $object->customer_mobile = $parent->customer_mobile;
                $object->gara_name = $parent->gara_name;
                $object->customer_short_name = $parent->customer_short_name;
                $object->identity_card_number = $parent->identity_card_number;
                $object->customer_contact_name = $parent->customer_contact_name;
                $object->contact_address = $parent->contact_address;
                $object->firm_tab_vat_percent = $request->firm_tab_vat_percent;
            }
            if ($request->type == ThisModel::XUAT_BAO_HANH || $request->type == ThisModel::XUAT_BD_SC) {
                $object->wr_service_contract_id = $request->wr_service_contract_id;
                $parent = WrServiceContract::where('id', $request->wr_service_contract_id)->firstOrFail();
                if (!$parent->canProductExport()) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Chưa thể xuất hàng cho hợp đồng này!";
                    return Response::json($json);
                }
                $object->customer_id = $parent->customer_id;
                $object->customer_type = $parent->customer_type;
                $object->customer_name = $parent->customer_name;
                $object->customer_address = $parent->customer_address;
                $object->customer_contact_phone = $parent->customer_contact->phones ?? '';
                $object->customer_mobile = $parent->customer_mobile;
                $object->identity_card_number = $parent->customer_identity_card_number;
                $object->customer_contact_name = $parent->customer_contact_name;
                $object->contact_address = $parent->customer_contact->address ?? '';
            }
            if ($request->type == ThisModel::XUAT_MUON) {
                $object->expected_borrow_date = $request->expected_borrow_date;
                $object->return_date = $request->return_date;
                $object->borrow_status = ThisModel::CHO_MUON;
                if ($object->warehouse_id) {
                    $warehouse = Warehouse::find($object->warehouse_id);
                    $object->is_liquidation = $warehouse->type == Warehouse::THANH_LY;
                }

            }
            if ($request->type == ThisModel::XUAT_TRA_NCC) {
                $product_import_request = ProductImportRequest::find($request->product_import_request_id);
                if (!$product_import_request->canSupplierReturn()) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Không thể trả hàng cho yêu cầu này!";
                    return Response::json($json);
                }
                $object->product_import_request_id = $request->product_import_request_id;
            }
            if ($request->type == ThisModel::XUAT_GUI) {
                $customer = Customer::find($request->customer_id);
                $object->customer_id = $request->customer_id;
                $object->customer_type = $customer->customer_type;
                $object->customer_name = $customer->fullname;
                $object->customer_mobile = $customer->mobile;
                $object->gara_name = $customer->gara_name;
                $object->customer_short_name = $customer->short_name;
                $object->identity_card_number = $customer->identity_card_number;
            }

            if ($request->type == ThisModel::KHAC) {
                $object->contract_costable_id = $request->contract_costable_id;
                $object->contract_costable_type = $request->contract_costable_type;
            }

            if (in_array($request->type, ThisModel::getTransferTypes())) {
                $object->import_warehouse_id = $request->import_warehouse_id;
            }
            $object->status = $request->status;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->note = $request->note;

            if (!$request->is_export_direct && in_array($request->type, ThisModel::getHasDeliveryTypes())) {
                $object->transition_type = $request->transition_type;
                if ($request->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                    $object->total_km_expected = $request->total_km_expected;
                }
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'product_export_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->need_install = $request->need_install == 'true';
            if ($object->need_install) {
                $object->install_status = ThisModel::CHO_YEU_CAU;
            }

            $object->save();

            $object->generateCode();

            if (!$object->validateProducts($request->products, [], $request->tabs)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Số lượng xuất không hợp lệ!";
                return Response::json($json);
            }
            $object->is_export_direct = $request->is_export_direct;

            if ($request->is_export_direct) {
                $params = [];
                if ($request->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                    $employee_id = null;
                    $request_transfer = ProductTransferRequest::query()->where('id', $request->product_transfer_requests[0])->first();
                    $employee_id = $request_transfer->created_by;
                    $params = [
                        'company_id' => $object->export_company_id,
                        'employee_id' => $employee_id
                    ];
                }
                list ($status, $message) = $this->validateProductExportDirect($request->products, null, $params);
                if (!$status) {
                    $json->success = false;
                    $json->message = $message;
                    return Response::json($json);
                }
            }

            if (!$object->validateComboCampaigns($request->combo_campaigns)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Có chương trình khuyến mại không hợp lệ!";
                return Response::json($json);
            }

            $object->syncProducts($request->products);

            $object->syncComboCampaigns($request->combo_campaigns);

            $object->syncProductTransferRequests($request->product_transfer_requests);

            if ($object->type == ThisModel::XUAT_BAN_HD_HANG || $object->type == ThisModel::XUAT_KM_HD_HANG) {
                $object->syncTabs($request->tabs);
            }

            $json->success = true;
            if ($object->status == ProductExportRequest::CHO_DUYET || $object->status == ProductExportRequest::DOI_TP_DUYET) {
                if ($object->need_install) {
                    $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần yêu cầu lắp đặt trước khi gửi";
                    $object->status = ProductExportRequest::DANG_TAO;
                    $object->save();
                } else {
                    $json->message = "Yêu cầu của bạn đã được gửi";
                    if ($object->status == ProductExportRequest::CHO_DUYET) {
                        $object->send();
                    }
                    if ($object->status == ProductExportRequest::DOI_TP_DUYET && $object->type != ThisModel::XUAT_MUON) {
                        $content = "Bạn có một yêu cầu xuất hàng cần duyệt từ " . auth()->user()->fullname;
                        $url = route("productExportRequest.show", $object->id, false);
                        NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ', $url, $content, true);
                    } else if ($object->status == ProductExportRequest::DOI_TP_DUYET && $object->type == ThisModel::XUAT_MUON) {
                        $content = "Bạn có một yêu cầu xuất hàng cần duyệt từ " . auth()->user()->fullname;
                        $url = route("productExportRequest.show", $object->id, false);
                        NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt hàng mượn', $url, $content, true);
                    }
                }
            } else if ($object->status == ProductExportRequest::DANG_TAO) {
                $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Bạn không có quyền sửa yêu cầu này";
            return Response::json($json);
        }
        $rule = [
            'status' => 'required|in:2,3,10',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf',
        ];

        if (in_array($object->type, ThisModel::getHasDeliveryTypes())) {
            $rule = array_merge($rule, [
                'transition_type' => 'required|in:1,2,3',
            ]);
            if ($request->transition_type == ThisModel::CONG_TY_VAN_CHUYEN) {
                $rule = array_merge($rule, [
                    'total_km_expected' => 'required|numeric|min:1|max:999999',
                ]);
            }
        }

        if ($object->has_warehouse && $request->type != ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            $rule = array_merge($rule, [
                'warehouse_id' => 'required|exists:warehouses,id',
            ]);
        }


        if ($object->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
            $rule = array_merge($rule, [
                'export_company_id' => 'required|exists:companies,id',
                'product_transfer_requests' => 'required|array|min:1',
                'product_transfer_requests.*' => 'required|exists:product_transfer_requests,id'
            ]);
        }

        if ($object->type == ThisModel::XUAT_MUON) {
            $rule = array_merge($rule, [
                'expected_borrow_date' => 'required|date|after_or_equal:today',
                'return_date' => 'required|date|after:expected_borrow_date',
                'transition_type' => 'required|in:1,2,3',
            ]);
        }


        if (!$request->is_export_direct && $request->type == ThisModel::KHAC) {
            $rule = array_merge($rule, [
                'transition_type' => 'required|in:1,2,3',
            ]);
        }

        if (in_array($object->type, ThisModel::getTransferTypes())) {
            $rule = array_merge($rule, [
                'import_warehouse_id' => 'required|exists:warehouses,id|different:warehouse_id',
            ]);
        }

        $translate =
            [
                'export_company_id.required' => 'Bắt buộc phải chọn',
                'warehouse_id.required' => 'Bắt buộc phải chọn',
                'import_warehouse_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'expected_borrow_date.required' => 'Bắt buộc phải nhập',
                'expected_borrow_date.after_or_equal' => 'Phải chọn ngày tương lai',
                'return_date.required' => 'Bắt buộc phải nhập',
                'return_date.after' => 'Phải chọn ngày sau ngày mượn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
                'product_transfer_requests.required' => 'Bắt buộc phải chọn',
                'product_transfer_requests.min' => 'Bắt buộc phải chọn',
                'transition_type.required' => 'Bắt buộc phải chọn',
                'total_km_expected.required' => 'Bắt buộc phải chọn',
                'total_km_expected.numeric' => 'Không hợp lệ',
                'total_km_expected.min' => 'Phải lớn hơn 0',
                'total_km_expected.max' => 'Không được vượt quá 6 chữ số',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo yêu cầu thất bại!";
            return Response::json($json);
        }

        if ($object->type == ThisModel::XUAT_DIEU_CHUYEN_CUNG_THU_KHO &&
            !Warehouse::checkSameStocker($request->warehouse_id, $request->import_warehouse_id)) {
            $json->success = false;
            $json->message = "Hai kho không có cùng thủ kho!";
            return Response::json($json);
        }

        if ($request->type == ThisModel::XUAT_DIEU_KHO_NOI_BO) {
            if($request->warehouse_id == $request->import_warehouse_id) {
                $json->success = false;
                $json->message = "Không xuất và kho nhập không được trùng nhau!";
                return Response::json($json);
            }
            // Check xem kho vật lý đã có kho kế toán của công ty?
            if(AccountingWarehouse::checkByWarehouse($request->warehouse_id) <= 0 || AccountingWarehouse::checkByWarehouse($request->import_warehouse_id) <= 0) {
                $json->success = false;
                $json->message = "Kho đã chọn không thuộc Công ty!";
                return Response::json($json);
            }
        }

        if ($object->type == ThisModel::XUAT_MUON) {
            $config = Config::getConfig();
            $max_borrow = Carbon::now()->addDays($config->max_borrow_date);
            if ($request->return_date > $max_borrow) {
                $json->success = false;
                $json->message = "Không thể mượn quá " . $max_borrow->format('d/m/Y');
                return Response::json($json);
            }
        }

        if (($request->status == ProductExportRequest::CHO_DUYET) && ($object->type == ThisModel::XUAT_BAN_HD_HANG || $object->type == ThisModel::XUAT_KM_HD_HANG)) {
            if ($request->firm_contract_id) {
                $data_firm_contract = FirmContract::query()
                    ->where('id', '=', $request->firm_contract_id)
                    ->where('type', FirmContract::DON_HANG_NGUYEN_TAC)
                    ->first();
                if ($data_firm_contract && $data_firm_contract->status != FirmContract::CO_HIEU_LUC) {
                    $json->success = false;
                    $json->message = "Đơn hàng nguyên tắc đã hết hiệu lực";
                    return Response::json($json);
                }
            }
        }

        $productNeedExports = array_filter($request->products, function ($p) {
            return $p['need_export'] != "false";
        });

        if (!$this->validateProducts($productNeedExports, $object->type)) {
            $json->success = false;
            $json->message = "Có hàng hóa bị trùng lặp!";
            return Response::json($json);
        }

        if (!$this->validateProductTransferRequests($request->product_transfer_requests, $request->type, $id)) {
            $json->success = false;
            $json->message = "Có phiếu yêu cầu chuyển hàng không hợp lệ!";
            return Response::json($json);
        }

        if (!$this->validateWarehouse($request->warehouse_id) || !$this->validateWarehouse($request->import_warehouse_id)) {
            $json->success = false;
            $json->message = "Không thể thao tác trên kho đã chọn!";
            return Response::json($json);
        }

        if ($request->type == ThisModel::XUAT_BAN_HD_HANG || $request->type == ThisModel::XUAT_BD_SC) {
            if ($request->type == ThisModel::XUAT_BAN_HD_HANG) {
                $parent = FirmContract::where('id', $request->firm_contract_id)->firstOrFail();
            } else {
                $parent = WrServiceContract::where('id', $request->wr_service_contract_id)->firstOrFail();
            }
            if (!$parent->support_accounting) {
                return $this->responseErrors('Hợp đồng không có hỗ trợ hạch toán');
            }
            $result = $this->checkLimitOverLimitExport($request, $object->customer_id);
            if (!$result['status']) {
                $json->success = false;
                $json->message = $result['message'] . ', cần gửi trưởng phòng phê duyệt!';
                $json->type = $result['type'];
                return Response::json($json);
            }
            if ($request->type == ThisModel::XUAT_BAN_HD_HANG || $request->type == ThisModel::XUAT_BD_SC) {
                $result = $this->checkDiffPrice($request, $parent);
                if (!$result['status']) {
                    $json->errors = $result['errors'];
                    $json->success = false;
                    $json->message = $result['message'];
                    $json->type = $result['type'];
                    return Response::json($json);
                }
            }
        }

        if(!$request->is_export_direct && $request->transition_type == 2) {
            if(! PriceListValidDelivery::getRoadsValid()->count() && ! TanPhatDelivery::hasTanPhatDelivery()) {
                $json->success = false;
                $json->message = "Chưa có bảng giá hiệu lực và công thức vận chuyển!";
                return Response::json($json);
            }
        }

        // $config_overdue_date_export_direct = auth()->user()->info->company->overdue_date_export_direct;
        // if (isset($config_overdue_date_export_direct) && $config_overdue_date_export_direct >= 0 && !$request->is_export_direct) {
        //     $has_product_export_direct = (new ProductImportDirectDetail())->checkHasProductExportDirect();
        //     if ($has_product_export_direct) {
        //         return $this->responseErrors("Đang có hàng xuất nhập thẳng quá hạn, cần xuất hàng nhập thẳng!");
        //     }
        // }

        if ($request->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH && $request->kind_of_import == 1) {
            $created_by = [];
            foreach ($request->product_transfer_requests as $product_transfer_request_id) {
                $request_transfer = ProductTransferRequest::query()->where('id', $product_transfer_request_id)->first();
                if (!in_array($request_transfer->created_by, $created_by)) {
                    $created_by[] = $request_transfer->created_by;
                }
            }
            if (count($created_by) > 1) {
                return $this->responseErrors('Phiếu yêu cầu chuyển hàng không cùng 1 người yêu cầu. Vui lòng kiểm tra lại!');
            }
        }

        DB::beginTransaction();
        try {
            $object->status = $request->status;
            $object->department = Auth::user()->info->department->name;
            $object->employee_phone = Auth::user()->info->telephone;
            $object->employee_email = Auth::user()->info->email;
            $object->note = $request->note;
            $object->vat_cost_allocated = $request->vat_cost_allocated;
            $object->sum_amount_allocated = $request->sum_amount_allocated;
            $object->sum_amount_allocated_after_vat = $request->sum_amount_allocated_after_vat;
            $object->sum_amount_after_extra = $request->sum_amount_after_extra;
            $object->sum_amount_after_extra_vat = $request->sum_amount_after_extra_vat;
            $object->sum_amount_after_extra_after_vat = $request->sum_amount_after_extra_after_vat;
            $object->sum_amount = $request->sum_amount;
            $object->vat_percent_inland_cost = $request->vat_percent_inland_cost;
            $object->promo_warehouse_id = $request->promo_warehouse_id;
            $object->is_export_direct = $request->is_export_direct;

            if ($object->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                $object->export_company_id = $request->export_company_id;
                $object->company_id = $object->export_company_id;
            }
            if ($object->has_warehouse) $object->warehouse_id = $request->warehouse_id;

            if ($object->type == ThisModel::XUAT_MUON) {
                $object->expected_borrow_date = $request->expected_borrow_date;
                $object->return_date = $request->return_date;
            }
            $s3Client = new CmcS3Helper();
            if ($request->attachments) {
                $attachments = [$object->attachments];
                foreach ($request->file('attachments') as $index => $file) {
                    $result = $s3Client->putFile($file, 'product_export_requests');
                    if ($result) array_push($attachments, $result);
                }
                $object->attachments = join(', ', $attachments);
            }

            if (in_array($object->type, ThisModel::getTransferTypes())) {
                $object->import_warehouse_id = $request->import_warehouse_id;
            }


            if (!$request->is_export_direct && in_array($object->type, ThisModel::getHasDeliveryTypes())) {
                $object->transition_type = $request->transition_type;
                if ($request->transition_type != ThisModel::CONG_TY_VAN_CHUYEN) {
                    $object->total_km_expected = null;
                } else {
                    $object->total_km_expected = $request->total_km_expected;
                }
            }

            if (!$object->install_request_id) {
                $object->need_install = $request->need_install == 'true';
                if ($object->need_install) {
                    $object->install_status = ThisModel::CHO_YEU_CAU;
                }
            }

            $object->save();
            if (!$object->validateProducts($request->products, $request->combos, $request->tabs)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Số lượng xuất không hợp lệ!";

                return Response::json($json);
            }

            if ($request->is_export_direct) {
                $params = [];
                if ($request->type == ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) {
                    $request_transfer = ProductTransferRequest::query()->where('id', $request->product_transfer_requests[0])->first();
                    $employee_id = $request_transfer->created_by;
                    $params = [
                        'company_id' => $object->export_company_id,
                        'employee_id' => $employee_id
                    ];
                }
                list ($status, $message) = $this->validateProductExportDirect($request->products, $object, $params);
                if (!$status) {
                    $json->success = false;
                    $json->message = $message;
                    return Response::json($json);
                }
            }

            if (!$object->validateComboCampaigns($request->combo_campaigns)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Có chương trình khuyến mại không hợp lệ!";
                return Response::json($json);
            }

            $object->syncProducts($request->products);

            $object->syncComboCampaigns($request->combo_campaigns, $request->combos);

            $object->syncProductTransferRequests($request->product_transfer_requests);
            if ($object->type == ThisModel::XUAT_BAN_HD_HANG) {
                $object->syncTabs($request->tabs);
            }
            $json->success = true;
            if ($object->status == ProductExportRequest::CHO_DUYET || $object->status == ProductExportRequest::DOI_TP_DUYET) {
                if (!$object->need_install || $object->install_plan_id) {
                    $json->message = "Yêu cầu của bạn đã được gửi";
                    if ($object->status == ProductExportRequest::CHO_DUYET) {
                        $object->send();
                    }
                    if ($object->status == ProductExportRequest::DOI_TP_DUYET && $object->type != ThisModel::XUAT_MUON) {
                        $content = "Bạn có một yêu cầu xuất hàng cần duyệt từ " . auth()->user()->fullname;
                        $url = route("productExportRequest.show", $object->id, false);
                        NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ', $url, $content, true);
                    } else if ($object->status == ProductExportRequest::DOI_TP_DUYET && $object->type == ThisModel::XUAT_MUON) {
                        $content = "Bạn có một yêu cầu xuất hàng cần duyệt từ " . auth()->user()->fullname;
                        $url = route("productExportRequest.show", $object->id, false);
                        NotificationHelper::sendNotifyWithPermission('Trưởng phòng duyệt hàng mượn', $url, $content, true);
                    }
                } else {
                    $object->status = ProductExportRequest::DANG_TAO;
                    $object->save();
                    $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần yêu cầu lắp đặt trước khi gửi";
                }
            } else if ($object->status == ProductExportRequest::DANG_TAO) {
                $json->message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function managerApprove(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $product_export_request = ProductExportRequest::query()->where('id', $id)->first();

        if ($product_export_request->type == ThisModel::XUAT_BAN_HD_HANG || $product_export_request->type == ThisModel::XUAT_BD_SC) {
            $result = $this->checkLimitOverLimitExport($request, $product_export_request->customer_id);
            if (!$result['status']) {
                $json->success = false;
                $json->message = $result['message'] . ', bạn có muốn duyệt không?';
                $json->type = $result['type'];
                return Response::json($json);
            }
        }

        // Kiểm tra hàng mượn quá giới hạn cho phép
        if ($product_export_request->type == ThisModel::XUAT_MUON && $request->status == 2) {
            $result = $product_export_request->checkSwitchApprove();
            if ($result['switch']) {
                $json->success = false;
                $json->message = $result['message'] . ', cần chuyển Ban giám đốc duyệt?';
                $json->type = $result['type'];
                return Response::json($json);
            }
        }
        try {
            if ($product_export_request->type == ThisModel::XUAT_MUON && $request->status == ProductExportRequest::DOI_BGD_DUYET) {
                $product_export_request->status = ProductExportRequest::DOI_BGD_DUYET;
                $product_export_request->save();
                $content = "Bạn có một yêu cầu xuất hàng cần duyệt từ " . $product_export_request->employee_create->fullname;
                $url = route("productExportRequest.show", $id, false);
                NotificationHelper::sendNotifyWithPermission('Ban giám đốc duyệt hàng mượn', $url, $content);
                $json->message = "Chuyển BGD duyệt thành công!";
            } else {
                /** @var ProductExportRequest $product_export_request */
                $product_export_request->status = ProductExportRequest::CHO_DUYET;
                $product_export_request->save();
                $product_export_request->send();
                $json->message = "Phiếu đã được duyệt thành công";
            }

            return Response::json($json);

        } catch (\Exception $e) {
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }

    }

    public function switchBoardOfManager(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $product_export_request = ProductExportRequest::query()->where('id', $id)->first();
        if (!$product_export_request->canManagerApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => 'required'
        ];

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                // 'comment.max' => 'Không được vượt quá 255 ký tự'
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

        if ($product_export_request->type == ThisModel::XUAT_BAN_HD_HANG || $product_export_request->type == ThisModel::XUAT_BD_SC) {
            $result = $this->checkLimitOverLimitExport($request, $product_export_request->customer_id);
            if (!$result['status']) {
                $json->success = false;
                $json->message = $result['message'] . ', bạn có muốn chuyển duyệt không?';
                $json->type = $result['type'];
                return Response::json($json);
            }
        }
        try {
            $product_export_request->status = ProductExportRequest::DOI_BGD_DUYET;
            $product_export_request->comment = $request->comment;
            $product_export_request->save();
            $content = "Bạn có một yêu cầu xuất hàng cần duyệt từ " . $product_export_request->employee_create->fullname;
            $url = route("productExportRequest.show", $id, false);
            NotificationHelper::sendNotifyWithPermission('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ', $url, $content);
            $json->message = "Chuyển BGD duyệt thành công!";
            return Response::json($json);
        } catch (\Exception $e) {
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }

    }

    public function getDataForDeliveryRequest(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canDeliveryRequest()) {
            return $this->responseErrors('Không thể chọn phiếu này');
        }
        $data = ThisModel::getDataForDeliveryRequest($id);
        return $this->responseSuccess($data);
    }

    public function getForAssignTask($id)
    {
        $data = ThisModel::getForAssignTask($id);
        return $this->responseSuccess($data);
    }

    public function getDataForWarehouseExportRequest(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForWarehouseExportRequest($id);
        return Response::json($json);
    }

    public function getDataForBorrowReturn(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->can_borrow_return) {
            $json->success = false;
            $json->message = 'Yêu cầu này đã được nhập trả lại. Bạn không thể trả hàng cho yêu cầu này.';
            return Response::json($json);
        }
        $json->data = ThisModel::getDataForBorrowReturn($id);
        return Response::json($json);
    }

    public function getDataForBorrowExtend(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->can_borrow_extend) {
            $json->success = false;
            $json->message = 'Không thể gia hạn yêu cầu này!';
            return Response::json($json);
        }
        $json->data = ThisModel::getDataForBorrowExtend($id);
        return Response::json($json);
    }

    public function getDataForSaleReturn(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->can_sale_return) {
            $json->success = false;
            $json->message = 'Yêu cầu này đã được nhập trả lại. Bạn không thể trả hàng cho yêu cầu này.';
            return Response::json($json);
        }
        $json->data = ThisModel::getDataForSaleReturn($id);

        return Response::json($json);
    }

    public function getDataForBorrowSell(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->can_borrow_sell) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForBorrowSell($id);
        return Response::json($json);
    }

    public function getDataForBorrowExport(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->can_borrow_export) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForBorrowExport($id);
        return Response::json($json);
    }

    public function getDataForInstallRequest(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canInstallRequest()) {
            $json->success = false;
            $json->message = "Không thể chọn phiếu này";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForInstallRequest($id);
        return Response::json($json);
    }

    public function getDataForOther(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $object = ThisModel::findOrFail($id);
        if (!$object->can_other_return) {
            $json->success = false;
            $json->message = 'Không thể nhập hàng hóa cho phiếu yêu cầu này!';
            return Response::json($json);
        }
        $json->data = ThisModel::getDataForOther($id);
        return Response::json($json);
    }

    public function getDataForBillIncomeRequestDetailDetail(Request $request, $id)
    {
        if ($request->type == ProductExportRequest::class) {
            list($status, $message, $data) = ProductExportRequest::getDataForBillIncomeRequestDetailDetail($id);
        } else {
            list($status, $message, $data) = BorrowSellRequest::getDataForBillIncomeRequestDetailDetail($id);
        }
        if (!$status) {
            return $this->responseErrors($message);
        }
        return $this->responseSuccess($data);
    }

    public function getDataForBillPaymentRequestDetailDetail(Request $request, $id)
    {
        $json = new stdClass();
        $json->success = true;
        $type = $request->type;
        /** @var ProductExportRequest $productExportRequest */
        $productExportRequest = ProductExportRequest::query()->where('id', $id)
            ->select('id', 'id as product_export_request_id', 'code as product_export_request_code')
            ->first();
        $productExportRequest->can_payment_money = $productExportRequest->get_can_payment_money($type);
        $json->data = $productExportRequest;
        return Response::json($json);
    }

    public function getDataForBillIncomeRequest($id)
    {
        /** @var ProductExportRequest $productExportRequest */
        $productExportRequest = ProductExportRequest::query()
            ->where('id', $id)->first();
        list($status, $message, $data) = $productExportRequest->getDataForBillIncomeRequest();
        $json = new stdClass();
        $json->success = $status;
        $json->message = $message;
        $productExportRequest->dept_after_income_money = $data;
        $productExportRequest->object_type = ProductExportRequest::class;
        $contract_created_by = '';
        if ($productExportRequest->product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC) {
            $contract_created_by = $productExportRequest->product_import_request->product_arrived_notify->inland_contract->employee_create->info->fullname;
        } else if ($productExportRequest->product_import_request->type == ProductImportRequest::MUA_HANG_TRONG_NUOC_MOI) {
            $contract_created_by = $productExportRequest->product_import_request->inland_product_arrived_notify->contract->employee_create->info->fullname;
        }
        $productExportRequest->contract_created_by = $contract_created_by;
        $json->data = $productExportRequest;
        return Response::json($json);
    }

    public function print($id)
    {
        $req = ThisModel::where('id', $id)->firstOrFail();
        if (!$req->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_XUAT_HANG)->firstOrFail();
        $template = fillReport($template->template, $req->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printMove($id)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::LENH_DIEU_DONG)->firstOrFail();
        $templatePXK = ReportTemplate::where('id', ReportTemplate::PHIEU_XUAT_KHO_DI_DUONG)->firstOrFail();
        $template = fillReport($template->template, $object->print_move_data);
        $template = clearNull($template);
        $templates = [$template];
        $templatePXK = fillReport($templatePXK->template, $object->print_pxk_data);
        $templatePXK = clearNull($templatePXK);
        array_push($templates, $templatePXK);
        return view('printMulti', compact('templates'));
    }

    public function exportListProduct($id)
    {
        $req = ThisModel::where('id', $id)->firstOrFail();
        if (!$req->canView()) return view('not_found');

        $result['CHI_TIET'] = $req->product_table_export;
        $result['HEADER_FILE_IMPORT_INVOICE'] = 1;

        return (new ProductExportRequestDetailExport())
            ->forData($result)
            ->download($req->code .'_Phieu_xuat_kho_kiem_van_chuyen_noi_bo.xlsx');
    }

    public function printAcceptanceDeliveryReport(Request $request, $id)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = $object->getAcceptanceDeliveryTemplate($request);
        return view('print', compact('template'));
    }

    public function deleteFile(Request $request, $id)
    {
        $json = new stdClass();
        $req = ThisModel::findOrFail($id);
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $req->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path() . $request->file)) unlink(public_path() . $request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

    public function deny(Request $request, $id)
    {
        $json = new stdClass();
        $req = ThisModel::findOrFail($id);
        if (!($req->canDeny() || $req->canManagerApprove() || $req->canBoardOfManagerApprove())) {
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

        DB::beginTransaction();
        try {

            $req->comment = $request->comment;
            $req->status = ThisModel::DANG_TAO;
            $req->save();

            $children = ThisModel::where('parent_request_id', $req->id)->get();
            foreach ($children as $child) {
                $child->status = 6;
                $child->save();
            }

            $notification = new Notification();
            $notification->url = route("productExportRequest.show", $req->id, false);
            $notification->content = Auth::user()->fullname . ' vừa từ chối yêu cầu xuất hàng: <b>' . $req->code . '</b>';
            $notification->status = 0;
            $notification->receiver_id = $req->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $req->created_by, messageFromNotification($notification));
            Redis::publish("ke_toan_only_" . $req->warehouse_id, $req->activity_message);

            $json->success = true;
            $json->message = "Thao tác thành công!";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function cancel($id)
    {
        $object = ThisModel::findOrFail($id);

        if ($object->canCancel()) {
            $object->status = 6;
            $object->is_completed = true;
            $object->install_request_id = null;
            $object->install_status = ThisModel::DA_HUY;
            $object->save();

            $children = ThisModel::where('parent_request_id', $object->id)->get();
            foreach ($children as $child) {
                $child->status = 6;
                $child->save();
            }

            $message = array(
                "message" => "Hủy thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể hủy!",
                "alert-type" => "warning"
            );
        }

        return redirect()->back()->with($message);
    }

    public function getApproveInfo($id)
    {
        $json = new stdClass();
        $json->success = true;
        $warehouse_export_request = WarehouseExportRequest::where('product_export_request_id', $id)->first();
        if ($warehouse_export_request) {
            $json->data = WarehouseExportRequestDetail::where('parent_id', $warehouse_export_request->id)
                ->where('need_export', true)
                ->get();
        } else {
            $json->data = [];
        }
        return Response::json($json);
    }

    public function validateProducts($products, $type)
    {
        $arr = [];
        foreach ($products as $p) {
            array_push($arr, $p['product_id'] . '-' . $p['unit_id']);
            $product_unit = ProductUnit::where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->first();

            if (!$product_unit) return false;
            // if ($type == ThisModel::XUAT_MUON) {
            //     $product = Product::findOrFail($p['product_id']);
            //     if ($product->base_unit->id != $p['unit_id']) return false;
            // }
        }
        $unique_arr = array_unique($arr);
        if ($type != ThisModel::XUAT_BD_SC && count($unique_arr) != count($arr)) return false;
        return true;
    }

    public function validateProductTransferRequests($requests, $type, $id = null)
    {
        if ($type != ThisModel::XUAT_DIEU_CHUYEN_KHO_CHI_NHANH) return true;
        foreach ($requests as $r) {
            $request = ProductTransferRequest::findOrFail($r);
            if (!$request->canApprove()) {
                if ($id && $request->product_export_request_id != $id) return false;
            }
        }
        if ($id) {
            $old = ProductTransferRequest::where('product_export_request_id', $id)->count();
            $new = ProductTransferRequest::whereIn('id', $requests)->where('product_export_request_id', $id)->count();
            if ($old != $new) return false;
        }
        return true;
    }

    public function validateWarehouse($warehouse)
    {
        if (!$warehouse) return true;
        $not_valid = Warehouse::where('id', $warehouse)->canNotNormalExport()->first();
        return !$not_valid;
    }

    /**
     * báo cáo danh sách khách hàng cần liên hệ chăm sóc
     */
    public function reportProductExportRequest()
    {
        if (!auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty') && !auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty')) return view('not_found');

        return view('warehouse.warehouse_reports.product_export_request_report');
    }

    public function sumDataReportProductExportRequest(Request $request) {
        $data = ProductExportRequest::sumReportDetailData($request);
        $json = new stdClass();
        $json->success = true;
        $json->data = $data;

        return Response::json($json);
    }

    public function sumDataDetailReportProductExportRequest(Request $request) {
        $data = ProductExportRequest::sumDetailReportDetailData($request);
        return Datatables::of($data)->addIndexColumn()
                                ->make(true);
    }

    /**
     * báo cáo danh sách khách hàng cần liên hệ chăm sóc
     */

    public function searchDataReportProductExportRequest(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty'),
        ];

        $data = ProductExportRequest::getReportDetailData2($request, null, $permissions);

        return Datatables::of($data)
            ->editColumn('approved_time', function ($item) {
                return $item->approved_time ? Carbon::parse($item->approved_time)
                    ->format('d/m/Y') : '';
            })
            ->editColumn('code', function ($item) {
                if ($item->type == 'product_export') {
                    return '<a href="' . route('productExportRequest.show', $item->parent_id) . '" target="_blank">' . $item->parent_code . '</a>';
                } else {
                    return '<a href="' . route('borrowSellRequest.show', $item->parent_id) . '" target="_blank">' . $item->parent_code . '</a>';

                }
            })
            ->editColumn('contract_code', function ($item) {
                if ($item->contract_type == 'firm_contract' || $item->contract_type == FirmContract::class) {
                    return '<a href="' . route('firmContract.show', $item->contract_id) . '" target="_blank">' . $item->contract_code . '</a>';
                }
                if ($item->contract_type == 'wr_service_contract' || $item->contract_type == WrServiceContract::class) {
                    return '<a href="' . route('WarrantyRepairContracts.show', $item->contract_id) . '" target="_blank">' . $item->contract_code . '</a>';
                }
                return '';
            })
            ->editColumn('contract_employee_create', function ($item) {
                if (isset($item->contract_created_by)) {
                    $employee = Employee::findOrFail($item->contract_created_by);
                    return @$employee->info->department->code .' - ' . @$employee->fullname .' - '. @$employee->info->telephone;
                }
                return '';
            })
            ->editColumn('exported_qty', function ($item) {
                return number_format($item->exported_qty);
            })
            ->editColumn('customer_name', function ($item) {
                $customer = Customer::query()->find($item->customer_id);
                return $customer ? ($customer->code . ' - ' . $customer->fullname) : '';
            })
            ->editColumn('delivery_place', function ($item) {
                return $item->delivery_place;
            })
            ->editColumn('customer_contact_name', function ($item) {
                if ($item->customer_type == 1) {
                    return $item->customer_name;
                }
                return $item->customer_contact_name;
            })
            ->editColumn('customer_contact_phone', function ($item) {
                if ($item->customer_type == 1) {
                    return $item->customer_mobile;
                }
                return $item->customer_contact_phone;
            })
            ->addIndexColumn()
            ->rawColumns(['code', 'contract_code'])
            ->make(true);
    }

    /**
     * in báo cáo danh sách khách hàng cần liên hệ chăm sóc
     */
    public function printReportProductExportRequest(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty'),
        ];

        $data = ProductExportRequest::getReportDetailData2($request, null, $permissions)->get();
        if($data->count() < 500) {
            $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_KHACH_HANG_LIEN_HE_CHAM_SOC)->firstOrFail();
            $result['HEADER'] = Auth::user()->info->company->header;
            $result['NGUOI_LAP'] = auth()->user()->fullname;
            $result['CHI_TIET'] = ProductExportRequest::getPrintData($data);

            $template = fillReport($template->template, $result);
            $template = clearNull($template);

            return view('print_landscape', compact('template'));
        } else {
            if (!auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty') && !auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty')) return view('not_found');
            $user = auth()->user();
            ProductExportRequestDetailMailJob::dispatch($user, $request, $permissions);
            $message = array(
                "message" => "Danh sách khách hàng cần liên hệ chăm sóc sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        }
    }

    /**
     * xuất báo cáo danh sách khách hàng cần liên hệ chăm sóc
     */
    public function exportReportProductExportRequest(Request $request)
    {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty'),
        ];
        if (!auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty') && !auth()->user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty')) return view('not_found');

        // $count = ProductExportRequest::getReportDetailData2($request)->count();

        // if ($count < 10) {
            // $data = ProductExportRequest::getReportDetailData2($request, null, $permissions)->get();

            // $result['CHI_TIET'] = ProductExportRequest::getPrintData($data, 'export');

            // return (new ProductExportRequestDetailExport())
            //     ->forData($result)
            //     ->download('bao_cao_khach_hang_can_lien_he_cham_soc.xlsx');
        // } else {
            $user = auth()->user();
            ProductExportRequestDetailMailJob::dispatch($user, $request, $permissions);
            $message = array(
                "message" => "Danh sách khách hàng cần liên hệ chăm sóc sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );

            return redirect()->back()->with($message);
        // }
    }


    public function getDataForProductExport($id) {
        $object = ThisModel::query()->findOrFail($id);
        if (!$object->canProductExport()) {
            return $this->responseErrors('Không có quyền');
        }
        $data = ThisModel::getDataForProductExport($id);
        $contract = $data['contract'];
        if ($contract && $contract['type'] == Contract::HOP_DONG_NGUYEN_TAC) {
            $products = [];
            foreach ($data['request_products'] as $product) {
                if($product->need_export) {
                    $products[] = $product;
                }
            }
            $data->data_approve = SupportAccountingService::getAccountingInfo($contract, RuleContract::class, new Collection($products));
        }
        return $this->responseSuccess($data);
    }

    public function checkLimitOverLimitExport($request, $customer_id)
    {
        $status = true;
        $message = '';
        $type = '';
        if ($request->check_over_limit_export == 'true' && $request->status == 2) {
            // check theo hạn mức công nợ khách hàng theo nhân viên
            $export_debt_customer = $this->getDebtCustomerByEmployee($customer_id);
            $customer = Customer::query()->where('id', $customer_id)->first();
            $company_id = auth()->user()->info->company_id;
            $declare_limit_debt = DeclareLimitDebt::query()->where('customer_id', $customer->id)->where('company_id', $company_id)->first();
            $export_debt_current_customer = $export_debt_customer + $request->sum_amount_after_extra_after_vat;
            if ($declare_limit_debt && $declare_limit_debt->limit_debt_export && $export_debt_current_customer > $declare_limit_debt->limit_debt_export) {
                $status = false;
                $message = "Yêu cầu vượt hạn mức công nợ xuất hàng cho khách hàng (". number_format($declare_limit_debt->limit_debt_export) ." VNĐ)";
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


    public function checkDiffPrice ($request, $parent) {
        $errors = [];
        $status = true;
        $message = '';
        $type = '';
        if (FirmContract::class == get_class($parent) && FirmContract::DON_HANG_NGUYEN_TAC == $parent->type && $request->status == ProductExportRequest::CHO_DUYET) {
            $product_change_price_ids = [];
            foreach($request->products as $product) {
                if ($product['need_export'] == 'false') continue;
                $_price = Product::getPriceByUnitAndType($product['product_id'], $product['unit_id'], $parent->price_type)->price ?? 0;
                $cofficient_company_obj = ProductCompanyCoefficient::query()->where('product_id', $product['product_id'])
                ->where('company_id', auth()->user()->info->company_id)->first();
                $cofficient_company = $cofficient_company_obj->coefficient ?? 1;
                if ($cofficient_company != 1) {
                    $_price = round($_price * $cofficient_company / 1000) * 1000;
                }
                if ($_price != $product['price']) {
                    $item = [
                        'product_id' => $product['product_id'],
                        'unit_id' => $product['unit_id']
                    ];
                    array_push($product_change_price_ids, $item);
                }
            }
            if (count($product_change_price_ids) > 0) {
                $errors = $product_change_price_ids;
                $status = false;
                $message = "Sản phẩm có sự thay đổi về giá. Không thể xuất!";
                $type = 'change-price';
            }
        }
        return [
            'errors' => $errors,
            'status' => $status,
            'message' => $message,
            'type' => $type
        ];
    }

    public function validateProductExportDirect ($products, $object = null, $params = []) {
        $status = true;
        $obj = [];
        // validate tổng số lượng kho kế toán khớp với số lượng thực xuất
        foreach ($products as $item) {
            if ($item['qty'] > 0 && $item['need_export'] == 'true') {
                if (!isset($obj[$item['product_id']])) $obj[$item['product_id']] = 0;
                $obj[$item['product_id']] += $item['qty'];
            }
        }
        // validate số lượng xuất và số lượng được xuất của kho kế toán
        foreach ($products as $item) {
            if ($item['qty'] > 0 && $item['need_export'] == 'true') {
                $employee_id = $params['employee_id'] ?? auth()->user()->id;
                $unit_id = isset($item['unit_id']) ? $item['unit_id'] : null;
                $stock_params= [
                    'unit_id' => $unit_id,
                    'employee_id' => $employee_id,
                    'except_pr' => $object->id ?? null,
                    'company_id' => $params['company_id'] ?? null
                ];
                $data = Product::getAccountingStockDetail($item['product_id'], [], $stock_params);
                $qty = $data['import_direct'] / $data['unit_coefficient'];

                if ($qty < $obj[$item['product_id']]) {
                    $status = false;
                }
            }
        }
        if (!$status) {
            return [$status, 'Số lượng xuất không được vượt quá số lượng tồn!'];
        }

        return [$status, ''];

    }

}
