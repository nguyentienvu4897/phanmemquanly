@extends('layouts.app')

@section('css')
@endsection

@section('title')
Sao chép công thức vận chuyển
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.tanphat_deliveries.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('tanPhatDelivery.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
@include('partials.classes.common.TanPhatDelivery')
<script>
app.controller('Common', function($scope) {
    $scope.loading = {};
    $scope.form = new TanPhatDelivery(@json($object));
    $scope.form.id = null;
    $scope.form.warehouses = $scope.form.warehouses.map(val => val.id)
    $scope.arrayInclude = arrayInclude;
    @include('common.tanphat_deliveries.formJs')
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('tanPhatDelivery.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('tanPhatDelivery.index') }}";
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
