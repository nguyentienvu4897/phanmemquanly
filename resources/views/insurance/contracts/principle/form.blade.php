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
                                <div class="col-md-12">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Số hợp đồng nguyên tắc bảo hiểm</label>
                                        <input class="form-control" ng-model="form.code_input" type="text" ng-disabled="form.isShow" max-value="25">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['code_input']">
                                                <strong><% errors['code'][0] || errors['code_input'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <label class="form-label required-label">Tỷ lệ phí bảo hiểm</label>
                                        <div class="input-group mb-0">
                                            <input class="form-control" type="text" only-number decimal-upto="2" max-value="100" ng-model="form.premium_rate" ng-disabled="form.isShow">
                                            <span class="input-group-addon ng-binding">%</span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['premium_rate']">
                                                <strong><% errors['premium_rate'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6">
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
                                            <select class="form-control select2-supplier-all" ng-model="form.supplier_id" ng-disabled="form.isEdit">
                                                <option value="">Chọn nhà cung cấp</option>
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
                                            <select class="form-control select2" disabled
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
                                            <select class="form-control select2" ng-disabled="form.isShow"
                                                    ng-model="form.customer_contact_id" ng-change="form.changeCustomerContact()">
                                                <option value="">Chọn người liên hệ</option>
                                                <option ng-repeat="contract in form.contacts"
                                                        ng-value="contract.id"
                                                        ng-selected="form.customer_contact_id == contract.id">
                                                    <% contract.fullname %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_contact_id']">
                                                <strong><% errors['customer_contact_id'][0] %></strong>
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
                                            <select class="form-control select2" ng-disabled="form.isShow"
                                                    ng-model="form.customer_agent_id" ng-change="form.changeCustomerAgent()">
                                                <option value="">Chọn người đại diện</option>
                                                <option ng-repeat="customer_deputy in form.deputies"
                                                        ng-value="customer_deputy.id"
                                                        ng-selected="form.customer_agent_id == customer_deputy.id">
                                                    <% customer_deputy.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_agent_id']">
                                                <strong><% errors['customer_agent_id'][0] %></strong>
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
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>File đính kèm: </label>
                            <span class="text-danger">(*)</span>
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

    <a href="{{ route('insurance.principleContract.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
