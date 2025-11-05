@extends('layouts.app')

@section('css')
@endsection

@section('title')
Sửa kho
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.accounting_warehouses.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('accounting_warehouses.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.employees = @json($employees);
    $scope.companies = @json($companies);
    $scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
    $scope.arrayInclude = arrayInclude;
    $scope.form = @json($warehouse);
    $scope.form.accountants = $scope.form.accountants.map(val => val.id);
    $scope.statuses = @json(App\Model\Warehouse\AccountingWarehouse::STATUSES);
    $scope.submit = function() {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('accounting_warehouses.update', $warehouse->id) }}",
            headers: {
                'X-CSRF-TOKEN': '{!! csrf_token() !!}'
            },
            data: {...$scope.form, is_import_export_direct : ($scope.form.is_import_export_direct ? 1 : 0)},
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('accounting_warehouses.index') }}";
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
})
</script>
@endsection
