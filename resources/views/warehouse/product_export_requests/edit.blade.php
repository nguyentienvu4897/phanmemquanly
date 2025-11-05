@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Sửa phiếu yêu cầu xuất hàng: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.product_export_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit || !form.can_submit" ng-if="form.type != 3">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(10)" ng-disabled="loading.submit || !form.can_submit" ng-if="form.type == 3">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('productExportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.ContractPaymentInfo')
@include('partials.classes.warehouse.ProductExportRequestDetailPromoGroupOption')
@include('partials.classes.warehouse.ProductExportRequestDetailPromoGroup')
@include('partials.classes.warehouse.ProductExportRequestDetail')
@include('partials.classes.warehouse.ProductExportRequestAccessory')
@include('partials.classes.warehouse.ProductExportRequestComboGroupOptionProduct')
@include('partials.classes.warehouse.ProductExportRequestComboGroupOption')
@include('partials.classes.warehouse.ProductExportRequestComboGroup')
@include('partials.classes.warehouse.ProductExportRequestComboProduct')
@include('partials.classes.warehouse.ProductExportRequestCombo')
@include('partials.classes.warehouse.ProductExportRequestTabProduct')
@include('partials.classes.warehouse.ProductExportRequestTab')
@include('partials.classes.warehouse.ProductExportRequest')

<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = EXPORT_TYPES;
    $scope.loading = {};
    $scope.quotations = {};
    $scope.has_checkbox_all = true;
    $scope.form = new ProductExportRequest(@json($data), 'edit');
    console.log( $scope.form);
    $scope.deleteFile = function(file) {
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc chắn muốn xóa file này?`,
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                sendRequest({
                    type: 'POST',
                    url: "{{ route('productExportRequest.deleteFile', $data['id']) }}",
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.attachments = response.data.attachments;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }
        })
    }
    // tham số có cho phép kiểm tra xuất hàng vượt giới hạn
    $scope.submit = function(status = 3, check_over_limit_export = true, type_over_limit_export = '') {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data.check_over_limit_export = check_over_limit_export;
        data.type_over_limit_export = type_over_limit_export;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('productExportRequest.update', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productExportRequest.index') }}?type=all";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    if (response.type == 'change-price') {
                        $scope.form.product_change_price = response.errors;
                    }
                    if (response.type == 'over_limit_export_customer' || response.type == 'over_limit_export_employee') {
                        swal({
                            title: "Xác nhận!",
                            text: response.message,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $scope.submit(10, false, response.type == 'over_limit_export_customer' ? 'customer' : 'employee');
                            }
                        })
                    }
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

    @include('warehouse.product_export_requests.formJs')

    $scope.updateStock($scope.form);
    $scope.updateStockCombo($scope.form);
})
</script>
@endsection
