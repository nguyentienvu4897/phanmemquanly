@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Hợp đồng mua hàng
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_buy_contracts.form')
    <hr>
    <div class="text-right">
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('orderSummary.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
    @include('partials.modals.searchEmployee')
    @include('partials.modals.searchProduct')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.InlandBuyContractDelivery')
@include('partials.classes.order.PurchaseInvoiceCost')
@include('partials.classes.order.InlandBuyContractPromotion')
@include('partials.classes.order.InlandBuyContractPayment')
@include('partials.classes.order.InlandBuyContractProductDetail')
@include('partials.classes.order.InlandBuyContractProduct')
@include('partials.classes.order.InlandBuyContract')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandBuyContract({buyer_groups: []}, $scope, 'create');
    $scope.form.created_at = null;
    @include('orders.inland_buy_contracts.formJs')

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('buyer_group_id')) {
        let data = {
            id: urlParams.get('buyer_group_id')
        }
        $scope.chooseRequest(data);
    }

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandBuyContract.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandBuyContract.index') }}";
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
})
</script>
@endsection
