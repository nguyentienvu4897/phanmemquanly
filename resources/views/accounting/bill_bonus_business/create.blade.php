@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Tạo phiếu tính thưởng kết quả kinh doanh
@endsection

@section('content')
<div ng-controller="Bill" ng-cloak>
    @include('accounting.bill_bonus_business.form')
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
        <a href="{{ route('bill_bonus_business.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('accounting.bill_bonus_business.js.BillBonusBusiness')
@include('accounting.bill_bonus_business.js.BillBonusBusinessContract')

<script>
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillBonusBusiness(@json($object),  {mode:'create', scope: $scope});
    $scope.employees = EMPLOYEES;
    $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    $scope.accounts = @json(\App\Model\Accounting\Account::getForSelect());
    $scope.account_has = @json(\App\Model\Accounting\Account::getAccountDeptNotChildForSelect());
    @include('accounting.bill_bonus_business.formJs');
    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $.ajax({
            type: 'POST',
            url: "{{ route('bill_bonus_business.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_bonus_business.index') }}?_type=all";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;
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
        $scope.submit(1);
    }

    $scope.submitAndApprove = function () {
        $scope.submit(2);
    }

})
</script>
@endsection
