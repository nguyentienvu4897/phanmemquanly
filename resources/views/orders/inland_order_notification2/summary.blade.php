@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
Tổng hợp yêu cầu đặt hàng trong nước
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
            Tổng hợp & Gửi
        </button>
        <a href="{{ route('inlandOrderNotification2.forCreator') }}" class="btn btn-danger btn-cons">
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
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.order.InlandOrderSummaryProductCustomerDetail2')
@include('partials.classes.order.InlandOrderSummaryProductDetail2')
@include('partials.classes.order.InlandOrderSummaryProduct2')
@include('partials.classes.order.InlandOrderSummary2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandOrderSummary2(@json($data), 'init');
    $scope.form.created_at = null;
    $scope.loading = {};
    $scope.errors = {};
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
            url: "{{ route('inlandOrderNotification2.summaryStore', $object->id) }}",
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

    @include('orders.inland_order_summary2.formJs')
    $scope.updateStock($scope.form);
})
</script>
@endsection
