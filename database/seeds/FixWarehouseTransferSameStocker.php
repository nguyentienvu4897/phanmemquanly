<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\WarehouseTransfer;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseReImport;
use App\Model\Warehouse\WarehouseReImportLot;
use App\Model\Warehouse\WarehouseReImportLotDetail;
use App\Model\Warehouse\WarehouseExportRequest;

class FixWarehouseTransferSameStocker extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            $change = [];
            $export_requests = WarehouseExportRequest::where('status', 6)->where('type', WarehouseExportRequest::XUAT_DIEU_CHUYEN_CUNG_THU_KHO)->get();
            foreach($export_requests as $req) {
                $transfer = WarehouseTransfer::where('warehouse_export_request_id', $req->id)->first();
                if ($transfer) continue;
                $export = WarehouseExport::where('warehouse_export_request_id', $req->id)->first();

                $reimport = new WarehouseReImport();
                $reimport->code = randomString(20);
                $reimport->type = $export->type;
                $reimport->warehouse_export_id = $export->id;
                $reimport->note = 'Sửa điều chuyển cùng thủ kho chạy sai luồng';
                $reimport->status = 1;
                $reimport->created_by = config('admin');

                $reimport->save();

                $reimport->generateCode();

                foreach ($export->products as $lot) {
                    $l = new WarehouseReImportLot();
                    $l->product_id = $lot->product_id;
                    $l->product_name = $lot->product_name;
                    $l->model_id = $lot->model_id;
                    $l->model_name = $lot->model_name;
                    $l->unit_id = $lot->unit_id;
                    $l->unit_name = $lot->unit_name;
                    $l->brand_id = $lot->brand_id;
                    $l->brand_name = $lot->brand_name;
                    $l->code = $lot->code;
                    $l->detail_type = $lot->detail_type;
                    $l->qty = $lot->qty;
                    $l->unit_coefficient = $lot->unit_coefficient;
                    $l->import_qty = $lot->export_qty;
                    $l->parent_id = $reimport->id;
                    $l->warehouse_export_lot_id = $lot->id;
                    $l->save();

                    foreach($lot->details as $d) {
                        $detail = new WarehouseReImportLotDetail();
                        $detail->product_id = $lot->product_id;
                        $detail->product_name = $lot->product_name;
                        $detail->unit_name = $lot->unit_name;
                        $detail->qty = $d->qty;
                        $detail->position_id = $d->position_id;
                        $detail->import_lot_id = $d->import_lot_id;
                        $detail->position_code = $d->position_code;
                        $detail->parent_id = $l->id;
                        $detail->warehouse_export_lot_detail_id = $d->id;
                        $detail->save();
                    }
                }

                $reimport->updateWarehouse();

                $export->status = 4;
                $export->save();

                $export->warehouse_export_request->status = 5;
                $export->warehouse_export_request->save();

                array_push($change, $export->id);
            }
            // dd($change);
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
