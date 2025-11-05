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
                    Ngày tạo: <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Báo giá</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.project_quotation_id">Chưa chọn báo giá</div>
                                <div ng-if="form.project_quotation_id"
                                    class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" href="/admin/sale/project_quotations/<% form.project_quotation_id %>/show"><% form.project_quotation_code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeQuotation()">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1" ng-if="!form.project_quotation_id">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm báo giá" ng-click="chooseQuotationModal.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['project_quotation_id']">
                                <strong><% errors['project_quotation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số hợp đồng</label>
                            <input class="form-control" ng-model="form.code_input" type="text" ng-disabled="isEdit">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && (errors['code'] || errors['code_input'])">
                                    <strong><% errors['code'][0] || errors['code_input'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row">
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
                    <div class="col-md-4" ng-if="form.customer_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Fax</label>
                            <input class="form-control" value="<% form.customer_fax %>"
                                    type="text"
                                    disabled>
                        </div>
                    </div>

                    <div class="col-md-4" ng-if="form.customer_type == 1 || !form.customer_type">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.identity_card_number"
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
                                    <input type="text" date-form class="form-control" ng-model="form.identity_card_date">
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
                            <select class="form-control select2"
                                    ng-class="{'is-invalid': errors && errors.identity_card_place}"
                                    ng-model="form.identity_card_place">
                                <option value="" ng-selected="!form.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in provinces" ng-value="province.id"
                                        ng-selected="form.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['indentity_card_place']">
                                <strong><% errors['indentity_card_place'][0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
                <div class="row" ng-if="form.customer_type == 2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người đại diện
                            </label>
                            <select class="form-control select2"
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
                            <label class="form-label required-label">Chức vụ

                            </label>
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
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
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
                                <a class="nav-link" data-toggle="tab" href="#tabVAT"
                                   role="tab" aria-expanded="false">
                                    Tổng hợp theo VAT
                                </a>
                            </li>

							<li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_di_kem" role="tab" aria-expanded="true">Dịch vụ đi kèm</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true">Chi phí khác</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tab1ThanhToan"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('tab1ThanhToan')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('tab1ThanhToan')" title="Vui lòng kiểm tra lại mục này"></i> Điều khoản thanh toán <span class="text-danger">(*)</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#template" ng-if="form.project_quotation_id"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0" id="tab1ListProduct" ng-class="{'active': form.active_tab == 0}">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                                           ng-class="{'active': form.active_product == $index}" >
                                            <% tab.name %>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="tab_product<% $index %>"
                                         ng-class="{'active': form.active_product == $index}">
                                        <div class="table-responsive">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th style="width: 60px">STT</th>
                                                    <th style="min-width: 350px">Tên hàng</th>
                                                    <th>ĐVT</th>
                                                    <th>Số lượng</th>
                                                    <th>Đơn giá</th>
                                                    <th>Thành tiền</th>
                                                    <th>Doanh số vượt trội</th>
                                                    <th>Đơn giá bán</th>
                                                    <th>Thành tiền bán</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0}">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td style="width: 350px">
                                                        <% product.product_name %>
                                                    </td>
                                                    <td><% product.unit_name %></td>
                                                    <td class="text-center"><% product.qty %></td>
                                                    <td class="text-right"><% product.price %></td>
                                                    <td class="text-right"><% product.total_cost %></td>
                                                    <td class="text-right"><% product.extra_cost %></td>
                                                    <td class="text-right"><% product.price_with_extra %></td>
                                                    <td class="text-right"><% product.cost_after_extra %></td>
                                                </tr>
                                                <tr ng-if="tab.products.length">
                                                    <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                                    <td class="text-right"><b><% tab.total_cost | my_number %></b></td>
                                                    <td class="text-right"><b><% tab.total_extra_cost | my_number %></b></td>
                                                    <td class="text-right"></td>
                                                    <td class="text-right"><b><% tab.cost_after_extra | my_number %></b></td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="dich_vu_di_kem">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Chi phí</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Doanh số vượt trội</th>
                                            <th rowspan="2">TT sau điều chỉnh</th>
                                            <th rowspan="2">Giảm giá</th>
                                            <th rowspan="2">Giá trị trước VAT <br>(thành tiền sau giảm)</th>
                                            <th colspan="2">VAT</th>
                                            <th rowspan="2">Giá trị sau VAT</th>
                                            <th rowspan="2">Ghi chú</th>
                                        </tr>
                                        <tr>
                                            <th>%</th>
                                            <th>Giá trị</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="cost in form.revenue_costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% cost.name %></td>
                                            <td  class="text-right"> <% cost.price | number %></td>
                                            <td  class="text-right"><% cost.value_extra | number %></td>
                                            <td class="text-right"><% cost.value_after_extra | number %></td>
                                            <td  class="text-right"><% cost.value_discount | number %></td>
                                            <td class="text-right"><% cost.value_before_vat | number %></td>
                                            <td  class="text-right"><% cost.vat_percent | my_number %></td>
                                            <td class="text-right"><% cost.vat_cost | number %></td>
                                            <td class="text-right">  <% cost.value_after_vat | number %></td>
                                            <td class="text-right"> <% cost.note %></td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="11">Không có chi phí</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                            </div>

							<div class="tab-pane p-0" id="chi_phi">
								<div class="table-responsive">
									<table class="table table-bordered no-more-tables table-head-border">
										<thead>
											<tr>
                                                <th rowspan="2">STT</th>
                                                <th rowspan="2">Chi phí</th>
                                                <th rowspan="2">Đơn giá</th>
                                                <th rowspan="2">Doanh số vượt trội</th>
                                                <th rowspan="2">TT sau điều chỉnh</th>
                                                <th rowspan="2">Giảm giá</th>
                                                <th rowspan="2">Giá trị trước VAT <br>(thành tiền sau giảm)</th>
                                                <th colspan="2">VAT</th>
                                                <th rowspan="2">Giá trị sau VAT</th>
                                                <th rowspan="2">Ghi chú</th>
											</tr>
                                            <tr>
                                                <th>%</th>
                                                <th>Giá trị</th>
                                            </tr>
										</thead>
										<tbody>
                                            <tr ng-repeat="cost in form.costs">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% cost.name %></td>
                                                <td  class="text-right"> <% cost.price | number %></td>
                                                <td  class="text-right"><% cost.value_extra | number %></td>
                                                <td class="text-right"><% cost.value_after_extra | number %></td>
                                                <td  class="text-right"><% cost.value_discount | number %></td>
                                                <td class="text-right"><% cost.value_before_vat | number %></td>
                                                <td  class="text-right"><% cost.vat_percent | my_number %></td>
                                                <td class="text-right"><% cost.vat_cost | number %></td>
                                                <td class="text-right">  <% cost.value_after_vat | number %></td>
                                                <td class="text-right"> <% cost.note %></td>
                                            </tr>

											<tr ng-if="!form.costs.length">
												<td colspan="11">Không có chi phí</td>
											</tr>
										</tbody>
									</table>
								</div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['costs'][0] %></strong>
                                </span>
                            </div>

                            <div class="tab-pane p-0" id="tab1ThanhToan">
                                <table
                                    class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">STT</th>
                                        <th class="text-center v-align-middle">
                                            % thanh toán
                                        </th>
                                        <th class="text-center v-align-middle">
                                            Số tiền thanh toán
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat-start="item in form.payments">
                                        <td class="v-align-middle text-center" rowspan="2"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control is-number"
                                                ng-model="item.percent" type="text" ng-blur="form.checkPayment()">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['contract_process_payments.' + $index + '.percent']">
                                                <strong><% errors['contract_process_payments.' + $index + '.percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input class="form-control is-number"
                                                ng-model="item.amount" type="text" ng-blur="form.checkPayment()">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['contract_process_payments.' + $index + '.amount']">
                                                <strong><% errors['contract_process_payments.' + $index + '.amount'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end>
                                        <td colspan="2">
                                            <input type="text" class="form-control" ng-model="item.addition_content" placeholder="Nội dung bổ sung...">
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="tab-pane p-0" id="template">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#template_print" role="tab" aria-expanded="true">
                                            Mẫu in hợp đồng
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#template_print_product" role="tab" aria-expanded="true">
                                            Mẫu in phụ lục hàng hóa
                                        </a>
                                    </li>
{{--                                    <li class="nav-item">--}}
{{--                                        <a class="nav-link" data-toggle="tab" href="#template_print_other" role="tab" aria-expanded="true">--}}
{{--                                            Mẫu in dịch vụ--}}
{{--                                        </a>--}}
{{--                                    </li>--}}
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0 active" id="template_print">
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['template']">
                                            <strong><% errors['template'][0] %></strong>
                                        </span>
                                        <div class="form-group">
                                            <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0" id="template_print_product">
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['template_print_product']">
                                            <strong><% errors['template_print_product'][0] %></strong>
                                        </span>
                                        <div class="form-group">
                                            <textarea rows="3" ng-model="form.template_print_product" ck-editor-print></textarea>
                                        </div>
                                    </div>
{{--                                    <div class="tab-pane p-0" id="template_print_other">--}}
{{--                                        <span class="invalid-feedback d-block" role="alert"--}}
{{--                                              ng-if="errors && errors['template_print_other']">--}}
{{--                                            <strong><% errors['template_print_other'][0] %></strong>--}}
{{--                                        </span>--}}
{{--                                        <div class="form-group">--}}
{{--                                            <textarea rows="3" ng-model="form.template_print_other" ck-editor-print></textarea>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="tabVAT">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item" ng-repeat="group in form.groups track by $index">
                                        <a class="nav-link" data-toggle="tab" href="#group<% $index %>" role="tab" aria-expanded="true"
                                            ng-class="{'active': form.active_group == $index}" >
                                            <% group.name %>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="group in form.groups track by $index" id="group<% $index %>"
                                        ng-class="{'active': form.active_group == $index}">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered no-more-tables table-head-border">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 60px">STT</th>
                                                                <th style="min-width: 350px">Tên hàng</th>
                                                                <th>Mã hàng</th>
                                                                <th>ĐVT</th>
                                                                <th>Số lượng</th>
                                                                <th>Đơn giá</th>
                                                                <th>Thành tiền</th>
                                                                <th>Doanh số vượt trội</th>
                                                                <th>Đơn giá bán</th>
                                                                <th>Thành tiền bán</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr ng-repeat="product in group.products">
                                                                <td class="text-center"><% $index + 1 %></td>
                                                                <td style="width: 350px">
                                                                    <% product.product_name %>
                                                                </td>
                                                                <td><% product.code %></td>
                                                                <td><% product.unit_name %></td>
                                                                <td class="text-center"><% product.qty %></td>
                                                                <td class="text-right"><% product.price %></td>
                                                                <td class="text-right"><% product.total_cost %></td>
                                                                <td class="text-right"><% product.extra_cost %></td>
                                                                <td class="text-right"><% product.price_with_extra %></td>
                                                                <td class="text-right"><% product.cost_after_extra %></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.total_cost | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Doanh số vượt trội
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.total_extra_cost | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau điều chỉnh
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.cost_after_extra | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Giảm giá đơn hàng
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.sale_invoice | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau giảm giá
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.cost_after_sale | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text" value="<% group.vat_percent | my_number %>" disabled>
                                                    <span class="input-group-addon">
                                                        %
                                                    </span>
                                                    <input class="form-control text-right" type="text" value="<% group.vat_cost | my_number %>"disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.cost_after_vat | my_number %>" type="text" disabled>
                                            </div>
                                        </div>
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
                <h4>Thông tin thanh toán</h4>
            </div>
            <div class="card-block" ng-cloak>
                @include('sale.project_quotations.payment-info', ['object_name' => 'form.project_quotation'])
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
                            <input class="form-control" ng-model="form.account_number"
                                   type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.account_name"
                                   type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.bank_name"
                                   type="text">
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control select2"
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
                            <input class="form-control" ng-model="form.bank_branch"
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
                            <input class="form-control" ng-model="form.customer_contact_name"
                                   type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['customer_contact_name']">
                            <strong><% errors['customer_contact_name'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.contact_address"
                                   type="text">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['contact_address']">
                            <strong><% errors['contact_address'][0] %></strong>
                        </span>
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.customer_contact_phone"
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
                <div class="form-group custom-group">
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
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Duyệt hợp đồng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Gửi duyệt</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                       placeholder="Người duyệt hợp đồng..."
                                       value="<% form.approver.name || form.approver.fullname || form.approver.info.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['approver_id']">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group" ng-if="form.approver && form.approver.id">
                            <label class="form-label required-label">Chức vụ</label>
                                                     <select class="form-control select2-dynamic" ng-model="form.approver_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.approver.roles" ng-value="role.id" ng-selected="form.approver_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['approver_role_id']">
                                <strong><% errors['approver_role_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card" ng-if="form.approve_comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group custom-group">
                    <textarea class="text-editor form-control" rows="10" ng-model="form.approve_comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)"
            ng-disabled="loading.submited">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" data-toggle="modal" data-target="#sendApproveValidModal"
            ng-disabled="loading.submited">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & gửi duyệt hiệu lực
    </button>
    <a href="{{ route('projectContracts.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

<div class="modal fade" id="sendApproveValidModal" tabindex="-1" role="dialog" aria-labelledby="searchEmployeeLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="searchEmployeeLabel" class="semi-bold">Duyệt hiệu lực</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">File đính kèm</label>
                            @include('partials.upload_files.v2.form', ['object_name' => 'form', 'field_name' => 'attachments'])
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.attachments[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-readonly="loading.submit" ng-click="submitData(7)">
                    <i ng-if="!loading.submit" class="fa fa-send"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Gửi duyệt hiệu lực
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>
