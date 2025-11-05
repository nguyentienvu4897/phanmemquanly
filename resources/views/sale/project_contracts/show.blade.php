@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .quotation-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .quotation-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
        .nav-quotation.nav-tabs .nav-link.active {
            background: #fff;
            color: #007bff;
        }
    </style>
@endsection
@section('title')
    Chi tiết hợp đồng {{ $project_contract->contract_type == 2 ? 'hãng' : 'dự án' }}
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
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label class="form-label">Báo giá</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" href="/admin/sale/project_quotations/<% form.project_quotation_id %>/show"><% form.project_quotation_code %></a>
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
                                    <label class="form-label">Số hợp đồng <span
                                            class="text-danger">(*)</span></label>
                                    <input class="form-control" ng-model="form.code" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Diễn giải </label>
                                    <input class="form-control" ng-model="form.note" type="text" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Địa chỉ</label>
                                    <input class="form-control" ng-model="form.customer_address" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Điện thoại</label>
                                    <input class="form-control" value="<% form.customer_mobile %>"
                                           type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.customer_type == 2">
                                <div class="form-group custom-group">
                                    <label class="form-label">Fax</label>
                                    <input class="form-control" value="<% form.customer_fax %>"
                                           type="text" disabled>
                                </div>
                            </div>

                            <div class="col-md-4" ng-if="form.customer_type == 1 || !form.customer_type">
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
                                    <input class="form-control" ng-model="form.identity_card_number" disabled
                                           type="text">
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['identity_card_number']">
                                <strong><% errors['identity_card_number'][0] %></strong>
                            </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngày cấp</label>
                                    <div class="input-group">
                                        <div class="input-group mb-0">
                                            <input class="form-control date-model date" type="text"
                                                   ng-value="form.identity_card_date" disabled>
                                            <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                        </div>
                                    </div>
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
                        <div class="row" ng-if="form.customer_type == 2">
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người đại diện
                                        <span class="text-danger">(*)</span>
                                    </label>
                                    <input class="form-control" ng-value="form.deputy_name" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Chức vụ
                                        <span class="text-danger">(*)</span>
                                    </label>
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
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin hàng hóa</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12 p-b-15">
                                <ul class="nav nav-tabs  tabs nav-quotation nav-quotation-detail" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                                           role="tab" aria-expanded="true">Hàng hóa</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tabVAT"
                                           role="tab" aria-expanded="false">
                                            Tổng hợp theo VAT
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#dich_vu_di_kem" role="tab" aria-expanded="true">Dịch vụ đi kèm</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true">Chi phí khác</a>
                                    </li>

                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan"
                                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tab1ThanhToan')}">
                                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('tab1ThanhToan')" title="Vui lòng kiểm tra lại mục này"></i> Điều khoản thanh toán <span class="text-danger">(*)</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#template" ng-if="form.project_quotation_id"
                                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#xuat_hang" role="tab"
                                           aria-expanded="false" ng-click="form.active_tab = 1">Xuất hàng</a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" id="tab1ListProduct" ng-class="{'active': form.active_tab == 0}">
                                        <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                            <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                                <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                                                   ng-class="{'active': form.active_product == $index}" >
                                                    <% tab.name %>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="tab-content tab-custom">
                                            <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="tab_product<% $index %>"
                                                 ng-class="{'active': form.active_product == $index}">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered no-more-tables table-head-border">
                                                        <thead>
                                                        <tr>
                                                            <th style="width: 60px">STT</th>
                                                            <th style="min-width: 350px">Tên hàng</th>
                                                            <th>ĐVT</th>
                                                            <th>Số lượng</th>
                                                            <th>Đơn giá</th>
                                                            <th>Thành tiền</th>
                                                            <th>Doanh số vượt trội</th>
                                                            <th>Đơn giá bán</th>
                                                            <th>Thành tiền bán</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0}">
                                                            <td class="text-center"><% $index + 1 %></td>
                                                            <td style="width: 350px">
                                                                <% product.product_name %>
                                                            </td>
                                                            <td><% product.unit_name %></td>
                                                            <td class="text-center"><% product.qty %></td>
                                                            <td class="text-right"><% product.price %></td>
                                                            <td class="text-right"><% product.total_cost %></td>
                                                            <td class="text-right"><% product.extra_cost %></td>
                                                            <td class="text-right"><% product.price_with_extra %></td>
                                                            <td class="text-right"><% product.cost_after_extra %></td>
                                                        </tr>
                                                        <tr ng-if="tab.products.length">
                                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                                            <td class="text-right"><b><% tab.total_cost | my_number %></b></td>
                                                            <td class="text-right"><b><% tab.total_extra_cost | my_number %></b></td>
                                                            <td class="text-right"></td>
                                                            <td class="text-right"><b><% tab.total_cost_after_extra | my_number %></b></td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane p-0" id="dich_vu_di_kem">
                                        <div class="table-responsive">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th rowspan="2">STT</th>
                                                    <th rowspan="2">Chi phí</th>
                                                    <th rowspan="2">Đơn giá</th>
                                                    <th rowspan="2">Doanh số vượt trội</th>
                                                    <th rowspan="2">TT sau điều chỉnh</th>
                                                    <th rowspan="2">Giảm giá</th>
                                                    <th rowspan="2">Giá trị trước VAT <br>(thành tiền sau giảm)</th>
                                                    <th colspan="2">VAT</th>
                                                    <th rowspan="2">Giá trị sau VAT</th>
                                                    <th rowspan="2">Ghi chú</th>
                                                </tr>
                                                <tr>
                                                    <th>%</th>
                                                    <th>Giá trị</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="cost in form.revenue_costs">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td><% cost.name %></td>
                                                    <td  class="text-right"> <% cost.price | number %></td>
                                                    <td  class="text-right"><% cost.value_extra | number %></td>
                                                    <td class="text-right"><% cost.value_after_extra | number %></td>
                                                    <td  class="text-right"><% cost.value_discount | number %></td>
                                                    <td class="text-right"><% cost.value_before_vat | number %></td>
                                                    <td  class="text-right"><% cost.vat_percent | my_number %></td>
                                                    <td class="text-right"><% cost.vat_cost | number %></td>
                                                    <td class="text-right">  <% cost.value_after_vat | number %></td>
                                                    <td class="text-right"> <% cost.note %></td>
                                                </tr>
                                                <tr ng-if="!form.costs.length">
                                                    <td colspan="11">Không có chi phí</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                                    </div>

                                    <div class="tab-pane p-0" id="chi_phi">
                                        <div class="table-responsive">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th rowspan="2">STT</th>
                                                    <th rowspan="2">Chi phí</th>
                                                    <th rowspan="2">Đơn giá</th>
                                                    <th rowspan="2">Doanh số vượt trội</th>
                                                    <th rowspan="2">TT sau điều chỉnh</th>
                                                    <th rowspan="2">Giảm giá</th>
                                                    <th rowspan="2">Giá trị trước VAT <br>(thành tiền sau giảm)</th>
                                                    <th colspan="2">VAT</th>
                                                    <th rowspan="2">Giá trị sau VAT</th>
                                                    <th rowspan="2">Ghi chú</th>
                                                </tr>
                                                <tr>
                                                    <th>%</th>
                                                    <th>Giá trị</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="cost in form.costs">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td><% cost.name %></td>
                                                    <td  class="text-right"> <% cost.price | number %></td>
                                                    <td  class="text-right"><% cost.value_extra | number %></td>
                                                    <td class="text-right"><% cost.value_after_extra | number %></td>
                                                    <td  class="text-right"><% cost.value_discount | number %></td>
                                                    <td class="text-right"><% cost.value_before_vat | number %></td>
                                                    <td  class="text-right"><% cost.vat_percent | my_number %></td>
                                                    <td class="text-right"><% cost.vat_cost | number %></td>
                                                    <td class="text-right">  <% cost.value_after_vat | number %></td>
                                                    <td class="text-right"> <% cost.note %></td>
                                                </tr>

                                                <tr ng-if="!form.costs.length">
                                                    <td colspan="11">Không có chi phí</td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                                    </div>

                                    <div class="tab-pane p-0" id="tab1ThanhToan">
                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th class="text-center v-align-middle">STT</th>
                                                <th class="text-center v-align-middle">
                                                    % thanh toán
                                                </th>
                                                <th class="text-center v-align-middle">
                                                    Số tiền thanh toán
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat-start="item in form.payments">
                                                <td class="v-align-middle text-center" rowspan="2"><% $index + 1 %></td>
                                                <td class="v-align-middle">
                                                    <input class="form-control is-number" disabled
                                                           ng-model="item.percent" type="text" ng-blur="form.checkPayment()">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                          ng-if="errors && errors['contract_process_payments.' + $index + '.percent']">
                                                <strong><% errors['contract_process_payments.' + $index + '.percent'][0] %></strong>
                                            </span>
                                                </td>
                                                <td class="v-align-middle">
                                                    <input class="form-control is-number" disabled
                                                           ng-model="item.amount" type="text" ng-blur="form.checkPayment()">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                          ng-if="errors && errors['contract_process_payments.' + $index + '.amount']">
                                                <strong><% errors['contract_process_payments.' + $index + '.amount'][0] %></strong>
                                            </span>
                                                </td>
                                            </tr>
                                            <tr ng-repeat-end>
                                                <td colspan="2">
                                                    <input type="text" class="form-control" disabled ng-model="item.addition_content" placeholder="Nội dung bổ sung...">
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="tab-pane p-0" id="template">
                                        <div class="form-group">
                                            <label class="form-label">Loại hợp đồng
                                                <span class="text-danger">(*)</span>
                                            </label>
                                            <select class="form-control select2" disabled
                                                    ng-model="form.contract_type">
                                                <option value="" ng-selected="!form.contract_type">Loại hợp đồng</option>
                                                <option ng-repeat="type in form.contract_types"
                                                        ng-value="type.id"
                                                        ng-selected="form.contract_type == type.id">
                                                    <% type.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['contract_type']">
                                        <strong><% errors['contract_type'][0] %></strong>
                                    </span>
                                        </div>
                                        <div class="form-group" ng-if="form.contract_type">
                                            <label class="form-label">Mẫu in
                                                <span class="text-danger">(*)</span>
                                            </label>
                                            <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['template']">
                                        <strong><% errors['template'][0] %></strong>
                                    </span>
                                        </div>
                                    </div>

                                    <div class="tab-pane p-0" id="tabVAT">
                                        <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                            <li class="nav-item" ng-repeat="group in form.groups track by $index">
                                                <a class="nav-link" data-toggle="tab" href="#group<% $index %>" role="tab" aria-expanded="true"
                                                   ng-class="{'active': form.active_group == $index}" >
                                                    <% group.name %>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="tab-content tab-custom">
                                            <div class="tab-pane p-0" ng-repeat="group in form.groups track by $index" id="group<% $index %>"
                                                 ng-class="{'active': form.active_group == $index}">
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered no-more-tables table-head-border">
                                                                <thead>
                                                                <tr>
                                                                    <th style="width: 60px">STT</th>
                                                                    <th style="min-width: 350px">Tên hàng</th>
                                                                    <th>Mã hàng</th>
                                                                    <th>ĐVT</th>
                                                                    <th>Số lượng</th>
                                                                    <th>Đơn giá</th>
                                                                    <th>Thành tiền</th>
                                                                    <th>Doanh số vượt trội</th>
                                                                    <th>Đơn giá bán</th>
                                                                    <th>Thành tiền bán</th>
                                                                </tr>
                                                                </thead>
                                                                <tbody>
                                                                <tr ng-repeat="product in group.products">
                                                                    <td class="text-center"><% $index + 1 %></td>
                                                                    <td style="width: 350px">
                                                                        <% product.product_name %>
                                                                    </td>
                                                                    <td><% product.code %></td>
                                                                    <td><% product.unit_name %></td>
                                                                    <td class="text-center"><% product.qty %></td>
                                                                    <td class="text-right"><% product.price %></td>
                                                                    <td class="text-right"><% product.total_cost %></td>
                                                                    <td class="text-right"><% product.extra_cost %></td>
                                                                    <td class="text-right"><% product.price_with_extra %></td>
                                                                    <td class="text-right"><% product.cost_after_extra %></td>
                                                                </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                                <div class="row">
                                                    <div class="offset-md-6 col-md-3 text-right">
                                                        Thành tiền
                                                    </div>
                                                    <div class="col-md-3 p-b-10">
                                                        <input class="form-control text-right" value="<% group.total_cost | my_number %>" type="text" disabled>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="offset-md-6 col-md-3 text-right">
                                                        Doanh số vượt trội
                                                    </div>
                                                    <div class="col-md-3 p-b-10">
                                                        <input class="form-control text-right" value="<% group.total_extra_cost | my_number %>" type="text" disabled>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="offset-md-6 col-md-3 text-right">
                                                        Thành tiền sau điều chỉnh
                                                    </div>
                                                    <div class="col-md-3 p-b-10">
                                                        <input class="form-control text-right" value="<% group.cost_after_extra | my_number %>" type="text" disabled>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="offset-md-6 col-md-3 text-right">
                                                        Giảm giá đơn hàng
                                                    </div>
                                                    <div class="col-md-3 p-b-10">
                                                        <input class="form-control text-right" value="<% group.sale_invoice | my_number %>" type="text" disabled>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="offset-md-6 col-md-3 text-right">
                                                        Thành tiền sau giảm giá
                                                    </div>
                                                    <div class="col-md-3 p-b-10">
                                                        <input class="form-control text-right" value="<% group.cost_after_sale | my_number %>" type="text" disabled>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="offset-md-6 col-md-3 text-right">
                                                        VAT
                                                    </div>
                                                    <div class="col-md-3 p-b-10">
                                                        <div class="input-group mb-0">
                                                            <input class="form-control text-right" type="text" value="<% group.vat_percent | my_number %>" disabled>
                                                            <span class="input-group-addon">
                                                        %
                                                    </span>
                                                            <input class="form-control text-right" type="text" value="<% group.vat_cost | my_number %>"disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="offset-md-6 col-md-3 text-right">
                                                        Thành tiền sau VAT
                                                    </div>
                                                    <div class="col-md-3 p-b-10">
                                                        <input class="form-control text-right" value="<% group.cost_after_vat | my_number %>" type="text" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane p-0" id="xuat_hang" ng-class="{'active': form.active_tab == 1}">
                                        <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                            <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                                <a class="nav-link" data-toggle="tab" href="#active_product_export<% $index %>" role="tab" aria-expanded="true"
                                                   ng-class="{'active': form.active_product_export == $index}" >
                                                    <% tab.name %>
                                                </a>
                                            </li>
                                        </ul>
                                        <div class="tab-content tab-custom">
                                            <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="active_product_export<% $index %>"
                                                 ng-class="{'active': form.active_product_export == $index}">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered no-more-tables table-head-border">
                                                        <thead>
                                                        <tr>
                                                            <th rowspan="2">STT</th>
                                                            <th rowspan="2">Tên hàng</th>
                                                            <th rowspan="2">Mã hàng</th>
                                                            <th rowspan="2">Model</th>
                                                            <th rowspan="2">ĐVT</th>
                                                            <th colspan="2">
                                                                Hợp đồng
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th>Đã lập</th>
                                                            <th>Đã xuất</th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0}">
                                                            <td><% $index + 1 %></td>
                                                            <td><% product.product_name %></td>
                                                            <td><% product.code %></td>
                                                            <td><% product.model_name %></td>
                                                            <td><% product.unit_name %></td>
                                                            <td><% product.qty %></td>
                                                            <td><% product.exported_qty || '-' %></td>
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
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin thanh toán</h4>
                    </div>
                    <div class="card-block" ng-cloak>
                        @include('sale.project_quotations.payment-info', ['object_name' => 'form.project_quotation'])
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
                                    <input class="form-control" ng-model="form.account_number" disabled
                                           type="text">
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Tên tài khoản</label>
                                    <input class="form-control uppercase" ng-model="form.account_name" disabled
                                           type="text">
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngân hàng</label>
                                    <input class="form-control" ng-model="form.bank_name" disabled
                                           type="text">
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Tỉnh/TP</label>
                                    <input class="form-control" ng-value="form.bank_province.name" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Chi nhánh</label>
                                    <input class="form-control" ng-model="form.bank_branch" disabled
                                           type="text">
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
                                    <input class="form-control" ng-model="form.customer_contact_name" disabled
                                           type="text">
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Địa chỉ liên hệ</label>
                                    <input class="form-control" ng-model="form.contact_address" disabled
                                           type="text">
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Điện thoại </label>
                                    <input class="form-control" ng-model="form.customer_contact_phone" disabled
                                           type="text">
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
                        <div class="form-group">
                            <label class="form-label">Tài khoản <span class="text-danger">(*)</span></label>
                            <div><% form.company_account_number %> - <% form.company_account.currency.name %> tại <% form.company_bank_name %> chi nhánh <% form.company_bank_branch %> - <% form.company_account_name %></div>
                        </div>
                    </div>
                </div>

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
            <div class="col-md-9">
                <div class="card" ng-if="form && form.approver_id == {{ Auth::user()->id }}">
                    <div class="card-header">
                        <h4>Duyệt hợp đồng</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">File đính kèm</label>
                                    @include('partials.upload_files.v2.show', ['object_name' => 'form', 'field_name' => 'valid_attachments'])
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Ghi chú duyệt</label>
                                    <textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment"
                                          ng-disabled="form.status != 7">
                                    </textarea>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                                        <strong><% errors.comment[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-right">
            @if ($project_contract->canApprove())
            <a href="{{route('projectContracts.validApprove', $project_contract->id)}}" class="btn btn-success btn-cons">
                <i class="fa fa-save"></i> Duyệt hiệu lực
            </a>
            <button type="button" class="btn btn-danger btn-cons"
                    ng-click="submitData()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @endIf
            <a href="{{ route('projectContracts.index') }}" class="btn btn-default btn-cons">
                <i class="fa fa-remove"></i> Đóng
            </a>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.ProjectContract')
    <script>
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new ProjectContract(@json($data), 'show', $scope);
            $scope.form.project_quotation_id = {{ $project_quotation->id }};
            $scope.form.project_quotation_code = '{{ $project_quotation->code }}';

            $scope.loading = {};

            $scope.form.log_approves = @json($data['log_approves']);

            $scope.submitData = function (type) {
                let status = 4;
                if (type === 'accept') {
                    status = 6;
                }
                $scope.loading.submit = true;
                $scope.errors = {};

                let dataSubmit = {
                    _token: "{{ csrf_token() }}",
                    status: status,
                    comment: $scope.form.approve_comment
                };

                var url = "{{ route('projectContracts.approve', $project_contract->id) }}";
                $.post(url, dataSubmit, function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('projectContracts.index') }}?type=approved&contract_type={{$project_contract->contract_type}}";
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading.submit = false;
                    $scope.$apply();
                })
            }
        });
        $(document).on('click', '.nav-quotation-detail .nav-link', function () {
            let href = $(this).attr('href');
            if ($(`${href} .nav-item`).length) {
                $(`${href} .nav-link:first`).addClass('active')
                $(`${href} .tab-pane:first`).addClass('active')
            }
        })
    </script>
@endsection
