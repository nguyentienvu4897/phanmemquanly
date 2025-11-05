@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Tạo đơn bảo hiểm
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('insurance.forms.principle.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('insurance.forms.principle.partials.InsurancePrincipleForm')
    <script>
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            @include('insurance.forms.principle.formJs')
            $scope.form = new InsurancePrincipleForm({}, {mode: 'edit', scope: $scope});;
            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('insurance.principleForm.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('insurance.principleForm.index') }}?type=all";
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
            if (urlParams.get('insurance-principle-form')) {
                let insurance = {
                    id: urlParams.get('insurance-principle-form')
                }
                let supplier = $scope.supplierId.find(i => i.insurance_principle_request_id === parseInt(insurance.id));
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
                    sendRequest({
                        type: 'GET',
                        url: `/admin/insurance/form-insurance/${insurance.id}/getDataForPrincipleRequest`,
                        success: function(response) {
                            if (response.success) {
                                $scope.form.insurance_principle_request_id = response.data.id;
                                $scope.form.insurance_principle_request_code = response.data.code;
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
                                $scope.form.total_insurance_foreign_number = response.data.total_insurance_number;
                                $scope.form.currency_id = response.data.currency_id;
                                $scope.form.inspection_agency = response.data.supplier.fullname;
                                $scope.form.compensation_agency = response.data.supplier.fullname + ' - ' + response.data.business_address + ' - ' + response.data.customer_mobile;
                                $scope.form.weight = response.data.weight;
                                setTimeout(() => {
                                    $('.select2').trigger('change');
                                    $('.select-currency').trigger('change');
                                    $('.bank_province_id').trigger('change');
                                })

                            } else {
                                toastr.warning(response.message);
                            }
                        }
                    });
                }
            }
        });
    </script>
@endsection
