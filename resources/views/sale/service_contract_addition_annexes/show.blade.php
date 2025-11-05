@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection
@section('title')
Chi tiết phụ lục bổ sung
@endsection

@section('content')
<div ng-controller="ContractShow">
	<div class="row">
		<div class="col-md-9">
			<div class="card">
				<div class="card-header d-flex">
					<h4>Thông tin chung</h4>
					<div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
					</div>
				</div>
				<div class="card-block">
					<div class="row" ng-cloak>
						<div class="col-md-4">
							<div class="form-group custom-group">
								<label class="form-label">Hợp đồng</label>
								<input type="text" class="form-control" placeholder="Hợp đồng..."
									ng-model="form.parent_contract.code" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group custom-group">
								<label class="form-label">Số phụ lục</label>
								<input class="form-control" ng-model="form.code" type="text" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group custom-group">
								<label class="form-label">Khách hàng</label>
								<input class="form-control" value="<% form.customer_name %>" type="text" disabled>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group custom-group">
								<label class="form-label">CMND/MST</label>
								<input class="form-control" ng-model="form.identity_card_number" type="text" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group custom-group">
								<label class="form-label">Ngày cấp</label>
								<input class="form-control" type="text" disabled
										value="<% form.identity_card_date ? (form.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group custom-group">
								<label class="form-label">Nơi cấp</label>
								<select class="form-control" ng-model="form.parent_contract.identity_card_place" disabled>
									<option value="" ng-selected="!form.parent_contract.identity_card_place">Chọn Tỉnh/TP</option>
									<option ng-repeat="province in form.provinces" ng-value="province.id"
											ng-selected="form.parent_contract.identity_card_place == province.id">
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
                                    <a class="nav-link active" data-toggle="tab" href="#goi_dich_vu"
                                       role="tab" aria-expanded="true">Gói dịch vụ</a>
                                </li>
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#hang_hoa"
									role="tab" aria-expanded="true">Hàng hóa</a>
								</li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
                                        Dịch vụ đi kèm
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true">
                                        Chi phí
                                    </a>
                                </li>
							</ul>
							<div class="tab-content tab-custom">
                                <div class="tab-pane p-0 active" id="goi_dich_vu">
                                    <div class="row">
                                        <div class="col-md-12 p-b-15">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                                    <th class="text-center v-align-middle" style="width: 350px; max-width: 350px">Tên thiết bị, dịch vụ</th>
                                                    <th class="text-center v-align-middle">Cấp dịch vụ</th>
                                                    <th class="text-center v-align-middle">Hàng hoá áp dụng</th>
                                                    <th class="text-center v-align-middle">ĐVT</th>
                                                    <th class="text-center v-align-middle">Số lượng</th>
                                                    <th class="text-center v-align-middle">Đơn giá</th>
                                                    <th class="text-center v-align-middle">Doanh số vượt trội</th>
                                                    <th class="text-center v-align-middle">Giảm giá</th>
                                                    <th class="text-center v-align-middle">Thành tiền</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat-start="i in form.items" class="odd-row">
                                                    <td class="text-center"><b><% convertToRoman($index + 1) %></b></td>
                                                    <td>
                                                        <b><% i.service_name %></b>
                                                    </td>
                                                    <td><% i.service_level.level.name %></td>
                                                    <td><% i.product_code %> - <% i.product_name %></td>
                                                    <td>Gói</td>
                                                    <td class="text-center"><% i.qty %></td>
                                                    <td class="text-right"><% i.price | number %></td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right"><% i.value_discount | number %></td>
                                                    <td class="text-right"><% i.total_price | number %></td>
                                                </tr>
                                                <tr ng-repeat="product in i.products">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td>
                                                        <% product.product_name %>
                                                        <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                    </td>
                                                    <td></td>
                                                    <td></td>
                                                    <td><% product.unit_name %></td>
                                                    <td class="text-center"><% product.qty %></td>
                                                    <td class="text-right"><% product.price | number %></td>
                                                    <td class="text-right"><% product.value_extra | number %></td>
                                                    <td class="text-right"><% product.value_discount | number %></td>
                                                    <td class="text-right"><% product.total_price | number %></td>
                                                </tr>
                                                <tr ng-repeat-end>

                                                </tr>
                                                <tr ng-if="!form.items || !form.items.length">
                                                    <td colspan="8">
                                                        Chưa có dữ liệu
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                            <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['items'][0] %></strong>
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane p-0" id="hang_hoa">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th class="text-center v-align-middle">STT</th>
                                            <th class="text-center v-align-middle">Ảnh</th>
                                            <th class="text-center v-align-middle" style="width: 350px">Tên hàng</th>
                                            <th class="text-center v-align-middle">ĐVT</th>
                                            <th class="text-center v-align-middle">Số lượng</th>
                                            <th class="text-center v-align-middle">Đơn giá</th>
                                            <th class="text-center v-align-middle">Doanh số vượt trội</th>
                                            <th class="text-center v-align-middle">Giảm giá</th>
                                            <th class="text-center v-align-middle">Thành tiền</th>
                                            <th class="text-center v-align-middle">Định mức đàm phán giá</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="product in form.contract_products">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.qty | number %></td>
                                            <td class="text-right"><% product.price | number %></td>
                                            <td class="text-right"><% product.total_extra %></td>
                                            <td class="text-right"><% product.total_discount %></td>
                                            <td class="text-right"><% product.total_price | number %></td>
                                            <td><% product.sale_max_percent | number %> %</td>
                                        </tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="7">Chưa có hàng hóa</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane p-0" id="dich_vu_sua_chua">
                                    <div class="table-responsive">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Dịch vụ đi kèm</th>
                                                <th>Đơn giá</th>
                                                <th>Doanh số vượt trội</th>
                                                <th>Giá trị sau điều chỉnh</th>
                                                <th>Giảm giá</th>
                                                <th>Giá trị sau giảm giá</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="cost in form.revenue_costs">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% cost.name %></td>
                                                <td class="text-right"><% cost.price %></td>
                                                <td class="text-right"><% cost.value_extra %></td>
                                                <td class="text-right"><% cost.value_after_extra | number %></td>
                                                <td class="text-right"><% cost.value_discount %></td>
                                                <td class="text-right"><% cost.total_price | number %></td>
                                            </tr>
                                            <tr ng-if="!form.costs.length">
                                                <td colspan="9">Không có chi phí</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="tab-pane p-0" id="chi_phi">
                                    <div class="table-responsive">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Chi phí</th>
                                                <th>Đơn giá</th>
                                                <th>Doanh số vượt trội</th>
                                                <th>Giá trị sau điều chỉnh</th>
                                                <th>Giảm giá</th>
                                                <th>Giá trị sau giảm giá</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="cost in form.costs">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% cost.name %></td>
                                                <td class="text-right"><% cost.price %></td>
                                                <td class="text-right"><% cost.value_extra %></td>
                                                <td class="text-right"><% cost.value_after_extra | number %></td>
                                                <td class="text-right"><% cost.value_discount %></td>
                                                <td class="text-right"><% cost.total_price | number %></td>
                                            </tr>
                                            <tr ng-if="!form.costs.length">
                                                <td colspan="9">Không có chi phí</td>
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
			<div class="card">
				<div class="card-header">
					<h4>Thông tin thanh toán</h4>
				</div>
                <div class="card-block" ng-cloak>
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <td></td>
                            <th style="width: 250px">Thành tiền</th>
                            <th style="width: 150px">Doanh số vượt trội</th>
                            <th colspan="2">Giảm giá</th>
                            <th style="width: 300px">Thành tiền sau giảm giá</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="text-center align-middle">Gói dịch vụ</td>
                            <td class="text-right align-middle"><% (form.work_price) | number:0 %></td>
                            <td class="text-right align-middle"></td>
                            <td class="text-right" style="width: 130px"><% ((form.service_item_discount) / form.work_price * 100) | my_number %>%</td>
                            <td class="text-right" style="width: 130px"><% form.service_item_discount | number %></td>
                            <td class="text-right align-middle"><% (form.work_price -  form.service_item_discount) | number %></td>
                        </tr>
                        <tr>
                            <td class="text-center">Hàng hóa</td>
                            <td class="text-right"><% form.product_price | number  %></td>
                            <td class="text-right"><% (form.products_extra) | number  %></td>
                            <td class="text-right" style="width: 130px"><% ((form.products_discount / (form.product_price + form.products_extra) * 100 )) | my_number %>%</td>
                            <td class="text-right" style="width: 130px"><% (form.products_discount) | number %></td>
                            <td class="text-right"><% form.products_after_discount | number  %></td>
                        </tr>
                        <tr>
                            <td class="text-center">Dịch vụ đi kèm</td>
                            <td class="text-right"><% form.revenue_cost_price | number  %></td>
                            <td class="text-right"><% (form.revenue_costs_extra) | number  %></td>
                            <td class="text-right" style="width: 130px"><% ((form.revenue_costs_discount / (form.revenue_cost_price + form.revenue_costs_extra) * 100 )) | my_number %>%</td>
                            <td class="text-right" style="width: 130px"><% (form.revenue_costs_discount) | number %></td>
                            <td class="text-right"><% form.revenue_costs_after_discount | number  %></td>
                        </tr>
                        <tr>
                            <td class="text-center">Chi phí khác</td>
                            <td class="text-right"><% form.cost_price | number  %></td>
                            <td class="text-right"><% (form.costs_extra) | number  %></td>
                            <td class="text-right"><% ((form.costs_discount / (form.cost_price + form.costs_extra) * 100 )) | my_number %>%</td>
                            <td class="text-right"><% (form.costs_discount)  | number%></td>
                            <td class="text-right"><% form.costs_after_discount | number  %></td>
                        </tr>
                        <tr>
                            <td class="text-center align-middle">Vận chuyển</td>
                            <td class="text-right align-middle"><input class="form-control text-right" ng-disabled="form.mode == 'show'"
                                                                       ng-model="form.delivery_cost" type="text"></td>
                            <td class="text-right align-middle">
                                <input class="form-control text-right" ng-disabled="form.mode == 'show'"
                                       ng-model="form.delivery_cost_extra" type="text">
                            </td>
                            <td class="text-right align-middle" colspan="2">
                                <input-group-percent percent="form.delivery_cost_discount_percent"
                                                     value="form.delivery_cost_after_extra" disabled="form.mode == 'show'"
                                                     amount="form.delivery_cost_discount"></input-group-percent>
                            </td>
                            <td class="text-right align-middle"><% form.delivery_cost_after_discount | number %></td>
                        </tr>
                        <tr class="text-bold">
                            <td class="text-center align-middle">Tổng cộng</td>
                            <td class="text-right align-middle"><% form.total_price | number:0 %></td>
                            <td class="text-right align-middle"><% form.total_extra_cost | number:0 %> (<% (form.total_extra_cost / form.total_price * 100) | number:2 %>%)</td>
                            <td class="text-right align-middle" colspan="2"><% form.total_sale_invoice | number %></td>
                            <td class="text-right align-middle"><% form.cost_before_vat | number %></td>
                        </tr>
                        <tr>
                            <td colspan="3"></td>
                            <td colspan="2" class="text-center text-bold">Giá trị trước điều chỉnh</td>
                            <td class="text-right text-bold align-middle"><% form.contract_value_before_annex | number %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="3"></td>
                            <td class="text-center align-middle" colspan="2">Tổng trước thuế</td>
                            <td class="text-right align-middle"><% form.cost_before_vat | number %></td>
                        </tr>
                        <tr>
                            <td class="text-center align-middle">Thuế Doanh số vượt trội</td>
                            <td class="text-right align-middle">
                                <input-group-percent percent="form.vat_extra_cost_percent"
                                                     value="form.total_extra_cost" disabled="form.mode == 'show'"
                                                     amount="form.vat_extra_cost"></input-group-percent>
                            </td>
                            <td></td>
                            <td class="text-center align-middle text-bold" colspan="2">VAT (<% form.vat_percent | my_number %>%)</td>
                            <td class="text-right text-bold">
                                <% form.vat_cost | my_number %>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-center align-middle">Hoa hồng</td>
                            <td class="text-right align-middle">
                                <input-group-percent percent="form.commission_cost_percent"
                                                     value="form.cost_after_commission" disabled="form.mode == 'show'"
                                                     amount="form.commission_cost"></input-group-percent>
                            </td>
                            <td></td>
                            <td class="text-center text-bold align-middle" colspan="2">Tổng sau thuế</td>
                            <td class="text-right text-bold align-middle"><% form.payed_cost | number %></td>
                        </tr>
                        <tr>
                            <td colspan="3"></td>
                            <td colspan="2" class="text-center text-bold">Giá trị sau điều chỉnh</td>
                            <td class="text-right text-bold align-middle"><% form.contract_value_after_annex | number %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
			</div>
			@if ($object->canApprove())
			<div class="card">
				<div class="card-header">
					<h4>Ghi chú duyệt</h4>
				</div>
				<div class="card-block">
					<div class="form-group">
						<textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment">
						</textarea>
						<span class="invalid-feedback d-block" role="alert">
							<strong><% errors['approve_comment'][0] %></strong>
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
					<div class="form-group">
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
{{--		<button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"--}}
{{--			ng-disabled="loading.submit">--}}
{{--			<i ng-if="!loading.submit" class="fa fa-check"></i>--}}
{{--			<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>--}}
{{--			Duyệt--}}
{{--		</button>--}}
           <a href="{{route('ServiceContractAdditionAnnex.approver', $object->id)}}"><button type="button" class="btn btn-success btn-cons"
                                                                                ng-disabled="loading.submit">
                   <i  class="fa fa-check"></i>
                   Duyệt
               </button></a>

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
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.ServiceContractAdditionAnnex')
<script>
    app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
        $scope.convertToRoman = convertToRoman;
        $scope.form = new ServiceContractAdditionAnnex(@json($data), {mode: 'show'});
		$scope.loading = {};

        $scope.submit = function(status) {
            $scope.loading.submit = true;
            $scope.errors = {};

            let dataSubmit = {
                approve_comment: $scope.form.approve_comment,
                status: status
            };

            let url = "{{ route('ServiceContractAdditionAnnex.approve', $object->id) }}";
            $.ajax({
                type: 'POST',
                url: url,
                data: dataSubmit,
                success: function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('ServiceContractAdditionAnnex.index') }}?type=approve";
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
    });
</script>
@endsection
