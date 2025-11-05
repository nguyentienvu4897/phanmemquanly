<?php

namespace App\Http\Controllers\Website;

use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Website\Exception;
use Illuminate\Http\Request;
use Response;
use App\Model\Common\Drive;
use App\Model\Website\Post as ThisModel;
use Yajra\DataTables\DataTables;
use Illuminate\Validation\Rule;
use Validator;
use stdClass;
use DB;
use Auth;
use App\Http\Controllers\Controller;
use \Carbon\Carbon;
use Illuminate\Support\Str;

class PostController extends Controller
{
    protected $view = 'common.posts';

    public function showPage()
    {
        $objects = ThisModel::orderBy('created_at','desc')->get();
        return view($this->view.'.showPage', compact('objects'));
    }

    public function showAllNotify()
    {
        $objects = ThisModel::where('notify', 1)->orderBy('created_at','desc')->paginate(15);
        return view($this->view.'.showAllNotify', compact('objects'));
    }

    public function show($slug)
    {
        $post = ThisModel::where('slug',$slug)->first();
        return view($this->view.'.showPost', compact('post'));
    }

    public function index()
    {
        return view($this->view.'.index');
    }
    // Hàm phân trang, search cho datatable.
    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->addColumn('action', function ($object) {
                return '<a href="'.route('post.edit', $object->id).'" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('post.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->editColumn('image', function ($object) {
                return '<img width="160" height="120" src="'.$object->image.'">';
            })
            ->editColumn('created_at', function ($object) {
                return Carbon::parse($object->created_at)->format("d/m/Y");
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return Carbon::parse($object->updated_at)->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->addIndexColumn()
            ->rawColumns(['action', 'image'])
            ->make(true);
    }

    public function create()
    {
        return view($this->view.'.create');
    }

    public function edit($id)
    {
        $object = ThisModel::getDataForEdit($id);
        return view($this->view.'.edit', compact(['object']));
    }

    // Hàm tạo mới
    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'title' => 'required|unique:posts,title',
                'intro' => 'nullable|max:255',
                'body' => 'required',
                'image' => 'nullable|file|mimes:png,jpg,jpeg|max:3072',
                'attach' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
            ],
            [
                'title.required' => 'Bắt buộc nhập',
                'title.unique' => 'Đã tồn tại',
                'intro.max' => 'Tiêu đề không được quá 255 ký tự',
                'body.required' => 'Bắt buộc nhập',
                'image.required' => 'Bắt buộc phải chọn',
                'attach.max' => 'File quá lớn',
                'image.max' => 'File quá lớn',
                'attach.mimes' => 'File không hợp lệ',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = new ThisModel();

            $object->title = $request->title;
            $object->slug = Str::slug($request->title, '-');
            $object->intro = $request->intro;
            $object->body = $request->body;
            $request->price_change_notify == 1 ? $object->price_change_notify = 1 : $object->price_change_notify = 0;
            $request->notify == 1 ? $object->notify = 1 : $object->notify = 0;

            if ($request->image) {
                $image = saveImage($request->image, 'posts', 800, 600, true);
                $object->image = $image;
            }

            if ($request->attach) {
                $s3Client = new CmcS3Helper();
                $attach = $s3Client->putFile($request->attach, 'posts');
                $object->attach = $attach;
            }

            $object->save();

            DB::commit();

            $json->success = true;
            $json->message = "Tạo thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'title' => 'required|unique:posts,title,'.$id,
                'intro' => 'nullable|max:255',
                'body' => 'required',
                'image' => 'nullable|file|mimes:png,jpg,jpeg|max:3072',
                'attach' => 'nullable|file|mimes:png,jpg,jpeg,pdf,zip,rar|max:10240',
            ],
            [
                'title.required' => 'Bắt buộc nhập',
                'title.unique' => 'Đã tồn tại',
                'intro.max' => 'Tiêu đề không được quá 255 ký tự',
                'body.required' => 'Bắt buộc nhập',
                'attach.max' => 'File không quá 10MB',
                'image.max' => 'File không quá 3MB',
                'attach.mimes' => 'File không hợp lệ',
            ]
        );


        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object = ThisModel::findOrFail($id);

            $object->title = $request->title;
            $object->slug = Str::slug($request->title, '-');
            $object->intro = $request->intro;
            $object->body = $request->body;
            $request->price_change_notify == 1 ? $object->price_change_notify = 1 : $object->price_change_notify = 0;
            $request->notify == 1 ? $object->notify = 1 : $object->notify = 0;
            

            if ($request->image) {
                $image = saveImage($request->image, 'posts', 800, 600, true);
                $object->image = $image;
            }

            if ($request->attach) {
                $s3Client = new CmcS3Helper();
                $attach = $s3Client->putFile($request->attach, 'posts');
                $object->attach = $attach;
            }


            $object->save();
            // NotificationHelper::sendNotifyWithCompany('T');
            DB::commit();
            $json->success = true;
            $json->message = "Cập nhật thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            $json->success = false;
            $json->message = "Có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        $object->delete();
        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('post.index')->with($message);
    }

    public function getDataPost(Request $request)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($request->id);
        $object->created_by_employee = $object->employee_create->fullname;
        $object->created_time = Carbon::parse($object->created_at)->format("H:i:s - d/m/Y");
        $json->data = $object;
        return Response::json($json);
    }
}
