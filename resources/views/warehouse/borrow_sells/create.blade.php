@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu xuất bán hàng mượn
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.borrow_sells.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <a href="{{ route('borrowSell.index') }}?_type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.BorrowSellProductDetail')
@include('partials.classes.warehouse.BorrowSellProduct')
@include('partials.classes.warehouse.BorrowSellTab')
@include('partials.classes.warehouse.BorrowSellTabProduct')
@include('partials.classes.warehouse.BorrowSell')
@include('partials.classes.sale.SupportAccounting')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new BorrowSell({});
    $scope.has_form_approve = false;

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('borrow_sell_request_id')) {
        $scope.form.borrow_sell_request_id = urlParams.get('borrow_sell_request_id');
    }

    getParentInfo();

    function getParentInfo() {
        if (!$scope.form.borrow_sell_request_id) return;
        $scope.form.products = null;
        sendRequest({
            type: 'GET',
            url: "/admin/warehouse/borrow_sell_requests/" + $scope.form.borrow_sell_request_id + "/getDataForBorrowSell",
            success: function(response) {
                if (response.success) {
                    $scope.form.parent = response.data;
                    if (response.data_approve) {
                        $scope.has_form_approve = true;
                        $scope.form_approve = new SupportAccounting(response.data_approve);
                        $scope.isPreview = true;
                    }
                }
            }
        }, $scope);
    }

    $scope.getParentInfo = getParentInfo;

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        if ($scope.has_form_approve) {
            data = {...data, ...$scope.form_approve.submit_data}
        }
        $.ajax({
            type: 'POST',
            url: "{{ route('borrowSell.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowSell.index') }}?_type=all";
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

    @include('warehouse.borrow_sells.formJs')
})
</script>
@endsection
