<?php

namespace App\Services\OrderReports;

use App\Model\Accounting\Cost;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\Invoice2;
use App\Model\Warehouse\OrderImportRequest;
use Illuminate\Support\Carbon;

class OrderSupplierService {

    protected $permissions = [];

    public function __construct($permissions = [])
    {
        $this->permissions = $permissions;
    }

    public function getData($request) {
        $query = BuyContract2::query()
        ->with([
            'invoice2' => function ($q) {
                $q->with(['nation', 'end_port', 'costs']);
            },
            'supplier', 'payments', 'shippings.condition', 'product_details'
        ])
        ->orderBy('created_at', 'desc');

        if ($request->supplier_id) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->contract_code) {
            $query->where('code', 'like', "%$request->contract_code%");
        }

        if ($request->invoice_number) {
            $buy_contract2_ids = Invoice2::query()->where('code', 'like', "%$request->invoice_number%")->pluck('buy_contract2_id');
            $query->whereIn('id', $buy_contract2_ids);
        }

        if ($request->declaration_number) {
            $order_import_request_ids = CustomsDeclaration::query()->where('declaration_number', 'like', "%$request->declaration_number%")->pluck('order_import_request_id');
            $invoice2_ids = OrderImportRequest::query()->whereIn('id', $order_import_request_ids)->pluck('invoice2_id');
            $buy_contract2_ids = Invoice2::query()->whereIn('id', $invoice2_ids)->pluck('buy_contract2_id');
            $query->whereIn('id', $buy_contract2_ids);
        }

        $key_search = '';
        if ($request->type_filter_date == 1) {
            $key_search = 'delivery_expected_time';
        } else if ($request->type_filter_date == 2) {
            $key_search = 'expected_time';
        }

        $sub_query = BuyContractProductDetail2::query();

        if ($request->date_from && $key_search) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $sub_query->where($key_search, '>=', $date_from);
        }

        if ($request->date_to && $key_search) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $buy_contract2_ids = BuyContractProductDetail2::query($key_search, '<=', $date_to)->pluck('buy_contract2_id')->unique();
            $sub_query->where($key_search, '<=', $date_to);
        }

        $buy_contract2_ids = $sub_query->pluck('buy_contract2_id')->unique();
        $query->whereIn('id', $buy_contract2_ids);

        return $query->paginate($request->per_page, ['*'], 'page', $request->current_page);
    }

    public function render($data) {
        $cost = Cost::query()->where('name', 'Phí bảo hiểm')->first();
        foreach ($data as $item) {
            $delivery_expected_times = [];
            $expected_times = [];
            foreach ($item->product_details as $detail) {
                if (!isset($delivery_expected_times[$detail->delivery_expected_time])) {
                    $delivery_expected_times[$detail->delivery_expected_time] = [
                        'date' => $detail->delivery_expected_time,
                    ];
                }
                if (!isset($expected_times[$detail->expected_time])) {
                    $expected_times[$detail->expected_time] = [
                        'date' => $detail->expected_time
                    ];
                }
            }
            $item->delivery_expected_times = $delivery_expected_times;
            $item->expected_times = $expected_times;

            foreach ($item->invoice2 as $key => $invoice2) {
                $order_import_request = OrderImportRequest::query()->where('invoice2_id', $invoice2->id)->first();
                if (!$order_import_request) continue;
                $item->invoice2[$key]->declarations = $order_import_request->customs_declarations ?? [];
                $invoice2->total_amount_import_tax = $order_import_request->total_amount_import_tax ?? 0;
                $inland_cost = $order_import_request->costs->where('cost_id', $cost->id)->where('type', 2)->first();
                $invoice2->cost_guarantee = $inland_cost->value ?? 0;
            }
        }
        return $data;
    }


}
