<?php

namespace App\Http\Controllers\Order;

use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Model\Common\Notification;
use App\Employee;
use App\Model\Sale\Supplier;
use Response;
use Validator;
use \stdClass;
use \Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Order\OrderSummaryProduct;
use App\Model\Order\OrderSummary;
use App\Model\Order\OrderRequest;
use App\Model\Order\BuyRequest;
use App\Model\Order\BuyRequestProduct;
use App\Model\Order\BuyContractProduct;
use App\Model\Product\Brand;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class BuyRequestsController extends Controller
{
    public function index(Request $request) {
        $approver = BuyRequest::leftJoin('employees', 'employees.id', '=', 'buy_requests.approver_id')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        $brands = Brand::select(['id', 'name'])->get();
        return view('orders.buy_requests.index', compact(['approver', 'suppliers', 'brands']));
    }

    public function forApprover(Request $request) {
        $created_by = BuyRequest::leftJoin('employees', 'employees.id', '=', 'buy_requests.created_by')
            ->leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select(['employees.id', 'employee_infos.fullname as name'])
            ->distinct()
            ->get();
        $suppliers = Supplier::select(['id', 'fullname as name'])->get();
        $brands = Brand::select(['id', 'name'])->get();
        return view('orders.buy_requests.approver_index', compact(['created_by', 'suppliers', 'brands']));
    }

    public function searchData(Request $request) {
        $requests = BuyRequest::searchByFilter($request);

        return Datatables::of($requests)
            ->editColumn('code', function ($req) {
                return '<a href="'.route('buyRequest.show', $req->id).'">'.$req->code.'</a>';
            })
            ->editColumn('created_at', function ($req) {
                return Carbon::parse($req->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($req) {
                return $req->employee_create->fullname;
            })
            ->editColumn('approver', function ($req) {
                return $req->approver ? $req->approver->fullname : '';
            })
            ->editColumn('brand', function ($req) {
                return $req->brand->name;
            })
            ->editColumn('supplier', function ($req) {
                return $req->supplier->fullname;
            })
            ->editColumn('status', function ($req) {
                if ($req->status == 1) {
                    return '<span class="bg-success status-span">Đã duyệt</span>';
                } else if ($req->status == 2) {
                    return '<span class="bg-danger status-span">Chờ duyệt</span>';
                } else if ($req->status == 3) {
                    return '<span class="bg-danger status-span">Đang tạo</span>';
                } else if ($req->status == 4) {
                    return '<span class="bg-success status-span">Đã lập hợp đồng</span>';
                } else if ($req->status == 0) {
                    return '<span class="bg-danger status-span">Đã hủy</span>';
                }
            })
            ->addColumn('action', function ($req) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($req->canEdit()) {
                    $result = $result. ' <a href="'.route('buyRequest.edit', $req->id).'" class="dropdown-item" title="Sửa đề xuất"><i class="fa fa-angle-right"></i> Sửa đề xuất</a>';
                    // $result = $result. ' <a href="' . route('buyRequest.delete', $req->id) . '" title="Xóa đề xuất" class="dropdown-item delete"><i class="fa fa-angle-right"></i> Xóa đề xuất</a>';
                }
                if ($req->canView()) {
                    $result = $result. ' <a href="' . route('buyRequest.print', $req->id) . '" title="In" class="dropdown-item"><i class="fa fa-angle-right"></i> In</a>';
                }
                if ($req->canCreateBuyContract()) {
                    $result = $result. ' <a href="'.route('buyContract.create').'?request='.$req->id.'" class="dropdown-item" title="Tạo hợp đồng"><i class="fa fa-angle-right"></i> Tạo hợp đồng</a>';
                }
                $result = $result. '</div></div>';
                return $result;
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create(Request $request) {
        // if (empty($request->summary)) return view('not_found');
        $summary = OrderSummary::findOrFail($request->summary);
        // if (!$summary->canSuggest()) return view('not_found');
        $summary = OrderSummary::getDataForBuyRequest($request->summary);
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])->orderBy('fullname', 'ASC')->get();
        return view('orders.buy_requests.create', compact(['summary', 'suppliers']));
    }

    public function store(Request $request) {
        $rule = [
            'supplier_id' => 'required|exists:customers,id',
            'note' => 'nullable|max:255',
            'parent_id' => 'required|exists:order_summaries,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.expected_time' => 'required|date|after_or_equal:tomorrow',
            'products.*.note' => 'nullable|max:255',
            'total_cost' => 'required|numeric|min:1|max:999999999999',
            'total_product_cost' => 'required|numeric|min:1|max:999999999999',
            'vat_percent' => 'required|numeric|min:0|max:99',
            'vat_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:1|max:999999999999',
            'status' => 'required|in:2,3',
            'currency' => 'required',
            'attachments' => 'required|array|min:1',
            'attachments.*' => 'required|file|mimes:pdf',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999',
            'costs.*.attachment' => 'required|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
        ];

        $translate = [
            'supplier_id.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Không được nhập quá 255 ký tự',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.not_in' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.max' => 'Không được vượt quá 12 chữ số',
            'products.*.expected_time.required' => 'Bắt buộc phải nhập',
            'products.*.expected_time.date' => 'Không hợp lệ',
            'products.*.expected_time.after_or_equal' => 'Phải nhập ngày tương lai',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
            'total_cost.required' => 'Bắt buộc phải nhập',
            'total_cost.numeric' => 'Không hợp lệ',
            'total_cost.min' => 'Bắt buộc phải nhập',
            'total_cost.max' => 'Không được vượt quá 12 chữ số',
            'vat_percent.required' => 'Bắt buộc phải nhập',
            'vat_percent.numeric' => 'Không hợp lệ',
            'vat_percent.min' => 'Bắt buộc phải nhập',
            'vat_percent.max' => 'Không được vượt quá 99 chữ số',
            'vat_cost.required' => 'Bắt buộc phải nhập',
            'vat_cost.numeric' => 'Không hợp lệ',
            'vat_cost.max' => 'Không được vượt quá 12 chữ số',
            'payed_cost.required' => 'Bắt buộc phải nhập',
            'payed_cost.numeric' => 'Không hợp lệ',
            'payed_cost.min' => 'Bắt buộc phải nhập',
            'payed_cost.max' => 'Không được vượt quá 12 chữ số',
            'currency.required' => 'Bắt buộc phải nhập',
            'attachments.required' => 'Bắt buộc phải chọn',
            'attachments.min' => 'Bắt buộc phải chọn',
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Không hợp lệ',
            'costs.*.cost_id.required' => 'Bắt buộc nhập',
            'costs.*.cost_id.distinct' => 'Đã bị trùng',
            'costs.*.value.required' => 'Bắt buộc nhập',
            'costs.*.value.numeric' => 'Không hợp lệ',
            'costs.*.value.min' => 'Không hợp lệ',
            'costs.*.value.max' => 'Không hợp lệ',
            'costs.*.attachment.required' => 'Bắt buộc phải chọn',
            'costs.*.attachment.mimes' => 'Không hợp lệ',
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
            $json->message = "Tạo đề xuất thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $summary = OrderSummary::findOrFail($request->parent_id);

            if (!$summary->canSuggest()) {
                $json->success = false;
                $json->message = "Không có quyền!";
                return Response::json($json);
            }

            $summary->status = 4;
            $summary->save();
            $req = new BuyRequest();
            $req->summary_id = $summary->id;
            $req->supplier_id = $request->supplier_id;
            $req->currency = $request->currency;
            $req->brand_id = $summary->brand_id;
            $req->brand_name = $summary->brand->name;
            $req->note = $request->note;
            $req->total_product_cost = $request->total_product_cost;
            $req->total_cost = $request->total_cost;
            $req->vat_percent = $request->vat_percent;
            $req->vat_cost = $request->vat_cost;
            $req->payed_cost = $request->payed_cost;
            $req->code = randomString(16);
            $req->status = $request->status;
            $req->save();

            $req->generateCode();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_requests');
                $results[] = $req->attachments;
                $req->attachments = join(', ', $results);
            }

            $req->save();

            $req->syncCosts($request->costs);

            foreach($request->products as $p) {
                $product = new BuyRequestProduct();
                $summary_product = OrderSummaryProduct::where('summary_id', $req->summary_id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->firstOrFail();
                $product->product_id = $summary_product->product_id;
                $product->product_name = $summary_product->product_name;
                $product->model_id = $summary_product->model_id;
                $product->model_name = $summary_product->model_name;
                $product->all_barcodes = $summary_product->all_barcodes;
                $product->unit_id = $summary_product->unit_id;
                $product->unit_name = $summary_product->unit_name;
                $product->code = $summary_product->code;
                $product->price = $summary_product->price;
                $product->qty = $summary_product->total_qty;
                $product->hs_code = $summary_product->product->hs_code;
                $product->supplier_price = $p['supplier_price'];
                $product->expected_time = $p['expected_time'];
                $product->note = isset($p['note']) ? $p['note'] : '';
                $product->parent_id = $req->id;
                $product->save();
            }

            $json->success = true;
            $json->data = $req;

            if ($req->status == 3) {
                $json->message = "Đề xuất của bạn đã được lưu. Bạn cần gửi để đề xuất được xử lý";
            }

            if ($req->status == 2) {
                $notifications = [];
                foreach(Employee::withPermission('Duyệt đề xuất đặt hàng') as $user) {
                    $notification = [
                        'url' => route("buyRequest.show", $req->id, false),
                        'content' => Auth::user()->fullname." đã gửi đề xuất duyệt Proforma Invoice <b>".$req->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $req->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("buyRequest.show", $req->id, false),
                    'content' => Auth::user()->fullname." đã gửi đề xuất duyệt Proforma Invoice <b>".$req->code."</b>",
                    'sender_name' => $req->employee_create->fullname,
                    'sender_avatar' => $req->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("de_xuat_dat_hang", json_encode($message));
                $json->message = "Đề xuất của bạn đã được gửi";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show(Request $request, $id) {
        $req = BuyRequest::findOrFail($id);
        if (!$req->canView()) return view('not_found');
        $req = BuyRequest::getData($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])->orderBy('fullname', 'ASC')->get();
        return view('orders.buy_requests.show', compact(['req', 'suppliers']));
    }

    public function edit(Request $request, $id) {
        $req = BuyRequest::findOrFail($id);
        if (!$req->canEdit()) return view('not_found');
        $req = BuyRequest::getData($id);
        $suppliers = Supplier::where('status', 1)->select(['id', 'fullname'])->orderBy('fullname', 'ASC')->get();
        return view('orders.buy_requests.edit', compact(['req', 'suppliers']));
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = BuyRequest::findOrFail($id);
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $req->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

    public function update(Request $request, $id) {
        $req = BuyRequest::findOrFail($id);
        $json = new stdClass();
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }

        $rule = [
            'supplier_id' => 'required|exists:customers,id',
            'note' => 'nullable|max:255',
            'products' => 'required|array',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.unit_id' => 'required|exists:units,id',
            'products.*.supplier_price' => 'required|numeric|min:0|max:999999999999',
            'products.*.expected_time' => 'required|date|after_or_equal:tomorrow',
            'products.*.note' => 'nullable|max:255',
            'total_product_cost' => 'required|numeric|min:1|max:999999999999',
            'total_cost' => 'required|numeric|min:1|max:999999999999',
            'vat_percent' => 'required|numeric|min:0|max:99',
            'vat_cost' => 'required|numeric|min:0|max:999999999999',
            'payed_cost' => 'required|numeric|min:1|max:999999999999',
            'status' => 'required|in:2,3',
            'currency' => 'required',
            'attachments' => 'nullable|array',
            'attachments.*' => 'required|file|mimes:pdf',
            'costs.*.cost_id' => 'required|exists:costs,id|distinct',
            'costs.*.value' => 'required|numeric|max:999999999999',
            'costs.*.attachment' => 'required_without:costs.*.id|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg',
        ];

        if (!$request->documents) {
            $rule = array_merge($rule, [
                'attachments' => 'required|array|min:1',
            ]);
        }

        $translate = [
            'supplier_id.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Không được nhập quá 255 ký tự',
            'products.*.supplier_price.required' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.numeric' => 'Không hợp lệ',
            'products.*.supplier_price.min' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.not_in' => 'Bắt buộc phải nhập',
            'products.*.supplier_price.max' => 'Không được vượt quá 12 chữ số',
            'products.*.expected_time.required' => 'Bắt buộc phải nhập',
            'products.*.expected_time.date' => 'Không hợp lệ',
            'products.*.expected_time.after_or_equal' => 'Phải nhập ngày tương lai',
            'products.*.note.max' => 'Không được nhập quá 255 ký tự',
            'total_cost.required' => 'Bắt buộc phải nhập',
            'total_cost.numeric' => 'Không hợp lệ',
            'total_cost.min' => 'Bắt buộc phải nhập',
            'total_cost.max' => 'Không được vượt quá 12 chữ số',
            'vat_percent.required' => 'Bắt buộc phải nhập',
            'vat_percent.numeric' => 'Không hợp lệ',
            'vat_percent.min' => 'Bắt buộc phải nhập',
            'vat_percent.max' => 'Không được vượt quá 99 chữ số',
            'vat_cost.required' => 'Bắt buộc phải nhập',
            'vat_cost.numeric' => 'Không hợp lệ',
            'vat_cost.max' => 'Không được vượt quá 12 chữ số',
            'payed_cost.required' => 'Bắt buộc phải nhập',
            'payed_cost.numeric' => 'Không hợp lệ',
            'payed_cost.min' => 'Bắt buộc phải nhập',
            'payed_cost.max' => 'Không được vượt quá 12 chữ số',
            'currency.required' => 'Bắt buộc phải nhập',
            'attachments.required' => 'Bắt buộc phải chọn',
            'attachments.*.required' => 'Bắt buộc phải chọn',
            'attachments.*.file' => 'Không hợp lệ',
            'attachments.*.mimes' => 'Không hợp lệ',
            'costs.*.cost_id.required' => 'Bắt buộc nhập',
            'costs.*.cost_id.distinct' => 'Đã bị trùng',
            'costs.*.value.required' => 'Bắt buộc nhập',
            'costs.*.value.numeric' => 'Không hợp lệ',
            'costs.*.value.min' => 'Không hợp lệ',
            'costs.*.value.max' => 'Không hợp lệ',
            'costs.*.attachment.required_without' => 'Bắt buộc phải chọn',
            'costs.*.attachment.mimes' => 'Không hợp lệ',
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
            $json->message = "Sửa đề xuất thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $req->supplier_id = $request->supplier_id;
            $req->currency = $request->currency;
            $req->note = $request->note;
            $req->total_product_cost = $request->total_product_cost;
            $req->total_cost = $request->total_cost;
            $req->vat_percent = $request->vat_percent;
            $req->vat_cost = $request->vat_cost;
            $req->payed_cost = $request->payed_cost;
            $req->status = $request->status;

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'buy_requests');
                $results[] = $req->attachments;
                $req->attachments = join(', ', $results);
            }

            $req->save();


            $req->syncCosts($request->costs);

            foreach($request->products as $p) {
                $product = BuyRequestProduct::where('parent_id', $req->id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->firstOrFail();
                $product->hs_code = $product->product->hs_code;
                $product->supplier_price = $p['supplier_price'];
                $product->expected_time = $p['expected_time'];
                $product->note = isset($p['note']) ? $p['note'] : '';
                $product->save();
            }

            $json->success = true;

            if ($req->status == 3) {
                $json->message = "Đề xuất của bạn đã được lưu. Bạn cần gửi để đề xuất được xử lý";
            }

            if ($req->status == 2) {
                $notifications = [];
                foreach(Employee::withPermission('Duyệt đề xuất đặt hàng') as $user) {
                    $notification = [
                        'url' => route("buyRequest.show", $req->id, false),
                        'content' => Auth::user()->fullname." đã gửi đề xuất duyệt Proforma Invoice <b>".$req->code."</b>",
                        'status' => 0,
                        'receiver_id' => $user,
                        'created_by' => $req->created_by,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    array_push($notifications, $notification);
                }
                Notification::insert($notifications);

                $message = [
                    'url' => route("buyRequest.show", $req->id, false),
                    'content' => Auth::user()->fullname." đã gửi đề xuất duyệt Proforma Invoice <b>".$req->code."</b>",
                    'sender_name' => $req->employee_create->fullname,
                    'sender_avatar' => $req->employee_create->avatar,
                    'status' => 0,
                    'created_at' => Carbon::now()
                ];

                Redis::publish("de_xuat_dat_hang", json_encode($message));
                $json->message = "Đề xuất của bạn đã được gửi";
            }

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function approve(Request $request, $id) {
        $req = BuyRequest::findOrFail($id);
        $json = new stdClass();
        if (!$req->canApprove()) {
            $json->success = false;
            $json->message = "Không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'comment' => [
                Rule::requiredIf($request->status == 3),
                'max:255'
            ],
            'status' => 'required|in:1,3'
        ];

        $translate = [
            'comment.required' => 'Bắt buộc phải nhập',
            'comment.max' => 'Không được nhập quá 255 ký tự',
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
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {

            $req->comment = $request->comment;
            $req->status = $request->status;
            $req->approver_id = Auth::user()->id;
            if ($req->status == 1) {
                $req->approved_time = Carbon::now();
                $summary = OrderSummary::where('id', $req->summary_id)->firstOrFail();
                $summary->status = 1;
                $summary->save();
            }
            $req->save();

            $json->success = true;
            $json->message = "Thao tác thành công";

            $notification = new Notification();
            $notification->url = route("buyRequest.show", $req->id, false);
            if ($req->status == 1) {
                $notification->content = Auth::user()->fullname." đã duyệt đề xuất duyệt Proforma Invoice <b>".$req->code."</b>";
            } else {
                $notification->content = Auth::user()->fullname." không duyệt đề xuất duyệt Proforma Invoice <b>".$req->code."</b>";
            }
            $notification->status = 0;
            $notification->receiver_id = $req->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_".$req->created_by, messageFromNotification($notification));

            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function print(Request $request, $id) {
        $object = BuyRequest::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::DE_XUAT_DAT_HANG)->firstOrFail();
        $template = fillReport($template->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function syncPreviousPrices(Request $request) {
        $json = new stdClass();
        if (!$request->products) {
            $json->success = false;
            $json->message = "Chưa chọn hàng hóa";
            return Response::json($json);
        }
        $time = Carbon::now();
        $data = [];
        foreach ($request->products as $p) {
            if (!isset($p['product_id']) || !isset($p['unit_id'])) continue;
            $item = BuyContractProduct::from('buy_contract_products as bcp')
                ->join('buy_contracts as bc', 'bcp.parent_id', '=', 'bc.id')
                ->where('bcp.product_id', $p['product_id'])
                ->where('bcp.unit_id', $p['unit_id'])
                ->where('bc.created_at', '<', Carbon::now())
                // ->where('buy_contracts.status', 1)
                ->select(['bcp.supplier_price', 'bc.currency', 'bcp.unit_id', 'bcp.product_id'])
                ->orderBy('bc.created_at', 'DESC')
                ->first();
            if ($item) array_push($data, $item);
        }
        $json->success = true;
        $json->data = $data;
        return Response::json($json);
    }
}
