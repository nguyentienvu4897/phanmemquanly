@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Nhập lại cho phiếu: {{ $import->code }}
@endsection

@section('breadcrumb')
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.warehouse_imports.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Nhập
        </button>
        <a href="{{ route('warehouseImport.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@include('partials.sale.createDeliveryTrip')
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.ActivityDeliveryTrip')
@include('partials.classes.warehouse.WarehouseImportLotDetail')
@include('partials.classes.warehouse.WarehouseImportLot')
@include('partials.classes.warehouse.WarehouseImportTabProduct')
@include('partials.classes.warehouse.WarehouseImportTab')
@include('partials.classes.warehouse.WarehouseImportArrangeDelivery')
@include('partials.classes.warehouse.WarehouseImportExecutor')
@include('partials.classes.warehouse.WarehouseImport')
<script>
var datatable;
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new WarehouseImport(@json($data), {mode:'init', scope: $scope});
    var searchPositionType = 'import';
    $scope.arrangeDeliveries = @json($arrangeDeliveries);
    $scope.supplies = @json($supplies);

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseImport.reImportStore', $import->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseImport.index') }}";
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

    $scope.addition_attachments = [];

    $scope.addFile = function() {
        if (!$scope.addition_attachments) $scope.addition_attachments = [];
        $scope.addition_attachments.push({});
    }

    $scope.removeFile = function(index) {
        $scope.addition_attachments.splice(index, 1);
    }

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.addition_attachments[index].name = filename;
        $scope.$apply();
    })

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
                    url: "{{ route('warehouseImport.deleteFile', $import->id) }}",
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

    @include('partials.modals.js.selectPositionModalJs')
    @include('warehouse.warehouse_imports.formJs')
})
</script>
@endsection
