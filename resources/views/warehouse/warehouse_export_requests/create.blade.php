@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu đề nghị xuất kho
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.warehouse_export_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || !form.can_export">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit || !form.can_export">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('warehouseExportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.SplitExportRequestProductRecipe')
@include('partials.classes.warehouse.SplitExportRequestProduct')
@include('partials.classes.warehouse.SplitExportRequest')
@include('partials.classes.warehouse.JoinExportRequestProductRecipe')
@include('partials.classes.warehouse.JoinExportRequestProduct')
@include('partials.classes.warehouse.JoinExportRequest')
@include('partials.classes.warehouse.WarehouseExportRequestDetailAccounting')
@include('partials.classes.warehouse.WarehouseExportRequestDetail')
@include('partials.classes.warehouse.WarehouseExportRequestAccessory')
@include('partials.classes.warehouse.WarehouseExportRequestTabProduct')
@include('partials.classes.warehouse.WarehouseExportRequestTab')
@include('partials.classes.warehouse.WarehouseExportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.types = EXPORT_TYPES;
    $scope.form = new WarehouseExportRequest({}, {mode: 'create', scope: $scope});

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('product_export_request_id')) {
        $scope.form.parent.id = urlParams.get('product_export_request_id');
    } else if (urlParams.get('join_export_request_id')) {
        $scope.form.type = 9;
        $scope.form.join_export_request_id = urlParams.get('join_export_request_id');
    } else if (urlParams.get('split_export_request_id')) {
        $scope.form.type = 10;
        $scope.form.split_export_request_id = urlParams.get('split_export_request_id');
    }

    getParentInfo();

    function getParentInfo() {
        if ($scope.form.type == 9) {
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/join_export_requests/" + $scope.form.join_export_request_id + "/getDataForWarehouseExportRequest",
                success: function(response) {
                    if (response.success) {
                        $scope.form.join_export_request = response.data;
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        } else if ($scope.form.type == 10) {
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/split_export_requests/" + $scope.form.split_export_request_id + "/getDataForWarehouseExportRequest",
                success: function(response) {
                    if (response.success) {
                        $scope.form.split_export_request = response.data;
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        } else {
            if (!$scope.form.parent || !$scope.form.parent.id) return;
            $scope.form.products = null;
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/product_export_requests/" + $scope.form.parent.id + "/getDataForWarehouseExportRequest",
                success: function(response) {
                    if (response.success) {
                        $scope.form.parent = response.data;
                        $("#searchProductExportRequest").modal('hide');
                        $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect()).filter(val => val.warehouse_id == $scope.form.warehouse_id);
                        $scope.updateStock($scope.form);
                    }
                }
            }, $scope);
        }
    }

    $scope.clearParent = function() {
        $scope.form.clearParent();
    };

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseExportRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseExportRequest.index') }}?type=all";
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
        $scope.form.parent.id = id;
        getParentInfo();
    };

    @include('warehouse.warehouse_export_requests.formJs')

    $scope.searchProductExportRequest = new BaseSearchModal({
        title: "Phiếu yêu cầu xuất hàng",
        ajax: {
            url: "{!! route('productExportRequest.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'accounting';
                d.status = 2;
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
