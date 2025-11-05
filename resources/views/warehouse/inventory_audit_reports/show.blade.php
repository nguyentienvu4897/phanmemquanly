@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Biên bản xử lý hàng sau kiểm kê hàng hóa {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.inventory_audit_reports.form')
    <hr>

    <div class="text-right">
        @if(isset($object) && $object->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="approve()" ng-disabled="loading.submit || form.details.length == 0">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        @endif
        <a href="{{ route('inventoryAuditReport.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('warehouse.inventory_audit_reports.partials.InventoryAuditReportDetail')
@include('warehouse.inventory_audit_reports.partials.InventoryAuditReport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.show = true;
    $scope.loading = {};
    $scope.form = new InventoryAuditReport(@json($data), {mode: 'show', scope: $scope});
    @include('warehouse.inventory_audit_reports.formJs')
    $scope.getFileName = getFileName;

    $scope.approve = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('inventoryAuditReport.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inventoryAuditReport.index') }}";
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
