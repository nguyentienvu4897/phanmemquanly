@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection
@section('title')
    Chi tiết hợp đồng nguyên tắc hàng hóa - vật tư - thiết bị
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
                                    <input class="form-control" value="<% form.customer.code  + ' - ' + form.customer.fullname %>"  type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số hợp đồng</label>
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
                                           aria-expanded="true">Hàng hóa trên báo giá</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#dieu_chinh"
                                           role="tab" aria-expanded="false">
                                            Doanh số vượt trội
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#thanh_toan"
                                           role="tab" aria-expanded="false">
                                            Thanh toán
                                        </a>
                                    </li>
                                    <li class="nav-item" ng-if="form.status == 1">
                                        <a class="nav-link" data-toggle="tab" href="#xuat_hang" role="tab"
                                           aria-expanded="false">Xuất hàng</a>
                                    </li>
                                    <li class="nav-item" ng-if="form.status == 1">
                                        <a class="nav-link" data-toggle="tab" href="#phu_luc" role="tab"
                                           aria-expanded="false">Phụ lục</a>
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
                                                <td class="text-right"><% product.quotation_total_amount | number%>
                                                </td>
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
                                        <div class="row" ng-if="form.products.length">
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
                                                <div class="form-group">
                                                    <label class="form-label">Hạn mức tín dụng</label>
                                                    <input class="form-control" type="text" ng-value="form.credit_limit"
                                                           disabled>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">Thời gian thanh toán</label>
                                                    <select class="form-control select2" ng-model="form.payment_method"
                                                            disabled>
                                                        <option value="">Chọn thời gian thanh toán</option>
                                                        <option ng-repeat="p in form.payment_methods" ng-value="p.id"
                                                                ng-selected="p.id == form.payment_method">
                                                            <% p.name %>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4" ng-if="form.pay_next_time">
                                                <div class="form-group">
                                                    <label class="form-label">Được phép thanh toán chậm</label>
                                                    <select class="form-control select2"
                                                            ng-model="form.payment_slow_limit" disabled>
                                                        <option value="">Chọn số lần</option>
                                                        <option value="0" ng-selected="form.payment_slow_limit == 0">
                                                            Không cho phép
                                                        </option>
                                                        <option ng-repeat="i in [1, 2, 3, 4, 5]" value="<% i %>"
                                                                ng-selected="i == form.payment_slow_limit">
                                                            <% i %> lần
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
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
                                                <td class="text-center"><% product.exported_qty | number %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="tab-pane p-0" id="phu_luc">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Số phụ lục</th>
                                                <th>Người lập</th>
                                                <th>Ngày lập</th>
                                                <th>Người duyệt</th>
                                                <th>Ngày duyệt</th>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="annex in form.annexes">
                                                <td><% $index + 1 %></td>
                                                <td>
                                                    <a href="/admin/sale/rule_contract_annexes/<% annex.id %>/show"
                                                       target="_blank"><% annex.code %></a>
                                                </td>
                                                <td><% annex.employee_create.info.fullname %></td>
                                                <td><% annex.created_at | toDate | date:'dd/MM/yyyy' %></td>
                                                <td><% annex.approver.info.fullname %></td>
                                                <td><% annex.approved_date | toDate | date:'dd/MM/yyyy' %></td>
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
                        <div class="row">
                            <div class="col-md-6 p-b-5">
                            </div>

                            <div class="col-md-3 text-right">
                                Tổng thành tiền
                            </div>
                            <div class="col-md-3 p-b-5">
                                <input class="form-control text-right"
                                       ng-value="(form.total_cost - form.discount) | number "
                                       type="text" disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 p-b-5">
                            </div>

                            <div class="col-md-3 text-right">
                                Chi phí vận chuyển
                            </div>
                            <div class="col-md-3 p-b-5">
                                <input class="form-control text-right" ng-value="form.delivery_cost | number"
                                       type="text" disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 p-b-5">
                            </div>
                            <div class="col-md-3 text-right">
                                Tổng trước thuế
                            </div>
                            <div class="col-md-3 p-b-5">
                                <input class="form-control text-right"
                                       ng-value="form.cost_before_vat | number " type="text" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 p-b-5">
                            </div>

                            <div class="col-md-3 text-right">
                                VAT
                            </div>
                            <div class="col-md-3 p-b-5">
                                <div class="input-group mb-0">
                                    <input class="form-control text-right" type="text"
                                           ng-value="form.vat_percent" disabled>
                                    <span class="input-group-addon">
                                    %
                                </span>
                                    <input class="form-control text-right" type="text"
                                           ng-value="form.vat_cost | number" disabled>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6">
                            </div>

                            <div class="col-md-3 text-right">
                                Tổng thanh toán
                            </div>
                            <div class="col-md-3 p-b-5">
                                <input class="form-control text-right" ng-value="form.payed_cost | number"
                                       type="text" disabled>
                            </div>
                        </div>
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
                            <div><% form.company_account_number %> tại <% form.company_bank_name %> chi nhánh
                                <% form.company_bank_branch %>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($object->canApprove())
                    <div class="card">
                        <div class="card-header">
                            <h4>Duyệt hợp đồng</h4>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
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
                @endIf

{{--                <div class="card" ng-if="form && form.approve_comment">--}}
{{--                    <div class="card-header">--}}
{{--                        <h4>Ghi chú duyệt</h4>--}}
{{--                    </div>--}}
{{--                    <div class="card-block">--}}
{{--                        <div class="form-group">--}}
{{--                        <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment" disabled>--}}
{{--                        </textarea>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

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

            @if ($object->canApprove())
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Thông tin hạch toán</h4>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                @include('partials.sale.support_accounting.index', ['object_name' => 'form_approve'])
                            </div>
                        </div>
                    </div>
                </div>
            @endIf
        </div>
        <div class="text-right">
            <button class="btn btn-info btn-cons" ng-click="preview()" type="button">
                <i class="fa fa-eye"></i> Xem trước mẫu in
            </button>
            @if ($object->canApprove())
{{--            <button type="button" class="btn btn-success btn-cons"--}}
{{--                    ng-click="submitData(1)" ng-disabled="loading.submit">--}}
{{--                <i ng-if="!loading.submit" class="fa fa-save"></i>--}}
{{--                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>--}}
{{--                Duyệt--}}
{{--            </button>--}}

                <a href="{{route('ruleContract.approver', $object->id)}}"><button type="button" class="btn btn-success btn-cons">
                    <i  class="fa fa-save"></i>
                    Duyệt
                </button></a>

            <button type="button" class="btn btn-info btn-cons"
                    ng-click="searchEmployeeModal()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Chuyển duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons"
                    ng-click="submitData(3)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-times"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @endIf
            <a href="{{ route('ruleContract.index') }}" class="btn btn-danger btn-cons">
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
    @include('partials.classes.sale.RuleContract')
    @include('partials.classes.sale.SupportAccounting')
    <script>
        var searchEmployeeType = 'Duyệt hợp đồng';
        var searchEmployeeLevel = 2;

        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new RuleContract(@json($data), 'show');
            $scope.form_approve = new SupportAccounting(@json($dataApprove));
            $scope.price_types = price_types;
            $scope.isBigBoss = @if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc')) true @else false @endif;
            $scope.loading = {};

            $scope.form.log_approves = @json($data['log_approves']);

            $scope.submitData = function (status = 3) {
                let dataSubmit = {
                    status: status,
                    comment: $scope.form.approve_comment
                };

                if (dataSubmit.status !== 3) {
                    dataSubmit = {...dataSubmit, ...$scope.form_approve.submit_data}
                    $scope.errors = $scope.form_approve.validateBeforeSubmit(dataSubmit, $scope.isBigBoss)
                    if ($scope.errors === false || Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;
                }

                $scope.loading.submit = true;
                $scope.errors = {};

                const url = "{{ route('ruleContract.approve', $object->id) }}";
                $.ajax({
                    type: 'POST',
                    url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: dataSubmit,
                    success: function (response) {
                        if (response.success) {
                            window.location.href = "{{ route('ruleContract.index') }}?type=approved";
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
                        $scope.loading.submit = false;
                        $scope.$apply();
                    }
                });
            }

            $scope.previewData = {};

            $scope.preview = function () {
                $('#previewPrint').modal('show');
                $scope.loadingPreview = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('ruleContract.preview', $object->id) }}",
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

            @include('partials.modals.js.searchEmployeeJs')

            $scope.changeApprover = function (approver) {
                let data = {...$scope.form_approve.submit_data, ...approver};
                if (!$scope.form_approve.checkHasRegulation(data)) {
                    return false;
                }
                $scope.errors = {};
                $scope.errors = $scope.form_approve.checkTotal100(data, $scope.errors);
                if (Object.keys($scope.errors).length !== 0 || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) return false;

                $scope.loading.submit = true;
                var url = "{{ route('ruleContract.changeApprover', $object->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                            'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            window.location.href = "{{ route('ruleContract.index') }}?type=waiting";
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
                    text: `Bạn chắc chắn muốn chuyển hợp đồng này cho ${$scope.new_approver.name} duyệt?`,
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
