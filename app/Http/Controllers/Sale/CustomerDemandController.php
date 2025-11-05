<?php

namespace App\Http\Controllers\Sale;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\CustomerDemand;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\DataTables;
use Validator;

class CustomerDemandController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.customer_demands';

    public function index()
    {
        return view($this->view . '.index');
    }

    public function searchData(Request $request)
    {
        $accountBanks = CustomerDemand::searchByFilter($request);

        return Datatables::of($accountBanks)
            ->addColumn('action', function ($object) {
                $str =  '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> '.
                    '<a href="'. route('customerDemands.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a> &nbsp;';

                if($object->status == 1) {
                    $str .= '<a href="javascript:void(0)" title="Khóa" class="btn btn-mini btn-danger block"><i class="fa fa-lock"></i></a>';
                } else {
                    $str .= '<a href="javascript:void(0)" title="Mở khóa" class="btn btn-mini btn-success block"><i class="fa fa-lock"></i></a>';
                }

                return $str;
            })
            ->addColumn('status_custom', function ($object) {
                if ($object->status == 1) {
                    return '<span class="bg-success status-span">Đang hoạt động</span>';
                } else if ($object->status == 0) {
                    return '<span class="bg-danger status-span">Khóa</span>';
                }
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('updated_at', function ($object) {
                return Carbon::parse($object->updated_at)->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->rawColumns(['action', 'status_custom'])
            ->addIndexColumn()
            ->make(true);
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:customer_demands',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Tên nhu cầu đã tồn tại',
            ]
        );

        $json = new \stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        try {
            CustomerDemand::query()->create(['name' => $request->name]);

            return $this->responseSuccess();
        } catch (\Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function fastStore(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:customer_demands',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Tên nhu cầu đã tồn tại',
            ]
        );

        $json = new \stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        try {
            $obj = CustomerDemand::query()->create(['name' => $request->name]);

            return $this->responseSuccess(['id' => $obj->id, 'name' => $obj->name]);
        } catch (\Exception $e) {
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }
    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:customer_demands,name,'.$id,

            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Tên nhu cầu đã tồn tại',
            ]
        );

        $json = new \stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        try {
            $obj = CustomerDemand::query()->findOrFail($id);
            $obj->name = $request->name;
            $obj->save();

            return $this->responseSuccess();
        } catch (\Exception $e) {
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        $obj = CustomerDemand::query()->find($id);

        if($obj->canDelete()) {
            $obj->delete();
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

        return redirect()->route('customerDemands.index')->with($message);
    }

    public function block($id)
    {
        $obj = CustomerDemand::query()->findOrFail($id);
        if($obj->status == 1) {
            $obj->status = CustomerDemand::STATUS_BLOCK;
        } else {
            $obj->status = CustomerDemand::STATUS_ACTIVE;
        }

        $obj->save();

        return $this->responseSuccess();
    }
}
