@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
    Đơn hàng hãng {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.inland_order_summary2.form')
    @include('partials.modals.searchEmployee')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(5)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a href="{{ route('inlandOrderSummary2.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.InlandOrderSummaryProductCustomerDetail2')
@include('partials.classes.order.InlandOrderSummaryProductDetail2')
@include('partials.classes.order.InlandOrderSummaryProduct2')
@include('partials.classes.order.InlandOrderSummary2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandOrderSummary2(@json($data));
    $scope.loading = {};
    var searchEmployeeType = 'Mua hàng';
    var searchEmployeeLevel = 1;
    @include('partials.modals.js.searchEmployeeJs')

    $scope.$on('employeeApprove', function(event, data) {
        if (data.type == 'Duyệt đơn hỏi hàng - PO') $scope.form.first_approver = data;
        else $scope.form.approver = data;
    });

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandOrderSummary2.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderSummary2.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.submit = false;

                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    @include('orders.inland_order_summary2.formJs')
    $scope.updateStock($scope.form);
})
</script>
@endsection
