@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Sửa quyết toán thưởng năng suất quý - {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Bill">
    @include('accounting.bill_commission_settlement_quarters.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submitSave()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-if="form.isSendApprove" ng-click="submitAndSendApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi duyệt
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-if="!form.isSendApprove" ng-click="submitAndApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và duyệt
        </button>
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
    $scope.form = new BillCommissionSettlementQuarter(@json($data), { mode: 'edit', scope: $scope});
    $scope.arrayInclude = arrayInclude;
    @include('accounting.bill_commission_settlement_quarters.formJs');
    $scope.changeYear();
    $scope.changePeriod();
    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        // let formData = new FormData();
        // formData.append('data', data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('bill_commission_settlement_quarters.update', ['id' => $data->id]) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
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
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.submitSave = function () {
        $scope.form.save_and_approve = 0;
        $scope.submit(1);
    }

    $scope.submitAndSendApprove = function () {
        $scope.form.save_and_approve = 0;
        $scope.submit(2);
    }

    $scope.submitAndApprove = function () {
        $scope.form.save_and_approve = 1;
        $scope.submit(3);
    }
})

</script>
@endsection
