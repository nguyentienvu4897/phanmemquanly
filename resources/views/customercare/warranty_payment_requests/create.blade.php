@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo mới đề nghị thanh toán chi phí đi bảo hành
@endsection

@section('content')
<div ng-controller="warrantyPaymentRequest">
    @include('customercare.warranty_payment_requests.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.customercare.WarrantyPaymentRequestDetail')
@include('partials.classes.customercare.WarrantyReportCost')
<script>
app.controller('warrantyPaymentRequest', function($scope, $http, $location, $sce, $timeout) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.addition_attachments = [];
    $scope.form = {
        type: 1,
        type_payment: '',
        type_money_id: 1,
        exchange_rate: 1,
        reason: '',
        department_name: DEFAULT_USER.department_name,
        employee_request: {},
        warranty_reports: [],
        warranty_report_lists: [],
        costs: []
    };

    @include('customercare.warranty_payment_requests.formJS')
    $scope.submitData = function (status) {
        const data = $scope.getSubmitData(status);
        console.log(data);
        $scope.loading = true;

        const url = "{{ route('warrantyPaymentRequest.store') }}";
        $.ajax({
            type: 'POST',
            url: url,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('warrantyPaymentRequest.index') }}";
                    toastr.success('Thành công');
                } else {
                    $scope.errors = response.errors;
                    $scope.hasErr = true;
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
