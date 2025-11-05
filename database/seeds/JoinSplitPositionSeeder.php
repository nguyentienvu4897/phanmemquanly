<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\Position;

class JoinSplitPositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            $warehouses = Warehouse::all();
            foreach($warehouses as $w) {
                if (!$w->join_split_position_id) {
                    $position = new Position();
                    $position->code = $w->code."-TACH-GHEP";
                    $position->name = "Vị trí tách ghép hàng";
                    $position->description = 'Tách ghép hàng';
                    $position->warehouse_id = $w->id;
                    $position->created_by = 13;
                    $position->save();

                    $w->join_split_position_id = $position->id;
                    $w->save();
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
