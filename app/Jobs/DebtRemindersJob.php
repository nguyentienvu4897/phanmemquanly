<?php

namespace App\Jobs;

use App\Model\Sale\ContractStateDelivery;
use App\Model\Sale\DebtReminder;
use App\Model\Warehouse\ProductExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Auth;

class DebtRemindersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $product_export;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($product_export)
    {
        $this->product_export = $product_export;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $object = $this->product_export;
        // kiểm tra số lượng hàng đã xuất để tạo nhắc nợ tương ứng nếu có
        $contract_state_delivery = ContractStateDelivery::query()
            ->with('contract_process_payment')
            ->where('contract_id', $object->contract_id)
            ->get();
        if (count($contract_state_delivery)) {
            $state_delivery = $this->getStateDelivery($contract_state_delivery);
            $products_exported = $this->getProductsExported($object->contract_id);
            $states = $this->compareAndGetStates($state_delivery, $products_exported);
            $contract = $object->contract;
            $company_id = $object->employee_create->info->company_id;
            $this->checkAndCreateDebtReminder($states, $object->id, $contract, $company_id);
        }
    }

    /**
     * @param $contract_state_delivery
     * @return array
     */
    public function getStateDelivery($contract_state_delivery) {
        $state_delivery = [];
        $products = [];
        foreach ($contract_state_delivery as $state) {
            if(isset($products[$state->product_id])) {
                $products[$state->product_id] += $state->quantity;
            } else {
                $products[$state->product_id] = $state->quantity;
            }
            if ($state->contract_process_payment) {
                $contract_process_payment = $state->contract_process_payment;
                $state_delivery[] = [
                    'contract_payment' => [
                        'id' => $contract_process_payment->id,
                        'percent' => $contract_process_payment->percent,
                        'amount' => $contract_process_payment->amount,
                        'addition_content' => $contract_process_payment->addition_content
                    ],
                    'products' => $products
                ];
            }
        }
        return $state_delivery;
    }

    /**
     * @param $contract_id
     * @return array
     */
    public function getProductsExported($contract_id) {
        $products_exported = [];
        $product_exports = ProductExport::query()
            ->with(['products', 'products.lot'])
            ->where('contract_id', $contract_id)
            ->get();
        foreach ($product_exports as $product_export) {
            foreach ($product_export->products as $product) {
                if(isset($products_exported[$product->product_id])) {
                    $products_exported[$product->product_id] += intval($product->lot->qty);
                } else {
                    $products_exported[$product->product_id] = intval($product->lot->qty);
                }
            }
        }
        return $products_exported;
    }

    /**
     * @param $state_delivery
     * @param $products_exported
     * @return array
     */
    public function compareAndGetStates($state_delivery, $products_exported) {
        $states = [];
        foreach ($state_delivery as $state) {
            $products = $state['products'];
            $check = true;
            foreach ($products as $product_id => $qty) {
                if (isset($products_exported[$product_id]) && $qty >= $products_exported[$product_id]) {

                } else {
                    $check = false;
                    break;
                }
            }
            if ($check) $states[] = $state;
        }

        return $states;
    }

    public function checkAndCreateDebtReminder($states, $product_export_id, $contract, $company_id) {
        foreach ($states as $state) {
            $exists = DebtReminder::query()
                ->where([
                    'employee_id' => $contract->created_by,
                    'customer_id' => $contract->customer_id,
                    'contract_id' => $contract->id,
                    'contract_process_payment_id' => $state['contract_payment']['id'],
                ])
                ->first();
            if (!$exists) {
                $debt_reminder = new DebtReminder();
                $debt_reminder->fill([
                    'code' => $debt_reminder->generateCode(),
                    'employee_id' => $contract->created_by,
                    'customer_id' => $contract->customer_id,
                    'contract_id' => $contract->id,
                    'contract_process_payment_id' => $state['contract_payment']['id'],
                    'product_export_id' => $product_export_id,
                    'dept_value' => floatval($state['contract_payment']['amount']),
                    'status' => 1,
                    'note' => $state['contract_payment']['addition_content'],
                    'company_id' => $company_id
                ]);
                $debt_reminder->save();
            }
        }
    }
}
