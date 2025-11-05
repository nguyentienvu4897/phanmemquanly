<?php

use App\Model\Warehouse\PositionInventory;
use App\Model\Warehouse\SelfInventory;
use Illuminate\Database\Seeder;

class UpdateApproveTimeToPositionInventoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $position_inventories = PositionInventory::all();
        foreach ($position_inventories as $key => $p) {
            if (isset($p->approver_id)) {
                $p->approve_time = $p->updated_at;
                $p->save();
            }
        }

        $self_inventories = SelfInventory::all();
        foreach ($self_inventories as $key => $p) {
            if (isset($p->approver_id)) {
                $p->approve_time = $p->updated_at;
                $p->save();
            }
        }
    }
}
