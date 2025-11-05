<?php

namespace App\Http\Controllers\Inventory;

use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Helpers\NotificationHelper;
use App\Http\Traits\ResponseTrait;
use \stdClass;
use \Carbon\Carbon;
use Response;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response as FacadesResponse;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Yajra\DataTables\DataTables;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\ExcShortageWarehouseImport;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImportProduct;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImportProductPlan;
use Illuminate\Pagination\LengthAwarePaginator;

class InventoryDiscrepancyHandlingImportController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $_type = $request->type ?: 'index';
        $supplier = InventoryDiscrepancyHandlingImport::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'inventory_discrepancy_handling_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        return view('inventory.discrepancy.index', compact(['_type', 'supplier']));
    }

    public function forApprove(Request $request)
    {
        $_type = 'for-approved';
        $supplier = InventoryDiscrepancyHandlingImport::where('supplier_id', '!=', null)
            ->leftJoin('customers', 'customers.id', '=', 'inventory_discrepancy_handling_imports.supplier_id')
            ->select(['customers.id', 'customers.fullname as name'])
            ->distinct()
            ->get();
        return view('inventory.discrepancy.approver_index', compact('_type', 'supplier'));
    }

    public function getInformationExcShortage(Request $request, $id) {
        $data = ExcShortageWarehouseImport::getInformationExcShortage($id);
        return $this->responseSuccess($data);
    }

    public function getInformationDiscrepancy(Request $request, $id) {
        $data = InventoryDiscrepancyHandlingImport::getInformationDiscrepancy($id);
        return $this->responseSuccess($data);
    }

    public function searchData(Request $request)
    {
        $objects = InventoryDiscrepancyHandlingImport::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<div>';
                $result .= '<a href="'.route('inventory.discrepancy.show', $object->id).'">'.$object->code.'</a>';
                $result .= '</div>';
                return $result;
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier ? $object->supplier->fullname : '';
            })
            ->editColumn('warehouse_import_code', function ($object) {
                if ($object->warehouse_import_code)
                    return '<a href="'.route('warehouseImport.show', $object->warehouse_import_id).'">'.$object->warehouse_import_code.'</a>';
            })
            ->editColumn('invoice2_code', function ($object) {
                if ($object->invoice2_id)
                    return '<a href="'.route('invoice2.show', $object->invoice2_id).'">'.$object->invoice2_code.'</a>';
            })
            ->editColumn('product_import_request_code', function ($object) {
                if ($object->product_import_request_id)
                    return '<a href="'.route('productImportRequest.show', $object->product_import_request_id).'">'.$object->product_import_request_code.'</a>';
            })
            ->editColumn('inland_buy_contract_new_code', function ($object) {
                if ($object->inland_buy_contract_new_code) {
                    if ($object->type != 1) {
                        return '<a href="'.route('inlandBuyContractNew.show', $object->inland_buy_contract_new_id).'">'.$object->inland_buy_contract_new_code.'</a>';
                    } else {
                        return '<a href="'.route('buyContract2.show', $object->inland_buy_contract_new_id).'">'.$object->inland_buy_contract_new_code.'</a>';
                    }
                }
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y H:i");
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, InventoryDiscrepancyHandlingImport::STATUSES);
            })
            ->editColumn('accounting', function ($object) {
                return getStatus($object->accounting, InventoryDiscrepancyHandlingImport::ACCOUNTING);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canEdit()) {
                    $text = "Sửa phiếu";
                    $result = $result.' <a href="'.route('inventory.discrepancy.edit', $object->id).'" class="dropdown-item" title="'.$text.'"><i class="fa fa-angle-right"></i> '.$text.'</a>';
                }

                if ($object->canEdit()) {
                    $result = $result. ' <a href="' . route(
                        'inventory.discrepancy.delete',
                        $object->id
                    ) . '" class="dropdown-item delete" title="Xóa"><i class="fa fa-angle-right"></i>Xóa </a>';
                }

                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('inventory.discrepancy.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i>Duyệt</a>';
                }

                if ($object->canAccouting()) {
                    $result = $result.' <a href="'.route('additionAccountingRequest.create', ['inventory_discrepancy_handling_import_id' => $object->id]).'" class="dropdown-item" title="Y/c hạch toán"><i class="fa fa-angle-right"></i>Y/c hạch toán</a>';
                }

                // if ($object->canCancel()) {
                //     $result = $result.' <a href="'.route('inventory.discrepancy.show', $object->id).'" class="dropdown-item confirm" title="Không duyệt"><i class="fa fa-angle-right"></i>Không duyệt</a>';
                // }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'warehouse_import_code','product_import_request_code','inland_buy_contract_new_code', 'status', 'action', 'type', 'invoice2_code', 'accounting'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        $employees = Employee::getAll();
        $supplies = Supplier::getForSelect();
        // Get Id
        $ids = InventoryDiscrepancyHandlingImport::select('exc_shortage_warehouse_import_id')->groupBy('exc_shortage_warehouse_import_id')->pluck('exc_shortage_warehouse_import_id')->toArray();
        $supplier_request = [
            [
                'id' => 1,
                'name' => 'Trả tiền'
            ],
            [
                'id' => 2,
                'name' => 'Trả hàng'
            ],
            [
                'id' => 3,
                'name' => 'Từ chối'
            ]
        ];
        $insurance_request = [
            [
                'id' => 1,
                'name' => 'Trả tiền'
            ],
            [
                'id' => 2,
                'name' => 'Từ chối'
            ]
        ];
        $status = 1;
        return view('inventory.discrepancy.create', compact(['employees', 'supplies', 'supplier_request', 'insurance_request', 'status', 'ids']));
    }


    public function store(Request $request)
    {
        $rule = [
            'status' => 'required|numeric|in:1,2',
            'exc_shortage_warehouse_import_id' => 'required',
            'note' => 'required|max:255',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
            'warehouse_import_id' => 'required',
            'insurance_company' => 'nullable|numeric',
            'insurance' => 'nullable|required_with:insurance_company|string',
            'products' => 'required|array|min:1',
            'template_supplier_id' => 'required',
            'template_supplier' => 'required',
            'products.*.note1'  =>  function ($attribute, $value, $fail) use ($request) {
                $supplier_request = Arr::get($request->all(), str_replace('note1', 'supplier_request', $attribute));
                if (!$value) {
                    foreach ($supplier_request ?? [] as $r) {
                        if ($r['insurance_plan_id'] == 3) {
                            $fail('Bắt buộc nhập');
                        }
                    }
                }
            },
            'products.*.note2'  =>  function ($attribute, $value, $fail) use ($request) {
                $insurance_request = Arr::get($request->all(), str_replace('note2', 'insurance_request', $attribute));
                if (!$value) {
                    foreach ($insurance_request ?? [] as $r) {
                        if ($r['insurance_plan_id'] == 2) {
                            $fail('Bắt buộc nhập');
                        }
                    }
                }
            },
            'products.*.note3'  =>  function ($attribute, $value, $fail) use ($request) {
                $supplier_process = Arr::get($request->all(), str_replace('note3', 'supplier_process', $attribute));
                if (!$value) {
                    foreach ($supplier_process ?? [] as $r) {
                        if ($r['insurance_plan_id'] == 3) {
                            $fail('Bắt buộc nhập');
                        }
                    }
                }
            },
            'products.*.note4'  =>  function ($attribute, $value, $fail) use ($request) {
                $insurance_process = Arr::get($request->all(), str_replace('note4', 'insurance_process', $attribute));
                if (!$value) {
                    foreach ($insurance_process ?? [] as $r) {
                        if ($r['insurance_plan_id'] == 2) {
                            $fail('Bắt buộc nhập');
                        }
                    }
                }
            },
            'products.*.supplier_request' => 'required|array',
            'products.*.supplier_request.*.insurance_plan_id' => 'required',
            'products.*.supplier_request.*.insurance_qty' => function ($attribute, $value, $fail) use ($request) {
                if (!$value) {
                    $fail('Nhập số lớn hơn 0');
                } elseif($value < 1) {
                    $fail('Nhập số lớn hơn 0');
                } else {
                    $position = strpos($attribute, '.supplier_request');
                    // Cắt chuỗi từ đầu đến vị trí của ".supplier_request"
                    $str = substr($attribute, 0, $position);
                    $shrtg_qty = Arr::get($request->all(), $str . '.shrtg_qty');
                    // Lấy mảng
                    $supplier_request_arr = Arr::get($request->all(), $str . '.supplier_request');
                    $num = 0;
                    foreach ($supplier_request_arr as $i) {
                        $num += $i['insurance_qty'];
                    }
                    if ($num != $shrtg_qty) {
                        $fail('Tổng SL chưa bằng thiếu');
                    }
                }
            },

            'products.*.insurance_request' => 'required|array',
            'products.*.insurance_request.*.insurance_qty' => function ($attribute, $value, $fail) use ($request) {
                if (!$value) {
                    if ($request->insurance_company) {
                        $fail('Nhập số lớn hơn 0');
                    }
                } elseif($value < 1) {
                    $fail('Nhập số lớn hơn 0');
                } else {
                    $position = strpos($attribute, '.insurance_request');
                    // Cắt chuỗi từ đầu đến vị trí của ".insurance_request"
                    $str = substr($attribute, 0, $position);
                    $shrtg_qty = Arr::get($request->all(), $str . '.shrtg_qty');
                    // Lấy mảng
                    $insurance_qty_arr = Arr::get($request->all(), $str . '.insurance_request');
                    $num = 0;
                    foreach ($insurance_qty_arr as $i) {
                        $num += $i['insurance_qty'];
                    }
                    if ($num != $shrtg_qty) {
                        $fail('Tổng SL chưa bằng thiếu');
                    }
                }
            },

            // 'products.*.insurance_process' => 'required|array',
            // 'products.*.insurance_process.*.insurance_plan_id' => 'required',
            // 'products.*.insurance_process.*.insurance_qty' => 'required|numeric|min:0|max:999999999999',

            // 'products.*.supplier_process' => 'required|array',
            // 'products.*.supplier_process.*.insurance_plan_id' => 'required',
            // 'products.*.supplier_process.*.insurance_qty' => 'required|numeric|min:0|max:999999999999',
            //'department_group.*.province.*.department.*.department_detail' => 'required|array|min:1',
        ];

        if ($request->insurance_company) {
            $rule['template_insurance_id'] = 'required';
            $rule['template_insurance'] = 'required';
            $rule['products.*.insurance_request.*.insurance_plan_id'] = 'required';
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu xử lý hàng thiếu thất bại!', $validate->errors());
        }
        $message = 'Tạo phiếu xử lý hàng thiếu thành công!';
        DB::beginTransaction();
        try {
            $input = $request->all();
            $object = new InventoryDiscrepancyHandlingImport();
            $object->code = randomString(16);
            $object->status = $request->status;
            $object->exc_shortage_warehouse_import_id = $request->exc_shortage_warehouse_import_id;
            $object->warehouse_import_id = $request->warehouse_import_id;
            $object->warehouse_import_code = $request->warehouse_import_code;
            $object->supplier_id = $request->supplier_id;
            $object->note = $request->note;
            $object->type = $request->type;
            $object->warehouse_import_request_id = $request->warehouse_import_request_id;
            $object->product_import_request_id = $request->product_import_request_id;
            $object->product_import_request_code = $request->product_import_request_code;
            $object->inland_buy_contract_new_id = $request->inland_buy_contract_new_id;
            $object->inland_buy_contract_new_code = $request->inland_buy_contract_new_code;
            $object->invoice2_id = $request->invoice2_id;
            $object->invoice2_code = $request->invoice2_code;
            $object->template_supplier_id = $request->template_supplier_id;
            $object->lang2 = $request->lang2;
            $object->template_supplier = $request->template_supplier;
            $object->template_insurance_id = $request->template_insurance_id;
            $object->lang3 = $request->lang3;
            $object->template_insurance = $request->template_insurance;
            $object->insurance_company = $request->insurance_company;
            $object->insurance = $request->insurance;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inventory_discrepancy_handling');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $object->generateCode();
            $object->syncProducts($request->products, []);
            if ($object->status == InventoryDiscrepancyHandlingImport::DA_GUI_NCC) {
                $content = "Bạn có một phiếu báo thừa thiếu gữi NCC từ " . auth()->user()->fullname;
                $url = route("inventory.discrepancy.show", $object->id, false);
                $message = "Yêu cầu phiếu báo hàng thiếu đã được gửi!";
                NotificationHelper::sendNotifyWithPermission('Quản lý phiếu xử lý thừa thiếu nhập kho', $url, $content, true);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }
            // Chuyển trạng thai phiếu báo hàng thừa thiếu nhập kho
            $exc_shortage_warehouse_import_id = ExcShortageWarehouseImport::find($request->exc_shortage_warehouse_import_id);
            if ($exc_shortage_warehouse_import_id) {
                $exc_shortage_warehouse_import_id->status = ExcShortageWarehouseImport::DA_DUYET;
                $exc_shortage_warehouse_import_id->save();
            }
            DB::commit();
            return $this->responseSuccess([], $message);
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Tạo phiếu xử lý hàng thiếu thất bại!');
        }
    }


    public function edit(Request $request, $id)
    {
        $object = InventoryDiscrepancyHandlingImport::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $objects = InventoryDiscrepancyHandlingImport::getDataForEdit($id);
        $employees = Employee::getAll();
        $supplies = Supplier::getForSelect();
        $supplier_request = [
            [
                'id' => 1,
                'name' => 'Trả tiền'
            ],
            [
                'id' => 2,
                'name' => 'Trả hàng'
            ],
            [
                'id' => 3,
                'name' => 'Từ chối'
            ]
        ];
        $insurance_request = [
            [
                'id' => 1,
                'name' => 'Trả tiền'
            ],
            [
                'id' => 2,
                'name' => 'Từ chối'
            ]
        ];
        $ids = InventoryDiscrepancyHandlingImport::select('exc_shortage_warehouse_import_id')->groupBy('exc_shortage_warehouse_import_id')->pluck('exc_shortage_warehouse_import_id')->toArray();
        $status = $objects->status;
        return view('inventory.discrepancy.edit', compact(['employees', 'supplies', 'supplier_request', 'insurance_request', 'status', 'objects', 'ids']));
    }

    public function update(Request $request, $id)
    {
        $object = InventoryDiscrepancyHandlingImport::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $dataOld = InventoryDiscrepancyHandlingImport::getDataForEdit($id);
        if ($object->status == InventoryDiscrepancyHandlingImport::DANG_TAO) {
            $rule = [
                'status' => 'required|numeric|in:1,2',
                'exc_shortage_warehouse_import_id' => 'required',
                'note' => 'required|max:255',
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'nullable|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
                'warehouse_import_id' => 'required',
                'insurance_company' => 'nullable|numeric',
                'insurance' => 'nullable|required_with:insurance_company|string',
                'products' => 'required|array|min:1',
                'template_supplier_id' => 'required',
                'template_supplier' => 'required',
                // 'template_insurance_id' => 'required',
                // 'template_insurance' => 'required',
                'products.*.note1'  =>  function ($attribute, $value, $fail) use ($request) {
                    $supplier_request = Arr::get($request->all(), str_replace('note1', 'supplier_request', $attribute));
                    if (!$value) {
                        foreach ($supplier_request ?? [] as $r) {
                            if ($r['insurance_plan_id'] == 3) {
                                $fail('Bắt buộc nhập');
                            }
                        }
                    }
                },
                'products.*.note2'  =>  function ($attribute, $value, $fail) use ($request) {
                    $insurance_request = Arr::get($request->all(), str_replace('note2', 'insurance_request', $attribute));
                    if (!$value) {
                        foreach ($insurance_request ?? [] as $r) {
                            if ($r['insurance_plan_id'] == 2) {
                                $fail('Bắt buộc nhập');
                            }
                        }
                    }
                },
                'products.*.note3'  =>  function ($attribute, $value, $fail) use ($request) {
                    $supplier_process = Arr::get($request->all(), str_replace('note3', 'supplier_process', $attribute));
                    if (!$value) {
                        foreach ($supplier_process ?? [] as $r) {
                            if ($r['insurance_plan_id'] == 3) {
                                $fail('Bắt buộc nhập');
                            }
                        }
                    }
                },
                'products.*.note4'  =>  function ($attribute, $value, $fail) use ($request) {
                    $insurance_process = Arr::get($request->all(), str_replace('note4', 'insurance_process', $attribute));
                    if (!$value) {
                        foreach ($insurance_process ?? [] as $r) {
                            if ($r['insurance_plan_id'] == 2) {
                                $fail('Bắt buộc nhập');
                            }
                        }
                    }
                },
                'products.*.supplier_request' => 'required|array',
                'products.*.supplier_request.*.insurance_plan_id' => 'required',
                'products.*.supplier_request.*.insurance_qty' => function ($attribute, $value, $fail) use ($request) {
                    if (!$value) {
                        $fail('Nhập số lớn hơn 0');
                    } elseif($value < 1) {
                        $fail('Nhập số lớn hơn 0');
                    } else {
                        $position = strpos($attribute, '.supplier_request');
                        // Cắt chuỗi từ đầu đến vị trí của ".supplier_request"
                        $str = substr($attribute, 0, $position);
                        $shrtg_qty = Arr::get($request->all(), $str . '.shrtg_qty');
                        // Lấy mảng
                        $supplier_request_arr = Arr::get($request->all(), $str . '.supplier_request');
                        $num = 0;
                        foreach ($supplier_request_arr as $i) {
                            $num += $i['insurance_qty'];
                        }
                        if ($num != $shrtg_qty) {
                            $fail('Tổng SL chưa bằng thiếu');
                        }
                    }
                },
                'products.*.insurance_request' => 'required|array',
                // 'products.*.insurance_request.*.insurance_plan_id' => 'required',
                'products.*.insurance_request.*.insurance_qty' => function ($attribute, $value, $fail) use ($request) {
                    if (!$value) {
                        if ($request->insurance_company) {
                            $fail('Nhập số lớn hơn 0');
                        }
                        //$fail('Nhập số lớn hơn 0');
                    } elseif($value < 1) {
                        $fail('Nhập số lớn hơn 0');
                    } else {
                        $position = strpos($attribute, '.insurance_request');
                        // Cắt chuỗi từ đầu đến vị trí của ".insurance_request"
                        $str = substr($attribute, 0, $position);
                        $shrtg_qty = Arr::get($request->all(), $str . '.shrtg_qty');
                        // Lấy mảng
                        $insurance_qty_arr = Arr::get($request->all(), $str . '.insurance_request');
                        $num = 0;
                        foreach ($insurance_qty_arr as $i) {
                            $num += $i['insurance_qty'];
                        }
                        if ($num != $shrtg_qty) {
                            $fail('Tổng SL chưa bằng thiếu');
                        }
                    }
                },
                // 'products.*.insurance_process' => 'required|array',
                // 'products.*.insurance_process.*.insurance_plan_id' => 'required',
                // 'products.*.insurance_process.*.insurance_qty' => 'required|numeric|min:0|max:999999999999',

                // 'products.*.supplier_process' => 'required|array',
                // 'products.*.supplier_process.*.insurance_plan_id' => 'required',
                // 'products.*.supplier_process.*.insurance_qty' => 'required|numeric|min:0|max:999999999999',
                //'department_group.*.province.*.department.*.department_detail' => 'required|array|min:1',
            ];
        } else {
            $rule = [
                'exc_shortage_warehouse_import_id' => 'required',
                'note' => 'required|max:255',
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'nullable|file|mimes:ppt,pptx,doc,docx,pdf,xls,xlsx,pg,jpeg,png,zip|max:15240',
                'warehouse_import_id' => 'required',
                'insurance_company' => 'nullable|numeric',
                'insurance' => 'nullable|required_with:insurance_company|string',
                'products' => 'required|array|min:1',
                'template_supplier_id' => 'required',
                'template_supplier' => 'required',
                // 'template_insurance' => 'required',
                'products.*.note1'  =>  function ($attribute, $value, $fail) use ($request) {
                    $supplier_request = Arr::get($request->all(), str_replace('note1', 'supplier_request', $attribute));
                    if (!$value) {
                        foreach ($supplier_request ?? [] as $r) {
                            if ($r['insurance_plan_id'] == 3) {
                                $fail('Bắt buộc nhập');
                            }
                        }
                    }
                },
                'products.*.note2'  =>  function ($attribute, $value, $fail) use ($request) {
                    $insurance_request = Arr::get($request->all(), str_replace('note2', 'insurance_request', $attribute));
                    if (!$value) {
                        foreach ($insurance_request ?? [] as $r) {
                            if ($r['insurance_plan_id'] == 2) {
                                $fail('Bắt buộc nhập');
                            }
                        }
                    }
                },
                'products.*.note3'  =>  function ($attribute, $value, $fail) use ($request) {
                    $supplier_process = Arr::get($request->all(), str_replace('note3', 'supplier_process', $attribute));
                    if (!$value) {
                        foreach ($supplier_process ?? [] as $r) {
                            if ($r['insurance_plan_id'] == 3) {
                                $fail('Bắt buộc nhập');
                            }
                        }
                    }
                },
                'products.*.note4'  =>  function ($attribute, $value, $fail) use ($request) {
                    $insurance_process = Arr::get($request->all(), str_replace('note4', 'insurance_process', $attribute));
                    if (!$value) {
                        foreach ($insurance_process ?? [] as $r) {
                            if ($r['insurance_plan_id'] == 2) {
                                $fail('Bắt buộc nhập');
                            }
                        }
                    }
                },
                'products.*.supplier_request' => 'required|array',
                'products.*.supplier_request.*.insurance_plan_id' => 'required',
                'products.*.supplier_request.*.insurance_qty' => function ($attribute, $value, $fail) use ($request) {
                    if (!$value) {
                        $fail('Nhập số lớn hơn 0');
                    } elseif($value < 1) {
                        $fail('Nhập số lớn hơn 0');
                    } else {
                        $position = strpos($attribute, '.supplier_request');
                        // Cắt chuỗi từ đầu đến vị trí của ".supplier_request"
                        $str = substr($attribute, 0, $position);
                        $shrtg_qty = Arr::get($request->all(), $str . '.shrtg_qty');
                        // Lấy mảng
                        $supplier_request_arr = Arr::get($request->all(), $str . '.supplier_request');
                        $num = 0;
                        foreach ($supplier_request_arr as $i) {
                            $num += $i['insurance_qty'];
                        }
                        if ($num != $shrtg_qty) {
                            $fail('Tổng SL chưa bằng thiếu');
                        }
                    }
                },
                'products.*.insurance_request' => 'required|array',
                // 'products.*.insurance_request.*.insurance_plan_id' => 'required',
                'products.*.insurance_request.*.insurance_qty' => function ($attribute, $value, $fail) use ($request) {
                    if (!$value) {
                        if ($request->insurance_company) {
                            $fail('Nhập số lớn hơn 0');
                        }
                        // $fail('Nhập số lớn hơn 0');
                    } elseif($value < 1) {
                        $fail('Nhập số lớn hơn 0');
                    } else {
                        $position = strpos($attribute, '.insurance_request');
                        // Cắt chuỗi từ đầu đến vị trí của ".insurance_request"
                        $str = substr($attribute, 0, $position);
                        $shrtg_qty = Arr::get($request->all(), $str . '.shrtg_qty');
                        // Lấy mảng
                        $insurance_qty_arr = Arr::get($request->all(), $str . '.insurance_request');
                        $num = 0;
                        foreach ($insurance_qty_arr as $i) {
                            $num += $i['insurance_qty'];
                        }
                        if ($num != $shrtg_qty) {
                            $fail('Tổng SL chưa bằng thiếu');
                        }
                    }
                },
                'products.*.insurance_process' => 'required|array',
                // 'products.*.insurance_process.*.insurance_plan_id' => 'required',
                // 'products.*.insurance_process.*.insurance_qty' => function ($attribute, $value, $fail) use ($request) {
                //     if (!$value) {
                //         $fail('Nhập số lớn hơn 0');
                //     } elseif($value < 1) {
                //         $fail('Nhập số lớn hơn 0');
                //     } else {
                //         $position = strpos($attribute, '.insurance_process');
                //         // Cắt chuỗi từ đầu đến vị trí của ".insurance_process"
                //         $str = substr($attribute, 0, $position);
                //         $shrtg_qty = Arr::get($request->all(), $str . '.shrtg_qty');
                //         // Lấy mảng
                //         $insurance_qty_arr = Arr::get($request->all(), $str . '.insurance_process');
                //         $num = 0;
                //         foreach ($insurance_qty_arr as $i) {
                //             $num += $i['insurance_qty'];
                //         }
                //         if ($num != $shrtg_qty) {
                //             $fail('Tổng SL chưa bằng thiếu');
                //         }
                //     }
                // },
                'products.*.supplier_process' => 'required|array',
                'products.*.supplier_process.*.insurance_plan_id' => 'required',
                'products.*.supplier_process.*.insurance_qty' => function ($attribute, $value, $fail) use ($request) {
                    if (!$value) {
                        $fail('Nhập số lớn hơn 0');
                    } elseif($value < 1) {
                        $fail('Nhập số lớn hơn 0');
                    } else {
                        $position = strpos($attribute, '.supplier_process');
                        // Cắt chuỗi từ đầu đến vị trí của ".supplier_process"
                        $str = substr($attribute, 0, $position);
                        $shrtg_qty = Arr::get($request->all(), $str . '.shrtg_qty');
                        // Lấy mảng
                        $insurance_qty_arr = Arr::get($request->all(), $str . '.supplier_process');
                        $num = 0;
                        foreach ($insurance_qty_arr as $i) {
                            $num += $i['insurance_qty'];
                        }
                        if ($num != $shrtg_qty) {
                            $fail('Tổng SL chưa bằng thiếu');
                        }
                    }
                },
                //'department_group.*.province.*.department.*.department_detail' => 'required|array|min:1',
            ];
        }

        if ($request->insurance_company) {
            $rule['template_insurance_id'] = 'required';
            $rule['template_insurance'] = 'required';
            $rule['products.*.insurance_request.*.insurance_plan_id'] = 'required';
            if ($object->status != InventoryDiscrepancyHandlingImport::DANG_TAO) {
                $rule['products.*.insurance_process.*.insurance_plan_id'] = 'required';
                //$rule['products.*.insurance_process.*.insurance_qty'] = 'required';
            }

        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Lập phiếu xử lý hàng thiếu thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        $message = "Yêu cầu lưu thành công! Yêu cầu cần được gửi để được xử lý";
        try {
            $input = $request->all();
            $object->status = $request->status;
            $object->exc_shortage_warehouse_import_id = $request->exc_shortage_warehouse_import_id;
            $object->warehouse_import_id = $request->warehouse_import_id;
            $object->warehouse_import_code = $request->warehouse_import_code;
            $object->supplier_id = $request->supplier_id;
            $object->note = $request->note;
            $object->type = $request->type;
            $object->warehouse_import_request_id = $request->warehouse_import_request_id;
            $object->product_import_request_id = $request->product_import_request_id;
            $object->product_import_request_code = $request->product_import_request_code;
            $object->inland_buy_contract_new_id = $request->inland_buy_contract_new_id;
            $object->inland_buy_contract_new_code = $request->inland_buy_contract_new_code;
            $object->invoice2_id = $request->invoice2_id;
            $object->invoice2_code = $request->invoice2_code;
            $object->template_supplier_id = $request->template_supplier_id;
            $object->lang2 = $request->lang2;
            $object->template_supplier = $request->template_supplier;
            $object->template_insurance_id = $request->template_insurance_id;
            $object->lang3 = $request->lang3;
            $object->template_insurance = $request->template_insurance;
            $object->insurance_company = $request->insurance_company;
            $object->insurance = $request->insurance;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'inventory_discrepancy_handling');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();
            $object->syncProducts($request->products, $dataOld);
            if ($object->status == InventoryDiscrepancyHandlingImport::DA_GUI_NCC) {
                // $content = "Bạn có một phiếu báo thừa thiếu gữi NCC từ " . auth()->user()->fullname;
                // $url = route("inventory.discrepancy.show", $object->id, false);
                // $message = "Yêu cầu phiếu báo hàng thiếu đã được gửi!";
                // NotificationHelper::sendNotifyWithPermission('Quản lý phiếu xử lý thừa thiếu nhập kho', $url, $content, true);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }

            if ($object->status == InventoryDiscrepancyHandlingImport::CHO_DUYET) {
                $content = "Bạn có một phiếu báo xử lý hàng thiếu cần duyệt từ " . auth()->user()->fullname;
                $url = route("inventory.discrepancy.show", $object->id, false);
                $message = "Yêu cầu phiếu báo hàng thiếu đã được gửi!";
                NotificationHelper::sendNotifyWithPermission('Duyệt phiếu xử lý hàng thiếu nhập kho', $url, $content, true);
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->save();
            }

            if ($object->status == InventoryDiscrepancyHandlingImport::DA_DUYET) {
                $object->received_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->approved_time = Carbon::now()->format('Y-m-d H:i:s');
                $object->approved_by = auth()->user()->id;
                $products = $object->products;
                $flag = false;
                foreach ($products as $p) {
                    $supplierRequest = $p->supplier_request;
                    foreach ($supplierRequest as $s) {
                        if ($s->insurance_plan_id == 1) {
                            $flag = true;
                        }
                    }
                }
                if ($flag === true) {
                    $object->accounting = InventoryDiscrepancyHandlingImport::CHO_HACH_TOAN_BS;
                }
                $object->save();
            }

            // Chuyển trạng thai phiếu báo hàng thừa thiếu nhập kho
            $exc_shortage_warehouse_import = ExcShortageWarehouseImport::find($request->exc_shortage_warehouse_import_id);
            if ($exc_shortage_warehouse_import) {
                $exc_shortage_warehouse_import->status = ExcShortageWarehouseImport::DA_DUYET;
                $exc_shortage_warehouse_import->save();
            }
            DB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
            return $this->responseErrors('Lập phiếu xử lý hàng thiếu thất bại!');
        }
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = InventoryDiscrepancyHandlingImport::findOrFail($id);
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

    public function cancelApprove($id)
    {
        DB::beginTransaction();
        try {
            $object = InventoryDiscrepancyHandlingImport::findOrFail($id);
            if (!$object->canCancelApprove()) {
                return $this->responseErrors('Không có quyền hủy duyệt');
            }
            $object->status = InventoryDiscrepancyHandlingImport::DANG_TAO;
            $object->save();

            $url = route('inventory.discrepancy.show', $object->id, false);
            $content = 'Phiếu xử lý thiếu đã bị hủy duyệt';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            DB::commit();
            return $this->responseSuccess($object, 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollback();
            return $this->responseErrors($e, 'Có lỗi xảy ra');
        }

    }

    public function approve(Request $request, $id)
    {
        $object = InventoryDiscrepancyHandlingImport::findOrFail($id);
        if (!$object->canView()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $rule = [
            'status' => 'required|numeric',
        ];

        if ($request->status == InventoryDiscrepancyHandlingImport::KHONG_DUYET) {
            $rule = array_merge($rule, [
                'approve_comment' => 'required'
            ]);
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        $message = 'Thao tác thành công';
        DB::beginTransaction();
        try {
            $status = $request->status;
            $object->status = $status;
            $url = route("inventory.discrepancy.show", $object->id, false);

            if ($request->status == InventoryDiscrepancyHandlingImport::DA_DUYET) {
                $object->approved_by = auth()->user()->id;
                $object->approve_comment = $request->approve_comment;
                $products = $object->products;
                $flag = false;
                foreach ($products as $p) {
                    $supplierRequest = $p->supplier_request;
                    foreach ($supplierRequest as $s) {
                        if ($s->insurance_plan_id == 1) {
                            $flag = true;
                        }
                    }
                }
                if ($flag === true) {
                    $object->accounting = InventoryDiscrepancyHandlingImport::CHO_HACH_TOAN_BS;
                }
                $object->approved_time = Carbon::now()->format('Y-m-d H:i:s');
                $content = "Phiểu báo hàng thừa nhập kho đã được duyệt bởi " . auth()->user()->fullname . "</b>";

                NotificationHelper::sendNotify($object->created_by, $url, $content, auth()->user()->id);
            }

            if ($request->status == InventoryDiscrepancyHandlingImport::KHONG_DUYET) {
                $object->status = InventoryDiscrepancyHandlingImport::KHONG_DUYET;
                if($request->approve_comment){
                    $object->approve_comment = $request->approve_comment;
                }
                $content = "Phiểu báo hàng thừa nhập kho không được duyệt bởi " . auth()->user()->fullname . "</b>";

                NotificationHelper::sendNotify($object->created_by, $url, $content, auth()->user()->id);
            }
            $object->save();
            DB::commit();
            return $this->responseSuccess('', $message);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        $object = InventoryDiscrepancyHandlingImport::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $objects = InventoryDiscrepancyHandlingImport::getDataForEdit($id);
        $employees = Employee::getAll();
        $supplies = Supplier::getForSelect();
        $supplier_request = [
            [
                'id' => 1,
                'name' => 'Trả tiền'
            ],
            [
                'id' => 2,
                'name' => 'Trả hàng'
            ],
            [
                'id' => 3,
                'name' => 'Từ chối'
            ]
        ];
        $insurance_request = [
            [
                'id' => 1,
                'name' => 'Trả tiền'
            ],
            [
                'id' => 2,
                'name' => 'Từ chối'
            ]
        ];
        $ids = InventoryDiscrepancyHandlingImport::select('exc_shortage_warehouse_import_id')->groupBy('exc_shortage_warehouse_import_id')->pluck('exc_shortage_warehouse_import_id')->toArray();
        $status = $objects->status;
        return view('inventory.discrepancy.show', compact(['employees', 'supplies', 'supplier_request', 'insurance_request', 'status', 'objects', 'ids']));
    }

    public function delete($id)
    {
        $object = InventoryDiscrepancyHandlingImport::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa phiếu xử lý hàng thiếu!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        InventoryDiscrepancyHandlingImportProduct::where('inventory_discrepancy_handling_import_id', $object->id)->delete();
        InventoryDiscrepancyHandlingImportProductPlan::where('inventory_discrepancy_handling_import_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('inventory.discrepancy.index')->with($message);
    }

    function summaryReturnProduct() {
        $from_date = Carbon::now()->format('01/01/Y');
        $to_date = Carbon::now()->format('d/m/Y');
        return view('inventory.discrepancy.report.summary_return_product', compact(['from_date', 'to_date']));
    }

    function summaryReturnProductSearchData(Request $request) {
        $json = new stdClass();
        $json->success = true;
        $json->draw = $request->draw;
        $results = InventoryDiscrepancyHandlingImport::searchBySummary($request);
        $results = $results->paginate($request->per_page, '', 'page', $request->current_page);
        if (!$results) {
            $json->success = false;
        }
        $json->data = $results;
        return Response::json($json);
    }

    public function getDataForContract(Request $request) {
        $data = InventoryDiscrepancyHandlingImport::getDataForContract($request)->get();

        if ($request->type_get_all == 'false') {
            $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);
        } else {
            $paginate = $data;
        }

        return $this->responseSuccess($paginate);
    }
}
