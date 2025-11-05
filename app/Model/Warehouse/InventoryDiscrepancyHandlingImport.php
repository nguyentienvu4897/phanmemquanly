<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use App\Model\Sale\Supplier;
use App\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InventoryDiscrepancyHandlingImport extends BaseModel
{
    protected $guarded = [];
    public static function boot()
    {
        parent::boot();

        self::created(function ($model) {
            if (auth()->user()) {
                $model->company_id = auth()->user()->info->company_id;
                $model->department_id = auth()->user()->info->department_id;
                $model->part_id = auth()->user()->info->part_id;
                $model->created_by = auth()->user()->id;
                $model->save();
            }
        });
    }

    public CONST STATUSES = [
        [
            'id' => 1,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Đã gửi NCC',
            'type' => 'success'
        ],
        [
            'id' => 3,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 4,
            'name' => 'Chờ duyệt',
            'type' => 'danger'
        ],
        [
            'id' => 5,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ]
    ];

    public CONST ACCOUNTING = [
        [
            'id' => 1,
            'name' => 'Chờ hạch toán bổ sung',
            'type' => 'danger'
        ],
        [
            'id' => 2,
            'name' => 'Đang hạch toán bổ sung',
            'type' => 'success'
        ],
        [
            'id' => 3,
            'name' => 'Đã hạch toán bổ sung',
            'type' => 'danger'
        ],
    ];

    // status
    public const DANG_TAO = 1;
	public const DA_GUI_NCC = 2;
	public const KHONG_DUYET = 3;
	public const CHO_DUYET = 4;
    public const DA_DUYET = 5;
    // accounting
    public const CHO_HACH_TOAN_BS = 1;
    public const DANG_HACH_TOAN_BS = 2;
    public const DA_HACH_TOAN_BS = 3;

    public function inventory_products()
    {
        return $this->hasMany('App\Model\Warehouse\InventoryDiscrepancyHandlingImportProduct', 'inventory_discrepancy_handling_import_id', 'id');
    }

    public function generateCode() {
        $this->code = auth()->user()->info->company->code . "_XLNKT-". generateCode(5, $this->id);
        $this->save();
    }

    public function supplier()
    {
        return $this->belongsTo('App\Model\Sale\Supplier', 'supplier_id', 'id');
    }

    public function products()
    {
        return $this->hasMany('App\Model\Warehouse\InventoryDiscrepancyHandlingImportProduct', 'inventory_discrepancy_handling_import_id', 'id');
    }

    public function canEdit() {
        if (($this->status == 1 || $this->status == 3 || $this->status == 2) && ($this->created_by == auth()->user()->id)) return true;
        if (($this->status == 1 || $this->status == 3 || $this->status == 2) && (auth()->user()->hasRole('Quản lý phiếu xử lý thừa thiếu nhập kho') && $this->company_id == auth()->user()->info->company_id)) return true;
    }

    public function canApprove() {
        if ($this->status == 4 && Auth::user()->can('Duyệt phiếu xử lý hàng thiếu nhập kho')) return true;
        if ($this->status == 4 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canCancel()
    {
        if ($this->status == 5 && Auth::user()->can('Duyệt phiếu xử lý hàng thiếu nhập kho')) return true;
        if ($this->status == 5 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canAccouting()
    {
        if ($this->accounting == self::CHO_HACH_TOAN_BS && $this->status == 5 && Auth::user()->can('Tạo xử lý hàng thiếu nhập kho')) return true;
        if ($this->accounting == self::CHO_HACH_TOAN_BS && $this->status == 5 && Auth::user()->can('Quản lý phiếu xử lý thừa thiếu nhập kho')) return true;
        if ($this->accounting == self::CHO_HACH_TOAN_BS && $this->status == 5 && auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id) return true;
        if (Auth::user()->can('Duyệt phiếu xử lý hàng thiếu nhập kho')) return true;
        if (Auth::user()->can('Quản lý phiếu xử lý thừa thiếu nhập kho')) return true;
        return false;
    }

    public static function searchByFilter($request)
    {
        $select = ['*'];
        $query = self::from('inventory_discrepancy_handling_imports')
            ->with([
                'employee_create' => withInfo(true),
                'supplier',
            ]);
            if ($request->type == 'approve' && auth()->user()->can('Duyệt phiếu xử lý hàng thiếu nhập kho')) {
                $query = $query->whereIn('status', [self::CHO_DUYET]);
            } else if($request->type == 'employee') {
                if (auth()->user()->can('Xem xử lý thừa thiếu nhập kho theo tổng công ty')) {
                } else if (auth()->user()->can('Xem xử lý thừa thiếu nhập kho theo công ty')) {
                    $query->where('company_id', auth()->user()->info->company_id);
                } else $query->where('created_by', auth()->user()->id);
            }else {
                if ($request->created_by) {
                    $query = $query->where('created_by', Auth::user()->id);
                }
            }

        if ($request->code) {
            $query->where('code', $request->code);
        }

        // if ($request->approved_by) {
        //     $query->where('approved_by', $request->approved_by);
        // }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if($request->supplier){
            $query->where('supplier_id', $request->supplier);
        }

        if ($request->warehouse_import_code) {
            $query->where('warehouse_import_code', 'like', '%' . $request->warehouse_import_code . '%');
        }

        if ($request->product_import_request_code) {
            $query->where('product_import_request_code', 'like', '%' . $request->product_import_request_code . '%');
        }

        if ($request->inland_buy_contract_new_code) {
            $query->where('inland_buy_contract_new_code', 'like', '%' . $request->inland_buy_contract_new_code . '%');
        }

        if ($request->invoice2_code) {
            $query->where('invoice2_code', 'like', '%' . $request->invoice2_code . '%');
        }

        if ($request->accounting) {
            $query->where('accounting', $request->accounting);
        }

        if ($request->product_name) {
            $product_name = $request->product_name;
            $query->whereHas('products', function($q) use ($product_name) {
                $q->where(function($q1) use ($product_name) {
                    $q1->where('product_name', 'like', '%' . $product_name . '%')
                    ->orWhere('product_code', 'like', '%' . $product_name . '%');
                });
            });
        }

        if ($request->company_id) {
            $query->where('company_id', $request->company_id);
        }


        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->startDate) {
            $query->where('created_at', '=>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<=', $request->endDate);
        }

        return $query->orderBy('created_at', 'desc')->select($select);
    }

    public function syncProducts($products, $dataOld = []) {
        InventoryDiscrepancyHandlingImportProduct::where('inventory_discrepancy_handling_import_id', $this->id)->delete();
        InventoryDiscrepancyHandlingImportProductPlan::where('inventory_discrepancy_handling_import_id', $this->id)->delete();
        foreach ($products as $t) {
            $lot = new InventoryDiscrepancyHandlingImportProduct();
            $lot->inventory_discrepancy_handling_import_id = $this->id;
            $lot->product_id = $t['product_id'];
            $lot->unit_id = $t['unit_id'];
            $lot->code = $t['code'];
            $lot->request_qty = $t['request_qty'];
            $lot->qty = $t['qty'];
            $lot->brand_id = $t['brand_id'] ?? '';
            $lot->brand_name = $t['brand_name'] ?? '';
            $lot->model_id = $t['model_id'] ?? '';
            $lot->model_name = $t['model_name'] ?? '';
            $lot->product_name = $t['product_name'] ?? '';
            $lot->product_code = $t['product_code'];
            $lot->unit_name = $t['unit_name'] ?? '';
            $lot->exc_qty = $t['exc_qty'] ?? '';
            $lot->shrtg_qty = $t['shrtg_qty'] ?? '';
            $lot->price = $t['price'] ?? '';
            $lot->amount = $t['amount'] ?? '';
            $lot->currency = $t['currency'] ?? 'VNĐ';
            $lot->note1 = $t['note1'] ?? '';
            $lot->note2 = $t['note2'] ?? '';
            $lot->note3 = $t['note3'] ?? '';
            $lot->note4 = $t['note4'] ?? '';
            $lot->save();
            foreach ($t['supplier_request'] ?? [] as $sr) {
                $srObj = new InventoryDiscrepancyHandlingImportProductPlan();
                $srObj->inventory_discrepancy_handling_import_id = $this->id;
                $srObj->inventory_discrepancy_handling_import_product_id = $lot->id;
                $srObj->insurance_plan_id = $sr['insurance_plan_id'];
                $srObj->insurance_qty = $sr['insurance_qty'];
                $srObj->type = 1;
                $srObj->process = 1;
                $srObj->save();
            }

            foreach ($t['insurance_request'] ?? [] as $sr) {
                $srObj = new InventoryDiscrepancyHandlingImportProductPlan();
                $srObj->inventory_discrepancy_handling_import_id = $this->id;
                $srObj->inventory_discrepancy_handling_import_product_id = $lot->id;
                $srObj->insurance_plan_id = $sr['insurance_plan_id'];
                $srObj->insurance_qty = $sr['insurance_qty'];
                $srObj->type = 2;
                $srObj->process = 1;
                $srObj->save();
            }

            foreach ($t['supplier_process'] ?? [] as $sr) {
                $srObj = new InventoryDiscrepancyHandlingImportProductPlan();
                $srObj->inventory_discrepancy_handling_import_id = $this->id;
                $srObj->inventory_discrepancy_handling_import_product_id = $lot->id;
                $srObj->insurance_plan_id = $sr['insurance_plan_id'];
                $srObj->insurance_qty = $sr['insurance_qty'];
                $srObj->type = 3;
                $srObj->process = 2;
                $srObj->save();
            }

            foreach ($t['insurance_process'] ?? [] as $sr) {
                $srObj = new InventoryDiscrepancyHandlingImportProductPlan();
                $srObj->inventory_discrepancy_handling_import_id = $this->id;
                $srObj->inventory_discrepancy_handling_import_product_id = $lot->id;
                $srObj->insurance_plan_id = $sr['insurance_plan_id'];
                $srObj->insurance_qty = $sr['insurance_qty'];
                $srObj->type = 4;
                $srObj->process = 2;
                $srObj->save();
            }
        }
    }

    public function histories($dataOld, $dataNew) {

    }

    public static function getDataForEdit($id) {
        $object = self::select('inventory_discrepancy_handling_imports.*', 'w.code as exc_shortage_warehouse_import_code')
            ->join('exc_shortage_warehouse_imports as w', 'w.id', '=', 'inventory_discrepancy_handling_imports.exc_shortage_warehouse_import_id')
            ->where('inventory_discrepancy_handling_imports.id', $id)
            ->with([
                'products' => function ($q1) {
                    $q1->with([
                        'product',
                        'supplier_request',
                        'insurance_request',
                        'insurance_process',
                        'supplier_process',
                    ]);
                }
            ])->first();

        if ($object->inland_buy_contract_new_code) {
            if ($object->type != 1) {
                $object->inland_buy_contract_new_code = $object->inland_buy_contract_new_code;
                $object->inland_buy_contract_new_id = $object->inland_buy_contract_new_id;
                $object->inland_buy_contract_new_code1 = '';
                $object->inland_buy_contract_new_id1 = '';
            } else {
                $object->inland_buy_contract_new_code1 =  $object->inland_buy_contract_new_code;
                $object->inland_buy_contract_new_id1 = $object->inland_buy_contract_new_id;
                $object->inland_buy_contract_new_code = '';
                $object->inland_buy_contract_new_id = '';
            }
        } else {
            $object->inland_buy_contract_new_code1 = '';
            $object->inland_buy_contract_new_id1 = '';
        }

        $products = $object->products ?? [];
        foreach ($products as &$p) {
            if (count($p->insurance_process) < 1) {
                foreach ($p->insurance_request as $k => $ir) {
                    $p->insurance_process[] = [
                        'insurance_plan_id' => $ir->insurance_plan_id,
                        'insurance_qty' => $ir->insurance_qty
                    ];
                }
            }

            if (count($p->supplier_process) < 1) {
                foreach ($p->supplier_request as $k => $ir) {
                    $p->supplier_process[] = [
                        'insurance_plan_id' => $ir->insurance_plan_id,
                        'insurance_qty' => $ir->insurance_qty
                    ];
                }
            }
        }
        return $object;
    }

    public static function searchBySummary($request)
    {
        $query = self::from('inventory_discrepancy_handling_imports as i')
            ->select('i.code', 'i.id', 'ip.product_id', 'ip.shrtg_qty', 'ip.product_name', 'ip.product_code', 'b.name as barcode_name', 'ip.model_name', 'ip.unit_name', 'p.english_name', DB::raw('SUM(ipp.insurance_qty) as insurance_qty'))
            ->join('inventory_discrepancy_handling_import_products as ip', 'ip.inventory_discrepancy_handling_import_id', '=', 'i.id')
            ->join('inventory_discrepancy_handling_import_product_plans as ipp',  'ipp.inventory_discrepancy_handling_import_product_id', '=', 'ip.id')
            ->join('products as p', 'p.id', '=', 'ip.product_id')
            ->leftJoin('barcodes as b', 'b.id', '=', 'p.barcode_id')
            ->where('ipp.insurance_plan_id', 2)
            ->where('ipp.type', 3)
            ->where('ipp.process', 2)
            ->where('i.status', 5);

        if ($request->code) {
            $query->where('i.code', $request->code);
        }

        if ($request->supplier_id){
            $query->where('i.supplier_id', $request->supplier_id);
        }

        if ($request->brand_id){
            $query->where('ip.brand_id', $request->brand_id);
        }

        if ($request->manufacture_id){
            $query->where('p.manufacture_id', $request->manufacture_id);
        }

        if ($request->inland_buy_contract_new_code) {
            $query->where('i.inland_buy_contract_new_code', 'like', '%' . $request->inland_buy_contract_new_code . '%');
        }

        if ($request->invoice2_code) {
            $query->where('i.invoice2_code', 'like', '%' . $request->invoice2_code . '%');
        }

        if ($request->model_name) {
            $query->where('ip.model_name', 'like', '%' . $request->model_name . '%');
        }

        if ($product_id = $request->product_id) {
            $query->where('ip.product_id', $product_id);
        }


        if ($request->status) {

        }

        if ($request->from_date) {
            $query->where('i.created_at', '>=', $request->from_date);
        }

        if ($request->to_date) {
            $query->where('i.created_at', '<=', $request->to_date);
        }

        return $query
            ->orderBy('i.created_at', 'desc');
    }

    public static function getInformationDiscrepancy($id)
    {
        $req = self::where('w.id', $id)
            ->select(['w.id','w.code', 'w.supplier_id', 'w.insurance_company'])
            ->from('inventory_discrepancy_handling_imports as w')
            ->first()
            ->toArray();

        $supplierAry = [];
        if ($req['supplier_id']) {
            $supplier = Supplier::query()->find($req['supplier_id']);
            if ($supplier) {
                $supplierAry[] = [
                    'id' => $supplier->id,
                    'name' => $supplier->fullname,
                    'code' =>  $supplier->code,
                    'type' => '1'
                ];
            }
        }
        if ($req['insurance_company']) {
            $supplier = Supplier::query()->find($req['insurance_company']);
            if ($supplier) {
                $supplierAry[] = [
                    'id' => $supplier->id,
                    'name' => $supplier->fullname,
                    'code' =>  $supplier->code,
                    'type' => '1'
                ];
            }
        }
        $req['supplier'] = $supplierAry;

        // Get Product
        $inventory_discrepancy_handling_import_product_plans = InventoryDiscrepancyHandlingImportProductPlan::where('s.inventory_discrepancy_handling_import_id', $id)
            ->from('inventory_discrepancy_handling_import_product_plans as s')
            ->join('inventory_discrepancy_handling_import_products as p', 'p.id', '=', 's.inventory_discrepancy_handling_import_product_id')
            ->select(['p.price', 's.insurance_qty', 'p.currency', DB::raw('SUM(COALESCE(p.price, 0) * COALESCE(s.insurance_qty, 0)) as amount')])
            ->whereIn('s.type', [3, 4])
            ->where('s.process', 2)
            ->where('s.insurance_plan_id', 1)
            ->groupBy(['s.insurance_plan_id'])
            ->first()
            ->toArray();

        $req['amount'] = $inventory_discrepancy_handling_import_product_plans['amount'];
        $req['currency'] = $inventory_discrepancy_handling_import_product_plans['currency'];
        return $req;
    }

    /**
     *
     */
    public static function getDataForContract ($request) {
        $query = InventoryDiscrepancyHandlingImportProductPlan::query()
        ->from('inventory_discrepancy_handling_import_product_plans as idhipp')
        ->select([
            'idhipp.*',
            'idhipp.id as idhipp_id',
            'idhi.code as idhi_code',
            'idhi.id as idhi_id',
            'idhipp.insurance_qty as root_qty',
            'idhi.created_at as idhipp_created_at',
            'idhip.model_name as model_name',
            'p.barcode as all_barcodes',
            'idhip.unit_name as unit_name',
            'idhip.unit_id as unit_id',
            'p.english_name as english_name',
            'idhip.product_id as product_id',
            'idhip.product_name as product_name',
            'idhip.product_code as product_code',
            'p.origin_id as origin_id',
            'o.name as origin_name',
            DB::raw('COALESCE(contract.qty, 0) as contracting_qty'),
            DB::raw('idhipp.insurance_qty - idhipp.contracted_qty - COALESCE(contract.qty, 0) as available_qty'),
            // DB::raw('idhipp.insurance_qty - idhipp.contracted_qty - COALESCE(contract.qty, 0) as qty'),
            DB::raw('idhipp.insurance_qty as qty'),
            ])
        ->leftJoin('inventory_discrepancy_handling_import_products as idhip', 'idhip.id', '=', 'idhipp.inventory_discrepancy_handling_import_product_id')
        ->leftJoin('inventory_discrepancy_handling_imports as idhi', 'idhi.id', '=', 'idhip.inventory_discrepancy_handling_import_id')
        ->leftJoinSub(function ($q) use ($request) {
            $q->from('buy_contract2_discrepancies as bc2d')
            ->select([
                'bc2d.idhipp_id',
                DB::raw('SUM(bc2d.qty) as qty')
            ])
            ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bc2d.buy_contract2_id')
            ->where('bc2.status', 3);
            if ($request->ignore_contract_id) {
               $q = $q->where('bc2.id', '!=', $request->ignore_contract_id);
            }
            $q = $q->groupBy('bc2d.idhipp_id');
        }, 'contract', function ($join) {
            $join->on('contract.idhipp_id', '=', 'idhipp.id');
        })
        ->leftJoin('products as p', 'p.id', '=', 'idhip.product_id')
        ->leftJoin('origins as o', 'o.id', '=', 'p.origin_id')
        ->where('idhi.status', 5)
        ->where('idhipp.process', 2)
        ->where('idhipp.type', 3)
        ->where('idhipp.insurance_plan_id', 2)
        ->orderBy('idhipp.id', 'desc');


        if ($request->discrepancy_code) {
            $query->where('idhi.code', 'like', '%' . $request->discrepancy_code . '%');
        }

        if ($request->supplier_id) {
            $query->where('idhi.supplier_id', $request->supplier_id);
        }


        if ($request->product) {
            $query->where(function ($q) use ($request) {
                $q->where('idhip.product_code', 'like', "%$request->product%")
                ->orWhere('idhip.product_name', 'like', "%$request->product%")
                ->orWhere('p.english_name', 'like', "%$request->product%");
            });
        }

        return $query;

    }
}
