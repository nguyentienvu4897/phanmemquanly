@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập hợp đồng {{ $contract_type == 2 ? 'hãng' : 'dự án' }}
@endsection

@section('breadcrumb')
    {{-- <div class="form-wizard-steps">
        <ul class="wizard-steps">
            <li class="wizard-steps-item" data-target="#step1">
                <a href="#tab1" data-toggle="tab"> <span class="step">1</span> <span class="title">Tạo báo
                                giá</span> </a>
            </li>
            <li data-target="#step2" class="wizard-steps-item">
                <a href="#tab2" data-toggle="tab"> <span class="step">2</span> <span class="title">Duyệt báo
                                giá</span> </a>
            </li>
            <li data-target="#step3" class="wizard-steps-item">
                <a href="#tab3" data-toggle="tab"> <span class="step">3</span> <span class="title">Gửi khách
                                hàng</span>
                </a>
            </li>
            <li data-target="#step4" class="wizard-steps-item active">
                <a href="#tab4" data-toggle="tab"> <span class="step">4</span> <span class="title">Tạo hợp đồng
                                <br></span></a>
            </li>
            <li data-target="#step5" class="wizard-steps-item">
                <a href="#tab4" data-toggle="tab"> <span class="step">5</span> <span class="title">Duyệt hợp
                                đồng <br></span></a>
            </li>
        </ul>
    </div> --}}
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('sale.project_contracts.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.ProjectContract')
    <script>
        let role_by_company_current = true;
        let contract_templates = @json($templates);
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new ProjectContract({}, {mode: 'edit', scope: $scope});
            $scope.form.template = contract_templates[108];
            $scope.form.template_print_product = contract_templates[106];
            $scope.form.contract_type = {{ $contract_type }};

            $scope.submitData = function (status = '2') {
                if ($scope.loading.submited) return;
                let url = "{{ route('projectContracts.store') }}";
                $scope.submitDataToServer(status, url);
            }

            @include('sale.project_contracts.js.formJs')

            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('project_quotation')) {
                let quotation = {
                    id: urlParams.get('project_quotation')
                }
                $scope.addQuotationParent(quotation);
            }
        });
    </script>
@endsection
