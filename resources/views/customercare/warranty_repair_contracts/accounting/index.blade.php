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
                                    ng-selected="{{ $contract->price_type }} == p.id">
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
        </div>
        <div class="card-block">
            <div class="row">
                <div class="@if(!\Auth::user()->can('Xem đầy đủ hỗ trợ hạch toán')) offset-md-2 @endif col-md-4">
                    @include('customercare.warranty_repair_contracts.accounting.basic-info')
                </div>
                <div class="col-md-4">
                    @include('customercare.warranty_repair_contracts.accounting.department-main')
                    @include('customercare.warranty_repair_contracts.accounting.departments-support')
                </div>
                @if(\Auth::user()->can('Xem đầy đủ hỗ trợ hạch toán'))
                <div class="col-md-4">
                    @include('customercare.warranty_repair_contracts.accounting.business-result')
                </div>
                @endif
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
                                <textarea class="text-editor form-control" rows="10" ng-model="comment">
                                </textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="card" ng-if="contract.log_approves.length">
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
    <hr>
    <div class="text-right">
       @if($contract->canTranferApprove())
       <button type="button" class="btn btn-info btn-cons" ng-if="!isPreview"
           ng-click="searchEmployeeModal()" ng-disabled="loading.submit">
           <i ng-if="!loading.submit" class="fa fa-save"></i>
           <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
           Chuyển duyệt
       </button>
       @endif
       @if($contract->canApprove())
       <button type="button" class="btn btn-success btn-cons" ng-if="!isPreview && (isBigBoss || !form.department_main.regulation.change_approver || form.status == 1)"
               ng-click="approve(3)" ng-disabled="loading.submit">
           <i ng-if="!loading.submit" class="fa fa-save"></i>
           <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
           Duyệt
       </button>
       @endif
       @if($contract->canTranferApprove())
        <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit"  ng-if="!isPreview">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
       @endif
       @if(@$contract)
               <a href="{{route('WarrantyRepairContracts.print', $contract->id)}}" target="_blank"><button type="button" class="btn btn-success btn-cons">
               <i class="fa fa-print"></i>
                       In
                   </button>
               </a>
      @endif
        <a href="{{ route('WarrantyRepairContracts.index') }}?type=approved" class="btn btn-danger btn-cons">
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
@include('customercare.warranty_repair_contracts.accounting.WrSupportAccounting')
@include('customercare.warranty_repair_information_requests.WRInformation')
<script>
    const searchEmployeeType = 'Ban giám đốc duyệt hợp đồng';
    const searchEmployeeLevel = 2;
    const searchCompanyId = {{ $company_id }};
    app.controller('Contract', function ($scope) {
        $scope.loading = {};
        $scope.form = new WrSupportAccounting(@json($support_accounting), {scope: $scope});
        $scope.contract = new WRInformation(@json($contract), {scope: $scope, mode: 'show'});
        $scope.is_addition_annex = @json($is_addition_annex ?? false);

        $scope.price_types = price_types;
        $scope.isPreview = @json($isPreview);
        $scope.isMarket = @json($contract['is_market']);
        $scope.isShow = true;
        $scope.comment = null;
        $scope.isBigBoss = @json(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc'));

        @include('partials.modals.js.searchEmployeeJs');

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

        $scope.approve = function(status, approver_id = null, note = null) {
            let data = $scope.form.submit_data;
            data.status = status;
            data.approver_id = approver_id;
            data.note = status ? $scope.comment : note;
            data.check_bonus_contract_before_vat = $scope.check_bonus_contract_before_vat;
            
            if ($scope.check_bonus_contract_before_vat && $scope.form.business_expense != 0) {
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

                    if (!$scope.form.isInvalidData(data, $scope.isBigBoss, approver_id)) {
                        $scope.loading.submit = true;
                        $scope.errors = null;
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('WarrantyRepairContracts.approve', $contract->id) }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data,
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    $('#validApprove').modal('hide');
                                    window.location.href = "{{ route('WarrantyRepairContracts.index') }}";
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
            } else {
                if ($scope.isMarket == 1) {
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
                    if (!$scope.form.isInvalidData(data, $scope.isBigBoss, approver_id)) {
                        $scope.loading.submit = true;
                        $scope.errors = null;
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('WarrantyRepairContracts.approve', $contract->id) }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data,
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    $('#validApprove').modal('hide');

                                    window.location.href = "{{ route('WarrantyRepairContracts.index') }}";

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
                } else {
                    if (!$scope.form.isInvalidData(data, $scope.isBigBoss, approver_id)) {
                        $scope.loading.submit = true;
                        $scope.errors = null;
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('WarrantyRepairContracts.approve', $contract->id) }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data,
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    $('#validApprove').modal('hide');

                                    window.location.href = "{{ route('WarrantyRepairContracts.index') }}";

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
                }
            }

        }

        $scope.denyApprove = function (status, approver_id = null, note = null) {
            let data = $scope.form.submit_data;
            data.status = status;
            data.approver_id = approver_id;
            data.note = note;

            $.ajax({
                type: 'POST',
                url: "{{ route('WarrantyRepairContracts.approve', $contract->id) }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#validApprove').modal('hide');
                        window.location.href = "{{ route('WarrantyRepairContracts.index') }}";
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
                    $scope.denyApprove(1, null, val);
                }
            })
        }

        @include('partials.modals.js.searchContractUnfinished')
    });
</script>
@endsection
