<style>

    .icon-remove-column {
        position: absolute;
        top: -3px;
        right: 2px;
        cursor: pointer;
    }

    .form-tag .tags {
        border-radius: 5px;
    }

    .form-tag .tags .tag-list li {
        /* background-color: #e4e4e4;
        background: none; */
        background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
    }

    .v-table th {
        /*white-space: nowrap;*/
        min-width: 230px;
    }

    .fixed-right {
        position: absolute;
        top: 0;
        right: 0;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group" ng-if="!form.monthly_commission_accounting_request_id && !form.addition_accounting_request_id">
                            <label>Phiếu yêu cầu điều chỉnh công nợ</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Chọn phiếu yêu cầu điều chỉnh công nợ..."
                                        ng-model="form.bill_adjust_dept_request_code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                            ng-click="chooseBillAdjustDeptRequest.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="form-group custom-group" ng-if="form.monthly_commission_accounting_request_id">
                            <label>Phiếu yêu cầu hạch toán hoa hồng tháng</label>
                            <input type="text" class="form-control"
                                    ng-model="form.monthly_commission_accounting_request_code" disabled>
                        </div>
                        <div class="form-group custom-group" ng-if="form.addition_accounting_request_id">
                            <label>Phiếu yêu cầu hạch toán bổ sung</label>
                            <input type="text" class="form-control"
                                    ng-model="form.addition_accounting_request_code" disabled>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ngày hạch toán</label>
                            <input class="form-control date" ng-model="form.date_accounting" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.date_accounting[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Loại tiền</label>
                            <select class="form-control" ng-model="form.type_money_id" ng-disabled="form.bill_adjust_dept_request_id">
                                <option value="">Loại tiền</option>
                                <option ng-repeat="t in type_moneys track by $index" ng-value="t.id"
                                        ng-selected="t.id == form.type_money_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.type_money_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tỷ giá</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Tỷ giá"
                                       ng-model="form.exchange_rate" ng-disabled="form.type_money_id == 1">
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" type="button"><% form.currency_name %></button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.exchange_rate[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Diễn giải</label>
                            <input type="text" class="form-control" ng-model="form.note" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">File đính kèm: </label>
                            <div class="d-flex">
                                <div class="document-item mb-0" ng-repeat="d in form.parent_attachments track by $index" ng-if="!form.id">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item mb-0" ng-repeat="d in addition_attachments"
                                     title="<% d.name ? d.name : 'Chọn file' %>"
                                     ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                            class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                           for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                           for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                           for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file"
                                           id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item mb-0">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                       ng-click="addFile()"></a>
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
    <div class="col-md-12" ng-if="form.adjust_depts.length != 0">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Bạn có muốn điều chỉnh số dư lẻ không?</h5>
            </div>
            <div class="card-block d-flex">
                <div class="border-checkbox-section mr-3 py-3" ng-repeat="adj in form.adjust_depts track by $index">
                    <div class="border-checkbox-group border-checkbox-group-primary">
                        <input class="border-checkbox" id="detail<% $index %>"  type="checkbox" ng-model="adj.need_adjust_dept" ng-change="form.changeAdjustDept()">
                        <label class="border-checkbox-label m-0" for="detail<% $index %>">Hợp đồng <% adj.contract_code %> còn số dư <% adj.type == 1 ? 'nợ' : 'có' %> <b><% adj.money_odd_balance | number %></b></label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Chi tiết</h4>
                <button class="btn btn-info btn-add mb-1" ng-if="!form.bill_adjust_dept_request_id && !form.addition_accounting_request_id && !form.monthly_commission_accounting_request_id"  ng-click="form.addDetail()">
                    <i class="fa fa-plus" style="cursor: pointer;"></i> Thêm chi tiết
                </button>
            </div>

            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border v-table">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" style="min-width: 50px;">STT</th>
                                        <th rowspan="2">Số tài khoản <span class="text-danger">*</span></th>
                                        <th rowspan="2">Tên tài khoản</th>
                                        <th rowspan="2">Mã khách</th>
                                        <th rowspan="2">Tên khách</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Phát sinh nợ</th>
                                        <th colspan="<% form.is_foreign ? '2' : '' %>">Phát sinh có</th>
                                        <th rowspan="2">Diễn giải <span class="text-danger">*</span></th>
                                        <th rowspan="2">Đơn hàng/Hợp đồng</th>
                                        <th rowspan="2" ng-if="!(form.addition_accounting_request_id && form.type == 7)">Số phiếu yc xuất hàng</th>
                                        <th rowspan="2">NVKD</th>
                                        <th rowspan="2">Mã phí</th>
                                        <th rowspan="2">Mã vụ việc</th>
                                        <th rowspan="2">Mã khế ước</th>
                                        <th rowspan="2">Ngân hàng</th>
                                        <th rowspan="2">STK ngân hàng</th>
                                        <th rowspan="2" style="min-width: 100px;">Nhóm định khoản</th>
                                        <th rowspan="2" style="min-width: 50px;" ng-if="!form.bill_adjust_dept_request_id">
                                        </th>
                                    </tr>
                                    <tr>
                                        <th ng-if="form.is_foreign"><% form.type_money_name %></th>
                                        <th><% form.currency_name %></th>
                                        <th ng-if="form.is_foreign"><% form.type_money_name %></th>
                                        <th><% form.currency_name %></th>
                                    </tr>

                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="detail in form.details">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.account_id" ng-disabled="(form.addition_accounting_request_id && form.type == 7 && detail.account_id)">
                                                <option value="">Chọn tài khoản</option>
                                                <option ng-repeat="acc in accounts" ng-value="acc.id" ng-selected="detail.account_id == acc.id">
                                                    <% acc.identify_number %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.account_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle"><% detail.account_name %></td>
                                        <td class="text-left v-align-middle">
                                            <span ng-if="form.bill_adjust_dept_request_id"><% detail.objectable_code %></span>
                                            <div class="input-group mb-0" ng-if="!form.bill_adjust_dept_request_id">
                                                <input type="text" class="form-control" placeholder="Đối tượng..."
                                                       ng-model="detail.objectable_code" disabled>
                                                <span class="input-group-btn" ng-if="!form.bill_adjust_dept_request_id">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseCustomer()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.objectable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.objectable_name %></td>
                                        <td class="text-right v-align-middle" style="width: 130px;">
                                            <span ng-if="form.bill_adjust_dept_request_id"><% detail.money_value_dept %></span>
                                            <input class="form-control text-right" ng-model="detail.money_value_dept" ng-if="!form.bill_adjust_dept_request_id"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.money_value_dept'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle" style="width: 130px;" ng-if="form.is_foreign">
                                            <span><% detail.money_value_dept_exchange %></span>
                                        </td>
                                        <td class="text-right v-align-middle" style="width: 130px;">
                                            <span ng-if="form.bill_adjust_dept_request_id"><% detail.money_value_has %></span>
                                            <input class="form-control text-right" ng-model="detail.money_value_has" ng-if="!form.bill_adjust_dept_request_id"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.money_value_has'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right v-align-middle" style="width: 130px;" ng-if="form.is_foreign">
                                            <span><% detail.money_value_has_exchange %></span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <input class="form-control" ng-model="detail.note" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.note'][0] %></strong>
                                            </span>
                                        </td>

                                        <td class="text-left v-align-middle">
                                            <span ng-if="form.bill_adjust_dept_request_id"><% detail.contract_code %></span>

                                            <div class="input-group mb-0" ng-if="(!form.bill_adjust_dept_request_id) && (form.type != 1 && form.type != 5 && form.type != 7)">
                                                <input type="text" class="form-control" placeholder="Hợp đồng/Đơn hàng..."
                                                       ng-model="detail.contract_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                            ng-click="detail.chooseContract()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span ng-if="!form.bill_adjust_dept_request_id && (form.type == 1 || form.type == 5)"><% detail.contract_code %></span>
                                            <span ng-if="!form.bill_adjust_dept_request_id && form.type == 7"  ng-bind-html="trustAsHtml(detail.contract_link)"></span>
                                            <div class="border-checkbox-section mt-1" ng-if="detail.has_exportable">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.is_begin" ng-disabled="form.bill_adjust_dept_request_id">
                                                    <label class="border-checkbox-label m-0" for="detail<% $index %>">Số dư nợ đầu kì: <% detail.debt_begin | number:0 %></label>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.contractable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" ng-if="!(form.addition_accounting_request_id && form.type == 7)">
                                            <span ng-if="form.bill_adjust_dept_request_id"><% detail.exportable_code %></span>
                                            <div class="input-group mb-0" ng-if="detail.has_exportable && !form.bill_adjust_dept_request_id && !detail.is_begin">
                                                <input type="text" class="form-control"
                                                       placeholder="Phiếu YCXH..." ng-model="detail.exportable_code" disabled>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button" ng-click="detail.showModalProductExportRequest()">
                                                        <i class="fa fa-search"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.exportable_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle"><% detail.contract_created_by %></td>
                                        <td class="text-left v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.cost_debt_id">
                                                <option value="">Chọn mã phí</option>
                                                <option ng-repeat="t in cost_debts track by $index" value="<% t.id %>" ng-selected="t.id == detail.cost_debt_id">
                                                    <% t.code %> - <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.cost_debt_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle">
                                            <select class="form-control" ng-select2 ng-model="detail.work_id">
                                                <option value="">Chọn vụ việc</option>
                                                <option ng-repeat="t in works track by $index" value="<% t.id %>" ng-selected="t.id == detail.work_id">
                                                    <% t.code %> - <% t.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.work_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle"></td>
                                        <td class="text-left v-align-middle"  style="min-width: 500px;">
                                            <select class="form-control" ng-select2 ng-model="detail.bank_id" ng-change="detail.account_number = ''">
                                                <option value="">Chọn ngân hàng</option>
                                                <option ng-repeat="t in banks track by $index" value="<% t.bank_id %>" ng-selected="t.bank_id == detail.bank_id">
                                                    <% t.bank_code %> - <% t.bank_name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.bank_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-left v-align-middle" style="min-width: 500px;">
                                            <select class="form-control" ng-model="detail.bank_account_number">
                                                <option value="">Chọn tài khoản</option>
                                                <option ng-repeat="t in detail.company_accounts track by $index" value="<% t.account_number %>" ng-selected="t.account_number == detail.bank_account_number">
                                                    <% t.account_number %> - <% t.currency.name %> - <% t.account_name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.bank_account_number'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <input type="number" class="form-control" placeholder="Nhập nhóm định khoản..." ng-model="detail.group_record">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['details.'+ $index +'.group_record'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle" ng-if="!form.bill_adjust_dept_request_id">
                                            <i class="text-danger fa fa-trash" style="cursor: pointer;" ng-click="form.removeDetail($index)"></i>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="5" class="text-center"><b>Tổng</b></td>
                                        <td class="text-right"><b><% form.sum_money_value_dept | number %></b></td>
                                        <td class="text-right" ng-if="form.is_foreign"><b><% form.sum_money_value_dept_exchange | number %></b></td>
                                        <td class="text-right"><b><% form.sum_money_value_has | number %></b></td>
                                        <td class="text-right" ng-if="form.is_foreign"><b><% form.sum_money_value_has_exchange | number %></b></td>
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
</div>
