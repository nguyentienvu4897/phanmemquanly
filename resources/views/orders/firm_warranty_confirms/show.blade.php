@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết Phiếu xác nhận bảo hành {{$object->code}}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.firm_warranty_confirms.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>

@include('orders.firm_warranty_confirms.partials.FirmWarrantyConfirmProductCost')
@include('orders.firm_warranty_confirms.partials.FirmWarrantyConfirmProductItem')
@include('orders.firm_warranty_confirms.partials.FirmWarrantyConfirmProduct')
@include('orders.firm_warranty_confirms.partials.FirmWarrantyConfirm')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.toggle = true;
    $scope.form = new FirmWarrantyConfirm(@json($data), {mode: 'show', scope: $scope})
    $scope.show = true;
    @include('orders.firm_warranty_confirms.formJs')

    $scope.approve = function() {
        $scope.loading.approve = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('firmWarrantyConfirm.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('firmWarrantyConfirm.index') }}?type=for-approved";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.approve = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.reject = function () {
        $scope.loading.approve = true;
        swal({
            title: "Xác nhận!",
            text: "Bạn có đồng ý từ chối nhận bảo hành không?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true,
            closeOnCancel: true
        }, function (isConfirm) {
            if (isConfirm) {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('firmWarrantyConfirm.reject', $object->id) }}",
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('firmWarrantyConfirm.index') }}?type=for-approved";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.approve = false;
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.approve = false;
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            } else {
                $scope.loading.approve = false;
            }
        })
    }


})
</script>
@endsection
