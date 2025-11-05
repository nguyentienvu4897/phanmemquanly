@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    {{ $title }}: {{ $contract->code }}
@endsection

@section('content')
    <div ng-controller="Contract">

        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin Khách hàng - Hợp đồng</h4>
                <div class="ml-auto">
                    <a href="javascript:void(0)" ng-click="showContractUnfinishedModal({{$contract->customer->id}}, 'firm_contract')">{{\App\Contract::countContractUnfinished('firm_contract', $contract->customer->id )}} Hợp đồng chưa hoàn thành</a> | &nbsp;
                    {{ $contract->employee_create->info->fullname .' - '. $contract->created_at->format('d/m/Y H:i')}}
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control"
                                   value="{{ $contract->customer->code. ' - '.  $contract->customer_name }}"
                                   type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Báo giá</label>
                            <div class="form-control">{!! $contract->firm_quotation->link ?? '' !!}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Số hợp đồng</label>
                            <div class="form-control">{!! $contract->link !!}</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id"
                                        ng-selected="{{$contract->price_type }} == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin hạch toán</h4>
                @if($contract->canViewReportAnalysis())
                        <?php
                        $created_at = \Carbon\Carbon::parse($contract->created_at)->format('d/m/Y');
                        ?>
                    <div class="ml-auto">
                        <a href="{{route('report.analysisProfitContract') . '?contract_code=' . $contract->code . '&created_at=' . $created_at}}" target="_blank">Xem phân tích lãi lỗ</a>
                    </div>
                @endif
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th style="width: 80px">STT</th>
                                <th>Chỉ tiêu</th>
                                <th class="w-80" ng-if="form.type != 9">Quy chế</th>
                                <th class="w-80" ng-if="form.type != 9 && form.status != 2">Đề xuất</th>
                                <th class="w-80">Duyệt</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr class="font-weight-bold">
                                <td class="text-center w-10">1</td>
                                <td>Hoa hồng được hưởng</td>
                                <td class="text-right w-80"><% (form.department_main.commission_get_percent_regulation) | my_number %>%</td>
                                <td class="text-right w-80" ng-if="form.type != 9 && form.status != 2"><% (form.department_main.commission_get_percent_request) | my_number %>%</td>
                                <td class="text-right w-80" ng-if="form.type != 9"><% (form.department_main.commission_get_percent_approve) | my_number %>%</td>
                            </tr>

                            <tr ng-if="isPreview || form.type == 9">
                                <td class="text-center w-10">1.1</td>
                                <td>Theo tháng</td>
                                <td class="text-right w-80"><% (form.department_main.regulation.month_percent) | my_number %>%</td>
                                <td class="text-right w-80"ng-if="form.type != 9"><% (form.department_main.approved.month_percent) | my_number %>%</td>
                            </tr>
                            <tr ng-if="isPreview || form.type == 9">
                                <td class="text-center w-10">1.2</td>
                                <td>Theo quý</td>
                                <td class="text-right w-80"><% (form.department_main.regulation.after_commission_percent) | my_number %>%</td>
                                <td class="text-right w-80" ng-if="form.type != 9"><% (form.department_main.approved.after_commission_percent) | my_number %>%</td>
                            </tr>

                            <tr class="p-0" ng-if="!isPreview && form.type != 9">
                                <td colspan="5" class="p-0">
                                    <table class="table no-more-tables table-head-border mb-0">
                                        <tbody>
                                        <tr>
                                            <td class="align-middle text-center" style="width: 80px">1.1</td>
                                            <td class="align-middle">Theo tháng </td>
                                            <td class="text-right w-80 align-middle " ng-class="{'color-red': form.department_main.regulation.month_percent == 0}"><% form.department_main.regulation.month_percent | my_number %>%</td>
                                            <td class="text-right align-middle w-80">
                                                <span ng-if="form.status == 1"><% form.department_main.request.month_percent | my_number %>%</span>
                                                <input class="form-control text-right" ng-if="form.status != 1"
                                                       ng-model="form.department_main.month_percent"
                                                       ng-change="form.onChangeMonthPercent(form.department_main.month_percent)"
                                                       ng-class="{'input-error': form.errors && form.errors.month_percent_empty, 'color-red': form.department_main.month_percent == 0}"
                                                       only-number decimal-upto="2" max-value="100">
                                            </td>
                                            <td class="text-right w-80 align-middle">
                                                <input class="form-control text-right" ng-class="{'color-red': form.department_approved.month_percent == 0}"
                                                       ng-model="form.department_main.month_percent"
                                                       ng-change="form.onChangeMonthPercent(form.department_main.month_percent)"
                                                       only-number decimal-upto="2" max-value="100" ng-if="form.status == 1">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="align-middle text-center">1.2</td>
                                            <td class="align-middle">Theo quý</td>
                                            <td class="text-right w-80 align-middle" ng-class="{'color-red': form.department_main.regulation.after_commission_percent == 0}"><% form.department_main.regulation.after_commission_percent | my_number %>%</td>
                                            <td class="text-right align-middle w-80">
                                                <span ng-if="form.status == 1"><% form.department_main.request.after_commission_percent | my_number %>%</span>
                                                <input class="form-control text-right"  ng-if="form.status != 1"
                                                       ng-model="form.department_main.after_commission_percent"
                                                       ng-change="form.onChangeAfterCommissionPercent(form.department_main.after_commission_percent)"
                                                       ng-class="{'input-error': form.errors && form.errors.after_commission_percent_empty, 'color-red': form.department_main.after_commission_percent == 0 }"
                                                       only-number decimal-upto="2" max-value="100">
                                            </td>
                                            <td class="text-right w-80 align-middle">
                                                <input class="form-control text-right"
                                                       ng-class="{'color-red': form.department_main.after_commission_percent == 0}"
                                                       ng-model="form.department_main.after_commission_percent"
                                                       ng-change="form.onChangeAfterCommissionPercent(form.department_main.after_commission_percent)"
                                                       only-number decimal-upto="2" max-value="100" ng-if="form.status == 1">
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="col-md-8">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr class="font-weight-bold">
                                <td colspan="6">Danh sách hàng bán dưới giá net</td>
                            </tr>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng</th>
                                <th>Mã hàng</th>
                                <th>Giá niêm yết</th>
                                <th>Giá bán</th>
                                <th>Chênh lệch</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in form.products_under_net_price">
                                <td class="text-center"><% $index + 1 %></td>
                                <td style="width: 350px"><% product.name %></td>
                                <td><% product.code %></td>
                                <td class="text-right"><% product.price | number:0 %></td>
                                <td class="text-right"><% product.allocated_price | number:0 %></td>
                                <td class="text-right"><% product.diff_price | number:0 %></td>
                            </tr>
                            <tr ng-if="!form.products_under_net_price.length">
                                <td colspan="6">Không có hàng bán dưới giá net</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @if($contract->status == 2)
            <div class="card">
                <div class="card-header">
                    <h4>Duyệt hợp đồng</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea class="text-editor form-control" rows="10" ng-model="approve_comment">
                                </textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="card" ng-if="form.log_approves.length">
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
        <hr>
        <div class="text-right">
            @if($contract->canPreApprove())
                <button type="button" class="btn btn-info btn-cons" ng-if="!isPreview"
                        ng-click="searchEmployeeModal()" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>
            @endif
            @if($contract->canApprove())
                <button type="button" class="btn btn-success btn-cons" ng-if="!isPreview && (isBigBoss || !form.department_main.regulation.change_approver || form.status == 1)"
                        ng-click="approve(true)" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
            @endif
            @if($contract->canPreApprove())
                <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit"  ng-if="!isPreview">
                    <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    Không duyệt
                </button>
            @endif
            <a href="{{ route('firmContract.index') }}?type=approved" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
        @include('partials.modals.searchEmployee')
        @include('partials.modals.contractUnfinishedModal', ['contract' => $contract, 'contractType' => 'firm_contract'])
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmSupportAccounting')
    <script>
        const searchEmployeeType = 'Duyệt hợp đồng nguyên tắc';
        const searchEmployeeLevel = 2;
        const ignoreYourself = true;
        app.controller('Contract', function ($scope) {
            $scope.loading = {};
            $scope.form = new FirmSupportAccounting(@json($support_accounting), {scope: $scope});
            $scope.price_types = price_types;
            $scope.form.log_approves = @json($contract['log_approves']);
            $scope.form.products_under_net_price = @json($products_under_net_price);
            $scope.isPreview = @json($isPreview);
            $scope.approve_comment = null;
            $scope.isMarket = @json($contract['is_market']);
            $scope.data_contracts = @json($dataContracts ?? []);
            $scope.isBigBoss = @json(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc'));

            @include('partials.modals.js.searchEmployeeJs')

            $scope.$on('employeeApprove', function(event, data) {
                // check người chọn có quyền duyệt hợp đồng nguyên tắc không
                $scope.checkPermission = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('employee.checkHasPermission') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        'employee_id': data.id,
                        'permission': 'Duyệt hợp đồng nguyên tắc',
                    },
                    success: function(response) {
                        $scope.checkPermission = response.data.hasPermission
                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                    }
                });

                if(! $scope.checkPermission) {
                    toastr.warning('Tài khoản chọn không có quyền lập hợp đồng nguyên tắc');
                    return;
                }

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
                        $scope.approve(false, data.id, val);
                    }
                })
            });

            $scope.approve = function(status, approver_id = null, note = null) {
                let data = $scope.form.submit_data;
                data.status = status ? 1 : 0;
                data.approver_id = approver_id;
                data.note = status ? $scope.approve_comment : note;

                if (!$scope.form.isInvalidData(data, $scope.isBigBoss, approver_id)) {
                    if ($scope.data_contracts.length > 0) {
                        swal({
                            title: "Xác nhận!",
                            text: `Nếu bạn duyệt HĐNT này thì HĐNT cũ sẽ chuyển trạng thái hết hiệu lực? <br>`,
                            html: true,
                            type: "warning",
                            showCancelButton: true,
                            closeOnConfirm: true,
                            // showLoaderOnConfirm: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                        }, function(isConfirm) {
                            if (isConfirm === false) return false;
                            if ($scope.isMarket == 1 && data.status == 1) {
                                setTimeout(function() {
                                    swal({
                                            title: "Xác nhận!",
                                            text: `Hợp đồng không thuộc thị trường được phân, bạn có đồng ý duyệt không?`,
                                            html: true,
                                            type: "warning",
                                            showCancelButton: true,
                                            closeOnConfirm: false,
                                            confirmButtonClass: "btn-danger",
                                            confirmButtonText: "Xác nhận",
                                            cancelButtonText: "Hủy",
                                        }, function(isConfirm) {
                                            if (isConfirm) {
                                                // Thực hiện hành động khi người dùng xác nhận
                                                $scope.submitForm(data);
                                            }
                                        });
                                }, 500);
                            } else {
                                $scope.submitForm(data);
                            }
                        })
                    } else {
                        if ($scope.isMarket == 1 && data.status == 1) {
                            swal({
                                title: "Xác nhận!",
                                text: `Hợp đồng không thuộc thị trường được phân, bạn có đồng ý duyệt không? <br>`,
                                html: true,
                                type: "warning",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                // showLoaderOnConfirm: true,
                                confirmButtonClass: "btn-danger",
                                confirmButtonText: "Xác nhận",
                                cancelButtonText: "Hủy",
                            }, function(isConfirm) {
                                if (isConfirm === false) return false;
                                $scope.submitForm(data);
                            });
                        } else {
                            $scope.submitForm(data);
                        }
                    }
                }
            }

            $scope.submitForm = function (data) {
                $scope.loading.submit = true;
                $scope.errors = null;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('principleContract.approve', $contract->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#validApprove').modal('hide');
                            @if($contract->type == \App\Model\Sale\Firm\Contract\FirmContract::HDNT_PLBS)
                                window.location.href = "{{ route('firmContractAdditionAnnexes.index', ['contract_type' => $contract->type]) }}";
                            @else
                                window.location.href = "{{ route('firmContract.index', ['contract_type' => $contract->type]) }}";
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
                        $scope.approve(false, null, val);
                    }
                })
            }

            @include('partials.modals.js.searchContractUnfinished')
        });
    </script>
@endsection
