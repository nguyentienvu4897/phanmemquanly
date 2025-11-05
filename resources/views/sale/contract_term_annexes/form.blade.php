<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-cloak>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hợp đồng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                    ng-model="form.contract.code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
					<div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số phụ lục</label>
							<span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.id">
							<span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.contract.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.contract.identity_card_number" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Ngày cấp</label>
                            <input class="form-control" type="text" disabled
                                    value="<% form.contract.identity_card_date ? (form.contract.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nơi cấp</label>
                            <select class="form-control" ng-model="form.contract.identity_card_place" disabled>
                                <option value="" ng-selected="!form.contract.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces" ng-value="province.id"
                                        ng-selected="form.contract.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.contract.customer_type == 2">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Người đại diện</label>
                            <input class="form-control" type="text" ng-value="form.contract.deputy_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" type="text" ng-value="form.contract.deputy_role" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Diễn giải </label>
                            <input class="form-control" ng-model="form.contract.note" type="text" disabled>
                        </div>
                    </div>
                </div>
				<hr>
				@include('partials.upload_files.v2.form', ['title' => 'File đính kèm', 'object_name' => 'form', 'field_name' => 'attachments', 'validate_name' => '"attachments"'])
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
							<li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#template"
                                    role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
							<div class="tab-pane active p-0" id="template">
                                <div class="form-group">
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
		<div class="card" ng-if="form.comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.comment" disabled>
                    </textarea>
                </div>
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
                        <div class="form-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-model="form.contract.account_number" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.contract.account_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.contract.bank_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control" ng-model="form.contract.bank_province_id" disabled>
                                <option value="" ng-selected="!form.contract.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces track by $index"
                                        ng-selected="form.contract.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.contract.bank_branch" type="text" disabled>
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
                        <div class="form-group">
                            <label class="form-label">Tên liên hệ</label>
                            <input class="form-control" ng-model="form.contract.customer_contact_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.contract.contact_address" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.contract.customer_contact_phone" type="text" disabled>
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
                        <div class="form-group">
                            <label class="form-label">Số tài khoản</label>
                            <input class="form-control" ng-value="form.contract.company_account_number" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-value="form.contract.company_account_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-value="form.contract.company_bank_name" type="text" disabled>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-value="form.contract.company_bank_branch" type="text" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Duyệt</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Gửi duyệt</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                    placeholder="Người duyệt hợp đồng..."
                                    value="<% form.approver.name || form.approver.info.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="form.approver && form.approver.id">
                            <label class="form-label">Chức vụ</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.approver_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.approver.roles" ng-value="role.id" ng-selected="form.approver_role_id == role.id">
                                    <% role.display_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_role_id'][0] %></strong>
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
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)"
            ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"
            ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & gửi duyệt
    </button>
    <a href="{{ route('ContractTermAnnex.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
@include('partials.modals.searchProduct')
