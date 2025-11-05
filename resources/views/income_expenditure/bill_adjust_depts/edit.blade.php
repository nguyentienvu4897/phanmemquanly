@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Sửa phiếu kế toán - {{ $data['code'] }}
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
    $scope.form = new BillAdjustDept(@json($data), { mode: 'edit', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    $scope.getFileName = getFileName;

    @include('income_expenditure.bill_adjust_depts.formJs')

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;

        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });

        $.ajax({
            type: 'POST',
            url: "{{ route('bill_adjust_dept.update', ['id' => $data['id']]) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_adjust_dept.index') }}?_type=all";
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
        $scope.submit();
    }
})

</script>
@endsection
