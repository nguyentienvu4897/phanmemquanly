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
    .basic-table thead{
        position: sticky;
        top: 0; /* Don't forget this, required for the stickiness */
        box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
        z-index: 3;
    }
    .basic-table .head-col-1 {
        min-width: 50px;
        position: sticky;
        left: 0;
        z-index: 1;
        background-color: #fafafa;
    }

    .basic-table .head-col-2 {
        position: sticky;
        left: 50px;
        z-index: 1;
        background-color: #fafafa;
    }

    .basic-table .head-col-3 {
        position: sticky;
        left: 400px;
        z-index: 1;
        background-color: #fafafa;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    {{ auth()->user()->info->fullname }} - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phiếu báo thừa, thiếu</label>
                            <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                <div ng-if="!form.exc_shortage_warehouse_import_id">Chưa chọn phiếu báo thừa thiếu</div>
                                <div ng-if="form.exc_shortage_warehouse_import_id"
                                    class="m-1 quotation-item px-2 py-1">
                                    <a class="text-light" href="/admin/warehouse/warehouse_imports/excShortage/<% form.exc_shortage_warehouse_import_id %>/show"><% form.exc_shortage_warehouse_import_code %></a>
                                    <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeQuotation()" ng-if="!isShow">
                                        <i class="fa fa-times"></i>
                                    </a>
                                </div>
                                <div class="m-1 quotation-item px-2 py-1" ng-if="!form.exc_shortage_warehouse_import_id">
                                    <a href="javascript:void(0)" class="text-light" title="Thêm phiếu báo thừa, thiếu" ng-click="chooseQuotationModal.open()">
                                        <i class="fa fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['exc_shortage_warehouse_import_id']">
                                <strong><% errors['exc_shortage_warehouse_import_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label>Nhà cung cấp</label>
                            <select class="select2 form-control" ng-model="form.supplier_id" disabled>
                                <option value="">Nhà cung cấp</option>
                                <option ng-repeat="s in supplies" ng-value="s.id" ng-selected="s.id == form.supplier_id">
                                    <% s.code +' '+ s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Số hợp đồng mua</label>
                            <input class="form-control" type="text" ng-if="(!form.inland_buy_contract_new_code && !form.inland_buy_contract_new_code1)" disabled>
                            <div ng-if="form.inland_buy_contract_new_code" class="form-control">
                                <a target="_blank" href="/admin/orders/inland_buy_contract_new/<% form.inland_buy_contract_new_id %>/show">
                                        <% form.inland_buy_contract_new_code %>
                                </a>
                            </div>
                            <div ng-if="form.inland_buy_contract_new_code1" class="form-control">
                                <a target="_blank" href="/admin/orders/buy_contract2/<% form.inland_buy_contract_new_id1 %>/show">
                                        <% form.inland_buy_contract_new_code1 %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Invoice</label>
                            <input class="form-control" type="text" ng-if="!form.invoice2_code" disabled>
                            <div ng-if="form.invoice2_code" class="form-control">
                                <a target="_blank" href="/admin/orders/invoice2/<% form.invoice2_id %>/show">
                                        <% form.invoice2_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Yêu cầu nhập</label>
                            <input class="form-control" type="text" ng-if="!form.product_import_request_code" disabled>
                            <div  ng-if="form.product_import_request_code" class="form-control">
                                <a href="/admin/warehouse/product_import_requests/<% form.product_import_request_id %>/show"
                                    target="_blank">
                                    <% form.product_import_request_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Phiếu nhập kho</label>
                            <input class="form-control" type="text" ng-if="!form.warehouse_import_id" disabled>
                            <div  ng-if="form.product_import_request_code" class="form-control">
                                <a href="/admin/warehouse/warehouse_imports/<% form.warehouse_import_id %>/show"
                                    target="_blank">
                                    <% form.warehouse_import_code %>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Công ty bảo hiểm</label>
                            <select class="select2 form-control" ng-model="form.insurance_company">
                                <option value="">Chọn công ty bảo hiểm</option>
                                <option ng-repeat="s in supplies" ng-value="s.id" ng-selected="s.id == form.insurance_company">
                                    <% s.code +' '+ s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['insurance_company']">
                                <strong><% errors['insurance_company'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label" ng-class="{'required-label': form.insurance_company}">Đơn bảo hiểm</label>
                            <input type="text" class="form-control" ng-model="form.insurance">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['insurance']">
                                <strong><% errors['insurance'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.note" type="text">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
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
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                               role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}"><i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Đề xuất phương án <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item" ng-if="status != 1">
                            <a class="nav-link" data-toggle="tab" href="#xu_ly"
                               role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('xu_ly')}"> <i class="fa fa-exclamation-circle" ng-if="tabHasError('xu_ly')" title="Vui lòng kiểm tra lại mục này"></i> Phương án xử lý <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#template_supplier"
                                role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template_supplier')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('template_supplier')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in NCC <span class="text-danger">(*)</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#template_insurance"
                                role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template_insurance')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('template_insurance')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in bảo hiểm <span class="text-danger">(*)</span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            @include('inventory.discrepancy.form_request')
                        </div>
                        <div class="tab-pane p-0" id="xu_ly" ng-if="status != 1">
                            @include('inventory.discrepancy.form_process')
                        </div>
                        <div class="tab-pane p-0" id="template_supplier">
                            <div class="form-group">
                                <label class="form-label">Mẫu in</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.lang2" >
                                    <option value="" ng-selected="!form.lang">Chọn mẫu in</option>
                                    <option ng-repeat="lang in form.templates2"
                                            ng-value="lang.code"
                                            ng-selected="form.lang2 == lang.code">
                                        <% lang.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['template_supplier_id']">
                                    <strong><% errors['template_supplier_id'][0] %></strong>
                                </span>
                            </div>
                            <div class="form-group" ng-if="form.lang2">
                                <label class="form-label">Mẫu in
                                    <span class="text-danger">(*)</span>
                                </label>
                                <textarea rows="3" ng-model="form.template_supplier"  ck-editor-print></textarea>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['template_supplier']">
                                    <strong><% errors['template_supplier'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="template_insurance">
                            <div class="form-group">
                                <label class="form-label">Mẫu in</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.lang3" >
                                    <option value="" ng-selected="!form.lang">Chọn mẫu in</option>
                                    <option ng-repeat="lang in form.templates3"
                                            ng-value="lang.code"
                                            ng-selected="form.lang3 == lang.code">
                                        <% lang.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['template_insurance_id']">
                                    <strong><% errors['template_insurance_id'][0] %></strong>
                                </span>
                            </div>
                            <div class="form-group" ng-if="form.lang3">
                                <label class="form-label">Mẫu in
                                    <span class="text-danger">(*)</span>
                                </label>
                                <textarea rows="3" ng-model="form.template_insurance"  ck-editor-print></textarea>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['template_insurance']">
                                    <strong><% errors['template_insurance'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>
</div>
<hr>

@if ($status == 1)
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
            Gửi NCC
        </button>
        <a href="{{ route('inventory.discrepancy.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
@else
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"
                ng-disabled="loading.submit" ng-if="!form.isShow">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(4)"
                ng-disabled="loading.submit" ng-if="!form.isShow">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và gửi
        </button>
        @if (auth()->user()->can('Duyệt phiếu xử lý hàng thiếu nhập kho'))
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(5)"
                    ng-disabled="loading.submit" ng-if="!form.isShow">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu và duyệt
            </button>
        @endif
        <a href="{{ route('inventory.discrepancy.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
@endif
