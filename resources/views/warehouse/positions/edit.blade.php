@extends('layouts.app')

@section('css')
@endsection

@section('title')
Sửa vị trí
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.positions.form')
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
    $scope.form = @json($position);
    if (!$scope.form.space_id) $scope.form.type = 2;
    else $scope.form.type = 1;
    $scope.loading = {};
    $scope.arrayInclude = arrayInclude;
    @include('warehouse.warehouseLevel')

    $scope.submit = function() {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('position.update', $position->id) }}",
            headers: {
                'X-CSRF-TOKEN': '{!! csrf_token() !!}'
            },
            data: $scope.form,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('position.index') }}";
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
