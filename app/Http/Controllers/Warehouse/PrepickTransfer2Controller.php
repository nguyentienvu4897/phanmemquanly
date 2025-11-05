<?php

namespace App\Http\Controllers\Warehouse;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Model\Warehouse\PrepickTransfer2 as ThisModel;
use App\Model\Warehouse\PrepickTransfer2Detail;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\Warehouse;
use App\Employee;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Product;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use App\ExcelExports\PrepickTransfer2Excel;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use Yajra\DataTables\DataTables;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Helpers\CmcS3Helper;

class PrepickTransfer2Controller extends Controller
{
    use ResponseTrait;
    protected $view = 'warehouse.prepick_transfer2';
	protected $route = 'PrepickTransfer2';

    public function create(Request $request) {
        return view($this->view.'.create', compact([]));
    }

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
            ->editColumn('status', function ($object) {
               return getStatus($object->status, ThisModel::STATUSES);
            })
			->editColumn('code', function ($object) {
				return "<a href='".route($this->route.'.show', $object->id)."'>".$object->code."</a>";
			})
			->editColumn('to_employee', function ($object) {
				return $object->to_employee->info->department->code." - ".$object->to_employee->fullname;
			})
			->editColumn('to_customer', function ($object) {
				return $object->to_customer->code." - ".$object->to_customer->fullname;
			})
			->editColumn('created_by', function ($object) {
				return $object->employee_create->info->department->code." - ".$object->employee_create->fullname;
			})
			->editColumn('approver', function ($object) {
				return $object->approver ? $object->approver->info->department->code." - ".$object->approver->fullname : '';
			})
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canView()) {
                    $result = $result.' <a href="'.route($this->route.'.show', $object->id).'" class="dropdown-item" title="Xem chi tiết"><i class="fa fa-angle-right"></i> Xem chi tiết</a>';
                }
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route($this->route.'.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result.' <a href="'.route($this->route.'.delete', $object->id).'" class="dropdown-item" title="Xóa"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                $result = $result.' <a href="'.route($this->route.'.print', $object->id).'" class="dropdown-item" title="In" target="_blank"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'action', 'status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit($id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.edit', compact(['data', 'object']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $approver_comments = [];
        if ($data->manager_approver_id && $data->manager_approved_comment) {
            $approver_comments[] = [
                'approver' => $data->manager_approver->fullname,
                'approver_comment' => $data->manager_approved_comment
            ];
        }
        if ($data->board_of_manager_approver_id && $data->board_of_manager_approved_comment) {
            $approver_comments[] = [
                'approver' => $data->board_of_manager_approver->fullname,
                'approver_comment' => $data->board_of_manager_approved_comment
            ];
        }
        if ($data->approver_id && $data->approver_comment) {
            $approver_comments[] = [
                'approver' => $data->approver->fullname,
                'approver_comment' => $data->approver_comment
            ];
        }
        $data->approver_comments = $approver_comments;
        return view($this->view.'.show', compact(['data', 'object', 'approver_comments']));
    }

    public function store(Request $request) {
        $rule = [
            'to_employee_id' => 'required|exists:employees,id',
            'to_customer_id' => 'required|exists:customers,id',
            'expire_date' => 'required|date|after:today',
			'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
			'products.*.qty' => 'required|numeric|min:1',
            'products.*.from_prepick_detail_id' => 'required|distinct|exists:prepick_details,id',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];

        $messages = [
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.max' => 'File không lớn hơn 13 MB',
            'attachments.*.mimes' => 'Chỉ nhận file .pdf, .png, .jpg, .docx, .doc, .xls, .xlsx, .jpeg',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $messages
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

		$product_valid = $this->validateProducts($request);
		if (!$product_valid->success) {
			return errorResponse($product_valid->message);
		}

        DB::beginTransaction();
        try {
            $product = Product::find($request->product_id);

            $object = new ThisModel();
			$object->code = randomString(10);
            $object->to_employee_id = $request->to_employee_id;
            $object->to_customer_id = $request->to_customer_id;
            $object->expire_date = $request->expire_date;
            $object->note = $request->note;
            $object->status = ThisModel::CHO_TP_DUYET;
            $object->company_id = Auth::user()->info->company_id;
            $object->department_id = Auth::user()->info->department_id;
            $object->part_id = Auth::user()->info->part_id;
            $object->save();

			$object->generateCode();

			$object->syncProducts($request->products);

            // $object->send();
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'prepick_transfer2');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
                $object->save();
            }

            $json->success = true;
            $json->message = "Yêu cầu đã được gửi";

            $company_id = $object->to_employee->info->company_id;
            $department_id = $object->to_employee->info->department_id;
            $users = Employee::permission('Trưởng phòng duyệt hàng giữ')->get();
            $content = "Bạn có một yêu cầu điều chuyển hàng giữ cần duyệt: <b>".$object->code."</b>";
            $url = route("PrepickTransfer2.show", $object->id, false);
            if ($users) {
                foreach ($users as $user) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', $user->id)
                        ->where('company_id', $user->info->company_id)->pluck('department_id')->toArray();
                    if ($user->info->company_id == $company_id && in_array($department_id, $departments)) {
                        NotificationHelper::sendNotify($user, $url, $content);
                    }
                }
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $rule = [
            'to_employee_id' => 'required|exists:employees,id',
            'to_customer_id' => 'required|exists:customers,id',
            'expire_date' => 'required|date|after:today',
			'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
			'products.*.qty' => 'required|numeric|min:1',
            'products.*.from_prepick_detail_id' => 'required|distinct|exists:prepick_details,id',
            'attachments.*' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];

        $messages = [
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.max' => 'File không lớn hơn 13 MB',
            'attachments.*.mimes' => 'Chỉ nhận file .pdf, .png, .jpg, .docx, .doc, .xls, .xlsx, .jpeg',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $messages
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

		$product_valid = $this->validateProducts($request);
		if (!$product_valid->success) {
			return errorResponse($product_valid->message);
		}

        DB::beginTransaction();
        try {
            $product = Product::find($request->product_id);

            $object = ThisModel::findOrFail($id);
			$object->code = randomString(10);
            $object->to_employee_id = $request->to_employee_id;
            $object->to_customer_id = $request->to_customer_id;
            $object->expire_date = $request->expire_date;
            $object->note = $request->note;
            $object->status = ThisModel::CHO_TP_DUYET;
            $object->company_id = Auth::user()->info->company_id;
            $object->department_id = Auth::user()->info->department_id;
            $object->part_id = Auth::user()->info->part_id;
            $object->approver_id = null;
		    $object->approved_time = null;
            $object->save();

			$object->generateCode();

			$object->syncProducts($request->products);

            // $object->send();
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'prepick_transfer2');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
                $object->save();
            }

            $json->success = true;
            $json->message = "Yêu cầu đã được gửi";

            $company_id = $object->to_employee->info->company_id;
            $department_id = $object->to_employee->info->department_id;
            $users = Employee::permission('Trưởng phòng duyệt hàng giữ')->get();
            $content = "Bạn có một yêu cầu điều chuyển hàng giữ cần duyệt: <b>".$object->code."</b>";
            $url = route("PrepickTransfer2.show", $object->id, false);
            if ($users) {
                foreach ($users as $user) {
                    $departments = EmployeeManageDepartment::query()
                        ->where('employee_id', $user->id)
                        ->where('company_id', $user->info->company_id)->pluck('department_id')->toArray();
                    if ($user->info->company_id == $company_id && in_array($department_id, $departments)) {
                        NotificationHelper::sendNotify($user, $url, $content);
                    }
                }
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove() && !$object->canBKSApprove() && !$object->canTPApprove()) {
            return $this->responseErrors('Không đủ quyền');
        }
        if ($request->status == ThisModel::KHONG_DUYET) {
            $rule = [
                'approver_comment' => 'required',
            ];
        } else {
            $rule = [
                'expire_date' => 'required|date|after:today',
                'products' => 'required|array|min:1',
                'products.*.id' => 'required|exists:prepick_transfer2_details,id'
            ];
        }


        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'expire_date.required' => 'Bắt buộc phải nhập',
                'expire_date.date' => 'Không hợp lệ',
                'expire_date.after' => 'Phải nhập ngày tương lai',
            ]
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        if ($request->status != ThisModel::KHONG_DUYET) {
            $product_valid = $this->validateApproveProducts($request, $id);
            if (!$product_valid->success) {
                return $this->responseErrors($product_valid->message);
            }
        }

		DB::beginTransaction();
		try {
            $object->approve($request);
			DB::commit();
			return successResponse();
		} catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

    }

	public function validateProducts($request) {
		$json = new stdClass();
		foreach ($request->products as $p) {
			$prepick_details = PrepickDetail::from('prepick_details as psd')
				->where('psd.id', $p['from_prepick_detail_id'])
				->where('psd.product_id', $p['product_id'])
				->where('psd.employee_id', Auth::user()->id)
				->select(['psd.*'])
				->first();

			if (!$prepick_details || $prepick_details->qty < $p['qty']) {
				$json->success = false;
				$json->message = "Hàng ".Product::find($p['product_id'])->name." không hợp lệ!";
				return $json;
			}
		}
		$json->success = true;
		return $json;
	}

	public function validateApproveProducts($request, $id) {
		$json = new stdClass();
		foreach ($request->products as $p) {
			if (setDefault($p, 'approve', 'false') !== 'true') continue;
			$detail = PrepickTransfer2Detail::where('id', $p['id'])
				->where('parent_id', $id)
				->first();

            if(!Product::checkAvailablePrepick($detail->product_id, $detail->parent->created_by, $detail->prepickDetail->customer_id, $detail->qty)) {
                $json->success = false;
				$json->message = "Hàng ".$detail->product->name." Không đủ số lượng xuất do đã yêu cầu xuất hàng!";
                return $json;
            }
            // Check số lượng còn đủ để điều chuyển trên bản ghi này không?
			if (!$detail->prepickDetail || $detail->prepickDetail->qty < $detail->qty) {
				$json->success = false;
				$json->message = "Hàng ".$detail->product->name." Không đủ số lượng xuất do đã yêu cầu xuất hàng!";
				return $json;
			}
		}
		$json->success = true;
		return $json;
	}

    public function checkSwitchApprove (Request $request) {
        $products = $request->products;
        $switch = false;
        $total_amount = 0;
        if ($products) {
            foreach ($products as $product) {
                if ($product['contractable_id']) {
                    $ac = AccountDetail::query()->select([DB::raw('SUM(money_value_exchange) as has')])
                    ->where('contractable_id', $product['contractable_id'])->where('contractable_type', $product['contractable_type'])
                    ->where('account_id', 22)->whereIn('invoiceable_type', [BillIncome::class, BillAdjustDept::class, BillIncomeReport::class])
                    ->where('type', 2)
                    ->first();
                    $company = auth()->user()->info->company;
                    $prepick_contract_types = $company->prepick_contract_types ?? [];
                    $code = '';
                    if ($product['contractable_type'] == FirmContract::class) {
                        $contractable = FirmContract::find($product['contractable_id']);
                        if ($contractable->type == FirmContract::HOP_DONG) {
                            $code = 'ban_hang';
                        } else if ($contractable->type == FirmContract::HOP_DONG_DU_AN) {
                            $code = 'du_an';
                        } else if ($contractable->type == FirmContract::HOP_DONG_NGUYEN_TAC) {
                            $code = 'nguyen_tac';
                        }
                    } else if ($product['contractable_type'] == WrServiceContract::class) {
                        $contractable = WrServiceContract::find($product['contractable_id']);
                        $code = 'dich_vu';
                    }
                    $index = array_find_index($prepick_contract_types, function ($q) use ($code) {
                        return $q['code'] == $code;
                    });
                    $percent = 0;
                    if ($index > -1) {
                        $percent = $prepick_contract_types[$index]['percent'];
                    }
                    if (($ac->has / $contractable->total_after_vat * 100) < $percent) {
                        $switch = true;
                    }
                } else {
                    $pro = Product::find($product['product_id']);
                    $data = $pro->data;
                    $total_amount += $data['base_price'] * $pro['qty'];
                }
            }
            $prepick_other_value = auth()->user()->info->company->prepick_other_value;
            if ($total_amount > $prepick_other_value) {
                $switch = true;
            }
        }

        return $this->responseSuccess($switch);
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

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);

        if ($object->canEdit()) {
            PrepickTransfer2Detail::query()->where('parent_id', $object->id)->delete();
            $object->delete();
            $message = array(
                "message" => "Xóa phiếu thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
        }

        return redirect()->route($this->route.'.index')->with($message);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_DIEU_CHUYEN_HANG_GIU)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function printList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_DIEU_CHUYEN_HANG_GIU)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu điều chuyển hàng giữ';
        $result['COLSPAN'] = 9;
        $result['WIDTH'] = 1370;

        return (new PrepickTransfer2Excel())
            ->forData($result)
            ->download('danh_sach_phieu_dieu_chuyen_hang_giu.xlsx');
    }
}
