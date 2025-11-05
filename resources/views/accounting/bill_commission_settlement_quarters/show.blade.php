@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết quyết toán hoa hồng quý - {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Bill">
    @include('accounting.bill_commission_settlement_quarters.formShow')
    <hr>
    <div class="text-right">
        @if ($data->canEdit())
        <a href="{{ route('bill_commission_settlement_quarters.edit', ['id' => $data->id]) }}" class="btn btn-primary btn-cons">
            <i class="fa fa-edit"></i> Sửa
        </a>
        @endif
        @if ($data->canApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="submitAndApprove()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Duyệt
            </button>
        @endif
        @if ($data->canApprove())
            <button type="button" class="btn btn-danger btn-cons" ng-click="submitAndDeny()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Từ chối
            </button>
        @endif
        @if ($data->canDelete())
            <a href="{{ route('bill_commission_settlement_quarters.delete', ['id' => $data->id]) }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Xóa
            </a>
        @endif
        <a href="{{ route('bill_commission_settlement_quarters.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.accounting.BillCommissionSettlementQuarter')
<script>
app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillCommissionSettlementQuarter(@json($data), { mode: 'show', scope: $scope});
    console.log($scope.form);
    $scope.arrayInclude = arrayInclude;
    @include('accounting.bill_commission_settlement_quarters.formJs')
    $scope.changeYear();
    $scope.changePeriod();
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('bill_commission_settlement_quarters.update', ['id' => $data->id]) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },

            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_commission_settlement_quarters.index') }}?_type=all";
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

    $scope.submitAndApprove = function () {
        $scope.form.status = 3;
        $scope.submit();
    }

    $scope.submitAndDeny = function () {
        sendRequest({
            type: 'POST',
            url: "{{ route('bill_commission_settlement_quarters.deny', ['id' => $data->id]) }}",
            data: {note: $scope.form.note},
            success: function(response) {
                console.log(response);
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_commission_settlement_quarters.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;
                }
            },
        }, $scope)
    }
})
</script>
@endsection
