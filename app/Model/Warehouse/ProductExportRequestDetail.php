<?php

namespace App\Model\Warehouse;

use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use DB;

class ProductExportRequestDetail extends Model
{
    public const HANG_HOA = 1;
    public const PHU_KIEN = 2;

    public function accessories()
    {
        return $this->hasMany('App\Model\Warehouse\ProductExportRequestAccessory', 'parent_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'parent_id', 'id');
    }

    public function promo_campaign()
    {
        return $this->belongsTo('App\Model\Sale\PromoCampaign', 'promo_campaign_id', 'id');
    }

    public function product_export_request()
    {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'parent_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id', 'id');
    }

    public function brand()
    {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id', 'id');
    }

    public function model()
    {
        return $this->belongsTo('App\Model\Product\ProductModel', 'model_id', 'id');
    }

    public function calculated_promo()
    {
        return $this->hasMany('App\Model\Warehouse\ProductExportRequestDetailPromoGroup', 'parent_id', 'id');
    }

    public function units()
    {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function getReturningQty($except_request = null, $except_sell = null, $except_other = null)
    {
        if ($this->parent->type != ProductExportRequest::XUAT_MUON) return 0;
        $request = ProductImportRequestDetail::from('product_import_request_details as pird')
            ->join('product_import_requests as pir', 'pird.parent_id', '=', 'pir.id')
            ->where('pird.product_id', $this->product_id)
            ->where('pir.is_complete', false)
            ->where('pir.product_export_request_id', $this->parent_id)
            ->where('pir.id', '!=', $except_request)
            ->select([
                DB::raw('SUM(pird.qty * pird.unit_coefficient) as returning_qty')
            ])
            ->first();

        $sell = BorrowSellRequestProductDetail::from('borrow_sell_request_product_details as bsrpd')
            ->join('borrow_sell_request_products as bsrp', 'bsrpd.parent_id', '=', 'bsrp.id')
            ->join('borrow_sell_requests as bsr', 'bsrp.parent_id', '=', 'bsr.id')
            ->where('bsrp.product_id', $this->product_id)
            ->where('bsr.status', 2)
            ->where('bsrpd.product_export_request_id', $this->parent_id)
            ->where('bsr.id', '!=', $except_sell)
            ->select([
                DB::raw('SUM(bsrpd.qty * bsrp.unit_coefficient) as returning_qty')
            ])
            ->first();

        $other = BorrowExportRequestProductDetail::from('borrow_export_request_product_details as berpd')
            ->join('borrow_export_request_products as berp', 'berpd.parent_id', '=', 'berp.id')
            ->join('borrow_export_requests as ber', 'berp.parent_id', '=', 'ber.id')
            ->where('berp.product_id', $this->product_id)
            ->where('ber.status', 2)
            ->where('berpd.product_export_request_id', $this->parent_id)
            ->where('ber.id', '!=', $except_other)
            ->select([
                DB::raw('SUM(berpd.qty * berp.unit_coefficient) as returning_qty')
            ])
            ->first();
        return ($request ? $request->returning_qty : 0) + ($sell ? $sell->returning_qty : 0) + ($other ? $other->returning_qty : 0);
    }

    public function calculateReturnedBySell()
    {
        $result = BorrowSellProductDetail::from('borrow_sell_product_details as bspd')
            ->join('borrow_sell_products as bsp', 'bsp.id', '=', 'bspd.parent_id')
            ->where('bspd.product_export_request_detail_id', $this->id)
            ->select([
                DB::raw('SUM(bspd.qty * bsp.unit_coefficient) as returned_by_sell')
            ])
            ->first();
        return $result ? ($result->returned_by_sell ? $result->returned_by_sell : 0) : 0;
    }

    public function calculateReturnedByImport()
    {
        $product_import_requests = ProductImportRequest::where('product_export_request_id', $this->parent->id)->pluck('id')->toArray();
        $warehouse_import_requests = WarehouseImportRequest::whereIn('product_import_request_id', $product_import_requests)->pluck('id')->toArray();
        $warehouse_imports = WarehouseImport::whereIn('warehouse_import_request_id', $warehouse_import_requests)->pluck('id')->toArray();
        $product_imports = ProductImport::whereIn('warehouse_import_id', $warehouse_imports)
            ->where('status', 1)
            ->pluck('id')->toArray();
        $import_details = ProductImportDetail::from('product_import_details as pid')
            ->join('warehouse_import_lots as wil', 'pid.lot_id', '=', 'wil.id')
            ->whereIn('pid.parent_id', $product_imports)
            ->where('pid.product_id', $this->product_id)
            ->where('wil.unit_id', $this->unit_id)
            ->where('pid.detail_type', $this->detail_type)
            ->select(['wil.import_qty'])
            ->get();
        $sum = 0;
        foreach ($import_details as $d) {
            $sum += $d->import_qty;
        }
        return $sum;
    }

    public function syncPromoGroups($groups)
    {
        foreach ($groups as $group) {
            $g = new ProductExportRequestDetailPromoGroup();
            $g->parent_id = $this->id;
            $g->product_export_request_id = $this->parent_id;
            $g->promo_campaign_id = $this->promo_campaign_id;
            $g->promo_group_id = $group['promo_group_id'];
            $g->selected_option = $group['selected_option'];
            $g->save();
            $g->syncPromoOptions($group['options']);
        }
    }

//    public function getExportPriceAttribute()
//    {
//        $product_export = ProductExport::where('product_export_request_id', $this->parent_id)->firstOrFail();
//        $export_product = ProductExportDetail::where('parent_id', $product_export->id)
//            ->where('product_id', $this->product_id)
//            ->where('unit_id', $this->unit_id)
//            ->where('detail_type', $this->detail_type)
//            ->firstOrFail();
//        return $export_product->export_price;
//    }

    public function getDataForEdit()
    {
        $product = $this->product;
        $result = $product->data;
        foreach ($this->toArray() as $key => $value) {
            if (!isset($result[$key])) $result[$key] = $value;
        }
        return $result;
    }

    public function getTotalAmountAttribute()
    {
        if ($this->allocated_price) return $this->qty * $this->allocated_price;
        return $this->qty * $this->price;
    }

    public static function getReportSummarySale ($request, $permissions = [])
    {
        $query = ProductExportRequestDetail::query()->with(['product.stocks', 'parent'])
            ->select(['id', 'parent_id', 'product_id', 'product_name', 'code', 'created_at',
            DB::raw('SUM(exported_qty * unit_coefficient) as sum_exported_qty'),
            DB::raw('SUM(returned_qty * unit_coefficient) as sum_returned_qty'),
            DB::raw('SUM((exported_qty - returned_qty) * unit_coefficient) as sum_real_qty'),
            DB::raw('SUM(allocated_price * (exported_qty - returned_qty) * unit_coefficient) as sum_allocated_price'),
            DB::raw('SUM(net_price * (exported_qty - returned_qty)) as sum_net_price'),
            DB::raw('SUM(export_price * (exported_qty - returned_qty) * unit_coefficient) as sum_export_price')
        ])->whereHas('parent', function ($sql) {
            $sql->whereIn('type', [
                ProductExportRequest::XUAT_HANG_THUONG,
                ProductExportRequest::XUAT_HANG_KM,
                ProductExportRequest::XUAT_BAN_DICH_VU,
                ProductExportRequest::XUAT_BAN_DU_AN,
            ])->whereIn('status', [5, 12, 13]);
        })
        ->where('exported_qty', '>', 0)
        ->groupBy('product_id');

        $user = auth()->user();

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->whereHas('parent', function ($sql) use ($user) {
                $sql->where('company_id', $user->info->company_id);
            });
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query->whereHas('parent', function ($sql) use ($user) {
                $sql->where('department_id', $user->info->department_id);
            });
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->whereHas('parent', function ($sql) use ($user) {
                $sql->where('part_id', $user->info->part_id);
            });
        } else {
            $query->whereHas('parent', function ($sql) use ($user) {
                $sql->where('created_by', $user->id);
            });
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            $query->whereHas('parent', function ($sql) use ($user, $request) {
                if ($request->company_id) {
                    $sql->where('company_id', $request->company_id);
                }
                if ($request->department_id) {
                    $sql->where('department_id', $request->department_id);
                }
                if ($request->part_id) {
                    $sql->where('part_id', $request->part_id);
                }
            });
        }

        if ($request->employee_id) {
            $query->whereHas('parent', function ($sql) use ($request) {
                $sql->where('created_by', $request->employee_id);
            });
        }


        if ($request->date_from) {
            $data_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where('created_at', '>', $data_from);
        }

        if ($request->date_to) {
            $data_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where('created_at', '<', $data_to);
        }

        if ($request->product_name) {
            $query->where('product_name', 'like', "%$request->product_name%");
        }

        if ($request->product_code) {
            $query->where('code', 'like', "%$request->product_code%");
        }

        if ($request->brand_id) {
            $query->whereHas('product', function ($sql) use ($request) {
                $sql->where('brand_id', $request->brand_id);
            });
        }

        if ($request->manufacture_id) {
            $query->whereHas('product', function ($sql) use ($request) {
                $sql->where('manufacture_id', $request->manufacture_id);
            });
        }

        if ($request->group_id) {
            $query->whereHas('product', function ($sql) use ($request) {
                $sql->where('group_id', $request->group_id);
            });
        }

        if ($request->warehouses) {
           $query->whereHas('product', function ($sql) use ($request) {
               $sql->whereHas('stocks', function ($sql) use ($request) {
                   $sql->whereIn('warehouse_id', $request->warehouses);
               });
           });
        }

        if ($request->customer_id) {
            $query->whereHas('parent', function ($sql) use ($request) {
                $sql->where('customer_id', $request->customer_id);
            });
        }

        return $query->get();

    }

    public static function getProductExportRequestDetails ($request, $permissions = [])
    {
        $query = ProductExportRequestDetail::query()
            ->with(['product', 'parent', 'parent.customer', 'parent.contract', 'parent.service_contract'])
            ->whereHas('parent', function ($sql) {
                $sql->whereIn('type', [
                    ProductExportRequest::XUAT_BAN_HD_HANG,
                    ProductExportRequest::XUAT_BD_SC,
                    ProductExportRequest::XUAT_KM_HD_HANG,
                ])->whereIn('status', [5,12,13]);
            })
            ->where('exported_qty', '>', 0);
        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        $user = auth()->user();

        if (isset($permissions['is_all_company']) && $permissions['is_all_company']) {
        } else if (isset($permissions['is_company']) && $permissions['is_company']) {
            $query->whereHas('parent', function ($sql) use ($user) {
                $sql->where('company_id', $user->info->company_id);
            });
        } else if (isset($permissions['is_department']) && $permissions['is_department']) {
            $query->whereHas('parent', function ($sql) use ($user) {
                $sql->where('department_id', $user->info->department_id);
            });
        } else if (isset($permissions['is_part']) && $permissions['is_part']) {
            $query->whereHas('parent', function ($sql) use ($user) {
                $sql->where('part_id', $user->info->part_id);
            });
        } else {
            $query->whereHas('parent', function ($sql) use ($user) {
                $sql->where('created_by', $user->id);
            });
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            $query->whereHas('parent', function ($sql) use ($user, $request) {
                if ($request->company_id) {
                    $sql->where('company_id', $request->company_id);
                }
                if ($request->department_id) {
                    $sql->where('department_id', $request->department_id);
                }
                if ($request->part_id) {
                    $sql->where('part_id', $request->part_id);
                }
            });
        }

        if ($request->employee_id) {
            $query->whereHas('parent', function ($sql) use ($request) {
                $sql->where('created_by', $request->employee_id);
            });
        }

        if ($request->date_from) {
            $data_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where('created_at', '>', $data_from);
        }

        if ($request->date_to) {
            $data_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where('created_at', '<', $data_to);
        }

        if ($request->warehouses) {
           $query->whereHas('product', function ($sql) use ($request) {
               $sql->whereHas('stocks', function ($sql) use ($request) {
                   $sql->whereIn('warehouse_id', $request->warehouses);
               });
           });
        }

        if ($request->customer_id) {
            $query->whereHas('parent', function ($sql) use ($request) {
                $sql->where('customer_id', $request->customer_id);
            });
        }


        return $query->get();

    }
}
