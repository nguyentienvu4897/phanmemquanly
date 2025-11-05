@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu đề nghị nhập kho
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.warehouse_import_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('warehouseImportRequest.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.WarehouseImportRequestTabProduct')
@include('partials.classes.warehouse.WarehouseImportRequestTab')
@include('partials.classes.warehouse.WarehouseImportRequestDetailAccWarehouse')
@include('partials.classes.warehouse.WarehouseImportRequestDetail')
@include('partials.classes.warehouse.WarehouseImportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new WarehouseImportRequest({
        warehouses: @json($warehouses)
    });
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('product_import_request_id')) {
        $scope.form.product_import_request.id = urlParams.get('product_import_request_id');
    }

    getParentInfo();

    function getParentInfo() {
        if (!$scope.form.product_import_request || !$scope.form.product_import_request.id) return;
        $scope.form.products = null;
        sendRequest({
            type: 'GET',
            url: "/admin/warehouse/product_import_requests/" + $scope.form.product_import_request.id + "/getDataForWarehouseImportRequest",
            success: function(response) {
                if (response.success) {
                    $scope.form.product_import_request = response.data;
                    $("#searchRequest").modal('hide');
                    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect()).filter(val => val.warehouse_id == $scope.form.warehouse_id);
                }
            }
        }, $scope);
    }


    $scope.clearParent = function() {
        $scope.form.clearParent();
    };

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseImportRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseImportRequest.all') }}";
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
        $scope.form.product_import_request.id = id;
        getParentInfo();
    };

    $scope.searchProductImportRequest = new BaseSearchModal({
        title: "Phiếu yêu cầu nhập hàng",
        ajax: {
            url: "{!! route('productImportRequest.searchData') !!}",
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
