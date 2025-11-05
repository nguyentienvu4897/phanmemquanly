@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu xuất lại
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Chọn phiếu nhập kho</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group mb-0">
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="button" ng-click="searchWarehouseImport.open()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                    <input type="text" class="form-control" placeholder="Phiếu nhập kho..."
                                        value="<% form.warehouse_import.code %>" disabled>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['warehouse_import_id']">
                                    <strong><% errors['warehouse_import_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người lập</label>
                                <input class="form-control" ng-value="form.warehouse_import.employee_create.info.fullname" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người giao hàng</label>
                                <input type="text" class="form-control" ng-value="form.warehouse_import.shipper" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['note']">
                                    <strong><% errors['note'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                               role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                               ng-class="{'active': form.active_product == $index}" >
                                <% tab.name %>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.warehouse_import.id">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">Mã hàng hóa</th>
                                    <th rowspan="2">Thương hiệu</th>
                                    <th rowspan="2">Đơn vị tính</th>
                                    <th rowspan="2">Tổng SL</th>
                                    <th colspan="3">Chi tiết</th>
                                </tr>
                                <tr>
                                    <th>Vị trí</th>
                                    <th>SL</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products">
                                        <td rowspan="<% product.rowspan_show %>"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan_show %>"><% product.product_name %></td>
                                        <td rowspan="<% product.rowspan_show %>"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan_show %>"><% product.code %></td>
                                        <td rowspan="<% product.rowspan_show %>"><% product.brand_name %></td>
                                        <td rowspan="<% product.rowspan_show %>"><% product.unit_name %></td>
                                        <td rowspan="<% product.rowspan_show %>" class="text-center"><% product.qty %></td>
                                        <td colspan="3" class="p-0"></td>
                                    </tr>
                                    <tr ng-repeat="d in product.details">
                                        <td><% d.position.code %></td>
                                        <td class="text-center"><% d.qty %></td>
                                    </tr>
                                    <tr ng-repeat-end>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                            <table class="table table-bordered no-more-tables table-head-border table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>Đơn vị tính</th>
                                    <th>SL</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products">
                                    <td><% $index + 1 %></td>
                                    <td><% product.contract_product.product_name %></td>
                                    <td><% product.contract_product.model_name %></td>
                                    <td><% product.contract_product.code %></td>
                                    <td><% product.contract_product.brand_name %></td>
                                    <td><% product.contract_product.unit_name %></td>
                                    <td class="text-center"><% product.qty | number %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div ng-if="!form.warehouse_import.id">Chưa chọn phiếu nhập kho</div>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['lots']">
                        <strong><% errors['lots'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Xuất lại
        </button>
        <a href="{{ route('warehouseExport.index') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.WarehouseReExportLotDetail')
@include('partials.classes.warehouse.WarehouseReExportLot')
@include('partials.classes.warehouse.WarehouseImportTabProduct')
@include('partials.classes.warehouse.WarehouseImportTab')
@include('partials.classes.warehouse.WarehouseReExport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new WarehouseReExport({}, 'init');
    $scope.employees = @json($employees);

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('warehouse_import_id')) {
        $scope.form.warehouse_import.id = urlParams.get('warehouse_import_id');
    }

    getParentInfo();

    function getParentInfo() {
        if (!$scope.form.warehouse_import || !$scope.form.warehouse_import.id) return;
        $scope.form.products = null;
        sendRequest({
            type: 'GET',
            url: "/admin/warehouse/warehouse_imports/" + $scope.form.warehouse_import.id + "/getDataForReExport",
            success: function(response) {
                if (response.success) {
                    $scope.form.warehouse_import = response.data;
                    $("#searchRequest").modal('hide');
                }
            }
        }, $scope);
    }

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseReExport.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseReExport.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.chooseRequest = function(id) {
        $scope.form.warehouse_import.id = id;
        getParentInfo();
    };

    $scope.searchWarehouseImport = new BaseSearchModal({
        title: "Phiếu nhập kho",
        ajax: {
            url: "{!! route('warehouseImport.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'reexport';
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
})
</script>
@endsection
