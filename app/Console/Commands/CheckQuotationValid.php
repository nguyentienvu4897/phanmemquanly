<?php

namespace App\Console\Commands;

use App\Model\Sale\ProjectQuotation;
use Illuminate\Console\Command;
use DB;
use App\Quotation;
use App\Model\Sale\ServiceQuotation;
use \Carbon\Carbon;

class CheckQuotationValid extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'quotation:valid';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cập nhật hiệu lực báo giá';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            $quotations = Quotation::where('status', 1)->get();
            foreach($quotations as $index => $q) {
                $expire = Carbon::parse($q->approved_date)->addDays($q->date_of_entering)->format('Y-m-d');
				if ($expire < date('Y-m-d')) {
					$q->status = 4;
					$q->save();
				}
            }

			$service_quotations = ServiceQuotation::where('status', ServiceQuotation::DA_DUYET)->get();
            foreach($service_quotations as $index => $q) {
                $expire = Carbon::parse($q->approved_time)->addDays($q->date_of_entering)->format('Y-m-d');
				if ($expire < date('Y-m-d')) {
					$q->status = ServiceQuotation::HET_HIEU_LUC;
					$q->save();
				}
            }

            $project_quotations = ProjectQuotation::where('status', ProjectQuotation::CO_HIEU_LUC)->get();
            foreach($project_quotations as $index => $q) {
                $expire = Carbon::parse($q->approved_time)->addDays($q->date_of_entering)->format('Y-m-d');
                if ($expire < date('Y-m-d')) {
                    $q->status = ProjectQuotation::HET_HIEU_LUC;
                    $q->save();
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            $this->error($e->getMessage());
        }

    }
}
