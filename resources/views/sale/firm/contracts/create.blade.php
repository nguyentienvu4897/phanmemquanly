@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập {{ \App\Model\Sale\Firm\Contract\FirmContract::TITLE[$contract_type] }}
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('sale.firm.contracts.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmContract')
    <script>
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new FirmContract({}, {mode: 'edit', scope: $scope});
            $scope.form.template_print_product = (@json($old_templates).find(val => val.id == 106) || {}).template;
            $scope.form.department_main = @json($department_main);
            $scope.form.departments_support = @json($departments_support);
            $scope.form.type = @json($contract_type);

            $scope.submitData = function (status = '2') {
                if ($scope.loading.submit) return;
                let url = "{{ route('firmContract.store') }}";
                $scope.submitDataToServer(status, url);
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
