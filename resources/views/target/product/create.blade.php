@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
<style>
    #search-product-table tr {
        cursor: pointer;
    }
    #search-product-table_wrapper .row:first-child {
        display: none;
    }

    .col-bold {
        border-bottom: 2px solid #d5a5a5 !important;
    }

    .modal-company {
        z-index: 9998 !important;
    }

    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 6 !important;
    }

    .basic-table .head-col-1 {
            min-width: 50px;
            position: sticky;
            left: 0;
            z-index: 5;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
    }

    .basic-table .head-col-2 {
        position: sticky;
        left: 50px;
        z-index: 5;
        box-shadow: 1 0 0 0;
        background-color: #fafafa;
    }

    .basic-table .head-col-3 {
        position: sticky;
        left: 130px;
        z-index: 5;
        box-shadow: 0 0 0 0;
        background-color: #fafafa;
    }
    .custom-text-wrap {
        text-wrap: inherit !important;
    }
</style>
@endsection

@section('title')
    TẠO PHIẾU GIAO CHỈ TIÊU PHÁT TRIỂN SẢN PHẨM
@endsection

@section('content')
<div ng-controller="Target">
    @include('target.product.form')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('target.product.partials.TargetDevelopProductDetail')
@include('target.product.partials.TargetDevelopProduct')

<script>
app.controller('Target', function($scope, $http, $location, $sce) {
    $scope.form = new TargetDevelopProduct({}, {mode: 'create', scope: $scope});
    $scope.has_checkbox_all = true;
    @include('target.product.formJs')

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('targetDevelopProduct.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('targetDevelopProduct.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    if ($scope.errors) {
                        $scope.errors.employees = ["bắt buộc nhập"];
                    }
                }
            },
            error: function(err) {
                $scope.loading.submit = false;
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.cancel = function(obj) {
        swal({
            title: "Dữ liệu khách hàng sẽ bị xóa nếu bạn nhấn xác nhận. Nếu muốn giữ lại hãy nhấn lưu!",
            text: "Bạn có chắc chắn muốn xóa?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true,
            allowOutsideClick: true
        }, function(isConfirm) {
            if (isConfirm) {
                for (var index in  $scope.detail.total_number) {
                    $scope.detail.total_number[index].parent.department_detail = [];
                    break;
                }
                $scope.detail.pd.department_detail = [];
                toastr.warning("Dữ liệu khách hàng lưu tạm đã xoá");
                $('#modal-detail').modal('hide');
                $scope.$applyAsync();
            }
        })
        // for (var index in  $scope.detail.total_number) {
        //     $scope.detail.total_number[index].parent.department_detail = [];
        //     break;
        // }
        // toastr.warning("Dữ liệu khách hàng lưu tạm đã bị xoá");
    }


})
</script>
@endsection
