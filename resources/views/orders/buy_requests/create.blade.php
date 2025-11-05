@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Đề xuất duyệt Proforma Invoice
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.buy_requests.form')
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
    @include('orders.buy_requests.previousPriceModal')

</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.BuyRequestCost')
@include('partials.classes.order.BuyRequestProduct')
@include('partials.classes.order.BuyRequest')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new BuyRequest(@json($summary));
    $scope.form.parent = @json($summary);
    $scope.form.created_at = null;

    @include('orders.buy_requests.formJs')
    @include('partials.modals.js.searchEmployeeJs')

    $scope.$on('employeeApprove', function(event, data) {
        $scope.form.approver = data;
    });

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data.parent_id = $scope.form.parent.id;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $scope.form.costs.forEach((val, index) => {
            if (val._file_name) data.append(`costs[${index}][attachment]`, $('#cost_document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('buyRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('buyRequest.index') }}";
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

    $scope.updatePreviousPrices = function() {
        let data = {
            products: $scope.form.products.map(val => ({
                product_id: val.product_id,
                unit_id: val.unit_id
            }))
        }
        sendRequest({
            type: 'GET',
            url: "{{ route('buyRequest.syncPreviousPrices') }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    $scope.form.syncPreviousPrices(response.data);
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
        }, $scope);
    }

    $scope.updatePreviousPrices();

    @include('orders.buy_requests.previousPriceModalJs')
})
</script>
@endsection
