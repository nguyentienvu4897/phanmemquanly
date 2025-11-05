<?php

namespace App\Http\Controllers\Common;

use App\Http\Requests\QuotationTermRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\QuotationTerm;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use Yajra\DataTables\DataTables;

class QuotationTermsController extends Controller
{
    use ResponseTrait;

    protected $view = 'common.quotation_terms';

    /**
     * @return Application|Factory|View
     */
    public function index()
    {
        return view($this->view.'.index');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = QuotationTerm::searchByFilter($request);

        return Datatables::of($objects)

            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format('d/m/Y');
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at->format('d/m/Y');
            })
            ->addColumn('action', function ($object) {
                return '<a href="'.route('quotationTerms.edit', $object->id).'" title="Sửa" class="btn btn-mini btn-primary edit"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('quotationTerms.delete', $object->id) .'" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function create()
    {
        return view($this->view.'.create');
    }

    /**
     * @param QuotationTermRequest $request
     * @return JsonResponse
     */
    public function store(QuotationTermRequest $request)
    {
        $data = $request->only(['title', 'content', 'type']);
        $quotation_term = new QuotationTerm();
        $quotation_term->fill($data);
        $quotation_term->save();
        return $this->responseSuccess($quotation_term);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = QuotationTerm::findOrFail($id);
        return view($this->view.'.edit', compact(['object']));
    }

    /**
     * @param QuotationTermRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(QuotationTermRequest $request, $id)
    {
        $quotation_term = QuotationTerm::findOrFail($id);
        $data = $request->only(['title', 'content', 'type']);
        $quotation_term->fill($data);
        $quotation_term->save();
        return $this->responseSuccess($quotation_term);
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id)
    {

        $quotation_term = QuotationTerm::findOrFail($id);
        $quotation_term->delete();

        $message = array(
            "message" => "Xóa thành công!",
            "alert-type" => "success"
        );

        return redirect()->route('quotationTerms.index')->with($message);
    }
}
