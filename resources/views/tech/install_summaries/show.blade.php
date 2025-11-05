@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<style>
    .table-responsive {
        max-height: 700px;
    }
    .table-responsive th {
        position: sticky;
        position: -webkit-sticky;
        top: 0;
    }
    .t7 {
        background-color: green!important;
    }
    .cn {
        background-color: red!important;
    }
</style>
@endsection

@section('title')
Tổng hợp lắp đặt: {{ $data['code'] }}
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
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Lịch lắp đặt</label>
                                <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                    <div ng-if="!form.install_plans || !form.install_plans.length">Chưa chọn lịch lắp đặt</div>
                                    <div ng-if="form.install_plans" ng-repeat="item in form.install_plans"
                                        class="m-1 px-2 py-1 btn btn-info">
                                        <a class="text-light" target="_blank" href="/admin/tech/install_plans/<% item.id %>/show"><% item.code %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Người theo dõi</label>
                                <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                    <div ng-if="!form.managers || !form.managers.length">Chưa có dữ liệu</div>
                                    <div ng-if="form.managers" ng-repeat="item in form.managers"
                                        class="m-1 px-2 py-1 btn btn-info">
                                        <a class="text-light" href="javascript:void(0)"><% item.name || item.info.fullname %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kinh doanh</label>
                                <input type="text" class="form-control" value="<% form.employee.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phòng ban</label>
                                <input type="text" class="form-control" value="<% form.employee.info.department.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày bắt đầu</label>
                                <input type="text" class="form-control date" ng-model="form.start_date" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày kết thúc</label>
                                <input type="text" class="form-control date" ng-model="form.end_date" disabled>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Số hợp đồng: </b><% form.req_contract.code || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Mã khách hàng: </b><% form.customer.code || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Khách hàng: </b><% form.req_contract.customer_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>CMT/MST: </b><% form.req_contract.identity_card_number || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Số điện thoại: </b><% form.customer.mobile || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Địa chỉ: </b><% form.req_contract.customer_address || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.req_contract.customer_type == 2">
                            <div class="form-group">
                                <b>Người liên hệ: </b><% form.req_contract.customer_contact_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.req_contract.customer_type == 2">
                            <div class="form-group">
                                <b>Điện thoại liên hệ: </b><% form.req_contract.customer_contact_phone || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Địa chỉ giao hàng: </b><% form.delivery_place || '_____' %>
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
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                            role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#nhan_su"
                                role="tab" aria-expanded="false">
                                Nhân sự, đi lại <span class="text-danger">(*)</span>
                            </a>
                        </li>
						<li class="nav-item">
							<a class="nav-link" data-toggle="tab" href="#luu_tru"
								role="tab" aria-expanded="false">
								Chi phí lưu trú <span class="text-danger">(*)</span>
							</a>
						</li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#vat_tu"
                                role="tab" aria-expanded="false">
                                Dự toán vật tư theo định mức
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#checksheet"
                                role="tab" aria-expanded="false">
                                Checksheet thiết bị <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#other_costs"
                                role="tab" aria-expanded="false">
                                Chi phí khác
                            </a>
                        </li>
						<li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#incurred_works"
                                role="tab" aria-expanded="false">
                                Công phát sinh
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.can_time_keeping">
                            <a class="nav-link" data-toggle="tab" href="#cham_cong"
                                role="tab" aria-expanded="false">
                                Chấm công
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" style="min-width: 250px">Tên hàng hóa</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2">Mã hàng hóa</th>
                                            <th rowspan="2">Đơn vị tính</th>
                                            <th colspan="3">Số lượng</th>
                                            <th colspan="2">Công định mức</th>
                                            <th colspan="2">Tổng công định mức</th>
                                            <th rowspan="2">Công thực tế</th>
                                            <th rowspan="2">Hiệu suất</th>
                                        </tr>
                                        <tr>
                                            <th>Xuất kho</th>
                                            <th>Lắp đặt</th>
                                            <th>Đã hoàn thành</th>
                                            <th>Công thức</th>
                                            <th>Thực tế</th>
                                            <th>Công thức</th>
                                            <th>Thực tế</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.exported_qty | number %></td>
                                            <td class="text-center"><% product.installed_qty %></td>
                                            <td class="text-center"><% product.completed_qty %></td>
                                            <td class="text-center"><% product.recipe_work_norm | number %></td>
                                            <td class="text-center"><% product.real_work_norm | number %></td>
                                            <td class="text-center"><% product.recipe_total_work_norm | number %></td>
                                            <td class="text-center"><% product.real_total_work_norm | number %></td>
                                            <td class="text-center"><% product.real_work | number %></td>
                                            <td><% product.effect %>%</td>
                                        </tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-center"><b><% form.sum_exported_qty %></b></td>
                                            <td class="text-center"><b><% form.sum_installed_qty %></b></td>
                                            <td class="text-center"><b><% form.sum_completed_qty %></b></td>
                                            <td colspan="6"></td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="14">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="nhan_su">
                            @if ($object->canUpdateEmployees())
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" style="min-width: 350px">Nhân viên</th>
                                            <th colspan="12">Chi tiết</th>
                                        </tr>
                                        <tr>
                                            <th>Tự nhập</th>
                                            <th>Tuyến đường</th>
                                            <th>Phương tiện</th>
                                            <th>Số giờ định mức</th>
                                            <th class="cost-cell">Thời gian xuất phát</th>
                                            <th class="cost-cell">Thời gian đến</th>
                                            <th>Có vé</th>
                                            <th>Giá chuẩn</th>
                                            <th class="cost-cell">Giá thực</th>
                                            <th style="min-width: 150px">Ghi chú</th>
                                            <th>Có chiều về</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="e in form.employees">
                                            <td rowspan="<% e.rowspan %>" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="<% e.rowspan %>" class="text-center">
                                                <select class="form-control select2-dynamic" ng-model="e.employee_id">
                                                    <option value="">Chọn nhân viên</option>
                                                    <option ng-repeat="i in e.all_employees" value="<% i.id %>" ng-selected="e.employee_id == i.id">
                                                        <% i.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['employees.' + $index + '.employee_id'][0] %></strong>
                                                </span>
                                                <button class="btn btn-link p-0 text-danger" type="button" ng-click="form.removeEmployee($index)">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </td>
                                            <td colspan="12" class="p-0 border-none"></td>
                                        </tr>
                                        <tr ng-repeat="r in e.roads">
                                            <td class="text-center v-align-middle">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="manual<% $parent.$index %>-<% $index %>" ng-model="r.manual_input">
                                                        <label class="border-checkbox-label m-0" for="manual<% $parent.$index %>-<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width: 250px">
                                                <select class="form-control select2-dynamic" ng-model="r.road_id" ng-if="!r.manual_input" ng-change="getDetail(r)">
                                                    <option value="">Chọn tuyến đường</option>
                                                    <option ng-repeat="road in form.roads" value="<% road.id %>" ng-selected="r.road_id == road.id">
                                                        <% road.name %>
                                                    </option>
                                                </select>
                                                <input class="form-control" ng-model="r.road_name" ng-if="r.manual_input" placeholder="Nhập tuyến đường">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['employees.' + $parent.$index + '.roads.' + $index + '.road_id'][0] || errors['employees.' + $parent.$index + '.roads.' + $index + '.road_name'][0] %></strong>
                                                </span>
                                            </td>
                                            <td style="width: 200px">
                                                <select class="form-control select2-dynamic" ng-model="r.transport_type_id" ng-change="getDetail(r)">
                                                    <option value="">Chọn phương tiện</option>
                                                    <option ng-repeat="t in form.transport_types" value="<% t.id %>" ng-selected="r.transport_type_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['employees.' + $parent.$index + '.roads.' + $index + '.transport_type_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <% r.norm_hour || '-' %>
                                            </td>
                                            <td class="cost-cell">
                                                <input class="form-control datetime" ng-model="r.start_time">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['employees.' + $parent.$index + '.roads.' + $index + '.start_time'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="cost-cell">
                                                <input class="form-control datetime" ng-model="r.end_time">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['employees.' + $parent.$index + '.roads.' + $index + '.end_time'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="ticket<% $parent.$index %>-<% $index %>" ng-model="r.has_ticket">
                                                        <label class="border-checkbox-label m-0" for="ticket<% $parent.$index %>-<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right">
                                                <% r.norm_price | number %>
                                            </td>
                                            <td>
                                                <input class="form-control" ng-model="r.real_price">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['employees.' + $parent.$index + '.roads.' + $index + '.real_price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control" ng-model="r.note">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['employees.' + $parent.$index + '.roads.' + $index + '.note'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="back<% $parent.$index %>-<% $index %>" ng-model="r.has_back">
                                                        <label class="border-checkbox-label m-0" for="back<% $parent.$index %>-<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <button class="btn btn-link text-danger p-0" type="button"
                                                    ng-click="e.removeRoad($index)">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="12" class="v-align-middle">
                                                <button class="btn btn-link p-0" type="button" ng-click="e.addRoad()">
                                                    <i class="fa fa-plus"></i> Thêm tuyến đường
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="!form.employees.length">
                                            <td colspan="14">Chưa có dữ liệu</td>
                                        </tr>
                                        <tr>
                                            <td colspan="14" class="v-align-middle">
                                                <button class="btn btn-link p-0" type="button" ng-click="form.addEmployee()">
                                                    <i class="fa fa-plus"></i> Thêm nhân sự
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['employees'][0] %></strong>
                            </span>
                            <hr>
                            <div class="text-right">
                                <button type="button" class="btn btn-success btn-cons" ng-click="updateEmployees()" ng-disabled="loading.submit">
                                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                    Cập nhật
                                </button>
                            </div>
                            @else
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" style="min-width: 350px">Nhân viên</th>
                                            <th colspan="11">Chi tiết</th>
                                        </tr>
                                        <tr>
                                            <th>Tự nhập</th>
                                            <th>Tuyến đường</th>
                                            <th>Phương tiện</th>
                                            <th>Số giờ định mức</th>
                                            <th class="cost-cell">Thời gian xuất phát</th>
                                            <th class="cost-cell">Thời gian đến</th>
                                            <th>Có vé</th>
                                            <th>Giá chuẩn</th>
                                            <th class="cost-cell">Giá thực</th>
                                            <th style="min-width: 150px">Ghi chú</th>
                                            <th>Có chiều về</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="e in form.employees">
                                            <td rowspan="<% e.rowspan %>" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="<% e.rowspan %>">
                                                <% e.employee.info.fullname %>
                                            </td>
                                            <td colspan="11" class="p-0 border-none"></td>
                                        </tr>
                                        <tr ng-repeat="r in e.roads">
                                            <td class="text-center v-align-middle">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="manual<% $parent.$index %>-<% $index %>" ng-model="r.manual_input" disabled>
                                                        <label class="border-checkbox-label m-0" for="manual<% $parent.$index %>-<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td style="width: 250px">
                                                <% r.road_name %>
                                            </td>
                                            <td style="width: 200px">
                                                <% r.transport_type.name %>
                                            </td>
                                            <td class="text-center">
                                                <% r.norm_hour || '-' %>
                                            </td>
                                            <td class="cost-cell"><% r.start_time %></td>
                                            <td class="cost-cell"><% r.end_time %></td>
                                            <td class="text-center v-align-middle">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="ticket<% $parent.$index %>-<% $index %>" ng-model="r.has_ticket" disabled>
                                                        <label class="border-checkbox-label m-0" for="ticket<% $parent.$index %>-<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-right">
                                                <% r.norm_price | number %>
                                            </td>
                                            <td class="text-right"><% r.real_price %></td>
                                            <td><% r.note %></td>
                                            <td class="text-center v-align-middle">
                                                <div class="border-checkbox-section">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="back<% $parent.$index %>-<% $index %>" ng-model="r.has_back" disabled>
                                                        <label class="border-checkbox-label m-0" for="back<% $parent.$index %>-<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="11">
                                                <div ng-if="!e.roads.length">Chưa có dữ liệu</div>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="!form.employees.length">
                                            <td colspan="13">Chưa có dữ liệu</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            @endIf
                        </div>
						<div class="tab-pane p-0" id="luu_tru">
							<div class="table-responsive mb-1">
								<table class="table table-bordered no-more-tables table-head-border">
									<thead>
										<tr>
											<th>STT</th>
											<th style="min-width: 230px">Nhân sự</th>
											<th class="cost-cell">Từ ngày</th>
											<th class="cost-cell">Đến ngày</th>
											<th class="cost-cell">Số tối</th>
											<th>Có hóa đơn</th>
											<th class="cost-cell">Giá định mức</th>
											<th class="cost-cell">Thành tiền</th>
											<th>Đính kèm</th>
										</tr>
									</thead>
									<tbody>
										<tr ng-repeat="e in form.stays">
											<td class="text-center"><% $index + 1 %></td>
											<td><% e.employee.info.fullname %></td>
											<td><% e.from_date | date:'dd/MM/yyyy' %></td>
											<td><% e.to_date | date:'dd/MM/yyyy' %></td>
											<td class="text-center"><% e.night_qty %></td>
											<td class="text-center">
												<div class="border-checkbox-section">
													<div class="border-checkbox-group border-checkbox-group-primary">
														<input class="border-checkbox" type="checkbox" id="stay_ticket<% $parent.$index %>-<% $index %>" ng-model="e.has_ticket" disabled>
														<label class="border-checkbox-label m-0" for="stay_ticket<% $parent.$index %>-<% $index %>"></label>
													</div>
												</div>
											</td>
											<td class="text-right"><% e.price | number %></td>
											<td class="text-right"><% e.total_price | number %></td>
											<td>
                                                @include('partials.upload_files.v2.show', ['object_name' => 'e', 'field_name' => 'attachments'])
                                            </td>
										</tr>
										<tr ng-if="!form.stays.length">
											<td colspan="9">Không có dữ liệu</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
                        <div class="tab-pane p-0" id="vat_tu">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên vật tư</th>
                                        <th>Mã vật tư</th>
                                        <th>Đơn vị tính</th>
                                        <th>Số lượng</th>
                                        <th>Đơn giá định mức mua ngoài</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="a in form.install_accessories">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% a.product_name %></td>
                                        <td><% a.code %></td>
                                        <td><% a.unit_name %></td>
                                        <td class="text-center"><% a.qty | number %></td>
                                        <td class="text-right"><% a.buy_price | number %></td>
                                    </tr>
                                    <tr ng-if="!form.install_accessories.length">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="checksheet">
                            <div ng-if="!form.max_checksheet_index">Chưa có dữ liệu</div>
                            <div class="table-responsive" ng-if="form.max_checksheet_index">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th></th>
                                            <th ng-repeat="i in [].constructor(form.max_checksheet_index) track by $index">
                                                Máy <% $index + 1 %>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="p in form.checksheet_added_products" class="odd-row">
                                            <td><b><% p.product_name %></b></td>
                                            <td ng-repeat="i in p.checksheet_indexes" class="text-center">
                                                <div><% p.code %></div>
                                            </td>
                                            <td ng-repeat="i in [].constructor(p.empty_count) track by $index">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><b>Hình ảnh, thông số</b></td>
                                            <td ng-repeat="index in p.checksheet_indexes track by $index">
                                                <textarea class="form-control" rows="3" ng-model="index.product_attributes" disabled></textarea>
                                            </td>
                                            <td ng-repeat="i in [].constructor(p.empty_count) track by $index"></td>
                                        </tr>
                                        <tr>
                                            <td><b>Số seri</b></td>
                                            <td ng-repeat="index in p.checksheet_indexes track by $index">
                                                <input class="form-control" ng-model="index.seri" disabled>
                                            </td>
                                            <td ng-repeat="i in [].constructor(p.empty_count) track by $index"></td>
                                        </tr>
                                        <tr>
                                            <td><b>Ngày kiểm tra</b></td>
                                            <td ng-repeat="index in p.checksheet_indexes track by $index">
                                                <input class="form-control date" ng-model="index.checked_date" disabled>
                                            </td>
                                            <td ng-repeat="i in [].constructor(p.empty_count) track by $index"></td>
                                        </tr>
                                        <tr ng-repeat-start="d in p.checksheet_details track by $index">
                                            <td><b><% $index + 1 %>. <% d.content %></b></td>
                                            <td ng-repeat="i in [].constructor(form.max_checksheet_index) track by $index">
                                            </td>
                                        </tr>
                                        <tr ng-repeat="i in d.items track by $index">
                                            <td><% $parent.$index + 1 %>.<% $index + 1 %>. <% i.content %></td>
                                            <td ng-repeat="index in p.checksheet_indexes track by $index" class="cost-cell" ng-init="item = index.details[$parent.$parent.$index].items[$parent.$index]">
                                                <% item.value %>
                                            </td>
                                            <td ng-repeat="i in [].constructor(p.empty_count) track by $index"></td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="other_costs">
                            <div class="table-responsive mb-1">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="cost-cell">Ngày tạo <span class="text-danger">(*)</span></th>
                                            <th style="min-width: 230px">Người thực hiện <span class="text-danger">(*)</span></th>
                                            <th style="min-width: 230px">Chi phí <span class="text-danger">(*)</span></th>
                                            <th class="cost-cell">Số lượng <span class="text-danger">(*)</span></th>
                                            <th class="cost-cell">Đơn giá <span class="text-danger">(*)</span></th>
                                            <th class="cost-cell">Thành tiền</th>
                                            <th style="min-width: 200px">Ghi chú</th>
                                            <th>Đính kèm <span class="text-danger">(*)</span></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.other_costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% cost.created_date %></td>
                                            <td><% cost.employee.info.fullname %></td>
                                            <td><% cost.name %></td>
                                            <td class="text-center"><% cost.qty %></td>
                                            <td class="text-right"><% cost.price %></td>
                                            <td class="text-right">
                                                <% cost.total_price | number %>
                                            </td>
                                            <td><% cost.note %></td>
                                            <td>
                                                @include('partials.upload_files.v2.show', ['object_name' => 'cost', 'field_name' => 'attachments'])
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.other_costs.length">
                                            <td colspan="9">Không có chi phí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
						<div class="tab-pane p-0" id="incurred_works">
                            <div class="table-responsive mb-1">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th style="min-width: 230px">Nội dung công việc</th>
                                            <th class="cost-cell">Số công phát sinh</th>
                                            <th class="cost-cell">Chi phí phát sinh</th>
                                            <th style="min-width: 200px">Ghi chú</th>
                                            <th>Đính kèm</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="i in form.incurred_works">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% i.content %></td>
                                            <td class="text-center"><% i.work %></td>
                                            <td class="text-right"><% i.price %></td>
                                            <td><% i.note %></td>
                                            <td>
                                                @include('partials.upload_files.v2.show', ['object_name' => 'i', 'field_name' => 'attachments'])
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.incurred_works.length">
                                            <td colspan="6">Không có phát sinh</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="cham_cong">
                            <div ng-if="!form.members.length">Chưa có dữ liệu</div>
                            <div class="table-responsive" ng-if="form.can_time_keeping && form.members.length">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">Nhân sự</th>
											<th rowspan="2">Hệ số tính công</th>
                                            <th ng-repeat="date in form.base_dates"><% date.day %></th>
                                        </tr>
                                        <tr>
                                            <th ng-repeat="date in form.base_dates"
                                                ng-class="{'cn': date.day_of_week == 0, 't7': date.day_of_week == 6}">
                                                <% date.day_of_week_str %>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="e in form.members" ng-init="ie = $index">
                                            <td class="text-center">
                                                <% e.employee.info.fullname %>
                                                <b>(<% e.work_days %>)</b>
                                            </td>
											<td class="text-center">
                                                <% e.work_coefficient %>
                                            </td>
                                            <td ng-repeat="date in e.dates" ng-init="id = $index" class="text-center">
                                                <% date.value %>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('InstallSummary.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.tech.InstallSummary')
<script>
app.controller('Tech', function($scope, $http, $location) {
    $scope.form = new InstallSummary(@json($data), {mode: 'show'});
    $scope.loading = {};

    $scope.updateEmployees = function() {
        $scope.loading.submit = true;
        let data = {
            employees: $scope.form.employees.map(val => val.submit_data)
        };
        $.ajax({
            type: 'POST',
            url: "{{ route('InstallSummary.updateEmployees', $object->id) }}",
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
})
</script>
@endsection
