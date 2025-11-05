@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Sửa phụ lục bổ sung hợp đồng nguyên tắc: {{ $data['code'] }}
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('sale.firm.zt_addition_annexes.principle.form')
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
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new FirmContractAdditionAnnex(@json($data), {mode: 'edit', scope: $scope});
            $scope.form.parent_contract = @json($parent_contract);
            $scope.form.firm_quotation_id = {{ $firm_quotation->id }};
            $scope.form.firm_quotation_code = '{{ $firm_quotation->code }}';

            $scope.submitData = function (status = 2) {
                if ($scope.loading.submit) return;
                let url = "{{ route('zt.firmContractAdditionAnnexes.update', $data['id']) }}";
                $scope.submitDataToServer(status, url, 'POST', "{{ route('zt.firmContractAdditionAnnexes.index', ['contract_type' => $contract_type]) }}");
            }

            @include('sale.firm.contracts.formJs')

        });
    </script>
@endsection
