@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu xuất kho: {{ $export->code }}
@endsection

@section('breadcrumb')
{{-- <div class="form-wizard-steps">
    <ul class="wizard-steps warehouse-wizard-steps">
        <li class="wizard-steps-item" data-target="#step1">
            <a href="#tab1" data-toggle="tab"> <span class="step">1</span> <span class="title">Dự kiến lấy hàng</span> </a>
        </li>
        <li data-target="#step2" class="wizard-steps-item">
            <a href="#tab2" data-toggle="tab"> <span class="step">2</span> <span class="title">Tạo phiếu lấy hàng</span> </a>
        </li>
        <li data-target="#step3" class="wizard-steps-item active">
            <a href="#tab3" data-toggle="tab"> <span class="step">3</span> <span class="title">Xuất kho</span>
            </a>
        </li>
    </ul>
    <div class="clearfix"></div>
</div> --}}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.warehouse_exports.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-info btn-cons" ng-click="printExpect()" ng-disabled="loading.submit || !form.can_export">
            <i ng-if="!loading.submit" class="fa fa-print"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            In dự kiến
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || !form.can_export">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit || !form.can_export">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Xuất
        </button>
        <a href="{{ route('warehouseExport.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.WarehouseExportLotDetail')
@include('partials.classes.warehouse.WarehouseExportLot')
@include('partials.classes.warehouse.WarehouseExportTabProduct')
@include('partials.classes.warehouse.WarehouseExportTab')
@include('partials.classes.warehouse.WarehouseExportArrangeDelivery')
@include('partials.classes.warehouse.WarehouseExportExecutor')
@include('partials.classes.warehouse.WarehouseExport')
<script>
let datatable;
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new WarehouseExport(@json($data), {mode: 'edit', scope: $scope});
    $scope.vehicles = @json(App\Model\Common\Vehicle::getForSelect());
    $scope.employees = @json($employees);
    $scope.types = EXPORT_TYPES;

    var searchPositionType = 'export';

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
                    url: "{{ route('warehouseExport.deleteFile', $export->id) }}",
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

    $scope.sendDataToServer = function(data) {
        $scope.loading.submit = true;
        $scope.$applyAsync();

        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseExport.update', $export->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseExport.index') }}?type=all";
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

    $scope.printExpect = function() {
        let data = $scope.form.submit_data;
        $scope.loading.submit = true;
        $scope.$applyAsync();
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseExport.printExpect', $export->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (typeof response == 'object') {
                    if (response.success) {
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                } else {
                    let newWindow = window.open("", "Dự kiến xuất kho", "");
                    newWindow.document.write(response);
                    newWindow.document.close();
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

    @include('partials.modals.js.selectPositionModalJs')
    @include('partials.modals.js.selectImportLotModalJs')
    @include('warehouse.warehouse_exports.formJs')


    $scope.updateStock($scope.form);
})
</script>
@endsection
