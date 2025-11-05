@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Tạo phục lục bổ sung
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('insurance.additionals.principle.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('insurance.additionals.principle.partials.InsurancePrincipleAdditional')
    <script>
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            @include('insurance.additionals.principle.formJs')
            $scope.form = new InsurancePrincipleAdditional({}, {mode: 'edit', scope: $scope});
            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('insurance.principleAdditional.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('insurance.principleAdditional.index') }}?type=all";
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
            if (urlParams.get('insurance-principle-additional')) {
                let insurance = {
                    id: urlParams.get('insurance-principle-additional')
                }
                $.ajax({
                    type: 'GET',
                    url: `/admin/insurance/additional-insurance/${insurance.id}/getDataForPrincipleAdditional`,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            $scope.form.supplier_id = response.data.supplier_id;
                            $scope.form.contract_code = response.data.contract_code;
                            $scope.form.customer_mobile = response.data.customer_mobile;
                            $scope.form.customer_contact_email = response.data.customer_contact_email;
                            $scope.form.tax_code = response.data.tax_code;
                            $scope.form.premium_rate = response.data.premium_rate;
                            $scope.form.bank_province_id = response.data.bank_province_id;
                            $scope.form.bank_branch = response.data.bank_branch;
                            $scope.form.account_number = response.data.account_number;
                            $scope.form.account_name = response.data.account_name;
                            $scope.form.business_address = response.data.business_address;
                            $scope.form.customer_contact_name = response.data.customer_contact_name;
                            $scope.form.customer_contact_phone = response.data.customer_contact_phone;
                            $scope.form.customer_agent_name = response.data.customer_agent_name;
                            $scope.form.customer_agent_position = response.data.customer_agent_position;
                            $scope.form.contract_signing_date = response.data.contract_signing_date;
                            $scope.form.insurance_principle_contract_id = response.data.insurance_principle_contract_id;
                            $scope.form.insurance_principle_request_id = response.data.insurance_principle_request_id;
                            $scope.form.insurance_principle_request_code = response.data.insurance_principle_request_code;
                            $scope.form.insurance_principle_form_id = response.data.insurance_principle_form_id;
                            $scope.form.insurance_principle_form_code = response.data.insurance_principle_form_code;
                            $scope.form.bank_name = response.data.bank_name;
                            $scope.form.insurance_principle_form_after_id = response.data.id;
                            $scope.form.insurance_principle_form_after_code = response.data.code;
                            $scope.form.lc_number = response.data.lc_number;
                            $scope.form.invoice2_code = response.data.invoice2_code;
                            $scope.form.buy_contract2_code = response.data.buy_contract2_code;
                            $scope.form.buy_contract2_id = response.data.buy_contract2_id,
                            $scope.form.invoice2_id = response.data.invoice2_id,
                            $scope.form.waybill_number = response.data.waybill_number;
                            $scope.form.invoice2_date = response.data.invoice2_date;
                            $scope.form.product_name = response.data.product_name;
                            $scope.form.insurance_number_currency_id = response.data.insurance_number_currency_id;
                            $scope.form.insurance_number = response.data.insurance_number;
                            $scope.form.nation_id = response.data.nation_id;
                            $scope.form.warehouse_id = response.data.warehouse_id;
                            $scope.form.start_port_id = response.data.start_port_id;
                            $scope.form.end_port_id = response.data.end_port_id;
                            $scope.form.convey = response.data.convey;
                            $scope.form.packaging_label = response.data.packaging_label;
                            $scope.form.vehicle_number_name = response.data.vehicle_number_name;
                            $scope.form.start_date = response.data.start_date;
                            $scope.form.address_province_id = response.data.address_province_id;
                            $scope.form.release_address = response.data.supplier.fullname;
                            $scope.form.currency_id = response.data.currency_id;
                            $scope.form.inspection_agency = response.data.supplier.fullname;
                            $scope.form.compensation_agency = response.data.supplier.fullname + ' - ' + response.data.business_address + ' - ' + response.data.customer_mobile;
                            $scope.form.weight = response.data.weight;
                            $scope.form.total_insurance_foreign_number = response.data.total_insurance_foreign_number;
                            setTimeout(() => {
                                $('.select2').trigger('change');
                                $('.select-currency').trigger('change');
                                $('.bank_province_id').trigger('change');
                                $('.supplier_id').trigger('change');
                            }, 1000)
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
        });
    </script>
@endsection
