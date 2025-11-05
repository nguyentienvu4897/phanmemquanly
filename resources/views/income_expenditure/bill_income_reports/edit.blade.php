@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Sửa phiếu báo có - {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_income_reports.form')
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
            Lưu và duyệt
        </button>
        <a href="{{ route('bill_income_report.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection
@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillIncomeReport')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
    const COMPANY_ACCOUNTS = @json(\App\Model\Common\Company::getAccountFroms());
    const ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountsForSelect());
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillIncomeReport(@json($data), { mode: 'edit', scope: $scope});
    $scope.arrayInclude = arrayInclude;

    @include('income_expenditure.bill_income_reports.formJs')

    $scope.submit = function() {
        if (!$scope.form.validateDebtMoney) {
            toastr.warning('Số tiền thu vượt quá dư nợ đầu kì hợp đồng');
            return false;
        }
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;

        $.ajax({
            type: 'PUT',
            url: "{{ route('bill_income_report.update', ['id' => $data['id']]) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_income_report.index') }}?_type=all";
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
