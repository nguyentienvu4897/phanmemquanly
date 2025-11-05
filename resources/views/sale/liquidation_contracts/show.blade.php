@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
<style>
    .quotation-area {
        border: 1px dashed grey!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: grey!important;
        color: white;
        border-radius: 4px;
    }
</style>
@endsection
@section('title')
Chi tiết hợp đồng hàng thúc đẩy bán
@endsection

@section('content')
<div ng-controller="ContractShow">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin Báo giá - Khách hàng</h4>
                    <div class="ml-auto">
                        Ngày tạo: <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row" ng-cloak>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="form-label">Báo giá</label>
                                <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                    <div ng-if="!form.quotations || !form.quotations.length">Chưa chọn báo giá</div>
                                    <div ng-if="form.quotations" ng-repeat="quotation in form.quotations"
                                        class="m-1 quotation-item px-2 py-1">
                                        <a class="text-light" href="/admin/sale/liquidation_quotations/<% quotation.id %>/showData"><% quotation.code %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Khách hàng</label>
                                <input class="form-control" value="<% form.customer_name %>" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Số hợp đồng</label>
                                <input class="form-control" ng-model="form.code" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Diễn giải</label>
                                <input class="form-control" ng-model="form.note" type="text" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-cloak>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Địa chỉ</label>
                                <input class="form-control" value="<% form.invoice_export_address || form.customer_address %>" type="text"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Điện thoại</label>
                                <input class="form-control" value="<% form.quotation.customer_mobile %>" type="text"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.customer_type == 2">
                            <div class="form-group custom-group">
                                <label class="form-label">Fax</label>
                                <input class="form-control" value="<% form.quotation.customer_fax %>" type="text"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.customer_type == 1">
                            <div class="form-group custom-group">
                                <label class="form-label">Bảng giá</label>
                                <select class="form-control" ng-value="form.price_type" disabled>
                                    <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                        <% p.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-cloak>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">CMND/MST</label>
                                <input class="form-control" ng-model="form.identity_card_number" type="text"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày cấp</label>
                                <input class="form-control" value="<% form.identity_card_date %>" type="text"
                                    disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Nơi cấp</label>
                                <input class="form-control" ng-value="form.identity_card_place_province.name"
                                    type="text" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-cloak ng-if="form.customer_type == 2">
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Người đại diện</label>
                                <input class="form-control" ng-value="form.deputy_name" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Chức vụ</label>
                                <input class="form-control" ng-value="form.deputy_role" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Bảng giá</label>
                                <select class="form-control" ng-value="form.price_type" disabled>
                                    <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                        <% p.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Thời gian bảo hành</label>
                                <div class="input-group mb-0">
                                    <input class="form-control" type="number" min="1" ng-model="form.guarantee" disabled>
                                    <span class="input-group-addon ng-binding">Tháng</span>
                                </div>
                                <!-- ngIf: errors && errors.min_buy_qty -->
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
                                    <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct" role="tab"
                                        aria-expanded="true">Hàng hóa</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tab1GuiGia" role="tab"
                                        aria-expanded="false">Chi phí
                                        khách hàng</a>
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
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan" role="tab"
                                        aria-expanded="false">Lịch thanh toán</a>
                                </li>
                                <li class="nav-item" ng-if="form.status == 6">
                                    <a class="nav-link" data-toggle="tab" href="#xuat_hang" role="tab"
                                        aria-expanded="false">Xuất hàng</a>
                                </li>
                                <li class="nav-item" ng-if="form.status == 6">
                                    <a class="nav-link" data-toggle="tab" href="#phu_luc" role="tab"
                                       aria-expanded="false">Phụ lục</a>
                                </li>
                            </ul>
                            <div class="tab-content tab-custom">
                                <div class="tab-pane p-0 active" id="tab1ListProduct">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th class="text-center v-align-middle">STT</th>
                                                <th class="text-center v-align-middle">Ảnh</th>
                                                <th class="text-center v-align-middle">Tên hàng</th>
                                                <th class="text-center v-align-middle">Mã hàng</th>
                                                <th class="text-center v-align-middle">Model</th>
                                                <th class="text-center v-align-middle"
                                                    style="width: 150px;">Thông số kỹ thuật
                                                </th>
                                                <th class="text-center v-align-middle">Định mức đàm phán giá</th>
                                                <th class="text-center v-align-middle">ĐVT</th>
                                                <th class="text-center v-align-middle">Tồn dự kiến</th>
                                                <th class="text-center v-align-middle">Số lượng</th>
                                                <th class="text-center v-align-middle">Đơn giá</th>
                                                <th class="text-center v-align-middle">Giá thúc đẩy</th>
                                                <th class="text-center v-align-middle">Thành tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody ng-cloak>
                                            <tr ng-repeat="product in form.products">
                                                <td><% $index + 1 %></td>
                                                <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px">
                                                </td>
                                                <td>
                                                    <% product.product_name %>
                                                    <div ng-if="product.note"><i><% product.note %></i></div>
                                                </td>
                                                <td><% product.code %></td>
                                                <td><% product.model_name %></td>
                                                <td ng-bind-html="trustAsHtml(product.getAttribute())"></td>
                                                <td><% product.sale_max_percent %>%</td>
                                                <td><% product.unit_name %></td>
                                                <td>
                                                    <% product.in_stock %>
                                                </td>
                                                <td><% product.quantity %></td>

                                                <td class="text-right no-wrap">
                                                    <div><% product.price_before_liquidation | number:0 %></div>
                                                </td>
                                                <td class="text-right">
                                                    <% product.price | number:0 %>
                                                </td>

                                                <td class="text-right">
                                                    <% product.total_amount | number:0 %>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane p-0" id="tab1GuiGia">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th class="text-center v-align-middle">STT</th>
                                                <th class="text-center v-align-middle">Ảnh</th>
                                                <th class="text-center v-align-middle">
                                                    Tên hàng
                                                </th>
                                                <th class="text-center v-align-middle">ĐVT</th>
                                                <th class="text-center v-align-middle">
                                                    Số lượng
                                                </th>
                                                <th class="text-center v-align-middle">Doanh số vượt trội</th>
												<th class="text-center v-align-middle">Đơn giá bán</th>
                                                <th class="text-center v-align-middle">
                                                    Thành tiền bán
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody ng-cloak>
                                            <tr ng-repeat="product in form.products">
                                                <td><% $index + 1 %></td>
                                                <td>
                                                    <img ng-src="<% product.avatar %>" alt="" style="max-width: 50px">
                                                </td>
                                                <td><% product.product_name %></td>
                                                <td><% product.unit_name %></td>
                                                <td>
                                                    <% product.quantity %>
                                                </td>
                                                <td class="text-right"><% product.extra_cost %></td>
												<td class="text-right"><% product.price_after_extra | number:0 %></td>
                                                <td class="text-right">
                                                    <% product.amount_after_extra | number %>
                                                </td>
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
                                                <th>Báo giá</th>
                                                <th>Tổng</th>
                                                <th>Hợp đồng</th>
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
                                                <td>
                                                    <div ng-repeat="c in cost.quotation_revenue_costs">
                                                        <b><% c.parent.code %>:</b> <% c.value | number %>
                                                        <p>Ghi chú: <% c.note ? c.note : '___' %></p>
                                                    </div>
                                                </td>
                                                <td class="text-right">
                                                    <% cost.total_quotation_revenue_costs | my_number %>
                                                </td>
                                                <td class="text-right"><% cost.price %></td>
                                                <td class="text-right"><% cost.value_extra %></td>
                                                <td class="text-right"><% cost.value_after_extra | number %></td>
                                                <td class="text-right"><% cost.value_extra %></td>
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
													<th>Báo giá</th>
													<th>Tổng</th>
													<th>Hợp đồng</th>
                                                    <th>Doanh số vượt trội</th>
                                                    <th>Giá trị sau Doanh số vượt trội</th>
                                                    <th>Giảm giá</th>
                                                    <th>Giá trị sau giảm giá</th>
												</tr>
											</thead>
											<tbody>
												<tr ng-repeat="cost in form.costs">
													<td class="text-center"><% $index + 1 %></td>
													<td><% cost.name %></td>
													<td>
														<div ng-repeat="c in cost.quotation_costs">
															<b><% c.parent.code %>:</b> <% c.value | number %>
                                                            <p>Ghi chú: <% c.note ? c.note : '___' %></p>
														</div>
													</td>
													<td class="text-right">
														<% cost.total_quotation_costs | my_number %>
													</td>
                                                    <td class="text-right"><% cost.price %></td>
                                                    <td class="text-right"><% cost.value_extra %></td>
                                                    <td class="text-right"><% cost.value_after_extra | number %></td>
                                                    <td class="text-right"><% cost.value_extra %></td>
                                                    <td class="text-right"><% cost.total_price | number %></td>
												</tr>
												<tr ng-if="!form.costs.length">
													<td colspan="9">Không có chi phí</td>
												</tr>
											</tbody>
										</table>
									</div>
                                </div>
                                <div class="tab-pane p-0" id="tab1ThanhToan">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th class="text-center v-align-middle">STT</th>
                                                <th class="text-center v-align-middle">
                                                    % thanh toán
                                                </th>
                                                <th class="text-center v-align-middle">
                                                    Số tiền thanh toán
                                                </th>
                                                <th class="text-center v-align-middle">Nội dung bổ sung
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="item in form.payments">
                                                <td class="v-align-middle"><% $index + 1 %></td>
                                                <td class="v-align-middle">
                                                    <% item.percent %>
                                                </td>
                                                <td class="v-align-middle">
                                                    <% item.amount %>
                                                </td>
                                                <td class="text-right v-align-middle">
                                                    <% item.addition_content %>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane p-0" id="xuat_hang">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Tên hàng</th>
                                            <th rowspan="2">Mã hàng</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2">ĐVT</th>
                                            <th colspan="2" ng-repeat="col in form.export_cols">
                                                <% col.code %>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th ng-repeat-start="col in form.export_cols">Đã lập</th>
                                            <th ng-repeat-end>Đã xuất</th>
                                        </tr>
                                        </thead>
                                        <tbody ng-cloak>
                                            <tr ng-repeat="product in form.export_products">
                                                <td><% $index + 1 %></td>
                                                <td><% product.product_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.model_name %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center" ng-repeat-start="col in form.export_cols">
                                                    <% form.getContractQty(product, col) %>
                                                </td>
                                                <td class="text-center" ng-repeat-end>
                                                    <% form.getExportedQty(product, col) %>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane p-0" id="phu_luc">
                                    <div class="form-group">
                                        <label class="form-label">Phụ lục giảm</label>
                                        <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                            <div ng-if="!form.decrease_annexes || !form.decrease_annexes.length">Chưa có phụ lục</div>
                                            <div ng-if="form.decrease_annexes" ng-repeat="a in form.decrease_annexes"
                                                 class="m-1 quotation-item px-2 py-1">
                                                <a class="text-light" href="/admin/sale/contract_annexes/<% a.id %>/show"><% a.code %></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Phụ lục bổ sung</label>
                                        <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                            <div ng-if="!form.addition_annexes || !form.addition_annexes.length">Chưa có phụ lục</div>
                                            <div ng-if="form.addition_annexes" ng-repeat="a in form.addition_annexes"
                                                 class="m-1 quotation-item px-2 py-1">
                                                <a class="text-light" href="/admin/sale/contract_addition_annexes/<% a.id %>/show"><% a.code %></a>
                                            </div>
                                        </div>
                                    </div>
{{--                                    <div class="form-group">--}}
{{--                                        <label class="form-label">Phụ lục điều khoản</label>--}}
{{--                                        <div class="p-2 quotation-area d-flex flex-wrap align-items-center">--}}
{{--                                            <div ng-if="!form.term_annexes || !form.term_annexes.length">Chưa có phụ lục</div>--}}
{{--                                            <div ng-if="form.term_annexes" ng-repeat="a in form.term_annexes"--}}
{{--                                                 class="m-1 quotation-item px-2 py-1">--}}
{{--                                                <a class="text-light" href="/admin/sale/contract_term_annexes/<% a.id %>/show"><% a.code %></a>--}}
{{--                                            </div>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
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
                    @include('sale.liquidation_contracts.payment_info');
                </div>
            </div>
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
                                <input class="form-control" ng-value="form.account_number" type="text" disabled>
                            </div>
                            <div class="form-group custom-group">
                                <label class="form-label">Tên tài khoản</label>
                                <input class="form-control uppercase" ng-model="form.account_name" type="text" disabled>
                            </div>
                            <div class="form-group custom-group">
                                <label class="form-label">Ngân hàng</label>
                                <input class="form-control" ng-value="form.bank_name" type="text" disabled>
                            </div>
                            <div class="form-group custom-group">
                                <label class="form-label">Tỉnh/TP</label>
                                <input class="form-control" ng-value="form.bank_province.name" type="text" disabled>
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
                                <input class="form-control" ng-model="form.customer_contact_name" type="text"
                                    disabled>
                            </div>
                            <div class="form-group custom-group">
                                <label class="form-label">Địa chỉ liên hệ</label>
                                <input class="form-control" ng-model="form.contact_address" type="text" disabled>
                            </div>
                            <div class="form-group custom-group">
                                <label class="form-label">Điện thoại </label>
                                <input class="form-control" ng-model="form.customer_contact_phone" type="text"
                                    disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    Tài khoản công ty
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label class="form-label">Tài khoản <span class="text-danger">(*)</span></label>
                        <div><% form.company_account_number %> - <% form.company_account.currency.name %> tại <% form.company_bank_name %> chi nhánh <% form.company_bank_branch %> - <% form.company_account_name %></div>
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
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                                    <strong><% errors.comment[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" ng-if="form && form.change_approver_note">
                <div class="card-header">
                    <h4>Ghi chú chuyển duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea class="text-editor form-control" rows="10" ng-model="form.change_approver_note" disabled></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
{{--            <div class="card" ng-if="form && form.approve_comment">--}}
{{--                <div class="card-header">--}}
{{--                    <h4>Ghi chú duyệt</h4>--}}
{{--                </div>--}}
{{--                <div class="card-block">--}}
{{--                    <div class="form-group">--}}
{{--                        <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment" disabled>--}}
{{--                        </textarea>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="card" ng-if="form && form.change_valid_approver_note">--}}
{{--                <div class="card-header">--}}
{{--                    <h4>Ghi chú chuyển duyệt hiệu lực</h4>--}}
{{--                </div>--}}
{{--                <div class="card-block">--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-md-12">--}}
{{--                            <div class="form-group">--}}
{{--                                <textarea class="text-editor form-control" rows="10" ng-model="form.change_valid_approver_note" disabled></textarea>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="card" ng-if="form && form.valid_comment">--}}
{{--                <div class="card-header">--}}
{{--                    <h4>Ghi chú duyệt hiệu lực</h4>--}}
{{--                </div>--}}
{{--                <div class="card-block">--}}
{{--                    <div class="form-group">--}}
{{--                        <textarea class="text-editor form-control" rows="10" ng-model="form.valid_comment" disabled>--}}
{{--                        </textarea>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}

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
        </div>
    </div>
    <div class="text-right">
        <button class="btn btn-info btn-cons" ng-click="preview()" type="button">
            <i class="fa fa-eye"></i> Xem trước mẫu in
        </button>
        @if ($contract->canApprove())
        <button ng-if="form && form.status == 2" type="button" class="btn btn-info btn-cons"
            ng-click="searchEmployeeModal()" ng-disabled="loading">
            <i ng-if="!loading" class="fa fa-save"></i>
            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
            Chuyển duyệt
        </button>
{{--        <button ng-if="form && form.status == 2" type="button" class="btn btn-success btn-cons"--}}
{{--            ng-click="submitData('accept')" ng-disabled="loading">--}}
{{--            <i ng-if="!loading" class="fa fa-save"></i>--}}
{{--            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>--}}
{{--            Duyệt--}}
{{--        </button>--}}

            <a href="{{route('liquidationContract.approve', $contract->id)}}"><button type="button" class="btn btn-success btn-cons">
                <i  class="fa fa-save"></i>
                Duyệt
            </button></a>

            <button ng-if="form && form.status == 2" type="button" class="btn btn-danger btn-cons"
            ng-click="submitData()" ng-disabled="loading">
            <i ng-if="!loading" class="fa fa-times"></i>
            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        @endIf
        <a href="{{ route('liquidationContractIndex') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.sale.LiquidationContract')
<script>
    var searchEmployeeType = 'Duyệt hợp đồng';
    var searchEmployeeLevel = 2;
    app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
        $scope.form = new LiquidationContract(@json($data), 'show');
        $scope.price_types = price_types;
        $scope.form.scope = $scope;
        $scope.form.updateStock();

        $scope.form.log_approves = @json($data['log_approves']);

        $scope.submitData = function (type) {
            let status = 3;
            if (type == 'accept') {
                status = 1;
            }
            $scope.loading = true;
            $scope.errors = {};

            let dataSubmit = {
                _token: "{{ csrf_token() }}",
                status: status,
                comment: $scope.form.approve_comment
            };

            var url = "{{ route('liquidationContractAccept', $contract->id) }}";
            $.post(url, dataSubmit, function(response) {
                if (response.success) {
                    window.location.href = "{{ route('liquidationContractIndex') }}?type=approved";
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
                url: "{{ route('liquidationContract.preview', $contract->id) }}",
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

        $scope.changeApprover = function (approver) {
            $scope.loading = true;

            var url = "{{ route('liquidationContract.changeApprover', $contract->id) }}";
            $.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                },
                data: approver,
                success: function(response) {
					if (response.success) {
                        window.location.href = "{{ route('liquidationContractIndex') }}?type=waiting";
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
				},
				error: function(e) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading = false;
					$scope.$applyAsync();
				}
            });
        }

        $scope.$on('employeeApprove', function(event, data) {
            $("#changeApproverModal").modal('show');
            $scope.new_approver = {
                id: data.id,
                approver_id: data.id,
                name: data.name,
                roles: data.roles,
                role_id: data.roles[0].id
            };
        });

        $scope.confirmChangeApprover = function() {
            swal({
                title: "Xác nhận!",
                text: `Bạn chắc chắn muốn chuyển hợp đồng này cho ${$scope.new_approver.name} duyệt?`,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $scope.changeApprover($scope.new_approver);
                }
            })
        }

        $scope.getExportSummary = function() {
            sendRequest({
                type: 'GET',
                url: "{{ route('contract.getExportSummary', $data['id']) }}",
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

        @include('partials.modals.js.searchEmployeeJs')
    });
</script>
@endsection
