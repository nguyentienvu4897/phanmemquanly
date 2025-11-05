<?php

namespace App\Http\Controllers\Customercare;

use App\Contract;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerCare\HandoverAcceptanceRecordStoreRequest;
use App\Http\Requests\CustomerCare\HandoverAcceptanceRecordUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Customers\HandoverAcceptanceRecord;
use App\Model\Customers\HandoverAcceptanceRecordProduct;
use App\Model\Customers\HandoverAcceptanceRecordProductSerial;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractItemProduct;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use Validator;
class HandoverAcceptanceRecordsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.handover_acceptance_records';
    protected $route = 'handoverAcceptanceRecord';

    /**
     * @param Request $request
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['type']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = HandoverAcceptanceRecord::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<div><a href="' . route(
                        $this->route . '.show',
                        $object->id
                    ) . '" title="Xem">' . $object->code . '</a></div>';
            })
            ->editColumn('contractable', function ($object) {
                if ($object->contractable_type === ServiceContract::class) {
                    $url = route('serviceContract.show', $object->contractable_id);
                    return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                } else {
                    return $object->contractable->link;
                }
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y - H:i");
            })
            ->editColumn('date', function ($object) {
                return $object->date ? $object->date->format('d/m/Y') : null;
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code . ' - ' . $object->employee_create->fullname;
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, HandoverAcceptanceRecord::STATUSES);
            })
            ->addColumn('customer', function ($object) {
                return $object->contractable->customer->code . ' - ' . $object->contractable->customer->fullname;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route(
                            $this->route . '.edit',
                            $object->id
                        ) . '" title="Chỉnh sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }
                if ($object->canDelete()) {
                    $result = $result . ' <a href="' . route(
                            $this->route . '.delete',
                            $object->id
                        ) . '" title="Xóa báo giá" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'contractable', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        $record = new HandoverAcceptanceRecord();

        return view($this->view . '.create', compact([
            'record'
        ]));
    }

    /**
     * @param HandoverAcceptanceRecordStoreRequest $request
     * @return JsonResponse
     */
    public function store(HandoverAcceptanceRecordStoreRequest $request)
    {
        $data = $request->only([
            'status',
            'contractable_id',
            'contractable_type',
            'contract_code',
            'customer_id',
            'customer_name',
            'identity_card_number',
            'customer_address',
            'customer_mobile',
            'handover_name',
            'handover_phone',
            'technical_staff_id',
            'employee_id',
            'employee_name',
            'department_name',
            'date',
            'note'
        ]);

        $exists = HandoverAcceptanceRecord::query()
            ->where([
                'contractable_id' => $data['contractable_id'],
                'contractable_type' => $data['contractable_type']
            ])->first();
        if ($exists) {
            return $this->responseErrors("Không thể tạo biên bản bàn giao nghiệm thu cho hợp đồng này");
        }

        if ($data['status'] == HandoverAcceptanceRecord::DUYET || !empty($data['date'])) {
            if ($data['contractable_type'] === ServiceContract::class) {
                $contract = ServiceContract::query()
                    ->where('id', $data['contractable_id'])
                    ->firstOrFail();
            } elseif ($data['contractable_type'] === FirmContract::class) {
                $contract = FirmContract::query()
                    ->where('id', $data['contractable_id'])
                    ->firstOrFail();
            } else {
                $contract = Contract::query()
                    ->where('id', $data['contractable_id'])
                    ->firstOrFail();
            }

            list($requiredStatus, $requiredProductIds) = $contract->canHandoverAcceptanceRecord();
            if (!$requiredStatus) {
                $rules = [];
                foreach ($contract->products as $index => $product) {
                    if (in_array($product->product_id, $requiredProductIds)) {
                        $rules = array_merge($rules, ['products.' . $index . '.qty' => function ($attribute, $value, $fail) {
                            $fail('Chưa xuất hết hàng');
                        }]);
                    }
                }
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return $this->responseErrors("Hợp đồng chưa xuất hết hàng", $validator->errors());
                }
            }
        }

        $record = new HandoverAcceptanceRecord();
        DB::beginTransaction();
        try {
            $record->fill($data);
            $record->code = HandoverAcceptanceRecord::generateCode();
            $employee = Employee::query()->where('id', $data['technical_staff_id'])->first();
            $record->technical_staff_name = $employee->info->fullname;
            $record->save();
            $record->syncAttachments(setDefault($request, 'attachments'),
                setDefault($request, 'delete_attachments'));
            if ($request->products) {
                $record->syncProduct($request->products);
            }
            // cập nhật ngày bàn giao nhiệm thu về hợp đồng
            $contract->handover_date = $record->date;
            $contract->save();
            DB::commit();
            return $this->responseSuccess($record);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = HandoverAcceptanceRecord::query()
            ->with([
                'technical_staff',
                'attachments',
                'products' => function ($q) {
                    $q->with(['serials']);
                }
            ])
            ->findOrFail($id);

        if (!$object->canEdit()) {
            return view('not_found');
        }

        $contractable_type = $object->contractable_type;
        $contractable_id = $object->contractable_id;

        for ($i = 0; $i < count($object->products); $i++) {
            $p = $object->products[$i];
            if ($contractable_type === ServiceContract::class) {
                $product = ServiceContractItemProduct::where('product_id', $p->product_id)
                    ->where('service_contract_id', $contractable_id)
                    ->first();
                $quantity = $product ? $product->qty : 0;
            } elseif ($contractable_type === FirmContract::class) {
                $product = FirmContractService::getProductSummary($contractable_id, $p->product_id)[0] ?? [];
                $quantity = $product ? $product['quantity'] : 0;
            } else {
                $product = ContractProduct::where('product_id', $p->product_id)
                    ->where('contract_id', $contractable_id)
                    ->first();
                $quantity = $product ? $product->quantity : 0;
            }
            $object->products[$i]->quantity = $quantity;
            $object->products[$i]->exported_qty = $product ? $product['exported_qty'] : 0;
            $object->products[$i]->returned_qty = $product ? $product['returned_qty'] : 0;
            $object->products[$i]->guarantee = $product ? $product['guarantee'] : 0;
            $object->products[$i]->guarantee_type = $product ? $product['guarantee_type'] : 0;
        }
        $data = $object->toArray();

        return view($this->view . '.edit', compact(['data']));
    }

    /**
     * @param HandoverAcceptanceRecordUpdateRequest $request
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function update(HandoverAcceptanceRecordUpdateRequest $request, $id)
    {
        $record = HandoverAcceptanceRecord::query()->findOrFail($id);
        if (!$record->canEdit()) {
            return view('not_found');
        }

        $data = $request->only([
            'status',
            'contractable_id',
            'contractable_type',
            'contract_code',
            'customer_id',
            'customer_name',
            'identity_card_number',
            'customer_address',
            'customer_mobile',
            'technical_staff_id',
            'handover_name',
            'handover_phone',
            'employee_id',
            'employee_name',
            'department_name',
            'date',
            'note'
        ]);

        $exists = HandoverAcceptanceRecord::query()
            ->where([
                'contractable_id' => $data['contractable_id'],
                'contractable_type' => $data['contractable_type']
            ])->first();
        if ($exists && $exists->id !== $record->id) {
            return $this->responseErrors("Không thể tạo biên bản bàn giao nghiệm thu cho hợp đồng này");
        }

        if ($data['status'] == HandoverAcceptanceRecord::DUYET) {
            $contract = $record->contractable;
            // if (!$contract->canHandoverAcceptanceRecord()) {
            //     return $this->responseErrors("Hợp đồng chưa xuất hết hàng");
            // }
            list($requiredStatus, $requiredProductIds) = $contract->canHandoverAcceptanceRecord();
            if (!$requiredStatus) {
                $rules = [];
                foreach ($contract->products as $index => $product) {
                    if (in_array($product->product_id, $requiredProductIds)) {
                        $rules = array_merge($rules, ['products.' . $index . '.qty' => function ($attribute, $value, $fail) {
                            $fail('Chưa xuất hết hàng');
                        }]);
                    }
                }
                $validator = Validator::make($request->all(), $rules);
                if ($validator->fails()) {
                    return $this->responseErrors("Hợp đồng chưa xuất hết hàng", $validator->errors());
                }
            }
        }

        DB::beginTransaction();
        try {
            $record->fill($data);
            $employee = Employee::query()->where('id', $data['technical_staff_id'])->first();
            $record->technical_staff_name = $employee->info->fullname;
            $record->save();
            $record->syncAttachments(setDefault($request, 'attachments'),
                setDefault($request, 'delete_attachments'));

            if ($record->status == HandoverAcceptanceRecord::DUYET && !count($record->attachments)) {
                return $this->responseErrors("Vui lòng chọn file đính kèm",
                    ["attachments" => ["Vui lòng chọn file đính kèm"]]);
            }
            if ($request->products) {
                $record->syncProduct($request->products);
            }
            DB::commit();
            return $this->responseSuccess($record);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->responseErrors($exception->getMessage());
        }
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchProductWithContract(Request $request)
    {
        $data = HandoverAcceptanceRecord::searchProductWithContract($request);
        return Datatables::of($data)
            ->editColumn('handover_date', function ($item) {
                return Carbon::parse($item->handover_date)->format("d/m/Y");
            })
            ->editColumn('guarantee_date_expired', function ($item) {
                return Carbon::parse($item->guarantee_date_expired)->format("d/m/Y");
            })
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getData($id)
    {
        $data = HandoverAcceptanceRecord::getData($id);
        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = HandoverAcceptanceRecord::query()
            ->with([
                'technical_staff',
                'attachments',
                'employee_create.info',
                'products' => function ($q) {
                    $q->with(['serials']);
                }
            ])
            ->findOrFail($id);

        if (!$object->canView()) {
            return view('not_found');
        }

        $contractable_type = $object->contractable_type;
        $contractable_id = $object->contractable_id;

        for ($i = 0; $i < count($object->products); $i++) {
            $p = $object->products[$i];
            if ($contractable_type === ServiceContract::class) {
                $product = ServiceContractItemProduct::where('product_id', $p->product_id)
                    ->where('service_contract_id', $contractable_id)
                    ->first();
                $quantity = $product->qty;
            } elseif ($contractable_type === FirmContract::class) {
                $product = FirmContractService::getProductSummary($contractable_id, $p->product_id)[0] ?? [];
                $quantity = $product['quantity'];
            } else {
                $product = ContractProduct::where('product_id', $p->product_id)
                    ->where('contract_id', $contractable_id)
                    ->first();
                $quantity = $product->quantity;
            }
            $object->products[$i]->quantity = $quantity;
            $object->products[$i]->exported_qty = $product['exported_qty'];
            $object->products[$i]->returned_qty = $product['returned_qty'];
            $object->products[$i]->guarantee = $product['guarantee'];
            $object->products[$i]->guarantee_type = $product['guarantee_type'];
        }
        $data = $object->toArray();

        return view($this->view . '.show', compact(['data']));
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {
        $object = HandoverAcceptanceRecord::query()->findOrFail($id);
        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->route . '.index')->with($message);
        }

        DB::beginTransaction();

        try {
            $handoverAcceptanceRecordIds = HandoverAcceptanceRecordProduct::where('handover_acceptance_record_id',
                $object->id)->pluck('id')->all();
            HandoverAcceptanceRecordProductSerial::whereIn('handover_acceptance_record_product_id',
                $handoverAcceptanceRecordIds)->delete();
            HandoverAcceptanceRecordProduct::where('handover_acceptance_record_id', $object->id)->delete();
            $object->delete();
            $message = array(
                "message" => "Xóa thành công!",
                "alert-type" => "success"
            );
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "error"
            );
            Log::error($e);
        }
        return redirect()->route($this->route . '.index')->with($message);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getDataForHandoverAcceptanceRecord(Request $request)
    {
        $contractable_id = $request->get('contractable_id');
        $contractable_type = $request->get('contractable_type');
        if ($contractable_id && $contractable_type) {
            $exists = HandoverAcceptanceRecord::query()
                ->with('contractable')
                ->where([
                    'contractable_id' => $contractable_id,
                    'contractable_type' => $contractable_type
                ])->first();
            if ($exists) {
                return $this->responseErrors("BBBG cho hợp đồng: " . $exists->contractable->code . " đã tồn tại.");
            }

            $select = [
                'id',
                'code',
                'created_by',
                'customer_id',
                'customer_name',
                'identity_card_number',
                'customer_address',
                'customer_mobile',
                'customer_contact_name as handover_name',
                'customer_contact_phone as handover_phone',
                'guarantee'
            ];
            if ($contractable_type === ServiceContract::class) {
                $contract = ServiceContract::query()
                    ->select($select)
                    ->with('employee_create.info.department')
                    ->with('products')
                    ->where('id', $contractable_id)
                    ->firstOrFail();
            } elseif ($contractable_type === FirmContract::class) {
                $contract = FirmContract::query()
                    ->select($select)
                    ->with(['employee_create.info.department'])
                    ->where('id', $contractable_id)
                    ->firstOrFail();
                $contract->final_products = FirmContractService::getProductsSummary($contractable_id);
            } else {
                $contract = Contract::query()
                    ->select($select)
                    ->with('employee_create.info.department')
                    ->with('final_products')
                    ->where('id', $contractable_id)
                    ->firstOrFail();
            }
            $contract->handover_name = $contract->handover_name ?: $contract->customer_name;
            $contract->handover_phone = $contract->handover_phone ?: $contract->customer_mobile;

            $result = $contract->toArray();
            if ($contractable_type !== ServiceContract::class) {
                $result['products'] = $result['final_products'];
            }

            $result['products'] = array_map(function ($item) {
                if (is_array($item)) {
                    $product_id = $item['product_id'];
                    $item['required_serial'] = Product::isRequiredSeri($product_id);
                } else {
                    $product_id = $item->product_id;
                    $item->required_serial = Product::isRequiredSeri($product_id);
                }
                return $item;
            }, $result['products']);

            $result['employee_id'] = $contract->created_by;
            $result['employee_name'] = $contract->employee_create->info->fullname;
            $result['department_name'] = $contract->employee_create->info->department->name ?? '';


            return $this->responseSuccess($result);
        }
        return $this->responseSuccess();
    }
}
