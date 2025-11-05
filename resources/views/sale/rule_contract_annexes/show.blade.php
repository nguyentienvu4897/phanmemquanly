@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection
@section('title')
Chi tiết phụ lục
@endsection

@section('content')
<div ng-controller="ContractShow">
	<div class="row">
		<div class="col-md-9">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        Ngày tạo: <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row" ng-cloak>


                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Báo giá</label>
                                <input class="form-control" value="<% form.parent_contract.quotations ? form.parent_contract.quotations[0].code : '' %>" type="text" disabled>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Bảng giá</label>
                                <select class="form-control" ng-value="form.parent_contract.price_type" disabled>
                                    <option ng-repeat="p in price_types" ng-value="p.id"
                                            ng-selected="form.parent_contract.price_type == p.id">
                                        <% p.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Hợp đồng..."
                                           ng-model="form.parent_contract.code" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Số phụ lục</label>
                                <input class="form-control" ng-model="form.code" type="text" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Khách hàng</label>
                                <input class="form-control" value="<% form.customer.code  + ' - ' + form.customer.fullname %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">CMND/MST</label>
                                <input class="form-control" ng-model="form.identity_card_number" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày cấp</label>
                                <input class="form-control" type="text" disabled
                                       value="<% form.identity_card_date ? (form.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Nơi cấp</label>
                                <select class="form-control" ng-model="form.identity_card_place" disabled>
                                    <option value="" ng-selected="!form.identity_card_place">Chọn Tỉnh/TP</option>
                                    <option ng-repeat="province in form.provinces" ng-value="province.id"
                                            ng-selected="form.identity_card_place == province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.customer_type == 2">
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Người đại diện</label>
                                <input class="form-control" type="text" ng-value="form.deputy_name" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Chức vụ</label>
                                <input class="form-control" type="text" ng-value="form.deputy_role" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Diễn giải </label>
                                <input class="form-control" ng-model="form.note" type="text" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin hàng hóa</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12 p-b-15">
                            <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                                       role="tab" aria-expanded="true">Hàng hóa trên báo giá</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#dieu_chinh"
                                       role="tab" aria-expanded="false">
                                        Doanh số vượt trội
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#thanh_toan"
                                       role="tab" aria-expanded="false" >
                                        Thanh toán
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#template"
                                       role="tab" aria-expanded="false">
                                        Mẫu in
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content tab-custom">
                                <div class="tab-pane p-0 active" id="tab1ListProduct">
                                    <table
                                        class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th class="text-center v-align-middle" rowspan="2">STT</th>
                                            <th class="text-center v-align-middle" rowspan="2">Ảnh</th>
                                            <th class="text-center v-align-middle" rowspan="2">Tên hàng</th>
                                            <th class="text-center v-align-middle" rowspan="2">Model</th>
                                            <th class="text-center v-align-middle" rowspan="2" style="width: 150px;">
                                                Thông số kỹ thuật
                                            </th>
                                            <th class="text-center v-align-middle" rowspan="2">ĐVT</th>
                                            <th class="text-center v-align-middle" rowspan="2">Số lượng</th>
                                            <th class="text-center v-align-middle" rowspan="2">Đơn giá</th>
                                            <th class="text-center v-align-middle" rowspan="2">Thành tiền</th>
                                        </tr>
                                        </thead>
                                        <tbody ng-cloak>
                                        <tr ng-repeat="product in form.products">
                                            <td><% $index + 1 %></td>
                                            <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                            <td>
                                                <% product.product_name %>
                                                <div ng-if="product.note"><i><% product.note %></i></div>
                                            </td>
                                            <td><% product.model_name %></td>
                                            <td ng-bind-html="trustAsHtml(product.getAttribute())"></td>
                                            <td><% product.unit_name %></td>
                                            <td><% product.quantity %></td>
                                            <td class="text-right no-wrap"><% product.price | number %></td>
                                            <td class="text-right"><% product.quotation_total_amount | number %></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane p-0" id="dieu_chinh">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Ảnh</th>
                                            <th style="width: 350px">Tên hàng</th>
                                            <th>ĐVT</th>
                                            <th>Số lượng</th>
                                            <th>Giá niêm yết</th>
                                            <th>Giá điều chỉnh</th>
                                            <th>Chênh lệch</th>
                                            <th>Thành tiền sau điều chỉnh</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="product in form.products">
                                            <td><% $index + 1 %></td>
                                            <td>
                                                <img ng-src="<% product.avatar %>" alt="" style="max-width: 50px">
                                            </td>
                                            <td><% product.product_name %></td>
                                            <td><% product.unit_name %></td>
                                            <td><% product.quantity %></td>
                                            <td class="text-right"><% product.price | number %></td>
                                            <td class="text-right"><% product.adjusted_price %></td>
                                            <td class="text-right"><% product.adjust_value | number %></td>
                                            <td class="text-right"><% product.total_amount | number %></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <div class="row">
                                        <div class="col-md-6"></div>
                                        <div class="col-md-3 text-right">
                                            Tổng điều chỉnh
                                        </div>
                                        <div class="col-md-3 p-b-5">
                                            <input class="form-control text-right"
                                                   ng-value="form.sum_adjusted | number" type="text" disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane p-0" id="thanh_toan">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group custom-group">
                                                <label class="form-label">Hạn mức tín dụng</label>
                                                <input class="form-control" type="text" ng-model="form.credit_limit">
                                                <span class="invalid-feedback d-block" role="alert"
                                                      ng-if="errors && errors['credit_limit']">
                                                <strong><% errors['credit_limit'][0] %></strong>
                                            </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group custom-group">
                                                <label class="form-label">Thời gian thanh toán</label>
                                                <select class="form-control select2" ng-model="form.payment_method" ng-change="change(form.payment_method)">
                                                    <option value="">Chọn thời gian thanh toán</option>
                                                    <option ng-repeat="p in form.payment_methods" ng-value="p.id"
                                                            ng-selected="p.id == form.payment_method">
                                                        <% p.name %>
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4" ng-if="form.pay_next_time">
                                            <div class="form-group custom-group">
                                                <label class="form-label">Được phép thanh toán chậm</label>
                                                <select class="form-control select2" ng-model="form.payment_slow_limit">
                                                    <option value="">Chọn số lần</option>
                                                    <option value="0" ng-selected="form.payment_slow_limit == 0">Không cho phép</option>
                                                    <option ng-repeat="i in [1, 2, 3, 4, 5]" value="<% i %>" ng-selected="i == form.payment_slow_limit">
                                                        <% i %> lần
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group custom-group">
                                                <label class="form-label">Điều khoản thanh toán</label>
                                                <select class="form-control select2" ng-model="form.payment_method_term">
                                                    <option value="">Chọn điều khoản thanh toán</option>
                                                    <option ng-repeat="p in form.payment_method_terms" ng-value="p.id">
                                                        <% p.title %>
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12" ng-if="form.payment_method">
                                            <div class="form-group custom-group" >
                                                <textarea rows="3" ng-model="form.payment_method_content" ck-editor-print></textarea>
                                                <span class="invalid-feedback d-block" role="alert"
                                                      ng-if="errors && errors['payment_method_content']">
                                                <strong><% errors['payment_method_content'][0] %></strong>
                                            </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane p-0" id="template">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Loại hợp đồng</label>
                                        <select class="form-control select2" ng-model="form.contract_type">
                                            <option value="">Chọn mẫu in</option>
                                            <option ng-repeat="t in form.templates" ng-value="t.id" ng-selected="t.id == form.contract_type">
                                                <% t.name %>
                                            </option>
                                        </select>
                                    </div>
                                    <div class="form-group custom-group" ng-if="form.contract_type">
                                        <label class="form-label">Mẫu in</label>
                                        <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['template']">
                                        <strong><% errors['template'][0] %></strong>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin thanh toán</h4>
                </div>
                <div class="card-block" ng-cloak>
                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Số lượng hàng hóa bổ sung
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.total_products_additional_count | number"
                                   type="text" disabled>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Giá trị hàng hóa bổ sung
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.total_products_additional_amount | number"
                                   type="text" disabled>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Số lượng hàng hóa Doanh số vượt trội
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.total_products_adjust_increase_count | number"
                                   type="text" disabled>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Tổng giá trị điều chỉnh tăng
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.total_products_adjust_increase_amount | number"
                                   type="text" disabled>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Số lượng hàng hóa điều chỉnh giảm giá
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.total_products_adjust_reduce_count | number"
                                   type="text" disabled>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Tổng giá trị điều chỉnh giảm
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.total_products_adjust_reduce_amount | number"
                                   type="text" disabled>
                        </div>
                    </div>
                    {{--				<div class="row">--}}
                    {{--                    <div class="col-md-3 offset-md-6 text-right">--}}
                    {{--                        VAT--}}
                    {{--                    </div>--}}
                    {{--					<div class="col-md-3 p-b-5">--}}
                    {{--						<div class="input-group mb-0">--}}
                    {{--							<input class="form-control text-right" type="text"--}}
                    {{--								ng-value="form.vat_percent" disabled>--}}
                    {{--							<span class="input-group-addon">--}}
                    {{--								%--}}
                    {{--							</span>--}}
                    {{--							<input class="form-control text-right" type="text"--}}
                    {{--								ng-value="form.vat_cost | number" disabled>--}}
                    {{--						</div>--}}
                    {{--					</div>--}}
                    {{--                </div>--}}
                    {{--				<div class="row">--}}
                    {{--                    <div class="col-md-3 offset-md-6 text-right">--}}
                    {{--                        Tổng điều chỉnh sau VAT--}}
                    {{--                    </div>--}}
                    {{--                    <div class="col-md-3 p-b-5">--}}
                    {{--                        <input class="form-control text-right" ng-value="form.total_decrease_after_vat | number"--}}
                    {{--                            type="text" disabled>--}}
                    {{--                    </div>--}}
                    {{--                </div>--}}
                    {{--				<div class="row">--}}
                    {{--                    <div class="col-md-3 offset-md-6 text-right">--}}
                    {{--                        Giá trị sau điều chỉnh--}}
                    {{--                    </div>--}}
                    {{--                    <div class="col-md-3 p-b-5">--}}
                    {{--                        <input class="form-control text-right" ng-value="form.contract_value_after_annex | number"--}}
                    {{--                            type="text" disabled>--}}
                    {{--                    </div>--}}
                    {{--                </div>--}}
                </div>
            </div>

            <div class="card" ng-if="form.change_approver_note">
                <div class="card-header">
                    <h4>Ghi chú chuyển duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group custom-group">
						<textarea class="text-editor form-control" rows="3" ng-model="form.change_approver_note" disabled>
						</textarea>
                    </div>
                </div>
            </div>

			@if ($object->canApprove())
			<div class="card">
				<div class="card-header">
					<h4>Ghi chú duyệt</h4>
				</div>
				<div class="card-block">
					<div class="form-group custom-group">
						<textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment" >
						</textarea>
						<span class="invalid-feedback d-block" role="alert">
							<strong><% errors['comment'][0] %></strong>
						</span>
					</div>
				</div>
			</div>
			@else
			<div class="card" ng-if="form.approve_comment">
				<div class="card-header">
					<h4>Ghi chú duyệt</h4>
				</div>
				<div class="card-block">
					<div class="form-group custom-group">
						<textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment" disabled>
						</textarea>
					</div>
				</div>
			</div>
			@endIf
		</div>
		<div class="col-md-3">
			<div class="card">
				<div class="card-header">
					<h4>Tài khoản ngân hàng</h4>
				</div>
				<div class="card-block">
					<div class="row" ng-cloak>
						<div class="col-md-12">
							<div class="form-group custom-group">
								<label class="form-label">Số tài khoản</label>
								<input class="form-control" ng-model="form.account_number" type="text" disabled>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Tên tài khoản</label>
								<input class="form-control uppercase" ng-model="form.account_name" type="text" disabled>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Ngân hàng</label>
								<input class="form-control" ng-model="form.bank_name" type="text" disabled>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Tỉnh/TP</label>
								<select class="form-control" ng-model="form.bank_province_id" disabled>
									<option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
									<option ng-repeat="province in form.provinces track by $index"
											ng-selected="form.bank_province_id == province.id"
											ng-value="province.id"><% province.name %>
									</option>
								</select>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Chi nhánh</label>
								<input class="form-control" ng-model="form.bank_branch" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header">
					<h4>Liên hệ</h4>
				</div>
				<div class="card-block">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group custom-group">
								<label class="form-label">Tên liên hệ</label>
								<input class="form-control" ng-model="form.customer_contact_name" type="text" disabled>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Địa chỉ liên hệ</label>
								<input class="form-control" ng-model="form.contact_address" type="text" disabled>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Điện thoại </label>
								<input class="form-control" ng-model="form.customer_contact_phone" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header">
					<h4>Tài khoản công ty</h4>
				</div>
				<div class="card-block">
					<div class="row" ng-cloak>
						<div class="col-md-12">
							<div class="form-group custom-group">
								<label class="form-label">Số tài khoản</label>
								<input class="form-control" ng-value="form.company_account_number" type="text" disabled>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Tên tài khoản</label>
								<input class="form-control uppercase" ng-value="form.company_account_name" type="text" disabled>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Ngân hàng</label>
								<input class="form-control" ng-value="form.company_bank_name" type="text" disabled>
							</div>
							<div class="form-group custom-group">
								<label class="form-label">Chi nhánh</label>
								<input class="form-control" ng-value="form.company_bank_branch" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<hr>

	<div class="text-right">
		@if ($object->canApprove())
		<button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"
			ng-disabled="loading.submit">
			<i ng-if="!loading.submit" class="fa fa-check"></i>
			<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
			Duyệt
		</button>
            <button type="button" class="btn btn-info btn-cons"
                    ng-click="searchEmployeeModal()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Chuyển duyệt
            </button>
		<button type="button" class="btn btn-danger btn-cons" ng-click="submit(3)"
			ng-disabled="loading.submit">
			<i ng-if="!loading.submit" class="fa fa-times"></i>
			<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
			Không duyệt
		</button>
		<a href="{{ route('RuleContractAnnex.index') }}?type=approve" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
		@else
		<a href="{{ route('RuleContractAnnex.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
		@endIf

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
                            ng-click="confirmChangeApprover()" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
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
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.sale.RuleContractAnnex')
<script>
    var searchEmployeeType = 'Duyệt hợp đồng';
    var searchEmployeeLevel = 2;

    app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
        $scope.form = new RuleContractAnnex(@json($data), {mode: 'show'});
		$scope.loading = {};
        $scope.price_types = price_types;

        console.log($scope.form.parent_contract.price_type);
        console.log($scope.form.parent_contract);
        $scope.submit = function(status) {
            $scope.loading.submit = true;
            $scope.errors = {};

            let dataSubmit = {
                comment: $scope.form.approve_comment,
                status: status
            };

            let url = "{{ route('RuleContractAnnex.approve', $object->id) }}";
            $.ajax({
                type: 'POST',
                url: url,
                data: dataSubmit,
                success: function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('RuleContractAnnex.index') }}?type=approve";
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
                    $scope.loading.submit = false;
                    $scope.$apply();
                }
            });
        }

        @include('partials.modals.js.searchEmployeeJs');

        $scope.changeApprover = function (approver) {
            let data = approver;
            $scope.loading.submit = true;
            var url = "{{ route('RuleContractAnnex.changeApprover', $object->id) }}";
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                },
                data: data,
                success: function (response) {
                    if (response.success) {
                        window.location.href = "{{ route('RuleContractAnnex.index') }}?type=waiting";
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
                    $scope.loading.submit = false;
                    $scope.$applyAsync();
                }
            });
        }

        $scope.$on('employeeApprove', function (event, data) {
            $("#changeApproverModal").modal('show');
            $scope.new_approver = {
                id: data.id,
                approver_id: data.id,
                name: data.name,
                roles: data.roles,
                role_id: data.roles[0].id
            };
        });

        $scope.confirmChangeApprover = function () {
            swal({
                title: "Xác nhận!",
                text: `Bạn chắc chắn muốn chuyển phụ lục hợp đồng này cho ${$scope.new_approver.name} duyệt?`,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function (isConfirm) {
                if (isConfirm) {
                    $scope.changeApprover($scope.new_approver);
                }
            })
        }
    });
</script>
@endsection
