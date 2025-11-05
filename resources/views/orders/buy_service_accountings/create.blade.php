@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link type="text/css" href="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/css/dataTables.checkboxes.css" rel="stylesheet" />

@endsection

@section('title')
Hạch toán mua dịch vụ
@endsection

@section('content')
    <div ng-controller="buyService">
        @include('orders.buy_service_accountings.form')
        <div class="col-md-12">
            <div class="text-right">
                <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Lưu và Duyệt
                </button>
                <a href="{{ route('buyServiceAccounting.index') }}?type=all" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script type="text/javascript"
            src="//gyrocode.github.io/jquery-datatables-checkboxes/1.2.12/js/dataTables.checkboxes.min.js"></script>

    @include('orders.buy_service_accountings.partials.BuyServiceAccounting')
    @include('orders.buy_service_accountings.partials.BuyServiceAccountingDetail')
    @include('orders.buy_service_accountings.partials.BuyServiceAccountingDetailRequest')


    <script>
        app.controller('buyService', function ($scope, $http, $location, $sce, $timeout) {
            $scope.loading = false;
            $scope.form = new BuyServiceAccounting({}, {scope: $scope, mode: 'create'});
            $scope.arrayInclude = arrayInclude;
            $scope.isType = false;
            $scope.create = true;
            @include('orders.buy_service_accountings.formJS');


            $scope.submit = function (status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: "{{ route('buyServiceAccounting.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('buyServiceAccounting.index') }}?type=all";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading = false;
                        }
                    },
                    error: function () {
                        $scope.loading = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }

            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('buy_service_accounting_request_id')) {
                $scope.form.buy_service_accounting_request_id = urlParams.get('buy_service_accounting_request_id')
            }

            getParentInfo();

            function getParentInfo() {
                if (!$scope.form.buy_service_accounting_request_id) return;
                $scope.form.details = null;
                sendRequest({
                    type: 'GET',
                    url: `/admin/orders/buy-service-accounting-request/${$scope.form.buy_service_accounting_request_id}/getDataForAccounting`,
                    success: function(response) {
                        if (response.success) {
                            $scope.form.buy_service_accounting_request = response.data;
                            $scope.form.supplier_id = $scope.form.buy_service_accounting_request.supplier_id;
                            $scope.form.type = $scope.form.buy_service_accounting_request.type;
                            $scope.isType = true;
                            if ($scope.form.type == 1) {
                                $scope.form.insurance_principle_form_code = response.data.insurance_principle_form_code;
                                $scope.form.insurance_principle_form_id = response.data.insurance_principle_form_id;
                                $scope.form.insurance_principle_additional_code = response.data.insurance_principle_additional_code;
                                $scope.form.insurance_principle_additional_id = response.data.insurance_principle_additional_id;
                                $scope.form.insurance_principle_contract_id = response.data.insurance_principle_contract_id;
                                $scope.form.insurance_principle_contract_code = response.data.insurance_principle_contract_code;
                                $scope.form.buy_contract2_code = response.data.buy_contract2_code;
                                $scope.form.buy_contract2_id = response.data.buy_contract2_id;
                                $scope.form.supplier_id = response.data.supplier_id;
                                $scope.form.supplier_code = response.data.supplier_code;
                                $scope.form.supplier_name = response.data.supplier_name;
                                $scope.form.account_number = response.data.account_number;
                                $scope.form.tax_code = response.data.tax_code;
                                $scope.form.account_name = response.data.account_name;
                                $scope.form.business_address =   response.data.business_address;
                                $scope.form.bank_name = response.data.bank_name;
                                $scope.form.customer_mobile = response.data.customer_mobile;
                                $scope.form.bank_province_id = response.data.bank_province_id;
                                $scope.form.bank_province_name =  response.data.bank_province_name;
                                $scope.form.bank_branch =   response.data.bank_branch;
                                $scope.form.customer_contact_name = response.data.customer_contact_name;
                                $scope.form.customer_contact_phone = response.data.customer_contact_phone;
                                $scope.form.customer_contact_email = response.data.customer_contact_email;
                                $scope.form.customer_agent_name =   response.data.customer_agent_name;
                                $scope.form.customer_agent_position = response.data.customer_agent_position;
                                $scope.form.insurance_fee = response.data.insurance_fee;
                                $scope.form.deductible_level = response.data.deductible_level;
                                $scope.form.total_insurance_number = response.data.total_insurance_number;
                                $scope.form.insurance_vat_percent = response.data.insurance_vat_percent;
                                $scope.form.insurance_vat_money = response.data.insurance_vat_money;
                                $scope.form.account_debt = 44;
                                $scope.form.account_has = 99;
                                setTimeout(() => {
                                    $('.select2').trigger('change');
                                    $('.select-currency').trigger('change');
                                })
                            }
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);

            }

            $scope.changeType = function() {
                if ($scope.form.type == 1) {
                    $scope.form.account_debt = 44;
                    $scope.form.account_has = 99;
                } else {
                    $scope.form.account_debt = '';
                    $scope.form.account_has = '';
                }
            }



        })
    </script>
@endsection
