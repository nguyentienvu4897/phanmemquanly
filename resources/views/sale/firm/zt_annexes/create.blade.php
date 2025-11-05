@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập Phụ lục giảm hợp đồng hãng
@endsection

@section('content')
    <div ng-controller="FirmContractAnnexCreate">
        @include('sale.firm.zt_annexes.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmContractAnnex')
    <script>
        let role_by_company_current = true;
        app.controller('FirmContractAnnexCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new FirmContractAnnex({}, {mode: 'create', scope: $scope});
            $scope.form.parent_contract = @json($parent_contract);
            $scope.form.type = @json($contract_type)

            $scope.submitData = function (status = '2') {
                if ($scope.loading.submit) return;
                let data = $scope.form.submit_data;
                data.status = status;
                $scope.loading.submit = true;
                $scope.errors = {};
                $scope.submitDataToServer(data, "{{ route('zt.firmContractAnnexes.store') }}");
            }
            @include('sale.firm.zt_annexes.formJs')
        });
    </script>
@endsection
