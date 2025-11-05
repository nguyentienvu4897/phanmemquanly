@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
CHI TIẾT PHIẾU XỬ LÝ HÀNG THIẾU NHẬP KHO: {{ $objects['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('inventory.discrepancy.form_show')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.warehouse.InventoryDiscrepancyHandlingImportProduct')
@include('partials.classes.warehouse.InventoryDiscrepancyHandlingImport')
@include('partials.classes.warehouse.InventoryDiscrepancyHandlingImportProductInsuranceRequest')
@include('partials.classes.warehouse.InventoryDiscrepancyHandlingImportProductSupplierRequest')
@include('partials.classes.warehouse.InventoryDiscrepancyHandlingImportProductInsuranceProcess')
@include('partials.classes.warehouse.InventoryDiscrepancyHandlingImportProductSupplierProcess')
<script>
var datatable;
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new InventoryDiscrepancyHandlingImport(@json($objects), {mode:'edit', scope: $scope});
    $scope.supplies = @json($supplies);
    $scope.supplier_requests = @json($supplier_request);
    $scope.insurance_requests = @json($insurance_request);
    $scope.status = {{ $status }};
    $scope.isEdit = true;
    $scope.isShow = true;
    @include('inventory.discrepancy.formJs')
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('exc_shortage_warehouse_import_id')) {
        $scope.form.exc_shortage_warehouse_import_id = urlParams.get('exc_shortage_warehouse_import_id');
        $scope.addQuotationParent($scope.form.exc_shortage_warehouse_import_id);
    }

    $scope.submit = function(status) {
        let data = {
            status: status,
            approve_comment: $scope.form.approve_comment,
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('inventory.discrepancy.approve', $objects->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inventory.discrepancy.forApprove') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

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
                    url: "{{ route('inventory.discrepancy.deleteFile', $objects['id']) }}",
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
                    },
                }, $scope);
            }
        })
    }
})
</script>
@endsection
