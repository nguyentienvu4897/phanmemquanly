<?php

use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\AssemblyRequestExportables;
use Illuminate\Database\Seeder;

class UpdateRecordToAssembyRequestExportablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $records = AssemblyRequest::all();
        foreach ($records as $record) {
            $exportable = new AssemblyRequestExportables();
            $exportable->assembly_request_id = $record->id;
            $exportable->exportable_id = $record->exportable_id;
            $exportable->exportable_code = $record->exportable_code;
            $exportable->exportable_type = $record->exportable_type;

            $exportable->save();
        }
    }
}
