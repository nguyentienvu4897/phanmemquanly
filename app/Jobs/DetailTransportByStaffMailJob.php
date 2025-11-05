<?php

namespace App\Jobs;

use App\ExcelExports\DetailTransportByDriverExcel;
use App\ExcelExports\DetailTransportByStaffExcel;
use App\ExcelExports\TransportByDriverExcel;
use App\Mail\DetailTransportByDriverMail;
use App\Mail\DetailTransportByStaffMail;
use App\Mail\TransportByDriverMail;
use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\WarehouseExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DetailTransportByStaffMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $userIsBoss;
    protected $filter;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $userIsBoss)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->filter = $request->all();
        $this->userIsBoss = $userIsBoss;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $datas = AccountDetail::transportByStaffDepartmentSearchData($this->request);
        $data = $datas->get();
        // detail staff
        $employees = AccountDetail::transportByStaffEmployeeSearchData($this->request);
        $dla = AccountDetail::transportByStaffDeliveryTripAccounting($this->request);
        $warehouseExport = WarehouseExport::select('we.id', 'per.code', DB::raw("COALESCE(wsc.code,fc.code) as contract_code"))
            ->from('warehouse_exports as we')
            ->join('warehouse_export_requests as wer', 'wer.id', '=', 'we.warehouse_export_request_id')
            ->join('product_export_requests as per', 'per.id', '=', 'wer.product_export_request_id')
            ->leftjoin('wr_service_contracts as wsc', 'wsc.id', '=', 'per.wr_service_contract_id')
            ->leftjoin('firm_contracts as fc', 'fc.id', '=', 'per.firm_contract_id')
            ->get()
            ->toArray();
        foreach ($data as $item) {
            $detailEmployee = collect($employees->get())->where('department_id', $item->department_id)->toArray();
            foreach ($detailEmployee as $key => $e) {
                $delevertTripAccounting = collect($dla)->where('employee_id', $e['employee_id'])->toArray();
                foreach ($delevertTripAccounting as $k => $ac) {
                    $wh = explode(',', $ac['warehouse_export_ids']);
                    $whe = collect($warehouseExport)->whereIn('id', $wh)->toArray();
                    $code = [];
                    $contract_code = [];
                    foreach ($whe as $we) {
                        $code[] = $we['code'];
                        if ($we['contract_code'] ?? '') {
                            $contract_code[] = $we['contract_code'];
                        }
                    }
                    $delevertTripAccounting[$k]['warehouse_export_code'] = implode(', ', $code);
                    $delevertTripAccounting[$k]['contract_code'] = implode(', ', $contract_code);
                }
                $detailEmployee[$key]['detail'] = $delevertTripAccounting;
            }
            $item->sub = $detailEmployee;
        }
        $summary_total_freight =  $data ? collect($data)->sum('total_freight') : 0;
        $total = [
            'summary_total_freight' => $summary_total_freight,
        ];
        $file = (new DetailTransportByStaffExcel)
            ->forData($data, $total, $this->filter, $this->user)
            ->download('bao_cao_chi_phi_van_chuyen_theo_nhan_vien_kinh_doanh.xlsx')->getFile();
        Mail::to($this->user->email)->send(new DetailTransportByStaffMail($file));
    }
}
