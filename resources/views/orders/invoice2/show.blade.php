@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Chi tiết Invoice {{ $object->code }}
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
                                <label class="form-label">Nhà cung cấp</label>
                                <select class="form-control select2 select-supplier" ng-model="form.supplier_id" disabled>
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Số hợp đồng</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Số hợp đồng..."
                                           ng-model="form.buy_contract2_code" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Số Invoice</label>
                                <input class="form-control" ng-model="form.code" ng-disabled="form.id" type="text" disabled />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Ngày Invoice</label>
                                <input class="form-control date" type="text" ng-model="form.invoice_date" disabled />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Nước xuất khẩu</label>
                                <select class="form-control select2" ng-model="form.nation_id" disabled >
                                    <option value="">Chọn nước xuất khẩu</option>
                                    <option ng-repeat="s in nations" value="<% s.id %>" ng-selected="s.id == form.nation_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Điều kiện giao hàng</label>
                                <select class="form-control select2 select-currency" ng-model="form.delivery_condition_id" disabled>
                                    <option value="">Điều kiện giao hàng</option>
                                    <option ng-repeat="s in form.conditions" value="<% s.id %>" ng-selected="s.id == form.delivery_condition_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Địa chỉ lấy hàng</label>
                                <input class="form-control" ng-model="form.address" disabled />
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Cảng đi</label>
                                <select class="form-control select2 select-currency" ng-model="form.start_port_id"  disabled>
                                    <option value="">Cảng đi</option>
                                    <option ng-repeat="s in form.ports" value="<% s.id %>" ng-selected="s.id == form.start_port_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Cảng đến</label>
                                <select class="form-control select2 select-currency" ng-model="form.end_port_id" disabled>
                                    <option value="">Cảng đến</option>
                                    <option ng-repeat="s in ports" value="<% s.id %>" ng-selected="s.id == form.end_port_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" />
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label>File đính kèm (PDF): </label>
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
                <div class="card-header d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                    <div class="border-checkbox-section my-auto mr-3" title="Xem chi tiết">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                            <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation tab-sticky" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#invoice" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('invoice')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('invoice')" title="Vui lòng kiểm tra lại mục này"></i> Invoice
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="invoice">
                            <div class="card-header d-flex">
                                <h4>1. Hàng hóa</h4>
                            </div>
                            <div class="mb-5 basic-table" style="max-height: 700px;">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="space-normal">PI</th>
                                            <th class="space-normal">Model</th>
                                            <th class="space-normal">Code đặt hàng</th>
                                            <th class="td-width-300">Hàng hóa</th>
                                            <th class="space-normal">ĐVT</th>
                                            <th class="space-normal">Tổng SL</th>
                                            <th class="space-normal">Đơn giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Thành tiền (<% form.currency.name %>)</th>
                                            <th>Khách hàng</th>
                                            <th class="space-normal">SL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <div ng-if="product.pi_number"><b>Số PI:</b> <% product.pi_number %></div>
                                                <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date %></div>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.all_barcodes %></td>
                                            <td rowspan="<% product.rowspan %>" class="td-width-300 v-align-middle">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                                <% product.qty | number %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat="c in product.details">
                                            <td rowspan="<% c.rowspan %>" class="text-right v-align-middle">
                                                <% c.price | numberDecimal4 %>
                                            </td>
                                            <td rowspan="<% c.rowspan %>" class="text-right v-align-middle">
                                                <% c.amount | number %>
                                            </td>
                                            <td class="v-align-middle td-width-300">
                                                <div ng-if="c.type == 1">
                                                    <% c.customer.code %>
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>

                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% c.date_needed %></div>
                                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                    </div>
                                                </div>

                                                <div ng-if="c.type == 2">
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>
                                                    <b>Tồn kho</b>
                                                </div>
                                            </td>
                                            <td class="v-align-middle"><% c.qty %></td>
                                        </tr>
                                        <tr ng-repeat-end class="p-0 border-none"></tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="11">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-header d-flex">
                                <h4>2. Khuyến mại</h4>
                            </div>
                            <div class="mb-5 basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-300">Hàng hóa</th>
                                            <th>ĐVT</th>
                                            <th class="space-normal">Phương thức giao</th>
                                            <th class="space-normal">Nhóm cảng đến</th>
                                            <th class="space-normal">Ngày DK giao</th>
                                            <th class="space-normal">SL</th>
                                            <th class="space-normal">Đơn giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Thành tiền (<% form.currency.name %>)</th>
                                            <th class="space-normal">Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Bảo hành</th>
                                            <th class="space-normal">Dự kiến về cảng</th>
                                            <th class="space-normal">Dự kiến về kho</th>
                                            <th class="space-normal">
                                                <p class="mb-1"> Khai hải quan </p>
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="check_all_customs_declaration" ng-model="form.check_all_customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="check_all_customs_declaration"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.promotions">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                                <div><b>Model:</b> <% product.model_name %></div>
                                            </td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.method" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150"><% product.delivery_expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle">
                                                <% product.qty %>
                                                <div>Hợp đồng: <% product.contract_qty | number %></div>
                                                <div ng-repeat="p in product.annex_addition_json">
                                                    <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                                </div>
                                            </td>
                                            <td class="v-align-middle text-right"> <% product.price | numberDecimal4 %> </td>
                                            <td class="v-align-middle text-right"><% product.amount | number %></td>
                                            <td class="v-align-middle text-right"><% product.price_after_discount | numberDecimal4 %></td>
                                            <td class="v-align-middle text-right"><% product.amount_after_discount | number %></td>
                                            <td class="v-align-middle text-right"><% product.guarantee %></td>
                                            <td class="v-align-middle text-right"><% product.expected_port | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle text-right"><% product.expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle text-center">
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration_<% $index %>" ng-model="product.customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.promotions.length">
                                            <td colspan="10">Không có hàng khuyến mại</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>3. Hàng bảo hành</h4>
                            </div>
                            <div class="mb-5 basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="space-normal">STT</th>
                                            <th class="td-width-300">Hàng hóa</th>
                                            <th class="space-normal">ĐVT</th>
                                            <th class="space-normal">Phương thức giao</th>
                                            <th class="space-normal">Nhóm cảng đến</th>
                                            <th class="space-normal">Ngày DK giao</th>
                                            <th class="space-normal">SL</th>
                                            <th class="space-normal">Đơn giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Thành tiền (<% form.currency.name %>)</th>
                                            <th class="space-normal">Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Bảo hành</th>
                                            <th class="space-normal">Dự kiến về cảng</th>
                                            <th class="space-normal">Dự kiến về kho</th>
                                            <th class="space-normal">
                                                <p class="mb-1">Khai hải quan</p>
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="form.check_all_customs_declaration_guarantee" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.product_guarantees">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                                <div><b>Model:</b> <% product.model_name %></div>
                                            </td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.method" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150"><% product.delivery_expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle">
                                                <% product.qty %>
                                                <div>Hợp đồng: <% product.contract_qty | number %></div>
                                                <div ng-repeat="p in product.annex_addition_json">
                                                    <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                                </div>
                                            </td>
                                            <td class="v-align-middle text-right"><% product.price | numberDecimal4 %></td>
                                            <td class="v-align-middle text-right"><% product.amount | number %></td>
                                            <td class="v-align-middle text-right"><% product.price_after_discount | numberDecimal4 %></td>
                                            <td class="v-align-middle text-right"><% product.amount_after_discount | number %></td>
                                            <td class="v-align-middle text-right"><% product.guarantee %></td>
                                            <td class="v-align-middle text-right"><% product.expected_port | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle text-right"><% product.expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle text-center">
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="product.customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.product_guarantees.length">
                                            <td colspan="10">Không có hàng bảo hành</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>4. Hàng thừa thiếu</h4>
                            </div>
                            <div class="mb-5 basic-table">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th class="space-normal">STT</th>
                                            <th class="td-width-300">Hàng hóa</th>
                                            <th class="space-normal">ĐVT</th>
                                            <th class="space-normal">Phương thức giao</th>
                                            <th class="space-normal">Nhóm cảng đến</th>
                                            <th class="space-normal">Ngày DK giao</th>
                                            <th class="space-normal">SL</th>
                                            <th class="space-normal">Đơn giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Thành tiền (<% form.currency.name %>)</th>
                                            <th class="space-normal">Đơn giá sau giảm giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Thành tiền sau giảm giá (<% form.currency.name %>)</th>
                                            <th class="space-normal">Bảo hành</th>
                                            <th class="space-normal">Dự kiến về cảng</th>
                                            <th class="space-normal">Dự kiến về kho</th>
                                            <th class="space-normal">
                                                <p class="mb-1">Khai hải quan</p>
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="form.check_all_customs_declaration_guarantee" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.product_discrepancies">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                                <div><b>Model:</b> <% product.model_name %></div>
                                            </td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.method" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150"><% product.delivery_expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle">
                                                <% product.qty %>
                                                <div>Hợp đồng: <% product.contract_qty | number %></div>
                                                <div ng-repeat="p in product.annex_addition_json">
                                                    <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                                </div>
                                            </td>
                                            <td class="v-align-middle text-right"><% product.price | numberDecimal4 %></td>
                                            <td class="v-align-middle text-right"><% product.amount | number %></td>
                                            <td class="v-align-middle text-right"><% product.price_after_discount | numberDecimal4 %></td>
                                            <td class="v-align-middle text-right"><% product.amount_after_discount | number %></td>
                                            <td class="v-align-middle text-right"><% product.guarantee %></td>
                                            <td class="v-align-middle text-right"><% product.expected_port | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle text-right"><% product.expected_time | toDate | date:'dd/MM/yyyy' %></td>
                                            <td class="v-align-middle text-center">
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration_guarantee<% $index %>" ng-model="product.customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration_guarantee<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.product_discrepancies.length">
                                            <td colspan="10">Không có hàng thừa thiếu</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>5. Chi phí</h4>
                            </div>
                            <div class="mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Tên chi phí</th>
                                            <th>Giá trị</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.costs">
                                            <td><% $index + 1 %></td>
                                            <td><% cost.name %></td>
                                            <td><% cost.value %></td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="4">Không có chi phí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header">
                                <h4>6. Thông tin thanh toán</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Tổng tiền hàng
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.total_product_cost | number %>" type="text"
                                                disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Tổng chi phí
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.sum_cost | number %>" type="text"
                                                disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Tổng giảm giá
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" ng-model="form.sale_invoice" type="text" disabled/>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Tổng giá trị Invoice
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.amount_invoice | number %>" type="text"
                                                disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Tiền đã thanh toán theo HĐ
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" ng-model="form.payed_contract" type="text"
                                                disabled />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Tiền đã thanh toán theo Invoice
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" ng-model="form.payed_invoice" type="text" disabled />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        Tiền phải thanh toán theo Invoice
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.payment_invoice | number %>" type="text"
                                                disabled />
                                    </div>
                                </div>
                            </div>
                            <div class="card-header d-flex">
                                <h4>7. Thanh toán</h4>
                            </div>
                            <div class="mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>% thanh toán</th>
                                        <th>Số tiền thanh toán</th>
                                        <th>Hình thức thanh toán</th>
                                        <th>Ngày thanh toán</th>
                                        <th>Ghi chú thanh toán</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="item in form.payments">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td class="v-align-middle"><% item.percent %></td>
                                        <td class="v-align-middle"><% item.amount %></td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-model="item.payment_method" disabled>
                                                <option value="">Chọn hình thức</option>
                                                <option ng-repeat="m in form.payment_methods" ng-value="m" ng-selected="m == item.payment_method">
                                                    <% m %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle"><% item.payment_time %></td>
                                        <td class="v-align-middle"><% item.note %></td>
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
        @if ($object->canCreateArrivedNotify2())
            <a href="{{ route('productArrivedNotify2.create') }}?invoice2_id={{ $object->id }}" class="btn btn-success btn-cons">
                Tạo phiếu báo hàng về
            </a>
        @endif
        @if ($object->canOrderImportRequest())
            <a href="{{ route('orderImportRequest.create') }}?invoice2_id={{ $object->id }}" class="btn btn-success btn-cons">
                Tổng hợp chi phí nhập khẩu
            </a>
        @endif
        @if ($object->canEdit())
        <a href="{{ route('invoice2.edit', $object->id) }}" title="Sửa" class="btn btn-success btn-cons">
            Sửa Invoice
        </a>
        @endif
        <a href="{{ route('invoice2.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.Invoice2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new Invoice2(@json($object), {mode: 'show', scope: $scope});
    $scope.getFileName = getFileName;
    @include('orders.invoice2.formJs')



})
</script>
@endsection
