<?php

use App\Model\Common\OtherDeliveryPaymentRequest;
use App\Model\Warehouse\DeliveryPaymentRequest;
use App\Model\Warehouse\EmployeeDeliveryPayment;
use Illuminate\Database\Seeder;

class UpdateColumnDepartmentidToDeliveryPaymentsTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $delivery_payment_requests = DeliveryPaymentRequest::all();
        foreach ($delivery_payment_requests as $key => $d) {
            if ($d->company_id == null) {
                $d->company_id = $d->employee_create->info->company_id;
            }
            if ($d->department_id == null) {
                $d->department_id = $d->employee_create->info->department_id;
            }
            $d->save();
        }

        $other_delivery_payment_requests = OtherDeliveryPaymentRequest::all();
        foreach ($other_delivery_payment_requests as $key => $d) {
            if ($d->company_id == null) {
                $d->company_id = $d->employee_create->info->company_id;
            }
            if ($d->department_id == null) {
                $d->department_id = $d->employee_create->info->department_id;
            }
            $d->save();
        }

        $employee_delivery_payments = EmployeeDeliveryPayment::all();
        
        foreach ($employee_delivery_payments as $key => $d) {
            if ($d->company_id == null) {
                $d->company_id = $d->employee_create->info->company_id;
            }
            if ($d->department_id == null) {
                $d->department_id = $d->employee_create->info->department_id;
            }
            $d->save();
        }
    }
}
