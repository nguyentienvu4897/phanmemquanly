<style>
    .quotation-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
    .nav-quotation.nav-tabs .nav-link.active {
        background: #fff;
        color: #007bff;
    }
</style>
<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin Hợp đồng - Khách hàng</h4>
                <div class="ml-auto">
                    Ngày tạo: <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hợp đồng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                       ng-model="form.parent_contract.code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['parent_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số phụ lục</label>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.id">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.parent_contract.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_mobile" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_address" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.parent_contract.identity_card_number" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày cấp</label>
                            <input class="form-control" type="text" disabled
                                   value="<% form.parent_contract.identity_card_date ? (form.parent_contract.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Nơi cấp</label>
                            <select class="form-control" ng-model="form.parent_contract.identity_card_place" disabled>
                                <option value="" ng-selected="!form.parent_contract.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces" ng-value="province.id"
                                        ng-selected="form.parent_contract.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.parent_contract.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Người đại diện</label>
                            <input class="form-control" type="text" ng-value="form.parent_contract.deputy_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.parent_contract.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" type="text" ng-value="form.parent_contract.deputy_role" disabled>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.parent_contract.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4" ng-if="form.parent_contract.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Thông tin hàng hóa</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <ul class="nav nav-tabs  tabs nav-quotation nav-quotation-detail" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                                   role="tab" aria-expanded="true"> Hàng hóa </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_dinh_kem"
                                   role="tab" aria-expanded="false">Dịch vụ đính kèm</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_phi"
                                   role="tab" aria-expanded="false">Chi phí</a>
                            </li>
                            <li class="nav-item" ng-if="form.allowDiscountDelivery">
                                <a class="nav-link" data-toggle="tab" href="#van_chuyen"
                                   role="tab" aria-expanded="false">Vận chuyển</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#template"
                                   role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0 active" id="hang_hoa">
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Ảnh</th>
                                        <th rowspan="2">Tên hàng</th>
                                        <th rowspan="2">Mã hàng</th>
                                        <th rowspan="2">ĐVT</th>
                                        <th colspan="2">Số lượng</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Thành tiền</th>
                                        <th rowspan="2">Doanh số vượt trội</th>
                                        <th rowspan="2">Đơn giá bán</th>
                                        <th rowspan="2">Thành tiền bán</th>
                                        <th rowspan="2">Nhóm</th>
                                        <th rowspan="2">
                                            <button class="btn btn-link text-success p-0"
                                                    ng-click="searchProduct({firm_contract_id: form.parent_contract.id})" ng-disabled="!form.parent_contract">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Trên hợp đồng</th>
                                        <th>Giảm</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="product in form.products" ng-class="{'disabled': product.quantity == 0, 'invalid': form.warehouse_liquidation_id && product.in_stock < product._quantity}">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                        <td>
                                            <% product.product_name %>
                                            <button type="button" class="btn btn-link btn-mini d-block product-note"
                                                    ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                                    class="fa fa-pencil"></i> <% product.note || "Thêm ghi chú" %>
                                            </button>
                                            <input class="form-control" type="text" ng-if="product.showNote"
                                                   ng-model="product.note" ng-blur="product.showNote = false">
                                        </td>
                                        <td><% product.code %></td>
                                        <td class="text-center">
                                            <span><% product.unit_name %></span>
                                        </td>
                                        <td class="text-center">
                                            <span><% product.contract_quantity | number %></span>
                                        </td>
                                        <td class="text-center">
                                            <input class="form-control text-right"
                                                   type="text" ng-model="product.quantity">
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $index + '.quantity'][0] %></strong>
                                                </span>
                                        </td>
                                        <td class="text-right no-wrap"><% product.price | number %></td>
                                        <td class="text-right no-wrap"><% product.total_cost | numberOrHyphenNotCommas %></td>
                                        <td class="text-right no-wrap"><% product.price_extra | number %></td>
                                        <td class="text-right"><% product.price_with_extra | number %></td>
                                        <td class="text-right"><% product.total_cost_with_extra | number %></td>
                                        <td><% product.group_name %></td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center" ng-if="form.products.length == 0">
                                    <img src="{{ asset('images/no-product.svg') }}">
                                    <p>Chưa có hàng hóa nào</p>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
									<strong><% errors['products'][0] %></strong>
								</span>
                            </div>

                            <div class="tab-pane p-0" id="dich_vu_dinh_kem">
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên dịch vụ</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Doanh số vượt trội</th>
                                        <th rowspan="2">TT sau điều chỉnh</th>
                                        <th rowspan="2">Giảm giá</th>
                                        <th rowspan="2">Giá trị trước VAT</th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2">Giá trị sau VAT</th>
                                        <th rowspan="2">
                                            <button class="btn btn-link text-success p-0"
                                                    ng-click="searchRevenueCost.open()" ng-disabled="!form.parent_contract">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>%</th>
                                        <th>Số tiền</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="cost in form.revenue_costs track by $index" >
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td class="text-right"><% cost.price | number %></td>
                                        <td class="text-right"><% cost.value_extra | number %></td>
                                        <td class="text-right"><% cost.price_with_extra | number %></td>
                                        <td class="text-right"><% cost.value_discount | number %></td>
                                        <td class="text-right"><% cost.value_before_vat | number %></td>
                                        <td class="text-right"><% cost.vat_percent | my_number %></td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value_after_vat | number %></td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" ng-click="form.removeRevenueCost($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center" ng-if="form.revenue_costs.length == 0">
                                    <p>Chưa có dịch vụ đính kèm nào</p>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="chi_phi" ng-if="!form.isPrincipleOrder">
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên chi phí</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Doanh số vượt trội</th>
                                        <th rowspan="2">TT sau điều chỉnh</th>
                                        <th rowspan="2">Giảm giá</th>
                                        <th rowspan="2">Giá trị trước VAT</th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2">Giá trị sau VAT</th>
                                        <th rowspan="2">
                                            <button class="btn btn-link text-success p-0"
                                                    ng-click="searchCost.open()" ng-disabled="!form.parent_contract">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>%</th>
                                        <th>Số tiền</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="cost in form.costs track by $index" >
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td class="text-right"><% cost.price | number %></td>
                                        <td class="text-right"><% cost.value_extra | number %></td>
                                        <td class="text-right"><% cost.price_with_extra | number %></td>
                                        <td class="text-right"><% cost.value_discount | number %></td>
                                        <td class="text-right"><% cost.value_before_vat | number %></td>
                                        <td class="text-right"><% cost.vat_percent | my_number %></td>
                                        <td class="text-right"><% cost.vat_cost | number %></td>
                                        <td class="text-right"><% cost.value_after_vat | number %></td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" ng-click="form.removeCost($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="no-item text-center" ng-if="form.costs.length == 0">
                                    <p>Chưa có chi phí nào</p>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="van_chuyen" ng-if="form.allowDiscountDelivery">
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên dịch vụ</th>
                                        <th>Giá trị trên HĐ</th>
                                        <th>Giá trị giảm</th>
                                        <th>VAT</th>
                                        <th>Giá trị sau VAT</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr>
                                        <td class=" v-align-middle">1</td>
                                        <td class=" v-align-middle">Chi phí vận chuyển</td>
                                        <td class="text-right v-align-middle"><% form.contract_delivery_cost | number:0 %></td>
                                        <td class="text-right">
                                            <input type="text" class="form-control text-right" ng-model="form.delivery_decrease_annex">
                                        </td>
                                        <td class="text-right v-align-middle"><% form.delivery_vat | number:0 %></td>
                                        <td class="text-right v-align-middle"><% form.delivery_after_vat | number:0 %></td>
                                    </tr>
                                    </tbody>
                                </table>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['delivery_decrease_annex'][0] %></strong>
                                    <strong><% errors['delivery_after_decrease_annex'][0] %></strong>
                                </span>
                            </div>

                            <div class="tab-pane p-0" id="template">
                                <div class="form-group">
                                    <label class="form-label">Mẫu in</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control select2" ng-model="form.template_id">
                                        <option value="">Chọn mẫu in</option>
                                        <option ng-repeat="t in form.templates" ng-value="t.id" ng-selected="t.id == form.template_id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['template_id'][0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group" ng-if="form.template_id">
                                    <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['template'][0] %></strong>
                                    </span>
                                </div>
                            </div>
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
                @include('sale.firm.zt_annexes.payment-info')
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Tài khoản ngân hàng</h4>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-model="form.parent_contract.account_number" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.parent_contract.account_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.parent_contract.bank_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control" ng-model="form.parent_contract.bank_province_id" disabled>
                                <option value="" ng-selected="!form.parent_contract.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces track by $index"
                                        ng-selected="form.parent_contract.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.parent_contract.bank_branch" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Liên hệ</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên liên hệ</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_contact_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.parent_contract.contact_address" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.parent_contract.customer_contact_phone" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Tài khoản công ty</h4>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-value="form.parent_contract.company_account_number" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-value="form.parent_contract.company_account_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-value="form.parent_contract.company_bank_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-value="form.parent_contract.company_bank_branch" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Ký hợp đồng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ký duyệt</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" disabled
                                       placeholder="Người ký hợp đồng..."
                                       value="<% form.parent_contract.signer.name || form.parent_contract.signer.fullname || form.parent_contract.signer.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chức vụ</label>
                            <select class="form-control select2-dynamic" disabled
                                    ng-model="form.parent_contract.signer_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.parent_contract.signer.roles"
                                        ng-value="role.id" ng-selected="form.parent_contract.signer_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData()"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & gửi duyệt
    </button>
    <a href="{{ route('zt.firmContractAnnexes.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

@include('partials.modals.searchProduct')
