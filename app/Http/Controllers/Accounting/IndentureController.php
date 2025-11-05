<?php

namespace App\Http\Controllers\Accounting;

use App\Http\Traits\ResponseTrait;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\IndentureStoreRequest;
use App\Http\Requests\Accounting\IndentureUpdateRequest;
use App\Model\Accounting\Indenture;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class IndentureController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        return view('accounting.indentures.index');
    }

    public function searchData(Request $request)
    {
        $objects = Indenture::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('customer_code', function ($object) {
                return $object->customer->code;
            })
            ->editColumn('loan_date', function ($object) {
                return Carbon::parse($object->loan_date)->format('d/m/Y');
            })
            ->editColumn('due_date', function ($object) {
                return Carbon::parse($object->due_date)->format('d/m/Y');
            })
            ->editColumn('status_text', function ($object) {
                if ($object->status) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                }
                return '<span class="bg-danger status-span">Khóa</span>';
            })
            ->addColumn('action', function ($object) {
                $result = '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ';
                $result .= '<a href="'. route('indenture.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
                return $result;
            })
            ->addIndexColumn()
            ->rawColumns(['name', 'action', 'status_text'])
            ->make(true);
    }

    /**
     * @param IndentureStoreRequest $request
     * @return JsonResponse
     */
    public function store(IndentureStoreRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $object = new Indenture();
            $object->saveDB($request);
            DB::commit();
            return $this->responseSuccess([], 'Thêm khế ước thành công!');
        } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Thêm khế ước thất bại!');
        }

    }

    public function update(IndentureUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            /** @var Indenture $object */
            $object = Indenture::query()->findOrFail($id);
            $object->saveDB($request);
            DB::commit();
            return $this->responseSuccess([], 'Cập nhật khế ước thành công!');
         } catch (\Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors('Cập nhật khế ước thất bại!');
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
