@extends('layouts.app')

@section('css')
@endsection

@section('title')
Tạo xe
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.vehicles.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('vehicle.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script>
app.controller('Common', function($scope) {
    $scope.loading = {};
    $scope.form = {};
    $scope.form.is_tanphat = false;
    $scope.drivers = @json(\App\Model\Common\Drive::select(['id', 'name'])->get());
    $scope.company_drivers = @json(\App\Model\Common\EmployeeInfo::getForSelect());
    $scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
    $scope.arrayInclude = arrayInclude;
    @include('common.vehicles.formJs')

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form;
        $.ajax({
            type: 'POST',
            url: "{{ route('vehicle.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('vehicle.index') }}";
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
