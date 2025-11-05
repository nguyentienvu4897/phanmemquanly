<?php

namespace App\Http\Controllers\Order;

use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\ReportTemplate;

use Illuminate\Http\Request;
use Auth;
use App\Product;
use Illuminate\Support\Facades\Validator;
use DB;
use \Carbon\Carbon;

use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirm as ThisModel;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirm;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProduct;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductCost;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductItem;
use App\Model\Order\FirmWarrantyRequests\FirmWarrantyRequest;
use App\Model\Order\FirmWarrantys\FirmWarranty;
use App\Model\Product\Manufacture;
use App\Model\Product\ManufactureConfigEmployee;
use Illuminate\Pagination\LengthAwarePaginator;
use Yajra\DataTables\DataTables;

class FirmWarrantyConfirmController extends Controller
{
    use ResponseTrait;

    protected $view = 'orders.firm_warranty_confirms';

    public function index(Request $request) {
        $type = $request->get('type', 'index');
        return view($this->view.'.index', compact('type'));
    }

    public function searchData(Request $request) {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="'.route('firmWarrantyConfirm.show', $object->id).'">'.$object->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                if (!$object->approver) return '';
                return "<div class='product-name text-info'>".$object->approver->fullname."</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>".($object->approver->email ?? '').
                        "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>".($object->approver->info->telephone ?? '')
                    ."</div></div>";
            })
            ->editColumn('brand', function ($object) {
                return $object->brand->name;
            })
            ->editColumn('approved_time', function ($object) {
                if (!$object->approved_time) return '';
                return Carbon::parse($object->approved_time)->format("d/m/Y H:i");
            })
            ->editColumn('received_time', function ($object) {
                if (!$object->received_time) return '';
                return Carbon::parse($object->received_time)->format("d/m/Y H:i");
            })
            ->editColumn('department_name', function ($object) {
                return $object->department_id ? $object->department->name : '';
            })
            ->editColumn('manufacture_name', function ($object) {
                return $object->manufacture_id ? $object->manufacture->name : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->addColumn('department', function ($object) {
                return $object->employee_create->info->department->name;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="'.route('firmWarrantyConfirm.print', $object->id).'" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In</a>';
                $result = $result. ' <a href="'.route('firmWarrantyConfirm.export', $object->id).'" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'.route('firmWarrantyConfirm.edit', $object->id).'"  class="dropdown-item" title="Sửa yêu cầu"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result. ' <a href="' . route('firmWarrantyConfirm.delete', $object->id) . '" title="Xóa yêu cầu" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }

                if ($object->canApprove()) {
                    $result = $result. ' <a href="'.route('firmWarrantyConfirm.show', $object->id).'"  class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })

            ->rawColumns(['code', 'status', 'action', 'approver'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        return view($this->view.'.create');
    }



    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(Request $request) {
        $rule = [
            'status' => 'required|numeric',
            'approver_request_id' => 'required|exists:employees,id',
            'brand_id' => 'required|exists:brands,id',
            'manufacture_id' => 'required',
            'supplier_id' => 'required',
            'firm_warranty_id' => 'required|exists:firm_warranties,id',
            'note' => 'nullable|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.content' => 'required',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.customer_id' => 'required_if:products.*.in_stock,0',
            'products.*.contractable_id' => 'required_unless:products.*.customer_id,null',
            'products.*.currency_id' => 'required_unless:products.*.english_name,null',
            'products.*.items' => 'nullable|array',
            'products.*.items.*.product_id' => 'required|exists:products,id',
            'products.*.items.*.qty' => 'required|numeric|min:1',
            'products.*.items.*.price' => 'required|numeric|gt:0',
            'products.*.costs' => 'nullable|array',
            'products.*.costs.*.amount' => 'required|numeric',
            'products.*.costs.*.amount_confirm' => 'required|numeric',
            'products.*.costs.*.amount_foreign' => 'required_unless:products.*.english_name,null|numeric',
            'products.*.costs.*.amount_foreign_confirm' => 'required_unless:products.*.english_name,null|numeric',
            'products.*.costs.*.cost_name' => 'required',
            'products.*.costs.*.english_name' => 'required_unless:products.*.english_name,null',
            'products.*.costs.*.note' => 'required'
        ];

        $translate = [
            'products.*.items.*.price.gt' => 'Phải lớn hơn 0.',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }
        $isset_products = [];
        foreach ($request->products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $key = $p['product_id'].'-'.$p['serial'];
            if (in_array($key, $isset_products)) {
                return $this->responseErrors("Hàng ".$product->name." có serial trùng nhau!");
            } else {
                array_push($isset_products, $key);
            }
            if ($product->brand_id != $request->brand_id) {
                return $this->responseErrors("Hàng ".$product->name." có thương hiệu không khớp!");
            }
        }

        DB::beginTransaction();

        try {
            $object = new ThisModel();
            $object->approver_request_id = $request->approver_request_id;
            $object->brand_id = $request->brand_id;
            $object->manufacture_id = $request->manufacture_id;
            $object->supplier_id = $request->supplier_id;
            $object->firm_warranty_id = $request->firm_warranty_id;
            $firm_warranty = FirmWarranty::find($request->firm_warranty_id);
            $object->firm_warranty_code = $firm_warranty->code;
            $object->firm_warranty_request_id = $firm_warranty->firm_warranty_request_id;
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->note = $request->note;
            $object->save();
            $object->manufacture_name = $object->manufacture->name;
            $object->brand_name = $object->brand->name;
            $object->supplier_name = $object->supplier->fullname;
            $object->supplier_code = $object->supplier->code;
            $object->save();

            $object->generateCode();

            $object->syncProducts($request->products);
            $employee_create = $object->employee_create->info->fullname;

            if ($object->status == FirmWarrantyConfirm::DANG_TAO) {
                $firm_warranty->status = FirmWarranty::DANG_XAC_NHAN_BH;
            }

            if ($object->status == FirmWarrantyConfirm::CHO_DUYET) {
                $firm_warranty->approved_time = Carbon::now();
                $firm_warranty->status = FirmWarranty::XAC_NHAN_BH;

                $firm_warranty_request = $firm_warranty->firm_warranty_request;
                $firm_warranty_request->status = FirmWarrantyRequest::DA_XAC_NHAN_BH;
                $firm_warranty_request->save();

                $content = "Phiếu xác nhận bảo hành cần duyệt từ " . $employee_create;
                $url = route("firmWarrantyConfirm.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu xác nhận bảo hành', $url, $content);
            }
            $firm_warranty->save();

            DB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo yêu cầu thất bại');
        }
    }

    public function edit(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object']));
    }

    public function update(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric',
            'approver_request_id' => 'required|exists:employees,id',
            'brand_id' => 'required|exists:brands,id',
            'manufacture_id' => 'required',
            'supplier_id' => 'required',
            'firm_warranty_id' => 'required|exists:firm_warranties,id',
            'note' => 'nullable|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.content' => 'required',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.customer_id' => 'required_if:products.*.in_stock,0',
            'products.*.contractable_id' => 'required_unless:products.*.customer_id,null',
            'products.*.currency_id' => 'required_unless:products.*.english_name,null',
            'products.*.items' => 'nullable|array',
            'products.*.items.*.product_id' => 'required|exists:products,id',
            'products.*.items.*.qty' => 'required|numeric|min:1',
            'products.*.items.*.price' => 'required|numeric|gt:0',
            'products.*.costs' => 'nullable|array',
            'products.*.costs.*.amount' => 'required|numeric',
            'products.*.costs.*.amount_confirm' => 'required|numeric',
            'products.*.costs.*.amount_foreign' => 'required_unless:products.*.english_name,null|numeric',
            'products.*.costs.*.amount_foreign_confirm' => 'required_unless:products.*.english_name,null|numeric',
            'products.*.costs.*.cost_name' => 'required',
            'products.*.costs.*.english_name' => 'required_unless:products.*.english_name,null',
            'products.*.costs.*.note' => 'required'
        ];

        $translate = [
            'products.*.items.*.price.gt' => 'Phải lớn hơn 0.',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo yêu cầu thất bại!', $validate->errors());
        }
        $isset_products = [];
        foreach ($request->products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $key = $p['product_id'].'-'.$p['serial'];
            if (in_array($key, $isset_products)) {
                return $this->responseErrors("Hàng ".$product->name." có serial trùng nhau!");
            } else {
                array_push($isset_products, $key);
            }
            if ($product->brand_id != $request->brand_id) {
                return $this->responseErrors("Hàng ".$product->name." có thương hiệu không khớp!");
            }
        }

        DB::beginTransaction();

        try {
            $object->approver_request_id = $request->approver_request_id;
            $object->brand_id = $request->brand_id;
            $object->manufacture_id = $request->manufacture_id;
            $object->supplier_id = $request->supplier_id;
            $object->firm_warranty_id = $request->firm_warranty_id;
            $firm_warranty = FirmWarranty::find($request->firm_warranty_id);
            $object->firm_warranty_code = $firm_warranty->code;
            $object->firm_warranty_request_id = $firm_warranty->firm_warranty_request_id;
            $object->status = $request->status;
            $object->note = $request->note;
            $object->save();
            $object->manufacture_name = $object->manufacture->name;
            $object->brand_name = $object->brand->name;
            $object->supplier_name = $object->supplier->fullname;
            $object->supplier_code = $object->supplier->code;
            $object->save();
            $object->syncProducts($request->products);
            $employee_create = $object->employee_create->info->fullname;

            if ($object->status == FirmWarrantyConfirm::DANG_TAO) {
                $firm_warranty->status = FirmWarranty::DANG_XAC_NHAN_BH;
            }

            if ($object->status == FirmWarrantyConfirm::CHO_DUYET) {
                $firm_warranty->approved_time = Carbon::now();
                $firm_warranty->status = FirmWarranty::XAC_NHAN_BH;

                $firm_warranty_request = $firm_warranty->firm_warranty_request;
                $firm_warranty_request->status = FirmWarrantyRequest::DA_XAC_NHAN_BH;
                $firm_warranty_request->save();

                $content = "Phiếu xác nhận bảo hành cần duyệt từ " . $employee_create;
                $url = route("firmWarrantyConfirm.show", $object->id, false);
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu xác nhận bảo hành', $url, $content);
            }
            $firm_warranty->save();

            DB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Tạo yêu cầu thất bại');
        }
    }

    public function approve(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        DB::beginTransaction();
        try {
            $object->status = FirmWarrantyConfirm::DUYET;
            $object->approver_id = auth()->user()->id;
            $object->approved_time = Carbon::now();
            $object->save();

            $firm_warranty = $object->firm_warranty;
            $firm_warranty->status = FirmWarranty::XAC_NHAN_BH;
            $firm_warranty->save();

            $url = route("firmWarrantyConfirm.show", $object->id, false);
            $content =  Auth::user()->fullname." đã duyệt phiếu xác nhận bảo hành: <b>$object->code</b>";
            NotificationHelper::sendNotify($object->created_by, $url, $content, Auth::user()->id);
            DB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function reject(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canReject()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        DB::beginTransaction();
        try {
            $object->status = FirmWarrantyConfirm::DA_XU_LY;
            $object->save();

            foreach ($object->items as $item) {
                if ($item->status == 0) {
                    $item->status == FirmWarrantyConfirmProductItem::TU_CHOI_BAO_HANH;
                    $item->save();
                }
            }

            foreach ($object->costs as $cost) {
                if ($cost->status == 0) {
                    $cost->status == FirmWarrantyConfirmProductCost::TU_CHOI_BAO_HANH;
                    $cost->save();
                }
            }

            DB::commit();
            return $this->responseSuccess('', 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function rejectItem($id) {
        $item = FirmWarrantyConfirmProductItem::findOrFail($id);

        $object = FirmWarrantyConfirm::findOrFail($item->firm_warranty_confirm_id);
        if (!$object->canRejectItem()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        DB::beginTransaction();
        try {
            $item->status = FirmWarrantyConfirmProductItem::TU_CHOI_BAO_HANH;
            $item->save();

            if ($object->handle_complete) {
                $object->status = FirmWarrantyConfirm::DA_XU_LY;
                $object->save();
            }

            DB::commit();
            return $this->responseSuccess($item, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function rejectCost($id) {
        $cost = FirmWarrantyConfirmProductCost::findOrFail($id);

        $object = FirmWarrantyConfirm::findOrFail($cost->firm_warranty_confirm_id);
        if (!$object->canRejectItem()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        DB::beginTransaction();
        try {
            $cost->status = FirmWarrantyConfirmProductCost::TU_CHOI_BAO_HANH;
            $cost->save();

            if ($object->handle_complete) {
                $object->status = FirmWarrantyConfirm::DA_XU_LY;
                $object->save();
            }

            DB::commit();
            return $this->responseSuccess($cost, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function delete($id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canDelete()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        FirmWarrantyConfirmProduct::where('firm_warranty_confirm_id', $object->id)->delete();
        FirmWarrantyConfirmProductItem::where('firm_warranty_request_id', $object->id)->delete();
        FirmWarrantyConfirmProductCost::where('firm_warranty_request_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('firmWarrantyConfirm.index')->with($message);
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');

        $printService = new firmWarrantyRequestPrintService();

        $data = $printService->getDataPrint($object);

        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_YEU_CAU_DAT_HANG)->firstOrFail();

        $template = fillReport($template->template, $data);

        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function export(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $printService = new firmWarrantyRequestPrintService();
        $data = $printService->getDataPrint($object, 'excel');

        return (new firmWarrantyRequestExcel())
            ->forData($data)
            ->download('phieu_yeu_cau_dat_hang.xlsx');
    }

    public function getDataForContract(Request $request) {
        $data = ThisModel::getDataForContract($request)->get();

        foreach ($data as $item) {
            $product_data = $item->product->data;
            $item->model_name = $product_data['model_name'];
            $item->english_name = $product_data['english_name'];
            $item->unit_id = $product_data['base_unit']['id'];
            $item->unit_name = $product_data['base_unit']['name'];
            $item->units = $product_data['units'];
            $item->qty = $item->available_qty;
            $item->manufacture_id = $item->product->manufacture_id;
        }

        if ($request->type_get_all == 'false') {
            $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        } else {
            $paginate = $data;
        }

        return $this->responseSuccess($paginate);
    }
    /**
     *
     */
    public function summaryReturnWarranty () {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem tình trạng trả hàng bảo hành - tổng công ty'),
            'is_company' => auth()->user()->can('Xem tình trạng trả hàng bảo hành - công ty'),
        ];
        if (!$permissions['is_all_company'] && !$permissions['is_company']) {
            return view('not_found');
        }
        return view($this->view.'.summary_return_warranty', compact('permissions'));
    }
    /**
     *
     */
    public function summaryReturnWarrantySearchData (Request $request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem tình trạng trả hàng bảo hành - tổng công ty'),
            'is_company' => auth()->user()->can('Xem tình trạng trả hàng bảo hành - công ty'),
        ];

        $data = ThisModel::getDataForContract($request, $permissions)->get();
        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        return $this->responseSuccess($paginate);
    }
    /**
     *
     */
    public function getDataAdditionAccountingRequest ($id) {
        $object = ThisModel::find($id);
        $total = 0;
        foreach ($object->costs as $cost) {
            $total = $cost->amount_confirm;
        }
        $object->total_amount_confirm = $total;

        return $this->responseSuccess($object);
    }



}
