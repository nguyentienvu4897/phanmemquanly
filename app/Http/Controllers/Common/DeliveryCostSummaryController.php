<?php

namespace App\Http\Controllers\Common;

use App\ExcelImports\QuotationImport;
use App\Exceptions\QuotationImportException;
use App\Helpers\CmcS3Helper;
use App\Helpers\FileHelper;
use App\Http\Requests\QuotationImportRequest;
use App\Http\Requests\UpdateExtraPriceRequest;
use App\Http\Requests\UpdatePayLoadRoadsRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\DeliveryCostSummary;
use App\Model\Common\File;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\PriceListValidDeliveryQuotation;
use App\Model\Common\Road;
use App\Model\Common\VehicleCategory;
use App\Model\Common\VehiclePayload;
use App\Model\Customers\WarrantyReport;
use App\Services\PriceListValidDelivery\PriceListValidDeliveryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use League\Flysystem\Exception;
use Maatwebsite\Excel\Facades\Excel;
use Response;
use App\Model\Common\DeliveryQuotation;
use App\Model\Common\DeliveryCostSummary as ThisModel;
use App\Model\Common\DeliveryCostSummaryQuotation;
use App\Model\Common\DeliveryCostSummaryQuotationVehicle;
use App\Model\Common\DeliveryCostSummaryQuotationVehiclePayload;
use App\Model\Common\DeliveryCostSummaryQuotationVehiclePayloadRoad;
use App\Model\Common\Vehicle;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\ExcelExports\DeliveryCostSummaryExcel;

class DeliveryCostSummaryController extends Controller
{   use ResponseTrait;
    protected $view = 'common.delivery_cost_summaries';
    protected $route = 'DeliveryCostSummary';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view.'.index', compact(['type']));
    }

    public function forApprover()
    {
        return view($this->view.'.forApprover');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request)->latest('created_at');

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'. route($this->route.'.show', $object->id)  .'">'.$object->code.'</a>';
            })
            ->editColumn('base_quotation', function ($object) {
                return '<a target="_blank" href="'. route('DeliveryQuotation.show', $object->base_quotation->id)  .'">'.$object->base_quotation->code.'</a>';
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-warning status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-primary status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-success status-span">Đã lập hợp đồng</span>';
                } else if ($object->status == 5) {
                    return '<span class="bg-success status-span">Đang lập hợp đồng</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) $result = $result.' <a href="'.route($this->route.'.edit', $object->id).'" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                if ($object->canDelete()) $result = $result.' <a href="'.route($this->route.'.delete', $object->id).'" title="Xóa" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                if ($object->canEdit()) $result = $result . ' <a href="#" title="Nhập báo giá của NCC" data-id="' . $object->id . '" data-code="' . $object->code . '" data-toggle="modal" data-target="#importQuotationModal"
                data-delivery-quotation-id="'.$object->delivery_quotation_id.'"  class="dropdown-item import-quotation"><i class ="fa fa-angle-right"></i>   Nhập báo giá của NCC</a>';
                $result = $result.' <a href="'.route($this->route.'.exportExcel', $object->id).'" title="Xuất excel" class="dropdown-item"><i class ="fa fa-angle-right"></i>Xuất excel</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('send_time', function ($object) {
                return $object->send_time ? Carbon::parse($object->send_time)->format("d/m/Y") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
            })
            ->addIndexColumn()
            ->rawColumns(['code', 'action', 'status', 'base_quotation'])
            ->make(true);
    }

    public function create(Request $request)
    {
        if (!$request->delivery_quotation_id) return view('not_found');
        $base = DeliveryQuotation::getDataForShow($request->delivery_quotation_id);
        return view($this->view.'.create', compact(['base']));
    }

    public function edit($id)
    {
        $object = ThisModel::getDataForEdit($id);
        if (!$object->canEdit()) return view('not_found');
        return view($this->view.'.edit', compact(['object']));
    }

    public function show($id)
    {
        $object = ThisModel::getDataForShow($id);

        return view($this->view.'.show', compact(['object']));
    }

    public function exportExcel($id, Request $request) {
        $object = ThisModel::where('id', $id)->firstOrFail();
        return (new DeliveryCostSummaryExcel)
            ->forData($object->excel_data)
            ->download('Tổng hợp giá vận chuyển đề xuất số '.$object->code.'.xlsx');
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'delivery_quotation_id' => 'required|exists:delivery_quotations,id',
//                'quotations' => 'required|array|min:1',
//                'quotations.*.supplier_id' => 'required|exists:customers,id',
//                'quotations.*.vehicles' => 'required|array|min:1|max:99',
//                'quotations.*.vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
//                'quotations.*.vehicles.*.payloads' => 'required|array|min:1|max:99',
//                'quotations.*.vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
//                'quotations.*.vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
//                'quotations.*.roads' => 'required|array|min:1|max:999',
//                'quotations.*.roads.*.road_id' => 'required|exists:roads,id',
//                'quotations.*.roads.*.km' => 'required|numeric|min:1|max:999999999',
//                'attachments' => 'required|array|min:1',
//                'attachments.*' => 'required|file|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
                'status' => 'required|in:2,3'
            ],
            [
//                'quotations.min' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.min' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
//                'quotations.*.roads.required' => 'Bắt buộc phải chọn',
//                'quotations.*.roads.min' => 'Bắt buộc phải chọn',
//                'quotations.*.roads.*.road_id.required' => 'Bắt buộc phải chọn',
//                'quotations.*.roads.*.km.required' => 'Bắt buộc phải nhập',
//                'quotations.*.roads.*.km.min' => 'Bắt buộc phải nhập',
//                'attachments.required' => 'Bắt buộc phải chọn',
//                'attachments.min' => 'Bắt buộc phải chọn',
//                'attachments.*.required' => 'Bắt buộc phải chọn',
//                'attachments.*.file' => 'Không hợp lệ',
//                'attachments.*.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $quotation = DeliveryQuotation::find($request->delivery_quotation_id);
        if (!$quotation->canSummaryCost()) {
            $json->success = false;
            $json->message = "Không có quyền!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->code = randomString(5);
            $object->delivery_quotation_id = $request->delivery_quotation_id;
            $object->note = $request->note;
            $object->status = $request->status;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_cost_summaries');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();
//            $object->syncQuotations($request->quotations);

            $quotation->status = 1;
            $quotation->save();

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Lưu thành công. Bạn cần gửi để đề xuất được duyệt!";
            } else {
                $json->message = "Gửi thành công!";
                $object->send();
            }

            DB::commit();

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function update(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        $rule = [
//            'quotations' => 'required|array|min:1',
//            'quotations.*.supplier_id' => 'required|exists:customers,id',
//            'quotations.*.vehicles' => 'required|array|min:1|max:99',
//            'quotations.*.vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
//            'quotations.*.vehicles.*.payloads' => 'required|array|min:1|max:99',
//            'quotations.*.vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
//            'quotations.*.vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
//            'quotations.*.roads' => 'required|array|min:1|max:999',
//            'quotations.*.roads.*.road_id' => 'required|exists:roads,id',
//            'quotations.*.roads.*.km' => 'required|numeric|min:1|max:999999999',
//            'attachments.*' => 'required|file|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
            'status' => 'required|in:2,3',
            'quotation_deleted_ids' => 'nullable|array',
            'quotation_deleted_ids.*' => 'required|exists:delivery_cost_summary_quotations,id',
        ];

//        if (!$object->attachments) {
//            $rule = array_merge($rule, [
//                'attachments' => 'required|array|min:1',
//            ]);
//        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
//                'quotations.min' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.min' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
//                'quotations.*.vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
//                'quotations.*.roads.required' => 'Bắt buộc phải chọn',
//                'quotations.*.roads.min' => 'Bắt buộc phải chọn',
//                'quotations.*.roads.*.road_id.required' => 'Bắt buộc phải chọn',
//                'quotations.*.roads.*.km.required' => 'Bắt buộc phải nhập',
//                'quotations.*.roads.*.km.min' => 'Bắt buộc phải nhập',
//                'attachments.required' => 'Bắt buộc phải chọn',
//                'attachments.min' => 'Bắt buộc phải chọn',
//                'attachments.*.required' => 'Bắt buộc phải chọn',
//                'attachments.*.file' => 'Không hợp lệ',
//                'attachments.*.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->note = $request->note;
            $object->status = $request->status;

            if($request->status == 2) {
                $object->send_time = Carbon::now();
            }

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_cost_summaries');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();
            if($request->quotation_deleted_ids) {
                $quotations = DeliveryCostSummaryQuotation::whereIn('id', $request->quotation_deleted_ids)->get();
                foreach ($quotations as $quotation) {
                    foreach ($quotation->vehicles as $vehicle) {
                        foreach ($vehicle->payloads as $payload) {
                            $payload->roads()->delete();
                        }
                        $vehicle->payloads()->delete();
                    }
                    $quotation->vehicles()->delete();
                    $quotation->delete();
                }
            }

//            $object->syncQuotations($request->quotations);

            $json->success = true;
            if ($object->status == 3) {
                $json->message = "Lưu thành công. Bạn cần gửi để đề xuất được duyệt!";
            } else {
                $json->message = "Gửi thành công!";
                $object->send();
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function approve(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $rule = [
            'approver_comment' => 'required',
            'status' => 'required|in:1,3',
            'vehicles' => 'required_if:status,1|nullable|array|min:1',
            'vehicles.*.payloads' => 'required_if:status,1|nullable|array|min:1',
            'vehicles.*.payloads.*.approve_extra_price' => 'required_if:status,1|nullable|numeric|min:0|max:999999999',
            'vehicles.*.payloads.*.roads' => 'required_if:status,1|nullable|array|min:1',
            'vehicles.*.payloads.*.roads.*.approve_cost' => 'required_if:status,1|nullable|numeric|min:0|max:999999999',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            []
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }
        $base_quotation = $object->base_quotation;

        // check loại xe,trọng tải, tuyến đường đã có trong bảng giá hiệu lực chưa
        // bỏ check
//        if($base_quotation->price_list_valid_id) {
//            $base_roads = $base_quotation->vehicles[0]['payloads'][0]['roads'];
//
//            $validRoad = [];
//            $priceListValid = PriceListValidDelivery::query()->find($base_quotation->price_list_valid_id);
//            foreach ($base_quotation->vehicles as $vehicleRequest) {
//                foreach ($vehicleRequest['payloads'] as $payloadRequest) {
//                    foreach ($base_roads as $roadRequest) {
//                        $check = PriceListValidDelivery::query()->whereHas('vehicles', function ($q) use($vehicleRequest, $payloadRequest, $roadRequest) {
//                            $q->where('vehicle_category_id', $vehicleRequest['vehicle_category_id']);
//                            $q->whereHas('payloads.roads', function ($q2) use ($vehicleRequest, $payloadRequest, $roadRequest) {
//                                $q2->where('vehicle_payload_id', $payloadRequest['vehicle_payload_id'])
//                                    ->where('road_id', $roadRequest['road_id']);
//                            });
//                        })->where('id', $priceListValid->id)->first();
//                        if($check) {
//                            $vehicle_name = VehicleCategory::query()->find($vehicleRequest['vehicle_category_id'])->name;
//                            $vehicle_payload_name = VehiclePayload::query()->find($payloadRequest['vehicle_payload_id'])->name;
//                            $road_name = Road::query()->find($roadRequest['road_id'])->name;
//
//                            $validRoad[] = $vehicle_name .' - ' . $vehicle_payload_name .' - ' . $road_name;
//
//                        }
//                    }
//                }
//            }
//
//            if(count($validRoad)) {
//                $json = new stdClass();
//                $json->success = false;
//                $json->type_error = 'valid_road';
//                $json->data = $validRoad;
//                $json->errors = $validRoad;
//                $json->message = "Tồn tại xe - trọng tải - tuyến đường đã có trong bảng giá hiệu lực";
//                return Response::json($json);
//            }
//        }

        DB::beginTransaction();
        try {

            $object->approve($request, $object);

            if($object->status == 1) {
                // update vào bảng giá hiệu lực
                // check nếu báo giá mẫu có chọn áp dụng cho bảng giá hiệu lực => cập nhật vào bảng giá hiệu lực
                if($object->base_quotation->price_list_valid_id) {
                    $priceListValid = PriceListValidDelivery::query()
                        ->with(['vehicles', 'vehicles.payloads', 'vehicles.payloads.roads'])
                        ->find($object->base_quotation->price_list_valid_id);
                    $service = new PriceListValidDeliveryService();
                    $service->update($priceListValid, $object, $request->all());
                } else {
                    $service = new PriceListValidDeliveryService();
                    $priceListValid = $service->create($object, $request->all());
                }

                foreach ($object->quotations as $quotation) {
                    $priceListValidQuotation = new PriceListValidDeliveryQuotation();
                    $priceListValidQuotation->price_list_valid_delivery_id = $priceListValid->id;
                    $priceListValidQuotation->supplier_id = $quotation->supplier_id;
                    $priceListValidQuotation->created_at = Carbon::now();
                    $priceListValidQuotation->updated_at = Carbon::now();

                    $priceListValidQuotation->save();
                    $attachment = $quotation->attachment;
                    $file = new File();
                    $file->name = $attachment->name;
                    $file->path = $attachment->path;
                    $file->fileable_type = get_class($priceListValidQuotation);
                    $file->fileable_id = $priceListValidQuotation->id;
                    $file->save();
                }
            }

            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function delete($id)
    {
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);

            if ($object->canDelete()) {
                $message = array(
                    "message" => "Xóa thành công!",
                    "alert-type" => "success"
                );
                DeliveryCostSummaryQuotationVehiclePayloadRoad::where('delivery_cost_summary_id', $object->id)->delete();
                DeliveryCostSummaryQuotationVehiclePayload::where('delivery_cost_summary_id', $object->id)->delete();
                DeliveryCostSummaryQuotationVehicle::where('delivery_cost_summary_id', $object->id)->delete();
                DeliveryCostSummaryQuotation::where('parent_id', $object->id)->delete();

                $object->delete();
            } else {
                $message = array(
                    "message" => "Không thể xóa!",
                    "alert-type" => "warning"
                );
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "danger"
            );
        }
        return redirect()->route($this->route.'.index')->with($message);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        }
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

    /**
     * @param UpdateExtraPriceRequest $request
     */
    public function updateExtraPrice(UpdateExtraPriceRequest $request)
    {
        $delivery_cost_summary_id = $request->delivery_cost_summary_id;
        $delivery_cost_summary = ThisModel::findOrFail($delivery_cost_summary_id);
        if (!$delivery_cost_summary->canEdit()) {
            return $this->responseErrors('Không có quyền');
        }
        DB::beginTransaction();
        try {
            $extra_prices = $request->extra_prices;
            foreach ($extra_prices as $extra_price) {
                DeliveryCostSummaryQuotationVehiclePayload::query()
                    ->where([
                        'parent_id' => $extra_price['parent_id'],
                        'vehicle_payload_id' => $extra_price['vehicle_payload_id'],
                    ])
                    ->update(['extra_price' => $extra_price['extra_price']]);
            }
            DB::commit();
            return $this->responseSuccess();
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param UpdatePayLoadRoadsRequest $request
     */
    public function updatePayLoadRoads(UpdatePayLoadRoadsRequest $request)
    {
        $delivery_cost_summary_id = $request->delivery_cost_summary_id;
        $delivery_cost_summary = ThisModel::findOrFail($delivery_cost_summary_id);
        if (!$delivery_cost_summary->canEdit()) {
            return $this->responseErrors('Không có quyền');
        }
        DB::beginTransaction();
        try {
            $payload_roads = $request->payload_roads;
            foreach ($payload_roads as $payload_road) {
                DeliveryCostSummaryQuotationVehiclePayloadRoad::query()
                    ->where([
                        'parent_id' => $payload_road['parent_id'],
                        'road_id' => $payload_road['road_id'],
                    ])
                    ->update(['cost' => $payload_road['cost']]);
            }
            DB::commit();
            return $this->responseSuccess();
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param Request $request
     */
    public function checkQuotationImport(Request $request)
    {
        $supplier_id = $request->supplier_id;
        $delivery_cost_summary_id = $request->delivery_cost_summary_id;
        $quotation = DeliveryCostSummaryQuotation::query()
            ->where([
                'parent_id' => $delivery_cost_summary_id,
                'supplier_id' => $supplier_id
            ])
            ->first();
        return $this->responseSuccess($quotation);
    }

    /**
     * @param QuotationImportRequest $request
     */
    public function quotationImport(QuotationImportRequest $request)
    {
        $file = $request->files->get('quotation_file');
        $supplier_id = $request->supplier_id;
        $delivery_cost_summary_id = $request->delivery_cost_summary_id;
        $delivery_cost_summary = ThisModel::findOrFail($delivery_cost_summary_id);
        if (!$delivery_cost_summary->canEdit()) {
            return $this->responseErrors('Không có quyền');
        }
        $base_quotation = $delivery_cost_summary->base_quotation;
        $quotation = DeliveryCostSummaryQuotation::query()
            ->where([
                'parent_id' => $delivery_cost_summary_id,
                'supplier_id' => $supplier_id
            ])
            ->first();

        DB::beginTransaction();
        try {
            if (!$quotation) {
                $quotation = new DeliveryCostSummaryQuotation();
                $quotation->parent_id = $delivery_cost_summary_id;
                $quotation->supplier_id = $supplier_id;
                $quotation->status = 2;
                $quotation->save();
                $vehicles = $base_quotation->vehicles;

                foreach ($vehicles as $vehicle) {
                    $v = new DeliveryCostSummaryQuotationVehicle();
                    $v->parent_id = $quotation->id;
                    $v->delivery_cost_summary_id = $delivery_cost_summary_id;
                    $v->vehicle_category_id = $vehicle->vehicle_category_id;
                    $v->save();
                    foreach ($vehicle->payloads as $payload) {
                        $p = new DeliveryCostSummaryQuotationVehiclePayload();
                        $p->parent_id = $v->id;
                        $p->delivery_cost_summary_id = $delivery_cost_summary_id;
                        $p->vehicle_payload_id = $payload->vehicle_payload_id;
                        $p->extra_price = 0;
                        $p->save();
                    }
                }
            } else {
                $payload_ids = [];
                $vehicles = $quotation->vehicles;
                foreach ($vehicles as $vehicle) {
                    foreach ($vehicle->payloads as $payload) {
                        $payload_ids[] = $payload->id;
                    }
                }
                DeliveryCostSummaryQuotationVehiclePayloadRoad::whereIn('parent_id', $payload_ids)->delete();
            }

            $base_roads = Road::query()
                ->join('delivery_quotation_vehicle_payload_roads', 'delivery_quotation_vehicle_payload_roads.road_id',
                    '=', 'roads.id')
                ->where('delivery_quotation_vehicle_payload_roads.delivery_quotation_id', $base_quotation->id)
                ->pluck('roads.id', 'roads.name')
                ->toArray();
//            // trim khoảng trắng tên tuyến đường
//            $base_roads_trim = [];
//            foreach ($base_roads as $key => $val) {
//                $key = trim($key);
//                $base_roads[$key] = $val;
//            }
            Excel::import(new QuotationImport($delivery_cost_summary_id, $quotation, $base_roads), $file);
            $quotation->attachment()->delete();
            FileHelper::uploadFile($file, 'delivery_cost_summary_quotations', $quotation->id, DeliveryCostSummaryQuotation::class);
            DB::commit();
            return $this->responseSuccess();
        } catch (\Exception $exception) {
            DB::rollBack();
            if ($exception instanceof QuotationImportException) {
                return $this->responseErrors($exception->getMessage(), $exception->getErrors());
            } else {
                return $this->responseErrors('File báo giá tải lên không đúng, vui lòng kiểm tra lại ('.$exception->getMessage().')');
            }
        }
    }
}
