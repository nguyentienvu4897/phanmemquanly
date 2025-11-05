@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Quyết toán hợp đồng - {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="LiquidationRecordController">
        @include('sale.settlement_contract.form')
        @include('partials.modals.searchEmployee')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.SettlementContract')
    <script>
        const searchEmployeeType = 'Ban giám đốc duyệt quyết toán hợp đồng';
        const searchEmployeeLevel = 2;
        app.controller('LiquidationRecordController', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new SettlementContract(@json($data), { mode: 'show', scope: $scope});

            $scope.form.contractable = @json($data);
            $scope.form.settlement_month_percent = $scope.form.settlement_after_commission_percent = null;
            $scope.form.log_approves = @json($data['log_approves']);

            $scope.getDataForSettlementContract = function (){
                const receive_percent = $scope.form.receive_percent;
                $scope.form.receive_percent = 0;
                let url = '{{ route('settlementContract.getDataForSettlementContract') }}'
                let data = {
                    contractable_id: {{ $object->contractable_id }},
                    contractable_type: '{{ addslashes($object->contractable_type) }}',
                    product_export_request_id: {{ $object->product_export_request_id ?: 0 }},
                    calculate_interest: $scope.form.calculate_interest ? 1 : 0
                }
                sendRequest({
                    type: 'GET',
                    url,
                    data,
                    success: function (response) {
                        if (response.success) {
                            $scope.form.days_calculate_interest = response.data.days_calculate_interest;
                            $scope.form.payment_due_date = response.data.payment_due_date;
                            $scope.form.export_info = response.data.export_info;
                            $scope.form.annex_info = response.data.annex_info;
                            $scope.form.settlement_info = response.data.settlement_info;
                            $scope.form.support_accounting = response.data.support_accounting;
                            $scope.form.receive_percent = receive_percent;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }

            @include('partials.modals.js.searchEmployeeJs')

            $scope.$on('employeeApprove', function(event, data) {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn chuyển quyết toán hợp đồng này cho ${data.name} duyệt? <br>
                <div class="form-group text-left">
                    <label class="form-label">Ghi chú chuyển duyệt</label>
                    <span class="text-danger">(*)</span>
                    <textarea rows="3" class="form-control" id="text"></textarea>
                    <span class="invalid-feedback d-none" role="alert" id="required_note">
                        <strong>Bạn phải nhập ghi chú chuyển duyệt</strong>
                    </span>
                </div>`,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    // showLoaderOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                }, function(isConfirm) {
                    let val = document.getElementById('text').value;
                    if (isConfirm === false) return false;
                    if (val === "") {
                        $('#required_note').removeClass('d-none').addClass('d-block')
                        return false
                    } else {
                        $scope.changeValidApprover(data.id, val);
                    }
                })
            });

            $scope.changeValidApprover = function (approver_id, note) {
                let data = {
                    approver_id,
                    note,
                    amount_calculate_interest: $scope.form._amount_calculate_interest
                };
                $scope.loading.submit = true;

                data = jsonToFormData(data);
                if ($scope.form.addition_attachments) {
                    $scope.form.addition_attachments.forEach((a, ia) => {
                        if (a.submit_data) data.append(`attachments[${ia}]`, a.submit_data);
                    })
                }

                const url = "/admin/sale/settlement_contracts/" + $scope.form.id + "/changeValidApprover";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('settlementContract.index') }}?type=all";
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                            $scope.loading.submit = false;
                        }
                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.approve = function (status, reject_note = '') {
                $scope.loading.submit = true;
                let data = {
                    status,
                    reject_note,
                    calculate_interest: $scope.form.calculate_interest,
                    interest_rate: $scope.form._interest_rate,
                    amount_interest: $scope.form._amount_interest,
                    receive_percent: $scope.form.receive_percent,
                    settlement_month_percent: $scope.form.settlement_month_percent,
                    settlement_after_commission_percent: $scope.form.settlement_after_commission_percent,
                    tndn_extra: $scope.form._tndn_extra || 0,
                    tndn_extra_option: $scope.form.tndn_extra_option,
                    approver_comment: $scope.form.approver_comment,
                    date_accounting: $scope.form.date_accounting,
                    support_customer_1: $scope.form.support_customer_1,
                    support_customer_2: $scope.form.support_customer_2
                }
                data = jsonToFormData(data);
                if ($scope.form.addition_attachments) {
                    $scope.form.addition_attachments.forEach((a, ia) => {
                        if (a.submit_data) data.append(`attachments[${ia}]`, a.submit_data);
                    })
                }
                $.ajax({
                    type: 'POST',
                    url: "{{ route('settlementContract.approve', $data['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            if (status == 5) {
                                window.location.href = "{{ route('settlementContract.index', ["type" => "accounting"]) }}";
                            } else if(status == 4) {
                                window.location.href = "{{ route('settlementContract.index', ["type" => "waiting"]) }}";
                            } else {
                                if ($scope.form.status == 4) {
                                    window.location.href = "{{ route('settlementContract.index', ["type" => "accounting"]) }}";
                                } else if($scope.form.status == 2 || $scope.form.status == 3) {
                                    window.location.href = "{{ route('settlementContract.index', ["type" => "waiting"]) }}";
                                }
                            }
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.reject = function () {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn không duyệt quyết toán này <br>
                <div class="form-group text-left">
                    <label class="form-label">Ghi chú không duyệt</label>
                    <span class="text-danger">(*)</span>
                    <textarea rows="3" class="form-control" id="text"></textarea>
                    <span class="invalid-feedback d-none" role="alert" id="required_note">
                        <strong>Bạn phải nhập ghi chú không duyệt</strong>
                    </span>
                </div>`,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    // showLoaderOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                }, function(isConfirm) {
                    let val = document.getElementById('text').value;
                    if (isConfirm === false) return false;
                    if (val === "") {
                        $('#required_note').removeClass('d-none').addClass('d-block')
                        return false
                    } else {
                        $scope.approve(6, val);
                    }
                })
            }

            @include('sale.settlement_contract.formJs')
        });
    </script>
@endsection
