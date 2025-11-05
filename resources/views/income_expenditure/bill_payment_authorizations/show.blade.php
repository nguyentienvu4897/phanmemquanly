@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết phiếu ủy nhiệm chi tiền
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_payment_authorizations.formShow')
    <hr>
    <div class="text-right">
        @if(auth()->user()->can('Thủ quỹ duyệt phiếu chi') && $data->status == \App\Model\IncomeExpenditure\BillPayment::STATUS_AWAITING_APPROVE)
        <button type="button" class="btn btn-success btn-cons" ng-click="submitAndApprove()" ng-disabled="loading.submit">
            Duyệt phiếu ủy nhiệm chi
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="submitCancel()" ng-disabled="loading.submit">
            Hủy phiếu ủy nhiệm chi
        </button>
        @endif
        <a href="{{ route('bill_payment_authorization.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillPayment')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
    const ACCOUNT_FROMS = @json(\App\Model\Common\Company::getAccountFroms());
    const BANKS = @json(\App\Model\Accounting\Bank::all());
    const ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountsForSelect());
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillPayment(@json($data), { mode: 'show', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    @include('income_expenditure.bill_payment_authorizations.formJs')
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'PUT',
            url: "{{ route('bill_payment_authorization.update', $data->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_payment_authorization.approved') }}?_type=all";
                } else {
                    $scope.loading.submit = false;
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                $scope.loading.submit = false;
                toastr.error('Đã có lỗi xảy ra');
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
        let [status, message] = $scope.form.is_valid_money;
        if (!status) {
            toastr.warning(message);
            return;
        }
        $scope.form.status = 3;
        $scope.submit();
    }
})
</script>
@endsection
