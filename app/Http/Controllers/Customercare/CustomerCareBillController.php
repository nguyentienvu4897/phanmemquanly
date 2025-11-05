<?php

namespace App\Http\Controllers\Customercare;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerCareBillRequest;
use App\Http\Requests\CustomerCareQuestionRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Customers\CustomerCareBillDetail;
use App\Model\Customers\CustomerCareBillDetailAnswer;
use App\Model\Customers\CustomerCareQuestion;
use App\Model\Customers\CustomerCareBill;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;

class CustomerCareBillController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.customer_care_bills';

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
        $customerCareBills = CustomerCareBill::searchByFilter($request);

        return Datatables::of($customerCareBills)
            ->editColumn('customer_id', function ($customerCareBill) {
                return $customerCareBill->customer ? $customerCareBill->customer->code . ' - ' . $customerCareBill->customer->fullname : '';
            })
            ->editColumn('customer_care_type', function ($customerCareBill) {
                return CustomerCareQuestion::TYPES[$customerCareBill->customer_care_type]['name'];
            })
            ->editColumn('customer_care_question_id', function ($customerCareBill) {
                return $customerCareBill->customerCareQuestion->name ?? '';
            })
            ->editColumn('customer_feedback', function ($customerCareBill) {
                return CustomerCareBill::FEEDBACKS[$customerCareBill->customer_feedback]['name'];
            })
            ->editColumn('updated_by', function ($customerCareBill) {
                return $customerCareBill->employee_update->fullname;
            })
            ->editColumn('updated_at', function ($customerCareBill) {
                return $customerCareBill->updated_at->format("d/m/Y");
            })
            ->addColumn('action', function ($customerCareBill) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if($customerCareBill->canEdit()) {
                    $result = $result . ' <a href="' . route('customerCareBills.edit',
                            $customerCareBill->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                }

                if($customerCareBill->canDelete()) {
                    $result = $result . ' <a href="' . route('customerCareBills.delete',
                            $customerCareBill->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['name', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @param CustomerCareBillRequest $request
     * @return JsonResponse
     */
    public function store(CustomerCareBillRequest $request)
    {
        DB::beginTransaction();
        try {
            $bill= new CustomerCareBill();
            $bill->customer_id = $request->customer_id;
            $bill->customer_care_type = $request->customer_care_type;
            $bill->customer_care_question_id = $request->customer_care_question_id;
            $bill->customer_rate = $request->customer_rate;
            $bill->customer_idea = $request->customer_idea;
            $bill->customer_feedback = $request->customer_feedback;

            $bill->save();

            if($request->questions) {

               foreach ($request->questions as $q) {
                 $billDetail = new CustomerCareBillDetail();
                   $billDetail->customer_care_bill_id = $bill->id;
                   $billDetail->question_id = $q['question_id'];
                   $billDetail->save();

                 foreach ($q['details'] as $detail) {
                     $answerDetail = new CustomerCareBillDetailAnswer();
                     $answerDetail->customer_care_bill_detail_id = $billDetail->id;
                     $answerDetail->type_answer = $detail['type_answer'];
                     $answerDetail->answer = $detail['answer'];

                     $answerDetail->save();
                 }

               }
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
        $customerCareQuestion = CustomerCareBill::query()->with('questions')
            ->where('id', $id)
            ->firstOrFail();

        return view($this->view . '.show', compact('customerCareQuestion'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $customerCareBill = CustomerCareBill::query()->with(['questions.details', 'customer'])
            ->where('id', $id)
            ->firstOrFail();
        $customerCareBill->questions = $customerCareBill->questions->map(function ($q) {
            $q->content = $q->question->content;
            return $q;
        });

        if (! $customerCareBill->canEdit())  return view('not_found');

        return view($this->view . '.edit', compact('customerCareBill'));
    }

    /**
     * @param $id
     * @param CustomerCareBillRequest $request
     * @return JsonResponse
     */
    public function update(CustomerCareBillRequest $request, $id)
    {

        DB::beginTransaction();
        try {
            $bill = CustomerCareBill::findOrFail($id);
            $bill->customer_id = $request->customer_id;
            $bill->customer_care_type = $request->customer_care_type;
            $bill->customer_care_question_id = $request->customer_care_question_id;
            $bill->customer_rate = $request->customer_rate;
            $bill->customer_idea = $request->customer_idea;
            $bill->customer_feedback = $request->customer_feedback;

            $bill->save();

            if($request->questions) {
                foreach ($bill->questions as $question) {
                    $question->details()->delete();
                }
                $bill->questions()->delete();

                foreach ($request->questions as $q) {
                    $billDetail = new CustomerCareBillDetail();
                    $billDetail->customer_care_bill_id = $bill->id;
                    $billDetail->question_id = $q['question_id'];
                    $billDetail->save();

                    foreach ($q['details'] as $detail) {
                        $answerDetail = new CustomerCareBillDetailAnswer();
                        $answerDetail->customer_care_bill_detail_id = $billDetail->id;
                        $answerDetail->type_answer = $detail['type_answer'];
                        $answerDetail->answer = $detail['answer'];

                        $answerDetail->save();
                    }

                }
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
        $obj = CustomerCareBill::findOrFail($id);
        $obj->questions()->delete();
        $obj->delete();

        return redirect()->back()->with([
            'message' => 'Xóa thành công!',
            "alert-type" => "success"
        ]);
    }

    public function hihihaha() {
        try {
            DB::table('customer_care_questions')->truncate();
            DB::table('customer_care_question_details')->truncate();
            DB::table('customer_care_bills')->truncate();
            DB::table('customer_care_bill_details')->truncate();
            DB::table('customer_care_bill_detail_answers')->truncate();

            dd('xóa thành công');
        } catch (\Exception $exception) {
            dd($exception->getMessage());
        }
    }
}
