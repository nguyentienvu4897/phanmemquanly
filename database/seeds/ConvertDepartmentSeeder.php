<?php

use App\Helpers\FilterDepartmentHelper;
use App\Model\Order\InlandProductAllocation;
use App\Model\Order\OrderRequest2;
use App\Model\Order\ProductAllocation;
use App\Model\Order\ProductArrivedNotify;
use App\Model\Warehouse\InventoryImport;
use App\Model\Warehouse\PositionInventory;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Model\Warehouse\ProductTransferRequest;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Model\Warehouse\WarehouseReExport;
use App\Model\Warehouse\WarehouseReImport;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConvertDepartmentSeeder extends Seeder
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
            // luồng nhập
            $this->productImportRequests();
            $this->warehouseImportRequests();
            $this->warehouseImports();
            $this->productImports();
            $this->inventoryImports();
            $this->productAllocations();
            $this->inlandProductAllocations();
            $this->warehouseReExports();

            // luồng xuất
            $this->productExportRequests();
            $this->warehouseExportRequests();
            $this->warehouseExports();
            $this->productTransferRequests();
            $this->warehouseReImports();
            $this->productExports();
            $this->productPrepickRequests();
            $this->warehousePrepickRequests();

            // xuất ghép / tách
            $this->joinExportRequests();
            $this->splitExportRequests();

            // điều chuyển kho
            $this->warehouseTransfers();
            $this->productTransfers();

            // điểu chuyển vị trí
            $this->positionTransfers();

            // Kiểm kho
            $this->inventories();
            $this->positionInventories();

            // Vận chuyển
            $this->deliveryTrips();
            $this->otherDeliveryTrips();
            $this->employeeDeliveryPayments();
            $this->productArrivedNotifies();

            // Luồng nhập khẩu
            $this->orderRequest2();

            $this->quotations();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            dd($exception);
        }

    }

    function productImportRequests()
    {
        print "processing product_import_requests\n";
        $rows = ProductImportRequest::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done product_import_requests\n";
    }

    function warehouseImportRequests()
    {
        print "processing warehouse_import_requests\n";
        $rows = WarehouseImportRequest::all();
        foreach ($rows as $row) {
            $employee_create = null;
            if ($row->product_import_request_id) {
                $productImportRequest = $row->product_import_request;
                $employee_create = $productImportRequest->employee_create;
            } elseif ($row->split_export_request_id) {
                $splitExportRequest = $row->split_export_request;
                $employee_create = $splitExportRequest->employee_create;
            }
            if ($employee_create) {
                $row->employee_created_request_id = $employee_create->id;
                $row->company_id = $employee_create->info->company_id;
                $row->department_id = $employee_create->info->department_id;
                $row->part_id = $employee_create->info->part_id;
                $row->save();
            }
        }
        print "done warehouse_import_requests\n";
    }

    function warehouseImports()
    {
        print "processing warehouse_imports\n";
        $rows = WarehouseImport::all();
        foreach ($rows as $row) {
            if ($row->warehouse_import_request_id) {
                $warehouseImportRequest = $row->warehouse_import_request;
                if ($warehouseImportRequest) {
                    FilterDepartmentHelper::saveInfo($row, $warehouseImportRequest);
                }
            } elseif ($row->join_export_request_id) {
                $joinExportRequest = $row->join_export_request;
                if ($joinExportRequest) {
                    FilterDepartmentHelper::saveInfo($row, $joinExportRequest);
                }
            }
        }
        print "done warehouse_imports\n";
    }

    function productImports()
    {
        print "processing product_imports\n";
        $rows = ProductImport::all();
        foreach ($rows as $row) {
            $warehouseImport = $row->warehouse_import;
            if ($warehouseImport) {
                FilterDepartmentHelper::saveInfo($row, $warehouseImport);
            }
        }
        print "done product_imports\n";
    }

    function inventoryImports()
    {
        print "processing inventory_imports\n";
        $rows = InventoryImport::all();
        foreach ($rows as $row) {
            $inventory = $row->inventory;
            $employee_create = $inventory->employee_create;
            $row->employee_created_request_id = $employee_create->id;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done inventory_imports\n";
    }

    function productAllocations()
    {
        print "processing product_allocations\n";
        $rows = ProductAllocation::all();
        foreach ($rows as $row) {
            $productImport = $row->product_import;
            if ($productImport) {
                FilterDepartmentHelper::saveInfo($row, $productImport);
            }
        }
        print "done product_allocations\n";
    }

    function inlandProductAllocations()
    {
        print "processing inland_product_allocations\n";
        $rows = InlandProductAllocation::all();
        foreach ($rows as $row) {
            $productImport = $row->product_import;
            if ($productImport) {
                FilterDepartmentHelper::saveInfo($row, $productImport);
            }
        }
        print "done inland_product_allocations\n";
    }

    function productExportRequests()
    {
        print "processing product_export_requests\n";
        $rows = ProductExportRequest::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done product_export_requests\n";
    }

    function warehouseExportRequests()
    {
        print "processing warehouse_export_requests\n";
        $rows = WarehouseExportRequest::all();
        foreach ($rows as $row) {
            $employee_create = null;
            if($row->product_export_request_id) {
                $productExportRequest = $row->product_export_request;
                $employee_create = $productExportRequest->employee_create;
            } elseif ($row->join_export_request_id) {
                $joinExportRequest = $row->join_export_request;
                $employee_create = $joinExportRequest->employee_create;
            } elseif ($row->split_export_request_id) {
                $splitExportRequest = $row->split_export_request;
                $employee_create = $splitExportRequest->employee_create;
            }
            if ($employee_create) {
                $row->employee_created_request_id = $employee_create->id;
                $row->company_id = $employee_create->info->company_id;
                $row->department_id = $employee_create->info->department_id;
                $row->part_id = $employee_create->info->part_id;
                $row->save();
            }
        }
        print "done warehouse_export_requests\n";
    }

    function warehouseExports() {
        print "processing warehouse_exports\n";
        $rows = WarehouseExport::all();
        foreach ($rows as $row) {
            $warehouseExportRequest = $row->warehouse_export_request;
            if ($warehouseExportRequest)
                FilterDepartmentHelper::saveInfo($row, $warehouseExportRequest);
        }
        print "done warehouse_exports\n";
    }

    function productTransferRequests()
    {
        print "processing product_transfer_requests\n";
        $rows = ProductTransferRequest::all();
        foreach ($rows as $row) {
            $employee_create = null;
            if ($row->product_export_request_id) {
                $product_export_request = ProductExportRequest::where('id', $row->product_export_request_id)->first();
                $employee_create = $product_export_request ? $product_export_request->employee_create : null;
            } else {
                $employee_create = $row->employee_create;
            }
            if ($employee_create) {
                $row->employee_created_request_id = $employee_create->id;
                $row->company_id = $employee_create->info->company_id;
                $row->department_id = $employee_create->info->department_id;
                $row->part_id = $employee_create->info->part_id;
                $row->save();
            }
        }
        print "done product_transfer_requests\n";
    }

    function warehouseReImports()
    {
        print "processing warehouse_reimports\n";
        $rows = WarehouseReImport::all();
        foreach ($rows as $row) {
            $warehouseExport = $row->warehouse_export;
            if ($warehouseExport) {
                FilterDepartmentHelper::saveInfo($row, $warehouseExport);
            }
        }
        print "done warehouse_reimports\n";
    }

    function warehouseReExports()
    {
        print "processing warehouse_reexports\n";
        $rows = WarehouseReExport::all();
        foreach ($rows as $row) {
            $warehouseImport = $row->warehouse_import;
            if ($warehouseImport)
                FilterDepartmentHelper::saveInfo($row, $warehouseImport);
        }
        print "done warehouse_reexports\n";
    }

    function productExports()
    {
        print "processing product_exports\n";
        $rows = ProductExport::all();
        foreach ($rows as $row) {
            $warehouseExport = $row->warehouse_export;
            if ($warehouseExport) {
                FilterDepartmentHelper::saveInfo($row, $warehouseExport);
            }
        }
        print "done product_exports\n";
    }

    function productPrepickRequests()
    {
        print "processing product_prepick_requests\n";
        $rows = ProductPrepickRequest::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done product_prepick_requests\n";
    }

    function warehousePrepickRequests()
    {
        print "processing warehouse_prepick_requests\n";
        $rows = \App\Model\Warehouse\WarehousePrepickRequest::all();
        foreach ($rows as $row) {
            $productPrepickRequest = $row->product_prepick_request;
            $employee_create = $productPrepickRequest->employee_create;
            $row->employee_created_request_id = $employee_create->id;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done warehouse_prepick_requests\n";
    }

    function joinExportRequests()
    {
        print "processing join_export_requests\n";
        $rows = \App\Model\Warehouse\JoinExportRequest::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done join_export_requests\n";
    }

    function splitExportRequests()
    {
        print "processing split_export_requests\n";
        $rows = \App\Model\Warehouse\SplitExportRequest::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done split_export_requests\n";
    }

    function warehouseTransfers()
    {
        print "processing warehouse_transfers\n";
        $rows = \App\Model\Warehouse\WarehouseTransfer::all();
        foreach ($rows as $row) {
            $warehouseExportRequest = $row->warehouse_export_request;
            if ($warehouseExportRequest)
                FilterDepartmentHelper::saveInfo($row, $warehouseExportRequest);
        }
        print "done warehouse_transfers\n";
    }

    function productTransfers()
    {
        print "processing product_transfers\n";
        $rows = \App\Model\Warehouse\ProductTransfer::all();
        foreach ($rows as $row) {
            if ($row->warehouse_transfer_id) {
                $warehouseTransfer = $row->warehouse_transfer;
                FilterDepartmentHelper::saveInfo($row, $warehouseTransfer);
            } elseif ($row->product_export_request_id) {
                $productExportRequest = $row->product_export_request;
                $employee_create = $productExportRequest->employee_create;
                $row->employee_created_request_id = $employee_create->id;
                $row->company_id = $employee_create->info->company_id;
                $row->department_id = $employee_create->info->department_id;
                $row->part_id = $employee_create->info->part_id;
                $row->save();
            }
        }
        print "done product_transfers\n";
    }

    function positionTransfers()
    {
        print "processing position_transfers\n";
        $rows = \App\Model\Warehouse\PositionTransfer::all();
        foreach ($rows as $row) {
            if ($row->inventory_id) {
                $inventory = $row->inventory;
                $employee_create = $inventory->employee_create;
            } else {
                $employee_create = $row->employee_create;
            }

            $row->employee_created_request_id = $employee_create->id;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done position_transfers\n";
    }

    function inventories()
    {
        print "processing inventories\n";
        $rows = \App\Model\Warehouse\Inventory::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done inventories\n";
    }


    function positionInventories()
    {
        print "processing position_inventories\n";
        $rows = PositionInventory::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done position_inventories\n";
    }

    function deliveryTrips()
    {
        print "processing delivery_trips\n";
        $rows = \App\Model\Warehouse\DeliveryTrip::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done delivery_trips\n";
    }

    function otherDeliveryTrips()
    {
        print "processing other_delivery_trips\n";
        $rows = \App\Model\Common\OtherDeliveryTrip::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done other_delivery_trips\n";
    }

    function employeeDeliveryPayments()
    {
        print "processing employee_delivery_payments\n";
        $rows = \App\Model\Warehouse\EmployeeDeliveryPayment::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done employee_delivery_payments\n";
    }

    function productArrivedNotifies()
    {
        print "processing product_arrived_notifies\n";
        $rows = ProductArrivedNotify::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done product_arrived_notifies\n";
    }

    function orderRequest2()
    {
        print "processing order_request2\n";
        $rows = OrderRequest2::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done order_request2\n";
    }

    function quotations()
    {
        print "processing quotations\n";
        $rows = \App\Quotation::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }

        $rows = \App\Model\Sale\ServiceQuotation::all();
        foreach ($rows as $row) {
            $employee_create = $row->employee_create;
            $row->company_id = $employee_create->info->company_id;
            $row->department_id = $employee_create->info->department_id;
            $row->part_id = $employee_create->info->part_id;
            $row->save();
        }
        print "done quotations\n";
    }
}
