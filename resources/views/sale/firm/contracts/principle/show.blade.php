@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .quotation-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .quotation-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
        .nav-quotation.nav-tabs .nav-link.active {
            background: #fff;
            color: #007bff;
        }
    </style>
@endsection
@section('title')
    Chi tiết hợp đồng nguyên tắc: {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="ContractShow">
        @include('sale.firm.contracts.principle.form_show')

        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In hợp đồng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu in</option>
                                <option ng-value="t.id" ng-repeat="t in printOptions"><% t.title %></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                <i class="fa fa-print"></i> IN
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmContract')
    <script>
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.price_types = price_types;
            $scope.form = new FirmContract(@json($data), {mode: 'show', scope: $scope});
            $scope.form.firm_quotation_id = {{ $firm_quotation->id }};
            $scope.form.firm_quotation_code = '{{ $firm_quotation->code }}';
            $scope.form.isShow = true;
            $scope.form.export_cols = [{id: $scope.form.id, code: 'Hợp đồng'}, ...($scope.form.addition_annexes || [])];
            $scope.form.log_approves = @json($data['log_approves']);
            $scope.loading = {};

            $scope.getExportSummary = function() {
                sendRequest({
                    type: 'GET',
                    url: "{{ route('firmContract.getExportSummary', $data['id']) }}",
                    success: function(response) {
                        if (response.success) {
                            $scope.form.calculateExportSummary(response.data);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            }

            $scope.getExportSummary();

            $scope.printOptions = [
                {
                    id: 1,
                    title: 'In hợp đồng',
                    url: '{{ route('firmContract.print', ['id' => 'contractId']) }}'
                },
                {
                    id: 2,
                    title: 'In phụ lục hàng hóa - mẫu 1',
                    url: '{{ route('firmContract.printExtraProduct', ['id' => 'contractId']) }}?template_type=1'
                },
                {
                    id: 3,
                    title: 'In phụ lục hàng hóa - mẫu 2',
                    url: '{{ route('firmContract.printExtraProduct', ['id' => 'contractId']) }}?template_type=1'
                }
            ];
            $scope.contractId = null;
            $(document).on('click', '.print-project-quotation', function (event) {
                event.preventDefault();
                $scope.contractId = $(this).data('id');
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $scope.handlePrint = function () {
                if ($scope.template_id) {
                    let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                    let url = o.url.replace('contractId', $scope.contractId);
                    window.open(url, '_blank').focus();
                }
            }

            $scope.reject = function () {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn không duyệt hợp đồng này? <br>
                <div class="form-group text-left">
                    <label class="form-label">Ghi chú</label>
                    <span class="text-danger">(*)</span>
                    <textarea rows="3" class="form-control" id="text"></textarea>
                    <span class="invalid-feedback d-none" role="alert" id="required_note">
                        <strong>Bạn phải nhập ghi chú </strong>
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
                        $scope.loading.submit = true;
                        $scope.errors = null;
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('principleContract.denyApprove', $firm_contract->id) }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data : {
                                note: val
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    $('#validApprove').modal('hide');
                                    @if($firm_contract->type == \App\Model\Sale\Firm\Contract\FirmContract::HDNT_PLBS)
                                        window.location.href = "{{ route('firmContractAdditionAnnexes.index', ['contract_type' => $firm_contract->type]) }}";
                                    @else
                                        window.location.href = "{{ route('firmContract.index', ['contract_type' => $firm_contract->type]) }}";
                                    @endif
                                } else {
                                    toastr.warning(response.message);
                                    $scope.errors = response.errors;
                                }
                            },
                            error: function(err) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function() {
                                $scope.loading.submit = false;
                                $scope.$applyAsync();
                            }
                        });
                    }
                })
            }

            $scope.rejectExtend = function () {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn không duyệt gia hạn hợp đồng này? <br>
                <div class="form-group text-left">
                    <label class="form-label">Ghi chú</label>
                    <span class="text-danger">(*)</span>
                    <textarea rows="3" class="form-control" id="text"></textarea>
                    <span class="invalid-feedback d-none" role="alert" id="required_note">
                        <strong>Bạn phải nhập ghi chú </strong>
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
                        $scope.loading.submit = true;
                        $scope.errors = null;
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('principleContract.denyExtend', $firm_contract->id) }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data : {
                                note: val
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    $('#validApprove').modal('hide');
                                    window.location.href = "{{ route('firmContract.index', ['contract_type' => $firm_contract->type]) }}";
                                } else {
                                    toastr.warning(response.message);
                                    $scope.errors = response.errors;
                                }
                            },
                            error: function(err) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function() {
                                $scope.loading.submit = false;
                                $scope.$applyAsync();
                            }
                        });
                    }
                })
            }

            $scope.approvedExtend = function (data) {
                $scope.loading.submit = true;
                $scope.errors = null;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('principleContract.approvedExtend', $firm_contract->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#validApprove').modal('hide');
                            window.location.href = "{{ route('firmContract.index', ['contract_type' => $firm_contract->type]) }}";
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.cancelApprove = function () {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn thực hiện thao tác này? <br>
                    <div class="form-group text-left">
                        <label class="form-label">Ghi chú</label>
                        <span class="text-danger">(*)</span>
                        <textarea rows="3" class="form-control" id="text"></textarea>
                        <span class="invalid-feedback d-none" role="alert" id="required_note">
                            <strong>Bạn phải nhập ghi chú </strong>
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
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('firmContract.cancelApprove', $data['id']) }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data: {
                                approve_comment: val
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    window.location.reload();
                                } else {
                                    $scope.errors = response.errors;
                                    toastr.warning(response.message);
                                }
                            },
                            error: function(err) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function() {
                                $scope.loading = false;
                                $scope.$applyAsync();
                            }
                        });
                    }

                })

            }
        });
        $(document).on('click', '.nav-quotation-detail .nav-link', function () {
            let href = $(this).attr('href');
            if ($(`${href} .nav-item`).length) {
                $(`${href} .nav-link:first`).addClass('active')
                $(`${href} .tab-pane:first`).addClass('active')
            }
        })




    </script>
@endsection
