@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu yêu cầu lắp đặt, bàn giao {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairRequest">
    @include('customercare.assembly_requests.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('customercare.assembly_requests.AssemblyRequestDetail')
@include('customercare.assembly_requests.AssemblyRequest')
<script>
app.controller('WarrantyRepairRequest', function($scope, $http, $location, $sce) {
    $scope.show = true;
    $scope.form = new AssemblyRequest(@json($object), {scope: $scope, mode: 'show'});
    @include('customercare.assembly_requests.formJS')

    $scope.changeDepartmentApprove = function() {
        swal({
            title: "Chuyển duyệt",
            text: `Phiếu yêu cầu lắp đặt bàn giao, bạn đồng ý chuyển phòng tiếp nhận xử lý không?`,
            type: "warning",
            html: true,
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function (isConfirm) {
            if (isConfirm) {
                $("#changeApproverModal").modal('show');
            } else {
                $scope.loading.submit = false;
            }
            $scope.$apply();
        })
    };

    $scope.confirmChangeApprover = function() {
        let data = {};
        data.new_department_reception_id = $scope.new_department_reception_id;
        $scope.loading = true;

        const url = "{{ route('assemblyRequest.changeDepartmentApprove', $object->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('assemblyRequest.index') }}?type=all";
                    toastr.success('Thao tác thành công!');
                } else {
                    $scope.errors = response.errors;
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

    $scope.unApprove = function() {
        let data = {};
        data.status = 4;
        data.approve_comment = $scope.form.submit_data.approve_comment;
        $scope.loading = true;

        const url = "{{ route('assemblyRequest.unApprove', $object->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('assemblyRequest.index') }}";
                    toastr.success('Thao tác thành công!');
                } else {
                    $scope.errors = response.errors;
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
