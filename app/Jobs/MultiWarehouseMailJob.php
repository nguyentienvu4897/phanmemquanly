<?php

namespace App\Jobs;

use App\ExcelExports\ArrivingReport;
use App\ExcelExports\InventoryByLocationReport;
use App\ExcelExports\MultiWarehouseReport;
use App\Mail\ArrivingReportMail;
use App\Mail\InventoryByLocationMail;
use App\Mail\MultiWarehouseMail;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\Warehouse;
use App\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class MultiWarehouseMailJob implements ShouldQueue
{
    public $timeout = 300;

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $request;
    protected $userIsBoss;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($user, $request, $userIsBoss)
    {
        $this->user = $user;
        $this->request = (object)$request->all();
        $this->userIsBoss = $userIsBoss;
        $data = Product::warehouseReportDetailSearchData($request);
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $request = $this->request;
        $user = $this->user;
        $userIsBoss = $this->userIsBoss;

        $data = Product::fromSub(function($query) use ($request, $userIsBoss, $user) {
            $select = ['p.id as id', 'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'pm.name as model', DB::raw('SUM(sl.qty_after) as total_qty')];
            $query->from('products as p')
                ->join('stocks as s', 'p.id', '=', 's.product_id')
                ->join('stock_logs as sl', 'sl.stock_id', '=', 's.id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id');

            if (!empty($request->filter) && isset($request->filter['warehouses'])) {
                if (!empty($request->type) && $request->type == 'sale') {
                    $warehouses = Warehouse::whereIn('id', $request->filter['warehouses'])->get();
                } else {
                    if($userIsBoss) {
                        $warehouses = Warehouse::whereIn('id', $request->filter['warehouses'])->get();
                    } else {
                        $warehouses = Warehouse::whereIn('id', $request->filter['warehouses'])->where('company_id', $user->info->company_id)->get();
                    }
                }
            } else {
                if($userIsBoss) {
                    $warehouses = Warehouse::whereIn(['id', 'name', 'code', 'company_id'])->get();
                } else {
                    $warehouses = Warehouse::select(['id', 'name', 'code', 'company_id'])->where('company_id', $user->info->company_id)->get();
                }
            }

            foreach($warehouses as $warehouse) {
                array_push($select, DB::raw('SUM(CASE WHEN s.warehouse_id = '.$warehouse->id.' THEN sl.qty_after ELSE 0 END) as warehouse_'.$warehouse->id));
            }

            Product::multiWarehouseReportFilter($query, $request);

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
            ->where('total_qty', '>', 0)->get();

        $filter = [
            'to_date' => $request->to_date ?? null,
            'product_name' => $request->product_name ?? null,
            'product_code' => $request->product_code ?? null,
            'model' => $request->model ?? null,
            'warehouse_names' => '',
            'warehouses' => [],
            'brand' => '',
            'group' => '',
            'product_type' => '',
        ];
        if (!empty($request->filter) && isset($request->filter['warehouses'])) {
            $filter['warehouse_names'] = WareHouse::whereIn('id',
                $request->filter['warehouses'])->pluck('name')->toArray();
            $filter['warehouses'] = WareHouse::whereIn('id', $request->filter['warehouses'])->get();
        } else {
            $filter['warehouse_names'] = WareHouse::pluck('name')->toArray();
            $filter['warehouses'] = WareHouse::all();
        }

        if (!empty($request->brand_id)) {
            $filter['brand'] = Brand::findOrFail($request->brand_id)->name;
        }
        if (!empty($request->group_id)) {
            $filter['group'] = Group::findOrFail($request->group_id)->name;
        }
        if (!empty($request->product_type)) {
            $filter['product_type'] = Product::PRODUCT_TYPES[$request->product_type];
        }

        $file = (new MultiWarehouseReport)
            ->forData($data, $filter)
            ->download('Bao_cao_ton_theo_kho.xlsx')->getFile();

        Mail::to($this->user->email)->send(new MultiWarehouseMail($file));
//        Mail::to("thangnguyennvt1410@gmail.com")->send(new MultiWarehouseMail($file));
    }
}
