<?php

namespace App\Jobs;

use App\ExcelExports\DetailEffectiveByDriverExcel;
use App\ExcelExports\DetailEffectiveTransportByDriverExcel;
use App\Mail\DetailEffectiveByDriverMail;
use App\Mail\DetailEffectiveTransportByDriverMail;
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

class DetailEffectiveTransportByDriverMailJob implements ShouldQueue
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
        $datas = AccountDetail::detailEffectiveTransportByDriverSearchData($request);
        $data = $datas->get();
        $summary =  $data->toArray();
        $summary_total_km =  $summary ? collect($summary)->sum('total_km') : 0;
        $summary_total_distance =  $summary ? collect($summary)->sum('total_distance') : 0;
        $summary_total_diff_km =  $summary ? collect($summary)->sum('diff_km') : 0;
        $summary_total_diff_per_km =  $summary ? ($summary_total_diff_km / $summary_total_km) * 100 : 0;
        $summary_total_cost_need_allocation =  $summary ? collect($summary)->sum('cost_need_allocation') : 0;
        $summary_total_transport =  $summary ? collect($summary)->sum('total_transport') : 0;
        $total = [
            'summary_total_km' => $summary_total_km,
            'summary_total_distance' => $summary_total_distance,
            'summary_total_diff_km' => $summary_total_diff_km,
            'summary_total_diff_per_km' => $summary_total_diff_per_km,
            'summary_total_cost_need_allocation' => $summary_total_cost_need_allocation,
            'summary_total_transport' => $summary_total_transport
        ];
        $file = (new DetailEffectiveTransportByDriverExcel)
            ->forData($data, $total, $this->filter, $this->user)
            ->download('bao_cao_hieu_qua_gop_xe_van_tai.xlsx')->getFile();

        Mail::to($this->user->email)->send(new DetailEffectiveTransportByDriverMail($file));
    }
}
