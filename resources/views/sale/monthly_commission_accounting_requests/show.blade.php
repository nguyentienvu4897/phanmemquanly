@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Yêu cầu hạch toán hoa hồng tháng - {{ $data['code'] }}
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
            $scope.form = new MonthlyCommissionAccountingRequest(@json($data), {mode: 'show'});

            $scope.reject = function() {
                swal({
                    title: "Xác nhận!",
                    text: "Bạn chắc chắn muốn thực hiện hành động này?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        sendRequest({
                            type: 'PUT',
                            url: "{!! route('monthlyCommissionAccountingRequest.reject', ['id' => $data['id']]) !!}",
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    window.location.href = "{{ route('monthlyCommissionAccountingRequest.index') }}?type=waiting";
                                } else {
                                    $scope.errors = response.errors;
                                    toastr.warning(response.message);
                                }
                            }
                        }, $scope);
                    }
                })
            }

            $scope.redirect = function () {
                if ($scope.form.amount) {
                    window.location.href ="{{route('bill_adjust_dept.create', ['monthly_commission_accounting_request_id' => $data['id']])}}"
                } else {
                    toastr.warning('Không có số dư hoa hồng tháng');
                }
            }
        });
    </script>
@endsection
