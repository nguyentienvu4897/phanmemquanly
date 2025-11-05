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
                            <% form.employee_create.info.fullname %> - <% form.created_time %>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row" ng-cloak>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control"
                                           value="<% form.customer.code + ' - ' + form.customer_name %>"
                                           type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số hợp đồng</label>
                                    <div class="form-control">{!! $object->link !!}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Bảng giá</label>
                                    <select class="form-control" ng-value="form.price_type" disabled>
                                        <option ng-repeat="p in price_types" ng-value="p.id"
                                                ng-selected="form.price_type == p.id">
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
                        <h4>Thông tin hạch toán</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            @include('partials.sale.support_accounting.index', ['object_name' => 'form_approve', 'no_comment' => true])
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="card" ng-if="form && form.status == 2 && form.approver_id == {{ Auth::user()->id }}">
            <div class="card-header">
                <h4>Duyệt hợp đồng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                                <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment"
                                          ng-disabled="form.status == 5">
                                    </textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && (errors.comment || errors.valid_comment)">
                                    <strong><% errors.comment[0] || errors.valid_comment[0] %></strong>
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

                <button ng-if="form && form.status == 2" type="button" class="btn btn-info btn-cons"
                        ng-click="changeEmployeeApprove()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>
                <button ng-if="form && form.status == 2" type="button" class="btn btn-success btn-cons"
                        ng-click="submitData('accept')" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button ng-if="form && form.status == 2" type="button" class="btn btn-danger btn-cons"
                        ng-click="submitData()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
            @endIf
            <a href="{{ route('serviceContract.index') }}" class="btn btn-danger btn-cons">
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
                                <option ng-repeat="r in new_approver.roles" ng-value="r.id" ng-selected="r.id == new_approver.role_id">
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
    @include('partials.classes.sale.ServiceContract')
    <script>
        var searchEmployeeType = 'Duyệt hợp đồng';
        var searchEmployeeLevel = 2;
        app.controller('ContractApprove', function ($scope, $http, $sce, $rootScope) {
            $scope.form_approve = new SupportAccounting(@json($data_approve));
            $scope.form = new ServiceContract(@json($data), 'show');

            $scope.form.log_approves = @json($data['log_approves']);

            $scope.price_types = price_types;
            $scope.convertToRoman = convertToRoman;
            $scope.form.mode = 'show';
            $scope.isManager = "{{Auth::user()->isRole('Trưởng phòng')}}";

            $scope.form.log_approves = @json($data['log_approves']);

            $scope.isBigBoss = @if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc')) true @else false @endif;

            $scope.submitData = function (type) {
                if(! $scope.isBigBoss) {
                    if(!$scope.form_approve.department_main_regulation.month_percent || !$scope.form_approve.department_main_regulation.after_commission_percent) {
                        if( $scope.form_approve.department_request.month_percent || $scope.form_approve.department_request.after_commission_percent) {
                            if($scope.form_approve.department_request.month_percent != 0 || $scope.form_approve.department_request.after_commission_percent !=0) {
                                toastr.warning('Đề xuất khác quy chế phòng, vui lòng chuyển duyệt');
                                return;
                            }
                        }

                    } else {
                        if( $scope.form_approve.department_request.month_percent || $scope.form_approve.department_request.after_commission_percent) {
                            if(($scope.form_approve.department_main_regulation.month_percent != $scope.form_approve.department_request.month_percent)
                                || ($scope.form_approve.department_main_regulation.after_commission_percent != $scope.form_approve.department_request.after_commission_percent ) ) {
                                toastr.warning('Đề xuất khác quy chế phòng, vui lòng chuyển duyệt');
                                return;
                            }
                        }
                    }
                }


                let status = 3;
                if (type == 'accept') {
                    status = 1;
                }
                $scope.loading = true;
                $scope.errors = {};

                if (type == 'accept') {
                    @if(! \Auth::user()->isRole('Giám đốc') && ! \Auth::user()->isRole('Ban giám đốc'))
                    if( $scope.form_approve.department_request.month_percent || $scope.form_approve.department_request.after_commission_percent) {
                        if( $scope.form_approve.department_request.month_percent || $scope.form_approve.department_request.after_commission_percent) {
                            if((Number($scope.form_approve.department_main_regulation.month_percent) != $scope.form_approve.department_request.month_percent) ||
                                (Number($scope.form_approve.department_main_regulation.after_commission_percent) != $scope.form_approve.department_request.after_commission_percent)
                            ) {
                                toastr.warning('Đề xuất hoa hồng khác với quy chế');
                                $scope.loading.submit = false;
                                return ;
                            }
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

            $scope.sendSubmit = function (status) {
                let dataSubmit = {
                    _token: "{{ csrf_token() }}",
                    status: status,
                    comment: $scope.form.approve_comment,
                    ...$scope.form_approve.submit_data,
                    valid_comment: $scope.form.approve_comment,
                };

                var url = "{{ route('serviceContract.accept', $object->id) }}";
                $.post(url, dataSubmit, function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('serviceContract.index') }}?type=approved";
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading = false;
                    $scope.$apply();
                })
            }


            $scope.previewData = {};

            $scope.preview = function () {
                $('#previewPrint').modal('show');
                $scope.loadingPreview = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('serviceContract.preview', $object->id) }}",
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

            $scope.getExportSummary = function() {
                sendRequest({
                    type: 'GET',
                    url: "{{ route('serviceContract.getExportSummary', $data['id']) }}",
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

            {{--$scope.changeApprover = function (approver) {--}}
            {{--    $scope.loading = true;--}}

            {{--    var url = "{{ route('serviceContract.changeApprover', $object->id) }}";--}}
            {{--    $.ajax({--}}
            {{--        type: 'POST',--}}
            {{--        url: url,--}}
            {{--        headers: {--}}
            {{--            'X-CSRF-TOKEN': '{!! csrf_token() !!}'--}}
            {{--        },--}}
            {{--        data: approver,--}}
            {{--        success: function(response) {--}}
            {{--            if (response.success) {--}}
            {{--                window.location.href = "{{ route('serviceContract.index') }}?type=waiting";--}}
            {{--                toastr.success(response.message);--}}
            {{--            } else {--}}
            {{--                toastr.warning(response.message);--}}
            {{--                $scope.errors = response.errors;--}}
            {{--            }--}}
            {{--        },--}}
            {{--        error: function(e) {--}}
            {{--            toastr.error('Đã có lỗi xảy ra');--}}
            {{--        },--}}
            {{--        complete: function() {--}}
            {{--            $scope.loading = false;--}}
            {{--            $scope.$applyAsync();--}}
            {{--        }--}}
            {{--    });--}}
            {{--}--}}

            // $scope.$on('employeeApprove', function(event, data) {
            //     $("#changeApproverModal").modal('show');
            //     $scope.new_approver = {
            //         id: data.id,
            //         approver_id: data.id,
            //         name: data.name,
            //         roles: data.roles,
            //         role_id: data.roles[0].id
            //     };
            // });

            // $scope.confirmChangeApprover = function() {
            //     swal({
            //         title: "Xác nhận!",
            //         text: `Bạn chắc chắn muốn chuyển hợp đồng này cho ${$scope.new_approver.name} duyệt?`,
            //         type: "warning",
            //         showCancelButton: true,
            //         confirmButtonClass: "btn-danger",
            //         confirmButtonText: "Xác nhận",
            //         cancelButtonText: "Hủy",
            //         closeOnConfirm: true
            //     }, function(isConfirm) {
            //         if (isConfirm) {
            //             $scope.changeApprover($scope.new_approver);
            //         }
            //     })
            // }

            ///

            $scope.changeEmployeeApprove = function() {
                if($scope.form_approve.tndn != 0) {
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
                    text: `Bạn chắc chắn muốn chuyển hợp đồng này cho ${data.name} duyệt hiệu lực? <br>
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
                let data = {...$scope.form_approve.submit_data, approver_id, note};
                if (!$scope.form_approve.checkHasRegulation(data)) {
                    return false;
                }
                $scope.errors = {};
                $scope.errors = $scope.form_approve.checkTotal100(data, $scope.errors);
                if (Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

                $scope.loading = true;

                var url = "/admin/sale/service_contracts/" + $scope.form.id + "/changeValidApprover2";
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
                            window.location.href = "{{ route('serviceContract.index') }}";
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

            $(document).ready(function () {
                $(".text-right").each(function() {
                    if(Number(Number($(this).text().replace(/[^0-9.-]+/g,""))) < 0) {
                        $(this).addClass("color-red");
                    }
                });
            });

            $scope.preview = function () {
                window.open("{{route('serviceContract.print', $data['id'])}}", '_blank');
            };

            $scope.printExpect = function () {
                let data = $scope.form_approve.submit_data;
                $scope.loading = true;
                $scope.$applyAsync();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('serviceContract.printExpectAccounting', $data['id']) }}",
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
