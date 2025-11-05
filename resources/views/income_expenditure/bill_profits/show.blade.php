@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết phiếu tính lãi
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_profits.formShow')
    <hr>
    <div class="text-right">
        @if ($data->canEdit())
        <a href="{{ route('bill_profits.edit', ['id' => $data->id]) }}" class="btn btn-primary btn-cons">
            <i class="fa fa-edit"></i> Sửa
        </a>
        @endif
        @if ($data->canDelete())
            <a href="{{ route('bill_profits.delete', ['id' => $data->id]) }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Xóa
            </a>
        @endif
        <a href="{{ route('bill_profits.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillProfit')
<script>
    const ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountsForSelect());
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillProfit(@json($data), { mode: 'show', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    @include('income_expenditure.bill_profits.formJs')
})
</script>
@endsection
