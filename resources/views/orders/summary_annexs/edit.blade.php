@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Phiếu điều chỉnh đơn hàng hãng {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Order">
    @include('orders.summary_annexs.form')
    @include('partials.modals.searchEmployee')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu điều chỉnh
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(5)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu điều chỉnh & Gửi
        </button>
        <a href="{{ route('orderSummary.index') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.order.SummaryAnnexProductCustomerDetail')
@include('partials.classes.order.SummaryAnnexProductDetail')
@include('partials.classes.order.SummaryAnnexProduct')
@include('partials.classes.order.SummaryAnnex')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new SummaryAnnex(@json($data));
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
            url: "{{ route('summaryAnnex.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('summaryAnnex.index') }}";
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
