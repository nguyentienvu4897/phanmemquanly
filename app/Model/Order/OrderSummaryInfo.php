<?php

namespace App\Model\Order;

use App\BaseModel;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Model\Sale\SupplierContact;
use Auth;
use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderSummaryInfo extends BaseModel
{
    public const EXPORT_TYPES = [
        '1' => 'Cơ bản',
        '2' => 'Nội bộ',
        '3' => 'Caltex',
        '4' => 'Jx',

    ];

    public static function searchByFilter($request)
    {
        $result = self::query()->with(['order_summary2', 'supplier'])->select('*');
        if ($request->type == 'all') {
        } else {
            $result = $result->where('created_by', auth()->id());
        }

        $result = $result->latest();

        return $result;
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function order_summary2()
    {
        return $this->belongsTo(OrderSummary2::class, 'order_summary2_id');
    }

    public function canUpFile()
    {
        return $this->created_by == auth()->id();
    }

    public static function getData($request)
    {
        $result = self::query()->with(['order_summary2'])
           ->select([
               'order_summary2_id',
               DB::raw('COUNT(order_summary2_id) as count'),
           ])
            ->groupBy('order_summary2_id');

        if ($request->type == 'all') {
        } else {
            $result = $result->where('created_by', auth()->id());
        }

        if($request->order_summary_code) {
            $result = $result->whereHas('order_summary2', function ($q) use ($request){
                $q->where('code', 'like', '%' . $request->order_summary_code . '%');
            });
        }


        if($request->supplier_ids) {
            $orderSummaryInfoIds = OrderSummaryInfo::query()->whereIn('supplier_id', $request->supplier_ids)->pluck('id')->toArray();

            $result = $result->whereIn('id', $orderSummaryInfoIds);
        }

        if($request->lang) {
            $orderSummaryInfoIds = OrderSummaryInfo::query()->where('lang', $request->lang)->pluck('id')->toArray();

            $result = $result->whereIn('id', $orderSummaryInfoIds);
        }

        if($request->export_type) {
            $orderSummaryInfoIds = OrderSummaryInfo::query()->where('export_type', $request->export_type)->pluck('id')->toArray();

            $result = $result->whereIn('id', $orderSummaryInfoIds);
        }

        if($request->employee_id) {
            $orderSummaryInfoIds = OrderSummaryInfo::query()->where('created_by', $request->employee_id)->pluck('id')->toArray();

            $result = $result->whereIn('id', $orderSummaryInfoIds);
        }

        $result = $result->get()->map(function ($item) use ($request){
            $details = OrderSummaryInfo::query()->where('order_summary2_id', $item->order_summary2_id)
                ->with(['order_summary2', 'supplier' , 'employee_create'])
                ->latest();
            $item->rowspan = $details->count() + 2;
            $item->order_summary2_id = $item->order_summary2_id ? '<a href="'.route('orderSummary2.show', $item->order_summary2_id).'" target = "_blank">'.$item->order_summary2->code.'</a>' : '';
            $details = $details->get();

            if($request->supplier_ids) {
                $details = $details->filter(function ($i) use ($request) {
                    return in_array($i->supplier_id, $request->supplier_ids);
                });

                $item->rowspan = $details->count() + 2;
            }

            if($request->lang) {
                $details = $details->filter(function ($i) use ($request) {
                    return $i->lang == $request->lang;
                });

                $item->rowspan = $details->count() + 2;
            }

            if($request->export_type) {
                $details = $details->filter(function ($i) use ($request) {
                    return $i->export_type == $request->export_type;
                });

                $item->rowspan = $details->count() + 2;
            }

            if($request->employee_id) {
                $details = $details->filter(function ($i) use ($request) {
                    return $i->created_by == $request->employee_id;
                });

                $item->rowspan = $details->count() + 2;
            }


            $item->details = $details;

            $item->details = $details->map(function ($d) {
                $str_supplier = '';
                $contact = SupplierContact::query()->find($d->contact_id);
                if( $d->supplier) {
                    $str_supplier .= $d->supplier->fullname. '<br>';

                    if($contact) {
                        $str_supplier .= '<b>Người liên hệ: </b>'.($d->supplier->type == Supplier::CA_NHAN ?
                                $d->supplier->fullname : ($contact ? $contact->fullname : $d->supplier->fullname));
                    }
                }

                $d->supplier_id = $str_supplier;

                $d->export_type = OrderSummaryInfo::EXPORT_TYPES[$d->export_type];
                $d->lang = $d->lang == 'vi' ? 'Tiếng Việt' : 'Tiếng Anh';
                $d->attachment = $d->attachment ? '<a href="' . $d->attachment . '" target="_blank">File hỏi hàng</a>' : '';
                $d->path_excel = $d->path_excel ? '<a href="' . $d->path_excel . '" target="_blank">File báo giá</a>' : '';
                $d->can_up_file = auth()->id() == $d->created_by;
                $d->created_by = $d->employee_create->fullname;
                $d->created_at_format = Carbon::parse($d->created_at)->format('d/m/Y H:i');

                return $d;
            });

            return $item;
        });

        return $result;
    }
}
