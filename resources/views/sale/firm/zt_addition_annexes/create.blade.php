@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập Phụ lục bổ sung {{ $title }}
@endsection

@section('content')
    <div ng-controller="FirmContractAdditionAnnexCreate">
        @include('sale.firm.zt_addition_annexes.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmContractAdditionAnnex')
    <script>
        let role_by_company_current = true;
        app.controller('FirmContractAdditionAnnexCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new FirmContractAdditionAnnex({}, {mode: 'edit', scope: $scope});
            $scope.form.parent_contract = @json($parent_contract);
            $scope.form.template = (contract_templates.find(val => val.id == 248) || {}).template;
            $scope.form.template_print_product = (contract_templates.find(val => val.id == 106) || {}).template;
            $scope.form.type = @json($contract_type)

            $scope.submitData = function (status = '2') {
                if ($scope.loading.submit) return;
                let url = "{{ route('zt.firmContractAdditionAnnexes.store') }}";
                $scope.submitDataToServer(status, url, 'POST',"{{ route('zt.firmContractAdditionAnnexes.index', ['contract_type' => $contract_type, 'type' => 'all']) }}");
            }

            @include('sale.firm.contracts.formJs')

            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('firm-quotation')) {
                let quotation = {
                    id: urlParams.get('firm-quotation')
                }
                $scope.addQuotationParent(quotation);
            }
        });
    </script>
@endsection
