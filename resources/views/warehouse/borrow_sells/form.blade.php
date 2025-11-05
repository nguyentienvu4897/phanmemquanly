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
                            <label class="form-label">Chọn phiếu yêu cầu xuất bán hàng mượn</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchBorrowSellRequest.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                {{-- <input type="text" class="form-control" placeholder="Phiếu yêu cầu xuất bán hàng mượn..."
                                    value="<% form.parent.code %>" disabled> --}}
                                <div class="form-control">
                                    <a target="_blank" href="/admin/warehouse/borrow_sells/<% form.parent.id %>/show"><% form.parent.code %></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['borrow_sell_request_id']">
                                <strong><% errors['borrow_sell_request_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Hợp đồng / đơn hàng</label>
                            <span class="form-control" ng-bind-html="trustAsHtml(form.contract.link)"></span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Phiếu xuất mượn</label>
                            <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn phiếu xuất mượn</div>
                                <div ng-if="form.product_export_requests" ng-repeat="item in form.product_export_requests"
                                    class="m-1 px-2 py-1 btn btn-secondary">
                                    <a class="text-light" href="/admin/warehouse/product_export_requests/<% item.id %>/show"><% item.code %></a>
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
                    <div class="col-md-3">
                        <div class="form-group">
                            <b>Tài khoản nợ: </b>1311
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <b>Tài khoản doanh thu: </b>5111
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <b>Tài khoản kho: </b>157
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <b>Tài khoản giá vốn: </b>632
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <b>Tài khoản chiết khấu: </b>5211
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <b>Tài khoản thuế: </b>33311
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

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"></label>
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" ng-checked="form.bear_the_shipping == 1"
                                           id="bear_the_shipping" ng-model="form.bear_the_shipping">
                                    <label class="border-checkbox-label m-0" for="bear_the_shipping">KD chịu vận chuyển</label>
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
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                           role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                           ng-class="{'active': form.active_product == $index}" >
                            <% tab.name %>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom" ng-if="form.contract.id">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive" ng-if="form.borrow_sell_request_id">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Đơn vị tính</th>
                                    <th rowspan="2">Giá niêm yết</th>
                                    <th rowspan="2" ng-if="form.has_rebate_price">Chiết khấu</th>
                                    <th rowspan="2">Giảm giá</th>
                                    <th rowspan="2">Đơn giá bán</th>
                                    <th rowspan="2">Thành tiền</th>
                                    <th colspan="3" class="text-center">Số lượng</th>
                                    <th colspan="3" class="text-center">Chi tiết</th>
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
                                <tr ng-repeat-start="product in form.products" ng-class="{'invalid': !product.is_valid}">
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><% product.product_name %></div>
                                        <div><b>Model: </b><% product.model_name %></div>
                                        <div><b>Mã: </b><% product.code %></div>
                                        <div><b>Thương hiệu: </b><% product.brand_name %></div>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.unit_name %> <% product.unit_coefficient != 1 ? '(x' + product.unit_coefficient + ')' : '' %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle" ng-if="form.has_rebate_price"><% product.rebate_price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.discount_price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price_after_extra | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.total_amount_after_extra | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% form.tabs.length ? product.contract_qty : product.product.quantity | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.product.exported_qty | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_sell_qty | number %></td>
                                    <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                    <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                        Chưa có phiếu mượn
                                    </td>
                                </tr>
                                <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_sell, 'invalid': !d.is_valid}">
                                    <td class="text-center v-align-middle">
                                        <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                            <% d.product_export_request.code %>
                                        </a>
                                    </td>
                                    <td class="text-center v-align-middle"><% d.borrowed_qty %></td>
                                    <td class="text-center v-align-middle">
                                        <input class="form-control short-quantity" ng-model="d.qty" ng-disabled="form.tabs.length">
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                    </span>
                                    </td>
                                    <td class="text-center"><% d.total_amount_detail_allocated | number%></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="form.vat_percent > 0">
                                    <td class="text-center" colspan="<% form.has_rebate_price ? '7' : '6' %>"><b>Thành tiền</b></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra | number %></b></td>
                                </tr>
                                <tr ng-if="form.vat_percent > 0">
                                    <td class="text-center" colspan="<% form.has_rebate_price ? '7' : '6' %>"><b>VAT(<% form.vat_percent %>%)</b></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra_vat | number %></b></td>
                                </tr>
                                <tr>
                                    <td class="text-center" colspan="<% form.has_rebate_price ? '7' : '6' %>"><b>Tổng</b></td>
                                    <td class="text-center"><b><% form.sum_amount_after_extra_after_vat | number %></b></td>
                                </tr>
                                <tr ng-if="form.sale_invoice > 0 && !form.has_rebate_price">
                                    <td colspan="<% form.has_rebate_price ? '7' : '6' %>" class="text-center"><b>Giảm giá (<% form.sale_invoice_percent | my_number %>%)</b></td>
                                    <td class="text-center"><b><% form.sale_invoice | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.sale_invoice > 0 && form.has_rebate_price">
                                    <td colspan="<% form.has_rebate_price ? '7' : '6' %>" class="text-center"><b>Giảm giá</b></td>
                                    <td class="text-center"><b><% form.sale_invoice | number:0 %></b></td>
                                </tr>
                                <tr ng-if="form.rebate_price > 0 && form.has_rebate_price">
                                    <td colspan="<% form.has_rebate_price ? '7' : '6' %>" class="text-center"><b>Chiết khấu</b></td>
                                    <td class="text-center"><b><% form.rebate_price | number:0 %></b></td>
                                </tr>
                                </tbody>
                            </table>

                        </div>
                        <div ng-if="!form.borrow_sell_request_id">Chưa chọn phiếu yêu cầu</div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['products']">
                            <strong><% errors['products'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index" >
                        <div class="table-responsive" ng-if="form.borrow_sell_request_id">
                            <table class="table table-bordered no-more-tables table-head-border" >
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Đơn vị tính</th>
                                    <th rowspan="2">Giá niêm yết</th>
                                    <th rowspan="2">Giảm giá</th>
                                    <th rowspan="2">Đơn giá bán</th>
                                    <th rowspan="2">Thành tiền</th>
                                    <th colspan="3" class="text-center">Số lượng</th>
                                    <th colspan="3" class="text-center">Chi tiết</th>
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
                                <tr ng-repeat-start="product in tab.products">
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><% product.contract_product.product_name %></div>
                                        <div><b>Model: </b><% product.contract_product.model_name %></div>
                                        <div><b>Mã: </b><% product.contract_product.code %></div>
                                        <div><b>Thương hiệu: </b><% product.contract_product.brand_name %></div>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_product.unit_name %> <% product.contract_product.unit_coefficient != 1 ? '(x' + product.contract_product.unit_coefficient + ')' : '' %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% (product.discount_price) | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.price_after_extra | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.total_amount_after_extra | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.contract_qty | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.exported_qty | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_sell_qty | number %></td>
                                    <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                    <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                        Chưa có phiếu mượn
                                    </td>
                                </tr>
                                <tr ng-repeat="d in product.details">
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
                                    <td class="text-center"><% d.total_amount_detail_allocated | number%></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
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

        <div class="card" ng-if="form_approve">
            <div class="card-header">
                <h4>Thông tin hạch toán</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    @include('partials.sale.support_accounting.index', ['object_name' => 'form_approve', 'is_preview' => true])
                </div>
            </div>
        </div>
    </div>
</div>
