@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu nhập kết quả {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairRequest">
    @include('customercare.warranty_repair_import_results.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('customercare.warranty_repair_import_results.WrImportResult')
<script>
app.controller('WarrantyRepairRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.show = true;
    $scope.form = new WrImportResult(@json($object), {scope: $scope, mode: 'show'});
    $wr_assign_task = @json($wr_assign_task);
    $scope.form.wr_assign_task_timesheet = $wr_assign_task.timesheets;

    @include('customercare.warranty_repair_import_results.formJS')

    $scope.reject = function () {
        $scope.loading = true;
        const url = "{{ route('WrImportResults.reject', $object->id) }}";
        sendRequest({
            type: 'GET',
            url: url,
            data: {
                approve_comment: $scope.form.approve_comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('WrImportResults.index') }}?type=all";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading = false;
                }
            },
            error: function () {
                $scope.loading = false;
                toastr.error('Đã có lỗi xảy ra');
            },
        }, $scope)
    }
})
</script>
@endsection
