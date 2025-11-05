<?php

namespace App\Model\Warehouse;
use App\BaseModel;
use Auth;
use App\Product;
use DB;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class TransferProductAllocation extends BaseModel
{
    public function product_import() {
        return $this->belongsTo('App\Model\Warehouse\ProductImport', 'product_import_id', 'id');
    }

    public function details() {
        return $this->hasMany('App\Model\Warehouse\TransferProductAllocationDetail', 'parent_id', 'id');
    }

    public function product_export_request() {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'product_export_request_id', 'id');
    }

    public function getLinkAttribute()
    {
        return '<a href="'.route('transferProductAllocation.show', $this->id).'" target="_blank">'.$this->code.'</a>';
    }

    public static function getData($id) {
        $object = self::where('id', $id)
            ->with([
                'details',
                'product_import' => function($q) {
                    $q->select(['id', 'code', 'warehouse_import_id', 'product_import_request_id'])
                        ->with([
                            'warehouse_import' => function($q1) {
                                $q1->select(['id', 'warehouse_import_request_id'])
                                    ->with(['products']);
                            }
                        ]);
                },
                'employee_create' => withInfo(),
            ])
            ->firstOrFail();


        $product_import_request = ProductImportRequest::findOrFail($object->product_import->product_import_request_id);
        $product_export_request = ProductExportRequest::findOrFail($product_import_request->product_export_request_id);
        $transfer_requests = ProductTransferRequest::where('product_export_request_id', $product_export_request->id)->pluck('id')->toArray();
        $requests = ProductTransferRequestProduct::whereIn('parent_id', $transfer_requests)
            ->select(['id', 'product_id', 'qty', 'allocated_qty', 'parent_id', 'unit_id'])
            ->with([
                'product_transfer_request' => function($q) {
                    $q->select(['id', 'code', 'created_by'])
                        ->with([
                            'employee_create' => withInfo()
                        ]);
                },
                'customers'
            ])
            ->get();
        $result = $object->toArray();
        $result['requests'] = $requests;
        $result['product_export_request'] = $product_export_request;
        $result['products'] = $result['product_import']['warehouse_import']['products'];
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'product_import' => function($q) {
                $q->select(['id', 'code']);
            },
            'product_export_request' => function($q) {
                $q->select(['id', 'code']);
            },
        ]);

        // if ($request->type == 'index') {
        //     $result = $result->where('created_by', Auth::user()->id);
        // }
        $result = $result->where('created_by', Auth::user()->id);

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "PPBHĐC-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        return Auth::user()->id == $this->created_by || (Auth::user()->can('Kế toán kho') && $this->status != 3);
    }

    public function canEdit() {
        return Auth::user()->id == $this->created_by && $this->status == 3;
    }

    public function validateDetails($products) {
        $requests = ProductTransferRequest::where('product_export_request_id', $this->product_export_request_id)
            ->pluck('id')
            ->toArray();
        foreach($products as $p) {
            $qty = 0;
            foreach($p['requests'] as $req) {
                $request = ProductTransferRequest::where('product_export_request_id', $this->product_export_request_id)
                    ->where('id', $req['request_id'])
                    ->where('created_by', $req['employee_id'])
                    ->firstOrFail();
                $product = ProductTransferRequestProduct::where('parent_id', $request->id)
                    ->where('product_id', $p['product_id'])
                    ->where('unit_id', $p['unit_id'])
                    ->firstOrFail();
                foreach($req['customers'] as $c) {
                    $detail = ProductTransferRequestProductDetail::where('parent_id', $product->id)
                        ->where('customer_id', $c['customer_id'])
                        ->where('id', $c['detail_id'])
                        ->firstOrFail();
                    if ($c['allocate_qty'] > $detail->qty - $detail->allocated_qty) return false;
                    $qty += $c['allocate_qty'];
                }
            }
            $group = ProductTransferRequestProduct::whereIn('parent_id', $requests)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->select(['product_id', DB::raw('SUM(qty) as qty'), DB::raw('SUM(allocated_qty) as allocated_qty')])
                ->groupBy(['product_id', 'unit_id'])
                ->firstOrFail();
            $max = $group->qty - $group->allocated_qty;
            $import = WarehouseImportLot::where('parent_id', $this->product_import->warehouse_import_id)
                ->where('product_id', $p['product_id'])
                ->where('unit_id', $p['unit_id'])
                ->first();
            if ($qty > $max || $qty > $import->qty || ($qty < $max && $qty < $import->qty)) return false;
        }
        return true;
    }

    public function syncDetails($products) {
        TransferProductAllocationDetail::where('parent_id', $this->id)->delete();
        foreach($products as $p) {
            foreach($p['requests'] as $req) {
                foreach($req['customers'] as $c) {
                    if ($c['allocate_qty'] == 0) continue;
                    $detail = new TransferProductAllocationDetail();
                    $detail->parent_id = $this->id;
                    $detail->product_id = $p['product_id'];
                    $detail->employee_id = $req['employee_id'];
                    $detail->allocate_qty = $c['allocate_qty'];
                    $detail->expire_date = $c['expire_date'];
                    $detail->customer_id = $c['customer_id'];
                    $detail->detail_id = $c['detail_id'];
                    $detail->request_id = $req['request_id'];
                    $detail->save();
                }
            }
        }
    }

    public function approve() {
        $change = [];
        foreach($this->details as $d) {
            if ($d->allocate_qty <= 0) continue;
            array_push($change, $d->request_id);
            $request = ProductTransferRequest::findOrFail($d->request_id);
            $detail = ProductTransferRequestProductDetail::where('id', $d->detail_id)
                ->firstOrFail();
            $product = ProductTransferRequestProduct::where('id', $detail->parent_id)
                ->where('product_id', $d->product_id)
                ->firstOrFail();
            $detail->allocated_qty += $d->allocate_qty;
            $detail->save();

            $product->allocated_qty += $d->allocate_qty;
            $product->save();

            $lot = WarehouseImportLot::where('parent_id', $this->product_import->warehouse_import_id)
                ->where('product_id', $d['product_id'])
                ->where('unit_id', $product->unit_id)
                ->first();
            $prepick_qty = $d->allocate_qty * $lot->unit_coefficient;
            $d->prepick_qty = $prepick_qty;
            $d->save();
//            $stock = Stock::where('warehouse_id', $this->product_import->warehouse_id)
//                ->where('product_id', $d['product_id'])
//                ->first();
//            $stock->prepick_qty += $prepick_qty;
//            $stock->save();

            $prepick_detail = PrepickDetail::where('product_id', $d->product_id)
                ->where('employee_id', $d->employee_id)
                ->where('customer_id', $d->customer_id)
                ->where('expire_date', $d->expire_date)
                ->first();
            if (!$prepick_detail) {
                $prepick_detail = new PrepickDetail();
                $prepick_detail->product_id = $d->product_id;
                $prepick_detail->employee_id = $d->employee_id;
                $prepick_detail->customer_id = $d->customer_id;
                $prepick_detail->expire_date = $d->expire_date;
                $prepick_detail->qty = 0;
            }
            $prepick_log = new PrepickLog();
            $prepick_log->objectable_id = $d->id;
            $prepick_log->objectable_type = get_class($d);
            $prepick_log->qty_before = $prepick_detail->qty;
            $prepick_log->change = $prepick_qty;

            $prepick_detail->qty += $prepick_qty;
            $prepick_detail->save();

            $prepick_log->prepick_detail_id = $prepick_detail->id;
            $prepick_log->qty_after = $prepick_detail->qty;
            $prepick_log->save();
        }

        foreach ($this->product_export_request->product_transfer_requests as $r) {
            $r->status = 12;
            $r->save();
        }

        foreach(array_unique($change) as $id) {
            $request = ProductTransferRequest::findOrFail($id);
            $notification = new Notification();
            $notification->url = route("productTransferRequest.show", $id, false);
            $notification->content = Auth::user()->fullname." vừa phân bổ hàng cho yêu cầu chuyển hàng: <b>".$request->code."</b>";
            $notification->status = 0;
            $notification->receiver_id = $request->created_by;
            $notification->created_by = Auth::user()->id;
            $notification->save();

            Redis::publish("user_notification_".$request->created_by, messageFromNotification($notification));
        }
    }

}
