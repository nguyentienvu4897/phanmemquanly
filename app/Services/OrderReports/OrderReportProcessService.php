<?php

namespace App\Services\OrderReports;

use App\Model\Accounting\Cost;
use App\Model\Assign\AssignEmployeeManufacture;
use App\Model\Order\BuyContract2;
use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\CustomsDeclaration;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductCost;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductItem;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandBuyContractNewProduct;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandBuyContractProduct;
use App\Model\Order\InlandOrderSummaryNew;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\Invoice2;
use App\Model\Order\OrderSummary2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Product\Manufacture;
use App\Model\Product\ProductSupplier;
use App\Model\Warehouse\AccountingWarehouse;
use App\Model\Warehouse\House;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\Position;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\Row;
use App\Model\Warehouse\Space;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\WarehouseImport;
use App\Product;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderReportProcessService {

    public function getData($request, $permissions = null) {
        $date_from = $date_to = null;

        $user = auth()->user();

        if($request->date_from) $date_from = Carbon::createFromFormat('d/m/Y' ,$request->date_from)->format('Y-m-d');
        if($request->date_to)  $date_to = Carbon::createFromFormat('d/m/Y' ,$request->date_to)->format('Y-m-d');
        $datas = collect();
        $dataManagementBuy = self::getManagementBuy($request, $date_from, $date_to, $permissions);
        if ($dataManagementBuy) {
            $ids = array_column($dataManagementBuy, 'id');
            $getDataNKPo = [];
            $getDataTNPo = [];
            $getDataNKPI = [];
            $getDataTNPI = [];
            $getDataNKHD = [];
            $getDataTNHD = [];
            $getDataNKWH = [];
            $getDataTNWH = [];
            $getDataNKPo = self::getDataNKPo($request, $ids);
            $getDataTNPo = self::getDataTNPo($request, $ids);
            // $brand_id = $dataManagementBuy['brand_id'] ?? '';
            // $manufacture_id = $dataManagementBuy['manufacture_id'] ?? '';
            // Get assign emp buy
            //$assignBuy = self::employeeFollow();
            if ($getDataNKPo) {
                $nkPoIds = array_column($getDataNKPo, 'os_id');
                $getDataNKPI = self::getDataNKPI($request,  $ids, $nkPoIds);
                if ($getDataNKPI) {
                    $nkPiIds = array_column($getDataNKPI, 'pi_id');
                    // HĐ NK
                    $getDataNKHD = self::getDataNKHD($request,$ids, $nkPiIds);
                    // dd($getDataNKHD);
                    if ($getDataNKHD) {
                        $nkCtIds = array_column($getDataNKHD, 'bc2_id');
                        // Kho
                        $getDataNKWH = self::getDataNKWH($request,$ids, $nkCtIds);
                    }
                }
            }

            if ($getDataTNPo) {
                $tnPoIds = array_column($getDataTNPo, 'os_id');
                $getDataTNPI = self::getDataTNPI($request,$ids, $tnPoIds);
                if ($getDataTNPI) {
                    $tnPiIds = array_column($getDataTNPI, 'pi_id');
                    // HĐ NK
                    $getDataTNHD = self::getDataTNHD($request, $ids, $tnPiIds);
                    if ($getDataTNHD) {
                        $tnCtIds = array_column($getDataTNHD, 'bc2_id');
                        // Kho
                        $getDataTNWH = self::getDataTNWH($request,$ids, $tnCtIds);
                    }
                }
            }

            // Push item
            foreach ($dataManagementBuy as $data) {
                $brand_id = $data['brand_id'] ?? '';
                $manufacture_id = $data['manufacture_id'] ?? '';
                $buy_employee_name = $data['buy_employee_name'] ?? '';
                $buy_employee_phone = $data['buy_employee_phone'] ?? '';
                $total_qty = 0;
                $total_pi_qty = 0;
                $pink_ary = [];
                $contractnk_ary = [];
                $pitn_ary = [];
                $contracttn_ary = [];
                $total_contract_qty = 0;
                $deny_contract_qty = 0;
                $total_wh_qty = 0;
                // Tổng hợp nhâp khẩu PO
                $getDataNKPoCl = collect($getDataNKPo)->filter(function ($item) use ($data) {
                        return $item['ror_id'] == $data['id'] && $item['product_id'] == $data['product_id'];
                })->first();

                if ($getDataNKPoCl) {
                    $total_qty += $getDataNKPoCl['total_qty'];
                }

                if ($getDataNKPoCl) {
                    $getDataNKPICl = collect($getDataNKPI)->filter(function ($item) use ($getDataNKPoCl) {
                        return $item['os_id'] == $getDataNKPoCl['os_id'] && $item['product_id'] == $getDataNKPoCl['product_id'] && $item['ror_id'] == $getDataNKPoCl['ror_id'];
                    })->first();
                    $buy_employee_name = $getDataNKPICl['buy_employee_name'] ?? '';
                    $buy_employee_phone = $getDataNKPICl['buy_employee_phone'] ?? '';
                    if ($getDataNKPICl) {
                        $total_pi_qty += $getDataNKPICl['total_pi_qty'];
                        $pink_ary[] = $getDataNKPICl['pi_id'];
                        $buy_employee_name = $getDataNKPICl['buy_employee_name'] ?? '';
                        $buy_employee_phone = $getDataNKPICl['buy_employee_phone'] ?? '';
                        // Hợp đồng nhậu khẩu
                        $getDataNKHDCl = collect($getDataNKHD)->filter(function ($item) use ($getDataNKPICl) {
                            return $item['pi_id'] == $getDataNKPICl['pi_id'] && $item['product_id'] == $getDataNKPICl['product_id'] && $item['ror_id'] == $getDataNKPICl['ror_id'];
                        })->first();
                        if ($getDataNKHDCl) {
                            $total_contract_qty += $getDataNKHDCl['total_contract_qty'] ?? 0;
                            $deny_contract_qty += $getDataNKHDCl['deny_contract_qty'] ?? 0;
                            if ($getDataNKHDCl['deny_contract_qty'] < 1) {
                                $contractnk_ary[] = $getDataNKHDCl['bc2_id'];
                            }
                            // Nhập kho mua hàng nhập khẩu
                            $getDataNKWHCl = collect($getDataNKWH)->filter(function ($item) use ($getDataNKHDCl) {
                                return $item['bc2_id'] == $getDataNKHDCl['bc2_id'] && $item['product_id'] == $getDataNKHDCl['product_id'] && $item['ror_id'] == $getDataNKHDCl['ror_id'];
                            })->first();
                            if ($getDataNKWHCl) {
                                $total_wh_qty += $getDataNKWHCl['total_wh_qty'];
                            }
                        }
                    }
                }
                
                // Tổng hợp trong nước PO
                $getDataTNPoCl = collect($getDataTNPo)->filter(function ($item) use ($data) {
                    return $item['ror_id'] == $data['id'] && $item['product_id'] == $data['product_id'];
                })->first();

                if ($getDataTNPoCl) {
                    $total_qty += $getDataTNPoCl['total_qty'];
                    $buy_employee_name = $getDataTNPoCl['buy_employee_name'] ?? '';
                    $buy_employee_phone = $getDataTNPoCl['buy_employee_phone'] ?? '';
                    $getDataTNPICl = collect($getDataTNPI)->filter(function ($item) use ($getDataTNPoCl) {
                        return $item['os_id'] == $getDataTNPoCl['os_id'] && $item['product_id'] == $getDataTNPoCl['product_id'] && $item['ror_id'] == $getDataTNPoCl['ror_id'];
                    })->first();
                    if ($getDataTNPICl) {
                        $total_pi_qty += $getDataTNPICl['total_pi_qty'];
                        $buy_employee_name = $getDataTNPICl['buy_employee_name'] ?? '';
                        $buy_employee_phone = $getDataTNPICl['buy_employee_phone'] ?? '';
                        $pitn_ary[] = $getDataTNPICl['pi_id'];
                        // Hợp đồng trong nước
                        $getDataTNHDCl = collect($getDataTNHD)->filter(function ($item) use ($getDataTNPICl) {
                            return $item['pi_id'] == $getDataTNPICl['pi_id'] && $item['product_id'] == $getDataTNPICl['product_id'] && $item['ror_id'] == $getDataTNPICl['ror_id'];
                        })->first();
                        if ($getDataTNHDCl) {
                            $total_contract_qty += $getDataTNHDCl['total_contract_qty'] ?? 0;
                            $deny_contract_qty += $getDataTNHDCl['deny_contract_qty'] ?? 0;
                            if ($getDataTNHDCl['deny_contract_qty'] < 1) {
                                $contracttn_ary[] = $getDataTNHDCl['bc2_id'];
                            }
                            // Nhập kho mua hàng trong nước
                            $getDataTNWHCl = collect($getDataTNWH)->filter(function ($item) use ($getDataTNHDCl) {
                                return $item['bc2_id'] == $getDataTNHDCl['bc2_id'] && $item['product_id'] == $getDataTNHDCl['product_id'] && $item['ror_id'] == $getDataTNHDCl['ror_id'];
                            })->first();
                            if ($getDataTNWHCl) {
                                $total_wh_qty += $getDataTNWHCl['total_wh_qty'];
                            }
                        }
                    }
                }

                // Lấy nhân viên mua hàng
                // $assignBuyCl = collect($assignBuy)->filter(function ($item) use ($brand_id, $manufacture_id) {
                //     return $item['brand_id'] == $brand_id && $item['manufactures_id'] == $manufacture_id;
                // })->first();
                $buy_employee = '';
                $buy_employee = $buy_employee_name;
                if ($buy_employee_phone) {
                    $buy_employee = $buy_employee_name . ' - ' . $buy_employee_phone;
                }
                // if ($assignBuyCl) {
                //     $buy_employee_name = $assignBuyCl['buy_employee']['info']['fullname'] ?? '';
                //     $buy_employee_phone = $assignBuyCl['buy_employee']['info']['telephone'] ?? '';
                //     $buy_employee = $buy_employee_name;
                //     if ($buy_employee_phone) {
                //         $buy_employee = $buy_employee_name . ' - ' . $buy_employee_phone;
                //     }
                // }

                $data['total_qty'] = $total_qty;
                if ($total_qty > 0) {
                    $data['total_color_status'] = 1;
                } else {
                    $data['total_color_status'] = 0;
                }
                $data['total_pi_qty'] = $total_pi_qty;
                if ($total_pi_qty > 0) {
                    $data['total_po_color_status'] = 1;
                } else {
                    $data['total_po_color_status'] = 0;
                }
                if ($total_pi_qty > 0 && (($total_contract_qty - $deny_contract_qty) == $total_pi_qty)) {
                    $data['total_pi_color_status'] = 1;
                } else {
                    $data['total_pi_color_status'] = 0;
                }
                $data['total_contract_qty'] = $total_contract_qty - $deny_contract_qty;
                $data['deny_contract_qty'] = $deny_contract_qty;
                $data['waiting_contract_qty'] = $total_pi_qty - $data['total_contract_qty'] - $deny_contract_qty;
                $data['total_wh_qty'] = $total_wh_qty;
                $data['buy_employee'] = $buy_employee;
                $data['pink_ary'] = $pink_ary;
                $data['contractnk_ary'] = $contractnk_ary;
                $data['pitn_ary'] = $pitn_ary;
                $data['contracttn_ary'] = $contracttn_ary;
                if ($total_wh_qty > 0 && ($total_wh_qty == $data['total_contract_qty']) && ($total_wh_qty == ($data['total_pi_qty'] - $data['deny_contract_qty']))) {
                    $data['total_contract_color_status'] = 1;
                } else {
                    $data['total_contract_color_status'] = 0;
                }
                $datas->push(collect($data));
            }
        } else {
            $datas = collect([]);
        }

        return $datas;

    }

    public static function getTotalPI($request) {
        $piNKData = [];
        if (!empty($request->pink_ary)) {
            $piNKData = Product::fromSub(function ($query) use ($request) {
                $query->from('purchase_invoices as pi')
                    ->select([
                    'pi.id as pi_id',
                    'pi.pi_number',
                    'pi.pi_date',
                    'pip.product_code',
                    'pip.product_name',
                    'pipdc.customer_id',
                    'pipdc.customer_code',
                    'pipdc.customer_name',
                    'pipdc.delivery_expected_time',
                    'pipdc.expected_port',
                    'pipdc.expected_time',
                    'pipdc.qty',
                    DB::raw('1 as type')
                ])
                ->join('purchase_invoice_products as pip', 'pip.purchase_invoice_id', '=', 'pi.id')
                ->join('purchase_invoice_product_deliveries as pipd', 'pipd.purchase_invoice_product_id', '=', 'pip.id')
                ->join('purchase_invoice_product_delivery_customers as pipdc', 'pipdc.pi_product_delivery_id', '=', 'pipd.id')
                ->where('pi.status', PurchaseInvoice::DA_DUYET)
                ->where('pip.product_id', $request->product_id)
                ->whereIn('pi.id', $request->pink_ary);
            }, 'sub')
            ->get()
            ->toArray();
        }

        $piTNData = [];
        if (!empty($request->pitn_ary)) {
            $piTNData = Product::fromSub(function ($query) use ($request) {
                $query->from('inland_purchase_invoices as pi')
                ->select([
                    'pi.id as pi_id',
                    'pi.pi_number',
                    'pi.pi_date',
                    'pip.product_code',
                    'pip.product_name',
                    'pipdc.customer_id',
                    'pipdc.customer_code',
                    'pipdc.customer_name',
                    'pipdc.delivery_expected_time',
                    'pipdc.expected_port',
                    'pipdc.expected_time',
                    'pipdc.qty',
                    DB::raw('1 as type')
                ])
                ->join('inland_purchase_invoice_products as pip', 'pip.inland_purchase_invoice_id', '=', 'pi.id')
                ->join('inland_purchase_invoice_product_deliveries as pipd', 'pipd.inland_purchase_invoice_product_id', '=', 'pip.id')
                ->join('inland_purchase_invoice_product_delivery_customers as pipdc', 'pipdc.inland_pi_product_delivery_id', '=', 'pipd.id')
                ->where('pi.status', InlandPurchaseInvoice::DA_DUYET)
                ->where('pip.product_id', $request->product_id)
                ->whereIn('pi.id', $request->pitn_ary);
            }, 'sub')
            ->get()
            ->toArray();
        }

        $result = [];
        foreach ($piNKData as $key => $value) {
            $result[] = [
                'pi_id' => $value['pi_id'],
                'pi_number' => $value['pi_number'],
                'pi_date' => $value['pi_date'] ? date('d/m/Y', strtotime($value['pi_date'])) : '',
                'product_code' => $value['product_code'],
                'product_name' => $value['product_name'],
                'customer_id' => $value['customer_id'],
                'customer_code' => $value['customer_code'],
                'customer_name' => $value['customer_name'],
                'delivery_expected_time' => $value['delivery_expected_time'] ? date('d/m/Y', strtotime($value['delivery_expected_time'])) : '',
                'expected_port' => $value['expected_port'] ? date('d/m/Y', strtotime($value['expected_port'])) : '',
                'expected_time' => $value['expected_time'] ? date('d/m/Y', strtotime($value['expected_time'])) : '',
                'qty' => $value['qty'],
                'type' => $value['type'],
                'link' =>  '<a target="_blank" href="'.route('purchaseInvoice.show', $value['pi_id']).'">'.$value['pi_number'].'</a>'
            ];
        }
        foreach ($piTNData as $key => $value) {
            $result[] = [
                'pi_id' => $value['pi_id'],
                'pi_number' => $value['pi_number'],
                'pi_date' => $value['pi_date'] ? date('d/m/Y', strtotime($value['pi_date'])) : '',
                'product_code' => $value['product_code'],
                'product_name' => $value['product_name'],
                'customer_id' => $value['customer_id'],
                'customer_code' => $value['customer_code'],
                'customer_name' => $value['customer_name'],
                'delivery_expected_time' => $value['delivery_expected_time'] ? date('d/m/Y', strtotime($value['delivery_expected_time'])) : '',
                'expected_port' => $value['expected_port'] ? date('d/m/Y', strtotime($value['expected_port'])) : '',
                'expected_time' => $value['expected_time'] ? date('d/m/Y', strtotime($value['expected_time'])) : '',
                'qty' => $value['qty'],
                'type' => $value['type'],
                'link' =>  '<a target="_blank" href="'.route('inlandPurchaseInvoice.show', $value['pi_id']).'">'.$value['pi_number'].'</a>'
            ];
        }
        return $result;
    }

    public static function getTotalContract($request) {
        $contractnkData = [];
        if (!empty($request->contractnk_ary)) {
        $contractnkData = Product::fromSub(function ($query) use ($request) {
            $query->from('buy_contract2 as bc2')
                ->select([
                    'bc2.id as bc2_id',
                    'bc2.code',
                    'bc2.date',
                    'bcp2.product_code',
                    'bcp2.product_name',
                    'bcpd2.customer_id',
                    'c.code as customer_code',
                    'bcpd2.customer_name',
                    'bcpd2.delivery_expected_time',
                    'bcpd2.expected_port',
                    'bcpd2.expected_time',
                    'bcp2.product_id',
                    DB::raw("COALESCE(CASE WHEN bcpd2.status = 1 THEN bcpd2.qty ELSE 0 END, 0) as qty"),
                    DB::raw('1 as type')
                ])
                ->join('buy_contract_product2 as bcp2', 'bcp2.parent_id', '=', 'bc2.id')
                ->join('buy_contract_product_detail2 as bcpd2', 'bcpd2.parent_id', '=', 'bcp2.id')
                ->join('customers as c', 'c.id', '=', 'bcpd2.customer_id')
                ->where('bcp2.product_id', $request->product_id)
                ->where('bc2.status', BuyContract2::DA_DUYET)
                ->whereIn('bc2.id', $request->contractnk_ary);
            }, 'sub')
            ->get()
            ->toArray();
        }

        $contracttnData = [];
        if (!empty($request->contracttn_ary)) {
        $contracttnData = Product::fromSub(function ($query) use ($request) {
            $query->from('inland_buy_contract_new as ibcn')
                ->select([
                    'ibcn.id as bc2_id',
                    'ibcn.code',
                    'ibcnp.product_code',
                    'ibcnp.product_name',
                    'ibcnpd.customer_id',
                    'c.code as customer_code',
                    'ibcnpd.customer_name',
                    'ibcnpd.delivery_expected_time',
                    'ibcnpd.expected_port',
                    'ibcnpd.expected_time',
                    'ibcnp.product_id',
                    DB::raw("COALESCE(CASE WHEN ibcnpd.status = 1 THEN ibcnpd.qty ELSE 0 END, 0) as qty"),
                    DB::raw('2 as type')
                ])
                ->join('inland_buy_contract_new_products as ibcnp', 'ibcnp.parent_id', '=', 'ibcn.id')
                ->join('inland_buy_contract_new_product_details as ibcnpd', 'ibcnpd.parent_id', '=', 'ibcnp.id')
                ->join('customers as c', 'c.id', '=', 'ibcnpd.customer_id')
                ->where('ibcnp.product_id', $request->product_id)
                ->where('ibcn.status', InlandBuyContractNew::DA_DUYET)
                ->whereIn('ibcn.id', $request->contracttn_ary);
            }, 'sub')
            ->get()
            ->toArray();
        }

        $result = [];
        foreach ($contractnkData as $key => $value) {
            $result[] = [
                'bc2_id' => $value['bc2_id'],
                'code' => $value['code'],
                'date' => $value['date'] ? date('d/m/Y', strtotime($value['date'])) : '',
                'product_code' => $value['product_code'],
                'product_name' => $value['product_name'],
                'customer_id' => $value['customer_id'],
                'customer_code' => $value['customer_code'],
                'customer_name' => $value['customer_name'],
                'delivery_expected_time' => $value['delivery_expected_time'] ? date('d/m/Y', strtotime($value['delivery_expected_time'])) : '',
                'expected_port' => $value['expected_port'] ? date('d/m/Y', strtotime($value['expected_port'])) : '',
                'expected_time' => $value['expected_time'] ? date('d/m/Y', strtotime($value['expected_time'])) : '',
                'qty' => $value['qty'],
                'type' => $value['type'],
                'link' =>  '<a target="_blank" href="'.route('buyContract2.show', $value['bc2_id']).'">'.$value['code'].'</a>'
            ];
        }
        foreach ($contracttnData as $key => $value) {
            $result[] = [
                'bc2_id' => $value['bc2_id'],
                'code' => $value['code'],
                'product_code' => $value['product_code'],
                'product_name' => $value['product_name'],
                'customer_id' => $value['customer_id'],
                'customer_code' => $value['customer_code'],
                'customer_name' => $value['customer_name'],
                'delivery_expected_time' => $value['delivery_expected_time'] ? date('d/m/Y', strtotime($value['delivery_expected_time'])) : '',
                'expected_port' => $value['expected_port'] ? date('d/m/Y', strtotime($value['expected_port'])) : '',
                'expected_time' => $value['expected_time'] ? date('d/m/Y', strtotime($value['expected_time'])) : '',
                'qty' => $value['qty'],
                'type' => $value['type'],
                'link' =>  '<a target="_blank" href="'.route('inlandBuyContractNew.show', $value['bc2_id']).'">'.$value['code'].'</a>'
            ];
        }
        return $result;
    }

    public static function getManagementBuy($request, $date_from, $date_to, $permissions) {
        $result = Product::fromSub(function ($query) use ($request, $date_from, $date_to, $permissions) {
            $query->from('root_order_requests as ror')
                ->select([
                    'ror.id as id',
                    'ror.code',
                    'ror.company_id',
                    'ror.status',
                    'ror.brand_id',
                    'ror.created_by',
                    'rorp.product_id',
                    'rorp.model_id',
                    'rorp.model_name',
                    'rorp.manufacture_name',
                    'rorp.manufacture_id',
                    'rorp.origin_id',
                    'rorp.product_name',
                    'rorp.product_code',
                    'rorp.sum_root_request_qty',
                    'em_info_1.fullname as employee_name',
                    'em_info.fullname as buy_employee_name',
                    'em_info.telephone as buy_employee_phone',
                ])
                ->leftJoin('employees as em', 'ror.approver_id', '=', 'em.id')
                ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->leftJoin('employees as em_1', 'ror.created_by', '=', 'em_1.id')
                ->leftJoin('employee_infos as em_info_1', 'em_1.employee_info_id', '=', 'em_info_1.id')
                ->joinSub(function ($q) {
                    $q->from('root_order_request_products as rorp')
                        ->select([
                            'rorp.id',
                            'rorp.parent_id',
                            'rorp.product_id',
                            'rorp.model_id',
                            'rorp.model_name',
                            'rorp.manufacture_name',
                            'rorp.manufacture_id',
                            'rorp.origin_id',
                            'rorp.product_name',
                            'rorp.code as product_code',
                            DB::raw("COALESCE((SUM(rorpd.root_request_qty) + rorp.root_order_company_request_qty), 0) as sum_root_request_qty")
                        ])
                        ->join('root_order_request_product_details as rorpd', 'rorpd.parent_id', '=', 'rorp.id')
                        ->groupBy('rorp.id');
                }, 'rorp', function ($join) {
                    $join->on('rorp.parent_id', '=', 'ror.id');
                })
                ->whereRaw('rorp.sum_root_request_qty > 0')
                ->orderBy('ror.code', 'desc');
            $query = self::filter($query, $permissions, $date_from, $date_to, $request, 'ror', 'rorp');

        }, 'sub')
        ->get()
        ->toArray();

        return $result;
    }

    public static function getDataNKPo($request, $rorId) {
        $query = Product::fromSub(function ($query) use ($request, $rorId) {
            $query->from('order_summary2 as os')
                ->select([
                    'os.id as os_id',
                    'd.product_id',
                    'd.total_qty',
                    'd.ror_id',
                    'em_info.fullname as buy_employee_name',
                    'em_info.telephone as buy_employee_phone',
                    DB::raw('1 as type')
                ])
                ->leftJoin('employees as em', 'os.created_by', '=', 'em.id')
                ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->joinSub(function ($q) use ($request, $rorId) {
                    $q->from('order_summary_product2 as d')
                        ->select([
                            'd.parent_id',
                            'd.product_id',
                            'd2.ror_id',
                            DB::raw("COALESCE((SUM(d2.adjusted_qty)), 0) as total_qty")
                        ])
                        ->joinSub(function ($q1) use ($request, $rorId) {
                            $q1->from('order_summary_product_customer_detail2 as d2')
                                ->select(['d2.adjusted_qty', 'd2.parent_id', 'root_order_requests.id as ror_id'])
                                ->join('order_request2', 'order_request2.id', '=', 'd2.order_request2_id')
                                ->join('root_order_requests', 'root_order_requests.id', '=', 'order_request2.root_order_request_id')
                                ->whereIn('root_order_requests.id', $rorId);
                        }, 'd2', function ($join) {
                            $join->on('d2.parent_id', '=', 'd.id');
                        })
                        // ->join('order_summary_product_customer_detail2 as d2', 'd2.parent_id', '=', 'd.id')
                        ->groupBy(['d.id', 'd2.ror_id']);
                        if (!empty($request->product_id)) {
                            $q = $q->where('d.product_id', $request->product_id);
                        }
                }, 'd', function ($join) {
                    $join->on('d.parent_id', '=', 'os.id');
                })
                // ->joinSub(function($q) use ($request, $rorId) {
                //     $q->from('order_notification2')
                //         ->select(['order_notification2.id', 'root_order_requests.id as ror_id'])
                //         ->join('order_request2', 'order_request2.order_notification2_id', '=', 'order_notification2.id')
                //         ->join('root_order_requests', 'root_order_requests.id', '=', 'order_request2.root_order_request_id')
                //         ->whereIn('root_order_requests.id', $rorId);
                // }, 'osn', function ($join) {
                //     $join->on('osn.id', '=', 'os.order_notification2_id');
                // })
                ->whereIn('os.status', [OrderSummary2::DA_DUYET, OrderSummary2::DDH_DA_TAO_PI]);
            // if (!empty($request->product_id)) {
            //     $query = $query->where('d.product_id', $request->product_id);
            // }
        }, 'sub')
        ->get()
        ->toArray();
        return $query;
    }

    public static function getDataTNPo($request, $rorId) {
        $query = Product::fromSub(function ($query) use ($request, $rorId) {
            $query->from('inland_order_summary_news as os')
                ->select([
                    'os.id as os_id',
                    'd.product_id',
                    'd.total_qty',
                    'd.ror_id',
                    'em_info.fullname as buy_employee_name',
                    'em_info.telephone as buy_employee_phone',
                    DB::raw('2 as type')
                ])
                ->leftJoin('employees as em', 'os.created_by', '=', 'em.id')
                ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->joinSub(function ($q) use ($request, $rorId) {
                    $q->from('inland_order_summary_new_products as d')
                        ->select([
                            'd.parent_id',
                            'd.product_id',
                            'd2.ror_id',
                            DB::raw("COALESCE((SUM(d2.adjusted_qty)), 0) as total_qty")
                        ])
                        ->joinSub(function ($q1) use ($request, $rorId) {
                            $q1->from('inland_order_summary_new_customer_details as d2')
                                ->select(['d2.adjusted_qty', 'd2.parent_id', 'root_order_requests.id as ror_id'])
                                ->join('inland_order_request_news', 'inland_order_request_news.id', '=', 'd2.inland_order_request_new_id')
                                ->join('root_order_requests', 'root_order_requests.id', '=', 'inland_order_request_news.root_order_request_id')
                                ->whereIn('root_order_requests.id', $rorId);
                        }, 'd2', function ($join) {
                            $join->on('d2.parent_id', '=', 'd.id');
                        })

                        // ->join('inland_order_summary_new_customer_details as d2', 'd2.parent_id', '=', 'd.id')
                        ->groupBy(['d.id', 'd2.ror_id']);
                        if (!empty($request->product_id)) {
                            $q = $q->where('d.product_id', $request->product_id);
                        }
                }, 'd', function ($join) {
                    $join->on('d.parent_id', '=', 'os.id');
                })
                // ->joinSub(function($q) use ($request, $rorId) {
                //     $q->from('inland_order_notification_news')
                //         ->select(['inland_order_notification_news.id', 'root_order_requests.id as ror_id'])
                //         ->join('inland_order_request_news', 'inland_order_request_news.inland_order_notification_new_id', '=', 'inland_order_notification_news.id')
                //         ->join('root_order_requests', 'root_order_requests.id', '=', 'inland_order_request_news.root_order_request_id')
                //         ->whereIn('root_order_requests.id', $rorId);
                // }, 'osn', function ($join) {
                //     $join->on('osn.id', '=', 'os.inland_order_notification_new_id');
                // })
                ->whereIN('os.status', [InlandOrderSummaryNew::DA_DUYET, InlandOrderSummaryNew::DDH_DANG_TAO_PI, InlandOrderSummaryNew::DDH_DA_TAO_PI]);
            if (!empty($request->product_id)) {
                $query = $query->where('d.product_id', $request->product_id);
            }
        }, 'sub')
        ->get()
        ->toArray();
        return $query;
    }

    public static function getDataNKPI($request, $rorId, $poId) {
        $query = Product::fromSub(function ($query) use ($request, $rorId, $poId) {
            $query->from('purchase_invoices as pi')
                ->select([
                    'pi.id as pi_id',
                    'pi.order_summary2_id as os_id',
                    'pip.product_id',
                    'pip.total_pi_qty',
                    'pip.ror_id',
                    'em_info.fullname as buy_employee_name',
                    'em_info.telephone as buy_employee_phone',
                    DB::raw('1 as type')
                ])
                ->leftJoin('employees as em', 'pi.created_by', '=', 'em.id')
                ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->joinSub(function ($q) use ($request, $rorId) {
                    $q->from('purchase_invoice_products as pip')
                        ->select([
                            'pip.purchase_invoice_id',
                            'pip.product_id',
                            'pipdc.ror_id',
                            DB::raw("COALESCE((SUM(pipdc.qty)), 0) as total_pi_qty")
                        ])
                        ->join('purchase_invoice_product_deliveries as pipd', 'pipd.purchase_invoice_product_id', '=', 'pip.id')
                        ->joinSub(function ($q1) use ($rorId) {
                            $q1->from('purchase_invoice_product_delivery_customers as pipdc')
                                ->select(['pipdc.order_qty', 'pipdc.qty', 'pipdc.pi_product_delivery_id', 'root_order_requests.id as ror_id'])
                                ->join('order_request2', 'order_request2.id', '=', 'pipdc.order_request2_id')
                                ->join('root_order_requests', 'root_order_requests.id', '=', 'order_request2.root_order_request_id')
                                ->whereIn('root_order_requests.id', $rorId);
                        }, 'pipdc', function ($join) {
                            $join->on('pipdc.pi_product_delivery_id', '=', 'pipd.id');
                        })
                        ->groupBy(['pip.id', 'pipdc.ror_id']);
                        if (!empty($request->product_id)) {
                            $q = $q->where('pip.product_id', $request->product_id);
                        }
                }, 'pip', function ($join) {
                    $join->on('pip.purchase_invoice_id', '=', 'pi.id');
                })
                ->whereIn('pi.order_summary2_id', $poId)
                ->where('pi.status', PurchaseInvoice::DA_DUYET);
            if (!empty($request->product_id)) {
                $query = $query->where('pip.product_id', $request->product_id);
            }
        }, 'sub')
        ->get()
        ->toArray();
        return $query;
    }

    public static function getDataTNPI($request, $rorId, $poId) {
        $query = Product::fromSub(function ($query) use ($request, $rorId, $poId) {
            $query->from('inland_purchase_invoices as pi')
                ->select([
                    'pi.id as pi_id',
                    'pi.inland_order_summary_new_id as os_id',
                    'pip.product_id',
                    'pip.total_pi_qty',
                    'pip.ror_id',
                    'em_info.fullname as buy_employee_name',
                    'em_info.telephone as buy_employee_phone',
                    DB::raw('2 as type')
                ])
                ->leftJoin('employees as em', 'pi.created_by', '=', 'em.id')
                ->leftJoin('employee_infos as em_info', 'em.employee_info_id', '=', 'em_info.id')
                ->joinSub(function ($q) use ($rorId) {
                    $q->from('inland_purchase_invoice_products as pip')
                        ->select([
                            'pip.inland_purchase_invoice_id',
                            'pip.product_id',
                            'pipdc.ror_id',
                            DB::raw("COALESCE((SUM(pipdc.qty)), 0) as total_pi_qty")
                        ])
                        ->join('inland_purchase_invoice_product_deliveries as pipd', 'pipd.inland_purchase_invoice_product_id', '=', 'pip.id')
                        ->joinSub(function ($q1) use ($rorId) {
                            $q1->from('inland_purchase_invoice_product_delivery_customers as pipdc')
                                ->select(['pipdc.order_qty', 'pipdc.qty', 'pipdc.inland_pi_product_delivery_id', 'root_order_requests.id as ror_id'])
                                ->join('inland_order_request_news', 'inland_order_request_news.id', '=', 'pipdc.inland_order_request_new_id')
                                ->join('root_order_requests', 'root_order_requests.id', '=', 'inland_order_request_news.root_order_request_id')
                                ->whereIn('root_order_requests.id', $rorId);
                        }, 'pipdc', function ($join) {
                            $join->on('pipdc.inland_pi_product_delivery_id', '=', 'pipd.id');
                        })
                        ->groupBy(['pip.id', 'pipdc.ror_id']);
                }, 'pip', function ($join) {
                    $join->on('pip.inland_purchase_invoice_id', '=', 'pi.id');
                })
                ->whereIn('pi.inland_order_summary_new_id', $poId)
                ->where('pi.status', InlandPurchaseInvoice::DA_DUYET);
            if (!empty($request->product_id)) {
                $query = $query->where('pip.product_id', $request->product_id);
            }
        }, 'sub')
        ->get()
        ->toArray();
        return $query;
    }

    public static function getDataNKHD($request, $rorId, $piId) {
        $query = Product::fromSub(function ($query) use ($request, $rorId, $piId) {
            $query->from('buy_contract2 as bc2')
                ->select([
                    'pi.id as pi_id',
                    'bc2.id as bc2_id',
                    'bcp2.product_id',
                    'bcp2.total_contract_qty',
                    'bcp2.deny_contract_qty',
                    'bcp2.ror_id',
                    DB::raw('1 as type')
                ])
                ->joinSub(function ($q) use ($request, $rorId) {
                    $q->from('buy_contract_product2 as bcp2')
                        ->select([
                            'bcp2.parent_id',
                            'bcp2.product_id',
                            'bcp2.pi_number',
                            'bcp2.id as bcp2_id',
                            'bcpd2.ror_id',
                            DB::raw("COALESCE((SUM(bcpd2.qty)), 0) as total_contract_qty"),
                            DB::raw("COALESCE((SUM(bcpd2.deny_qty)), 0) as deny_contract_qty")
                        ])
                        ->joinSub(function ($q1) use ($request, $rorId) {
                            $q1->from('buy_contract_product_detail2 as bcpd2')
                                ->select([
                                    'bcpd2.qty', 'bcpd2.status', 'bcpd2.parent_id', 'root_order_requests.id as ror_id',
                                    DB::raw("COALESCE(CASE WHEN bcpd2.status = 0 THEN bcpd2.qty ELSE 0 END, 0) as deny_qty")
                                    ])
                                ->join('order_request2', 'order_request2.id', '=', 'bcpd2.order_request2_id')
                                ->join('root_order_requests', 'root_order_requests.id', '=', 'order_request2.root_order_request_id')
                                ->whereIn('root_order_requests.id', $rorId);
                        }, 'bcpd2', function ($join) {
                            $join->on('bcpd2.parent_id', '=', 'bcp2.id');
                        })
                       // ->join('buy_contract_product_detail2 as bcpd2', 'bcpd2.parent_id', '=', 'bcp2.id')
                        // ->groupBy('bcp2.id');
                        ->groupBy(['bcp2.id', 'bcpd2.ror_id']);
                        if (!empty($request->product_id)) {
                            $q = $q->where('bcp2.product_id', $request->product_id);
                        }
                }, 'bcp2', function ($join) {
                    $join->on('bcp2.parent_id', '=', 'bc2.id');
                })
                ->join('purchase_invoices as pi', 'pi.pi_number', '=', 'bcp2.pi_number')
                ->whereIn('pi.id', $piId)
                ->where('bc2.status', BuyContract2::DA_DUYET);
        }, 'sub')
        ->get()
        ->toArray();
        return $query;
    }

    public static function getDataTNHD($request, $rorId, $piId) {
        $query = Product::fromSub(function ($query) use ($request,$rorId, $piId) {
            $query->from('inland_buy_contract_news as ibcn')
                ->select([
                    'pi.id as pi_id',
                    'ibcn.id as bc2_id',
                    'ibcnp.product_id',
                    'ibcnp.ror_id',
                    'ibcnp.total_contract_qty',
                    'ibcnp.deny_contract_qty',
                    DB::raw('2 as type')
                ])
                ->joinSub(function ($q) use ($request, $rorId) {
                    $q->from('inland_buy_contract_new_products as ibcnp')
                        ->select([
                            'ibcnp.parent_id',
                            'ibcnp.product_id',
                            'ibcnp.pi_number',
                            'ibcnp.id as ibcnp_id',
                            'ibcnpd.ror_id',
                            DB::raw("COALESCE((SUM(ibcnpd.qty)), 0) as total_contract_qty"),
                            DB::raw("COALESCE((SUM(ibcnpd.deny_qty)), 0) as deny_contract_qty"),
                        ])
                        ->joinSub(function ($q1) use ($request, $rorId) {
                            $q1->from('inland_buy_contract_new_product_details as ibcnpd')
                                ->select([
                                    'ibcnpd.qty', 'ibcnpd.status', 'ibcnpd.parent_id', 'root_order_requests.id as ror_id',
                                    DB::raw("COALESCE(CASE WHEN ibcnpd.status = 0 THEN ibcnpd.qty ELSE 0 END, 0) as deny_qty")
                                ])
                                ->join('inland_order_request_news', 'inland_order_request_news.id', '=', 'ibcnpd.inland_order_request_new_id')
                                ->join('root_order_requests', 'root_order_requests.id', '=', 'inland_order_request_news.root_order_request_id')
                                ->whereIn('root_order_requests.id', $rorId);
                        }, 'ibcnpd', function ($join) {
                            $join->on('ibcnpd.parent_id', '=', 'ibcnp.id');
                        })
                        //->join('inland_buy_contract_new_product_details as ibcnpd', 'ibcnpd.parent_id', '=', 'ibcnp.id')
                        // ->groupBy('ibcnp.id');
                        ->groupBy(['ibcnp.id', 'ibcnpd.ror_id']);
                        if (!empty($request->product_id)) {
                            $q = $q->where('ibcnp.product_id', $request->product_id);
                        }
                }, 'ibcnp', function ($join) {
                    $join->on('ibcnp.parent_id', '=', 'ibcn.id');
                })
                ->join('inland_purchase_invoices as pi', 'pi.pi_number', '=', 'ibcnp.pi_number')
                ->whereIn('pi.id', $piId)
                ->where('ibcn.status', InlandBuyContractNew::DA_DUYET);
        }, 'sub')
        ->get()
        ->toArray();
        return $query;
    }

    public static function getDataNKWH($request, $rorId, $contractId) {
        $query = Product::fromSub(function ($query) use ($request, $rorId, $contractId) {
            $query->from('product_imports as pips')
                ->select([
                    'pips.id as wi_id',
                    'pir.bc2_id as bc2_id',
                    'pipd.product_id',
                    'pipd.total_wh_qty',
                    'pipd.ror_id',
                    DB::raw('1 as type')
                ])
                ->joinSub(function($q) use ($request, $contractId) {
                    $q->from('product_import_requests as pir')
                        ->select(['pir.id', 'oir.buy_contract2_id as bc2_id'])
                        ->join('order_import_requests as oir', 'pir.order_import_request_id', '=', 'oir.id')
                        ->whereIn('oir.buy_contract2_id', $contractId);
                }, 'pir', function ($join) {
                    $join->on('pir.id', '=', 'pips.product_import_request_id');
                })
                ->joinSub(function ($q) use ($request, $rorId) {
                    $q->from('product_import_details as pipd')
                        ->select([
                            'pipd.parent_id',
                            'pipd.product_id',
                            'pipdc.ror_id',
                            DB::raw("COALESCE((SUM(pipdc.qty)), 0) as total_wh_qty"),
                        ])
                        ->joinSub(function ($q1) use ($request, $rorId) {
                            $q1->from('product_import_detail_customers as pipdc')
                                ->select(['pipdc.qty', 'pipdc.parent_id', 'root_order_requests.id as ror_id'])
                                ->join('order_request2', 'order_request2.id', '=', 'pipdc.order_request2_id')
                                ->join('root_order_requests', 'root_order_requests.id', '=', 'order_request2.root_order_request_id')
                                ->whereIn('root_order_requests.id', $rorId);
                        }, 'pipdc', function ($join) {
                            $join->on('pipdc.parent_id', '=', 'pipd.id');
                        })
                        ->groupBy(['pipd.id', 'pipdc.ror_id']);
                        if (!empty($request->product_id)) {
                            $q = $q->where('pipd.product_id', $request->product_id);
                        }
                }, 'pipd', function ($join) {
                    $join->on('pipd.parent_id', '=', 'pips.id');
                })
                ->where('pips.type', 11);
        }, 'sub')
        ->get()
        ->toArray();
        return $query;
    }

    public static function getDataTNWH($request,$rorId, $contractId) {
        $query = Product::fromSub(function ($query) use ($request, $rorId, $contractId) {
            $query->from('product_imports as pips')
                ->select([
                    'pips.id as wi_id',
                    'pir.bc2_id as bc2_id',
                    'pipd.product_id',
                    'pipd.total_wh_qty',
                    'pipd.ror_id',
                    DB::raw('1 as type')
                ])
                ->joinSub(function($q) use ($request, $contractId) {
                    $q->from('product_import_requests as pir')
                        ->select(['pir.id', 'oir.inland_buy_contract_new_id as bc2_id'])
                        ->join('inland_product_arrived_news as oir', 'pir.inland_product_arrived_new_id', '=', 'oir.id')
                        ->whereIn('oir.inland_buy_contract_new_id', $contractId);
                }, 'pir', function ($join) {
                    $join->on('pir.id', '=', 'pips.product_import_request_id');
                })
                ->joinSub(function ($q) use ($request, $rorId) {
                    $q->from('product_import_details as pipd')
                        ->select([
                            'pipd.parent_id',
                            'pipd.product_id',
                            'pipdc.ror_id',
                            DB::raw("COALESCE((SUM(pipdc.qty)), 0) as total_wh_qty"),
                        ])
                        ->joinSub(function ($q1) use ($request, $rorId) {
                            $q1->from('product_import_detail_customers as pipdc')
                                ->select(['pipdc.qty', 'pipdc.parent_id', 'root_order_requests.id as ror_id'])
                                ->join('inland_order_request_news', 'inland_order_request_news.id', '=', 'pipdc.inland_order_request_new_id')
                                ->join('root_order_requests', 'root_order_requests.id', '=', 'inland_order_request_news.root_order_request_id')
                                ->whereIn('root_order_requests.id', $rorId);
                        }, 'pipdc', function ($join) {
                            $join->on('pipdc.parent_id', '=', 'pipd.id');
                        })
                        ->groupBy(['pipd.id', 'pipdc.ror_id']);
                        if (!empty($request->product_id)) {
                            $q = $q->where('pipd.product_id', $request->product_id);
                        }
                }, 'pipd', function ($join) {
                    $join->on('pipd.parent_id', '=', 'pips.id');
                })
                ->where('pips.type', 15);
        }, 'sub')
        ->get()
        ->toArray();
        return $query;
    }

    public function employeeFollow() {

        $assing_emp = AssignEmployeeManufacture::with(['brandEmployee.info', 'buyEmployee.info'])
                ->orderBy('updated_at', 'desc')
                ->get()
                ->toArray();

        $empFilteredData = array_reduce($assing_emp, function ($carry, $item) {
            $key = $item['brand_id'] . '-' . $item['manufactures_id'];
            if (!isset($carry[$key]) || strtotime($item['updated_at']) > strtotime($carry[$key]['updated_at'])) {
                $carry[$key] = $item;
            }
            return $carry;
        }, []);

        $empFData = array_values($empFilteredData);
        return $empFData;
    }

    public static function filter($query, $permissions, $date_from, $date_to, $request, $prefix, $prefix1) {

        if ($permissions['is_all_company']) {

        } else if ($permissions['is_company']) {
            $query->where($prefix . '.company_id', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $departmentIds = auth()->user()->manage_departments ? auth()->user()->manage_departments : [auth()->user()->info->department_id];
            $query->whereIn($prefix . '.department_id', $departmentIds);
        } else if ($permissions['is_part']){
            $query->where($prefix . '.is_part', auth()->user()->info->is_part);
        } else {
            $query->where($prefix . '.created_by', auth()->user()->id);
        }

        if (!empty($request->code)) {
            $query = $query->where($prefix . '.code', 'like', '%' . $request->code . '%');
        }

        if (strlen($request->status) > 0) {
            $query = $query->where($prefix . '.status', $request->status);
        }

        if (!empty($request->employee_id)) {
            $query = $query->where($prefix . '.created_by', $request->employee_id);
        }

        if (!empty($request->department_id)) {
            $query = $query->where($prefix . '.department_id', $request->department_id);
        }

        if (!empty($request->company_id)) {
            $query = $query->where($prefix . '.company_id', $request->company_id);
        }

        if (!empty($request->part_id)) {
            $query = $query->where($prefix . '.part_id', $request->part_id);
        }

        if (!empty($request->brand_id)) {
            $query = $query->where($prefix . '.brand_id', $request->brand_id);
        }

        if (!empty($request->product_id)) {
            $query = $query->where($prefix1 . '.product_id', $request->product_id);
        }

        if (!empty($request->model_name)) {
            $query = $query->where($prefix1 . '.model_name','like', '%'. $request->model_name. '%');
        }

        if (!empty($request->customer_id)) {
            $ids = RootOrderRequestProductDetail::where('customer_id', $request->customer_id)
                ->pluck('root_order_request_id')->toArray();
            $query = $query->whereIn($prefix . '.id', $ids);
        }

        if (!empty($request->manufacture_id)) {
            $query = $query->where($prefix . '.manufacture_id', $request->manufacture_id);
        }

        if (!empty($date_from)) {
            $query = $query->where($prefix . '.created_at', '>=', $date_from);
        }

        if (!empty($date_to)) {
            $query = $query->where($prefix . '.created_at', '<=', addDay($date_to));
        }

        return $query;
        // if (empty($request->get('order'))) {
        //     $result = $result->orderBy('created_at', 'DESC');
        // }

    }

}
