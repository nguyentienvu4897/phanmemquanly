@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Phiếu tổng hợp chi phí nhập khẩu: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.order_import_requests.form')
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
            Lưu & Gửi
        </button>
        <a href="{{ route('orderImportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.ForeignImportCostNotTax')
@include('partials.classes.warehouse.ForeignImportCost')
@include('partials.classes.warehouse.OrderImportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new OrderImportRequest(@json($data), {mode: 'edit', scope: $scope});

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
                    url: "{{ route('orderImportRequest.deleteFile', $data['id']) }}",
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
        $scope.form.foreign_costs_not_tax.forEach((val, index) => {
            if (val._file_name) data.append(`foreign_costs_not_tax[${index}][attachment]`, $('#foreign_not_tax_document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('orderImportRequest.update', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('orderImportRequest.index') }}?type=all";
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

    @include('warehouse.order_import_requests.formJs')

    function getParentInfo() {
        if (!$scope.form.invoice2_id) return;
        $scope.form.products = null;
        sendRequest({
            type: 'GET',
            url: "/admin/orders/invoice2/" + $scope.form.invoice2_id + "/getDataForImport",
            success: function(response) {
                if (response.success) {
                    $scope.form.invoice2 = response.data;
                    $scope.form.warehouse_id = response.data.warehouse_id;
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }

    $scope.getParentInfo = getParentInfo;

    $scope.chooseInvoice2 = function(id) {
        $scope.form.invoice2_id = id;
        getParentInfo();
        $scope.searchInvoice2.close();
    };

    $scope.searchInvoice2 = new BaseSearchModal({
        title: "Invoice",
        ajax: {
            url: "{!! route('invoice2.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'index';
                d.status = 5;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
        ]
    }, function(obj) {
        $scope.chooseInvoice2(obj.id);
    })
})
</script>
@endsection
