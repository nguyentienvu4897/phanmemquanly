<?php

use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MergeSupplierToCustomerSeeder extends Seeder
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
            $suppliers = Supplier::all();
            foreach ($suppliers as $supplier) {
                $conditions = [];
                if ($supplier->type == 2) {
                    $conditions['tax_code'] = $supplier->tax_code;
                } else {
                    if ($supplier->mobile) {
                        $conditions['mobile'] = $supplier->mobile;
                    }

                    if ($supplier->email) {
                        $conditions['email'] = $supplier->email;
                    }

                    $conditions['fullname'] = $supplier->fullname;
                }

                $customer = Customer::query()
                    ->where($conditions)
                    ->orWhere('code', $supplier->code)
                    ->first();

                if (!$customer) {
                    $customer = new Customer();
                    $customer->code = $supplier->code;
                    $customer->created_by = $supplier->created_by;
                    $customer->updated_by = $supplier->updated_by;
                    $customer->is_customer = false;

                    var_dump("[CREATE] Sync supplier: " . $supplier->fullname);
                } else {
                    var_dump("[UPDATE] Sync supplier : " . $supplier->fullname);
                }
                $supplier_id = $supplier->id;
                $attributes = $supplier->attributesToArray();
                $attributes['customer_type'] = $attributes['type'];

                $attributes_except = [
                    'id', 'type', 'customer_id', 'code',
//                    'created_by', 'updated_by',
                    'created_at', 'updated_at'
                ];
                $data = [];
                foreach ($attributes as $key => $value) {
                    if ($value && !in_array($key, $attributes_except)) {
                        $data[$key] = $value;
                    }
                }

                $customer->forceFill($data);
                $customer->is_supplier = true;
                $customer->save();

                $customer_id = $customer->id;

                $supplier->supplier_banks()->update(['supplier_id' => $customer_id]);
                $supplier->contacts()->update(['supplier_id' => $customer_id]);
                $supplier->deputies()->update(['supplier_id' => $customer_id]);
                $supplier->groups()->update(['supplier_id' => $customer_id]);
                $supplier->histories()->update(['supplier_id' => $customer_id]);
                $supplier->versions()->update(['supplier_id' => $customer_id]);

                DB::table('vehicles')->where('owner', $supplier_id)->update(['owner' => $customer_id]);
                DB::table('account_details')->where('supplier_id', $supplier_id)->update(['customer_id' => $customer_id]);

                $tables_name = [
                    'product_suppliers',
                    'tmp_product_suppliers',
                    'inland_order_request_products',
                    'inland_buy_contracts',
                    'product_arrived_notifies',
                    'product_import_requests',
                    'warehouse_import_requests',
                    'warehouse_imports',
                    'buy_contracts',
                    'buy_contract2',
                    'buy_requests',
                    'inland_buy_contract2',
                    'inland_product_arrived_notifies',
                    'product_arrived_notify2',
                    'rule_inland_buy_contracts',
                    'rule_inland_product_arrived_notifies',
                    'external_equipments',

                    'bill_income_details',
                    'bill_income_report_details',
                    'bill_income_request_details',
                    'bill_payment_details',
                    'bill_payment_requests',
                    'bill_payment_request_details',

                    'order_summary2',
                    'order_import_requests',
                    'delivery_contracts',
                    'delivery_cost_summary_quotations',
                    'delivery_payment_requests',
                    'import_costs',
                    'model_costs',
                    'other_delivery_payment_requests',
                    'project_analysis_costs',
                    'project_quotation_costs'
                ];

                foreach ($tables_name as $table) {
                    DB::table($table)->where('supplier_id', $supplier_id)->update(['supplier_id' => $customer_id]);
                }

                $tables_name = [
                    'activity_has_delivery_trips',
                    'delivery_payment_request_details',
                    'delivery_trips',
                    'other_delivery_trips'
                ];
                foreach ($tables_name as $table) {
                    DB::table($table)->where('vehicle_owner_id', $supplier_id)->update(['vehicle_owner_id' => $customer_id]);
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            dd($e);
        }
    }
}
