@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu xuất hàng: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Loại yêu cầu</label>
                                <select class="form-control select2" ng-model="form.type" disabled>
                                    <option value="">Loại yêu cầu</option>
                                    <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                        <% type.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="xuat_thang" ng-model="form.is_export_direct" disabled>
                                    <label class="border-checkbox-label" for="xuat_thang">Xuất thẳng</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 7">
                            <div class="form-group">
                                <label>Gửi đến công ty</label>
                                <select class="form-control" ng-model="form.export_company_id" disabled>
                                    <option value="">Chọn công ty</option>
                                    <option ng-repeat="c in companies" value="<% c.id %>" ng-selected="form.export_company_id == c.id">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.type == 7">
                            <div class="form-group">
                                <label>Phiếu yêu cầu chuyển hàng</label>
                                <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                    <div ng-if="form.product_transfer_requests" ng-repeat="item in form.product_transfer_requests"
                                        class="m-1 px-2 py-1 btn btn-secondary">
                                        <a class="text-light" target="_blank" href="/admin/warehouse/product_transfer_requests/<% item.id %>/show"><% item.code %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.has_contract">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng / Đơn hàng</label>
                                <div class="form-control">
                                    <a href="<% form.contract_url %>" target="_blank"><% form.contract.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 11">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng dịch vụ</label>
                                <div class="form-control">
                                    <a href="/admin/sale/service_contracts/<% form.service_contract.id %>/show" target="_blank"><% form.service_contract.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 13">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng dự án</label>
                                <div class="form-control">
                                    <a href="/admin/sale/project_contracts/<% form.project_contract.id %>" target="_blank"><% form.project_contract.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 14 || form.type == 15">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng hãng</label>
                                <div class="form-control">
                                    <a href="/admin/sale/firm-contracts/<% form.firm_contract.id %>" target="_blank"><% form.firm_contract.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 16 || form.type == 17">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng SC - BH</label>
                                <div class="form-control">
                                    <a href="/admin/customer-care/warranty_repair_contracts/<% form.wr_service_contract.id %>/show" target="_blank"><% form.wr_service_contract.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 99">
                            <div class="form-group">
                                <label class="form-label">Ghi nhận chi phí HĐ</label>
                                <div class="form-control">
                                    <span ng-bind-html="trustAsHtml(form.contract_url)"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.is_return">
                            <div class="form-group">
                                <label class="form-label">Yêu cầu nhập hàng</label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/product_import_requests/<% form.product_import_request.id %>/show" target="_blank"><% form.product_import_request.code %></a>
                                </div>
                            </div>
                        </div>
						<div class="col-md-6" ng-if="form.type == 12">
							<div class="form-group">
								<label class="form-label">Khách hàng</label>
								<input type="text" class="form-control" ng-value="form.customer.fullname" disabled>
							</div>
						</div>
                    </div>
                    <div class="row">
                        <div class="col-md-6" ng-if="form.need_warehouse">
                            <div class="form-group">
                                <label class="form-label">Kho xuất</label>
                                <input type="text" class="form-control" value="<% form.warehouse.code %> - <% form.warehouse.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.need_warehouse_promo">
                            <div class="form-group">
                                <label class="form-label">Kho khuyến mại</label>
                                <input type="text" class="form-control" value="<% form.warehouse_promo.code %> - <% form.warehouse_promo.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.is_warehouse_transfer">
                            <label class="form-label">Kho nhập</label>
                            <select class="form-control" ng-model="form.import_warehouse_id" disabled>
                                <option ng-repeat="w in form.all_warehouses" value="<% w.id %>" ng-selected="form.import_warehouse_id == w.id">
                                    <% w.name %>
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6" ng-if="form.has_delivery">
                            <div class="form-group">
                                <label>Vận chuyển</label>
                                <select class="form-control" ng-model="form.transition_type" disabled>
                                    <option value="">Chọn đối tượng vận chuyển</option>
                                    <option ng-repeat="t in transition_types" value="<% t.id %>" ng-selected="t.id == form.transition_type">
                                        <% t.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.has_delivery && form.transition_type == 2">
                            <div class="form-group">
                                <label>Số km dự kiến</label>
                                <input type="number" class="form-control" ng-model="form.total_km_expected" disabled>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-center" ng-if="form.type != 18">
                            <div class="form-group">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="need_install" ng-model="form.need_install" disabled>
                                        <label class="border-checkbox-label m-0" for="need_install">Cần lắp đặt</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.install_plan_id">
                            <div class="form-group">
                                <label>Lịch lắp đặt</label>
                                <div class="form-control">
                                    <a href="/admin/tech/install_plans/<% form.install_plan_id %>/show" target="_blank">
                                        <% form.install_plan.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 8">
                            <div class="form-group">
                                <label class="form-label">Được gửi kèm phiếu</label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/product_export_requests/<% form.parent_request.id %>/show" target="_blank"><% form.parent_request.code %></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group"><b>Người lập:</b> <% form.creator %></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><b>Phòng ban:</b> <% form.employee_create.info.department.name %></div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.type == 3">
                        <div class="col-md-6">
                            <div class="form-group"><b>Ngày cần mượn:</b> <% form.expected_borrow_date %></div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group"><b>Ngày trả:</b> <% form.return_date %></div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.is_return">
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Nhà cung cấp: </b><% form.product_import_request.supplier.fullname %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Hợp đồng/đơn hàng mua: </b><% form.root_buy_contract.code %>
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
                                <b>Tên viết tắt: </b><% form.customer_unit || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>CMT/MST: </b><% form.identity_card_number || '_____' %>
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
                                <b>Điạ chỉ giao hàng: </b><% form.delivery_place || '_____' %>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <b>Ghi chú: </b><% form.note || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.documents && form.documents.length">
                            <div class="form-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>

                <div class="card-block" ng-if="form.is_return">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th rowspan="2">Số lượng nhập</th>
                            <th rowspan="2">Số lượng trả</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th rowspan="2">Đơn giá</th>
                            <th rowspan="2">Thành tiền</th>
                            <th colspan="2">VAT</th>
                            <th rowspan="2">Chi phí</th>
                        </tr>

                        <tr>
                            <th>%</th>
                            <th>Số tiền</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td class="text-center"><% product.imported_qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.qty | numberOrHyphen %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-right"><% product.allocated_price | numberOrHyphen %></td>
                                <td class="text-right"><% product.total_amount_allocated | numberOrHyphen %></td>
                                <td class="text-right"><% product.vat_percent | numberOrHyphen %></td>
                                <td class="text-right"><% product.vat_cost | numberOrHyphen %></td>
                                <td class="text-right"><% product.total_inland_cost | numberOrHyphen %></td>
                            </tr>
                            <tr ng-if="form.vat_percent > 0 || form.vat_percent_inland_cost > 0">
                                <td class="text-center" colspan="11"><b>Thành tiền</b></td>
                                <td class="text-right"><b><% form.sum_amount_allocated | numberOrHyphen %></b></td>
                                <td class="text-right"><b><% form.sum_inland_cost_before_vat | numberOrHyphen %></b></td>
                            </tr>
                            <tr ng-if="form.vat_percent > 0 || form.vat_percent_inland_cost > 0">
                                <td class="text-center" colspan="11"><b>VAT(<% form.vat_percent  %>%)</b></td>
                                <td class="text-right"><b><% form.vat_cost_allocated | numberOrHyphen %></b></td>
                                <td class="text-right">
                                    <b>VAT(<% form.vat_percent_inland_cost %>%) &nbsp;&nbsp;&nbsp; <% form.vat_inland_cost | numberOrHyphen %></b>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center" colspan="11"><b>Tổng</b></td>
                                <td class="text-right"><b><% form.sum_amount_allocated_after_vat | numberOrHyphen %></b></td>
                                <td class="text-right"><b><% form.sum_inland_cost_after_vat | numberOrHyphen %></b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card-block" ng-if="form.type == 99 || form.is_warehouse_transfer || form.type == 7 || form.type == 12 ||  form.type == 18">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Mã hàng hóa</th>
                            <th>Thương hiệu</th>
                            <th>Số lượng</th>
                            <th>Đơn vị tính</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                            <th>Hình ảnh tham khảo</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td class="text-center"><% product.qty | numberOrHyphen %></td>
                                <td><% product.unit_name %></td>
                                <td><% product.price | numberOrHyphen %></td>
                                <td><% product.total_amount | numberOrHyphen %></td>
                                <td class="text-center">
                                    <img width="50" height="50" ng-src="<% product.avatar %>">
                                </td>
                            </tr>
                            <tr ng-if="form.products.length">
                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                <td class="text-center"><b><% form.sum_qty %></b></td>
                                <td></td>
                                <td></td>
                                <td class="text-right"><b><% form.sum_amount | numberOrHyphen %></b></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card-block" ng-if="form.is_borrow">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th rowspan="2">ĐVT</th>
                            <th rowspan="2" ng-if="!form.export_base_unit">ĐV cơ bản</th>
                            <th colspan="3">SL <% form.export_base_unit ? '' : 'theo ĐV cơ bản' %></th>
                            <th rowspan="2">Giá niêm yết</th>
                            <th rowspan="2">Thành tiền</th>
                            <th rowspan="2">Hình ảnh tham khảo</th>
                        </tr>
                        <tr>
                            <th>Số lượng cần</th>
                            <th>Được mượn</th>
                            <th>Đã trả</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td><% product.unit_name %></td>
                                <td ng-if="!form.export_base_unit"><% product.base_unit_name %></td>
                                <td class="text-center"><% product.qty * product.unit_coefficient | numberOrHyphen %></td>
                                <td class="text-center"><% product.base_exported_qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.borrow_returned_qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.price | numberOrHyphen %></td>
                                <td class="text-center"><% product.total_amount | numberOrHyphen %></td>
                                <td class="text-center">
                                    <img width="50" height="50" ng-src="<% product.avatar %>">
                                </td>
                            </tr>
                        <tr>
                            <td class="text-center" colspan="10"><b>Tổng</b></td>
                            <td class="text-center"><b><% form.sum_amount | numberOrHyphen %></b></td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card-block" ng-if="form.type == 8">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Mã hàng hóa</th>
                            <th>Thương hiệu</th>
                            <th>Đơn vị tính</th>
                            <th>Số lượng cần</th>
                            <th>Được duyệt</th>
                            <th>Được xuất</th>
                            <th>Số lượng trả</th>
                            <th>Hình ảnh tham khảo</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center"><% product.qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.approved_qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.exported_qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.returned_qty | numberOrHyphen %></td>
                                <td class="text-center">
                                    <img width="50" height="50" ng-src="<% product.avatar %>">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="card-block" ng-if="form.type == 11">
                    <div class="table-responsive">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>Đơn vị tính</th>
                                <th>Số lượng cần</th>
                                <th>Được duyệt</th>
                                <th>Được xuất</th>
                                <th>Số lượng trả</th>
                                <th>Giá niêm yết</th>
                                <th>Giảm giá</th>
                                <th>Đơn giá bán</th>
                                <th>Thành tiền bán</th>
                                <th>Hình ảnh tham khảo</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in form.products">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center"><% product.qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.approved_qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.exported_qty | numberOrHyphen %></td>
                                <td class="text-center"><% product.returned_qty | numberOrHyphen %></td>
                                <td class="text-right"><% product.price | numberOrHyphen %></td>
                                <td class="text-right"><% (product.discount_price) | number:0.0-0 %></td>
                                <td class="text-right"><% product.price_after_extra | numberOrHyphen %></td>
                                <td class="text-center"><% product.total_amount_after_extra | numberOrHyphen %></td>
                                <td class="text-center">
                                    <img width="50" height="50" ng-src="<% product.avatar %>">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="13" class="text-center"><b>Thành tiền</b></td>
                                <td class="text-right"><b><% form.sum_amount_after_extra | numberOrHyphen %></b></td>
                                <td></td>
                            </tr>
                            <tr ng-if="form.vat_percent > 0">
                                <td colspan="13" class="text-center"><b>VAT (<% form.vat_percent | numberOrHyphen %>%)</b></td>
                                <td class="text-right"><b><% form.sum_amount_after_extra_vat | numberOrHyphen %></b></td>
                                <td></td>
                            </tr>
                            <tr ng-if="form.vat_percent > 0">
                                <td colspan="13" class="text-center"><b>Tổng cộng</b></td>
                                <td class="text-right"><b><% form.sum_amount_after_extra_after_vat | numberOrHyphen %></b></td>
                                <td></td>
                            </tr>

                            <tr ng-if="form.service_contract && (form.service_contract.sale_invoice > 0)">
                                <td colspan="13" class="text-center"><b>Giảm giá</b></td>
                                <td class="text-right"><b><% (form.sum_amount_after_extra * form.service_contract.sale_invoice / form.service_contract.cost_after_commission) | numberOrHyphen %></b></td>
                                <td></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-block" ng-if="form.is_sale">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index" ng-if="form.type == 14 || form.type == 15">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                               ng-class="{'active': form.active_product == $index}" >
                                <% tab.name %>
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.contract.id && !form.check_exported && form.combo_campaigns && form.combo_campaigns.length">
                            <a class="nav-link" data-toggle="tab" href="#km" role="tab" aria-expanded="false">
                                Khuyến mại
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.all_combos.length">
                            <a class="nav-link" data-toggle="tab" href="#tong_hop_km" role="tab" aria-expanded="false">
                                Tổng hợp hàng khuyến mại
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Đơn vị tính</th>
                                    <th>Số lượng cần</th>
                                    <th>Được duyệt</th>
                                    <th>Được xuất</th>
                                    <th>Số lượng trả</th>
                                    <th ng-if="form.type != 2 && form.type != 15">Giá niêm yết</th>
                                    <th ng-if="form.type != 2 && form.type != 15">Giá bán</th>
                                    <th ng-if="form.type != 2 && form.type != 15">Thành tiền bán</th>
                                    <th ng-if="form.type == 17">Chiết khấu</th>
                                    <th ng-if="form.type != 2 && form.type != 15">Giảm giá</th>
                                    <th>Hình ảnh</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <% product.product_name %> <br>
                                            <span style="font-weight: bold">Thương hiệu: </span> <% product.brand_name %>
                                            <div class="text-danger my-2" ng-if="product.promo_campaign">
                                                <i class="mask mask-gift"></i> Đang áp dụng chương trình <% product.promo_campaign.name %>
                                            </div>
                                            <div ng-if="product.promo_campaign && product.calculated_promo.length">
                                                <b>Được tặng:</b>
                                                <div ng-repeat="g in product.calculated_promo">
                                                    - <% g.selected.qty | numberOrHyphen %> <% g.selected.unit_name %> <% g.selected.product_name %> - <% g.selected.code %>
                                                </div>
                                            </div>
                                        </td>
                                        <td><% product.model_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.unit_name %></td>
                                        <td class="text-center"><% product.qty | my_number %></td>
                                        <td class="text-center"><% product.approved_qty | numberOrHyphen %></td>
                                        <td class="text-center"><% product.exported_qty | numberOrHyphen %></td>
                                        <td class="text-center"><% product.returned_qty | numberOrHyphen %></td>
                                        <td class="text-right" ng-if="form.type != 2 && form.type != 15"><% product.price | numberOrHyphen %></td>
                                        <td class="text-right" ng-if="form.type != 2 && form.type != 15"><% product.price_after_extra | numberOrHyphen %></td>
                                        <td class="text-right" ng-if="form.type != 2 && form.type != 15"><% product.total_amount_after_extra | numberOrHyphen %></td>
                                        <td class="text-right" ng-if="form.type == 17"><% (product.rebate_price) | numberOrHyphen %></td>
                                        <td class="text-right" ng-if="form.type != 2 && form.type != 15"><% (product.discount_price) | numberOrHyphenNotCommas %></td>
                                        <td class="text-center">
                                            <img width="50" height="50" ng-src="<% product.avatar %>">
                                        </td>
                                    </tr>
									<tr ng-if="form.type != 2 && form.type != 15">
                                        <td colspan="13" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra | numberOrHyphen %></b></td>
                                        <td></td>
                                    </tr>
									<tr ng-if="form.vat_percent > 0 && (form.type != 2 && form.type != 15)">
                                        <td colspan="13" class="text-center"><b>VAT (<% form.vat_percent | numberOrHyphen %>%)</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra_vat | numberOrHyphen %></b></td>
                                        <td></td>
                                    </tr>
                                    <tr ng-if="form.vat_percent > 0 && (form.type != 2 && form.type != 15)">
                                        <td colspan="13" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-right"><b><% form.sum_amount_after_extra_after_vat | numberOrHyphen %></b></td>
                                        <td></td>
                                    </tr>

                                    <tr ng-if="form.contract && (form.contract.sale_invoice) && (form.type != 2 && form.type != 15) && form.type != 17">
                                        <td colspan="13" class="text-center"><b>Giảm giá (<% form.contract.sale_invoice_percent | my_number %>%)</b></td>
                                        <td class="text-right"><b><% (form.sum_amount_after_extra * form.contract.sale_invoice / form.contract.cost_after_commission) | numberOrHyphenNotCommas %></b></td>
                                        <td></td>
                                    </tr>
                                    <tr ng-if="form.type == 17 && form.rebate_price > 0">
                                        <td colspan="13" class="text-center"><b>Chiết khấu</b></td>
                                        <td class="text-right"><b><% form.rebate_price | numberOrHyphen %></b></td>
                                        <td></td>
                                    </tr>
                                    <tr ng-if="form.type == 17 && form.sale_invoice > 0">
                                        <td colspan="13" class="text-center"><b>Giảm giá</b></td>
                                        <td class="text-right"><b><% form.sale_invoice | numberOrHyphen %></b></td>
                                        <td></td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index" ng-if="form.type == 14 || form.type == 15">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Đơn vị tính</th>
                                    <th>Số lượng cần</th>
                                    <th>Được duyệt</th>
                                    <th>Được xuất</th>
                                    <th>Số lượng trả</th>
                                    <th ng-if="form.type != 2 && form.type != 15">Giá niêm yết</th>
                                    <th ng-if="form.type != 2 && form.type != 15">Giá bán</th>
                                    <th ng-if="form.type != 2 && form.type != 15">Thành tiền bán</th>
                                    <th ng-if="form.type != 2 && form.type != 15">Giảm giá</th>
                                    <th>Hình ảnh</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td>
                                        <% product.contract_product.product_name %> <br>
                                        <span style="font-weight: bold">Thương hiệu: </span> <% product.contract_product.brand_name %>
                                        <div class="text-danger my-2" ng-if="product.contract_product.promo_campaign">
                                            <i class="mask mask-gift"></i> Đang áp dụng chương trình <% product.contract_product.promo_campaign.name %>
                                        </div>
                                        <div ng-if="product.contract_product.promo_campaign && product.contract_product.calculated_promo.length">
                                            <b>Được tặng:</b>
                                            <div ng-repeat="g in product.contract_product.calculated_promo">
                                                - <% g.selected.qty | numberOrHyphen %> <% g.selected.unit_name %> <% g.selected.product_name %> - <% g.selected.code %>
                                            </div>
                                        </div>
                                    </td>
                                    <td><% product.contract_product.model_name %></td>
                                    <td><% product.contract_product.code %></td>
                                    <td><% product.contract_product.unit_name %></td>
                                    <td class="text-center"><% product.qty | my_number %></td>
                                    <td class="text-center"><% product.approved_qty | numberOrHyphen %></td>
                                    <td class="text-center"><% product.contract_product.exported_qty | numberOrHyphen %></td>
                                    <td class="text-center"><% product.contract_product.returned_qty | numberOrHyphen %></td>
                                    <td class="text-right" ng-if="form.type != 2 && form.type != 15"><% product.contract_product.price | numberOrHyphen %></td>
                                    <td class="text-right" ng-if="form.type != 2 && form.type != 15"><% product.price_after_extra | numberOrHyphen %></td>
                                    <td class="text-right" ng-if="form.type != 2 && form.type != 15"><% product.total_amount_after_extra | numberOrHyphen %></td>
                                    <td class="text-right" ng-if="form.type != 2 && form.type != 15"><% (product.discount_price) | numberOrHyphenNotCommas %></td>
                                    <td class="text-center">
                                        <img width="50" height="50" ng-src="<% product.contract_product.avatar %>">
                                    </td>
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
                                        <th style="min-width: 250px">Chương trình</th>
                                        <th>Hàng hóa</th>
                                        <th>Đơn vị tính</th>
                                        <th>SL</th>
                                        <th style="min-width: 600px">Được khuyến mãi</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="c in form.combo_campaigns">
                                            <td rowspan="<% c.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% c.rowspan %>" class="v-align-middle">
                                                <a href="/admin/sale/combo_campaigns/<% c.combo_campaign.id %>/show" target="_blank"><% c.combo_campaign.code %></a>
                                            </td>
                                            <td colspan="3" class="p-0"></td>
                                            <td rowspan="<% c.rowspan %>" class="v-align-middle">
                                                <div class="border mb-2 promo-group p-2" ng-repeat="g in c.calculated_combo">
                                                    <b>Được tặng:</b>
                                                    <div ng-repeat="o in g.options">
                                                        <div class="d-flex promo-group-item m-1 align-items-center">
                                                            <div class="border mb-2 p-2">
                                                                <div class="d-flex p-2" ng-repeat="p in o.products">
                                                                    <div class="promo-group-item-name ml-2">- <b><% p.code %></b> - <% p.product_name %></div>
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
                                        <th>Yêu cầu xuất</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="p in form.all_combos">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% p.product_name || p.product.name %></td>
                                            <td><% p.code || p.product.code %></td>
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

            <div class="card" ng-if="(form.type == 1 || form.type == 2 || form.type == 1) && (form.status == 10 || form.status == 11)">
                <div class="card-header">
                    <h4>Thông tin vượt hạn mức công nợ xuất hàng</h4>
                    <div class="card-header-right">
                        <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                    </div>
                </div>
                <div class="card-block collapse show" id="footer">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th colspan="4">Công nợ xuất hàng khách hàng</th>
                                <th colspan="4">Công nợ xuất hàng nhân viên</th>
                            </tr>
                            <tr>
                                <th>Công nợ hiện tại</th>
                                <th>Công nợ sau xuất hàng</th>
                                <th>Hạn mức công nợ xuất hàng</th>
                                <th>Vượt hạn mức (%)</th>
                                <th>Công nợ hiện tại</th>
                                <th>Công nợ sau xuất hàng</th>
                                <th>Hạn mức công nợ xuất hàng</th>
                                <th>Vượt hạn mức (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-right"><% form.total_debt_export_customer | numberOrHyphen %></td>
                                <td class="text-right"><% form.total_debt_export_customer_current | numberOrHyphen %></td>
                                <td class="text-right"><% form.limit_export_debt_customer | numberOrHyphen %></td>
                                <td class="text-right"><% form.rate_over_limit_customer %></td>

                                <td class="text-right"><% form.total_debt_export_employee | numberOrHyphen %></td>
                                <td class="text-right"><% form.total_debt_export_employee_current | numberOrHyphen %></td>
                                <td class="text-right"><% form.limit_export_debt_employee | numberOrHyphen %></td>
                                <td class="text-right"><% form.rate_over_limit_employee %></td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>

            <div class="card" ng-if="form.need_contract_info && form.type != 2 && form.type != 11">
                <div class="card-header">
                    <h4>Thông tin thanh toán hợp đồng (<% form.contract.code || form.project_contract.code || form.firm_contract.code %>)</h4>
                    <div class="card-header-right">
                        <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                    </div>
                </div>
                <div class="card-block collapse show" id="footer">
                    @include('warehouse.borrow_sell_requests.payment-info')
                </div>
            </div>

            <div class="card" ng-if="form.need_contract_info && form.type != 2 && form.type == 11 ">
                <div class="card-header">
                    <h4>Thông tin thanh toán hợp đồng (<% form.service_contract.code %>)</h4>
                    <div class="card-header-right">
                        <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                    </div>
                </div>
                <div class="card-block collapse show" id="footer">
                    @include('warehouse.borrow_sell_requests.payment-info')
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

    <hr>
    <div class="text-right">
		@if ($req->canDeny() || $req->canManagerApprove() || $req->canBoardOfManagerApprove())
		<a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
			<i class="fa fa-times"></i> Không duyệt
        </a>
		@endIf
        @if ($req->canManagerApprove())
            <a href="#" ng-click="mangerApprove()" ng-disabled="loading.approved"  class="btn btn-success btn-cons" ng-if="form.type == 3">
                TP duyệt
            </a>
            <a href="#switchBoardOfManager" data-toggle="modal" ng-disabled="loading.approved"  class="btn btn-success btn-cons" ng-if="form.type != 3">
                Chuyển BGD duyệt
            </a>
        @endIf
        @if ($req->canBoardOfManagerApprove())
            <a href="#" ng-click="mangerApprove()" ng-disabled="loading.approved"  class="btn btn-success btn-cons">
                BGD duyệt
            </a>
        @endIf
		@if ($req->canApprove())
        <a href="{{ route('warehouseExportRequest.create') }}?product_export_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu đề nghị xuất kho
        </a>
        @endIf
        @if ($req->canProductExport())
        <a href="{{ route('productExport.create') }}?product_export_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu xuất hàng
        </a>
        @endIf
        <a href="{{ route('productExportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
                        <textarea rows="3" class="form-control" ng-model="form.comment_deny"></textarea>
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

    <div class="modal fade" id="switchBoardOfManager" tabindex="-1" role="dialog" aria-hidden="true" ng-if="form.type != 3">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Ghi chú duyệt</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <textarea rows="3" class="form-control" ng-model="form.comment_switch_board_of_manager"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    @if ($req->canManagerApprove())
                        <button type="button" class="btn btn-success" ng-click="switchBoardOfManager()" ng-disabled="loading.approved" >
                            <i ng-if="!loading.approved" class="fa fa-save"></i>
                            <i ng-if="loading.approved" class="fa fa-spinner fa-spin"></i>
                            Xác nhận
                        </button>
                    @endif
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
@include('partials.classes.warehouse.ProductExportRequestDetailPromoGroupOption')
@include('partials.classes.warehouse.ProductExportRequestDetailPromoGroup')
@include('partials.classes.warehouse.ProductExportRequestDetail')
@include('partials.classes.warehouse.ProductExportRequestAccessory')
@include('partials.classes.warehouse.ProductExportRequestComboGroupOptionProduct')
@include('partials.classes.warehouse.ProductExportRequestComboGroupOption')
@include('partials.classes.warehouse.ProductExportRequestComboGroup')
@include('partials.classes.warehouse.ProductExportRequestComboProduct')
@include('partials.classes.warehouse.ProductExportRequestCombo')
@include('partials.classes.warehouse.ProductExportRequest')
@include('partials.classes.warehouse.ProductExportRequestTabProduct')
@include('partials.classes.warehouse.ProductExportRequestTab')
@include('partials.classes.sale.ContractPaymentInfo')

<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.types = ALL_EXPORT_TYPES;
    $scope.form = new ProductExportRequest(@json($data), 'show');
    $scope.transition_types = TRANSITION_TYPES;
    $scope.companies = @json(\App\Model\Common\Company::getAll());
    $scope.getFileName = getFileName;
    $scope.mangerApprove = function(status = 2, check_over_limit_export = true) {
        $scope.loading.approved = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data.check_over_limit_export = check_over_limit_export;
        sendRequest({
            type: 'post',
            data: data,
            url: "{{ route('productExportRequest.managerApprove', $data['id']) }}",
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productExportRequest.index') }}?type=for_approve";
                } else {
                    toastr.warning(response.message);
                    if (response.type == 'over_limit_export_customer' || response.type == 'over_limit_export_employee') {
                        swal({
                            title: "Xác nhận!",
                            text: response.message,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $scope.mangerApprove(2, false);
                            }
                        })
                    }
                    if (response.type == 'borrow_limit_over_value') {
                        swal({
                            title: "Xác nhận!",
                            text: response.message,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $scope.mangerApprove(11, false);
                            }
                        })
                    }
                }
            }
        }, $scope);
    }

    $scope.switchBoardOfManager = function(status = 2, check_over_limit_export = true) {
        let data = $scope.form.submit_data;
        data.status = status;
        data.comment = $scope.form.comment_switch_board_of_manager;
        data.check_over_limit_export = check_over_limit_export;
        sendRequest({
            type: 'post',
            data: data,
            url: "{{ route('productExportRequest.switchBoardOfManager', $data['id']) }}",
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productExportRequest.index') }}?type=for_approve";
                } else {
                    toastr.warning(response.message);
                    if (response.type == 'over_limit_export_customer' || response.type == 'over_limit_export_employee') {
                        swal({
                            title: "Xác nhận!",
                            text: response.message,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $scope.switchBoardOfManager(11, false);
                            }
                        })
                    }
                }
            },
        }, $scope);
    }

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('productExportRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.form.comment_deny
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = ($scope.form.status == 10 || $scope.form.status == 11 ) ? "{{ route('productExportRequest.forManager') }}" : "{{ route('productExportRequest.index') }}?type=accounting";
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

    $scope.getApproveInfo = function() {
        sendRequest({
            type: 'GET',
            url: "{{ route('productExportRequest.getApproveInfo', $data['id']) }}",
            success: function(response) {
                if (response.success) {
                    $scope.form.syncApproveInfo(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }

    $scope.getApproveInfo();

    $scope.trustAsHtml = function (html) {
        return $sce.trustAsHtml(html);
    };

    $scope.str2Number = function (str) {
        return Number(str);
    }
})
</script>
@endsection
