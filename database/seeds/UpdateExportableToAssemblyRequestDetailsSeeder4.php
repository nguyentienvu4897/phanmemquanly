<?php

use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\AssemblyRequestDetail;
use Illuminate\Database\Seeder;

class UpdateExportableToAssemblyRequestDetailsSeeder4 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $records = AssemblyRequest::whereNotNull('exportable_id')->get();
        foreach ($records as $record) {
            $details = AssemblyRequestDetail::where('assembly_request_id', $record->id)->get();
            foreach ($details as $detail) {
                $detail->exportable_id = $record->exportable_id;
                $detail->exportable_code = $record->exportable_code;
                $detail->exportable_type = $record->exportable_type;

                $detail->save();
            }
        }
    }
}
