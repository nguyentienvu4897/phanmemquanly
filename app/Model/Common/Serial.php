<?php
namespace App\Model\Common;
use App\BaseModel;
use App\Model\Sale\Customer;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Http\Request;

class Serial extends BaseModel
{
    const TP = 1;
    const NCCK = 2;
    const TPC = 3;

    const STATUS_DANG_SU_DUNG = 1;
    const STATUS_NGUNG_SU_DUNG = 2;

    public function attachment()
    {
        return $this->morphOne(File::class, 'fileable');
    }

    public static function getSerialForProductOfCustomer($product_id, $product_name, $type, $product_no_sale_name, $customer_id, $supplier_id, $is_used = true, $invoice = null, $getAllSerial = false) {
        // nếu thiết bị là ncck, không có product_id, query theo product_no_sale_name + customer_id + supplier_id
        if($type == 'ncck') {
            $q = self::query()->with('invoiceable')->where([
                    'product_no_sale_name' => $product_no_sale_name,
                    'customer_id' => $customer_id,
                    'product_id' => $product_id,
                    'product_name' => $product_name,
                    'product_type' => $type,
                    ]);

            if($is_used) {
                $q->where('status', self::STATUS_DANG_SU_DUNG);
            }

            return  $q->get();

        } elseif ($type == 'tp' || $type == 'tpc') {
            $q = self::query()
                ->where(['product_id' => $product_id, 'product_name' => $product_name, 'customer_id' => $customer_id])
                ->where(function($q) {
                    $q->where('product_type', 'tp')->orWhere('product_type', 'tpc');
                });

            if($invoice) {
                if($invoice['type'] == 'product_export') {
                    $q->where(['invoiceable_id' => $invoice['invoice_id'], 'invoiceable_type' => ProductExportRequest::class]);
                }  elseif ($invoice['type'] == 'borrow') {
                    $q->where(['invoiceable_id' => $invoice['invoice_id'], 'invoiceable_type' => BorrowSellRequest::class]);
                }
            } else {
                if(! $getAllSerial) {
                    $q->whereNull('invoiceable_id');
                }
            }

            if($is_used) {
                $q->where('status', self::STATUS_DANG_SU_DUNG);
            }

            return $q->get();
        }
    }

    public static function insertSerial($product, $customer_id, $return_result = true) {
        $customer = Customer::query()->find($customer_id);
        $product_name = $product['product_name'];
        $serial_exist = self::where('serial', $product['serial'])->where('status', self::STATUS_DANG_SU_DUNG)->exists();

        if (!$serial_exist) {
            $serial = new self();
            $serial->serial = $product['serial'];
            $serial->product_id = $product['product_id'] ;
            $serial->product_name = $product_name;
            $serial->product_no_sale_name = @$product['product_no_sale_name'] ?? null;
            $serial->product_type = $product['type'];
            $serial->customer_id = $customer->id;
            $serial->customer_name = $customer->fullname;
            $serial->customer_code = $customer->code;
            $serial->status = self::STATUS_DANG_SU_DUNG;

            // insert thêm phiếu xuất hàng (hoặc xuất mượn) nếu hàng hóa từ các phiếu xuất
            $serial->invoiceable_id = @$product['invoiceable_id'] ?? null;
            $serial->invoiceable_type = @$product['invoiceable_type'] ?? null;

            $serial->save();
        } else {
            $serial = self::where('serial', $product['serial'])->where('status', self::STATUS_DANG_SU_DUNG)->first();
        }
        if ($return_result) {
            return $serial;
        }
    }

    public static function checkInsertSerial($product,$customer_id) {
        if($product['product_no_sale_name']) {

        }
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'employee_update'
        ]);

        if (!empty($request->serial)) {
            $result = $result->where('serial', 'like', '%'.$request->serial.'%');
        }

        if (!empty($request->product_name)) {
            $result = $result->where('product_name', 'like', '%'.$request->product_name.'%');
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (!empty($request->customer)) {
            $result = $result->where('customer_id', $request->customer);
        }

        if ($request->status === '0' || !empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'km'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function invoiceable()
    {
        return $this->morphTo();
    }


}
