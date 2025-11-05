@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu nhập hàng: {{ $data['code'] }}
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
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Loại yêu cầu</label>
                                <select class="form-control select2" ng-model="form.type" disabled>
                                    <option value="">Loại yêu cầu</option>
                                    <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                        <% type.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3" ng-if="form.type == 1 || form.type == 2">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Phiếu báo hàng về</label>
                                <div class="form-control" ng-if="form.product_arrived_notify.code">
                                    <a target="_blank" href="/admin/orders/product_arrived_notifies/<% form.product_arrived_notify.id %>/show">
                                        <% form.product_arrived_notify.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="nhap_thang" ng-model="form.is_import_direct" disabled>
                                    <label class="border-checkbox-label" for="nhap_thang">Nhập thẳng</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 2">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng</label>
                                <div class="form-control" ng-if="form.product_arrived_notify.inland_code">
                                    <a target="_blank" href="/admin/orders/inland_buy_contracts/<% form.product_arrived_notify.inland_id %>/show">
                                        <% form.product_arrived_notify.inland_code  %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 12">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu báo hàng về</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Phiếu báo hàng về..."
                                        value="<% form.inland_product_arrived_notify.code %>" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 13">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu báo hàng về</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Phiếu báo hàng về..."
                                        value="<% form.rule_inland_product_arrived_notify.code %>" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 15">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu báo hàng về</label>
                                <div class="form-control mb-0">
                                    <a target="_blank" href="/admin/orders/inland_product_arrived_news/<% form.inland_product_arrived_new.id %>/show">
                                        <% form.inland_product_arrived_new.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 15">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng mua</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/orders/inland_buy_contract_new/<% form.inland_product_arrived_new.inland_buy_contract_new_id %>/show">
                                        <% form.inland_product_arrived_new.inland_buy_contract_new_code %>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" ng-if="form.type == 16">
                            <div class="form-group custom-group">
                                <label class="form-label required-label" style="left: 40px;">Yêu cầu sản xuất</label>
                                <div class="input-group mb-0">
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="button" ng-click="searchManufactureRequirement.open()" ng-disabled="form.id">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                    <div class="form-control p-1">
                                        <a target="_blank" href="/admin/sale/zt-manufacture-requirements/<% form.ztec_manufacture_requirement.id %>">
                                            <% form.ztec_manufacture_requirement.code %>
                                        </a>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['ztec_manufacture_requirement_id']">
                                    <strong><% errors['ztec_manufacture_requirement_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 16">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Hợp đồng</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/sale/zt-principle-orders/<% form.ztec_manufacture_requirement.firm_contract_id %>">
                                        <% form.ztec_manufacture_requirement.firm_contract_code | stringOrHyphen %>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3" ng-if="form.type == 3 || form.type == 4">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu yêu cầu xuất hàng</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/warehouse/product_export_requests/<% form.product_export_request.id %>/show">
                                        <% form.product_export_request.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="(form.type == 4 || form.type == 9)">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng</label>
                                <div class="input-group margin-bottom-10">
                                    <input ng-if="form.type == 4" type="text" class="form-control" value="<% form.product_export_request.contract_code %>" disabled>
                                    <input ng-if="form.type == 9" type="text" class="form-control" value="<% form.borrow_sell_request.contract_code %>" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="(form.type == 4 || form.type == 9)">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày xuất</label>
                                <div class="input-group margin-bottom-10">
                                    <input ng-if="form.type == 4" type="text" class="form-control" value="<% form.product_export_request.date_accounting %>" disabled>
                                    <input ng-if="form.type == 9" type="text" class="form-control" value="<% form.borrow_sell_request.date_accounting %>" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 11">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu tổng hợp chi phí nhập khẩu</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/orders/order_import_requests/<% form.order_import_request.id %>/show">
                                        <% form.order_import_request.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 11">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng mua</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/orders/buy_contract2/<% form.order_import_request.buy_contract2_id %>/show">
                                        <% form.order_import_request.buy_contract2_code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 9">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu yêu cầu xuất bán hàng mượn</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/warehouse/borrow_sell_requests/<% form.borrow_sell_request.id %>/show">
                                        <% form.borrow_sell_request.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.product_export">
                            <div class="form-group custom-group">
                                <label class="form-label">Phiếu xuất hàng</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/warehouse/product_exports/<% form.product_export.id %>/show">
                                        <% form.product_export.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.supplier_id">
                            <div class="form-group custom-group">
                                <label class="form-label">Nhà cung cấp</label>
                                <select class="form-control" ng-model="form.supplier_id" disabled>
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in form.suppliers" ng-value="s.id" ng-selected="s.id == form.supplier_id">
                                        <% s.code %> - <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.employee_id">
                            <div class="form-group custom-group">
                                <label class="form-label">Nhân viên</label>
                                <select class="form-control" ng-model="form.employee_id" disabled>
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="s in employees" ng-value="s.id" ng-selected="s.id == form.employee_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.customer">
                            <div class="form-group custom-group">
                                <label class="form-label">Khách hàng</label>
                                <input class="form-control" value="<% form.customer.code %> - <% form.customer.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.has_warehouse">
                            <div class="form-group custom-group">
                                <label>Kho nhập</label>
                                <input class="form-control" ng-value="form.warehouse.code + ' - ' + form.warehouse.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.has_delivery">
                            <div class="form-group custom-group">
                                <label class="required-label">Vận chuyển</label>
                                <select class="form-control" ng-model="form.transition_type" disabled>
                                    <option value="">Chọn đối tượng vận chuyển</option>
                                    <option ng-repeat="t in transition_types" value="<% t.id %>" ng-selected="t.id == form.transition_type">
                                        <% t.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.has_delivery && form.transition_type == 2">
                            <div class="form-group custom-group">
                                <label class="required-label">Số km dự kiến</label>
                                <input type="number" class="form-control" ng-model="form.total_km_expected" disabled>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <b>Ghi chú: </b><% form.note || '_____' %>
                            </div>
                        </div>

                        <div class="col-md-12" ng-if="form.documents && form.documents.length">
                            <div class="form-group custom-group">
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
                <div class="card-block" ng-if="form.type != 11">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                                role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                               ng-class="{'active': form.active_product == $index}" >
                                <% tab.name %>
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_ncc"
                                role="tab" aria-expanded="false">
                                Chi phí NCC
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.type == 2">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_hop_dong"
                                role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_hop_dong')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_hop_dong')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí HĐ
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.type == 15">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_hop_dong" role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi_hop_dong')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi_hop_dong')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí HĐ
                            </a>
                        </li>

                        <li class="nav-item" ng-if="form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_quoc_te"
                                role="tab" aria-expanded="false">
                                Chi phí quốc tế
                            </a>
                        </li>

                        <li class="nav-item" ng-if="form.is_foreign">
                            <a class="nav-link" data-toggle="tab" href="#phan_bo"
                                role="tab" aria-expanded="false">
                                Phân bổ chi phí tính thuế
                            </a>
                        </li>
                        <li class="nav-item" ng-if="form.has_inland_cost">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_noi_dia"
                                role="tab" aria-expanded="false">
                                Chi phí nội địa
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div ng-if="form.type == 1 || form.type == 12 || form.type == 13 || form.type == 14">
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
                                        <th>Giá NCC (<% form.currency %>)</th>
                                        <th>Thành tiền (VNĐ)</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products">
                                            <td><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.brand_name %></td>
                                            <td class="text-center"><% product.qty %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-right"><% product.supplier_price | number %></td>
                                            <td class="text-right"><% product.total_exchanged_price | number %></td>
                                        </tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-center"><b><% form.sum_qty %></b></td>
                                            <td class="text-center"></td>
                                            <td class="text-center"></td>
                                            <td class="text-right"><b><% form.total_price | number %></b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div ng-if="form.type == 2">
                                <div ng-if="form.product_arrived_notify && form.product_arrived_notify.id">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th rowspan="2">STT</th>
                                                <th rowspan="2" style="width: 250px">Tên hàng hóa</th>
                                                <th rowspan="2">Mã hàng</th>
                                                <th rowspan="2">Model</th>
                                                <th rowspan="2">DVT</th>
                                                <th rowspan="2">SL</th>
                                                <th rowspan="2">Đơn giá</th>
                                                <th rowspan="2">Thành tiền</th>
                                                <th colspan="2">VAT</th>
                                            </tr>
                                            <tr>
                                                <th>%</th>
                                                <th>Số tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0}">
                                                <td><% $index + 1 %></td>
                                                <td><% product.product_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.model_name %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-right"><% product.qty | number %></td>
                                                <td class="text-right"><% product.supplier_price | number:0 %></td>
                                                <td class="text-right"><% product.total_exchanged_price | number:0%></td>
                                                <td class="text-right"><% product.vat_percent | number:0 %></td>
                                                <td class="text-right"><% product.vat_cost | number:0 %></td>
                                            </tr>
                                            <tr ng-if="form.products.length">
                                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                                <td class="text-right"><b><% form.sum_qty %></b></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"><b><% form.sum_amount | number:0 %></b></td>
                                                <td></td>
                                                <td class="text-right"><b><% form.vat_cost | number:0 %></b></td>
                                            </tr>
                                            <tr ng-if="!form.products.length">
                                                <td colspan="10">Không có hàng hóa</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div ng-if="!form.product_arrived_notify || !form.product_arrived_notify.id">
                                    Chưa chọn phiếu báo hàng về
                                </div>
                                <div class="card-block" ng-if="form.product_arrived_notify && form.product_arrived_notify.id">
                                    <div class="row">
                                        <div class="offset-md-6 col-md-3 text-right">
                                            <b>Tổng chi phí trước thuế</b>
                                        </div>
                                        <div class="col-md-3 p-b-10">
                                            <input class="form-control text-right disable-color" value="<% form.sum_amount | number %>" type="text" disabled />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="offset-md-6 col-md-3 text-right ">
                                            <b>VAT</b>
                                        </div>
                                        <div class="col-md-3 p-b-10">
                                            <input class="form-control text-right disable-color" value="<% form.vat_cost | number %>" type="text" disabled />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="offset-md-6 col-md-3 text-right">
                                            <b>Tổng sau thuế</b>
                                        </div>
                                        <div class="col-md-3 p-b-10">
                                            <input class="form-control text-right disable-color" value="<% form.sum_amount_after_vat | number %>" type="text" disabled/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div ng-if="form.type == 15">
                                <div ng-if="form.inland_product_arrived_new_id">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Tên hàng hóa</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2">Mã hàng hóa</th>
                                            <th rowspan="2">ĐVT</th>
                                            <th rowspan="2">SL</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Thành tiền</th>
                                            <th colspan="2">VAT</th>
                                        </tr>
                                        <tr>
                                            <th>%</th>
                                            <th>Số tiền</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0}">
                                                <td><% $index + 1 %></td>
                                                <td><% product.product_name %></td>
                                                <td><% product.model_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.unit_name %></td>
                                                <td><% product.qty %></td>
                                                <td class="text-right"><% product.supplier_price | number:0 %></td>
                                                <td class="text-right"><% product.total_exchanged_price | number:0 %></td>
                                                <td class="text-right"><% product.vat_percent | number:0 %></td>
                                                <td class="text-right"><% product.vat_cost | number:0 %></td>
                                            </tr>
                                            <tr ng-if="form.products.length">
                                                <td colspan="4" class="text-center"><b>Tổng cộng</b></td>
                                                <td class="text-center"><b><% form.sum_qty %></b></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-right"><b><% form.sum_amount | number:0 %></b></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr ng-if="form.products.length">
                                                <td colspan="4" class="text-center"><b>VAT</b></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-right"><b><% form.vat_cost | number:0 %></b></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr ng-if="form.products.length">
                                                <td colspan="4" class="text-center"><b>Tổng sau thuế</b></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-center"></td>
                                                <td class="text-right"><b><% form.sum_amount_after_vat | number:0 %></b></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr ng-if="!form.products.length">
                                                <td colspan="9">Không có hàng hóa</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div ng-if="!form.inland_product_arrived_new_id">
                                    Chưa chọn phiếu báo hàng về
                                </div>
                            </div>
                            <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 4">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>SL xuất</th>
                                    <th>SL trả</th>
                                    <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Giá niêm yết</th>
                                    <th ng-if="form.product_export_request.type == 17">Chiết khấu</th>
                                    <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Giảm giá</th>
                                    <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Đơn giá bán</th>
                                    <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Thành tiền</th>
                                    <th ng-if="form.is_settlement">Đơn giá mua đề xuất</th>
                                    <th ng-if="form.is_settlement">Thành tiền mua đề xuất</th>
                                    <th ng-if="form.is_settlement">Đơn giá mua duyệt</th>
                                    <th ng-if="form.is_settlement">Thành tiền mua duyệt</th>
                                    <th>Đơn vị tính</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.brand_name %></td>
                                        <td class="text-center"><% product.exported_qty | number:0 %></td>
                                        <td class="text-center"><% product.qty %></td>
                                        <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.price | number:0 %></td>
                                        <td class="text-center" ng-if="form.product_export_request.type == 17"><% (product.rebate_price) | number:0 %></td>
                                        <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% (product.discount_price) | number:0 %></td>
                                        <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.price_after_extra | number:0 %></td>
                                        <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.total_amount_after_extra | number:0 %></td>
                                        <td class="text-center" ng-if="form.is_settlement">
                                            <% product.price_buy %>
                                        </td>
                                        <td class="text-center" ng-if="form.is_settlement">
                                            <% product.amount_price_buy | number:0 %>
                                        </td>
                                        <td class="text-center" ng-if="form.is_settlement" style="width: 150px">
                                            <input ng-if="form.status == 10 || form.status == 11" type="text" class="form-control text-right" ng-model="product.price_buy_approve" />
                                            <span ng-if="!(form.status == 10 || form.status == 11)" type="text">
                                                <% product.price_buy_approve %>
                                            </span>
                                        </td>
                                        <td class="text-center" ng-if="form.is_settlement">
                                            <% product.amount_price_buy_approve | number:0 %>
                                        </td>
                                        <td><% product.unit_name %></td>
                                    </tr>
                                    <tr ng-if="form.vat_percent > 0 && form.product_export_request.type != 2 && form.product_export_request.type != 8">
                                        <td class="text-center" colspan="10"><b>Thành tiền</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_approve | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.vat_percent > 0 && form.product_export_request.type != 2 && form.product_export_request.type != 8">
                                        <td class="text-center" colspan="10"><b>VAT(<% form.vat_percent %>%)</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra_vat | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_vat | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_approve_vat | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.products.length > 0 && form.product_export_request.type != 2 && form.product_export_request.type != 8">
                                        <td class="text-center" colspan="10"><b>Tổng</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra_after_vat | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_after_vat | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_approve_after_vat | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.sale_invoice > 0 && form.product_export_request.type != 2 && form.product_export_request.type != 8 && form.product_export_request.type != 17">
                                        <td class="text-center" colspan="10"><b>Giảm giá(<% form.sale_invoice_percent | numberOrHyphen %>%)</b></td>
                                        <td class="text-center"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                    </tr>

                                    <tr ng-if="form.has_rebate_price && form.rebate_price > 0">
                                        <td colspan="10" class="text-center"><b>Chiết khấu</b></td>
                                        <td class="text-center"><b><% form.rebate_price | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.has_rebate_price && form.sale_invoice > 0">
                                        <td colspan="10" class="text-center"><b>Giảm giá</b></td>
                                        <td class="text-center"><b><% form.sale_invoice | number:0 %></b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 3">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>SL mượn</th>
                                    <th>SL trả</th>
                                    <th>Đơn vị tính</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.brand_name %></td>
                                        <td class="text-center"><% product.display_exported_qty | number %></td>
                                        <td class="text-center"><% product.qty %></td>
                                        <td><% product.unit_name %></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 9">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>SL xuất</th>
                                    <th>SL trả</th>
                                    <th>Giá niêm yết</th>
                                    <th>Giảm giá</th>
                                    <th>Đơn giá bán</th>
                                    <th>Thành tiền</th>
                                    <th ng-if="form.is_settlement">Đơn giá mua đề xuất</th>
                                    <th ng-if="form.is_settlement">Thành tiền mua đề xuất</th>
                                    <th ng-if="form.is_settlement">Đơn giá mua duyệt</th>
                                    <th ng-if="form.is_settlement">Thành tiền mua duyệt</th>
                                    <th>Đơn vị tính</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.brand_name %></td>
                                        <td class="text-center"><% product.exported_qty | number:0 %></td>
                                        <td class="text-center"><% product.qty %></td>
                                        <td class="text-center"><% product.price | number:0 %></td>
                                        <td class="text-center"><% (product.discount_price) | number:0 %></td>
                                        <td class="text-center"><% product.price_after_extra | number:0 %></td>
                                        <td class="text-center"><% product.total_amount_after_extra | number:0 %></td>
                                        <td class="text-center" ng-if="form.is_settlement"><% product.price_buy %> </td>
                                        <td class="text-center" ng-if="form.is_settlement"><% product.amount_price_buy | number:0 %></td>
                                        <td class="text-center" ng-if="form.is_settlement">
                                            <input ng-if="form.status == 10 || form.status == 11" type="text" class="form-control text-right" ng-model="product.price_buy_approve" />
                                            <span ng-if="!(form.status == 10 || form.status == 11)" type="text">
                                                <% product.price_buy_approve %>
                                            </span>
                                        </td>
                                        <td class="text-center" ng-if="form.is_settlement">
                                            <% product.amount_price_buy_approve | number:0 %>
                                        </td>
                                        <td><% product.unit_name %></td>
                                    </tr>
                                    <tr ng-if="form.vat_percent > 0">
                                        <td class="text-center" colspan="10"><b>Thành tiền</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_approve | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.vat_percent > 0">
                                        <td class="text-center" colspan="10"><b>VAT(<% form.vat_percent %>%)</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra_vat | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_vat | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_approve_vat | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.products.length > 0">
                                        <td class="text-center" colspan="10"><b>Tổng</b></td>
                                        <td class="text-center"><b><% form.sum_amount_after_extra_after_vat | number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_after_vat| number:0 %></b></td>
                                        <td class="text-center" ng-if="form.is_settlement"></td>
                                        <td class="text-center" ng-if="form.is_settlement"><b><% form.sum_amount_price_buy_approve_after_vat | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.sale_invoice_percent > 0">
                                        <td class="text-center" colspan="10"><b>Giảm giá(<% form.sale_invoice_percent | numberOrHyphen %>%)</b></td>
                                        <td class="text-center"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.has_rebate_price && form.rebate_price > 0">
                                        <td colspan="10" class="text-center"><b>Chiết khấu</b></td>
                                        <td class="text-center"><b><% form.rebate_price | number:0 %></b></td>
                                    </tr>
                                    <tr ng-if="form.has_rebate_price && form.sale_invoice > 0">
                                        <td colspan="10" class="text-center"><b>Giảm giá</b></td>
                                        <td class="text-center"><b><% form.sale_invoice | number:0 %></b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 99 || form.type == 6">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>Số lượng</th>
                                    <th>Đơn vị tính</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.brand_name %></td>
                                        <td><% product.qty %></td>
                                        <td><% product.unit_name %></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 7">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>Số lượng</th>
                                    <th>Đơn vị tính</th>
                                    <th>Đơn giá nhập</th>
                                    <th>Thành tiền</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.brand_name %></td>
                                        <td><% product.qty %></td>
                                        <td><% product.unit_name %></td>
                                        <td class="text-right"><% product.supplier_price | number %></td>
                                        <td class="text-right"><% product.total_exchanged_price | number %></td>
                                    </tr>
                                    <tr ng-if="form.products.length">
                                        <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-center"><b><% form.sum_qty %></b></td>
                                        <td class="text-center"></td>
                                        <td class="text-center"></td>
                                        <td class="text-right"><b><% form.total_price | number %></b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div ng-if="form.type == 16">
                                <div ng-if="form.ztec_manufacture_requirement">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th rowspan="2">STT</th>
                                                <th rowspan="2" style="width: 250px">Tên hàng hóa</th>
                                                <th rowspan="2">Mã hàng</th>
                                                <th rowspan="2">Model</th>
                                                <th rowspan="2">DVT</th>
                                                <th rowspan="2">SL</th>
                                                <th rowspan="2">Đơn giá</th>
                                                <th rowspan="2">Thành tiền</th>
                                                <th colspan="2">VAT</th>
                                            </tr>
                                            <tr>
                                                <th>%</th>
                                                <th>Số tiền</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="product in form.products" ng-class="{'disabled': product.qty == 0}">
                                                <td><% $index + 1 %></td>
                                                <td><% product.product_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.model_name %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-right"><% product.qty | number %></td>
                                                <td class="text-right"><% product.supplier_price | number:0 %></td>
                                                <td class="text-right"><% product.total_exchanged_price | number:0%></td>
                                                <td class="text-right"><% product.vat_percent | number:0 %></td>
                                                <td class="text-right"><% product.vat_cost | number:0 %></td>
                                            </tr>
                                            <tr ng-if="form.products.length">
                                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                                <td class="text-right"><b><% form.sum_qty %></b></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"><b><% form.sum_amount | number:0 %></b></td>
                                                <td></td>
                                                <td class="text-right"><b><% form.vat_cost | number:0 %></b></td>
                                            </tr>
                                            <tr ng-if="!form.products.length">
                                                <td colspan="10">Không có hàng hóa</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div ng-if="!form.ztec_manufacture_requirement">
                                    Chưa chọn yêu cầu sản xuất
                                </div>
                                <div class="card-block" ng-if="form.ztec_manufacture_requirement">
                                    <div class="row">
                                        <div class="offset-md-6 col-md-3 text-right">
                                            <b>Tổng chi phí trước thuế</b>
                                        </div>
                                        <div class="col-md-3 p-b-10">
                                            <input class="form-control text-right disable-color" value="<% form.sum_amount | number %>" type="text" disabled />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="offset-md-6 col-md-3 text-right ">
                                            <b>VAT</b>
                                        </div>
                                        <div class="col-md-3 p-b-10">
                                            <input class="form-control text-right disable-color" value="<% form.vat_cost | number %>" type="text" disabled />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="offset-md-6 col-md-3 text-right">
                                            <b>Tổng sau thuế</b>
                                        </div>
                                        <div class="col-md-3 p-b-10">
                                            <input class="form-control text-right disable-color" value="<% form.sum_amount_after_vat | number %>" type="text" disabled/>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng hóa</th>
                                    <th>Thương hiệu</th>
                                    <th>SL xuất</th>
                                    <th>SL trả</th>
                                    <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Giá niêm yết</th>
                                    <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Giảm giá</th>
                                    <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Đơn giá bán</th>
                                    <th ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8">Thành tiền</th>
                                    <th ng-if="form.is_settlement">Đơn giá mua đề xuất</th>
                                    <th ng-if="form.is_settlement">Thành tiền mua đề xuất</th>
                                    <th ng-if="form.is_settlement">Đơn giá mua duyệt</th>
                                    <th ng-if="form.is_settlement">Thành tiền mua duyệt</th>
                                    <th>Đơn vị tính</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td><% product.contract_product.product_name %></td>
                                    <td><% product.contract_product.model_name %></td>
                                    <td><% product.contract_product.code %></td>
                                    <td><% product.contract_product.brand_name %></td>
                                    <td class="text-center"><% product.exported_qty | number:0 %></td>
                                    <td class="text-center"><% product.qty %></td>
                                    <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.contract_product.price | number:0 %></td>
                                    <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% (product.discount_price) | number:0 %></td>
                                    <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.price_after_extra | number:0 %></td>
                                    <td class="text-center" ng-if="form.product_export_request.type != 2 && form.product_export_request.type != 8"><% product.total_amount_after_extra | number:0 %></td>
                                    <td class="text-center" ng-if="form.is_settlement">
                                        <% product.contract_product.price_buy %>
                                    </td>
                                    <td class="text-center" ng-if="form.is_settlement">
                                        <% product.contract_product.amount_price_buy | number:0 %>
                                    </td>
                                    <td class="text-center" ng-if="form.is_settlement">
                                        <% product.contract_product.price_buy_approve %>
                                    </td>
                                    <td class="text-center" ng-if="form.is_settlement">
                                        <% product.contract_product.amount_price_buy_approve | number:0 %>
                                    </td>
                                    <td><% product.contract_product.unit_name %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_ncc" ng-if="form.is_foreign">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Chi phí</th>
                                    <th>Tổng giá trị (<% form.currency %>)</th>
                                    <th>Giá trị lần nhập này (<% form.currency %>)</th>
                                    <th>File đính kèm</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.supplier_costs">
                                        <td><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td><% cost.total_value | number %></td>
                                        <td><% cost.value %></td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.supplier_costs.length">
                                        <td colspan="5">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0 basic-table" id="chi_phi_hop_dong" ng-if="form.type == 2">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" style="min-width: 200px">Tên chi phí</th>
                                        <th rowspan="2" style="min-width: 200px" class="cost-cell">Giá trị <span class="text-danger">(*)</span></th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                    </tr>
                                    <tr>
                                        <th style="min-width: 100px">%</th>
                                        <th style="min-width: 100px">Số tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.contract_costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <% cost.name %>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" ng-model="cost.value_before_vat">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contract_costs.' + $index + '.value_before_vat']">
                                                <strong><% errors['contract_costs.' + $index + '.root_value'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" type="text" ng-model="cost.vat_percent">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['contract_costs.' + $index + '.vat_percent']">
                                                <strong><% errors['contract_costs.' + $index + '.vat_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value | number %></td>
                                    </tr>
                                    <tr ng-if="!form.contract_costs.length">
                                        <td colspan="8">Không có chi phí</td>
                                    </tr>
                                </tbody>
                                </table>
                        </div>
                        <div class="tab-pane p-0 basic-table" id="chi_phi_hop_dong" ng-if="form.type == 15">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" style="min-width: 200px">Tên chi phí</th>
                                        <th rowspan="2" style="min-width: 200px" class="cost-cell">Giá trị <span class="text-danger">(*)</span></th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                    </tr>
                                    <tr>
                                        <th style="min-width: 100px">%</th>
                                        <th style="min-width: 100px">Số tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.contract_costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>

                                        </td>
                                        <td>
                                            <input class="form-control" type="text" ng-model="cost.value_before_vat" disabled>

                                        </td>
                                        <td>
                                            <input class="form-control" type="text" ng-model="cost.vat_percent" disabled>

                                        </td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value | number %></td>

                                    </tr>
                                    <tr ng-if="!form.contract_costs.length">
                                        <td colspan="8">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_quoc_te" ng-if="form.is_foreign">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Chi phí</th>
                                    <th>Giá trị</th>
                                    <th>Đơn vị tiền</th>
                                    <th>Tỉ giá</th>
                                    <th>Giá trị (VNĐ)</th>
                                    <th>File đính kèm</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.foreign_costs">
                                        <td><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td><% cost.value %></td>
                                        <td><% cost.currency %></td>
                                        <td><% cost.exchange_rate %></td>
                                        <td><% cost.exchanged_value | number %></td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.foreign_costs.length">
                                        <td colspan="7">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane p-0" id="chi_phi_noi_dia">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Chi phí</th>
                                    <th rowspan="2" class="cost-cell">Giá trị trước VAT (VNĐ)</th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                    <th rowspan="2">Nhà cung cấp</th>
                                    <th rowspan="2">Ghi chú</th>
                                    <th rowspan="2">File đính kèm</th>
                                </tr>
                                <tr>
                                    <th class="cost-cell">%</th>
                                    <th class="cost-cell">Giá trị</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.inland_costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td class="text-right"><% cost.value_before_vat %></td>
                                        <td class="text-center"><% cost.vat_percent %></td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value | number %></td>
                                        <td>
                                            <select class="form-control select2-dynamic supplier-chooser" ng-model="cost.supplier_id" disabled>
                                                <option value="">Chọn NCC</option>
                                                <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id">
                                                    <% t.fullname %>
                                                </option>
                                            </select>
                                        </td>
                                        <td><% cost.note %></td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.inland_costs.length">
                                        <td colspan="9">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="phan_bo" ng-if="form.is_foreign">
                            <div class="row">
                                <div class="col-md-4" ng-if="form.is_foreign_currency">
                                    <div class="form-group custom-group">
                                        <label>Tỉ giá tính thuế</label>
                                        <input class="form-control" type="text" ng-model="form.exchange_rate" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Tổng chi phí NCC (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.sum_supplier_cost | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group custom-group">
                                        <label>Tổng chi phí quốc tế (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.sum_foreign_cost | my_number" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 1">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Số lượng</th>
                                        <th>Đơn vị tính</th>
                                        <th>Giá NCC (<% form.currency %>)</th>
                                        <th>Giá NCC (VNĐ)</th>
                                        <th>Tổng giá (VNĐ)</th>
                                        <th>Phân bổ chi phí NCC (VNĐ)</th>
                                        <th>Phân bổ chi phí quốc tế(VNĐ)</th>
                                        <th>Tổng giá trị tính thuế (VNĐ)</th>
                                        <th>Thuế nhập khẩu (%)</th>
                                        <th>Tiền thuế nhập khẩu (VNĐ)</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products">
                                            <td><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.code %></td>
                                            <td><% product.qty %></td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-right"><% product.supplier_price | my_number %></td>
                                            <td class="text-right"><% product.exchanged_price | my_number %></td>
                                            <td class="text-right"><% product.total_exchanged_price | my_number %></td>
                                            <td class="text-right"><% product.supplier_allocation | my_number %></td>
                                            <td class="text-right"><% product.foreign_allocation | my_number %></td>
                                            <td class="text-right"><% product.total_price_for_tax | my_number %></td>
                                            <td class="text-center"><% product.import_tax_percent %></td>
                                            <td class="text-right"><% product.import_tax | my_number %></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="card-block" ng-if="form.type == 11">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_hd"
                                role="tab" aria-expanded="false">
                                Chi phí HĐ
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_quoc_te" role="tab" aria-expanded="false">
                                Chi phí quốc tế
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_quoc_te_khong_tinh_thue"
                                role="tab" aria-expanded="false">
                                Chi phí quốc tế không tính thuế nhập khẩu
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi_noi_dia" role="tab" aria-expanded="false">
                                Chi phí nội địa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#phan_bo" role="tab" aria-expanded="false">
                                Phân bổ chi phí tính thuế
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th style="width: 300px">Tên hàng hóa</th>
                                            <th>Mã</th>
                                            <th>Model</th>
                                            <th>ĐVT</th>
                                            <th>SL</th>
                                            <th>Giá NCC (<% form.currency %>)</th>
                                            <th>Thành tiền (<% form.currency %>)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products track by $index">
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>">
                                                <div><% product.product_name %></div>
                                            </td>
                                            <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                            <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
                                            <td class="text-right"><% product.supplier_price | my_number %></td>
                                            <td class="text-right"><% product.total_price | my_number %></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_hd">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên chi phí</th>
                                        <th>Giá trị</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.order_import_request.invoice2.costs">
                                        <td><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td>
                                            <% cost.value %>
                                            <div>Hợp đồng: <% cost.contract_value | number %></div>
                                            <div ng-repeat="p in cost.annex_addition_json">
                                                <b>Phụ lục <% p.code %>:</b><% p.value | number %>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="4">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_quoc_te">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tính thuế</th>
                                    <th>Chi phí <span class="text-danger">(*)</span></th>
                                    <th>Giá trị <span class="text-danger">(*)</span></th>
                                    <th>Đơn vị tiền <span class="text-danger">(*)</span></th>
                                    <th>Tỉ giá <span class="text-danger">(*)</span></th>
                                    <th>Giá trị (VNĐ)</th>
                                    <th>Nhà cung cấp <span class="text-danger">(*)</span></th>
                                    <th>File đính kèm <span class="text-danger">(*)</span></th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.foreign_costs">
                                        <td><% $index + 1 %></td>
                                        <td class="text-center">
                                            <div class="border-checkbox-section" title="Tính thuế">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="cost-tax<% $index %>" ng-model="cost.calculate_tax" disabled>
                                                    <label class="border-checkbox-label m-0" for="cost-tax<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-right"><% cost.value %></td>
                                        <td><% cost.currency %></td>
                                        <td><% cost.exchange_rate %></td>
                                        <td class="text-right"><% cost.exchanged_value | number %></td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="cost.supplier_id" disabled>
                                                <option value="">Chọn NCC</option>
                                                <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id">
                                                    <% t.fullname %>
                                                </option>
                                            </select>
                                        </td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.foreign_costs.length">
                                        <td colspan="10">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_quoc_te_khong_tinh_thue">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2" class="td-width-200">Tên chi phí <span class="text-danger">(*)</span></th>
                                    <th rowspan="2" class="space-normal">Giá trị <span class="text-danger">(*)</span></th>
                                    <th rowspan="2" class="td-width-150">Đơn vị tiền <span class="text-danger">(*)</span></th>
                                    <th rowspan="2" class="space-normal">Tỉ giá <span class="text-danger">(*)</span></th>
                                    <th rowspan="2">Giá trị (VNĐ)</th>
                                    <th colspan="2">VAT</th>
                                    <th rowspan="2">Giá trị sau VAT (VNĐ)</th>
                                    <th rowspan="2" class="td-width-200">Nhà cung cấp <span class="text-danger">(*)</span></th>
                                    <th rowspan="2">File đính kèm <span class="text-danger">(*)</span></th>
                                </tr>
                                <tr>
                                    <th class="td-width-75">%</th>
                                    <th>Số tiền</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.foreign_costs_not_tax">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="td-width-200 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.cost_id']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.cost_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="cost.value_before_vat" disabled>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.value_before_vat']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.value_before_vat'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="td-width-150 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="cost.currency_id" disabled>
                                                <option value="">Chọn đơn vị tiền</option>
                                                <option ng-repeat="c in currencies" ng-value="c.id" ng-selected="cost.currency_id == c.id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.currency_id']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.currency_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" type="text" ng-model="cost.exchange_rate" disabled>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.exchange_rate']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.exchange_rate'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle"><% cost.exchanged_value | number %></td>
                                        <td class="text-right v-align-middle td-width-75">
                                            <input class="form-control text-right" ng-model="cost.vat_percent" disabled />
                                        </td>
                                        <td class="text-right v-align-middle"><% cost.vat_cost | number %></td>
                                        <td class="text-right v-align-middle"><% cost.value | number %></td>
                                        <td class="td-width-200 v-align-middle">
                                            <select class="form-control select2-dynamic" ng-model="cost.supplier_id" disabled >
                                                <option value="">Chọn NCC</option>
                                                <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id">
                                                    <% t.fullname %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.supplier_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item m-0"
                                                    title="<% cost.file_name ? cost.file_name : 'Chọn file' %>">
                                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_not_tax_document<% $index %>" ng-if="!cost.file_name" title="Chọn file"></label>
                                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="foreign_not_tax_document<% $index %>" ng-if="cost.file_name" title="Chọn file"></label>
                                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="foreign_not_tax_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                                    <input ng-disabled="show" class="d-none foreign_not_tax_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="foreign_not_tax_document<% $index %>">
                                                </div>
                                                <a href="<% cost.attachment %>" target="_blank" ng-if="cost.attachment && !cost._file_name"><small>Xem file</small></a>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['foreign_costs_not_tax.' + $index + '.attachment']">
                                                <strong><% errors['foreign_costs_not_tax.' + $index + '.attachment'][0] %></strong>
                                            </span>
                                        </td>

                                    </tr>
                                    <tr ng-if="!form.foreign_costs_not_tax.length">
                                        <td colspan="11">Không có chi phí</td>
                                    </tr>

                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['foreign_costs']">
                                <strong><% errors['foreign_costs'][0] %></strong>
                            </span>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi_noi_dia">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Chi phí</th>
                                        <th rowspan="2" class="cost-cell">Giá trị trước VAT (VNĐ) <span class="text-danger">(*)</span></th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT (VNĐ)</th>
                                        <th rowspan="2">Nhà cung cấp <span class="text-danger">(*)</span></th>
                                        <th rowspan="2">Ghi chú</th>
                                        <th rowspan="2">File đính kèm <span class="text-danger">(*)</span></th>
                                    </tr>
                                    <tr>
                                        <th class="cost-cell">%</th>
                                        <th class="cost-cell">Giá trị</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.inland_costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                                <option value="">Chọn chi phí</option>
                                                <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-right"><% cost.value_before_vat %></td>
                                        <td><% cost.vat_percent %></td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value | number %></td>
                                        <td>
                                            <select class="form-control select2-dynamic supplier-chooser" ng-model="cost.supplier_id" disabled>
                                                <option value="">Chọn NCC</option>
                                                <option ng-repeat="t in form.suppliers" ng-value="t.id" ng-selected="cost.supplier_id == t.id">
                                                    <% t.fullname %>
                                                </option>
                                            </select>
                                        </td>
                                        <td><% cost.note %></td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.inland_costs.length">
                                        <td colspan="9">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="tab-pane p-0" id="phan_bo">
                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Tỉ giá tính thuế</label>
                                        <input class="form-control" type="text" ng-model="form.order_import_request.exchange_rate" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Tổng chi phí NCC (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request.sum_supplier_cost | my_number" disabled>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Tổng chi phí quốc tế tính thuế (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request.sum_foreign_cost_with_tax | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Tổng chi phí quốc tế không tính thuế (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request.sum_foreign_cost_not_tax | my_number" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Chi phí giao nhận hàng nội địa (VNĐ)</label>
                                        <input class="form-control" type="text" ng-value="form.order_import_request.sum_inland_cost | my_number" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" class="space-normal">PI</th>
                                            <th rowspan="2" class="space-normal">Model</th>
                                            <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                            <th rowspan="2" class="td-width-300">Hàng hóa</th>
                                            <th rowspan="2" class="space-normal">ĐVT</th>
                                            <th rowspan="2" class="space-normal">SL</th>
                                            <th rowspan="2" class="space-normal">Giá trị sau thuế nhập khẩu</th>
                                            <th colspan="2" class="space-normal">VAT hàng NK</th>
                                            <th rowspan="2" class="space-normal">Chi phí quốc tế không tính thuế NK</th>
                                            <th rowspan="2" class="space-normal">Chi phí giao nhận hàng nội địa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.order_import_request.products | filter: {val_customs_declaration: 2} track by $index">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle">
                                                <div ng-if="product.pi_number"><b>Số PI:</b> <% product.pi_number %></div>
                                                <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date %></div>
                                            </td>
                                            <td class="v-align-middle">
                                                <% product.model_name %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% product.all_barcodes %>
                                            </td>
                                            <td class="td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td><% product.unit_name %></td>
                                            <td class="text-center"><% product.qty | my_number %></td>
                                            <td class="text-right"><% product.amount_after_vat | numberDecimal4 %></td>
                                            <td class="text-right"><% product.vat_percent | my_number %></td>
                                            <td class="text-right"><% product.vat_cost | my_number %></td>
                                            <td class="text-right"><% product.foreign_cost_not_tax | my_number %></td>
                                            <td class="text-right"><% product.inland_cost | my_number %></td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="form.products.length">
                                            <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-right"><b><% form.order_import_request.total.qty | my_number %></b></td>
                                            <td class="text-right"><b><% form.order_import_request.total.amount_after_vat | my_number %></b></td>
                                            <td class="text-right"></td>
                                            <td class="text-right"><b><% form.order_import_request.total.vat_cost | my_number %></b></td>
                                            <td class="text-right"><b><% form.order_import_request.total.foreign_cost_not_tax | my_number %></b></td>
                                            <td class="text-right"><b><% form.order_import_request.total.inland_cost | my_number %></b></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" >
                <div class="card-header" ng-if="form.comment">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block" ng-if="form.comment">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-header" ng-if="form.control_board_manager_comment">
                    <h4>Ban kiểm soát duyệt</h4>
                </div>
                <div class="card-block" ng-if="form.control_board_manager_comment">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <textarea class="form-control" rows="3" ng-model="form.control_board_manager_comment" disabled></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-header" ng-if="form.board_of_manager_comment">
                    <h4>Ban giám đốc duyệt</h4>
                </div>
                <div class="card-block" ng-if="form.board_of_manager_comment">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <textarea class="form-control" rows="3" ng-model="form.board_of_manager_comment" disabled></textarea>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        @if ($req->canDeny() && $req->type != 11)
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
            <i class="fa fa-times"></i> Không duyệt
        </a>
        @endIf
        @if ($req->canApprove())
        <a href="{{ route('warehouseImportRequest.create') }}?product_import_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo đề nghị nhập kho
        </a>
        @endIf
        @if ($req->canProductImport())
        <a href="{{ route('productImport.create') }}?product_import_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu nhập hàng
        </a>
        @endIf
        @if ($req->canControlBoardApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="controlBoardSubmit(1)" ng-disabled="loading.approve">
                <i ng-if="!loading.approve" class="fa fa-save"></i>
                <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                Duyệt
            </button>
        @endIf
        @if ($req->canControlBoardApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="controlBoardSubmit(2)" ng-disabled="loading.approve">
                <i ng-if="!loading.approve" class="fa fa-save"></i>
                <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                Chuyển duyệt
            </button>
        @endIf
        @if ($req->canControlBoardApprove() && $req->type != 11)
            <button type="button" class="btn btn-danger btn-cons" ng-click="controlBoardSubmit(3)" ng-disabled="loading.approve">
                <i ng-if="!loading.approve" class="fa fa-save"></i>
                <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                Không duyệt
            </button>
        @endIf
        @if ($req->canBoardOfManagerApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="boardOfManagerSubmit(1)" ng-disabled="loading.approve">
                <i ng-if="!loading.approve" class="fa fa-save"></i>
                <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                Duyệt
            </button>
        @endIf
        @if ($req->canBoardOfManagerApprove() && $req->type != 11)
            <button type="button" class="btn btn-danger btn-cons" ng-click="boardOfManagerSubmit(2)" ng-disabled="loading.approve">
                <i ng-if="!loading.approve" class="fa fa-save"></i>
                <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                Không duyệt
            </button>
        @endIf
        @if ($req->canEdit())
        <a href="{{ route('productImportRequest.edit', $req->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('productImportRequest.all') }}" class="btn btn-danger btn-cons">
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
                    <div class="form-group custom-group">
                        <textarea rows="3" class="form-control" ng-model="form.comment"></textarea>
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

    <div class="modal fade" id="controlBoardCommentModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Ban kiểm soát duyệt</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group custom-group">
                        <textarea rows="3" class="form-control" ng-model="form.control_board_manager_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.control_board_manager_comment">
                            <strong><% errors.control_board_manager_comment[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button ng-if="type_control_board_submit == 1" type="button" class="btn btn-success" ng-click="controlBoardManagerApprove()" ng-disabled="loading.approve">
                        <i ng-if="!loading.approve" class="fa fa-save"></i>
                        <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                        Xác nhận
                    </button>
                    <button ng-if="type_control_board_submit == 2" type="button" class="btn btn-success" ng-click="switchBoardManager()" ng-disabled="loading.approve">
                        <i ng-if="!loading.approve" class="fa fa-save"></i>
                        <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                        Xác nhận
                    </button>
                    <button ng-if="type_control_board_submit == 3" type="button" class="btn btn-success" ng-click="controlBoardManagerReject()" ng-disabled="loading.approve">
                        <i ng-if="!loading.approve" class="fa fa-save"></i>
                        <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                        Xác nhận
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="boardOfManagerCommentModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Ban giám đốc duyệt</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group custom-group">
                        <textarea rows="3" class="form-control" ng-model="form.board_of_manager_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.board_of_manager_comment">
                            <strong><% errors.board_of_manager_comment[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button ng-if="type_board_of_manager_submit == 1" type="button" class="btn btn-success" ng-click="boardOfManagerApprove()" ng-disabled="loading.approve">
                        <i ng-if="!loading.approve" class="fa fa-save"></i>
                        <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
                        Xác nhận
                    </button>
                    <button ng-if="type_board_of_manager_submit == 2" type="button" class="btn btn-success" ng-click="boardOfManagerReject()" ng-disabled="loading.approve">
                        <i ng-if="!loading.approve" class="fa fa-save"></i>
                        <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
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
@include('partials.classes.warehouse.InlandImportCost')
@include('partials.classes.warehouse.ForeignImportCostNotTax')
@include('partials.classes.warehouse.ForeignImportCost')
@include('partials.classes.warehouse.OrderImportContractCost')
@include('partials.classes.warehouse.OrderImportContract')
@include('partials.classes.warehouse.ProductImportRequestTabProduct')
@include('partials.classes.warehouse.ProductImportRequestTab')
@include('partials.classes.warehouse.ProductImportRequestDetail')
@include('partials.classes.warehouse.ProductImportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.types = ALL_IMPORT_TYPES;
    $scope.form = new ProductImportRequest(@json($data), 'show');
    $scope.transition_types = TRANSITION_TYPES;
    $scope.suppliers = @json($suppliers);
    $scope.getFileName = getFileName;

    @include('warehouse.product_import_requests.formJs')

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('productImportRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.form.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productImportRequest.forAccounting') }}";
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

    $scope.controlBoardSubmit = function (type) {
        $scope.type_control_board_submit = type;
        $('#controlBoardCommentModal').modal('show');
    }

    $scope.controlBoardManagerApprove = function () {
        let data = $scope.form.submit_data;
        $scope.loading.approve = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('productImportRequest.controlBoardApprove', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productImportRequest.forManager') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.approve = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.controlBoardManagerReject = function() {
        $scope.loading.approve = true;
        let data = {
            control_board_manager_comment: $scope.form.control_board_manager_comment
        };
        $.ajax({
            type: 'POST',
            url: "{{ route('productImportRequest.controlBoardManagerReject', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function (response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productImportRequest.forManager') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.approve = false;

                }
            },
            error: function (err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.approve = false;

            },
            complete: function () {
                $scope.$applyAsync();
            }
        });
    }

    $scope.switchBoardManager = function () {
        let data = $scope.form.submit_data;
        $scope.loading.approve = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('productImportRequest.switchBoardManager', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productImportRequest.forManager') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.approve = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.boardOfManagerSubmit = function (type) {
        $scope.type_board_of_manager_submit = type;
        $('#boardOfManagerCommentModal').modal('show');
    }

    $scope.boardOfManagerApprove = function () {
        let data = $scope.form.submit_data;
        $scope.loading.approve = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('productImportRequest.boardOfManagerApprove', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productImportRequest.forManager') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.approve = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.boardOfManagerReject = function() {
        $scope.loading.approve = true;
        let data = {
            board_of_manager_comment: $scope.form.board_of_manager_comment
        };
        $.ajax({
            type: 'POST',
            url: "{{ route('productImportRequest.boardOfManagerReject', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function (response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productImportRequest.forManager') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.approve = false;

                }
            },
            error: function (err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.approve = false;

            },
            complete: function () {
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@include('partials.confirm')
@endsection
