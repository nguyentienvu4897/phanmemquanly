@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu tổng hợp chi phí nhập khẩu: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.order_import_requests.form')


    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="reject()">
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            Không duyệt
        </button>
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="approve()">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            Duyệt
        </button>
        @endIf
        @if ($object->canEdit())
        <a href="{{ route('orderImportRequest.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('orderImportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.InlandImportCost')
@include('partials.classes.warehouse.ForeignImportCostNotTax')
@include('partials.classes.warehouse.ForeignImportCost')
@include('partials.classes.warehouse.OrderImportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.show = true;
    $scope.form = new OrderImportRequest(@json($data), {mode: 'show', scope: $scope});
    @include('warehouse.order_import_requests.formJs')

    $scope.getFileName = getFileName;

    $scope.approve = function() {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('orderImportRequest.approve', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.form.comment,
                account_cost_id: $scope.form.account_cost_id
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('orderImportRequest.index') }}?type=approve";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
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

    $scope.reject = function() {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('orderImportRequest.reject', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.form.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('orderImportRequest.index') }}?type=approve";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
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
