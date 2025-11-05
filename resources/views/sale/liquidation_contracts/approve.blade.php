@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
    <style>
        .quotation-area {
            border: 1px dashed grey !important;
            border-radius: 4px;
        }

        .quotation-item {
            background-color: grey !important;
            color: white;
            border-radius: 4px;
        }
    </style>
@endsection
@section('title')
    Duyệt hợp đồng
@endsection

@section('content')
    <div ng-controller="ContractApprove">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin Báo giá - Khách hàng</h4>
                        <div class="ml-auto">
                            <% contract.employee_create.info.fullname %> - <% contract.created_time %>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row" ng-cloak>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control"
                                           value="<% contract.customer.code + ' - ' + contract.customer_name %>"
                                           type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Báo giá</label>
                                    <div
                                        class="form-control">
                                        <a class="" href="/admin/quotations/<% contract.quotation.id %>/showData" target="_blank"><% contract.quotation.code %></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Số đơn hàng</label>
                                    <div class="form-control">{!! $contract->link !!}</div>

                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Bảng giá</label>
                                    <select class="form-control" ng-value="contract.price_type" disabled>
                                        <option ng-repeat="p in price_types" ng-value="p.id"
                                                ng-selected="contract.price_type == p.id">
                                            <% p.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chi tiết</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6" ng-class="{ 'offset-md-2': !form.departments_support.length }">
                                <div class="form-group">
                                </div>
                            </div>
                            <div class="col-md-12"></div>
                            @include('partials.sale.support_accounting.index')

                        </div>
                    </div>
                </div>
            </div>

        </div>


        <div class="card" ng-if="contract && contract.status == 2 && contract.approver_id == {{ Auth::user()->id }}">
            <div class="card-header">
                <h4>Duyệt hợp đồng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                                <textarea class="text-editor form-control" rows="10" ng-model="contract.approve_comment"
                                          ng-disabled="contract.status == 5">
                                    </textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                                    <strong><% errors.comment[0] %></strong>
                                </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Lịch sử duyệt</h4>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th>Tài khoản</th>
                        <th>Nội dung</th>
                        <th>Hành động</th>
                        <th>Thời gian</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="l in contract.log_approves">
                        <td>
                            <% l.employee_create.info.department.code %> - <%l.employee_create.info.fullname %>
                        </td>
                        <td>
                            <% l.note %>
                        </td>
                        <td>
                            <% l.type %>
                        </td>
                        <td>
                            <% l.created_date %>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <br>
        </div>

        <div class="text-right">
            <button class="btn btn-info btn-cons" ng-click="preview()" type="button">
                <i class="fa fa-eye"></i> Xem trước mẫu in
            </button>
            @if ($contract->canApprove())
                <button type="button" class="btn btn-info btn-cons" ng-click="printExpect()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-print"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    In dự kiến
                </button>

                <button ng-if="contract && contract.status == 2" type="button" class="btn btn-info btn-cons"
                        ng-click="changeEmployeeApprove()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>
                <button ng-if="contract && contract.status == 2" type="button" class="btn btn-success btn-cons"
                        ng-click="submitData('accept')" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button ng-if="contract && contract.status == 2" type="button" class="btn btn-danger btn-cons"
                        ng-click="submitData()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-times"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
            @endIf
            <a href="{{ route('liquidationContractIndex') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Đóng
            </a>
        </div>

        <div class="modal fade" id="previewPrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-large">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 class="semi-bold">Xem trước mẫu in hợp đồng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body modal-body-large" id="printPreview">
                        <div class="d-flex justify-content-center" ng-if="!loadingPreview && previewData.template">
                            <div class="preview-print">
                                <div class="w-100" ng-bind-html="trustAsHtml(previewData.template)"></div>
                            </div>
                        </div>
                        <div ng-if="loadingPreview">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!loadingPreview && !previewData.template">
                            Không có dữ liệu
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                            <i class="fa fa-remove"></i> Đóng
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        @include('partials.modals.searchEmployee')

        <div class="modal fade" id="contractProducts" tabindex="-1" role="dialog" aria-labelledby="contractPrododucts"
             aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 id="searchEmployeeLabel" class="semi-bold">Sản phẩm không đủ số lượng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered no-more-tables table-head-border" id="search-employee-table">
                            <thead>
                            <tr>
                                <th class="text-center v-align-middle">STT</th>
                                <th class="text-center v-align-middle">Tên sản phẩm</th>
                                <th class="text-center v-align-middle">Số lượng trong hợp đồng</th>
                                <th class="text-center v-align-middle">Số lượng trong kho</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="error in errors">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% error.product_name %></td>
                                <td><% error.quantity | number %></td>
                                <td><% error.in_stock | number %></td>
                            </tr>
                            </tbody>
                        </table>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Ghi chú duyệt</label>
                                <span class="text-danger">(*)</span>
                                <textarea rows="3" class="form-control" ng-model="form.valid_comment"></textarea>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['valid_comment']">
                            <strong><% errors['valid_comment'][0] %></strong>
                        </span>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">
                            <i class="fa fa-remove"></i> Đóng
                        </button>
                        <button type="button" class="btn btn-danger" ng-click="reject()" ng-disabled="loading.submit">
                            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                            Không duyệt
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.LiquidationContract')
    @include('partials.classes.sale.SupportAccounting')

    <script>
        var searchEmployeeType = 'Duyệt hợp đồng';
        var searchEmployeeLevel = 2;
        app.controller('ContractApprove', function ($scope, $http, $sce, $rootScope) {
            $scope.contract = new LiquidationContract(@json($data), 'show');
            $scope.form = new SupportAccounting(@json($support_accounting));
            $scope.contract.log_approves = @json($data['log_approves']);

            $scope.price_types = price_types;
            $scope.isManager = "{{Auth::user()->isRole('Trưởng phòng')}}";

            // && $scope.isManager != 1
            $scope.submitData = function (type) {
                let status = 3;
                if (type == 'accept') {
                    status = 1;
                }
                $scope.errors = {};

                if (type == 'accept') {
                    @if(! \Auth::user()->isRole('Giám đốc') && ! \Auth::user()->isRole('Ban giám đốc'))
                    if( $scope.form.department_request.month_percent || $scope.form.department_request.after_commission_percent) {
                        if((Number($scope.form.department_main_regulation.month_percent) != $scope.form.department_request.month_percent) ||
                            (Number($scope.form.department_main_regulation.after_commission_percent) != $scope.form.department_request.after_commission_percent)
                        ) {
                            toastr.warning('Đề xuất hoa hồng khác với quy chế');
                            $scope.loading = false;
                            return ;
                        }
                    }

                    @endif

                    if($scope.form.tndn != 0 || $scope.form.department_main_value.commission_get_percent == 0) {
                        let content = '';
                        if($scope.form.tndn != 0) {
                            content = 'Hợp đồng phải chịu thuế TNDN, bạn có đồng ý duyệt không?';
                        } else if($scope.form.department_main_value.commission_get_percent == 0) {
                            content = 'Thưởng năng suất bằng 0%, bạn chắc chắn muốn duyệt không?';
                        }

                        swal({
                            title: "Duyệt hợp đồng",
                            text: content,
                            type: "warning",
                            html: true,
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $scope.sendSubmit(status);
                            } else {
                                $scope.loading = false;
                            }
                            $scope.$apply();
                        })
                    } else {
                        $scope.sendSubmit(status);
                    }
                } else {
                    $scope.sendSubmit(status);
                }


            }

            $scope.sendSubmit = function (status) {
                if (!$scope.form || !$scope.form.id) return;

                let data = $scope.form.submit_data;
                data.status = status;
                data.comment = $scope.contract.approve_comment

                $scope.errors = $scope.form.validateBeforeSubmit(data, $scope.isBigBoss)
                if ($scope.errors === false || Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

                $scope.loading = true;
                $scope.errors = null;
                $.ajax({
                    type: 'POST',
                    url: "/admin/sale/liquidation_contracts/" + $scope.form.id + "/accept",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#validApprove').modal('hide');
                            window.location.href = "{{ route('liquidationContractIndex') }}?type=approved";

                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                            if (response.quantity_in_stockt_invalid) {
                                $('#contractProducts').modal('show')
                            }
                            $scope.loading = false;

                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

            ///
            $scope.previewData = {};

            $scope.preview = function () {
                window.open("{{route('contract.print', $data['id'])}}", '_blank');
                return;

                $('#previewPrint').modal('show');
                $scope.loadingPreview = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('liquidationContract.preview', $contract->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    success: function(response) {
                        if(response.success) {
                            $scope.previewData = response.data;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function() {
                        $scope.loadingPreview = false;
                        $scope.$applyAsync();
                    }
                });
            };

            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }

            $scope.changeEmployeeApprove = function() {
                if($scope.form.tndn != 0) {
                    swal({
                        title: "Duyệt hợp đồng",
                        text: `Hợp đồng phải chịu thuế TNDN, bạn đồng ý chuyển duyệt không?`,
                        type: "warning",
                        html: true,
                        showCancelButton: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Xác nhận",
                        cancelButtonText: "Hủy",
                        closeOnConfirm: true
                    }, function (isConfirm) {
                        if (isConfirm) {
                            $scope.searchEmployeeModal();
                        } else {
                            $scope.loading = false;
                        }
                        $scope.$apply();
                    })
                } else {
                    $scope.searchEmployeeModal();
                }
            };

            $scope.$on('employeeApprove', function(event, data) {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn chuyển hợp đồng này cho ${data.name} duyệt ? <br>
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
                let data = {...$scope.form.submit_data, approver_id, note};

                if (!$scope.form.checkHasRegulation(data)) {
                    return false;
                }
                $scope.errors = {};
                $scope.errors = $scope.form.checkTotal100(data, $scope.errors);
                if (Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

                $scope.loading = true;

                var url = "/admin/sale/liquidation_contracts/" + $scope.form.id + "/changeValidApprover2";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('liquidationContractIndex') }}?type=approved";
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                            $scope.loading = false;

                        }
                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.confirmChangeApprover = function() {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn chuyển hợp đồng này cho ${$scope.new_approver.name} duyệt?`,
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $scope.changeApprover($scope.new_approver);
                    }
                })
            }

            $scope.reject = function(status) {
                let data = {
                    valid_comment: $scope.form.valid_comment,
                };
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    url: "/admin/sale/liquidation_contracts/" + $scope.form.id + "/validApproveReject",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('liquidationContractIndex') }}?type=valid_waiting";
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                            $scope.loading.submit = false;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function() {
                        $scope.$applyAsync();
                        $('#contractProducts').modal('hide')
                    }
                });
            }

            $scope.printExpect = function () {
                let data = $scope.form.submit_data;
                $scope.loading = true;
                $scope.$applyAsync();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('liquidationContract.printExpectAccounting', $data['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (typeof response == 'object') {
                            if (response.success) {
                            } else {
                                $scope.errors = response.errors;
                                toastr.warning(response.message);
                            }
                        } else {
                            let newWindow = window.open("", "Dự kiến hạch toán", "");
                            newWindow.document.write(response);
                            newWindow.document.close();
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            }

            @include('partials.modals.js.searchEmployeeJs')
        });
    </script>
@endsection
