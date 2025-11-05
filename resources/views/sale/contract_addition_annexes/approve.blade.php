@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Duyệt phụ lục hợp đồng
@endsection

@section('content')
    <div ng-controller="Contract">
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
                                    <label class="form-label">Số hợp đồng</label>
                                    <div class="form-control">{!! $object->parent_contract->link !!}</div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Số phụ lục</label>
                                    <div class="form-control">{!! $object->link !!}</div>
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

        <hr>

        @if ($object->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
						<textarea class="text-editor form-control" rows="3" ng-model="contract.approve_comment">
						</textarea>
                        <span class="invalid-feedback d-block" role="alert">
							<strong><% errors['approve_comment'][0] %></strong>
						</span>
                    </div>
                </div>
            </div>
        @else
            <div class="card" ng-if="contract.approve_comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
						<textarea class="text-editor form-control" rows="3" ng-model="contract.approve_comment" disabled>
						</textarea>
                    </div>
                </div>
            </div>
        @endIf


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

            <button type="button" class="btn btn-info btn-cons" ng-click="printExpect()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-print"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                In dự kiến
            </button>

            @if ($object->canApprove())
                <button type="button" class="btn btn-info btn-cons"
                        ng-click="changeEmployeeApprove()" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>

                <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"
                        ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-check"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="submit(3)"
                        ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
                <a href="{{ route('ContractAdditionAnnex.index') }}?type=approve" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @else
                <a href="{{ route('ContractAdditionAnnex.index') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @endIf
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
    @include('partials.classes.sale.ContractAdditionAnnex')
    <script>
        var searchEmployeeType = 'Duyệt hợp đồng';
        var searchEmployeeLevel = 2;
        app.controller('Contract', function ($scope) {
            $scope.loading = {};
            $scope.form = new SupportAccounting(@json($support_accounting), {scope: $scope});
            $scope.isBigBoss = @if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc')) true @else false @endif;
            $scope.isManager = "{{Auth::user()->isRole('Trưởng phòng')}}";
            $scope.price_types = price_types;

            $scope.getFileName = getFileName;

            $scope.contract = new ContractAdditionAnnex(@json($data), {mode: 'show'});
            $scope.contract.log_approves = @json($data['log_approves']);

            $scope.submit = function(status) {
                $scope.loading.submit = true;
                $scope.errors = {};

                if(status == 1) {
                    @if(! \Auth::user()->isRole('Giám đốc') && ! \Auth::user()->isRole('Ban giám đốc'))
                    if( $scope.form.department_request.month_percent || $scope.form.department_request.after_commission_percent) {
                        if( $scope.form.department_request.month_percent || $scope.form.department_request.after_commission_percent) {
                            if((Number($scope.form.department_main_regulation.month_percent) != $scope.form.department_request.month_percent) ||
                                (Number($scope.form.department_main_regulation.after_commission_percent) != $scope.form.department_request.after_commission_percent)
                            ) {
                                toastr.warning('Đề xuất hoa hồng khác với quy chế');
                                $scope.loading.submit = false;
                                return ;
                            }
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
                                $scope.loading.submit = false;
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

            $scope.sendSubmit = function(status) {
                if (!$scope.form || !$scope.form.id) return;

                let data = $scope.form.submit_data;
                data.status = status;
                data.comment = $scope.contract.approve_comment;

                $scope.errors = $scope.form.validateBeforeSubmit(data, $scope.isBigBoss)
                if ($scope.errors === false || Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0))
                {
                    $scope.loading.submit = false;
                    return false;
                }

                $scope.loading.submit = true;
                $scope.errors = null;
                $.ajax({
                    type: 'POST',
                    url: "/admin/sale/contract_addition_annexes/" + $scope.form.id + "/accept",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#validApprove').modal('hide');
                            window.location.href = "{{ route('ContractAdditionAnnex.index') }}?type=approved";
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

            $scope.reject = function(status) {
                let data = {
                    valid_comment: $scope.form.valid_comment,
                };
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    url: "/admin/sale/contract_addition_annexes/" + $scope.form.id + "/validApproveReject",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('ContractAdditionAnnex.index') }}?type=valid_waiting";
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
                            $scope.loading.submit = false;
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
                    text: `Bạn chắc chắn muốn chuyển hợp đồng này cho ${data.name} duyệt? <br>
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

                $scope.loading.submit = true;
                var url = "/admin/sale/contract_addition_annexes/" + $scope.form.id + "/changeValidApprover2";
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
                            window.location.href = "{{ route('ContractAdditionAnnex.index') }}?type=approved";
                        } else {
                            console.log(response.errors)
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.printExpect = function() {
                let data = $scope.form.submit_data;
                $scope.loading.submit = true;
                $scope.$applyAsync();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('ContractAdditionAnnex.printExpectAccounting', $data['id']) }}",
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
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.preview = function () {
                window.open("{{route('ContractAdditionAnnex.print', $data['id'])}}", '_blank');
            };

            @include('partials.modals.js.searchEmployeeJs')
        });
    </script>
@endsection
