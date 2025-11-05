<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn hợp đồng / đơn hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchAllContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                    value="<% form.contract.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contractable_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Loại</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control" ng-model="form.type" ng-change="getParentInfo()" disabled>
                                        <option value="">Chọn loại</option>
                                        <option ng-repeat="t in types" value="<% t.id %>" ng-selected="t.id == form.type"><% t.name %></option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['type'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.firm_contract_id">
                                <div class="form-group">
                                    <label class="form-label">Nhóm VAT</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control" ng-model="form.firm_tab_vat_percent"
                                            ng-change="selectVatPercent()" ng-disabled="form.id">
                                        <option value="">Chọn nhóm VAT</option>
                                        <option ng-repeat="vat_percent in form.contract.vat_percent_options" value="<% vat_percent %>" ng-selected="form.firm_tab_vat_percent == vat_percent">
                                            VAT <% vat_percent | my_number %>%
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.firm_tab_id">
                                        <strong><% errors.firm_tab_vat_percent %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group" ng-if="form.firm_contract_id">
                                    <label class="form-label">Chọn nhóm hàng hóa</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control" ng-select2 multiple ng-model="form.firm_tab_ids"
                                            ng-change="getParentInfo()" ng-disabled="form.id">
                                        <option value="">Chọn nhóm hàng hóa</option>
                                        <option ng-repeat="t in form.firm_contract_tab_selected" ng-value="t.id" ng-selected="arrayInclude(form.firm_tab_ids, t.id)">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.firm_contract_tab_id">
                                <strong><% errors.firm_contract_tab_id[0] %></strong>
                            </span>
                                </div>
                            </div>
                        </div>


                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Phiếu xuất mượn</label>
                            <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn phiếu xuất mượn</div>
                                <div ng-if="form.product_export_requests" ng-repeat="item in form.product_export_requests"
                                    class="m-1 px-2 py-1 btn btn-info">
                                    <a class="text-light" href="/admin/warehouse/product_export_requests/<% item.id %>/show"><% item.code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeRequest($index)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 px-2 py-1" ng-if="form.contract.id">
                                    <a href="javascript:void(0)" class="text-light btn btn-info" title="Thêm phiếu xuất mượn" ng-click="searchProductExportRequest.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                        <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Mã khách hàng: </b><% form.contract.customer.code || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.contract.customer_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>CMT/MST: </b><% form.contract.identity_card_number || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Số điện thoại: </b><% form.contract.customer.mobile || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <b>Địa chỉ: </b><% form.contract.customer_address || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.contract.customer_type == 2">
                        <div class="form-group">
                            <b>Người liên hệ: </b><% form.contract.customer_contact_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.contract.customer_type == 2">
                        <div class="form-group">
                            <b>Điện thoại liên hệ: </b><% form.contract.customer_contact_phone || '_____' %>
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
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                           role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index" ng-if="form.firm_tab_ids.length">
                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                           ng-class="{'active': form.active_product == $index}" >
                            <% tab.name %>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom" ng-if="form.contract.id">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border" >
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Đơn vị tính</th>
                                    <th rowspan="2">Giá niêm yết</th>
                                    <th rowspan="2" ng-if="form.wr_service_contract_id">Chiết khấu</th>
                                    <th rowspan="2">Giảm giá</th>
                                    <th rowspan="2">Đơn giá bán</th>
                                    <th colspan="3" class="text-center">Số lượng</th>
                                    <th colspan="3" class="text-center">Chi tiết</th>
                                    <th rowspan="2">Thành tiền</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Hợp đồng</th>
                                    <th class="text-center">Đã xuất kho</th>
                                    <th class="text-center">Bán hàng mượn</th>
                                    <th style="min-width: 120px">Phiếu mượn</th>
                                    <th style="min-width: 100px">Đang mượn</th>
                                    <th style="min-width: 100px">Bán</th>
                                </tr>
                                </thead>
                                <tbody>

                                <tr ng-repeat-start="product in form.products track by $index" ng-class="{'disabled': !product.can_sell, 'invalid': !product.is_valid}">
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><% product.product_name %></div>
                                        <div><b>Model: </b><% product.model_name %></div>
                                        <div><b>Mã: </b><% product.code %></div>
                                        <div><b>Thương hiệu: </b><% product.brand_name %></div>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.unit_name %> <% product.unit_coefficient != 1 ? '(x' + product.unit_coefficient + ')' : '' %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-right v-align-middle" ng-if="form.has_rebate_price"><% product.rebate_price | number:0 %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.discount_price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price_after_extra | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.quantity | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.exported_qty | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_sell_qty | number %></td>
                                    <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                    <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                        Chưa có phiếu mượn
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.total_amount_after_extra | number:0 %></td>
                                </tr>
                                <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_sell, 'invalid': !d.is_valid}">
                                    <td class="text-center v-align-middle">
                                        <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                            <% d.product_export_request.code %>
                                        </a>
                                    </td>
                                    <td class="text-center v-align-middle"><% d.borrowed_qty %></td>
                                    <td class="text-center v-align-middle">
                                        <input class="form-control short-quantity" ng-model="d.qty" ng-disabled="form.firm_contract_id">
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                    </span>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>


                                <tr ng-if="form.vat_percent > 0">
                                    <td colspan="<% form.has_rebate_price ? '13' : '12' %>" class="text-center"><b>Thành tiền</b></td>
                                    <td class="text-right"><b><% form.sum_amount_after_extra | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.vat_percent > 0">
                                    <td colspan="<% form.has_rebate_price ? '13' : '12' %>" class="text-center"><b>VAT(<% form.vat_percent | my_number %>%)</b></td>
                                    <td class="text-right"><b><% form.sum_amount_after_extra_vat | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.products.length">
                                    <td colspan="<% form.has_rebate_price ? '13' : '12' %>" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-right"><b><% form.sum_amount_after_extra_after_vat | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.sale_invoice > 0 && !form.has_rebate_price">
                                    <td colspan="<% form.has_rebate_price ? '13' : '12' %>" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | my_number %>%)</b></td>
                                    <td class="text-right"><b><% (form.sum_amount_after_extra * form.sale_invoice / form.cost_after_commission) | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.sale_invoice > 0 && form.has_rebate_price">
                                    <td colspan="<% form.has_rebate_price ? '13' : '12' %>" class="text-center"><b>Giảm giá</b></td>
                                    <td class="text-right"><b><% form.sale_invoice | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.rebate_price > 0 && form.has_rebate_price">
                                    <td colspan="<% form.has_rebate_price ? '13' : '12' %>" class="text-center"><b>Chiết khấu</b></td>
                                    <td class="text-right"><b><% form.rebate_price | number:0 %></b></td>
                                </tr>
                                <tr ng-if="!form.products.length">
                                    <td colspan="<% form.has_rebate_price ? '13' : '12' %>">Không có hàng hóa</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div ng-if="!form.contract.id">Chưa chọn hợp đồng</div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['products']">
                            <strong><% errors['products'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index" ng-if="form.firm_tab_ids.length">
                        <table class="table table-bordered no-more-tables table-head-border" >
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Đơn vị tính</th>
                                <th rowspan="2">Giá niêm yết</th>
                                <th rowspan="2">Giảm giá</th>
                                <th rowspan="2">Đơn giá bán</th>
                                <th colspan="3" class="text-center">Số lượng</th>
                                <th colspan="3" class="text-center">Chi tiết</th>
                                <th rowspan="2">Thành tiền</th>
                            </tr>
                            <tr>
                                <th class="text-center">Hợp đồng</th>
                                <th class="text-center">Đã xuất kho</th>
                                <th class="text-center">Bán hàng mượn</th>
                                <th style="min-width: 120px">Phiếu mượn</th>
                                <th style="min-width: 100px">Đang mượn</th>
                                <th style="min-width: 100px">Bán</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat-start="product in tab.products" ng-class="{'invalid': !product.is_valid}">
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>">
                                    <div><% product.contract_product.product_name %></div>
                                    <div><b>Model: </b><% product.contract_product.model_name %></div>
                                    <div><b>Mã: </b><% product.contract_product.code %></div>
                                    <div><b>Thương hiệu: </b><% product.contract_product.brand_name %></div>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_product.unit_name %> <% product.unit_coefficient != 1 ? '(x' + product.unit_coefficient + ')' : '' %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.contract_product.price | number:0 %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% (product.discount_price) | number:0 %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price_after_extra | number:0 %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.quantity | number:0 %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.exported_qty | number:0 %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_sell_qty | number %></td>
                                <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                    Chưa có phiếu mượn
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.total_amount_after_extra | number:0 %></td>
                            </tr>
                            <tr ng-repeat="d in product.details" ng-class="{'invalid': !d.is_valid}">
                                <td class="text-center v-align-middle">
                                    <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                        <% d.product_export_request.code %>
                                    </a>
                                </td>
                                <td class="text-center v-align-middle"><% d.borrowed_qty %></td>
                                <td class="text-center v-align-middle">
                                    <input class="form-control short-quantity" ng-model="d.qty">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="!tab.products.length">
                                <td colspan="12">Không có hàng hóa</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.need_contract_info">
            <div class="card-header">
                <h4>Thông tin thanh toán hợp đồng (<% form.contract.code %>)</h4>
                <div class="card-header-right">
                    <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                </div>
            </div>
            <div class="card-block collapse show" id="footer">
				@include('warehouse.borrow_sell_requests.payment-info')
            </div>
        </div>
    </div>
</div>
