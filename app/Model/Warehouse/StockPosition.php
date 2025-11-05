<?php

namespace App\Model\Warehouse;

use App\Model\Common\Company;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Product;
use App\Model\Warehouse\Stock;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class StockPosition extends Model
{
    protected $cast = ['qty' => 'integer'];

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function details() {
        return $this->hasMany('App\Model\Warehouse\StockPositionDetail', 'stock_position_id','id');
    }

    public function stockPositionLog () {
        return $this->hasMany(StockPositionLog::class, 'stock_position_id','id');
    }

    public static function inventoryByLocation($request, $warehouse_ids, $user = null) {
        if(! $user) {
            $user = \Auth::user();
        }

        if (!$user->isRole('Tổng giám đốc')) {
            $warehouse_ids = Warehouse::query()
                ->whereIn('id', $warehouse_ids)
                ->where('company_id', $user->info->company_id)
                ->pluck('id')
                ->toArray();
        }

        $product = Product::leftJoin('product_models', 'product_models.id', '=', 'products.model_id')
        ->leftJoin('product_suppliers', 'product_suppliers.product_id', '=', 'products.id');
        if (!empty($request->model)) {
            $product = $product->where('product_models.name', 'like', '%'.$request->model.'%');
        }
        if (!empty($request->product_name)) {
            $product = $product->where('products.name', 'like', '%'.$request->product_name.'%');
        }
        if (!empty($request->product_code)) {
            $product = $product->where('products.code', 'like', '%'.$request->product_code.'%');
        }
        if (!empty($request->product_type)) {
            $product = $product->where('products.product_type', '=', $request->product_type);
        }
        if (!empty($request->manufacture_id)) {
            $product = $product->where('products.manufacture_id', '=', $request->manufacture_id);
        }
        if (!empty($request->brand_id)) {
            $product = $product->where('products.brand_id', '=', $request->brand_id);
        }
        if (!empty($request->group_id)) {
            $product = $product->where('products.group_id', '=', $request->group_id);
        }
        if (!empty($request->supplier_id)) {
            $product = $product->where('product_suppliers.supplier_id', '=', $request->supplier_id);
        }
        if (!empty($request->product_types)) {
            $product = $product->whereIn('products.product_type', $request->product_types);
        }
        if (!empty($request->product_cates)) {
            $product = $product->whereIn('products.product_cate', $request->product_cates);
        }
        if (!empty($request->group_ids)) {
            $product = $product->whereIn('products.group_id', $request->group_ids);
        }
        if (!empty($request->brand_ids)) {
            $product = $product->whereIn('products.brand_id', $request->brand_ids);
        }
        if (!empty($request->supplier_ids)) {
            $product = $product->whereIn('product_suppliers.supplier_id', $request->supplier_ids);
        }
        if (!empty($request->manufacture_ids)) {
            $product = $product->whereIn('products.manufacture_id', $request->manufacture_ids);
        }

        $product_ids = $product->pluck('products.id')->toArray();

        $stock_ids = Stock::whereIn('product_id', $product_ids)
            ->whereIn('warehouse_id', $warehouse_ids)
            ->where('total_qty', '>', 0)->pluck('id')->toArray();

        $result = StockPosition::whereIn('stock_id', $stock_ids)
            ->with([
                'product' => function($q) {
                    $q->leftJoin('product_units', 'product_units.product_id', '=', 'products.id')
                    ->leftJoin('product_models', 'product_models.id', '=', 'products.model_id')
                    ->leftJoin('units', 'units.id', '=', 'product_units.unit_id')
                    ->where('product_units.is_base', '=', true)
                    ->select(['products.id', 'products.code', 'products.name', 'units.name as unit_name',
                        'units.id as unit_id', 'product_models.name as model_name']);
                },
                'details' => function($q) {
                    $q->with([
                        'lot' => function($q1) {
                            $q1->select(['id', 'lot_number']);
                        }
                    ])->where('qty', '>', 0);
                },
                'position' => function($q) {
                    $q->select(['id', 'code', 'name', 'warehouse_id'])
                        ->with([
                            'warehouse' => function($q1) {
                                $q1->select(['id', 'code', 'name']);
                            }
                        ]);
                }
            ])
            ->where('qty', '>', 0);

        return $result;
    }

    public static function warehouseReportLocationGetData($request, $page = null) {
        $position_ids = [];
        if (isset($request->filter['positions'])) {
            $position_ids = $request->filter['positions'];
        } else if (!empty($request->filter)) {
            if (isset($request->filter['houses'])) {
                $houses = House::whereIn('id', $request->filter['houses'])->get();
                foreach($houses as $house) {
                    $position_ids = array_merge($position_ids, $house->position_ids);
                }
            }
            if (isset($request->filter['rows'])) {
                $rows = Row::whereIn('id', $request->filter['rows'])->get();
                foreach($rows as $row) {
                    $position_ids = array_merge($position_ids, $row->position_ids);
                }
            }
            if (isset($request->filter['spaces'])) {
                $spaces = Space::whereIn('id', $request->filter['spaces'])->get();
                foreach($spaces as $space) {
                    $position_ids = array_merge($position_ids, $space->position_ids);
                }
            }
        }

        $products = Product::fromSub(function($query) use ($request, $position_ids) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model', 's.id as stock_id', 's.warehouse_id'];
            $query->from('products as p')
                ->join('stocks as s', 'p.id', '=', 's.product_id')
                ->join('stock_positions as sp', 'sp.product_id', '=', 'p.id')
                ->join('stock_logs as sl', 'sl.stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');

            $warehouse_id = $request->filter['warehouses'];
            $query->where('s.warehouse_id', $warehouse_id);

            if (!empty($request->contract_code)) {
                $contract_ids = FirmContract::where('code', 'like', '%'.$request->contract_code.'%')->pluck('id')->toArray();
                $warehouse_import_ids = WarehouseImport::whereIn('firm_contract_id', $contract_ids)->pluck('id')->toArray();
                $warehouse_import_lot_ids = WarehouseImportLot::whereIn('parent_id', $warehouse_import_ids)->pluck('id')->toArray();

                $warehouse_export_ids = WarehouseExport::whereIn('firm_contract_id', $contract_ids)->pluck('id')->toArray();
                $warehouse_export_lot_ids = WarehouseExportLot::whereIn('parent_id', $warehouse_export_ids)->pluck('id')->toArray();
                $query->where(function ($q) use ($warehouse_import_lot_ids, $warehouse_export_lot_ids) {
                    $q->where(function ($query) use ($warehouse_import_lot_ids) {
                        $query->whereIn('sl.objectable_id', $warehouse_import_lot_ids)
                            ->where('sl.objectable_type', WarehouseImportLot::class);
                    })->orWhere(function ($query) use ($warehouse_export_lot_ids) {
                        $query->whereIn('sl.objectable_id', $warehouse_export_lot_ids)
                            ->where('sl.objectable_type', WarehouseExportLot::class);
                    });
                });
            }

            if (!empty($request->to_date)) {
                $query->where('sl.created_at', '<', addDay($request->to_date));
            }

            if (!empty($request->brand_ids)) {
                $query->whereIn('p.brand_id', $request->brand_ids);
            }

            if (!empty($request->product_id)) {
                $query->where('p.id', $request->product_id);
            }

            if (!empty($request->model)) {
                $query->where('pm.name', 'LIKE', '%'.$request->model.'%');
            }

            if (!empty($request->group_ids)) {
                $query->whereIn('p.group_id', $request->group_ids);
            }

            if (!empty($request->product_types)) {
                $query->whereIn('p.product_type', $request->product_types);
            }

            if (!empty($request->product_cates)) {
                $query->whereIn('p.product_cate', $request->product_cates);
            }

            if (!empty($request->manufacture_ids)) {
                $query->whereIn('p.manufacture_id', $request->manufacture_ids);
            }

            if ($position_ids) {
                $query->whereIn('sp.position_id', $position_ids);
            }


            $query->groupBy([
                    'p.id', 'p.name', 'p.code', 'b.name', 'pm.name'
                ])
                ->select($select)
                ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->with([
            'units' => withUnits(),
        ])
        ->select(['*'])
        ->get()
        ->toArray();


        $product_ids = collect($products)->pluck('id')->toArray();

        if (!empty($request->acc_com_warehouses)) {
            $acc_com_warehouses = $request->acc_com_warehouses;
        } else {
            $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany([$request->filter['warehouses']]);
            $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
        }
        $stock_ids = collect($products)->pluck('stock_id')->toArray();
        $stock_position_ids = Position::fromSub(function($query) use ($request, $acc_com_warehouses, $stock_ids, $product_ids, $position_ids) {
            //$sql = DB::select("SET SESSION group_concat_max_len = 100000;");
            $select = ['p.code', 'p.name', 'p.id', 'p.space_id', DB::raw("GROUP_CONCAT(s.product_id ORDER BY s.product_id ASC SEPARATOR ',') as product_id"), DB::raw("GROUP_CONCAT(s.stock_pos_id ORDER BY s.stock_pos_id ASC SEPARATOR ',') as stock_pos_id"), DB::raw('SUM(s.qty_total_c) as qty_total_c')];
            foreach($acc_com_warehouses as $acc) {
                array_push($select, DB::raw('SUM(com_' . $acc . ') as com_' . $acc));
            }
            $query->from('positions as p')
                ->joinSub(function ($q) use ($request, $acc_com_warehouses, $stock_ids, $product_ids, $position_ids) {
                    $select = ['s.position_id', 's.product_id', DB::raw('GROUP_CONCAT(s.id) as stock_pos_id')];
                    foreach($acc_com_warehouses as $acc) {
                        array_push($select, DB::raw('SUM(CASE WHEN sl.company_id = '.$acc.' THEN sl.change ELSE 0 END) as com_' . $acc));
                    }
                    array_push($select, DB::raw('SUM(CASE WHEN sl.company_id in ('. implode(',', $acc_com_warehouses) .') THEN sl.change ELSE 0 END) as qty_total_c'));
                    $q->from('stock_positions as s')
                        ->join('stock_position_logs as sl', 's.id', '=', 'sl.stock_position_id')

                        ->join('stocks', 's.stock_id', '=', 'stocks.id')
                        ->where('stocks.warehouse_id', $request->filter['warehouses'])

                        ->whereIn('s.product_id', $product_ids)

                        ->where('sl.created_at', '<', addDay($request->to_date));

                    if (!empty($request->contract_code)) {
                        $q->join('stock_position_details', 'stock_position_details.stock_position_id', '=', 's.id')
                        ->join('warehouse_import_lots', 'warehouse_import_lots.id', '=', 'stock_position_details.import_lot_id')
                        ->join('warehouse_imports', 'warehouse_imports.id', '=', 'warehouse_import_lots.parent_id')
                        ->join('firm_contracts', 'firm_contracts.id', '=', 'warehouse_imports.firm_contract_id')
                        ->where('firm_contracts.code', 'like', '%'.$request->contract_code.'%');
                    }

                    if ($position_ids) {
                        $q->whereIn('s.position_id', $position_ids);
                    }
                    $q->select($select)
                        ->groupBy(['s.product_id', 's.position_id'])
                        ->havingRaw('qty_total_c > 0');
                }, 's', 's.position_id', '=', 'p.id');

            $query->groupBy([
                'p.id', 'p.name', 'p.code'
            ])
            ->select($select)
            ->orderBy('p.name', 'ASC');
        }, 'sub')
        ->with('space.row.house')
        ->select(['*']);

        return [
            'stock_positions' => $stock_position_ids,
            'products' => $products,
            'acc_com_warehouses' => $acc_com_warehouses,
            'product_ids' => $product_ids
        ];
    }

    public static function  warehouseReportLocationSearchData($results, $products, $acc_com_warehouses, $product_ids, $request) {
        $co = Company::get()->pluck('code', 'id')->toArray();
        $position_companies_details = StockPositionDetailLog::select([
                'sl.qty_after as qty_after_detail',
                'warehouse_import_lots.lot_number as code',
                'warehouse_import_lots.parent_id as warehouse_import_id',
                'sl.import_lot_id',
                's.product_id',
                'sl.position_id',
                's.stock_position_id',
                's.company_id',
                'sl.change',
                'sl.created_at',
                'sl.stock_position_detail_id'
            ])
            ->from('stock_position_detail_logs as sl')
            ->join('stock_position_details as s', 's.id', '=', 'sl.stock_position_detail_id')
            ->join('warehouse_import_lots', 'warehouse_import_lots.id', '=', 's.import_lot_id')
            //->where('sl.id', '=', DB::raw("(select id from stock_position_detail_logs where stock_position_detail_id = s.id and created_at < '".addDay($request->to_date)."' order by created_at desc limit 1)"))
            ->whereIn('s.product_id', $product_ids);
            if (!empty($request->contract_code)) {
                $position_companies_details->join('warehouse_imports', 'warehouse_imports.id', '=', 'warehouse_import_lots.parent_id')
                ->join('firm_contracts', 'firm_contracts.id', '=', 'warehouse_imports.firm_contract_id')
                ->where('firm_contracts.code', 'like', '%'.$request->contract_code.'%');
            }

        $position_companies_details = $position_companies_details->get()->toArray();
        // dd($position_companies_details);
        if (!$position_companies_details) {
            return [];
        }

        // $position_companies_detail_collect = collect($position_companies_details);
        // $collect_products = collect($products);

        // Chuyển đổi $products thành một mảng với key là id của sản phẩm để dễ dàng truy xuất
        $productsArray = [];
        foreach ($products as $product) {
            $productsArray[$product['id']] = $product;
        }

        // Tạo mảng để lưu trữ các chi tiết vị trí công ty
        $positionDetailsArray = [];
        foreach ($position_companies_details as $detail) {
            $positionDetailsArray[$detail['stock_position_detail_id']][] = $detail;
        }

        foreach ($results as $result) {
            $status = false;
            $stock_detail = [];
            $id_products = explode(',', $result->product_id);
            $k = 0;

            foreach ($id_products as $productId) {
                if (!isset($productsArray[$productId])) {
                    continue;
                }

                $arr = $productsArray[$productId];
                $stock_detail[$k] = $arr;
                $ki = 0;

                foreach ($acc_com_warehouses as $id) {
                    $rent = 'com_' . $id;

                    if ((int)$result->$rent > 0) {
                        $w_lot = [];
                        foreach ($position_companies_details as $detail) {
                            if (
                                $detail['company_id'] == $id &&
                                $detail['product_id'] == $arr['id'] &&
                                $detail['position_id'] == $result->id &&
                                $detail['created_at'] < addDay($request->to_date)
                            ) {
                                $w_lot[] = $detail;
                            }
                        }

                        usort($w_lot, function ($a, $b) {
                            return strtotime($a['created_at']) - strtotime($b['created_at']);
                        });

                        $w_lot = array_reduce($w_lot, function ($carry, $item) {
                            $carry[$item['stock_position_detail_id']] = $item;
                            return $carry;
                        }, []);

                        $w_lot = array_filter($w_lot, function ($item) {
                            return $item['qty_after_detail'] > 0;
                        });

                        $stock_detail[$k]['position_companies'][$ki] = array_merge(['code' => $co[$id]], ['qty_after_c' => $result->$rent]);

                        if (empty($w_lot)) {
                            continue;
                        }

                        foreach ($w_lot as $d) {
                            $status = true;
                            $lot_number = array_filter($position_companies_details, function ($item) use ($d) {
                                return $item['import_lot_id'] == $d['import_lot_id'];
                            });

                            $lot_number = reset($lot_number);

                            $warehouse_import_arr = [];
                            if (isset($lot_number['warehouse_import_id'])) {
                                $warehouse_import = WarehouseImport::where('warehouse_imports.id', $lot_number['warehouse_import_id'])
                                    ->join('firm_contracts', 'firm_contracts.id', '=', 'warehouse_imports.firm_contract_id')
                                    ->join('firm_contract_information_orders', 'firm_contract_information_orders.firm_contract_id', '=', 'firm_contracts.id')
                                    ->select([
                                        'firm_contracts.id as firm_contract_id',
                                        'firm_contracts.code as contract_code',
                                        'firm_contract_information_orders.patient_name as patient_name',
                                        'firm_contract_information_orders.patient_mobile as patient_mobile',
                                        'firm_contract_information_orders.patient_order_date as patient_order_date',
                                        'firm_contract_information_orders.patient_delivery_date as patient_delivery_date'
                                    ])
                                    ->first();

                                if ($warehouse_import) {
                                    $firm_contract = FirmContract::find($warehouse_import->firm_contract_id);
                                    $warehouse_import_arr['contract_code'] = $warehouse_import->contract_code ?? '';
                                    $warehouse_import_arr['contract_link'] = $firm_contract->link ?? '';
                                    $warehouse_import_arr['patient_name'] = $warehouse_import->patient_name ?? '';
                                    $warehouse_import_arr['patient_mobile'] = $warehouse_import->patient_mobile ?? '';
                                    $warehouse_import_arr['patient_order_date'] = Carbon::parse($warehouse_import->patient_order_date)->format('d/m/Y') ?? '';
                                    $warehouse_import_arr['patient_delivery_date'] = Carbon::parse($warehouse_import->patient_delivery_date)->format('d/m/Y') ?? '';
                                }
                            }

                            $stock_detail[$k]['position_companies'][$ki]['position_detail'][] = [
                                'lot_code' => $lot_number['code'],
                                'qty_after' => $d['qty_after_detail'],
                                'patient' => !empty($warehouse_import_arr) ? '<span><b>Khách hàng: '.$warehouse_import_arr['patient_name'].' - '.$warehouse_import_arr['patient_mobile'].'</b></span><br><span><i>Ngày đặt hàng: </i>'.$warehouse_import_arr['patient_order_date'].'</span><br><span><i>Ngày trả hàng: </i>'.$warehouse_import_arr['patient_delivery_date'].'</span>' : '',
                                'contract_code' => !empty($warehouse_import_arr) ? $warehouse_import_arr['contract_code'] : '',
                                'contract_link' => !empty($warehouse_import_arr) ? $warehouse_import_arr['contract_link'] : ''
                            ];
                        }
                        $ki++;
                    }
                }
                $k++;
            }
            $detail = self::transformInput($stock_detail, $status);
            $result->companies = $detail;
            $result->total_qty = array_sum(array_column($detail, 'qty_after_c'));
            $result->house_name_code = object_get($result, 'space') ? object_get($result, 'space.row.house.code') : '-';
        }
        return $results;
    }

    public static function filterStockPosition($data, $date) {
        // Tạo một collection từ mảng data
        $collection = collect($data);

        // Lọc ra các phần tử có created_at < date
        $filtered = $collection->where('created_at', '<', $date->format('Y-m-d H:i:s'));

        // Sắp xếp các phần tử theo created_at giảm dần
        $sorted = $filtered->sortByDesc('created_at');
        // Loại bỏ các phần tử trùng company_id và stock_position_id và lấy giá trị của collection
        $result = $sorted->unique(function ($item) {
            return $item['company_id'] . $item['stock_position_id'];
        })->values();
        return $result->toArray() ?? [];
    }

    public static function transformInput($input, $status = false)
    {
        $results = [];
        if ($status == true) {
            foreach ($input as $key => $item) {
                if (array_key_exists('position_companies', $item)) {
                    foreach ($item['position_companies'] as $positionKey => $position) {
                        if (!array_key_exists('position_detail', $position)) {
                            unset($input[$key]['position_companies'][$positionKey]);
                        }
                    }
                    if (empty($input[$key]['position_companies'])) {
                        unset($input[$key]);
                    }
                }
            }
        }

        foreach ($input as $key => $value) {
            $detailCount = 0;
            $result = [];
            if ($value['position_companies'] ?? '') {
                foreach ($value['position_companies'] as $posKey => $position) {
                    $qty_after_c = 0;
                    if ($position['position_detail'] ?? '') {
                        $qty_after_c = array_reduce($position['position_detail'], function ($carry, $item) {
                            return $carry + floatval($item['qty_after']);
                        }, 0);
                        foreach ($position['position_detail'] as $detailKey => $detail) {
                            $rowData = [
                                'id' => '',
                                'product_name' => $value['product_name'],
                                'product_code' => $value['product_code'],
                                'brand' => $value['brand'],
                                'model' => $value['model'],
                                'units' => $value['units'],
                                'code' => '',
                                'qty_after_c' => 0,
                                'lot_code' => $detail['lot_code'],
                                'qty_after' => $detail['qty_after'],
                                'rowpans_company' => 0,
                                'rowpans_position' => 0,
                                'rowpans_detail' => 1,
                                'patient' => $detail['patient'] ?? '',
                                'contract_code' => $detail['contract_code'] ?? '',
                                'contract_link' => $detail['contract_link'] ?? '',
                            ];

                            if ($detailKey === 0) {
                                $rowData['code'] = $position['code'];
                                $rowData['qty_after_c'] = $qty_after_c;
                                $rowData['rowpans_position'] = count($position['position_detail']);
                            }

                            if ($detailKey === 0 && $posKey == 0) {
                                $rowData['id'] = $value['id'];

                            }

                            $result[] = $rowData;
                            $detailCount++;
                        }
                    } else {
                        $rowData = [
                            'id' => '',
                            'product_name' => $value['product_name'],
                            'product_code' => $value['product_code'],
                            'brand' => $value['brand'],
                            'model' => $value['model'],
                            'units' => $value['units'],
                            'code' => $position['code'],
                            'qty_after_c' => $position['qty_after_c'],
                            'lot_code' => '-',
                            'qty_after' => 0,
                            'rowpans_company' => 0,
                            'rowpans_position' => 1,
                            'rowpans_detail' => 1,
                            'patient' => '',
                            'contract_code' => '',
                            'contract_link' => '',
                        ];
                        if ($posKey == 0) {
                            $rowData['id'] = $value['id'];
                        }
                        $detailCount++;
                        $result[] = $rowData;
                    }
                }
            } else {
                $rowData = [
                    'id' => '',
                    'product_name' => $value['product_name'],
                    'product_code' => $value['product_code'],
                    'brand' => $value['brand'],
                    'model' => $value['model'],
                    'units' => $value['units'],
                    'code' => '-',
                    'qty_after_c' => 0,
                    'lot_code' => '-',
                    'qty_after' => 0,
                    'rowpans_company' => 0,
                    'rowpans_position' => 1,
                    'rowpans_detail' => 1,
                    'patient' => '',
                    'contract_code' => '',
                    'contract_link' => '',
                ];
                $detailCount++;
                $result[] = $rowData;
            }
            // Update rowpans_company for all rows
            foreach ($result as $key => $row) {
                if ($row['id']) {
                    $result[$key]['rowpans_company'] = $detailCount;
                    $result[$key]['rowpans_company'] = $detailCount;
                }
            }
            $results = array_merge($results, $result);
        }
        return $results;
    }
}
