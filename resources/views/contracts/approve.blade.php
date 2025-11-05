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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control"
                                           value="<% contract.customer.code + ' - ' + contract.customer_name %>"
                                           type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số hợp đồng</label>
                                    <div class="form-control">{!! $contract->link !!}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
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
                                    {{--                                    <label class="form-label">Hợp đồng</label>--}}
                                    {{--                                    <div class="form-control">{!! $contract->link !!}</div>--}}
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
                <button type="button" class="btn btn-info btn-cons" ng-click="printExpect()" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-print"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    In dự kiến
                </button>

                <button ng-if="contract && contract.status == 2" type="button" class="btn btn-info btn-cons"
                        ng-click="changeEmployeeApprove()" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>

                <button ng-if="contract && contract.status == 2" type="button" class="btn btn-success btn-cons"
                        ng-click="submitData('accept')" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button ng-if="contract && contract.status == 2" type="button" class="btn btn-danger btn-cons"
                        ng-click="submitData()" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
            @endIf
            <a href="{{ route('contractIndex') }}" class="btn btn-danger btn-cons">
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

    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.Contract')
    @include('partials.classes.sale.SupportAccounting')
    <script>
        var searchEmployeeType = 'Duyệt hợp đồng';
        var searchEmployeeLevel = 2;

        app.controller('ContractApprove', function ($scope, $http, $sce, $rootScope) {
            $scope.contract = new Contract(@json($data), 'show');
            $scope.form = new SupportAccounting(@json($support_accounting));
            $scope.departments = @json(\App\Model\Common\Department::getForSelect());
            $scope.price_types = price_types;
            $scope.loading = {};
            $scope.getFileName = getFileName;
            $scope.contract.log_approves = @json($data['log_approves']);
            $scope.submitData = function (type) {
                let status = 3;
                if (type == 'accept') {
                    status = 1;
                }

                $scope.loading.submit = true;
                $scope.errors = {};

                if (type == 'accept') {
                    @if(! \Auth::user()->isRole('Giám đốc') && ! \Auth::user()->isRole('Ban giám đốc'))
                    if( $scope.form.department_request.month_percent || $scope.form.department_request.after_commission_percent) {
                        if((Number($scope.form.department_main_regulation.month_percent) != $scope.form.department_request.month_percent) ||
                            (Number($scope.form.department_main_regulation.after_commission_percent) != $scope.form.department_request.after_commission_percent)
                        ) {
                            toastr.warning('Đề xuất hoa hồng khác với quy chế');
                            $scope.loading.submit = false;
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

            $scope.previewData = {};

            $scope.preview = function () {
                window.open("{{route('contract.print', $data['id'])}}", '_blank');
                return;
                $('#previewPrint').modal('show');
                $scope.loadingPreview = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('contract.preview', $contract->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.previewData = response.data;
                        }
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function () {
                        $scope.loadingPreview = false;
                        $scope.$applyAsync();
                    }
                });
            };

            // chuyển duyệt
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
                if (Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0))
                {
                    $scope.loading.submit = false;
                    return false;
                }

                var url = "/admin/contracts/" + $scope.form.id + "/changeApprover2";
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
                            window.location.href = "{{ route('contractIndex') }}?type=approved";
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

            $scope.getExportSummary = function () {
                sendRequest({
                    type: 'GET',
                    url: "{{ route('contract.getExportSummary', $data['id']) }}",
                    success: function (response) {
                        if (response.success) {
                            $scope.contract.calculateExportSummary(response.data);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            }

            $scope.getExportSummary();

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

            @include('partials.modals.js.searchEmployeeJs')

                $scope.updatePayments = function () {
                $scope.loading.payment = true;

                var url = "{{ route('contract.updatePayments', $contract->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    data: $scope.form.submit_data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function (e) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading.payment = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.removeZeros = function (number) {
                return number.toString().replace(/(\.0*|(?<=(\..*))0*)$/, '')
            }

            $scope.formatCurrency = function (number) {
                return Number(number).toLocaleString('en');
            }

            $scope.sendSubmit = function(status) {
                if (!$scope.form || !$scope.form.id) return;

                let data = $scope.form.submit_data;

                data.status = status;
                data.comment = $scope.contract.approve_comment;

                $scope.errors = $scope.form.validateBeforeSubmit(data, $scope.isBigBoss);

                if ($scope.errors === false || Object.keys($scope.errors).length !== 0 ||
                    ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) {
                    $scope.loading.submit = false;
                    return false;
                }

                $scope.errors = null;

                $.ajax({
                    type: 'POST',
                    url: "/admin/contracts/" + $scope.form.id + "/accept",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#validApprove').modal('hide');
                            // window.location.href = "/admin/contracts/" + $scope.form.id + "/paymentManage";
                            window.location.href = "{{ route('contractIndex') }}?type=approved";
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

            $scope.printExpect = function () {
                let data = $scope.form.submit_data;
                $scope.loading.submit = true;
                $scope.$applyAsync();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('contract.printExpectAccounting', $data['id']) }}",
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
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $(document).ready(function () {
                $(".text-right").each(function() {
                    if(Number(Number($(this).text().replace(/[^0-9.-]+/g,""))) < 0) {
                        $(this).addClass("color-red");
                    }
                });
            });

        });
    </script>
@endsection
