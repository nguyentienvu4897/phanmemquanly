@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Tạo phiếu chi bảo hành, sửa chữa
@endsection

@section('content')
<div ng-controller="WarrantyPaymentController">
    @include('customercare.warranty_payments.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submitSave()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submitAndSendApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và gửi duyệt
        </button>
        <a href="{{ route('bill_payment.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.customercare.WarrantyPayment')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
    const ACCOUNTS = @json(\App\Model\Accounting\Account::getAccountsForSelect());
    app.controller('WarrantyPaymentController', function($scope) {
        $scope.loading = {};
        $scope.form = new WarrantyPayment({}, { mode: 'create', scope: $scope});
        $scope.form.type_payment = 1;
        $scope.arrayInclude = arrayInclude;
        @include('customercare.warranty_payments.formJs')

        $scope.submit = function() {
            $scope.loading.submit = true;
            let data = $scope.form.submit_data;
            console.log(data);
            $.ajax({
                type: 'POST',
                url: "{{ route('warranty_payments.store') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },

                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('warranty_payments.index') }}";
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

        $scope.submitAndSendApprove = function () {
            let status = 2; // gửi chờ thủ quỹ duyệt
            if ($scope.form.type == 4) {
                status = 5; // nếu là chi thu nhập nhân viên thì gửi sang chờ kế toán trưởng duyệt
            }
            $scope.form.status = status;
            $scope.submit();
        }
        const urlParams = new URLSearchParams(window.location.search);

        if (urlParams.get('bill_payment_request_id')) {
            let billPaymentRequest = {
                id: urlParams.get('bill_payment_request_id')
            }
            $scope.addBillPaymentRequest(billPaymentRequest);
        }

    })
</script>
@endsection
