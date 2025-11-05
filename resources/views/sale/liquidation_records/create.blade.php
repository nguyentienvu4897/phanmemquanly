@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Tạo biên bản thanh lý hợp đồng
@endsection
@section('content')
    <div ng-controller="LiquidationRecordController">
        @include('sale.liquidation_records.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.LiquidationRecord')
    <script>
        app.controller('LiquidationRecordController', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new LiquidationRecord({});
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('service_contract_id')) {
                $scope.form.contractable_id = urlParams.get('service_contract_id')
                $scope.form.contractable_type = '{{  addslashes(\App\Model\Sale\ServiceContract::class) }}';
            } else if (urlParams.get('contract_id')) {
                $scope.form.contractable_id = urlParams.get('contract_id')
                $scope.form.contractable_type = '{{ addslashes(\App\Contract::class) }}';
            } else if (urlParams.get('firm_contract_id')) {
                $scope.form.contractable_id = urlParams.get('firm_contract_id')
                $scope.form.contractable_type = '{{ addslashes(\App\Model\Sale\Firm\Contract\FirmContract::class) }}';
            }

            getParentInfo();
            @include('sale.liquidation_records.formJs')

            $scope.submit = function(status = 2) {
                const data = {
                    ...$scope.form.submit_data,
                    status
                };
                $.ajax({
                    type: 'POST',
                    url: "{{ route('liquidationRecord.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: jsonToFormData(data),
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('liquidationRecord.index') }}?type=all";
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
