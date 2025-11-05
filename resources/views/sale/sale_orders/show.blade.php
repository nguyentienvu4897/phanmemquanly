@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection
@section('title')
    Chi tiết đơn hàng bán hàng hóa - vật tư - thiết bị
@endsection

@section('content')
    <div ng-controller="ContractShow">
        <div class="row">
            <div class="col-md-9">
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
                                <div class="form-group custom-group">
                                    <label class="form-label">Báo giá</label>
                                    <input class="form-control" value="<% form.quotation.code %>" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control" value="<% form.customer.code %> - <% form.customer_name %>" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số đơn hàng</label>
                                    <input class="form-control" ng-model="form.code" type="text" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row" ng-cloak>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Địa chỉ</label>
                                    <input class="form-control"
                                           value="<% form.invoice_export_address || form.customer_address %>"
                                           type="text"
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
                                    <label class="form-label">Diễn giải</label>
                                    <input class="form-control" ng-model="form.note" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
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
                                    <label class="form-label">Diễn giải</label>
                                    <input class="form-control" ng-model="form.note" type="text" disabled>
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
                                    <li class="nav-item" ng-if="form.combo_campaigns && form.combo_campaigns.length">
                                        <a class="nav-link" data-toggle="tab" href="#km" role="tab"
                                           aria-expanded="false">
                                            Khuyến mại
                                        </a>
                                    </li>
                                    <li class="nav-item" ng-if="form.all_combos.length">
                                        <a class="nav-link" data-toggle="tab" href="#tong_hop_km" role="tab"
                                           aria-expanded="false">
                                            Tổng hợp hàng khuyến mại
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab"
                                           aria-expanded="true">
                                            Dịch vụ đi kèm
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab"
                                           aria-expanded="true">
                                            Chi phí
                                        </a>
                                    </li>
                                    <li class="nav-item" ng-if="form.status == 1 || form.status == 11 || form.status == 12">
                                        <a class="nav-link" data-toggle="tab" href="#xuat_hang" role="tab"
                                           aria-expanded="false">Xuất hàng</a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0 active" id="tab1ListProduct">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th class="text-center v-align-middle" rowspan="2">STT</th>
                                                <th class="text-center v-align-middle" rowspan="2">Ảnh</th>
                                                <th class="text-center v-align-middle" rowspan="2">Tên
                                                    hàng
                                                </th>
                                                <th class="text-center v-align-middle" rowspan="2">
                                                    Model
                                                </th>
                                                <th class="text-center v-align-middle" rowspan="2"
                                                    style="width: 150px;">Thông số kỹ thuật
                                                </th>
                                                <th class="text-center v-align-middle" rowspan="2">Định mức đàm phán giá
                                                </th>
                                                <th class="text-center v-align-middle" rowspan="2">ĐVT</th>
                                                <th class="text-center v-align-middle" rowspan="2">Số
                                                    lượng
                                                </th>
                                                <th class="text-center v-align-middle" rowspan="2">Đơn giá
                                                </th>
                                                <th class="text-center v-align-middle" rowspan="2">Thành
                                                    tiền
                                                </th>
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
                                                <td><% product.model_name %></td>
                                                <td ng-bind-html="trustAsHtml(product.getAttribute())"></td>
                                                <td><% product.sale_max_percent %>%</td>
                                                <td><% product.unit_name %></td>
                                                <td><% product.quantity %></td>
                                                <td class="text-right no-wrap"><% product.price | number %></td>
                                                <td class="text-right"><% product.total_amount | number %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="tab-pane p-0" id="km">
                                        <div class="table-responsive">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th>STT</th>
                                                    <th style="min-width: 200px">Chương trình</th>
                                                    <th style="min-width: 250px">Hàng hóa</th>
                                                    <th>Đơn vị tính</th>
                                                    <th>SL</th>
                                                    <th style="min-width: 600px">Được khuyến mãi</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat-start="c in form.combo_campaigns">
                                                    <td rowspan="<% c.rowspan %>" class="text-center v-align-middle">
                                                        <% $index + 1 %>
                                                    </td>
                                                    <td rowspan="<% c.rowspan %>" class="v-align-middle">
                                                        <a href="/admin/sale/combo_campaigns/<% c.combo_campaign.id %>/show"
                                                           target="_blank"><% c.combo_campaign.code %></a>
                                                    </td>
                                                    <td colspan="3" class="p-0"></td>
                                                    <td rowspan="<% c.rowspan %>" class="v-align-middle">
                                                        <div class="border mb-2 promo-group p-2"
                                                             ng-repeat="g in c.calculated_combo">
                                                            <b>Được tặng:</b>
                                                            <div ng-repeat="o in g.options">
                                                                <div
                                                                    class="d-flex promo-group-item m-1 align-items-center">
                                                                    <div class="border mb-2 p-2">
                                                                        <div class="d-flex p-2"
                                                                             ng-repeat="p in o.products">
                                                                            <div class="promo-group-item-name ml-2">-
                                                                                <b><% p.code %></b> - <% p.product_name
                                                                                %>
                                                                            </div>
                                                                            <div class="ml-2"><% p.qty %></div>
                                                                            <div class="ml-2"><% p.unit_name %></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div ng-if="!c.calculated_combo || !c.calculated_combo.length">
                                                            Chưa đủ điều kiện nhận khuyến mại
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr ng-repeat="p in c.valid_products">
                                                    <td><% p.product_name %></td>
                                                    <td><% p.contract_product.unit_name %></td>
                                                    <td class="text-center"><% p.qty %></td>
                                                </tr>
                                                <tr ng-repeat-end></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0" id="tong_hop_km">
                                        <div class="table-responsive">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th>STT</th>
                                                    <th style="min-width: 250px">Tên hàng hóa</th>
                                                    <th>Mã hàng hóa</th>
                                                    <th>Đơn vị tính</th>
                                                    <th>SL</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="p in form.all_combos">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td><% p.product_name || p.product.name %></td>
                                                    <td><% p.code || p.product.code %></td>
                                                    <td><% p.unit_name %></td>
                                                    <td class="text-center"><% p.qty | number %></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0" id="dich_vu_sua_chua">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Dịch vụ đi kèm</th>
                                                <th>Báo giá</th>
                                                <th>Tổng</th>
                                                <th>Đơn hàng</th>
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
                                                <td class="text-right"><% cost.value_discount %></td>
                                                <td class="text-right"><% cost.total_price | number %></td>
                                            </tr>
                                            <tr ng-if="!form.revenue_costs.length">
                                                <td colspan="5">Không có dịch vụ đi kèm</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="tab-pane p-0" id="chi_phi">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Chi phí</th>
                                                <th>Báo giá</th>
                                                <th>Tổng</th>
                                                <th>Đơn hàng</th>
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
                                                <td class="text-right"><% cost.value_discount %></td>
                                                <td class="text-right"><% cost.total_price | number %></td>
                                            </tr>
                                            <tr ng-if="!form.costs.length">
                                                <td colspan="5">Không có chi phí</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="tab-pane p-0" id="xuat_hang">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Tên hàng</th>
                                                <th>Mã hàng</th>
                                                <th>Model</th>
                                                <th>ĐVT</th>
                                                <th>Số lượng hợp đồng</th>
                                                <th>Số lượng đã xuất</th>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="product in form.final_products">
                                                <td><% $index + 1 %></td>
                                                <td><% product.product_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.model_name %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.quantity | number %></td>
                                                <td class="text-center"><% product.exported_qty | number %></td>
                                            </tr>
                                            </tbody>
                                        </table>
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
                                <th>Thành tiền</th>
                                <th>Giảm giá</th>
                                <th>Thành tiền sau giảm giá</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center align-middle">Hàng hóa</td>
                                <td class="text-right align-middle"><% (form.total_cost - form.discount) | number:0 %></td>
                                <td class="text-right" style="width: 300px">
                                    <input-group-percent percent="form.sale_invoice_percent"
                                                         value="form.total_cost" disabled="true"
                                                         amount="form.sale_invoice"></input-group-percent>
                                </td>
                                <td class="text-right"><% form.cost_after_sale | number:0 %></td>
                            </tr>
                            <tr>
                                <td class="text-center align-middle">Dịch vụ đi kèm</td>
                                <td class="text-right align-middle"><% form.sum_revenue_cost_before_discount | number:0
                                    %>
                                </td>
                                <td class="text-right">
                                    <% (form.sum_revenue_cost_before_discount - form.sum_revenue_cost_after_discount) | number:0
                                    %>
                                </td>
                                <td class="text-right"><% form.sum_revenue_cost_after_discount | number:0 %></td>
                            </tr>
                            <tr>
                                <td class="text-center align-middle">Chi phí khác</td>
                                <td class="text-right align-middle"><% form.sum_cost_before_discount | number:0 %></td>
                                <td class="text-right">
                                    <% (form.sum_cost_before_discount - form.sum_cost_after_discount) | number:0%>
                                </td>
                                <td class="text-right"><% form.sum_cost_after_discount | number:0 %></td>
                            </tr>
                            <tr>
                                <td class="text-center align-middle">Vận chuyển</td>
                                <td class="text-right align-middle"><% form.delivery_cost | number:0 %></td>
                                <td class="text-right" style="width: 300px">
                                    <input-group-percent percent="form.delivery_cost_discount_percent"
                                                         value="form.delivery_cost" disabled="true"
                                                         amount="form.delivery_cost_discount"></input-group-percent>
                                </td>
                                <td class="text-right"><% form.delivery_cost_after_discount | number:0%></td>
{{--                                <td class="text-right">0</td>--}}
{{--                                <td class="text-right"><% form.delivery_cost | number%></td>--}}
                            </tr>
                            <tr class="text-bold">
                                <td class="text-center align-middle">Tổng cộng</td>
                                <td class="text-right align-middle"><% form.total_amount | number:0 %></td>
                                <td class="text-right"><% form.total_discount_amount | number:0 %></td>
                                <td class="text-right"><% form.cost_before_vat | number:0 %></td>
                            </tr>
                            <tr>
                                <td class="text-center align-middle"></td>
                                <td class="text-right align-middle">
                                </td>
                                <td class="text-center align-middle text-bold">Tổng trước thuế</td>
                                <td class="text-right align-middle text-bold"><% form.cost_before_vat | number:0 %></td>
                            </tr>
                            <tr>
                                <td class="text-center align-middle">Thưởng NVKD</td>
                                <td class="text-right align-middle">
                                    <input-group-percent percent="form.commission_cost_percent"
                                                         value="form.cost_after_commission" disabled="true"
                                                         amount="form.commission_cost"></input-group-percent>
                                </td>
                                <td class="text-center align-middle text-bold">
                                    VAT (<% form.vat_percent | number:0 %>%)
                                </td>
                                <td class="text-right text-bold">
                                    <% form.vat_cost | number:0 %>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center align-middle"></td>
                                <td class="text-right align-middle"></td>
                                <td class="text-center text-bold align-middle">Tổng sau thuế</td>
                                <td class="text-right text-bold align-middle"><% form.payed_cost | number:0 %></td>
                            </tr>
                            </tbody>
                        </table>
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
                                    <input class="form-control uppercase" ng-model="form.account_name" type="text"
                                           disabled>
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

                @if ($object->canApprove())
                    <div class="card">
                        <div class="card-header">
                            <h4>Duyệt đơn hàng</h4>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group custom-group">
                                <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment">
                                    </textarea>
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors.comment">
                                    <strong><% errors.comment[0] %></strong>
                                </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
{{--                    <div class="card" ng-if="form && form.change_approver_note">--}}
{{--                        <div class="card-header">--}}
{{--                            <h4>Ghi chú chuyển duyệt</h4>--}}
{{--                        </div>--}}
{{--                        <div class="card-block">--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-md-12">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <textarea class="text-editor form-control" rows="10"--}}
{{--                                                  ng-model="form.change_approver_note" disabled></textarea>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="card" ng-if="form.approve_comment">--}}
{{--                        <div class="card-header">--}}
{{--                            <h4>Ghi chú duyệt</h4>--}}
{{--                        </div>--}}
{{--                        <div class="card-block">--}}
{{--                            <div class="form-group">--}}
{{--                        <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment" disabled>--}}
{{--                        </textarea>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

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

                @endIf
            </div>

{{--            @if ($object->canApprove())--}}
{{--                <div class="col-md-12">--}}
{{--                    <div class="card">--}}
{{--                        <div class="card-header">--}}
{{--                            <h4>Thông tin hạch toán</h4>--}}
{{--                        </div>--}}
{{--                        <div class="card-block">--}}
{{--                            <div class="row">--}}
{{--                                @include('partials.sale.support_accounting.index', ['object_name' => 'form_approve', 'no_comment' => true])--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            @endIf--}}
        </div>
        <div class="text-right">
            <button class="btn btn-info btn-cons" ng-click="preview()" type="button">
                <i class="fa fa-eye"></i> Xem trước mẫu in
            </button>
            @if ($object->canApprove())
                <button type="button" class="btn btn-info btn-cons" ng-click="printExpect()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-print"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    In dự kiến hạch toán
                </button>
                <button type="button" class="btn btn-info btn-cons"
                        ng-click="searchEmployeeModal()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-save"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Chuyển duyệt
                </button>
{{--                <button type="button" class="btn btn-success btn-cons"--}}
{{--                        ng-if="isBigBoss || !form_approve.department_main_regulation.change_approver || form_approve.status == 1"--}}
{{--                        ng-click="accept()" ng-disabled="loading">--}}
{{--                    <i ng-if="!loading" class="fa fa-save"></i>--}}
{{--                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>--}}
{{--                    Duyệt--}}
{{--                </button>--}}

                <a href="{{route('saleOrder.approve', $object->id)}}"><button type="button" class="btn btn-success btn-cons">
                    <i  class="fa fa-save"></i>
                    Duyệt
                </button></a>

                <button type="button" class="btn btn-danger btn-cons"
                        ng-click="reject()" ng-disabled="loading">
                    <i ng-if="!loading" class="fa fa-times"></i>
                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>

            @endIf
            <a href="{{ route('saleOrder.index') }}" class="btn btn-danger btn-cons btn-prev">
                <i class="fa fa-remove"></i> Đóng
            </a>
        </div>

        <div class="modal fade" id="previewPrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-large">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 class="semi-bold">Xem trước mẫu in đơn hàng</h4>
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
    @include('partials.classes.sale.SaleOrder')
    <script>
        var searchEmployeeType = 'Duyệt hợp đồng';
        var searchEmployeeLevel = 2;
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new SaleOrder(@json($data), 'show');
            $scope.form_approve = new SupportAccounting(@json($dataApprove));
            $scope.price_types = price_types;
            $scope.isBigBoss = @if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc')) true
            @else false @endif;

            $scope.form.log_approves = @json($data['log_approves']);

            $scope.accept = function () {
                $scope.errors = {};

                let data = {
                    comment: $scope.form.approve_comment,
                    ...$scope.form_approve.submit_data
                };

                $scope.errors = $scope.form_approve.validateBeforeSubmit(data, $scope.isBigBoss)
                if (Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

                $scope.loading = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('saleOrder.accept', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data,
                    success: function (response) {
                        if (response.success) {
                            window.location.href = "{{ route('saleOrder.index') }}?type=approved";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function () {
                        $scope.loading = false;
                        $scope.$apply();
                    }
                });
            }

            $scope.reject = function () {
                $scope.loading = true;
                $scope.errors = {};

                let dataSubmit = {
                    comment: $scope.form.approve_comment,
                };

                var url = "{{ route('saleOrder.reject', $object->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: dataSubmit,
                    success: function (response) {
                        if (response.success) {
                            window.location.href = "{{ route('saleOrder.index') }}?type=waiting";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function () {
                        $scope.loading = false;
                        $scope.$apply();
                    }
                });
            }

            $scope.previewData = {};

            $scope.preview = function () {
                $('#previewPrint').modal('show');
                $scope.loadingPreview = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('saleOrder.preview', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.previewData = response.data;
                        }
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function () {
                        $scope.loadingPreview = false;
                        $scope.$applyAsync();
                    }
                });
            };

            $scope.trustAsHtml = function (html) {
                return $sce.trustAsHtml(html);
            }

            $scope.changeApprover = function (approver) {
                let data = {...approver, ...$scope.form_approve.submit_data};
                if (!$scope.form_approve.checkHasRegulation(data)) {
                    return false;
                }
                $scope.errors = {};
                $scope.errors = $scope.form_approve.checkTotal100(data, $scope.errors);
                if (Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

                $scope.loading = true;

                $.ajax({
                    type: 'POST',
                    url: "{{ route('saleOrder.changeApprover', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data,
                    success: function (response) {
                        if (response.success) {
                            window.location.href = "{{ route('saleOrder.index') }}?type=waiting";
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
                        $scope.loading = false;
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
                    text: `Bạn chắc chắn muốn chuyển đơn hàng này cho ${$scope.new_approver.name} duyệt?`,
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

            $scope.printExpect = function () {
                let data = $scope.form_approve.submit_data;
                $scope.loading = true;
                $scope.$applyAsync();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('saleOrder.printExpectAccounting', $data['id']) }}",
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
