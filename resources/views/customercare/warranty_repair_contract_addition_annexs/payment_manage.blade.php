@extends('layouts.app')

@section('title')
    Quản lý hợp đồng
@endsection

@section('content')
    <div ng-controller="Contract">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12">
                                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#thanhtoan"
                                           role="tab" aria-expanded="true">Thanh toán</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#bangiao" role="tab"
                                           aria-expanded="false">Bàn giao, lắp đặt</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#hachtoan"
                                           role="tab" aria-expanded="false">Hạch toán</a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0 active" id="thanhtoan">
                                        <table class="table table-hover table-condensed table-bordered table-head-border">
                                            <thead>
                                            <tr>
                                                <th class="text-center v-align-middle">Lần thanh toán</th>
                                                <th class="text-center v-align-middle">Số tiền</th>
                                                <th class="text-center v-align-middle">Đã thanh toán</th>
                                                <th class="text-center v-align-middle">Còn lại</th>
                                                <th class="text-center v-align-middle">Hành động</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat-start="item in form.payments track by $index">
                                                <td rowspan="<% (item.rowspan || 1) %>" class="text-center v-align-middle">Lần <% $index + 1 %></td>
                                                <td class="text-right v-align-middle"><% item.amount %></td>
                                                <td class="v-align-middle" style="width: 500px">
                                                    <div>Đã thanh toán</div>
                                                </td>
                                                <td class="text-right v-align-middle">
                                                    <div>0</div>
                                                </td>
                                                <td class="text-center v-align-middle">
                                                </td>
                                            </tr>
                                            <tr ng-repeat-end class="d-none" id="requests-row<% $index %>" style="background: #f1f1f1">
                                                <td colspan="4">
                                                    <div id="requests-<% $index %>" data-index="<% $index %>" class="requests">
                                                        <ul>
                                                            <li><b>Danh sách phiếu đề nghị thanh toán:</b></li>
                                                            <li ng-repeat="req in item.payment_requests">
                                                                - Ngày <% req.created_at | toDate | date:'dd/MM/yyyy' %> đề nghị thanh toán <% req.amount | number %>
                                                                (Phiếu <a href="javascript:void(0)" ng-click="showRequestDetails(req)"><% req.code %></a>)
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="tab-pane p-0" id="bangiao">
                                        Bàn giao
                                    </div>
                                    <div class="tab-pane position-relative" id="hachtoan">
                                        <!-- <a class="btn btn-primary text-light" href="" style="position: absolute; top: 0; right: 0; z-index: 1">
                                            <i class="fa fa-print"></i> In
                                        </a> -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="text-right mb-2">
                                                    <a class="btn btn-primary" target="_blank" href="{{ route('WarrantyRepairContracts.printAccounting', $contract->id) }}">
                                                        <i class="fa fa-print"></i> In chi tiết
                                                    </a>
                                                    <a class="btn btn-primary" target="_blank" href="{{ route('WarrantyRepairContracts.printAccounting', $contract->id) }}">
                                                        <i class="fa fa-print"></i> In
                                                    </a>
                                                </div>
                                                <iframe style="width: 100%; min-height: 900px" src="{{ route('WarrantyRepairContracts.printAccounting', $contract->id) }}"></iframe>
                                            </div>
                                            <div class="col-md-12">
                                                <hr>
                                                <div class="form-group">
                                                    <label>File đính kèm: </label>
                                                    <div class="d-flex">
                                                        <div class="document-item" ng-repeat="d in contract.documents">
                                                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                                        </div>
{{--                                                        @if ($contract->canUpdateValidDocument())--}}
{{--                                                            <div class="document-item" ng-repeat="d in addition_documents"--}}
{{--                                                                 title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['valid_approve_document.' + $index]}">--}}
{{--                                                                <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>--}}
{{--                                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>--}}
{{--                                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>--}}
{{--                                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>--}}
{{--                                                                <input class="d-none valid_approve_document" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="valid_approve_document[]">--}}
{{--                                                            </div>--}}
{{--                                                            <div class="document-item">--}}
{{--                                                                <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>--}}
{{--                                                            </div>--}}
{{--                                                        @endIf--}}
                                                    </div>
                                                </div>
{{--                                                @if ($contract->canUpdateValidDocument())--}}
{{--                                                    <button type="button" class="btn btn-info btn-cons" ng-click="updateDocuments()"--}}
{{--                                                            ng-disabled="loading.document || !addition_documents || !addition_documents.length">--}}
{{--                                                        <i ng-if="!loading.document" class="fa fa-save"></i>--}}
{{--                                                        <i ng-if="loading.document" class="fa fa-spin fa-spinner"></i>--}}
{{--                                                        Cập nhật--}}
{{--                                                    </button>--}}
{{--                                                @endIf--}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <b>Số hợp đồng:</b> <% form.code %>
                        </div>
                        <div class="form-group">
                            <b>Ngày lập:</b> {{ \Carbon\Carbon::parse($data['created_at'])->format('d/m/Y') }}
                        </div>
                        <div class="form-group">
                            <b>Khách hàng:</b> <% form.customer_name %>
                        </div>
                        <div class="form-group">
                            <b>Tổng giá trị:</b> {{formatCurrency($contract->total_after_vat)}}
                        </div>
                        <div class="form-group">
                            <b>Đã thanh toán:</b> <% contract.payed | number %> (<% contract.payed_percent %>%)
                        </div>
                        <div class="form-group">
                            <div ng-if="contract.payed < contract.payed_cost">
                                <b>Còn lại:</b> <% contract.remain | number %> (<% contract.pay_remain_percent %>%)
                            </div>
                            <div ng-if="contract.payed >= contract.payed_cost" class="text-success"><i class="fa fa-check-circle"></i> Đã hoàn thành</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="text-right">
            <a href="{{ route('firmContract.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>

        {{--    <div class="modal fade" id="create-payment-request">--}}
        {{--        <div class="modal-dialog modal-lg">--}}
        {{--            <div class="modal-content">--}}
        {{--                <div class="modal-header">--}}
        {{--                    <h4 class="modal-title">Tạo đề nghị thanh toán</h4>--}}
        {{--                    <button type="button" class="close" data-dismiss="modal">&times;</button>--}}
        {{--                </div>--}}

        {{--                <div class="modal-body">--}}
        {{--                    @include('accounting.payment_requests.form')--}}
        {{--                </div>--}}

        {{--                <div class="modal-footer">--}}
        {{--                    <button type="button" class="btn btn-success btn-cons" ng-click="createPaymentRequest()" ng-disabled="loading.create">--}}
        {{--                        <i ng-if="!loading.create" class="fa fa-save"></i>--}}
        {{--                        <i ng-if="loading.create" class="fa fa-spin fa-spinner"></i>--}}
        {{--                        Lưu--}}
        {{--                    </button>--}}
        {{--                    <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">--}}
        {{--                        <i class="fa fa-remove"></i> Hủy--}}
        {{--                    </a>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        {{--        </div>--}}
        {{--    </div>--}}

        {{--    <div class="modal fade" id="show-payment-request">--}}
        {{--        <div class="modal-dialog modal-lg">--}}
        {{--            <div class="modal-content">--}}
        {{--                <div class="modal-header">--}}
        {{--                    <h4 class="modal-title">Đề nghị thanh toán</h4>--}}
        {{--                    <button type="button" class="close" data-dismiss="modal">&times;</button>--}}
        {{--                </div>--}}

        {{--                <div class="modal-body">--}}
        {{--                    <div ng-if="loading.show">--}}
        {{--                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu--}}
        {{--                    </div>--}}
        {{--                    <div ng-if="!loading.show">--}}
        {{--                        @include('accounting.payment_requests.show')--}}
        {{--                    </div>--}}
        {{--                </div>--}}

        {{--                <div class="modal-footer">--}}
        {{--                    <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">--}}
        {{--                        <i class="fa fa-remove"></i> Đóng--}}
        {{--                    </a>--}}
        {{--                </div>--}}
        {{--            </div>--}}
        {{--        </div>--}}
        {{--    </div>--}}

    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    @include('partials.classes.accounting.PaymentRequest')
    @include('customercare.warranty_repair_information_requests.WRInformation')
    <script>
        app.controller('Contract', function($scope, $http, $location, $sce) {
            $scope.loading = {};
            $scope.form = new WRInformation(@json($data), {scope: $scope, mode: 'show'});
            $scope.addition_documents = [];
            $scope.getFileName = getFileName;
                console.log($scope.form)
            $scope.createPaymentRequestModal = function(payment) {
                let request = {
                    payment: payment,
                    contract: payment.contract,
                    customer: {
                        id: payment.contract.customer_id,
                        fullname: payment.contract.customer_name
                    }
                }
                $scope.form = new PaymentRequest(request);
                $('#create-payment-request').modal('show');
            }

            $scope.createPaymentRequest = function() {
                if (!$scope.form) return;
                $scope.loading.create = true;
                $scope.errors = {};

                $.ajax({
                    url: "{{ route('paymentRequest.store') }}",
                    type: 'POST',
                    data: $scope.form.submit_data,
                    success: function(response) {
                        if (response.success) {
                            $('#create-payment-request').modal('hide');
                            $scope.errors = null;
                            toastr.success(response.message);
                            $scope.form.payment.addPaymentRequest(response.data);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.create = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.showRequestDetails = function(req) {
                $('#show-payment-request').modal('show');
                $scope.loading.show = true;

                $.ajax({
                    url: "/admin/accounting/payment_requests/" + req.id + '/show',
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.request = new PaymentRequest(response.data, 'show');
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.show = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.addFile = function() {
                if (!$scope.addition_documents) $scope.addition_documents = [];
                $scope.addition_documents.push({});
            }

            $scope.removeFile = function(index) {
                $scope.addition_documents.splice(index, 1);
            }

            $scope.updateDocuments = function() {
                if (!$scope.addition_documents || !$scope.addition_documents.length) return;
                $scope.loading.document = true;
                $scope.errors = null;
                let data = new FormData();
                $scope.addition_documents.forEach((val, index) => {
                    data.append('valid_approve_document[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: "/admin/sale/firm-contracts/" + $scope.contract.id + "/updateDocuments",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.contract.documents = response.data;
                            $scope.addition_documents = [];
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.document = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $(document).on('change', '.valid_approve_document', function (e) {
                let index = $(this).data('index');
                let filename = e.target.files[0].name;
                $scope.addition_documents[index].name = filename;
                $scope.$apply();
            })

            $(document).on('show.bs.collapse', '.requests', function () {
                let index = $(this).data('index');
                $("#requests-row" + index).removeClass('d-none');
                $scope.contract.payments[index].rowspan = 2;
                $scope.$apply();
            })

            $(document).on('hidden.bs.collapse', '.requests', function () {
                let index = $(this).data('index');
                $("#requests-row" + index).addClass('d-none');
                $scope.contract.payments[index].rowspan = 1;
                $scope.$apply();
            })
        })
    </script>
@endsection
