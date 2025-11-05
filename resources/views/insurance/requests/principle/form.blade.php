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
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %>  - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-block">
                                <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Số hợp đồng nguyên tắc bảo hiểm</label>
                                        <input class="form-control" ng-model="form.contract_code" type="text" disabled>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['contract_code']">
                                                <strong><% errors['code'][0] || errors['contract_code'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Ngày ký hợp đồng</label>
                                        <div class="input-group mb-0">
                                            <input type="text" date-form class="form-control" ng-model="form.contract_signing_date" disabled>
                                            <span class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['contract_signing_date']">
                                            <strong><% errors['contract_signing_date'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Tài khoản ngân hàng</label>
                                        <div class="input-group mb-0">
                                            <select class="form-control select2" ng-model="form.company_account_id">
                                                <option value="">Chọn tài khoản</option>
                                                <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                                                    <% acc.account_number %> - <% acc.currency.name %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %> - <% acc.account_name %>
                                                </option>
                                            </select>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['company_account_id']">
                                                <strong><% errors['company_account_id'][0] %></strong>
                                            </span>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ghi chú </label>
                                        <input class="form-control" ng-model="form.note" type="text" ng-disabled="form.isShow" max-value="100">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['note']">
                                            <strong><% errors['note'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="card">
                            <div class="card-header">
                                <h4>Thông tin công ty bảo hiểm</h4>
                            </div>
                            <div class="card-block">
                                <div class="row" ng-cloak>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Tên công ty bảo hiểm</label>
                                            <select class="form-control select2" ng-model="form.supplier_id" ng-change="changeSupplier()" ng-disabled="form.isEdit">
                                                <option value="">Chọn nhà cung cấp</option>
                                                <option ng-repeat="s in supplierId" value="<% s.id %>" ng-selected="form.supplier_id == s.id">
                                                    <% s.code %> - <% s.fullname %>
                                                </option>
                                            </select>


                                            <span class="invalid-feedback d-block" role="alert"  ng-if="errors['supplier_id']">
                                                <strong><% errors['supplier_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Số tài khoản ngân hàng</label>
                                            <input class="form-control" ng-model="form.account_number" disabled
                                                type="text">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['account_number']">
                                                    <strong><% errors['account_number'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Mã số thuế</label>
                                            <input class="form-control" ng-model="form.tax_code" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['tax_code']">
                                                <strong><% errors['tax_code'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Tên tài khoản ngân hàng</label>
                                            <input class="form-control uppercase" ng-model="form.account_name" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['account_name']">
                                                <strong><% errors['account_name'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Địa chỉ</label>
                                            <input class="form-control uppercase" ng-model="form.business_address" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['business_address']">
                                                <strong><% errors['business_address'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Ngân hàng</label>
                                            <input class="form-control" ng-model="form.bank_name" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['bank_name']">
                                                <strong><% errors['bank_name'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Số điện thoại</label>
                                            <input class="form-control telephone-input" type="text"
                                                        ng-model="form.customer_mobile" disabled>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_mobile']">
                                                <strong><% errors['customer_mobile'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label">Tỉnh/TP</label>
                                            <select class="form-control bank_province_id" disabled
                                                    ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                                    ng-model="form.bank_province_id">
                                                <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                                                <option ng-repeat="province in provinces track by $index"
                                                        ng-selected="form.bank_province_id == province.id"
                                                        ng-value="province.id"><% province.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['bank_province_id']">
                                                <strong><% errors['bank_province_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label">Chi nhánh</label>
                                            <input class="form-control" ng-model="form.bank_branch" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['bank_branch']">
                                                <strong><% errors['bank_branch'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-header">
                                <h4>Thông tin người liên hệ</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Họ và tên</label>
                                            <input class="form-control" ng-model="form.customer_contact_name" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_contact_name']">
                                                <strong><% errors['customer_contact_name'][0] %></strong>
                                            </span>
                                        </div>
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Số Điện thoại </label>
                                            <input class="form-control" ng-model="form.customer_contact_phone" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_contact_phone']">
                                                <strong><% errors['customer_contact_phone'][0] %></strong>
                                            </span>
                                        </div>
                                        <div class="form-group custom-group">
                                            <label class="form-label">Email</label>
                                            <input id="email" type="email" class="form-control" ng-model="form.customer_contact_email" autocomplete="email" autofocus disabled>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['customer_contact_email']">
                                            <strong><% errors['customer_contact_email'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header">
                                <h4>Thông tin người đại diện</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Họ và tên</label>
                                            <input class="form-control" ng-model="form.customer_agent_name" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_agent_name']">
                                                <strong><% errors['customer_agent_name'][0] %></strong>
                                            </span>
                                        </div>
                                        <div class="form-group custom-group">
                                            <label class="form-label">Chức vụ</label>
                                            <input class="form-control" ng-model="form.customer_agent_position" disabled
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_agent_position']">
                                                <strong><% errors['customer_agent_position'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin yêu cầu</h4>
                </div>
                <div class="card-block" ng-cloak>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Số L/C</label>
                                <input type="text" class="form-control"
                                    ng-model="form.lc_number">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="(errors && errors['lc_number'])">
                                    <strong><% errors['lc_number'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Invoice</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Số Invoice..."
                                        ng-model="form.invoice2_code" disabled>
                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="form.invoice2Modal()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.invoice2_code[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng mua bán <span class="text-danger">(*)</span></label>
                                <input type="text" class="form-control"
                                    ng-model="form.buy_contract2_code" disabled>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="(errors && errors['buy_contract2_code'])">
                                    <strong><% errors['buy_contract2_code'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>Số vận đơn</th>
                                        <th>Số kiện</th>
                                        <th>Trọng lượng</th>
                                        <th class="space-normal td-width-300">Tên hàng hoá <span class="text-danger">(*)</span></th>
                                        <th>Số tiền bảo hiểm <span class="text-danger">(*)</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="form.waybill_number" max-value="300">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['waybill_number'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="form.package_number" max-value="30">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['package_number'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control ng-pristine ng-untouched ng-valid" ng-model="form.weight">
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['weight']">
                                                <strong><% errors['weight'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <textarea class="form-control" ng-model="form.product_name" rows="3"></textarea>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['product_name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" ng-model="form.insurance_number" ng-blur="form.changeInsuranceNumber()">
                                                <select class="select2-in-modal form-control" ng-model="form.insurance_number_currency_id" style="max-width:80px; margin-left:10px">
                                                    <option ng-repeat="b in currency" ng-value="b.id" ng-selected="form.insurance_number_currency_id == b.id">
                                                        <% b.name %>
                                                    </option>
                                                </select>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['insurance_number'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin vận chuyển</h4>
                </div>
                <div class="card-block" ng-cloak>
                    <div class="row">
                        <div class="col-12">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>Kho xuất</th>
                                        <th>Kho nhập <span class="text-danger">(*)</span></th>
                                        <th>Cảng đi</th>
                                        <th>Cảng đến</th>
                                        <th>Chuyển tải</th>
                                        <th>Tính chất bao bì</th>
                                        <th>Phương thức xếp hàng</th>
                                        <th>Phương thức vận chuyển</th>
                                        <th>Tên, sô phương tiện vận chuyển</th>
                                        <th>Ngày khởi hành</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="v-align-middle">
                                        <select class="form-control select2" ng-model="form.nation_id" disabled>
                                            <option value="">Chọn nước xuất khẩu</option>
                                            <option ng-repeat="s in nations" value="<% s.id %>" ng-selected="s.id == form.nation_id">
                                                <% s.name %>
                                            </option>
                                        </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['nation_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2" ng-model="form.warehouse_id">
                                                <option value="">Chọn kho</option>
                                                <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                                    <% w.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['warehouse_id']">
                                                <strong><% errors['warehouse_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2 select-currency" ng-model="form.start_port_id" disabled>
                                                <option value="">Cảng đi</option>
                                                <option ng-repeat="s in ports" value="<% s.id %>" ng-selected="s.id == form.start_port_id">
                                                    <% s.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <select class="form-control select2 select-currency" ng-model="form.end_port_id" disabled>
                                                <option value="">Cảng đến</option>
                                                <option ng-repeat="s in ports" value="<% s.id %>" ng-selected="s.id == form.end_port_id">
                                                    <% s.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-model="form.convey">
                                                    <option value=""></option>
                                                    <option value="1" ng-selected="form.convey == 1">Có</option>
                                                    <option value="2" ng-selected="form.convey == 2">Không</option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="form.packaging_label" max-value="50">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['packaging_label'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="form.queuing_method" max-value="50">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['queuing_method'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2" ng-model="form.shipping_method">
                                                    <option value=""></option>
                                                    <option value="1" ng-selected="form.shipping_method == 1">Đường biển</option>
                                                    <option value="2" ng-selected="form.shipping_method == 2">Đường hàng không</option>
                                                    <option value="3" ng-selected="form.shipping_method == 3">Đường bộ</option>
                                                    <option value="4" ng-selected="form.shipping_method == 4">Đường sắt</option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="form.vehicle_number_name" max-value="50">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['vehicle_number_name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" date-form class="form-control" ng-model="form.start_date">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['start_date'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
                        <div class="col-12">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>Tổng số tiền bảo hiểm <span class="text-danger">(*)</span</th>
                                        <th>Địa điểm nhận bồi thường <span class="text-danger">(*)</span></th>
                                        <th>Thời hạn thanh toán</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="v-align-middle">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" ng-model="form.total_insurance_number">
                                                <select class="select2-in-modal form-control" ng-model="form.currency_id" style="max-width:80px; margin-left:10px">
                                                    <option ng-repeat="b in currency" ng-value="b.id" ng-selected="form.currency_id == b.id">
                                                        <% b.name %>
                                                    </option>
                                                </select>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['total_insurance_number'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2"
                                                    ng-model="form.address_province_id">
                                                <option value="" ng-selected="!form.address_province_id">Chọn Tỉnh/TP</option>
                                                <option ng-repeat="province in provinces track by $index"
                                                        ng-selected="form.address_province_id == province.id"
                                                        ng-value="province.id"><% province.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['address_province_id']">
                                                <strong><% errors['address_province_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" date-form class="form-control" ng-model="form.dealine_date">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['dealine_date'][0] %></strong>
                                            </span>
                                        </td>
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
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & duyệt
    </button>

    <a href="{{ route('insurance.principleRequest.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
