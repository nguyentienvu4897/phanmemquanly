@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
</style>
@endsection

@section('title')
Lập tờ khai hải quan nháp
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.custom_declarations.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button ng-if="!form.need_split" type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <button ng-if="form.need_split" type="button" class="btn btn-success btn-cons" ng-click="submit(7)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Tách
        </button>
        <a href="{{ route('customDeclaration.index') }}?type=all" class="btn btn-danger btn-cons">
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

@include('warehouse.custom_declarations.partials.CustomDeclarationCost')
@include('warehouse.custom_declarations.partials.CustomDeclarationProduct')
@include('warehouse.custom_declarations.partials.CustomDeclaration')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new CustomDeclaration({}, {mode: 'create', scope: $scope});

    @include('warehouse.custom_declarations.formJs')

    const urlParams = new URLSearchParams(window.location.search);



    if (urlParams.get('invoice2_id')) {
        $scope.invoice2_id = urlParams.get('invoice2_id')
    }

    getParentInfo();

    function getParentInfo() {
        if (!$scope.invoice2_id) return;
        $scope.form.products = null;
        sendRequest({
            type: 'GET',
            url: "/admin/orders/invoice2/" + $scope.invoice2_id + "/getForCustomDeclaration",
            success: function(response) {
                if (response.success) {
                    $scope.form.invoice2 = response.data;
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }

    $scope.getParentInfo = getParentInfo;

    $scope.chooseInvoice2 = function(id) {
        $scope.invoice2_id = id;
        getParentInfo();
        $scope.searchInvoice2.close();
    };

    $scope.searchInvoice2 = new BaseSearchModal({
        title: "Invoice",
        ajax: {
            url: "{!! route('invoice2.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d._type = 'for-custom-declaration';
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
    if (urlParams.get('copy_id')) {
        $scope.copy_id = urlParams.get('copy_id');
        sendRequest({
            type: 'GET',
            url: `/admin/orders/custom_declarations/${$scope.copy_id}/getDataCopy`,
            success: function(response) {
                if (response.success) {
                    $scope.form = new CustomDeclaration(response.data, {mode: 'create', scope: $scope});
                    $scope.form.copy_id = $scope.copy_id;
                    $scope.disabled = true;
                    $('.revenue_unit').val($scope.form.revenue_unit_id).trigger('change');
                    triggerSelect2();
                } else {
                    toastr.warning(response.message);
                }
            },
        }, $scope);
    }


    $scope.submit = function(status = 1) {
        // thông báo số lượng vượt quy định
        if (status == 2 && $scope.form.products.length > $scope.company.number_product_custom_declaration) {
            swal({
                title: "Xác nhận!",
                text: `Số lượng hàng vượt quá số lượng cấu hình nếu tiếp tục hệ thống sẽ tự động tách phiếu. Bạn có muốn tiếp tục?`,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $scope.sendSubmit(status);
                }
            })
        } else {
            $scope.sendSubmit(status);
        }
    }

    $scope.sendSubmit = function(status = 1) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $scope.form.foreign_costs.forEach((val, index) => {
            if (val._file_name) data.append(`foreign_costs[${index}][attachment]`, $('#foreign_document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('customDeclaration.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('customDeclaration.index') }}?type=all";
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
