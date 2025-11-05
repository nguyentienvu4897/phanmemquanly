@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập đơn hàng nguyên tắc
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('sale.firm.orders.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.PrincipleOrder')
    <script>
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new PrincipleOrder({}, {mode: 'create', scope: $scope});
            $scope.form.parent_contract = {};
            $scope.form.department_main = @json($department_main);
            $scope.form.type = @json($contract_type)

            $scope.submitData = function (status = 2) {
                if ($scope.loading.submit) return;
                let url = "{{ route('principleOrder.store') }}";
                $scope.submitDataToServer(status, url);
            }

            @include('sale.firm.orders.formJs')

            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('firm_contract_id')) {
                let firmContract = {
                    id: urlParams.get('firm_contract_id')
                }
                $scope.addFirmContractParent(firmContract);
            }

            setTimeout(() => {
                $scope.form.tabs.forEach(function(tab) {
                    $scope.updateStock(tab);
                });
            }, 3000);

        });
    </script>
@endsection
