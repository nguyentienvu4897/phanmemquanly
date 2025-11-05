<?php

namespace App\Http\Controllers\Sale\Firm;

use App\ExcelExports\CoordinateContractExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Accounting\OpeningContractCreateRequest;
use App\Http\Requests\Accounting\OpeningContractUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\OpeningContract;
use App\Model\Accounting\OpeningContract as ThisModel;
use App\Model\Common\ReportTemplate;
use App\Model\Division\Department\DivisionMarketDepartment;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Services\Contracts\SearchContractService;
use Carbon\Carbon;
use DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CoordinateContractController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.firm.coordinate';

    public function index(Request $request)
    {
        $type = $request->type ?? 'index';
        return view($this->view . '.index', compact('type'));
    }

    public function searchData(Request $request)
    {
        $objects = (new SearchContractService())->searchAllCoordinationContract($request);

        return Datatables::of($objects)
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('customer_id', function ($object) {
                return $object->customer->code . ' - ' . $object->customer->fullname;
            })
            ->editColumn('payed_cost', function ($object) use ($request) {
                return formatCurrency($object->payed_cost);
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at->format("d/m/Y");
            })
            ->editColumn('department_name', function ($object) {
                return $object->department_name;
            })
            ->editColumn('department_support_name', function ($object) {
                return $object->department_support_name;
            })
            ->editColumn('code', function ($object) {
                if ($object->type == 'firm_contract') {
                    $link = '<a target="_blank" href="' . route('firmContract.show', $object->id) . '">' . $object->code . '</a>';
                } else if ($object->type == 'zt_firm_contract') {
                    $link = '<a target="_blank" href="' . route('zt.firmContract.show', $object->id) . '">' . $object->code . '</a>';
                } else {
                    $link = '';
                }
                return $link;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, FirmContract::STATUSES);
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                $result = $result . '
                    <a href="' . route('firmContract.print', $object->id) . '" data-id="' . $object->id . '" target="_blank" title="In hợp đồng" class="dropdown-item print-contract">
                        <i class ="fa fa-angle-right"></i> In
                    </a>
                ';
                $result .= ' <a href="' . route('firmContract.paymentManage',
                    $object->id) . '" title="Quản lý hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                $result = $result . '</div></div>';
                return $result;
            })
            ->rawColumns(['action','status','code'])
            ->addIndexColumn()
            ->make(true);
    }

    public function printList(Request $request)
    {
        $objects = (new SearchContractService())->searchAllCoordinationContract($request)->get();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = $this->getListTableAttribute($objects);

        $template = ReportTemplate::where('id', ReportTemplate::DANH_SACH_HONG_DONG_PHOI_THUC_HIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    public function exportList(Request $request)
    {
        $objects = (new SearchContractService())->searchAllCoordinationContract($request)->get();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['TITLE'] = 'Danh sách hợp đồng phối hợp thực hiện';
        $result['CHI_TIET'] = $this->getListTableExportAttribute($objects);
        $result['COUNT_NUMBER'] = $objects->count() ?? 1;
        return (new CoordinateContractExport())
            ->forData($result)
            ->download('danh_sach_phoi_hop_thuc_hien.xlsx');

    }

    public static function getListTableAttribute($objects) {
        $data = '';

        foreach ($objects as $index => $object) {

            $status = array_find_el(FirmContract::STATUSES, function($el) use ($object) {
                return $el['id'] == $object->status;
            })['name'];

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center; text-align: center;border: 1px solid black" >'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.htmlspecialchars($object->code).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.(str_replace('&', ' &amp; ', $object->customer->code) . ' - ' .  htmlspecialchars(str_replace('&', ' &amp; ', $object->customer->fullname))) .'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: right;word-wrap: break-word">'. ($object->payed_cost ? formatCurrency($object->payed_cost) : '') .'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($object->department_name).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($object->department_support_name ?? '-').'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($object->created_at ? Carbon::parse($object->created_at)->format('d/m/Y') : '-').'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($status).'</td>';
            $data = $data.'</tr>';
        }

        $result = '<table style="width: 100%; font-size: 12px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px;"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 260px;"><b>Khách hàng</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Tổng thanh toán</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Phòng thực hiện</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Phòng hỗ trợ</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Ngày lập</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;

    }

    public static function getListTableExportAttribute($objects) {
        $data = '';

        foreach ($objects as $index => $object) {

            $status = array_find_el(FirmContract::STATUSES, function($el) use ($object) {
                return $el['id'] == $object->status;
            })['name'];

            $data = $data.'<tr>';
            $data = $data.'<td style="text-align: center; text-align: center;border: 1px solid black" >'.($index + 1).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.htmlspecialchars($object->code).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.(str_replace('&', ' &amp; ', $object->customer->code) . ' - ' .  htmlspecialchars(str_replace('&', ' &amp; ', $object->customer->fullname))) .'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: right;word-wrap: break-word">'. ($object->payed_cost ? $object->payed_cost : '') .'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($object->department_name).'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($object->department_support_name ?? '-').'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($object->created_at ? Carbon::parse($object->created_at)->format('d/m/Y') : '-').'</td>';
            $data = $data.'<td style="vertical-align: center;border: 1px solid black;text-align: left;word-wrap: break-word">'.($status).'</td>';
            $data = $data.'</tr>';
        }

        $result = '<table style="width: 100%; font-size: 12px;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 70px;"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 180px;"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; border: 1px solid black; text-align: center; width: 260px;"><b>Khách hàng</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Tổng thanh toán</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Phòng thực hiện</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Phòng hỗ trợ</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Ngày lập</b></td>
                    <td style="vertical-align: center;border: 1px solid black;text-align: center; width: 150px;word-wrap: break-word;"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            .$data.
            '</tbody>
        </table>';
        return $result;

    }

}
