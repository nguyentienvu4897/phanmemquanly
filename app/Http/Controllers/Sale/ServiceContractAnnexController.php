<?php

namespace App\Http\Controllers\Sale;

use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractCost;
use App\Model\Sale\ServiceContractItem;
use App\Model\Sale\ServiceContractItemProduct;
use App\Services\Sale\PrintContractAnnexService;
use Illuminate\Http\Request;
use Response;
use App\Model\Sale\ServiceContractAnnex as ThisModel;
use Yajra\DataTables\DataTables;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use App\Http\Traits\ResponseTrait;
use Spatie\Permission\Models\Role;

class ServiceContractAnnexController extends Controller
{
    protected $view = 'sale.service_contract_annexes';
    protected $route = 'ServiceContractAnnex';

	use ResponseTrait;

    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view($this->view.'.index', compact(['type']));
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function($object) {
                return ' <a href="'. route($this->route.'.show', $object->id) . '" title="Xem">'.$object->code.'</a>';
            })
            ->editColumn('service_contract', function ($object) {
                return $object->service_contract->link;
            })
			->editColumn('customer_name', function ($object) {
                return $object->service_contract->customer ?  $object->service_contract->customer->code . ' - ' . $object->service_contract->customer->fullname : '' ;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
			->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
			->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result. ' <a href="'. route($this->route.'.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }
                if ($object->canDelete()) {
                    $result = $result. ' <a href="'. route($this->route.'.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
				$result = $result. ' <a href="'. route($this->route.'.print', $object->id) . '" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['code', 'service_contract', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view($this->view.'.create');
    }

    public function edit($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object']));
    }

	public function show($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $object = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['object']));
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'code' => 'required|unique:contract_annexes',
				'service_contract_id' => 'required|exists:service_contracts,id',
                'template_id' => 'required',
				'template' => 'required',
				'total_decrease' => 'required|numeric|min:1|max:999999999999',
				'approver_id' => 'required|exists:employees,id',
				'approver_role_id' => 'required|exists:roles,id',
                'products' => 'nullable|array|min:1',
                'products.*.service_contract_item_product_id' => 'required|exists:service_contract_item_products,id',
				'products.*.qty' => 'required|numeric|min:1|max:999999999',
                'items' => 'nullable|array|min:0',
                'items.*.service_contract_item_id' => 'required|exists:service_contract_items,id',
                'items.*.qty' => 'required|numeric|min:1|max:999999999',
				'status' => 'required|in:2,3'
            ]
        );

        if ($validate->fails()) {
			return $this->responseErrors('', $validate->errors());
        }

		$product_valid = $this->validateProducts($request->products, $request->service_contract_id);
		if (!$product_valid->success) {
			return $this->responseErrors($product_valid->message);
		}

        $product_valid = $this->validateServices($request->items, $request->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors($product_valid->message);
        }

        $product_valid = $this->validateCosts($request->revenue_costs, $request->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors('Có dịch vụ không hợp lệ');
        }

        $product_valid = $this->validateCosts($request->costs, $request->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors('Có chi phí không hợp lệ');
        }

		$contract = ServiceContract::findOrFail($request->service_contract_id);
		if (!$contract->canAnnex()) {
			return $this->responseErrors("Hợp đồng không hợp lệ");
		}

		$approver_role = Role::findOrFail($request->approver_role_id);

        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->code = $request->code;
            $object->service_contract_id = $request->service_contract_id;
			$object->template_id = $request->template_id;
			$object->template = $request->template;
			$object->approver_id = $request->approver_id;

			$object->total_decrease = $request->total_decrease;
			$object->vat_percent = $contract->vat_percent;
			$object->vat_cost = round($object->total_decrease * $object->vat_percent / 100);
			$object->total_decrease_after_vat = $object->total_decrease + $object->vat_cost;

			$object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->status = $request->status;
            $object->contract_delivery_cost = $request->contract_delivery_cost;
            $object->delivery_annex_discount = $request->delivery_annex_discount;
            $object->delivery_after_annex_discount = $request->delivery_after_annex_discount;

            $object->save();

            $object->syncProducts($request->products);
            $object->syncServices($request->items);
            $object->syncCosts($request->revenue_costs, true);
            $object->syncCosts($request->costs);

			if ($object->status == ThisModel::CHO_DUYET) $object->send();

            DB::commit();

            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
		$object = ThisModel::findOrFail($id);
		if (!$object->canEdit()) {
			return $this->responseErrors('Không có quyền');
		}
        $validate = Validator::make(
            $request->all(),
            [
                'code' => 'required|unique:contract_annexes',
                'service_contract_id' => 'required|exists:service_contracts,id',
                'template_id' => 'required',
                'template' => 'required',
                'total_decrease' => 'required|numeric|min:1|max:999999999999',
                'approver_id' => 'required|exists:employees,id',
                'approver_role_id' => 'required|exists:roles,id',
                'products' => 'nullable|array|min:1',
                'products.*.service_contract_item_product_id' => 'required|exists:service_contract_item_products,id',
                'products.*.qty' => 'required|numeric|min:1|max:999999999',
                'items' => 'required|array|min:1',
                'items.*.service_contract_item_id' => 'required|exists:service_contract_items,id',
                'items.*.qty' => 'required|numeric|min:1|max:999999999',
                'status' => 'required|in:2,3'
            ]
        );


        if ($validate->fails()) {
			return $this->responseErrors('', $validate->errors());
        }

		$product_valid = $this->validateProducts($request->products, $object->contract_id);
		if (!$product_valid->success) {
			return $this->responseErrors($product_valid->message);
		}

        $product_valid = $this->validateServices($request->items, $request->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors($product_valid->message);
        }

        $product_valid = $this->validateCosts($request->revenue_costs, $request->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors('Có dịch vụ không hợp lệ');
        }

        $product_valid = $this->validateCosts($request->costs, $request->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors('Có chi phí không hợp lệ');
        }

		$approver_role = Role::findOrFail($request->approver_role_id);

        DB::beginTransaction();
        try {

			$object->template_id = $request->template_id;
			$object->template = $request->template;
			$object->approver_id = $request->approver_id;

			$object->total_decrease = $request->total_decrease;
			$object->vat_cost = round($object->total_decrease * $object->vat_percent / 100);
			$object->total_decrease_after_vat = $object->total_decrease + $object->vat_cost;

			$object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->status = $request->status;

            $object->contract_delivery_cost = $request->contract_delivery_cost;
            $object->delivery_annex_discount = $request->delivery_annex_discount;
            $object->delivery_after_annex_discount = $request->delivery_after_annex_discount;

            $object->save();

            $object->syncProducts($request->products);
            $object->syncServices($request->items);
            $object->syncCosts($request->revenue_costs, true);
            $object->syncCosts($request->costs);

			if ($object->status == ThisModel::CHO_DUYET) $object->send();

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
		if ($object->canDelete()) {
			$object->removeFromDB();
			$message = array(
				"message" => "Xóa thành công!",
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

	public function approve(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền');
        }

        $rule = [
            'status' => 'required|in:1,3'
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'comment' => 'required',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            []
        );

        if ($validate->fails()) {
			return $this->responseErrors('', $validate->errors());
        }

		$product_valid = $this->validateProducts($object->products, $object->service_contract_id);
		if (!$product_valid->success) {
			return $this->responseErrors($product_valid->message);
		}

        $product_valid = $this->validateServices($object->items, $object->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors($product_valid->message);
        }

        $product_valid = $this->validateCosts($object->revenue_costs, $object->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors('Có dịch vụ không hợp lệ');
        }

        $product_valid = $this->validateCosts($object->costs, $object->service_contract_id);
        if (!$product_valid->success) {
            return $this->responseErrors('Có chi phí không hợp lệ');
        }

        DB::beginTransaction();
        try {
            if ($request->status == ThisModel::DA_DUYET) $object->approve($request->comment);
			else if ($request->status == ThisModel::DANG_TAO) $object->reject($request->comment);

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    // validate dich vu
    public function validateCosts($costs, $contract_id) {
        $json = new stdClass();
        if ($costs) {
            foreach($costs as $s) {
                $contract_cost = ServiceContractCost::where('id', $s['service_contract_cost_id'])->where('exported', 0)
                    ->where('parent_id', $contract_id)
                    ->first();
                if (!$contract_cost) {
                    $json->success = false;
                    return $json;
                }
            }
        }

        $json->success = true;
        return $json;
    }

    // validate dich vu
    public function validateServices($services, $contract_id) {
        $json = new stdClass();
        if ($services) {
            foreach($services as $s) {
                $contract_service = ServiceContractItem::where('id', $s['service_contract_item_id'])
                    ->where('parent_id', $contract_id)
                    ->first();
                if (!$contract_service) {
                    $json->success = false;
                    $json->message = "Có dịch vụ không hợp lệ";
                    return $json;
                }
                if ($contract_service->qty < $s['qty']) {
                    $json->success = false;
                    $json->message = "Dịch vụ ".$contract_service->service_name." không đủ số lượng";
                    return $json;
                }
            }
        }

        $json->success = true;
        return $json;
    }

	public function validateProducts($products, $contract_id) {
		$json = new stdClass();
        if ($products) {
            foreach($products as $p) {
                $contract_product = ServiceContractItemProduct::where('id', $p['service_contract_item_product_id'])
                    ->where('service_contract_id', $contract_id)
                    ->first();
                if (!$contract_product) {
                    $json->success = false;
                    $json->message = "Có hàng hóa không hợp lệ";
                    return $json;
                }
                if ($contract_product->qty < $p['qty']) {
                    $json->success = false;
                    $json->message = "Hàng ".$contract_product->product_name." không đủ số lượng";
                    return $json;
                }
            }
        }

		$json->success = true;
		return $json;
	}

	public function print($id) {
        $contract = ThisModel::getDataForShow($id);
        $template = (new PrintContractAnnexService())->handlePrint($contract);

        return view('print', compact('template'));
    }
}
