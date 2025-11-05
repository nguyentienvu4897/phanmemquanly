<?php

namespace App\Jobs;

use App\ExcelExports\DetailTransportByDriverExcel;
use App\ExcelExports\TransportByDriverExcel;
use App\Mail\DetailTransportByDriverMail;
use App\Mail\TransportByDriverMail;
use App\Model\Accounting\AccountDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class DetailTransportByDriverMailJob implements ShouldQueue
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
        $datas = AccountDetail::detailTransportByDriverSearchData($request);
        $data = $datas->get();
        // detail driver
        $drivers = AccountDetail::accountDetailDeliveryTripAccounting($request);
        $otherDrivers = AccountDetail::otherAccountDetailDeliveryTripAccounting($request);
        $summary =  $data->toArray();
        foreach ($data as $item) {
            $sub = [];
            $detailEpl = collect($drivers)->where('employee_id', $item->employee_id)->toArray();
            $otherDetailEpl = collect($otherDrivers)->where('employee_id', $item->employee_id)->toArray();
            $sub = array_merge($detailEpl, $otherDetailEpl);
            $item->sub = $sub;
        }
        $summary_total_clx =  $summary ? collect($summary)->sum('work_CLX') : 0;
        $summary_total_xxe =  $summary ? collect($summary)->sum('work_XXE') : 0;
        $summary_total_cpk =  $summary ? collect($summary)->sum('work_CPK') : 0;
        $summary_total_vcd =  $summary ? collect($summary)->sum('work_VCD') : 0;
        $summary_phi_total =  $summary_total_clx + $summary_total_xxe + $summary_total_cpk + $summary_total_vcd;
        $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
        $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
        $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
        $summary_total_diff_per_km =   $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
        $total = [
            'summary_total_clx' => $summary_total_clx,
            'summary_total_xxe' => $summary_total_xxe,
            'summary_total_cpk' => $summary_total_cpk,
            'summary_total_vcd' => $summary_total_vcd,
            'summary_phi_total' => $summary_phi_total,
            'summary_total_km' => $summary_total_km,
            'summary_total_distance' => $summary_total_distance,
            'summary_total_diff_km' => $summary_total_diff_km,
            'summary_total_diff_per_km' => $summary_total_diff_per_km
        ];
        $file = (new DetailTransportByDriverExcel)
            ->forData($data, $total, $this->filter, $this->user)
            ->download('bao_cao_chi_tiet_chi_phi_van_chuyen_theo_lai_xe.xlsx')->getFile();

        Mail::to($this->user->email)->send(new DetailTransportByDriverMail($file));
    }
}
