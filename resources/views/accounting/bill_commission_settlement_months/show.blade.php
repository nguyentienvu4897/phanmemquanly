@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết quyết toán Thưởng năng suất tháng - {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Bill">
    @include('accounting.bill_commission_settlement_months.form')
    <hr>
    <div class="text-right">
        @if ($data->canEdit())
        <a href="{{ route('bill_commission_settlement_months.edit', ['id' => $data->id]) }}" class="btn btn-primary btn-cons">
            <i class="fa fa-edit"></i> Sửa
        </a>
        @endif
        @if ($data->canDelete())
            <a href="{{ route('bill_commission_settlement_months.delete', ['id' => $data->id]) }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Xóa
            </a>
        @endif
        <a href="{{ route('bill_commission_settlement_months.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.accounting.BillCommissionSettlementMonth')
<script>
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.show = true;
    $scope.form = new BillCommissionSettlementMonth(@json($data), { mode: 'show', scope: $scope});
    console.log($scope.form);
    $scope.arrayInclude = arrayInclude;
    @include('accounting.bill_commission_settlement_months.formJs')

})
</script>
@endsection
