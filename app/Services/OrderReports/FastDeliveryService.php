<?php

namespace App\Services\OrderReports;

use App\Helpers\CmcS3Helper;
use App\Model\Accounting\Cost;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContract2FastDeliveryCustomer;
use App\Model\Order\BuyContract2FastDeliveryCustomerProduct;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductCost;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductItem;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandBuyContractProduct;
use App\Model\Order\Invoice2;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\ProductImportDetailCustomer;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class FastDeliveryService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {

        $product_import = ProductImportDetailCustomer::query()->from('product_import_detail_customers as pidc')
        ->select([
            'pidc.customer_id',
            'oir.buy_contract2_id as bc2_id',
            'pi.code as pi_code',
            'pi.id as pi_id',
            'pi.created_at'
        ])
        ->leftJoin('product_imports as pi', 'pi.id', '=', 'pidc.product_import_id')
        ->leftJoin('product_import_requests as pir', 'pir.id', '=', 'pi.product_import_request_id')
        ->leftJoin('order_import_requests as oir', 'oir.id', '=', 'pir.order_import_request_id')
        ->where('pi.type', 11)
        ->where('pi.status', 1)
        ->groupBy('oir.buy_contract2_id', 'pidc.customer_id');

        $data = BuyContract2FastDeliveryCustomerProduct::query()->from('buy_contract2_fast_delivery_customer_products as bc2fdcp')
        ->select([
            'bc2fdcp.product_id',
            'bc2fdcp.product_code',
            'bc2fdcp.product_name',
            'bc2fdc.customer_id',
            'bc2fdc.customer_code',
            'bc2fdc.customer_name',
            'bc2fdc.amount',
            'bc2fdc.note',
            'bc2fdc.acc_attachment',
            'bc2fdc.status',
            'bc2fdc.id',
            'em_info1.fullname as updated_name',
            'bc2fd.employee_id',
            'bc2fd.employee_code',
            'bc2fd.employee_name',
            'bc2.id as bc2_id',
            'pi_sub.pi_code',
            'pi_sub.pi_id',
            'bc2.currency'
        ])
        ->leftJoin('buy_contract2_fast_delivery_customers as bc2fdc', 'bc2fdc.id', '=', 'bc2fdcp.buy_contract2_fast_delivery_customer_id')
        ->leftJoin('buy_contract2_fast_deliveries as bc2fd', 'bc2fd.id', '=', 'bc2fdcp.buy_contract2_fast_delivery_id')
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bc2fd.buy_contract2_id')
        ->leftJoin('employees as e', 'e.id', '=', 'bc2fd.employee_id')
        ->leftJoin('employee_infos as em_info', 'em_info.id', '=', 'e.employee_info_id')
        ->leftJoin('employees as e1', 'e1.id', '=', 'bc2fdc.updated_by')
        ->leftJoin('employee_infos as em_info1', 'em_info1.id', '=', 'e1.employee_info_id')
        ->where('bc2.status', 1)
        ->leftJoinSub($product_import, 'pi_sub', function ($join) {
            $join->on('pi_sub.bc2_id', '=', 'bc2.id')->on('pi_sub.customer_id', '=', 'bc2fdc.customer_id');
        })
        ->whereNotNull('pi_sub.pi_id');

        if ($this->permissions['is_all_company']) {
        } else if ($this->permissions['is_company']) {
            $data->where('em_info.company_id', auth()->user()->info->company_id);
        }

        if ( strlen($request->status) > 0) {
            $data->where('bc2fdc.status', $request->status);
        }

        if ($request->company_id) {
            $data->where('em_info.company_id', $request->company_id);
        }

        if ($request->part_id) {
            $data->where('em_info.part_id', $request->part_id);
        }

        if ($request->employee_id) {
            $data->where('bc2fd.employee_id', $request->employee_id);
        }

        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $data->where('pi_sub.created_at', '>=', $date_from);
        }

        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $data->where('pi_sub.created_at', '<=', $date_to);
        }

        if ($request->customer_id) {
            $data->where('bc2fdc.customer_id', $request->customer_id);
        }

        return $data->get();

    }


    public function render($data)
    {

        $confirms = [];
        foreach ($data as $item) {
            $key = $item->bc2_id.'-'.$item->employee_id.'-'.$item->customer_id;
            if (!$key) continue;
            if (!isset($confirms[$key])) {
                $confirms[$key] = [
                    'id' => $item->id,
                    'employee_id' => $item->employee_id,
                    'employee_code' => $item->employee_code,
                    'employee_name' => $item->employee_name,
                    'customer_id' => $item->customer_id,
                    'customer_code' => $item->customer_code,
                    'customer_name' => $item->customer_name,
                    'pi_code' => $item->pi_code,
                    'pi_id' => $item->pi_id,
                    'amount' => $item->amount,
                    'status' => (bool) $item->status,
                    'note' => $item->note,
                    'acc_attachment' => $item->acc_attachment,
                    'updated_name' => $item->updated_name,
                    'currency' => $item->currency,
                    'products' => [],
                ];
            }
            array_push($confirms[$key]['products'], [
                'product_id' => $item->product_id,
                'product_code' => $item->product_code,
                'product_name' => $item->product_name,
            ]);

        }

        return collect(array_values($confirms));
    }


    public function updateFastDeliveryCustomer ($request)
    {
        $fd_customer = BuyContract2FastDeliveryCustomer::query()->findOrFail($request->id);
        $fd_customer->status = $request->status;
        $fd_customer->note = $request->note;
        $fd_customer->updated_by = auth()->user()->id;

        if (isset($request['attachment'])) {
            if (is_object($request['attachment']) && get_class($request['attachment']) == UploadedFile::class) {
                $s3Client = new CmcS3Helper();
                $file = $request['attachment'];
                $result = $s3Client->putFile($file, 'custom_declaration_cost');
                if ($result) $fd_customer->acc_attachment = $result;
            } else {
                $fd_customer->attachment = $request['attachment'];
            }
        }

        $fd_customer->save();

    }



}
