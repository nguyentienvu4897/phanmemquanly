@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
    <style>
        #search-product-table tr {
            cursor: pointer;
        }

        #search-product-table_wrapper .row:first-child {
            display: none;
        }
        .col-bold {
            border-bottom: 2px solid #d5a5a5 !important;
        }

        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 6 !important;
        }

        .basic-table .head-col-1 {
                min-width: 50px;
                position: sticky;
                left: 0;
                z-index: 5;
                background-color: #fafafa;
        }

        .basic-table .head-col-2 {
            position: sticky;
            left: 80px;
            z-index: 5;
            background-color: #fafafa;
        }

        .basic-table .head-col-3 {
            position: sticky;
            left: 186px;
            z-index: 5;
            background-color: #fafafa;
        }

        .custom-text-wrap {
        text-wrap: inherit !important;
    }
    </style>
@endsection

@section('title')
    Chi tiết Lập Kế hoạch bán hàng của nhân viên
@endsection

@section('content')
    <div ng-controller="Plan">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Năm</label>
                                    <select class="form-control select2-dynamic" ng-model="form.year"
                                        ng-disabled="isShow === 'edit' || isShow === 'show'">
                                        <option ng-repeat="y in years" ng-value="y" ng-selected="form.year == y">
                                            <% y %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người lập</label>
                                    <input class="form-control select2-dynamic"
                                        ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="created_by"
                                    />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngày lập</label>
                                    <input class="form-control select2-dynamic"
                                        ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="created_time"
                                    />
                                </div>
                            </div>
                            <div  class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Trạng thái</label>
                                    <input class="form-control select2-dynamic" ng-model="form.status_value"
                                        ng-disabled="isShow === 'edit' || isShow === 'show'" ng-value="1"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link <% (form.active_tab ==  0) ? 'active' : '' %>" data-toggle="tab"
                                    href="#employees" ng-click="form.active_tab = 0" role="tab"
                                    aria-expanded="<% (form.active_tab ==  0) ? 'true' : 'false' %>"
                                    ng-class="{'text-danger': tabHasError('employees')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('employees')"
                                        title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo nhân viên <span
                                        class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#market" ng-click="market_tab()" role="tab"
                                    aria-expanded="false" ng-class="{'text-danger': tabHasError('market')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('market')"
                                        title="Vui lòng kiểm tra lại mục này"></i> Chi tiết theo thị trường
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#market_month" ng-click="market_tab_month()"
                                   role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('market_month')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('market_month')" title="Vui lòng kiểm tra lại mục này"></i> Xem chi tiết theo tháng
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content p-2 border">
                            <div class="tab-pane p-0 active" id="employees">
                                <div class="table-responsive basic-table">
                                    <table class="table table-hover table-condensed table-bordered table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2" class="head-col-1 space-normal">Tháng
                                            </th>
                                            <th rowspan="2" class="head-col-2 space-normal">Tỉnh/TP <span class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="td-width-300">Khách hàng <span
                                                    class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="space-normal td-width-200">Người liên hệ</th>
                                            <th rowspan="2" class="space-normal td-width-150">Phân loại khách</th>
                                            <th rowspan="2" class="space-normal td-width-150">DS tiêu chuẩn quyết toán
                                            </th>
                                            <th colspan="2" class="space-normal">Hợp đồng hàng hóa</th>
                                            <th colspan="2" class="space-normal">Hợp đồng dịch vụ</th>
                                            <th colspan="2" class="space-normal">Tổng cộng</th>
                                        </tr>
                                        <tr>
                                            <th class="td-width-100">SL</th>
                                            <th class="td-width-150">DS tiêu chuẩn</th>
                                            <th class="td-width-100">SL</th>
                                            <th class="td-width-150">DS tiêu chuẩn</th>
                                            <th class="td-width-50">SL</th>
                                            <th class="td-width-100">DS tiêu chuẩn</th>
                                        </tr>
                                        <tr>
                                            <th class="head-col-1"></th>
                                            <th class="head-col-2"></th>
                                            <th class="text-left" colspan="3"><% form.fullname %> - <% form.calculateSumTotalCustomers %>
                                                khách - <% form.calculateSumTotalCustomerNews %> khách mới khai thác -
                                                <% form.calculateSumTotalProvices %> thị trường - <% form.calculateSumTotalCustomerCommon %> khách hàng chung</th>
                                            <th class="text-right"><% form.cal_sum_total_settlement_standard_value | my_number %></th>
                                            <th class="text-right"><% form.cal_sum_total_order_quantity | my_number %></th>
                                            <th class="text-right"><% form.cal_sum_total_standard_sale | my_number %></th>
                                            <th class="text-right"><% form.cal_sum_total_service_quantity | my_number %></th>
                                            <th class="text-right"><% form.cal_sum_total_service_standard_sale | my_number %></th>
                                            <th class="text-right"><% form.cal_sum_total_quantity | my_number %></th>
                                            <th class="text-right"><% form.cal_sum_total_standard_value | my_number %></th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat-start="(mk, m) in form.months">
                                                <td class="v-align-middle text-center col-bold head-col-1" rowspan="<% m.rowspan %>">
                                                    Tháng <% m.month %> <div style="color: blue;">(<% m.calculateTotalCustomers %> khách)</div>
                                                </td>
                                                <td colspan="9" class="p-0 border-none"></td>
                                                <td class="text-right col-bold" rowspan="<% m.rowspan %>">
                                                    <% m.cal_total_quantity === 0 ? '-' : (m.cal_total_quantity|my_number)%>
                                                </td>
                                                <td class="text-right col-bold" rowspan="<% m.rowspan %>">
                                                    <% m.cal_total_standard_value === 0 ? '-' : (m.cal_total_standard_value|my_number) %>
                                                </td>
                                            </tr>
                                            <tr ng-repeat-start="(pk, p) in m.provinces">
                                                <td class="v-align-middle head-col-2" rowspan="<% p.rowspan %>" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length) }">
                                                    <% p.province_name %> <div ng-if="p.province_name" style="color: blue;">(<% p.calculateCustomers %> khách)</div>
                                                </td>
                                                <td colspan="8" class="p-0 border-none"></td>
                                            </tr>
                                            <tr ng-repeat="(ck, c) in p.customers">
                                                <td class="v-align-middle custom-text-wrap"  ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                <% (c.customer_code) ? c.customer_code + '-' + c.customer_name : c.customer_name %> <br />
                                                <input ng-if="(c.changeInput && c.is_manufacturer == 1)"
                                                class="border-checkbox"
                                                id="change_input_<%mk%>_<%pk%>_<%ck%>" type="checkbox"
                                                ng-model="c.is_manufacturer" ng-checked="c.is_manufacturer == 1" disabled>
                                                <label ng-if="(c.changeInput && c.is_manufacturer == 1)"
                                                class="border-checkbox-label color-black"
                                                for="change_input_<%mk%>_<%pk%>_<%ck%>">Khách hãng</label>
                                                </td>
                                                <td class="v-align-middle text-center" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                    <% c.customer_contact %>
                                                </td>
                                                <td class="v-align-middle text-left" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }"><% c.customerContact() %></td>
                                                <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                    <% c.settlement_standard_value ? c.settlement_standard_value : '-' %>
                                                </td>
                                                <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                    <% c.order_quantity ? c.order_quantity : '-' %>
                                                </td>
                                                <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                    <% c.standard_sale ? c.standard_sale : '-' %>
                                                </td>
                                                <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                    <% c.service_quantity ? c.service_quantity : '-' %>
                                                </td>
                                                <td class="v-align-middle text-right" ng-class="{ 'col-bold': ((pk + 1) == m.provinces.length && (ck + 1) == p.customers.length) }">
                                                    <% c.service_standard_sale ? c.service_standard_sale : '-' %>
                                                </td>
                                            </tr>
                                            <tr ng-repeat-end></tr>
                                            <tr ng-repeat-end></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['months']">
                                    <strong><% errors['months'][0] %></strong>
                                </span>
                            </div>
                            <div class="tab-pane p-0" id="market">
                                <div ng-if="loading.search">
                                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                                </div>
                                <div ng-if="!(!loading.search && markets && markets.length)">
                                    Chưa có dữ liệu
                                </div>
                                <div class="table-responsive basic-table"
                                    ng-if="!loading.search && markets && markets.length">
                                    <table class="table table-hover table-condensed table-bordered table-head-border"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th class="space-normal"rowspan="3">STT</th>
                                                <th class="space-normal"rowspan="3">Tỉnh/TP</th>
                                                <th class="space-normal"rowspan="3">Chỉ tiêu</th>
                                                <th class="space-normal"rowspan="3">DS tiêu chuẩn quyết toán</th>
                                                <th class="space-normal" colspan="9">Tổng cộng</th>
                                                <th class="space-normal" colspan="6">Khách hãng</th>
                                                <th class="space-normal" colspan="6">Khách khác</th>
                                            </tr>
                                            <tr>
                                                <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                                <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                                <th class="space-normal" colspan="3">Tổng cộng</th>
                                                <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                                <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                                <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                                <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                            </tr>
                                            <tr>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                                <th class="space-normal">SL khách</th>
                                                <th class="space-normal">SL HĐ</th>
                                                <th class="space-normal">DS tiêu chuẩn</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td rowspan="2"></td>
                                                <td class="text-center" rowspan="2"><b>Tổng cộng</b></td>
                                                <td class="text-left"><b>Chỉ tiêu giao</b></td>
                                                <td class="text-right"><b> <b>-</b></b></td>
                                                <td class="text-right">
                                                    <b><% summary.target_product_customer_number === 0 ? '-' : (summary.target_product_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.target_product_quantity_value === 0 ? '-' : (summary.target_product_quantity_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.target_service_customer_number === 0 ? '-' : (summary.target_service_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.target_service_quantity_value === 0 ? '-' : (summary.target_service_quantity_value|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b><% summary.target_total_customer_number === 0 ? '-' : (summary.target_total_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.target_total_quantity_value === 0 ? '-' : (summary.target_total_quantity_value|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b><% summary.manufacturer_target_product_customer_number === 0 ? '-' : (summary.manufacturer_target_product_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.manufacturer_target_product_quantity_value === 0 ? '-' : (summary.manufacturer_target_product_quantity_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.manufacturer_target_service_customer_number === 0 ? '-' : (summary.manufacturer_target_service_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.manufacturer_target_service_quantity_value === 0 ? '-' : (summary.manufacturer_target_service_quantity_value|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b><% summary.diffrent_target_product_customer_number === 0 ? '-' : (summary.diffrent_target_product_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.diffrent_target_product_quantity_value === 0 ? '-' : (summary.diffrent_target_product_quantity_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.diffrent_target_service_customer_number === 0 ? '-' : (summary.diffrent_target_service_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.diffrent_target_service_quantity_value === 0 ? '-' : (summary.diffrent_target_service_quantity_value|my_number) %></b>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="text-left"><b>Tổng KH</b></td>
                                                <td class="text-right"><b> <b><% summary.settlement_standard_value === 0 ? '-' : (summary.settlement_standard_value|my_number) %></b></b></td>
                                                <td class="text-right">
                                                    <b><% summary.product_number_customer === 0 ? '-' : (summary.product_number_customer|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.order_quantity === 0 ? '-' : (summary.order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.standard_sale === 0 ? '-' : (summary.standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.service_number_customer === 0 ? '-' : (summary.service_number_customer|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.service_quantity === 0 ? '-' : (summary.service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.service_standard_sale === 0 ? '-' : (summary.service_standard_sale|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b><% summary.total_number_customer === 0 ? '-' : (summary.total_number_customer|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.total_quantity === 0 ? '-' : (summary.total_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.total_standard_value === 0 ? '-' : (summary.total_standard_value|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b><% summary.manufacturer_number_customer === 0 ? '-' : (summary.manufacturer_number_customer|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.manufacturer_order_quantity === 0 ? '-' : (summary.manufacturer_order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.manufacturer_standard_sale === 0 ? '-' : (summary.manufacturer_standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.manufacturer_service_number_customer === 0 ? '-' : (summary.manufacturer_service_number_customer|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.manufacturer_service_quantity === 0 ? '-' : (summary.manufacturer_service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.manufacturer_service_standard_sale === 0 ? '-' : (summary.manufacturer_service_standard_sale|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b><% summary.diffrent_number_customer === 0 ? '-' : (summary.diffrent_number_customer|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.diffrent_order_quantity === 0 ? '-' : (summary.diffrent_order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.diffrent_standard_sale === 0 ? '-' : (summary.diffrent_standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.diffrent_service_number_customer === 0 ? '-' : (summary.diffrent_service_number_customer|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.diffrent_service_quantity === 0 ? '-' : (summary.diffrent_service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% summary.diffrent_service_standard_sale === 0 ? '-' : (summary.diffrent_service_standard_sale|my_number) %></b>
                                                </td>
                                            </tr>

                                            <tr ng-repeat-start="(k, m) in markets">
                                                <td class="v-align-middle" rowspan="2"><b class=""><% k + 1 %></b></td>
                                                <td class="text-center" rowspan="2"><b><% m.province_name  %></b></td>
                                                <td class="text-left"><b>Chỉ tiêu giao</b></td>
                                                <td class="text-right"> <b>-</b></td>
                                                <td class="text-right">
                                                    <b><% m.totals.target_product_customer_number === 0 ? '-' : (m.totals.target_product_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.target_product_quantity_value === 0 ? '-' : (m.totals.target_product_quantity_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.target_service_customer_number === 0 ? '-' : (m.totals.target_service_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.target_service_quantity_value === 0 ? '-' : (m.totals.target_service_quantity_value|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b><% m.totals.target_total_customer_number === 0 ? '-' : (m.totals.target_total_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.target_total_quantity_value === 0 ? '-' : (m.totals.target_total_quantity_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer.target_total_customer_number === 0 ? '-' : (m.manufacturer.target_total_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer.target_product_quantity_value === 0 ? '-' : (m.manufacturer.target_product_quantity_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer.target_service_customer_number === 0 ? '-' : (m.manufacturer.target_service_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer.target_service_quantity_value === 0 ? '-' : (m.manufacturer.target_service_quantity_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent.target_total_customer_number === 0 ? '-' : (m.diffrent.target_total_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent.target_product_quantity_value === 0 ? '-' : (m.diffrent.target_product_quantity_value|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent.target_service_customer_number === 0 ? '-' : (m.diffrent.target_service_customer_number|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b>-</b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent.target_service_quantity_value === 0 ? '-' : (m.diffrent.target_service_quantity_value|my_number) %></b>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="text-left"><b>Tổng KH</b></td>
                                                <td class="text-right"> <b> <b><% m.totals.settlement_standard_value === 0 ? '-' : (m.totals.settlement_standard_value|my_number) %></b></b></td>
                                                <td class="text-right">
                                                    <b><% m.productNumberCustomer === 0 ? '-' : (m.productNumberCustomer) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.order_quantity === 0 ? '-' : (m.totals.order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.standard_sale === 0 ? '-' : (m.totals.standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.serviceNumberCustomer == 0 ? '-' : (m.serviceNumberCustomer) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.service_quantity === 0 ? '-' : (m.totals.service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.service_standard_sale === 0 ? '-' : (m.totals.service_standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totalNumberCustomer == 0 ? '-' : (m.totalNumberCustomer) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.total_quantity === 0 ? '-' : (m.totals.total_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.totals.total_standard_value === 0 ? '-' : (m.totals.total_standard_value|my_number) %></b>
                                                </td>


                                                <td class="text-right">
                                                    <b><% m.manufacturerNumberCustomer == 0 ? '-' : m.manufacturerNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer.manufacturer_order_quantity === 0 ? '-' : (m.manufacturer.manufacturer_order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer.manufacturer_standard_sale === 0 ? '-' : (m.manufacturer.manufacturer_standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturerServiceNumberCustomer == 0 ? '-' : m.manufacturerServiceNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer.manufacturer_service_quantity === 0 ? '-' : (m.manufacturer.manufacturer_service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.manufacturer.manufacturer_service_standard_sale === 0 ? '-' : (m.manufacturer.manufacturer_service_standard_sale|my_number) %></b>
                                                </td>

                                                <td class="text-right">
                                                    <b><% m.diffrentNumberCustomer == 0 ? '-' : m.diffrentNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent.diffrent_order_quantity === 0 ? '-' : (m.diffrent.diffrent_order_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent.diffrent_standard_sale === 0 ? '-' : (m.diffrent.diffrent_standard_sale|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrentServiceNumberCustomer == 0 ? '-' : m.diffrentServiceNumberCustomer %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent.diffrent_service_quantity === 0 ? '-' : (m.diffrent.diffrent_service_quantity|my_number) %></b>
                                                </td>
                                                <td class="text-right">
                                                    <b><% m.diffrent.diffrent_service_standard_sale === 0 ? '-' : (m.diffrent.diffrent_service_standard_sale|my_number) %></b>
                                                </td>
                                            </tr>


                                            <tr ng-repeat-start="(mk, mt) in m.months">
                                                <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %></td>
                                                <td class="v-align-middle text-center">Tháng <% mt.month %></td>
                                                <td class="v-align-middle text-center">-</td>
                                                <td class="text-right">
                                                    <% mt.settlement_standard_value == 0 ? '-' : (mt.settlement_standard_value|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.productNumberCustomer == 0 ? '-' :  mt.productNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.order_quantity == 0 ? '-' : (mt.order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.standard_sale == 0 ? '-' : (mt.standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.serviceNumberCustomer == 0 ? '-' : mt.serviceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.service_quantity == 0 ? '-' : (mt.service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.service_standard_sale == 0 ? '-' : (mt.service_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.totalNumberCustomer == 0 ? '-' :  mt.totalNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.total_quantity === 0 ? '-' : (mt.total_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.total_standard_value === 0 ? '-' : (mt.total_standard_value|my_number) %>
                                                </td>

                                                <td class="text-right">
                                                    <% mt.manufacturerNumberCustomer == 0 ? '-' : mt.manufacturerNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturer_order_quantity == 0 ? '-' : (mt.manufacturer_order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturer_standard_sale == 0 ? '-' : (mt.manufacturer_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturerServiceNumberCustomer == 0 ? '-' : mt.manufacturerServiceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturer_service_quantity == 0 ? '-' : (mt.manufacturer_service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.manufacturer_service_standard_sale == 0 ? '-' : (mt.manufacturer_service_standard_sale|my_number) %>
                                                </td>

                                                <td class="text-right">
                                                    <% mt.diffrentNumberCustomer == 0 ? '-' : mt.diffrentNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrent_order_quantity == 0 ? '-' : (mt.diffrent_order_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrent_standard_sale == 0 ? '-' : (mt.diffrent_standard_sale|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrentServiceNumberCustomer == 0 ? '-' : mt.diffrentServiceNumberCustomer %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrent_service_quantity == 0 ? '-' : (mt.diffrent_service_quantity|my_number) %>
                                                </td>
                                                <td class="text-right">
                                                    <% mt.diffrent_service_standard_sale == 0 ? '-' : (mt.diffrent_service_standard_sale|my_number) %>
                                                </td>
                                            </tr>
                                            <tr ng-repeat-end></tr>
                                            <tr ng-repeat-end></tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                    <div class="tab-pane p-0" id="market_month">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && markets && markets.length)">
                            Chưa có dữ liệu
                        </div>
                        <div class="table-responsive basic-table"
                            ng-if="!loading.search && markets && markets.length">
                            <table class="table table-hover table-condensed table-bordered table-head-border"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="space-normal"rowspan="3">STT</th>
                                        <th class="space-normal"rowspan="3">Tháng</th>
                                        <th class="space-normal"rowspan="3">DS tiêu chuẩn quyết toán</th>
                                        <th class="space-normal" colspan="9">Tổng cộng</th>
                                        <th class="space-normal" colspan="6">Khách hãng</th>
                                        <th class="space-normal" colspan="6">Khách khác</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                        <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                        <th class="space-normal" colspan="3">Tổng cộng</th>
                                        <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                        <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                        <th class="space-normal" colspan="3">Hợp đồng hàng hóa</th>
                                        <th class="space-normal" colspan="3">Hợp đồng dịch vụ</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                        <th class="space-normal">SL khách</th>
                                        <th class="space-normal">SL HĐ</th>
                                        <th class="space-normal">DS tiêu chuẩn</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right"><b> <b><% summary.settlement_standard_value === 0 ? '-' : (summary.settlement_standard_value|my_number) %></b></b></td>
                                        <td class="text-right">
                                            <b><% summary.product_number_customer === 0 ? '-' : (summary.product_number_customer|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.order_quantity === 0 ? '-' : (summary.order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.standard_sale === 0 ? '-' : (summary.standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.service_number_customer === 0 ? '-' : (summary.service_number_customer|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.service_quantity === 0 ? '-' : (summary.service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.service_standard_sale === 0 ? '-' : (summary.service_standard_sale|my_number) %></b>
                                        </td>

                                        <td class="text-right">
                                            <b><% summary.total_number_customer === 0 ? '-' : (summary.total_number_customer|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.total_quantity === 0 ? '-' : (summary.total_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.total_standard_value === 0 ? '-' : (summary.total_standard_value|my_number) %></b>
                                        </td>

                                        <td class="text-right">
                                            <b><% summary.manufacturer_number_customer === 0 ? '-' : (summary.manufacturer_number_customer|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.manufacturer_order_quantity === 0 ? '-' : (summary.manufacturer_order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.manufacturer_standard_sale === 0 ? '-' : (summary.manufacturer_standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.manufacturer_service_number_customer === 0 ? '-' : (summary.manufacturer_service_number_customer|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.manufacturer_service_quantity === 0 ? '-' : (summary.manufacturer_service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.manufacturer_service_standard_sale === 0 ? '-' : (summary.manufacturer_service_standard_sale|my_number) %></b>
                                        </td>

                                        <td class="text-right">
                                            <b><% summary.diffrent_number_customer === 0 ? '-' : (summary.diffrent_number_customer|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.diffrent_order_quantity === 0 ? '-' : (summary.diffrent_order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.diffrent_standard_sale === 0 ? '-' : (summary.diffrent_standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.diffrent_service_number_customer === 0 ? '-' : (summary.diffrent_service_number_customer|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.diffrent_service_quantity === 0 ? '-' : (summary.diffrent_service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% summary.diffrent_service_standard_sale === 0 ? '-' : (summary.diffrent_service_standard_sale|my_number) %></b>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="(k, m) in markets">
                                        <td class="v-align-middle"><b class=""><% $index + 1 %></b></td>
                                        <td class="text-center"><b>Tháng <% m.month %></b></td>
                                        <td class="text-right">
                                            <b><% m.settlement_standard_value == 0 ? '-' : (m.settlement_standard_value|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.productNumberCustomer == 0 ? '-' :  m.productNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.order_quantity === 0 ? '-' : (m.order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.standard_sale === 0 ? '-' : (m.standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.serviceNumberCustomer == 0 ? '-' : m.serviceNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.service_quantity === 0 ? '-' : (m.service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.service_standard_sale === 0 ? '-' : (m.service_standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b> <% m.totalNumberCustomer == 0 ? '-' :  m.totalNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.total_quantity === 0 ? '-' : (m.total_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.total_standard_value === 0 ? '-' : (m.total_standard_value|my_number) %></b>
                                        </td>


                                        <td class="text-right">
                                            <b> <% m.manufacturerNumberCustomer == 0 ? '-' : m.manufacturerNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer_order_quantity === 0 ? '-' : (m.manufacturer_order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer_standard_sale === 0 ? '-' : (m.manufacturer_standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturerServiceNumberCustomer == 0 ? '-' : m.manufacturerServiceNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer_service_quantity === 0 ? '-' : (m.manufacturer_service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.manufacturer_service_standard_sale === 0 ? '-' : (m.manufacturer_service_standard_sale|my_number) %></b>
                                        </td>

                                        <td class="text-right">
                                            <b><% m.diffrentNumberCustomer == 0 ? '-' : m.diffrentNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent_order_quantity === 0 ? '-' : (m.diffrent_order_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent_standard_sale === 0 ? '-' : (m.diffrent_standard_sale|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrentServiceNumberCustomer == 0 ? '-' : m.diffrentServiceNumberCustomer %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent_service_quantity === 0 ? '-' : (m.diffrent_service_quantity|my_number) %></b>
                                        </td>
                                        <td class="text-right">
                                            <b><% m.diffrent_service_standard_sale === 0 ? '-' : (m.diffrent_service_standard_sale|my_number) %></b>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="(mk, mt) in m.provinces">
                                        <td class="v-align-middle"><% k + 1 %>.<% mk + 1 %></td>
                                        <td class="v-align-middle text-center"><% mt.province_name %></td>
                                        <td class="text-right">
                                            <% mt.settlement_standard_value == 0 ? '-' : (mt.settlement_standard_value|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.productNumberCustomer == 0 ? '-' :  mt.productNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.order_quantity == 0 ? '-' : (mt.order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.standard_sale == 0 ? '-' : (mt.standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.serviceNumberCustomer == 0 ? '-' : mt.serviceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.service_quantity == 0 ? '-' : (mt.service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.service_standard_sale == 0 ? '-' : (mt.service_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.totalNumberCustomer == 0 ? '-' :  mt.totalNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.total_quantity === 0 ? '-' : (mt.total_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.total_standard_value === 0 ? '-' : (mt.total_standard_value|my_number) %>
                                        </td>

                                        <td class="text-right">
                                            <% mt.manufacturerNumberCustomer == 0 ? '-' : mt.manufacturerNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturer_order_quantity == 0 ? '-' : (mt.manufacturer_order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturer_standard_sale == 0 ? '-' : (mt.manufacturer_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturerServiceNumberCustomer == 0 ? '-' : mt.manufacturerServiceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturer_service_quantity == 0 ? '-' : (mt.manufacturer_service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.manufacturer_service_standard_sale == 0 ? '-' : (mt.manufacturer_service_standard_sale|my_number) %>
                                        </td>

                                        <td class="text-right">
                                            <% mt.diffrentNumberCustomer == 0 ? '-' : mt.diffrentNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrent_order_quantity == 0 ? '-' : (mt.diffrent_order_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrent_standard_sale == 0 ? '-' : (mt.diffrent_standard_sale|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrentServiceNumberCustomer == 0 ? '-' : mt.diffrentServiceNumberCustomer %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrent_service_quantity == 0 ? '-' : (mt.diffrent_service_quantity|my_number) %>
                                        </td>
                                        <td class="text-right">
                                            <% mt.diffrent_service_standard_sale == 0 ? '-' : (mt.diffrent_service_standard_sale|my_number) %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                        </div>
                        @if ($objects->canDepartmentApprove())
                            <div class="card">
                                <div class="card-header">
                                    <h4>Ghi chú duyệt</h4>
                                </div>
                                <div class="card-block">
                                    <div class="form-group">
                                        <textarea class="form-control" rows="3" ng-model="form.department_approver_comment"></textarea>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors.department_approver_comment">
                                            <strong><% errors.department_approver_comment[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @elseif ($objects->canCancelApprove())
                            <div class="card">
                                <div class="card-header">
                                    <h4>Ghi chú duyệt</h4>
                                </div>
                                <div class="card-block">
                                    <div class="form-group">
                                        <textarea class="form-control" rows="3" ng-model="form.department_approver_comment"></textarea>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_approver_comment">
                                            <strong><% errors.department_approver_comment[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="card" ng-if="form.department_approver_comment || form.approver_comment">
                                <div class="card-header">
                                    <h4>Ghi chú duyệt</h4>
                                </div>
                                <div class="card-block">
                                    <div class="form-group" ng-if="form.department_approver_comment">
                                        <label>Trưởng phòng</label>
                                        <textarea class="form-control" rows="3" ng-model="form.department_approver_comment" disabled></textarea>
                                    </div>
                                    <div class="form-group" ng-if="form.approver_comment">
                                        <label>BGĐ duyệt</label>
                                        <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
                                    </div>
                                </div>
                            </div>
                        @endIf
                    </div>
                </div>
            </div>
        </div>
        @include('partials.modals.searchCustomer')
        @include('partials.modals.searchEmployee')
        <hr>
        <div ng-if="isShow == 'show'" class="text-right">
            @if ($objects->canDepartmentApprove())
                <button type="button" class="btn btn-success btn-cons" ng-click="submitDepartment(3)"
                    ng-disabled="loading.submit">
                    <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    Duyệt
                </button>
                <button type="button" class="btn btn-danger btn-cons" ng-click="submitDepartment(1)"
                    ng-disabled="loading.submit">
                    <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    Không duyệt
                </button>
                <a href="{{ route('plan_sale_employee.forApprover') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @elseif ($objects->canApprove())
                <a href="{{ route('plan_sale_employee.forApprover') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @else
                @if ($objects->canEdit())
                    <a href="{{ route('plan_sale_employee.edit', $objects->id) }}" class="btn btn-info btn-cons">
                        <i class="fa fa-pencil"></i> Sửa
                    </a>
                @endIf
                <a href="{{ route('plan_sale_employee.index') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @endIf
            @if ($objects->canCancelApprove())
                <button type="button" class="btn btn-danger btn-cons" ng-click="cancelApprove()" ng-disabled="loading.submit">
                    <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    Hủy duyệt
                </button>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
    @include('partials.classes.plan.SaleEmployeePlanCustomer')
    @include('partials.classes.plan.SaleEmployeePlanProvince')
    @include('partials.classes.plan.SaleEmployeePlanMonth')
    @include('partials.classes.plan.SaleEmployeePlan')
    @include('partials.classes.plan.SaleEmployeeMonthPlanMarketTab')
    @include('partials.classes.plan.SaleEmployeePlanMarketTab')
    @include('partials.classes.sale.Customer')
    @include('partials.classes.plan.SaleEmployeeMonthPlanMarketTabMonth')
    @include('partials.classes.plan.SaleEmployeeProvincePlanMarketTabMonth')
    <script>
        app.controller('Plan', function($scope, $http, $location, $sce) {
            $scope.form = new SaleEmployeePlan(@json($objects), {
                mode: 'edit',
                scope: $scope
            });
            $scope.isShow = 'show';
            $scope.years = @json($years);
            $scope.provinces = @json($provinces);
            $scope.created_by = @json($created_by);
            $scope.created_time = @json($created_time);
            $scope.form.active_tab = 0;
            @include('plan.formJs')
            $scope.market_tab = function() {
                $scope.form.active_market_tab = 0;
                $scope.loading.search = true;
                let data = $scope.form.submit_data;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('plan_sale_employee.marketTab') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    success: function(response) {
                        if (response.success) {
                            let dataArray = Object.values(response.data);
                            $scope.markets = dataArray.map(val => new SaleEmployeePlanMarketTab(
                                val));
                            $scope.summary = response.summary;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        $scope.loading.search = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.market_tab_month = function() {
                $scope.form.active_market_tab = 0;
                $scope.loading.search = true;
                let data = $scope.form.submit_data;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('plan_sale_employee.marketTabMonth') }}",
                    dataType: 'json',
                    contentType: 'application/json',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    success: function(response) {
                        if (response.success) {
                            let dataArray = Object.values(response.data);
                            $scope.markets = dataArray.map(val => new SaleEmployeeMonthPlanMarketTabMonth(val));
                            $scope.summary = response.summary;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        $scope.loading.search = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.cancelApprove = function() {
                swal({
                    title: "Hủy kế hoạch bán hàng nhân viên",
                    text: "Bạn có chắc chắn muốn thực hiện?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        $scope.loading.submit = true;
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('plan_sale_employee.cancelApprove', $objects->id) }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },

                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    window.location.href = "{{ route('plan_sale_employee.index') }}";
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

            }
            $scope.submitDepartment = function(status) {
                let data = {
                    department_approver_comment: $scope.form.department_approver_comment,
                    status: status
                };
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('plan_sale_employee.departmentApprove', $objects->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('plan_sale_employee.forApprover') }}";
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
    </script>
@endsection
