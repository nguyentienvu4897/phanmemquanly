<?php

namespace App\Http\Controllers\Target;

use App\ExcelExports\BusinessTargetCompanyExportExcel;
use App\ExcelExports\TargetDevelopProductExportExcel;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Company;

use App\Model\Common\ReportTemplate;
use \Carbon\Carbon;

use App\Model\Target\Product\TargetDevelopProduct;
use App\Model\Target\Product\TargetDevelopProductDetail;
use App\Product;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class TargetDevelopProductController extends Controller
{
    use ResponseTrait;

    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        $years = Company::getYears();
        return view('target.product.index', compact(['type', 'years']));
    }


    public function searchData(Request $request)
    {
        $objects = TargetDevelopProduct::searchByFilter($request);
        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                return '<a href="' . route('targetDevelopProduct.show', $object->id) . '"  target="_blank">' . $object->code . '</a>';
            })
            ->editColumn('year', function ($object) {
                return $object->year;
            })
            ->editColumn('manufacture', function ($object) {
                if (!$object->manufacture) return '';
                return  $object->manufacture->name;
            })
            ->editColumn('company_id', function ($object) {
                if (!$object->company) return '';
                return  $object->company->name;
            })
            ->editColumn('created_by', function ($object) {
                if (!$object->created_by) {
                    return "<div class='product-name text-info'>" . $object->fullname . "</div>";
                }
                return "<div class='product-name text-info'>" . $object->employee_create->fullname . "</div>
                <div class='product-attributes d-none'>
                    <div style='max-width: 300px'>
                        <div class='mb-2'><u><b>Mail:</b></u></div>" . ($object->employee_create->email ?? '') .
                    "<div class='mt-2 mb-2'><u><b>Số điện thoại:</b></u></div>" . ($object->employee_create->info->telephone ?? '')
                    . "</div></div>";
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y") : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format("d/m/Y") : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, TargetDevelopProduct::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result. ' <a href="' . route('targetDevelopProduct.print', $object->id) . '" title="In" class="dropdown-item" target="_blank"><i class="fa fa-angle-right"></i> In</a>';
                // $result = $result. ' <a href="#" title="Xuất Excel" class="dropdown-item"><i class="fa fa-angle-right"></i> Xuất Excel</a>';
                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('targetDevelopProduct.edit', $object->id) . '"  class="dropdown-item" title="Sửa"><i class="fa fa-angle-right"></i> Sửa</a>';
                    $result = $result . ' <a href="' . route('targetDevelopProduct.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa</a>';
                }
                if ($object->canCancel()) {
                    $result = $result . ' <a href="' . route('targetDevelopProduct.show', $object->id) . '"  class="dropdown-item" title="Hủy"><i class="fa fa-angle-right"></i> Hủy</a>';
                }
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'created_by', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request)
    {
        if (!auth()->user()->can('Quản lý phiếu giao chỉ tiêu phát triển sản phẩm')) {
            return view('not_found');
        }
        return view('target.product.create');
    }


    public function store(Request $request)
    {
        if (!auth()->user()->can('Quản lý phiếu giao chỉ tiêu phát triển sản phẩm')) {
            return $this->responseErrors('Bạn không có quyền');
        }
        $rule = [
            'status' => 'required|numeric|in:1,2',
            'year' => 'required',
            'manufacture_id' => 'required|exists:manufactures,id',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.unit_id' => 'required|exists:units,id',
            'details.*.qty' => 'required|numeric|not_in:0',
            'details.*.min_revenue' => 'required|numeric|not_in:0',
            'details.*.coefficient' => 'required|numeric|not_in:0',
            'details.*.department_id' => 'required|exists:departments,id',
        ];


        $data = $request->all();
        $data['details'] = json_decode($request->details, true);

        foreach ($data['details'] as $key => $detail) {
            if (!$detail['quarter_1'] && !$detail['quarter_2'] && !$detail['quarter_3'] && !$detail['quarter_4']) {
                $rule['details.'.$key.'.quarter'] = 'required';
            }
        }

        $validate = Validator::make(
            $data,
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu giao chỉ tiêu thất bại!', $validate->errors());
        }

        // check lập chỉ tiêu
        $plan = TargetDevelopProduct::where('year', $request->year)
            ->where('manufacture_id', $request->manufacture_id)
            ->where('company_id', auth()->user()->info->company_id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Phiếu giao chỉ tiêu phát triển sản phẩm hãng '. $plan->manufacture->name .' năm ' . $request->year . ' đã được lập bởi bạn!', $validate->errors());
        }

        $company = auth()->user()->info->company;
        $config = json_decode($company->config_settlement_period, true);
        $config_current = current(array_filter($config, function ($val) use ($request) {
            return $val['year'] == $request->year;
        }));
        if (!$config_current) {
            $this->responseErrors('Năm chưa được cấu hình kì quyết toán!');
        }

        DB::beginTransaction();
        $message = "Yêu cầu lưu thành công!";
        try {

            $object = new TargetDevelopProduct();
            $object->code = randomString(16);
            $object->year = $request->year;
            $object->manufacture_id = $request->manufacture_id;
            $object->status = $request->status;


            $object->config = $config_current['details'] ?? '';
            $object->save();
            $object->generateCode();

            $object->syncDetails(json_decode($request->details, true));

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'target_develop_products');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            if ($request->status == 2) {
                $object->approved_time = Carbon::now();
                $object->save();
            }

            $object->save();

            DB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            Log::error($e->getMessage());
            DB::rollBack();
            return $this->responseErrors('Lập phiếu giao chỉ tiêu thất bại');
        }
    }


    public function edit(Request $request, $id)
    {
        $object = TargetDevelopProduct::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $objects = TargetDevelopProduct::getDataForEdit($id);
        return view('target.product.edit', compact(['objects']));
    }

    public function update(Request $request, $id)
    {
        $object = TargetDevelopProduct::findOrFail($id);
        if (!$object->canEdit()) {
            return $this->responseErrors('Bạn không có quyền');
        }

        $data = $request->all();
        $data['details'] = json_decode($request->details, true);

        $rule = [
            'status' => 'required|numeric|in:1,2',
            'year' => 'required',
            'manufacture_id' => 'required|exists:manufactures,id',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.unit_id' => 'required|exists:units,id',
            'details.*.qty' => 'required|numeric|not_in:0',
            'details.*.min_revenue' => 'required|numeric|not_in:0',
            'details.*.coefficient' => 'required|numeric|not_in:0',
            'details.*.department_id' => 'required|exists:departments,id',
        ];

        foreach ($data['details'] as $key => $detail) {
            if (!$detail['quarter_1'] && !$detail['quarter_2'] && !$detail['quarter_3'] && !$detail['quarter_4']) {
                $rule['details.'.$key.'.quarter'] = 'required';
            }
        }

        $validate = Validator::make(
            $data,
            $rule,
        );

        if ($validate->fails()) {
            return $this->responseErrors('Tạo phiếu giao chỉ tiêu thất bại!', $validate->errors());
        }

        // check lập chỉ tiêu
        $plan = TargetDevelopProduct::where('year', $request->year)
            ->where('id', '!=', $id)
            ->where('manufacture_id', $request->manufacture_id)
            ->where('company_id', auth()->user()->info->id)
            ->first();
        if ($plan) {
            return $this->responseErrors('Phiếu giao chỉ tiêu phát triển sản phẩm hãng '. $plan->manufacture->name .' năm ' . $request->year . ' đã được lập bởi bạn!', $validate->errors());
        }

        $company = auth()->user()->info->company;
        $config = json_decode($company->config_settlement_period, true);
        $config_current = current(array_filter($config, function ($val) use ($request) {
            return $val['year'] == $request->year;
        }));
        if (!$config_current) {
            $this->responseErrors('Năm chưa được cấu hình kì quyết toán!');
        }


        DB::beginTransaction();
        $message = "Yêu cầu lưu thành công!";
        try {
            $object->year = $request->year;
            $object->manufacture_id = $request->manufacture_id;
            $object->status = $request->status;
            $object->config = $config_current['details'];

            $object->save();

            $object->syncDetails(json_decode($request->details, true));

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'target_develop_products');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            if ($request->status == 2) {
                $object->approved_time = Carbon::now();
                $object->save();
            }

            $object->save();

            DB::commit();
            return $this->responseSuccess($object, $message);
        } catch (Exception $e) {
            dd($e);
            Log::error($e->getMessage());
            DB::rollBack();
            return $this->responseErrors('Lập phiếu giao chỉ tiêu thất bại');
        }
    }


    public function show($id)
    {
        $object = TargetDevelopProduct::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $objects = TargetDevelopProduct::getDataForEdit($id);

        return view('target.product.show', compact(['objects']));
    }

    public function delete($id)
    {
        $object = TargetDevelopProduct::findOrFail($id);
        if (!$object->canEdit()) {
            $notificationMsg = array(
                "message" => "Không thể xóa yêu cầu lập chỉ tiêu phòng ban!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }

        TargetDevelopProductDetail::where('parent_id', $object->id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa yêu cầu thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('targetDevelopProduct.index')->with($message);
    }

    public function cancel ($id, Request $request)
    {
        DB::beginTransaction();
        try {
            $detail = TargetDevelopProductDetail::query()->where('id', $id)->first();
            if ($request->quarter == 1) {
                $detail->quarter_1 = 0;
            } else if ($request->quarter == 2) {
                $detail->quarter_2 = 0;
            } else if ($request->quarter == 3) {
                $detail->quarter_3 = 0;
            } else if ($request->quarter == 4) {
                $detail->quarter_4 = 0;
            }
            $detail->save();
            DB::commit();
            return $this->responseSuccess($detail, 'Thao tác thành công!');
        } catch (Exception $e) {
            DB::rollback();
            $this->responseErrors('Đã có lỗi!');
        }



    }


    public function printList(Request $request)
    {
        $objects = TargetDevelopProduct::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['CHI_TIET'] = TargetDevelopProduct::getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_PHIEU_GIAO_CHI_TIEU_PHAT_TRIEN_SAN_PHAM)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = TargetDevelopProduct::searchByFilter($request)->get();
        $result['HEADER'] = Auth::user()->info->company->header;
        $result['TITLE'] = 'Danh sách phiếu giao chỉ tiêu phát triển sản phẩm';
        $result['CHI_TIET'] = TargetDevelopProduct::getListTableAttribute($objects);

        return (new TargetDevelopProductExportExcel())
            ->forData($result)
            ->download('danh_sach_phieu_giao_chi_tieu_phat_trien_san_pham.xlsx');

    }

    public function print($id, Request $request)
    {
        $object = TargetDevelopProduct::getDataForEdit($id);

        $data = TargetDevelopProduct::getPrintDataAttribute($object);
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_GIAO_CHI_TIEU_PHAT_TRIEN_SAN_PHAM)->firstOrFail();
        $template = fillReport($template->template, $data);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function beforeYearData(Request $request) {
        $yearBefore = (int) $request->year - 1;
        $department_group_id = $request->department_group_id;
        // $province_id = $request->province_id;
        // $province_ids = [];
        // foreach($province_id as $val) {
        //     $province_ids[] = $val['province_id'];
        // }
        $data = TargetDevelopProduct::beforeYearData($yearBefore, $department_group_id);
        $json = [
            'data' => $data,
        ];

        return $this->responseSuccess($json);
    }

    public function getDataForManufacture(Request $request) {
        $products = Product::query()->where('manufacture_id', $request->manufacture_id)->where('status', 1)->get();

        $data = [];
        foreach ($products as $product) {
            $data[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_code' => $product->code,
                'unit_id' => $product->base_unit->id,
                'unit_name' => $product->base_unit->name,
                'units' => $product->units_info,
            ];
        }
        return $this->responseSuccess($data);
    }

}
