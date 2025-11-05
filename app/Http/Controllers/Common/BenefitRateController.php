<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\BenefitRateHasGroupProducts;
use App\Model\Common\BenefitRates as ThisModel;
use App\Model\Product\Group;
use Yajra\DataTables\DataTables;
use stdClass;
use Validator;
use Response;
use Illuminate\Http\JsonResponse;

class BenefitRateController extends Controller
{
    use ResponseTrait;

    protected $view = 'common.benefit_rates';

    public function index()
    {
        return view($this->view . '.index');
    }

    public function searchData(Request $request)
    {
        $objects = ThisModel::searchByFilter($request);
        return DataTables::of($objects)
            ->editColumn('product_groups', function ($object) {
                $product_groups = $object->groups;
                $string = '';
                if ($product_groups) {
                    foreach ($product_groups as $group) {
                        $group_name = Group::where('id', $group['group_id'])->first('name');
                        $string .= $group_name->name. ' <br>';
                    }
                }
                return $string;
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at ? $object->updated_at->format("d/m/Y - H:i") : '';
            })
            ->addColumn('action', function ($object) {
                return '<a href="javascript:void(0);" title="Sửa" class="btn btn-mini btn-primary edit-item"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="' . route('benefit_rates.delete',
                        $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove" ></i></a>';
            })
            ->rawColumns(['product_groups', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request)
    {
        try {
            $data = ThisModel::query()->with(['groups'])->where('id', $request->id)->get();

            $data = $data->map(function ($item) {
                $item->product_groups = $item->groups->map(function ($g) {
                    return $g->group_id;
                });

                return $item;
            })->first();


            return $this->responseSuccess($data);
        }catch (\Exception $exception) {
            \Log::info($exception);
        }

    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => ['required', function ($attribute, $value, $fail) use ($request) {
                    if ($request->id) {
                        $obj = ThisModel::query()->where(
                            [
                                'name' => $value,
                                'company_id' => auth()->user()->info->company_id
                            ]
                        )->where('id', '!=', $request->id);
                    } else {
                        $obj = ThisModel::query()->where(
                            [
                                'name' => $value,
                                'company_id' => auth()->user()->info->company_id
                            ]
                        );
                    }

                    if($obj->exists()) {
                        return $fail('Đã tồn tại');
                    }
                }],
                'coefficient' => 'required|numeric',
                'product_groups' => ['required', 'array', function ($attribute, $value, $fail) use ($request) {
                    foreach ($value as $group) {
                        if ($request->id) {
                            $obj = BenefitRateHasGroupProducts::query()->where(
                                [
                                    'group_id' => $group,
                                ]
                            )->where('benefit_rate_id', '!=', $request->id);
                        } else {
                            $obj = BenefitRateHasGroupProducts::query()->where(
                                [
                                    'group_id' => $group,
                                ]
                            );
                        }

                        if($obj->exists()) {
                            $group_name = Group::findOrFail($group)->name;
                            return $fail($group_name. ' đã thuộc vào 1 loại tỷ lệ hưởng');
                        }
                    }
                }],
            ],
            [
                'coefficient.numeric' => 'Không đúng định dạng',
            ]
        );

        $json = new stdClass();

        if ($validator->fails()) {
            $json->success = false;
            $json->errors = $validator->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        $attributes = $request->all();

        if (isset($request->id)) {
            $object = ThisModel::findOrFail($request->id);
        } else {
            $object = new ThisModel();
        }
        $object->name = $attributes['name'];
        $object->coefficient = $attributes['coefficient'];

        $object->save();

        $object->syncGroup($attributes['product_groups']);

        return $this->responseSuccess($object);
    }

    public function delete($id)
    {
        $object = ThisModel::query()->find($id);
        $object->groups()->delete();

        $object->delete();
        $message = array(
            "message" => "Xóa tỷ lệ hưởng công khoán thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('benefit_rates.index')->with($message);
    }
}
