@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
</style>
@endsection

@section('title')
Tạo phiếu yêu cầu nhập hàng
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.product_import_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>

        <button ng-if="(!((form.type == 4 || form.type == 9) && form.is_settlement))" type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <button ng-if="(form.type == 4 || form.type == 9) && form.is_settlement" type="button" class="btn btn-success btn-cons" ng-click="submit(10)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('productImportRequest.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.InlandImportCost')
@include('partials.classes.warehouse.ForeignImportCostNotTax')
@include('partials.classes.warehouse.ForeignImportCost')
@include('partials.classes.warehouse.ProductImportRequestDetail')
@include('partials.classes.warehouse.ProductImportRequestTabProduct')
@include('partials.classes.warehouse.ProductImportRequestTab')
@include('partials.classes.warehouse.ProductImportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = IMPORT_TYPES;
    $scope.loading = {};
    $scope.warehouses = @json($warehouses);
    $scope.form = new ProductImportRequest({}, 'create', $scope);
    let searchProductExportRequest = {};

    @include('partials.modals.js.searchProductJs')

    $scope.addProduct = function(product) {
        if ($scope.form.products.find(val => val.product_id == product.id)) {
            toastr.warning('Hàng hóa đã được chọn');
            return;
        }
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addProduct(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    };

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('type')) {
        $scope.form.type = urlParams.get('type');
        if ($scope.form.type == 2) {
            if (urlParams.get('notify_id')) {
                $scope.form.notify_id = urlParams.get('notify_id')
            }
        } else if ($scope.form.type == 3) {
            if (urlParams.get('product_export_request_id')) {
                $scope.form.product_export_request_id = urlParams.get('product_export_request_id');
            }
        } else if ($scope.form.type == 4) {
            if (urlParams.get('product_export_request_id')) {
                $scope.form.product_export_request_id = urlParams.get('product_export_request_id');
            }
        } else if ($scope.form.type == 13) {
            if (urlParams.get('rule_inland_product_arrived_notify_id')) {
                $scope.form.rule_inland_product_arrived_notify_id = urlParams.get('rule_inland_product_arrived_notify_id');
            }
        } else if ($scope.form.type == 15) {
            if (urlParams.get('inland_product_arrived_new_id')) {
                $scope.form.inland_product_arrived_new_id = urlParams.get('inland_product_arrived_new_id');
            }
        } else if ($scope.form.type == 16) {
            if (urlParams.get('ztec_manufacture_requirement_id')) {
                $scope.form.ztec_manufacture_requirement_id = urlParams.get('ztec_manufacture_requirement_id');
            }
        }
        getParentInfo();
    }

    function getParentInfo() {
        if ($scope.form.type == 1 || $scope.form.type == 2) {
            if (!$scope.form.notify_id) return;
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/orders/product_arrived_notifies/" + $scope.form.notify_id + "/getDataForProductImport?type=" +  $scope.form.type,
                success: function(response) {
                    if (response.success) {
                        // toastr.warning('Chức năng đang phát triển ...');
                        // return false;
                        $scope.form.product_arrived_notify = response.data;
                        $scope.form.is_import_direct = $scope.form.product_arrived_notify.type == 2 ? true : false;

                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        } else if ($scope.form.type == 3) {
            if (!$scope.form.product_export_request_id) return;
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/product_export_requests/" + $scope.form.product_export_request_id + "/getDataForBorrowReturn",
                success: function(response) {
                    if (response.success) {
                        $scope.form.product_export_request = response.data;
                        $scope.form.warehouse_id = response.data.warehouse_id;
                    } else toastr.warning(response.message);
                }
            }, $scope);
        } else if ($scope.form.type == 4) {
            if (!$scope.form.product_export_request_id) return;
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/product_export_requests/" + $scope.form.product_export_request_id + "/getDataForSaleReturn",
                success: function(response) {
                    if (response.success) {
                        $scope.form.product_export_request = response.data;
                        if (response.data.is_export_direct) {
                            $scope.form.is_import_direct = true;
                        } else {
                            $scope.form.warehouse_id = response.data.warehouse_id;
                            $scope.form.is_import_direct = false;
                        }
                    } else toastr.warning(response.message);
                }
            }, $scope);
        } else if ($scope.form.type == 13) {
            if (!$scope.form.rule_inland_product_arrived_notify_id) return;
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/orders/rule_inland_product_arrived_notifies/" + $scope.form.rule_inland_product_arrived_notify_id + "/getDataForImport",
                success: function(response) {
                    if (response.success) {
                        $scope.form.rule_inland_product_arrived_notify = response.data;
                    } else toastr.warning(response.message);
                }
            }, $scope);
        } else if ($scope.form.type == 15) {
            if (!$scope.form.inland_product_arrived_new_id) return;
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/orders/inland_product_arrived_news/" + $scope.form.inland_product_arrived_new_id + "/getDataForImport",
                success: function(response) {
                    if (response.success) {
                        $scope.form.inland_product_arrived_new = response.data;
                        $scope.form.is_import_direct = response.data.is_import_direct;
                    } else toastr.warning(response.message);
                }
            }, $scope);
        } else if ($scope.form.type == 14 || $scope.form.type == 99) {
            if (!$scope.form.product_export_request_id) return;
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/product_export_requests/" + $scope.form.product_export_request_id + "/getDataForOther",
                success: function(response) {
                    if (response.success) {
                        if (response.data) {
                            $scope.form.product_export_request = response.data;
                        } else {
                            toastr.warning('Phiếu yêu cầu chưa có phiếu xuất hàng.')
                        }
                    } else toastr.warning(response.message);
                }
            }, $scope);
        } else if ($scope.form.type == 16) {
            if (!$scope.form.ztec_manufacture_requirement_id) return;
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/sale/zt-manufacture-requirements/" + $scope.form.ztec_manufacture_requirement_id + "/getDataForImport",
                success: function(response) {
                    if (response.success) {
                        $scope.form.ztec_manufacture_requirement = response.data;
                        $scope.form.is_import_direct = response.data.is_import_direct;
                    } else toastr.warning(response.message);
                }
            }, $scope);
        }
        $scope.$applyAsync();
    }

    $scope.getParentInfo = getParentInfo;

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $scope.form.inland_costs.forEach((val, index) => {
            if (val._file_name) data.append(`inland_costs[${index}][attachment]`, $('#inland_document' + index).get(0).files[0]);
        });
        $scope.form.foreign_costs.forEach((val, index) => {
            if (val._file_name) data.append(`foreign_costs[${index}][attachment]`, $('#foreign_document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('productImportRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productImportRequest.all') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;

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

    $scope.chooseNotify = function(id) {
        $scope.form.notify_id = id;
        getParentInfo();
        $scope.searchProductArrivedNotify.close();
    };

    @include('warehouse.product_import_requests.formJs')

    $scope.searchInlandProductArrivedNew = new BaseSearchModal({
        title: "Phiếu báo hàng về",
        ajax: {
            url: "{!! route('inlandProductArrivedNew.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.status = 1;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        ]
    }, function(obj) {
        $scope.form.inland_product_arrived_new_id = obj.id;
        getParentInfo();
        $scope.searchInlandProductArrivedNew.close();
    })

    $scope.searchManufactureRequirement = new BaseSearchModal({
        title: "Phiếu yêu cầu sản xuất",
        ajax: {
            url: "{!! route('zt.manufactureRequirement.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        ]
    }, function(obj) {
        $scope.form.ztec_manufacture_requirement_id = obj.m_id;
        getParentInfo();
        $scope.searchManufactureRequirement.close();
    })

    $scope.searchProductArrivedNotify = new BaseSearchModal({
        title: "Phiếu báo hàng về",
        ajax: {
            url: "{!! route('productArrivedNotify.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = $scope.form.type;
                d.status = 2;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        ]
    }, function(obj) {
        $scope.chooseNotify(obj.id);
    })

    $scope.chooseRequest = function(id) {
        $scope.form.product_export_request_id = id;
        getParentInfo();
    };

    $scope.searchProductExportRequest = new BaseSearchModal({
        title: "Phiếu yêu cầu xuất hàng",
        ajax: {
            url: "{!! route('productExportRequest.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                if ($scope.form.type == 3) {
                    d.type = 'index';
                    d.status = 5;
                    d.borrow_status = 2;
                    d.export_type = 3;
                } else if ($scope.form.type == 4) {
                    d.type = 'sale';
                } else if ($scope.form.type == 14) {
                    d.type = 'consignment';
                } else if ($scope.form.type == 99) {
                    d.type = 'other';
                }
            }
        },
        language: i18nDataTable,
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

    $scope.searchBorrowSellRequest = new BaseSearchModal({
        title: "Phiếu yêu cầu xuất bán hàng mượn",
        ajax: {
            url: "{!! route('borrowSellRequest.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'return';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_by', orderable: false, title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
        ]
    },
    function(obj) {
        $scope.chooseBorrowSellRequest(obj.id);
    });

    $scope.chooseBorrowSellRequest = function(id) {
        sendRequest({
            type: 'GET',
            url: "/admin/warehouse/borrow_sell_requests/" + id + "/getDataForReturn",
            success: function(response) {
                if (response.success) {
                    $scope.form.borrow_sell_request = response.data;
                    $('#searchBorrowSellRequest').modal('hide');
                } else toastr.warning(response.message);
            }
        }, $scope);
    };

    $scope.searchInlandProductArrivedNotify = new BaseSearchModal({
        title: "Phiếu báo hàng về",
        ajax: {
            url: "{!! route('inlandProductArrivedNotify.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'import';
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        ]
    }, function(obj) {
        $scope.chooseInlandProductArrivedNotify(obj.id);
    })

    $scope.chooseInlandProductArrivedNotify = function(id) {
        $scope.form.inland_product_arrived_notify_id = id;
        getParentInfo();
        $scope.searchInlandProductArrivedNotify.close();
    };

    $scope.searchRuleInlandProductArrivedNotify = new BaseSearchModal({
        title: "Phiếu báo hàng về",
        ajax: {
            url: "{!! route('ruleInlandProductArrivedNotify.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'import';
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        ]
    }, function(obj) {
        $scope.chooseRuleInlandProductArrivedNotify(obj.id);
    })

    $scope.chooseRuleInlandProductArrivedNotify = function(id) {
        $scope.form.rule_inland_product_arrived_notify_id = id;
        getParentInfo();
        $scope.searchRuleInlandProductArrivedNotify.close();
    };

})
</script>
@endsection
