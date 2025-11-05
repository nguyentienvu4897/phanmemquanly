@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu yêu cầu xuất hàng
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.product_export_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit || !form.can_submit" ng-if="form.type != 3">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(10)" ng-disabled="loading.submit || !form.can_submit" ng-if="form.type == 3">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('productExportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.ContractPaymentInfo')
@include('partials.classes.warehouse.ProductExportRequestDetailPromoGroupOption')
@include('partials.classes.warehouse.ProductExportRequestDetailPromoGroup')
@include('partials.classes.warehouse.ProductExportRequestDetail')
@include('partials.classes.warehouse.ProductExportRequestAccessory')
@include('partials.classes.warehouse.ProductExportRequestComboGroupOptionProduct')
@include('partials.classes.warehouse.ProductExportRequestComboGroupOption')
@include('partials.classes.warehouse.ProductExportRequestComboGroup')
@include('partials.classes.warehouse.ProductExportRequestComboProduct')
@include('partials.classes.warehouse.ProductExportRequestCombo')
@include('partials.classes.warehouse.ProductExportRequestTabProduct')
@include('partials.classes.warehouse.ProductExportRequestTab')
@include('partials.classes.warehouse.ProductExportRequest')

<script>
var contract_type = "valid";
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = EXPORT_TYPES;
    $scope.loading = {};
    $scope.has_checkbox_all = true;
    $scope.form = new ProductExportRequest({});
    $scope.form.firm_contract_tab_selected = [];
    $scope.form.firm_tab_ids = [];
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('firm_contract')) {
        $scope.form.type = 14;
        $scope.disabled_type = true;
        $scope.form.firm_contract = {
            id: urlParams.get('firm_contract')
        }
    } else if (urlParams.get('firm_contract_promotion')) {
        $scope.form.type = 15;
        $scope.disabled_type = true;
        $scope.form.firm_contract = {
            id: urlParams.get('firm_contract_promotion')
        }
    } else if (urlParams.get('wr_service_contract_warranty')) {
        $scope.form.type = 16;
        $scope.disabled_type = true;
        $scope.form.wr_service_contract = {
            id: urlParams.get('wr_service_contract_warranty')
        }
    } else if (urlParams.get('wr_service_contract_repair')) {
        $scope.form.type = 17;
        $scope.disabled_type = true;
        $scope.form.wr_service_contract = {
            id: urlParams.get('wr_service_contract_repair')
        }
    }

    $scope.selectVatPercent = function () {
        $scope.form.firm_contract_tab_selected = $scope.form.firm_contract_tabs_original.filter(t => t.vat_percent == $scope.form.firm_tab_vat_percent)
        if ($scope.form.firm_contract_tab_selected.length === 1) {
            $scope.form.firm_tab_ids = [$scope.form.firm_contract_tab_selected[0].id]
            getParentInfo();
        }
    }

    getParentInfo();

    function getParentInfo() {
        if ($scope.form.type == 14 || $scope.form.type == 15) {
            if (!$scope.form.firm_contract || !$scope.form.firm_contract.id) return;
            // $scope.form.firm_tab_ids = [];
            sendRequest({
                type: 'GET',
                url: "/admin/sale/firm-contracts/" + $scope.form.firm_contract.id + "/getDataForWarehouseExport",
                data: {
                    tab_ids: $scope.form.firm_tab_ids,
                    type: $scope.form.type == 14 ? 0 : 1
                },
                success: function(response) {
                    if (response.success) {
                        if ($scope.form.firm_tab_ids.length && response.data.parent) {
                            $scope.form.products = response.data.products.map(val => {
                                return {...val, exporting_qty: val.join_exporting_qty}
                            });
                            $scope.form.parent = response.data.parent;
                            // $scope.form.products = response.data.products;
                            $scope.updateStock($scope.form);
                        } else {
                            $scope.form.products = [];
                            $scope.form.parent = response.data;
                            if (response.data.vat_percent_options.length === 1 && $scope.form.type == 14) {
                                $scope.form.firm_tab_vat_percent = response.data.vat_percent_options[0]
                                $scope.form.firm_contract_tab_selected = response.data.tabs;
                                $scope.form.firm_tab_ids = [response.data.tabs[0].id];
                                sendRequest({
                                    type: 'GET',
                                    url: "/admin/sale/firm-contracts/" + $scope.form.firm_contract.id + "/getDataForWarehouseExport",
                                    data: {
                                        tab_ids: $scope.form.firm_tab_ids,
                                        type: 0
                                    },
                                    success: function(rsp) {
                                        if (rsp.success) {
                                            $scope.form.products = rsp.data.products.map(val => {
                                                return {...val, exporting_qty: val.join_exporting_qty}
                                            });
                                            $scope.form.parent = rsp.data.parent;
                                            $scope.updateStock($scope.form);
                                        }
                                    }
                                }, $scope);
                            } else if ($scope.form.type == 15 && response.data.tabs.length == 1) {
                                $scope.form.firm_tab_ids = [response.data.tabs[0].id];
                                $scope.form.firm_contract_tab_selected = response.data.tabs;
                                sendRequest({
                                    type: 'GET',
                                    url: "/admin/sale/firm-contracts/" + $scope.form.firm_contract.id + "/getDataForWarehouseExport",
                                    data: {
                                        tab_ids: $scope.form.firm_tab_ids,
                                        type: 1
                                    },
                                    success: function(rsp) {
                                        if (rsp.success) {
                                            $scope.form.parent = rsp.data.parent;
                                            $scope.form.products = rsp.data.products;
                                            $scope.updateStock($scope.form);
                                        }
                                    }
                                }, $scope);
                            }
                        }
                    }
                }
            }, $scope);
        } else if ($scope.form.type == 16 || $scope.form.type == 17) {
            if (!$scope.form.wr_service_contract || !$scope.form.wr_service_contract.id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/customer-care/warranty_repair_contracts/" + $scope.form.wr_service_contract.id + "/getDataForWarehouseExport",
                data: {
                    type: $scope.form.type == 16 ? 1 : 2
                },
                success: function(response) {
                    if (response.success) {
                        $scope.form.parent = response.data.parent;
                        $scope.form.products = response.data.products;
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        } else if ($scope.form.is_return) {
            if (!$scope.form.product_import_request_id) return;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/product_import_requests/" + $scope.form.product_import_request_id + "/getDataForSupplierReturn",
                success: function(response) {
                    if (response.success) {
                        $scope.form.product_import_request = response.data;
                        $scope.updateStock($scope.form);
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }  else if (!$scope.form.has_parent) {
            $scope.form.products = null;
            $scope.form.product_transfer_requests = [];
        }
    }

    $scope.getParentInfo = getParentInfo;

    $scope.$watch('form.type', function () {
        if($scope.form.type == 2 || $scope.form.type == 15) {
            $scope.form.warehouses = @json(\App\Model\Warehouse\Warehouse::getPromoWarehouse());
        } else {
            $scope.form.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
        }
    })

    $scope.searchContract = new BaseSearchModal({
        title: "Hợp đồng",
        ajax: {
            url: "{!! route('contract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_export';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseContract(obj);
    })

    $scope.chooseContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchContract.close();
                $scope.$applyAsync();
            }
        })
    };

    $scope.searchServiceContract = new BaseSearchModal({
        title: "Hợp đồng dịch vụ",
        ajax: {
            url: "{!! route('serviceContract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_export';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseServiceContract(obj);
    })

    $scope.chooseServiceContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchServiceContract.close();
                $scope.$applyAsync();
            }
        })
    };

    $scope.clearParent = function() {
        $scope.form.clearParent();
    };

    // tham số có cho phép kiểm tra xuất hàng vượt giới hạn
    $scope.submit = function(status = 3, check_over_limit_export = true, type_over_limit_export = '') {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data.check_over_limit_export = check_over_limit_export;
        data.type_over_limit_export = type_over_limit_export;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });

        $.ajax({
            type: 'POST',
            url: "{{ route('productExportRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productExportRequest.index') }}?type=all";
                } else {
                    $scope.loading.submit = false;
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    if (response.type == 'change-price') {
                        $scope.form.product_change_price = response.errors;
                    }
                    if (response.type == 'over_limit_export_customer' || response.type == 'over_limit_export_employee') {
                        swal({
                            title: "Xác nhận!",
                            text: response.message,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $scope.submit(10, false, response.type == 'over_limit_export_customer' ? 'customer' : 'employee');
                            }
                        })
                    }
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }



    @include('warehouse.product_export_requests.formJs')

    $scope.searchProductImportRequest = new BaseSearchModal({
        title: "Phiếu yêu cầu nhập hàng",
        ajax: {
            url: "{!! route('productImportRequest.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'order';
                d.status = 5;
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_by', title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
        ]
    }, function(obj) {
        $scope.chooseRequest(obj.id);
    })

    $scope.chooseRequest = function(product_import_request_id) {
        $scope.form.product_import_request_id = product_import_request_id;
        getParentInfo();
        $scope.searchProductImportRequest.close();
        $scope.$applyAsync();
    };

    $scope.searchProjectContract = new BaseSearchModal({
        title: "Hợp đồng dự án",
        ajax: {
            url: "{!! route('projectContracts.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_export';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseProjectContract(obj);
    })

    $scope.chooseProjectContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchProjectContract.close();
                $scope.$applyAsync();
            }
        })
    };

    $scope.searchFirmContract = new BaseSearchModal({
        title: "Hợp đồng hãng",
        ajax: {
            url: "{!! route('firmContract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_export';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'total_after_vat', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true,
    }, function(obj) {
        $scope.chooseFirmContract(obj);
    }, {
        size: 'large'
    })

    $scope.chooseFirmContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchFirmContract.close();
                $scope.$applyAsync();
            }
        })
    };

    $scope.searchWrServiceContract = new BaseSearchModal({
        title: "Hợp đồng SC - BH",
        ajax: {
            url: "{!! route('WarrantyRepairContracts.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_export';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'link', title: "Số hợp đồng"},
            {data: 'customer', orderable: false, title: "Khách hàng"},
            {data: 'total_after_vat', title: "Tổng thanh toán"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        console.log(obj);
        $scope.chooseWrServiceContract(obj);
    })

    $scope.chooseWrServiceContract = function(parent) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.parent = parent;
                getParentInfo();
                $scope.searchWrServiceContract.close();
                $scope.$applyAsync();
            }
        })
    };

    if (urlParams.get('product_transfer_request_id')) {
        $scope.form.type = 7;
        $scope.chooseProductTransferRequest(urlParams.get('product_transfer_request_id'));
    }

    $scope.searchAllContract = new BaseSearchModal({
        title: "Hợp đồng",
        ajax: {
            url: "{!! route('searchContract') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'all';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'contract_type', title: "Loại hợp đồng"},
            {data: 'contract_code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'employee_create', title: "Người lập"}
        ],
        search_columns: [
            {
                data: 'contract_type', search_type: "select", placeholder: "Loại hợp đồng",
                column_data: [
                    {id: 1, name: 'Hợp đồng'},
                    {id: 2, name: 'Đơn hàng'},
                    {id: 3, name: 'Hợp đồng nguyên tắc'},
                    {id: 4, name: 'Hợp đồng thúc đẩy bán'},
                    {id: 5, name: 'Đơn hàng thúc đẩy bán'},
                    {id: 6, name: 'Phụ lục bổ sung'},
                    {id: 7, name: 'Phụ lục HĐNT'},
                    {id: 'services', name: 'Hợp đồng gói dịch vụ'},
                    {id: 'projects', name: 'Hợp đồng dự án'},
                    {id: 'opening_contract', name: 'Hợp đồng đầu kỳ'},
                ]
            },
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.form.contract_costable = obj;
        $scope.searchAllContract.close();
        $scope.$applyAsync();
    })
})
</script>
@endsection
