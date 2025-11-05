@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
Duyệt hiệu lực
@endsection

@section('content')
<div ng-controller="Contract">
    <div class="card">
        <div class="card-header">
            <h4>Thông tin chi tiết</h4>
        </div>
        <div class="card-block">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Hợp đồng</label>
                        <div class="form-control"><a href="/admin/sale/service_contracts/<% form.id %>/show"><% form.code %></a></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Ngày hiệu lực <span class="text-danger">(*)</span></label>
                        <div class="input-group mb-0">
                            <input class="form-control date" type="text" ng-model="form.valid_date" disabled>
                            <span class="input-group-addon">
                                <i class="fa fa-calendar"></i>
                            </span>
                        </div>
                    </div>
                </div>

                @include('partials.sale.support_accounting.index')
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-info btn-cons"
            ng-click="searchEmployeeModal()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Chuyển duyệt
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-if="isBigBoss || !form.department_main_regulation.change_approver || form.status == 1"
            ng-click="validApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Không duyệt
        </button>
        <a href="{{ route('serviceContract.index') }}?type=valid_witing" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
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
<script>
    var searchEmployeeType = 'Duyệt hợp đồng';
    var searchEmployeeLevel = 2;
    app.controller('Contract', function ($scope) {
        $scope.loading = {};
        $scope.form = new SupportAccounting(@json($data));
        $scope.isBigBoss = @if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc')) true @else false @endif;

        $scope.validApprove = function() {
            if (!$scope.form || !$scope.form.id) return;

            let data = $scope.form.submit_data;
            $scope.errors = $scope.form.validateBeforeSubmit(data, $scope.isBigBoss)
            if ($scope.errors === false || Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

            $scope.loading.submit = true;
            $scope.errors = null;
            $.ajax({
                type: 'POST',
                url: "/admin/sale/service_contracts/" + $scope.form.id + "/validApproveAccept",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#validApprove').modal('hide');
                        window.location.href = "{{ route('serviceContract.index') }}?type=approved";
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
                url: "/admin/sale/service_contracts/" + $scope.form.id + "/validApproveReject",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('serviceContract.index') }}?type=valid_waiting";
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
                }
            });
        }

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
            let data = {...$scope.form.submit_data, approver_id, note};
            if (!$scope.form.checkHasRegulation(data)) {
                return false;
            }
            $scope.errors = {};
            $scope.errors = $scope.form.checkTotal100(data, $scope.errors);
            if (Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

            $scope.loading.submit = true;

            var url = "/admin/sale/service_contracts/" + $scope.form.id + "/changeValidApprover";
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
                        $scope.loading.submit = false;

                    }
				},
				error: function(e) {
					toastr.error('Đã có lỗi xảy ra');
                    $scope.loading.submit = false;

                },
				complete: function() {
					$scope.$applyAsync();
				}
            });
        }

        $scope.getFileName = getFileName;

        @include('partials.modals.js.searchEmployeeJs')
    });
</script>
@endsection
