<?php

namespace App\Http\Controllers\Common;


use App\ExcelExports\DeliveryContractDetailExcel;

use App\ExcelImports\DeliveryContractDetailImport;
use App\Helpers\CmcS3Helper;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\DeliveryContract;
use App\Model\Common\DeliveryContract as ThisModel;
use App\Model\Common\Fuel;
use App\Model\Common\PriceListValidDelivery;
use App\Model\Common\TanPhatDeliveryVehiclePayload;
use App\Model\Common\TanPhatDeliveryVehiclePayloadRoad;
use App\Model\Warehouse\Warehouse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\HeadingRowImport;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use Response;
use App\Model\Common\Drive;
use App\Model\Common\DeliveryContractHasWarehouse;
use App\Model\Common\DeliveryContractVehiclePayloadRoad;
use App\Model\Common\DeliveryCostSummaryQuotation;
use App\Model\Common\Vehicle;
use App\Model\Common\CompanyAccount;
use App\Model\Sale\Supplier;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;

class DeliveryContractController extends Controller
{
    use ResponseTrait;
    protected $view = 'common.delivery_contracts';

    public function index()
    {
        return view($this->view.'.index');
    }

    public function all()
    {
        return view($this->view.'.all');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                $result = '<a href="'. route('deliveryContract.show', $object->id)  .'">'.$object->code.'</a>';
                if ($object->type == ThisModel::PHU_LUC) {
                    $result .= '<div><small><i>Phụ lục cho hợp đồng <a href="'.route('deliveryContract.show', $object->parent_contract->id).'">'.$object->parent_contract->code.'</a></i></small></div>';
                }
                return $result;
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canAnnex()) $result = $result.' <a href="'.route('deliveryContract.annex').'?contract_id='.$object->id.'" title="Tạo phụ lục" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo phụ lục</a>';
                if ($object->canEdit()) $result = $result.' <a href="'.route('deliveryContract.edit', $object->id).'" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                if ($object->canAnnexEdit()) $result = $result.' <a href="'.route('deliveryContract.annexEdit', $object->id).'" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                if ($object->canDelete()) $result = $result. '<a href="'. route('deliveryContract.delete', $object->id) .'" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                if ($object->canDelete()) $result = $result. '<a href="'. route('deliveryContract.delete', $object->id) .'" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                $result = $result.' <a href="'.route('deliveryContract.print', $object->id).'" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In</a>';
				$result = $result.' <a href="'.route('deliveryContract.printList', $object->id).'" title="In bảng kê" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In bảng kê</a>';
				$result = $result.' <a href="'.route('deliveryContract.exportList', $object->id).'" title="In bảng kê" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Xuất bảng kê</a>';
                $result = $result. '</div></div>';
                return $result;
            })
            ->editColumn('supplier', function ($object) {
                return $object->supplier ? $object->supplier->fullname : '';
            })
            ->editColumn('warehouses', function ($object) {
                return $object->warehouses_name;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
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
            ->editColumn('status', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($object->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($object->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($object->status == 0) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                } else if ($object->status == 4) {
                    return '<span class="bg-danger status-span">Đóng</span>';
                }

            })
            ->addIndexColumn()
            ->rawColumns(['code', 'action', 'status'])
            ->make(true);
    }

    public function create(Request $request)
    {
          $priceListValidDelivery = PriceListValidDelivery::query()->latest()->get();

          return view($this->view.'.create', compact('priceListValidDelivery'));
    }

    public function edit($id)
    {
        try {
            $priceListValidDelivery = PriceListValidDelivery::query()->latest()->get();
            $object = ThisModel::getDataForEdit($id);

            if (!$object->canEdit()) return view('not_found');

            return view($this->view.'.edit', compact(['object', 'priceListValidDelivery']));
        }catch (\Exception $exception) {
            dd($exception->getMessage());
        }

    }

    public function annex()
    {
        return view($this->view.'.annex', compact([]));
    }

    public function annexEdit($id)
    {
        $object = ThisModel::getDataForEdit($id);

        if (!$object->canAnnexEdit()) return view('not_found');

        return view($this->view.'.annex_edit', compact(['object']));
    }

    public function show($id)
    {
        $priceListValidDelivery = PriceListValidDelivery::query()->latest()->get();

        $object = ThisModel::getDataForShow($id);

        return view($this->view.'.show', compact(['object', 'priceListValidDelivery']));
    }

    public function getDataForAnnex($id)
    {
        $json = new stdClass();
        $object = ThisModel::find($id);
        if (!$object->canAnnex()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        }
        $json->success = true;
        $json->data = ThisModel::getDataForAnnex($id);
        return Response::json($json);
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
        $rule = [
            'supplier_id' => 'required|exists:customers,id',
            'company_account_id' => 'required|exists:company_accounts,id',
            'price_list_valid_id' => 'required',
//            'warehouses' => 'required|array|min:1|max:20',
//            'warehouses.*' => 'required|exists:warehouses,id',
            'min_extra_km' => 'required|numeric|min:0|max:999999',
//            'vehicles' => 'required|array|min:1|max:99',
            'vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
            'vehicles.*.payloads' => 'required|array|min:1|max:99',
            'vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
            'vehicles.*.payloads.*.extra_price' => 'required|numeric|min:0|max:999999999',
            'vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
            'vehicles.*.payloads.*.roads.*.cost' => 'required|numeric|min:0|max:999999999',
//            'roads' => 'required|array|min:1|max:999',
            'roads.*.road_id' => 'required|exists:roads,id',
            'roads.*.km' => 'required|numeric|min:1|max:999999999',
            'attachments' => 'nullable|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
            'status' => 'required|in:2,3',
            'template' => 'required'
        ];

        $json = new stdClass();

        $supplier = Supplier::find($request->supplier_id);
        if($supplier) {
            if ($supplier->type == Supplier::CA_NHAN) {
                $rule = array_merge($rule, [
                    'identity_card_number' => 'required',
                    'identity_card_date' => 'required|date',
                    'identity_card_place' => 'required|exists:provinces,id',
                ]);
            } else if ($supplier->type == Supplier::TO_CHUC) {
                $rule = array_merge($rule, [
                    'tax_code' => 'required',
                    'deputy_id' => 'required',
                    'deputy_name' => 'required',
                    'deputy_role' => 'required',
                ]);
            }
        }


        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'supplier_id.required' => 'Bắt buộc phải chọn',
                'supplier_id.exists' => 'Không hợp lệ',
                'warehouses.required' => 'Bắt buộc phải chọn',
                'warehouses.min' => 'Bắt buộc phải chọn',
                'min_extra_km.required' => 'Bắt buộc phải nhập',
                'vehicles.required' => 'Bắt buộc phải chọn',
                'vehicles.min' => 'Bắt buộc phải chọn',
                'vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.extra_price.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.*.cost.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.*.cost.min' => 'Bắt buộc phải nhập',
                'roads.required' => 'Bắt buộc phải chọn',
                'roads.min' => 'Bắt buộc phải chọn',
                'roads.*.road_id.required' => 'Bắt buộc phải chọn',
                'roads.*.km.required' => 'Bắt buộc phải nhập',
                'roads.*.km.min' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->code = randomString(5);
            $object->supplier_id = $request->supplier_id;
            $object->min_extra_km = $request->min_extra_km;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->template = $request->template;
            $object->type = ThisModel::HOP_DONG;
            $object->price_list_valid_id = $request->price_list_valid_id;

            $company_account = CompanyAccount::findOrFail($request->company_account_id);
            $object->company_account_id = $request->company_account_id;
            $object->company_account_number = $company_account->account_number;
            $object->company_account_name = $company_account->account_name;
            $object->company_bank_name = $company_account->bank_name;
            $object->company_bank_branch = $company_account->bank_branch;

            if ($object->supplier->type == Supplier::CA_NHAN) {
                $object->identity_card_number = $request->identity_card_number;
                $object->identity_card_date = $request->identity_card_date;
                $object->identity_card_place = $request->identity_card_place;
            } else if ($object->supplier->type == Supplier::TO_CHUC) {
                $object->tax_code = $request->tax_code;
                $object->deputy_id = $request->deputy_id;
                $object->deputy_name = $request->deputy_name;
                $object->deputy_role = $request->deputy_role;
            }
            $object->supplier_address = $object->supplier->address;
            $object->supplier_account_number = $object->supplier->account_number;
            $object->supplier_bank = $object->supplier->bank_name ? $object->supplier->bank_name." - Chi nhánh ".$object->supplier->bank_branch : '';

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();
//            $object->warehouses()->sync($request->warehouses);
//            $object->syncDetails($request->vehicles, $request->roads);


            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Lưu thành công. Bạn cần gửi để hợp đồng được duyệt!";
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
        $json = new stdClass();

        if (!$object->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền!";
            return Response::json($json);
        }

		$rule = [
			'company_account_id' => 'required|exists:company_accounts,id',
            'price_list_valid_id' => 'required',
//			'warehouses' => 'required|array|min:1|max:20',
//			'warehouses.*' => 'required|exists:warehouses,id',
			'min_extra_km' => 'required|numeric|min:0|max:999999',
//			'vehicles' => 'required|array|min:1|max:99',
//			'vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
//			'vehicles.*.payloads' => 'required|array|min:1|max:99',
//			'vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
//			'vehicles.*.payloads.*.extra_price' => 'required|numeric|min:0|max:999999999',
//			'vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
//			'vehicles.*.payloads.*.roads.*.cost' => 'required|numeric|min:0|max:999999999',
//			'roads' => 'required|array|min:1|max:999',
//			'roads.*.road_id' => 'required|exists:roads,id',
//			'roads.*.km' => 'required|numeric|min:1|max:999999999',
			'attachments' => 'nullable|array|min:1',
			'attachments.*' => 'required|file|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
			'status' => 'required|in:2,3',
			'template' => 'required'
		];

		$supplier = $object->supplier;
		if ($supplier->type == Supplier::CA_NHAN) {
			$rule = array_merge($rule, [
				'identity_card_number' => 'required',
				'identity_card_date' => 'required|date',
				'identity_card_place' => 'required|exists:provinces,id',
			]);
		} else if ($supplier->type == Supplier::TO_CHUC) {
			$rule = array_merge($rule, [
				'tax_code' => 'required',
				'deputy_id' => 'required',
				'deputy_name' => 'required',
				'deputy_role' => 'required',
			]);
		}

        $validate = Validator::make(
            $request->all(),
            $rule,
            [
                'warehouses.required' => 'Bắt buộc phải chọn',
                'warehouses.min' => 'Bắt buộc phải chọn',
                'min_extra_km.required' => 'Bắt buộc phải nhập',
                'vehicles.required' => 'Bắt buộc phải chọn',
                'vehicles.min' => 'Bắt buộc phải chọn',
                'vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.extra_price.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.*.cost.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.*.cost.min' => 'Bắt buộc phải nhập',
                'roads.required' => 'Bắt buộc phải chọn',
                'roads.min' => 'Bắt buộc phải chọn',
                'roads.*.road_id.required' => 'Bắt buộc phải chọn',
                'roads.*.km.required' => 'Bắt buộc phải nhập',
                'roads.*.km.min' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ]
        );


        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->min_extra_km = $request->min_extra_km;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->template = $request->template;
            $object->price_list_valid_id = $request->price_list_valid_id;

			$company_account = CompanyAccount::findOrFail($request->company_account_id);
			$object->company_account_id = $request->company_account_id;
            $object->company_account_number = $company_account->account_number;
            $object->company_account_name = $company_account->account_name;
            $object->company_bank_name = $company_account->bank_name;
            $object->company_bank_branch = $company_account->bank_branch;
            $object->supplier_id = $request->supplier_id;

			if ($object->supplier->type == Supplier::CA_NHAN) {
				$object->identity_card_number = $request->identity_card_number;
				$object->identity_card_date = $request->identity_card_date;
				$object->identity_card_place = $request->identity_card_place;
			} else if ($object->supplier->type == Supplier::TO_CHUC) {
				$object->tax_code = $request->tax_code;
				$object->deputy_id = $request->deputy_id;
				$object->deputy_name = $request->deputy_name;
				$object->deputy_role = $request->deputy_role;
			}
			$object->supplier_address = $object->supplier->address;
			$object->supplier_account_number = $object->supplier->account_number;
			$object->supplier_bank = $object->supplier->bank_name ? $object->supplier->bank_name." - Chi nhánh ".$object->supplier->bank_branch : '';

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();
//            $object->warehouses()->sync($request->warehouses);
//            $object->syncDetails($request->vehicles, $request->roads);

            $json->success = true;
            if ($object->status == 3) {
                $json->message = "Lưu thành công. Bạn cần gửi để hợp đồng được duyệt!";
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

    public function annexStore(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'parent_contract_id' => 'required|exists:delivery_contracts,id',
                'min_extra_km' => 'required|numeric|min:0|max:999999',
                'vehicles' => 'required|array|min:1|max:99',
                'vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
                'vehicles.*.payloads' => 'required|array|min:1|max:99',
                'vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
                'vehicles.*.payloads.*.extra_price' => 'required|numeric|min:0|max:999999999',
                'vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
                'vehicles.*.payloads.*.roads.*.cost' => 'required|numeric|min:0|max:999999999',
                'roads' => 'required|array|min:1|max:999',
                'roads.*.road_id' => 'required|exists:roads,id',
                'roads.*.km' => 'required|numeric|min:1|max:999999999',
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
                'status' => 'required|in:2,3',
                'template' => 'required'
            ],
            [
                'min_extra_km.required' => 'Bắt buộc phải nhập',
                'vehicles.required' => 'Bắt buộc phải chọn',
                'vehicles.min' => 'Bắt buộc phải chọn',
                'vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.extra_price.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.*.cost.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.*.cost.min' => 'Bắt buộc phải nhập',
                'roads.required' => 'Bắt buộc phải chọn',
                'roads.min' => 'Bắt buộc phải chọn',
                'roads.*.road_id.required' => 'Bắt buộc phải chọn',
                'roads.*.km.required' => 'Bắt buộc phải nhập',
                'roads.*.km.min' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }

        $parent = ThisModel::find($request->parent_contract_id);
        if (!$parent->canAnnex()) {
            $json->success = false;
            $json->message = "Không có quyền!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->code = randomString(5);
            $object->parent_contract_id = $request->parent_contract_id;
            $object->supplier_id = $parent->supplier_id;
            $object->min_extra_km = $request->min_extra_km;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->template = $request->template;
            $object->type = ThisModel::PHU_LUC;

			$object->company_account_id = $parent->company_account_id;
            $object->company_account_number = $parent->company_account_number;
            $object->company_account_name = $parent->company_account_name;
            $object->company_bank_name = $parent->company_bank_name;
            $object->company_bank_branch = $parent->company_bank_branch;
			$object->identity_card_number = $parent->identity_card_number;
			$object->identity_card_date = $parent->identity_card_date;
			$object->identity_card_place = $parent->identity_card_place;
			$object->tax_code = $parent->tax_code;
			$object->deputy_id = $parent->deputy_id;
			$object->deputy_name = $parent->deputy_name;
			$object->deputy_role = $parent->deputy_role;
			$object->supplier_address = $parent->supplier_address;
			$object->supplier_account_number = $parent->supplier_account_number;
			$object->supplier_bank = $parent->supplier_bank;


            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            $object->generateCode();
            $warehouses = DeliveryContractHasWarehouse::where('delivery_contract_id', $parent->id)->pluck('warehouse_id')->toArray();
            $object->warehouses()->sync($warehouses);
            $object->syncDetails($request->vehicles, $request->roads);

            $json->success = true;

            if ($object->status == 3) {
                $json->message = "Lưu thành công. Bạn cần gửi để phụ lục hợp đồng được duyệt!";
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

    public function annexUpdate(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();

        if (!$object->canAnnexEdit()) {
            $json->success = false;
            $json->message = "Không có quyền!";
            return Response::json($json);
        }

        $validate = Validator::make(
            $request->all(),
            [
                'min_extra_km' => 'required|numeric|min:0|max:999999',
                'vehicles' => 'required|array|min:1|max:99',
                'vehicles.*.vehicle_category_id' => 'required|exists:vehicle_categories,id',
                'vehicles.*.payloads' => 'required|array|min:1|max:99',
                'vehicles.*.payloads.*.vehicle_payload_id' => 'required|exists:vehicle_payloads,id',
                'vehicles.*.payloads.*.extra_price' => 'required|numeric|min:0|max:999999999',
                'vehicles.*.payloads.*.roads' => 'required|array|min:1|max:2000',
                'vehicles.*.payloads.*.roads.*.cost' => 'required|numeric|min:0|max:999999999',
                'roads' => 'required|array|min:1|max:999',
                'roads.*.road_id' => 'required|exists:roads,id',
                'roads.*.km' => 'required|numeric|min:1|max:999999999',
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpg,png,jpeg,docx,xls,xlsx',
                'status' => 'required|in:2,3',
                'template' => 'required'
            ],
            [
                'min_extra_km.required' => 'Bắt buộc phải nhập',
                'vehicles.required' => 'Bắt buộc phải chọn',
                'vehicles.min' => 'Bắt buộc phải chọn',
                'vehicles.*.vehicle_category_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.vehicle_payload_id.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.extra_price.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.required' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.min' => 'Bắt buộc phải chọn',
                'vehicles.*.payloads.*.roads.*.cost.required' => 'Bắt buộc phải nhập',
                'vehicles.*.payloads.*.roads.*.cost.min' => 'Bắt buộc phải nhập',
                'roads.required' => 'Bắt buộc phải chọn',
                'roads.min' => 'Bắt buộc phải chọn',
                'roads.*.road_id.required' => 'Bắt buộc phải chọn',
                'roads.*.km.required' => 'Bắt buộc phải nhập',
                'roads.*.km.min' => 'Bắt buộc phải nhập',
                'attachments.required' => 'Bắt buộc phải chọn',
                'attachments.min' => 'Bắt buộc phải chọn',
                'attachments.*.required' => 'Bắt buộc phải chọn',
                'attachments.*.file' => 'Không hợp lệ',
                'attachments.*.mimes' => 'Không hợp lệ',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->min_extra_km = $request->min_extra_km;
            $object->note = $request->note;
            $object->status = $request->status;
            $object->template = $request->template;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'delivery_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();
            $object->syncDetails($request->vehicles, $request->roads);

            $json->success = true;
            if ($object->status == 3) {
                $json->message = "Lưu thành công. Bạn cần gửi để phụ lục hợp đồng được duyệt!";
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

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        $object->status = 0;
        $object->save();
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('deliveryContract.index')->with($message);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit() && !$object->canAnnexEdit()) {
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

    public function approve(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }

        $rule = [
            'status' => 'required|in:1,3'
        ];

        if ($request->status == 3) {
            $rule = array_merge($rule, [
                'approver_comment' => 'required',
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rule,
            []
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->approver_id = Auth::user()->id;
            $object->approved_time = Carbon::now();
            $object->approver_comment = $request->approver_comment;
            $object->status = $request->status;

            $object->save();

            // nếu duyệt hợp đồng, đổi status tất cả hợp đồng (+phu lục) còn lại về status đã đóng (=4)
            // check thêm điều kiện chỉ đóng với các hợp đồng cùng kho
            if($request->status == 1) {
                $object->closeContract();
            }
            //

            $json->success = true;
            $json->message = "Thao tác thành công!";

            $object->approve();

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function updateWarehouse(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();

        if (!$object->canUpdateWarehouse()) {
            $json->success = false;
            $json->message = "Không có quyền!";
            return Response::json($json);
        }

        $validate = Validator::make(
            $request->all(),
            [
                'warehouses' => 'required|array|min:1|max:20',
                'warehouses.*' => 'required|exists:warehouses,id',
            ],
            [
                'warehouses.min' => 'Bắt buộc phải chọn',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $object->warehouses()->sync($request->warehouses);

            $json->success = true;
            $json->message = "Thao tác thành công!";

            if($object->annexes()->count() > 0) {
                // sync kho cho các phụ lục
                foreach ($object->annexes as $annex) {
                    $annex->warehouses()->sync($request->warehouses);
                }
            }

            // check đóng các hợp đồng có cùng kho xuất phát
            $object->closeContract($request->warehouses);
            //

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function print(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $template = $object->print_template;
        return view('print', compact('template'));
    }

	public function printList(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $template = $object->print_list_template;
        return view('print', compact('template'));
    }

    public function exportList(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        $result['CHI_TIET'] = $object->details_table;

        return (new DeliveryContractDetailExcel())
            ->forData($result, $object)
            ->download('chi_tiet_hop_dong_van_chuyen.xlsx');
    }

    public function calculateDeliveryCost (Request $request) {
        $road_id = $request->get('road_id');
        if (!$road_id) return $this->responseSuccess(['price' => 0, 'vehicle_categories' => []]);
        $warehouse_ids = Warehouse::getWarehousesByCurrentUser()->pluck('id')->toArray();

        // lấy id delivery contract status đã duyệt
        $deliveryContractActive = DeliveryContract::active()->pluck('id')->toArray();

        $query1 = DeliveryContractVehiclePayloadRoad::query()
            ->select(['road_id', 'vehicle_category_id', 'vehicle_categories.name as c_name', 'vehicle_payload_id',
                'vehicle_payloads.name as p_name', 'km', 'cost', DB::raw('"supplier" as type')])
            ->join('vehicle_payloads', 'vehicle_payloads.id', '=', 'delivery_contract_vehicle_payload_roads.vehicle_payload_id')
            ->join('vehicle_categories', 'vehicle_categories.id', '=', 'delivery_contract_vehicle_payload_roads.vehicle_category_id')
            ->join('delivery_contract_has_warehouses', 'delivery_contract_has_warehouses.delivery_contract_id', '=', 'delivery_contract_vehicle_payload_roads.delivery_contract_id')
            ->where('road_id', $road_id)
            ->whereIn('delivery_contract_vehicle_payload_roads.delivery_contract_id', $deliveryContractActive)
            ->whereIn('warehouse_id', $warehouse_ids);

        // lấy trọng tải, loại xe từ tanphat_ct
//        $query2 = TanPhatDeliveryVehiclePayloadRoad::query()->select(['road_id', 'vehicle_category_id', 'vehicle_categories.name as c_name', 'vehicle_payload_id', 'vehicle_payloads.name as p_name', 'km',
//            'road_cost as cost', DB::raw('"tanphat" as type')])
//            ->join('vehicle_payloads', 'vehicle_payloads.id', '=', 'tan_phat_delivery_vehicle_payload_roads.vehicle_payload_id')
//            ->join('vehicle_categories', 'vehicle_categories.id', '=', 'tan_phat_delivery_vehicle_payload_roads.vehicle_category_id')
//            ->join('tan_phat_delivery_has_warehouses', 'tan_phat_delivery_has_warehouses.tan_phat_delivery_id', '=', 'tan_phat_delivery_vehicle_payload_roads.tan_phat_delivery_id')
//            ->where('road_id', $road_id)
//            ->whereIn('warehouse_id', $warehouse_ids);

        if ($vehicle_category_id = $request->get('vehicle_category_id')) {
            $query1->where('vehicle_category_id', $vehicle_category_id);
//            $query2->where('vehicle_category_id', $vehicle_category_id);
        }

        $rsl = $query1->groupBy(['road_id', 'vehicle_category_id', 'c_name', 'vehicle_payload_id', 'p_name', 'km', 'cost'])
            ->orderBy('cost', 'DESC')->get();

        return $this->responseSuccess($rsl);
    }

    public function calculateShippingCost(Request $request) {
        $item = null;
        $fuels_max_price = Fuel::query()->get()->max('price');

        $items = collect($request->items)->map(function ($item) {
            return (object) $item;
        });

        if($items->isNotEmpty()) {
            $items = $items->map(function ($item) use ($fuels_max_price) {
                if($item->type == 'tanphat') {
                    $tanPhatDeliveryVehiclePayloadRoad = TanPhatDeliveryVehiclePayloadRoad::query()->where([
                        'vehicle_category_id' => $item->vehicle_category_id,
                        'vehicle_payload_id' => $item->vehicle_payload_id,
                        'road_id' => $item->road_id,
                    ])->first();
                    $parent = TanPhatDeliveryVehiclePayload::query()->where('id', $tanPhatDeliveryVehiclePayloadRoad->parent_id)->first();
                    $item->cost = round (($item->km * ($parent->driver_salary + $parent->depreciation
                            + $parent->bribery_cost)) + ($item->km * $parent->fuel * $fuels_max_price) + $tanPhatDeliveryVehiclePayloadRoad->road_cost);
                }
                return $item;
            })->sortByDesc('cost');

            $item = $items->first();
        }

        return $this->responseSuccess($item);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * hàm cảnh báo các hợp đồng, phụ lục vân chuyển sẽ bị đóng khi thêm mới hđ vận chuyển
     */
    public function checkCloseContract(Request $request) {
        return $this->responseSuccess($this->getCloseContracts($request));
    }

    public function getCloseContracts($request) {
        if($request->warehouses) {
            $quotation = DeliveryCostSummaryQuotation::find($request->delivery_cost_summary_quotation_id);
            $supplier = Supplier::find($quotation->supplier_id);
            $delivery_contracts_supplier = DeliveryContract::query()
                ->where('supplier_id', $supplier->id)
                ->get();
            $delivery_ids_close = array();

            // đóng nếu cùng kho
            foreach ($delivery_contracts_supplier as $d) {
                $ware_ids = $d->warehouses->pluck('id')->toArray();

                if((count(array_diff($request->warehouses, $ware_ids)) != count($request->warehouses)) ){
                    if($d->annexes()->count() > 0) {
                        array_push($delivery_ids_close, $d->id);
                        foreach ($d->annexes as $annex_close) {
                            array_push($delivery_ids_close, $annex_close->id);
                        }
                    } else {
                        array_push($delivery_ids_close, $d->id);
                    }
                }
            }


            return DeliveryContract::query()->with('employee_create.info')
                ->whereIn('id', $delivery_ids_close)
                ->where('status', '!=', 4)
                ->get();
        }

        return [];
    }

    public function importExcel(Request $request, $id) {
        $validate = Validator::make(
            $request->all(),
            [
                'import_file' => 'required|file|mimes:xlsx,xls',
            ],
            [
                'import_file.required' => 'Không được để trống',
                'import_file.file' => 'Không hợp lệ',
                'import_file.mimes' => 'Không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Import thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $deliveryContract = ThisModel::query()->find($id);

            $importFile = $request->file('import_file');
            // đọc 2 row đầu tiên để lấy về phương tiện và trọng tải
            HeadingRowFormatter::default('none');
            $headingsFirst = (new HeadingRowImport)->toArray($importFile);
            $headingsFirst = $headingsFirst[0][0];

            if($headingsFirst[0] !== 'Tuyến đường' && $headingsFirst[0] !== 'Số km') {
                $invalidRows[] = [
                    'type_error' => 'Cột không đúng thứ tự',
                    'row' => 1,
                    'details' => 'Cột không đúng thứ tự (thứ tự đúng: "Tuyến đường, Số km")',
                ];
                $json->success = false;
                $json->invalid_rows = $invalidRows;

                $json->message = "Xảy ra lỗi!";
                return Response::json($json);
            }

            $headingsSecond = (new HeadingRowImport(2))->toArray($importFile);
            $headingsSecond = $headingsSecond[0][0];

            $vehicles = [];
            $prevVehicle = null;

            foreach ($headingsFirst as $key => $title) {
                if ($key > 1) {
                    if ($title && $prevVehicle != $title) {
                        $prevVehicle = $title;
                    }

                    if (!isset($vehicles[$prevVehicle])) $vehicles[$prevVehicle] = [];
                    $vehicles[$prevVehicle][] = $headingsSecond[$key];
                }
            }

            HeadingRowFormatter::default();

            $import = new DeliveryContractDetailImport($deliveryContract, $vehicles);

            Excel::import($import, $request->file('import_file'));

            DB::commit();
            $json->success = true;
            $json->invalid_rows = ($import->getInvalidRows());
            $json->object = ThisModel::getDataForEdit($id);

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }
}
