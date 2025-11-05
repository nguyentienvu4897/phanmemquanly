<?php

namespace App\Http\Controllers\Sale;

use App\Http\Controllers\Controller;
use App\Http\Requests\NoteMaintenanceStoreRquest;
use App\Http\Requests\NoteMaintenanceUpdateRquest;
use App\Http\Traits\ResponseTrait;
use App\Model\Sale\NoteMaintenance as ThisModel;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Response;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class NoteMaintenanceController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.note_maintenance';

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
                return '<a href="' . route('note_maintenance.edit',
                        $object->id) . '" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('note_maintenance.delete',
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
    public function store(NoteMaintenanceStoreRquest $request)
    {
        $json = new stdClass();
        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->name = $request->name;
            $object->key_name = $request->key_name;
            $object->description = $request->description;

            $object->save();

            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            $this->responseErrors('Có lỗi xảy ra!');
        }
    }

    public function update(NoteMaintenanceUpdateRquest $request, $id)
    {

        $json = new stdClass();
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);

            $object->name = $request->name;
            $object->key_name = $request->key_name;
            $object->description = $request->description;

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
        ThisModel::destroy($id);

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('note_maintenance.index')->with($message);
    }


}
