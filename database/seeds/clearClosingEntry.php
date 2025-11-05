<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Accounting\ClosingEntryDetail;
use Illuminate\Database\Seeder;

class clearClosingEntry extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $closing_entries = ClosingEntry::query()->whereIn('code', ['TPE.KCCPPT2024.00007', 'TPE.KCCPPT2024.00008', 'TPE.KCCPPT2024.00005', 'TPE.KCCPPT2024.00006'])->get();
        foreach ($closing_entries as $closing_entry) {
            ClosingEntryDetail::query()->where('parent_id', $closing_entry->id)->delete();
            AccountDetail::query()->where('invoiceable_type', ClosingEntry::class)->where('invoiceable_id', $closing_entry->id)->delete();
            $closing_entry->delete();
        }
    }
}
