@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết phiếu thu tiền
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_incomes.formShow')
    <hr>
    <div class="text-right">
        @if(auth()->user()->can('Thủ quỹ duyệt phiếu thu') && $data->status == \App\Model\IncomeExpenditure\BillIncome::STATUS_AWAITING_APPROVE)
        <button type="button" class="btn btn-success btn-cons" ng-click="submitAndApprove()" ng-disabled="loading.submit">
            Duyệt phiếu thu
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="submitCancel()">
            Hủy phiếu thu
        </button>
        @endif
        <a href="{{ route('bill_income.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillIncome')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
    const ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountsForSelect());
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillIncome(@json($data), { mode: 'show', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    @include('income_expenditure.bill_incomes.formJs')
    $scope.submit = function() {
        if (!$scope.form.is_valid_money) {
            toastr.warning('Tổng số tiền thu và số tiền thực nhận không khớp nhau!');
            return;
        }
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'PUT',
            url: "{{ route('bill_income.update', $data->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_income.approved') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;

                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.submitCancel = function () {
        swal({
            title: "Xác nhận!",
            text: "Bạn chắc chắn muốn thực hiện hành động này?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.status = 4;
                $scope.submit();
            }
        })

    }

    $scope.submitAndApprove = function () {
        $scope.form.status = 3;
        $scope.submit();
    }
})
</script>
@endsection
