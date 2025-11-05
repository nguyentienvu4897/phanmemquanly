<?php

use App\Model\Customers\WrAssignTaskExtendProduct;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrImportResultProduct;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractExtendProduct;
use App\Model\Customers\WrServiceContractProduct;
use Illuminate\Database\Seeder;

class UpdateSerialOldContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = WrServiceContractProduct::query()->whereNotNull('serial')->get();
        foreach ($products as $product) {
            $wr_import_product = WrImportResultProduct::query()->from('wr_import_result_products as wrirp')
            ->select(['wrirp.*'])
            ->leftJoin('wr_import_results as wrir', 'wrir.id', '=', 'wrirp.wr_import_result_id')
            ->leftJoin('wr_assign_tasks as wrat', 'wrat.id', '=', 'wrir.wr_assign_task_id')
            ->where('wrat.wr_service_contract_id', $product->wr_service_contract_id)
            ->where('wrirp.product_type', $product->type)
            ->where('wrirp.device_error_id', $product->device_error_id)
            ->where('wrirp.serial', $product->serial)->first();
            if ($wr_import_product) {
                $product->serial_old = $wr_import_product->serial_old;
            } else {
                $product->serial_old = $product->serial;
            }

            $product->save();
        }

        $wr_assign_task_products = WrAssignTaskProduct::query()
        ->from('wr_assign_task_products as wratp')
        ->select(['wratp.*', 'wrat.wr_service_contract_id'])
        ->leftJoin('wr_assign_tasks as wrat', 'wrat.id', '=', 'wratp.wr_assign_task_id')
        ->get();

        foreach ($wr_assign_task_products as $p) {
            $sc_p = WrServiceContractProduct::query()
            ->where('product_id', $p->product_id)
            ->where('device_error_id', $p->device_error_id)
            ->where('type', $p->type)
            ->where('wr_service_contract_id', $p->wr_service_contract_id)
            ->first();
            if ($sc_p) {
                $p->serial = $sc_p->serial;
                $p->serial_old = $sc_p->serial_old;
                $p->serial_id = $sc_p->serial_id;
                $p->add_serial = $sc_p->add_serial;
                $p->save();
            }

        }

        $wr_import_result_products = WrImportResultProduct::query()->from('wr_import_result_products as wrirp')
        ->select(['wrirp.*', 'wrat.wr_service_contract_id'])
        ->leftJoin('wr_import_results as wrir', 'wrir.id', '=', 'wrirp.wr_import_result_id')
        ->leftJoin('wr_assign_tasks as wrat', 'wrat.id', '=', 'wrir.wr_assign_task_id')
        // ->where('wrat.wr_service_contract_id', 680)
        ->get();

        foreach ($wr_import_result_products as $p) {
            $sc_p = WrServiceContractProduct::query()
            ->where('product_id', $p->product_id)
            ->where('device_error_id', $p->device_error_id)
            ->where('type', $p->product_type)
            ->where('wr_service_contract_id', $p->wr_service_contract_id)
            ->first();
            if ($sc_p) {
                $p->serial_old = $sc_p->serial_old;
                $p->serial_id = $sc_p->serial_id;
                $p->save();
            }


        }

        $products = WrServiceContractExtendProduct::query()->whereNotNull('serial')->get();
        foreach ($products as $product) {
            $wr_import_product = WrImportResultProduct::query()->from('wr_import_result_products as wrirp')
            ->select(['wrirp.*'])
            ->leftJoin('wr_import_results as wrir', 'wrir.id', '=', 'wrirp.wr_import_result_id')
            ->leftJoin('wr_assign_tasks as wrat', 'wrat.id', '=', 'wrir.wr_assign_task_id')
            ->where('wrat.wr_service_contract_id', $product->wr_service_contract_id)
            ->where('wrirp.product_type', $product->type)
            ->whereNull('wrirp.device_error_id')
            ->where('wrirp.serial', $product->serial)->first();
            if ($wr_import_product) {
                $product->serial_old = $wr_import_product->serial_old;
            } else {
                $product->serial_old = $product->serial;
            }

            $product->save();
        }
        $assign_task_extend_products = WrAssignTaskExtendProduct::query()->from('wr_assign_task_extend_products as wratep')
        ->select('wratep.*', 'wrat.wr_service_contract_id')
        ->leftJoin('wr_assign_tasks as wrat', 'wrat.id', '=', 'wratep.wr_assign_task_id')
        ->whereNotNull('wratep.serial')
        ->get();
        foreach ($assign_task_extend_products as $p) {
            $sc_exp = WrServiceContractExtendProduct::query()
            ->where('product_id', $p->product_id)
            ->where('wr_service_contract_id', $p->wr_service_contract_id)
            ->first();

            $p->serial_old = $sc_exp->serial_old;
            $p->save();
        }

    }
}
