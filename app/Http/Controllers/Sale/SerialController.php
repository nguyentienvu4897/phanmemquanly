<?php

namespace App\Http\Controllers\Sale;

use App\Http\Controllers\Controller;
use App\Model\Sale\Customer;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Http\Request;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\Serial;
use App\Model\Customers\WarrantyRepairHandleRequestProduct;
use App\Model\Customers\WarrantyRepairRequestProduct;
use App\Model\Customers\WrAssignTaskExtendProduct;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrImportResultProduct;
use App\Model\Customers\WrServiceContractExtendProduct;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceQuotationExtendProduct;
use App\Model\Customers\WrServiceQuotationProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use League\Flysystem\Exception;
use Yajra\DataTables\DataTables;
use Validator;
use Response;


class SerialController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.serials';

    public function index(Request $request)
    {
        $type = $request->get('type', 'index');
        return view($this->view . '.index', compact('type'));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $serials = Serial::searchByFilter($request);

        return DataTables::of($serials)
            ->editColumn('customer', function ($serial) {
                return $serial->customer_code .' - '.$serial->customer_name;
            })
            ->editColumn('updated_by', function ($serial) {
                return $serial->employee_update->info->fullname;
            })
            ->editColumn('updated_at', function ($serial) {
                return $serial->updated_at->format('d/m/Y');
            })
            ->editColumn('status', function ($serial) {
                if ($serial->status == Serial::STATUS_DANG_SU_DUNG) {
                    return '<span class="bg-success status-span">Đang sử dụng</span>';
                }
                return '<span class="bg-danger status-span">Ngưng sử dụng</span>';
            })
            ->rawColumns(['status'])
            ->addIndexColumn()
            ->make(true);
    }

    public function addSerial(Request $request) {
      DB::beginTransaction();
      try{
          $json = new \stdClass();

          $validate = Validator::make(
              $request->all(),
              [
                  'serial' => 'required|unique:serials,serial',
                  'serialArrsTmp' => 'nullable|array',
                  'serialArrsTmp.*.name' => 'required|unique:serials,serial',
              ]
          );

          if ($validate->fails()) {
              $json->success = false;
              $json->errors = $validate->errors();
              $json->message = "Thao tác thất bại!";
              return Response::json($json);
          }

          $types = [
              'external_old' => 'tp',
              'external_equipment' => 'ncck',
              'borrow' => 'tp',
              'product_export' => 'tp',
          ];

          $productRequest = $request->product;
          $productRequest['type'] = $types[$productRequest['type']];

          if($request->serialArrsTmp) {
              $arraySerials = array_column($request->serialArrsTmp, 'name');
              array_push($arraySerials, $request->serial);
          } else {
              $arraySerials = [$request->serial];
          }

          $totalSerials = count($arraySerials);

          if(@$productRequest['serials']) {
              $totalSerials += count($productRequest['serials']);
          }

          if($productRequest['exported_qty'] < $totalSerials) {
              $json->success = false;
              $json->errors = $validate->errors();
              $json->message = "Số lượng serial không được vượt quá số lượng của thiết bị";
              return Response::json($json);
          }

          foreach ($arraySerials as $item) {
              $productRequest['serial'] = $item;
              Serial::insertSerial($productRequest, $productRequest['customer_id'], false);
          }

          DB::commit();
          return $this->responseSuccess([], 'Thao tác tành công');
      } catch (\Exception $exception) {
          DB::rollBack();

          return $this->responseErrors($exception->getMessage());
      }
    }

    public function addSerialToInvoiceable(Request $request) {
      DB::beginTransaction();
       try{
           $json = new \stdClass();

           $rule = [
               'invoiceable' => 'required',
               'serialsInvoice' => 'nullable|array',
               'serialsInvoice.*.serial' => ['nullable', function ($attribute, $value, $fail) use ($request) {
                   $invoiceable = $request->invoiceable;
                   $existsSerial = Serial::query()->where([
                       'customer_id' => $invoiceable['customer_id'],
                       'product_id' => $invoiceable['product_id'],
                       'invoiceable_id' => $invoiceable['invoice_id'],
                       'serial' => $value
                   ]);

                   if($invoiceable['type'] == 'product_export') {
                       $existsSerial = $existsSerial->where('invoiceable_type', ProductExportRequest::class);
                   } else {
                       $existsSerial = $existsSerial->where('invoiceable_type', BorrowSellRequest::class);
                   }

                   if(! $existsSerial->exists()) {
                       if(Serial::query()->where('serial', $value)->exists()) return $fail('Hệ thống đã tồn tại serial này');
                   }

               }],
           ];

           if ($request->serialsInvoice) {
               foreach ($request->serialsInvoice as $key => $serialRq) {
                   $serialsName = array_column($request->serialsInvoice, 'serial');
                   if (@$serialRq['serial']) {
                       $filter = array_filter($serialsName, function ($item) use ($serialRq) {
                           return $item == $serialRq['serial'];
                       });

                       if (count($filter) > 1) {
                           $rule['serialsInvoice.' . $key . '.serial'] = [function ($attribute, $value, $fail) {
                               return $fail('Tên serial không được trùng nhau');
                           }];
                       }
                   }
               }
           }

           $validate = Validator::make(
               $request->all(),
               $rule
           );

           if ($validate->fails()) {
               $json->success = false;
               $json->errors = $validate->errors();
               $json->message = "Thao tác thất bại!";
               return Response::json($json);
           }

           $invoiceable = $request->invoiceable;


           $serialinvoiceRequest = array_filter(@$request->serialsInvoice ?? [], function ($p) {
               return $p['serial'];
           });

           foreach ($serialinvoiceRequest as $serialinvoice) {
               if(@$serialinvoice['id']) {
                   continue;
               }

               $customer = Customer::query()->find($invoiceable['customer_id']);

               $serial = new Serial();
               $serial->serial = $serialinvoice['serial'];
               $serial->product_id = $invoiceable['product_id'];
               $serial->product_name = $invoiceable['product_name'];
               $serial->product_type = 'tp';
               $serial->customer_id = $invoiceable['customer_id'];
               $serial->customer_name = $invoiceable['customer_name'];
               $serial->customer_code = $customer->code;
               $serial->status = Serial::STATUS_DANG_SU_DUNG;

               // insert thêm phiếu xuất hàng (hoặc xuất mượn) nếu hàng hóa từ các phiếu xuất
               $serial->invoiceable_id = $invoiceable['invoice_id'];
               $serial->invoiceable_type = $invoiceable['type'] == 'product_export' ? ProductExportRequest::class : BorrowSellRequest::class;

               $serial->save();
           }

           DB::commit();
           return $this->responseSuccess([], 'Thao tác tành công');
       } catch (\Exception $exception) {
           Log::info($exception);
           DB::rollBack();
           return $this->responseErrors($exception->getMessage());
       }
    }

    public function checkExistSerial(Request $request) {
        $exist_wr_request_products = WarrantyRepairRequestProduct::where('serial_id', $request->serial_id)->exists();
        $exist_wr_handle_request_products = WarrantyRepairHandleRequestProduct::where('serial_id', $request->serial_id)->exists();
        $exist_wr_service_quotation_products = WrServiceQuotationProduct::where('serial_id', $request->serial_id)->exists();
        $exist_wr_service_quotation_extend_products = WrServiceQuotationExtendProduct::where('serial_id', $request->serial_id)->exists();
        $exist_wr_service_contract_extend_products = WrServiceContractExtendProduct::where('serial_id', $request->serial_id)->exists();
        $exist_wr_service_contract_products = WrServiceContractProduct::where('serial_id', $request->serial_id)->exists();
        $exist_wr_assign_task_products = WrAssignTaskProduct::where('serial_id', $request->serial_id)->exists();
        $exist_wr_assign_task_extend_products = WrAssignTaskExtendProduct::where('serial_id', $request->serial_id)->exists();
        $exist_wr_import_result_products = WrImportResultProduct::where('serial_id', $request->serial_id)->exists();

        $json = new \stdClass();

        if ($exist_wr_request_products || $exist_wr_handle_request_products || $exist_wr_service_quotation_products || $exist_wr_service_quotation_extend_products || $exist_wr_service_contract_extend_products || $exist_wr_service_contract_products || $exist_wr_assign_task_products || $exist_wr_assign_task_extend_products || $exist_wr_import_result_products) {
            $json->success = false;
            $json->message = "Serial này đã tồn tại trong luồng, không thể tiếp tục thao tác";
            return Response::json($json);
        }

        $json->success = true;
        $json->message = "Serial này chưa tồn tại trong luồng, có thể xóa serial";
        return Response::json($json);
    }

    public function checkExistSerialClone($serialId) {
        $exist_wr_request_products = WarrantyRepairRequestProduct::where('serial_id', $serialId)->exists();
        $exist_wr_handle_request_products = WarrantyRepairHandleRequestProduct::where('serial_id', $serialId)->exists();
        $exist_wr_service_quotation_products = WrServiceQuotationProduct::where('serial_id', $serialId)->exists();
        $exist_wr_service_quotation_extend_products = WrServiceQuotationExtendProduct::where('serial_id', $serialId)->exists();
        $exist_wr_service_contract_extend_products = WrServiceContractExtendProduct::where('serial_id', $serialId)->exists();
        $exist_wr_service_contract_products = WrServiceContractProduct::where('serial_id', $serialId)->exists();
        $exist_wr_assign_task_products = WrAssignTaskProduct::where('serial_id', $serialId)->exists();
        $exist_wr_assign_task_extend_products = WrAssignTaskExtendProduct::where('serial_id', $serialId)->exists();
        $exist_wr_import_result_products = WrImportResultProduct::where('serial_id', $serialId)->exists();

        if ($exist_wr_request_products || $exist_wr_handle_request_products || $exist_wr_service_quotation_products || $exist_wr_service_quotation_extend_products || $exist_wr_service_contract_extend_products || $exist_wr_service_contract_products || $exist_wr_assign_task_products || $exist_wr_assign_task_extend_products || $exist_wr_import_result_products) {
            return true;
        }

        return false;
    }

    public function update(Request $request) {
        $this->checkExistSerial($request);
        $json = new \stdClass();
        $serial = Serial::findOrFail($request->serial_id);

        $validate = Validator::make(
            $request->all(),
            [
                'serial' => 'required|array',
                'serial.serial' => 'required|unique:serials,serial,'.$request->serial_id,
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errorsSerial = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        $serial->serial = $request->serial['serial'];
        $serial->save();

        return $this->responseSuccess([], 'Thao tác tành công');
    }

    public function change(Request $request) {
        $this->checkExistSerial($request);
        $json = new \stdClass();

        $validate = Validator::make(
            $request->all(),
            [
                'serial' => 'required|array',
                'serial.serial_change' => [
                    'required',
                    Rule::unique('serials', 'serial')->where(function ($query) {
                        return $query->where('status', Serial::STATUS_DANG_SU_DUNG);
                    }),
                ],
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errorsSerial = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        $serial = new Serial();
        $serial->serial = $request->serial['serial_change'];
        $serial->product_id = $request->serial['product_id'] ;
        $serial->product_name = $request->serial['product_name'];
        $serial->product_no_sale_name = $request->serial['product_no_sale_name'];
        $serial->product_type = $request->serial['product_type'];
        $serial->customer_id = $request->serial['customer_id'];
        $serial->customer_name = $request->serial['customer_name'];
        $serial->customer_code = $request->serial['customer_code'];
        $serial->invoiceable_id = @$request->serial['invoiceable_id'] ?? null;
        $serial->invoiceable_type = @$request->serial['invoiceable_type'] ?? null;
        $serial->status = Serial::STATUS_DANG_SU_DUNG;
        $serial->parent_id = $request->serial_id;
        $serial->save();

        $serial_old = Serial::findOrFail($request->serial_id);
        $serial_old->status = Serial::STATUS_NGUNG_SU_DUNG;
        $serial_old->save();

        return $this->responseSuccess([], 'Thao tác tành công');
    }

    public function delete(Request $request, $serial_id) {
        // dd($serial_id);
        $this->checkExistSerial($request);
        $serial = Serial::findOrFail($serial_id);
        $serial->delete();

        return $this->responseSuccess([], 'Thao tác tành công');
    }

    public function getDataSerial(Request $request) {
        // dd($serial_id);
        $serial = Serial::where('product_id', $request->product_id)->get();
        return $this->responseSuccess($serial);
    }
}
