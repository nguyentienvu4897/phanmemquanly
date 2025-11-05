<?php

namespace App\Http\Controllers\Customercare;

use App\Http\Controllers\Controller;
use App\Http\Requests\BillAssignRequest;
use App\Http\Requests\CustomerCareQuestionRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Customers\CustomerCareBillDetail;
use App\Model\Customers\CustomerCareQuestion;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class CustomerCareQuestionController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.customer_care_questions';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');

        if($type == 'all') {
            if( ! auth()->user()->can('Xem tất cả thông báo hoàn thiện hồ sơ')) return view('not_found');
        }

        return view($this->view . '.index', compact('type'));
    }

    public function create() {
        return view($this->view . '.create');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $customerCareQuestions = CustomerCareQuestion::searchByFilter($request);

        return Datatables::of($customerCareQuestions)
            ->editColumn('name', function ($customerCareQuestion) {
                return '<a href="'.route('customerCareQuestions.show', $customerCareQuestion->id).'" target="_blank">'.$customerCareQuestion->name.'</a>';
            })
            ->editColumn('updated_by', function ($customerCareQuestion) {
                return $customerCareQuestion->employee_update->info->fullname;
            })
            ->editColumn('type', function ($customerCareQuestion) {
                return CustomerCareQuestion::TYPES[$customerCareQuestion->type]['name'];
            })
            ->editColumn('updated_at', function ($customerCareQuestion) {
                return $customerCareQuestion->updated_at->format("d/m/Y");
            })
            ->addColumn('action', function ($customerCareQuestion) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if($customerCareQuestion->canEdit()) {
                    $result = $result . ' <a href="' . route('customerCareQuestions.edit',
                            $customerCareQuestion->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }

                if($customerCareQuestion->canDelete()) {
                    $result = $result . ' <a href="' . route('customerCareQuestions.delete',
                            $customerCareQuestion->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['name', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param BillAssignRequest $request
     * @return JsonResponse
     */
    public function store(CustomerCareQuestionRequest $request)
    {
        DB::beginTransaction();
        try {
            $customerCareQuestion = new CustomerCareQuestion();
            $customerCareQuestion->name = $request->name;
            $customerCareQuestion->type = $request->type;
            $customerCareQuestion->note = $request->note;

            $customerCareQuestion->save();

            if($request->questions) {
               $customerCareQuestion->syncDetail($request->questions);
            }

            DB::commit();
            return $this->responseSuccess();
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
        $customerCareQuestion = CustomerCareQuestion::query()->with('questions')
            ->where('id', $id)
            ->firstOrFail();

        return view($this->view . '.show', compact('customerCareQuestion'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $customerCareQuestion = CustomerCareQuestion::query()->with('questions')
            ->where('id', $id)
            ->firstOrFail();

        if (! $customerCareQuestion->canEdit())  return view('not_found');

        return view($this->view . '.edit', compact('customerCareQuestion'));
    }

    /**
     * @param $id
     * @param CustomerCareQuestionRequest $request
     * @return JsonResponse
     */
    public function update(CustomerCareQuestionRequest $request, $id)
    {

        DB::beginTransaction();
        try {
            $customerCareQuestion = CustomerCareQuestion::findOrFail($id);
            $customerCareQuestion->name = $request->name;
            $customerCareQuestion->type = $request->type;
            $customerCareQuestion->note = $request->note;

            $customerCareQuestion->save();

            if($request->questions) {
                $customerCareQuestion->syncDetail($request->questions);
            }

            DB::commit();
            return $this->responseSuccess();
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $obj = CustomerCareQuestion::findOrFail($id);
        $obj->questions()->delete();
        $obj->delete();

        return redirect()->back()->with([
            'message' => 'Xóa thành công!',
            "alert-type" => "success"
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * lấy câu hỏi dựa vào loại chăm sóc
     */
    public function getQuestionByType(Request $request) {
        $customerCareQuestions = CustomerCareQuestion::query()
            ->with(['questions' => function($q) {
                $q->select(['*', 'id as question_id']);
            }])
            ->where('type', $request->type)->get();

        $customerCareQuestions = $customerCareQuestions->map(function ($question) {
            $question->questions->map(function ($q) {
                $q->details = collect();
                if($q->type_answer_1) {

                    $q->details->push(['type_answer' => 1]);
                }
                if($q->type_answer_2) {
                    $q->details->push(['type_answer' => 2]);
                }
                if($q->type_answer_3) {
                    $q->details->push(['type_answer' => 3]);
                }
                return $q;
            });

            return $question;
        });

        // map với bảng customer_care_bill_details (bảng trả lời của 1 phiếu)
        // để lấy câu trả lời của 1 phiếu
        if($request->customer_care_bill_id) {
            $customerCareBillDetail = CustomerCareBillDetail::query()
                ->where('customer_care_bill_id', $request->customer_care_bill_id)
                ->get();

            $customerCareQuestions = $customerCareQuestions->map(function ($question) use ($customerCareBillDetail) {
                foreach ($question->questions as $val) {
                    foreach ($customerCareBillDetail as $detail) {
                        if($val->id == $detail->question_id) {
                            $val->answer = $detail->answer;
                        }
                    }
                }
                return $question;
            });
        }

        return $this->responseSuccess($customerCareQuestions);
    }

}
