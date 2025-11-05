@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Yêu cầu hạch toán dịch vụ
@endsection

@section('content')
    <div ng-controller="Sale">
        @include('sale.service_accounting_requests.form')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.ServiceAccountingRequestItem')
    @include('partials.classes.sale.ServiceAccountingRequestCost')
    @include('partials.classes.sale.ServiceAccountingRequest')
    <script>
        app.controller('Sale', function ($scope) {
            $scope.loading = {};
            $scope.form = new ServiceAccountingRequest({type: 1});
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('delivery_cost')) {
                $scope.form.delivery_cost = true;
            }
            if (urlParams.get('service_export_request')) {
                $scope.form.service_export_request_id = urlParams.get('service_export_request')
                getParentInfo();
            } else if (urlParams.get('service_contract')) {
                $scope.form.type = 2;
                $scope.form.contractable_id = urlParams.get('service_contract')
                $scope.form.contractable_type = '{{addslashes(\App\Model\Sale\ServiceContract::class)}}';
                getServiceContractInfo();
            } else if (urlParams.get('contract')) {
                $scope.form.type = 2;
                $scope.form.contractable_id = urlParams.get('contract')
                $scope.form.contractable_type = '{{addslashes(\App\Contract::class)}}';
                getServiceContractInfo();
            } else if (urlParams.get('sale_order')) {
                $scope.form.type = 2;
                $scope.form.contractable_id = urlParams.get('sale_order')
                $scope.form.contractable_type = '{{addslashes(\App\Contract::class)}}';
                getServiceContractInfo();
            } else if (urlParams.get('liquidation_order')) {
                $scope.form.type = 2;
                $scope.form.contractable_id = urlParams.get('liquidation_order')
                $scope.form.contractable_type = '{{addslashes(\App\Contract::class)}}';
                getServiceContractInfo();
            } else if (urlParams.get('project_contract')) {
                $scope.form.type = 2;
                $scope.form.contractable_id = urlParams.get('project_contract')
                $scope.form.contractable_type = '{{addslashes(\App\Model\Sale\ProjectContract::class)}}';
                getServiceContractInfo();
            } else if (urlParams.get('firm_contract')) {
                let type = urlParams.get('type');
                $scope.form.accounting_cost = true;
                $scope.form.type = $scope.form.delivery_cost ? 3 : 2;
                if (type) {
                    $scope.form.type = type;
                }
                $scope.form.contractable_id = urlParams.get('firm_contract')
                $scope.form.contractable_type = '{{addslashes(\App\Model\Sale\Firm\Contract\FirmContract::class)}}';
                getServiceContractInfo({type: $scope.form.type});
            }

            @include('sale.service_accounting_requests.formJs')

            $scope.submit = function(status = 3) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.append(`status`, status);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('serviceAccountingRequest.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('serviceAccountingRequest.index') }}?type=all";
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
