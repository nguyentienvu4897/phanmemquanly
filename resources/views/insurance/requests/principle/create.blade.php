@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Tạo phiếu yêu cầu bảo hiểm
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('insurance.requests.principle.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('insurance.requests.principle.partials.InsurancePrincipleRequest')
    <script>
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            @include('insurance.requests.principle.formJs')
            $scope.form = new InsurancePrincipleRequest({}, {mode: 'edit', scope: $scope});;

            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('insurance.principleRequest.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('insurance.principleRequest.index') }}?type=all";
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

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('insurance-principle-request')) {
                let insurance = {
                    id: urlParams.get('insurance-principle-request')
                }
                let supplier = $scope.supplierId.find(i => i.insurance_principle_contract_id === parseInt(insurance.id));
                if (supplier) {
                    $scope.form.supplier_id = supplier.id;
                    $scope.form.contract_code = supplier.contract_code;
                    $scope.form.customer_mobile = supplier.customer_mobile;
                    $scope.form.tax_code = supplier.tax_code;
                    $scope.form.bank_province_id = supplier.bank_province_id;
                    $scope.form.bank_branch = supplier.bank_branch;
                    $scope.form.account_number = supplier.account_number;
                    $scope.form.account_name = supplier.account_name;
                    $scope.form.business_address = supplier.business_address;
                    $scope.form.customer_contact_name = supplier.customer_contact_name;
                    $scope.form.customer_contact_phone = supplier.customer_contact_phone;
                    $scope.form.customer_contact_email = supplier.customer_contact_email;
                    $scope.form.customer_agent_name = supplier.customer_agent_name;
                    $scope.form.customer_agent_position = supplier.customer_agent_position;
                    $scope.form.contract_signing_date = supplier.contract_signing_date;
                    $scope.form.insurance_principle_contract_id = supplier.insurance_principle_contract_id;
                    $scope.form.bank_name = supplier.bank_name;
                    setTimeout(() => {
                        $('.bank_province_id').trigger('change');
                    })
                }
            }
        });
    </script>
@endsection
