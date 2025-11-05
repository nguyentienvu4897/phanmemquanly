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
                                        <input class="form-control" type="text" ng-if="!form.contract_code" disabled>
                                        <div  ng-if="form.contract_code" class="form-control">
                                            <a href="/admin/insurance/principle-contracts/<% form.insurance_principle_contract_id %>/show"
                                                target="_blank">
                                                <% form.contract_code %>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Ngày ký hợp đồng</label>
                                        <div class="input-group mb-0">
                                            <input type="text" date-form class="form-control" ng-model="form.contract_signing_date" ng-disabled="form.isShow">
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
                                            <select class="form-control select2" ng-model="form.company_account_id" ng-disabled="form.isShow">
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
                                            <select class="form-control select2" ng-model="form.supplier_id" ng-change="changeSupplier()" ng-disabled="form.isShow">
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
                                            <input class="form-control" ng-model="form.account_number" ng-disabled="form.isShow"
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
                                            <input class="form-control" ng-model="form.tax_code" ng-disabled="form.isShow"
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
                                            <input class="form-control uppercase" ng-model="form.account_name" ng-disabled="form.isShow"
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
                                            <input class="form-control uppercase" ng-model="form.business_address" ng-disabled="form.isShow"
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
                                            <input class="form-control" ng-model="form.bank_name" ng-disabled="form.isShow"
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
                                                        ng-model="form.customer_mobile" ng-disabled="form.isShow">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_mobile']">
                                                <strong><% errors['customer_mobile'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <label class="form-label">Tỉnh/TP</label>
                                            <select class="form-control bank_province_id" ng-disabled="form.isShow"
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
                                            <input class="form-control" ng-model="form.bank_branch" ng-disabled="form.isShow"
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
                                            <input class="form-control" ng-model="form.customer_contact_name" ng-disabled="form.isShow"
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_contact_name']">
                                                <strong><% errors['customer_contact_name'][0] %></strong>
                                            </span>
                                        </div>
                                        <div class="form-group custom-group">
                                            <label class="form-label required-label">Số Điện thoại </label>
                                            <input class="form-control" ng-model="form.customer_contact_phone" ng-disabled="form.isShow"
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_contact_phone']">
                                                <strong><% errors['customer_contact_phone'][0] %></strong>
                                            </span>
                                        </div>
                                        <div class="form-group custom-group">
                                            <label class="form-label">Email</label>
                                            <input id="email" type="email" class="form-control" ng-model="form.customer_contact_email" autocomplete="email" autofocus ng-disabled="form.isShow">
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
                                            <input class="form-control" ng-model="form.customer_agent_name" ng-disabled="form.isShow"
                                                type="text">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_agent_name']">
                                                <strong><% errors['customer_agent_name'][0] %></strong>
                                            </span>
                                        </div>
                                        <div class="form-group custom-group">
                                            <label class="form-label">Chức vụ</label>
                                            <input class="form-control" ng-model="form.customer_agent_position" ng-disabled="form.isShow"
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
                                    ng-model="form.lc_number" ng-disabled="form.isShow">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="(errors && errors['lc_number'])">
                                    <strong><% errors['lc_number'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Invoice</label>
                                <input class="form-control" type="text" ng-if="!form.invoice2_code" disabled>
                                <div  ng-if="form.contract_code" class="form-control">
                                    <a href="/admin/orders/invoice2/<% form.invoice2_id %>/show"
                                        target="_blank">
                                        <% form.invoice2_code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng mua bán <span class="text-danger">(*)</span></label>
                                <input class="form-control" type="text" ng-if="!form.buy_contract2_code" disabled>
                                <div  ng-if="form.contract_code" class="form-control">
                                    <a href="/admin/orders/buy_contract2/<% form.buy_contract2_id %>/show"
                                        target="_blank">
                                        <% form.buy_contract2_code %>
                                    </a>
                                </div>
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
                                        <td class="text-left v-align-middle">
                                            <% form.waybill_number %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% form.package_number %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% form.weight %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% form.product_name %>
                                        </td>
                                        <td class="v-align-middle">
                                            <div class="input-group mb-0">
                                                <input type="text" class="form-control" ng-model="form.insurance_number" ng-disabled="form.isShow">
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
                                        <select class="form-control select2" ng-model="form.nation_id" ng-disabled="form.isShow">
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
                                            <select class="form-control select2" ng-model="form.warehouse_id" ng-disabled="form.isShow">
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
                                            <select class="form-control select2 select-currency" ng-model="form.start_port_id" ng-disabled="form.isShow">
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
                                            <select class="form-control" ng-model="form.convey" ng-disabled="form.isShow">
                                                    <option value=""></option>
                                                    <option value="1" ng-selected="form.convey == 1">Có</option>
                                                    <option value="2" ng-selected="form.convey == 2">Không</option>
                                            </select>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% form.packaging_label %>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <% form.queuing_method %>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2" ng-model="form.shipping_method" ng-disabled="form.isShow">
                                                    <option value=""></option>
                                                    <option value="1" ng-selected="form.shipping_method == 1">Đường biển</option>
                                                    <option value="2" ng-selected="form.shipping_method == 2">Đường hàng không</option>
                                                    <option value="3" ng-selected="form.shipping_method == 3">Đường bộ</option>
                                                    <option value="4" ng-selected="form.shipping_method == 4">Đường sắt</option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="form.vehicle_number_name" max-value="50" ng-disabled="form.isShow">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['vehicle_number_name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" date-form class="form-control" ng-model="form.start_date" ng-disabled="form.isShow">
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
                                                <input type="text" class="form-control" ng-model="form.total_insurance_number" ng-disabled="form.isShow">
                                                <select class="select2-in-modal form-control" ng-model="form.currency_id" style="max-width:80px; margin-left:10px" disabled>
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
                                                    ng-model="form.address_province_id" ng-disabled="form.isShow">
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
                                            <input type="text" date-form class="form-control" ng-model="form.dealine_date" ng-disabled="form.isShow">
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

<div class="text-right">
    @if ($object->canEdit())
        <a href="{{ route('insurance.principleRequest.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
    @endIf

    <!-- @if ($object->canInsuranceForm())
        <a href="{{ route('insurance.principleForm.create') }}" class="btn btn-success btn-cons">Tạo đơn bảo hiểm</a>
    @endIf -->

    <a href="{{ route('insurance.principleRequest.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Quay lại
    </a>
</div>
