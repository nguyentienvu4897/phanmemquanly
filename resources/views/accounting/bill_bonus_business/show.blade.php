@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết tính thưởng kết quả kinh doanh - {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Bill">
    @include('accounting.bill_bonus_business.form')
    <hr>
    <div class="text-right">
        @if ($data->canEdit())
        <a href="{{ route('bill_bonus_business.edit', ['id' => $data->id]) }}" class="btn btn-primary btn-cons">
            <i class="fa fa-edit"></i> Sửa
        </a>
        @endif
        @if ($data->canDelete())
            <a href="{{ route('bill_bonus_business.delete', ['id' => $data->id]) }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Xóa
            </a>
        @endif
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
    $scope.form = new BillBonusBusiness(@json($data), { mode: 'edit', scope: $scope});
    $scope.employees = EMPLOYEES;
    $scope.show= true;
    $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    $scope.accounts = @json(\App\Model\Accounting\Account::getForSelect());
    $scope.account_has = @json(\App\Model\Accounting\Account::getAccountDeptNotChildForSelect());
    @include('accounting.bill_bonus_business.formJs');

})
</script>
@endsection
