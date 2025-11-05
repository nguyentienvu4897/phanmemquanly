<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Datatables\Sale\Firm\FirmQuotationDatatable;
use App\ExcelExports\FirmQuotationDetailExcel;
use App\ExcelExports\FirmQuotationExcel;
use App\Helpers\FileHelper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\Firm\Quotation\CreateFirmQuotationRequest;
use App\Http\Requests\Sale\Firm\Quotation\RegisterCustomerRequest;
use App\Http\Requests\Sale\Firm\Quotation\UpdateFirmQuotationRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Config;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerDemand;
use App\Model\Sale\CustomerRegister;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Services\PrintTemplate\FirmQuotationPrint;
use App\Services\Sale\Firm\Quotation\FirmQuotationService;
use Barryvdh\DomPDF\Facade as PDF;
use Carbon\Carbon;
use Exception;
use stdClass;
use Validator;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use App\Helpers\CmcS3Helper;

class FirmQuotationController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.firm.quotations';
    protected $route = 'firmQuotation';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $quotation_type = $request->get('quotation_type', FirmQuotation::BG_HANG);
        $canCreate = true;
        if ($quotation_type == FirmQuotation::BG_DU_AN) {
            $canCreate = auth()->user()->info->department->allow_create_project_quotation ?: false;
        }
        $printMerchandiseIds = ReportTemplate::printProjectQuotationTemplates()[$type];
        $merchandiseTemplates = ReportTemplate::query()
            ->whereIn('id', $printMerchandiseIds)
            ->get();
        return view($this->view . '.index', compact(['type', 'merchandiseTemplates', 'quotation_type', 'canCreate']));
    }

    /**
     * @param Request $request
     * @param FirmQuotationDatatable $firmQuotationDatatable
     * @return mixed
     * @throws Exception
     */
    public function searchData(Request $request, FirmQuotationDatatable $firmQuotationDatatable)
    {
        return $firmQuotationDatatable->dataTable($request);
    }

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        $quotation_type = $request->get('quotation_type', FirmQuotation::BG_HANG);
        if ($quotation_type == FirmQuotation::BG_DU_AN) {
            if (!auth()->user()->info->department->allow_create_project_quotation) {
                return view('not_found');
            }
        }
        $customerDemands = CustomerDemand::getForSelect();

        return view($this->view . '.create', compact(['quotation_type', 'customerDemands']));
    }

    /**
     * @param CreateFirmQuotationRequest $request
     * @param FirmQuotationService $firmQuotationService
     * @return JsonResponse
     */
    public function store(CreateFirmQuotationRequest $request, FirmQuotationService $firmQuotationService): JsonResponse
    {
        list($isInvalid, $message) = $firmQuotationService->validateDifferenceVat($request);
        if ($isInvalid) {
            return $this->responseErrors($message);
        }

        if ($request->quotation_type == FirmQuotation::BG_HD_NGUYEN_TAC) {
            list($isInvalid, $message) = $firmQuotationService->validateEmployeeAgent($request->customer_id);
            if ($isInvalid) {
                return $this->responseErrors($message);
            }
        }


        $data = $request->only([
            'quotation_type',
            'customer_type',
            'customer_id',
            'customer_name',
            'customer_address',
            'customer_mobile',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phone',
            'price_type',
            'status',
            'footer',
            'delivery_place_id',
            'delivery_place',
            'delivery_ward',
            'total_product_cost',
            'total_product_vat',
            'total_product_after_vat',
            'total_revenue_cost',
            'total_revenue_vat',
            'total_revenue_after_vat',
            'total_other_cost',
            'total_other_vat',
            'total_other_after_vat',
            'delivery_cost',
            'delivery_vat_percent',
            'delivery_vat',
            'total_cost',
            'total_vat',
            'total_after_vat',
            'tabs',
            'groups',
            'revenue_costs',
            'costs',
            'date_of_entering',
            'note',
            'firm_quotation_promotions',
            'combo_categories',
            'customer_demands',
            'attachments'
        ]);
        try {
            DB::beginTransaction();
            $quotation = $firmQuotationService->store($data);
            $title = FirmQuotation::TITLE[$quotation->quotation_type];
            if ($quotation->status == FirmQuotation::DANG_TAO) {
                $message = "Lưu báo giá $title thành công.";
            } else {
                $message = "Duyệt báo giá $title thành công.";
            }

            if (!$quotation->validateComboCategories($request->combo_categories)) {
                DB::rollBack();
                return $this->responseErrors('Chương trình khuyến mại không hợp lệ');
            }

            DB::commit();
            return $this->responseSuccess(['id' => $quotation->id], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param FirmQuotationService $firmQuotationService
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmQuotationService $firmQuotationService, $id)
    {
        $object = FirmQuotation::query()->findOrFail($id);
        if (!auth()->user()->canViewQuotation($object)) {
            return view('not_found');
        }
        $data = $firmQuotationService->getDataForShow($id);

        $sum_vat = $data['total_product_vat'] + $data['total_revenue_vat'] + $data['total_other_vat'] + $data['delivery_vat'];
        $vat_note = $sum_vat ? 'Giá trên đã bao gồm thuế VAT' : 'Giá trên chưa bao gồm thuế VAT';
        $van_chuyen_note = formatCurrency($data['delivery_cost']) ? 'đã bao gồm chi phí vận chuyển' : 'chưa bao gồm chi phí vận chuyển';

        $quotation_type = $object->quotation_type;
        $customerDemands = CustomerDemand::getForSelect();

        $footer = str_replace('{{VAT_NOTE}}', $vat_note, $data['footer']);
        $data['footer'] = str_replace('{{VAN_CHUYEN_NOTE}}', $van_chuyen_note, $footer);

        return view($this->view . '.show', compact(['object', 'data', 'quotation_type', 'customerDemands']));
    }

    /**
     * @param FirmQuotationService $firmQuotationService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(FirmQuotationService $firmQuotationService, $id)
    {
        $object = FirmQuotation::query()->findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $data = $firmQuotationService->getDataForEdit($id);
        $quotation_type = $object->quotation_type;
        $customerDemands = CustomerDemand::getForSelect();

        return view($this->view . '.edit', compact(['object', 'data', 'quotation_type', 'customerDemands']));
    }

    /**
     * @param UpdateFirmQuotationRequest $request
     * @param FirmQuotationService $firmQuotationService
     * @param $id
     * @return JsonResponse
     */
    public function update(
        UpdateFirmQuotationRequest $request,
        FirmQuotationService $firmQuotationService,
        $id
    ): JsonResponse {
        $quotation = FirmQuotation::query()->findOrFail($id);
        if (!$quotation->canEdit()) {
            return $this->responseErrors('Chỉnh sửa báo giá thất bại!');
        }

        list($isInvalid, $message) = $firmQuotationService->validateDifferenceVat($request);
        if ($isInvalid) {
            return $this->responseErrors($message);
        }

        if ($request->quotation_type == FirmQuotation::BG_HD_NGUYEN_TAC) {
            list($isInvalid, $message) = $firmQuotationService->validateEmployeeAgent($request->customer_id);
            if ($isInvalid) {
                return $this->responseErrors($message);
            }
        }


        $customer = Customer::query()->findOrFail($request->customer_id);
        if ($customer->status == 0) {
            return $this->responseErrors('Khách hàng đã bị khóa!');
        }

        $data = $request->only([
            'customer_type',
            'customer_id',
            'customer_name',
            'customer_address',
            'customer_mobile',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phone',
            'price_type',
            'status',
            'footer',
            'delivery_place_id',
            'delivery_place',
            'delivery_ward',
            'total_product_cost',
            'total_product_vat',
            'total_product_after_vat',
            'total_revenue_cost',
            'total_revenue_vat',
            'total_revenue_after_vat',
            'total_other_cost',
            'total_other_vat',
            'total_other_after_vat',
            'delivery_cost',
            'delivery_vat_percent',
            'delivery_vat',
            'total_cost',
            'total_vat',
            'total_after_vat',
            'tabs',
            'groups',
            'revenue_costs',
            'costs',
            'date_of_entering',
            'note',
            'firm_quotation_promotions',
            'combo_categories',
            'customer_demands',
            'attachments'
        ]);

        try {
            DB::beginTransaction();
            $quotation = $firmQuotationService->update($quotation, $data);
            $title = FirmQuotation::TITLE[$quotation->quotation_type];
            if ($quotation->status == FirmQuotation::DANG_TAO) {
                $message = "Lưu báo giá $title thành công.";
            } else {
                $message = "Duyệt báo giá $title thành công.";
            }

            if (!$quotation->validateComboCategories($request->combo_categories)) {
                DB::rollBack();
                return $this->responseErrors('Chương trình khuyến mại không hợp lệ');
            }

            DB::commit();
            return $this->responseSuccess(['id' => $quotation->id], $message);
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param FirmQuotationService $firmQuotationService
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function getDataForCopy(FirmQuotationService $firmQuotationService, $id)
    {
        $object = FirmQuotation::query()->findOrFail($id);
        if (!auth()->user()->canViewQuotation($object)) {
            return view('not_found');
        }
        $data = $firmQuotationService->getDataForEdit($id);
        return $this->responseSuccess($data);
    }

    /**
     * @param FirmQuotationService $firmQuotationService
     * @param $id
     * @return JsonResponse
     */
    public function getDataForContract(Request $request, FirmQuotationService $firmQuotationService, $id): JsonResponse
    {
        $object = FirmQuotation::query()->with(['customer', 'delivery_place_root', 'customer.customer_vehicle_manufacts', 'customer.customer_groups'])->findOrFail($id);
        if (!$object->canCreateContract()) {
            return $this->responseErrors('Báo giá đã chọn không hợp lệ');
        }
        $is_market = 0;
        $config = Config::getConfig();
        if (!auth()->user()->hasRole('Super Admin')) {
            if ($request->quotation_type == 1 && $config->is_equipment && !($request->annex ?? '')) {
                $isMarketDivisionContract  = $firmQuotationService->marketDivisionContract($object);
                if (!$isMarketDivisionContract) {
                    $isMarketDivisionCustomerContract = $firmQuotationService->marketDivisionCustomerContract($config, $object);
                    if (!$isMarketDivisionCustomerContract) {
                        return $this->responseErrors('Báo giá đã chọn không thuộc phân công của phân chia thị trường của nhân viên');
                    }
                    $is_market = 1;
                }
            } else if ($request->quotation_type == 2 && $config->is_project && !($request->annex ?? '')) {
                $isMarketDivisionContract  = $firmQuotationService->marketDivisionContract($object);
                if (!$isMarketDivisionContract) {
                    $isMarketDivisionCustomerContract = $firmQuotationService->marketDivisionCustomerContract($config, $object);
                    if (!$isMarketDivisionCustomerContract) {
                        return $this->responseErrors('Báo giá đã chọn không thuộc phân công của phân chia thị trường của nhân viên');
                    }
                    $is_market = 1;
                }

            } else if ($request->quotation_type == 3 && $config->is_principle && !($request->annex ?? '')) {
                $isMarketDivisionContract  = $firmQuotationService->marketDivisionContract($object);
                if (!$isMarketDivisionContract) {
                    $isMarketDivisionCustomerContract = $firmQuotationService->marketDivisionCustomerContract($config, $object);
                    if (!$isMarketDivisionCustomerContract) {
                        return $this->responseErrors('Báo giá đã chọn không thuộc phân công của phân chia thị trường của nhân viên');
                    }
                    $is_market = 1;
                }
            } else if ($request->quotation_type == 4 && $config->is_dental_principle && !($request->annex ?? '')) {
                $isMarketDivisionContract  = $firmQuotationService->marketDivisionContract($object);
                if (!$isMarketDivisionContract) {
                    $isMarketDivisionCustomerContract = $firmQuotationService->marketDivisionCustomerContract($config, $object);
                    if (!$isMarketDivisionCustomerContract) {
                        return $this->responseErrors('Báo giá đã chọn không thuộc phân công của phân chia thị trường của nhân viên');
                    }
                    $is_market = 1;
                }
            }
        }

        $data = $firmQuotationService->getDataForContract($id, $object->price_type);
        $data['is_market'] = $is_market;
        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function delete($id): RedirectResponse
    {
        /** @var FirmQuotation $quotation */
        $quotation = FirmQuotation::query()->findOrFail($id);
        if (!$quotation->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        $quotation->removeFromDB();
        $message = array(
            "message" => "Xóa báo giá thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|JsonResponse|View
     */
    public function printSynthe($id, Request $request)
    {
        $quotation = FirmQuotation::where('id', $id)->with([
            'employee_create' => withInfo(true),
            'customer',
            'tabs.products',
            'costs',
            'revenue_costs'
            ])->firstOrFail();
        $printService = new FirmQuotationPrint();
        $template_type = $request->template_type ?: 0;
        $print_short = $request->print_short ?: 0;
        $template = ReportTemplate::where('id', $request->get('template_id'))->firstOrFail();

        $ex_pdf = false;
        if ($request->get('get_link')) {
            $ex_pdf = true;
        }

        $template = fillReport($template->template,
            $printService->getPrintSyntheTemplate($quotation, $template_type, $print_short, $ex_pdf));
        $template = clearNull($template);

        if ($request->get('print_specifications')) {
            $template_ = ReportTemplate::where('id', ReportTemplate::BAO_GIA_THONG_SO_KY_THUAT)->firstOrFail();
            $template_ = fillReport($template_->template, $printService->getPrintSpecifications($quotation));
            $template_ = clearNull($template_);
            $template .= '<br><br><br><hr><div class="page-break active"></div>' . $template_;
        }

        if ($request->get('get_link')) {
            $dataPrint['CHI_TIET_BAO_GIA'] = $template;
            if ($request->get('print_type') == 'landscape') {
                $pdf = PDF::loadView('sale.firm.quotations.partials.pdf_landscape', ['data' => $dataPrint])
                    ->setPaper('A4', 'landscape');
            } else {
                $pdf = PDF::loadView('sale.firm.quotations.partials.pdf_1', ['data' => $dataPrint]);
            }

            // lưu vào folder storage
            Storage::put('public/quotation_pdf/' . $quotation->code . '.pdf', $pdf->output());
            $path = storage_path('app/public/quotation_pdf/' . $quotation->code . '.pdf');
            $file = FileHelper::getFilePDF($path);

            // đẩy lên s3
            $rsl = FileHelper::uploadFiles([$file], 'firm_quotation_pdf');
            $quotation->path_pdf = @$rsl[0] ? @$rsl[0]['path'] : null;
            $quotation->save();

            // xóa file trong storage
            if (file_exists($path)) {
                unlink($path);
            }

            return $this->responseSuccess(['path' => $quotation->path_pdf]);
        } else {
            return view($request->print_type == 'landscape' ? 'print_landscape' : 'print', compact('template'));
        }

    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function registerCustomerInfo($id): JsonResponse
    {
        $json = new stdClass();
        $quotation = FirmQuotation::findOrFail($id);
        $attachments = (isset($quotation->attachments) && is_string($quotation->attachments) && $quotation->attachments != '') ? explode(', ', $quotation->attachments) : [];
        if (count($attachments) <= 0) {
            $json->success = false;
            $json->message = 'Báo giá chưa có file đính kèm!';
            $json->type = 'check_file';
            $json->redirect_url = route('firmQuotation.show', $quotation->id);
            return Response::json($json);
        }
        $config = Config::getConfig();
        $data = [
            'employee' => auth()->user()->info->fullname,
            'customer_register_expiry' => $config->customer_register_expiry . ' ngày',
            'quotation_id' => $quotation->id,
            'quotation_code' => $quotation->code,
            'customer' => $quotation->customer,
            'contact' => $quotation->contact
        ];
        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @param RegisterCustomerRequest $request
     * @return JsonResponse
     */
    public function registerCustomer($id, RegisterCustomerRequest $request)
    {
        $quotation = FirmQuotation::findOrFail($id);
        if (!auth()->user()->canRegisterCustomer($quotation)) {
            return $this->responseErrors("Không có quyền đăng ký khách hàng này!");
        }

        if (auth()->user()->registedCustomer($quotation)) {
            return $this->responseErrors("Bạn đã đăng ký khách hàng này rồi!");
        }

        $config = Config::getConfig();
        $customer_register = new CustomerRegister();
        $customer_register->firm_quotation_id = $quotation->id;
        $customer_register->employee_id = auth()->id();
        $customer_register->customer_id = $quotation->customer_id;
        $customer_register->customer_contact_id = $quotation->customer_contact_id;
        $customer_register->expired_date = Carbon::now()->addDays($config->customer_register_expiry);
        $customer_register->note = $request->note;
        $customer_register->save();

        // gửi thông báo cho users có quyền xem danh sách đăng ký khách hàng
        $customer = Customer::query()->findOrFail($quotation->customer_id);
        $content = auth()->user()->fullname . ' - ' . 'Phòng ' . auth()->user()->info->department->name .
            " vừa đăng ký khách hàng <b>" . $customer->code . ' - ' . $customer->fullname . "</b>";
        $url = route("customerRegister.index", false);
        NotificationHelper::sendNotifyWithPermission('Xem danh sách khách hàng đã đăng ký', $url, $content);

        return $this->responseSuccess($customer_register, "Đăng ký khách hàng thành công!");
    }


    /**
     * @param $id
     * @param Request $request
     * @return Response|BinaryFileResponse
     */
    public function exportExcel($id, Request $request)
    {
        $quotation = FirmQuotation::where('id', $id)->firstOrFail();
        if ($request->export_detail) {
            $servicePrint = new FirmQuotationPrint();
            $data = $servicePrint->getPrintSyntheTemplate4Excel($quotation, 1, false);
            return (new FirmQuotationDetailExcel())
                ->forData($data, $quotation)
                ->download('Bao_gia.xlsx');
        } else {
            $servicePrint = new FirmQuotationPrint();
            $data = $servicePrint->getPrintSyntheTemplate4Excel($quotation, 1, false);
            return (new FirmQuotationExcel())
                ->forData($data, $quotation)
                ->download('Bao_gia.xlsx');
        }

    }

    /**
     * @param $id
     * @param Request $request
     * @return Response
     */
    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $quotation = FirmQuotation::findOrFail($id);
        if (!$quotation->canUpdateFile()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $quotation->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $quotation->attachments = join(", ", $attachments);
        $quotation->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $quotation;
        return Response::json($json);
    }

    public function updateFile(Request $request, $id)
    {
        $json = new stdClass();
        $object = FirmQuotation::findOrFail($id);
        if (!$object->canUpdateFile()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $rule = [
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];
        $messages = [
            'attachments.*.max' => 'File đính kèm không được quá 13 MB.',
            'attachments.*.mimes' => 'File đính kèm phải là file PDF, PNG, JPG, DOCX, DOC, XLS, XLSX, JPEG.',
            'attachments.*.required' => 'Bắt buộc phải đính kèm.',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $messages
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật file thất bại!', $validate->errors());
        }
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'firm_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            DB::commit();
            return $this->responseSuccess($object, 'Cập nhật file thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
