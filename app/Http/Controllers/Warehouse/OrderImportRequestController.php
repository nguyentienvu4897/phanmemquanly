<?php

namespace App\Http\Controllers\Warehouse;

use App\Helpers\CmcS3Helper;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;

use App\Model\Warehouse\OrderImportRequest as ThisModel;

use App\Model\Order\CustomsDeclaration;

use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;

use App\Model\Order\Invoice2;
use App\Model\Order\ProductArrivedNotify2;
use App\Model\Warehouse\CustomDeclaration;
use App\Model\Warehouse\ImportCost;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\OrderImportRequestProduct;
use App\Model\Warehouse\OrderImportRequestProductDetail;
use Google\Service\Dfareporting\Invoice;

class OrderImportRequestController extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.order_import_requests';

    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('orderImportRequest.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('product_arrived_notify', function ($object) {
                if ($object->product_arrived_notify) {
                    return '<a href="'.route('productArrivedNotify2.show', $object->product_arrived_notify->id).'">'.$object->product_arrived_notify->code.'</a>';
                }
                return '';
            })
            ->editColumn('invoice2', function ($object) {
                if ($object->invoice2) {
                    return '<a href="'.route('invoice2.show', $object->invoice2->id).'">'.$object->invoice2->code.'</a>';
                }
                return '';
            })
            ->editColumn('customs_declarations', function ($object) {
                $html = '';
                if ($object->customs_declarations) {
                    foreach ($object->customs_declarations as $item) {
                        $html .= '<a target="_blank" href="'.route('customDeclaration.showByNumber', $item->declaration_number).'">'.$item->declaration_number.'</a><br>';
                    }
                }
                return $html;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code.' - '.$object->employee_create->fullname;
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y H:i") : '';
            })
			->editColumn('received_time', function ($object) {
                return $object->received_time ? Carbon::parse($object->received_time)->format("d/m/Y H:i") : '';
            })
            ->editColumn('contract', function ($object) {
                return '<a href="'.route('buyContract2.show',$object->buy_contract2_id).'" >'.$object->buy_contract2_code.'</a>';
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->info->department->code.' - '.$object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                }
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('orderImportRequest.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                }
                if ($object->canDelete()) {
                    $result = $result.' <a href="'.route('orderImportRequest.delete', $object->id).'" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('orderImportRequest.show', $object->id).'" class="dropdown-item" title="Duyệt yêu cầu"><i class="fa fa-angle-right"></i> Duyệt yêu cầu</a>';
                }

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'contract', 'invoice2', 'product_arrived_notify', 'customs_declarations'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $invoice2 = Invoice2::findOrFail($request->invoice2_id);
        if (!$invoice2->canOrderImportRequest()) {
            return $this->responseErrors('Invoice không hợp lệ!');
        }

        $rule = [
            'status' => 'required|in:2,3',
            'sum_supplier_cost' => 'required|numeric|min:0',
            'sum_foreign_cost_with_tax' => 'required|numeric|min:0',
            'sum_foreign_cost_not_tax' => 'required|numeric|min:0',
            'sum_inland_cost' => 'required|numeric|min:0',
            'invoice2_id' => 'required|exists:invoice2,id',
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required_if:is_import_direct,0',
            'products' => 'required|array|min:1',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.product_id' => 'required|exists:products,id',
            'attachments.*' => 'required|file|max:20000|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
            'inland_costs' => 'nullable|array|min:0',
            'inland_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'inland_costs.*.supplier_id' => 'required|exists:customers,id',
            'inland_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'inland_costs.*.vat_percent' => 'required|numeric|min:0|max:100',
            'inland_costs.*.attachment' => 'required|file|max:8000|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',

            'foreign_costs_not_tax' => 'nullable|array|min:0',
            'foreign_costs_not_tax.*.supplier_id' => 'required|exists:customers,id',
            'foreign_costs_not_tax.*.cost_id' => 'required|exists:costs,id|distinct',
            'foreign_costs_not_tax.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'foreign_costs_not_tax.*.currency_id' => 'required',
            'foreign_costs_not_tax.*.exchange_rate' => 'required|numeric|min:0',
            'foreign_costs_not_tax.*.vat_percent' => 'required|numeric|min:0',
            'foreign_costs_not_tax.*.vat_cost' => 'required|numeric|min:0',
            'foreign_costs_not_tax.*.value' => 'required|numeric|min:0|max:999999999999',

            'customs_declarations' => 'nullable|array|min:0',
            'customs_declarations.*.declaration_number' => 'required',
        ];

        if ($invoice2->need_custom_declaration) {
            $rule['declaration_date'] = 'required|date';
            $rule['exchange_rate'] = 'required|numeric|min:0|not_in:0';
        }

        if (!$invoice2->attachments) {
            $rule['attachments'] = 'required|array|min:1';
        }

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }

        if (!$this->validateDeclarations($request->customs_declarations)) {
            return $this->responseErrors('Có số tờ khai bị trùng!');
        }



        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->invoice2_id = $request->invoice2_id;
            $object->is_import_direct = $request->is_import_direct;
            $object->exchange_rate = $request->exchange_rate;
            $object->status = $request->status;
            $object->declaration_date = $request->declaration_date;
            $object->note = $request->note;
            $object->currency_id = $request->currency_id;
            $object->warehouse_id = !$request->is_import_direct ? $request->warehouse_id : null;
            $object->invoice2_date = $invoice2->invoice_date;
            $object->invoice2_code = $invoice2->code;

            $object->buy_contract2_code = $invoice2->buy_contract2_code;
            $object->buy_contract2_id = $invoice2->buy_contract2_id;
            $object->sum_supplier_cost = $request->sum_supplier_cost;
            $object->sum_foreign_cost_with_tax = $request->sum_foreign_cost_with_tax;
            $object->sum_foreign_cost_not_tax = $request->sum_foreign_cost_not_tax;
            $object->sum_inland_cost = $request->sum_inland_cost;

            $results = [];
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'order_import_requests');
            }
            $results[] = $invoice2->attachments;
            $object->attachments = join(', ', $results);

            $object->save();

            $object->generateCode();

            $object->syncDeclarations($request->customs_declarations);

            $details = $object->syncDetails($request->products);
            if (!$details->result) {
                return $this->responseErrors($details->reason);
            }

            $object->syncForeignCosts($request->foreign_costs);
            $object->syncForeignCostsNotTax($request->foreign_costs_not_tax);
            $object->syncInlandCosts($request->inland_costs);
            $invoice2->status = Invoice2::DA_YEU_CAU_NHAP_HANG;
            $invoice2->save();
            $customs_declarations = [];
            foreach ($object->customs_declarations as $item) {
                $customs_declarations[] = $item->declaration_number;
            }
            CustomDeclaration::query()->whereIn('numbers', $customs_declarations)->update([
                'status' => CustomDeclaration::DANG_TONG_HOP
            ]);

            if ($object->status == 2) {
                $message = "Yêu cầu của bạn đã được gửi";
                $object->send();
            }

            if ($object->status == 3) {
                $message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền sửa yêu cầu này');
        }
        $rule = [
            'status' => 'required|in:2,3',
            'sum_supplier_cost' => 'required|numeric|min:0',
            'sum_foreign_cost_with_tax' => 'required|numeric|min:0',
            'sum_foreign_cost_not_tax' => 'required|numeric|min:0',
            'sum_inland_cost' => 'required|numeric|min:0',
            'invoice2_id' => 'required|exists:invoice2,id',
            'note' => 'nullable|max:255',
            'warehouse_id' => 'required_if:is_import_direct,0',
            'products' => 'required|array|min:1',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.product_id' => 'required|exists:products,id',
            'attachments.*' => 'required|file|max:20000|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
            'inland_costs' => 'nullable|array|min:0',
            'inland_costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'inland_costs.*.supplier_id' => 'required|exists:customers,id',
            'inland_costs.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'inland_costs.*.vat_percent' => 'required|numeric|min:0|max:100',
            // 'inland_costs.*.attachment' => 'nullable|file|max:8000|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',

            'foreign_costs_not_tax' => 'nullable|array|min:0',
            'foreign_costs_not_tax.*.supplier_id' => 'required|exists:customers,id',
            'foreign_costs_not_tax.*.cost_id' => 'required|exists:costs,id|distinct',
            'foreign_costs_not_tax.*.value_before_vat' => 'required|numeric|min:0|max:999999999999',
            'foreign_costs_not_tax.*.currency_id' => 'required',
            'foreign_costs_not_tax.*.exchange_rate' => 'required|numeric|min:0',
            'foreign_costs_not_tax.*.vat_percent' => 'required|numeric|min:0',
            'foreign_costs_not_tax.*.vat_cost' => 'required|numeric|min:0',
            'foreign_costs_not_tax.*.value' => 'required|numeric|min:0|max:999999999999',
            // 'foreign_costs_not_tax.*.attachment' => 'nullable|file|max:8000|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',

            'customs_declarations' => 'nullable|array|min:0',
            'customs_declarations.*.declaration_number' => 'required',
        ];
        $invoice2 = Invoice2::query()->find($request->invoice2_id);

        if ($invoice2->need_custom_declaration) {
            $rule['declaration_date'] = 'required|date';
            $rule['exchange_rate'] = 'required|numeric|min:0|not_in:0';
        }

        if (!$object->attachments) {
            $rule['attachments'] = 'required|array|min:1';
        }

        if (isset($request->inland_costs)) {
            foreach ($request->inland_costs as $key => $inland_cost) {
                if (!($inland_cost['attachment'] ?? '')) {
                    $rule['inland_costs.'.$key.'.attachment'] = 'required|file|max:8000|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg';
                }
            }
        }

        if (isset($request->foreign_costs_not_tax)) {
            foreach ($request->foreign_costs_not_tax as $key => $foreign_cost) {
                if (!($foreign_cost['attachment'] ?? '')) {
                    $rule['foreign_costs_not_tax.'.$key.'.attachment'] = 'required|file|max:8000|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg';
                }
            }
        }


        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }

        if (!$this->validateDeclarations($request->customs_declarations)) {
            return $this->responseErrors('Có số tờ khai bị trùng!');
        }

        DB::beginTransaction();
        try {
            $object->exchange_rate = $request->exchange_rate;
            $object->status = $request->status;
            $object->declaration_date = $request->declaration_date;
            $object->note = $request->note;

            $object->currency_id = $request->currency_id;
            $object->is_import_direct = $request->is_import_direct;
            $object->warehouse_id = !$request->is_import_direct ? $request->warehouse_id : null;
            $object->invoice2_id = $request->invoice2_id;

            $object->invoice2_date = $invoice2->invoice_date;
            $object->invoice2_code = $invoice2->code;
            $object->buy_contract2_code = $invoice2->buy_contract2_code;
            $object->buy_contract2_id = $invoice2->buy_contract2_id;
            $object->sum_supplier_cost = $request->sum_supplier_cost;
            $object->sum_foreign_cost_with_tax = $request->sum_foreign_cost_with_tax;
            $object->sum_foreign_cost_not_tax = $request->sum_foreign_cost_not_tax;
            $object->sum_inland_cost = $request->sum_inland_cost;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'order_import_requests');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->syncDeclarations($request->customs_declarations);

            $details = $object->syncDetails($request->products);
            if (!$details->result) {
                return $this->responseErrors($details->reason);
            }

            $object->syncForeignCosts($request->foreign_costs);
            $object->syncForeignCostsNotTax($request->foreign_costs_not_tax);
            $object->syncInlandCosts($request->inland_costs);

            if($object->status == 2) {
                $message = "Yêu cầu của bạn đã được gửi";
                $object->send();
            }

            if($object->status == 3) {
                $message = "Yêu cầu của bạn đã được lưu. Bạn cần gửi để yêu cầu được xử lý";
            }

            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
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

    public function cancel($id)
    {
        $object = ThisModel::findOrFail($id);

        if ($object->canCancel()) {
            $object->status = 6;
            $object->save();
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

    public function reject(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không đủ quyền!');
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
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->approver_id = Auth::user()->id;
            $object->comment = $request->comment;
            $object->status = 3;
            $object->save();

            $url = route("orderImportRequest.show", $object->id, false);
            $content = Auth::user()->fullname.' không duyệt tổng hợp chi phí nhập khẩu: <b>'.$object->code.'</b>';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không đủ quyền!');
        }

        $rule = [
            'account_cost_id' => 'required|exists:accounts,id'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->account_cost_id = $request->account_cost_id;
            $object->approver_id = Auth::user()->id;
            $object->approved_time = Carbon::now();
            $object->comment = $request->comment;
            $object->status = 1;
            $object->save();

            $customs_declarations = [];
            foreach ($object->customs_declarations as $item) {
                $customs_declarations[] = $item->declaration_number;
            }
            CustomDeclaration::query()->whereIn('numbers', $customs_declarations)->where('status', '!=', 1)->update([
                'status' => CustomDeclaration::DA_TONG_HOP
            ]);

            $product_arrived_notify2 = ProductArrivedNotify2::query()->where('invoice2_id', $object->invoice2_id)->first();
            if ($product_arrived_notify2) {
                $product_arrived_notify2->status = 1;
                $product_arrived_notify2->save();
            }

            $object->approve();

            $object->saveAccounting();

            DB::commit();
            return $this->responseSuccess('Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function validateDeclarations($declarations) {
        $all = [];
        if (isset($declarations)) {
            foreach($declarations as $d) {
                if (in_array($d['declaration_number'], $all)) return false;
                array_push($all, $d['declaration_number']);
                $exist = CustomsDeclaration::where('declaration_number', $d['declaration_number']);
                if (isset($d['id'])) $exist = $exist->where('id', '!=', $d['id']);
                $exist = $exist->first();
                if ($exist) return false;
            }
        }
        return true;
    }

    public function delete ($id)
    {
        $object = ThisModel::find($id);
        if (!$object->canDelete()) {
            $message = array(
				"message" => "Không có quyền!",
				"alert-type" => "warning"
			);
            return redirect()->back()->with($message);
        }
        ImportCost::query()->where('order_import_request_id', $id)->delete();
        OrderImportRequestProductDetail::query()->where('order_import_request_id', $id)->delete();
        OrderImportRequestProduct::query()->where('parent_id', $id)->delete();
        if (!$object->product_arrived_notify2_id) {
            $invoice2 = $object->invoice2;
            $invoice2->status = Invoice2::DA_LAP_TO_KHAI;
            $invoice2->save();

            $customs_declarations = [];
            foreach ($object->customs_declarations as $item) {
                $customs_declarations[] = $item->declaration_number;
            }
            CustomDeclaration::query()->whereIn('numbers', $customs_declarations)->update([
                'status' => CustomDeclaration::DA_DUYET
            ]);
        }
        CustomsDeclaration::query()->where('order_import_request_id', $id)->delete();

        $object->delete();


        $message = array(
            "message" => "Thao tác thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);

    }


}
