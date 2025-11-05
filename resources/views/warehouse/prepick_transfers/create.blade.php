@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Điều chuyển hàng giữ
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.prepick_transfers.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || form.same_transfer">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit || form.same_transfer">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi & Làm tiếp
        </button>
        <a href="{{ route('prepickTransfer.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
    @include('partials.modals.searchProduct')
    @include('partials.modals.searchPrepickDetail')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.PrepickTransfer')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new PrepickTransfer({});
    $scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
    $scope.employees = EMPLOYEES;
    $scope.customers = @json(App\Model\Sale\Customer::getForSelect());

    $scope.submit = function(status = 1) {
        let data = $scope.form.submit_data;
        $scope.loading.submit = true;
        $scope.$applyAsync();
        $.ajax({
            type: 'POST',
            url: "{{ route('prepickTransfer.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    if (status == 3) window.location.href = "{{ route('prepickTransfer.index') }}";
                    else {
                        $scope.form = new PrepickTransfer({});
                        $scope.form.warehouse_id = '';
                        $scope.form.to_customer_id = '';
                        $scope.form.from_employee_id = '';
                        $scope.form.to_employee_id = '';
                        triggerSelect2();
                    }
                    $scope.errors = {};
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

    @include('partials.modals.js.searchProductJs')
    @include('partials.modals.js.searchPrepickDetailJs')

    $scope.choosePrepickDetail = function() {
        searchPrepickDetailCustomQuery = {
            employee_id: $scope.form.from_employee_id,
            warehouse_id: $scope.form.warehouse_id,
            product_id: $scope.form.product.id,
        }
        $scope.searchPrepickDetail();
    }

    $scope.selectPrepickDetail = function(detail) {
        $('#searchPrepickDetail').modal('hide');
        $scope.form.prepick_stock_detail = detail;
        $scope.$applyAsync();
    }

    $scope.addProduct = function(product) {
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.product = response.data;
                    $('#searchProduct').modal('hide');
                }
            }
        }, $scope);
    };

})
</script>
@endsection
