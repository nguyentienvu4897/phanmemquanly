@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập hợp đồng nguyên tắc nha khoa
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('sale.firm.ztect_contracts.principle.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('sale.firm.ztect_contracts.partials.ZTFirmContract')
    <script>
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new ZTFirmContract({}, {mode: 'edit', scope: $scope});
            $scope.form.template_print_product = (contract_templates.find(val => val.id == 106) || {}).template;
            $scope.form.department_main = @json($department_main);
            $scope.form.departments_support = @json($departments_support);
            $scope.form.type = @json($contract_type);
            $scope.data_contracts = @json($dataContracts);
            $scope.employees = @json($employees);
            $scope.submitData = function (status = '2') {
                if ($scope.loading.submit) return;
                let url = "{{ route('zt.principleContract.store') }}";
                let diffrent = $scope.data_contracts.find(val => 
                    val.customer_id == $scope.form.customer_id && 
                    val.price_type == $scope.form.price_type
                );
                if (diffrent && status == 2) {
                    swal({
                        title: "Xác nhận!",
                        text: `Nếu bạn tạo HĐNT này thì HĐNT cũ sẽ chuyển trạng thái hết hiệu lực? <br>`,
                        html: true,
                        type: "warning",
                        showCancelButton: true,
                        closeOnConfirm: true,
                        // showLoaderOnConfirm: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Xác nhận",
                        cancelButtonText: "Hủy",
                    }, function(isConfirm) {
                        if (isConfirm === false) return false;
                        $scope.submitDataToServer(status, url);
                    })
                } else {
                    $scope.submitDataToServer(status, url);
                }
            }

            @include('sale.firm.ztect_contracts.formJs')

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
