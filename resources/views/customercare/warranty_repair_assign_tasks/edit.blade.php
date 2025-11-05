@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Chỉnh sửa phiếu giao việc {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairHandleRequest">
    @include('customercare.warranty_repair_assign_tasks.form')
    @include('partials.classes.customercare.OpenMapModal')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('customercare.warranty_repair_assign_tasks.WrAssignTask')
<script>
app.controller('WarrantyRepairHandleRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.form = new WrAssignTask(@json($object), {scope: $scope, mode: 'edit'});

    @include('customercare.warranty_repair_assign_tasks.formJS')
    $scope.getDataExecutor();

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.loading = true;

        const url = "{{ route('WrAssignTasks.update', $object->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('WrAssignTasks.index') }}?type=all";
                    toastr.success('Chỉnh sửa phiếu giao việc thành công!');
                } else {
                    $scope.errors = response.errors;
                    $scope.hasErr = true;
                    toastr.warning(response.message);
                    $scope.loading = false;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading = false;
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
