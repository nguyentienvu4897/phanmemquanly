@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
@if ($object->canApprove())
Tiếp nhận yêu cầu đặt hàng số: {{$object->code}}
@else
Chi tiết yêu cầu đặt hàng {{$object->code}}
@endif
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-block">
                    @if ($object->canApprove())
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người đặt hàng</label>
                                <input class="form-control" type="text" ng-model="form.creator" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Phòng đặt hàng</label>
                                <input class="form-control" type="text" ng-value="form.employee_create.info.department.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày nhận đơn</label>
                                <input class="form-control" type="text" value="<% form.received_time | toDate | date:'dd/MM/yyyy' %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Thương hiệu</label>
                                <input class="form-control" type="text" value="<% form.brand.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Hãng sản xuất</label>
                                <input class="form-control" type="text" value="<% form.manufacture.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" type="text" value="<% form.note || '_____' %>" disabled>
                            </div>
                        </div>
                    </div>
                    @elseif ($object->canDepartmentApprove())
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người đặt hàng</label>
                                <input class="form-control" type="text" value="<% form.creator %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày lập</label>
                                <input class="form-control" type="text" value="<% form.created_at %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Công ty tiếp nhận</label>
                                <input class="form-control" type="text" value="<% form.send_company.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người nhận đơn</label>
                                <input class="form-control" type="text" value="<% form.approver.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người mua hàng</label>
                                <input class="form-control" type="text" value="<% form.buyer.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Thương hiệu</label>
                                <input class="form-control" type="text" value="<% form.brand.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Hãng sản xuất</label>
                                <input class="form-control" type="text" value="<% form.manufacture.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" type="text" value="<% form.note || '_____' %>" disabled>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người đặt hàng</label>
                                <input class="form-control" type="text" value="<% form.creator %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Phòng đặt hàng</label>
                                <input class="form-control" type="text" value="<% form.employee_create.info.department.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Công ty tiếp nhận</label>
                                <input class="form-control" type="text" value="<% form.send_company.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người nhận đơn</label>
                                <input class="form-control" type="text" value="<% form.approver.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Người mua hàng</label>
                                <input class="form-control" type="text" value="<% form.buyer.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Thương hiệu</label>
                                <input class="form-control" type="text" value="<% form.brand.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Hãng sản xuất</label>
                                <input class="form-control" type="text" value="<% form.manufacture.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày nhận đơn</label>
                                <input class="form-control" type="text" value="<% form.received_time | toDate | date:'dd/MM/yyyy' %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày duyệt đơn</label>
                                <input class="form-control" type="text" value="<% form.approved_time | toDate | date:'dd/MM/yyyy' %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" type="text" value="<% form.note || '_____' %>" disabled>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <div style="width:180px" class="ml-auto mr-2">
                        <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form)">
                            <option value="">Xem tồn</option>
                            <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                                <% w.name %>
                            </option>
                        </select>
                    </div>
                </div>

                @if ($object->status == \App\Model\Order\RootOrderRequest::DA_DUYET)
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12 p-b-15">
                                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#hang_hoa_goc"
                                           role="tab" aria-expanded="true">Hàng hóa yêu cầu</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa_tach" role="tab"
                                           aria-expanded="false">
                                            Hàng hóa chốt đi mua
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" id="hang_hoa_goc">
                                        <div class="table-responsive basic-table">
                                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                                <thead>
                                                <tr>
                                                    <th rowspan="2">STT</th>
                                                    <th class="td-width-300" rowspan="2">Tên hàng hóa</th>
                                                    <th rowspan="2" class="space-normal">ĐVT</th>
                                                    <th colspan="2" class="space-normal">Khách hàng <span class="text-danger">(*)</span></th>
                                                    <th rowspan="2" class="space-normal">SL đặt</th>
                                                    <th rowspan="2" class="space-normal">Giá niêm yết</th>
                                                    <th rowspan="2" class="space-normal">Tồn bán được</th>
                                                    <th rowspan="2" class="space-normal">Tồn kho đang về</th>
                                                    <th rowspan="2" class="space-normal">SL tối thiểu đặt mua</th>
                                                </tr>
                                                <tr>
                                                    <th class="td-width-300">Khách hàng</th>
                                                    <th class="space-normal">SL yêu cầu</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat-start="product in form.root_products">
                                                    <td rowspan="<% product.root_rowspan %>"><% $index + 1 %></td>
                                                    <td class="td-width-300" rowspan="<% product.root_rowspan %>">
                                                        <div><b><% product.product_name %></b></div>
                                                        <div><b>Mã hàng: </b><% product.code %></div>
                                                        <div><b>Model: </b> <% product.model_name %></div>
                                                        <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                                        <div ng-if="product.product_note">
                                                            <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                                        </div>
                                                        <div ng-if="product.note">
                                                            <b>Ghi chú: </b><% product.note %>
                                                        </div>

                                                        <div ng-if="product.comment">
                                                            <b>Ghi chú duyệt: </b><% product.comment %>
                                                        </div>
                                                    </td>
                                                    <td rowspan="<% product.root_rowspan %>"><% product.unit_name %></td>
                                                    <td colspan="2" class="p-0 border-none"></td>
                                                    <td class="v-align-middle text-right" rowspan="<% product.root_rowspan %>"><% product.sum_root_request_qty %></td>
                                                    <td class="v-align-middle text-right" rowspan="<% product.root_rowspan %>"class="v-align-middle text-right"><% product.price | number %></td>
                                                    <td rowspan="<% product.root_rowspan %>" class="v-align-middle text-right">
                                                        <% product.display_in_stock || '-' %>
                                                    </td>
                                                    <td class="v-align-middle text-right" rowspan="<% product.root_rowspan %>">
                                                        <span class="stock-incoming text-info cursor-pointer"><% product.display_stock_incoming || '-' %></span>
                                                        <div class="stock-incoming-detail d-none">
                                                            <div><b>PI: </b><% product.stock_incoming_pi | number %></div>
                                                            <div><b>Hợp đồng: </b><% product.stock_incoming_contract | number %></div>
                                                            <div><b>Invoice: </b><% product.stock_incoming_invoice | number %></div>
                                                            <div><b>Phiếu báo hàng về: </b><% product.stock_incoming_product_arrived_notify | number %></div>
                                                            <div><b>Đang nhập kho: </b><% product.stock_incoming_warehouse | number %></div>
                                                        </div>
                                                    </td>
                                                    <td rowspan="<% product.root_rowspan %>" class="v-align-middle text-right">
                                                        <% product.display_min_buy_qty || '-' %>
                                                    </td>
                                                </tr>
                                                <tr ng-repeat="c in product.root_customers">
                                                    <td>
                                                        <div><% c.customer_name %></div>
                                                        <div><b>Ngày cần: </b><% c.date_needed %></div>
                                                        <div ng-if="c.note"><b>Ghi chú: </b><% c.note %></div>
                                                    </td>
                                                    <td class="v-align-middle text-right"><% c.root_request_qty %></td>
                                                </tr>
                                                <tr ng-if="product.root_order_company_request_qty != 0">
                                                    <td><b>Đặt tồn kho</b></td>
                                                    <td class="v-align-middle text-right"><% product.root_order_company_request_qty | number:0 %></td>
                                                </tr>
                                                <tr ng-repeat-end></tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0 active" id="hang_hoa_tach">
                                        <div class="table-responsive basic-table">
                                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                                <thead>
                                                <tr>
                                                    <th rowspan="2">STT</th>
                                                    <th class="td-width-300" rowspan="2">Tên hàng hóa</th>
                                                    <th class="space-normal" rowspan="2">ĐVT</th>
                                                    <th class="td-width-200" rowspan="2">Loại đặt hàng</th>
                                                    <th class="td-width-200" rowspan="2">Luồng</th>
                                                    <th colspan="3" class="text-center space-normal">Khách hàng</th>
                                                    <th class="space-normal" rowspan="2">Tổng SL đặt</th>
                                                    <th class="space-normal" rowspan="2">Giá niêm yết</th>
                                                    <th class="space-normal" rowspan="2">Tồn bán được</th>
                                                    <th class="space-normal" rowspan="2">Tồn kho đang về</th>
                                                    <th class="space-normal" rowspan="2">SL tối thiểu đặt mua</th>
                                                </tr>
                                                <tr>
                                                    <th class="td-width-300">Khách hàng</th>
                                                    <th class="space-normal">SL yêu cầu</th>
                                                    <th class="space-normal">SL duyệt</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat-start="product in form.products">
                                                    <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                                    <td class="td-width-300"  rowspan="<% product.rowspan %>">
                                                        <div><b><% product.product_name %></b></div>
                                                        <div><b>Mã hàng: </b><% product.code %></div>
                                                        <div><b>Model: </b> <% product.model_name %></div>
                                                        <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                                        <div ng-if="product.splited.length > 0">
                                                            <p class="m-0 text-info">Được tách ra từ:</p>
                                                            <div ng-repeat="split in product.splited">
                                                                <b><% split.product_code %> - <% split.product_name %>:</b> <% split.qty %>
                                                            </div>
                                                        </div>
                                                        <div ng-if="product.product_note">
                                                            <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                                        </div>
                                                        <div ng-if="product.note">
                                                            <b>Ghi chú: </b><% product.note %>
                                                        </div>

                                                        <div ng-if="product.comment">
                                                            <b>Ghi chú duyệt: </b><% product.comment %>
                                                        </div>
                                                    </td>
                                                    <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>

                                                    <td class="td-width-200" rowspan="<% product.rowspan %>">
                                                        <div ng-if="product.sum_qty > 0">
                                                            <select class="form-control" ng-model="product.type_order_request" disabled>
                                                                <option value="">Chọn loại đặt hàng</option>
                                                                <option ng-repeat="t in type_order_requests"  ng-value="t.id" ng-selected="product.type_order_request == t.id">
                                                                    <% t.name %>
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <span ng-if="product.sum_qty == 0" class="text-danger">Đã Hủy</span>
                                                    </td>
                                                    <td class="td-width-200" rowspan="<% product.rowspan %>">
                                                        <div ng-if="product.sum_qty > 0">
                                                            <div ng-if="product.type_order_request == 1 || product.type_order_request == 2 || product.type_order_request == 3">
                                                                <% product.notification_orderable.employee_create.info.fullname %> - <% product.notification_orderable.brand.name %> - <% product.notification_orderable.manufacture ? product.notification_orderable.manufacture.name : '' %> - <% product.notification_orderable.expired_date | date:'dd/MM/yyyy' %>
                                                            </div>
                                                            <div  ng-if="product.type_order_request == 4">
                                                                <span>Phiếu đặt hàng: </span>
                                                                <span ng-bind-html="trustAsHtml(product.root_order_request_switch_code_link)"></span>
                                                            </div>
                                                            <div ng-if="product.type_order_request == 5">
                                                                <span><% product.stock_entry_flowable_type_name %>:</span>
                                                                <span ng-bind-html="trustAsHtml(product.stock_entry_flowable_code_link)"></span>
                                                            </div>
                                                        </div>
                                                        <span ng-if="product.sum_qty == 0" class="text-danger">Đã Hủy</span>
                                                    </td>

                                                    <td colspan="3" class="p-0 border-none"></td>

                                                    <td rowspan="<% product.rowspan %>" class="v-align-middle text-right">
                                                        <span ng-if="product.sum_qty > 0"><% product.sum_qty %></span>
                                                        <span ng-if="product.sum_qty == 0" class="text-danger">Đã Hủy</span>
                                                    </td>

                                                    <td rowspan="<% product.rowspan %>" class="v-align-middle text-right"><% product.price | number %></td>
                                                    <td rowspan="<% product.rowspan %>" class="v-align-middle text-right">
                                                        <% product.display_in_stock || '-' %>
                                                    </td>
                                                    <td rowspan="<% product.rowspan %>" class="v-align-middle text-right">
                                                        <span class="stock-incoming text-info cursor-pointer"><% product.display_stock_incoming || '-' %></span>
                                                        <div class="stock-incoming-detail d-none">
                                                            <div><b>PI: </b><% product.stock_incoming_pi | number %></div>
                                                            <div><b>Hợp đồng: </b><% product.stock_incoming_contract | number %></div>
                                                            <div><b>Invoice: </b><% product.stock_incoming_invoice | number %></div>
                                                            <div><b>Phiếu báo hàng về: </b><% product.stock_incoming_product_arrived_notify | number %></div>
                                                            <div><b>Đang nhập kho: </b><% product.stock_incoming_warehouse | number %></div>
                                                        </div>
                                                    </td>
                                                    <td rowspan="<% product.rowspan %>" class="v-align-middle text-right">
                                                        <% product.display_min_buy_qty || '-' %>
                                                    </td>
                                                </tr>
                                                <tr ng-repeat="c in product.customers" ng-class="{'adjusted': c.is_adjusted, 'disabled': c.status == 0}">
                                                    <td class="td-width-300">
                                                        <div><% c.customer_name %></div>
                                                        <div><b>Ngày cần: </b><% c.date_needed %></div>
                                                        <div ng-if="c.note"><b>Ghi chú: </b><% c.note %></div>
                                                        <div ng-if="c.comment"><b>Ghi chú duyệt: </b><% c.comment %></div>
                                                    </td>
                                                    <td class="v-align-middle text-right"><% c.request_qty %></td>
                                                    <td class="v-align-middle text-right"><% c.qty %></td>
                                                </tr>
                                                <tr ng-if="product.order_company_request_qty != 0">
                                                    <td class="v-align-middle"><b>Đặt tồn kho</b></td>
                                                    <td class="v-align-middle text-right"><% product.order_company_request_qty | number:0 %></td>
                                                    <td class="v-align-middle text-right"><% product.order_company_qty | number:0 %></td>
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
                @else
                <div class="card-block">
                    <div class="table-responsive basic-table">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th class="td-width-300" rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">ĐVT</th>
                                @if ($object->canApprove())
                                <th class="td-width-200" rowspan="2">Loại đặt hàng</th>
                                <th class="td-width-250" rowspan="2">Luồng</th>
                                @endif
                                @if ($object->canApprove())
                                <th colspan="3" class="text-center">Khách hàng</th>
                                @else
                                <th colspan="2" class="text-center">Khách hàng</th>
                                @endif
                                <th class="space-normal" rowspan="2">Tổng SL đặt</th>
                                <th class="space-normal" rowspan="2">Giá niêm yết</th>
                                <th class="space-normal" rowspan="2">Tồn bán được</th>
                                <th class="space-normal" rowspan="2">Tồn kho đang về</th>
                                <th class="space-normal" rowspan="2">SL tối thiểu đặt mua</th>
                            </tr>
                            <tr>
                                <th class="td-width-300">Khách hàng</th>
                                <th class="space-normal">SL</th>
                                @if ($object->canApprove())
                                <th class="td-width-75">SL duyệt</th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat-start="product in form.products">
                                <td class="v-align-middle" rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>" style="min-width:200px; max-width: 250px; white-space: normal;">
                                    <div><b><% product.product_name %></b></div>
                                    <div><b>Mã hàng: </b><% product.code %></div>
                                    <div><b>Model: </b> <% product.model_name %></div>
                                    <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                    @if ($object->canApprove())
                                        <button type="button" class="btn btn-link btn-mini d-block" ng-if="product.has_recipe" ng-click="showRecipe(product)">
                                            Đặt theo mã lẻ
                                        </button>
                                    @endif
                                        <div ng-if="product.product_note">
                                            <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                        </div>
                                        <div ng-if="product.note">
                                            <b>Ghi chú: </b><% product.note %>
                                        </div>
                                    @if ($object->canApprove())
                                        <button type="button" class="btn btn-link btn-mini d-block"
                                                ng-click="product.showNote = !product.showNote" title="<% product.comment %>">
                                            <i class="fa fa-pencil"></i> <% product.comment || "Ghi chú duyệt" %>
                                        </button>
                                        <input class="form-control" type="text" ng-if="product.showNote"
                                               ng-model="product.comment" ng-blur="product.showNote = false">
                                    @else
                                        <div ng-if="product.comment">
                                            <b>Ghi chú duyệt: </b><% product.comment %>
                                        </div>
                                    @endIf
                                </td>
                                <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>

                                @if ($object->canApprove())
                                    <td rowspan="<% product.rowspan %>" class="td-width-200" ng-if="form.status == 3">
                                        <div ng-if="product.sum_qty > 0">
                                            <select class="form-control" ng-model="product.type_order_request" ng-change="product.clearOrderNotification();product.autoFillTypeRequest($index);">
                                                <option value="">Chọn loại đặt hàng</option>
                                                <option ng-repeat="t in type_order_requests"  ng-value="t.id" ng-selected="product.type_order_request == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.'+$index+'.type_order_request'][0] %></strong>
                                            </span>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.'+$index+'.buy_employee'][0] %></strong>
                                            </span>
                                        </div>
                                        <span ng-if="product.sum_qty == 0" class="text-danger">Đã Hủy</span>
                                    </td>

                                    <td class="td-width-250" rowspan="<% product.rowspan %>">
                                        <div ng-if="product.sum_qty > 0">
                                            <select ng-change="product.autoFillNotification($index)" ng-if="form.status == 3 && product.type_order_request == 1" class="form-control select-order-notify<% $index %> td-width-250" ng-select2 ng-model="product.notification_orderable_id">
                                                <option value="">Chọn luồng mua</option>
                                                <option  ng-repeat="n in inland_notification_frees" value="<% n.id %>" ng-selected="product.notification_orderable_id == n.id">
                                                    <% n.brand.name %> - <% n.manufacture ? n.manufacture.name : '' %> - <% n.expired_date | date:'dd/MM/yyyy' %> - <% n.employee_create.info.fullname %>
                                                </option>
                                            </select>
                                            <select ng-change="product.autoFillNotification($index)" ng-if="form.status == 3 && product.type_order_request == 3" class="form-control select-order-notify<% $index %> td-width-250" ng-select2 ng-model="product.notification_orderable_id">
                                                <option value="">Chọn luồng mua</option>
                                                <option  ng-repeat="n in inland_notification_firms" value="<% n.id %>" ng-selected="product.notification_orderable_id == n.id">
                                                    <% n.brand.name %> - <% n.manufacture ? n.manufacture.name : '' %> - <% n.expired_date | date:'dd/MM/yyyy' %> - <% n.employee_create.info.fullname %>
                                                </option>
                                            </select>
                                            <select ng-change="product.autoFillNotification($index)" ng-if="form.status == 3 && product.type_order_request == 2" class="form-control select-order-notify<% $index %> td-width-250" ng-select2 ng-model="product.notification_orderable_id">
                                                <option value="">Chọn luồng mua</option>
                                                <option ng-repeat="n in notifications" value="<% n.id %>" ng-selected="product.notification_orderable_id == n.id">
                                                    <% n.brand.name %> - <% n.manufacture ? n.manufacture.name : '' %> - <% n.expired_date | date:'dd/MM/yyyy' %> - <% n.employee_create.info.fullname %>
                                                </option>
                                            </select>
                                            <div class="form-control" ng-if="form.status == 3 && (product.type_order_request == 5) && product.stock_entry_flowable_code_link">
                                                <span><% product.stock_entry_flowable_type_name %>:</span>
                                                <span ng-bind-html="trustAsHtml(product.stock_entry_flowable_code_link)"></span>
                                            </div>
                                        </div>


                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.'+ $index +'.notification_orderable_id'][0] %></strong>
                                            <strong><% errors['products.'+ $index +'.stock_entry_flowable_id'][0] %></strong>
                                        </span>

                                        <div ng-if="product.sum_qty > 0">
                                            <button ng-if="form.status == 3 && (product.type_order_request == 1 || product.type_order_request == 2 || product.type_order_request == 3)" type="button" ng-click="createOrderNotification($index)" class="btn btn-link btn-mini d-block text-left">
                                                <i class="fa fa-plus"></i> Thêm luồng mua
                                            </button>

                                            <button ng-if="form.status == 3 && (product.type_order_request == 5)" type="button" ng-click="product.showOrderCompany()" class="btn btn-link btn-mini d-block text-left">
                                                <i class="fa fa-plus"></i> Chọn luồng nhập tồn
                                            </button>
                                        </div>

                                        <span ng-if="product.sum_qty == 0" class="text-danger">Đã Hủy</span>
                                    </td>
                                @endif
                                @if ($object->canApprove())
                                <td colspan="3" class="p-0 border-none"></td>
                                @else
                                <td colspan="2" class="p-0 border-none"></td>
                                @endif
                                <td class="v-align-middle text-right" rowspan="<% product.rowspan %>">
                                    {{-- @if ($object->canDepartmentApprove()) --}}
                                    @if ($object->canApprove())
                                    <span ng-if="product.sum_qty > 0"><% product.sum_qty %></span>
                                    <span class="text-danger" ng-if="product.sum_qty == 0">Đã Hủy</span>
                                    @else
                                    <span><% product.sum_qty || product.sum_request_qty %></span>
                                    @endif
                                </td>

                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle">
                                    <% product.display_in_stock || '-' %>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                    <% product.display_stock_incoming || '-' %>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle">
                                    <% product.display_min_buy_qty || '-' %>
                                </td>
                            </tr>
                            <tr ng-repeat="c in product.customers">
                                <td class="td-width-300">
                                    <div><% c.customer_name %></div>
                                    <div><b>Ngày cần: </b><% c.date_needed %></div>
                                    <div ng-if="c.note"><b>Ghi chú: </b><% c.note %></div>
                                    @if ($object->canApprove())
                                    <button type="button" class="btn btn-link btn-mini d-block"
                                            ng-click="c.showNote = !c.showNote" title="<% c.comment %>">
                                        <i class="fa fa-pencil"></i> <% c.comment || "Ghi chú duyệt" %>
                                    </button>
                                    <input class="form-control" type="text" ng-if="c.showNote"
                                            ng-model="c.comment" ng-blur="c.showNote = false">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.comment'][0] %></strong>
                                    </span>
                                    @else
                                    <div ng-if="c.comment"><% c.comment %></div>
                                    @endif
                                </td>
                                <td class="v-align-middle text-right"><% c.request_qty %></td>
                                @if ($object->canApprove())
                                <td class="v-align-middle text-right">
                                    <input type="text" class="form-control" ng-model="c.qty" />
                                </td>
                                @endif
                            </tr>
                            <tr ng-if="product.order_company_request_qty != 0">
                                <td class="v-align-middle"><b>Đặt tồn kho</b></td>
                                <td class="v-align-middle text-right"><% product.order_company_request_qty | number:0 %></td>
                                @if ($object->canApprove())
                                <td class="v-align-middle text-right">
                                    <input type="text" class="form-control" ng-model="product.order_company_qty" />
                                </td>
                                @endif
                            </tr>
                            <tr ng-repeat-end></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
            @if ($object->canDepartmentApprove())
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
            @elseif ($object->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group" ng-if="form.department_approver_comment">
                        <label>Trưởng phòng duyệt</label>
                        <textarea class="form-control" rows="3" ng-model="form.department_approver_comment" disabled></textarea>
                    </div>
                    <div class="form-group">
                        <label>Phòng mua duyệt</label>
                        <textarea class="form-control" rows="3" ng-model="form.approver_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approver_comment">
                            <strong><% errors.approver_comment[0] %></strong>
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
                        <label>Phòng mua</label>
                        <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
                    </div>
                </div>
            </div>
            @endIf
        </div>
    </div>
    <hr>
    <div class="text-right">
        <a class="btn btn-primary btn-cons" href="{{route('rootOrderRequest.print', $object->id)}}" target="_blank">
            <i class="fa fa-print"></i>
            In
        </a>

        <a class="btn btn-primary btn-cons" href="{{route('rootOrderRequest.export', $object->id)}}">
            <i class="fa fa-file-excel-o"></i>
            Xuất excel
        </a>

        @if ($object->canDepartmentApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="submitDepartment(3)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Duyệt và gửi
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="submitDepartment(1)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
        <a href="{{ route('orderRequest2.forDepartmentApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @elseif ($object->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(4)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Kế hoạch mua hàng tiếp nhận
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
        <a href="{{ route('rootOrderRequest.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @else
        @if ($object->canEdit())
        <a href="{{ route('rootOrderRequest.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('rootOrderRequest.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @endIf



    </div>

    <div class="modal fade" id="recipeModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-large">
            <div class="modal-content modal-content-large">
                <div class="modal-header">
                    <h4 id="searchProductLabel" class="semi-bold"><% show_recipe.product_name %></h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body modal-body-large">
                    <div class="mb-2">Công thức 1 <% show_recipe.units[0].name %> <% show_recipe.product_name %>:</div>
                    <div ng-if="loading.recipe"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu</div>
                    <table class="table table-bordered no-more-tables table-head-border" ng-if="!loading.recipe">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Mã</th>
                            <th>SL</th>
                            <th>ĐVT</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="r in show_recipe.recipes">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% r.product_name %></td>
                            <td><% r.code %></td>
                            <td class="text-center"><% r.qty | number %></td>
                            <td><% r.units[0].name %></td>
                        </tr>
                        </tbody>
                    </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal" ng-click="addByRecipe(show_recipe)">
                        <i class="fa fa-check"></i> Đặt mã lẻ
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="create-order-notification" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" style="min-width: 1024px">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Tạo luồng mua</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">Nội dung</label>
                                <span class="text-danger">(*)</span>
                                <textarea ng-model="notification.details" ck-editor></textarea>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.details">
                                    <strong><% errors.details[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Ngày tạo: {{ date('d/m/Y') }}</label>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Người tạo: {{ Auth::user()->fullname }}</label>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Đặt cho thương hiệu</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-disabled="order_request || notification.id" ng-model="notification.brand_id">
                                    <option value="">Chọn thương hiệu</option>
                                    <option ng-repeat="m in brands" ng-value="m.id" ng-selected="notification.brand_id == m.id"><% m.name %></option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.brand_id">
                                    <strong><% errors.brand_id[0] %></strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hãng sản xuất</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-disabled="order_request || notification.id" ng-model="notification.manufacture_id">
                                    <option value="">Chọn hãng sản xuất</option>
                                    <option ng-repeat="m in manufactures" ng-value="m.id" ng-selected="notification.manufacture_id == m.id"><% m.name %></option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.manufacture_id">
                                    <strong><% errors.manufacture_id[0] %></strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Thời hạn</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group mb-0">
                                    <input class="form-control date" type="text" ng-model="notification.expired_date">
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.expired_date">
                                    <strong><% errors.expired_date[0] %></strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox"
                                               id="need_notification" ng-model="notification.need_notification">
                                        <label class="border-checkbox-label m-0" for="need_notification">Thông báo đến toàn công ty</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-click="storeOrderNotification()">
                            <i ng-if="loading.submitOrderNotify" class="fa fa-spinner fa-spin"></i>
                            <i ng-if="!loading.submitOrderNotify" class="fa fa-save"></i> Lưu
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </div>
        <!-- /.modal-dialog -->
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert2.min.js') }}"></script>

@include('partials.classes.order.RootOrderRequestProductDetail')
@include('partials.classes.order.RootOrderRequestProduct')
@include('partials.classes.order.RootOrderRequest')
@include('partials.classes.order.OrderNotification2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.toggle = true;
    $scope.form = new RootOrderRequest(@json($data), {mode: 'show', scope: $scope})
    $scope.root_order_request = @json($object);
    $scope.notifications = @json($notifications);
    $scope.inland_notification_frees = @json($inland_notification_news).filter(val => val.type == 1);
    $scope.inland_notification_firms = @json($inland_notification_news).filter(val => val.type == 2);

    $scope.notification = new OrderNotification2({
        need_notification: true
    });

    if ($scope.root_order_request) {
        $scope.notification.brand_id = $scope.root_order_request.brand_id;
        $scope.notification.manufacture_id = $scope.root_order_request.manufacture_id;
    }
    @include('orders.root_order_requests.formJs')
    $scope.submit = function(status) {
        let data = $scope.form.approve_submit_data;
        data.status = status;

        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('rootOrderRequest.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('rootOrderRequest.forApprover') }}";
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

    $scope.submitDepartment = function(status) {
        let data = {
            department_approver_comment: $scope.form.department_approver_comment,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('rootOrderRequest.departmentApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('rootOrderRequest.forApprover') }}";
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

    $scope.updateStock = function(form) {
        if (!form.products || !form.products.length) return;
        if (!form.stock_query) {
            form.products.forEach(val => {
                val.in_stock = 0;
                val.prepick_qty = 0;
                val.in_warehouse = 0;
            })
        } else {
            let data = {
                employee_id: {{Auth::user()->id}},
                products: form.products.map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id
                }))
            };
            let query = $scope.form.stock_query.split("-");
            data[query[0]] = query[1];
            sendRequest({
                type: 'POST',
                url: "{{ route('warehouseInfo.stockOfProducts') }}",
                data: data,
                success: function(response) {
                    if (response.success) {
                        form.updateInStock(response.data);
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }
    }

    $scope.updateStock($scope.form);

    // $scope.updatePrice = function(form) {
    //     if (!form.products || !form.products.length) return;
    //     sendRequest({
    //         type: 'POST',
    //         url: "{{ route('product.getPriceOfProducts') }}",
    //         data: {
    //             products: form.products.map(val => ({
    //                 product_id: val.product_id,
    //                 unit_id: val.unit_id,
    //             }))
    //         },
    //         success: function(response) {
    //             if (response.success) {
    //                 form.updatePrice(response.data);
    //             } else {
    //                 toastr.warning(response.message);
    //             }
    //         }
    //     }, $scope);
    // }
    // $scope.updatePrice($scope.form);



    $scope.productIndex = '';
    $scope.createOrderNotification = function (productIndex) {
        $('#create-order-notification').modal('show');
        $scope.notification.odetails = '';
        $scope.notification.expired_date = '';
        $scope.productIndex = productIndex;
    }

    $scope.storeOrderNotification = function () {
        $scope.loading.submitOrderNotify = true;
        let type_order_request = $scope.form.products[$scope.productIndex].type_order_request;

        let url = "{{ route('orderNotification2.store') }}";
        if (type_order_request == 1 || type_order_request == 3) {
            url = "{{ route('inlandOrderNotificationNew.store') }}";
        }
        let type = '';
        if (type_order_request == 1) type = 1;
        if (type_order_request == 3) type = 2;
        $.ajax({
            url: url,
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                ...$scope.notification.submit_data,
                is_root_order_request: 1,
                type: type
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    if (type_order_request == 2) {
                        $scope.notifications.push(response.data);
                    } else if (type_order_request == 1) {
                        $scope.inland_notification_frees.push(response.data);
                    } else {
                        $scope.inland_notification_firms.push(response.data);
                    }
                    $scope.form.products[$scope.productIndex].notification_orderable_id = response.data.id;
                    $scope.form.products[$scope.productIndex].autoFillNotification($scope.productIndex);
                    $('.select-order-notify'+$scope.productIndex).select2();
                    $('#create-order-notification').modal('hide');

                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submitOrderNotify = false;
                $scope.$applyAsync();
            }
        })
    }

    let popOverSettings = {
        placement: 'right',
        container: 'body',
        html: true,
        selector: '.stock-incoming',
        trigger: 'hover',
        content: function () {
            return $(this).next('.stock-incoming-detail').html();
        }
    }

    $('body').popover(popOverSettings);
    $scope.getDeputy();
})
</script>
@endsection
