<?php

namespace App\Jobs;

use App\ExcelExports\DetailEffectiveByDriverExcel;
use App\ExcelExports\DetailTripReportExportExcel;
use App\Mail\DetailEffectiveByDriverMail;
use App\Mail\DetailTransportByDriverMail;
use App\Mail\DetailTripReportExportMail;
use App\Mail\TransportByDriverMail;
use App\Model\Accounting\AccountDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DetailTripReportExportMailJob implements ShouldQueue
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
        $request = $this->request;
        $datas = AccountDetail::detailTripReportSearchData($request);
        $data = $datas->get();
        $exis = $data->where('type', 1)->pluck('dta_id')->values()->toArray();
        $eimp = $data->where('type', 2)->pluck('dta_id')->values()->toArray();
        $employees = AccountDetail::detailTripEmployeeReportSearchData($exis, $request);
        $employeesOther = AccountDetail::detailOtherTripEmployeeReportSearchData($eimp, $request);
        foreach ($data as $item) {
            $detailEmployee = collect($employees)->where('id', $item->dta_id)->where('type', $item->type)->toArray() ?? [];
            $detailEmployeeExport = collect($employeesOther)->where('id', $item->dta_id)->where('type', $item->type)->toArray() ?? [];
            $mergEmp = array_merge($detailEmployeeExport, $detailEmployee);
            $item->sub = array_values($mergEmp);
        }
        $file = (new DetailTripReportExportExcel)
            ->forData($data, $this->filter, $this->user)
            ->download('bao_cao_chi_tiet_chuyen_xe.xlsx')->getFile();

        Mail::to($this->user->email)->send(new DetailTripReportExportMail($file));
    }
}
