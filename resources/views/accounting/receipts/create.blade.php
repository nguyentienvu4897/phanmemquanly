@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Lập phiếu thu
@endsection

@section('content')
<div ng-controller="Accounting">
    @include('accounting.receipts.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('receipt.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
    @include('partials.modals.searchCustomerWithContract')
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.accounting.ReceiptPayment')
@include('partials.classes.accounting.Receipt')
<script>
app.controller('Accounting', function($scope, $http, $location, $sce) {
    $scope.form = new Receipt();
    $scope.loading = {};

    @include('partials.modals.js.searchCustomerWithContractJs')

    $scope.setCustomer = function(data) {
        $scope.form.customer = data;
        $scope.$applyAsync();
    }

    $scope.submit = function() {
        $scope.loading.submit = true;
        $scope.errors = {};

        $.ajax({
            url: "{{ route('receipt.store') }}",
            type: 'POST',
            data: $scope.form.submit_data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('receipt.index') }}";
                    toastr.success(response.message);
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
