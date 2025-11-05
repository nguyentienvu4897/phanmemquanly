<div class="col-md-6">
    <div class="form-group custom-group">
        <label class="form-label required-label">Loại yêu cầu</label>
        <div class="input-group mb-0">
            <select class="form-control" ng-model="form.type" ng-change="changeType()" ng-disabled="show || isType">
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
        <label class="form-label required-label">Hóa đơn VAT</label>
        <select class="form-control select2 has_vat" ng-model="form.has_vat" ng-disabled="show">
            <option value="">Chọn</option>
            <option value="1" ng-selected="form.has_vat == 1">Kèm hóa đơn</option>
            <option value="2" ng-selected="form.has_vat == 2">Không kèm hóa đơn</option>
        </select>
        <span class="invalid-feedback d-block" role="alert"
            ng-if="errors && errors['has_vat']">
            <strong><% errors['has_vat'][0] %></strong>
        </span>
    </div>
</div>
<div class="col-md-6">
    <div class="form-group custom-group">
            <label class="form-label required-label" style="left: 40px;">Phiếu yêu cầu</label>
            <div class="input-group mb-0">
                <span class="input-group-btn">
                    <button class="btn btn-info" type="button" ng-click="form.openBuyServiceAccountingRequest()" ng-disabled="show">
                        <i class="fa fa-search"></i>
                    </button>
                </span>
                <div class="form-control">
                    <a class="p-0" href="/admin/orders/buy-service-accounting-request/<% form.buy_service_accounting_request_id %>/show" target="_blank">
                        <% form.buy_service_accounting_request_code %>
                    </a>
                </div>


                <span class="input-group-btn">
                    <button class="btn btn-default" type="button" ng-click="form.clearRequest()" ng-disabled="show">
                        <i class="fa fa-remove"></i>
                    </button>
                </span>
            </div>
            <span class="invalid-feedback d-block" role="alert">
                <strong><% errors['buy_service_accounting_request_id'][0] %></strong>
            </span>
        </div>
</div>
<div class="col-md-6">
    <div class="form-group custom-group">
        <label class="required-label">Tài khoản nợ</label>
        <select class="form-control" ng-model="form.account_debt" disabled>
            <option value="">Tài khoản nợ</option>
            <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == form.account_debt">
                <% t.name %>
            </option>
        </select>
    </div>
    <span class="invalid-feedback d-block" role="alert"
        ng-if="errors && errors['account_debt']">
            <strong><% errors['account_debt'][0] %></strong>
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
<div class="col-md-12">
        <div class="form-group custom-group">
            <label>File đính kèm: <span ng-if="form.has_vat == 1" class="text-danger">(*)</span></label>
            <div class="d-flex flex-wrap">
                <div class="document-item" ng-repeat="d in form.documents track by $index">
                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!show">
                        <i class="fa fa-times"></i>
                    </a>
                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                </div>
                <div class="document-item" ng-repeat="d in addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}" ng-if="!show">
                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="document<% $index %>" name="attachments[]">
                </div>
                <div class="document-item" ng-if="!show">
                    <label class="fa fa-plus fa-2x text-secondary cursor-pointer mb-0" for="attachments-chooser"></label>
                    <input class="d-none" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg,.zip" id="attachments-chooser" multiple>
                </div>
            </div>
            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                <strong><% errors['attachments'][0] %></strong>
            </span>
        </div>
    </div>