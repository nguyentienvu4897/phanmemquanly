@extends('layouts.app')

@section('css')
@endsection

@section('title')
Sửa khoang
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.spaces.form')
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
    $scope.form = @json($space);
    $scope.loading = {};
    $scope.arrayInclude = arrayInclude;
    @include('warehouse.warehouseLevel')

    $scope.submit = function() {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('space.update', $space->id) }}",
            headers: {
                'X-CSRF-TOKEN': '{!! csrf_token() !!}'
            },
            data: $scope.form,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('space.index') }}";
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
})
</script>
@endsection
