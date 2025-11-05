<style>
    tr.expand, tr.expand + tr {
        background-color: #dcf7d9;
    }
    .quotation-area {
        border: 1px dashed green!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: #2ecc71!important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Phiếu yêu cầu mua dịch vụ</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        <div ng-if="!form.buy_service_requests || !form.buy_service_requests.length">Chưa chọn phiếu</div>
                                        <div ng-if="form.buy_service_requests" ng-repeat="request in form.buy_service_requests"
                                                class="m-1 quotation-item px-2 py-1">
                                            <a class="text-light" target="_blank" href="/admin/orders/buy-service-request/<% request.buy_service_request_id %>/show">
                                                <% request.buy_service_request_code %>
                                            </a>
                                            <a class="text-light" href="javascript:void(0)" title="Hủy" ng-click="form.removeRequest($index, request)" ng-if="!show">
                                                <i class="fa fa-times"></i>
                                            </a>
                                        </div>
                                        <div class="m-1 quotation-item px-2 py-1" ng-if="!show">
                                            <a href="javascript:void(0)" class="text-light" title="Thêm yêu cầu" ng-click="form.buyServiceRequestModal()">
                                                <i class="fa fa-plus"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['buy_service_request_ids']">
                                        <strong><% errors['buy_service_request_ids'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">
                                        <span>Số hợp đồng</span>
                                    </label>
                                    <input class="form-control" ng-model="form.code" type="text" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['code'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Ngày hợp đồng</label>
                                    <input class="form-control date" ng-model="form.date" type="text" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['date'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="!show">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Nhà cung cấp</label>
                                    <select class="form-control select2" ng-model="form.supplier_id" ng-change="getSupplier()" ng-disabled="show">
                                        <option value="">Chọn nhà cung cấp</option>
                                        <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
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
                                    <label>Nhà cung cấp</label>
                                    <input class="form-control" ng-model="form.supplier_name"  disabled />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Điện thoại</label>
                                    <input class="form-control" ng-model="form.supplier_phone"  disabled />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người đại diện</label>
                                    <select class="form-control select2" ng-model="form.deputy_id" ng-disabled="show">
                                        <option value="">Chọn người đại diện</option>
                                        <option ng-repeat="s in form.supplier.deputies" value="<% s.id %>" ng-selected="s.id == form.deputy_id">
                                            <% s.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['deputy_id']">
                                        <strong><% errors['deputy_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Chức vụ</label>
                                    <input class="form-control" ng-model="form.deputy_role" disabled/>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['deputy_role']">
                                        <strong><% errors['deputy_role'][0] %></strong>
                                    </span>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Diễn giải</label>
                                    <input class="form-control" ng-model="form.note" ng-disabled="show" />
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['note'][0] %></strong>
                                    </span>
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Ký duyệt</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control"
                                                placeholder="Người ký hợp đồng..."
                                                value="<% form.signer.name || form.signer.fullname || form.signer.info.fullname %>" disabled>
                                        <span class="input-group-btn" ng-if="!show">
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
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group" ng-if="form.signer && form.signer.id">
                                    <label class="form-label required-label">Chức vụ</label>
                                    <select class="form-control select2-dynamic" ng-model="form.signer_role_id" ng-disabled="show">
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



                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label>File đính kèm: </label>
                                    <div class="d-flex flex-wrap">
                                        <div class="document-item" ng-repeat="d in form.documents track by $index">
                                            <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)" ng-if="!show">
                                                <i class="fa fa-times"></i>
                                            </a>
                                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                        </div>
                                        <div class="document-item" ng-repeat="d in addition_attachments track by $index" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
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
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h4>Thông tin dịch vụ</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation tab-sticky" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#chi_tiet"
                        role="tab" aria-expanded="true">Chi tiết</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#thanh_toan" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('thanh_toan')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_toan')" title="Vui lòng kiểm tra lại mục này"></i> Thanh toán <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#template" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('template')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                        </a>
                    </li>

                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="chi_tiet">
                        <div ng-if="loading.search">
                            <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!loading.search && !form.details.length">
                            Chưa có dữ liệu
                        </div>
                        <div ng-if="!loading.search && form.details.length" class="table-responsive basic-table">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" class="td-width-150">Tên dịch vụ</th>
                                        <th rowspan="2" class="space-normal">ĐVT</th>
                                        <th rowspan="2" class="space-normal">Số lượng</th>
                                        <th rowspan="2" class="space-normal">Đơn giá</th>
                                        <th rowspan="2" class="space-normal">Thành tiền</th>
                                        <th colspan="<% show ? 2 : 3 %>">Chi tiết</th>
                                    </tr>
                                    <tr>
                                        <th class="td-width-200">Yêu cầu</th>
                                        <th ng-if="!show">SL chưa lập HĐ</th>
                                        <th>SL lập HĐ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="detail in form.details">
                                        <td class="text-center v-align-middle" rowspan="<% detail.rowspan %>"><% $index + 1 %></td>
                                        <td class="v-align-middle" rowspan="<% detail.rowspan %>">
                                            <% detail.cost_name %>
                                        </td>
                                        <td class="v-align-middle" rowspan="<% detail.rowspan %>">
                                            Gói
                                        </td>
                                        <td class="v-align-middle text-right" rowspan="<% detail.rowspan %>">
                                            <% detail.qty %>
                                        </td>
                                        <td class="v-align-middle text-right" rowspan="<% detail.rowspan %>">
                                            <% detail.price | number %>
                                        </td>
                                        <td class="v-align-middle text-right" rowspan="<% detail.rowspan %>">
                                            <% detail.amount | number %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat="(rIndex, request) in detail.requests">
                                        <td class="v-align-middle td-width-200">
                                            <div> <a target="_blank" href="/admin/orders/buy-service-request/<% request.buy_service_request_id %>/show"> <% request.buy_service_request_code %> </a></div>
                                            <div><% request.buy_service_request.employee_create.info.fullname %> - <% request.buy_service_request.employee_create.info.department.code %></div>
                                        </td>
                                        <td class="v-align-middle text-right" ng-if="!show"><% request.available_qty | number %></td>
                                        <td class="v-align-middle">
                                            <input class="form-control text-right" ng-model="request.qty" ng-disabled="show" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ index +'.requests.'+ rIndex +'.qty'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="form.details.length == 0">
                                        <td colspan="8">Không có dữ liệu</td>
                                    </tr>
                                    <tr>
                                        <th colspan="3"></th>
                                        <th>Thành tiền</th>
                                        <th></th>
                                        <th class="text-right"><% form.summary.amount | number %></th>
                                    </tr>
                                    <tr>
                                        <th colspan="3"></th>
                                        <th>
                                            VAT(%)
                                        </th>
                                        <th class="text-right">
                                            <input class="form-control text-right" ng-model="form.vat_percent" ng-disabled="show" />
                                        </th>
                                        <th class="text-right"><% form.summary.vat_cost | number %></th>
                                    </tr>
                                    <tr>
                                        <th colspan="3"></th>
                                        <th>Tổng thanh tiền</th>
                                        <th></th>
                                        <th class="text-right"><% form.summary.amount_after_vat | number %></th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="thanh_toan">

                        <div class="card-header d-flex">
                            <h4>2. Thanh toán</h4>
                        </div>
                        <div class="mb-5">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>% thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Số tiền thanh toán</th>
                                    <th>Hình thức thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Thời điểm thanh toán <span class="text-danger">(*)</span></th>
                                    <th>Ghi chú</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="item in form.payments">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.percent" type="text" ng-blur="form.checkPayment()" ng-disabled="show" >
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.percent']">
                                            <strong><% errors['payments.' + $index + '.percent'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control is-number"
                                            ng-model="item.amount" type="text" ng-blur="form.checkPayment()" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.amount']">
                                            <strong><% errors['payments.' + $index + '.amount'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <select class="form-control" ng-model="item.payment_method" ng-disabled="show">
                                            <option value="">Chọn hình thức</option>
                                            <option ng-repeat="m in form.payment_methods" ng-value="m" ng-selected="m == item.payment_method">
                                                <% m %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.payment_method']">
                                            <strong><% errors['payments.' + $index + '.payment_method'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="item.payment_time" type="text" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.payment_time']">
                                            <strong><% errors['payments.' + $index + '.payment_time'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="item.note" type="text" ng-disabled="show">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['payments.' + $index + '.note']">
                                            <strong><% errors['payments.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="template">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.lang" ng-disabled="show">
                                <option value="" ng-selected="!form.lang">Chọn mẫu in</option>
                                <option ng-repeat="lang in form.templates"
                                        ng-value="lang.code"
                                        ng-selected="form.lang == lang.code">
                                    <% lang.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['lang']">
                                <strong><% errors['lang'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="form.lang">
                            <label class="form-label">Mẫu in
                                <span class="text-danger">(*)</span>
                            </label>
                            <textarea rows="3" ng-model="form.template"  ck-editor-print ng-disabled="show"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['template']">
                                <strong><% errors['template'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if (isset($object))
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.comment" @if(!$object->canApprove()) disabled @endif>
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['comment']">
                        <strong><% errors['comment'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        @else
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
        @endif

    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">
                                <span>Số tài khoản</span>
                            </label>
                            <input class="form-control" ng-model="form.account_number" type="text" disabled />

                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control" ng-model="form.account_name" type="text" disabled/>

                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/Thành phố </label>
                            <input class="form-control" ng-model="form.branch_province_name" type="text" disabled/>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.bank_branch" type="text" disabled />
                        </div>

                        <div class="form-group custom-group" ng-if="!show">
                            <label class="form-label required-label">Tài khoản công ty </label>
                            <select class="form-control select2" ng-model="form.company_account_id">
                                <option value="" ng-selected="!form.company_account_id">Chọn tài khoản</option>
                                <option ng-repeat="acc in accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                                    <% acc.account_number %> - <% acc.currency.name %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %> - <% acc.account_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['company_account_id']">
                                <strong><% errors['company_account_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group" ng-if="show">
                            <label class="form-label required-label">Tài khoản</label>
                            <textarea class="form-control" rows="3" disabled><% form.company_account_number %> - <% form.company_account.currency.name %> tại <% form.company_bank_name %> chi nhánh <% form.company_bank_branch %> - <% form.company_account_name %>
                            </textarea>
                        </div>

                        {{-- <div class="form-group custom-group">
                            <label class="form-label required-label">Người duyệt</label>
                            <select class="form-control select2" ng-model="form.approver_id" ng-disabled="show">
                                <option value="" ng-selected="!form.approver_id">Chọn người duyệt</option>
                                <option ng-repeat="emp in approvers" value="<% emp.id %>" ng-selected="form.approver_id == emp.id">
                                    <% emp.fullname || emp.info.fullname %>
                                </option>
                            </select>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

<style>
	#select-position-table_filter {
		display: none;
	}
</style>



@include('partials.modals.searchCustomer')

