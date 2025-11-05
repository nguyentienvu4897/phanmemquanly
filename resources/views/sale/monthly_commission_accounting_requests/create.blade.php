@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Tạo phiếu yêu cầu hạch toán hoa hồng tháng
@endsection
@section('content')
    <div ng-controller="MonthlyCommissionAccountingRequestController">
        @include('sale.monthly_commission_accounting_requests.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.MonthlyCommissionAccountingRequest')
    <script>
        app.controller('MonthlyCommissionAccountingRequestController', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new MonthlyCommissionAccountingRequest({});
            $scope.form.details = @json($contracts);

            $scope.submit = function(status = 2) {
                $scope.loading.submit = true;
                const data = {
                    ...$scope.form.submit_data,
                    status
                };
                $.ajax({
                    type: 'POST',
                    url: "{{ route('monthlyCommissionAccountingRequest.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: jsonToFormData(data),
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('monthlyCommissionAccountingRequest.index') }}?type=all";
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
        });
    </script>
@endsection
