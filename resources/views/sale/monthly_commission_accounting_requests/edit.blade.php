@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Chỉnh sửa phiếu yêu cầu hạch toán hoa hồng tháng - {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="LiquidationRecordController">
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
        app.controller('LiquidationRecordController', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new MonthlyCommissionAccountingRequest(@json($data));
            console.log($scope.form)
            $scope.submit = function(status = 2) {
                const data = {
                    ...$scope.form.submit_data,
                    status
                };
                $.ajax({
                    type: 'POST',
                    url: "{{ route('monthlyCommissionAccountingRequest.update', $data['id']) }}",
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
