@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Phiếu hạch toán dịch vụ
@endsection

@section('content')
    <div ng-controller="Sale">
        @include('sale.service_accounting.form')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.ServiceAccountingItem')
    @include('partials.classes.sale.ServiceAccountingCost')
    @include('partials.classes.sale.ServiceAccounting')
    <script>
        app.controller('Sale', function ($scope) {
            $scope.loading = {};
            $scope.form = new ServiceAccounting({});

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('service_accounting_request')) {
                $scope.form.service_accounting_request_id = urlParams.get('service_accounting_request')
            }

            getParentInfo();
            @include('sale.service_accounting.formJs')

            $scope.submit = function(status = 3) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.append(`status`, status);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('serviceAccounting.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('serviceAccounting.index') }}?type=all";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }
        });
    </script>
@endsection
