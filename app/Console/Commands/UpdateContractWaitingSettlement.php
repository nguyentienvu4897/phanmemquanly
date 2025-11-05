<?php

namespace App\Console\Commands;

use App\Services\Sale\UpdateContractWaitingSettlementService;
use Illuminate\Console\Command;

class UpdateContractWaitingSettlement extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:contract-waiting-settlement';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check các hợp đồng đủ điều kiện hạch toán và lưu vào bảng';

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
        // UpdateContractWaitingSettlementService::handleContractOrder();
        // UpdateContractWaitingSettlementService::handleRuleContract();
        // UpdateContractWaitingSettlementService::handleRuleContractWithBorrowSell();
        UpdateContractWaitingSettlementService::handleFirmContract();
        UpdateContractWaitingSettlementService::handleWrServiceContract();
    }
}
