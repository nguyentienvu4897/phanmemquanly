@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Chi tiết phiếu kế toán - {{ $data->code }}
@endsection

@section('content')
    <div ng-controller="Bill">
        @include('income_expenditure.bill_adjust_depts.formShow')
        <hr>
        <div class="text-right">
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
            $scope.form = new BillAdjustDept(@json($data), { mode: 'show', scope: $scope});
            $scope.arrayInclude = arrayInclude;
            $scope.getFileName = getFileName;
            @include('income_expenditure.bill_adjust_depts.formJs')
        })
    </script>
@endsection
