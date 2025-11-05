<?php

use Illuminate\Database\Seeder;

class DeleteFileHandoverAcceptanceRecord extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       \App\Model\Common\File::query()
            ->where('fileable_type', \App\Model\Customers\HandoverAcceptanceRecord::class)
            ->where('created_at', '<', '2023-04-01')->delete();
    }
}
