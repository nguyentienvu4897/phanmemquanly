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
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control"
                                   value="{{ $contract->customer->code. ' - '.  $contract->customer_name }}"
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
                    <div class="@if(!\Auth::user()->can('Xem đầy đủ hỗ trợ hạch toán')) offset-md-2 @endif col-md-4">
                        @include('sale.firm.accounting.basic-info')
                    </div>
                    <div class="col-md-4">
                        @include('sale.firm.accounting.department-main')
                        @include('sale.firm.accounting.departments-support')
                    </div>
                    @if(\Auth::user()->can('Xem đầy đủ hỗ trợ hạch toán'))
                        <div class="col-md-4">
                            @include('sale.firm.accounting.business-result')
                        </div>
                    @endif
                </div>
            </div>
        </div>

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

        <div class="text-right">
            @if($contract->canApprove())
                <button type="button" class="btn btn-info btn-cons"
                        ng-click="searchEmployeeModal()" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>
                <button type="button" class="btn btn-success btn-cons"
                        ng-click="approve(true)" ng-disabled="loading.submit" ng-if="(isBigBoss || !form.department_main.regulation.change_approver || form.status == 1)">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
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
        const searchEmployeeType = 'Duyệt hợp đồng';
        const searchEmployeeLevel = 2;
        app.controller('Contract', function ($scope) {
            $scope.loading = {};
            $scope.form = new FirmSupportAccounting(@json($support_accounting), {scope: $scope});
            $scope.price_types = price_types;
            $scope.form.log_approves = @json($contract['log_approves']);
            $scope.isPreview = true;
            $scope.canEdit = true;
            $scope.isBigBoss = @json(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc'));
            @include('partials.modals.js.searchEmployeeJs')

            $scope.check_bonus_contract_before_vat = false;
            $scope.changeBonusContract = function () {
                $scope.check_bonus_contract_before_vat = true;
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
                        $scope.approve(false, data.id, val);
                    }
                })
            });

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

            $scope.approve = function(status, approver_id = null, note = null) {
                if ($scope.loading.submit) return;
                let data = $scope.form.submit_data;
                data.approver_id = approver_id;
                data.status = status ? 1 : 0;
                data.note = status ? $scope.approve_comment : note;

                if ($scope.check_bonus_contract_before_vat && $scope.form.additional_cost_contract != 0) {
                    toastr.warning('Đề xuất không hợp lệ. Vui lòng kiểm tra lại mục 14.1!');
                    return;
                }

                if(!$scope.isBigBoss && $scope.check_bonus_contract_before_vat && !note) {
                    toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất mới của bạn.');
                    return;
                }

                if($scope.isBigBoss && $scope.form.checkBonusContractApprove()) {
                    swal({
                        title: "Xác nhận!",
                        text: `Tiền thưởng thực hiện hợp đồng vượt quy chế, bạn có đồng ý duyệt không? <br>`,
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
                        $scope.submit(data);
                    })
                } else {
                    $scope.submit(data);
                }

            }

            $scope.submit = function (data) {
                $scope.loading.submit = true;
                $scope.errors = null;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('firmContractAdditionAnnexes.approve', $contract->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#validApprove').modal('hide');
                            window.location.href = "{{ route('firmContractAdditionAnnexes.index', ['contract_type' => $contract->type]) }}";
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
            @include('partials.modals.js.searchContractUnfinished')
        });
    </script>
@endsection
