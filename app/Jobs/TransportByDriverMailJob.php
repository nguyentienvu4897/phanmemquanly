<?php

namespace App\Jobs;

use App\ExcelExports\TransportByDriverExcel;
use App\Mail\TransportByDriverMail;
use App\Model\Accounting\AccountDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class TransportByDriverMailJob implements ShouldQueue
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
        $datas = AccountDetail::transportByDriverSearchData($request);
        $data = $datas->get();
        $summary =  $data->toArray();
        $summary_total_clx =  $summary ? collect($summary)->sum('work_CLX') : 0;
        $summary_total_xxe =  $summary ? collect($summary)->sum('work_XXE') : 0;
        $summary_total_cpk =  $summary ? collect($summary)->sum('work_CPK') : 0;
        $summary_total_vcd =  $summary ? collect($summary)->sum('work_VCD') : 0;
        $summary_phi_total =  $summary_total_clx + $summary_total_xxe + $summary_total_cpk + $summary_total_vcd;
        $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
        $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
        $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
        $summary_total_diff_per_km =  $summary ? collect($summary)->sum('diff_per_km') : 0;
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
        $file = (new TransportByDriverExcel)
            ->forData($data, $total, $this->filter, $this->user)
            ->download('bao_cao_tong_hop_chi_phi_van_chuyen_theo_lai_xe.xlsx')->getFile();

        Mail::to($this->user->email)->send(new TransportByDriverMail($file));
    }
}
