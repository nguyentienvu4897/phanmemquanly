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
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hợp đồng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Số hợp đồng..."
                                    ng-model="form.buy_contract2_code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="form.buyContract2Search()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.parent_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số phụ lục</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.id">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <select class="form-control" ng-model="form.contract.supplier_id" disabled>
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == form.contract.supplier_id">
                                    <% s.fullname %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.contract.supplier.type == 1">
                        <div class="form-group">
                            <label class="form-label">CMT</label>
                            <input class="form-control" value="<% form.contract.supplier.identity_card_number %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.contract.supplier.type == 2 || form.contract.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">MST</label>
                            <input class="form-control" value="<% form.contract.supplier.tax_code %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control" value="<% form.contract.supplier.mobile %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.contract.supplier.fax %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.contract.supplier.type == 2 || form.contract.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">Người đại diện</label>
                            <select class="form-control" ng-model="form.contract.deputy_id" disabled>
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="d in form.contract.supplier.deputies" ng-value="d.id" ng-selected="form.contract.deputy_id == d.id"><% d.name %></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.contract.supplier.type == 2 || form.contract.supplier.type == 3">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" ng-model="form.contract.deputy_role" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Đơn vị tiền tệ</label>
                           <input type="text" class="form-control" ng-model="form.contract.currency" disabled/>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
							<textarea class="form-control" rows="3" ng-model="form.contract.note" disabled></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Tài khoản</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4" ng-if="form.contract.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-model="form.contract.account_number" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.contract.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control" ng-model="form.contract.account_name" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.contract.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.contract.bank_name" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.contract.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control" ng-model="form.contract.bank_province_id" disabled>
                                <option value="" ng-selected="!form.contract.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces track by $index"
                                        ng-selected="form.contract.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.contract.supplier.type != 3">
                        <div class="form-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.contract.bank_branch" type="text" disabled>
                        </div>
                    </div>
                    <div ng-if="form.contract.supplier.type == 3" class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tài khoản NCC</label>
                            <select class="form-control" ng-model="form.contract.supplier_bank_id" disabled>
                                <option value="" ng-selected="!form.contract.supplier_bank_id">Chọn tài khoản</option>
                                <option ng-repeat="b in form.contract.supplier.supplier_banks"
                                        ng-selected="form.contract.supplier_bank_id == b.id"
                                        value="<% b.id %>">
                                    <% b.account_name %> - <% b.account_number %> - <% b.bank_name %>
                                </option>
                            </select>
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
                             Chi tiết hợp đồng
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive basic-table">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" style="min-width: 300px">Tên hàng hóa</th>
                                        <th rowspan="2">Mã</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2">Code đặt hàng</th>
                                        <th rowspan="2">ĐVT</th>
                                        <th rowspan="2">SL hợp đồng</th>
                                        <th rowspan="2">SL giảm </th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Thành tiền</th>
                                        <th colspan="4">Chi tiết</th>
                                        <th rowspan="2">
                                            <button class="btn btn-link text-success p-0"
                                                ng-click="searchProduct({buy_contract2_id: form.contract.id, request_type: 'annex'})" ng-disabled="!form.contract">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Yêu cầu</th>
                                        <th>Khách hàng</th>
                                        <th>SL hợp đồng</th>
                                        <th>SL giảm</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="product in form.products track by $index">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" style="min-width: 300px;  white-space: normal;">
                                            <div><b><% product.product_name %></b></div>
											<div><b>Tên tiếng Việt:</b> <% product.product.name %></div>
                                            <div ng-if="product.note"><b>Note:</b> <% product.note %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.model_name || product.model.name %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.all_barcodes %></td>
                                        <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center"><% product.contract_qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
                                        <td rowspan="<% product.rowspan %>" class="text-right">
                                            <% product.supplier_price | number %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="text-right"><% product.total_decrease | number %></td>

                                        <td colspan="4" class="p-0 border-none"></td>
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="d in product.details">
                                        <td>
                                            <div ng-if="d.type == 1">
                                                <a target="_blank" href="/admin/orders/order_request2/<% d.order_request.id %>/show"><% d.order_request.code %></a>
                                                - <% d.order_request.employee_create.info.fullname %> - <% d.order_request.employee_create.info.department.code %>
                                            </div>
                                            <div ng-if="d.type == 2">
                                                <a target="_blank" href="/admin/orders/order_summary2/<% d.order_summary.id %>/show"><% d.order_summary.code %></a>
                                                - Tồn kho công ty
                                            </div>
                                            <div ng-if="d.type == 3">
                                                Đặt bổ sung
                                            </div>
                                        </td>
                                        <td><% d.customer_name %></td>
                                        <td><% d.contract_qty | number:0 %></td>
                                        <td class="text-center">
                                            <input class="form-control short-quantity" ng-model="d.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.products.length == 0">
                                        <td colspan="14">Không có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['products'][0] %></strong>
                            </span>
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
                    <div class="col-md-3 offset-md-6 text-right">
                        Giá trị trước điều chỉnh
                    </div>
                    <div class="col-md-3 p-b-5">
                        <input class="form-control text-right" ng-value="form.contract_value_before_annex | number"
                            type="text" disabled>
                    </div>
                </div>
				<div class="row">
                    <div class="col-md-3 offset-md-6 text-right">
                        Tổng điều chỉnh giảm
                    </div>
                    <div class="col-md-3 p-b-5">
                        <input class="form-control text-right" ng-value="form.total_decrease | number"
                            type="text" disabled>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['total_decrease'][0] %></strong>
                        </span>
                    </div>
                </div>
				<div class="row">
                    <div class="col-md-3 offset-md-6 text-right">
                        Giá trị sau điều chỉnh
                    </div>
                    <div class="col-md-3 p-b-5">
                        <input class="form-control text-right" ng-value="form.contract_value_after_annex | number"
                            type="text" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')

