@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Tờ khai hải quan nháp: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.custom_declarations.form')
    @if ($object->canApprove() || $object->canCancel())
    <div class="card">
        <div class="card-header">
            <h4>Ghi chú duyệt</h4>
        </div>
        <div class="card-block">
            <div class="form-group">
                <textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['comment'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
    @else
    <div class="card" ng-if="form.comment">
        <div class="card-header">
            <h4>Ghi chú duyệt</h4>
        </div>
        <div class="card-block">
            <div class="form-group">
                <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
            </div>
        </div>
    </div>
    @endIf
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
        <a href="{{ route('customDeclaration.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        @if ($object->canCancel())
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="cancel(1)">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            Hủy (Không hoàn thuế)
        </button>
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="cancel(2)">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            Hủy (Có hoàn thuế)
        </button>
        @endIf

        @if ($object->canReturnTax())
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="returnTax()">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            Hoàn thuế
        </button>
        @endIf

        <a href="{{ route('customDeclaration.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('warehouse.custom_declarations.partials.CustomDeclarationCost')
@include('warehouse.custom_declarations.partials.CustomDeclarationProduct')
@include('warehouse.custom_declarations.partials.CustomDeclaration')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new CustomDeclaration(@json($data), {mode: 'show', scope: $scope});
    $scope.show = true;
    @include('warehouse.custom_declarations.formJs')
    // $scope.changeRevenueUnit();
    $scope.getFileName = getFileName;

    $scope.approve = function() {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('customDeclaration.approve', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.form.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('customDeclaration.index') }}?type=approve";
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
            url: "{{ route('customDeclaration.reject', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.form.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('customDeclaration.index') }}?type=approve";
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

    $scope.cancel = function(status_cancel = 1) {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('customDeclaration.cancel', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                status_cancel: status_cancel,
                comment: $scope.form.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('customDeclaration.index') }}?type=all";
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

    $scope.returnTax = function() {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('customDeclaration.returnTax', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('customDeclaration.index') }}?type=all";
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
