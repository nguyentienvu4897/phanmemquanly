@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Tạo phiếu đề nghị thu tiền
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_income_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submitSave()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submitAndSendApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và gửi duyệt
        </button>
        <a href="{{ route('bill_income_request.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillIncomeRequest')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillIncomeRequest({}, {scope: $scope});
    $scope.arrayInclude = arrayInclude;
    @include('income_expenditure.bill_income_requests.formJs');

    $scope.submit = function() {
        if (!$scope.form.is_valid_money) {
            toastr.warning('Tổng số tiền thu theo phiếu xuất hàng và số tiền đề nghị thu không khớp nhau!');
            return;
        }
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('bill_income_request.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },

            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_income_request.index') }}?_type=all";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.submitSave = function () {
        $scope.form.status = 1;
        $scope.submit();
    }

    $scope.submitAndSendApprove = function () {
        $scope.form.status = 2;
        $scope.submit();
    }
})
</script>
@endsection
