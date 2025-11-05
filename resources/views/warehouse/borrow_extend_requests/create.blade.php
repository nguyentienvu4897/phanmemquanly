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
Tạo phiếu yêu cầu gia hạn hàng mượn
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.borrow_extend_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi
        </button>
        <a href="{{ route('borrowExtendRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.BorrowExtendRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new BorrowExtendRequest({});

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('product_export_request_id')) {
        $scope.form.product_export_request_id = urlParams.get('product_export_request_id');
        getParentInfo();
    }

    function getParentInfo() {
        if (!$scope.form.product_export_request_id) return;
        $scope.form.products = null;
        sendRequest({
            type: 'GET',
            url: "/admin/warehouse/product_export_requests/" + $scope.form.product_export_request_id + "/getDataForBorrowExtend",
            success: function(response) {
                if (response.success) {
                    $scope.form.product_export_request = response.data;
                } else toastr.warning(response.message);
            }
        }, $scope);
    }

    $scope.getParentInfo = getParentInfo;

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('borrowExtendRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowExtendRequest.index') }}?type=all";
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

    @include('warehouse.borrow_extend_requests.formJs')

    $scope.searchProductExportRequest = new BaseSearchModal({
        title: "Phiếu yêu cầu xuất hàng",
        ajax: {
            url: "{!! route('productExportRequest.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'index';
                d.status = 5;
                d.borrow_status = 2;
                d.export_type = 3;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_by', title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
        ]
    }, function(obj) {
        $scope.chooseRequest(obj.id);
    })

    $scope.chooseRequest = function(id) {
        $scope.form.product_export_request_id = id;
        getParentInfo();
        $scope.searchProductExportRequest.close();
    };

})
</script>
@endsection
