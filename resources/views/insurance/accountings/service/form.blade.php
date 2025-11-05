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
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại yêu cầu</label>
                            <div class="input-group mb-0">
                                <select class="form-control" ng-model="form.type" ng-change="changeType()" ng-disabled="isEdit">
                                    <option value="">Chọn loại yêu cầu</option>
                                    <option ng-repeat="s in types" value="<% s.id %>" ng-selected="s.id == form.type">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Hoá đơn VAT</label>
                            <div class="input-group mb-0">
                                <select class="form-control" ng-model="form.invoice_vat">
                                    <option value="">Chọn hoá đơn</option>
                                    <option value="1" ng-selected="form.invoice_vat == 1">
                                        Kèm hoá đơn
                                    </option>
                                    <option value="2" ng-selected="form.invoice_vat == 2">
                                        Không kèm hoá đơn
                                    </option>
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.invoice_vat[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Yêu cầu hạch toán</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Mã phiếu..."
                                    ng-model="form.insurance_principle_accounting_request_code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="form.insurancePrincipleAccountingModal()" ng-disabled="!form.type">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.insurance_principle_accounting_request_code[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Tài khoản nợ</label>
                            <select class="form-control" ng-model="form.account_dept" disabled>
                                <option value="">Tài khoản nợ</option>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == form.account_dept">
                                    <% t.name %>
                                </option>
                            </select>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                            ng-if="errors && errors['account_dept']">
                                <strong><% errors['account_dept'][0] %></strong>
                        </span>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Số đơn bảo hiểm</label>
                            <input class="form-control" type="text" ng-if="!form.insurance_principle_form_code" disabled>
                            <div  ng-if="form.insurance_principle_form_code" class="form-control">
                                <a href="/admin/insurance/form-insurance/<% form.insurance_principle_form_id %>/show"
                                    target="_blank">
                                    <% form.insurance_principle_form_code %>
                                </a>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['insurance_principle_form_code']">
                                    <strong><% errors['insurance_principle_form_code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Phục lục bổ sung</label>
                            <input class="form-control" type="text" ng-if="!form.insurance_principle_additional_code" disabled>
                            <div  ng-if="form.insurance_principle_additional_code" class="form-control">
                                <a href="/admin/insurance/additional-insurance/<% form.insurance_principle_additional_id %>/show"
                                    target="_blank">
                                    <% form.insurance_principle_additional_code %>
                                </a>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['insurance_principle_additional_code']">
                                    <strong><% errors['insurance_principle_additional_code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="required-label">Tài khoản có</label>
                            <select class="form-control" ng-model="form.account_has" disabled>
                                <option value="">Tài khoản có</option>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == form.account_has">
                                    <% t.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số hợp đồng mua</label>
                            <input class="form-control" type="text" ng-if="!form.buy_contract2_code" disabled>
                            <div  ng-if="form.buy_contract2_code" class="form-control">
                                <a href="/admin/orders/buy_contract2/<% form.buy_contract2_id %>/show"
                                    target="_blank">
                                    <% form.buy_contract2_code %>
                                </a>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['buy_contract2_code']">
                                    <strong><% errors['buy_contract2_code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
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
                <div class="row" ng-if="form.type == 1 && form.insurance_principle_accounting_request_code">
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header">
                                <h4>Thông tin công ty bảo hiểm</h4>
                            </div>
                            <div class="card-block">
                                <div class="row" ng-cloak>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Tên công ty bảo hiểm: </b><% form.supplier_code ? form.supplier_code + ' - ' + form.supplier_name : '_____' %>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Số tài khoản ngân hàng: </b><% form.account_number || '_____' %>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Mã số thuế: </b><% form.tax_code || '_____' %>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Tên tài khoản ngân hàng: </b><% form.account_name || '_____' %>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Địa chỉ: </b><% form.business_address || '_____' %>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Ngân hàng: </b><% form.bank_name || '_____' %>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Tỉnh/TP: </b><% form.bank_province_name || '_____' %>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <b>Chi nhánh: </b><% form.bank_branch || '_____' %>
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
                                        <div class="form-group">
                                            <b>Họ và tên: </b><% form.customer_contact_name || '_____' %>
                                        </div>
                                        <div class="form-group">
                                            <b>Số Điện thoại: </b><% form.customer_contact_phone || '_____' %>
                                        </div>
                                        <div class="form-group">
                                            <b>Email: </b><% form.customer_contact_email || '_____' %>
                                        </div>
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
                                        <div class="form-group">
                                            <b>Họ và tên: </b><% form.customer_agent_name || '_____' %>
                                        </div>
                                        <div class="form-group">
                                            <b>Chức vụ: </b><% form.customer_agent_position || '_____' %>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>File đính kèm: </label>
                            <span ng-if="form.invoice_vat == 1" class="text-danger">(*)</span>
                            <div class="d-flex">
                            <div class="document-item" ng-repeat="d in form.documents">
                                <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                    <i class="fa fa-times"></i>
                                </a>
                                <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                            </div>
                            <div class="document-item" ng-repeat="d in addition_attachments"
                                title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.jpg,.png,.jpeg,.docx,.xls,.xlsx,.ppt,.pptx,.doc,.zip" id="document<% $index %>" name="attachments[]">
                            </div>
                            <div class="document-item">
                                <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
                            </div>
                        </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                            <li class="nav-item" ng-if="form.type == 1">
                                <a class="nav-link active" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
                                    Dịch vụ đi kèm
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <!-- Dịch vụ sửa chữa -->
                            <div class="tab-pane p-0 active" id="dich_vu_sua_chua" aria-expanded="true" ng-if="form.type == 1" ng-class="{'active': !form.items.length}">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Dịch vụ đi kèm</th>
                                        <th>Phí bảo hiểm</th>
                                        <th>Tổng thanh toán</th>
                                        <th>Mã phí</th>
                                        <th>Vụ việc</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle text-left">
                                                    Bảo hiểm hàng hóa nhập khẩu
                                            </td>
                                            <td class="text-right"><% form.insurance_fee | my_number%></td>
                                            <!-- <td class="text-right"><% form.deductible_level | my_number%></td> -->
                                            <td class="text-right"><% form.total_insurance_number | my_number%></td>
                                            <td class="v-align-middle">
                                                <select class="form-control select2" ng-model="form.cost_debt_id">
                                                    <option value="">Chọn mã phí</option>
                                                    <option ng-repeat="cd in cost_debts track by $index" ng-value="cd.id"
                                                            ng-selected="cd.id == form.cost_debt_id">
                                                            <% cd.code + '-' + cd.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['cost_debt_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="v-align-middle">
                                                <select class="form-control select2" ng-model="form.work_id">
                                                    <option value="">Chọn mã vụ việc</option>
                                                    <option ng-repeat="acc in works track by $index" ng-value="acc.id" ng-selected="acc.id == form.work_id">
                                                       <% acc.code + '-' + acc.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['work_id'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr class="text-bold">
                                            <td colspan="4" class="text-right">Tổng trước thuế</td>
                                            <td colspan="2"><% form.total_before_tax %></td>
                                        </tr>
                                        <tr class="text-bold" ng-if="form.insurance_vat_percent">
                                            <td colspan="4"class="text-right">VAT(<% form.insurance_vat_percent | my_number %>%)</td>
                                            <td colspan="2"><% form.insurance_vat_money| my_number %></td>
                                        </tr>
                                        <tr class="text-bold">
                                            <td colspan="4"class="text-right">Tổng sau thuế</td>
                                            <td colspan="2"><% form.total_after_tax %></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" ng-if="form.comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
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

    <a href="{{ route('insurance.principleAccounting.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>