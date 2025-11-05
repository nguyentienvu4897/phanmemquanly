<?php

namespace App\Http\Controllers\Warehouse;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Common\Notification;
use Yajra\DataTables\DataTables;
use App\Model\Warehouse\ProductImportDirectTransfer as ThisModel;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Product;
use App\Helpers\NotificationHelper;

class ProductImportDirectTransferController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.product_import_direct_transfer_requests';

    public function index(Request $request) {
        $type = $request->get('type', 'index');

        return view($this->view.'.index', compact(['type']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
		$objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('productImportDirectTransfers.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('receiver', function ($object) {
                if ($object->receiver_id){
                    return $object->receiver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('productImportDirectTransfers.edit', $object->id).'" class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa yêu cầu</a>';
                    $result = $result.' <a href="'.route('productImportDirectTransfers.delete', $object->id).'" class="dropdown-item delete" title="Xóa yêu cầu"><i class="fa fa-angle-right"></i> Xóa yêu cầu</a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('productImportDirectTransfers.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                $result = $result.' <a href="'.route('productImportDirectTransfers.print', $object->id).'" class="dropdown-item" title="In "><i class="fa fa-angle-right"></i> In </a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
	}

    public function create(Request $request) {
        $employee_create = auth()->user()->id;
        return view($this->view.'.create', compact(['employee_create']));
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
        $data = ThisModel::getDataForEdit($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'receiver_id' => 'required|numeric',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.qty' => 'required|numeric|min:1',
            'note' => 'nullable|max:255',
        ];

        $translate =
            [
                'products.required' => 'Bắt buộc phải nhập',
                'products.min' => 'Bắt buộc phải nhập',
                'products.*.product_id.required' => 'Bắt buộc phải nhập',
                'products.*.unit_id.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được nhập quá 255 ký tự',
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

        $product_valid = $this->validateProducts($request->products, auth()->user());
		if (!$product_valid->success) {
			return $this->responseErrors($product_valid->message);
		}

        DB::beginTransaction();
        try {
            $object = new ThisModel();
            $object->code = randomString(20);
            $object->receiver_id = $request->receiver_id;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->company_id = auth()->user()->info->company_id ?? null;
            $object->department_id = auth()->user()->info->department_id ?? null;
            $object->part_id = auth()->user()->info->part_id ?? null;

            $object->save();

            $object->generateCode();

            $object->syncProducts($request->products);

            $json->success = true;
            $json->message = "Lưu phiếu thành công";
            $current_user = auth()->user();
            if($object->status == ThisModel::CHO_DUYET) {
                $url = route("productImportDirectTransfers.show", $object->id, false);
                $content = "Bạn có 1 phiếu điều chuyển hàng nhập thẳng cần duyệt từ ".$current_user->fullname ;
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa yêu cầu này";
            return Response::json($json);
        };
        $rule = [
            'receiver_id' => 'required|numeric',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.qty' => 'required|numeric|min:1',
            'note' => 'nullable|max:255',
        ];

        $translate =
            [
                'products.required' => 'Bắt buộc phải nhập',
                'products.min' => 'Bắt buộc phải nhập',
                'products.*.product_id.required' => 'Bắt buộc phải nhập',
                'products.*.unit_id.required' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được nhập quá 255 ký tự',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa yêu cầu thất bại!";
            return Response::json($json);
        }

        $product_valid = $this->validateProducts($request->products, $object->employee_create);
		if (!$product_valid->success) {
			return $this->responseErrors($product_valid->message);
		}

        DB::beginTransaction();
        try {
            $object->receiver_id = $request->receiver_id;
            $object->status = $request->status;
            $object->note = $request->note;

            $object->save();

            $object->syncProducts($request->products);

            $json->success = true;
            $json->message = "Lưu phiếu thành công";
            $current_user = auth()->user();
            if($object->status == ThisModel::CHO_DUYET) {
                $url = route("productImportDirectTransfers.show", $object->id, false);
                $content = "Bạn có 1 phiếu điều chuyển hàng nhập thẳng cần duyệt từ ".$current_user->fullname ;
                NotificationHelper::sendNotifyWithPermission('Kế toán kho', $url, $content);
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

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền');
        }

        $rule = [
            'status' => 'required|in:3,4'
        ];
        if ($request->status == ThisModel::KHONG_DUYET) {
            $rule = array_merge($rule, [
                'approver_comment' => 'required',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
        );
        $json = new stdClass();
        if ($validate->fails()) {
			$json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        if ($request->status != ThisModel::KHONG_DUYET) {
            $product_valid = $this->validateProducts($object->products, $object->employee_create);
            if (!$product_valid->success) {
                return $this->responseErrors($product_valid->message);
            }
        }

        DB::beginTransaction();
        try {
            if ($request->status == ThisModel::DA_DUYET) $object->approve($request->approver_comment);
			else if ($request->status == ThisModel::KHONG_DUYET) $object->reject($request->approver_comment);

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canEdit()) {
            $json->success = false;
            $json->mesage = "Bạn không có quyền sửa yêu cầu này";
            return Response::json($json);
        };
        $object->delete();
        $message = array(
            "message" => "Xóa phiếu thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function getEmployeeProductImportDirect(Request $request){
        $product_import_direct_detail = ProductImportDirectDetail::query()->from('product_import_direct_details as pid')
                ->with(['employee.info'])
                ->select(['pid.product_id', 'pid.employee_id', 'pid.created_at', 'pid.company_id', 'pid.department_id', 'pid.part_id',
                DB::raw('SUM(pid.qty) as qty'),
                ])
                ->where('company_id', auth()->user()->info->company_id)
                ->where('employee_id', auth()->user()->id)
                ->groupBy(['pid.product_id', 'pid.employee_id', 'pid.company_id', 'pid.department_id', 'pid.part_id'])
                ->having('qty', '>', 0);
        $products = Product::query()->from('products as p')
                ->select(['p.id as id', 'p.id as product_id', 'p.code as product_code', 'p.name as product_name', 'product_import_direct_detail.qty as product_qty', 'product_import_direct_detail.employee_id as employee_id'])
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
                ->with([
                    'units' => withUnits(),
                ])
                ->groupBy(['p.id', 'p.code', 'product_import_direct_detail.employee_id'])
                ->JoinSub($product_import_direct_detail, 'product_import_direct_detail', function ($join) {
                    $join->on('product_import_direct_detail.product_id', '=', 'p.id');
                })->get();
        if ($request->type == 'datatable') {
            return DataTables::of($products)
                    ->editColumn('name', function ($product) {
                        return '<a href="javascript:void(0)" data-original-title="" title="">'.$product['product_name'].'</a>';
                    })
                    ->editColumn('unit_name', function ($product) {
                        return $product['units'] ? $product['units'][0]['name'] : '';
                    })
                    ->editColumn('qty', function ($product) {
                        return formatCurrency($product['product_qty']);
                    })
                    ->addIndexColumn()
                    ->rawColumns(['name'])
                    ->make(true);
        } elseif ($request->type == 'response') {
            foreach ($products as $product) {
                if ($product['product_id'] == $request->product_id){
                    return $this->responseSuccess(['data' => $product]);
                }
            }
        }
    }

    public function validateProducts($products, $employee_create) {
		$json = new stdClass();
        if ($products) {
            foreach($products as $p) {
                $product_import_direct_detail = ProductImportDirectDetail::query()->from('product_import_direct_details as pid')
                ->select(['pid.product_id', 'pid.employee_id', 'pid.created_at', 'pid.company_id', 'pid.department_id', 'pid.part_id',
                DB::raw('SUM(pid.qty) as qty'),
                ])
                ->where('company_id', $employee_create->info->company_id)
                ->where('employee_id', $employee_create->id)
                ->where('product_id', $p['product_id'])
                ->groupBy(['pid.product_id', 'pid.employee_id', 'pid.company_id', 'pid.department_id', 'pid.part_id'])
                ->having('qty', '>', 0)->get()->first();
                if (($product_import_direct_detail && $product_import_direct_detail->qty < $p['changed_qty']) || !$product_import_direct_detail) {
                    $json->success = false;
                    $json->message = 'Hàng "'.$p['product_name'].'" không đủ số lượng';
                    return $json;
                }
            }
        }

		$json->success = true;
		return $json;
	}
}
