@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Lịch lắp đặt: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Tech">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phiếu yêu cầu lắp đặt</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/tech/install_requests/<% form.install_request_id %>/show">
                                        <% form.install_request.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người yêu cầu:</label>
                                <input type="text" class="form-control" value="<% form.install_request.employee_create.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Thời gian hỗ trợ</label>
                                <input type="text" class="form-control datetime" ng-model="form.support_time" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Thời gian dự kiến</label>
                                <input type="text" class="form-control datetime" ng-model="form.expect_time" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nội dung công việc</label>
                                <input type="text" class="form-control" ng-value="form.install_request.work_content" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Mã khách hàng: </b><% form.install_request.customer.code || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Khách hàng: </b><% form.install_request.contract.customer_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>CMT/MST: </b><% form.install_request.contract.identity_card_number || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Số điện thoại: </b><% form.install_request.customer.mobile || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Địa chỉ: </b><% form.install_request.contract.customer_address || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.install_request.contract.customer_type == 2">
                            <div class="form-group">
                                <b>Người liên hệ: </b><% form.install_request.contract.customer_contact_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.install_request.contract.customer_type == 2">
                            <div class="form-group">
                                <b>Điện thoại liên hệ: </b><% form.install_request.contract.customer_contact_phone || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.install_request.contract.customer_type == 2">
                            <div class="form-group">
                                <b>Địa chỉ giao hàng: </b><% form.install_request.delivery_place || '_____' %>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#nhan_su" role="tab" aria-expanded="false">
                                Nhân sự
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th style="min-width: 250px">Tên hàng hóa</th>
                                            <th>Model</th>
                                            <th>Mã hàng hóa</th>
                                            <th>Đơn vị tính</th>
                                            <th>Số lượng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.install_request.products">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td>
                                                <div><b><% product.product_name %></b></div>
                                            </td>
                                            <td><% product.model_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.qty | number %></td>
                                        </tr>
                                        <tr ng-if="form.install_request.products.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-center"><b><% form.install_request.sum_qty %></b></td>
                                        </tr>
                                        <tr ng-if="!form.install_request.products.length">
                                            <td colspan="6">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="nhan_su">
                            @if ($object->canUpdateEmployees())
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Nhân viên</th>
                                        <th>Trưởng nhóm</th>
                                        <th>
                                            <button class="btn btn-link text-success" ng-click="form.addEmployee()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="e in form.employees">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="e.employee_id">
                                                <option value="">Chọn nhân viên</option>
                                                <option ng-repeat="i in e.available_employees" value="<% i.id %>" ng-selected="e.employee_id == i.id">
                                                    <% i.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['employees.' + $index + '.employee_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="employee<% $index %>" ng-model="e.is_leader">
                                                    <label class="border-checkbox-label m-0" for="employee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-link text-danger" ng-click="form.removeEmployee($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.employees.length">
                                        <td colspan="4">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right mt-2">
                                <button type="button" class="btn btn-success btn-cons" ng-click="updateEmployees()" ng-disabled="loading.submit">
                                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                    Cập nhật
                                </button>
                            </div>
                            @else
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Nhân viên</th>
                                        <th>Trưởng nhóm</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="e in form.employees">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td><% e.employee.info.fullname %></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="employee<% $index %>" ng-model="e.is_leader" disabled>
                                                    <label class="border-checkbox-label m-0" for="employee<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.employees.length">
                                        <td colspan="3">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            @endIf
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('InstallPlan.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.tech.InstallPlan')
<script>
app.controller('Tech', function($scope, $http, $location) {
    $scope.form = new InstallPlan(@json($data), 'show');
    $scope.loading = {};

    $scope.updateEmployees = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            url: "{{ route('InstallPlan.updateEmployees', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;

                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
