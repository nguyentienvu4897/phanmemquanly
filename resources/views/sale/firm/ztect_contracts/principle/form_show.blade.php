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
                <h4>Thông tin Báo giá - Khách hàng</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Báo giá</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.firm_quotation_id">Chưa chọn báo giá</div>
                                <div ng-if="form.firm_quotation_id"
                                    class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" href="/admin/sale/firm-quotations/<% form.firm_quotation_id %>/show"><% form.firm_quotation_code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeQuotation()" ng-if="!form.isShow">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1" ng-if="!form.firm_quotation_id">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm báo giá" ng-click="chooseQuotationModal.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['firm_quotation_id']">
                                <strong><% errors['firm_quotation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số hợp đồng</label>
                            <input class="form-control" ng-model="form.code_input" type="text" ng-disabled="form.isShow">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && (errors['code'] || errors['code_input'])">
                                    <strong><% errors['code'][0] || errors['code_input'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text" ng-disabled="form.isShow">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.customer.code %> - <% form.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" ng-model="form.customer_address" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" value="<% form.customer_mobile %>"
                                   type="text"
                                   disabled>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.customer_type == 1">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.identity_card_number" ng-disabled="form.isShow"
                                    type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['identity_card_number']">
                                <strong><% errors['identity_card_number'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày cấp</label>
                            <div class="input-group">
                                <div class="input-group mb-0">
                                    <input type="text" date-form class="form-control" ng-model="form.identity_card_date" ng-disabled="form.isShow">
                                    <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['identity_card_date']">
                                    <strong><% errors['identity_card_date'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Nơi cấp</label>
                            <input type="text" class="form-control" ng-model="form.identity_card_place" ng-disabled="form.isShow">
                            <!-- <select class="form-control select2" ng-disabled="form.isShow"
                                    ng-class="{'is-invalid': errors && errors.identity_card_place}"
                                    ng-model="form.identity_card_place">
                                <option value="" ng-selected="!form.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces" ng-value="province.id"
                                        ng-selected="form.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select> -->
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['identity_card_place']">
                                <strong><% errors['identity_card_place'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hiệu lực đến ngày</label>
                            <div class="input-group mb-0">
                                <input type="text" date-form class="form-control" ng-model="form.until_date" disabled>
                                <span class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['until_date']">
                                <strong><% errors['until_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.customer_type == 2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người đại diện
                            </label>
                            <select class="form-control select2" ng-disabled="form.isShow"
                                    ng-model="form.customer_deputy_id">
                                <option value="">Chọn người đại diện</option>
                                <option ng-repeat="customer_deputy in form.customer.deputies"
                                        ng-value="customer_deputy.id"
                                        ng-selected="form.customer_deputy_id == customer_deputy.id">
                                    <% customer_deputy.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['customer_deputy_id']">
                                        <strong><% errors['customer_deputy_id'][0] %></strong>
                                    </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chức vụ</label>
                            <input class="form-control" type="text"
                                    ng-value="form.deputy_role" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['deputy_role']">
                                <strong><% errors['deputy_role'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">MST</label>
                            <input class="form-control" value="<% form.customer.tax_code %>"
                                   type="text"
                                   disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hiệu lực đến ngày</label>
                            <div class="input-group mb-0">
                                <input type="text" date-form class="form-control" ng-model="form.until_date" disabled>
                                <span class="input-group-addon">
                                    <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['until_date']">
                                <strong><% errors['until_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label>File đính kèm:</label>
                            <div class="d-flex flex-wrap">
                                <div class="document-item" ng-repeat="d in form.documents track by $index">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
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
                                <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                                role="tab" aria-expanded="true">Hàng hóa</a>
                            </li>

							<li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_di_kem" role="tab" aria-expanded="true">Dịch vụ đi kèm</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#thanh_toan"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_toan')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_toan')" title="Vui lòng kiểm tra lại mục này"></i> Thanh toán <span class="text-danger">(*)</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#template" ng-if="form.firm_quotation_id"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                                </a>
                            </li>

                            <li class="nav-item" ng-if="form.isShow">
                                <a class="nav-link" data-toggle="tab" href="#xuat_hang" role="tab"
                                   aria-expanded="false">Xuất hàng</a>
                            </li>
                            <li class="nav-item" ng-if="form.isShow">
                                <a class="nav-link" data-toggle="tab" href="#phu_luc" role="tab"
                                   aria-expanded="false">Phụ lục</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#cong_tac_vien"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('cong_tac_vien')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('cong_tac_vien')" title="Vui lòng kiểm tra lại mục này"></i> Cộng tác viên
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0 active" id="tab1ListProduct">
                                <div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th style="width: 60px">STT</th>
                                                <th>Ảnh</th>
                                                <th style="min-width: 350px">Tên hàng</th>
                                                <th>Model</th>
                                                <th>Mã hàng</th>
                                                <th style="min-width: 100px">ĐVT</th>
                                                <th>Số lượng</th>
                                                <th>Đơn giá</th>
                                                <th>Giá điều chỉnh</th>
                                                <th>Thành tiền</th>
                                                <th>Chênh lệch</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="product in form.tabs[0].products" ng-class="{'odd-row': $index % 2 == 0, 'invalid': !form.checkValidTabProduct(product)}">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                                <td style="width: 350px">
                                                    <% product.product_name %>
                                                </td>
                                                <td><% product.model_name %></td>
                                                <td><% product.code %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.quantity %></td>
                                                <td class="text-right"><% product.price %></td>
                                                <td class="text-right">
                                                    <input style="min-width: 100px" class="form-control text-right only-number"
                                                           type="text" ng-model="product.allocated_price"
                                                           ng-disabled="form.isShow">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.allocated_price'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="text-right"><% product.price_with_extra | number:0 %></td>
                                                <td class="text-right"><% product.diff_price | number:0 %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="dich_vu_di_kem">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Tên dịch vụ</th>
                                            <th>Giá niêm yết</th>
                                            <th>Giá bán</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="cost in form.revenue_costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% cost.name %></td>
                                            <td  class="text-right"><% cost.price %></td>
                                            <td  class="text-right">
                                                <input class="form-control text-right only-number" type="text" ng-model="cost.allocated_price" ng-disabled="form.isShow">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['revenue_costs.' + $index + '.allocated_price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% cost.note %></td>
                                        </tr>
                                        <tr ng-if="!form.revenue_costs.length">
                                            <td colspan="11">Không có dịch vụ đi kèm</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['revenue_costs'][0] %></strong>
                                </span>
                            </div>

                            <div class="tab-pane p-0" id="thanh_toan">
                                <div class="row">
                                    <div class="col-md-<%form.payment_method == 2 ? 4 : 3%>">
                                        <div class="form-group">
                                            <label class="form-label">Hạn mức tín dụng</label>
                                            <input class="form-control" type="text" ng-model="form.credit_limit">
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['credit_limit']">
                                                <strong><% errors['credit_limit'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-<%form.payment_method == 2 ? 4 : 3%>">
                                        <div class="form-group">
                                            <label class="form-label">Thời gian thanh toán</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="form-control select2" ng-model="form.payment_method" ng-change="change(form.payment_method)">
                                                <option value="">Chọn thời gian thanh toán</option>
                                                <option ng-repeat="p in form.payment_methods" ng-value="p.id"
                                                        ng-selected="p.id == form.payment_method">
                                                    <% p.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['payment_method']">
                                                <strong><% errors['payment_method'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="form.payment_method != 3">
                                        <div class="form-group">
                                            <label class="form-label">Hạn thanh toán</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="number" class="form-control" ng-model="form.duration_payment_day">
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['duration_payment_day']">
                                                <strong><% errors['duration_payment_day'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="form.payment_method == 2">
                                        <div class="form-group">
                                            <label class="form-label">Được phép thanh toán chậm</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="form-control select2" ng-model="form.payment_slow_limit">
                                                <option value="">Chọn số lần</option>
                                                <option value="0" ng-selected="form.payment_slow_limit == 0">Không cho phép</option>
                                                <option ng-repeat="i in [1, 2, 3, 4, 5]" value="<% i %>" ng-selected="i == form.payment_slow_limit">
                                                    <% i %> lần
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['payment_slow_limit']">
                                                <strong><% errors['payment_slow_limit'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Điều khoản thanh toán</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="form-control select2" ng-model="form.payment_method_term">
                                                <option value="">Chọn điều khoản thanh toán</option>
                                                <option ng-repeat="p in form.payment_method_terms" ng-value="p.id">
                                                    <% p.title %>
                                                </option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-12" ng-if="form.payment_method">
                                        <div class="form-group" >
                                            <textarea rows="3" ng-model="form.payment_method_content" ck-editor-print></textarea>
                                            <span class="invalid-feedback d-block" role="alert"
                                                  ng-if="errors && errors['payment_method_content']">
                                                <strong><% errors['payment_method_content'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="template">
                                <div class="form-group">
                                    <label class="form-label">Loại hợp đồng</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control select2" ng-model="form.contract_type_print">
                                        <option value="">Chọn mẫu in</option>
                                        <option ng-repeat="t in form.templates" ng-value="t.id" ng-selected="t.id == form.contract_type_print">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['contract_type']">
                                        <strong><% errors['contract_type'][0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group" ng-if="form.contract_type_print">
                                    <label class="form-label">Mẫu in
                                        <span class="text-danger">(*)</span>
                                    </label>
                                    <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['template']">
                                        <strong><% errors['template'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="xuat_hang">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng</th>
                                        <th rowspan="2">Mã hàng</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2">ĐVT</th>
                                        <th rowspan="2">Nhóm hàng</th>
                                        <th colspan="2" ng-repeat="col in form.export_cols">
                                            <% col.code %>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th ng-repeat-start="col in form.export_cols">Đã lập</th>
                                        <th ng-repeat-end>Đã xuất</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="product in form.export_products">
                                        <td><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.unit_name %></td>
                                        <td><% product.name %></td>
                                        <td class="text-center" ng-repeat-start="col in form.export_cols">
                                            <% form.getContractQty(product, col) %>
                                        </td>
                                        <td class="text-center" ng-repeat-end>
                                            <% form.getExportedQty(product, col) %>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane p-0" id="phu_luc">
                                <div class="form-group">
                                    <label class="form-label">Phụ lục giảm</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div ng-if="!form.decrease_annexes || !form.decrease_annexes.length">Chưa có phụ lục</div>
                                        <div ng-if="form.decrease_annexes" ng-repeat="a in form.decrease_annexes"
                                             class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" href="/admin/sale/firm-contracts-annexes/<% a.id %>" target="_blank"><% a.code %></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phụ lục bổ sung</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div ng-if="!form.addition_annexes || !form.addition_annexes.length">Chưa có phụ lục</div>
                                        <div ng-if="form.addition_annexes" ng-repeat="a in form.addition_annexes"
                                             class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" target="_blank" href="/admin/sale/firm-contracts-addition-annexes/<% a.id %>"><% a.code %></a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="cong_tac_vien">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle w-50">STT</th>
                                        <th  class="text-center v-align-middle w-300">Cộng tác viên
                                            @if (isset($firm_contract) && $firm_contract->canUpdateCollaborators())
                                                <a class="btn btn-link text-success p-0" type="button"
                                                                        ng-click="form.addCollaborator()">
                                                    <i class="fa fa-plus"></i>
                                                </a>
                                            @endif
                                    </th>
                                        <th  class="text-center v-align-middle">Địa chỉ</th>
                                        <th  class="text-center v-align-middle w-200">SĐT</th>
                                    </tr>
                                    </thead>
                                    <tbody ng-cloak>
                                    <tr ng-repeat="(ck, collaborator) in form.collaborators">
                                        <td class="text-center v-align-middle"><% ck + 1 %></td>
                                        <td class="text-center"  ng-class="{'error': errors && (errors['collaborators.' + ck + '.collaborator_employee_id'][0])}">
                                            {{-- <select class="form-control employee_id" ng-select2 ng-model="collaborator.collaborator_employee_id" disabled>
                                                <option value="">Chọn cộng tác viên</option>
                                                <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="e.id == collaborator.collaborator_employee_id"><% e.name %></option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['collaborators.' + $index + '.collaborator_employee_id'][0] %></strong>
                                            </span> --}}
                                            <div class="d-flex align-items-center justify-content-between">
                                                <select class="form-control employee_id" ng-select2 ng-model="collaborator.collaborator_employee_id" ng-change="collaborator.changeCollaborator(employees)" ng-disabled="!canUpdateCollaborators">
                                                    <option value="">Chọn cộng tác viên</option>
                                                    <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="e.id == collaborator.collaborator_employee_id"><% e.department_code %> - <% e.name %></option>
                                                </select>

                                                <button class="btn btn-link text-danger p-0 ml-2" type="button"
                                                    ng-click="form.removeCollaborator(ck)" ng-if="canUpdateCollaborators">
                                                <i class="fa fa-minus"></i>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['collaborators.' + $index + '.collaborator_employee_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td  class="text-left v-align-middle"><% collaborator.collaborator_employee_address %></td>
                                        <td  class="text-left v-align-middle"><% collaborator.collaborator_employee_phone %></td>
                                    </tr>
                                    </tbody>
                                </table>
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
                @include('sale.firm.contracts.principle.payment-info')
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
                            <input class="form-control" ng-model="form.account_number" ng-disabled="form.isShow"
                                   type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.account_name" ng-disabled="form.isShow"
                                   type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.bank_name" ng-disabled="form.isShow"
                                   type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control select2" ng-disabled="form.isShow"
                                    ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                    ng-model="form.bank_province_id">
                                <option value="" ng-selected="!form.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces track by $index"
                                        ng-selected="form.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.bank_branch" ng-disabled="form.isShow"
                                   type="text">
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
                            <input class="form-control" ng-model="form.customer_contact_name" ng-disabled="form.isShow"
                                   type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['customer_contact_name']">
                            <strong><% errors['customer_contact_name'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.contact_address" ng-disabled="form.isShow"
                                   type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['contact_address']">
                            <strong><% errors['contact_address'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.customer_contact_phone" ng-disabled="form.isShow"
                                   type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['customer_contact_phone']">
                                <strong><% errors['customer_contact_phone'][0] %></strong>
                            </span>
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
                <div class="form-group custom-group" ng-if="!form.isShow">
                    <label class="form-label">Tài khoản <span class="text-danger">(*)</span></label>
                    <select class="form-control select2" ng-model="form.company_account_id">
                        <option value="">Chọn tài khoản</option>
                        <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                            <% acc.account_number %> - <% acc.currency.name %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %> - <% acc.account_name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['company_account_id']">
                        <strong><% errors['company_account_id'][0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-if="form.isShow">
                    <label class="form-label">Tài khoản <span class="text-danger">(*)</span></label>
                    <div><% form.company_account_number %> - <% form.company_account.currency.name %> tại <% form.company_bank_name %> chi nhánh <% form.company_bank_branch %> - <% form.company_account_name %></div>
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
                                <input type="text" class="form-control" ng-disabled="form.isShow"
                                       placeholder="Người ký hợp đồng..."
                                       value="<% form.signer.name || form.signer.fullname || form.signer.info.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['signer_id']">
                                <strong><% errors['signer_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group" ng-if="form.signer && form.signer.id">
                            <label class="form-label required-label">Chức vụ</label>
                             <select class="form-control select2-dynamic" ng-model="form.signer_role_id" ng-disabled="form.isShow">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.signer.roles" ng-value="role.id" ng-selected="form.signer_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['signer_role_id']">
                                <strong><% errors['signer_role_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if(isset($data) && ($data['status'] == 3 || $data['status'] == 4))
            <div class="card">
                <div class="card-header">
                    <h4>Lịch sử duyệt</h4>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th>Tài khoản</th>
                            <th>Nội dung</th>
                            <th>Hành động</th>
                            <th>Thời gian</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat="l in form.log_approves">
                            <td>
                                <% l.employee_create.info.department.code %> - <%l.employee_create.info.fullname %>
                            </td>
                            <td>
                                <% l.note %>
                            </td>
                            <td>
                                <% l.type %>
                            </td>
                            <td>
                                <% l.created_date %>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
                <br>
            </div>
        @endif

    </div>
</div>
@if($firm_contract->status == 12)
<div class="card">
    <div class="card-header" ng-if="form.comment_extend">
        <h4>Từ chối duyệt gia hạn hợp đồng</h4>
    </div>
    <div class="card-block">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="10" ng-model="form.comment_extend" disabled>
                    </textarea>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
<hr>

<div class="text-right">
    @if(isset($firm_contract) && $firm_contract->canPreApprove())
        <a href="{{ route('principleContract.supportAccounting', $firm_contract->id) }}" class="btn btn-success btn-cons">
            <i class="fa fa-check"></i> Duyệt
        </a>
    @else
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
    @endif

    @if($firm_contract->canExtendApproved())
        <button type="button" class="btn btn-success btn-cons" ng-click="approvedExtend()" ng-disabled="loading.submit"  ng-if="form.isShow">
            <i ng-if="loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt gia hạn
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="rejectExtend()" ng-disabled="loading.submit"  ng-if="form.isShow">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt gia hạn
        </button>
    @endif

    @if(isset($firm_contract) && $firm_contract->canUpdateCollaborators())
    <button type="button" class="btn btn-success btn-cons" ng-click="updateCollaborators()"
            ng-disabled="loading.submit" ng-if="form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Cập nhật cộng tác viên
    </button>
    @endif

    @if(isset($data))
    <button type="button" class="btn btn-success btn-cons print-project-quotation" data-id="{{$data['id']}}"  ng-if="form.isShow">
        <i class="fa fa-print"></i>  In
    </button>
    @endif

    @if($firm_contract->canNoApprove())
        <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit"  ng-if="form.isShow">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
    @endif
    <a href="{{ route('zt.firmContract.index', ['contract_type' => $contract_type]) }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

<div class="modal" modal="showModal"  id="showModalDiscountPercent">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Nhập % giá trị</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <input class="form-control" type="text" ng-model="modalDiscountPercent.discount_percent">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-primary" ng-click="confirmDiscountPercent()">Chấp nhận</button>
            </div>
        </div>
    </div>
</div>
