@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
PHIẾU XỬ LÝ HÀNG THIẾU NHẬP KHO
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('inventory.discrepancy.form')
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
    $scope.form = new InventoryDiscrepancyHandlingImport({}, {mode:'create', scope: $scope});
    $scope.supplies = @json($supplies);
    $scope.supplier_requests = @json($supplier_request);
    $scope.insurance_requests = @json($insurance_request);
    $scope.status = {{ $status }};
    @include('inventory.discrepancy.formJs')
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('exc_shortage_warehouse_import_id')) {
        $scope.form.exc_shortage_warehouse_import_id = urlParams.get('exc_shortage_warehouse_import_id');
        $scope.addQuotationParent($scope.form.exc_shortage_warehouse_import_id);
    }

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
            url: "{{ route('inventory.discrepancy.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "/admin/inventory/discrepancy";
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
