@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Tạo phiếu báo sau
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('insurance.afters.principle.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('insurance.afters.principle.partials.InsurancePrincipleFormAfter')
    <script>
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            @include('insurance.afters.principle.formJs')
            $scope.form = new InsurancePrincipleFormAfter({}, {mode: 'edit', scope: $scope});
            setTimeout(() => {
                $('.select2').trigger('change');
            })
            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('insurance.principleFormAfter.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('insurance.principleFormAfter.index') }}?type=all";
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
            if (urlParams.get('insurance-principle-after')) {
                let insurance = {
                    id: urlParams.get('insurance-principle-after')
                }
                let supplier = $scope.supplierId.find(i => i.insurance_principle_form_id === parseInt(insurance.id));
                if (supplier) {
                    $scope.form.supplier_id = supplier.id;
                    $scope.form.contract_code = supplier.contract_code;
                    $scope.form.customer_mobile = supplier.customer_mobile;
                    $scope.form.tax_code = supplier.tax_code;
                    $scope.form.premium_rate = supplier.premium_rate;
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
                    $scope.form.insurance_principle_form_id = supplier.insurance_principle_form_id;
                    $scope.form.insurance_principle_form_code = supplier.insurance_principle_form_code;
                    $scope.form.insurance_principle_request_id = supplier.insurance_principle_request_id;
                    $scope.form.insurance_principle_request_code = supplier.insurance_principle_request_code;
                    $scope.form.invoice2_id = supplier.invoice2_id;
                    $scope.form.buy_contract2_id = supplier.buy_contract2_id;
                    $scope.form.buy_contract2_code = supplier.buy_contract2_code;
                    $scope.form.invoice2_date = supplier.invoice2_date;
                    $scope.form.invoice2_code = supplier.invoice2_code;
                    $scope.form.start_port_id = supplier.start_port_id;
                    $scope.form.end_port_id = supplier.end_port_id;
                    $scope.form.release_address = supplier.release_address;
                    $scope.form.weight = supplier.weight;
                    $scope.form.waybill_number = supplier.waybill_number;
                    $scope.form.product_name = supplier.product_name;
                    $scope.form.insurance_number = supplier.insurance_number;
                    $scope.form.insurance_number_currency_id = supplier.insurance_number_currency_id;
                    $scope.form.package_number = supplier.package_number;
                    setTimeout(() => {
                        $('.bank_province_id').trigger('change');
                        $('.select2').trigger('change');
                    })
                }
            }
        });
    </script>
@endsection
