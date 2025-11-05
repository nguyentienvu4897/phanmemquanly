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
    Duyệt đơn hàng
@endsection

@section('content')
    <div ng-controller="ContractApprove">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin Báo giá - Khách hàng</h4>
                        <div class="ml-auto">
                            <% form.employee_create.info.fullname %> - <% form.created_time %>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row" ng-cloak>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control"
                                           value="<% form.customer.code + ' - ' + form.customer_name %>"
                                           type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Báo giá</label>
                                    <div
                                        class="form-control">
                                        <a class="" href="/admin/quotations/<% form.quotation.id %>/showData" target="_blank"><% form.quotation.code %></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Số đơn hàng</label>
                                    <div class="form-control">{!! $object->link !!}</div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Bảng giá</label>
                                    <select class="form-control" ng-value="form.price_type" disabled>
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
                                    {{--                                    <label class="form-label">Hợp đồng</label>--}}
                                    {{--                                    <div class="form-control">{!! $contract->link !!}</div>--}}
                                </div>
                            </div>
                            <div class="col-md-12"></div>
                            @include('partials.sale.support_accounting.index', ['object_name' => 'form_approve', 'no_comment' => true])

                        </div>
                    </div>
                </div>
            </div>

        </div>

        @if ($object->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Duyệt đơn hàng</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment">
                                    </textarea>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.comment">
                                    <strong><% errors.comment[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
        @endif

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
                    <tr ng-repeat="l in form.log_approves">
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
            @if ($object->canApprove())
                <button type="button" class="btn btn-info btn-cons" ng-click="printExpect()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-print"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    In dự kiến
                </button>
                <button type="button" class="btn btn-info btn-cons"
                        ng-click="changeEmployeeApprove()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-if="isBigBoss || !form_approve.department_main_regulation.change_approver || form_approve.status == 1"
                        ng-click="accept()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons"
                        ng-click="reject()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-times"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
            @endIf
            <a href="{{ route('liquidationOrder.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Đóng
            </a>
        </div>

        <div class="modal fade" id="changeApproverModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Chuyển duyệt</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Người duyệt mới</label>
                            <input class="form-control" ng-value="new_approver.name" disabled>
                        </div>
                        <div class="form-group">
                            <label>Chức vụ <span class="text-danger">(*)</span></label>
                            <select class="form-control" ng-model="new_approver.role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="r in new_approver.roles" ng-value="r.id"
                                        ng-selected="r.id == new_approver.role_id">
                                    <% r.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.role_id">
                            <strong><% errors.role_id[0] %></strong>
                        </span>
                        </div>
                        <div class="form-group">
                            <label>Ghi chú <span class="text-danger">(*)</span></label>
                            <textarea class="form-control" ng-model="new_approver.note"></textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                            <strong><% errors.note[0] %></strong>
                        </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-info btn-cons"
                                ng-click="confirmChangeApprover()" ng-disabled="loading">
                            <i ng-if="!loading" class="fa fa-save"></i>
                            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                            Chuyển duyệt
                        </button>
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

    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.SupportAccounting')
    @include('partials.classes.sale.LiquidationOrder')
    <script>
        var searchEmployeeType = 'Duyệt hợp đồng';
        var searchEmployeeLevel = 2;
        app.controller('ContractApprove', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new LiquidationOrder(@json($data), 'show');
            $scope.form_approve = new SupportAccounting(@json($dataApprove));
            $scope.isBigBoss = @if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc')) true @else false @endif;
            $scope.form.log_approves = @json($data['log_approves']);
            $scope.isManager = "{{Auth::user()->isRole('Trưởng phòng')}}";
            $scope.price_types = price_types;

            $scope.accept = function () {
                $scope.errors = {};
                @if(! \Auth::user()->isRole('Giám đốc') && ! \Auth::user()->isRole('Ban giám đốc'))
                if( $scope.form_approve.department_request.month_percent || $scope.form_approve.department_request.after_commission_percent) {
                    if((Number($scope.form_approve.department_main_regulation.month_percent) != $scope.form_approve.department_request.month_percent) ||
                        (Number($scope.form_approve.department_main_regulation.after_commission_percent) != $scope.form_approve.department_request.after_commission_percent)
                    ) {
                        toastr.warning('Đề xuất hoa hồng khác với quy chế');
                        $scope.loading = false;
                        return ;
                    }
                }

                @endif

                if($scope.form_approve.tndn != 0 || $scope.form_approve.department_main_value.commission_get_percent == 0) {
                    let content = '';
                    if($scope.form_approve.tndn != 0) {
                        content = 'Hợp đồng phải chịu thuế TNDN, bạn có đồng ý duyệt không?';
                    } else if($scope.form_approve.department_main_value.commission_get_percent == 0) {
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
                            $scope.sendSubmit();
                        } else {
                            $scope.loading = false;
                        }
                        $scope.$apply();
                    })
                } else {
                    $scope.sendSubmit();
                }

            }

            $scope.sendSubmit = function () {
                let data = {
                    comment: $scope.form.approve_comment,
                    ...$scope.form_approve.submit_data
                };

                $scope.errors = $scope.form_approve.validateBeforeSubmit(data, $scope.isBigBoss)
                if ($scope.errors === false || Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

                $scope.loading = true;
                $scope.errors = {};

                var url = "{{ route('liquidationOrder.accept', $object->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('liquidationOrder.index') }}?type=approved";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$apply();
                    }
                });
            }

            $scope.reject = function () {
                $scope.loading = true;
                $scope.errors = {};

                let dataSubmit = {
                    comment: $scope.form.approve_comment,
                };

                var url = "{{ route('liquidationOrder.reject', $object->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: dataSubmit,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('liquidationOrder.index') }}?type=waiting";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$apply();
                    }
                });
            }

            $scope.previewData = {};

            $scope.preview = function () {
                window.open("{{route('liquidationOrder.print', $data['id'])}}", '_blank');
                return;
                $('#previewPrint').modal('show');
                $scope.loadingPreview = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('liquidationOrder.preview', $object->id) }}",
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
                if($scope.form_approve.tndn != 0) {
                    swal({
                        title: "Duyệt đơn hàng",
                        text: `Đơn hàng phải chịu thuế TNDN, bạn đồng ý chuyển duyệt không?`,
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

            $scope.changeApprover = function (approver) {
                let data = {...approver, ...$scope.form_approve.submit_data};

                if (!$scope.form_approve.checkHasRegulation(data)) {
                    return false;
                }
                $scope.errors = {};
                $scope.errors = $scope.form_approve.checkTotal100(data, $scope.errors);
                if (Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

                $scope.loading = true;

                var url = "{{ route('liquidationOrder.changeApprover2', $object->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('liquidationOrder.index') }}?type=waiting";
                            toastr.success(response.message);
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.$on('employeeApprove', function(event, data) {
                $("#changeApproverModal").modal('show');
                $scope.new_approver = {
                    id: data.id,
                    approver_id: data.id,
                    name: data.name,
                    roles: data.roles,
                    role_id: data.roles[0].id
                };
            });

            $scope.confirmChangeApprover = function() {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn chuyển đơn hàng này cho ${$scope.new_approver.name} duyệt?`,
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

            @include('partials.modals.js.searchEmployeeJs')

                $scope.updateStock = function(form) {
                if (!form.products || !form.products.length) return;
                if (!form.warehouse_liquidation_id) {
                    form.products.forEach(val => {
                        val.in_stock = 0;
                        val.prepick_qty = 0;
                    })
                } else {
                    let products = form.products.map(val => ({
                        product_id: val.product_id,
                        unit_id: val.unit_id,
                    }))

                    sendRequest({
                        type: 'POST',
                        url: "{{ route('warehouseInfo.stockOfProducts') }}",
                        data: {
                            warehouse_id: form.warehouse_liquidation_id,
                            products: products,
                            customer_id: form.customer_id
                        },
                        success: (response) => {
                            if (response.success) {
                                form.updateInStock(response.data);
                            } else {
                                toastr.warning(response.message);
                            }
                        }
                    }, $scope);
                }
            }
            $scope.updateStock($scope.form);

            $scope.printExpect = function() {
                let data = $scope.form_approve.submit_data;
                $scope.loading = true;
                $scope.$applyAsync();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('liquidationOrder.printExpectAccounting', $data['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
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
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            }
        });
    </script>
@endsection
