<?php

namespace App\Http\Controllers\Sale;

use App\Http\Controllers\Controller;
use App\Http\Requests\LevelStoreRequest;
use App\Http\Requests\LevelUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\Level as ThisModel;
use App\Model\Sale\ServiceLevel;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class LevelController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.levels';

    public function index()
    {
        return view($this->view . '.index');
    }

    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)

            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0)" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('level.delete',
                        $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->rawColumns(['action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        return view($this->view . '.create');
    }

    public function edit($id)
    {
        $object = ThisModel::findOrFail($id);
        return view($this->view . '.edit', compact(['object']));
    }

    // Hàm tạo mới
    public function store(LevelStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->name = $request->name;

            $object->save();

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(LevelUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);

            $object->name = $request->name;

            $object->save();

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function delete($id)
    {
        if(ServiceLevel::query()->where('level_id', $id)->exists()) {
            $message = array(
                "message" => "Không được phép xóa!",
                "alert-type" => "warning"
            );

            return redirect()->route('level.index')->with($message);

        }

        ThisModel::destroy($id);
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('level.index')->with($message);
    }


}
