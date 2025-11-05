@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Sửa phiếu yêu cầu nhập hàng: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.product_import_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button ng-if="(!((form.type == 4 || form.type == 9) && form.is_settlement))" type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <button ng-if="(form.type == 4 || form.type == 9) && form.is_settlement" type="button" class="btn btn-success btn-cons" ng-click="submit(10)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('productImportRequest.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.InlandImportCost')
@include('partials.classes.warehouse.ForeignImportCost')
@include('partials.classes.warehouse.ProductImportRequestTabProduct')
@include('partials.classes.warehouse.ProductImportRequestTab')
@include('partials.classes.warehouse.ProductImportRequestDetail')
@include('partials.classes.warehouse.ProductImportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = IMPORT_TYPES;
    $scope.loading = {};
    $scope.form = new ProductImportRequest(@json($data));
    $scope.suppliers = @json($suppliers);
    $scope.warehouses = @json($warehouses);

    @include('partials.modals.js.searchProductJs')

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
                    url: "{{ route('productImportRequest.deleteFile', $data['id']) }}",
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

    $scope.addProduct = function(product) {
        if ($scope.form.products.find(val => val.product_id == product.id)) {
            toastr.warning('Hàng hóa đã được chọn');
            return;
        }
        sendRequest({
            type: 'GET',
            url: `/admin/products/${product.id}/getData`,
            success: function(response) {
                if (response.success) {
                    $scope.form.addProduct(response.data);
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    };

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $scope.form.inland_costs.forEach((val, index) => {
            if (val._file_name) data.append(`inland_costs[${index}][attachment]`, $('#inland_document' + index).get(0).files[0]);
        });
        $scope.form.foreign_costs.forEach((val, index) => {
            if (val._file_name) data.append(`foreign_costs[${index}][attachment]`, $('#foreign_document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('productImportRequest.update', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productImportRequest.all') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;

                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    @include('warehouse.product_import_requests.formJs')
})
</script>
@endsection
