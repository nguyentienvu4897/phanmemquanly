@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Tạo phiếu kế toán
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_adjust_depts.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submitSave()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submitAndApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và duyệt
        </button>
        <a href="{{ route('bill_adjust_dept.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillAdjustDept')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
    const ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountsForSelect());
    const COMPANY_ACCOUNTS = @json(\App\Model\Common\Company::getAccountFroms());
    const BANKS = @json(\App\Model\Common\CompanyAccount::bank_for_select());
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillAdjustDept({}, {scope: $scope});
    $scope.arrayInclude = arrayInclude;
    $scope.getFileName = getFileName;

    @include('income_expenditure.bill_adjust_depts.formJs');
    let check_adjust_odd_balance = true;
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('bill_adjust_dept.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    if (response.check_adjust_odd_balance) {
                        $scope.form.adjust_depts = response.data;
                        $scope.form.tmp_details = $scope.form.details;
                        check_adjust_odd_balance = false;
                        toastr.warning('Hợp đồng có số dư lẻ');
                        $scope.loading.submit = false;
                    } else {
                        toastr.success(response.message);
                        window.location.href = "{{ route('bill_adjust_dept.index') }}?_type=all";
                    }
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

    $scope.submitSave = function () {
        $scope.form.status = 1;
        $scope.submit();
    }
    $scope.submitAndApprove = function () {
        $scope.form.status = 2;
        $scope.form.check_adjust_odd_balance = check_adjust_odd_balance;
        $scope.submit();
    }

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('bill_adjust_dept_request_id')) {
        let billAdjustDeptRequest = {
            id: urlParams.get('bill_adjust_dept_request_id')
        }
        $scope.addBillAdjustDeptRequest(billAdjustDeptRequest);
    } else if (urlParams.get('addition_accounting_request_id')) {
        let additionAccountingRequest = {
            id: urlParams.get('addition_accounting_request_id')
        }
        $scope.addAdditionAccountingRequest(additionAccountingRequest);
    }  else if (urlParams.get('monthly_commission_accounting_request_id')) {
        $scope.addMonthlyCommissionAccountingRequest(urlParams.get('monthly_commission_accounting_request_id'))
    }


})
</script>
@endsection
