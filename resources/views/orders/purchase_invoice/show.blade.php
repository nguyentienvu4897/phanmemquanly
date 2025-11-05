@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<style>
    tr.expand, tr.expand + tr {
        background-color: #dcf7d9;
    }
    .disabled {
        color: #ccc !important;
    }
    .quotation-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
</style>
@endsection

@section('title')
PI: {{$object->pi_number}}
@endsection

@section('content')
<div ng-controller="Order">

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_at %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Nhà cung cấp</label>
                                {{-- <select class="form-control select2" ng-model="form.supplier_id" disabled>
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-value="s.id" ng-repeat="s in suppliers" ng-selected="form.supplier_id == s.id">
                                        <% s.name %>
                                    </option>
                                </select> --}}
                                <input type="text" class="form-control" value="<% form.supplier_code %> - <% form.supplier_name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Đơn vị tiền</label>
                                <select class="form-control select2" ng-model="form.currency_id" disabled>
                                    <option value="">Chọn tiền tệ</option>
                                    <option ng-value="s.id" ng-repeat="s in form.currencies" ng-selected="form.currency_id == s.id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Người lập</label>
                                <input class="form-control" ng-model="form.creator" disabled>
                            </div>
                        </div> --}}
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Ngày PI</label>
                                <input class="form-control date" ng-model="form.pi_date" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Số PO</label>
                                <div class="form-control">
                                    <a href="/admin/orders/order_summary2/<% form.order_summary2_id %>/show"
                                        target="_blank">
                                        <% form.order_summary2_code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Thương hiệu</label>
                                <input class="form-control" ng-value="form.brand.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hãng sản xuất</label>
                                <input class="form-control" ng-value="form.order_summary2.manufacture.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Luồng đặt hàng</label>
                                <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                    <div ng-if="!form.order_summary2.notifications || !form.order_summary2.notifications.length">Chưa chọn luồng</div>
                                    <div ng-if="form.order_summary2.notifications" ng-repeat="order_notify in form.order_summary2.notifications"
                                        class="m-1 quotation-item px-2 py-1">
                                        <a class="text-light" target="_blank" href="/admin/orders/order_notification2/<% order_notify.order_notification2_id %>/show">
                                            <% order_notify.notification.employee_create.info.fullname + ' - ' + order_notify.notification.brand.name + ' - ' + (order_notify.notification.expired_date | date:'dd/MM/yyyy') %>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Người mua hàng</label>
                                <input class="form-control date" ng-model="form.buyer.info.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label>Ghi chú</label>
                                <input class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
                            <div class="form-group custom-group">
                                <label class=" ">File đính kèm: </label>
                                <div class="d-flex ">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                    @if (isset($object) && ($object->status == 2 || $object->status == 1))
                                        <div class="document-item" ng-repeat="d in addition_attachments"
                                        title="<% d.name ? d.name : 'Chọn file' %>"
                                        ng-class="{'error': errors && errors['attachments.' + $index]}">
                                            <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                                    class="fa fa-times"></i></a>
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="document<% $index %>" ng-if="!d.name"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="document<% $index %>" ng-if="d.name"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                                for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                            <input class="d-none attachments" data-index="<% $index %>" type="file"
                                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="document<% $index %>" name="attachments[]">
                                        </div>
                                        <div class="document-item" ng-if="!show">
                                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                                ng-click="addFile()"></a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                    {{-- <div style="width:180px" class="ml-auto mr-2">
                        <select class="form-control no-disable" ng-model="form.stock_query" ng-change="updateStock(form)">
                            <option value="">Xem tồn</option>
                            <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                                <% w.name %>
                            </option>
                        </select>
                    </div> --}}
                    <div class="border-checkbox-section my-auto mr-3" title="Xem chi tiết">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                            <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true"
                            ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa - Chi phí
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#giao_hang" role="tab" aria-expanded="false"
                            ng-class="{'text-danger': tabHasError('giao_hang')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('giao_hang')" title="Vui lòng kiểm tra lại mục này"></i> Giao hàng - Thanh toán
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#giao_hang_nhanh" role="tab" aria-expanded="false"
                            ng-class="{'text-danger': tabHasError('giao_hang_nhanh')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('giao_hang_nhanh')" title="Vui lòng kiểm tra lại mục này"></i>  Phân bổ chi phí vận chuyển nhanh
                            </a>
                        </li>
                    </ul>
                    @if ($object->canApprove())
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active " id="hang_hoa">
                            <div class="card-header d-flex">
                                <h4>1. Hàng hóa</h4>
                            </div>
                            <div class="card-block mb-5 basic-table">
                                <table class="table table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" class="td-width-300">Hàng hóa</th>
                                            <th rowspan="2">ĐVT</th>
                                            <th rowspan="2" class="td-width-150">Phương thức giao <span class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="td-width-150">Nhóm cảng đến <span class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="td-width-250">Khách hàng</th>
                                            <th rowspan="2" class="td-width-125">Ngày DK giao <span class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="space-normal">SL đặt</th>
                                            <th rowspan="2" class="td-width-75">SL về <span class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="space-normal td-width-150">Đơn giá <span class="text-danger">(*)</span> (<% form.currency %>)</th>
                                            <th rowspan="2" class="space-normal">Thành tiền (<% form.currency %>)</span></th>
                                            <th rowspan="2" class="space-normal td-width-150">Đơn giá sau giảm <span class="text-danger">(*)</span> (<% form.currency %>)</span></th>
                                            <th rowspan="2" class="space-normal">TT sau giảm giá (<% form.currency %>)</span></th>
                                            <th rowspan="2" class="space-normal td-width-75">Bảo hành <span class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="space-normal td-width-125">Ngày DK về cảng</th>
                                            <th rowspan="2" class="space-normal td-width-125">Ngày DK về kho</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products track by $index">
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" style="min-width: 300px; white-space: normal;">
                                                <span><b><% product.product_name %></b></span>
                                                <div><b>Tên TV: </b><% product.product.name %></div>
                                                <div><b>Mã hàng: </b><% product.product.code %></div>
                                                <div><b>Model: </b><% product.model_name %></div>
                                                <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                                <div><b>Xuất xứ: </b><% product.product.origin.name %></div>
                                                <div ng-if="product.note">Ghi chú: <% product.note %></div>
                                                <button class="btn btn-link" type="button" ng-click="product.addDelivery()">
                                                    <i class="fa fa-plus"></i> Thêm giao hàng
                                                </button>
                                                <span> | </span>
                                                <button class="btn btn-link" type="button" ng-click="openRecommendPriceModal(product)">
                                                    Xem giá nhập gần nhất
                                                </button>
                                            <td rowspan="<% product.rowspan %>"><span><% product.unit_name %></span></td>
                                            <td colspan="10" class="p-0 border-none"></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                                <input type="text" class="form-control" ng-model="product.guarantee" ng-change="product.autoFillGuarantee($index)"/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.guarantee'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-start="(dk, d) in product.deliveries track by $index" ng-init="c = d.customers[0]">
                                            <td class="v-align-middle">
                                                <select class="form-control td-width-150" ng-model="c.method" ng-change="form.syncDeliveries();c.calculateExpectedPort();c.calculateExpectedTime();">
                                                    <option value="">Chọn phương thức giao</option>
                                                    <option ng-repeat="m in shipping_methods" ng-value="m.id" ng-selected="m.id == c.method">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.method'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control" ng-model="c.group_end_port_id" ng-change="form.syncDeliveries();c.calculateExpectedPort();c.calculateExpectedTime();">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="m in group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.group_end_port_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle">
                                                <div ng-if="c.type == 1">
                                                    <% c.customer.code %> -
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                    </div>
                                                </div>
                                                <div ng-if="c.type == 2">
                                                    <div ng-if="c.order_request">
                                                        <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                            - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                        </div>
                                                        <b>Tồn kho</b>
                                                    </div>
                                                    <b ng-if="!c.order_request">Tồn kho đặt bổ sung</b>
                                                </div>
                                            </td>
                                            <td class="v-align-middle">
                                                <input type="text" class="form-control date" ng-model="c.delivery_expected_time" ng-change="form.syncDeliveries(dk);c.calculateExpectedPort();c.calculateExpectedTime(); c.autoFillDelivery($parent.$index, 0);"/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.delivery_expected_time'][0] %></strong>
                                                </span>
                                            </td>

                                            <td class="v-align-middle">
                                                <% c.order_qty | number:0 %>
                                            </td>
                                            <td class="v-align-middle">
                                                <input type="text" class="form-control input-qty" ng-model="c.qty" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.qty'][0] %></strong>
                                                </span>
                                            </td>

                                            <td rowspan="<% d.rowspan %>" class="v-align-middle">
                                                <span ng-if="$index != 0" ng-click="product.removeDelivery($index)" class="text-danger cursor-pointer"><i class="fa fa-remove"></i></span>
                                                <input type="text" class="form-control text-right" ng-model="d.price" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index + '.price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td rowspan="<% d.rowspan %>" class="v-align-middle text-right"><% d.amount | number %></td>
                                            <td rowspan="<% d.rowspan %>" class="v-align-middle">
                                                <input type="text" class="form-control text-right" ng-model="d.price_after_discount" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index + '.price_after_discount'][0] %></strong>
                                                </span>
                                            </td>
                                            <td rowspan="<% d.rowspan %>" class="v-align-middle text-right"><% d.amount_after_discount | number %></td>

                                            <td class="v-align-middle">
                                                <input type="text" class="form-control date" ng-model="c.expected_port" ng-change="c.autoFillExpectedPort($parent.$index, $index);"/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.expected_port'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle">
                                                <input type="text" class="form-control date" ng-model="c.expected_time" ng-change="c.autoFillExpectedTime($parent.$index, $index);"/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.deliveries.' + $index +'.customers.' + 0 +'.expected_time'][0] %></strong>
                                                </span>
                                            </td>

                                        </tr>

                                        <tr ng-repeat="(ck,c) in d.customers track by $index" ng-if="$index > 0">
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control" ng-model="c.method" ng-change="form.syncDeliveries();c.calculateExpectedPort();c.calculateExpectedTime();">
                                                    <option value="">Chọn phương thức giao</option>
                                                    <option ng-repeat="m in shipping_methods" ng-value="m.id" ng-selected="m.id == c.method">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.deliveries.' + $parent.$index +'.customers.' + $index +'.method'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control" ng-model="c.group_end_port_id" ng-change="form.syncDeliveries();c.calculateExpectedPort();c.calculateExpectedTime();">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="m in group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.deliveries.' + $parent.$index +'.customers.' + $index +'.group_end_port_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle">
                                                <div ng-if="c.type == 1">
                                                    <% c.customer.code %> -
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                    </div>
                                                </div>
                                                <div ng-if="c.type == 2">
                                                    <div ng-if="c.order_request">
                                                        <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                            - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                        </div>
                                                        <b>Tồn kho</b>
                                                    </div>
                                                    <b ng-if="!c.order_request">Tồn kho đặt bổ sung</b>
                                                </div>
                                            </td>
                                            <td class="v-align-middle">
                                                <input type="text" class="form-control date" ng-model="c.delivery_expected_time" ng-change="form.syncDeliveries(ck);c.calculateExpectedPort();c.calculateExpectedTime(); c.autoFillDelivery($parent.$index, 0);"/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.deliveries.' + $parent.$index +'.customers.' + $index +'.delivery_expected_time'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle">
                                                <% c.order_qty | number:0 %>
                                            </td>
                                            <td class="v-align-middle">
                                                <input type="text" class="form-control input-qty" ng-model="c.qty" />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.deliveries.' + $parent.$index +'.customers.' + $index +'.qty'][0] %></strong>
                                                </span>
                                            </td>

                                            <td class="v-align-middle">
                                                <input type="text" class="form-control date" ng-model="c.expected_port" />
                                            </td>
                                            <td class="v-align-middle">
                                                <input type="text" class="form-control date" ng-model="c.expected_time" />
                                            </td>

                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr class="p-0 border-none" ng-repeat-end></tr>
                                        <tr ng-if="!form.products || !form.products.length">
                                            <td colspan="21">
                                                Chưa có hàng hóa
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>2. Khuyến mại
                                    <button class="btn btn-link p-0" ng-click="searchProduct({brand_id: form.brand_id}, {brand_id: form.brand_id})">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </h4>
                            </div>
                            <div class="card-block mb-5 basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-350">Hàng hóa</th>
                                            <th>Đơn vị <span class="text-danger">(*)</span></th>
                                            <th>Phương thức giao <span class="text-danger">(*)</span></th>
                                            <th>Nhóm cảng đến <span class="text-danger">(*)</span></th>
                                            <th>Ngày dự kiến giao <span class="text-danger">(*)</span></th>
                                            <th>Số lượng <span class="text-danger">(*)</span></th>
                                            <th>Đơn giá <span class="text-danger">(*)</span>(<% form.currency %>)</th>
                                            <th>Thành tiền (<% form.currency %>)</th>
                                            <th>Đơn giá sau giảm <span class="text-danger">(*)</span>(<% form.currency %>)</th>
                                            <th>Thành tiền sau giảm (<% form.currency %>)</th>
                                            <th>Bảo hành</th>
                                            <th>Ngày DK về cảng</th>
                                            <th>Ngày DK về kho</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.promotions">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td class="td-width-350">
                                                <div ng-if="!product.english_name && !product.update_product">
                                                    <button ng-if="!product.english_name && !product.update_product" class="btn btn-link p-0 text-danger"
                                                    ng-click="product.update_product = !product.update_product">
                                                    <% product.product_name %>
                                                    </button>
                                                    <input class="form-control" ng-model="product.update_english_name"
                                                        ng-if="!product.english_name && product.update_product"
                                                        placeholder="Tên hàng tiếng Anh" ng-blur="updateEnglishProduct(product)">
                                                </div>
                                                <div ng-if="product.english_name"><b><% product.english_name %></b></div>
                                                <div><b>Tên TV: </b><% product.product.name || product.name %></div>
                                                <div><b>Mã hàng: </b><span><% product.product.code || product.code %></span></div>
                                                <div><b>Model: </b><span><% product.model_name || product.model.name %></span></div>
                                                <div><b>Code đặt hàng: </b><span><% product.all_barcodes %></span></div>
                                                <div><b>Xuất xứ: </b><span><% product.product.origin.name || product.origin.name %></span></div>
                                            </td>
                                            <td>
                                                <select class="form-control select2-dynamic" ng-model="product.unit_id">
                                                    <option value="">Chọn đơn vị</option>
                                                    <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.unit_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.method" ng-change="product.autoFillShippingMethod($index);form.syncDeliveries();product.calculateExpectedPort();product.calculateExpectedTime();">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.method'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" ng-change="product.autoFillGroupEndPort($index);form.syncDeliveries();product.calculateExpectedPort();product.calculateExpectedTime();">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.group_end_port_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="td-width-150">
                                                <input type="text" class="form-control date" ng-model="product.delivery_expected_time" ng-change="product.autoFillDelivery($index);form.syncDeliveries();product.calculateExpectedPort();product.calculateExpectedTime(); " />
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.delivery_expected_time'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" ng-model="product.qty">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control text-right" type="text" ng-model="product.price">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% product.amount | number:0 %></td>
                                            <td>
                                                <input class="form-control text-right" type="text" ng-model="product.price_after_discount">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.price_after_discount'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% product.amount_after_discount | number %></td>

                                            <td>
                                                <input class="form-control text-right" type="text" ng-model="product.guarantee" ng-change="product.autoFillGuarantee($index)">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.guarantee'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="td-width-150">
                                                <input type="text" class="form-control date" ng-model="product.expected_port" ng-change="product.autoFillExpectedPort($index);"/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.expected_port'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="td-width-150">
                                                <input type="text" class="form-control date" ng-model="product.expected_time" ng-change="product.autoFillExpectedTime($index);"/>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['promotions.' + $index + '.expected_time'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removePromotion($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.promotions.length">
                                            <td colspan="15">Không có hàng khuyến mại</td>
                                        </tr>
                                        {{-- <tr>
                                            <td colspan="9" class="text-center">
                                                <button class="btn btn-link p-0" ng-click="searchProduct({brand_id: form.brand_id}, {brand_id: form.brand_id})">
                                                    <i class="fa fa-plus"></i> Thêm
                                                </button>
                                            </td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['promotions']">
                                    <strong><% errors['promotions'][0] %></strong>
                                </span>
                            </div>
                            <div class="card-header d-flex">
                                <h4>3. Chi phí</h4>
                            </div>
                            <div class="card-block mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Chi phí</th>
                                            <th>Giá trị <span class="text-danger">(*)</span>(<% form.currency %>)</th>
                                            <th>Giảm giá (<% form.currency %>)</th>
                                            <th>Giá trị sau giảm (<% form.currency %>)</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td>
                                                <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                                    <option value="">Chọn chi phí</option>
                                                    <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.cost_id']">
                                                    <strong><% errors['costs.' + $index + '.cost_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control text-right" type="text" ng-model="cost.root_value">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.root_value']">
                                                    <strong><% errors['costs.' + $index + '.root_value'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control text-right" type="text" ng-model="cost.discount_value">
                                            </td>
                                            <td class="text-right">
                                                <% cost.value | number %>
                                            </td>
                                            <td class="text-center v-align-middle">
                                                <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeCost($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="6">Không có chi phí</td>
                                        </tr>
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                <button class="btn btn-link p-0" ng-click="form.addCost()">
                                                    <i class="fa fa-plus"></i> Thêm chi phí
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs']">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                            </div>
                            <div class="card-header">
                                <h4>4. Thông tin thanh toán</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng tiền hàng</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.total_product_cost | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right ">
                                        <b>Tổng chi phí</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.sum_cost | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng giảm giá</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" ng-model="form.sale_invoice" type="text" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng giá trị PI</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.payed_cost | number %>" type="text" disabled />

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane p-0" id="giao_hang">
                            <div class="card-header d-flex">
                                <h4>1. Giao hàng</h4>
                            </div>
                            <div class="card-block mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="space-normal">Thời gian giao <span class="text-danger">(*)</span></th>
                                            <th class="td-width-200">ĐK giao hàng <span class="text-danger">(*)</span></th>
                                            <th class="td-width-300">Địa chỉ lấy hàng <span class="text-danger ">(*)</span></th>
                                            <th class="td-width-150">Cảng đi <span class="text-danger">(*)</span></th>
                                            <th class="space-normal">Phương thức giao<span class="text-danger">(*)</span></th>
                                            <th class="space-normal">Nhóm cảng đến<span class="text-danger">(*)</span></th>
                                            <th class="space-normal">List hàng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="e in form.deliveries">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td>
                                                <input class="form-control date" type="text" ng-model="e.time" disabled>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['deliveries.' + $index + '.time'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="td-width-200">
                                                <select class="form-control select2-dynamic" ng-model="e.condition_id" ng-change="e.changeCondition();">
                                                    <option value="">Chọn điều kiện</option>
                                                    <option ng-repeat="t in e.available_conditions" value="<% t.condition_id %>" ng-selected="e.condition_id == t.condition_id">
                                                        <% t.condition.code %> - <% t.condition.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['deliveries.' + $index + '.condition_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="td-width-300">
                                                <select class="form-control select2-dynamic" ng-model="e.address">
                                                    <option value="">Chọn địa chỉ lấy hàng</option>
                                                    <option ng-repeat="t in e.available_addresses" value="<% t.address %>" ng-selected="e.address == t.address">
                                                        <% t.address %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['deliveries.' + $index + '.address'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="e.start_port_id">
                                                    <option value="">Chọn cảng</option>
                                                    <option ng-repeat="t in e.available_ports" value="<% t.start_port_id %>" ng-selected="e.start_port_id == t.start_port_id">
                                                        <% t.start_port.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['deliveries.' + $index + '.start_port_id'][0] %></strong>
                                                </span>
                                            </td>

                                            <td>
                                                <select class="form-control select2-dynamic" ng-model="e.method" disabled>
                                                    <option value="">Chọn phương thức</option>
                                                    <option ng-repeat="t in e.shipping_methods" value="<% t.id %>" ng-selected="e.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['deliveries.' + $index + '.method'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <select class="form-control select2-dynamic" ng-model="e.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in e.group_end_ports" value="<% t.id %>" ng-selected="e.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['deliveries.' + $index + '.group_end_port_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle">
                                                <a href="#" ng-click="showListProducts(e)">Xem list hàng</a>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.deliveries.length">
                                            <td colspan="8">Không có lần giao hàng</td>
                                        </tr>

                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['deliveries'][0] %></strong>
                                </span>
                            </div>
                            <div class="card-header d-flex">
                                <h4>2. Thanh toán</h4>
                            </div>
                            <div class="card-block mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>% thanh toán <span class="text-danger">(*)</span></th>
                                        <th>Số tiền thanh toán</th>
                                        <th>Hình thức thanh toán <span class="text-danger">(*)</span></th>
                                        <th>Thời điểm thanh toán <span class="text-danger">(*)</span></th>
                                        <th>Ghi chú</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="item in form.payments">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control is-number"
                                                ng-model="item.percent" type="text" ng-blur="form.checkPayment()">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['payments.' + $index + '.percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control is-number"
                                                ng-model="item.amount" type="text" ng-blur="form.checkPayment()">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['payments.' + $index + '.amount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-model="item.payment_method">
                                                <option value="">Chọn hình thức</option>
                                                <option ng-repeat="m in form.payment_methods" ng-value="m" ng-selected="m == item.payment_method">
                                                    <% m %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['payments.' + $index + '.payment_method'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control" ng-model="item.payment_time" type="text">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['payments.' + $index + '.payment_time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control" ng-model="item.note" type="text">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['payments.' + $index + '.note'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane p-0 basic-table" id="giao_hang_nhanh">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-200">Người chịu phí <span class="text-danger">(*)</span></th>
                                        <th class="td-width-300">Khách hàng <span class="text-danger">(*)</span></th>
                                        <th class="space-normal">Chi phí theo khách hàng <span class="text-danger">(*)</span></th>
                                        <th class="space-normal">File đính kèm <span class="text-danger">(*)</span></th>
                                        <th class="td-width-300 space-normal">Hàng hóa <span class="text-danger">(*)</span></th>
                                        <th class="space-normal">Phương thức giao hàng </th>
                                        <th class="space-normal">Tổng chi phí (<% form.currency %>)</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="f in form.fast_deliveries">
                                        <td rowspan="<% f.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% f.rowspan %>" class="v-align-middle td-width-200">
                                            <select class="form-control select2-dynamic" ng-model="f.employee_id" ng-change="f.changeEmployee()">
                                                <option value="">Chọn người chịu phí</option>
                                                <option ng-repeat="e in f.available_employees track by $index" value="<% e.employee_id %>" ng-selected="f.employee_id == e.employee_id">
                                                    <% e.employee_code %> - <% e.employee_name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['fast_deliveries.' + $index + '.employee_id'][0] %></strong>
                                            </span>

                                        </td>
                                        <td colspan="5" class="p-0"></td>
                                        <td rowspan="<% f.rowspan %>" class="v-align-middle text-right">
                                            <% f.amount | number:0 %>
                                        </td>
                                        <td rowspan="<% f.rowspan %>" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeFastDelivery($index)">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="c in f.customers">
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle td-width-300">
                                            <div class="d-flex">
                                                <div style="width: 90%;">
                                                    <select class="form-control select2-dynamic" ng-model="c.customer_id" ng-change="c.changeCustomer()">
                                                        <option value="">Chọn khách hàng</option>
                                                        <option ng-repeat="avaliable in c.available_customers" value="<% avaliable.customer_id %>" ng-selected="c.customer_id == avaliable.customer_id">
                                                            <% avaliable.customer_code %> - <% avaliable.customer_name %>
                                                        </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.customer_id'][0] %></strong>
                                                    </span>
                                                </div>

                                                <button style="width: 10%;" class="btn btn-link text-danger p-0" type="button" ng-click="f.removeCustomer($index)">
                                                    <i class="fa fa-remove"></i>
                                                </button>
                                            </div>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle text-right" >
                                            <input class="form-control" type="text" ng-model="c.amount" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.amount'][0] %></strong>
                                            </span>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle" >
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item m-0" title="<% c.file_name ? c.file_name : 'Chọn file' %>">
                                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="fast_delivery_document<% $index %>" ng-if="!c.file_name" title="Chọn file"></label>
                                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="fast_delivery_document<% $index %>" ng-if="c.file_name" title="Chọn file"></label>
                                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="fast_delivery_document<% $index %>"><% c.file_name ? c.file_name : 'Chọn file' %></label>
                                                    <input class="d-none fast_delivery_attachments" data-parent_index="<% $parent.$index %>" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="fast_delivery_document<% $index %>">
                                                </div>
                                                <a href="<% c.attachment %>" target="_blank" ng-if="c.attachment && !c._file_name"><small>Xem file</small></a>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['fast_deliveries.' + $parent.$index + '.customers.' + $index +'.attachment'][0] %></strong>
                                            </span>
                                        </td>
                                        <td colspan="2" class="p-0"></td>
                                    </tr>
                                    <tr ng-repeat="p in c.products">
                                        <td class="v-align-middle td-width-300">
                                            <div class="d-flex">
                                                <div style="width: 90%;">
                                                    <select class="form-control select2-dynamic" ng-model="p.product_id" ng-change="p.changeProduct()">
                                                        <option value="">Chọn hàng hóa</option>
                                                        <option ng-repeat="item in p.available_products" value="<% item.product_id %>" ng-selected="p.product_id == item.product_id">
                                                            <% item.product_code %>
                                                        </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['fast_deliveries.' + $parent.$parent.$index + '.customers.' + $parent.$index + '.products.' + $index + '.product_id'][0] %></strong>
                                                    </span>
                                                </div>
                                                <button style="width: 10%;" class="btn btn-link text-danger p-0" type="button" ng-click="c.removeProduct($index)">
                                                    <i class="fa fa-remove"></i>
                                                </button>
                                            </div>

                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-model="p.method">
                                                <option value="">Chọn phương thức</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="p.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['fast_deliveries.' + $parent.$parent.$index + '.customers.' + $parent.$index + '.products.' + $index + '.method'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>

                                    <tr ng-repeat-end>
                                        <td colspan="2">
                                            <button class="btn btn-link p-0" ng-click="c.addProduct()">
                                                <i class="fa fa-plus"></i> Thêm hàng hóa
                                            </button>
                                        </td>
                                    </tr>

                                    <tr ng-repeat-end>
                                        <td colspan="3">
                                            <button class="btn btn-link p-0" ng-click="f.addCustomer()">
                                                <i class="fa fa-plus"></i> Thêm khách hàng
                                            </button>
                                        </td>
                                    </tr>

                                    <tr ng-if="!form.fast_deliveries.length">
                                        <td colspan="9">Không có chi phí</td>
                                    </tr>
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            <button class="btn btn-link p-0" ng-click="form.addFastDelivery()">
                                                <i class="fa fa-plus"></i> Thêm chi phí
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['fast_deliveries'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    @else
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="card-header d-flex">
                                <h4>1. Hàng hóa</h4>
                            </div>
                            <div class="card-block mb-5 basic-table">
                                <table class="table table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" class="td-width-300">Hàng hóa</th>
                                            <th rowspan="2">ĐVT</th>
                                            <th rowspan="2" class="td-width-150">Phương thức giao</th>
                                            <th rowspan="2" class="td-width-150">Nhóm cảng đến</th>
                                            <th rowspan="2" class="td-width-300">Khách hàng</th>
                                            <th rowspan="2" class="space-normal">Ngày DK giao hàng</th>
                                            <th rowspan="2" class="space-normal">SL đặt</th>
                                            <th rowspan="2" class="space-normal">SL về  </th>
                                            <th rowspan="2" class="space-normal">Đơn giá (<% form.currency %>)  </th>
                                            <th rowspan="2" class="space-normal">Thành tiền (<% form.currency %>)</span></th>
                                            <th rowspan="2" class="space-normal">Đơn giá sau giảm</span></th>
                                            <th rowspan="2" class="space-normal">Thành tiền sau giảm giá (<% form.currency %>)</span></th>
                                            <th rowspan="2" class="space-normal">Bảo hành  </th>
                                            <th rowspan="2" class="space-normal">Ngày DK về cảng</th>
                                            <th rowspan="2" class="space-normal">Ngày DK về kho</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products track by $index">
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" style="min-width: 300px; white-space: normal;">
                                                <span><b><% product.product_name %></b></span>
                                                <div><b>Tên TV: </b><% product.product.name %></div>
                                                <div><b>Mã hàng: </b><% product.product.code %></div>
                                                <div><b>Model: </b><% product.model_name %></div>
                                                <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                                <div><b>Xuất xứ: </b><% product.product.origin.name %></div>
                                                <div ng-if="product.note" class="text-danger">Ghi chú: <% product.note %></div>
                                            <td rowspan="<% product.rowspan %>"><span><% product.unit_name %></span></td>
                                            <td colspan="10" class="p-0 border-none"></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                                <% product.guarantee %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-start="d in product.deliveries track by $index" ng-init="c = d.customers[0]">

                                            <td class="v-align-middle">
                                                <select class="form-control" ng-model="c.method" disabled>
                                                    <option value="">Chọn phương thức giao</option>
                                                    <option ng-repeat="m in shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="m in group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-300">
                                                <div ng-if="c.type == 1">
                                                    <% c.customer.code %>
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>

                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                    </div>
                                                </div>

                                                <div ng-if="c.type == 2">
                                                    <div ng-if="c.order_request">
                                                        <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                            - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                        </div>
                                                        <b>Tồn kho</b>
                                                    </div>
                                                    <b ng-if="!c.order_request">Tồn kho đặt bổ sung</b>
                                                </div>
                                            </td>

                                            <td class="v-align-middle">
                                                <% c.delivery_expected_time %>
                                            </td>

                                            <td class="v-align-middle">
                                                <% c.order_qty | number:0 %>
                                            </td>
                                            <td class="v-align-middle"><% c.qty %></td>

                                            <td rowspan="<% d.rowspan %>" class="v-align-middle"><% d.price %></td>
                                            <td rowspan="<% d.rowspan %>" class="v-align-middle"><% d.amount | number %></td>
                                            <td rowspan="<% d.rowspan %>" class="v-align-middle"><% d.price_after_discount %></td>
                                            <td rowspan="<% d.rowspan %>" class="v-align-middle"><% d.amount_after_discount | number %></td>

                                            <td class="v-align-middle"><% c.expected_port %></td>
                                            <td class="v-align-middle"><% c.expected_time %></td>
                                        </tr>

                                        <tr ng-repeat="c in d.customers track by $index" ng-if="$index > 0">
                                            <td class="v-align-middle">
                                                <select class="form-control" ng-model="c.method" disabled>
                                                    <option value="">Chọn phương thức giao</option>
                                                    <option ng-repeat="m in shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="m in group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-300">
                                                <div ng-if="c.type == 1">
                                                    <% c.customer.code %>
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>

                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                    </div>
                                                </div>

                                                <div ng-if="c.type == 2">
                                                    <div ng-if="c.order_request">
                                                        <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                            - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                        </div>
                                                        <b>Tồn kho</b>
                                                    </div>
                                                    <b ng-if="!c.order_request">Tồn kho đặt bổ sung</b>
                                                </div>
                                            </td>

                                            <td class="v-align-middle">
                                                <% c.delivery_expected_time %>
                                            </td>

                                            <td class="v-align-middle">
                                                <% c.order_qty | number:0 %>
                                            </td>
                                            <td class="v-align-middle"><% c.qty %></td>

                                            <td class="v-align-middle"><% c.expected_port %></td>
                                            <td class="v-align-middle"><% c.expected_time %></td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr class="p-0 border-none" ng-repeat-end></tr>
                                        <tr ng-if="!form.products || !form.products.length">
                                            <td colspan="21">
                                                Chưa có hàng hóa
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>2. Khuyến mại</h4>
                            </div>
                            <div class="card-block mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-350">Hàng hóa</th>
                                            <th>Đơn vị</th>
                                            <th>Phương thức giao</th>
                                            <th>Nhóm cảng đến</th>
                                            <th>Ngày dự kiến giao</th>
                                            <th>Số lượng</th>
                                            <th>Đơn giá (<% form.currency %>)</th>
                                            <th>Thành tiền (<% form.currency %>)</th>
                                            <th>Đơn giá sau giảm (<% form.currency %>)</th>
                                            <th>Thành tiền sau giảm (<% form.currency %>)</th>
                                            <th>Bảo hành</th>
                                            <th>Ngày DK về cảng</th>
                                            <th>Ngày DK về kho</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.promotions">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td class="td-width-350">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV: </b><span><% product.product.name %></span></div>
                                                <div><b>Mã hàng: </b><span><% product.product.code %></span></div>
                                                <div><b>Model: </b><span><% product.model_name %></span></div>
                                                <div><b>Code đặt hàng: </b><span><% product.all_barcodes %></span></div>
                                                <div><b>Hãng sản xuất: </b><span><% product.product.manufacture.name %></span></div>
                                                <div><b>Xuất xứ: </b><span><% product.product.origin.name %></span></div>
                                            </td>
                                            <td><% product.unit_name %></td>
                                            <td class="td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.method" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>

                                            </td>
                                            <td class="td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td><% product.delivery_expected_time %></td>
                                            <td><% product.qty %></td>
                                            <td class="text-right"><% product.price %></td>
                                            <td class="text-right"><% product.amount | number %></td>
                                            <td class="text-right"><% product.price_after_discount %></td>
                                            <td class="text-right"><% product.amount_after_discount | number %></td>

                                            <td><% product.guarantee %></td>
                                            <td><% product.expected_port %></td>
                                            <td><% product.expected_time %></td>
                                        </tr>
                                        <tr ng-if="!form.promotions.length">
                                            <td colspan="9">Không có hàng khuyến mại</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>3. Chi phí</h4>
                            </div>
                            <div class="card-block mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Chi phí</th>
                                            <th>Giá trị  (<% form.currency %>)</th>
                                            <th>Giảm giá (<% form.currency %>)</th>
                                            <th>Giá trị sau giảm (<% form.currency %>)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% cost.name %></td>
                                            <td class="text-right"><% cost.root_value %></td>
                                            <td class="text-right"><% cost.discount_value %></td>
                                            <td class="text-right">
                                                <% cost.value | number:0 %>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="6">Không có chi phí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header">
                                <h4>4. Thông tin thanh toán</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng tiền hàng</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.total_product_cost | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right ">
                                        <b>Tổng chi phí</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.sum_cost | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng giảm giá</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right" ng-model="form.sale_invoice" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng giá trị PI</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.payed_cost | number %>" type="text" disabled />

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="giao_hang">
                                <div class="card-header d-flex">
                                    <h4>1. Giao hàng</h4>
                                </div>
                                <div class="card-block mb-5">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Thời gian giao </th>
                                                <th>ĐK giao hàng </th>
                                                <th>Địa chỉ lấy hàng </th>
                                                <th>Cảng đi </th>
                                                <th>Phương thức giao</th>
                                                <th>Nhóm cảng đến</th>
                                                <th class="space-normal">List hàng</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="e in form.deliveries">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% e.time %></td>
                                                <td>
                                                    <select class="form-control select2-dynamic" ng-model="e.condition_id" disabled>
                                                        <option value="">Chọn điều kiện</option>
                                                        <option ng-repeat="t in e.conditions" value="<% t.id %>" ng-selected="e.condition_id == t.id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>
                                                </td>
                                                <td><% e.address %></td>
                                                <td>
                                                    <select class="form-control select2-dynamic" ng-model="e.start_port_id" disabled>
                                                        <option value="">Chọn cảng</option>
                                                        <option ng-repeat="t in e.ports" value="<% t.id %>" ng-selected="e.start_port_id == t.id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control select2-dynamic" ng-model="e.method" disabled>
                                                        <option value="">Chọn phương thức</option>
                                                        <option ng-repeat="t in e.shipping_methods" value="<% t.id %>" ng-selected="e.method == t.id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control select2-dynamic" ng-model="e.group_end_port_id" disabled>
                                                        <option value="">Chọn phương thức</option>
                                                        <option ng-repeat="t in e.group_end_ports" value="<% t.id %>" ng-selected="e.group_end_port_id == t.id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>
                                                </td>
                                                <td class="v-align-middle">
                                                    <a href="#" ng-click="showListProducts(e)">Xem list hàng</a>
                                                </td>
                                            </tr>
                                            <tr ng-if="!form.deliveries.length">
                                                <td colspan="8">Không có lần giao hàng</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="card-header d-flex">
                                    <h4>2. Thanh toán</h4>
                                </div>
                                <div class="card-block mb-5">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>% thanh toán </th>
                                            <th>Số tiền thanh toán</th>
                                            <th>Hình thức thanh toán </th>
                                            <th>Thời điểm thanh toán </th>
                                            <th>Ghi chú</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="item in form.payments">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle"> <% item.percent %> </td>
                                            <td class="v-align-middle"> <% item.amount %> </td>
                                            <td class="v-align-middle">
                                                <select class="form-control" ng-model="item.payment_method" disabled>
                                                    <option value="">Chọn hình thức</option>
                                                    <option ng-repeat="m in form.payment_methods" ng-value="m" ng-selected="m == item.payment_method">
                                                        <% m %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle"><% item.payment_time %></td>
                                            <td class="v-align-middle"><% item.note %> </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                        </div>
                        <div class="tab-pane p-0 basic-table" id="giao_hang_nhanh">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-200">Người chịu phí  </th>
                                        <th class="td-width-300">Khách hàng  </th>
                                        <th class="space-normal">Chi phí theo khách hàng  </th>
                                        <th class="space-normal">File đính kèm  </th>
                                        <th class="td-width-300">Hàng hóa</th>
                                        <th>Phương thức giao hàng </th>
                                        <th class="space-normal">Tổng chi phí (<% form.currency %>)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="f in form.fast_deliveries">
                                        <td rowspan="<% f.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% f.rowspan %>" class="v-align-middle td-width-200">
                                            <% f.employee_code %> - <% f.employee_name %>
                                        </td>
                                        <td colspan="5" class="p-0"></td>
                                        <td rowspan="<% f.rowspan %>" class="v-align-middle text-right">
                                            <% f.amount | number:0 %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="c in f.customers">
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle td-width-300">
                                            <% c.customer_code %> - <% c.customer_name %>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle text-right" >
                                            <% c.amount %>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle" >
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="d-flex flex-column align-items-center" ng-if="c.attachment">
                                                    <div class="document-item">
                                                        <a href="<% c.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                        <a href="<% c.attachment %>" target="_blank" class="mt-1">File</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td colspan="2" class="p-0"></td>
                                    </tr>
                                    <tr ng-repeat="p in c.products">
                                        <td class="v-align-middle td-width-300">
                                            <% p.product_code %> - <% p.product_name %>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="p.method" disabled>
                                                <option value="">Chọn phương thức</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="p.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                    </tr>

                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>

                                    <tr ng-if="!form.fast_deliveries.length">
                                        <td colspan="9">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Duyệt</h4>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card-block">
                            <div class="form-group">
                                <label>Ghi chú duyệt</label>
                                <textarea class="form-control" ng-model="form.approver_comment" rows="3" {{ $object->canApprove() ? '' : 'disabled' }}></textarea>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.approver_comment[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card-block">
                            <div class="form-group">
                                <label>Ghi chú XNK</label>
                                <textarea class="form-control" ng-model="form.buyer_comment" rows="3" {{ $object->canReject() ? '' : 'disabled' }}></textarea>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.buyer_comment[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="modal fade" id="recommend_price" tabindex="-1" role="dialog" aria-labelledby="recommend_price" aria-hidden="true">
        <div class="modal-dialog modal-dialog-large">
            <div class="modal-content modal-content-large">
                <div class="modal-header">
                    <h4 id="listProductLable" class="semi-bold">Danh sách giá gần nhất</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body modal-body-large">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Số PI</th>
                            <th class="text-center v-align-middle">Ngày PI</th>
                            <th class="text-center v-align-middle">Đơn giá</th>
                            <th class="text-center v-align-middle">Đơn giá sau giảm</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="recommend in recommend_prices">
                            <td class="text-center"><% $index + 1 %></td>
                            <td>
                                <a target="_blank" href="/admin/orders/purchase_invoice/<% recommend.pi_id %>/show">
                                    <% recommend.pi_number %>
                                </a>
                            </td>
                            <td><% recommend.pi_date | toDate | date:'dd/MM/yyyy' %></td>
                            <td class="text-center"><% recommend.price | number %></td>
                            <td class="text-center"><% recommend.price_after_discount | number %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng</button>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="approve(1)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="approve(3)" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Không duyệt
            </button>
        @endif
        @if ($object->canReject())
            <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                Từ chối
            </button>
        @endif
        @if ($object->canEdit())
        <a class="btn btn-info btn-cons" href="{{ route('purchaseInvoice.edit', $object->id) }}">
            <i class="fa fa-pencil"></i>
            Sửa
        </a>
        @endIf
        @if (isset($object) && ($object->status == 1))
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Cập nhật File
        </button>
        @endif
        <a href="{{ route('purchaseInvoice.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>

    @include('partials.modals.searchProduct')
    <div class="modal fade" id="delivery_list_products" tabindex="-1" role="dialog" aria-labelledby="listProductLable" aria-hidden="true">
        <div class="modal-dialog modal-dialog-large">
            <div class="modal-content modal-content-large">
                <div class="modal-header">
                    <h4 id="listProductLable" class="semi-bold">Danh sách hàng hóa</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body modal-body-large">
                    <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                        <thead>
                            <tr>
                                <th class="text-center v-align-middle">STT</th>
                                <th class="text-center v-align-middle td-width-300">Tên hàng hóa</th>
                                <th class="text-center v-align-middle">Mã</th>
                                <th class="text-center v-align-middle">Model</th>
                                <th class="text-center v-align-middle">Code đặt hàng</th>
                                <th class="text-center v-align-middle">Xuất xứ</th>
                                <th class="text-center v-align-middle">Đơn vị</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in delivery_list_products">
                                <td class="text-center"><% $index + 1 %></td>
                                <td class="td-width-300">
                                    <span><% product.english_name %></span>
                                    <div><b>Tên TV: </b><span class="text-danger"><% product.product_name %></span></div>
                                </td>
                                <td><% product.product_code %></td>
                                <td><% product.model_name %></td>
                                <td><% product.all_barcodes %></td>
                                <td><% product.origin_name %></td>
                                <td><% product.unit_name %></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.PurchaseInvoice')

<script>
app.controller('Order', function($scope, $sce) {
    $scope.form = new PurchaseInvoice(@json($data), {mode: 'show', scope: $scope});
    $scope.loading = {};
    $scope.languages = languages;
    $scope.form.lang = 'en';
    $scope.form.export_type = '1';
    $scope.form.auto_fill_price = false;
    $scope.form.priceOfProducts();

    $scope.reject = function(status) {
        let data = {
            buyer_comment: $scope.form.buyer_comment,
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('purchaseInvoice.reject', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('purchaseInvoice.index', ['_type' => 'xnk']) }}";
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

    $scope.approve = function(status) {
        if (!$scope.form.validateQtyArrived()) {
            return false;
        }

        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.form.fast_deliveries.forEach(function (employee, indexEmployee) {
            employee.customers.forEach(function (customer, indexCustomer) {
                if (customer._file_name) data.append(`fast_deliveries[${indexEmployee}]['customers'][${indexCustomer}][attachment]`, $('#fast_delivery_document' + indexEmployee + indexCustomer).get(0).files[0]);
            })
        });
        Object.keys($scope.addition_attachments).forEach((key) => {
            const file = $(`#document` + key).get(0).files[0];
            data.append(`attachments[]`, file);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('purchaseInvoice.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('purchaseInvoice.index', ['_type' => 'for-approve']) }}";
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

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = {status: status};
        data = jsonToFormData(data);
        Object.keys($scope.addition_attachments).forEach((key) => {
            const file = $(`#document` + key).get(0).files[0];
            data.append(`attachments[]`, file);
        });

        $.ajax({
            type: 'POST',
            url: "{{ route('purchaseInvoice.updateFile', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('purchaseInvoice.index') }}?_type=all";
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


    $scope.cancel = function() {
        swal({
            title: "Hủy yêu cầu đặt hàng này",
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
                    type: 'PUT',
                    url: "{{ route('orderSummary2.cancel', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },

                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('orderSummary2.index') }}?type=all";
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

    @include('orders.purchase_invoice.formJs')
    $scope.updateStock($scope.form);

    $scope.updateContractQty = function(product) {
        if (!product.update_contract_qty) return product.update_contract = false;
        swal({
            title: "Bạn chắc chắn muốn cập nhật số lượng lập hợp đồng!",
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
                sendRequest({
                    type: 'POST',
                    url: "{{ route('orderSummary2.updatePromotionContractQty') }}",
                    data: {
                        promotion_id: product.id
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            product.contract_qty = response.data.contract_qty;
                            product.update_contract = false;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            } else {
                product.update_contract = false;
                $scope.$applyAsync();
            }
        })
    }


    $scope.updateArrivedQty = function(product) {
        if (!product.update_arrived_qty) return product.update_arrived = false;
        swal({
            title: "Bạn chắc chắn muốn cập nhật số lượng đã về!",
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
                sendRequest({
                    type: 'POST',
                    url: "{{ route('orderSummary2.updatePromotionArrivedQty') }}",
                    data: {
                        promotion_id: product.id,
                        qty: product.update_arrived_qty
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            product.arrived_qty = response.data.arrived_qty;
                            product.update_arrived = false;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            } else {
                product.update_arrived = false;
                $scope.$applyAsync();
            }
        })
    }

    $scope.updateContractQty = function(product) {
        if (!product.update_contract_qty) return product.update_contract = false;
        swal({
            title: "Bạn chắc chắn muốn cập nhật số lượng đã lập hợp đồng!",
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
                sendRequest({
                    type: 'POST',
                    url: "{{ route('orderSummary2.updatePromotionContractQty') }}",
                    data: {
                        promotion_id: product.id,
                        qty: product.update_contract_qty
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            product.contract_qty = response.data.contract_qty;
                            product.update_contract = false;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            } else {
                product.update_contract = false;
                $scope.$applyAsync();
            }
        })
    }

    $scope.updateEnglishProduct = function(product) {
        if (!product.update_english_name) return product.update_product = false;
        swal({
            title: "Bạn chắc chắn muốn lưu tên này!",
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
                sendRequest({
                    type: 'POST',
                    url: "/admin/products/" + product.product_id + "/updateEnglishName",
                    data: {
                        english_name: product.update_english_name
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            product.english_name = response.data.english_name;
                            product.product_name = response.data.english_name;
                            product.update_product = false;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            } else {
                product.update_product = false;
                $scope.$applyAsync();
            }
        })
    }


})
</script>
@endsection
