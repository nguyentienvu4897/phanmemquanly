<?php

namespace App\Http\Controllers\Warehouse;

use App\Employee;
use App\ExcelExports\ArrangeGoodByDetailEmployeeExport;
use App\ExcelExports\ArrangeGoodByEmployeeExport;
use App\ExcelExports\ArrangeGoodBySupplierExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Common\ArrangeDeliveryRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Company;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\ArrangeGood;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportExportArrangeDelivery;
use App\Model\Warehouse\ProductImportExportArrangeDeliveryExecutor;
use App\Model\Warehouse\WarehouseImportExportArrangeDelivery;
use App\Services\ArrangeGood\PrintArrangeGoodService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ArrangeGoodController extends Controller
{
    use ResponseTrait;

    protected $view = 'common.delivery_arrange';

    public function index()
    {
        $canCreate = auth()->user()->can('Quản lý bốc xếp');
        return view($this->view . '.index', compact('canCreate'));
    }

    public function store(ArrangeDeliveryRequest $request)
    {
        $store_data = $request->only([
            'type_name',
            'price',
            'company_price'
        ]);
        if (isset($request->id)) {
            $object = ArrangeGood::findOrFail($request->id);
        } else {
            $object = new ArrangeGood();
        }
        $object->fill($store_data);
        $object->weight = 1;
        $object->status = ArrangeGood::HOAT_DONG;
        $object->company_id = auth()->user()->info->company_id;
        $object->save();

        return $this->responseSuccess($object);
    }

    public function searchData(Request $request)
    {
        $objects = ArrangeGood::searchByFilter($request);
        return DataTables::of($objects)
            ->editColumn('company', function ($object) {
                $company = Company::where('id', $object->company_id)->first('name');
                return $company->name;
            })
            ->editColumn('price', function ($object) {
                return $object->price ? number_format($object->price) : '';
            })
            ->editColumn('company_price', function ($object) {
                return $object->company_price ? number_format($object->company_price) : '';
            })
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('updated_by', function ($object) {
                return $object->employee_update->fullname;
            })
            ->editColumn('updated_at', function ($object) {
                return $object->updated_at ? $object->updated_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ArrangeGood::STATUSES);
            })
            ->addColumn('action', function ($object) {
                if (auth()->user()->can('Quản lý bốc xếp')) {
                    return '<a href="javascript:void(0);" title="Sửa" class="btn btn-mini btn-primary edit-item"><i class="fa fa-pencil"></i></a> ' .
                        '<a href="' . route('arrangeGood.delete',
                            $object->id) . '" title="Xóa" class="btn btn-mini btn-danger delete"><i class="fa fa-remove" ></i></a>';
                }
            })
            ->rawColumns(['status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        $object = ArrangeGood::findOrFail($id);

        return $this->responseSuccess($object);
    }

    public function delete($id)
    {
        $object = ArrangeGood::findOrFail($id);
        $warehouse_arrange_deliveries = WarehouseImportExportArrangeDelivery::where('arrange_type', $object->id)->exists();
        $product_arrange_deliveries = ProductImportExportArrangeDelivery::where('arrange_type', $object->id)->exists();
        if ($warehouse_arrange_deliveries || $product_arrange_deliveries) {
            $object->status = 0;
            $object->save();
            $message = array(
                "message" => "Loại bốc xếp đã phát sinh, không thể xóa!",
                "alert-type" => "warning"
            );
        } else {
            $object->delete();
            $message = array(
                "message" => "Xóa giá bốc xếp thành công!",
                "alert-type" => "success"
            );
        }

        return redirect()->route('arrangeGood.index')->with($message);
    }

    public function reportArrangeGoodBySupplier(Request $request)
    {
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();
        $companies = Company::where('status', 1)->select(['id', 'name'])->get();

        return view('common.delivery_arrange.report_by_supplier', compact('arrangeDeliveries', 'companies'));
    }

    public function reportArrangeGoodBySupplierSearchData(Request $request)
    {
        $arrangeDeliveries = ProductImportExportArrangeDelivery::query()
            ->leftJoin('product_exports as p_ep', function ($join) {
                $join->on('parent_id', '=', 'p_ep.id')
                    ->where('type_name', 'export');
            })
            ->leftJoin('product_imports as p_ip', function ($join) {
                $join->on('parent_id', '=', 'p_ip.id')
                    ->where('type_name', 'import');
            })
            ->where('rent_type', 2)
            ->whereNotNull('supplier_id');

        if(auth()->user()->can('Xem báo cáo bốc xếp theo tổng công ty')) {
        } else if (auth()->user()->can('Xem báo cáo bốc xếp theo công ty')) {
            $arrangeDeliveries = $arrangeDeliveries->where(function ($query) {
                $query->where('p_ep.company_id', auth()->user()->info->company_id)
                ->orWhere('p_ip.company_id', auth()->user()->info->company_id);
            });
        } else {
            $arrangeDeliveries = $arrangeDeliveries->where(function ($query) {
                $query->where('p_ep.created_by', auth()->user()->id)
                ->orWhere('p_ip.created_by', auth()->user()->id);
            });
        }
        $arrangeDeliveries = $arrangeDeliveries->get();


        $data = $arrangeDeliveries->groupBy('supplier_id')->map(function ($item, $key) {
            $customer = DB::table('customers')->find($key);
            $arr = [
                'supplier' => $customer->code .' - ' .$customer->fullname,
                'supplier_id' => $key,
                'details' => $item
            ];
            return $arr;
        })->values()->map(function ($item, $key) {
            $item['stt'] = $key + 1;
            foreach ($item['details'] as $k => $detail) {
                $detail['stt'] = $item['stt'] . '.' . ($k + 1);
                if ($detail['type_name'] == 'export') {
                    $productExport = ProductExport::query()->find($detail['parent_id']);
                    $detail['phieu_hach_toan_link'] = route('productExport.show', $productExport->id);
                    $detail['phieu_hach_toan'] = $productExport->code;
                    $detail['phieu_nhap_xuat'] = $productExport->warehouse_export->code;
                    $detail['phieu_nhap_xuat_link'] = route('warehouseExport.show', $productExport->warehouse_export->id);

                    // ngày hạch toán
                    $date_accounting = '';
                    $accounting = AccountDetail::query()->where([
                        'invoiceable_type' => ProductExport::class,
                        'invoiceable_id' => $productExport->id
                    ])->first();
                    if ($accounting) {
                        $date_accounting = Carbon::parse($accounting->invoiceable_date_accounting)->format('d/m/Y');
                    }

                    $detail['ngay_hach_toan'] = $date_accounting;
                    $detail['khoi_luong_hang'] = number_format($detail['weight']);
                    $detail['loai_boc_xep'] = $detail['arrange_type_name'];
                    $money_after_vat = $detail['total_money'] + ($detail['total_money'] * $detail['vat'] / 100);
                    $detail['so_tien'] = formatCurrency($money_after_vat);

                } elseif ($detail['type_name'] == 'import') {
                    $productImport = ProductImport::query()->find($detail['parent_id']);
                    $detail['phieu_hach_toan'] = $productImport->code;
                    $detail['phieu_hach_toan_link'] = route('productImport.show', $productImport->id);
                    $detail['phieu_nhap_xuat'] = $productImport->warehouse_import->code;
                    $detail['phieu_nhap_xuat_link'] = route('warehouseImport.show', $productImport->warehouse_import->id);
                    // ngày hạch toán
                    $date_accounting = '';
                    $accounting = AccountDetail::query()->where([
                        'invoiceable_type' => ProductImport::class,
                        'invoiceable_id' => $productImport->id
                    ])->first();
                    if ($accounting) {
                        $date_accounting = Carbon::parse($accounting->invoiceable_date_accounting)->format('d/m/Y');
                    }

                    $detail['ngay_hach_toan'] = $date_accounting;
                    $detail['khoi_luong_hang'] = number_format($detail['weight']);
                    $detail['loai_boc_xep'] = $detail['arrange_type_name'];
                    $money_after_vat = $detail['total_money'] + ($detail['total_money'] * $detail['vat'] / 100);
                    $detail['so_tien'] = formatCurrency($money_after_vat);
                }
            }
            return $item;
        });

        if ($request->startDate && $request->endDate) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['ngay_hach_toan']) {
                        $date_accounting = Carbon::createFromFormat('d/m/Y', $detail['ngay_hach_toan'])->format('Y-m-d');
                        if ($date_accounting >= $request->startDate && $date_accounting <= addDay($request->endDate)) {
                            return true;
                        }
                    }
                }
            });
        }

        if ($request->accounting) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['phieu_hach_toan'] == $request->accounting) return true;
                }
            });

        }

        if ($request->customers) {
            $data = $data->filter(function ($item) use ($request) {
                return in_array($item['supplier_id'], $request->customers);
            });
        }

        if ($request->arrange_type) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['arrange_type'] == $request->arrange_type) return true;
                }
            });
        }

        $data = $data->map(function ($item) use ($request) {
            if ($request->startDate && $request->endDate) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    if ($detail['ngay_hach_toan']) {
                        $date_accounting = Carbon::createFromFormat('d/m/Y', $detail['ngay_hach_toan'])->format('Y-m-d');
                        if ($date_accounting >= $request->startDate && $date_accounting <= addDay($request->endDate)) {
                            return true;
                        }
                    }
                });
            }

            if ($request->accounting) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    return $detail['phieu_hach_toan'] == $request->accounting;
                });
            }

            if ($request->arrange_type) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    return $detail['arrange_type'] == $request->arrange_type;
                });
            }

            return $item;
        });


        $data = $data->values()->map(function ($item, $key) {
            $item['stt'] = $key + 1;
            foreach ($item['details'] as $k => $detail) {
                $detail['stt'] = $item['stt'] . '.' . ($k + 1);
            }
            return $item;
        });


        $sum_total_money = $data->sum(function ($item) {
            return $item['details']->sum('total_money');
        });

        $data = $data->map(function ($item) {
            $item['total_cost'] = formatCurrency($item['details']->sum('total_money'));
            return $item;
        });

        $paginate = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);

        return $this->responseSuccess([
            'data' => $paginate,
            'sum_total_money' => formatCurrency($sum_total_money)
        ]);

    }

    public function printReportArrangeGoodBySupplier(Request $request)
    {
        $arrangeDeliveries = ProductImportExportArrangeDelivery::query()
            ->where('rent_type', 2)
            ->whereNotNull('supplier_id')
            ->get();

        $data = $arrangeDeliveries->groupBy('supplier_id')->map(function ($item, $key) {
            $customer = DB::table('customers')->find($key);
            $arr = [
                'supplier' => $customer->code .' - ' . $customer->fullname,
                'supplier_id' => $key,
                'details' => $item
            ];
            return $arr;
        })->values()->map(function ($item, $key) {
            $item['stt'] = $key + 1;
            foreach ($item['details'] as $k => $detail) {
                $detail['stt'] = $item['stt'] . '.' . ($k + 1);
                if ($detail['type_name'] == 'export') {
                    $productExport = ProductExport::query()->find($detail['parent_id']);
                    $detail['phieu_hach_toan'] = $productExport->code;
                    $detail['phieu_nhap_xuat'] = $productExport->warehouse_export->code;
                    // ngày hạch toán
                    $date_accounting = '';
                    $accounting = AccountDetail::query()->where([
                        'invoiceable_type' => ProductExport::class,
                        'invoiceable_id' => $productExport->id
                    ])->first();
                    if ($accounting) {
                        $date_accounting = Carbon::parse($accounting->invoiceable_date_accounting)->format('d/m/Y');
                    }

                    $detail['ngay_hach_toan'] = $date_accounting;
                    $detail['khoi_luong_hang'] = number_format($detail['weight']);
                    $detail['loai_boc_xep'] = $detail['arrange_type_name'];
                    $detail['so_tien'] = formatCurrency($detail['total_money']);

                } elseif ($detail['type_name'] == 'import') {
                    $productImport = ProductImport::query()->find($detail['parent_id']);
                    $detail['phieu_hach_toan'] = $productImport->code;
                    $detail['phieu_nhap_xuat'] = $productImport->warehouse_import->code;
                    // ngày hạch toán
                    $date_accounting = '';
                    $accounting = AccountDetail::query()->where([
                        'invoiceable_type' => ProductImport::class,
                        'invoiceable_id' => $productImport->id
                    ])->first();
                    if ($accounting) {
                        $date_accounting = Carbon::parse($accounting->invoiceable_date_accounting)->format('d/m/Y');
                    }

                    $detail['ngay_hach_toan'] = $date_accounting;
                    $detail['khoi_luong_hang'] = number_format($detail['weight']);
                    $detail['loai_boc_xep'] = $detail['arrange_type_name'];
                    $detail['so_tien'] = formatCurrency($detail['total_money']);
                }
            }
            return $item;
        });

        if ($request->startDate && $request->endDate) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['ngay_hach_toan']) {
                        $date_accounting = Carbon::createFromFormat('d/m/Y', $detail['ngay_hach_toan'])->format('Y-m-d');
                        if ($date_accounting >= $request->startDate && $date_accounting <= addDay($request->endDate)) {
                            return true;
                        }
                    }
                }
            });
        }

        if ($request->accounting) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['phieu_hach_toan'] == $request->accounting) return true;
                }
            });

        }

        if ($request->customers) {
            $data = $data->filter(function ($item) use ($request) {
                return in_array($item['supplier_id'], $request->customers);
            });
        }

        if ($request->arrange_type) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['arrange_type'] == $request->arrange_type) return true;
                }
            });
        }

        $data = $data->map(function ($item) use ($request) {
            if ($request->startDate && $request->endDate) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    if ($detail['ngay_hach_toan']) {
                        $date_accounting = Carbon::createFromFormat('d/m/Y', $detail['ngay_hach_toan'])->format('Y-m-d');
                        if ($date_accounting >= $request->startDate && $date_accounting <= addDay($request->endDate)) {
                            return true;
                        }
                    }
                });
            }

            if ($request->accounting) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    return $detail['phieu_hach_toan'] == $request->accounting;
                });
            }

            if ($request->arrange_type) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    return $detail['arrange_type'] == $request->arrange_type;
                });
            }

            return $item;
        });

        $sum_total_money = $data->sum(function ($item) {
            return $item['details']->sum('total_money');
        });

        $data = $data->map(function ($item) {
            $item['total_cost'] = formatCurrency($item['details']->sum('total_money'));
            return $item;
        });

        $data = $data->values()->map(function ($item, $key) {
            $item['stt'] = $key + 1;
            foreach ($item['details'] as $k => $detail) {
                $detail['stt'] = $item['stt'] . '.' . ($k + 1);
            }
            return $item;
        });

        $printService = new PrintArrangeGoodService();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = $printService->getReportArrangeGoodBySupplierTable($data, $sum_total_money);
        $result['TU_NGAY'] = Carbon::parse($request->startDate)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->endDate)->format('d/m/Y');
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_BOC_XEP_THEO_NHA_CC)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportReportArrangeGoodBySupplier(Request $request)
    {
        $arrangeDeliveries = ProductImportExportArrangeDelivery::query()
            ->where('rent_type', 2)
            ->whereNotNull('supplier_id')
            ->get();

        $data = $arrangeDeliveries->groupBy('supplier_id')->map(function ($item, $key) {
            $customer = DB::table('customers')->find($key);
            $arr = [
                'supplier' => $customer->code .' - ' . $customer->fullname,
                'supplier_id' => $key,
                'details' => $item
            ];
            return $arr;
        })->values()->map(function ($item, $key) {
            $item['stt'] = $key + 1;
            foreach ($item['details'] as $k => $detail) {
                $detail['stt'] = $item['stt'] . '.' . ($k + 1);
                if ($detail['type_name'] == 'export') {
                    $productExport = ProductExport::query()->find($detail['parent_id']);
                    $detail['phieu_hach_toan'] = $productExport->code;
                    $detail['phieu_nhap_xuat'] = $productExport->warehouse_export->code;
                    // ngày hạch toán
                    $date_accounting = '';
                    $accounting = AccountDetail::query()->where([
                        'invoiceable_type' => ProductExport::class,
                        'invoiceable_id' => $productExport->id
                    ])->first();
                    if ($accounting) {
                        $date_accounting = Carbon::parse($accounting->invoiceable_date_accounting)->format('d/m/Y');
                    }

                    $detail['ngay_hach_toan'] = $date_accounting;
                    $detail['khoi_luong_hang'] = number_format($detail['weight']);
                    $detail['loai_boc_xep'] = $detail['arrange_type_name'];
                    $detail['so_tien'] = formatCurrency($detail['total_money']);

                } elseif ($detail['type_name'] == 'import') {
                    $productImport = ProductImport::query()->find($detail['parent_id']);
                    $detail['phieu_hach_toan'] = $productImport->code;
                    $detail['phieu_nhap_xuat'] = $productImport->warehouse_import->code;
                    // ngày hạch toán
                    $date_accounting = '';
                    $accounting = AccountDetail::query()->where([
                        'invoiceable_type' => ProductImport::class,
                        'invoiceable_id' => $productImport->id
                    ])->first();
                    if ($accounting) {
                        $date_accounting = Carbon::parse($accounting->invoiceable_date_accounting)->format('d/m/Y');
                    }

                    $detail['ngay_hach_toan'] = $date_accounting;
                    $detail['khoi_luong_hang'] = number_format($detail['weight']);
                    $detail['loai_boc_xep'] = $detail['arrange_type_name'];
                    $detail['so_tien'] = formatCurrency($detail['total_money']);
                }
            }
            return $item;
        });

        if ($request->startDate && $request->endDate) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['ngay_hach_toan']) {
                        $date_accounting = Carbon::createFromFormat('d/m/Y', $detail['ngay_hach_toan'])->format('Y-m-d');
                        if ($date_accounting >= $request->startDate && $date_accounting <= addDay($request->endDate)) {
                            return true;
                        }
                    }
                }
            });
        }

        if ($request->accounting) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['phieu_hach_toan'] == $request->accounting) return true;
                }
            });

        }

        if ($request->customers) {
            $data = $data->filter(function ($item) use ($request) {
                return in_array($item['supplier_id'], $request->customers);
            });
        }

        if ($request->arrange_type) {
            $data = $data->filter(function ($item) use ($request) {
                foreach ($item['details'] as $detail) {
                    if ($detail['arrange_type'] == $request->arrange_type) return true;
                }
            });
        }

        $data = $data->map(function ($item) use ($request) {
            if ($request->startDate && $request->endDate) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    if ($detail['ngay_hach_toan']) {
                        $date_accounting = Carbon::createFromFormat('d/m/Y', $detail['ngay_hach_toan'])->format('Y-m-d');
                        if ($date_accounting >= $request->startDate && $date_accounting <= addDay($request->endDate)) {
                            return true;
                        }
                    }
                });
            }

            if ($request->accounting) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    return $detail['phieu_hach_toan'] == $request->accounting;
                });
            }

            if ($request->arrange_type) {
                $item['details'] = $item['details']->filter(function ($detail) use ($request) {
                    return $detail['arrange_type'] == $request->arrange_type;
                });
            }

            return $item;
        });


        $sum_total_money = $data->sum(function ($item) {
            return $item['details']->sum('total_money');
        });

        $data = $data->map(function ($item) {
            $item['total_cost'] = formatCurrency($item['details']->sum('total_money'));
            return $item;
        });

        $data = $data->values()->map(function ($item, $key) {
            $item['stt'] = $key + 1;
            foreach ($item['details'] as $k => $detail) {
                $detail['stt'] = $item['stt'] . '.' . ($k + 1);
            }
            return $item;
        });

        $printService = new PrintArrangeGoodService();

        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = $printService->getReportArrangeGoodBySupplierTable($data, $sum_total_money);
        $result['TU_NGAY'] = Carbon::parse($request->startDate)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->endDate)->format('d/m/Y');

        return (new ArrangeGoodBySupplierExport())
            ->forData($result)
            ->download('bao_cao_chi_tiet_cau_hang_boc_xep_theo_ncc.xlsx');
    }


    public function reportArrangeGoodByEmployee(Request $request)
    {
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->distinct()
            ->get();
        $companies = Company::where('status', 1)->select(['id', 'name'])->get();

        return view('common.delivery_arrange.report_by_employee', compact('employees', 'companies'));
    }

    public function reportArrangeGoodByEmployeeSearchData(Request $request)
    {
        $data = ProductImportExportArrangeDeliveryExecutor::searchReportArrangeGoodByEmployeeSearchData($request);
        $sum_total_money = $data->get()->sum('total_employee_price');
        $data = $data->paginate($request->per_page, '*', 'page', $request->current_page);

        return $this->responseSuccess([
            'data' => $data,
            'sum_total_money' => formatCurrency($sum_total_money),
        ]);

    }

    public function printReportArrangeGoodByEmployee(Request $request)
    {
        $data = ProductImportExportArrangeDeliveryExecutor::searchReportArrangeGoodByEmployeeSearchData($request)->get();

        $printService = new PrintArrangeGoodService();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = $printService->getReportArrangeGoodByEmployeeTable($data);
        $result['TU_NGAY'] = Carbon::parse($request->startDate)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->endDate)->format('d/m/Y');
        $result['NGAY'] = Carbon::now()->format('d');
        $result['THANG'] = Carbon::now()->format('m');
        $result['NAM'] = Carbon::now()->format('Y');

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_BOC_XEP_THEO_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print', compact('template'));
    }

    public function exportReportArrangeGoodByEmployee(Request $request)
    {
        $data = ProductImportExportArrangeDeliveryExecutor::searchReportArrangeGoodByEmployeeSearchData($request)->get();

        $printService = new PrintArrangeGoodService();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = $printService->getReportArrangeGoodByEmployeeTable($data);
        $result['TU_NGAY'] = Carbon::parse($request->startDate)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->endDate)->format('d/m/Y');

        return (new ArrangeGoodByEmployeeExport())
            ->forData($result)
            ->download('bao_cao_cau_hang_boc_xep_theo_nhan_vien.xlsx');
    }

    public function reportArrangeGoodByEmployeeDetail(Request $request)
    {
        $employees = Employee::leftJoin('employee_infos', 'employees.employee_info_id', '=', 'employee_infos.id')
            ->select([
                'employees.id',
                'employee_infos.fullname as name',
                'employee_infos.department_id',
                'employee_infos.company_id'
            ])
            ->distinct()
            ->get();
        $companies = Company::where('status', 1)->select(['id', 'name'])->get();
        $arrangeDeliveries = ArrangeGood::where('company_id', auth()->user()->info->company_id)->get();

        return view('common.delivery_arrange.report_detail_employee', compact('employees', 'companies', 'arrangeDeliveries'));
    }

    public function reportArrangeGoodByEmployeeDetailSearchData(Request $request)
    {
        $data = ProductImportExportArrangeDeliveryExecutor::searchReportArrangeGoodDetailByEmployeeSearchData($request)->get();

        $data = new LengthAwarePaginator($data->forPage($request->current_page, $request->per_page)->values()->all(), $data->count(), $request->per_page, $request->current_page);;

        return $this->responseSuccess([
            'data' => $data,
        ]);
    }

    public function printReportArrangeGoodDetailByEmployee(Request $request)
    {
        $data = ProductImportExportArrangeDeliveryExecutor::searchReportArrangeGoodDetailByEmployeeSearchData($request)->get();

        $printService = new PrintArrangeGoodService();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = $printService->getReportArrangeGoodByDetailEmployeeTable($data);
        $result['TU_NGAY'] = Carbon::parse($request->startDate)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->endDate)->format('d/m/Y');

        $template = ReportTemplate::where('id', ReportTemplate::BAO_CAO_CHI_TIET_BOC_XEP_THEO_NHAN_VIEN)->firstOrFail();
        $template = fillReport($template->template, $result);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function exportReportArrangeGoodDetailByEmployee(Request $request)
    {
        $data = ProductImportExportArrangeDeliveryExecutor::searchReportArrangeGoodDetailByEmployeeSearchData($request)->get();

        $printService = new PrintArrangeGoodService();
        $result['HEADER'] = auth()->user()->info->company->header;
        $result['CHI_TIET'] = $printService->getReportArrangeGoodByDetailEmployeeTable($data, 'export');
        $result['TU_NGAY'] = Carbon::parse($request->startDate)->format('d/m/Y');
        $result['DEN_NGAY'] = Carbon::parse($request->endDate)->format('d/m/Y');
        $result['COUNT'] = $data->count();

        return (new ArrangeGoodByDetailEmployeeExport())
            ->forData($result)
            ->download('bao_cao_chi_tiet_cau_hang_boc_xep_theo_nhan_vien.xlsx');
    }
}
