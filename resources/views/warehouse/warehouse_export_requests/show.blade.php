@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu đề nghị xuất kho: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row" ng-if="form.type != 9 && form.type != 10">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4><% form.type_name %></h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3" ng-if="form.type == 18">
                            <div class="form-group">
                                <label class="form-label required-label">Loại xuất <span class="text-danger">(*)</span></label>
                                <select class="form-control select2" ng-model="form.type" disabled>
                                    <option value="">Loại yêu cầu</option>
                                    <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                        <% type.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                            </div>
                        </div>
                        <div ng-class="{'col-md-3': form.type == 18, 'col-md-4': form.type != 18}">
                            <div class="form-group">
                                <label class="form-label required-label">Phiếu yêu cầu xuất hàng <span class="text-danger">(*)</span></label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/product_export_requests/<% form.parent.id %>/show"
                                        target="_blank">
                                        <% form.parent.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div ng-class="{'col-md-3': form.type == 18, 'col-md-4': form.type != 18}">
                            <div class="form-group">
                                <label>Người yêu cầu</label>
                                <input type="text" class="form-control" value="<% form.parent.employee_create.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div ng-if="form.type == 18" ng-class="{'col-md-3': form.type == 18, 'col-md-4': form.type != 18}">
                            <div class="form-group">
                                <label class="form-label">Kho xuất <span class="text-danger">(*)</span></label>
                                <input type="text" class="form-control" value="<% form.warehouse.code + ' - ' + form.warehouse.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 18">
                            <div class="form-group">
                            <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['note']">
                                    <strong><% errors['note'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 18">
                            <div class="form-group custom-group">

                                <label class="form-label">File đính kèm: </label>

                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                            </div>
                        </div>
                        <!-- <div class="col-md-6">
                            <div class="form-group"><b>Ngày lập:</b> <% form.created_time %></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><b>Người lập:</b> <% form.creator %></div>
                        </div> -->
                    </div>
                    <div class="row" ng-if="form.has_contract">
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Hợp đồng: </b><span ng-if="form.parent.contract.link" ng-bind-html="trustAsHtml(form.parent.contract.link)"></span><span ng-if="form.parent.firm_contract.link" ng-bind-html="trustAsHtml(form.parent.firm_contract.link)"></span><span ng-if="form.parent.wr_service_contract.link" ng-bind-html="trustAsHtml(form.parent.wr_service_contract.link)"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.has_customer">
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Mã khách hàng: </b><% form.customer.code || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Khách hàng: </b><% form.customer_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.customer_type == 2">
                            <div class="form-group">
                                <b>Người liên hệ: </b><% form.customer_contact_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.customer_type == 2">
                            <div class="form-group">
                                <b>Điện thoại liên hệ: </b><% form.customer_contact_phone || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Địa chỉ giao hàng: </b><% form.delivery_place || '_____' %>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row" ng-if="form.type != 18">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Kho xuất</label>
                                <input type="text" class="form-control" value="<% form.warehouse.code + ' - ' + form.warehouse.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.is_warehouse_transfer">
                            <div class="form-group">
                                <label class="form-label">Kho nhập</label>
                                <input type="text" class="form-control" value="<% form.import_warehouse.code + ' - ' + form.import_warehouse.name %>" disabled>
                            </div>
                        </div>
						<div class="col-md-6" ng-if="form.type == 12">
							<div class="form-group">
								<label class="form-label">Khách hàng</label>
								<input class="form-control" value="<% form.customer_name %>" disabled>
							</div>
						</div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label"></label>
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" ng-checked="form.bear_the_shipping == 1"
                                               id="bear_the_shipping" ng-model="form.bear_the_shipping" disabled>
                                        <label class="border-checkbox-label m-0" for="bear_the_shipping">KD chịu vận chuyển</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <b>Ghi chú: </b><% form.note || '_____' %>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                               ng-class="{'active': form.active_product == $index}" >
                                <% tab.name %>
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#phu_kien" role="tab" aria-expanded="false">
                                Phụ kiện đi kèm
                            </a>
                        </li> -->
                        <li class="nav-item" ng-if="form.type != 18">
                            <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                                Danh sách tổng hợp
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Thương hiệu</th>
                                        <th>SL đề nghị</th>
                                        <th>Đơn vị tính</th>
                                        <th>Đơn giá</th>
                                        <th>Thành tiền</th>
                                        <th>Hình ảnh tham khảo</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_export}">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle"><% product.product_name %></td>
                                            <td class="v-align-middle"><% product.model_name %></td>
                                            <td class="v-align-middle"><% product.code %></td>
                                            <td class="v-align-middle"><% product.brand_name %></td>
                                            <td class="v-align-middle text-center">
                                                <% product.qty %>
                                            </td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="v-align-middle text-right"><% product.price | numberOrHyphen %></td>
                                            <td class="v-align-middle text-right"><% product.total_amount | numberOrHyphen %></td>
                                            <td class="text-center">
                                                <img width="50" height="50" ng-src="<% product.avatar %>">
                                            </td>
                                        </tr>

                                        <tr ng-if="form.products.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-center"><b><% form.sum_qty | numberOrHyphen %></b></td>
                                            <td colspan="2"></td>
                                            <td class="text-right"><b><% form.sum_amount | numberOrHyphen %></b></td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Thương hiệu</th>
                                        <th>SL đề nghị</th>
                                        <th>Đơn vị tính</th>
                                        <th>Đơn giá</th>
                                        <th>Thành tiền</th>
                                        <th>Hình ảnh tham khảo</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="product in tab.products" ng-class="{'disabled': !product.need_export}">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td class="v-align-middle"><% product.contract_product.product_name %></td>
                                        <td class="v-align-middle"><% product.contract_product.model_name %></td>
                                        <td class="v-align-middle"><% product.contract_product.code %></td>
                                        <td class="v-align-middle"><% product.contract_product.brand_name %></td>
                                        <td class="v-align-middle text-center">
                                            <% product.qty | numberOrHyphen %>
                                        </td>
                                        <td class="v-align-middle"><% product.contract_product.unit_name %></td>
                                        <td class="v-align-middle text-right"><% product.contract_product.price | numberOrHyphen %></td>
                                        <td class="v-align-middle text-right"><% product.total_amount | numberOrHyphen %></td>
                                        <td class="text-center">
                                            <img width="50" height="50" ng-src="<% product.contract_product.avatar %>">
                                        </td>
                                    </tr>
                                    <tr ng-if="tab.products.length">
                                        <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-center"><b><% tab.sum_qty | numberOrHyphen %></b></td>
                                        <td colspan="2"></td>
                                        <td class="text-right"><b><% tab.sum_amount | numberOrHyphen %></b></td>
                                        <td colspan="2"></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="phu_kien">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Hàng hóa</th>
                                        <th style="min-width: 250px">Tên phụ kiện</th>
                                        <th>Mã phụ kiện</th>
                                        <th>Đơn vị tính</th>
                                        <th>Yêu cầu xuất</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products" ng-if="product.accessories.length">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.product_name %></td>
                                            <td colspan="4" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat="a in product.accessories">
                                            <td><% a.name || a.product_name %></td>
                                            <td><% a.code %></td>
                                            <td><% a.unit_name %></td>
                                            <td><% a.qty %></td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="!form.has_accessories">
                                            <td colspan="6">Không có phụ kiện</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tong_hop">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên hàng hóa</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Đơn vị tính</th>
                                        <th>Yêu cầu xuất</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="p in form.all_products">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% p.product_name %></td>
                                            <td><% p.code %></td>
                                            <td><% p.unit_name %></td>
                                            <td class="text-center"><% p.qty | numberOrHyphen %></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" ng-if="form.comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row" ng-if="form.type == 9">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4><% form.type_name %></h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phiếu yêu cầu xuất ghép</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/warehouse/join_export_requests/<% form.join_export_request.id %>/show">
                                        <% form.join_export_request.code %>
                                    </a>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.join_export_request_id">
                                    <strong><% errors.join_export_request_id[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho xuất</label>
                                <input type="text" class="form-control" value="<% form.warehouse.code + ' - ' + form.warehouse.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                            <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                                Danh sách tổng hợp
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Hàng cần ghép</th>
                                        <th rowspan="2">Cần</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th colspan="2">Công thức</th>
                                    </tr>
                                    <tr>
                                        <th>Nguyên vật liệu</th>
                                        <th>Số lượng</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.join_export_request.products">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <div><% product.product_name %></div>
                                                <b>Model: </b> <% product.model_name %><br>
                                                <b>Mã: </b> <% product.code %><br>
                                                <b>Thương hiệu: </b> <% product.brand_name %><br>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle text-center">
                                                <% product.qty | numberOrHyphen %>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <% product.unit_name %>
                                            </td>
                                            <td colspan="2" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat="rp in product.recipe_products">
                                            <td>
                                                <div><% rp.product_name || rp.product.name %></div>
                                                <b>Model: </b> <% rp.model_name || rp.model.name %><br>
                                                <b>Mã: </b> <% rp.code %><br>
                                            </td>
                                            <td>
                                                <% rp.qty %>
                                                <% rp.unit_name %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tong_hop">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên hàng hóa</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Đơn vị tính</th>
                                        <th>Yêu cầu xuất</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="p in form.products">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% p.product_name %></td>
                                            <td><% p.code %></td>
                                            <td><% p.unit_name %></td>
                                            <td class="text-center"><% p.qty %></td>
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

    <div class="row" ng-if="form.type == 10">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4><% form.type_name %></h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phiếu yêu cầu xuất tách</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/warehouse/split_export_requests/<% form.split_export_request.id %>/show">
                                        <% form.split_export_request.code %>
                                    </a>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.split_export_request_id">
                                    <strong><% errors.split_export_request_id[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho xuất</label>
                                <input type="text" class="form-control" value="<% form.warehouse.code + ' - ' + form.warehouse.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                            <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                                Danh sách tổng hợp sau khi tách
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Hàng cần tách</th>
                                        <th rowspan="2">Cần</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th colspan="2">Công thức</th>
                                    </tr>
                                    <tr>
                                        <th>Nguyên vật liệu</th>
                                        <th>Số lượng</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.split_export_request.products">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <div><% product.product_name %></div>
                                                <b>Model: </b> <% product.model_name %><br>
                                                <b>Mã: </b> <% product.code %><br>
                                                <b>Thương hiệu: </b> <% product.brand_name %><br>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle text-center">
                                                <% product.qty | numberOrHyphen %>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <% product.unit_name %>
                                            </td>
                                            <td colspan="2" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat="rp in product.recipe_products">
                                            <td>
                                                <div><% rp.product_name || rp.product.name %></div>
                                                <b>Model: </b> <% rp.model_name || rp.model.name %><br>
                                                <b>Mã: </b> <% rp.code %><br>
                                            </td>
                                            <td>
                                                <% rp.qty %>
                                                <% rp.unit_name %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tong_hop">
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
                                        <tr ng-repeat="p in form.split_export_request.all_products">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% p.product_name %></td>
                                            <td><% p.code %></td>
                                            <td><% p.unit_name %></td>
                                            <td class="text-center"><% p.qty | numberOrHyphen %></td>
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
    <hr>
    <div class="text-right">
		@if ($req->canDeny())
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
            <i class="fa fa-times"></i> Không duyệt
        </a>
		@endIf
        @if ($req->canApprove())
        <a href="{{ route('warehouseExport.create') }}?warehouse_export_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu xuất kho
        </a>
        @endIf
        @if ($req->canCreateTransfer())
        <a href="{{ route('warehouseTransfer.create') }}?warehouse_export_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu điều chuyển kho
        </a>
        @endIf
        <a href="{{ route('warehouseExportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>

    <div class="modal fade" id="denyRequest" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Ghi chú duyệt</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <textarea rows="3" class="form-control" ng-model="comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-click="deny()" ng-disabled="loading.deny">
                        <i ng-if="!loading.deny" class="fa fa-save"></i>
                        <i ng-if="loading.deny" class="fa fa-spinner fa-spin"></i>
                        Xác nhận
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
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
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

@include('partials.classes.warehouse.SplitExportRequestProductRecipe')
@include('partials.classes.warehouse.SplitExportRequestProduct')
@include('partials.classes.warehouse.SplitExportRequest')
@include('partials.classes.warehouse.JoinExportRequestProductRecipe')
@include('partials.classes.warehouse.JoinExportRequestProduct')
@include('partials.classes.warehouse.JoinExportRequest')
@include('partials.classes.warehouse.WarehouseExportRequestDetail')
@include('partials.classes.warehouse.WarehouseExportRequestAccessory')
@include('partials.classes.warehouse.WarehouseExportRequestDetailAccounting')
@include('partials.classes.warehouse.WarehouseExportRequestTabProduct')
@include('partials.classes.warehouse.WarehouseExportRequestTab')
@include('partials.classes.warehouse.WarehouseExportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = EXPORT_TYPES;
    $scope.form = new WarehouseExportRequest(@json($data), {mode: 'show', scope: $scope});
    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect());
    @include('warehouse.warehouse_export_requests.formJs')
    $scope.updateStock($scope.form);

    $scope.loading = {};

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseExportRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseExportRequest.forWarehouse') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.deny = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
