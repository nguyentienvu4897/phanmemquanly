@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .text-primary a {
            color: #1abc9c !important;
        }
    </style>
@endsection

@section('title')
XEM ĐƠN HÀNG VẬN CHUYỂN QUỐC TẾ
@endsection

@section('content')
    <div ng-controller="Order">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-block">
                        <div class="tab-content tab-custom">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Tổng hợp giá vận chuyển</label>
                                        <div id="search-product" class="input-group margin-bottom-10">
                                            <span ng-if="!(isShow || isEdit)" class="input-group-addon text-dark"
                                                ng-click="chooseShippingQuotationModal.open()">
                                                <i class="fa fa-search"></i>
                                            </span>
                                            <input type="text" class="form-control" placeholder="Báo giá vận chuyển"
                                                value="<% form.code %>" disabled>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.code[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label >Nhà cung cấp vận chuyển</label>
                                        <select disabled class="form-control select2-dynamic" ng-model="form.supplier_id">
                                            <option value="">Chọn nhà cung cấp</option>
                                            <option ng-repeat="s in form.supliers" ng-value="s.id"
                                                ng-selected="s.id == form.supplier_id">
                                                <% s.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.supplier_id[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Đơn vị tiền</label>
                                        <select disabled class="form-control select2-dynamic" ng-model="form.currency_id">
                                            <option value="">Chọn đơn vị tiền</option>
                                            <option ng-repeat="c in currencies" ng-value="c" ng-selected="form.currency_id == c">
                                                <% c %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['currency_id']">
                                            <strong><% errors['currency_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Hợp đồng nhập khẩu</label>
                                        <div class="input-group mb-0">
                                            <input disabled type="text" class="form-control" placeholder="Số hợp đồng..."
                                                ng-model="form.buy_contract2_code" disabled>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.buy_contract2_id[0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Invoice</label>
                                        <div class="input-group mb-0">
                                            <input disabled type="text" class="form-control" placeholder="Invoice..."
                                                ng-model="form.invoice2_code" disabled>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['invoice2_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Cảng xuất</label>
                                        <select disabled class="form-control select2-dynamic" ng-model="form.start_port_id">
                                            <option ng-repeat="sp in form.start_ports" ng-value="sp.id"
                                                ng-selected="form.start_port_id == sp.id">
                                                <% sp.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['start_port_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Cảng nhập</label>
                                        <select disabled class="form-control select2-dynamic" ng-model="form.end_port_id">
                                            <option ng-repeat="s in ports" value="<% s.id %>"
                                                ng-selected="s.id == form.end_port_id">
                                                <% s.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['end_port_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Thời gian giao</label>
                                        <div class="input-group mb-0">
                                            <input disabled type="text" class="form-control" placeholder="Thời gian giao..."
                                                ng-model="form.delivery_time">
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.delivery_time[0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Điều khoản giao hàng</label>
                                        <select disabled class="form-control select2-dynamic" ng-model="form.delivery_condition_id">
                                            <option value="">Điều kiện giao hàng</option>
                                            <option ng-repeat="s in form.delivery_conditions" value="<% s.id %>"
                                                ng-selected="s.id == form.delivery_condition_id">
                                                <% s.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['delivery_conditions'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Địa chỉ lấy hàng</label>
                                        <select disabled class="form-control select2-dynamic" ng-model="form.address">
                                            <option value="">Địa chỉ</option>
                                            <option ng-repeat="s in form.addresses" value="<% s.address %>"
                                                ng-selected="s.address == form.address">
                                                <% s.address %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['address'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Phương thức giao</label>
                                        <select disabled class="form-control select2-dynamic" ng-model="form.method">
                                            <option ng-repeat="m in shipping_methods" ng-value="m.id"
                                                ng-selected="form.method == m.id">
                                                <% m.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['order_shipping_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Hạn báo giá</label>
                                        <div class="form-group">
                                            <input disabled class="form-control date" ng-model="form.date_deadline"
                                                placeholder="Chọn ngày...">
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.date_deadline[0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header align-items-center">
                        <div class="row" style="align-items: center">
                            <div class="col-md-3">
                                <h4>Chi tiết</h4>
                            </div>
                        </div>
                    </div>
                    <div ng-if="loading.search">
                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                    </div>
                    <div ng-if="!(form.tabs && form.tabs.length)">
                        Chưa có dữ liệu
                    </div>
                    <div class="card-block">
                    <div class="col-md-12 p-b-15 basic-table table-responsive">
                            <div ng-repeat="(indexT, tab) in form.tabs track by $index" class="table-responsive group-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Quy cách vận chuyển <span class="text-danger">(*)</span></th>
                                            <th style="width: 100px">Số lượng <span class="text-danger">(*)</span></th>
                                            <th style="width: 70px">Đơn vị</th>
                                            <th style="width: 200px">Đơn giá</th>
                                            <th>Thành tiền (Chưa VAT)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td></td>
                                            <td><b>Tổng cộng</b></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="v-align-middle text-right">
                                                <b><% tab.total_sum_fee | my_number %></b>
                                            </td>
                                        </tr>
                                        <tr  style="background-color: yellow;">
                                            <td class="v-align-middle"><b>I</b></td>
                                            <td  class="v-align-middle"><b>Nguyên cont</b>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="v-align-middle text-right">
                                                <b><% tab.sum_in_cont | my_number %></b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="v-align-middle"><b>1</b></td>
                                            <td class="v-align-middle"><b>Phí quốc tế</b>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="v-align-middle text-right">
                                                <b><% tab.sum_cont_nation | my_number %></b>
                                            </td>
                                        </tr>
                                        <tr ng-if="tab.cont_nation" ng-repeat-start="(ck, c) in tab.cont_nation" style="background:#bbc4d5">
                                            <td class="v-align-middle">1.<% ck + 1 %></td>
                                            <td class="v-align-middle text-left">
                                                <% c.name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.qty %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                    <% c.unit_name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.sum_total_fee | my_number %>
                                            </td>
                                        </tr>
                                            <tr ng-repeat="(fk, f) in c.fees">
                                                <td class="v-align-middle">1.<% ck + 1 %>.<% fk + 1 %></td>
                                                <td class="v-align-middle text-left">
                                                    <div class="d-flex align-items-center">
                                                        <div class="input-group mb-0">
                                                            <select disabled class="form-control select2-dynamic" ng-model="f.cost_id">
                                                                <option ng-repeat="cf in cost_fees" ng-value="cf.id"
                                                                    ng-selected="f.cost_id == cf.id">
                                                                    <% cf.name %>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['tabs.' + indexT + '.cont_nation.' + ck + '.fees.' + fk + '.cost_id'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                        <% c.qty %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% c.unit_name %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% f.price | my_number %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% f.total_fee | my_number %>
                                                </td>
                                            </tr>
                                        <tr ng-repeat-end></tr>

                                        <tr>
                                            <td class="v-align-middle"><b>2</b></td>
                                            <td class="v-align-middle"><b>Phí tại cảng</b>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="v-align-middle text-right">
                                                <b><% tab.sum_cont | my_number %></b>
                                            </td>
                                        </tr>
                                        <tr ng-if="tab.cont" ng-repeat-start="(ck, c) in tab.cont" style="background:#bbc4d5">
                                            <td class="v-align-middle">1.<% ck + 1 %></td>
                                            <td class="v-align-middle text-left">
                                                <% c.name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                    <% c.qty %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.unit_name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.sum_total_fee | my_number %>
                                            </td>
                                        </tr>
                                            <tr ng-repeat="(fk, f) in c.fees">
                                                <td class="v-align-middle">1.<% ck + 1 %>.<% fk + 1 %></td>
                                                <td class="v-align-middle text-left">
                                                    <div class="d-flex align-items-center">
                                                        <div class="input-group mb-0">
                                                            <select disabled class="form-control select2-dynamic" ng-model="f.cost_id">
                                                                <option ng-repeat="cf in cost_fees" ng-value="cf.id"
                                                                    ng-selected="f.cost_id == cf.id">
                                                                    <% cf.name %>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['tabs.' + indexT + '.cont.' + ck + '.fees.' + fk + '.cost_id'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                        <% c.qty %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% c.unit_name %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% f.price | my_number %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% f.total_fee | my_number %>
                                                </td>
                                            </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr style="background-color: yellow;">
                                            <td class="v-align-middle"><b>II</b></td>
                                            <td  class="v-align-middle"><b>Hàng rời lẻ</b>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="v-align-middle text-right">
                                                <b><% tab.sum_in_separate | my_number %></b>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="v-align-middle"><b>1</b></td>
                                            <td class="v-align-middle"><b>Phí quốc tế</b>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="v-align-middle text-right">
                                                <b><% tab.sum_separate | my_number %></b>
                                            </td>
                                        </tr>
                                        <tr ng-if="tab.separate" ng-repeat-start="(ck, c) in tab.separate" style="background:#bbc4d5">
                                            <td class="v-align-middle">1.<% ck + 1 %></td>
                                            <td class="v-align-middle text-left">
                                                <% c.name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                    <% c.qty %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.unit_name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.sum_total_fee | my_number %>
                                            </td>
                                        </tr>
                                            <tr ng-repeat="(fk, f) in c.fees">
                                                <td class="v-align-middle">1.<% ck + 1 %>.<% fk + 1 %></td>
                                                <td class="v-align-middle text-left">
                                                    <div class="d-flex align-items-center">
                                                        <div class="input-group mb-0">
                                                            <select disabled class="form-control select2-dynamic" ng-model="f.cost_id">
                                                                <option ng-repeat="cf in cost_fees" ng-value="cf.id"
                                                                    ng-selected="f.cost_id == cf.id">
                                                                    <% cf.name %>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['tabs.' + indexT + '.separate.' + ck + '.fees.' + fk + '.cost_id'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                        <% c.qty %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% c.unit_name %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% f.price | my_number %>
                                                </td>
                                                <td class="v-align-middle text-right">
                                                    <% f.total_fee | my_number %>
                                                </td>
                                            </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr>
                                            <td class="v-align-middle"><b>2</b></td>
                                            <td class="v-align-middle"><b>Phí tại cảng</b>
                                            </td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td class="v-align-middle text-right">
                                                <b><% tab.sum_separate_port | my_number %></b>
                                            </td>
                                        </tr>
                                        <tr ng-if="tab.separate" ng-repeat-start="(ck, c) in tab.separate_port" style="background:#bbc4d5">
                                            <td class="v-align-middle">2.<% ck + 1 %></td>
                                            <td class="v-align-middle text-left">
                                                <% c.name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                    <% c.qty %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.unit_name %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.sum_total_fee | my_number %>
                                            </td>
                                        </tr>
                                            <tr ng-repeat="(fk, f) in c.fees">
                                                <td class="v-align-middle">2.<% ck + 1 %>.<% fk + 1 %></td>
                                                    <td class="v-align-middle text-left">
                                                        <div class="d-flex align-items-center">
                                                            <div class="input-group mb-0">
                                                                <select disabled class="form-control select2-dynamic" ng-model="f.cost_id">
                                                                    <option ng-repeat="cf in cost_fees" ng-value="cf.id"
                                                                        ng-selected="f.cost_id == cf.id">
                                                                        <% cf.name %>
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert">
                                                            <strong><% errors['tabs.' + indexT + '.separate_port.' + ck + '.fees.' + fk + '.cost_id'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td class="v-align-middle text-right">
                                                            <% c.qty %>
                                                    </td>
                                                    <td class="v-align-middle text-right">
                                                        <% c.unit_name %>
                                                    </td>
                                                    <td class="v-align-middle text-right">
                                                        <% f.price | my_number %>
                                                    </td>
                                                    <td class="v-align-middle text-right">
                                                        <% f.total_fee | my_number %>
                                                    </td>
                                                </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if ($data->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.approver_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approver_comment">
                            <strong><% errors.approver_comment[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
            
            @else
                <div class="card" ng-if="objectData.approver_comment">
                    <div class="card-header">
                        <h4>Ghi chú duyệt</h4>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <textarea class="form-control" rows="3" ng-model="objectData.approver_comment"></textarea>
                        </div>
                    </div>
                </div>
            @endif
        <hr>
        <div class="text-right">
            @if ($data->canApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-times"></i>
                Không duyệt
            </button>
            <a href="{{ route('delivery_international_order.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
            @else
                @if ($data->canEdit())
                    <a href="{{ route('delivery_international_order.edit', $data->id) }}" class="btn btn-info btn-cons">
                        <i class="fa fa-pencil"></i> Sửa
                    </a>
                @endIf
                <a href="{{ route('delivery_international_order.index') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @endif
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>

    @include('partials.classes.delivery_international_general.DeliveryInternationalGeneral')
    @include('partials.classes.delivery_international_general.DeliveryInternationalGeneralTab')
    @include('partials.classes.delivery_international_general.DeliveryInternationalCaculatorGeneral')
    <script>
        app.controller('Order', function ($scope) {
            $scope.objectData = @json($data) ?? [];
            $scope.form = new DeliveryInternationalGeneral(@json($data['shipping_prices'] ?? []), {mode:'edit', scope: $scope});
            $scope.cost_fees = @json(App\Model\Accounting\Cost::getForFeesSelect());
            @include('delivery_international_order.formJs');
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.isShow = 'show';

            $scope.submit = function(status, permissions) {
                let data = {
                    status: status,
                    permissions: permissions,
                    approver_comment: $scope.form.approver_comment,
                 };
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('delivery_international_order.approve', $data->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('delivery_international_order.forApprove') }}";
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
