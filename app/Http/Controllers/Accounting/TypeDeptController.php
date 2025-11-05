<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Requests\Accounting\TypeDeptStoreRequest;
use App\Http\Requests\Accounting\TypeDeptUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\IndentureStoreRequest;
use App\Http\Requests\Accounting\IndentureUpdateRequest;
use App\Model\Accounting\TypeDept;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TypeDeptController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        return view('accounting.type_depts.index');
    }

    public function searchData(Request $request)
    {
        $objects = TypeDept::searchByFilter($request);

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                $result = '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                $result .= '<a href="'. route('type-dept.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                return $result;
            })
            ->editColumn('status_text', function ($object) {
                if ($object->status) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                }
                return '<span class="bg-danger status-span">Khóa</span>';
            })
            ->addIndexColumn()
            ->rawColumns(['action','status_text'])
            ->make(true);
    }

    /**
     * @param TypeDeptStoreRequest $request
     * @return JsonResponse
     */
    public function store(TypeDeptStoreRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $object = new TypeDept();
            $object->saveDB($request);
            DB::commit();
            return $this->responseSuccess([], 'Thêm loại công nợ thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm loại công nợ thất bại!');
        }

    }

    public function update(TypeDeptUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            /** @var TypeDept $object */
            $object = TypeDept::query()->findOrFail($id);
            $object->saveDB($request);
            DB::commit();
            return $this->responseSuccess([], 'Cập nhật loại công nợ thành công!');
         } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật loại công nợ thất bại!');
        }
    }

    public function delete($id)
    {
        $object = Indenture::findOrFail($id);
        $object->delete();

        return redirect()->route('customer-dept')->with([
            "message" => "Xóa công nợ thành công!",
			"alert-type" => "success"
        ]);
    }

}
