<?php

namespace App\Http\Controllers\Warehouse;

use App\ExcelExports\CustomDeclarationReportExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\CustomDeclaration\CustomDeclarationStoreRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Currency;
use App\Model\Common\Company;
use Auth;

use Illuminate\Support\Facades\Redis;
use App\Model\Warehouse\CustomDeclaration as ThisModel;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;

use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Order\ImportExportType;
use App\Model\Order\Invoice2;
use App\Model\Order\RevenueCollectionAgency;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\CustomDeclaration;
use App\Model\Warehouse\CustomDeclarationCost;
use App\Model\Warehouse\CustomDeclarationProduct;
use App\Model\Warehouse\CustomDeclarationProductDetail;
use Google\Service\Dfareporting\Invoice;

class CustomDeclarationController extends Controller
{
    use ResponseTrait;

    protected $view = 'warehouse.custom_declarations';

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
                $html = '<div>
                <a href="'.route('customDeclaration.show', $object->id).'">'.$object->code.'</a>';
                if ($object->parent_id) {
                    $html .= '<div>
                        <i>Được tách từ: <a href="'.route('customDeclaration.show', $object->parent_id).'">'.$object->parent->code.'</a></i>
                    </div>';
                }
                $html .= '</div>';
                return $html;
            })
            ->editColumn('numbers', function ($object) {
                return '<a href="'.route('customDeclaration.show', $object->id).'">'.$object->numbers.'</a>';
            })
            ->editColumn('invoice2', function ($object) {
                return '<a href="'.route('invoice2.show', $object->invoice2->id).'">'.$object->invoice2->code.'</a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->info->department->code.' - '.$object->employee_create->fullname;
            })
            ->editColumn('supplier', function ($object) {
                if (!$object->supplier_id) return '';
                return $object->supplier_code.' - '.$object->supplier_name;
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
            })
			->editColumn('received_time', function ($object) {
                return $object->received_time ? Carbon::parse($object->received_time)->format("d/m/Y") : '';
            })
            ->editColumn('date', function ($object) {
                return $object->date ? Carbon::parse($object->date)->format("d/m/Y") : '';
            })
            ->editColumn('contract', function ($object) {
                return '<a href="'.route('buyContract2.show',$object->buy_contract2_id).'" >'.$object->buy_contract2_code.'</a>';
            })
            ->editColumn('approver_id', function ($object) {
                return $object->approver ? $object->approver->info->department->code.' - '.$object->approver->fullname : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ThisModel::STATUSES);
            })
            ->editColumn('status_cancel', function ($object) {
                return getStatus($object->status_cancel, ThisModel::STATUSES_CANCEL);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canEdit()) {
                    $result = $result.' <a href="'.route('customDeclaration.edit', $object->id).'" class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa </a>';
                }
                if ($object->canApprove()) {
                    $result = $result.' <a href="'.route('customDeclaration.show', $object->id).'" class="dropdown-item" title="Duyệt"><i class="fa fa-angle-right"></i> Duyệt </a>';
                }
                if ($object->canDelete()) {
                    $result = $result.' <a href="'.route('customDeclaration.delete', $object->id).'" class="dropdown-item delete" data-text="Việc xóa sẽ xóa toàn bộ các tờ khai còn lại của Invoice. Bạn có muốn tiếp tục?" title="Xóa"><i class="fa fa-angle-right"></i> Xóa </a>';
                }
                if ($object->canCancel()) {
                    $result = $result.' <a href="'.route('customDeclaration.show', $object->id).'" class="dropdown-item" title="Hủy"><i class="fa fa-angle-right"></i> Hủy </a>';
                }
                if ($object->canReturnTax()) {
                    $result = $result.' <a href="'.route('customDeclaration.show', $object->id).'" class="dropdown-item" title="Hủy"><i class="fa fa-angle-right"></i> Hoàn thuế </a>';
                }
                $result = $result.' <a href="'.route('customDeclaration.print', $object->id).'" class="dropdown-item" title="In" target="_blank"><i class="fa fa-angle-right"></i> In tờ khai </a>';
                $result = $result.' <a href="'.route('customDeclaration.printTranslation', $object->id).'" class="dropdown-item" title="In" target="_blank"><i class="fa fa-angle-right"></i> In bản dịch hàng </a>';
                $result = $result.' <a href="'.route('customDeclaration.exportTranslation', $object->id).'" class="dropdown-item" title="Xuất excel"><i class="fa fa-angle-right"></i> Xuất excel bản dịch hàng </a>';
                if ($object->canCopy()) {
                    $result = $result.' <a href="'.route('customDeclaration.create').'?copy_id='.$object->id.'" class="dropdown-item" title="Sao chép"><i class="fa fa-angle-right"></i> Sao chép </a>';
                }

                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action', 'contract', 'invoice2', 'status_cancel', 'numbers'])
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
        $split = CustomDeclaration::query()->where('parent_id', $id)->first() ? true : false;
        return view($this->view.'.edit', compact(['data', 'object', 'split']));
    }

    public function show(Request $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function showByNumber(Request $request, $number) {
        $object = ThisModel::where('numbers', $request->number)->first();
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($object->id);
        return view($this->view.'.show', compact(['data', 'object']));
    }

    public function store(CustomDeclarationStoreRequest $request) {
        $invoice2 = Invoice2::findOrFail($request->invoice2_id);
        if (!$invoice2->canCustomDeclaration() && !$request->copy_id) {
            return $this->responseErrors('Invoice không hợp lệ');
        }

        if ($request->copy_id) {
            $object = ThisModel::find($request->copy_id);
            if (!$object->canCopy()) {
                return $this->responseErrors('Không có quyền sao chép!');
            }
        }

        DB::beginTransaction();
        try {
            $company = auth()->user()->info->company;
            $products = [];
            if ($request->status == 1) {
                $products[] = $request->products;
            } else {
                $number_record = count($request->products);
                for ($i = 0; $i < $number_record; $i += $company->number_product_custom_declaration) {
                    $products[] = array_slice($request->products, $i, $company->number_product_custom_declaration);
                }
            }
            $parent_id = null;
            foreach ($products as $key => $product) {
                $object = new ThisModel();
                $object->code = randomString(20);
                $object->invoice2_id = $request->invoice2_id;
                $invoice2 = Invoice2::query()->find($request->invoice2_id);
                $object->invoice2_date = $invoice2->invoice_date;
                $object->invoice2_code = $invoice2->code;
                $object->date = $request->date;
                $object->buy_contract2_id = $request->buy_contract2_id;
                $object->buy_contract2_code = $request->buy_contract2_code;
                $object->supplier_id = $request->supplier_id;
                $supplier = Supplier::query()->find($request->supplier_id);
                $object->supplier_code = $supplier->code;
                $object->supplier_name = $supplier->fullname;
                $object->exchange_rate = $request->exchange_rate;
                if ($key == 0) {
                    $object->numbers = $request->numbers;
                }
                $object->number_first = $request->number_first;
                $object->tmp_number = $request->tmp_number;
                $object->revenue_unit_id = $request->revenue_unit_id;
                $revenue_unit = RevenueCollectionAgency::query()->find($object->revenue_unit_id);
                if ($revenue_unit) {
                    $object->revenue_unit_code = $revenue_unit->revenue_unit_code;
                    $object->revenue_unit_name = $revenue_unit->revenue_unit_name;
                }
                $object->treasury_id = $request->treasury_id;
                $treasury = Supplier::query()->find($object->treasury_id);
                if  ($treasury) {
                    $object->treasury_code = $treasury->code;
                    $object->treasury_name = $treasury->fullname;
                }
                $object->import_export_type_id = $request->import_export_type_id;
                $import_export_type = ImportExportType::query()->find($request->import_export_type_id);
                if ($import_export_type) {
                    $object->import_export_type_code = $import_export_type->code;
                    $object->import_export_type_name = $import_export_type->type_name;
                }
                $object->CO = $request->CO;
                $object->status = $request->status;
                $object->note = $request->note;
                $object->currency_id = $request->currency_id;
                $currency = Currency::query()->find($request->currency_id);
                $object->currency_name = $currency->name;

                $object->sum_supplier_cost = $request->sum_supplier_cost;
                $object->sum_foreign_cost_with_tax = $request->sum_foreign_cost_with_tax;
                $object->total = $request->total;
                if ($request->status == 7) {
                    $object->is_splited = 1;
                }

                $results = [];
                if ($request->attachments) {
                    $s3Client = new CmcS3Helper();
                    $results = $s3Client->putFiles($request->attachments, 'custom_declaration');
                }
                $results[] = $invoice2->attachments;
                $object->attachments = join(', ', $results);

                $object->save();
                $object->generateCode();
                $object->syncForeignCosts($request->foreign_costs);
                if ($key == 0) {
                    $object->type = ThisModel::PHIEU_GOC;
                    $parent_id = $object->id;
                } else {
                    $object->type = ThisModel::PHIEU_TACH;
                    $object->parent_id = $parent_id;
                }
                $object->save();
                $object->syncDetails($product);
                if ($object->status == ThisModel::DANG_TAO) {
                    $invoice2->status = 4;
                } else if ($object->status == ThisModel::CHO_DUYET || $object->status == ThisModel::TACH_TO_KHAI) {
                    $invoice2->status = 5;
                }
                $invoice2->save();
            }

            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update(CustomDeclarationStoreRequest $request, $id) {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền sửa yêu cầu này');
        }

        if ($object->status == ThisModel::TACH_TO_KHAI && $object->type == ThisModel::PHIEU_TACH) {
            $root = $object->parent;
            if ($request->number_first != $root->number_first) {
                return $this->responseErrors('Số tài khoản đầu tiên không khớp phiếu gốc!');
            }
        }
        DB::beginTransaction();
        try {
            $company = auth()->user()->info->company;
            $products = [];
            if ($object->status == 4 || $object->status == 7 || $request->status == 1) {
                $products[] = $request->products;
            } else {
                $number_record = count($request->products);
                for ($i = 0; $i < $number_record; $i += $company->number_product_custom_declaration) {
                    $products[] = array_slice($request->products, $i, $company->number_product_custom_declaration);
                }
            }
            $parent_id = $object->id;
            foreach ($products as $key => $product) {
                if ($key != 0) {
                    $object = new ThisModel();
                    $object->parent_id = $parent_id;
                    $object->type = ThisModel::PHIEU_TACH;
                    $object->code = randomString(20);
                }

                $object->invoice2_id = $request->invoice2_id;
                $invoice2 = Invoice2::query()->find($request->invoice2_id);
                $object->invoice2_date = $invoice2->invoice_date;
                $object->invoice2_code = $invoice2->code;
                $object->date = $request->date;
                $object->buy_contract2_id = $request->buy_contract2_id;
                $object->buy_contract2_code = $request->buy_contract2_code;
                $object->supplier_id = $request->supplier_id;
                $supplier = Supplier::query()->find($request->supplier_id);
                $object->supplier_code = $supplier->code;
                $object->supplier_name = $supplier->fullname;
                $object->exchange_rate = $request->exchange_rate;
                if ($key == 0) {
                    $object->numbers = $request->numbers;
                }
                $object->number_first = $request->number_first;
                $object->tmp_number = $request->tmp_number;
                $object->revenue_unit_id = $request->revenue_unit_id;
                $revenue_unit = RevenueCollectionAgency::query()->find($object->revenue_unit_id);
                if ($revenue_unit) {
                    $object->revenue_unit_code = $revenue_unit->revenue_unit_code;
                    $object->revenue_unit_name = $revenue_unit->revenue_unit_name;
                }
                $object->treasury_id = $request->treasury_id;
                $treasury = Supplier::query()->find($object->treasury_id);
                if ($treasury) {
                    $object->treasury_code = $treasury->code;
                    $object->treasury_name = $treasury->fullname;
                }
                $object->import_export_type_id = $request->import_export_type_id;
                $import_export_type = ImportExportType::query()->find($request->import_export_type_id);
                if ($import_export_type) {
                    $object->import_export_type_code = $import_export_type->code;
                    $object->import_export_type_name = $import_export_type->type_name;
                }
                $object->CO = $request->CO;
                $object->status = $request->status;
                $object->note = $request->note;
                $object->currency_id = $request->currency_id;
                $currency = Currency::query()->find($request->currency_id);
                $object->currency_name = $currency->name;

                $object->sum_supplier_cost = $request->sum_supplier_cost;
                $object->sum_foreign_cost_with_tax = $request->sum_foreign_cost_with_tax;
                $object->total = $request->total;
                if ($request->status == 7) {
                    $object->is_splited = 1;
                }

                $object->save();

                if ($request->attachments) {
                    $s3Client = new CmcS3Helper();
                    $results = $s3Client->putFiles($request->attachments, 'custom_declaration');
                    if ($key == 0) {
                        $results[] = $object->attachments;
                    } else {
                        $results[] = $object->parent->attachments;
                    }
                    $object->attachments = join(', ', $results);
                    $object->save();
                }

                if ($key != 0) {
                    $object->generateCode();
                }
                $object->syncForeignCosts($request->foreign_costs);
                $object->syncDetails($product);

                if ($object->status == ThisModel::DANG_TAO) {
                    $invoice2->status = 4;
                } else if ($object->status == ThisModel::CHO_DUYET) {
                    $invoice2->status = 5;
                }
                $invoice2->save();
            }

            DB::commit();
            return $this->responseSuccess();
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

    public function cancel(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);

        if (!$object->canCancel()) {
            return $this->responseErrors('Không đủ quyền');
        }

        $rule = [
            'comment' => 'required|max:255'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        $object->status = ThisModel::HUY;
        $object->comment = $request->comment;
        $object->status_cancel = $request->status_cancel;
        $object->save();


        if ($object->type == ThisModel::PHIEU_TACH) {
            $id = $object->parent_id;
        }

        $childs = CustomDeclaration::query()->where('parent_id', $id)->pluck('id')->toArray();
        $custom_declaration = CustomDeclaration::query()->whereIn('id', array_merge($childs, [$id]))
        ->where('status', '!=', CustomDeclaration::HUY)->first();

        if (!$custom_declaration) {
            $invoice2 = Invoice2::query()->find($object->invoice2_id);
            $invoice2->status = Invoice2::DA_HUY_TO_KHAI;
            $invoice2->save();
        }

        return $this->responseSuccess([], 'Thao tác thành công');
    }

    public function reject(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không đủ quyền');
        }
        $rule = [
            'comment' => 'required|max:255'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        DB::beginTransaction();
        try {
            $object->approver_id = Auth::user()->id;
            $object->comment = $request->comment;
            $object->status = ThisModel::KHONG_DUYET;
            $object->save();


            $url = route("customDeclaration.show", $object->id, false);
            $content = Auth::user()->fullname.' không duyệt tờ khai hải quan: <b>'.$object->code.'</b>';
            NotificationHelper::sendNotify($object->created_by, $url, $content);

            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canApprove()) {
            return $this->responseErrors('Không đủ quyền!');
        }

        DB::beginTransaction();
        try {
            $object->approver_id = Auth::user()->id;
            $object->approved_time = Carbon::now();
            $object->comment = $object->comment;
            $object->status = ThisModel::DA_DUYET;
            $object->save();

            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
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
        if ($object->type == ThisModel::PHIEU_TACH) {
            $id = $object->parent_id;
        }

        CustomDeclarationCost::query()->where('custom_declaration_id', $id)->delete();
        CustomDeclarationProductDetail::query()->where('custom_declaration_id', $id)->delete();
        CustomDeclarationProduct::query()->where('custom_declaration_id', $id)->delete();
        $childs = CustomDeclaration::query()->where('parent_id', $id)->get();
        foreach ($childs as $child) {
            CustomDeclarationCost::query()->where('custom_declaration_id', $child->id)->delete();
            CustomDeclarationProductDetail::query()->where('custom_declaration_id', $child->id)->delete();
            CustomDeclarationProduct::query()->where('custom_declaration_id', $child->id)->delete();
            $child->delete();
        }
        $object->delete();

        $count = CustomDeclaration::query()->where('invoice2_id', $object->invoice2_id)->count();

        $invoice2 = $object->invoice2;
        $invoice2->status = $count > 0 ? Invoice2::DA_HUY_TO_KHAI : Invoice2::DANG_TAO;
        $invoice2->save();

        $message = array(
            "message" => "Thao tác thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);

    }

    public function returnTax($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canReturnTax()) {
            return $this->responseErrors('Không đủ quyền!');
        }

        DB::beginTransaction();
        try {
            $object->status_cancel = ThisModel::DA_HOAN_THUE;
            $object->save();

            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function printList(Request $request) {
        // dd($request->all());
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_TO_KHAI_HAI_QUAN_NHAP)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function getDatacopy ($id) {
        $object = ThisModel::find($id);
        if (!$object->canCopy()) {
            return $this->responseErrors('Không có quyền sao chép!');
        }
        $data = ThisModel::getDataForShow($id);
        return $this->responseSuccess($data);
    }

    public function exportList(Request $request) {
        $data = ThisModel::searchByFilter($request)->get();
        $result['CHI_TIET'] = ThisModel::printListData($data);
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách tờ khai hải quan nháp';
        $result['COLSPAN'] = 11;
        $result['WIDTH'] = 1260;

        return (new CustomDeclarationReportExcel())
            ->forData($result)
            ->download('danh_sach_to_khai_hai_quan_nhap.xlsx');
    }

    public function printTranslation(Request $request, $id) {
        $data = ThisModel::getDataForShow($id);
        $result = (new CustomDeclaration())->printListProductTranslation($data);
        $template = ReportTemplate::where('id', ReportTemplate::BAN_DICH_HANG_TO_KHAI_HAI_QUAN_NHAP)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportTranslation(Request $request, $id) {
        $data = ThisModel::getDataForShow($id);
        $result = (new CustomDeclaration())->printListProductTranslation($data);
        $result['TITLE'] = 'Bản dịch hàng';
        $result['COLSPAN'] = 17;
        $result['WIDTH'] = 1860;
        $result['count_data'] = count($data->products);

        return (new CustomDeclarationReportExcel())
            ->forData($result)
            ->download('ban_dich_hang.xlsx');
    }

    public function print(Request $request, $id)
    {
        $data = ThisModel::getDataForShow($id);

        $total_amount = $data->products->reduce(function ($acc, $cur) {
            return $acc + $cur->amount;
        }, 0);
        $total_amount_for_tax = $data->products->reduce(function ($acc, $cur) {
            return $acc + $cur->amount_for_tax;
        }, 0);
        $total_amount_import_tax = $data->products->reduce(function ($acc, $cur) {
            return $acc + ($cur->amount_import_tax - ($cur->amount_import_tax * $cur->import_tax / 100));
        }, 0);
        $total_amount_environment_tax = $data->products->reduce(function ($acc, $cur) {
            return $acc + ($cur->amount_environment_tax * $cur->environment_tax_coefficient);
        }, 0);
        $total_amount_anti_dumping_duty = $data->products->reduce(function ($acc, $cur) {
            return $acc + ($cur->amount_anti_dumping_duty - ($cur->amount_anti_dumping_duty * $cur->anti_dumping_duty / 100));
        }, 0);
        $count_products = count($data->products);
        $company = Company::findOrFail($data->company_id);
        $result['data'] = $data;
        $result['total_amount'] = $total_amount;
        $result['total_amount_for_tax'] = $total_amount_for_tax;
        $result['total_amount_import_tax'] = $total_amount_import_tax;
        $result['total_amount_environment_tax'] = $total_amount_environment_tax;
        $result['total_amount_anti_dumping_duty'] = $total_amount_anti_dumping_duty;
        $result['total_vat_cost'] = floatval(str_replace(',', '', $data->total['vat_cost']));
        $result['total_vat'] = floatval(str_replace(',', '', $data->total['vat_cost'])) + $total_amount_anti_dumping_duty + $total_amount_environment_tax + $total_amount_import_tax;

        $result['count_products'] = $count_products;
        $result['company'] = $company;
        return view($this->view.'.print', $result);
    }
}
