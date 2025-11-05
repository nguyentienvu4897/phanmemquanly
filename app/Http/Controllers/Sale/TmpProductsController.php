<?php

namespace App\Http\Controllers\Sale;

use App\Employee;
use App\Http\Controllers\Controller;
use App\Model\Common\Notification;
use App\Model\Product\Barcode;
use App\Model\Product\Brand;
use App\Model\Product\Chapter;
use App\Model\Product\Group;
use App\Model\Product\JobCluster;
use App\Model\Product\JobGroup;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductModel;
use App\Model\Product\Scope;
use App\Model\Product\TmpAttributeProduct;
use App\Model\Product\TmpProduct;
use App\Model\Product\TmpProductGallery;
use App\Model\Product\TmpProductUnit;
use App\Model\Product\TmpProductUnitPrice;
use App\Model\Product\TmpProductVersion;
use App\Model\Sale\Supplier;
use App\Product;
use App\TmpAttributeGroup;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\Rule;
use PDF;
use Rap2hpoutre\FastExcel\FastExcel;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class TmpProductsController extends Controller
{
    protected $view = 'sale.tmp_products';
    public function index()
    {
        $created_by = Employee::getAll();
        $approvers = Employee::getAll();
        return view($this->view.'.list', compact(['created_by', 'approvers']));
    }

    // Hàm phân trang, search cho datatable
	public function searchData(Request $request)
	{
        $products = TmpProduct::searchByFilter($request);

        return Datatables::of($products)
            ->editColumn('avatar', function ($product) {
                if ($product->avatar) {
                    $avatar = pathinfo($product->avatar, PATHINFO_DIRNAME)."/".pathinfo($product->avatar, PATHINFO_FILENAME)."-thumbnail.".pathinfo($product->avatar, PATHINFO_EXTENSION);
                } else {
                    $avatar = '/images/noimage.png';
                }
                return '<img src="'.$avatar.'" style="max-width: 50px">';
            })
            ->editColumn('group_id', function ($product) {
                if($product->group_id){
                    return $product->group->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('brand_id', function ($product) {
                if($product->brand_id){
                    return $product->brand->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('manufacture_id', function ($product) {
                if($product->manufacture_id){
                    return $product->manufacture->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('origin_id', function ($product) {
                if($product->origin_id){
                    return $product->origin->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('model_id', function ($product) {
                if($product->model_id){
                    return $product->model->name;
                } else {
                    return 'Chưa xác định';
                }
            })
            ->editColumn('product_type', function ($product) {
                return TmpProduct::PRODUCT_TYPES[$product->product_type];
            })
            ->editColumn('created_by', function ($product) {
                return $product->employee_create->info->department->code." - ".$product->employee_create->fullname;
            })
            ->editColumn('created_at', function ($product) {
                return Carbon::parse($product->created_at)->format('d/m/Y');
            })
            ->editColumn('approver', function ($product) {
                if ($product->approver){
                    return $product->approver->info->department->code." - ".$product->approver->fullname;
                } else {
                    return '';
                }
            })
            ->editColumn('coefficient', function ($product) {
                return formatCurrency($product->base_product_unit->prices[0]->coefficient);
            })
            ->editColumn('cost_price', function ($product) {
                return formatCurrency($product->base_product_unit->cost_price);
            })
            ->editColumn('price', function ($product) {
                return formatCurrency($product->base_product_unit->prices[0]->price);
            })
            ->editColumn('attributes', function ($product) {
                $result = '';
                foreach($product->attributes as $attribute) {
                    $result = $result."- ".$attribute->attribute->name.": ".$attribute->value." ".$attribute->unittech->name."</br>";
                }
                return $result;
            })
            ->editColumn('status', function ($product) {
                if ($product->status == 0) {
                    return '<span class="bg-danger status-span">Đã từ chối</span>';
                } else if ($product->status == 2) {
                    return '<span class="bg-info status-span">Đang chờ duyệt</span>';
                } else if ($product->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                }
            })
            ->addColumn('action', function ($product) {
                $result = "";
                if ($product->status == 2) {
                    $result .= '<a href="'. route('tmpProductEdit', $product->id) . '" title="Duyệt hàng hóa tạm" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ';
                }
                if ($product->status != 1) {
                    $result .= '<a href="'. route('tmpProductDelete', $product->id) . '" title="Xóa hàng hóa tạm" class="btn btn-mini btn-danger"><i class="fa fa-trash"></i></a> ';
                }
                return $result;
            })
            ->rawColumns(['avatar', 'group_id', 'brand_id', 'manufacture_id', 'origin_id', 'attributes', 'status', 'action'])
            ->make(true);
	}

	// Xuất Excel
    public function exportExcel() {
        return (new FastExcel(TmpProduct::all()))->download('products.xlsx', function ($product) {
            return [
                'ID' => $product->id,
                'Tên hàng hóa' => $product->name,
                'Model' => $product->model->name,
                'Thông số kỹ thuật' => $product->product_attributes,
                'Loại sản phẩm' => $product->product_type,
                'Nhóm' => $product->group_id ? $product->group->name : 'Chưa xác định',
                'Thương hiệu' => $product->brand_id ? $product->brand->name : 'Chưa xác định',
                'Người tạo' => $product->created_by ? $product->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất CSV
    public function exportCSV() {
		return (new FastExcel(TmpProduct::all()))->download('products.csv', function ($product) {
            return [
                'ID' => $product->id,
                'Tên hàng hóa' => $product->name,
                'Model' => $product->model->name,
                'Thông số kỹ thuật' => $product->product_attributes,
                'Loại sản phẩm' => $product->product_type,
                'Nhóm' => $product->group_id ? $product->group->name : 'Chưa xác định',
                'Thương hiệu' => $product->brand_id ? $product->brand->name : 'Chưa xác định',
                'Người tạo' => $product->created_by ? $product->employee->fullname : 'Admin'
            ];
        });
    }

    // Xuất PDF
    public function exportPDF() {
        $products = TmpProduct::take(30)->get();
        $host = 'http://localhost:8000';
        $pdf = PDF::loadView('products.pdf', compact(['products', 'host']));
        return $pdf->download('products.pdf');
    }

    // Sửa trước khi duyệt hàng tạm
    public function edit($id)
    {
        $product = TmpProduct::where('id', $id)->with([
            'suppliers' => function($q) {
                $q->select(['customers.id']);
            },
            'barcodes' => function($q) {
                $q->select(['barcodes.id']);
            },
            'product_galleries' => function($q) {
                $q->select(['id', 'url', 'product_id']);
            },
            'videos',
            'units' => function($q) {
                $q->with([
                    'prices'
                ]);
            },
            'attributes',
        ])->firstOrFail();
        $product->product_cate = json_decode($product->product_cate, true) ?? [];
        if ($product->status != 2) {
            $message = array(
                "message" => "Hàng tạm đã có người duyệt!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }

        $suppliers = Supplier::where('status', 1)->select(['id', 'short_name'])->get();
        $barcodes = Barcode::where('status', 1)->select(['id', 'name', 'manufacture_id'])->get();
        $scopes = Scope::where('status', 1)->select(['id', 'name'])->get();
        $chapters = Chapter::where('status', 1)->select(['id', 'name', 'scope_id'])->get();
        $job_groups = JobGroup::where('status', 1)->select(['id', 'name', 'chapter_id'])->get();
        $clusters = JobCluster::where('status', 1)->select(['id', 'name', 'group_id'])->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

        return view($this->view.'.edit',  compact(['product', 'brands', 'manufactures', 'origins', 'groups', 'models', 'barcodes', 'suppliers',
            'scopes', 'chapters', 'job_groups', 'clusters']));
    }

    public function store(Request $request) {
        $rule = [
            'name' => [
                'required', 'max:180',
                Rule::unique('tmp_products')->where(function ($query) use ($request) {
                    return $query->where('model_id', $request->model_id);
                }),
                Rule::unique('products')->where(function ($query) use ($request) {
                    return $query->where('model_id', $request->model_id);
                }),
            ],
            'english_name' => 'nullable|max:180',
            'product_type' => 'required',
            'product_cate' => 'required',
            'model_id' => 'required|exists:product_models,id',
            'barcodes' => 'nullable|array',
            'barcodes.*' => 'nullable|exists:barcodes,id',
            'group_id' => 'required|exists:groups,id',
            'manufacture_id' => 'required|exists:manufactures,id',
            'brand_id' => 'required|exists:brands,id',
            'origin_id' => 'required|exists:origins,id',
            'guarantee' => 'nullable|numeric|min:0|max:99',
            'norm' => 'nullable|numeric|min:0|max:1000|not_in:1000',
            'date_delete' => 'nullable|date|after:'.date('Y-m-d'),
            'avatar' => 'required',
            'vat_percent' => 'required|min:0|max:100',
            'note' => 'nullable|max:255',
            'units' => 'required|array|min:1',
            'units.*.unit_id' => 'required|exists:units,id|distinct',
            'units.*.unit_coefficient' => 'required|numeric|min:0|max:999999999|not_in:0',
            'units.*.cost_price' => 'required|numeric|min:0|max:999999999999',
            'units.*.buy_price' => 'nullable|numeric|min:0|max:999999999999',
            'units.*.is_base' => 'required',
            'units.*.prices' => 'required|array|min:1',
            'units.*.prices.*.price_type_id' => 'required|exists:price_types,id',
            'units.*.prices.*.price' => 'required|numeric|min:0|max:999999999999',
            'units.*.prices.*.coefficient' => 'required|numeric|min:0|max:99',
            'units.*.prices.*.sale_max_percent' => 'nullable|numeric|min:0|max:100',
            'attribute' => 'sometimes|required',
            'attribute.*.attribute_id' => 'required|exists:attributes,id',
            'attribute.*.value' => 'required_if:attribute.*.require,true|max:255',
            'attribute.*.unittech_id' => 'required_if:attribute.*.require,true|nullable|exists:unitteches,id',
            'videos' => 'nullable|array',
            'videos.*.name' => 'nullable|max:255',
            'videos.*.url' => 'nullable|max:255|regex:/^http(s*):\/\/.*?$/',
            'galleries' => 'nullable|array',
            'suppliers' => 'nullable|array',
            'suppliers.*' => 'nullable|exists:customers,id',
			'weight' => 'nullable|numeric|min:0|not_in:0',
			'size' => 'nullable|numeric|min:0|not_in:0',
        ];

        $translate =
            [
                'name.required' => 'Tên hàng hóa bắt buộc phải nhập',
                'name.max' => 'Tên hàng hóa không được vượt quá 180 ký tự',
                'english_name.max' => 'Không được vượt quá 180 ký tự',
                'name.unique' => 'Tên hàng hóa đã tồn tại trên hệ thống',
                'model_id.required' => 'Model bắt buộc phải nhập',
                'model_id.exists' => 'Không tồn tại trên hệ thống',
                'product_type.required' => 'Bắt buộc phải chọn',
                'product_cate.required' => 'Bắt buộc phải chọn',
                'unit_id.required' => 'Đơn vị bắt buộc phải nhập',
                'unit_id.exists' => 'Đơn vị không tồn tại trên hệ thống',
                'group_id.required' => 'Nhóm bắt buộc phải nhập',
                'group_id.exists' => 'Nhóm không tồn tại trên hệ thống',
                'manufacture_id.required' => 'Hãng sản xuất bắt buộc phải nhập',
                'manufacture_id.exists' => 'Hãng sản xuất không tồn tại trên hệ thống',
                'brand_id.required' => 'Thương hiệu bắt buộc phải nhập',
                'brand_id.exists' => 'Thương hiệu không tồn tại trên hệ thống',
                'origin_id.required' => 'Xuất xứ bắt buộc phải nhập',
                'origin_id.exists' => 'Xuất xứ không tồn tại trên hệ thống',
                'guarantee.numeric' => 'Thời gian bảo hành không hợp lệ',
                'guarantee.min' => 'Thời gian bảo hành phải lớn hơn hoặc bằng 0',
                'guarantee.max' => 'Thời gian bảo hành phải nhỏ hơn hoặc bằng 99',
                'norm.numeric' => 'Định mức công lắp đặt không hợp lệ',
                'norm.min' => 'Định mức công lắp đặt phải lớn hơn hoặc bằng 0',
                'norm.max' => 'Định mức công lắp đặt phải nhỏ hơn 1000',
                'norm.not_in' => 'Định mức công lắp đặt phải nhỏ hơn 1000',
                'date_delete.date' => 'Không hợp lệ',
                'date_delete.after' => 'Không được nhỏ hơn ngày hiện tại',
                'avatar.required' => 'Bắt buộc phải chọn',
                'units.required' => 'Bắt buộc phải nhập',
                'units.array' => 'Không hợp lệ',
                'units.min' => 'Bắt buộc phải nhập',
                'units.*.unit_id.required' => 'Bắt buộc phải nhập',
                'units.*.unit_id.distinct' => 'Không được chọn trùng',
                'units.*.unit_coefficient.required' => 'Bắt buộc phải nhập',
                'units.*.unit_coefficient.numeric' => 'Không hợp lệ',
                'units.*.unit_coefficient.min' => 'Không hợp lệ',
                'units.*.unit_coefficient.max' => 'Không hợp lệ',
                'units.*.cost_price.required' => 'Bắt buộc phải nhập',
                'units.*.cost_price.numeric' => 'Không hợp lệ',
                'units.*.cost_price.min' => 'Không hợp lệ',
                'units.*.cost_price.max' => 'Không hợp lệ',

                'units.*.prices.*.price.required' => 'Bắt buộc phải nhập',
                'units.*.prices.*.price.numeric' => 'Không hợp lệ',
                'units.*.prices.*.price.min' => 'Không hợp lệ',
                'units.*.prices.*.price.max' => 'Không hợp lệ',
                'units.*.prices.*.coefficient.required' => 'Bắt buộc phải nhập',
                'units.*.prices.*.coefficient.numeric' => 'Không hợp lệ',
                'units.*.prices.*.coefficient.min' => 'Không hợp lệ',
                'units.*.prices.*.coefficient.max' => 'Không hợp lệ',
                'units.*.prices.*.sale_max_percent.numeric' => 'Không hợp lệ',
                'units.*.prices.*.sale_max_percent.min' => 'Không hợp lệ',
                'units.*.prices.*.sale_max_percent.max' => 'Không hợp lệ',

                'attribute.*.value.required_if' => 'Giá trị bắt buộc phải nhập',
                'attribute.*.value.max' => 'Giá trị không được vượt quá 255 ký tự',
                'attribute.*.unittech_id.required_if' => 'Đơn vị bắt buộc phải nhập',
                'attribute.*.unittech_id.exists' => 'Đơn vị không tồn tại trên hệ thống',
                'videos.array' => 'Video không hợp lệ',
                'videos.*.name.max' => 'Tên video không được quá 255 ký tự',
                'videos.*.url.max' => 'URL video không được quá 255 ký tự',
                'videos.*.url.regex' => 'URL video không đúng định dạng',
                'galleries.array' => 'Ảnh mô tả không hợp lệ',
                'suppliers.required' => 'Bắt buộc phải nhập',
                'suppliers.min' => 'Bắt buộc phải nhập',
                'note.max' => 'Không được vượt quá 255 ký tự',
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
            $json->message = "Tạo hàng hóa thất bại!";
            return Response::json($json);
        }

        $base_exist = false;
        $duplicate_base = false;
        foreach($request->units as $u) {
            if ($u['is_base'] == 'true') {
                if ($base_exist) $duplicate_base = true;
                $base_exist = true;
            }
        }
        if (!$base_exist) {
            $json->success = false;
            $json->message = "Chưa có đơn vị cơ bản!";
            return Response::json($json);
        }
        if ($duplicate_base) {
            $json->success = false;
            $json->message = "Không thể chọn nhiều đơn vị cơ bản!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object = new TmpProduct();
            $object->name = $request->name;
            $object->english_name = $request->english_name;
            $object->status = 2;
            $object->product_type = $request->product_type;
            $object->product_cate = json_encode($request->product_cate ?? []);
            $object->model_id = $request->model_id;
            $object->guarantee = $request->guarantee;
            $object->guarantee_type = $request->guarantee_type;
            $object->brand_id = $request->brand_id;
            $object->manufacture_id = $request->manufacture_id;
            $object->origin_id = $request->origin_id;
            $object->group_id = $request->group_id;
            $object->date_delete = $request->date_delete;
            $object->product_attributes = $request->product_attributes;
            $object->norm = $request->norm;
            $object->note = $request->note;
            $object->avatar = $request->avatar;
			$object->weight = $request->weight;
			$object->size = $request->size;
			$object->vat_percent = $request->vat_percent;

            $object->save();

            $object->suppliers()->sync($request->suppliers);
            $object->barcodes()->sync($request->barcodes);

            $object->syncVideos($request->videos);

            $product_attributes = [];
            if ($request->attribute) {
                foreach ($request->attribute as $item) {
                    if (isset($item['require']) && $item['require'] === 'true') {
                        $product_attribute = [
                            'product_id' => $object->id,
                            'attribute_id' => $item['attribute_id'],
                            'unittech_id' => $item['unittech_id'],
                            'value' => $item['value'],
                            'created_by' => Auth::user()->id
                        ];
                        array_push($product_attributes, $product_attribute);
                    }
                }
                TmpAttributeProduct::insert($product_attributes);
            }

            $galleries = [];
            if ($request->galleries != null) {
                foreach ($request->galleries as $item) {
                    $gallery = [
                        'product_id' => $object->id,
                        'name' => '',
                        'status' => 1,
                        'url' => $item,
                        'created_by' => Auth::user()->id
                    ];
                    array_push($galleries, $gallery);
                }
                TmpProductGallery::insert($galleries);
            }

            foreach($request->units as $u) {
                $unit = new TmpProductUnit();
                $unit->product_id = $object->id;
                $unit->unit_id = $u['unit_id'];
                $unit->unit_coefficient = $u['unit_coefficient'];
                $unit->cost_price = $u['cost_price'];
                $unit->buy_price = setDefault($u, 'buy_price');
                $unit->is_base = $u['is_base'] == 'true';
                $unit->save();
                foreach($u['prices'] as $p) {
                    $price = new TmpProductUnitPrice();
                    $price->price_type_id = $p['price_type_id'];
                    $price->tmp_product_unit_id = $unit->id;
                    $price->price = $p['price'];
                    $price->coefficient = $p['coefficient'];
                    $price->sale_max_percent = isset($p['sale_max_percent']) ? $p['sale_max_percent'] : 0;
                    $price->save();
                }
            }

            $super_admins = Employee::role('Super Admin')->pluck('id')->toArray();

            $users = Employee::permission('Duyệt hàng tạm')->pluck('id')->toArray();

            $notifications = [];
            foreach(array_unique(array_merge($super_admins, $users)) as $user) {
                $notification = [
                    'url' => route("tmpProductEdit", $object->id, false),
                    'content' => Auth::user()->fullname." vừa tạo sản phẩm tạm: <b>".$object->name."</b>",
                    'status' => 0,
                    'receiver_id' => $user,
                    'created_by' => Auth::user()->id,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now()
                ];
                array_push($notifications, $notification);
            }
            Notification::insert($notifications);

            $message = [
                'url' => route("tmpProductEdit", $object->id, false),
                'content' => Auth::user()->fullname." vừa tạo sản phẩm tạm: <b>".$object->name."</b>",
                'sender_name' => Auth::user()->fullname,
                'sender_avatar' => Auth::user()->avatar,
                'status' => 0,
                'created_at' => Carbon::now()
            ];

            Redis::publish("tmp_product", json_encode($message));

            $json->success = true;
            $json->data = $object->data;
            DB::commit();
			$json->message = "Tạo hàng hóa thành công!";
			return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";
        return Response::json($json);
    }

    // Phê duyệt hàng tạm
    public function approve(Request $request, $id) {

        $validate = Validator::make(
            $request->all(),
            Product::getRules($request),
            Product::getTranslate()
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Duyệt hàng tạm thất bại!";
            return Response::json($json);
        }

        $tmpProduct = TmpProduct::findOrFail($id);

        if ($tmpProduct->status != 2) {
            $json->success = false;
            $json->message = "Không thể duyệt hàng hóa tạm này!";
            return Response::json($json);
        }

        // if (!$tmpProduct->validUnits($request->units)) {
        //     $json->success = false;
        //     $json->message = "Dữ liệu đơn vị không khớp!";
        //     return Response::json($json);
        // }

        DB::beginTransaction();
        try {
            $product = Product::createRecord($request, $tmpProduct->id);

            $tmpProduct->status = 1;
            $tmpProduct->comment = $request->comment;
            $tmpProduct->approver_id = Auth::user()->id;
            $tmpProduct->save();

            $notification = new Notification();
            $notification->url = route("myTmpProductShow", $id, false);
            $notification->content = Auth::user()->fullname." vừa duyệt sản phẩm tạm: <b>".$tmpProduct->name."</b>";
            $notification->status = 0;
            $notification->receiver_id = $tmpProduct->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$tmpProduct->created_by, messageFromNotification($notification));

            DB::commit();

            $json->success = true;
            $json->data = $product;
			$json->message = "Duyệt hàng hóa tạm thành công!";
			return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }

        $json->success = false;
        $json->message = "Đã có lỗi xảy ra!";
        return Response::json($json);
    }

    // Từ chối phê duyệt hàng tạm
    public function reject(Request $request, $id) {
        $rule = [
            'comment' => 'required|max:255',
        ];

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'comment.max' => 'Không được vượt quá 255 ký tự'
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
            $json->message = "Từ chối phê duyệt thất bại!";
            return Response::json($json);
        }

        $product = TmpProduct::findOrFail($id);

        if ($product->status != 2) {
            $json->success = false;
            $json->message = "Từ chối phê duyệt thất bại!";
            return Response::json($json);
        }
        $product->approver_id = Auth::user()->id;
        $product->status = 0;
        $product->comment = $request->comment;
        $product->save();

        $notification = new Notification();
        $notification->url = route("myTmpProductShow", $id, false);
        $notification->content = Auth::user()->fullname." vừa hủy sản phẩm tạm: <b>".$product->name."</b>";
        $notification->status = 0;
        $notification->receiver_id = $product->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$product->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Từ chối phê duyệt thành công!";
        return Response::json($json);
    }

    // Xóa hàng tạm
    public function delete($id) {
        $product = TmpProduct::findOrFail($id);
        if ($product->status == 1) {
            $notificationMsg = array(
                "message" => "Không thể xóa hàng tạm đã duyệt!",
                "alert-type" => "warning"
            );
            return back()->with($notificationMsg);
        }
        $product->status = -1;
        $product->save();

        $notification = new Notification();
        $notification->url = route("myTmpProductShow", $id, false);
        $notification->content = Auth::user()->fullname." vừa xóa sản phẩm tạm: <b>".$product->name."</b>";
        $notification->status = 0;
        $notification->receiver_id = $product->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$product->created_by, messageFromNotification($notification));

        $message = array(
            "message" => "Xóa hàng tạm thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('tmpProductIndex')->with($message);
    }

    public function show($id)
    {
        // $product = TmpProduct::findOrFail($id);
        // $units = Unit::all();
        // $brands = Brand::all();
        // $manufactures = Manufacture::all();
        // $origins = Origin::all();
        // $groups = Group::all();

        // $productPrice = TmpProductPrice::where('product_id', $id)->get();
        // $productAttribute = TmpAttributeProduct::where('product_id', $id)->get();
        // $productVideos = TmpProductVideo::where('product_id', $id)->get();
        // $productGalleries = TmpProductGallery::where('product_id', $id)->get();
        // return view($this->view.'.show',  compact(['product', 'units', 'brands', 'manufactures', 'origins', 'groups',
        //     'productPrice', 'productAttribute', 'productVideos', 'productGalleries']));
        return "Đang phát triển";
    }
}
