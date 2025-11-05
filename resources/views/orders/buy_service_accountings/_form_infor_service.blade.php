<div class="col-md-3">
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
    <div class="col-md-3">
        <div class="form-group custom-group">
            <label class="form-label required-label">Loại yêu cầu</label>
            <select class="form-control select2 type" ng-model="form.type" disabled>
                <option value="">Chọn loại yêu cầu</option>
                <option ng-repeat="s in types" value="<% s.id %>" ng-selected="s.id === form.type">
                    <% s.name %>
                </option>
            </select>
            <span class="invalid-feedback d-block" role="alert"
                ng-if="errors && errors['type']">
                <strong><% errors['type'][0] %></strong>
            </span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group custom-group">
            <label class="form-label">Hợp đồng mua dịch vụ</label>
            <div class="form-control">
                <a class="p-0" href="/admin/orders/buy-service-contract/<% form.buy_service_contract_id %>/show" target="_blank">
                    <% form.buy_service_contract_code %>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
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

    <div class="col-md-3" ng-if="!show">
        <div class="form-group custom-group">
            <label class="form-label">Nhà cung cấp</label>
            <select class="form-control select2 supplier" ng-model="form.supplier_id" ng-disabled="show">
                <option value="">Chọn nhà cung cấp</option>
                <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                    <% s.name %>
                </option>
            </select>
            <span class="invalid-feedback d-block" role="alert"
                ng-if="errors && errors['supplier_id']">
                <strong><% errors['supplier_id'][0] %></strong>
            </span>
        </div>
    </div>

    <div class="col-md-3" ng-if="show">
        <div class="form-group custom-group">
            <label class="form-label">Nhà cung cấp</label>
            <input type="text" class="form-control" value="<% form.supplier.code %> - <% form.supplier_name %>" ng-disabled="show">
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group custom-group">
            <label class="form-label required-label">Tài khoản nợ</label>
            <select class="form-control select2" ng-model="form.account_debt" ng-disabled="show">
                <option value="">Chọn</option>
                <option ng-repeat="ac in accounts" value="<% ac.id %>" ng-selected="ac.id == form.account_debt">
                    <% ac.name %>
                </option>
            </select>
            <span class="invalid-feedback d-block" role="alert"
                ng-if="errors && errors['account_debt']">
                <strong><% errors['account_debt'][0] %></strong>
            </span>
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group custom-group">
            <label class="form-label required-label">Tài khoản có</label>
            <select class="form-control select2" ng-model="form.account_has" ng-disabled="show">
                <option value="">Chọn</option>
                <option ng-repeat="ac in accounts" value="<% ac.id %>" ng-selected="ac.id == form.account_has">
                    <% ac.name %>
                </option>
            </select>
            <span class="invalid-feedback d-block" role="alert"
                ng-if="errors && errors['account_has']">
                <strong><% errors['account_has'][0] %></strong>
            </span>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group custom-group">
            <label class="form-label">Diễn giải</label>
            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">

        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group custom-group">
            <label>File đính kèm: </label>
            <div class="d-flex flex-wrap">
                <div class="document-item" ng-repeat="d in form.request_accounting_documents track by $index" ng-if="create">
                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                </div>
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
