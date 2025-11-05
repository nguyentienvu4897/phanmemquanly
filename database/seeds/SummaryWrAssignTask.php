<?php

use App\Model\Customers\WrAssignTask;
use Illuminate\Database\Seeder;

class SummaryWrAssignTask extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_assign_tasks = WrAssignTask::query()->whereNotNull('parent_id')->get();
        foreach ($wr_assign_tasks as $wr_assign_task) {
            $wr_assign_task->summary = $this->summary($wr_assign_task);
            $wr_assign_task->save();
        }

    }
    public function summary ($object) {
        $amount_rate_effort_repair = 0;
        foreach ($object->product_repairs as $product_repair) {
            $amount_rate_effort_repair += ($product_repair->qty && $product_repair->is_completed) ? $product_repair->rate_effort : 0;
        }
        $amount_rate_effort_maintain = 0;
        foreach ($object->extend_products as $extend) {
            foreach ($extend->services as $service) {
                $amount_rate_effort_maintain += ($service->qty && $service->is_completed) ? $service->rate_effort : 0;
            }
        }
        $amount_rate_effort_p3 = 0;
        foreach ($object->work_p3 as $p) {
            $amount_rate_effort_p3 += $p->rate_effort;
        }

        return [
            'rate_effort' => [
                'repair' => $amount_rate_effort_repair,
                'maintain' => $amount_rate_effort_maintain,
                'repair_maintain' => $amount_rate_effort_repair + $amount_rate_effort_maintain,
                'work_p3' => $amount_rate_effort_p3,
                'total' => $amount_rate_effort_repair + $amount_rate_effort_maintain + $amount_rate_effort_p3
            ]
        ];
    }
}
