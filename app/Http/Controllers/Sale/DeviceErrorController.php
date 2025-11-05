<?php

namespace App\Http\Controllers\Sale;

use App\CustomClasses\Report;
use App\Employee;
use App\ExcelExports\DeviceErrorExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\BillAssignRequest;
use App\Http\Requests\Sale\DeviceErrorStoreRequest;
use App\Http\Requests\Sale\DeviceErrorUpdateRequest;
use App\Http\Requests\WarrantyWorkRequest;
use App\Http\Requests\WarrantyWorkUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\BillAssign;
use App\Model\Customers\WarrantyRepairHandleRequestProductManageDeviceError;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyWork;
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorCost;
use App\Model\Sale\DeviceErrorGroup;
use App\Model\Sale\DeviceErrorProduct;
use App\Model\Warehouse\ProductExport as ThisModel;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use Spatie\Permission\Models\Permission;

use function Aws\filter;

class DeviceErrorController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.device_errors';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');
        $user = \Auth::user();
        if ($type == 'all') {
            if (!auth()->user()->can('Xem tất cả thông báo hoàn thiện hồ sơ')) return view('not_found');
        }
        return view($this->view . '.index', compact('type', 'user'));
    }

    public function create(Request $request)
    {
		$permissions = Permission::all();
        $copyId = $request->copy;
        $company = \Auth::user()->info->company;
        $productType2 = DeviceError::getProductType2();
		$permissions = Permission::all();


        return view($this->view . '.create', compact('company', 'productType2', 'copyId', 'permissions'));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $company = \Auth::user()->info->company;

        $deviceErrors = DeviceError::searchByFilter($request);

        return Datatables::of($deviceErrors)
            ->editColumn('name', function ($deviceError) {
                return '<a href="' . route('deviceErrors.show',
                $deviceError->id) . '" title="Xem">'.$deviceError->name.'</a>
                <a data-toggle="collapse" data-id="'.$deviceError->id.'" role="button" aria-expanded="false" title="xem hàng hóa áp dụng" class="show-detail">
                                                <i class="fa fa-info-circle" ></i>
                                            </a>';
            })
            ->editColumn('price', function ($deviceError) use ($company) {
                if ($deviceError->price) {
                    return number_format($deviceError->price);
                } else {
                    return number_format($company->work_price * $company->coefficient_price_service * $deviceError->recipe_work_norm);
                }
            })
            ->editColumn('engineering_work', function ($deviceError) use ($company) {
                return number_format(($company->work_price * $deviceError->recipe_work_norm));
            })
            ->editColumn('type', function ($deviceError) {
                $type = array_find_el(DeviceError::TYPES, function($el) use ($deviceError) {
                    return $el['value'] == $deviceError->type;
                })['name'];
                return $type;
            })
            ->addColumn('products', function ($deviceError) {
                $data = $deviceError->products()->pluck('name')->toArray();
                $string = '<p class="list-product-error-'.$deviceError->id.' line-2 list-product-error">';
                foreach($data as $p) {
                    $string .= '- ' .$p. ' <br>';
                }
                $string .= '</p>';
                if (count($data) > 2) {
                    $string .= '<a href="javascript:;" class="read-more" data-id="'.$deviceError->id.'">Xem thêm</a>';
                    $string .= '<a href="javascript:;" class="read-collapse hidden">Thu gọn</a>';
                }
                return $string;
            })
            ->editColumn('updated_by', function ($deviceError) {
                return $deviceError->employee_update->info->fullname;
            })
            ->editColumn('updated_at', function ($deviceError) {
                return $deviceError->updated_at->format('d/m/Y');
            })
            ->editColumn('status', function ($deviceError) {
                if ($deviceError->status == DeviceError::STATUS_ACTIVE) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                }
                return '<span class="bg-danger status-span">Khóa</span>';
            })
            ->addColumn('action', function ($deviceError) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($deviceError->canEdit()) {
                    $result = $result . ' <a href="' . route('deviceErrors.edit',
                            $deviceError->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }

                if ($deviceError->canDelete()) {
                    $result = $result . ' <a href="' . route('deviceErrors.delete',
                            $deviceError->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                if ($deviceError->recover()) {
                    $result = $result . ' <a href="#" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Khôi phục</a>';
                }

                $result = $result . ' <a href="' . route('deviceErrors.print',
                        $deviceError->id) . '" title="In" class="dropdown-item"  target="_blank"><i class ="fa fa-angle-right"></i>   In</a>';

                if ($deviceError->canEdit()) {
                    $result = $result . ' <a href="' . route('deviceErrors.create') ."?copy=". $deviceError->id . '" title="Sao chép" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sao chép</a>';
                    $result = $result . '</div></div>';
                }
                return $result;
            })
            ->rawColumns(['status', 'action', 'name', 'products'])
            ->addIndexColumn()
            ->make(true);
    }

    public function getListByGroup($id) {
        $data = DeviceError::getListDeviceError($id);
        return $this->responseSuccess($data);
    }

    /**
     * @param DeviceErrorStoreRequest $request
     * @return JsonResponse
     */
    public function store(DeviceErrorStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $deviceError = new DeviceError();
            $deviceError->name = $request->name;
            $deviceError->type = $request->type;
            $deviceError->note = $request->note;
            $deviceError->price = $request->price;
            $deviceError->recipe_work_norm = $request->recipe_work_norm;
            $deviceError->benefit_coefficient = $request->benefit_coefficient;
            $deviceError->discount_rate = $request->discount_rate;

            $deviceError->save();

            if (($request->products)) {
                $products = collect($request->products);
                $products = $products->keyBy('product_id')->all();

                $deviceError->products()->sync($products);
            }

            if (($request->productReplacements)) {
                $productReplacements = collect($request->productReplacements);
                $productReplacements = $productReplacements->keyBy('product_id')->all();

                $deviceError->productReplacements()->sync($productReplacements);
            }

            if (($request->costs)) {
                $costs = collect($request->costs);
                $costs = $costs->keyBy('cost_id')->all();

                $deviceError->costs()->sync($costs);
            }

            DB::commit();
            return $this->responseSuccess($deviceError);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $with = ['group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes', 'order_code'];

        $deviceError = DeviceError::query()->with(['products' => function ($p1) use ($with) {
            $p1->with($with);
        }
            , 'productReplacements' => function ($p2) use ($with) {
                $p2->with($with);
            }, 'costs'])->find($id);

        // thiết bị loại chưa xác định rõ nguyên nhân
        $productType2 = DeviceError::getProductType2();

        $productCurrentIds = $deviceError->products->pluck('id')->toArray();

        if ($deviceError->costs()->count()) {
            $deviceError->costs->map(function ($cost) {
                $cost->price = $cost->pivot->price;
                $cost->price_service = $cost->pivot->price_service;

                return $cost;
            });
        }

        if ($deviceError->products()->count()) {
            $deviceError->products->map(function ($product) {
                $product->group_name = $product->group->name ?? '';

                return $product;
            });
        }

        if ($deviceError->productReplacements()->count()) {
            $deviceError->productReplacements->map(function ($productReplacement) {
                $productReplacement->group_name = $productReplacement->group->name ?? '';

                return $productReplacement;
            });
        }

        $company = \Auth::user()->info->company;

        return view($this->view . '.show', compact('deviceError', 'company', 'productType2', 'productCurrentIds'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $with = ['units.prices', 'group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes', 'order_code'];

        $deviceError = DeviceError::query()->with(['products' => function ($p1) use ($with) {
            $p1->with($with);
        }
            , 'productReplacements' => function ($p2) use ($with) {
                $p2->with($with);
            }, 'costs'])->find($id);

        // thiết bị loại chưa xác định rõ nguyên nhân
        $productType2 = DeviceError::getProductType2();

        $productCurrentIds = $deviceError->products->pluck('id')->toArray();

        if ($deviceError->costs()->count()) {
            $deviceError->costs->map(function ($cost) {
                $cost->price = $cost->pivot->price;
                $cost->price_service = $cost->pivot->price_service;

                return $cost;
            });
        }

        if ($deviceError->products()->count()) {
            $deviceError->products->map(function ($product) {
                $product->group_name = $product->group->name ?? '';

                return $product;
            });
        }

        if ($deviceError->productReplacements()->count()) {
            $deviceError->productReplacements->map(function ($productReplacement) {
                $productReplacement->group_name = $productReplacement->group->name ?? '';

                return $productReplacement;
            });
        }

        $company = \Auth::user()->info->company;

        return view($this->view . '.edit', compact('deviceError', 'company', 'productType2', 'productCurrentIds'));
    }

    /**
     * @param $id
     * @param DeviceErrorUpdateRequest $request
     * @return JsonResponse
     */
    public function update(DeviceErrorUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $deviceError = DeviceError::findOrFail($id);
            $deviceError->name = $request->name;
            $deviceError->type = $request->type;
            $deviceError->note = $request->note;
            $deviceError->price = $request->price;
            $deviceError->recipe_work_norm = $request->recipe_work_norm;
            $deviceError->benefit_coefficient = $request->benefit_coefficient;
            $deviceError->discount_rate = $request->discount_rate;
            $deviceError->updated_at = Carbon::now();

            $deviceError->save();

            if ($request->products) {
                $products = collect($request->products);
                $products = $products->keyBy('product_id')->all();

                $deviceError->products()->sync($products);
            } else {
                $deviceError->products()->detach();
            }

            if (($request->productReplacements)) {
                $productReplacements = collect($request->productReplacements);
                $productReplacements = $productReplacements->keyBy('product_id')->all();

                $deviceError->productReplacements()->sync($productReplacements);
            } else {
                $deviceError->productReplacements()->detach();
            }

            if (($request->costs)) {
                $costs = collect($request->costs);
                $costs = $costs->keyBy('cost_id')->all();

                $deviceError->costs()->sync($costs);
            } else {
                $deviceError->costs()->detach();
            }


            DB::commit();
            return $this->responseSuccess($deviceError);
        } catch (\Exception $e) {
            DB::rollBack();

            return $this->responseErrors('Lỗi xảy ra !');
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        /** check nếu phiếu lỗi này tồn tại ở một nơi nào đó => status -> 2 (khóa),
         * ngược lại -> xóa
         */
        if(WarrantyRepairHandleRequestProductManageDeviceError::query()->where('device_error_id', $id)->exists()) {
            $message = array(
                "message" => "Không được xóa!",
                "alert-type" => "warning"
            );

            return redirect()->back()->with($message);
        }

        $deviceError = DeviceError::findOrFail($id);
        DeviceErrorCost::query()->where('device_error_id')->delete();
        DeviceErrorProduct::query()->where('device_error_id')->delete();

        $deviceError->delete();

        return redirect()->back();
    }

    public function getProducts($deviceErrorId) {
        $with = ['group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes', 'order_code'];
        $deviceError = DeviceError::query()->with(['products' => function ($p1) use ($with) {
            $p1->with($with);
        }
            , 'productReplacements' => function ($p2) use ($with) {
                $p2->with($with);
            }, 'costs'])->find($deviceErrorId);

        return $this->responseSuccess($deviceError);
    }


    public function getDataForCopy($id)
    {
        $with = ['units.prices', 'group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes', 'order_code'];

        $deviceError = DeviceError::query()->with(['products' => function ($p1) use ($with) {
            $p1->with($with);
        }
            , 'productReplacements' => function ($p2) use ($with) {
                $p2->with($with);
            }, 'costs'])->find($id);

        // thiết bị loại chưa xác định rõ nguyên nhân
        $productType2 = DeviceError::getProductType2();

        $productCurrentIds = $deviceError->products->pluck('id')->toArray();

        if ($deviceError->costs()->count()) {
            $deviceError->costs->map(function ($cost) {
                $cost->price = $cost->pivot->price;

                return $cost;
            });
        }

        if ($deviceError->products()->count()) {
            $deviceError->products->map(function ($product) {
                $product->group_name = $product->group->name ?? '';

                return $product;
            });
        }

        if ($deviceError->productReplacements()->count()) {
            $deviceError->productReplacements->map(function ($productReplacement) {
                $productReplacement->group_name = $productReplacement->group->name ?? '';

                return $productReplacement;
            });
        }

        $company = \Auth::user()->info->company;

        return $this->responseSuccess($deviceError);
    }

    public function print($id, Request $request) {
        $with = ['group', 'product_galleries', 'model', 'manufacture', 'brand', 'barcodes', 'order_code'];

        $deviceError = DeviceError::query()->with(['products' => function ($p1) use ($with) {
            $p1->with($with);
        }
            , 'productReplacements' => function ($p2) use ($with) {
                $p2->with($with);
            }, 'costs'])->find($id);

        // thiết bị loại chưa xác định rõ nguyên nhân
        $productType2 = DeviceError::getProductType2();

        $productCurrentIds = $deviceError->products->pluck('id')->toArray();

        if ($deviceError->costs()->count()) {
            $deviceError->costs->map(function ($cost) {
                $cost->price = $cost->pivot->price;

                return $cost;
            });
        }

        if ($deviceError->products()->count()) {
            $deviceError->products->map(function ($product) {
                $product->group_name = $product->group->name ?? '';

                return $product;
            });
        }

        if ($deviceError->productReplacements()->count()) {
            $deviceError->productReplacements->map(function ($productReplacement) {
                $productReplacement->group_name = $productReplacement->group->name ?? '';

                return $productReplacement;
            });
        }

        if ($deviceError->type) {
            $types = array_filter(DeviceError::TYPES, function($d) use ($deviceError) {
                return $d['value'] == $deviceError->type;
            });
            $type = reset($types);
        }

        $company = \Auth::user()->info->company;

        $result['TINH_TRANG_LOI'] =  $deviceError->name;
        $result['LOAI_LOI'] =  $type ? $type['name'] : '';
        $result['DINH_MUC_CONG'] =  $deviceError->recipe_work_norm;
        $result['HE_SO_GIA_BAN_DICH_VU'] =  $company->coefficient_price_service;
        $result['DINH_MUC_GIAM_GIA'] =  $deviceError->discount_rate;
        $result['DON_GIA_CONG_KY_THUAT'] =  number_format($company->work_price);
        $result['HE_SO_GIA_BAN_DICH_VU_THUE_NGOAI'] = $company->coefficient_price_service_outsource;
        $result['DON_GIA_BAN'] =  number_format($deviceError->price);
        $result['CONG_KY_THUAT'] =  number_format($company->work_price * $company->coefficient_price_service * $deviceError->recipe_work_norm);
        $result['GHI_CHU'] =  $deviceError->note;
        $result['CHI_TIET'] = DeviceError::getTableData($deviceError);

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::CHI_TIET_LOI_THIET_BI);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function printList(Request $request) {
        $data = DeviceError::searchByFilter($request)->get();
        $result['CHI_TIET'] = DeviceError::getTableList($data);

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_LOI_THIET_BI);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request) {
        $data = DeviceError::searchByFilter($request)->get();
        $result['CHI_TIET'] = DeviceError::getTableList($data);

        return (new DeviceErrorExcel())
            ->forData($result)
            ->download('danh_muc_cong_viec_loi_thiet_bi.xlsx');
    }

    public function getProductsAjax(Request $request)
    {
        $id = $request->id;
        $deviceError = DeviceError::findOrFail($id);
        $products = $deviceError->products()->pluck('name')->toArray();
        $view = view($this->view . '.getProductsAjax', compact('products'))->render();
        return response()->json([
            'html'=>$view
        ]);
    }
}
