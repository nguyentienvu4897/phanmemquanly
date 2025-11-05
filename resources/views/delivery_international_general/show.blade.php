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
Xem tổng hợp giá vận chuyển quốc tế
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
                                        <label class="required-label">Yêu cầu báo giá vận chuyển</label>
                                        <div id="search-product" class="input-group margin-bottom-10">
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
                                        <label class="required-label">Nhà cung cấp đề xuất</label>
                                        <select disabled class="form-control select2-dynamic" ng-model="form.supplier_id">
                                            <option ng-repeat="s in form.supliers" ng-value="form.supplier_id"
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
                                        <label class="required-label">Đơn vị tiền tệ</label>
                                        <select ng-disabled="isShow === 'show'" class="form-control select2-dynamic" ng-model="form.currency_id">
                                            <option value="">Chọn đơn vị tiền</option>
                                            <option ng-repeat="c in currencies" ng-value="form.currency_id" ng-selected="form.currency_id == c">
                                                <% c %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['currency']">
                                            <strong><% errors['currency_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">

                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Hợp đồng nhập khẩu</label>
                                        <input  ng-if="!form.buy_contract2_code" type="text" class="form-control" placeholder="Số hợp đồng..."
                                                ng-model="form.buy_contract2_code" disabled>
                                        <div  ng-if="form.buy_contract2_code" class="form-control">
                                            <a href="/admin/orders/buy_contract2/<% form.buy_contract2_id %>/show"
                                                target="_blank">
                                                <% form.buy_contract2_code %>
                                            </a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['buy_contract2_code']">
                                                <strong><% errors['buy_contract2_id'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Invoice</label>
                                        <div class="input-group mb-0">
                                            <input ng-disabled="isShow === 'show'" type="text" class="form-control" placeholder="Invoice..."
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
                                        <select ng-disabled="isShow === 'show'" class="form-control select2-dynamic" ng-model="form.start_port_id">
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
                                        <select ng-disabled="isShow === 'show'" class="form-control select2-dynamic" ng-model="form.end_port_id">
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
                                            <input ng-disabled="isShow === 'show'" type="text" class="form-control" placeholder="Thời gian giao..."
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
                                        <select ng-disabled="isShow === 'show'" class="form-control select2" ng-model="form.delivery_condition_id">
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
                                        <select ng-disabled="isShow === 'show'" class="form-control select2" ng-model="form.address">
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
                                        <select ng-disabled="isShow === 'show'" class="form-control select2-dynamic" ng-model="form.method">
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
                                            <input ng-disabled="isShow === 'show'" class="form-control date" ng-model="form.date_deadline"
                                                placeholder="Chọn ngày...">
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.date_deadline[0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ghi chú</label>
                                        <textarea ng-disabled="isShow === 'show'" class="text-editor form-control" rows="3"
                                              ng-model="form.note">
                                        </textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>File đính kèm: </label>
                                        <span class="text-danger">(*)</span>
                                        <div class="d-flex">
                                            <div class="document-item" ng-repeat="d in form.documents">
                                                <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                            </div>
                                            <div class="document-item" ng-repeat="d in addition_attachments"
                                                title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                                <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                                <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.jpg,.png,.jpeg,.docx,.xls,.xlsx,.ppt,.pptx,.doc,.zip" id="document<% $index %>" name="attachments[]">
                                            </div>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['attachments']">
                                            <strong><% errors['attachments'][0] %></strong>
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
                    <div class="card-block">
                        <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tabs" ng-click="form.active_tab = 0"
                                   role="tab" aria-expanded="<% (form.active_tab ==  0) ? 'true' : 'false' %>" ng-class="{'text-danger': tabHasError('tabs')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('tabs')" title="Vui lòng kiểm tra lại mục này"></i> Nhà cung cấp <span class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tong_hop_theo_vat" ng-click="caculator_tab()"
                                   role="tab" aria-expanded="false">
                                    <i class="fa fa-exclamation-circle"></i> Tổng hợp
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content p-2 border">
                            <!-- Tab vận chuyển quốc tế --->
                            <div class="tab-pane p-0 active" id="tabs">
                                <ul ui-sortable class="nav nav-tabs tabs nav-quotation" role="tablist" ng-model="form.tabs">
                                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                        <a class="nav-link d-flex" data-toggle="tab" href="#tab<% $index %>" role="tab"
                                            aria-expanded="true" ng-class="{'active': form.active_tab == $index}"
                                            ng-click="form.active_tab = $index">
                                            <button class="btn btn-link p-0 mr-1" ng-if="!tab.edit_name"
                                                ng-dblclick="tab.showEditName()" ng-class="{'text-danger': tab.invalid}">
                                                <% tab.name %>
                                            </button>
                                            <input class="form-control mr-1" id="<% tab.input_id %>" ng-model="tab.name"
                                                ng-if="tab.edit_name" ng-blur="tab.hideEditName()">
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="(indexT, tab) in form.tabs track by $index" id="tab<% $index %>"
                                         ng-class="{'active': form.active_tab == $index}">
                                        <div class="row form-row">
                                            <div class="col-md-4">
                                                <div class="form-group custom-group">
                                                    <label class="form-label required-label">Nhà cung cấp</label>
                                                    <select class="form-control select2" ng-model="tab.supplier_id" disabled >
                                                        <option value="">Chọn nhà cung cấp</option>
                                                        <option ng-repeat="s in tab.suppliers" value="<% s.id %>" ng-selected="s.id == tab.supplier_id">
                                                        <% s.fullname %>
                                                    </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['tabs.' + indexT + '.supplier_id'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12 p-b-15 basic-table table-responsive">
                                                <div class="table-responsive group-table">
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
                                                                                <select ng-disabled="isShow === 'show'" class="form-control select2-dynamic" ng-model="f.cost_id">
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
                                                                        <input ng-disabled="isShow === 'show'" class="form-control text-right" type="text" allow-decimal="false" maxlength="15" ng-model="f.price" ng-class="{'is-invalid': errors && errors['tabs.' + indexT + '.cont_nation.' + ck + '.fees.' + fk + '.price'][0]}">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['tabs.' + indexT + '.cont_nation.' + ck + '.fees.' + fk + '.price'][0] %></strong>
                                                                        </span>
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
                                                                                <select ng-disabled="isShow === 'show'" class="form-control select2-dynamic" ng-model="f.cost_id">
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
                                                                        <input ng-disabled="isShow === 'show'" class="form-control text-right" type="text" allow-decimal="false" maxlength="15" ng-model="f.price" ng-class="{'is-invalid': errors && errors['tabs.' + indexT + '.cont.' + ck + '.fees.' + fk + '.price'][0]}">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['tabs.' + indexT + '.cont.' + ck + '.fees.' + fk + '.price'][0] %></strong>
                                                                        </span>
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
                                                                                <select ng-disabled="isShow === 'show'" class="form-control select2-dynamic" ng-model="f.cost_id">
                                                                                    <option  ng-repeat="cf in cost_fees" ng-value="cf.id"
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
                                                                        <input ng-disabled="isShow === 'show'" class="form-control text-right" type="text" allow-decimal="false" maxlength="15" ng-model="f.price" ng-class="{'is-invalid': errors && errors['tabs.' + indexT + '.separate.' + ck + '.fees.' + fk + '.price'][0]}">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['tabs.' + indexT + '.separate.' + ck + '.fees.' + fk + '.price'][0] %></strong>
                                                                        </span>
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
                                                                                    <select ng-disabled="isShow === 'show'" class="form-control select2-dynamic" ng-model="f.cost_id">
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
                                                                            <input ng-disabled="isShow === 'show'" class="form-control text-right" type="text" allow-decimal="false" maxlength="15" ng-model="f.price" ng-class="{'is-invalid': errors && errors['tabs.' + indexT + '.separate_port.' + ck + '.fees.' + fk + '.price'][0]}">
                                                                            <span class="invalid-feedback d-block" role="alert">
                                                                                <strong><% errors['tabs.' + indexT + '.separate_port.' + ck + '.fees.' + fk + '.price'][0] %></strong>
                                                                            </span>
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
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['tabs'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="tong_hop_theo_vat">
                                <div ng-if="loading.search">
                                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                                </div>
                                <div ng-if="!(!loading.search && generals && generals.length)">
                                    Chưa có dữ liệu
                                </div>
                                <div class="table-responsive basic-table" ng-if="!loading.search && generals && generals.length">
                                    <table class="table table-hover table-condensed table-bordered table-head-border" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th class="space-normal">STT</th>
                                                <th class="space-normal">Quy cách vận chuyển</th>
                                                <th class="space-normal" ng-repeat="(gk, g) in generals"><% g.name %></th>
                                            </tr>
                                            <tr>
                                                <th class="space-normal text-left"></th>
                                                <th class="space-normal text-left">Tổng cộng</th>
                                                <th class="space-normal text-right" ng-repeat="(gk, g) in generals"><% (g.sum) ? (g.sum | my_number) : '-' %></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <tbody>
                                            <tr>
                                                <td class="v-align-middle text-left"><b>I</b></td>
                                                <td class="v-align-middle text-left"><b>Nguyên Cont</b></td>
                                                <td class="space-normal text-right" ng-repeat="(gk, g) in generals"><% (g.cont) ? (g.cont | my_number) : '-' %></td>
                                            </tr>
                                            <tr>
                                                <td class="v-align-middle text-left"></td>
                                                <td class="v-align-middle text-left">Phí quốc tế</td>
                                                <td class="space-normal text-right" ng-repeat="(gk, g) in generals"><% (g.fee_nation) ? (g.fee_nation | my_number) : '-' %></td>
                                            </tr>
                                            <tr>
                                                <td class="v-align-middle text-left"></td>
                                                <td class="v-align-middle text-left">Phí tại cảng</td>
                                                <td class="space-normal text-right" ng-repeat="(gk, g) in generals"><% (g.fee_station) ? (g.fee_station | my_number) : '-' %></td>
                                            </tr>
                                            <tr>
                                                <td class="v-align-middle text-left"><b>II</b></td>
                                                <td class="v-align-middle text-left"><b>Hàng rời, lẻ</b></td>
                                                <td class="space-normal text-right" ng-repeat="(gk, g) in generals"><% (g.separate) ? (g.separate | my_number) : '-' %></td>
                                            </tr>
                                            <tr>
                                                <td class="v-align-middle text-left"></td>
                                                <td class="v-align-middle text-left">Phí quốc tế</td>
                                                <td class="space-normal text-right" ng-repeat="(gk, g) in generals"><% (g.separate_fee_nation) ? (g.separate_fee_nation | my_number) : '-' %></td>
                                            </tr>
                                            <tr>
                                                <td class="v-align-middle text-left"></td>
                                                <td class="v-align-middle text-left">Phí tại cảng</td>
                                                <td class="space-normal text-right" ng-repeat="(gk, g) in generals"><% (g.separate_fee_station) ? (g.separate_fee_station | my_number) : '-' %></td>
                                            </tr>
                                    </tbody>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if ($objects->canDepartmentApprove())
            <div class="card">
                <div class="card-header">
                    <h4>TP Ghi chú duyệt</h4>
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
            @elseif ($objects->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>BKS Ghi chú duyệt</h4>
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
            <div class="card" ng-if="form.department_approve_comment || form.approve_comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group" ng-if="form.department_approve_comment">
                        <label>Trưởng phòng</label>
                        <textarea class="form-control" rows="3" ng-model="form.department_approve_comment" disabled></textarea>
                    </div>
                    <div class="form-group" ng-if="form.approve_comment">
                        <label>Ban kiểm soát</label>
                        <textarea class="form-control" rows="3" ng-model="form.approve_comment" disabled></textarea>
                    </div>
                </div>
            </div>
            @endIf
        <hr>
        <div class="text-right">
            @if ($objects->canApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(5)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="submit(1, 'canApprove')" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-times"></i>
                Không duyệt
            </button>
            <a href="{{ route('delivery_international_general.forApprove') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
            @elseif ($objects->canDepartmentApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="submit(1, 'canDepartmentApprove')" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-times"></i>
                Không duyệt
            </button>
            <a href="{{ route('delivery_international_general.forDepartmentApprove') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
            @else
                @if ($objects->canEdit())
                    <a href="{{ route('delivery_international_general.edit', $objects->id) }}" class="btn btn-info btn-cons">
                        <i class="fa fa-pencil"></i> Sửa
                    </a>
                @endIf
                <a href="{{ route('delivery_international_general.index') }}" class="btn btn-danger btn-cons">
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

    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequestCont')
    @include('partials.classes.delivery_international_requests.DeliveryInternationalRequestDetail')
    @include('partials.classes.delivery_international_general.DeliveryInternationalGeneral')
    @include('partials.classes.delivery_international_general.DeliveryInternationalGeneralTab')
    @include('partials.classes.delivery_international_general.DeliveryInternationalCaculatorGeneral')
    <script>
        app.controller('Order', function ($scope) {
            $scope.loading = {};
            $scope.form = new DeliveryInternationalGeneral(@json($objects), {mode: 'edit', scope: $scope});
            $scope.cost_fees = @json(App\Model\Accounting\Cost::getForFeesSelect());
            @include('delivery_international_general.formJs');
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 10;
            $scope.isShow = 'show';

            $scope.submit = function(status, permissions) {
                let data = {
                    status: status,
                    permissions: permissions,
                    approver_comment:$scope.form.approver_comment,
                    department_approver_comment:$scope.form.department_approver_comment
                 };
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('delivery_international_general.approve', $objects->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            if (status == 3) {
                                window.location.href = "{{ route('delivery_international_general.forDepartmentApprove') }}";
                            } else {
                                window.location.href = "{{ route('delivery_international_general.forApprove') }}";
                            }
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

            $scope.caculator_tab = function() {
                $scope.form.active_market_tab = 0;
                $scope.loading.search = true;
                let data = $scope.form.submit_data;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('delivery_international_general.caculatorTab') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            let dataArray = Object.values(response.data);
                            $scope.generals = dataArray.map(val => new DeliveryInternationalCaculatorGeneral(val));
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

        })
    </script>
@endsection
