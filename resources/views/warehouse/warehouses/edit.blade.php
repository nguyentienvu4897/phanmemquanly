@extends('layouts.app')

@section('css')
@endsection

@section('title')
Sửa kho
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.warehouses.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('warehouse.index') }}" class="btn btn-danger btn-cons">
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
    $scope.groups = @json($groups);
    $scope.warehouse_types = WAREHOUSE_TYPES;
    $scope.form = @json($warehouse);
    $scope.form.num_houses = $scope.form.houses.length;
    $scope.form.stockers = $scope.form.stockers.map(val => val.id);
    $scope.statuses = @json(App\Model\Warehouse\Warehouse::STATUSES);
    $scope.arrayInclude = arrayInclude;

    $scope.submit = function() {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouse.update', $warehouse->id) }}",
            headers: {
                'X-CSRF-TOKEN': '{!! csrf_token() !!}'
            },
            data: $scope.form,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouse.index') }}";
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
