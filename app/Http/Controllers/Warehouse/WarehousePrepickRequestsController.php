<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Quotation;
use App\Contract;
use App\Employee;
use App\Model\Warehouse\WarehousePrepickRequest;
use App\Model\Warehouse\WarehousePrepickRequestDetail;
use App\Model\Warehouse\ProductPrepickRequest;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use League\Flysystem\Exception;
use App\Helpers\CmcS3Helper;

class WarehousePrepickRequestsController extends Controller
{
    use ResponseTrait;
    public function create(Request $request) {
        $employees = Employee::getAll();
        $warehouses = Auth::user()->accounting_warehouses;
        return view('warehouse.warehouse_prepick_requests.create', compact(['employees', 'warehouses']));
    }

    public function index(Request $request) {
        $type = $request->type ?? 'index';
        return view('warehouse.warehouse_prepick_requests.index', compact(['type']));
    }

    public function all() {
        return view('warehouse.warehouse_prepick_requests.all', compact([]));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = WarehousePrepickRequest::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('warehousePrepickRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('product_prepick_request_code', function ($object) {
                return '<a href="' . route('productPrepickRequest.show', $object->product_prepick_request_id) . '" title="Xem" target="_blank">' . $object->product_prepick_request->code . '</a>';
            })
            ->editColumn('employee_created_request', function ($object) {
                return $object->parent->employee_create->fullname;
            })
            ->editColumn('department_created_request', function ($object) {
                return $object->parent->employee_create->info->department->name;
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('warehousePrepickRequest.edit', $object->id).'" class="btn btn-mini btn-success" title="Sửa"><i class="fa fa-pencil"></i></a>';
                    $result = $result.' <a href="'.route('warehousePrepickRequest.delete', $object->id).'" class="btn btn-mini btn-danger delete" title="Xóa"><i class="fa fa-trash"></i></a>';
                }

                $result = $result.' <a href="'.route('warehousePrepickRequest.print', $object->id).'" class="btn btn-mini btn-primary" title="In đề nghị"><i class="fa fa-print"></i></a>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'product_prepick_request_code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request, $id) {
        $req = WarehousePrepickRequest::findOrFail($id);
        if (!$req->canEdit()) return view('not_found');
        $employees = Employee::getAll();
        $data = WarehousePrepickRequest::getDataForEdit($id);
        $warehouses = Auth::user()->accounting_warehouses;
        return view('warehouse.warehouse_prepick_requests.edit', compact(['data', 'employees', 'warehouses']));
    }

    public function show(Request $request, $id) {
        $req = WarehousePrepickRequest::findOrFail($id);
        if (!$req->canView()) return view('not_found');
        $data = WarehousePrepickRequest::getDataForShow($id);
        $warehouses = Auth::user()->accounting_warehouses;
        return view('warehouse.warehouse_prepick_requests.show', compact(['data', 'warehouses']));
    }

    public function store(Request $request) {
        $rule = [
            'product_prepick_request_id' => [
                'required',
                'exists:product_prepick_requests,id'
            ],
            // 'warehouse_id' => 'required|exists:warehouses,id',
            'status' => 'required|in:1,3,4',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];
        if (in_array($request->status, [1,4])) {
            $rule['expire_date'] = 'required|date|after:today';
        }

        $translate =
            [
                // 'warehouse_id.required' => 'Bắt buộc phải chọn',
                'product_prepick_request_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'products.*.qty.not_in' => 'Phải lớn hơn 0',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'expire_date.required' => 'Bắt buộc phải nhập',
                'expire_date.date' => 'Không hợp lệ',
                'expire_date.after' => 'Phải nhập ngày tương lai',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.max' => 'File không lớn hơn 13 MB',
                'attachments.*.mimes' => 'Chỉ nhận file .pdf, .png, .jpg, .docx, .doc, .xls, .xlsx, .jpeg',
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
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $parent = ProductPrepickRequest::where('id', $request->product_prepick_request_id)->firstOrFail();

            if (!$parent->canApprove()) {
                $json->success = false;
                $json->message = "Không đủ quyền!";
                return Response::json($json);
            }

            $export_request = new WarehousePrepickRequest();
            $export_request->code = randomString(20);
            $export_request->type = $parent->type;
            $export_request->product_prepick_request_id = $request->product_prepick_request_id;
            $export_request->customer_id = $parent->customer_id;
            $export_request->customer_type = $parent->customer_type;
            $export_request->customer_name = $parent->customer_name;
            $export_request->customer_address = $parent->customer_address;
            $export_request->customer_mobile = $parent->customer_mobile;
            $export_request->customer_contact_phone = $parent->customer_contact_phone;
            $export_request->delivery_place = $parent->delivery_place;
            $export_request->gara_name = $parent->gara_name;
            $export_request->customer_contact_name = $parent->customer_contact_name;
            $export_request->contact_address = $parent->contact_address;
            $export_request->department = Auth::user()->info->department->name;
            $export_request->employee_phone = Auth::user()->info->telephone;
            $export_request->employee_email = Auth::user()->info->email;
            $export_request->status = $request->status;
            $export_request->note = $request->note;
            $export_request->expire_date = $request->expire_date;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'warehouse_prepick_requests');
                $results[] = $parent->attachments;
                $export_request->attachments = join(', ', $results);
            }
            $export_request->save();

            $export_request->generateCode();

            if (!$export_request->validateProducts($request->products) && $export_request->status != 3) {
                $json->success = false;
                $json->message = "Kho không đủ số lượng. Vui lòng cập nhật lại số liệu!";
                return Response::json($json);
            }

            $export_request->syncProducts($request->products);

            $json->success = true;

            if($export_request->status == 1) {
                $json->message = "Số liệu đã được cập nhật";
                $export_request->updateWarehouse();
                $parent->approve();
            }

            if($export_request->status == 3) {
                $parent->status = 5;
                $parent->save();
                $json->message = "Phiếu đã được lưu.";
            }

            // if($export_request->status == 4) {
            //     $parent->status = 4;
            //     $parent->save();
            //     $url = route('warehousePrepickRequest.show', $export_request->id, false);
            //     NotificationHelper::sendNotifyWithPermission('Ban kiểm soát duyệt giữ hàng', $url, 'Bạn có 1 phiếu xuất giữ cần duyệt!');
            //     $json->message = "Phiếu đã được gửi duyệt!";
            // }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $export_request = WarehousePrepickRequest::findOrFail($id);
        if (!$export_request->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa đề nghị này";
            return Response::json($json);
        };
        $rule = [
            'status' => 'required|in:1,3,4',
            // 'warehouse_id' => 'required|exists:warehouses,id',
            'products' => 'required|array|min:1',
            'products.*.qty' => 'required|numeric|min:0|max:999999',
            'note' => 'nullable|max:255',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];
        if (in_array($request->status, [1,4])) {
            $rule['expire_date'] = 'required|date|after:today';
        }

        $translate =
            [
                // 'warehouse_id.required' => 'Bắt buộc phải chọn',
                'products.required' => 'Bắt buộc phải chọn',
                'products.array' => 'Không hợp lệ',
                'products.min' => 'Bắt buộc phải chọn',
                'products.*.qty.numeric' => 'Không hợp lệ',
                'products.*.qty.min' => 'Phải lớn hơn 0',
                'products.*.qty.max' => 'Không được vượt quá 6 chữ số',
                'products.*.qty.required' => 'Bắt buộc nhập',
                'products.*.qty.not_in' => 'Phải lớn hơn 0',
                'note.max' => 'Không được vượt quá 255 ký tự',
                'expire_date.required' => 'Bắt buộc phải nhập',
                'expire_date.date' => 'Không hợp lệ',
                'expire_date.after' => 'Phải nhập ngày tương lai',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.max' => 'File không lớn hơn 13 MB',
                'attachments.*.mimes' => 'Chỉ nhận file .pdf, .png, .jpg, .docx, .doc, .xls, .xlsx, .jpeg',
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

        // if (!Auth::user()->isWarehouseAccountant($request->warehouse_id)) {
        //     $json->success = false;
        //     $json->message = "Không đủ quyền!";
        //     return Response::json($json);
        // }
        $parent = ProductPrepickRequest::where('id', $export_request->product_prepick_request_id)->firstOrFail();
        DB::beginTransaction();
        try {
            $export_request->status = $request->status;
            $export_request->note = $request->note;
            $export_request->expire_date = $request->expire_date;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'warehouse_prepick_requests');
                $results[] = $export_request->attachments;
                $export_request->attachments = join(', ', $results);
            }
            $export_request->save();

            if (!$export_request->validateProducts($request->products) && $export_request->status != 3) {
                DB::rollback();
                $json->success = false;
                $json->message = "Kho không đủ số lượng. Vui lòng cập nhật lại số liệu!";
                return Response::json($json);
            }

            $export_request->syncProducts($request->products);

            $json->success = true;
            if($export_request->status == 1) {
                $json->message = "Số liệu đã được cập nhật";
                $export_request->updateWarehouse();
                $parent->approve();
            }

            if ($export_request->status == 3) {
                $json->message = "Phiếu đã được lưu.";
                $parent->status = 5;
                $parent->save();
            }

            // if($export_request->status == 4) {
            //     $parent->status = 4;
            //     $parent->save();
            //     $url = route('warehousePrepickRequest.show', $export_request->id, false);
            //     NotificationHelper::sendNotifyWithPermission('Ban kiểm soát duyệt giữ hàng', $url, 'Bạn có 1 phiếu xuất giữ cần duyệt!');
            //     $json->message = "Phiếu đã được gửi duyệt!";
            // }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print($id) {
        $req = WarehousePrepickRequest::where('id', $id)->firstOrFail();
        if (!$req->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::DE_NGHI_XUAT_GIU)->firstOrFail();
        $template = fillReport($template->template, $req->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printList(Request $request) {
        $data = WarehousePrepickRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = WarehousePrepickRequest::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_XUAT_GIU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = WarehousePrepickRequest::searchByFilter($request)->get();
        $result['CHI_TIET'] = WarehousePrepickRequest::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu xuất giữ';
        $result['COLSPAN'] = 9;
        $result['WIDTH'] = 980;

        return (new ProductPrepickRequestExcel())
            ->forData($result)
            ->download('danh_sach_phieu_xuat_giu.xlsx');
    }

    public function approve (Request $request) {
        DB::beginTransaction();
        try {
            $object = WarehousePrepickRequest::query()->where('id', $request->id)->first();
            if (!$object->canApprove()) {
                return $this->responseErrors('Không có quyền!');
            }

            $rule = [
                'status' => 'required|in:1,3',
                'comment' => 'required_if:status,3'
            ];

            $validate = Validator::make(
                $request->all(),
                $rule
            );

            if ($validate->fails()) {
                return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
            }

            if (!$object->validateProducts($object->products) && $object->status == 1) {
                return $this->responseErrors('Kho không đủ số lượng. Vui lòng cập nhật lại số liệu!');
            }

            $object->status = $request->status;
            $object->save();
            if ($object->status == 1) {
                $object->updateWarehouse();
                $parent = $object->product_prepick_request;
                $parent->approve();
            }

            if ($object->status == 3) {
                $object->comment = $request->comment;
                $object->save();
                $parent = $object->product_prepick_request;
                $parent->status = 5;
                $parent->save();
            }

            DB::commit();
            return $this->responseSuccess('Thao tác thành công');
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors('Thất bại');
        }

    }

    public function delete ($id) {
        $object = WarehousePrepickRequest::query()->find($id);
        if (!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }

        DB::beginTransaction();
        try {
            $parent = $object->product_prepick_request;
            $parent->status = 2;
            $parent->save();

            WarehousePrepickRequestDetail::query()->where('parent_id', $id)->delete();
            $object->delete();
            DB::commit();
            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        } catch (Exception $e) {
            DB::rollback();
            throw new Exception($e->getMessage());
        }
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = WarehousePrepickRequest::findOrFail($id);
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
}
