@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Chi tiết phiếu thu
@endsection

@section('content')
<div ng-controller="Accounting" id="form">
    @include('accounting.receipts.form')
    <hr>
    <div class="text-right">
        <a href="{{ route('receipt.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.accounting.ReceiptPayment')
@include('partials.classes.accounting.Receipt')
<script>
app.controller('Accounting', function($scope, $http, $location, $sce) {
    $scope.form = new Receipt(@json($receipt));
    $scope.isShow = true;

    $('#form input, #form select, #form button, #form textarea').prop('disabled', true);
})
</script>
@endsection
